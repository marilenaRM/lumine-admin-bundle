<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BuilderFieldFunctionalTest extends WebTestCase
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
        $this->em->getConnection()->executeStatement(
            'TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, admin_test_code_named_record RESTART IDENTITY CASCADE'
        );
        $this->em->clear();
    }

    public function testEditFormRendersBuilderController(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test Article');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $this->client->request('GET', "/admin/article-builder/{$id}/edit");

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('[data-controller="lumine-builder"]');
        $this->assertSelectorExists('[data-lumine-builder-target="list"]');
    }

    public function testEditFormRendersExistingBlocksAsCards(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test', '[{"_type":"text","body":"Hello World"}]');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $this->client->request('GET', "/admin/article-builder/{$id}/edit");

        $this->assertResponseIsSuccessful();
        $this->assertSelectorCount(1, '[data-lumine-builder-target="item"]');
    }

    public function testSubmitStoresJsonWithTypeKey(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('My Article');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', "/admin/article-builder/{$id}/edit");
        $this->assertResponseIsSuccessful();

        $csrfToken = $crawler->filter('input[name="form[_token]"]')->attr('value');
        $this->client->request('POST', "/admin/article-builder/{$id}/edit", [
            '_redirect' => 'list',
            'form' => [
                'title' => 'My Article',
                'content' => [
                    0 => ['_type' => 'text', 'fields' => ['body' => 'Hello World']],
                ],
                '_token' => $csrfToken,
            ],
        ]);
        $this->assertResponseRedirects('/admin/article-builder');

        $this->em->clear();
        $updated = $this->em->getRepository(Article::class)->find($id);
        self::assertNotNull($updated);

        $data = json_decode((string) $updated->getContent(), true);
        self::assertIsArray($data);
        self::assertCount(1, $data);
        self::assertSame('text', $data[0]['_type']);
        self::assertSame('Hello World', $data[0]['body']);
    }

    public function testEditFormTranslatesBlockLabels(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test', '[{"_type":"text","body":"Hello World"}]');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', "/admin/article-builder/{$id}/edit");

        $this->assertResponseIsSuccessful();
        self::assertStringContainsString(
            'Text block',
            trim($crawler->filter('[data-lumine-builder-target="item"] span')->text()),
        );
        self::assertStringContainsString(
            'Text block',
            trim($crawler->filter('[data-action="click->lumine-builder#addBlock"]')->text()),
        );

        $meta = json_decode(
            (string) $crawler->filter('[data-controller="lumine-builder"]')->attr('data-lumine-builder-block-definitions-value'),
            true,
        );
        self::assertIsArray($meta);
        self::assertSame('Text block', $meta[0]['label']);

        self::assertStringNotContainsString('article_builder.block.text', (string) $this->client->getResponse()->getContent());
    }

    public function testEditFormTranslatesHelpText(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test Article');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $this->client->request('GET', "/admin/article-builder/{$id}/edit");

        $this->assertResponseIsSuccessful();
        $content = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('Shown as the page title.', $content);
        self::assertStringContainsString('Build the article body from one or more blocks.', $content);
        self::assertStringNotContainsString('article_builder.help.title', $content);
        self::assertStringNotContainsString('article_builder.help.content', $content);
    }

    public function testListAndDetailTranslateBlockSummary(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle(
            'Two Blocks',
            '[{"_type":"text","body":"Hello"},{"_type":"text","body":"World"}]',
        );
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);

        $this->client->request('GET', "/admin/article-builder/{$id}");
        $this->assertResponseIsSuccessful();
        $detailContent = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('2× Text block', $detailContent);
        self::assertStringNotContainsString('article_builder.block.text', $detailContent);

        $this->client->request('GET', '/admin/article-builder');
        $this->assertResponseIsSuccessful();
        $listContent = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('2× Text block', $listContent);
        self::assertStringNotContainsString('article_builder.block.text', $listContent);
    }

    private function createAdminUser(string $email = 'admin@example.com'): User
    {
        $user = (new User())
            ->setEmail($email)
            ->setName('Admin')
            ->setRoles(['ROLE_ADMIN']);
        $user->setPassword('$2y$13$fake-bcrypt-hash-for-tests');

        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    private function createArticle(string $title, ?string $content = null): Article
    {
        $article = (new Article())->setTitle($title);
        if ($content !== null) {
            $article->setContent($content);
        }

        $this->em->persist($article);
        $this->em->flush();

        return $article;
    }
}
