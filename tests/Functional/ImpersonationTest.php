<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Security\Core\Authentication\Token\SwitchUserToken;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * Tests the impersonation (switch_user) UI in the admin sidebar.
 * Uses environment "test_impersonation" (packages/test_impersonation/lumine_admin.yaml → impersonation.enabled: true).
 * The environment also sets switch_user: true on the main firewall (packages/test_impersonation/security.yaml).
 * Environment "test_impersonation_custom_parameter" sets switch_user.parameter: _impersonate on the main firewall (packages/test_impersonation_custom_parameter/security.yaml).
 * The default "test" environment (no switch_user on main) renders an impersonation on a firewall without switch_user.
 */
final class ImpersonationTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;

    public static function setUpBeforeClass(): void
    {
        static::bootKernel(['environment' => 'test_impersonation']);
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
        $this->client = static::createClient(['environment' => 'test_impersonation']);
        $this->client->disableReboot();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $this->em->getConnection();
        $conn->executeStatement('TRUNCATE TABLE "user" RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testSwitchUserFormIsVisibleForAllowedRole(): void
    {
        $superAdmin = $this->createUser('Super Admin', 'super-impersonate@test.com', ['ROLE_ADMIN', 'ROLE_ALLOWED_TO_SWITCH']);

        $this->client->loginUser($superAdmin);
        $crawler = $this->client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('input[name="_switch_user"]');
        $this->assertSelectorExists('form[method="get"] input[name="_switch_user"]');
    }

    public function testSwitchUserFormIsHiddenWithoutAllowedRole(): void
    {
        $admin = $this->createUser('Admin', 'admin-no-switch@test.com', ['ROLE_ADMIN']);

        $this->client->loginUser($admin);
        $crawler = $this->client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('input[name="_switch_user"]');
    }

    public function testRealSwitchShowsActiveBannerAndExitLinkRestoresOriginalUser(): void
    {
        $switcher = $this->createUser('Switcher', 'switcher@test.com', ['ROLE_ADMIN', 'ROLE_ALLOWED_TO_SWITCH']);
        $this->createUser('Target', 'target@test.com', ['ROLE_ADMIN']);

        $this->client->loginUser($switcher);
        $this->client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('#lumine-sidebar input[name="_switch_user"]');
        $this->assertSelectorNotExists('#lumine-sidebar a[href*="_switch_user=_exit"]');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'switcher@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'target@test.com');

        $this->client->request('GET', '/admin?_switch_user=target@test.com');
        $this->assertResponseRedirects('/admin');
        $crawler = $this->client->followRedirect();
        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('#lumine-sidebar a[href*="_switch_user=_exit"]');
        $this->assertSelectorTextContains('#lumine-sidebar a[href*="_switch_user=_exit"]', 'Exit impersonation');
        $this->assertSelectorTextContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorNotExists('#lumine-sidebar input[name="_switch_user"]');
        $this->assertSelectorTextContains('#lumine-sidebar', 'target@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'switcher@test.com');

        $this->client->click($crawler->filter('#lumine-sidebar a[href*="_switch_user=_exit"]')->link());
        $this->assertResponseRedirects('/admin');
        $this->client->followRedirect();
        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('#lumine-sidebar input[name="_switch_user"]');
        $this->assertSelectorNotExists('#lumine-sidebar a[href*="_switch_user=_exit"]');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'switcher@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'target@test.com');
    }

    public function testCustomSwitchUserParameterDrivesTheSwitchFormAndTheExitLink(): void
    {
        static::ensureKernelShutdown();
        $client = static::createClient(['environment' => 'test_impersonation_custom_parameter']);
        $client->disableReboot();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);

        $switcher = $this->createUser('Custom Switcher', 'custom-switcher@test.com', ['ROLE_ADMIN', 'ROLE_ALLOWED_TO_SWITCH']);
        $this->createUser('Custom Target', 'custom-target@test.com', ['ROLE_ADMIN']);

        $client->loginUser($switcher);
        $crawler = $client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('#lumine-sidebar form[method="get"] input[name="_impersonate"]');
        $this->assertSelectorNotExists('#lumine-sidebar input[name="_switch_user"]');
        self::assertStringNotContainsString('_switch_user', (string) $client->getResponse()->getContent());
        $this->assertSelectorNotExists('#lumine-sidebar a[href*="_impersonate=_exit"]');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'custom-switcher@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'custom-target@test.com');

        $client->submit(
            $crawler->filter('#lumine-sidebar form[method="get"]')->form(),
            ['_impersonate' => 'custom-target@test.com'],
        );
        $this->assertResponseRedirects('/admin');
        $crawler = $client->followRedirect();
        $this->assertResponseIsSuccessful();

        $this->assertSelectorTextContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'custom-target@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'custom-switcher@test.com');
        $this->assertSelectorExists('#lumine-sidebar a[href*="_impersonate=_exit"]');
        $this->assertSelectorTextContains('#lumine-sidebar a[href*="_impersonate=_exit"]', 'Exit impersonation');
        $this->assertSelectorNotExists('#lumine-sidebar input[name="_impersonate"]');
        self::assertStringNotContainsString('_switch_user', (string) $client->getResponse()->getContent());

        $client->click($crawler->filter('#lumine-sidebar a[href*="_impersonate=_exit"]')->link());
        $this->assertResponseRedirects('/admin');
        $client->followRedirect();
        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('#lumine-sidebar input[name="_impersonate"]');
        $this->assertSelectorNotExists('#lumine-sidebar a[href*="_impersonate=_exit"]');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'custom-switcher@test.com');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'custom-target@test.com');
    }

    public function testSwitchUserFormIsHiddenWhenImpersonationDisabled(): void
    {
        // Use default "test" environment (impersonation.enabled defaults to false)
        static::ensureKernelShutdown();
        $client = static::createClient();
        $superAdmin = $this->createUser('Super Admin2', 'super-disabled@test.com', ['ROLE_ADMIN', 'ROLE_ALLOWED_TO_SWITCH']);

        $client->loginUser($superAdmin);
        $client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $client->getResponse(); // ensure response is available
        $content = (string) $client->getResponse()->getContent();
        self::assertStringNotContainsString('_switch_user', $content);
    }

    public function testImpersonationOnAFirewallWithoutSwitchUserShowsTheBannerWithoutExitLink(): void
    {
        static::ensureKernelShutdown();
        $client = static::createClient();
        $client->disableReboot();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);

        $switcher = $this->createUser('Context Switcher', 'switcher-no-switch-user@test.com', ['ROLE_ADMIN', 'ROLE_ALLOWED_TO_SWITCH']);
        $target = $this->createUser('Context Target', 'target-no-switch-user@test.com', ['ROLE_ADMIN']);

        // A SwitchUserToken on a firewall without switch_user, as a shared context produces
        $original = new UsernamePasswordToken($switcher, 'main', $switcher->getRoles());
        $roles = $target->getRoles();
        // Symfony 6.4's switch_user listener adds this role, and its ContextListener drops a token that lacks it
        if (Kernel::VERSION_ID < 70000) {
            $roles[] = 'ROLE_PREVIOUS_ADMIN';
        }
        $token = new SwitchUserToken($target, 'main', $roles, $original);

        $session = static::getContainer()->get('session.factory')->createSession();
        $session->set('_security_main', serialize($token));
        $session->save();
        $client->getCookieJar()->set(new Cookie($session->getName(), $session->getId()));

        $client->request('GET', '/admin');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('#lumine-sidebar', 'Impersonating');
        $this->assertSelectorTextContains('#lumine-sidebar', 'target-no-switch-user@test.com');
        $this->assertSelectorNotExists('#lumine-sidebar a[href*="_exit"]');
        $this->assertSelectorTextNotContains('#lumine-sidebar', 'Exit impersonation');
    }

    private function createUser(string $name, string $email, array $roles): User
    {
        $user = (new User())
            ->setName($name)
            ->setEmail($email)
            ->setRoles($roles)
            ->setPassword('password');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
