<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

final class RecordNavigationListStateTest extends WebTestCase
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
        $conn->executeStatement('TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, admin_test_code_named_record RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testSortedListRowLinkFollowsSortedNeighboursOnShow(): void
    {
        $this->createProduct('Charlie');
        $b = $this->createProduct('Alpha');
        $this->createProduct('Bravo');
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', '/admin/product?sort=name&dir=ASC');
        $this->assertResponseIsSuccessful();

        // Bravo is the middle record in name ASC order (Alpha, Bravo, Charlie).
        $bravo = $this->em->getRepository(Product::class)->findOneBy(['name' => 'Bravo']);
        self::assertNotNull($bravo);

        $rowUrl = null;
        foreach ($crawler->filter('tr[data-lumine-row-link-url-value]') as $node) {
            $href = (string) $node->getAttribute('data-lumine-row-link-url-value');
            if (str_starts_with($href, '/admin/product/' . $bravo->getId())) {
                $rowUrl = $href;
            }
        }
        self::assertNotNull($rowUrl);
        self::assertStringContainsString('sort=name', $rowUrl);

        $crawler = $this->client->request('GET', $rowUrl);
        $this->assertResponseIsSuccessful();

        $prevHref = (string) $crawler->filter('a[aria-label="Previous"]')->attr('href');
        $nextHref = (string) $crawler->filter('a[aria-label="Next"]')->attr('href');

        self::assertStringStartsWith('/admin/product/' . $b->getId(), $prevHref);
        self::assertStringContainsString('sort=name', $prevHref);
        $charlie = $this->em->getRepository(Product::class)->findOneBy(['name' => 'Charlie']);
        self::assertNotNull($charlie);
        self::assertStringStartsWith('/admin/product/' . $charlie->getId(), $nextHref);
        self::assertStringContainsString('sort=name', $nextHref);
    }

    public function testSortedListEditLinkFollowsSortedNeighbours(): void
    {
        $a = $this->createProduct('Alpha');
        $b = $this->createProduct('Bravo');
        $c = $this->createProduct('Charlie');
        $this->client->loginUser($this->createAdminUser());

        $listCrawler = $this->client->request('GET', '/admin/product?sort=name&dir=ASC');
        $this->assertResponseIsSuccessful();

        $editHref = $this->findRowLinkHref($listCrawler, 'Edit', $c->getId());
        self::assertNotNull($editHref);

        // Charlie is last in ASC order (Alpha, Bravo, Charlie): Previous only.
        $crawler = $this->client->request('GET', $editHref);
        $this->assertResponseIsSuccessful();
        self::assertSelectorNotExists('a[aria-label="Next"]');
        $prevHref = (string) $crawler->filter('a[aria-label="Previous"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $b->getId() . '/edit', $prevHref);
        self::assertStringContainsString('sort=name', $prevHref);

        // Bravo is in the middle: both Previous (Alpha) and Next (Charlie).
        $crawler = $this->client->request('GET', $prevHref);
        $this->assertResponseIsSuccessful();
        $prevHref2 = (string) $crawler->filter('a[aria-label="Previous"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $a->getId() . '/edit', $prevHref2);
        $nextHref2 = (string) $crawler->filter('a[aria-label="Next"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $c->getId() . '/edit', $nextHref2);

        // Alpha is first: Next only.
        $crawler2 = $this->client->request('GET', $prevHref2);
        $this->assertResponseIsSuccessful();
        self::assertSelectorNotExists('a[aria-label="Previous"]');
        $nextHref3 = (string) $crawler2->filter('a[aria-label="Next"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $b->getId() . '/edit', $nextHref3);
    }

    public function testFilteredListPrevNextSkipNonMatchingRecords(): void
    {
        $this->createProduct('Charlie');
        $this->createProduct('Alpha');
        $bravo = $this->createProduct('Bravo');
        $this->createProduct('Bzzz');
        $this->client->loginUser($this->createAdminUser());

        $listCrawler = $this->client->request(
            'GET',
            '/admin/product?sort=name&dir=ASC&filters[name]=Br',
        );
        $this->assertResponseIsSuccessful();

        $rowHref = $this->findRowLinkHref($listCrawler, null, $bravo->getId());
        self::assertNotNull($rowHref);

        $crawler = $this->client->request('GET', $rowHref);
        $this->assertResponseIsSuccessful();

        self::assertSelectorNotExists('a[aria-label="Previous"]');
        self::assertSelectorNotExists('a[aria-label="Next"]');
    }

    public function testTabScopedPrevNextStayWithinTab(): void
    {
        $this->createArticleWithStatus('Draft One', ArticleStatus::Draft);
        $draftTwo = $this->createArticleWithStatus('Draft Two', ArticleStatus::Draft);
        $this->createArticleWithStatus('Published One', ArticleStatus::Published);
        $this->client->loginUser($this->createAdminUser());

        $listCrawler = $this->client->request('GET', '/admin/article?tab=draft');
        $this->assertResponseIsSuccessful();

        $rowHref = $this->findRowLinkHref($listCrawler, null, $draftTwo->getId());
        self::assertNotNull($rowHref);

        $crawler = $this->client->request('GET', $rowHref);
        $this->assertResponseIsSuccessful();

        // 'Draft One' was created first (lower id); default order id DESC puts
        // 'Draft Two' first among drafts, so it has no Previous, only a Next.
        self::assertSelectorNotExists('a[aria-label="Previous"]');
        $nextHref = (string) $crawler->filter('a[aria-label="Next"]')->attr('href');
        self::assertStringContainsString('tab=draft', $nextHref);

        $crawler2 = $this->client->request('GET', $nextHref);
        $this->assertResponseIsSuccessful();
        self::assertStringContainsString('Draft', $crawler2->filter('h1')->text());
        self::assertSelectorNotExists('a[aria-label="Next"]');
    }

    /**
     * Reads a row's link href from a rendered list page: the row-link data
     * attribute when $linkText is null, or the href of the <a> whose exact
     * text is $linkText (e.g. 'Edit') and whose path ends with the entity id.
     */
    private function findRowLinkHref(Crawler $listCrawler, ?string $linkText, int|string $entityId): ?string
    {
        if ($linkText === null) {
            foreach ($listCrawler->filter('tr[data-lumine-row-link-url-value]') as $node) {
                $href = (string) $node->getAttribute('data-lumine-row-link-url-value');
                $path = explode('?', $href, 2)[0];
                if (str_ends_with($path, '/' . $entityId)) {
                    return $href;
                }
            }

            return null;
        }

        $href = null;
        $listCrawler->filter('a')->each(function (Crawler $node) use (&$href, $linkText, $entityId): void {
            if (trim($node->text()) !== $linkText) {
                return;
            }
            $path = explode('?', (string) $node->attr('href'), 2)[0];
            if (str_ends_with($path, '/' . $entityId) || str_ends_with($path, '/' . $entityId . '/edit')) {
                $href = (string) $node->attr('href');
            }
        });

        return $href;
    }

    public function testBackToListRestoresSortAndPage(): void
    {
        $c = $this->createProduct('Charlie');
        $this->createProduct('Alpha');
        $this->createProduct('Bravo');
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', "/admin/product/{$c->getId()}?sort=name&dir=ASC&page=2");
        $this->assertResponseIsSuccessful();

        $backHref = (string) $crawler->filter('a')->reduce(
            static fn ($node) => str_contains($node->text(), 'Back'),
        )->first()->attr('href');
        self::assertStringContainsString('sort=name', $backHref);
        self::assertStringContainsString('dir=ASC', $backHref);
        self::assertStringContainsString('page=2', $backHref);

        $breadcrumbHref = (string) $crawler->filter('nav a, [class*=breadcrumb] a')->reduce(
            static fn ($node) => str_starts_with((string) $node->attr('href'), '/admin/product?'),
        )->first()->attr('href');
        self::assertStringContainsString('sort=name', $breadcrumbHref);
        self::assertStringContainsString('page=2', $breadcrumbHref);

        $editCrawler = $this->client->request('GET', "/admin/product/{$c->getId()}/edit?sort=name&dir=ASC&page=2");
        $this->assertResponseIsSuccessful();
        $cancelHref = (string) $editCrawler->filter('a')->reduce(
            static fn ($node) => trim($node->text()) === 'Cancel',
        )->first()->attr('href');
        self::assertStringContainsString('sort=name', $cancelHref);
        self::assertStringContainsString('page=2', $cancelHref);
    }

    public function testUnboundedQueryParametersAreDroppedFromPrevNext(): void
    {
        // Name ASC order: Alpha, Bravo, Charlie. Charlie is last, its previous is Bravo.
        $this->createProduct('Charlie');
        $this->createProduct('Alpha');
        $bravo = $this->createProduct('Bravo');
        $charlie = $this->em->getRepository(Product::class)->findOneBy(['name' => 'Charlie']);
        self::assertNotNull($charlie);
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', "/admin/product/{$charlie->getId()}?sort=name&dir=ASC&foo=bar&id=999");
        $this->assertResponseIsSuccessful();

        $prevHref = (string) $crawler->filter('a[aria-label="Previous"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $bravo->getId(), $prevHref);
        self::assertStringNotContainsString('foo=', $prevHref);
        self::assertStringNotContainsString('/999', $prevHref);
        self::assertStringNotContainsString('id=999', $prevHref);
    }

    public function testUnsortableFieldIsIgnoredAndDefaultOrderIsUsed(): void
    {
        // Default order is id DESC: Bravo (created last, highest id) is first,
        // Charlie (created first, lowest id) is last: previous only, no next.
        $charlie = $this->createProduct('Charlie');
        $alpha = $this->createProduct('Alpha');
        $this->createProduct('Bravo');
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', "/admin/product/{$charlie->getId()}?sort=description&dir=ASC");
        $this->assertResponseIsSuccessful();

        self::assertSelectorNotExists('a[aria-label="Next"]');
        $prevHref = (string) $crawler->filter('a[aria-label="Previous"]')->attr('href');
        self::assertStringStartsWith('/admin/product/' . $alpha->getId(), $prevHref);
        self::assertStringNotContainsString('sort=', $prevHref);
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

    private function createProduct(string $name = 'Test Product', string $price = '9.99', bool $inStock = true): Product
    {
        $product = (new Product())
            ->setName($name)
            ->setPrice($price)
            ->setInStock($inStock);
        $this->em->persist($product);
        $this->em->flush();

        return $product;
    }

    private function createArticleWithStatus(string $title, ArticleStatus $status): Article
    {
        $article = (new Article())->setTitle($title)->setStatus($status);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }
}
