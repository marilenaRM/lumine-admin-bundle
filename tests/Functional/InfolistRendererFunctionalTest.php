<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Infolist\InfolistRenderer;
use LumineAdmin\Infolist\RepeatableEntry;
use LumineAdmin\Infolist\TableEntry;
use LumineAdmin\Infolist\TextEntry;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Tests\Application\Entity\Comment;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Verifies that the show page renders correctly when InfolistRenderer is in use.
 */
final class InfolistRendererFunctionalTest extends WebTestCase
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

    private function createAdminUser(
        string $name = 'Admin',
        string $email = 'admin@infolist-test.com',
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

    private function createArticle(string $title): Article
    {
        $article = (new Article())->setTitle($title);
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }

    public function testArticleShowRendersInfolistWithTextBadgeAndIcon(): void
    {
        $article = $this->createArticle('Renderer coverage');
        $article
            ->setStatus(ArticleStatus::Published)
            ->setFeatured(true)
            ->setKeywords(['symfony', 'ux'])
            ->setTakeaways(['Point one', 'Point two'])
            ->setCoverImage('cover.png')
            ->setContent('<p>Hello <strong>world</strong></p>');
        $article->addComment((new Comment())->setAuthor('Tester')->setContent('Looks good'));
        $this->em->flush();

        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', "/admin/article/{$article->getId()}");

        $this->assertResponseIsSuccessful();

        // Section header is rendered
        $this->assertSelectorTextContains('body', 'Article overview');

        // TextEntry — title
        $this->assertSelectorTextContains('body', 'Renderer coverage');

        // BadgeEntry — status (translated, not the raw enum value)
        $this->assertSelectorTextContains('body', 'Published');

        // IconEntry — featured (star icon rendered)
        $content = (string) $this->client->getResponse()->getContent();
        $this->assertStringContainsString('data-icon="star"', $content);

        // ImageEntry — cover
        $this->assertSelectorExists('img[src="/uploads/images/cover.png"]');

        // RichTextEntry — content (sanitized, XSS script stripped)
        $this->assertSelectorTextContains('body', 'Hello');
        $this->assertStringNotContainsString('<script>alert(1)</script>', $content);

        // KeyValueEntry — keywords
        $this->assertSelectorTextContains('body', 'symfony');

        // RepeatableEntry — takeaways
        $this->assertSelectorTextContains('body', 'Point one');
        $this->assertSelectorTextContains('body', 'Point two');

        // TableEntry — comments
        $this->assertSelectorTextContains('body', 'Tester');
        $this->assertSelectorTextContains('body', 'Looks good');
    }

    public function testTableEntryHidesASoftDeletedComment(): void
    {
        $article = $this->createArticle('Comment moderation coverage');
        $article->addComment((new Comment())->setAuthor('Visible Author')->setContent('Visible content'));
        $article->addComment(
            (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable()),
        );
        $this->em->flush();

        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', "/admin/article/{$article->getId()}");

        $this->assertResponseIsSuccessful();

        // Scoped to the infolist's own container (`.max-w-2xl`, unique on this page):
        // `body` also holds the ArticleCommentsRelationManager table further down the
        // show page, which BKL-361 already filters, so a `body`-wide assertion would
        // pass even if the infolist TableEntry itself rendered every row.
        $this->assertSelectorTextContains('.max-w-2xl', 'Visible Author');
        $this->assertSelectorTextContains('.max-w-2xl', 'Visible content');
        $this->assertSelectorTextNotContains('.max-w-2xl', 'Deleted Author');
        $this->assertSelectorTextNotContains('.max-w-2xl', 'Deleted content');
    }

    public function testTableEntryOverNonEntityRowsIsNotFiltered(): void
    {
        // TableEntry has always accepted rows that are not Doctrine entities
        // (stdClass, a DTO, a value object): the soft-delete filter added for
        // BKL-370 must not call getClassMetadata() on such a class, since the
        // metadata factory throws MappingException for anything it does not
        // recognize as mapped.
        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);

        $entry = TableEntry::make('lines')
            ->columns([TextEntry::make('sku')])
            ->stateUsing(static fn (): array => [(object) ['sku' => 'A1'], (object) ['sku' => 'B2']]);

        $data = $renderer->buildEntry($entry, new \stdClass());

        self::assertSame('table', $data['type']);
        self::assertCount(2, $data['rows']);
        self::assertSame('A1', $data['rows'][0][0]['state']);
        self::assertSame('B2', $data['rows'][1][0]['state']);
    }

    public function testTableEntryFiltersASoftDeletedCommentLoadedAsADoctrineProxy(): void
    {
        // Regression for the fix applied over isTransient(): a Doctrine proxy's
        // class name (Proxies\__CG__\... when native lazy objects are off, the
        // default on PHP 8.3/ORM 2.x) is not the mapped entity's own class name,
        // so filterSoftDeletedRows() must resolve metadata for the *initialized*
        // object rather than trust each row's raw ::class.
        $article = $this->createArticle('Proxy coverage');
        $comment = (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable());
        $article->addComment($comment);
        $this->em->flush();
        $commentId = $comment->getId();
        $this->em->clear();

        $proxy = $this->em->getReference(Comment::class, $commentId);
        self::assertNotNull($proxy);

        if ($proxy::class === Comment::class) {
            self::markTestSkipped('Native lazy objects are enabled on this PHP/ORM configuration: getReference() returns the entity class directly, with no distinct proxy class to reproduce this regression against.');
        }

        $this->em->initializeObject($proxy);

        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $entry = TableEntry::make('rows')
            ->columns([TextEntry::make('author')])
            ->stateUsing(static fn (): array => [$proxy]);
        $data = $renderer->buildEntry($entry, new \stdClass());

        self::assertSame([], $data['rows'], 'A soft-deleted Comment loaded as a Doctrine proxy must be filtered out, like an already-initialized entity.');
    }

    public function testRepeatableEntryHidesASoftDeletedComment(): void
    {
        $article = $this->createArticle('Repeatable moderation coverage');
        $article->addComment((new Comment())->setAuthor('Visible Author')->setContent('Visible content'));
        $article->addComment(
            (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable()),
        );
        $this->em->flush();

        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $entry = RepeatableEntry::make('comments')->schema([TextEntry::make('author')]);
        $data = $renderer->buildEntry($entry, $article);

        self::assertSame('repeatable', $data['type']);
        self::assertCount(1, $data['rows']);
        self::assertSame('Visible Author', $data['rows'][0][0]['state']);
        self::assertFalse($data['empty']);
    }

    #[DataProvider('allSoftDeletedEntryProvider')]
    public function testAnEntryWhoseChildrenAreAllSoftDeletedIsEmpty(\Closure $makeEntry): void
    {
        $article = $this->createArticle('All comments moderated');
        $article->addComment(
            (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable()),
        );
        $this->em->flush();

        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $data = $renderer->buildEntry($makeEntry(), $article);

        self::assertSame([], $data['rows']);
        self::assertTrue($data['empty']);
    }

    public static function allSoftDeletedEntryProvider(): iterable
    {
        yield 'table' => [static fn (): TableEntry => TableEntry::make('comments')->columns([TextEntry::make('author')])];
        yield 'repeatable' => [static fn (): RepeatableEntry => RepeatableEntry::make('comments')->schema([TextEntry::make('author')])];
    }

    #[DataProvider('nonObjectAfterEntityProvider')]
    public function testANonObjectItemAfterAnEntityIsKept(\Closure $makeEntry): void
    {
        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $data = $renderer->buildEntry($makeEntry(), new \stdClass());

        self::assertCount(1, $data['rows']);
        self::assertSame('plain', $data['rows'][0][0]['state']);
    }

    public static function nonObjectAfterEntityProvider(): iterable
    {
        $makeSoftDeletedComment = static function (): Comment {
            return (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable());
        };

        yield 'table' => [static function () use ($makeSoftDeletedComment): TableEntry {
            return TableEntry::make('items')
                ->columns([TextEntry::make('value')])
                ->stateUsing(static fn (): array => [$makeSoftDeletedComment(), 'plain']);
        }];

        yield 'repeatable' => [static function () use ($makeSoftDeletedComment): RepeatableEntry {
            return RepeatableEntry::make('items')
                ->schema([TextEntry::make('value')])
                ->stateUsing(static fn (): array => [$makeSoftDeletedComment(), 'plain']);
        }];
    }

    #[DataProvider('nonObjectBeforeEntityProvider')]
    public function testANonObjectItemBeforeASoftDeletedEntityIsKeptWhileTheEntityIsFiltered(\Closure $makeEntry): void
    {
        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $data = $renderer->buildEntry($makeEntry(), new \stdClass());

        self::assertCount(1, $data['rows']);
        self::assertSame('note', $data['rows'][0][0]['state']);
    }

    public static function nonObjectBeforeEntityProvider(): iterable
    {
        $makeSoftDeletedComment = static function (): Comment {
            return (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable());
        };

        yield 'table' => [static function () use ($makeSoftDeletedComment): TableEntry {
            return TableEntry::make('items')
                ->columns([TextEntry::make('value')])
                ->stateUsing(static fn (): array => ['note', $makeSoftDeletedComment()]);
        }];

        yield 'repeatable' => [static function () use ($makeSoftDeletedComment): RepeatableEntry {
            return RepeatableEntry::make('items')
                ->schema([TextEntry::make('value')])
                ->stateUsing(static fn (): array => ['note', $makeSoftDeletedComment()]);
        }];
    }

    #[DataProvider('mixedObjectClassesProvider')]
    public function testAnObjectRowOfADifferentClassBeforeASoftDeletedEntityIsKeptWhileTheEntityIsFiltered(\Closure $makeEntry): void
    {
        // Guards the per-class memo in filterSoftDeletedRows(): a regression that
        // cached only the first resolved resource (instead of one per $row::class)
        // would filter this stdClass row too, since it would wrongly reuse the
        // Comment resource resolved for the following row.
        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $data = $renderer->buildEntry($makeEntry(), new \stdClass());

        self::assertCount(1, $data['rows']);
        self::assertSame('x', $data['rows'][0][0]['state']);
    }

    public static function mixedObjectClassesProvider(): iterable
    {
        $makeSoftDeletedComment = static function (): Comment {
            return (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable());
        };

        yield 'table' => [static function () use ($makeSoftDeletedComment): TableEntry {
            return TableEntry::make('items')
                ->columns([TextEntry::make('value')])
                ->stateUsing(static fn (): array => [(object) ['value' => 'x'], $makeSoftDeletedComment()]);
        }];

        yield 'repeatable' => [static function () use ($makeSoftDeletedComment): RepeatableEntry {
            return RepeatableEntry::make('items')
                ->schema([TextEntry::make('value')])
                ->stateUsing(static fn (): array => [(object) ['value' => 'x'], $makeSoftDeletedComment()]);
        }];
    }

    public function testRepeatableEntryOverNonEntityRowsIsNotFiltered(): void
    {
        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);

        $entry = RepeatableEntry::make('lines')
            ->schema([TextEntry::make('sku')])
            ->stateUsing(static fn (): array => [(object) ['sku' => 'A1'], (object) ['sku' => 'B2']]);

        $data = $renderer->buildEntry($entry, new \stdClass());

        self::assertSame('repeatable', $data['type']);
        self::assertCount(2, $data['rows']);
        self::assertSame('A1', $data['rows'][0][0]['state']);
        self::assertSame('B2', $data['rows'][1][0]['state']);
    }

    public function testRepeatableEntryFiltersASoftDeletedCommentLoadedAsADoctrineProxy(): void
    {
        $article = $this->createArticle('Repeatable proxy coverage');
        $comment = (new Comment())->setAuthor('Deleted Author')->setContent('Deleted content')->setDeletedAt(new \DateTimeImmutable());
        $article->addComment($comment);
        $this->em->flush();
        $commentId = $comment->getId();
        $this->em->clear();

        $proxy = $this->em->getReference(Comment::class, $commentId);
        self::assertNotNull($proxy);

        if ($proxy::class === Comment::class) {
            self::markTestSkipped('Native lazy objects are enabled on this PHP/ORM configuration: getReference() returns the entity class directly, with no distinct proxy class to reproduce this regression against.');
        }

        $this->em->initializeObject($proxy);

        /** @var InfolistRenderer $renderer */
        $renderer = static::getContainer()->get(InfolistRenderer::class);
        $entry = RepeatableEntry::make('rows')
            ->schema([TextEntry::make('author')])
            ->stateUsing(static fn (): array => [$proxy]);
        $data = $renderer->buildEntry($entry, new \stdClass());

        self::assertSame([], $data['rows'], 'A soft-deleted Comment loaded as a Doctrine proxy must be filtered out, like an already-initialized entity.');
    }

    public function testArticleShowWithNoOptionalDataUsesPlaceholders(): void
    {
        $article = $this->createArticle('Minimal article');
        $this->em->flush();

        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', "/admin/article/{$article->getId()}");

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'No cover image');
        $this->assertSelectorTextContains('body', 'No content');
    }

    #[DataProvider('statusBadgeLocaleProvider')]
    public function testStatusBadgeIsTranslatedAndKeepsItsColorInEveryLocale(
        string $locale,
        ArticleStatus $status,
        string $expectedText,
        string $expectedBadgeClass,
    ): void {
        $article = $this->createArticle('Locale coverage')
            ->setStatus($status)
            ->setFeatured(true);
        $this->em->flush();

        $this->client->loginUser($this->createAdminUser());
        $this->client->setServerParameter('HTTP_ACCEPT_LANGUAGE', $locale);
        $crawler = $this->client->request('GET', "/admin/article/{$article->getId()}");

        $this->assertResponseIsSuccessful();

        // Before the fix, this badge showed the raw enum value ('published'/'draft'),
        // never $expectedText, in any locale.
        $badge = $crawler->filterXPath(
            '//dt[normalize-space()="Status" or normalize-space()="Statut"]/following-sibling::dd[1]//span',
        );
        self::assertStringContainsString($expectedText, $badge->text());
        self::assertStringContainsString($expectedBadgeClass, (string) $badge->attr('class'));

        // Featured icon entry: translated label, star icon, yellow color — with no
        // formatStateUsing() on the entry.
        $content = (string) $this->client->getResponse()->getContent();
        $this->assertStringContainsString('data-icon="star"', $content);
        $featuredText = 'fr' === $locale ? 'En vedette' : 'Featured';
        $this->assertSelectorTextContains('span[data-icon="star"]', $featuredText);
        $this->assertSelectorExists('span[data-icon="star"].text-yellow-600');
    }

    public static function statusBadgeLocaleProvider(): array
    {
        return [
            'en / Published' => ['en', ArticleStatus::Published, 'Published', 'bg-green-100'],
            'fr / Published' => ['fr', ArticleStatus::Published, 'Publié', 'bg-green-100'],
            'en / Draft' => ['en', ArticleStatus::Draft, 'Draft', 'bg-ink-100'],
            'fr / Draft' => ['fr', ArticleStatus::Draft, 'Brouillon', 'bg-ink-100'],
        ];
    }
}
