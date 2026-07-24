<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/*
 * On PHP 8.4 the resolved dependencies (Symfony 8 / var-exporter 8) drop the
 * LazyGhost trait, so Doctrine ORM must use PHP 8.4 native lazy objects for its
 * entity proxies. doctrine-bundle does not turn them on by itself. Guard on the
 * PHP version: enabling this on PHP < 8.4 makes doctrine-bundle throw
 * "Using native lazy objects requires PHP 8.4 or higher", which would break the
 * PHP 8.3 leg of the CI matrix.
 */
return static function (ContainerConfigurator $container): void {
    if (\PHP_VERSION_ID >= 80400) {
        $container->extension('doctrine', [
            'orm' => [
                'enable_native_lazy_objects' => true,
            ],
        ]);
    }
};
