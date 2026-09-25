<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Controller\LocaleController;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LocaleControllerTest extends WebTestCase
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
        $this->client->disableReboot();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $this->em->getConnection();
        $conn->executeStatement('TRUNCATE TABLE "user" RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testSwitchToValidLocaleRedirectsToDashboard(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin Locale', 'locale-admin@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'fr',
            '_locale_token' => $token,
        ]);

        $this->assertResponseRedirects('/admin');
    }

    public function testSwitchToValidLocaleWithTargetRedirectsToTarget(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin Target', 'locale-target@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'fr',
            '_locale_token' => $token,
            'target' => '/admin/product',
        ]);

        $this->assertResponseRedirects('/admin/product');
    }

    public function testSwitchLocaleWithoutTargetIgnoresRefererAndFallsBackToDashboard(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin NoTarget', 'locale-notarget@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'en',
            '_locale_token' => $token,
        ], [], ['HTTP_REFERER' => '/admin/article']);

        // The Referer fallback was removed — no target means the dashboard, never the Referer.
        $this->assertResponseRedirects('/admin');
    }

    public function testSwitchLocaleIgnoresExternalReferer(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin External', 'locale-external@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'en',
            '_locale_token' => $token,
        ], [], ['HTTP_REFERER' => 'https://evil.example.com/steal']);

        // Referer is never read at all — falls back to dashboard regardless of its value
        $this->assertResponseRedirects('/admin');
    }

    public function testSwitchLocaleIgnoresProtocolRelativeTarget(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin ProtoRel', 'locale-protorel@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'en',
            '_locale_token' => $token,
            'target' => '//evil.example.com/steal',
        ]);

        // Protocol-relative target is rejected — falls back to dashboard
        $this->assertResponseRedirects('/admin');
    }

    #[DataProvider('unsafeTargetProvider')]
    public function testSwitchLocaleIgnoresUnsafeTarget(string $target): void
    {
        $email = 'locale-unsafe-' . md5($target) . '@test.com';
        $this->client->loginUser($this->createAdminUser('Admin Unsafe', $email));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'en',
            '_locale_token' => $token,
            'target' => $target,
        ]);

        // Unsafe target is rejected — falls back to dashboard
        $this->assertResponseRedirects('/admin');
    }

    public static function unsafeTargetProvider(): array
    {
        return [
            'leading backslash' => ['/\evil.example.com'],
            'tab before second slash' => ["/\t/evil.example.com"],
            'newline before second slash' => ["/\n/evil.example.com"],
            'double backslash unc' => ['\\\\evil.example.com'],
            'space before second slash' => ['/ /evil.example.com'],
        ];
    }

    public function testSwitchToInvalidLocaleThrowsBadRequest(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin Invalid', 'locale-invalid@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'de',
            '_locale_token' => $token,
        ]);

        $this->assertResponseStatusCodeSame(400);
    }

    public function testSwitchLocaleWithInvalidCsrfTokenIsRejected(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin CSRF', 'locale-csrf@test.com'));
        // Establish session without injecting a valid token
        $this->client->request('GET', '/admin');

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'fr',
            '_locale_token' => 'invalid-token',
        ]);

        $this->assertResponseStatusCodeSame(403);
    }

    public function testSwitchLocaleRequiresAuthentication(): void
    {
        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'fr',
            '_locale_token' => 'any',
        ]);

        $this->assertResponseRedirects();
        $location = (string) $this->client->getResponse()->headers->get('location');
        $this->assertStringContainsString('/login', $location);
    }

    public function testSwitchLocaleStoresLocaleInSession(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin Session', 'locale-session@test.com'));
        $token = $this->establishSessionAndGetCsrfToken();

        $this->client->request('POST', '/admin/_locale', [
            'locale' => 'fr',
            '_locale_token' => $token,
        ]);

        $this->assertResponseRedirects('/admin');

        $session = $this->client->getRequest()->getSession();
        $this->assertSame('fr', $session->get(LocaleController::SESSION_KEY));
    }

    private function createAdminUser(string $name = 'Admin', string $email = 'admin@test.com'): User
    {
        $user = (new User())
            ->setName($name)
            ->setEmail($email)
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    /**
     * Makes an authenticated GET request to establish a session, then injects
     * a known CSRF token into that session and returns it.
     */
    private function establishSessionAndGetCsrfToken(): string
    {
        $this->client->request('GET', '/admin');
        $this->assertResponseIsSuccessful();

        $session = $this->client->getRequest()->getSession();
        $csrfToken = 'test_locale_switch_token';
        $session->set('_csrf/lumine_admin_locale_switch', $csrfToken);
        $session->save();

        return $csrfToken;
    }
}
