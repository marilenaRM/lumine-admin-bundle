<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Action\BulkDeleteAction;
use LumineAdmin\Resource\AbstractResource;

final class BulkDeleteActionTest extends TestCase
{
    public function testDefaults(): void
    {
        $action = BulkDeleteAction::make();

        $this->assertSame('bulk_delete', $action->getName());
        $this->assertSame('bulk.delete_selection', $action->getLabel());
        $this->assertSame('trash', $action->getIcon());
        $this->assertNull($action->getRequiredRole());
    }

    public function testRequireRole(): void
    {
        $action = BulkDeleteAction::make()->requireRole('ROLE_SUPER_ADMIN');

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
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Product');
        $resource->method('canDeleteRecord')->willReturn(true);
        $resource->method('isSoftDeletable')->willReturn(false);
        $resource->method('findDataItem')
            ->willReturnMap([
                ['1', $entity1],
                ['2', $entity2],
            ]);

        BulkDeleteAction::make()->execute(['1', '2'], $dataProvider, $resource);

        $this->assertSame([$entity1, $entity2], $removed);
    }

    public function testExecuteSkipsMissingEntities(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->expects($this->never())->method('remove');

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Product');
        $resource->method('canDeleteRecord')->willReturn(true);
        $resource->method('isSoftDeletable')->willReturn(false);
        $resource->expects($this->once())
            ->method('findDataItem')
            ->with('99999')
            ->willReturn(null);

        BulkDeleteAction::make()->execute(['99999'], $dataProvider, $resource);
    }

    public function testExecuteDoesNotReevaluateRecordAuthorization(): void
    {
        $allowed = new \stdClass();
        $denied  = new \stdClass();

        $removed = [];
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->method('remove')
            ->willReturnCallback(function (object $e) use (&$removed): void {
                $removed[] = $e;
            });

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Product');
        $resource->method('isSoftDeletable')->willReturn(false);
        $resource->method('findDataItem')
            ->willReturnMap([
                ['1', $allowed],
                ['2', $denied],
            ]);

        BulkDeleteAction::make()->execute(['1', '2'], $dataProvider, $resource);

        $this->assertSame([$allowed, $denied], $removed);
    }

    // Simulates a resource with a custom identifier (e.g. `code`): getEntityIdentifier()
    // can be overridden by a resource, so the value rendered on the bulk-selection
    // checkbox is not necessarily the primary key. If execute() resolved ids through a
    // raw dataProvider->findOne() by PK instead of resource->findDataItem(), it could
    // remove a different record than the one the resource authorized/selected.
    public function testExecuteResolvesEntitiesThroughResourceNotByPrimaryKey(): void
    {
        $resolvedByResource = new \stdClass();
        $resolvedByResource->marker = 'resolved-by-resource';
        $liveByPrimaryKey = new \stdClass();
        $liveByPrimaryKey->marker = 'live-by-primary-key';

        $dataProvider = $this->createMock(DataProviderInterface::class);
        $dataProvider->method('findOne')
            ->with('LumineAdmin\Tests\Application\Entity\Product', '7')
            ->willReturn($liveByPrimaryKey);
        $dataProvider->expects($this->once())
            ->method('remove')
            ->with($resolvedByResource);

        $resource = $this->createMock(AbstractResource::class);
        $resource->method('getEntityClass')->willReturn('LumineAdmin\Tests\Application\Entity\Product');
        $resource->method('isSoftDeletable')->willReturn(false);
        $resource->method('findDataItem')->with('7')->willReturn($resolvedByResource);

        BulkDeleteAction::make()->execute(['7'], $dataProvider, $resource);
    }
}
