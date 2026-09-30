<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Attribute\AsDataProvider;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\DataProviderRegistry;
use LumineAdmin\DataProvider\DataQueryInterface;
use LumineAdmin\DataProvider\ResourceMetadataInterface;
use LumineAdmin\DependencyInjection\Compiler\DataProviderRegistryPass;
use LumineAdmin\LumineAdminBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Unit tests for {@see DataProviderRegistryPass}: the zero-tag BC guard, the
 * reference-map/fallback-capture logic driving DataProviderRegistry, and an
 * end-to-end proof that #[AsDataProvider] (including its repeatable/variadic
 * form) actually routes through the registry once the bundle wires it up.
 */
final class DataProviderRegistryPassTest extends TestCase
{
    public function testNoTagsWithExistingAliasLeavesItUntouched(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.custom_provider', PassFixtureFallbackProvider::class);
        $container->setAlias(DataProviderInterface::class, 'app.custom_provider');

        (new DataProviderRegistryPass())->process($container);

        self::assertSame('app.custom_provider', (string) $container->getAlias(DataProviderInterface::class));
        self::assertFalse($container->hasDefinition(DataProviderRegistry::class));
    }

    public function testNoTagsAndNothingRegisteredThrowsLegacyLogicException(): void
    {
        $container = new ContainerBuilder();

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('No DataProviderInterface implementation found');

        (new DataProviderRegistryPass())->process($container);
    }

    public function testTaggedProviderWithExistingAliasBuildsRegistryWithOldAliasTargetAsFallback(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.old_provider', PassFixtureFallbackProvider::class);
        $container->setAlias(DataProviderInterface::class, 'app.old_provider');

        $container->register('app.alpha_provider', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        (new DataProviderRegistryPass())->process($container);

        self::assertTrue($container->hasDefinition(DataProviderRegistry::class));

        $alias = $container->getAlias(DataProviderInterface::class);
        self::assertSame(DataProviderRegistry::class, (string) $alias);
        self::assertTrue($alias->isPublic());

        $fallbackArgument = $container->getDefinition(DataProviderRegistry::class)->getArgument(1);
        self::assertInstanceOf(Reference::class, $fallbackArgument);
        self::assertSame('app.old_provider', (string) $fallbackArgument);
    }

    public function testRegistryDefinitionIsTaggedKernelReset(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.alpha_provider', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        (new DataProviderRegistryPass())->process($container);

        self::assertSame(
            [['method' => 'reset']],
            $container->getDefinition(DataProviderRegistry::class)->getTag('kernel.reset'),
        );
    }

    public function testTaggedProviderWithInterfaceDefinitionReHomesItAsFallback(): void
    {
        $container = new ContainerBuilder();
        // DataProviderInterface registered as a concrete definition under the
        // interface id (not an alias): setAlias() below would erase it, so the
        // pass must re-home it before capturing it as the fallback.
        $container->register(DataProviderInterface::class, PassFixtureFallbackProvider::class);

        $container->register('app.alpha_provider', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        (new DataProviderRegistryPass())->process($container);

        $alias = $container->getAlias(DataProviderInterface::class);
        self::assertSame(DataProviderRegistry::class, (string) $alias);

        self::assertTrue($container->hasDefinition('lumine_admin.data_provider.fallback'));
        self::assertSame(
            PassFixtureFallbackProvider::class,
            $container->getDefinition('lumine_admin.data_provider.fallback')->getClass(),
        );

        $fallbackArgument = $container->getDefinition(DataProviderRegistry::class)->getArgument(1);
        self::assertInstanceOf(Reference::class, $fallbackArgument);
        self::assertSame('lumine_admin.data_provider.fallback', (string) $fallbackArgument);
    }

    public function testTwoDifferentServicesTaggedForSameClassThrowsAmbiguousLogicException(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.alpha_provider_one', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);
        $container->register('app.alpha_provider_two', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Ambiguous');
        $this->expectExceptionMessage(PassFixtureAlphaDto::class);

        (new DataProviderRegistryPass())->process($container);
    }

    public function testTagMissingForAttributeThrowsLogicExceptionNamingTheService(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.alpha_provider', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('app.alpha_provider');

        (new DataProviderRegistryPass())->process($container);
    }

    public function testTaggedServiceNotImplementingInterfaceThrowsLogicException(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.not_a_provider', \stdClass::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('app.not_a_provider');
        $this->expectExceptionMessage(DataProviderInterface::class);

        (new DataProviderRegistryPass())->process($container);
    }

    public function testTaggedProvidersWithNoAliasOrDefinitionRegistersRegistryWithNullFallback(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.alpha_provider', PassFixtureAlphaProvider::class)
            ->addTag(DataProviderRegistryPass::TAG, ['for' => PassFixtureAlphaDto::class]);

        (new DataProviderRegistryPass())->process($container);

        self::assertTrue($container->hasDefinition(DataProviderRegistry::class));
        self::assertNull($container->getDefinition(DataProviderRegistry::class)->getArgument(1));
    }

    /**
     * End-to-end proof, exercising the real bundle wiring: LumineAdminBundle::build()
     * registers the #[AsDataProvider] attribute autoconfiguration and
     * DataProviderRegistryPass; compiling then confirms two DISTINCT tagged
     * providers (a second dummy provider besides Weather, per the acceptance
     * criteria) each serve their own resource class, an unmapped class falls
     * back, and the repeatable/variadic attribute form routes both of its
     * declared classes to the same provider.
     */
    public function testAttributeAutoconfigurationRoutesMultipleProvidersThroughTheCompiledRegistry(): void
    {
        $container = new ContainerBuilder();

        (new LumineAdminBundle())->build($container);

        $container->register(PassFixtureFallbackProvider::class)
            ->setPublic(true);
        $container->setAlias(DataProviderInterface::class, PassFixtureFallbackProvider::class)
            ->setPublic(true);

        $container->register(PassFixtureAlphaProvider::class)
            ->setAutoconfigured(true)
            ->setPublic(true);
        $container->register(PassFixtureBetaProvider::class)
            ->setAutoconfigured(true)
            ->setPublic(true);

        $container->compile();

        self::assertSame(DataProviderRegistry::class, (string) $container->getAlias(DataProviderInterface::class));

        /** @var DataProviderRegistry $registry */
        $registry = $container->get(DataProviderInterface::class);

        $alpha = $registry->findOne(PassFixtureAlphaDto::class, 1);
        self::assertInstanceOf(PassFixtureAlphaDto::class, $alpha);

        $beta = $registry->findOne(PassFixtureBetaDto::class, 1);
        self::assertInstanceOf(PassFixtureBetaDto::class, $beta);

        $unmapped = $registry->findOne(PassFixtureUnmappedDto::class, 1);
        self::assertInstanceOf(PassFixtureUnmappedDto::class, $unmapped);

        // Repeatable/variadic: PassFixtureBetaProvider is also tagged for
        // PassFixtureGammaDto::class via #[AsDataProvider(BetaDto, GammaDto)],
        // so both classes must route to the SAME provider instance.
        $gamma = $registry->findOne(PassFixtureGammaDto::class, 1);
        self::assertInstanceOf(PassFixtureGammaDto::class, $gamma);

        $betaProvider = $container->get(PassFixtureBetaProvider::class);
        self::assertSame(
            [PassFixtureBetaDto::class, PassFixtureGammaDto::class],
            $betaProvider->calls,
            'Both classes declared on the repeatable attribute must route to the same provider.',
        );
    }
}

/**
 * @internal
 */
final class PassFixtureAlphaDto
{
}

/**
 * @internal
 */
final class PassFixtureBetaDto
{
}

/**
 * @internal
 */
final class PassFixtureGammaDto
{
}

/**
 * @internal
 */
final class PassFixtureUnmappedDto
{
}

/**
 * @internal
 */
#[AsDataProvider(PassFixtureAlphaDto::class)]
final class PassFixtureAlphaProvider implements DataProviderInterface
{
    /** @var list<string> */
    public array $calls = [];

    public function findCollection(DataQueryInterface $query): iterable
    {
        return [];
    }

    public function countCollection(DataQueryInterface $query): int
    {
        return 0;
    }

    public function findOne(string $resourceClass, mixed $id): ?object
    {
        $this->calls[] = $resourceClass;

        return new PassFixtureAlphaDto();
    }

    public function persist(object $record): void
    {
    }

    public function remove(object $record): void
    {
    }

    public function flush(): void
    {
    }

    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        throw new \LogicException('Not needed by this fixture.');
    }
}

/**
 * @internal
 */
#[AsDataProvider(PassFixtureBetaDto::class, PassFixtureGammaDto::class)]
final class PassFixtureBetaProvider implements DataProviderInterface
{
    /** @var list<string> */
    public array $calls = [];

    public function findCollection(DataQueryInterface $query): iterable
    {
        return [];
    }

    public function countCollection(DataQueryInterface $query): int
    {
        return 0;
    }

    public function findOne(string $resourceClass, mixed $id): ?object
    {
        $this->calls[] = $resourceClass;

        return match ($resourceClass) {
            PassFixtureBetaDto::class => new PassFixtureBetaDto(),
            PassFixtureGammaDto::class => new PassFixtureGammaDto(),
            default => throw new \InvalidArgumentException($resourceClass),
        };
    }

    public function persist(object $record): void
    {
    }

    public function remove(object $record): void
    {
    }

    public function flush(): void
    {
    }

    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        throw new \LogicException('Not needed by this fixture.');
    }
}

/**
 * @internal
 */
final class PassFixtureFallbackProvider implements DataProviderInterface
{
    /** @var list<string> */
    public array $calls = [];

    public function findCollection(DataQueryInterface $query): iterable
    {
        return [];
    }

    public function countCollection(DataQueryInterface $query): int
    {
        return 0;
    }

    public function findOne(string $resourceClass, mixed $id): ?object
    {
        $this->calls[] = $resourceClass;

        return new PassFixtureUnmappedDto();
    }

    public function persist(object $record): void
    {
    }

    public function remove(object $record): void
    {
    }

    public function flush(): void
    {
    }

    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        throw new \LogicException('Not needed by this fixture.');
    }
}
