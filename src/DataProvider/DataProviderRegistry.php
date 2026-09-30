<?php

declare(strict_types=1);

namespace LumineAdmin\DataProvider;

use Psr\Container\ContainerInterface;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Routes DataProviderInterface calls to a per-resource-class provider.
 *
 * Built exclusively by DataProviderRegistryPass when at least one service is
 * tagged `lumine_admin.data_provider`. Routing is an EXACT class match on the
 * resource class FQCN — there is no hierarchy walk, so a provider registered
 * for a parent class is never used for a subclass. A resource class with no
 * registered provider falls back to $fallback (the provider DataProviderInterface
 * resolved to before the registry was interposed), or throws if none is
 * available.
 */
final class DataProviderRegistry implements DataProviderInterface, ResetInterface
{
    /** @var array<int, DataProviderInterface> */
    private array $dirty = [];

    public function __construct(
        private readonly ContainerInterface $providers,
        private readonly ?DataProviderInterface $fallback = null,
    ) {}

    public function findCollection(DataQueryInterface $query): iterable
    {
        return $this->providerFor($query->getResourceClass())->findCollection($query);
    }

    public function countCollection(DataQueryInterface $query): int
    {
        return $this->providerFor($query->getResourceClass())->countCollection($query);
    }

    public function findOne(string $resourceClass, mixed $id): ?object
    {
        return $this->providerFor($resourceClass)->findOne($resourceClass, $id);
    }

    public function persist(object $record): void
    {
        $provider = $this->providerFor($record::class);
        $provider->persist($record);
        $this->dirty[spl_object_id($provider)] = $provider;
    }

    public function remove(object $record): void
    {
        $provider = $this->providerFor($record::class);
        $provider->remove($record);
        $this->dirty[spl_object_id($provider)] = $provider;
    }

    /**
     * Flushes every provider that received a persist()/remove() since the
     * last flush(), plus the fallback provider unconditionally.
     *
     * The dirty set alone is not enough: several bundle code paths call
     * $this->dataProvider->flush() without a prior persist()/remove() and
     * rely on the underlying ORM's own unit-of-work change tracking (e.g.
     * Doctrine detecting an in-place property change). This is verified in
     * AdminController for reorder, the edit submit flow, and bulk actions
     * without an explicit EntityManager. If flush() only flushed the dirty
     * set, none of those paths would ever reach the fallback provider and
     * Doctrine edits would silently no-op in a multi-provider application.
     *
     * Tagged providers do not get this treatment: they are flushed only when
     * dirty, never as a blanket flush of every registered backend.
     */
    public function flush(): void
    {
        $toFlush = $this->dirty;
        $this->dirty = [];

        if ($this->fallback !== null) {
            $toFlush[spl_object_id($this->fallback)] = $this->fallback;
        }

        foreach ($toFlush as $provider) {
            $provider->flush();
        }
    }

    /** Drops the dirty set so a request that threw before flush() cannot leak it into the next one under a worker runtime. */
    public function reset(): void
    {
        $this->dirty = [];
    }

    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        return $this->providerFor($resourceClass)->getResourceMetadata($resourceClass);
    }

    private function providerFor(string $resourceClass): DataProviderInterface
    {
        if ($this->providers->has($resourceClass)) {
            /** @var DataProviderInterface */
            return $this->providers->get($resourceClass);
        }

        return $this->fallback ?? throw new \LogicException(sprintf(
            'No data provider registered for "%s" and no fallback data provider is available.',
            $resourceClass,
        ));
    }
}
