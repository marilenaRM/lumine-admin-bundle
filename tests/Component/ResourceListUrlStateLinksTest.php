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

final class ResourceListUrlStateLinksTest extends KernelTestCase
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

    public function testSortedFilteredListCarriesStateOnRowLinksAndEditRedirect(): void
    {
        $this->createArticle('Charlie');
        $this->createArticle('Alpha');
        $this->createArticle('Bravo');

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article'],
        )->actingAs($this->createAdminUser());

        $component->set('sort', 'title');
        $component->set('dir', 'ASC');
        $component->set('filters', ['title' => 'a']);
        $html = $component->render()->toString();

        $crawler = new Crawler($html);

        $rowLinkValues = $crawler->filter('tr[data-lumine-row-link-url-value]')->extract(['data-lumine-row-link-url-value']);
        self::assertNotEmpty($rowLinkValues);
        foreach ($rowLinkValues as $url) {
            self::assertStringContainsString('sort=title', $url);
            self::assertStringContainsString('dir=ASC', $url);
            self::assertStringContainsString('filters%5Btitle%5D=a', $url);
        }

        $showHrefs = $crawler->filter('a')->reduce(
            static fn (Crawler $node): bool => trim($node->text()) === 'View',
        )->extract(['href']);
        self::assertNotEmpty($showHrefs);
        foreach ($showHrefs as $href) {
            self::assertStringContainsString('sort=title', $href);
        }

        $editHrefs = $crawler->filter('a')->reduce(
            static fn (Crawler $node): bool => trim($node->text()) === 'Edit',
        )->extract(['href']);
        self::assertNotEmpty($editHrefs);
        foreach ($editHrefs as $href) {
            self::assertStringContainsString('sort=title', $href);
            parse_str((string) parse_url($href, \PHP_URL_QUERY), $params);
            self::assertArrayHasKey('_redirect', $params);
            self::assertStringStartsWith('/admin/article?', $params['_redirect']);
            self::assertStringContainsString('sort=title', $params['_redirect']);
            self::assertStringNotContainsString('/_components', $params['_redirect']);
        }
    }

    public function testQPageTabAndGroupByReachRowLinks(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $this->createArticleWithStatus('Draft ' . $i, ArticleStatus::Draft);
        }

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article'],
        )->actingAs($this->createAdminUser());

        $component->set('q', 'Draft');
        $component->set('page', 2);
        $component->set('tab', 'draft');
        $component->set('groupBy', 'status');
        $html = $component->render()->toString();

        $crawler = new Crawler($html);
        $rowLinkValues = $crawler->filter('tr[data-lumine-row-link-url-value]')->extract(['data-lumine-row-link-url-value']);
        self::assertNotEmpty($rowLinkValues);
        foreach ($rowLinkValues as $url) {
            self::assertStringContainsString('q=Draft', $url);
            self::assertStringContainsString('page=2', $url);
            self::assertStringContainsString('tab=draft', $url);
            self::assertStringContainsString('groupBy=status', $url);
        }
    }

    public function testNonSortableFieldProducesRowUrlsWithoutSort(): void
    {
        $this->createArticle('Charlie');
        $this->createArticle('Alpha');

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article'],
        )->actingAs($this->createAdminUser());

        $component->set('sort', 'content');
        $html = $component->render()->toString();

        $crawler = new Crawler($html);
        $rowLinkValues = $crawler->filter('tr[data-lumine-row-link-url-value]')->extract(['data-lumine-row-link-url-value']);
        self::assertNotEmpty($rowLinkValues);
        foreach ($rowLinkValues as $url) {
            self::assertStringNotContainsString('sort=', $url);
        }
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

    private function createArticle(string $title): Article
    {
        $article = (new Article())->setTitle($title);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }

    private function createArticleWithStatus(string $title, ArticleStatus $status): Article
    {
        $article = (new Article())->setTitle($title)->setStatus($status);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }
}
