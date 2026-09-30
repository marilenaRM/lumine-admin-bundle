<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Action\BulkAction;
use LumineAdmin\Resource\AbstractResource;

final class BulkActionTest extends TestCase
{
    public function testDefaults(): void
    {
        $action = BulkAction::make('my_action');

        $this->assertSame('my_action', $action->getName());
        $this->assertSame('', $action->getLabel());
        $this->assertSame('check', $action->getIcon());
        $this->assertNull($action->getRequiredRole());
    }

    public function testSetLabel(): void
    {
        $action = BulkAction::make('my_action')->setLabel('My Action');

        $this->assertSame('My Action', $action->getLabel());
    }

    public function testSetIcon(): void
    {
        $action = BulkAction::make('my_action')->setIcon('star');

        $this->assertSame('star', $action->getIcon());
    }

    public function testRequireRole(): void
    {
        $action = BulkAction::make('my_action')->requireRole('ROLE_SUPER_ADMIN');

        $this->assertSame('ROLE_SUPER_ADMIN', $action->getRequiredRole());
    }

    public function testHandlerReceivesIdsAndDataProvider(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $receivedIds = null;
        $receivedDataProvider = null;
        $action = BulkAction::make('my_action', function (array $ids, DataProviderInterface $passedDataProvider) use (&$receivedIds, &$receivedDataProvider): void {
            $receivedIds = $ids;
            $receivedDataProvider = $passedDataProvider;
        });

        $action->execute(['1', '2'], $dataProvider, $resource);

        $this->assertSame(['1', '2'], $receivedIds);
        $this->assertSame($dataProvider, $receivedDataProvider);
    }

    public function testHandlerReceivesResourceAsThirdArgument(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $received = null;
        $action = BulkAction::make('my_action', function (array $ids, DataProviderInterface $passedDataProvider, AbstractResource $passedResource) use (&$received): void {
            $received = $passedResource;
        });

        $action->execute(['1'], $dataProvider, $resource);

        $this->assertSame($resource, $received);
    }

    public function testFluentHandleReceivesResourceAsThirdArgument(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $received = null;
        $action = BulkAction::make('my_action')->handle(function (array $ids, DataProviderInterface $passedDataProvider, AbstractResource $passedResource) use (&$received): void {
            $received = $passedResource;
        });

        $action->execute(['1'], $dataProvider, $resource);

        $this->assertSame($resource, $received);
    }

    public function testBeforeHookReceivesResource(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $receivedResource = null;
        $action = BulkAction::make('my_action')
            ->before(function (array $ids, DataProviderInterface $passedDataProvider, AbstractResource $passedResource) use (&$receivedResource): void {
                $receivedResource = $passedResource;
            });

        $action->execute(['1'], $dataProvider, $resource);

        $this->assertSame($resource, $receivedResource);
    }

    public function testAfterHookReceivesResource(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $receivedResource = null;
        $action = BulkAction::make('my_action')
            ->after(function (array $ids, DataProviderInterface $passedDataProvider, AbstractResource $passedResource) use (&$receivedResource): void {
                $receivedResource = $passedResource;
            });

        $action->execute(['1'], $dataProvider, $resource);

        $this->assertSame($resource, $receivedResource);
    }

    public function testValidatorReceivesResource(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $receivedResource = null;
        $action = BulkAction::make('my_action')
            ->validateUsing(function (array $ids, DataProviderInterface $passedDataProvider, AbstractResource $passedResource) use (&$receivedResource): ?string {
                $receivedResource = $passedResource;

                return null;
            });

        $action->execute(['1'], $dataProvider, $resource);

        $this->assertSame($resource, $receivedResource);
    }

    public function testHandleReplacesHandler(): void
    {
        $dataProvider = $this->createMock(DataProviderInterface::class);
        $resource = $this->createMock(AbstractResource::class);

        $called = false;
        $action = BulkAction::make('my_action')
            ->handle(function () use (&$called): void {
                $called = true;
            });

        $action->execute([], $dataProvider, $resource);

        $this->assertTrue($called);
    }
}
