<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Task;

use LumineAdmin\Attribute\AsDataProvider;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\DataQueryInterface;
use LumineAdmin\DataProvider\GenericDataQuery;
use LumineAdmin\DataProvider\InMemoryCriteriaEvaluator;
use LumineAdmin\DataProvider\ResourceMetadataInterface;

/**
 * Writable in-memory DataProvider serving only Task records.
 *
 * Mirrors WeatherDataProvider's shape (per-resource #[AsDataProvider], neutral
 * GenericDataQuery executed through InMemoryCriteriaEvaluator) but is the write
 * counterpart: persist() assigns identifiers, findOne() hands back the live
 * instance, and remove() really removes.
 */
#[AsDataProvider(Task::class)]
final class TaskDataProvider implements DataProviderInterface
{
    /**
     * The store is static, not an instance property, because KernelBrowser
     * reboots the kernel between requests (KernelBrowser::doRequest calls
     * boot()+shutdown() once a request has been performed), and
     * Kernel::shutdown() nulls the container — so the next request gets a brand
     * new provider instance. An instance property therefore dies with the
     * request: that is exactly the defect that forced WeatherResource to be
     * show-only (a delete answered 302 while the row reappeared on the next page
     * load). Static properties are process state and survive the rebuild.
     *
     * For the same reason this class must NOT implement ResetInterface:
     * Kernel::boot() runs services_resetter->reset() when the kernel is already
     * booted, so KernelBrowser's per-request reboot would wipe the store and
     * destroy the very property under test. Test isolation is explicit instead,
     * via resetForTests().
     *
     * @var array<int, Task>
     */
    private static array $records = [];

    private static int $nextId = 0;

    private static int $flushCount = 0;

    /**
     * Separate from `$records === []` on purpose: seeding on an empty store would
     * resurrect a deliberately deleted last record on the following request,
     * turning any delete assertion into a silent no-op.
     */
    private static bool $seeded = false;

    /** @inheritDoc */
    public function findCollection(DataQueryInterface $query): iterable
    {
        $query = $this->assertOwnQuery($query);

        $matching = InMemoryCriteriaEvaluator::sort($query, array_values(array_filter(
            self::store(),
            static fn (Task $task): bool => InMemoryCriteriaEvaluator::matches($query, $task),
        )));

        return array_slice($matching, ($query->getPage() - 1) * $query->getItemsPerPage(), $query->getItemsPerPage());
    }

    /** @inheritDoc */
    public function countCollection(DataQueryInterface $query): int
    {
        $query = $this->assertOwnQuery($query);

        return count(array_filter(
            self::store(),
            static fn (Task $task): bool => InMemoryCriteriaEvaluator::matches($query, $task),
        ));
    }

    /**
     * Returns the stored instance itself, never a copy: AdminController::edit()
     * mutates the object returned here in place and then calls flush() only, so
     * handing back a rebuilt object would lose every edit silently.
     *
     * @inheritDoc
     */
    public function findOne(string $resourceClass, mixed $id): ?object
    {
        if ($resourceClass !== Task::class) {
            throw new \InvalidArgumentException(sprintf('%s only handles %s, got "%s".', self::class, Task::class, $resourceClass));
        }

        return self::store()[(int) $id] ?? null;
    }

    /**
     * Assigns the identifier of a new record before storing it.
     *
     * There is no database sequence here, so the provider owns identity:
     * AdminController::resolvePostSubmitRedirect() calls getEntityIdentifier()
     * immediately after creation to build the redirect, and would throw on a
     * record whose id is still null.
     *
     * @inheritDoc
     */
    public function persist(object $record): void
    {
        $record = $this->assertOwnRecord($record);

        $store = self::store();
        if ($record->getId() === null) {
            $record->setId(++self::$nextId);
        }
        $store[(int) $record->getId()] = $record;
        self::$records = $store;
    }

    /** @inheritDoc */
    public function remove(object $record): void
    {
        $record = $this->assertOwnRecord($record);

        $store = self::store();
        unset($store[(int) $record->getId()]);
        self::$records = $store;
    }

    /** @inheritDoc */
    public function flush(): void
    {
        // The static store is authoritative and written synchronously by persist()/remove().
        ++self::$flushCount;
    }

    /** @inheritDoc */
    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        if ($resourceClass !== Task::class) {
            throw new \InvalidArgumentException(sprintf('%s only handles %s, got "%s".', self::class, Task::class, $resourceClass));
        }

        return new class () implements ResourceMetadataInterface {
            public function getFieldNames(): array
            {
                return ['id', 'title', 'urgent', 'status'];
            }

            public function getIdentifierFieldNames(): array
            {
                return ['id'];
            }

            public function getAssociationTargetClass(string $field): string
            {
                throw new \InvalidArgumentException(\sprintf('Field "%s" is not a mapped association.', $field));
            }

            public function isAssociation(string $field): bool
            {
                return false;
            }

            public function isNullable(string $field): bool
            {
                return $field === 'id';
            }

            public function isTextSearchable(string $field): bool
            {
                // id is an int, urgent a bool and status a backed enum — only the
                // title is LIKE/Contains-searchable.
                return $field === 'title';
            }
        };
    }

    /**
     * Restores the deterministic starter set. Test-only: functional tests call it
     * from setUp() because the store is process state, which would otherwise leak
     * between test methods and make them order-dependent.
     */
    public static function resetForTests(): void
    {
        self::$records = [];
        self::$nextId = 0;
        self::$flushCount = 0;
        self::$seeded = true;
        self::seed();
    }

    /** How many times flush() ran since resetForTests(); lets a test observe DataProviderRegistry's dirty set. */
    public static function flushCount(): int
    {
        return self::$flushCount;
    }

    /** @return array<int, Task> */
    private static function store(): array
    {
        if (!self::$seeded) {
            self::$seeded = true;
            self::seed();
        }

        return self::$records;
    }

    private static function seed(): void
    {
        $starters = [
            ['Draft the quarterly report', false, TaskStatus::Doing],
            ['Renew the TLS certificate', true, TaskStatus::Todo],
            ['Archive last season invoices', false, TaskStatus::Done],
            ['Review the onboarding checklist', false, TaskStatus::Todo],
            ['Rotate the backup credentials', true, TaskStatus::Doing],
        ];

        foreach ($starters as [$title, $urgent, $status]) {
            $task = new Task();
            $task->title = $title;
            $task->urgent = $urgent;
            $task->status = $status;
            $task->setId(++self::$nextId);

            self::$records[$task->id] = $task;
        }
    }

    private function assertOwnQuery(DataQueryInterface $query): GenericDataQuery
    {
        if (!$query instanceof GenericDataQuery || $query->getResourceClass() !== Task::class) {
            throw new \InvalidArgumentException(sprintf('%s only handles GenericDataQuery for %s, got %s for "%s".', self::class, Task::class, $query::class, $query->getResourceClass()));
        }

        return $query;
    }

    private function assertOwnRecord(object $record): Task
    {
        if (!$record instanceof Task) {
            throw new \InvalidArgumentException(sprintf('%s only handles %s, got %s.', self::class, Task::class, $record::class));
        }

        return $record;
    }
}
