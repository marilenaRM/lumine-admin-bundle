<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Tests\Application\Entity\OrderStatus;
use LumineAdmin\Tests\Application\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * BKL-319: an enum case implementing TranslatableInterface is displayed translated wherever the
 * bundle renders an enum label. The test application's OrderStatus and ArticleStatus keep a French
 * label(), so an English page showing "Pending" or "Draft" proves that trans() won over label().
 */
final class TranslatableEnumLabelTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;
    private User $admin;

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
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user", "order", order_item RESTART IDENTITY CASCADE');
        $this->em->clear();

        $this->admin = (new User())
            ->setName('Enum Admin')
            ->setEmail('admin@translatable-enum-test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($this->admin);
        $this->em->flush();

        $this->client->loginUser($this->admin);
    }

    public function testListBadgeShowsTheTranslatedCase(): void
    {
        $order = $this->createPendingOrder();

        $crawler = $this->client->request('GET', '/admin/order');

        self::assertResponseIsSuccessful();
        $row = $crawler->filter(sprintf('tr#row-%d', $order->getId()));
        self::assertCount(1, $row);
        self::assertStringContainsString('Pending', $row->text());
        self::assertStringNotContainsString('En attente', $row->text());
    }

    public function testGroupHeaderShowsTheTranslatedCase(): void
    {
        $this->createPendingOrder();

        $crawler = $this->client->request('GET', '/admin/order?groupBy=status');

        self::assertResponseIsSuccessful();
        $header = $crawler->filter('tr[data-lumine-group-key="pending"]');
        self::assertCount(1, $header);
        self::assertSame('Pending', $header->text());
    }

    public function testDetailPageShowsTheTranslatedCase(): void
    {
        $order = $this->createPendingOrder();

        $crawler = $this->client->request('GET', sprintf('/admin/order/%d', $order->getId()));

        self::assertResponseIsSuccessful();
        $values = implode(' | ', $crawler->filter('dd')->each(static fn (Crawler $dd): string => $dd->text()));
        self::assertStringContainsString('Pending', $values);
        self::assertStringNotContainsString('En attente', $values);
    }

    public function testCsvExportShowsTheTranslatedCase(): void
    {
        $this->createPendingOrder();

        $this->client->request('GET', '/admin/order/export');

        self::assertResponseIsSuccessful();
        $csv = (string) $this->client->getInternalResponse()->getContent();
        self::assertStringContainsString('Pending', $csv);
        self::assertStringNotContainsString('En attente', $csv);
    }

    public function testDashboardFilterOptionShowsTheTranslatedCase(): void
    {
        $crawler = $this->client->request('GET', '/admin/dashboard/ecommerce');

        self::assertResponseIsSuccessful();
        $option = $crawler->filter('select[name="df[order_status]"] option[value="pending"]');
        self::assertCount(1, $option);
        self::assertSame('Pending', $option->text());
    }

    public function testDashboardTableWidgetShowsTheTranslatedCase(): void
    {
        $order = $this->createPendingOrder();

        $crawler = $this->client->request('GET', '/admin/dashboard/ecommerce');

        self::assertResponseIsSuccessful();
        $row = $crawler->filter(sprintf('tr[data-lumine-row-link-url-value="/admin/order/%d"]', $order->getId()));
        self::assertCount(1, $row);
        self::assertStringContainsString('Pending', $row->text());
        self::assertStringNotContainsString('En attente', $row->text());
    }

    public function testListSelectFilterShowsTheTranslatedCase(): void
    {
        $crawler = $this->client->request('GET', '/admin/article');

        self::assertResponseIsSuccessful();
        $option = $crawler->filter('select[data-model="on(change)|filters.status"] option[value="draft"]');
        self::assertCount(1, $option);
        self::assertSame('Draft', $option->text());
    }

    private function createPendingOrder(): Order
    {
        $order = (new Order())->setCustomer($this->admin)->setStatus(OrderStatus::Pending);
        $this->em->persist($order);
        $this->em->flush();

        return $order;
    }
}
