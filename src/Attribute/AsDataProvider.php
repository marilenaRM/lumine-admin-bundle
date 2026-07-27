<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Attribute;

/**
 * Declares which resource classes a DataProviderInterface implementation serves.
 *
 * Repeatable and variadic: a single service can be tagged for one or several
 * resource classes, either by stacking the attribute or by passing several
 * class-strings to one instance. DataProviderRegistryPass translates each
 * declared class into a `lumine_admin.data_provider` tag with a `for`
 * attribute, which DataProviderRegistry uses to route calls to the right
 * provider.
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::IS_REPEATABLE)]
final class AsDataProvider
{
    /** @var non-empty-list<class-string> */
    public readonly array $classes;

    public function __construct(string ...$classes)
    {
        if ($classes === []) {
            throw new \InvalidArgumentException('#[AsDataProvider] requires at least one resource class.');
        }

        $this->classes = array_values($classes);
    }
}
