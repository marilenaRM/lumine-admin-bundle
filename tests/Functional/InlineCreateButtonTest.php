<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Admin\InlineCreate\ConditionalCreateTagResource;
use LumineAdmin\Tests\Fixtures\Admin\InlineCreate\InlineCreateHostResource;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * BKL-386: the '+' button of RelationField::withAllowCreate() is rendered only for a user who
 * passes the create checks of the target resource, i.e. exactly when the endpoint answers 200.
 * The host resource declares two relation fields, one per FieldRow branch (autocomplete, plain select).
 */
final class InlineCreateButtonTest extends WebTestCase
{
    private const BUTTON = '[data-action*="lumine-inline-create#open"]';
    private const ADMIN = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'];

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
        InlineCreateHostResource::reset();
        parent::tearDown();
    }

    /** @param list<string> $roles */
    #[DataProvider('provideRows')]
    public function testCreatePageButtonFollowsTheCreateChecks(string $slug, array $roles, string $state, bool $shown): void
    {
        $this->arrange($slug, $roles, $state);

        $crawler = $this->client->request('GET', '/admin/inline-create-host/new');

        $this->assertResponseIsSuccessful();
        $this->assertCount($shown ? 2 : 0, $crawler->filter(self::BUTTON), sprintf('Slug "%s", state "%s".', $slug, $state));
    }

    /**
     * AC5: the button and the endpoint agree.
     *
     * @param list<string> $roles
     */
    #[DataProvider('provideRows')]
    public function testButtonAgreesWithTheEndpoint(string $slug, array $roles, string $state, bool $shown): void
    {
        $this->arrange($slug, $roles, $state);

        $buttons = $this->client->request('GET', '/admin/inline-create-host/new')->filter(self::BUTTON)->count();

        $this->client->request('GET', '/admin/inline-create/' . $slug);
        $status = $this->client->getResponse()->getStatusCode();

        $this->assertSame($shown ? 2 : 0, $buttons);
        $this->assertSame($shown ? 200 : ($slug === 'unknown-slug-xyz' ? 404 : 403), $status);
    }

    /** @return iterable<string, array{string, list<string>, string, bool}> */
    public static function provideRows(): iterable
    {
        yield 'plain resource (control)' => ['tag', self::ADMIN, 'default', true];
        yield 'role-gated without the role' => ['inline-create-role-gated-tag', self::ADMIN, 'default', false];
        yield 'role-gated with the role' => ['inline-create-role-gated-tag', [...self::ADMIN, 'ROLE_INLINE_CREATE_TAG'], 'default', true];
        yield 'conditional visible and enabled' => ['inline-create-conditional-tag', self::ADMIN, 'default', true];
        yield 'conditional hidden' => ['inline-create-conditional-tag', self::ADMIN, 'hidden', false];
        yield 'conditional disabled' => ['inline-create-conditional-tag', self::ADMIN, 'disabled', false];
        yield 'no create action' => ['inline-create-no-create-action-tag', self::ADMIN, 'default', false];
        yield 'canCreate false' => ['no-create-tag', self::ADMIN, 'default', false];
        yield 'voter denies the create permission' => ['product-locked', self::ADMIN, 'default', false];
        // Denied by ResourcePermissionVoter, which evaluates canCreate(); InlineCreateAccess has no canCreate() check of its own (DEC-049).
        yield 'canCreate role string without the role (default voter)' => ['order-compute-guarded', self::ADMIN, 'default', false];
        yield 'canCreate role string with the role' => ['order-compute-guarded', [...self::ADMIN, 'ROLE_COMPUTE_CREATOR'], 'default', true];
        yield 'application voter grants create over a canCreate() role' => ['inline-create-voter-granted-tag', self::ADMIN, 'default', true];
        yield 'unknown slug' => ['unknown-slug-xyz', self::ADMIN, 'default', false];
    }

    public function testEditPageHidesTheButtonWhenCreateIsDenied(): void
    {
        $this->arrange('inline-create-role-gated-tag', self::ADMIN, 'default');
        $id = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/inline-create-host/' . $id . '/edit');

        $this->assertResponseIsSuccessful();
        $this->assertCount(0, $crawler->filter(self::BUTTON));
    }

    public function testEditPageShowsTheButtonWhenCreateIsAllowed(): void
    {
        $this->arrange('tag', self::ADMIN, 'default');
        $id = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/inline-create-host/' . $id . '/edit');

        $this->assertResponseIsSuccessful();
        $this->assertCount(2, $crawler->filter(self::BUTTON));
    }

    public function testInlineCreateFormOfTheHostHidesTheButtonWhenCreateIsDenied(): void
    {
        $this->arrange('inline-create-role-gated-tag', self::ADMIN, 'default');

        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-host');

        $this->assertResponseIsSuccessful();
        $this->assertCount(0, $crawler->filter(self::BUTTON));
    }

    public function testInlineCreateFormOfTheHostShowsTheButtonWhenCreateIsAllowed(): void
    {
        $this->arrange('tag', self::ADMIN, 'default');

        $crawler = $this->client->request('GET', '/admin/inline-create/inline-create-host');

        $this->assertResponseIsSuccessful();
        $this->assertCount(2, $crawler->filter(self::BUTTON));
    }

    public function testModalActionFormHidesTheButtonWhenCreateIsDenied(): void
    {
        $this->arrange('inline-create-role-gated-tag', self::ADMIN, 'default');
        $id = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/inline-create-host/' . $id . '/modal/pick');

        $this->assertResponseIsSuccessful();
        $this->assertCount(0, $crawler->filter(self::BUTTON));
    }

    public function testModalActionFormShowsTheButtonWhenCreateIsAllowed(): void
    {
        $this->arrange('tag', self::ADMIN, 'default');
        $id = $this->createProduct();

        $crawler = $this->client->request('GET', '/admin/inline-create-host/' . $id . '/modal/pick');

        $this->assertResponseIsSuccessful();
        $this->assertCount(2, $crawler->filter(self::BUTTON));
    }

    public function testNoStateLeaksBetweenRequests(): void
    {
        // Same container for every request, otherwise a leak could not survive the kernel reboot.
        $this->client->disableReboot();
        InlineCreateHostResource::$targetSlug = 'inline-create-role-gated-tag';

        $this->client->loginUser($this->createUser(self::ADMIN, 'plain@test.com'));
        $crawler = $this->client->request('GET', '/admin/inline-create-host/new');
        $this->assertCount(0, $crawler->filter(self::BUTTON));

        $this->client->loginUser($this->createUser([...self::ADMIN, 'ROLE_INLINE_CREATE_TAG'], 'gated@test.com'));
        $crawler = $this->client->request('GET', '/admin/inline-create-host/new');
        $this->assertCount(2, $crawler->filter(self::BUTTON));

        $this->client->loginUser($this->createUser(self::ADMIN, 'plain2@test.com'));
        $crawler = $this->client->request('GET', '/admin/inline-create-host/new');
        $this->assertCount(0, $crawler->filter(self::BUTTON));
    }

    // AC7: the real ProductResource keeps its buttons for an authorised user.
    public function testProductResourceKeepsItsButtons(): void
    {
        $this->client->loginUser($this->createUser(self::ADMIN, 'admin@test.com'));

        $crawler = $this->client->request('GET', '/admin/product/new');

        $this->assertResponseIsSuccessful();
        $this->assertGreaterThanOrEqual(2, $crawler->filter(self::BUTTON)->count());
    }

    /** @param list<string> $roles */
    private function arrange(string $slug, array $roles, string $state): void
    {
        InlineCreateHostResource::$targetSlug = $slug;
        ConditionalCreateTagResource::$visible = $state !== 'hidden';
        ConditionalCreateTagResource::$disabled = $state === 'disabled';
        $this->client->loginUser($this->createUser($roles, 'admin@test.com'));
    }

    private function createProduct(): int
    {
        $product = (new Product())->setName('Host product');
        $this->em->persist($product);
        $this->em->flush();
        $id = $product->getId();
        $this->em->clear();

        return $id;
    }

    /** @param list<string> $roles */
    private function createUser(array $roles, string $email): User
    {
        $user = (new User())
            ->setName('Admin')
            ->setEmail($email)
            ->setRoles($roles)
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
