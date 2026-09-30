<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\DataProvider;

use PHPUnit\Framework\TestCase;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\DataProviderRegistry;
use LumineAdmin\DataProvider\GenericDataQuery;
use LumineAdmin\DataProvider\ResourceMetadataInterface;
use Symfony\Component\DependencyInjection\ServiceLocator;

/**
 * Unit tests for {@see DataProviderRegistry}: routing by resource class FQCN,
 * fallback behavior, dirty-set flush() semantics, and ServiceLocator laziness.
 */
final class DataProviderRegistryTest extends TestCase
{
    public function testFindCollectionRoutesToTaggedProviderForRegisteredClass(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $query = new GenericDataQuery(RegistryDtoA::class);
        $expected = [new RegistryDtoA()];

        $taggedProvider->expects(self::once())
            ->method('findCollection')
            ->with(self::identicalTo($query))
            ->willReturn($expected);
        $fallback->expects(self::never())->method('findCollection');

        self::assertSame($expected, $registry->findCollection($query));
    }

    public function testFindCollectionRoutesToFallbackForUnregisteredClass(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $query = new GenericDataQuery(\stdClass::class);
        $expected = [new \stdClass()];

        $fallback->expects(self::once())
            ->method('findCollection')
            ->with(self::identicalTo($query))
            ->willReturn($expected);
        $taggedProvider->expects(self::never())->method('findCollection');

        self::assertSame($expected, $registry->findCollection($query));
    }

    public function testCountCollectionRoutesToTaggedProviderForRegisteredClass(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $query = new GenericDataQuery(RegistryDtoA::class);

        $taggedProvider->expects(self::once())
            ->method('countCollection')
            ->with(self::identicalTo($query))
            ->willReturn(3);
        $fallback->expects(self::never())->method('countCollection');

        self::assertSame(3, $registry->countCollection($query));
    }

    public function testCountCollectionRoutesToFallbackForUnregisteredClass(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $query = new GenericDataQuery(\stdClass::class);

        $fallback->expects(self::once())
            ->method('countCollection')
            ->with(self::identicalTo($query))
            ->willReturn(7);
        $taggedProvider->expects(self::never())->method('countCollection');

        self::assertSame(7, $registry->countCollection($query));
    }

    public function testFindOneRoutesByResourceClassToTaggedProvider(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new RegistryDtoA();

        $taggedProvider->expects(self::once())
            ->method('findOne')
            ->with(RegistryDtoA::class, 42)
            ->willReturn($record);
        $fallback->expects(self::never())->method('findOne');

        self::assertSame($record, $registry->findOne(RegistryDtoA::class, 42));
    }

    public function testFindOneRoutesByResourceClassToFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new \stdClass();

        $fallback->expects(self::once())
            ->method('findOne')
            ->with(\stdClass::class, 42)
            ->willReturn($record);
        $taggedProvider->expects(self::never())->method('findOne');

        self::assertSame($record, $registry->findOne(\stdClass::class, 42));
    }

    public function testGetResourceMetadataRoutesByResourceClassToTaggedProvider(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $metadata = $this->createMock(ResourceMetadataInterface::class);

        $taggedProvider->expects(self::once())
            ->method('getResourceMetadata')
            ->with(RegistryDtoA::class)
            ->willReturn($metadata);
        $fallback->expects(self::never())->method('getResourceMetadata');

        self::assertSame($metadata, $registry->getResourceMetadata(RegistryDtoA::class));
    }

    public function testGetResourceMetadataRoutesByResourceClassToFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $metadata = $this->createMock(ResourceMetadataInterface::class);

        $fallback->expects(self::once())
            ->method('getResourceMetadata')
            ->with(\stdClass::class)
            ->willReturn($metadata);
        $taggedProvider->expects(self::never())->method('getResourceMetadata');

        self::assertSame($metadata, $registry->getResourceMetadata(\stdClass::class));
    }

    public function testPersistRoutesByRecordClassToTaggedProvider(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new RegistryDtoA();

        $taggedProvider->expects(self::once())->method('persist')->with(self::identicalTo($record));
        $fallback->expects(self::never())->method('persist');

        $registry->persist($record);
    }

    public function testPersistRoutesByRecordClassToFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new \stdClass();

        $fallback->expects(self::once())->method('persist')->with(self::identicalTo($record));
        $taggedProvider->expects(self::never())->method('persist');

        $registry->persist($record);
    }

    public function testRemoveRoutesByRecordClassToTaggedProvider(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new RegistryDtoA();

        $taggedProvider->expects(self::once())->method('remove')->with(self::identicalTo($record));
        $fallback->expects(self::never())->method('remove');

        $registry->remove($record);
    }

    public function testRemoveRoutesByRecordClassToFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $record = new \stdClass();

        $fallback->expects(self::once())->method('remove')->with(self::identicalTo($record));
        $taggedProvider->expects(self::never())->method('remove');

        $registry->remove($record);
    }

    public function testFlushCallsTaggedProviderOnlyWhenDirtyAndAlwaysFlushesFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $taggedProvider->expects(self::once())->method('flush');
        $fallback->expects(self::once())->method('flush');

        $registry->persist(new RegistryDtoA());
        $registry->flush();
    }

    public function testFlushWithNothingDirtyOnlyFlushesFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $taggedProvider->expects(self::never())->method('flush');
        $fallback->expects(self::once())->method('flush');

        $registry->flush();
    }

    public function testFlushClearsTheDirtySetAfterEachCall(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        // Exactly once total across both flush() calls: the second flush()
        // must not re-flush the tagged provider since dirty state was
        // cleared by the first call.
        $taggedProvider->expects(self::once())->method('flush');

        $registry->persist(new RegistryDtoA());
        $registry->flush();
        $registry->flush();
    }

    public function testResetClearsTheDirtySetAfterPersist(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $taggedProvider->expects(self::never())->method('flush');
        $fallback->expects(self::once())->method('flush');

        $registry->persist(new RegistryDtoA());
        $registry->reset();
        $registry->flush();
    }

    public function testResetClearsTheDirtySetAfterRemove(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $taggedProvider->expects(self::never())->method('flush');

        $registry->remove(new RegistryDtoA());
        $registry->reset();
        $registry->flush();
    }

    public function testResetWithNothingDirtyIsANoOp(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);
        $registry = $this->registryFor($taggedProvider, $fallback);

        $taggedProvider->expects(self::never())->method(self::anything());
        $fallback->expects(self::never())->method(self::anything());

        $registry->reset();
    }

    public function testServiceLocatorIsNeverInvokedWhenRoutingToFallback(): void
    {
        $taggedProvider = $this->createMock(DataProviderInterface::class);
        $fallback = $this->createMock(DataProviderInterface::class);

        $calls = 0;
        $locator = new ServiceLocator([
            RegistryDtoA::class => function () use (&$calls, $taggedProvider): DataProviderInterface {
                ++$calls;

                return $taggedProvider;
            },
        ]);

        $registry = new DataProviderRegistry($locator, $fallback);

        $fallback->expects(self::once())->method('findOne')->willReturn(null);

        $registry->findOne(\stdClass::class, 1);

        self::assertSame(0, $calls, 'The ServiceLocator closure must stay unresolved for a class it does not register.');
    }

    public function testThrowsLogicExceptionWhenNoFallbackAndClassIsUnregistered(): void
    {
        $locator = new ServiceLocator([]);
        $registry = new DataProviderRegistry($locator, null);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage(RegistryDtoB::class);
        $this->expectExceptionMessage('No data provider registered');

        $registry->findOne(RegistryDtoB::class, 1);
    }

    private function registryFor(DataProviderInterface $taggedProvider, DataProviderInterface $fallback): DataProviderRegistry
    {
        $locator = new ServiceLocator([
            RegistryDtoA::class => static fn (): DataProviderInterface => $taggedProvider,
        ]);

        return new DataProviderRegistry($locator, $fallback);
    }
}

/**
 * @internal
 */
final class RegistryDtoA
{
}

/**
 * @internal
 */
final class RegistryDtoB
{
}
