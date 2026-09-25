<?php

declare(strict_types=1);

namespace LumineAdmin\Registry;

use LumineAdmin\Resource\AbstractResource;

interface ResourceRegistryInterface
{
    /** @return AbstractResource[] */
    public function all(): array;

    public function getBySlug(string $slug): AbstractResource;

    public function has(string $slug): bool;

    /** @param class-string $class */
    public function getByClass(string $class): ?AbstractResource;

    /** @param class-string $entityClass */
    public function findByEntityClass(string $entityClass): ?AbstractResource;
}
