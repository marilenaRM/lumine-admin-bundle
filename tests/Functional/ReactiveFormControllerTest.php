<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Quote;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ReactiveFormControllerTest extends WebTestCase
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
        $conn->executeStatement('TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, quote, admin_test_code_named_record RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testComputeEndpointReturnsJsonForComputedFields(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
            ],
            json_encode([
                'resourceSlug' => 'quote',
                'formValues' => [
                    'billingType' => 'hourly',
                    'dailyRate' => '250',
                    'daysRequested' => '5',
                    'taxRate' => '20',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertEqualsWithDelta(1250.0, $data['results']['amount'], 0.001);
        self::assertEqualsWithDelta(1500.0, $data['results']['totalAmount'], 0.001);
    }

    // BKL-328: this endpoint builds no Symfony Form and validates nothing; it only evaluates
    // computed fields over the raw submitted values, so AbstractResource::configureFormOptions()
    // has no path into it. 'product-form-options' declares an always-failing form constraint for
    // 'create' and 'modal_create', and the endpoint must still answer 200.
    public function testComputeBuildsNoFormAndIgnoresResourceFormOptions(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
            ],
            json_encode(['resourceSlug' => 'product-form-options', 'formValues' => ['name' => 'Any name']], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        self::assertSame(['results' => []], json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR));
    }

    public function testComputeEndpointRequiresAuthentication(): void
    {
        // Use a fresh client without logging in to verify authentication is required.
        // We restart the kernel to avoid the "booting twice" constraint.
        static::ensureKernelShutdown();
        $client = static::createClient();
        $client->request('POST', '/admin/reactive/compute');
        self::assertResponseRedirects();
        static::ensureKernelShutdown();
    }

    public function testNewFormRendersReactiveDataAttributes(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/quote/new');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-controller~="lumine-reactive-form"]');
        self::assertSelectorExists('[data-reactive-visible-when]');
    }

    public function testEditFormRendersReactiveDataAttributes(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $quote = new Quote();
        $quote->setBillingType('hourly');
        $quote->setDailyRate(250.0);
        $quote->setDaysRequested(5);
        $quote->setTaxRate(20.0);
        $this->em->persist($quote);
        $this->em->flush();

        $this->client->request('GET', '/admin/quote/' . $quote->getId() . '/edit');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-controller~="lumine-reactive-form"]');
        self::assertSelectorExists('[data-reactive-visible-when]');

        $this->em->remove($quote);
        $this->em->flush();
    }

    // BKL-352: withComputedFrom() fields are disabled, so Symfony's DataMapper never maps
    // them; a ComputedFieldListener attached in buildEntityForm() must recompute and write
    // them on submit, so the persisted record holds the values the form displayed.
    public function testCreateFormPersistsComputedFields(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/quote/new');

        $form = $crawler->selectButton('Create')->form([
            'form[billingType]' => 'hourly',
            'form[dailyRate]' => '250',
            'form[daysRequested]' => '5',
            'form[taxRate]' => '20',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();

        $this->em->clear();
        $quote = $this->em->getRepository(Quote::class)->findOneBy([]);
        self::assertNotNull($quote);
        self::assertEqualsWithDelta(1250.0, $quote->getAmount(), 0.001);
        self::assertEqualsWithDelta(1500.0, $quote->getTotalAmount(), 0.001);
    }

    public function testEditFormRecomputesComputedFields(): void
    {
        $quote = new Quote();
        $quote->setBillingType('hourly');
        $quote->setDailyRate(250.0);
        $quote->setDaysRequested(5);
        $quote->setTaxRate(20.0);
        $quote->setAmount(1.0);
        $quote->setTotalAmount(1.0);
        $this->em->persist($quote);
        $this->em->flush();
        $id = $quote->getId();
        $this->em->clear();

        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/quote/' . $id . '/edit');

        $form = $crawler->selectButton('Save')->form([
            'form[dailyRate]' => '300',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();

        $this->em->clear();
        $reloaded = $this->em->getRepository(Quote::class)->find($id);
        self::assertNotNull($reloaded);
        self::assertEqualsWithDelta(1500.0, $reloaded->getAmount(), 0.001);
        self::assertEqualsWithDelta(1800.0, $reloaded->getTotalAmount(), 0.001);
    }

    public function testInlineCreatePersistsComputedFields(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/inline-create/quote');

        self::assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['form[billingType]'] = 'hourly';
        $form['form[dailyRate]'] = '250';
        $form['form[daysRequested]'] = '5';
        $form['form[taxRate]'] = '20';
        $this->client->submit($form);

        self::assertResponseStatusCodeSame(201);

        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        $id = $data['id'];

        $this->em->clear();
        $quote = $this->em->getRepository(Quote::class)->find($id);
        self::assertNotNull($quote);
        self::assertEqualsWithDelta(1250.0, $quote->getAmount(), 0.001);
        self::assertEqualsWithDelta(1500.0, $quote->getTotalAmount(), 0.001);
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
