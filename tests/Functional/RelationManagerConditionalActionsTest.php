<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\Comment;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Admin\RelationManagers\ConditionalActionsArticleResource as ArticleResource;
use LumineAdmin\Tests\Fixtures\Admin\RelationManagers\ConditionalActionsCommentsRelationManager as Rm;
use LumineAdmin\Tests\Fixtures\Admin\RelationManagers\ConditionalCreateOnlyCommentsRelationManager as CreateOnlyRm;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * BKL-384: relation manager create/edit/delete must enforce the action's
 * visibleWhen()/disabledWhen() on direct requests, like a resource's create does.
 */
final class RelationManagerConditionalActionsTest extends WebTestCase
{
    private const SLUG = 'article-conditional-relation';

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
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user", article RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    protected function tearDown(): void
    {
        Rm::reset();
        CreateOnlyRm::reset();
        ArticleResource::$recordEditable = true;
        parent::tearDown();
    }

    // --- Create ---

    // AC1: a hidden create action answers 403 to GET and POST and persists no child.
    #[DataProvider('httpMethods')]
    public function testCreateHiddenReturns403(string $method): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser());
        // A valid form token, read while the action is still available, so the 403 cannot be a CSRF failure.
        $token = $this->formToken($this->newUrl($article));
        Rm::$createVisible = false;

        $this->client->request($method, $this->newUrl($article), 'POST' === $method ? ['form' => ['content' => 'Injected', '_token' => $token]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertSame(0, $this->countComments());
    }

    // AC2: a disabled create action answers 403 to GET and POST and persists no child.
    #[DataProvider('httpMethods')]
    public function testCreateDisabledReturns403(string $method): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser());
        // A valid form token, read while the action is still available, so the 403 cannot be a CSRF failure.
        $token = $this->formToken($this->newUrl($article));
        Rm::$createDisabled = true;

        $this->client->request($method, $this->newUrl($article), 'POST' === $method ? ['form' => ['content' => 'Injected', '_token' => $token]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertSame(0, $this->countComments());
    }

    // AC3: control for AC1/AC2, a visible and enabled create action renders the form and creates the child.
    public function testCreateAvailableRendersAndCreates(): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', $this->newUrl($article));
        $this->assertResponseStatusCodeSame(200);

        $this->client->submit($crawler->selectButton('Create')->form(['form[content]' => 'Created']));
        $this->assertResponseRedirects();
        $this->assertSame(1, $this->countComments());
    }

    // AC4: the create conditions receive a null subject (there is no record yet).
    public function testCreateConditionsReceiveNullSubject(): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser());

        $this->client->request('GET', $this->newUrl($article));

        $this->assertResponseStatusCodeSame(200);
        $this->assertNull(Rm::$createSubject);
    }

    // AC5: requireRole() and the conditions are both enforced on the create action.
    #[DataProvider('createRoleMatrix')]
    public function testCreateRoleMatrix(array $roles, bool $visible, bool $disabled, int $expectedStatus): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser(roles: $roles));
        Rm::$createVisible = $visible;
        Rm::$createDisabled = $disabled;

        $this->client->request('GET', $this->newUrl($article));

        $this->assertResponseStatusCodeSame($expectedStatus);
    }

    /**
     * @return iterable<string, array{list<string>, bool, bool, int}>
     */
    public static function createRoleMatrix(): iterable
    {
        yield 'no role' => [['ROLE_ADMIN'], true, false, 403];
        yield 'role, hidden' => [['ROLE_ADMIN', 'ROLE_REL_CREATE'], false, false, 403];
        yield 'role, disabled' => [['ROLE_ADMIN', 'ROLE_REL_CREATE'], true, true, 403];
        yield 'role, available' => [['ROLE_ADMIN', 'ROLE_REL_CREATE'], true, false, 200];
    }

    // AC8: the POST is guarded on its own; a form rendered while allowed cannot be submitted once the action is disabled.
    public function testCreatePostIsGuardedIndependentlyOfTheForm(): void
    {
        $article = $this->createArticle();
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', $this->newUrl($article));
        $this->assertResponseStatusCodeSame(200);
        $form = $crawler->selectButton('Create')->form(['form[content]' => 'Too late']);

        Rm::$createDisabled = true;
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(403);
        $this->assertSame(0, $this->countComments());
    }

    // --- Edit ---

    // AC6: a hidden or disabled edit action answers 403 to GET and POST and leaves the child unchanged.
    #[DataProvider('editBlockedStates')]
    public function testEditBlockedReturns403(string $method, bool $visible, bool $disabled): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        // A valid form token, read while the action is still available, so the 403 cannot be a CSRF failure.
        $token = $this->formToken($this->editUrl($article, $commentId));
        Rm::$editVisible = $visible;
        Rm::$editDisabled = $disabled;

        $this->client->request($method, $this->editUrl($article, $commentId), 'POST' === $method ? ['form' => ['content' => 'Changed', '_token' => $token]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertSame('Original', $this->findComment($commentId)?->getContent());
    }

    /**
     * @return iterable<string, array{string, bool, bool}>
     */
    public static function editBlockedStates(): iterable
    {
        yield 'GET hidden' => ['GET', false, false];
        yield 'GET disabled' => ['GET', true, true];
        yield 'POST hidden' => ['POST', false, false];
        yield 'POST disabled' => ['POST', true, true];
    }

    // AC6 control: an available edit action renders, updates the child and receives the child as subject.
    public function testEditAvailableUpdatesAndReceivesTheChild(): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->client->request('GET', $this->editUrl($article, $commentId));
        $this->assertResponseStatusCodeSame(200);
        $this->assertInstanceOf(Comment::class, Rm::$editSubject);
        $this->assertSame($commentId, Rm::$editSubject->getId());

        $this->client->submit($crawler->selectButton('Save')->form(['form[content]' => 'Changed']));
        $this->assertResponseRedirects();
        $this->assertSame('Changed', $this->findComment($commentId)?->getContent());
    }

    // --- Delete ---

    // AC7: a hidden or disabled delete action answers 403 even with a valid CSRF token, and the child survives.
    #[DataProvider('deleteBlockedStates')]
    public function testDeleteBlockedReturns403(bool $visible, bool $disabled): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$deleteVisible = $visible;
        Rm::$deleteDisabled = $disabled;

        $this->postDelete($article, $commentId);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNotNull($this->findComment($commentId));
        $this->assertNull($this->findComment($commentId)->getDeletedAt());
    }

    /**
     * @return iterable<string, array{bool, bool}>
     */
    public static function deleteBlockedStates(): iterable
    {
        yield 'hidden' => [false, false];
        yield 'disabled' => [true, true];
    }

    // AC7 control: an available delete action, same valid CSRF token, deletes the child and receives it as subject.
    public function testDeleteAvailableDeletesAndReceivesTheChild(): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());

        $this->postDelete($article, $commentId);

        $this->assertResponseRedirects();
        $this->assertInstanceOf(Comment::class, Rm::$deleteSubject);
        $comment = $this->findComment($commentId);
        $this->assertTrue(null === $comment || null !== $comment->getDeletedAt());
    }

    // Boolean mirror in ReactiveFormController: a hidden or disabled CreateAction, the only action of the manager, denies the preview.
    #[DataProvider('createBlockedStates')]
    public function testReactiveComputeDeniedWhenOnlyCreateActionIsBlocked(bool $visible, bool $disabled): void
    {
        $this->client->loginUser($this->createAdminUser());
        CreateOnlyRm::$visible = $visible;
        CreateOnlyRm::$disabled = $disabled;

        $this->postCompute();

        $this->assertResponseStatusCodeSame(403);
    }

    // Control for the test above: visible and enabled answers 200, and the condition got a null subject.
    public function testReactiveComputeAllowedWhenOnlyCreateActionIsAvailable(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->postCompute();

        $this->assertResponseStatusCodeSame(200);
        $this->assertNull(CreateOnlyRm::$subject);
    }

    // --- BKL-389: relation manager controls are rendered only when the request they trigger would pass ---

    // AC8: control, with every check passing each surface renders the create link, the edit link and the delete form.
    #[DataProvider('surfaces')]
    public function testControlsAreRenderedWhenEveryCheckPasses(string $urlFormat): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(1, $this->createLinks($crawler));
        $this->assertNotEmpty($this->createLinks($crawler)->attr('href'));
        $this->assertCount(0, $this->greyedAdd($crawler));
        $this->assertCount(1, $this->editLinks($crawler, $commentId));
        $this->assertCount(1, $this->deleteForms($crawler, $commentId));
    }

    // AC1: a create action hidden by visibleWhen() leaves neither a link nor a greyed anchor; row controls stay.
    #[DataProvider('surfaces')]
    public function testCreateControlIsAbsentWhenCreateIsHidden(string $urlFormat): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$createVisible = false;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(0, $this->createLinks($crawler));
        $this->assertCount(0, $this->greyedAdd($crawler));
        $this->assertCount(1, $this->editLinks($crawler, $commentId));
        $this->assertCount(1, $this->deleteForms($crawler, $commentId));
    }

    // AC2: a create action disabled by disabledWhen() is a single greyed-out anchor without href.
    #[DataProvider('surfaces')]
    public function testCreateControlIsGreyedOutWhenCreateIsDisabled(string $urlFormat): void
    {
        $article = $this->createArticle();
        $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$createDisabled = true;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(0, $this->createLinks($crawler));
        $greyed = $this->greyedAdd($crawler);
        $this->assertCount(1, $greyed);
        $this->assertStringContainsString('cursor-not-allowed', (string) $greyed->attr('class'));
        $this->assertStringContainsString('opacity-50', (string) $greyed->attr('class'));
    }

    // AC3: the edit link of a row is absent when edit is hidden or disabled; the delete form stays.
    #[DataProvider('surfacesWithBlockedStates')]
    public function testEditLinkIsAbsentWhenEditIsHiddenOrDisabled(string $urlFormat, bool $visible, bool $disabled): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$editVisible = $visible;
        Rm::$editDisabled = $disabled;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(0, $this->editLinks($crawler, $commentId));
        $this->assertCount(1, $this->deleteForms($crawler, $commentId));
    }

    // AC4: the delete form of a row is absent when delete is hidden or disabled; the edit link stays.
    #[DataProvider('surfacesWithBlockedStates')]
    public function testDeleteFormIsAbsentWhenDeleteIsHiddenOrDisabled(string $urlFormat, bool $visible, bool $disabled): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$deleteVisible = $visible;
        Rm::$deleteDisabled = $disabled;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(0, $this->deleteForms($crawler, $commentId));
        $this->assertCount(1, $this->editLinks($crawler, $commentId));
    }

    // AC5: conditions are evaluated per row, with that row's record.
    #[DataProvider('surfaces')]
    public function testEditConditionIsEvaluatedPerRow(string $urlFormat): void
    {
        $article = $this->createArticle();
        $firstId = $this->createComment($article);
        $secondId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        Rm::$editHiddenForId = $firstId;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertCount(0, $this->editLinks($crawler, $firstId));
        $this->assertCount(1, $this->editLinks($crawler, $secondId));
    }

    // AC5: the create conditions receive null, the edit and delete conditions a rendered row.
    #[DataProvider('surfaces')]
    public function testConditionsReceiveTheExpectedSubjects(string $urlFormat): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());

        $this->getSurface($urlFormat, $article);

        $this->assertNull(Rm::$createSubject);
        $this->assertInstanceOf(Comment::class, Rm::$editSubject);
        $this->assertSame($commentId, Rm::$editSubject->getId());
        $this->assertInstanceOf(Comment::class, Rm::$deleteSubject);
        $this->assertSame($commentId, Rm::$deleteSubject->getId());
    }

    // AC6: a user lacking the actions' requireRole() sees no control, the rows are still rendered.
    #[DataProvider('surfaces')]
    public function testNoControlIsRenderedWithoutTheActionRoles(string $urlFormat): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser(roles: ['ROLE_ADMIN']));

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertStringContainsString('Original', $crawler->filter('table')->text());
        $this->assertCount(0, $this->createLinks($crawler));
        $this->assertCount(0, $this->greyedAdd($crawler));
        $this->assertCount(0, $this->editLinks($crawler, $commentId));
        $this->assertCount(0, $this->deleteForms($crawler, $commentId));
    }

    // AC7: without LUMINE_ADMIN_EDIT on the parent, the page answers 200 with its rows and no control.
    #[DataProvider('readOnlySurfaces')]
    public function testNoControlIsRenderedWhenTheParentIsNotEditable(string $urlFormat): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser());
        ArticleResource::$recordEditable = false;

        $crawler = $this->getSurface($urlFormat, $article);

        $this->assertStringContainsString('Original', $crawler->filter('table')->text());
        $this->assertCount(0, $this->createLinks($crawler));
        $this->assertCount(0, $this->greyedAdd($crawler));
        $this->assertCount(0, $this->editLinks($crawler, $commentId));
        $this->assertCount(0, $this->deleteForms($crawler, $commentId));
    }

    // AC9: the direct-request guard still answers 403 to a user lacking the edit action's role.
    public function testRelationEditReturns403WithoutTheEditRole(): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser(roles: ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_REL_CREATE']));

        $this->client->request('GET', $this->editUrl($article, $commentId));

        $this->assertResponseStatusCodeSame(403);
    }

    // AC9: the direct-request guard still answers 403 to a user lacking the delete action's role.
    public function testRelationDeleteReturns403WithoutTheDeleteRole(): void
    {
        $article = $this->createArticle();
        $commentId = $this->createComment($article);
        $this->client->loginUser($this->createAdminUser(roles: ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_REL_CREATE', 'ROLE_REL_EDIT']));

        $this->postDelete($article, $commentId);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNotNull($this->findComment($commentId));
        $this->assertNull($this->findComment($commentId)->getDeletedAt());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function surfaces(): iterable
    {
        yield 'show' => ['/admin/article-conditional-relation/%d'];
        yield 'edit' => ['/admin/article-conditional-relation/%d/edit'];
        yield 'list' => ['/admin/article-conditional-relation/%d/relation/comments'];
    }

    /**
     * The edit page itself answers 403 when the parent is not editable.
     *
     * @return iterable<string, array{string}>
     */
    public static function readOnlySurfaces(): iterable
    {
        yield 'show' => ['/admin/article-conditional-relation/%d'];
        yield 'list' => ['/admin/article-conditional-relation/%d/relation/comments'];
    }

    /**
     * @return iterable<string, array{string, bool, bool}>
     */
    public static function surfacesWithBlockedStates(): iterable
    {
        foreach (self::surfaces() as $surface => [$urlFormat]) {
            yield $surface.', hidden' => [$urlFormat, false, false];
            yield $surface.', disabled' => [$urlFormat, true, true];
        }
    }

    /**
     * @return iterable<string, array{bool, bool}>
     */
    public static function createBlockedStates(): iterable
    {
        yield 'hidden' => [false, false];
        yield 'disabled' => [true, true];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function httpMethods(): iterable
    {
        yield 'GET' => ['GET'];
        yield 'POST' => ['POST'];
    }

    // --- Helpers ---

    private function newUrl(Article $article): string
    {
        return sprintf('/admin/%s/%d/relation/comments/new', self::SLUG, $article->getId());
    }

    private function editUrl(Article $article, int $commentId): string
    {
        return sprintf('/admin/%s/%d/relation/comments/%d/edit', self::SLUG, $article->getId(), $commentId);
    }

    private function getSurface(string $urlFormat, Article $article): Crawler
    {
        $crawler = $this->client->request('GET', sprintf($urlFormat, $article->getId()));
        $this->assertResponseStatusCodeSame(200);

        return $crawler;
    }

    private function createLinks(Crawler $crawler): Crawler
    {
        return $crawler->filter('a[href*="/relation/comments/new"]');
    }

    private function greyedAdd(Crawler $crawler): Crawler
    {
        return $crawler
            ->filter('a[aria-disabled="true"][tabindex="-1"]:not([href])')
            ->reduce(static fn (Crawler $node): bool => str_contains($node->text(), 'Add'));
    }

    private function editLinks(Crawler $crawler, int $commentId): Crawler
    {
        return $crawler->filter(sprintf('a[href*="/relation/comments/%d/edit"]', $commentId));
    }

    private function deleteForms(Crawler $crawler, int $commentId): Crawler
    {
        return $crawler->filter(sprintf('form[action*="/relation/comments/%d/delete"]', $commentId));
    }

    private function formToken(string $url): string
    {
        $crawler = $this->client->request('GET', $url);
        $this->assertResponseStatusCodeSame(200);

        return (string) $crawler->filter('input[name="form[_token]"]')->attr('value');
    }

    private function postDelete(Article $article, int $commentId): void
    {
        // Seed a known CSRF token in the session so a 403 cannot be explained by the token.
        $this->client->request('GET', sprintf('/admin/%s', self::SLUG));
        $session = $this->client->getRequest()->getSession();
        $token = 'test_conditional_relation_delete_token';
        $session->set(sprintf('_csrf/relation_delete.%s.comments.%d', self::SLUG, $commentId), $token);
        $session->save();

        $this->client->request('POST', sprintf('/admin/%s/%d/relation/comments/%d/delete', self::SLUG, $article->getId(), $commentId), [
            '_token' => $token,
        ]);
    }

    private function postCompute(): void
    {
        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'article-conditional-create-only',
                'relationship' => 'comments',
                'formValues' => ['content' => 'x'],
            ], \JSON_THROW_ON_ERROR)
        );
    }

    private function countComments(): int
    {
        $this->em->clear();

        return $this->em->getRepository(Comment::class)->count([]);
    }

    private function findComment(int $id): ?Comment
    {
        $this->em->clear();

        return $this->em->getRepository(Comment::class)->find($id);
    }

    private function createArticle(): Article
    {
        $article = (new Article())->setTitle('Conditional relation article');
        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }

    private function createComment(Article $article): int
    {
        $comment = (new Comment())
            ->setAuthor('Alice')
            ->setContent('Original')
            ->setArticle($this->em->getReference(Article::class, $article->getId()));
        $this->em->persist($comment);
        $this->em->flush();
        $id = $comment->getId();
        $this->em->clear();

        return $id;
    }

    /**
     * @param list<string> $roles
     */
    private function createAdminUser(array $roles = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_REL_CREATE', 'ROLE_REL_EDIT', 'ROLE_REL_DELETE']): User
    {
        $user = (new User())
            ->setName('Admin')
            ->setEmail('admin@test.com')
            ->setRoles($roles)
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
