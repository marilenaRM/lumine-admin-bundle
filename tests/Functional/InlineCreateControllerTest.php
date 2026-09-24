<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Field\FieldPermissionValidationConflictException;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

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

    public function testReturns403WhenCanCreateIsFalse(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/no-create-tag');
        $this->assertResponseStatusCodeSame(403);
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
