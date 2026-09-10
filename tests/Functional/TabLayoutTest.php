<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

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

    public function testShowPageRendersTabDescription(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $product = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/product-tab-layout/' . $product->getId());

        $this->assertResponseIsSuccessful();
        $panel = $crawler->filter('[data-lumine-tabs-target="panel"]')->eq(0);
        $paragraphs = $panel->filter('p')->each(static fn (Crawler $node): string => trim($node->text()));

        self::assertContains('Fields shown in a two-column grid.', $paragraphs);
    }

    public function testShowPageOmitsDescriptionForTabWithoutOne(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $product = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/product-tab-layout/' . $product->getId());

        $this->assertResponseIsSuccessful();
        $panel = $crawler->filter('[data-lumine-tabs-target="panel"]')->eq(1);
        $paragraphs = $panel->filter('p')->each(static fn (Crawler $node): string => trim($node->text()));

        self::assertNotContains('', $paragraphs, 'A tab without a description must not render an empty description paragraph.');
    }

    /**
     * The detail page renders a `Section` as label/value rows and never honours its column
     * grid — `show.html.twig` contains no `getColumns` reference at all. A `Tab` mirrors that.
     */
    public function testShowPageIgnoresTabColumns(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $product = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/product-tab-layout/' . $product->getId());

        $this->assertResponseIsSuccessful();
        $panel = $crawler->filter('[data-lumine-tabs-target="panel"]')->eq(0);

        self::assertStringNotContainsString('grid-cols', $panel->outerHtml());
    }

    private function createProduct(): Product
    {
        $product = (new Product())
            ->setName('Tabbed product')
            ->setPrice('19.99')
            ->setInStock(true);
        $this->em->persist($product);
        $this->em->flush();

        return $product;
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
