<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Regression coverage for BKL-338's review findings on ArticleBuilderI18nResource:
 * BuilderField block labels and withHelp() text must respect the form's
 * translation_domain (set via configureFormOptions()), exactly like
 * form_label(), and the block-type menu (reachable only with several
 * block types) must show translated labels too.
 */
final class BuilderFieldTranslationDomainFunctionalTest extends WebTestCase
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

    public function testEditFormTranslatesHelpTextInDeclaredDomain(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test Article');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $this->client->request('GET', "/admin/article-builder-i18n/{$id}/edit");

        $this->assertResponseIsSuccessful();
        $content = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('I18N title help text.', $content);
        self::assertStringContainsString('I18N content help text.', $content);
        self::assertStringNotContainsString('article_builder_i18n.help.title', $content);
        self::assertStringNotContainsString('article_builder_i18n.help.content', $content);
    }

    public function testEditFormTranslatesBlockLabelsInDeclaredDomain(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test', '[{"_type":"text","body":"Hello World"}]');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', "/admin/article-builder-i18n/{$id}/edit");

        $this->assertResponseIsSuccessful();
        self::assertStringContainsString(
            'I18N text block',
            trim($crawler->filter('[data-lumine-builder-target="item"] span')->text()),
        );

        $meta = json_decode(
            (string) $crawler->filter('[data-controller="lumine-builder"]')->attr('data-lumine-builder-block-definitions-value'),
            true,
        );
        self::assertIsArray($meta);
        self::assertSame('I18N text block', $meta[0]['label']);

        self::assertStringNotContainsString('article_builder_i18n.block.text', (string) $this->client->getResponse()->getContent());
    }

    public function testEditFormTypeMenuTranslatesBothBlockLabels(): void
    {
        $user = $this->createAdminUser();
        $article = $this->createArticle('Test Menu');
        $id = $article->getId();
        $this->em->clear();

        $this->client->loginUser($user);
        $crawler = $this->client->request('GET', "/admin/article-builder-i18n/{$id}/edit");

        $this->assertResponseIsSuccessful();
        $menuText = $crawler->filter('[data-lumine-builder-target="addMenu"]')->text();
        self::assertStringContainsString('I18N text block', $menuText);
        self::assertStringContainsString('I18N quote block', $menuText);
        self::assertStringNotContainsString('article_builder_i18n.block.text', $menuText);
        self::assertStringNotContainsString('article_builder_i18n.block.quote', $menuText);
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
