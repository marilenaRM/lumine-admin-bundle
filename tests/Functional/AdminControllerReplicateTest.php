<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Event\BeforeReplicate;
use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Tests\Application\Entity\OrderItem;
use LumineAdmin\Tests\Application\Entity\OrderStatus;
use LumineAdmin\Tests\Application\Entity\Category;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Admin\Replicate\CreateGuardedReplicableTagResource;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaBadge;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaChild;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaCompositeKey;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaCompositeOwner;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaDetail;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaRecord;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaStiChild;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;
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
        CreateGuardedReplicableTagResource::reset();
        $this->client = static::createClient();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $this->em->getConnection();
        $conn->executeStatement('TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, admin_test_code_named_record, admin_test_replica_record, admin_test_replica_detail, admin_test_replica_badge, admin_test_replica_child, admin_test_replica_sti, admin_test_replica_composite_owner, admin_test_replica_composite_key RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    protected function tearDown(): void
    {
        CreateGuardedReplicableTagResource::reset();
        parent::tearDown();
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
     * BKL-379: an owning ManyToMany must not share its collection instance
     * between the original and the clone. A BeforeReplicate listener clearing
     * the clone's tags must leave the original's join rows alone.
     */
    public function testReplicateGivesCloneItsOwnOwningManyToManyCollection(): void
    {
        $user = $this->createAdminUser();
        $tag1 = (new Tag())->setName('Alpha');
        $tag2 = (new Tag())->setName('Beta');
        $this->em->persist($tag1);
        $this->em->persist($tag2);
        $product = $this->createProduct('Tagged');
        $product->addTag($tag1)->addTag($tag2);
        $this->em->flush();

        $id = $product->getId();
        $tagIds = [$tag1->getId(), $tag2->getId()];
        sort($tagIds);
        $this->em->clear();

        // Pre-action state: the original really has both tags.
        $before = $this->em->getRepository(Product::class)->find($id);
        $this->assertSame($tagIds, $this->sortedTagIds($before));
        $this->em->clear();

        $this->client->loginUser($user);
        $this->client->disableReboot();
        $dispatcher = static::getContainer()->get(EventDispatcherInterface::class);
        $ownCollection = null;
        $listener = static function (BeforeReplicate $event) use (&$ownCollection): void {
            if ($event->clone instanceof Product) {
                $ownCollection = $event->clone->getTags() !== $event->original->getTags();
                $event->clone->getTags()->clear();
            }
        };
        $dispatcher->addListener(BeforeReplicate::class, $listener);

        try {
            $crawler = $this->client->request('GET', '/admin/replicable-product/' . $id . '/edit');
            $this->assertResponseIsSuccessful();
            $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
            $this->assertNotEmpty($token);

            $this->client->request('POST', '/admin/replicable-product/' . $id . '/replicate', ['_token' => $token]);
        } finally {
            $dispatcher->removeListener(BeforeReplicate::class, $listener);
            $this->client->enableReboot();
        }

        $this->assertTrue($ownCollection, 'The clone must not share the original\'s tag collection instance.');

        $this->em->clear();
        $products = $this->em->getRepository(Product::class)->findAll();
        $this->assertCount(2, $products);
        $original = array_values(array_filter($products, fn (Product $p) => $p->getId() === $id))[0];
        $clone = array_values(array_filter($products, fn (Product $p) => $p->getId() !== $id))[0];

        $this->assertSame($tagIds, $this->sortedTagIds($original));
        $this->assertCount(0, $clone->getTags());
        $this->assertCount(2, $this->em->getRepository(Tag::class)->findAll());
    }

    /**
     * BKL-379: without a listener the clone links to the very same related
     * records, none of them duplicated.
     */
    public function testReplicateLinksCloneToSameTagsWithoutListener(): void
    {
        $user = $this->createAdminUser();
        $tag1 = (new Tag())->setName('Alpha');
        $tag2 = (new Tag())->setName('Beta');
        $this->em->persist($tag1);
        $this->em->persist($tag2);
        $product = $this->createProduct('Tagged');
        $product->addTag($tag1)->addTag($tag2);
        $this->em->flush();

        $id = $product->getId();
        $tagIds = [$tag1->getId(), $tag2->getId()];
        sort($tagIds);
        $this->em->clear();
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replicable-product/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);
        $this->client->request('POST', '/admin/replicable-product/' . $id . '/replicate', ['_token' => $token]);

        $this->em->clear();
        $products = $this->em->getRepository(Product::class)->findAll();
        $this->assertCount(2, $products);
        foreach ($products as $p) {
            $this->assertSame($tagIds, $this->sortedTagIds($p));
        }
        $this->assertCount(2, $this->em->getRepository(Tag::class)->findAll());
    }

    /**
     * @return list<int>
     */
    private function sortedTagIds(Product $product): array
    {
        $ids = $product->getTags()->map(static fn (Tag $t) => $t->getId())->toArray();
        sort($ids);

        return array_values($ids);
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

    /**
     * BKL-373 / AC1: an owning OneToOne not listed in
     * configureReplicateFields(), with a nullable join column, is set to
     * null on the clone instead of keeping the original's join-column
     * value (which would violate the column's unique index on flush).
     */
    public function testReplicateNullsUnlistedNullableOwningOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $badge = (new ReplicaBadge())->setLabel('Gold');
        $record->setBadge($badge);
        $this->em->persist($badge);
        $this->em->persist($record);
        $this->em->flush();

        $id = $record->getId();

        // Before the action: only one ReplicaRecord and one ReplicaBadge exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-record/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-record/' . $id . '/replicate', ['_token' => $token]);
        $response = $this->client->getResponse();

        // Before the fix this POST answers a 500 (unique violation on badge_id).
        $this->assertTrue($response->isRedirect());
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/admin/replica-record/', $location);
        $this->assertStringContainsString('/edit', $location);
        $this->assertStringNotContainsString('/admin/replica-record/' . $id . '/edit', $location);

        $this->em->clear();

        $records = $this->em->getRepository(ReplicaRecord::class)->findAll();
        $this->assertCount(2, $records);
        $clone = array_values(array_filter($records, fn (ReplicaRecord $r) => $r->getId() !== $id))[0];
        $this->assertNull($clone->getBadge());

        $original = array_values(array_filter($records, fn (ReplicaRecord $r) => $r->getId() === $id))[0];
        $this->assertNotNull($original->getBadge());
        $this->assertSame($badge->getId(), $original->getBadge()->getId());

        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());
    }

    /**
     * BKL-373 / AC2: an owning OneToOne listed in configureReplicateFields()
     * is copied one level deep — the clone gets its own new related record.
     */
    public function testReplicateCopiesListedOwningOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $badge = (new ReplicaBadge())->setLabel('Gold');
        $record->setBadge($badge);
        $this->em->persist($badge);
        $this->em->persist($record);
        $this->em->flush();

        $id = $record->getId();
        $originalBadgeId = $badge->getId();

        // Before the action: only one badge exists.
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-record-badge/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-record-badge/' . $id . '/replicate', ['_token' => $token]);
        $this->assertTrue($this->client->getResponse()->isRedirect());

        $this->em->clear();

        $badges = $this->em->getRepository(ReplicaBadge::class)->findAll();
        $this->assertCount(2, $badges);

        $records = $this->em->getRepository(ReplicaRecord::class)->findAll();
        $this->assertCount(2, $records);
        $clone = array_values(array_filter($records, fn (ReplicaRecord $r) => $r->getId() !== $id))[0];
        $original = array_values(array_filter($records, fn (ReplicaRecord $r) => $r->getId() === $id))[0];

        $this->assertNotNull($clone->getBadge());
        $this->assertNotSame($originalBadgeId, $clone->getBadge()->getId());
        $this->assertSame('Gold', $clone->getBadge()->getLabel());

        $this->assertNotNull($original->getBadge());
        $this->assertSame($originalBadgeId, $original->getBadge()->getId());
    }

    /**
     * BKL-373 / AC3: an owning OneToOne NOT listed, whose join column is
     * NOT NULL and holds a value, refuses replication with a \LogicException
     * naming the entity, the association and configureReplicateFields(),
     * raised before BeforeReplicate and before any persist/flush.
     */
    public function testReplicateRefusesUnlistedNonNullableOwningOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $detail = (new ReplicaDetail())->setNote('Some note')->setRecord($record);
        $this->em->persist($detail);
        $this->em->flush();

        $detailId = $detail->getId();

        // Before the action: exactly one detail and one record exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaDetail::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());

        $this->client->loginUser($user);
        $this->client->catchExceptions(false);

        // A rebooted kernel (the client's default between requests) recreates
        // the event dispatcher, orphaning a listener registered beforehand.
        $this->client->disableReboot();
        $dispatcher = static::getContainer()->get(EventDispatcherInterface::class);
        $beforeReplicateCount = 0;
        $listener = static function () use (&$beforeReplicateCount): void {
            ++$beforeReplicateCount;
        };
        $dispatcher->addListener(BeforeReplicate::class, $listener);

        $crawler = $this->client->request('GET', '/admin/replica-detail/' . $detailId . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        // Before the action: the listener has not run yet.
        $this->assertSame(0, $beforeReplicateCount);

        $threw = false;
        try {
            $this->client->request('POST', '/admin/replica-detail/' . $detailId . '/replicate', ['_token' => $token]);
        } catch (\LogicException $e) {
            $threw = true;
            $this->assertStringContainsString(ReplicaDetail::class, $e->getMessage());
            $this->assertStringContainsString('"record"', $e->getMessage());
            $this->assertStringContainsString('configureReplicateFields', $e->getMessage());
        } finally {
            $dispatcher->removeListener(BeforeReplicate::class, $listener);
            $this->client->enableReboot();
        }

        if (!$threw) {
            $this->fail('Expected a \LogicException, none was thrown.');
        }

        // The refusal is raised inside createReplicateCopy(), before
        // BeforeReplicate is dispatched: the listener must never have run.
        $this->assertSame(0, $beforeReplicateCount);

        $this->em->clear();

        $this->assertCount(1, $this->em->getRepository(ReplicaDetail::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());
    }

    /**
     * BKL-373 / AC2 (NOT NULL variant): a NOT NULL owning OneToOne listed
     * in configureReplicateFields() is copied one level deep instead of
     * being refused.
     */
    public function testReplicateCopiesListedNonNullableOwningOneToOne(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $detail = (new ReplicaDetail())->setNote('Some note')->setRecord($record);
        $this->em->persist($detail);
        $this->em->flush();

        $detailId = $detail->getId();
        $originalRecordId = $record->getId();

        // Before the action: exactly one detail and one record exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaDetail::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-detail-deep/' . $detailId . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-detail-deep/' . $detailId . '/replicate', ['_token' => $token]);
        $this->assertTrue($this->client->getResponse()->isRedirect());

        $this->em->clear();

        $details = $this->em->getRepository(ReplicaDetail::class)->findAll();
        $records = $this->em->getRepository(ReplicaRecord::class)->findAll();
        $this->assertCount(2, $details);
        $this->assertCount(2, $records);

        $cloneDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() !== $detailId))[0];
        $originalDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() === $detailId))[0];

        $this->assertNotSame($originalRecordId, $cloneDetail->getRecord()->getId());
        $this->assertSame('Original', $cloneDetail->getRecord()->getName());
        $this->assertSame($originalRecordId, $originalDetail->getRecord()->getId());
    }

    /**
     * BKL-373 / AC4: a child record copied under DEC-039 (here, the listed
     * inverse OneToOne 'detail') applies the same owning-OneToOne rule to
     * its own associations: an unlisted nullable one is nulled, never copied.
     */
    public function testReplicateNullsUnlistedOwningOneToOneOfCopiedChild(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $badge = (new ReplicaBadge())->setLabel('Gold');
        $detail = (new ReplicaDetail())->setNote('Some note')->setRecord($record)->setBadge($badge);
        $this->em->persist($badge);
        $this->em->persist($detail);
        $this->em->flush();

        $id = $record->getId();

        // Before the action: exactly one detail and one badge exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaDetail::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-record-deep/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-record-deep/' . $id . '/replicate', ['_token' => $token]);
        $this->assertTrue($this->client->getResponse()->isRedirect());

        $this->em->clear();

        $details = $this->em->getRepository(ReplicaDetail::class)->findAll();
        $this->assertCount(2, $details);

        $originalDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() === $detail->getId()))[0];
        $copiedDetail = array_values(array_filter($details, fn (ReplicaDetail $d) => $d->getId() !== $detail->getId()))[0];

        $this->assertNull($copiedDetail->getBadge());
        $this->assertNotNull($originalDetail->getBadge());
        $this->assertSame($badge->getId(), $originalDetail->getBadge()->getId());

        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());
    }

    /**
     * BKL-373 / AC5, characterization (expected GREEN before and after the
     * fix — not a regression test): an owning ManyToOne is kept by
     * reference and an owning ManyToMany links the clone to the same
     * related records, both unchanged by this ticket.
     */
    public function testReplicateKeepsOwningManyToOneAndLinksOwningManyToMany(): void
    {
        $user = $this->createAdminUser();
        $category = (new Category())->setName('Electronics');
        $this->em->persist($category);

        $tag1 = (new Tag())->setName('Sale');
        $tag2 = (new Tag())->setName('New');
        $this->em->persist($tag1);
        $this->em->persist($tag2);

        $product = (new Product())->setName('Widget')->setPrice('9.99')->setInStock(true);
        $product->setCategory($category);
        $product->addTag($tag1);
        $product->addTag($tag2);
        $this->em->persist($product);
        $this->em->flush();

        $id = $product->getId();

        // Before the action: only one Product exists.
        $this->assertCount(1, $this->em->getRepository(Product::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replicable-product/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replicable-product/' . $id . '/replicate', ['_token' => $token]);
        $this->assertTrue($this->client->getResponse()->isRedirect());

        $this->em->clear();

        $products = $this->em->getRepository(Product::class)->findAll();
        $this->assertCount(2, $products);

        $clone = array_values(array_filter($products, fn (Product $p) => $p->getId() !== $id))[0];
        $original = array_values(array_filter($products, fn (Product $p) => $p->getId() === $id))[0];

        $this->assertSame($category->getId(), $clone->getCategory()->getId());

        $expectedTagIds = [$tag1->getId(), $tag2->getId()];
        sort($expectedTagIds);
        $cloneTagIds = array_map(static fn (Tag $t) => $t->getId(), $clone->getTags()->toArray());
        $originalTagIds = array_map(static fn (Tag $t) => $t->getId(), $original->getTags()->toArray());
        sort($cloneTagIds);
        sort($originalTagIds);
        $this->assertSame($expectedTagIds, $cloneTagIds);
        $this->assertSame($expectedTagIds, $originalTagIds);

        $this->assertCount(2, $this->em->getRepository(Tag::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(Category::class)->findAll());
    }

    /**
     * BKL-373 review fix: Doctrine does not put a unique index on the join
     * column of an owning OneToOne under single-table inheritance ("STI").
     * A NOT NULL, unlisted owning OneToOne on an STI entity must therefore
     * keep being replicated by shared reference, exactly like before this
     * ticket and exactly like a ManyToOne — no \LogicException, no null, no
     * copy.
     */
    public function testReplicateKeepsSingleTableInheritanceOwningOneToOneByReference(): void
    {
        $user = $this->createAdminUser();
        $badge = (new ReplicaBadge())->setLabel('Gold');
        $child = (new ReplicaStiChild())->setName('Original')->setBadge($badge);
        $this->em->persist($badge);
        $this->em->persist($child);
        $this->em->flush();

        $id = $child->getId();

        // Before the action: only one STI child and one badge exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaStiChild::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/admin/replica-sti-child/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->client->request('POST', '/admin/replica-sti-child/' . $id . '/replicate', ['_token' => $token]);
        $response = $this->client->getResponse();

        // Before this fix, the branch introduced by BKL-373 wrongly assumed
        // every owning OneToOne carries a unique join column and either
        // nulled the association or refused replication with a 500.
        $this->assertTrue($response->isRedirect());
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/admin/replica-sti-child/', $location);
        $this->assertStringContainsString('/edit', $location);
        $this->assertStringNotContainsString('/admin/replica-sti-child/' . $id . '/edit', $location);

        $this->em->clear();

        $children = $this->em->getRepository(ReplicaStiChild::class)->findAll();
        $this->assertCount(2, $children);

        $clone = array_values(array_filter($children, fn (ReplicaStiChild $c) => $c->getId() !== $id))[0];
        $original = array_values(array_filter($children, fn (ReplicaStiChild $c) => $c->getId() === $id))[0];

        // Kept by reference: no new badge, both point at the same one.
        $this->assertSame($badge->getId(), $clone->getBadge()->getId());
        $this->assertSame($badge->getId(), $original->getBadge()->getId());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());
    }

    /**
     * BKL-373 review fix (AC4 NOT NULL branch): a child record copied under
     * DEC-039 (here, the listed OneToMany 'children') carrying its own
     * owning NOT NULL OneToOne that is NOT its back-reference is refused,
     * exactly like the root would be, and nothing is written.
     */
    public function testReplicateRefusesUnlistedNonNullableOwningOneToOneOfCopiedChild(): void
    {
        $user = $this->createAdminUser();
        $record = (new ReplicaRecord())->setName('Original');
        $this->em->persist($record);
        $this->em->flush();

        $badge = (new ReplicaBadge())->setLabel('Gold');
        $child = (new ReplicaChild())->setNote('Some note')->setRecord($record)->setRequiredBadge($badge);
        $this->em->persist($badge);
        $this->em->persist($child);
        $this->em->flush();

        $id = $record->getId();

        // Before the action: exactly one record, one child and one badge exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaChild::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());

        $this->client->loginUser($user);
        $this->client->catchExceptions(false);

        $crawler = $this->client->request('GET', '/admin/replica-record-child/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $threw = false;
        try {
            $this->client->request('POST', '/admin/replica-record-child/' . $id . '/replicate', ['_token' => $token]);
        } catch (\LogicException $e) {
            $threw = true;
            $this->assertStringContainsString(ReplicaChild::class, $e->getMessage());
            $this->assertStringContainsString('"requiredBadge"', $e->getMessage());
            $this->assertStringContainsString('configureReplicateFields', $e->getMessage());
        }

        if (!$threw) {
            $this->fail('Expected a \LogicException, none was thrown.');
        }

        $this->em->clear();

        $this->assertCount(1, $this->em->getRepository(ReplicaRecord::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaChild::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaBadge::class)->findAll());
    }

    /**
     * BKL-373 review fix (composite join): a composite (two-column) owning
     * OneToOne's join carries no per-column `unique` flag — Doctrine adds a
     * table-level `<field>_uniq` constraint instead. Unlisted and NOT NULL,
     * it must trigger the refuse rule, exactly like a single-column one,
     * rather than being kept by reference and letting the database's own
     * composite unique constraint surface as a 500 on flush().
     */
    public function testReplicateRefusesUnlistedNonNullableCompositeOwningOneToOne(): void
    {
        $user = $this->createAdminUser();
        $target = new ReplicaCompositeKey('a1', 'b1');
        $target->setLabel('Target');
        $owner = (new ReplicaCompositeOwner())->setName('Original')->setTarget($target);
        $this->em->persist($target);
        $this->em->persist($owner);
        $this->em->flush();

        $id = $owner->getId();

        // Before the action: exactly one owner and one composite-key target exist.
        $this->assertCount(1, $this->em->getRepository(ReplicaCompositeOwner::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaCompositeKey::class)->findAll());

        // Whether Doctrine's OWN mapping records this composite join as
        // unique is version-dependent — verified empirically for this
        // ticket, not assumed. On ORM 2.17,
        // ClassMetadataInfo::_validateAndCompleteOneToOneMapping() mutates
        // $this->table directly, so the 'target_uniq' constraint IS
        // recorded (confirmed: this branch is green under the ORM 2 Dagger
        // cell, the primary proof for the composite case, and RED there on
        // the pre-composite-detection code with an uncaught DBAL unique
        // violation). On the ORM 3.7.2 installed for the local suite,
        // ToOneOwningSideMapping::fromMappingArrayAndName() receives $table
        // BY VALUE (no '&'), so the same computed constraint is silently
        // dropped — confirmed via `pg_constraint`/`pg_indexes` on this
        // fixture: no unique constraint or unique index is created for the
        // composite join at all under ORM 3.7.2. isUniqueOwningOneToOne()
        // reads that same metadata fact, so it necessarily agrees: nothing
        // to refuse where Doctrine itself enforces nothing.
        $meta = $this->em->getClassMetadata(ReplicaCompositeOwner::class);
        $joinIsRecordedUnique = isset($meta->table['uniqueConstraints']['target_uniq']);

        $this->client->loginUser($user);
        $this->client->catchExceptions(false);

        $crawler = $this->client->request('GET', '/admin/replica-composite-owner/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        if (!$joinIsRecordedUnique) {
            // Nothing for the rule to protect against here: kept by
            // reference is correct and cannot violate a constraint Doctrine
            // itself never creates on this ORM version.
            $this->client->request('POST', '/admin/replica-composite-owner/' . $id . '/replicate', ['_token' => $token]);
            $this->assertTrue($this->client->getResponse()->isRedirect());

            $this->em->clear();

            $this->assertCount(2, $this->em->getRepository(ReplicaCompositeOwner::class)->findAll());
            $this->assertCount(1, $this->em->getRepository(ReplicaCompositeKey::class)->findAll());

            return;
        }

        $threw = false;
        try {
            $this->client->request('POST', '/admin/replica-composite-owner/' . $id . '/replicate', ['_token' => $token]);
        } catch (\LogicException $e) {
            $threw = true;
            $this->assertStringContainsString(ReplicaCompositeOwner::class, $e->getMessage());
            $this->assertStringContainsString('"target"', $e->getMessage());
            $this->assertStringContainsString('configureReplicateFields', $e->getMessage());
        }

        if (!$threw) {
            $this->fail('Expected a \LogicException, none was thrown — the composite join was not recognized as unique.');
        }

        $this->em->clear();

        $this->assertCount(1, $this->em->getRepository(ReplicaCompositeOwner::class)->findAll());
        $this->assertCount(1, $this->em->getRepository(ReplicaCompositeKey::class)->findAll());
    }

    // --- Helpers ---

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideCreateDeniedStates(): iterable
    {
        yield 'canCreate false' => ['canCreate false'];
        yield 'create role missing' => ['create role missing'];
        yield 'create action hidden' => ['create action hidden'];
        yield 'create action disabled' => ['create action disabled'];
        yield 'no create action' => ['no create action'];
    }

    #[DataProvider('provideCreateDeniedStates')]
    public function testReplicateIsDeniedWhenCreateIsNotAllowed(string $state): void
    {
        $user = $this->createAdminUser();
        $tag = $this->createGuardedTag();
        $id = $tag->getId();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');
        $this->assertNotEmpty($token);

        $this->applyCreateDeniedState($state);

        $this->client->request('POST', '/admin/replicate-create-guarded-tag/' . $id . '/replicate', ['_token' => $token]);
        $this->assertResponseStatusCodeSame(403);

        $this->em->clear();
        $this->assertCount(1, $this->em->getRepository(Tag::class)->findAll());
    }

    #[DataProvider('provideCreateDeniedStates')]
    public function testReplicateButtonIsHiddenWhenCreateIsNotAllowed(string $state): void
    {
        $user = $this->createAdminUser();
        $tag = $this->createGuardedTag();
        $id = $tag->getId();

        $this->client->loginUser($user);
        $this->applyCreateDeniedState($state);

        foreach (['/edit', ''] as $page) {
            $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id . $page);
            $this->assertResponseIsSuccessful();
            $this->assertSelectorNotExists('form[action*="/replicate"]');
        }
    }

    public function testReplicateIsAllowedWhenCreateIsAllowed(): void
    {
        $user = $this->createAdminUser();
        $tag = $this->createGuardedTag();
        $id = $tag->getId();

        $this->client->loginUser($user);
        $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form[action*="/replicate"]');

        $crawler = $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');

        $this->client->request('POST', '/admin/replicate-create-guarded-tag/' . $id . '/replicate', ['_token' => $token]);
        $this->assertResponseRedirects();

        $this->em->clear();
        $this->assertCount(2, $this->em->getRepository(Tag::class)->findAll());
    }

    public function testReplicateIsAllowedWithCreateActionRequiredRole(): void
    {
        CreateGuardedReplicableTagResource::$createRole = 'ROLE_REPLICATE_CREATE';
        $user = $this->createAdminUser(roles: ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_REPLICATE_CREATE']);
        $tag = $this->createGuardedTag();
        $id = $tag->getId();

        $this->client->loginUser($user);
        $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form[action*="/replicate"]');

        $crawler = $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id . '/edit');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form[action*="/replicate"]');
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');

        $this->client->request('POST', '/admin/replicate-create-guarded-tag/' . $id . '/replicate', ['_token' => $token]);
        $this->assertResponseRedirects();

        $this->em->clear();
        $this->assertCount(2, $this->em->getRepository(Tag::class)->findAll());
    }

    public function testReplicateEvaluatesCreateConditionsWithNullSubject(): void
    {
        $user = $this->createAdminUser();
        $tag = $this->createGuardedTag();
        $id = $tag->getId();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', '/admin/replicate-create-guarded-tag/' . $id . '/edit');
        $token = $crawler->filter('form[action*="/replicate"] input[name="_token"]')->attr('value');

        CreateGuardedReplicableTagResource::$lastCreateSubject = 'never-called';
        $this->client->request('POST', '/admin/replicate-create-guarded-tag/' . $id . '/replicate', ['_token' => $token]);
        $this->assertResponseRedirects();

        $this->assertNull(CreateGuardedReplicableTagResource::$lastCreateSubject);
    }

    private function applyCreateDeniedState(string $state): void
    {
        match ($state) {
            'canCreate false' => CreateGuardedReplicableTagResource::$canCreate = false,
            'create role missing' => CreateGuardedReplicableTagResource::$createRole = 'ROLE_REPLICATE_CREATE',
            'create action hidden' => CreateGuardedReplicableTagResource::$createVisible = false,
            'create action disabled' => CreateGuardedReplicableTagResource::$createDisabled = true,
            'no create action' => CreateGuardedReplicableTagResource::$withCreateAction = false,
        };
    }

    private function createGuardedTag(): Tag
    {
        $tag = (new Tag())->setName('Guarded');
        $this->em->persist($tag);
        $this->em->flush();

        return $tag;
    }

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
