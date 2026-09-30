<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * BKL-378: the sidebar is memoised on a shared service, so a long-running
 * worker (FrankenPHP, RoadRunner) must clear it between requests. A client with
 * disableReboot() keeps one kernel and container across requests; Kernel::boot()
 * then calls services_resetter->reset(), exactly like a worker runtime does.
 */
final class NavigationWorkerResetTest extends WebTestCase
{
    private const PRIVATE_ENTRY = 'a[href="/admin/private-product"]';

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

    public function testSidebarOfAPreviousSuperAdminDoesNotLeakToARegularAdmin(): void
    {
        $this->client->disableReboot();

        $this->client->loginUser($this->createAdminUser('super@nav-worker-reset.test', ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN']));
        $this->client->request('GET', '/admin/product');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists(self::PRIVATE_ENTRY);

        $this->client->loginUser($this->createAdminUser('regular@nav-worker-reset.test', ['ROLE_ADMIN']));
        $this->client->request('GET', '/admin/product');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists(self::PRIVATE_ENTRY);
    }

    public function testSidebarOfAPreviousRegularAdminDoesNotHideEntriesFromASuperAdmin(): void
    {
        $this->client->disableReboot();

        $this->client->loginUser($this->createAdminUser('regular@nav-worker-reset.test', ['ROLE_ADMIN']));
        $this->client->request('GET', '/admin/product');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists(self::PRIVATE_ENTRY);

        $this->client->loginUser($this->createAdminUser('super@nav-worker-reset.test', ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN']));
        $this->client->request('GET', '/admin/product');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists(self::PRIVATE_ENTRY);
    }

    /** @param list<string> $roles */
    private function createAdminUser(string $email, array $roles): User
    {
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
