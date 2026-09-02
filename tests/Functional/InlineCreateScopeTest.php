<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Functional;

use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InlineCreateScopeTest extends WebTestCase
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

    public function testInlineCreateTriggersAreInControllerScope(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/product/new');

        $this->assertResponseIsSuccessful();

        $scopeSelector = "//*[contains(concat(' ', normalize-space(@data-controller), ' '), ' lumine-inline-create ')]";
        $scope = $crawler->filterXPath($scopeSelector);
        $this->assertCount(1, $scope);

        $baseUrl = $scope->attr('data-lumine-inline-create-base-url-value');
        $this->assertNotNull($baseUrl);
        $this->assertStringContainsString('PLACEHOLDER', $baseUrl);

        $triggers = $crawler->filter('button[data-action*="lumine-inline-create#open"]');
        $this->assertCount(2, $triggers);

        $slugs = $triggers->each(static fn ($node) => $node->attr('data-lumine-inline-create-resource-slug-param'));
        sort($slugs);
        $this->assertSame(['category', 'tag'], $slugs);

        $scopedTriggers = $crawler->filterXPath(
            "//button[contains(@data-action, 'lumine-inline-create#open')][ancestor::*[contains(concat(' ', normalize-space(@data-controller), ' '), ' lumine-inline-create ')]]",
        );
        $this->assertCount(2, $scopedTriggers);

        $dialogSelector = '[data-lumine-inline-create-target="dialog"]';
        $dialogs = $crawler->filter('dialog'.$dialogSelector);
        $this->assertCount(1, $dialogs);

        $scopedDialogs = $crawler->filterXPath(
            "//dialog[@data-lumine-inline-create-target='dialog'][ancestor::*[contains(concat(' ', normalize-space(@data-controller), ' '), ' lumine-inline-create ')]]",
        );
        $this->assertCount(1, $scopedDialogs);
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
