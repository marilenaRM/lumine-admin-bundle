<?php

declare(strict_types=1);

namespace LumineAdmin\Infolist;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Field\EnumCaseLabel;
use LumineAdmin\Registry\ResourceRegistryInterface;
use LumineAdmin\Resource\AbstractResource;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Renders an Infolist into a nested data structure suitable for Twig templates.
 *
 * This service extracts the rendering responsibilities that previously lived in
 * AdminController, eliminating the elseif-instanceof chain via the Visitor pattern:
 * each EntryInterface implementation provides its own buildRenderedData() method.
 */
final class InfolistRenderer
{
    public function __construct(
        private readonly PropertyAccessorInterface $accessor,
        private readonly ?TranslatorInterface $translator = null,
        private readonly ?ResourceRegistryInterface $registry = null,
        private readonly ?EntityManagerInterface $em = null,
    ) {
    }

    /**
     * @return list<array{type: 'section'|'entry', section?: Section, entries?: list<array<string, mixed>>, entry?: array<string, mixed>}>
     */
    public function buildSections(Infolist $infolist, object $record): array
    {
        $sections = [];
        foreach ($infolist as $item) {
            if ($item instanceof Section) {
                $sections[] = [
                    'type' => 'section',
                    'section' => $item,
                    'entries' => array_map(
                        fn (EntryInterface $entry): array => $this->buildEntry($entry, $record),
                        $item->getEntries(),
                    ),
                ];
            } elseif ($item instanceof EntryInterface) {
                $sections[] = ['type' => 'entry', 'entry' => $this->buildEntry($item, $record)];
            }
        }

        return $sections;
    }

    /** @return array<string, mixed> */
    public function buildEntry(EntryInterface $entry, object $record): array
    {
        $data = $entry->buildRenderedData($record, $this->accessor);

        // Post-process recursive entries that need row building.
        if (isset($data['_raw_items'], $data['_schema'])) {
            [$rowsKey, $entriesKey] = ['_raw_items', '_schema'];
        } elseif (isset($data['_raw_rows'], $data['_columns'])) {
            [$rowsKey, $entriesKey] = ['_raw_rows', '_columns'];
        } else {
            [$rowsKey, $entriesKey] = [null, null];
        }

        if (null !== $rowsKey) {
            $rows = $data[$rowsKey];
            if (\in_array($data['type'] ?? null, ['table', 'repeatable'], true) && [] !== $rows) {
                $filtered = $this->filterSoftDeletedRows($rows);
                if (\count($filtered) !== \count($rows)) {
                    // Reflects the child-level exclusion in the entry's own emptiness,
                    // so the template renders its placeholder rather than an empty list.
                    $data['empty'] = [] === $filtered;
                }
                $rows = $filtered;
            }
            $data['rows'] = $this->buildRows($rows, $data[$entriesKey]);
            unset($data[$rowsKey], $data[$entriesKey]);
        }

        if (\array_key_exists('_display_state', $data)) {
            $display = $data['_display_state'];
            $fromCallback = $data['_display_from_callback'] ?? false;

            // A custom entry may call parent::buildRenderedData() (docs/public-api.md:99)
            // and then mutate 'state' itself; only translate when nothing has touched it.
            if ($data['state'] === self::normalizeState($display)) {
                $data['state'] = $this->displayState($display, $data['state'], $fromCallback);
            }

            unset($data['_display_state'], $data['_display_from_callback']);
        }

        return $data;
    }

    /**
     * @param list<mixed> $rows
     * @param list<EntryInterface> $entries
     * @return list<list<array<string, mixed>>>
     */
    public function buildRows(array $rows, array $entries): array
    {
        return array_map(function (mixed $row) use ($entries): array {
            $record = match (true) {
                \is_object($row) => $row,
                \is_array($row) => (object) $row,
                default => (object) ['value' => $row],
            };

            return array_map(
                fn (EntryInterface $entry): array => $this->buildEntry($entry, $record),
                $entries,
            );
        }, $rows);
    }

    /**
     * Excludes a soft-deleted row from a TableEntry or a RepeatableEntry, the same criterion as
     * AdminController::getRelatedEntities() (BKL-361): a row is excluded only
     * when its entity has a registered resource and that resource's
     * isSoftDeletable() is true. Each object row is resolved independently, so
     * filtering does not depend on row order or on every row sharing one type.
     *
     * @param list<mixed> $rows
     * @return list<mixed>
     */
    private function filterSoftDeletedRows(array $rows): array
    {
        if (null === $this->registry || null === $this->em) {
            return $rows;
        }

        /** @var array<class-string, ?AbstractResource> $resourcesByClass */
        $resourcesByClass = [];

        return array_values(array_filter($rows, function (mixed $row) use (&$resourcesByClass): bool {
            if (!\is_object($row)) {
                return true;
            }

            if (!\array_key_exists($row::class, $resourcesByClass)) {
                // A row is not necessarily a Doctrine entity (stdClass, a DTO, a
                // value object, an enum case are all accepted): getClassMetadata()
                // throws MappingException on anything the metadata factory does not
                // recognize, so skip filtering for those instead of letting it throw.
                // isTransient() is not used here: it resolves the raw class name
                // without unwrapping a Doctrine proxy (Proxies\__CG__\... when native
                // lazy objects are off, the default on PHP 8.3/ORM 2.x), so it would
                // wrongly report a soft-deleted proxy as non-mapped and leave it
                // unfiltered.
                try {
                    $realClass = $this->em->getClassMetadata($row::class)->getName();
                } catch (\Doctrine\Persistence\Mapping\MappingException) {
                    $resourcesByClass[$row::class] = null;

                    return true;
                }

                $resourcesByClass[$row::class] = $this->registry->findByEntityClass($realClass);
            }

            $resource = $resourcesByClass[$row::class];

            return null === $resource || !$resource->isSoftDeletable() || !$resource->isEntityDeleted($row);
        }));
    }

    public static function normalizeState(mixed $state): mixed
    {
        return match (true) {
            $state instanceof \BackedEnum => $state->value,
            $state instanceof \UnitEnum => $state->name,
            $state instanceof \DateTimeInterface => $state->format('Y-m-d H:i'),
            $state instanceof \Stringable => (string) $state,
            \is_bool($state) => $state ? 'true' : 'false',
            default => $state,
        };
    }

    private function displayState(mixed $display, mixed $normalized, bool $fromCallback): mixed
    {
        return match (true) {
            $display instanceof \UnitEnum => EnumCaseLabel::resolve($display, $this->translator, fallback: (string) $normalized),
            // A non-enum TranslatableInterface value is translated only when it was produced by
            // displayStateUsing(): a raw state is never passed through the translator implicitly.
            $fromCallback && null !== $this->translator && $display instanceof TranslatableInterface => $display->trans($this->translator),
            default => $normalized,
        };
    }
}
