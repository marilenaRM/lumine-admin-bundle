<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Resource;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Resource\AbstractResource;
use PHPUnit\Framework\TestCase;

final class ReorderableResourceTest extends TestCase
{
    private function bareResource(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make([]); }
            public function configureActions(): ActionCollection { return ActionCollection::make([]); }
        };
    }

    public function testIsReorderableDefaultsFalse(): void
    {
        $resource = $this->bareResource();
        self::assertFalse($resource->isReorderable());
    }

    public function testReorderableMakesItTrue(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable();
        self::assertTrue($resource->isReorderable());
    }

    public function testGetReorderFieldDefaultsToPosition(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable();
        self::assertSame('position', $resource->getReorderField());
    }

    public function testGetReorderFieldCustom(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable('rank');
        self::assertSame('rank', $resource->getReorderField());
    }

    public function testReorderableReturnsSelf(): void
    {
        $resource = $this->bareResource();
        self::assertSame($resource, $resource->reorderable());
    }

    /**
     * BKL-344: buildGenericDataQuery() with no `sort` on a reorderable()
     * resource orders by the reorder field ascending, then id ascending,
     * whatever `dir` says. Before BKL-344 this returned [['field' =>
     * 'e.id', 'direction' => 'DESC']] in all three reorderable cases below.
     */
    public function testBuildGenericDataQueryWithNoSortUsesReorderFieldOnReorderableResource(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable();

        $query = $resource->buildGenericDataQuery(FieldCollection::make([]), []);

        self::assertSame(
            [
                ['field' => 'e.position', 'direction' => 'ASC'],
                ['field' => 'e.id', 'direction' => 'ASC'],
            ],
            $query->getSorts(),
        );
    }

    public function testBuildGenericDataQueryWithEmptySortAndDirDescStillUsesReorderFieldAscending(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable();

        $query = $resource->buildGenericDataQuery(FieldCollection::make([]), ['sort' => '', 'dir' => 'DESC']);

        self::assertSame(
            [
                ['field' => 'e.position', 'direction' => 'ASC'],
                ['field' => 'e.id', 'direction' => 'ASC'],
            ],
            $query->getSorts(),
        );
    }

    public function testBuildGenericDataQueryWithNoSortUsesCustomReorderField(): void
    {
        $resource = $this->bareResource();
        $resource->reorderable('rank');

        $query = $resource->buildGenericDataQuery(FieldCollection::make([]), []);

        self::assertSame(
            [
                ['field' => 'e.rank', 'direction' => 'ASC'],
                ['field' => 'e.id', 'direction' => 'ASC'],
            ],
            $query->getSorts(),
        );
    }

    /**
     * Guard: non-reorderable resources keep the id DESC default; passes
     * before BKL-344 too.
     */
    public function testBuildGenericDataQueryWithNoSortKeepsIdDescOnNonReorderableResource(): void
    {
        $resource = $this->bareResource();

        $query = $resource->buildGenericDataQuery(FieldCollection::make([]), []);

        self::assertSame(
            [['field' => 'e.id', 'direction' => 'DESC']],
            $query->getSorts(),
        );
    }
}
