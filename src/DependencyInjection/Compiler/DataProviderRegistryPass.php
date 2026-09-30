<?php

declare(strict_types=1);

namespace LumineAdmin\DependencyInjection\Compiler;

use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\DataProviderRegistry;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Builds the per-resource-class DataProviderInterface routing registry.
 *
 * Two modes, selected by whether any service is tagged `lumine_admin.data_provider`:
 *
 * - Zero tags (the common, mono-provider case): this is a pure BC guard,
 *   identical to the legacy DataProviderPass it replaces. Nothing is
 *   registered or aliased; the existing DataProviderInterface alias/definition
 *   (typically DoctrineOrmDataProvider) is used untouched. Compilation fails
 *   with the same message as before if no implementation is registered at all.
 *
 * - One or more tags: a `class-string => Reference` map is built from the
 *   tags' `for` attributes, wrapped in a lazy ServiceLocator, and the
 *   provider DataProviderInterface currently resolves to (if any) is kept as
 *   the fallback. DataProviderInterface is then re-aliased to
 *   DataProviderRegistry, so none of the ~8 autowired consumers change.
 *
 *   A tag-driven app with no fallback available (no alias/definition existed
 *   for DataProviderInterface before this pass ran) is deliberately ALLOWED:
 *   the registry is built with a null fallback, and only throws a runtime
 *   LogicException if a resource class that was never registered is actually
 *   routed. A fully tag-driven application (every resource DTO-backed, no
 *   Doctrine involved) is a legitimate setup; forcing an artificial fallback
 *   here would be worse than allowing this case.
 *
 * Timing: attribute-driven tags (#[AsDataProvider]) are materialized by
 * Symfony's AttributeAutoconfigurationPass/ResolveInstanceofConditionalsPass
 * at beforeOptimization priority 100, and the app-level services.yaml alias
 * override is resolved before compilation starts — both are visible to this
 * pass at its default priority, exactly as the legacy DataProviderPass relied on.
 */
final class DataProviderRegistryPass implements CompilerPassInterface
{
    public const TAG = 'lumine_admin.data_provider';

    public function process(ContainerBuilder $container): void
    {
        $tagged = $container->findTaggedServiceIds(self::TAG);

        if ($tagged === []) {
            if ($container->hasAlias(DataProviderInterface::class) || $container->hasDefinition(DataProviderInterface::class)) {
                return;
            }

            throw new \LogicException(
                'No DataProviderInterface implementation found. '
                . 'Install doctrine/orm and doctrine/doctrine-bundle, '
                . 'or register a custom service implementing '
                . DataProviderInterface::class . '.'
            );
        }

        $refMap = $this->buildReferenceMap($container, $tagged);

        $fallback = $this->captureFallback($container);

        $definition = new Definition(DataProviderRegistry::class, [
            ServiceLocatorTagPass::register($container, $refMap),
            $fallback,
        ]);
        $definition->setPublic(true);
        // Not autoconfigured: the registry only exists through this pass, so ResetInterface is never auto-tagged.
        $definition->addTag('kernel.reset', ['method' => 'reset']);

        $container->setDefinition(DataProviderRegistry::class, $definition);

        $container->setAlias(DataProviderInterface::class, DataProviderRegistry::class)->setPublic(true);
    }

    /**
     * @param array<string, array<int, array<string, mixed>>> $tagged
     *
     * @return array<class-string, Reference>
     */
    private function buildReferenceMap(ContainerBuilder $container, array $tagged): array
    {
        $refMap = [];

        foreach ($tagged as $id => $tags) {
            $class = $container->getDefinition($id)->getClass();
            $reflection = $class !== null ? $container->getReflectionClass($class, false) : null;

            if ($reflection !== null && !$reflection->implementsInterface(DataProviderInterface::class)) {
                throw new \LogicException(sprintf(
                    'Service "%s" is tagged "%s" but does not implement "%s".',
                    $id,
                    self::TAG,
                    DataProviderInterface::class,
                ));
            }

            foreach ($tags as $attributes) {
                $resourceClass = $attributes['for'] ?? '';

                if (!\is_string($resourceClass) || $resourceClass === '') {
                    throw new \LogicException(sprintf(
                        'Service "%s" is tagged "%s" without a "for" attribute: it must declare the resource class it serves.',
                        $id,
                        self::TAG,
                    ));
                }

                if (isset($refMap[$resourceClass]) && (string) $refMap[$resourceClass] !== $id) {
                    throw new \LogicException(sprintf(
                        'Ambiguous data provider registration for resource class "%s": services "%s" and "%s" are both tagged "%s" for it.',
                        $resourceClass,
                        (string) $refMap[$resourceClass],
                        $id,
                        self::TAG,
                    ));
                }

                $refMap[$resourceClass] = new Reference($id);
            }
        }

        return $refMap;
    }

    private function captureFallback(ContainerBuilder $container): ?Reference
    {
        if ($container->hasAlias(DataProviderInterface::class)) {
            return new Reference((string) $container->getAlias(DataProviderInterface::class));
        }

        if ($container->hasDefinition(DataProviderInterface::class)) {
            // Re-home the definition before setAlias() below overwrites the
            // DataProviderInterface service id with an alias.
            $container->setDefinition('lumine_admin.data_provider.fallback', $container->getDefinition(DataProviderInterface::class));

            return new Reference('lumine_admin.data_provider.fallback');
        }

        return null;
    }
}
