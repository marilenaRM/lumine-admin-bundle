<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/*
 * Proxy settings that only apply to doctrine-bundle 2.x. Version 3.0 removed
 * auto_generate_proxy_classes (ORM proxies are gone, replaced by PHP native
 * lazy objects) and 3.1 deprecated enable_native_lazy_objects, which is now
 * always on. Setting either one there errors or warns, and the CI matrix runs
 * doctrine-bundle 3 on the Symfony 8 leg.
 *
 * enable_native_lazy_objects additionally needs PHP 8.4: on 8.3 the resolved
 * dependencies still ship the LazyGhost trait, and doctrine-bundle throws
 * "Using native lazy objects requires PHP 8.4 or higher".
 */
return static function (ContainerConfigurator $container): void {
    $doctrineBundle = InstalledVersions::getVersion('doctrine/doctrine-bundle');

    if (null === $doctrineBundle || version_compare($doctrineBundle, '3.0', '>=')) {
        return;
    }

    $orm = ['auto_generate_proxy_classes' => true];

    if (\PHP_VERSION_ID >= 80400) {
        $orm['enable_native_lazy_objects'] = true;
    }

    $container->extension('doctrine', ['orm' => $orm]);
};
