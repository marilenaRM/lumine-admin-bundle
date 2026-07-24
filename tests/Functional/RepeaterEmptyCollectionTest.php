<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\Order;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\OrderStatus;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Regression coverage for an empty RepeaterField collection.
 *
 * A RepeaterField renders its CollectionType by hand. An empty collection has no
 * children, so Symfony's FormView::isRendered() never flags it as rendered and
 * form_end()/form_rest() would dump an orphan `<label>` + `<div id="..._items">`
 * below the form. Editing an order that has no items must not render that orphan.
 */
final class RepeaterEmptyCollectionTest extends WebTestCase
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
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user", "order", order_item RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testEditingAnOrderWithoutItemsDoesNotDumpAnOrphanCollection(): void
    {
        $admin = (new User())
            ->setName('Admin')
            ->setEmail('admin@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $order = (new Order())->setCustomer($admin)->setStatus(OrderStatus::Cancelled);
        $this->em->persist($admin);
        $this->em->persist($order);
        $this->em->flush();

        $this->client->loginUser($admin);
        $this->client->request('GET', sprintf('/admin/order/%d/edit', $order->getId()));

        $this->assertResponseIsSuccessful();
        // The repeater itself must still render once, inside the wizard step.
        $this->assertSelectorCount(1, '[data-controller="lumine-repeater"]');
        // Regression: the empty "items" collection must not be re-rendered by
        // form_end()/form_rest() as an orphan `<div id="..._items">` below the form.
        $this->assertSelectorCount(0, 'div[id$="_items"]');
    }
}
