<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;

/*
 * framework.property_info.with_constructor_extractor only exists from Symfony
 * 7.3, which deprecates leaving it unset because the default flips in 8.0.
 * Guard on the version: setting it on 6.4 makes the container throw
 * Unrecognized option "with_constructor_extractor" under
 * "framework.property_info", which would break the 6.4 leg of the CI matrix.
 */
return static function (ContainerConfigurator $container): void {
    if (Kernel::VERSION_ID >= 70300) {
        $container->extension('framework', [
            'property_info' => [
                'with_constructor_extractor' => false,
            ],
        ]);
    }
};
