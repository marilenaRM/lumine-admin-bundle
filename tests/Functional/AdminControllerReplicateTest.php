<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Event\BeforeReplicate;
use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Tests\Application\Entity\OrderItem;
use LumineAdmin\Tests\Application\Entity\OrderStatus;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaDetail;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaRecord;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\KernelEvents;

final class AdminControllerReplicateTest extends WebTestCase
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
        $conn->executeStatement('TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, admin_test_code_named_record, admin_test_replica_record, admin_test_replica_detail RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testReplicateCreatesNewRecord(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);
        $id = $order->getId();

        $this->client->loginUser($user);

        // Retrieve CSRF token from edit page
        $crawler = $this->client->request('GET', '/admin/order/' . $id . '/edit');
        $this->assertResponseIsSuccessful();

        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/order/' . $id . '/replicate', ['_token' => $token]);

        $this->em->clear();
        $orders = $this->em->getRepository(Order::class)->findAll();
        $this->assertCount(2, $orders);

        $ids = array_map(fn (Order $o) => $o->getId(), $orders);
        $this->assertContains($id, $ids);
        $cloneIds = array_values(array_filter($ids, fn (int $i) => $i !== $id));
        $this->assertCount(1, $cloneIds);
        $this->assertNotSame($id, $cloneIds[0]);
    }

    public function testReplicateRedirectsToCloneEdit(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);
        $id = $order->getId();

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/order/' . $id . '/edit');
        $this->assertResponseIsSuccessful();

        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');

        $this->client->request('POST', '/admin/order/' . $id . '/replicate', ['_token' => $token]);
        $response = $this->client->getResponse();

        $this->assertTrue($response->isRedirect());
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('/admin/order/', (string) $location);
        $this->assertStringContainsString('/edit', (string) $location);
        $this->assertStringNotContainsString('/admin/order/' . $id . '/edit', (string) $location);
    }

    public function testReplicateRequiresValidCsrf(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);
        $id = $order->getId();

        $this->client->loginUser($user);

        $this->client->request('POST', '/admin/order/' . $id . '/replicate', ['_token' => 'bad-token']);
        $this->assertResponseStatusCodeSame(403);
    }

    public function testReplicateRequiresActionConfigured(): void
    {
        $user = $this->createAdminUser();
        $product = $this->createProduct();

        $this->client->loginUser($user);

        $this->client->request('POST', '/admin/product/' . $product->getId() . '/replicate', ['_token' => 'whatever']);
        $this->assertResponseStatusCodeSame(403);
    }

    public function testReplicateButtonAppearsOnEditPage(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);

        $this->client->loginUser($user);

        $this->client->request('GET', '/admin/order/' . $order->getId() . '/edit');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form[action*="/replicate"]');
    }

    /**
     * AC1: replicating an Order whose resource lists 'items' creates, for
     * each original item, a NEW OrderItem row whose order is the clone. The
     * original keeps all its items, unchanged, with their ids. The owning
     * ManyToOne `customer` is kept by reference (AC5).
     */
    public function testReplicateDuplicatesListedOneToManyChildRecords(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);
        $product = $this->createProduct();

        $item1 = (new OrderItem())->setOrder($order)->setProduct($product)->setQuantity(1)->setUnitPrice('9.99');
        $item2 = (new OrderItem())->setOrder($order)->setProduct($product)->setQuantity(2)->setUnitPrice('19.99');
        $this->em->persist($item1);
        $this->em->persist($item2);
        $this->em->flush();

        $originalItemIds = [$item1->getId(), $item2->getId()];
        $id = $order->getId();
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/order/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/order/' . $id . '/replicate', ['_token' => $token]);

        $this->em->clear();

        $orders = $this->em->getRepository(Order::class)->findAll();
        $this->assertCount(2, $orders);

        $clone = array_values(array_filter($orders, fn (Order $o) => $o->getId() !== $id))[0];
        $this->assertSame($order->getCustomer()->getId(), $clone->getCustomer()->getId());

        $itemRepository = $this->em->getRepository(OrderItem::class);
        $originalItems = $itemRepository->findBy(['order' => $id]);
        $cloneItems = $itemRepository->findBy(['order' => $clone->getId()]);

        $this->assertCount(2, $originalItems);
        $this->assertCount(2, $cloneItems);
        $this->assertSame($originalItemIds, array_map(static fn (OrderItem $i) => $i->getId(), $originalItems));

        $cloneItemIds = array_map(static fn (OrderItem $i) => $i->getId(), $cloneItems);
        $this->assertEmpty(array_intersect($originalItemIds, $cloneItemIds));

        $toTuple = static fn (OrderItem $i) => [$i->getProduct()->getId(), $i->getQuantity(), $i->getUnitPrice()];
        $this->assertSame(array_map($toTuple, $originalItems), array_map($toTuple, $cloneItems));
    }

    /**
     * AC2: replicating a record through a resource that does NOT list its
     * inverse OneToOne answers a redirect to the clone's edit page (no 500).
     * The clone's inverse OneToOne is null after reload, and the original
     * keeps its related record.
     */
    public function testReplicateNullsUnlistedInverseOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $detail = (new ReplicaDetail())->setNote('Some note')->setRecord($record);
        $this->em->persist($detail);
        $this->em->flush();

        $id = $record->getId();
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-record/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-record/' . $id . '/replicate', ['_token' => $token]);
        $response = $this->client->getResponse();

        $this->assertTrue($response->isRedirect());
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/admin/replica-record/', $location);
        $this->assertStringContainsString('/edit', $location);
        $this->assertStringNotContainsString('/admin/replica-record/' . $id . '/edit', $location);

        $this->em->clear();

        $records = $this->em->getRepository(ReplicaRecord::class)->findAll();
        $this->assertCount(2, $records);
        $clone = array_values(array_filter($records, fn (ReplicaRecord $r) => $r->getId() !== $id))[0];
        $this->assertNull($clone->getDetail());

        $details = $this->em->getRepository(ReplicaDetail::class)->findAll();
        $this->assertCount(1, $details);
        $this->assertSame($id, $details[0]->getRecord()->getId());
    }

    /**
     * AC3: replicating a record through a resource that LISTS its inverse
     * OneToOne creates a new related record (new id, same scalar data)
     * whose owning side points at the clone. The original's related record
     * still points at the original.
     */
    public function testReplicateCopiesListedInverseOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $detail = (new ReplicaDetail())->setNote('Some note')->setRecord($record);
        $this->em->persist($detail);
        $this->em->flush();

        $originalDetailId = $detail->getId();
        $id = $record->getId();
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-record-deep/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-record-deep/' . $id . '/replicate', ['_token' => $token]);

        $this->em->clear();

        $details = $this->em->getRepository(ReplicaDetail::class)->findAll();
        $this->assertCount(2, $details);

        $originalDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() === $originalDetailId))[0];
        $cloneDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() !== $originalDetailId))[0];

        $this->assertSame($id, $originalDetail->getRecord()->getId());
        $this->assertNotSame($id, $cloneDetail->getRecord()->getId());
        $this->assertSame('Some note', $cloneDetail->getNote());
    }

    /**
     * AC4: replicating a record through a resource that LISTS an inverse
     * ManyToMany links the clone to the SAME related records. No related
     * record is duplicated, and the original keeps its links.
     */
    public function testReplicateLinksListedInverseManyToManyWithoutDuplicatingRelatedRecords(): void
    {
        $user = $this->createAdminUser();
        $tag = (new Tag())->setName('Featured');
        $this->em->persist($tag);

        $product1 = $this->createProduct('Product 1');
        $product2 = $this->createProduct('Product 2');
        $product1->addTag($tag);
        $product2->addTag($tag);
        $this->em->persist($product1);
        $this->em->persist($product2);
        $this->em->flush();

        $id = $tag->getId();
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replicable-tag/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replicable-tag/' . $id . '/replicate', ['_token' => $token]);

        $this->em->clear();

        $tags = $this->em->getRepository(Tag::class)->findAll();
        $this->assertCount(2, $tags);

        $originalTag = array_values(array_filter($tags, fn (Tag $t) => $t->getId() === $id))[0];
        $cloneTag = array_values(array_filter($tags, fn (Tag $t) => $t->getId() !== $id))[0];

        $expectedProductIds = [$product1->getId(), $product2->getId()];
        sort($expectedProductIds);

        $originalProductIds = array_map(static fn (Product $p) => $p->getId(), $originalTag->getProducts()->toArray());
        $cloneProductIds = array_map(static fn (Product $p) => $p->getId(), $cloneTag->getProducts()->toArray());
        sort($originalProductIds);
        sort($cloneProductIds);

        $this->assertSame($expectedProductIds, $originalProductIds);
        $this->assertSame($expectedProductIds, $cloneProductIds);

        $this->assertCount(2, $this->em->getRepository(Product::class)->findAll());
    }

    /**
     * A BeforeReplicate listener that mutates the clone's listed association
     * must be honored: the controller must persist/link what the clone holds
     * AFTER the event, not what was computed before dispatching it.
     */
    public function testReplicateHonorsBeforeReplicateListenerChangesToListedAssociation(): void
    {
        $user = $this->createAdminUser();
        $order = $this->createOrder($user);
        $product = $this->createProduct();

        $item1 = (new OrderItem())->setOrder($order)->setProduct($product)->setQuantity(1)->setUnitPrice('9.99');
        $item2 = (new OrderItem())->setOrder($order)->setProduct($product)->setQuantity(2)->setUnitPrice('19.99');
        $this->em->persist($item1);
        $this->em->persist($item2);
        $this->em->flush();

        $id = $order->getId();
        $this->client->loginUser($user);

        // A rebooted kernel (the client's default between requests) recreates
        // the event dispatcher, orphaning a listener registered beforehand.
        $this->client->disableReboot();
        $dispatcher = static::getContainer()->get(EventDispatcherInterface::class);
        $listener = static function (BeforeReplicate $event): void {
            if ($event->clone instanceof Order) {
                $event->clone->getItems()->clear();
            }
        };
        $dispatcher->addListener(BeforeReplicate::class, $listener);

        try {
            $crawler = $this->client->request('GET', '/admin/order/' . $id . '/edit');
            $this->assertResponseIsSuccessful();
            $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
            $this->assertNotEmpty($token);

            $this->client->request('POST', '/admin/order/' . $id . '/replicate', ['_token' => $token]);
        } finally {
            $dispatcher->removeListener(BeforeReplicate::class, $listener);
            $this->client->enableReboot();
        }

        $this->em->clear();

        $orders = $this->em->getRepository(Order::class)->findAll();
        $this->assertCount(2, $orders);
        $clone = array_values(array_filter($orders, fn (Order $o) => $o->getId() !== $id))[0];

        $itemRepository = $this->em->getRepository(OrderItem::class);
        $this->assertCount(0, $itemRepository->findBy(['order' => $clone->getId()]));
        $this->assertCount(2, $itemRepository->findBy(['order' => $id]));
    }

    /**
     * A stopped BeforeReplicate must leave managed records untouched: no
     * clone is created, and a listed inverse ManyToMany's related records
     * keep their original links, since the M2M add() only happens after the
     * isPropagationStopped() check.
     */
    public function testReplicateStoppedByBeforeReplicateDoesNotLinkManyToMany(): void
    {
        $user = $this->createAdminUser();
        $tag = (new Tag())->setName('Featured');
        $this->em->persist($tag);

        $product1 = $this->createProduct('Product 1');
        $product2 = $this->createProduct('Product 2');
        $product1->addTag($tag);
        $product2->addTag($tag);
        $this->em->persist($product1);
        $this->em->persist($product2);
        $this->em->flush();

        $id = $tag->getId();
        $this->client->loginUser($user);

        $this->client->disableReboot();
        $dispatcher = static::getContainer()->get(EventDispatcherInterface::class);
        $beforeReplicateListener = static function (BeforeReplicate $event): void {
            if ($event->clone instanceof Tag) {
                $event->stopPropagation();
            }
        };

        // Captured by a kernel.response listener, i.e. WITHIN the request that
        // runs replicate() — before any cross-request EntityManager reset. The
        // request runs its own identity map, so the entities to inspect are
        // re-fetched through the container's EntityManager rather than through
        // the test's own $product1/$product2 references (which may not be the
        // same PHP instances the controller mutated). The stopped path returns
        // before the only flush(), so reading the database afterwards (once
        // the request has ended) proves nothing about a mutation applied to a
        // managed collection before the isPropagationStopped() check; only an
        // in-request read of the EntityManager's own state catches it.
        $capturedTagIds = null;
        $productIds = [$product1->getId(), $product2->getId()];
        $responseListener = static function () use (&$capturedTagIds, $productIds): void {
            $requestEm = static::getContainer()->get(EntityManagerInterface::class);
            $products = $requestEm->getRepository(Product::class)->findBy(['id' => $productIds]);
            $capturedTagIds = [];
            foreach ($products as $product) {
                $capturedTagIds[$product->getId()] = array_map(
                    static fn (Tag $t): ?int => $t->getId(),
                    $product->getTags()->toArray()
                );
            }
        };

        $dispatcher->addListener(BeforeReplicate::class, $beforeReplicateListener);
        $dispatcher->addListener(KernelEvents::RESPONSE, $responseListener);

        try {
            $crawler = $this->client->request('GET', '/admin/replicable-tag/' . $id . '/edit');
            $this->assertResponseIsSuccessful();
            $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
            $this->assertNotEmpty($token);

            $this->client->request('POST', '/admin/replicable-tag/' . $id . '/replicate', ['_token' => $token]);

            $response = $this->client->getResponse();
            $this->assertTrue($response->isRedirect());
            $this->assertStringContainsString('/admin/replicable-tag/' . $id . '/edit', (string) $response->headers->get('Location'));

            $this->assertNotNull($capturedTagIds, 'The kernel.response listener must have run during the replicate request.');
            $this->assertSame([$id], $capturedTagIds[$product1->getId()], 'Product #1 must still carry only the original tag before any flush.');
            $this->assertSame([$id], $capturedTagIds[$product2->getId()], 'Product #2 must still carry only the original tag before any flush.');
        } finally {
            $dispatcher->removeListener(BeforeReplicate::class, $beforeReplicateListener);
            $dispatcher->removeListener(KernelEvents::RESPONSE, $responseListener);
            $this->client->enableReboot();
        }

        $this->em->clear();

        $tags = $this->em->getRepository(Tag::class)->findAll();
        $this->assertCount(1, $tags);
        $this->assertSame($id, $tags[0]->getId());

        $expectedProductIds = [$product1->getId(), $product2->getId()];
        sort($expectedProductIds);
        $productIds = array_map(static fn (Product $p) => $p->getId(), $tags[0]->getProducts()->toArray());
        sort($productIds);
        $this->assertSame($expectedProductIds, $productIds);

        $this->assertCount(2, $this->em->getRepository(Product::class)->findAll());
    }

    // --- Helpers ---

    private function createAdminUser(
        string $name = 'Admin',
        string $email = 'admin@test.com',
        array $roles = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'],
    ): User {
        $user = (new User())
            ->setName($name)
            ->setEmail($email)
            ->setRoles($roles)
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();
        return $user;
    }

    private function createOrder(User $customer, OrderStatus $status = OrderStatus::Pending): Order
    {
        $order = (new Order())->setCustomer($customer)->setStatus($status);
        $this->em->persist($order);
        $this->em->flush();
        return $order;
    }

    private function createProduct(string $name = 'Test Product', string $price = '9.99', bool $inStock = true): \LumineAdmin\Tests\Application\Entity\Product
    {
        $product = (new \LumineAdmin\Tests\Application\Entity\Product())
            ->setName($name)
            ->setPrice($price)
            ->setInStock($inStock);
        $this->em->persist($product);
        $this->em->flush();
        return $product;
    }
}
