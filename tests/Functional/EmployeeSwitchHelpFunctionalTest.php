<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use LumineAdmin\Tests\Application\Entity\Department;
use LumineAdmin\Tests\Application\Entity\Employee;
use LumineAdmin\Tests\Application\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EmployeeSwitchHelpFunctionalTest extends WebTestCase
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
        $conn->executeStatement('TRUNCATE TABLE department, employee, "user" RESTART IDENTITY CASCADE');
        $this->em->clear();
    }

    public function testEditFormRendersSwitchFieldHelpText(): void
    {
        $employee = $this->createEmployee();
        $this->client->loginUser($this->createAdminUser());

        $this->client->request('GET', '/admin/employee/' . $employee->getId() . '/edit');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('form[data-controller~="lumine-form-guard"]', 'Deactivating an employee revokes their portal access.');

        // The help text must sit inside its own inner wrapper div alongside the label
        // (stacked below it), not as a direct sibling flex item of the toggle button
        // in the outer flex row. A div sibling of the toggle that itself contains
        // both the label and the help paragraph proves the stacked layout; the buggy
        // layout has label/errors/help as bare siblings of the toggle, with no such
        // wrapping div, so this selector would find nothing there.
        $crawler = $this->client->getCrawler();
        $helpNextToLabel = $crawler->filterXPath(
            '//div[@data-controller="lumine-toggle"]/parent::div/div[label[@for="form_isActive"]]/p[contains(., "Deactivating an employee revokes their portal access.")]'
        );
        self::assertGreaterThan(
            0,
            $helpNextToLabel->count(),
            'Expected the help text to be inside the label\'s own wrapper div, stacked below the label.'
        );
    }

    private function createAdminUser(): User
    {
        $user = (new User())
            ->setName('HR Admin')
            ->setEmail('hr-admin@test.com')
            ->setRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'])
            ->setPassword('admin');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    private function createEmployee(): Employee
    {
        $dept = (new Department())
            ->setName('Engineering')
            ->setCode('ENG')
            ->setDescription('Test department');
        $this->em->persist($dept);

        $employee = (new Employee())
            ->setFirstName('Jean')
            ->setLastName('Dupont')
            ->setEmail('jean.dupont@test.com')
            ->setHireDate(new \DateTimeImmutable('2020-01-01'))
            ->setSalary('45000.00')
            ->setDepartment($dept);
        $this->em->persist($employee);
        $this->em->flush();

        return $employee;
    }
}
