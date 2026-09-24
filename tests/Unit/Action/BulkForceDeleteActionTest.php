<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Action\BulkForceDeleteAction;
use LumineAdmin\Resource\AbstractResource;

final class BulkForceDeleteActionTest extends TestCase
{
    public function testDefaults(): void
    {
        $action = BulkForceDeleteAction::make();

        $this->assertSame('bulk_force_delete', $action->getName());
        $this->assertSame('bulk.force_delete_selection', $action->getLabel());
        $this->assertSame('trash', $action->getIcon());
        $this->assertNull($action->getRequiredRole());
    }

    public function testRequireRole(): void
    {
        $action = BulkForceDeleteAction::make()->requireRole('ROLE_SUPER_ADMIN');

        $this->assertSame('ROLE_SUPER_ADMIN', $action->getRequiredRole());
    }

    public function testExecuteRemovesEntities(): void
    {
        $entity1 = new \stdClass();
        $entity2 = new \stdClass();

        $removed = [];
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->method('remove')
            ->willReturnCallback(function (object $e) use (&$removed): void {
                $removed[] = $e;
            });

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Article');
        $resource->method('isSoftDeletable')->willReturn(true);
        $resource->method('findDataItem')
            ->willReturnMap([
                ['1', $entity1],
                ['2', $entity2],
            ]);
        $resource->method('isEntityDeleted')->willReturn(true);

        BulkForceDeleteAction::make()->execute(['1', '2'], $dataProvider, $resource);

        $this->assertSame([$entity1, $entity2], $removed);
    }

    public function testExecuteSkipsMissingEntities(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->expects($this->never())->method('remove');

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Article');
        $resource->method('isSoftDeletable')->willReturn(true);
        $resource->expects($this->once())
            ->method('findDataItem')
            ->with('99999')
            ->willReturn(null);

        BulkForceDeleteAction::make()->execute(['99999'], $dataProvider, $resource);
    }

    public function testExecuteThrowsLogicExceptionForNonSoftDeletableResource(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('isSoftDeletable')->willReturn(false);

        $this->expectException(\LogicException::class);

        BulkForceDeleteAction::make()->execute(['1'], $dataProvider, $resource);
    }

    public function testExecuteResolvesEntitiesThroughResourceNotByPrimaryKey(): void
    {
        // Simulates a resource with a custom identifier (e.g. `code`): the trashed
        // record for id "7" (resolved by the resource) is not the same object the
        // data provider's PK-based findOne("7") would return (the live record).
        $trashedByResourceId = new \stdClass();
        $trashedByResourceId->deletedAt = new \DateTimeImmutable('-1 day');
        $liveByPrimaryKey = new \stdClass();
        $liveByPrimaryKey->deletedAt = null;

        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->method('findOne')
            ->with('LumineAdmin\Tests\Application\Entity\Article', '7')
            ->willReturn($liveByPrimaryKey);
        $dataProvider->expects($this->once())
            ->method('remove')
            ->with($trashedByResourceId);

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Article');
        $resource->method('isSoftDeletable')->willReturn(true);
        $resource->method('findDataItem')->with('7')->willReturn($trashedByResourceId);
        $resource->method('isEntityDeleted')->willReturnCallback(
            static fn (object $entity): bool => $entity === $trashedByResourceId,
        );

        BulkForceDeleteAction::make()->execute(['7'], $dataProvider, $resource);
    }

    public function testExecuteSkipsALiveRecordResolvedThroughTheResource(): void
    {
        $liveEntity = new \stdClass();

        $dataProvider = $this->createMock(DataProviderInterface::class);
        // Stubbed to return the same (live) entity, so a naive PK-based lookup
        // would find something to remove; only the isEntityDeleted() check must
        // stop it.
        $dataProvider->method('findOne')
            ->with('LumineAdmin\Tests\Application\Entity\Article', '1')
            ->willReturn($liveEntity);
        $dataProvider->expects($this->never())->method('remove');

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Article');
        $resource->method('isSoftDeletable')->willReturn(true);
        $resource->method('findDataItem')->with('1')->willReturn($liveEntity);
        $resource->method('isEntityDeleted')->with($liveEntity)->willReturn(false);

        BulkForceDeleteAction::make()->execute(['1'], $dataProvider, $resource);
    }
}
