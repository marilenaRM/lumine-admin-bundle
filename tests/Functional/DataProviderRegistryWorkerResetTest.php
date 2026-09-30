<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\DataProvider\DataProviderRegistry;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Application\Task\Task;
use LumineAdmin\Tests\Application\Task\TaskDataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * BKL-387: the registry's dirty set lives on a shared service, so a long-running
 * worker (FrankenPHP, RoadRunner) must clear it between requests. A client with
 * disableReboot() keeps one kernel and container across requests; Kernel::boot()
 * then calls services_resetter->reset(), exactly like a worker runtime does.
 */
final class DataProviderRegistryWorkerResetTest extends WebTestCase
{
    private KernelBrowser $client;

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
        TaskDataProvider::resetForTests();
        $this->client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->getConnection()->executeStatement('TRUNCATE TABLE "user" RESTART IDENTITY CASCADE');
        $em->clear();

        $user = (new User())
            ->setName('Admin')
            ->setEmail('admin@registry-worker-reset.test')
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword('admin');
        $em->persist($user);
        $em->flush();
        $this->client->loginUser($user);
    }

    public function testDirtySetOfARequestThatThrewDoesNotLeakToTheNextRequest(): void
    {
        $this->client->disableReboot();

        $this->client->request('GET', '/admin/task');
        $this->assertResponseIsSuccessful();

        // Simulates a request that persisted, then threw before reaching flush().
        $registry = static::getContainer()->get(DataProviderRegistry::class);
        $registry->persist($this->newTask());

        $this->client->request('GET', '/admin/task');
        $this->assertResponseIsSuccessful();

        $registry->flush();

        self::assertSame(0, TaskDataProvider::flushCount());
    }

    public function testFlushReachesTheTaggedProviderWhenNoRequestSeparatesItFromPersist(): void
    {
        $registry = static::getContainer()->get(DataProviderRegistry::class);
        $registry->persist($this->newTask());
        $registry->flush();

        self::assertSame(1, TaskDataProvider::flushCount());
    }

    private function newTask(): Task
    {
        $task = new Task();
        $task->title = 'Left dirty by a failed request';

        return $task;
    }
}
