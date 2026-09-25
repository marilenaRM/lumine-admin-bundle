<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Component;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Tests\Application\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

/**
 * BKL-362: the sort header link must carry `tab`, and pagination links must
 * carry `groupBy`/`groupDir`, alongside what they already carry.
 */
final class ListSortAndPaginationLinksTest extends KernelTestCase
{
    use InteractsWithLiveComponents;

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
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $this->em->getConnection();
        $conn->executeStatement('TRUNCATE TABLE "user", product, article RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testSortHeaderLinkCarriesTabGroupByAndGroupDir(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $this->createArticleWithStatus('Draft ' . $i, ArticleStatus::Draft);
        }

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article'],
        )->actingAs($this->createAdminUser());

        $component->set('tab', 'draft');
        $component->set('groupBy', 'status');
        $component->set('groupDir', 'desc');
        $component->set('page', 1);
        $html = $component->render()->toString();

        $crawler = new Crawler($html);
        $sortHrefs = $crawler->filter('thead a')->extract(['href']);
        self::assertNotEmpty($sortHrefs);

        $titleHref = null;
        foreach ($sortHrefs as $href) {
            parse_str((string) parse_url($href, \PHP_URL_QUERY), $params);
            if (($params['sort'] ?? null) === 'title') {
                $titleHref = $href;
                break;
            }
        }
        self::assertNotNull($titleHref, 'Expected a sort link for the "title" column.');

        parse_str((string) parse_url($titleHref, \PHP_URL_QUERY), $params);
        self::assertSame('draft', $params['tab'] ?? null);
        self::assertSame('status', $params['groupBy'] ?? null);
        self::assertSame('desc', $params['groupDir'] ?? null);
    }

    public function testPaginationLinksCarryTabGroupByAndGroupDir(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $this->createArticleWithStatus('Draft ' . $i, ArticleStatus::Draft);
        }

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article'],
        )->actingAs($this->createAdminUser());

        $component->set('tab', 'draft');
        $component->set('groupBy', 'status');
        $component->set('groupDir', 'desc');
        $component->set('page', 1);
        $html = $component->render()->toString();

        $crawler = new Crawler($html);
        $paginationHrefs = $crawler->filter('a')->extract(['href']);

        $paginationHrefs = array_values(array_filter($paginationHrefs, static function (string $href): bool {
            $path = parse_url($href, \PHP_URL_PATH);
            if ('/admin/article' !== $path) {
                return false;
            }
            parse_str((string) parse_url($href, \PHP_URL_QUERY), $params);

            return \array_key_exists('page', $params);
        }));

        self::assertGreaterThanOrEqual(2, \count($paginationHrefs));

        foreach ($paginationHrefs as $href) {
            parse_str((string) parse_url($href, \PHP_URL_QUERY), $params);
            self::assertSame('draft', $params['tab'] ?? null);
            self::assertSame('status', $params['groupBy'] ?? null);
            self::assertSame('desc', $params['groupDir'] ?? null);
        }
    }

    private function createAdminUser(): User
    {
        $user = (new User())
            ->setName('Admin')
            ->setEmail('admin-lspl@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    private function createArticleWithStatus(string $title, ArticleStatus $status): Article
    {
        $article = (new Article())->setTitle($title)->setStatus($status);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }
}
