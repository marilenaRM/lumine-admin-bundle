<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TabLayoutTest extends WebTestCase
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
        $conn = $this->em->getConnection();
        $conn->executeStatement('TRUNCATE TABLE product, "user" RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testNewFormRendersTabDescriptionAndColumnGrid(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', '/admin/product-tab-layout/new');

        $this->assertResponseIsSuccessful();
        $panel = $crawler->filter('[data-lumine-tabs-target="panel"]')->eq(0);
        $panelHtml = $panel->outerHtml();

        self::assertStringContainsString('Fields shown in a two-column grid.', $panelHtml);
        self::assertStringContainsString('grid-cols-2', $panelHtml);
    }

    public function testNewFormRendersSingleColumnStackWhenColumnsNotSet(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', '/admin/product-tab-layout/new');

        $this->assertResponseIsSuccessful();
        $panel = $crawler->filter('[data-lumine-tabs-target="panel"]')->eq(1);
        $panelHtml = $panel->outerHtml();

        self::assertStringNotContainsString('grid-cols', $panelHtml);
        self::assertStringContainsString('space-y-5', $panelHtml);
    }

    private function createAdminUser(): User
    {
        $user = (new User())
            ->setName('Admin')
            ->setEmail('admin@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
