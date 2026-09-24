<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Component;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class ResourceListReorderTest extends KernelTestCase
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
        $conn->executeStatement('TRUNCATE TABLE "user", tag, article RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    // Guard: green before BKL-343 too.
    public function testTagDefaultListIsEnabled(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());

        $this->assertTrue($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(3, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="false"', $html);
    }

    // Guard: green before BKL-343 too.
    public function testTagSortedByReorderFieldAscendingIsEnabled(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('sort', 'position');
        $component->set('dir', 'ASC');

        $this->assertTrue($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(3, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="false"', $html);
    }

    // Guard: green before BKL-343 too.
    public function testTagEmptySortWithDirDescIsEnabledBecauseEmptySortForcesAscending(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('sort', '');
        $component->set('dir', 'DESC');

        $this->assertTrue($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(3, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="false"', $html);
    }

    public function testTagSortedByReorderFieldDescendingIsDisabled(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('sort', 'position');
        $component->set('dir', 'DESC');

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    public function testTagSortedByAnotherColumnIsDisabled(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('sort', 'name');
        $component->set('dir', 'ASC');

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    public function testTagWithActiveSearchIsDisabled(): void
    {
        $this->createTag('Tag 1', 1);
        $this->createTag('Tag 2', 2);
        $this->createTag('Tag 3', 3);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('q', 'Tag');

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    public function testArticleReorderGroupedByStatusIsDisabled(): void
    {
        $this->createArticle('Article One', ArticleStatus::Draft, 1);
        $this->createArticle('Article Two', ArticleStatus::Published, 2);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article-reorder'],
        )->actingAs($this->createAdminUser());
        $component->set('groupBy', 'status');

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    public function testArticleReorderInDraftTabIsDisabled(): void
    {
        $this->createArticle('Article One', ArticleStatus::Draft, 1);
        $this->createArticle('Article Two', ArticleStatus::Published, 2);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article-reorder'],
        )->actingAs($this->createAdminUser());
        $component->set('tab', 'draft');

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    // Guard: green before BKL-343 too.
    public function testArticleReorderInAllTabIsEnabledBecauseTheTabHasNoQuery(): void
    {
        $this->createArticle('Article One', ArticleStatus::Draft, 1);
        $this->createArticle('Article Two', ArticleStatus::Published, 2);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article-reorder'],
        )->actingAs($this->createAdminUser());
        $component->set('tab', 'all');

        $this->assertTrue($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(2, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="false"', $html);
    }

    public function testTagOnSecondPageIsDisabled(): void
    {
        for ($i = 1; $i <= 16; ++$i) {
            $this->createTag('Tag ' . $i, $i);
        }

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'tag'],
        )->actingAs($this->createAdminUser());
        $component->set('page', 2);

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    public function testArticleReorderWithActiveFilterIsDisabled(): void
    {
        $this->createArticle('Article One', ArticleStatus::Draft, 1);
        $this->createArticle('Article Two', ArticleStatus::Published, 2);

        $component = $this->createLiveComponent(
            name: 'Admin:ResourceList',
            data: ['resourceSlug' => 'article-reorder'],
        )->actingAs($this->createAdminUser());
        $component->set('filters', ['status' => ArticleStatus::Draft->value]);

        $this->assertFalse($component->component()->isReorderEnabled());

        $html = $component->render()->toString();
        $this->assertSame(0, substr_count($html, 'data-lumine-reorder-target="handle"'));
        $this->assertStringContainsString('data-lumine-reorder-disabled-value="true"', $html);
    }

    private function createTag(string $name, int $position): Tag
    {
        $tag = (new Tag())->setName($name)->setPosition($position);
        $this->em->persist($tag);
        $this->em->flush();

        return $tag;
    }

    private function createArticle(string $title, ArticleStatus $status, int $viewCount): Article
    {
        $article = (new Article())->setTitle($title)->setStatus($status)->setViewCount($viewCount);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }

    private function createAdminUser(): User
    {
        $user = (new User())
            ->setName('ReorderTest Admin')
            ->setEmail('reorder-test-admin@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
