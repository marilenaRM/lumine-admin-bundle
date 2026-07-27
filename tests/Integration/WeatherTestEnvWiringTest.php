<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Integration;

use Sensiolabs\LumineAdminBundle\Tests\Application\Weather\OpenMeteoForecastSource;
use Sensiolabs\LumineAdminBundle\Tests\Application\Weather\WeatherDataProvider;
use Sensiolabs\LumineAdminBundle\DataProvider\DataProviderInterface;
use Sensiolabs\LumineAdminBundle\DataProvider\DataProviderRegistry;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Guards the "zero network in tests" wiring: autowiring injects an existing
 * service into a nullable constructor parameter even when its default is null,
 * so OpenMeteoForecastSource must not exist as a service in the test
 * environment at all (it is registered in when@dev/when@prod only).
 */
final class WeatherTestEnvWiringTest extends KernelTestCase
{
    public function testTestEnvironmentKeepsTheDeterministicFallback(): void
    {
        self::bootKernel();

        // WeatherDataProvider is tagged #[AsDataProvider], so DataProviderInterface
        // now resolves to the routing registry, not WeatherDataProvider directly.
        self::assertInstanceOf(DataProviderRegistry::class, self::getContainer()->get(DataProviderInterface::class));

        // The test container exposes private services directly, so the provider
        // itself is fetched by its own id for the reflection assertion below.
        $provider = self::getContainer()->get(WeatherDataProvider::class);
        self::assertInstanceOf(WeatherDataProvider::class, $provider);

        $sourceProperty = new \ReflectionProperty(WeatherDataProvider::class, 'source');
        self::assertNull(
            $sourceProperty->getValue($provider),
            'The live Open-Meteo source must not be wired into WeatherDataProvider in the test environment.',
        );

        self::assertFalse(
            self::getContainer()->has(OpenMeteoForecastSource::class),
            'OpenMeteoForecastSource must not be registered as a service in the test environment.',
        );
    }
}
