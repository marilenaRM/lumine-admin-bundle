<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Tests\Application\Entity\OrderItem;
use LumineAdmin\Tests\Application\Entity\Quote;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Fixtures\Admin\ReactiveForm\ComputeConditionalOrderResource;
use LumineAdmin\Tests\Fixtures\Admin\ReactiveForm\ComputeGuardedOrderResource;
use LumineAdmin\Tests\Fixtures\Admin\ReactiveForm\ComputeRoleGatedOrderResource;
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
        ComputeGuardedOrderResource::$computeEvaluations = 0;
        ComputeRoleGatedOrderResource::$computeEvaluations = 0;
        ComputeConditionalOrderResource::$computeEvaluations = 0;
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
        self::assertSame('1250.00', $data['results']['amount']);
        self::assertSame('1500.00', $data['results']['totalAmount']);
    }

    // BKL-351: monthlySalary=2999.99 over 3 days must round to the nearest cent
    // (450.00), not drift to 449.99 through unrounded float division/multiplication
    // (2999.99 / 20 * 3 === 449.9984999999999 in float).
    public function testComputeEndpointRoundsToNearestCentWithoutFloatDrift(): void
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
                    'billingType' => 'salary',
                    'monthlySalary' => '2999.99',
                    'daysRequested' => '3',
                    'taxRate' => '20',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('450.00', $data['results']['amount']);
    }

    // BKL-351: totalAmount applied the tax rate as a float percentage
    // (amountCents * (1 + tax / 100)), which drifts on PHP 8.4 for some rates:
    // 1.00 at 2.5% rounded to 1.02 instead of 1.03, and 19.00 at 5.5% rounded to
    // 20.04 instead of 20.05. The tax must be converted to integer basis points
    // and applied with integer arithmetic.
    public function testComputeEndpointAppliesTaxWithoutFloatDriftOnBasisPoints(): void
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
                    'dailyRate' => '1.00',
                    'daysRequested' => '1',
                    'taxRate' => '2.5',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('1.03', $data['results']['totalAmount']);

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
                    'dailyRate' => '19.00',
                    'daysRequested' => '1',
                    'taxRate' => '5.5',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('20.05', $data['results']['totalAmount']);
    }

    // BKL-351: taxRate is a NumberField with no scale restriction, so it can carry
    // more than one decimal (e.g. 8.875%). Converting it to integer basis points
    // (hundredths of a percent) truncates a third decimal: 1000.00 at 8.875%
    // rounded to 1088.80 instead of 1088.75. The tax must be converted to a finer
    // unit (ten-thousandths of a percent) to keep up to 4 decimals.
    public function testComputeEndpointAppliesTaxWithThreeDecimalsWithoutTruncation(): void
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
                    'dailyRate' => '1000.00',
                    'daysRequested' => '1',
                    'taxRate' => '8.875',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('1088.75', $data['results']['totalAmount']);
    }

    // BKL-351: centsToString() dropped the minus sign for cents strictly between
    // -99 and 0 (intdiv(-50, 100) === 0), so a negative amount under one euro
    // rendered as positive. Amounts/rounding must stay sign-symmetric.
    public function testComputeEndpointKeepsNegativeSignAndRoundsSymmetrically(): void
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
                    'dailyRate' => '-0.40',
                    'daysRequested' => '1',
                    'taxRate' => '20',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('-0.40', $data['results']['amount']);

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
                    'billingType' => 'salary',
                    'monthlySalary' => '10.00',
                    'daysRequested' => '-1',
                    'taxRate' => '20',
                ],
            ])
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('-0.50', $data['results']['amount']);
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
        $quote->setDailyRate('250.00');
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
        self::assertSame('1250.00', $quote->getAmount());
        self::assertSame('1500.00', $quote->getTotalAmount());
    }

    // BKL-351: a quote created through the form must persist, to the cent, what the
    // form previewed. monthlySalary=2999.99 over 3 days gives amount=450.00 (see
    // testComputeEndpointRoundsToNearestCentWithoutFloatDrift); applying a 20% tax
    // rate on 45000 cents gives 45000 + round(45000 * 2000 / 10000) = 54000, i.e.
    // totalAmount=540.00.
    public function testCreateFormPersistsComputedFieldsWithoutFloatDrift(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $crawler = $this->client->request('GET', '/admin/quote/new');

        $form = $crawler->selectButton('Create')->form([
            'form[billingType]' => 'salary',
            'form[monthlySalary]' => '2999.99',
            'form[daysRequested]' => '3',
            'form[taxRate]' => '20',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();

        $this->em->clear();
        $quote = $this->em->getRepository(Quote::class)->findOneBy([]);
        self::assertNotNull($quote);
        self::assertSame('450.00', $quote->getAmount());
        self::assertSame('540.00', $quote->getTotalAmount());
    }

    public function testEditFormRecomputesComputedFields(): void
    {
        $quote = new Quote();
        $quote->setBillingType('hourly');
        $quote->setDailyRate('250.00');
        $quote->setDaysRequested(5);
        $quote->setTaxRate(20.0);
        $quote->setAmount('1.00');
        $quote->setTotalAmount('1.00');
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
        self::assertSame('1500.00', $reloaded->getAmount());
        self::assertSame('1800.00', $reloaded->getTotalAmount());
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
        self::assertSame('1250.00', $quote->getAmount());
        self::assertSame('1500.00', $quote->getTotalAmount());
    }

    // BKL-366: the inline-create form must mount the same reactive controller as the
    // create/edit/modal forms, or withVisibleWhen()/withComputedFrom() have no client-side effect.
    public function testInlineCreateFormMountsReactiveController(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $this->client->request('GET', '/admin/inline-create/quote');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists(
            'form[data-controller~="lumine-reactive-form"]'
            . '[data-lumine-reactive-form-compute-url-value="/admin/reactive/compute"]'
            . '[data-lumine-reactive-form-resource-slug-value="quote"]'
        );
        self::assertSelectorExists('form [data-reactive-visible-when]');
    }

    // BKL-366: relation-manager create/edit forms must mount the reactive controller too,
    // scoped to the PARENT resource slug plus the relationship name (the field set to
    // evaluate belongs to the relation manager, not the parent resource).
    public function testRelationNewFormMountsReactiveController(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $order = $this->createOrderWithItem();

        $this->client->request('GET', '/admin/order/' . $order->getId() . '/relation/items/new');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists(
            'form[data-controller~="lumine-reactive-form"]'
            . '[data-lumine-reactive-form-compute-url-value="/admin/reactive/compute"]'
            . '[data-lumine-reactive-form-resource-slug-value="order"]'
            . '[data-lumine-reactive-form-relationship-value="items"]'
        );
        self::assertSelectorExists('form [data-reactive-computed="true"]');

        $this->em->remove($order);
        $this->em->flush();
    }

    public function testRelationEditFormMountsReactiveController(): void
    {
        $this->client->loginUser($this->createAdminUser());
        $order = $this->createOrderWithItem();
        $relId = $order->getItems()->first()->getId();

        $this->client->request('GET', '/admin/order/' . $order->getId() . '/relation/items/' . $relId . '/edit');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists(
            'form[data-controller~="lumine-reactive-form"]'
            . '[data-lumine-reactive-form-compute-url-value="/admin/reactive/compute"]'
            . '[data-lumine-reactive-form-resource-slug-value="order"]'
            . '[data-lumine-reactive-form-relationship-value="items"]'
        );
        self::assertSelectorExists('form [data-reactive-computed="true"]');

        $this->em->remove($order);
        $this->em->flush();
    }

    // BKL-366: the compute endpoint must evaluate the RELATION MANAGER's own computed
    // fields (subtotal, from quantity/unitPrice) when a relationship is given, and keep
    // computing the resource's own fields — with no 'subtotal' in that set — otherwise.
    public function testComputeEndpointEvaluatesRelationManagerFields(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order',
                'relationship' => 'items',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame(['subtotal' => '7.50'], $data['results']);

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertArrayNotHasKey('subtotal', $data['results']);
    }

    public function testComputeEndpointReturns404ForUnknownRelationship(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order',
                'relationship' => 'nope',
                'formValues' => [],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(404);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('error', $data);
    }

    public function testComputeEndpointRejectsNonStringRelationship(): void
    {
        $this->client->loginUser($this->createAdminUser());

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order',
                'relationship' => 42,
                'formValues' => [],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(400);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('error', $data);
    }

    // BKL-369: guard_role alone let any back-office user evaluate the computed fields
    // of a resource they may neither create nor edit. Per-field filtering is unaffected.
    public function testComputeDeniesUserWithoutCreateOrEditPermission(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'admin@test.com', ['ROLE_ADMIN']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
        self::assertSame(0, ComputeGuardedOrderResource::$computeEvaluations);
    }

    public function testComputeAllowsCreateOnlyUser(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'creator@test.com', ['ROLE_ADMIN', 'ROLE_COMPUTE_CREATOR']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame('computed:pending', $data['results']['cancelledReason']);
    }

    public function testComputeAllowsEditOnlyUser(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'editor@test.com', ['ROLE_ADMIN', 'ROLE_COMPUTE_EDITOR']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame('computed:pending', $data['results']['cancelledReason']);
    }

    public function testComputeDeniesResourceWithoutCreateOrEditAction(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'noaction@test.com', ['ROLE_ADMIN']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'private-product',
                'formValues' => ['name' => 'Any name'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
    }

    public function testComputeRelationDeniesUserWithoutParentEditPermission(): void
    {
        $this->client->loginUser($this->createAdminUser(
            'Admin',
            'creator-relation@test.com',
            ['ROLE_ADMIN', 'ROLE_COMPUTE_CREATOR', 'ROLE_COMPUTE_RELATION_CREATE', 'ROLE_COMPUTE_RELATION_EDIT'],
        ));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'relationship' => 'items',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
        self::assertSame(0, ComputeGuardedOrderResource::$computeEvaluations);

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'relationship' => 'nope',
                'formValues' => [],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
    }

    public function testComputeRelationDeniesUserWithoutRelationManagerActionRole(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'editor-relation@test.com', ['ROLE_ADMIN', 'ROLE_COMPUTE_EDITOR']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'relationship' => 'items',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
        self::assertSame(0, ComputeGuardedOrderResource::$computeEvaluations);
    }

    // BKL-369 review: the relation manager's CreateAction and EditAction hold DIFFERENT
    // roles (see ComputeGuardedOrderItemsRelationManager). Proving that holding only the
    // create role is enough proves the controller checks create OR edit, not AND.
    public function testComputeRelationAllowsUserWithParentEditAndCreateActionRole(): void
    {
        $this->client->loginUser($this->createAdminUser(
            'Admin',
            'editor-allowed-relation-create@test.com',
            ['ROLE_ADMIN', 'ROLE_COMPUTE_EDITOR', 'ROLE_COMPUTE_RELATION_CREATE'],
        ));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'relationship' => 'items',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame(['subtotal' => '7.50'], $data['results']);
    }

    // Mirror of the test above, holding only the edit role instead of the create role.
    public function testComputeRelationAllowsUserWithParentEditAndEditActionRole(): void
    {
        $this->client->loginUser($this->createAdminUser(
            'Admin',
            'editor-allowed-relation-edit@test.com',
            ['ROLE_ADMIN', 'ROLE_COMPUTE_EDITOR', 'ROLE_COMPUTE_RELATION_EDIT'],
        ));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-guarded',
                'relationship' => 'items',
                'formValues' => ['quantity' => '3', 'unitPrice' => '2.50'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame(['subtotal' => '7.50'], $data['results']);
    }

    // BKL-369 review: proves the requireRole() branch of isResourceActionGranted() — the
    // fixture's CreateAction requires ROLE_COMPUTE_ROLE_X and has no EditAction, so a user
    // with the voter's create permission but not that role must still be denied.
    public function testComputeDeniesUserWithoutCreateActionRequiredRole(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'role-gated-denied@test.com', ['ROLE_ADMIN']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-role-gated',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
        self::assertSame(0, ComputeRoleGatedOrderResource::$computeEvaluations);
    }

    public function testComputeAllowsUserWithCreateActionRequiredRole(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'role-gated-allowed@test.com', ['ROLE_ADMIN', 'ROLE_COMPUTE_ROLE_X']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-role-gated',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(200);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame('computed:pending', $data['results']['cancelledReason']);
    }

    // BKL-369 review: proves the ConditionalActionInterface branch of
    // isResourceActionGranted() — the fixture's CreateAction is unconditionally hidden
    // (visibleWhen(false) for a null subject) and has no EditAction.
    public function testComputeDeniesUserWhenCreateActionIsConditionallyHidden(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'conditional-denied@test.com', ['ROLE_ADMIN']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'order-compute-conditional',
                'formValues' => ['status' => 'pending'],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(403);
        self::assertSame(0, ComputeConditionalOrderResource::$computeEvaluations);
    }

    public function testComputeEndpointReturns404ForUnknownResource(): void
    {
        $this->client->loginUser($this->createAdminUser('Admin', 'unknown-resource@test.com', ['ROLE_ADMIN']));

        $this->client->request(
            'POST',
            '/admin/reactive/compute',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
            json_encode([
                'resourceSlug' => 'does-not-exist',
                'formValues' => [],
            ], \JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(404);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('error', $data);
    }

    private function createOrderWithItem(): Order
    {
        $customer = $this->createAdminUser('Customer', 'customer@test.com', ['ROLE_ADMIN']);

        $order = (new Order())->setCustomer($customer);
        $item = (new OrderItem())->setOrder($order)->setQuantity(2)->setUnitPrice('10.00');
        $order->addItem($item);

        $this->em->persist($order);
        $this->em->flush();

        return $order;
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
