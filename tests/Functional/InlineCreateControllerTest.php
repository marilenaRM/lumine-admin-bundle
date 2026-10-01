<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Field\FieldPermissionValidationConflictException;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Admin\InlineCreate\ConditionalCreateTagResource;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

final class InlineCreateControllerTest extends WebTestCase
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

    protected function tearDown(): void
    {
        ConditionalCreateTagResource::reset();
        parent::tearDown();
    }

    public function testRedirectsWhenUnauthenticated(): void
    {
        $this->client->request('GET', '/admin/inline-create/tag');
        $this->assertResponseRedirects();
    }

    public function testReturns404ForUnknownResource(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/nonexistent-slug-xyz-abc');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testFormRendersForAuthorizedUser(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/tag');

        $this->assertResponseIsSuccessful();
        $this->assertStringContainsString(
            'inline-create-frame',
            (string) $this->client->getResponse()->getContent(),
        );
    }

    public function testSubmitCreatesEntityAndReturns201(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/tag');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'InlineTagCreated';
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(201);

        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        $this->assertNotNull($data['id']);
        $this->assertIsString($data['label']);
        $this->assertNotEmpty($data['label']);

        $this->em->clear();
        $tag = $this->em->getRepository(Tag::class)->findOneBy(['name' => 'InlineTagCreated']);
        $this->assertNotNull($tag);
    }

    // Note has no __toString(): the label comes from AbstractResource::getEntityLabel() (BKL-353).
    public function testSubmitLabelsAnEntityWithoutToString(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/note');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[title]'] = 'Inline note without toString';
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(201);

        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        $this->assertNotNull($data['id']);
        $this->assertSame('Inline note without toString', $data['label']);
    }

    public function testSubmitInvalidFormReturns422(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/tag');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = '';
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(422);
    }

    // The inline-create form must receive the resource's configureFormOptions('modal_create') (BKL-328).
    public function testSubmitAppliesResourceFormOptionsAsModalCreate(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/product-form-options');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'Inline Form Options Product';
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringContainsString(
            'configureFormOptions modal_create constraint triggered',
            (string) $this->client->getResponse()->getContent(),
        );

        $this->em->clear();
        $this->assertNull($this->em->getRepository(Product::class)->findOneBy(['name' => 'Inline Form Options Product']));
    }

    // Pinning: already 403 on origin/main (the canCreate() check predates BKL-377).
    #[DataProvider('provideHttpMethods')]
    public function testReturns403WhenCanCreateIsFalse(string $method): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request($method, '/admin/inline-create/no-create-tag');
        $this->assertResponseStatusCodeSame(403);
    }

    // Pinning: already 403 on origin/main (the "create action configured" check predates BKL-377).
    #[DataProvider('provideHttpMethods')]
    public function testDeniesInlineCreateWhenNoCreateActionConfigured(string $method): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request($method, '/admin/inline-create/inline-create-no-create-action-tag');
        $this->assertResponseStatusCodeSame(403);
    }

    // BKL-377 AC1: CreateAction::requireRole() is enforced on both inline-create routes.
    #[DataProvider('provideHttpMethods')]
    public function testDeniesInlineCreateWithoutCreateActionRequiredRole(string $method): void
    {
        $name = 'RoleDenied' . $method;
        $this->client->loginUser($this->createAdminUser());
        $this->client->request($method, '/admin/inline-create/inline-create-role-gated-tag', $method === 'POST' ? ['form' => ['name' => $name]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNoTagNamed($name);
    }

    public function testAllowsInlineCreateWithCreateActionRequiredRole(): void
    {
        $this->client->loginUser($this->createAdminUser(roles: ['ROLE_ADMIN', 'ROLE_INLINE_CREATE_TAG']));
        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-role-gated-tag');
        $this->assertResponseStatusCodeSame(200);

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'RoleAllowedTag';
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(201);
        $this->assertNotNull($this->em->getRepository(Tag::class)->findOneBy(['name' => 'RoleAllowedTag']));
    }

    // BKL-377 AC2: CreateAction::visibleWhen() is enforced on both inline-create routes.
    #[DataProvider('provideHttpMethods')]
    public function testDeniesInlineCreateWhenCreateActionHidden(string $method): void
    {
        ConditionalCreateTagResource::$visible = false;
        $name = 'HiddenDenied' . $method;
        $this->client->loginUser($this->createAdminUser());
        $this->client->request($method, '/admin/inline-create/inline-create-conditional-tag', $method === 'POST' ? ['form' => ['name' => $name]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNoTagNamed($name);
    }

    // BKL-377 AC2: CreateAction::disabledWhen() is enforced on both inline-create routes.
    #[DataProvider('provideHttpMethods')]
    public function testDeniesInlineCreateWhenCreateActionDisabled(string $method): void
    {
        ConditionalCreateTagResource::$disabled = true;
        $name = 'DisabledDenied' . $method;
        $this->client->loginUser($this->createAdminUser());
        $this->client->request($method, '/admin/inline-create/inline-create-conditional-tag', $method === 'POST' ? ['form' => ['name' => $name]] : []);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNoTagNamed($name);
    }

    // BKL-377 AC2: the POST is guarded on its own, with a VALID CSRF token from a form rendered
    // while the action was still available (a CSRF failure cannot explain the 403).
    public function testDeniesInlineSubmitWhenCreateActionBecomesDisabledAfterFormRendered(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-conditional-tag');
        $this->assertResponseStatusCodeSame(200);

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'LateDisabledTag';

        ConditionalCreateTagResource::$disabled = true;
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(403);
        $this->assertNoTagNamed('LateDisabledTag');
    }

    // BKL-377 AC2: the conditions receive a null subject, as AdminController passes for create.
    public function testConditionalCreateCallbacksReceiveNullSubject(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/inline-create-conditional-tag');

        $this->assertResponseStatusCodeSame(200);
        $this->assertNull(ConditionalCreateTagResource::$lastSubject);
    }

    /**
     * BKL-377 AC3: the three create entry points evaluate the same checks. The control rows (200)
     * guard against an always-deny implementation. The /new and inline-modal URLs are pinning:
     * they already agree on origin/main; only the inline-create URL diverged.
     *
     * @param list<string> $roles
     */
    #[DataProvider('provideCreateEntryPointRows')]
    public function testCreateEntryPointsAgreeOnAccess(string $slug, array $roles, string $state, int $expectedStatus): void
    {
        ConditionalCreateTagResource::$visible = $state !== 'hidden';
        ConditionalCreateTagResource::$disabled = $state === 'disabled';
        $this->client->loginUser($this->createAdminUser(roles: $roles));

        foreach (["/admin/$slug/new", "/admin/$slug/inline-modal/create", "/admin/inline-create/$slug"] as $url) {
            $this->client->request('GET', $url);
            $this->assertSame(
                $expectedStatus,
                $this->client->getResponse()->getStatusCode(),
                sprintf('%s should answer %d for slug "%s" in state "%s".', $url, $expectedStatus, $slug, $state),
            );
        }
    }

    /** @return iterable<string, array{string, list<string>, string, int}> */
    public static function provideCreateEntryPointRows(): iterable
    {
        $admin = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'];

        yield 'plain resource (control)' => ['tag', $admin, 'default', 200];
        yield 'role-gated without the role' => ['inline-create-role-gated-tag', $admin, 'default', 403];
        yield 'role-gated with the role (control)' => ['inline-create-role-gated-tag', [...$admin, 'ROLE_INLINE_CREATE_TAG'], 'default', 200];
        yield 'conditional visible and enabled (control)' => ['inline-create-conditional-tag', $admin, 'default', 200];
        yield 'conditional hidden' => ['inline-create-conditional-tag', $admin, 'hidden', 403];
        yield 'conditional disabled' => ['inline-create-conditional-tag', $admin, 'disabled', 403];
        yield 'no create action' => ['inline-create-no-create-action-tag', $admin, 'default', 403];
        yield 'canCreate false' => ['no-create-tag', $admin, 'default', 403];
        yield 'canCreate role string without the role (default voter)' => ['order-compute-guarded', $admin, 'default', 403];
        yield 'canCreate role string with the role (control)' => ['order-compute-guarded', [...$admin, 'ROLE_COMPUTE_CREATOR'], 'default', 200];
        yield 'application voter grants create over a canCreate() role' => ['inline-create-voter-granted-tag', $admin, 'default', 200];
    }

    /**
     * BKL-395 (DEC-049): with the default voter, the inline path denies a canCreate() role the user lacks with the
     * create page's own message; pinning test, InlineCreateAccess has no canCreate() check of its own.
     */
    #[DataProvider('provideCanCreateRoleDenialRequests')]
    public function testDefaultVoterDeniesACanCreateRoleWithTheCreatePageMessage(string $method, string $url): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->catchExceptions(false);

        $this->expectException(AccessDeniedException::class);
        $this->expectExceptionMessage('Access denied for admin permission "LUMINE_ADMIN_CREATE" on resource "order-compute-guarded".');

        $this->client->request($method, $url);
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideCanCreateRoleDenialRequests(): iterable
    {
        yield 'create page' => ['GET', '/admin/order-compute-guarded/new'];
        yield 'inline GET' => ['GET', '/admin/inline-create/order-compute-guarded'];
        yield 'inline POST' => ['POST', '/admin/inline-create/order-compute-guarded'];
    }

    // BKL-341 AC1: a readOnlyWhen() field renders disabled, as on the full-page create form.
    public function testFormRendersReadOnlyFieldDisabled(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/inline-create-guarded-product');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('input[name="form[description]"][disabled]');
    }

    // BKL-341 AC2: a value forged for a disabled read-only field is not stored.
    public function testSubmitIgnoresAValueForgedForAReadOnlyField(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-guarded-product');
        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'Inline Guarded Product';
        $values = $form->getPhpValues();
        // DomCrawler drops disabled fields from getPhpValues(); forge the POST by hand,
        // exactly what an attacker bypassing the disabled attribute would send.
        $values['form']['description'] = 'Forged description';
        $this->client->request('POST', $form->getUri(), $values);

        $this->assertResponseStatusCodeSame(201);

        $this->em->clear();
        $product = $this->em->getRepository(Product::class)->findOneBy(['name' => 'Inline Guarded Product']);
        $this->assertNotNull($product);
        $this->assertNull($product->getDescription());
    }

    // BKL-341 AC4 (pinning): a value forged for a setPermission()-denied field is already
    // rejected on origin/main; this passes on both states.
    public function testSubmitRejectsAValueForgedForAPermissionDeniedField(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-guarded-product');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('input[name="form[coverImage]"]');

        $form = $crawler->filter('form')->form();
        $form['form[name]'] = 'Inline Permission Denied Product';
        $values = $form->getPhpValues();
        $values['form']['coverImage'] = 'forged.png';
        $this->client->request('POST', $form->getUri(), $values);

        $this->assertResponseStatusCodeSame(422);

        $this->em->clear();
        $this->assertNull($this->em->getRepository(Product::class)->findOneBy(['name' => 'Inline Permission Denied Product']));
    }

    /**
     * BKL-341 AC3: under kernel.debug, inline create now runs FieldPermissionValidationGuard
     * with the merged 'modal_create' options, like AdminController::buildEntityForm() does for
     * /admin/employee/new (see FieldPermissionsFunctionalTest::testCreateFormFailsLoudlyWhenARestrictedFieldCannotSatisfyItsConstraints).
     */
    #[DataProvider('provideHttpMethods')]
    public function testInlineCreateFailsLoudlyWhenARestrictedFieldCannotSatisfyItsConstraints(string $method): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->catchExceptions(false);

        $this->expectException(FieldPermissionValidationConflictException::class);
        $this->expectExceptionMessageMatches('/salary/');

        $this->client->request($method, '/admin/inline-create/employee');
    }

    /** @return iterable<string, array{string}> */
    public static function provideHttpMethods(): iterable
    {
        yield 'GET' => ['GET'];
        yield 'POST' => ['POST'];
    }

    // BKL-341 AC5 (control): a user granted the restricted field still gets the inline-create
    // form, with the field present — guards against a guard that always throws.
    public function testInlineCreateBuildsWhenTheRestrictedFieldIsGranted(): void
    {
        $this->client->loginUser($this->createAdminUser(
            name: 'Admin HR',
            email: 'admin-hr@test.com',
            roles: ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_HR'],
        ));

        $this->client->request('GET', '/admin/inline-create/employee');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('input[name="form[salary]"]');
    }

    // --- Helpers ---

    private function assertNoTagNamed(string $name): void
    {
        $this->em->clear();
        $this->assertNull($this->em->getRepository(Tag::class)->findOneBy(['name' => $name]));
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
}
