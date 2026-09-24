<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Resource;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\DataProvider\DataQueryInterface;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Filter\AbstractFilter;
use LumineAdmin\Filter\NumberRangeFilter;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\TextFilter;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Resource\ResourceListUrlState;
use LumineAdmin\SoftDelete\SoftDeletableInterface;
use LumineAdmin\TableTab\TableTab;
use LumineAdmin\TableTab\TableTabCollection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

final class DistanceFilterFixture extends AbstractFilter
{
    public function getType(): string
    {
        return 'distance';
    }

    public function apply(DataQueryInterface $query, mixed $value): void
    {
    }

    public function isEmpty(mixed $value): bool
    {
        return !\is_array($value) || (($value['lat'] ?? '') === '' && ($value['lng'] ?? '') === '');
    }

    public function extractFromFilters(array $filters): mixed
    {
        return [
            'lat' => $filters[$this->getName() . '_lat'] ?? null,
            'lng' => $filters[$this->getName() . '_lng'] ?? null,
        ];
    }
}

final class SoftDeletableEntityFixture implements SoftDeletableInterface
{
    private ?\DateTimeImmutable $deletedAt = null;

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }
}

final class ResourceListUrlStateTest extends TestCase
{
    private function resource(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }

            public function configureFields(): FieldCollection
            {
                return FieldCollection::make([
                    TextField::make('name')->setSortable(),
                    TextField::make('description'),
                    NumberField::make('secretScore')->setSortable()->hideWhen(static fn (): bool => true),
                    TextField::make('category')->setSortable()->groupable(),
                    NumberField::make('hireDate')->setSortable()->setPermission('ROLE_HR'),
                ]);
            }

            public function configureActions(): ActionCollection { return ActionCollection::make([]); }

            public function configureFilters(): FilterCollection
            {
                return FilterCollection::make([
                    TextFilter::make('name'),
                    NumberRangeFilter::make('score'),
                    new DistanceFilterFixture('distance'),
                ]);
            }

            public function configureTableTabs(): TableTabCollection
            {
                return TableTabCollection::make([TableTab::make('draft', 'Draft')]);
            }
        };
    }

    private function reorderableResource(): AbstractResource
    {
        $resource = $this->resource();
        $resource->reorderable();

        return $resource;
    }

    private function softDeletableResource(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return SoftDeletableEntityFixture::class; }

            public function configureFields(): FieldCollection { return FieldCollection::make([]); }

            public function configureActions(): ActionCollection { return ActionCollection::make([]); }
        };
    }

    private function security(bool $grantHrRole = true): Security
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturnCallback(
            static fn (mixed $attribute): bool => $attribute !== 'ROLE_HR' || $grantHrRole,
        );

        return $security;
    }

    /** @return array<string, array{0: array<string, mixed>, 1: array<string, mixed>}> */
    public static function stateProvider(): array
    {
        return [
            'unknown query key dropped' => [
                ['foo' => 'bar'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'non-sortable sort dropped' => [
                ['sort' => 'description'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'hidden sortable sort dropped' => [
                ['sort' => 'secretScore'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'undeclared relation path dropped' => [
                ['sort' => 'customer.name'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'declared sortable visible field kept' => [
                ['sort' => 'name', 'dir' => 'asc'],
                ['q' => '', 'sort' => 'name', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'dir garbage becomes ASC' => [
                ['sort' => 'name', 'dir' => 'sideways'],
                ['q' => '', 'sort' => 'name', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'unknown tab dropped' => [
                ['tab' => 'published'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'declared tab kept' => [
                ['tab' => 'draft'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => 'draft'],
            ],
            'unknown filter key dropped' => [
                ['filters' => ['unknownFilter' => 'x']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'empty filter dropped' => [
                ['filters' => ['name' => '']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'non-empty text filter kept' => [
                ['filters' => ['name' => 'foo']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => ['name' => 'foo'], 'showDeleted' => false, 'tab' => ''],
            ],
            'range filter keys kept' => [
                ['filters' => ['score_min' => '1', 'score_max' => '9']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => ['score_min' => '1', 'score_max' => '9'], 'showDeleted' => false, 'tab' => ''],
            ],
            'custom filter non-standard keys kept' => [
                ['filters' => ['distance_lat' => '48.8', 'distance_lng' => '2.3']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => ['distance_lat' => '48.8', 'distance_lng' => '2.3'], 'showDeleted' => false, 'tab' => ''],
            ],
            'showDeleted on a non-soft-deletable resource dropped' => [
                ['showDeleted' => '1'],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'array passed as sort gives the default' => [
                ['sort' => ['name']],
                ['q' => '', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
            'q is trimmed' => [
                ['q' => '  hello  '],
                ['q' => 'hello', 'sort' => '', 'dir' => 'ASC', 'filters' => [], 'showDeleted' => false, 'tab' => ''],
            ],
        ];
    }

    #[DataProvider('stateProvider')]
    public function testFromQueryToCriteria(array $query, array $expectedCriteria): void
    {
        $state = ResourceListUrlState::fromQuery($query, $this->resource(), $this->security());

        self::assertSame($expectedCriteria, $state->toCriteria());
    }

    public function testGroupByKeptOnlyForGroupableField(): void
    {
        $kept = ResourceListUrlState::fromQuery(['groupBy' => 'category'], $this->resource(), $this->security());
        self::assertSame('category', $kept->toQuery()['groupBy'] ?? null);

        $dropped = ResourceListUrlState::fromQuery(['groupBy' => 'description'], $this->resource(), $this->security());
        self::assertArrayNotHasKey('groupBy', $dropped->toQuery());
    }

    public function testGroupDirIsNormalized(): void
    {
        $desc = ResourceListUrlState::fromQuery(['groupBy' => 'category', 'groupDir' => 'DESC'], $this->resource(), $this->security());
        self::assertSame('desc', $desc->toQuery()['groupDir'] ?? null);

        $garbage = ResourceListUrlState::fromQuery(['groupBy' => 'category', 'groupDir' => 'sideways'], $this->resource(), $this->security());
        self::assertArrayNotHasKey('groupDir', $garbage->toQuery());
    }

    public function testReorderFieldKeptAsSortOnReorderableResourceWithDirDesc(): void
    {
        $state = ResourceListUrlState::fromQuery(
            ['sort' => 'position', 'dir' => 'DESC'],
            $this->reorderableResource(),
            $this->security(),
        );

        self::assertSame(['sort' => 'position', 'dir' => 'DESC'], [
            'sort' => $state->toCriteria()['sort'],
            'dir' => $state->toCriteria()['dir'],
        ]);
    }

    public function testShowDeletedKeptTrueOnSoftDeletableResource(): void
    {
        $state = ResourceListUrlState::fromQuery(['showDeleted' => '1'], $this->softDeletableResource(), $this->security());

        self::assertTrue($state->toCriteria()['showDeleted']);
    }

    public function testSortDroppedWhenFieldPermissionDenied(): void
    {
        $state = ResourceListUrlState::fromQuery(['sort' => 'hireDate'], $this->resource(), $this->security(grantHrRole: false));

        self::assertSame('', $state->toCriteria()['sort']);
    }

    public function testSortKeptWhenFieldPermissionGranted(): void
    {
        $state = ResourceListUrlState::fromQuery(['sort' => 'hireDate'], $this->resource(), $this->security(grantHrRole: true));

        self::assertSame('hireDate', $state->toCriteria()['sort']);
    }

    public function testPageNegativeBecomesAbsentFromQuery(): void
    {
        $state = ResourceListUrlState::fromQuery(['page' => -3], $this->resource(), $this->security());

        self::assertArrayNotHasKey('page', $state->toQuery());
    }

    public function testPageNonNumericBecomesAbsentFromQuery(): void
    {
        $state = ResourceListUrlState::fromQuery(['page' => 'abc'], $this->resource(), $this->security());

        self::assertArrayNotHasKey('page', $state->toQuery());
    }

    public function testPageAboveOneIsCarried(): void
    {
        $state = ResourceListUrlState::fromQuery(['page' => '3'], $this->resource(), $this->security());

        self::assertSame(3, $state->toQuery()['page']);
    }

    public function testToQueryOfDefaultsIsEmpty(): void
    {
        $state = ResourceListUrlState::fromQuery([], $this->resource(), $this->security());

        self::assertSame([], $state->toQuery());
    }

    public function testToQueryNeverEmitsIdResourceSlugOrRedirect(): void
    {
        $state = ResourceListUrlState::fromQuery(
            ['sort' => 'name', 'id' => 999, 'resourceSlug' => 'other', '_redirect' => '/evil'],
            $this->resource(),
            $this->security(),
        );

        $query = $state->toQuery();
        self::assertArrayNotHasKey('id', $query);
        self::assertArrayNotHasKey('resourceSlug', $query);
        self::assertArrayNotHasKey('_redirect', $query);
    }

    public function testToQueryCarriesSortAndDir(): void
    {
        $state = ResourceListUrlState::fromQuery(['sort' => 'name', 'dir' => 'DESC'], $this->resource(), $this->security());

        self::assertSame(['sort' => 'name', 'dir' => 'DESC'], $state->toQuery());
    }
}
