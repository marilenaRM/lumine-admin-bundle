<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\DataProvider\GenericDataQuery;
use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Tests\Application\Task\Task;
use LumineAdmin\Tests\Application\Task\TaskDataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * BKL-289 — HTTP coverage of the write path through a non-Doctrine DataProvider.
 *
 * `docs/public-api.md` has long claimed that create, edit and delete work through
 * `DataProviderInterface` without `doctrine/orm`. Nothing proved it: the ORM-agnostic
 * arc (BKL-264/265/266) covered reads only, `CustomDataProviderTest` stops at the
 * container and issues no request, and `WeatherResource` was reduced to show-only by
 * BKL-288 precisely because it cannot persist.
 *
 * Every assertion here is made **in a request after the one that wrote**, because that
 * is the only thing the claim is about and the exact blind spot that let BKL-288 ship:
 * `WeatherResource`'s delete answered 302 while the row reappeared on the next page
 * load. A test asserting only the 302, or reading the store back inside the writing
 * request, would pass against the defect.
 *
 * @see \LumineAdmin\Tests\Application\Task\TaskDataProvider
 */
final class TaskResourceCrudTest extends WebTestCase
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
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user" RESTART IDENTITY CASCADE');
        $this->em->clear();

        // The Task store is process state by design — it has to survive the kernel
        // reboot KernelBrowser performs between requests. That also means it survives
        // between test methods, so each one starts from the same explicit baseline.
        TaskDataProvider::resetForTests();

        $this->client->loginUser($this->createAdminUser());
    }

    public function testCreateIsVisibleOnALaterRequest(): void
    {
        // State before: the seeded tasks, none of them this one. Asserted rather than
        // assumed, so a change to the seed cannot make the later assertion vacuous.
        $this->client->request('GET', '/admin/task');
        self::assertStringNotContainsString('Commission the telescope', $this->responseText());

        $crawler = $this->client->request('GET', '/admin/task/new');
        $this->client->submit($crawler->selectButton('Create')->form([
            'form[title]' => 'Commission the telescope',
        ]));

        // A fresh request, through a rebooted kernel and therefore a new provider instance.
        $this->client->request('GET', '/admin/task');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Commission the telescope', $this->responseText());
    }

    public function testCreateRedirectsToTheIdentifierPersistAssigned(): void
    {
        $crawler = $this->client->request('GET', '/admin/task/new');
        $form = $crawler->selectButton('Create')->form(['form[title]' => 'Calibrate the spectrometer']);

        // `_redirect` is a plain POST parameter the form does not carry a field for, so
        // the values are replayed by hand. `show` is the variant that puts the new
        // record's identifier in the Location header; the default is the list.
        $this->client->request('POST', $form->getUri(), [...$form->getPhpValues(), '_redirect' => 'show']);

        self::assertResponseStatusCodeSame(302);
        $location = (string) $this->client->getResponse()->headers->get('Location');
        self::assertMatchesRegularExpression(
            '#/admin/task/[1-9][0-9]*$#',
            $location,
            sprintf('Redirect "%s" carries no usable identifier.', $location),
        );

        // And it resolves on a later request, which is what makes the identifier real
        // rather than merely non-null.
        $this->client->request('GET', $location);
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Calibrate the spectrometer', $this->responseText());
    }

    public function testCreateWouldFailLoudlyIfPersistLeftTheIdentifierUnassigned(): void
    {
        // resolvePostSubmitRedirect() reads getEntityIdentifier() unconditionally, before
        // it looks at the redirect token, and TaskResource throws a LogicException on a
        // record with no id. So a 302 here — rather than a 500 — is itself the proof that
        // persist() assigned one, on the default redirect path too.
        $crawler = $this->client->request('GET', '/admin/task/new');
        $this->client->submit($crawler->selectButton('Create')->form([
            'form[title]' => 'Align the secondary mirror',
        ]));

        self::assertResponseRedirects('/admin/task');
    }

    public function testEditIsVisibleOnALaterRequest(): void
    {
        $id = $this->firstSeededId();
        $before = $this->titleOf($id);

        $crawler = $this->client->request('GET', sprintf('/admin/task/%d/edit', $id));
        self::assertResponseIsSuccessful();
        self::assertStringNotContainsString(
            'Decommission the array',
            $this->responseText(),
            'The fixture already holds the edited value; the assertion below would prove nothing.',
        );

        $this->client->submit($crawler->selectButton('Save')->form([
            'form[title]' => 'Decommission the array',
        ]));
        // Asserted so a silently rejected submission fails here, rather than as a
        // confusing "value not found" two requests later.
        self::assertResponseRedirects('/admin/task');

        // edit() mutates the instance findOne() returned and then calls flush() only. A
        // provider handing back a copy would lose this silently, with no error — which is
        // why the identity requirement is now part of the documented contract.
        $this->client->request('GET', sprintf('/admin/task/%d', $id));
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Decommission the array', $this->responseText());

        // A later request again: the row now reads the new value and no longer the old
        // one. State before the submit was the exact inverse, asserted above.
        $this->client->request('GET', '/admin/task');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Decommission the array', $this->responseText());
        self::assertStringNotContainsString($before, $this->responseText());
    }

    public function testDeleteIsGoneOnALaterRequest(): void
    {
        $id = $this->firstSeededId();
        $doomed = $this->titleOf($id);

        $crawler = $this->client->request('GET', sprintf('/admin/task/%d/edit', $id));
        $this->client->submit($crawler->selectButton('Delete')->form());
        self::assertResponseRedirects('/admin/task');

        // This is the BKL-288 shape exactly: the 302 above was already correct there,
        // while the record came back. Only a later request tells the difference.
        $this->client->request('GET', '/admin/task');
        self::assertResponseIsSuccessful();
        self::assertStringNotContainsString($doomed, $this->responseText());

        $this->client->request('GET', sprintf('/admin/task/%d', $id));
        self::assertResponseStatusCodeSame(404);
    }

    public function testValidationRejectsABlankTitleWithoutAnyDoctrineMapping(): void
    {
        $before = $this->storeCount();

        // The form is built from the FieldCollection's explicit types and validated from
        // Validator attributes alone — there is no mapping to infer either from.
        $crawler = $this->client->request('GET', '/admin/task/new');
        // State before: a freshly rendered form carries no violation, so the assertion
        // below cannot be satisfied by the page it was read from.
        self::assertStringNotContainsString('A task needs a title.', $this->responseText());

        $this->client->submit($crawler->selectButton('Create')->form([
            'form[title]' => '',
        ]));

        // No redirect: the submission was refused, not persisted-and-redirected. The
        // form re-renders as 422 — AbstractController::doRender() sets that status
        // itself when an invalid form is among the render parameters.
        self::assertFalse($this->client->getResponse()->isRedirection());
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('A task needs a title.', $this->responseText());

        // And nothing was written. Read straight from the store rather than from a
        // rendered page: the count is the claim, and a list page would only show the
        // first page of it.
        self::assertSame($before, $this->storeCount(), 'A rejected submission must not have created a record.');
    }

    // --- Helpers ---

    private function responseText(): string
    {
        return (string) $this->client->getResponse()->getContent();
    }

    /**
     * Reads the store through the provider's own read path rather than hardcoding ids:
     * the seed owns the numbering, and a hardcoded id would break silently the day it
     * changes.
     *
     * @return list<Task>
     */
    private function storedTasks(): array
    {
        return [...(new TaskDataProvider())->findCollection(new GenericDataQuery(Task::class))];
    }

    private function storeCount(): int
    {
        return (new TaskDataProvider())->countCollection(new GenericDataQuery(Task::class));
    }

    private function firstSeededId(): int
    {
        $tasks = $this->storedTasks();
        self::assertNotEmpty($tasks, 'The seeded baseline is empty; every assertion below would be vacuous.');

        return (int) $tasks[0]->getId();
    }

    private function titleOf(int $id): string
    {
        $task = (new TaskDataProvider())->findOne(Task::class, $id);
        self::assertInstanceOf(Task::class, $task);
        self::assertNotSame('', $task->title);

        return $task->title;
    }

    /** @param list<string> $roles */
    private function createAdminUser(
        string $email = 'admin@task-test.com',
        array $roles = ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'],
    ): User {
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
