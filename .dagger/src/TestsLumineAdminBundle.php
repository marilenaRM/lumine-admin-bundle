<?php

declare(strict_types=1);

namespace DaggerModule;

use Dagger\Attribute\DaggerFunction;
use Dagger\Attribute\DaggerObject;
use Dagger\Attribute\Doc;
use Dagger\Attribute\ReturnsListOfType;
use Dagger\Container;
use Dagger\File;
use Dagger\Service;

use function Amp\async;
use function Amp\Future\await;
use function Dagger\dag;

#[DaggerObject]
#[Doc('The test suites runnable against one cell of the version matrix.')]
final class TestsLumineAdminBundle
{
    private const POSTGRES_IMAGE = 'postgres:16-alpine';

    public function __construct(
        private readonly Container $symfonyContainer,
    ) {
    }

    /**
     * Bound as "db" so the DATABASE_URL hardcoded in phpunit.xml.dist and in
     * tests/Application/.env resolves without any rewriting.
     */
    private function database(): Service
    {
        return dag()
            ->container()
            ->from(self::POSTGRES_IMAGE)
            ->withEnvVariable('POSTGRES_USER', 'app')
            ->withEnvVariable('POSTGRES_PASSWORD', 'app')
            ->withEnvVariable('POSTGRES_DB', 'app_test')
            ->withExposedPort(5432)
            ->asService()
        ;
    }

    private function databaseContainer(): Container
    {
        return $this->symfonyContainer
            ->withServiceBinding('db', $this->database())
            ->withExec(['php', 'tests/Application/bin/console', 'doctrine:database:create', '--if-not-exists', '--env=test'])
            ->withExec(['php', 'tests/Application/bin/console', 'doctrine:schema:create', '--env=test'])
        ;
    }

    private function getPhpVersion(): string
    {
        return $this->symfonyContainer->envVariable('MATRIX_PHP_VERSION');
    }

    private function getSymfonyVersion(): string
    {
        return $this->symfonyContainer->envVariable('SYMFONY_REQUIRE');
    }

    private function getDoctrineOrmVersion(): string
    {
        return $this->symfonyContainer->envVariable('MATRIX_DOCTRINE_ORM');
    }

    #[DaggerFunction]
    #[Doc('Output the versions actually resolved for this matrix cell.')]
    #[ReturnsListOfType('string')]
    public function versions(): array
    {
        return [
            'PHP:',
            '====',
            $this->symfonyContainer->withExec(['php', '-v'])->stdout(),
            '',
            'Composer packages:',
            '==================',
            $this->symfonyContainer->withExec(['composer', 'show'])->stdout(),
        ];
    }

    #[DaggerFunction]
    #[Doc('Open an interactive shell in the prepared container, database included.')]
    public function terminal(): Container
    {
        return $this->databaseContainer()->terminal();
    }

    #[DaggerFunction]
    #[Doc('Fail if the Composer constraints of the bundle cannot be resolved as declared.')]
    public function validateComposer(): string
    {
        return $this->symfonyContainer
            ->withExec(['composer', 'validate', '--strict', '--no-check-lock'])
            ->stdout()
        ;
    }

    #[DaggerFunction]
    #[Doc('Run the PHPUnit suite against a throwaway PostgreSQL service.')]
    public function phpunit(string $filter = ''): string
    {
        $exec = ['vendor/bin/phpunit', '--no-coverage', '--display-all-issues'];
        if ('' !== $filter) {
            $exec[] = "--filter={$filter}";
        }

        return $this->databaseContainer()
            ->withExec($exec)
            ->stdout()
        ;
    }

    #[DaggerFunction]
    #[Doc('Run the PHPUnit suite with coverage and return the Clover report.')]
    public function coverage(): File
    {
        return $this->databaseContainer()
            ->withExec(['php', '-dpcov.enabled=1', 'vendor/bin/phpunit'])
            ->file('var/coverage/clover.xml')
        ;
    }

    #[DaggerFunction]
    #[Doc('Run PHPStan.')]
    public function phpstan(): string
    {
        return $this->symfonyContainer
            ->withExec(['php', '-dmemory_limit=-1', 'vendor/bin/phpstan', 'analyse', '-c', 'phpstan.neon', '--no-progress'])
            ->stdout()
        ;
    }

    #[DaggerFunction]
    #[Doc('Run every PHP check for this matrix cell.')]
    #[ReturnsListOfType('string')]
    public function all(): array
    {
        $outputs = [];

        $outputs[] = async(fn (): array => ['  >> PHPUnit...', $this->phpunit()]);
        $outputs[] = async(fn (): array => ['  >> PHPStan...', $this->phpstan()]);
        $outputs[] = async(fn (): array => ['  >> composer validate...', $this->validateComposer()]);

        $title = sprintf(
            'PHP %s / Symfony %s / Doctrine ORM %s',
            $this->getPhpVersion(),
            $this->getSymfonyVersion(),
            $this->getDoctrineOrmVersion(),
        );

        $result = [$title, str_repeat('=', \strlen($title))."\n"];

        foreach (await($outputs) as [$label, $output]) {
            $result[] = $label;
            $result[] = $output;
        }

        return $result;
    }
}
