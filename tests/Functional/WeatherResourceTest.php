<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Functional;

use Sensiolabs\LumineAdminBundle\DataProvider\DataProviderInterface;
use Sensiolabs\LumineAdminBundle\DataProvider\DataProviderRegistry;
use Sensiolabs\LumineAdminBundle\Tests\Application\Admin\WeatherResource;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\User;
use Sensiolabs\LumineAdminBundle\Tests\Application\Weather\WeatherDataProvider;
use Sensiolabs\LumineAdminBundle\Tests\Application\Weather\WeatherForecast;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Functional tests for BKL-229 — WeatherForecast DTO resource with custom DataProvider.
 */
final class WeatherResourceTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;

    public static function setUpBeforeClass(): void
    {
        static::bootKernel();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $em->getConnection();
        $conn->executeStatement('DROP SCHEMA IF EXISTS public CASCADE');
        $conn->executeStatement('CREATE SCHEMA public');
        $conn->executeStatement('GRANT ALL ON SCHEMA public TO PUBLIC');
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());
        static::ensureKernelShutdown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user" RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testCountDataCollectionCountsForecastsThroughTheInterposedRegistry(): void
    {
        // Regression (BKL-277): once the per-resource registry is interposed, the
        // resource is injected the DataProviderRegistry, not the concrete
        // WeatherDataProvider. countDataCollection() must route through the provider
        // interface (a neutral GenericDataQuery) instead of shortcutting on
        // `instanceof WeatherDataProvider`, which silently returned 0 and zeroed the
        // Weather dashboard stat (AdminController::dashboard).
        $provider = static::getContainer()->get(DataProviderInterface::class);
        self::assertInstanceOf(DataProviderRegistry::class, $provider);

        $resource = new WeatherResource();
        $resource->setDataProvider($provider);

        self::assertSame(WeatherDataProvider::FORECAST_HORIZON_DAYS * 10, $resource->countDataCollection());
    }

    public function testWeatherDashboardIsAccessible(): void
    {
        $this->loginAdmin();
        $this->client->request('GET', '/admin/dashboard/weather');
        $this->assertResponseIsSuccessful();
    }

    public function testWeatherDashboardRequiresAuth(): void
    {
        $this->client->request('GET', '/admin/dashboard/weather');
        $this->assertResponseRedirects();
    }

    public function testWeatherForecastListIsAccessible(): void
    {
        $this->loginAdmin();
        $this->client->request('GET', '/admin/weatherforecast');
        $this->assertResponseIsSuccessful();
        // The enriched fixtures (BKL-263) include cities from multiple countries;
        // assert two that appear on the first list page (default id DESC order).
        $this->assertSelectorTextContains('body', 'Athens');
        $this->assertSelectorTextContains('body', 'Lisbon');
    }

    public function testWeatherForecastShowIsAccessible(): void
    {
        $this->loginAdmin();
        $this->client->request('GET', '/admin/weatherforecast/1');
        $this->assertResponseIsSuccessful();
    }

    /**
     * BKL-288 — the write actions are gated by the action set, not merely hidden.
     *
     * These previously asserted a plain GET returned 200, which they did: the form
     * layer can READ an immutable DTO, so both screens rendered. The write itself
     * was never exercised, so the NoSuchPropertyException on POST stayed invisible.
     * Each verb is asserted here so re-adding CreateAction or EditAction fails
     * instead of shipping a 500. The 'delete submit' case is a guard rather than a
     * regression detector: with DeleteAction configured it still answers 403, from
     * the CSRF check instead of the action check — re-adding DeleteAction is caught
     * by testWeatherForecastIsImmutableSoWriteActionsStayOff, not by this test.
     *
     * @dataProvider writeEndpointProvider
     */
    public function testWeatherForecastWriteEndpointsAreRefused(string $method, string $url): void
    {
        $this->loginAdmin();
        $this->client->request($method, $url);

        self::assertSame(
            Response::HTTP_FORBIDDEN,
            $this->client->getResponse()->getStatusCode(),
            sprintf('%s %s must be refused by the action set.', $method, $url),
        );
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function writeEndpointProvider(): iterable
    {
        yield 'create form' => ['GET', '/admin/weatherforecast/new'];
        yield 'create submit' => ['POST', '/admin/weatherforecast/new'];
        yield 'edit form' => ['GET', '/admin/weatherforecast/2/edit'];
        yield 'edit submit' => ['POST', '/admin/weatherforecast/2/edit'];
        yield 'delete submit' => ['POST', '/admin/weatherforecast/20/delete'];
    }

    /**
     * BKL-288 — a removal through the provider does NOT survive the request.
     *
     * This is the reason DeleteAction cannot be exposed: WeatherDataProvider holds
     * its dataset in a per-request property (`private ?array $forecasts`) fed by the
     * Open-Meteo source, and its own flush() is a documented no-op. The delete
     * endpoint therefore answered 302 to the list — indistinguishable from a real
     * delete — while the row reappeared on the very next page load.
     *
     * Asserted against the provider directly rather than through the HTTP endpoint:
     * AdminController::delete() refuses an unconfigured action (line 759) and an
     * invalid CSRF token (line 761) with the same 403, so an endpoint-level
     * assertion answers 403 whether or not DeleteAction is configured and would
     * prove nothing about persistence.
     */
    public function testForecastRemovalDoesNotSurviveTheRequest(): void
    {
        $this->loginAdmin();

        // A first request must happen before the mutation: KernelBrowser only reboots
        // the kernel once a request has been performed (KernelBrowser::doRequest),
        // so mutating beforehand would leak into the very request meant to be fresh.
        $this->client->request('GET', '/admin/weatherforecast/20');
        $this->assertResponseIsSuccessful();

        $provider = static::getContainer()->get(DataProviderInterface::class);
        self::assertInstanceOf(DataProviderInterface::class, $provider);

        $forecast = $provider->findOne(WeatherForecast::class, 20);
        self::assertInstanceOf(WeatherForecast::class, $forecast);

        $provider->remove($forecast);
        $provider->flush();
        self::assertNull(
            $provider->findOne(WeatherForecast::class, 20),
            'remove() must take effect within the request that issued it.',
        );

        // Next request reboots the kernel, hence a fresh provider: the row is back.
        $this->client->request('GET', '/admin/weatherforecast/20');
        $this->assertResponseIsSuccessful();
        // ids 15-21 are the Madrid horizon (7 days x 10 cities, see buildInitialForecasts()).
        $this->assertSelectorTextContains('body', 'Madrid');
    }

    /**
     * BKL-288 — pins the reason the action set is read-only.
     *
     * WeatherForecast is an immutable DTO, so PropertyAccess cannot write it back
     * on submit. If someone makes it mutable, this test fails and points at the
     * action set as the thing to reconsider — rather than the mutation silently
     * re-enabling a write path the provider still cannot persist.
     */
    public function testWeatherForecastIsImmutableSoWriteActionsStayOff(): void
    {
        $constructor = (new \ReflectionClass(WeatherForecast::class))->getConstructor();
        self::assertNotNull($constructor);

        foreach ($constructor->getParameters() as $parameter) {
            self::assertTrue(
                $parameter->isPromoted(),
                sprintf('Expected "%s" to be a promoted property.', $parameter->getName()),
            );
        }

        foreach ((new \ReflectionClass(WeatherForecast::class))->getProperties() as $property) {
            self::assertTrue(
                $property->isReadOnly(),
                sprintf('Property "%s" is writable — revisit WeatherResource::configureActions().', $property->getName()),
            );
        }

        self::assertSame(
            ['show'],
            array_keys((new WeatherResource())->configureActions()->all()),
            'WeatherForecast is immutable and provider-backed by a read-only API: show only.',
        );
    }

    public function testWeatherForecastSelectFilterByCondition(): void
    {
        $this->loginAdmin();
        $this->client->request('GET', '/admin/weatherforecast', ['filters' => ['condition' => 'Sunny']]);
        $this->assertResponseIsSuccessful();
    }

    // --- Helpers ---

    private function loginAdmin(): void
    {
        $this->client->loginUser($this->createAdminUser());
    }

    private function createAdminUser(
        string $email = 'admin@weather-test.com',
        array $roles = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'],
    ): User {
        $user = (new User())
            ->setName('Admin')
            ->setEmail($email)
            ->setRoles($roles)
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
