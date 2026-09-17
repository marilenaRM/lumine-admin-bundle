<?php

declare(strict_types=1);

namespace DaggerModule;

use Dagger\Attribute\DaggerFunction;
use Dagger\Attribute\DaggerObject;
use Dagger\Attribute\DefaultPath;
use Dagger\Attribute\Doc;
use Dagger\Attribute\Ignore;
use Dagger\Attribute\ReturnsListOfType;
use Dagger\Container;
use Dagger\Directory;

use function Amp\async;
use function Amp\Future\await;
use function Dagger\dag;

#[DaggerObject]
#[Doc('CI pipeline for LumineAdminBundle: version-matrix test runs, static analysis and JS tests.')]
class LumineAdminBundle
{
    public const DEFAULT_PHP_VERSION = '8.4';
    public const DEFAULT_SYMFONY_VERSION = '7.3.*';
    public const DEFAULT_DOCTRINE_ORM = '^3.0';
    public const DEFAULT_DOCTRINE_BUNDLE = '^2.11';

    private const NODE_VERSION = '20-alpine';

    /**
     * Builds a PHP CLI container equivalent to docker/php/Dockerfile: same
     * extensions, same php.ini, same /srv workdir — so a matrix cell and
     * `make test` differ only by the pinned versions.
     */
    private function phpContainer(
        Directory $source,
        string $phpVersion = self::DEFAULT_PHP_VERSION,
    ): Container {
        $aptCache = dag()->cacheVolume("apt-cache-{$phpVersion}");
        $composerCache = dag()->cacheVolume('composer-cache');
        $composerBin = dag()->container()->from('composer/composer:latest-bin')->file('/composer');
        $extensionInstaller = dag()
            ->container()
            ->from('mlocati/php-extension-installer:2')
            ->file('/usr/bin/install-php-extensions')
        ;

        $phpContainer = dag()
            ->container()
            ->from("php:{$phpVersion}-cli")
            ->withMountedCache('/var/cache/apt/archives', $aptCache)
            ->withMountedCache('/root/.composer/cache/files', $composerCache)
            ->withExec(['apt-get', 'update'])
            ->withExec(['apt-get', 'install', '--yes', 'git', 'unzip', 'zip'])
            ->withMountedFile('/usr/local/bin/install-php-extensions', $extensionInstaller)
            // Same set as docker/php/Dockerfile — opcache included, because the
            // php.ini copied below configures it and would otherwise be inert.
            ->withExec(['install-php-extensions', 'gd', 'intl', 'opcache', 'pdo_pgsql', 'zip', 'pcov'])
            ->withMountedFile('/usr/bin/composer', $composerBin)
            ->withEnvVariable('COMPOSER_ALLOW_SUPERUSER', '1')
            // .git is not uploaded, so Composer cannot infer the root version.
            ->withEnvVariable('COMPOSER_ROOT_VERSION', 'dev-main')
            ->withEnvVariable('MATRIX_PHP_VERSION', $phpVersion)
            // /srv, like docker-compose.yml, so docker/php/php.ini applies
            // verbatim — including its pcov.directory.
            ->withWorkdir('/srv')
            ->withMountedDirectory('/srv', $source)
            ->withExec(['cp', 'docker/php/php.ini', '/usr/local/etc/php/conf.d/app.ini'])
            // ...except pcov, which that file turns on for the whole of /srv,
            // vendor included: several times the suite's runtime, for a report
            // only the dedicated coverage() run wants. conf.d is read in
            // alphabetical order, so this wins over app.ini.
            ->withNewFile('/usr/local/etc/php/conf.d/zz-matrix.ini', "pcov.enabled = 0\n")
            // ImageField/FileField functional tests write here.
            ->withExec(['mkdir', '-p', 'tests/Application/public/uploads/images'])
            ->withExec(['chmod', '-R', '0777', 'tests/Application/public/uploads'])
        ;

        $globalDataDir = trim($phpContainer->withExec(['composer', 'global', 'config', 'data-dir'])->stdout());
        $globalBinDir = trim($phpContainer->withExec(['composer', 'global', 'config', 'bin-dir'])->stdout());

        return $phpContainer->withEnvVariable(
            'PATH',
            "{$phpContainer->envVariable('PATH')}:{$globalDataDir}/{$globalBinDir}",
        );
    }

    /**
     * Pins the Symfony and Doctrine versions of one matrix cell, then installs
     * the dependencies and the importmap assets the DOM-crawling tests rely on.
     */
    private function symfonyContainer(
        Directory $source,
        string $phpVersion = self::DEFAULT_PHP_VERSION,
        string $symfonyVersion = self::DEFAULT_SYMFONY_VERSION,
        string $doctrineOrm = self::DEFAULT_DOCTRINE_ORM,
        string $doctrineBundle = self::DEFAULT_DOCTRINE_BUNDLE,
        string $minimumStability = 'stable',
        Container|null $phpContainer = null,
    ): Container {
        $phpContainer ??= $this->phpContainer($source, $phpVersion);

        $minimumStability = trim($minimumStability);
        if ('' === $minimumStability) {
            $minimumStability = 'stable';
        }

        return $phpContainer
            // Read back by TestsLumineAdminBundle::versions() and by Flex, which
            // gives SYMFONY_REQUIRE precedence over extra.symfony.require.
            ->withEnvVariable('SYMFONY_REQUIRE', $symfonyVersion)
            ->withEnvVariable('MATRIX_DOCTRINE_ORM', $doctrineOrm)
            ->withExec(['composer', 'global', 'config', '--no-plugins', 'allow-plugins.symfony/flex', 'true'])
            ->withExec(['composer', 'global', 'require', '--no-progress', '--no-scripts', 'symfony/flex'])
            ->withExec(['composer', 'config', 'minimum-stability', $minimumStability])
            // Composer 2.9 refuses to resolve any package covered by a security
            // advisory. Advisory ranges routinely span every released Symfony
            // minor, which would turn the whole matrix red on upstream news
            // rather than on a compatibility break — the only thing it measures.
            ->withExec(['composer', 'config', 'policy.advisories.block', 'false'])
            ->withExec([
                'composer', 'require', '--dev', '--no-update', '--no-interaction',
                "doctrine/orm:{$doctrineOrm}",
                "doctrine/doctrine-bundle:{$doctrineBundle}",
            ])
            ->withExec(['composer', 'update', '--prefer-dist', '--no-progress', '--no-interaction'])
            ->withExec(['php', 'tests/Application/bin/console', 'importmap:install'])
        ;
    }

    /**
     * @return \Generator<int, array{string, string, string, string, string}>
     */
    private function getMatrix(): \Generator
    {
        // "name" and "allow-failure" are read by the GitHub workflow only —
        // job title and continue-on-error. Declared here so the shape stays
        // the contract both consumers agree on.
        /** @var list<array{name: string, symfony-version: string, php: string, doctrine-orm: string, doctrine-bundle: string, minimum-stability?: string, 'allow-failure': bool}> $matrix */
        $matrix = json_decode(file_get_contents(__DIR__.'/matrix-versions.json'), associative: true);

        foreach ($matrix as $row) {
            yield [
                $row['php'],
                $row['symfony-version'],
                $row['doctrine-orm'],
                $row['doctrine-bundle'],
                $row['minimum-stability'] ?? 'stable',
            ];
        }
    }

    #[DaggerFunction]
    #[Doc('Provide a container with all dependencies installed and ready to run tests.')]
    public function test(
        #[DefaultPath('.')]
        // Keep ./docs/ and the sources under ./website/ out of this list:
        // AdminRouteLoaderTest, DocumentedRoutesTest and DocumentedConfigKeysTest
        // read them and fail when they are not uploaded. Only the build
        // artifacts named in website/.gitignore are ignored. Same list in
        // testsMatrix().
        #[Ignore(
            './.dagger/sdk/',
            './.dagger/vendor/',
            './.git/',
            './.github/',
            './.phpunit.cache/',
            './node_modules/',
            './var/',
            './vendor/',
            './website/node_modules/',
            './website/dist/',
            './website/.astro/',
            './tests/Application/var/',
            './tests/Application/assets/vendor/',
            './BACKLOG.md',
        )]
        Directory $source,
        string $phpVersion = self::DEFAULT_PHP_VERSION,
        string $symfonyVersion = self::DEFAULT_SYMFONY_VERSION,
        string $doctrineOrm = self::DEFAULT_DOCTRINE_ORM,
        string $doctrineBundle = self::DEFAULT_DOCTRINE_BUNDLE,
        string $minimumStability = 'stable',
        Container|null $symfonyContainer = null,
    ): TestsLumineAdminBundle {
        // A key renamed in matrix-versions.json reaches the workflow as an
        // empty ${{ matrix.* }}, which would otherwise run an unpinned cell
        // reported as green. Fail on the spot instead.
        foreach ([
            'php-version' => $phpVersion,
            'symfony-version' => $symfonyVersion,
            'doctrine-orm' => $doctrineOrm,
            'doctrine-bundle' => $doctrineBundle,
        ] as $flag => $value) {
            if ('' === trim($value)) {
                throw new \InvalidArgumentException("--{$flag} is empty: the matrix cell pins nothing.");
            }
        }

        $symfonyContainer ??= $this->symfonyContainer(
            $source,
            $phpVersion,
            $symfonyVersion,
            $doctrineOrm,
            $doctrineBundle,
            $minimumStability,
        );

        return new TestsLumineAdminBundle($symfonyContainer);
    }

    #[DaggerFunction]
    #[Doc('Execute the whole version matrix (PHP, Symfony, Doctrine ORM).')]
    #[ReturnsListOfType(TestsLumineAdminBundle::class)]
    public function testsMatrix(
        #[DefaultPath('.')]
        #[Ignore(
            './.dagger/sdk/',
            './.dagger/vendor/',
            './.git/',
            './.github/',
            './.phpunit.cache/',
            './node_modules/',
            './var/',
            './vendor/',
            './website/node_modules/',
            './website/dist/',
            './website/.astro/',
            './tests/Application/var/',
            './tests/Application/assets/vendor/',
            './BACKLOG.md',
        )]
        Directory $source,
    ): array {
        $tests = [];

        foreach ($this->getMatrix() as [$phpVersion, $symfonyVersion, $doctrineOrm, $doctrineBundle, $minimumStability]) {
            $tests[] = async(fn () => $this->test(
                $source,
                $phpVersion,
                $symfonyVersion,
                $doctrineOrm,
                $doctrineBundle,
                $minimumStability,
            ));
        }

        $result = [];

        foreach (await($tests) as $test) {
            $result[] = $test;
        }

        return $result;
    }

    #[DaggerFunction]
    #[Doc('Run the Vitest suite covering the Stimulus controllers.')]
    public function vitest(
        #[DefaultPath('.')]
        #[Ignore(
            './.dagger/',
            './.git/',
            './.github/',
            './node_modules/',
            './var/',
            './vendor/',
        )]
        Directory $source,
    ): string {
        return dag()
            ->container()
            ->from('node:'.self::NODE_VERSION)
            ->withMountedCache('/root/.npm', dag()->cacheVolume('npm-cache'))
            ->withWorkdir('/srv')
            ->withMountedDirectory('/srv', $source)
            ->withExec(['npm', 'ci'])
            ->withExec(['npm', 'run', 'test:js'])
            ->stdout()
        ;
    }
}
