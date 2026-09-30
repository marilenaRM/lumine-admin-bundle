<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * visibleWhen()/disabledWhen()/requireRole() on header-placed export and import actions.
 */
final class HeaderActionConditionsTest extends WebTestCase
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
        $this->client->loginUser($this->createAdminUser());
    }

    public function testNoConditionsKeepsLinksWithHref(): void
    {
        $this->client->request('GET', '/admin/user-header-default-import');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('a[href^="/admin/user-header-default-import/export"]');
        $this->assertSelectorExists('a[href="/admin/user-header-default-import/import"]');
        $this->assertSelectorNotExists('a[aria-disabled="true"]');
    }

    public function testHiddenHeaderExportAndImportAreNotRendered(): void
    {
        $this->client->request('GET', '/admin/user-header-conditions-hidden');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-hidden/export"]');
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-hidden/import"]');
        $this->assertSelectorNotExists('a[href*="format=xlsx"]');
        // The anchors of a disabled action carry no href: no anchor of any kind may stand in for them.
        $this->assertSelectorNotExists('a[aria-disabled="true"][tabindex="-1"]');
    }

    public function testDisabledHeaderExportIsGreyedAndNotClickable(): void
    {
        $crawler = $this->client->request('GET', '/admin/user-header-conditions-disabled');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-disabled/export"]');

        $anchors = $crawler->filter('a[aria-disabled="true"][tabindex="-1"]:not([href])');
        $exports = $anchors->reduce(static fn ($a): bool => str_contains((string) $a->attr('class'), 'cursor-not-allowed')
            && !str_contains($a->text(), 'Import'));
        $this->assertGreaterThanOrEqual(1, $exports->count(), 'A disabled export anchor is rendered.');
        foreach ($anchors as $node) {
            $class = $node->getAttribute('class');
            $this->assertStringContainsString('cursor-not-allowed', $class);
            $this->assertStringContainsString('opacity-50', $class);
        }
    }

    public function testDisabledHeaderXlsxExportIsGreyedAndNotClickable(): void
    {
        $this->assertTrue(class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class), 'phpspreadsheet is a dev dependency.');

        $crawler = $this->client->request('GET', '/admin/user-header-conditions-disabled');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('a[href*="format=xlsx"]');

        $xlsx = $crawler->filter('a[aria-disabled="true"][tabindex="-1"]:not([href])')
            ->reduce(static fn ($a): bool => str_contains($a->text(), 'Excel'));
        $this->assertSame(1, $xlsx->count());
        $this->assertStringContainsString('cursor-not-allowed opacity-50', (string) $xlsx->attr('class'));
    }

    public function testDisabledHeaderImportIsGreyedAndNotClickable(): void
    {
        $crawler = $this->client->request('GET', '/admin/user-header-conditions-disabled');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-disabled/import"]');

        $imports = $crawler->filter('a[aria-disabled="true"][tabindex="-1"]:not([href])')
            ->reduce(static fn ($a): bool => str_contains($a->text(), 'Import'));
        $this->assertSame(1, $imports->count());
        $this->assertStringContainsString('cursor-not-allowed opacity-50', (string) $imports->attr('class'));
    }

    public function testRoleDeniedHeaderActionsRenderNothing(): void
    {
        $this->client->request('GET', '/admin/user-header-conditions-role-denied');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-role-denied/export"]');
        $this->assertSelectorNotExists('a[href*="/user-header-conditions-role-denied/import"]');
        $this->assertSelectorNotExists('a[aria-disabled="true"][tabindex="-1"]');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideDeniedRequests(): iterable
    {
        foreach (['hidden', 'disabled', 'role-denied'] as $case) {
            foreach (['export', 'import'] as $action) {
                yield $case.' '.$action => ['/admin/user-header-conditions-'.$case.'/'.$action];
            }
        }
    }

    #[DataProvider('provideDeniedRequests')]
    public function testDirectRequestIsForbidden(string $url): void
    {
        $this->client->request('GET', $url);

        $this->assertResponseStatusCodeSame(403);
    }

    private function createAdminUser(): User
    {
        $user = (new User())
            ->setName('Admin')
            ->setEmail('admin@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
