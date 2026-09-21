<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Category;
use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

final class AdminControllerReorderTest extends WebTestCase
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

    /**
     * BKL-331: names in displayed order, i.e. the trimmed text of every list
     * cell equal to one of $names.
     *
     * @param list<string> $names
     *
     * @return list<string>
     */
    private function displayedNames(Crawler $crawler, array $names): array
    {
        return array_values(array_filter(
            $crawler->filter('tbody td')->each(static fn (Crawler $cell): string => trim($cell->text())),
            static fn (string $text): bool => \in_array($text, $names, true),
        ));
    }

    public function testReorderSucceeds(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $tag1 = (new Tag())->setName('Tag 1')->setPosition(1);
        $tag2 = (new Tag())->setName('Tag 2')->setPosition(2);
        $tag3 = (new Tag())->setName('Tag 3')->setPosition(3);
        $this->em->persist($tag1);
        $this->em->persist($tag2);
        $this->em->persist($tag3);
        $this->em->flush();

        $id1 = $tag1->getId();
        $id2 = $tag2->getId();
        $id3 = $tag3->getId();

        // Establish session via GET request, then inject CSRF token
        $crawler = $this->client->request('GET', '/admin/tag');
        $this->assertSame(['Tag 1', 'Tag 2', 'Tag 3'], $this->displayedNames($crawler, ['Tag 1', 'Tag 2', 'Tag 3']));
        $csrfToken = 'test_reorder_csrf_token';
        $session = $this->client->getRequest()->getSession();
        $session->set('_csrf/reorder.tag', $csrfToken);
        $session->save();

        $this->client->request(
            'POST',
            '/admin/tag/reorder',
            [],
            [],
            ['HTTP_X-CSRF-Token' => $csrfToken, 'CONTENT_TYPE' => 'application/json'],
            json_encode(['ids' => [$id3, $id1, $id2]])
        );
        $this->assertResponseStatusCodeSame(200);

        $this->em->clear();
        $reloadedTag1 = $this->em->getRepository(Tag::class)->find($id1);
        $reloadedTag2 = $this->em->getRepository(Tag::class)->find($id2);
        $reloadedTag3 = $this->em->getRepository(Tag::class)->find($id3);

        $this->assertSame(2, $reloadedTag1->getPosition());
        $this->assertSame(3, $reloadedTag2->getPosition());
        $this->assertSame(1, $reloadedTag3->getPosition());

        // BKL-331: the saved order is the order displayed after a reload.
        $crawler = $this->client->request('GET', '/admin/tag');
        $this->assertResponseIsSuccessful();
        $this->assertSame(['Tag 3', 'Tag 1', 'Tag 2'], $this->displayedNames($crawler, ['Tag 1', 'Tag 2', 'Tag 3']));
    }

    public function testUndeclaredReorderFieldSortsTheListWithIdTieBreak(): void
    {
        $this->client->loginUser($this->createAdminUser());

        // setUp() truncates with RESTART IDENTITY, so ids are 1, 2, 3 in this order.
        $tagA = (new Tag())->setName('Tag A')->setPosition(2);
        $tagB = (new Tag())->setName('Tag B')->setPosition(1);
        $tagC = (new Tag())->setName('Tag C')->setPosition(2);
        $this->em->persist($tagA);
        $this->em->persist($tagB);
        $this->em->persist($tagC);
        $this->em->flush();

        $crawler = $this->client->request('GET', '/admin/tag');
        $this->assertResponseIsSuccessful();
        // Position ascending, tie (Tag A / Tag C, both position 2) broken by id ascending;
        // id DESC would give Tag C, Tag B, Tag A.
        $this->assertSame(['Tag B', 'Tag A', 'Tag C'], $this->displayedNames($crawler, ['Tag A', 'Tag B', 'Tag C']));

        $crawler = $this->client->request('GET', '/admin/tag?sort=position&dir=DESC');
        $this->assertResponseIsSuccessful();
        // Position descending, tie still broken by id ascending.
        $this->assertSame(['Tag A', 'Tag C', 'Tag B'], $this->displayedNames($crawler, ['Tag A', 'Tag B', 'Tag C']));
    }

    public function testNonReorderableResourceKeepsIdDescOnUndeclaredSort(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $categoryA = (new Category())->setName('Category A');
        $categoryB = (new Category())->setName('Category B');
        $this->em->persist($categoryA);
        $this->em->persist($categoryB);
        $this->em->flush();

        // CategoryResource is not reorderable() and maps no `position` property.
        // `position` is merely the name getReorderField() returns on every
        // resource, reorderable or not, so this test guards the isReorderable()
        // condition: without it, an undeclared `position` sort would still be
        // honored on a resource that never opted into reordering.
        $crawler = $this->client->request('GET', '/admin/category?sort=position');
        $this->assertResponseIsSuccessful();
        $this->assertSame(['Category B', 'Category A'], $this->displayedNames($crawler, ['Category A', 'Category B']));
    }

    public function testReorderRequiresAuthentication(): void
    {
        $this->client->request(
            'POST',
            '/admin/tag/reorder',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['ids' => [1, 2, 3]])
        );
        $this->assertResponseRedirects();
    }

    public function testReorderReturns422ForInvalidCsrf(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $tag = (new Tag())->setName('CSRF Tag')->setPosition(1);
        $this->em->persist($tag);
        $this->em->flush();

        $this->client->request(
            'POST',
            '/admin/tag/reorder',
            [],
            [],
            ['HTTP_X-CSRF-Token' => 'invalid_token_xyz', 'CONTENT_TYPE' => 'application/json'],
            json_encode(['ids' => [$tag->getId()]])
        );
        $this->assertResponseStatusCodeSame(422);
    }

    public function testReorderReturns404ForUnknownResource(): void
    {
        $this->client->loginUser($this->createAdminUser());

        // Establish session, then inject CSRF token
        $this->client->request('GET', '/admin/tag');
        $csrfToken = 'test_404_csrf_token';
        $session = $this->client->getRequest()->getSession();
        $session->set('_csrf/reorder.nonexistent_resource_xyz_abc', $csrfToken);
        $session->save();

        $this->client->request(
            'POST',
            '/admin/nonexistent_resource_xyz_abc/reorder',
            [],
            [],
            ['HTTP_X-CSRF-Token' => $csrfToken, 'CONTENT_TYPE' => 'application/json'],
            json_encode(['ids' => [1]])
        );
        $this->assertResponseStatusCodeSame(404);
    }
}
