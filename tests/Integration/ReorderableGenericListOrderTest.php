<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Integration;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Component\ResourceListComponent;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\InMemoryDataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * BKL-331: on the ORM-agnostic list path (ResourceListComponent without an
 * EntityManager, hence AbstractResource::buildGenericDataQuery()), a
 * reorderable() resource lists its rows by its reorder field whether or not
 * configureFields() declares it, with the identifier ascending as tie-break.
 */
final class ReorderableGenericListOrderTest extends TestCase
{
    public function testDefaultSortFollowsUndeclaredReorderFieldWithIdTieBreak(): void
    {
        $component = $this->buildListComponent($this->resource(reorderable: true));

        self::assertSame(['Beta', 'Alpha', 'Gamma'], $this->pageEntityNames($component));
    }

    public function testExplicitSortOnUndeclaredReorderFieldHonorsDirection(): void
    {
        $component = $this->buildListComponent($this->resource(reorderable: true));
        $component->sort = 'position';
        $component->dir = 'DESC';

        self::assertSame(['Alpha', 'Gamma', 'Beta'], $this->pageEntityNames($component));
    }

    public function testDeclaredButUnsortableReorderFieldIsHonored(): void
    {
        $component = $this->buildListComponent($this->resource(reorderable: true, declarePosition: true));

        self::assertSame(['Beta', 'Alpha', 'Gamma'], $this->pageEntityNames($component));
    }

    public function testNonReorderableResourceKeepsIdDescOnUndeclaredSort(): void
    {
        $component = $this->buildListComponent($this->resource(reorderable: false));
        $component->sort = 'position';
        $component->dir = 'ASC';

        self::assertSame(['Gamma', 'Beta', 'Alpha'], $this->pageEntityNames($component));
    }

    private function resource(bool $reorderable, bool $declarePosition = false): AbstractResource
    {
        $resource = new class ($declarePosition) extends AbstractResource {
            public function __construct(private readonly bool $declarePosition)
            {
                parent::__construct();
            }

            public function getEntityClass(): string
            {
                return ReorderableListRecord::class;
            }

            public function configureFields(): FieldCollection
            {
                $fields = [TextField::make('name')];
                if ($this->declarePosition) {
                    // Declared but not sortable: the reorder field is still honored.
                    $fields[] = NumberField::make('position');
                }

                return FieldCollection::make($fields);
            }

            public function configureActions(): ActionCollection
            {
                return ActionCollection::make();
            }
        };

        return $reorderable ? $resource->reorderable() : $resource;
    }

    private function buildListComponent(AbstractResource $resource): ResourceListComponent
    {
        // Persisted out of id order: InMemoryCriteriaEvaluator::sort() is stable,
        // so without the id tie-break Gamma (id 3) would stay before Alpha (id 1).
        $provider = new InMemoryDataProvider();
        $provider->persist(new ReorderableListRecord(3, 'Gamma', 1));
        $provider->persist(new ReorderableListRecord(1, 'Alpha', 1));
        $provider->persist(new ReorderableListRecord(2, 'Beta', 0));
        $provider->flush();

        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(true);
        $resource->setSecurity($security);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);

        $component = new ResourceListComponent(
            new ResourceRegistry([$resource]),
            null,
            $provider,
            new PropertyAccessor(),
            $this->createStub(UrlGeneratorInterface::class),
            $security,
            $translator,
            ['guard_role' => 'ROLE_ADMIN'],
        );
        $component->resourceSlug = $resource->getSlug();

        return $component;
    }

    /** @return list<string> */
    private function pageEntityNames(ResourceListComponent $component): array
    {
        $method = new \ReflectionMethod($component, 'getPageEntities');
        /** @var list<ReorderableListRecord> $entities */
        $entities = $method->invoke($component);

        return array_map(static fn (ReorderableListRecord $record): string => $record->name, $entities);
    }
}

/**
 * Local fixture record, stored and read through the in-memory provider only.
 *
 * @internal
 */
final class ReorderableListRecord
{
    public function __construct(
        public int $id,
        public string $name,
        public int $position,
    ) {
    }
}
