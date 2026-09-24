<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * Guards BKL-325: the `php` service of the development stack must run under
 * the host UID/GID instead of root, otherwise every `composer install`,
 * `importmap:install`, `cache:clear` and PHPUnit run writes root-owned files
 * into the bind-mounted checkout, which `git worktree remove` cannot clean up
 * without `sudo`.
 */
final class DockerComposeUserTest extends TestCase
{
    private const COMPOSE_PATH = __DIR__.'/../../../docker-compose.yml';
    private const MAKEFILE_PATH = __DIR__.'/../../../Makefile';
    private const DOCKERFILE_PATH = __DIR__.'/../../../docker/php/Dockerfile';

    public function testPhpServiceRunsUnderTheHostUidWithAFallback(): void
    {
        $phpService = self::phpService();

        self::assertArrayHasKey(
            'user',
            $phpService,
            'The php service must declare a `user:` so files it writes in the bind-mounted checkout '.
            'belong to the host user, not root (BKL-325).',
        );

        self::assertSame(
            '${HOST_UID:-1000}:${HOST_GID:-1000}',
            $phpService['user'],
            'The php service must run under HOST_UID:HOST_GID (exported by the Makefile from `id -u`/`id -g`), '.
            'falling back to 1000:1000 for callers that start the stack without the Makefile (BKL-325).',
        );
    }

    public function testPhpServiceNoLongerChmodsTheUploadsDirectory(): void
    {
        $phpService = self::phpService();

        if (!\array_key_exists('command', $phpService)) {
            self::assertTrue(true);

            return;
        }

        self::assertStringNotContainsString(
            'chmod',
            (string) $phpService['command'],
            'The php service command must no longer `chmod -R 0777` the uploads directory: it dirtied the '.
            'tracked `.gitkeep`\'s mode on every stack start, and is now unnecessary since the container writes '.
            'under the host UID (BKL-325).',
        );
    }

    public function testMakefileExportsHostUidAndGid(): void
    {
        $makefile = self::fileContents(self::MAKEFILE_PATH);

        self::assertMatchesRegularExpression(
            '/^export HOST_UID \?= \$\(shell id -u\)$/m',
            $makefile,
            'Makefile must export HOST_UID from `id -u` (with `?=`, so an explicitly exported value wins), '.
            'so every recipe (compose up/build/exec) sees it (BKL-325).',
        );

        self::assertMatchesRegularExpression(
            '/^export HOST_GID \?= \$\(shell id -g\)$/m',
            $makefile,
            'Makefile must export HOST_GID from `id -g` (with `?=`, so an explicitly exported value wins), '.
            'so every recipe (compose up/build/exec) sees it (BKL-325).',
        );
    }

    public function testDockerfileDropsSuperuserComposerAndSafeDirectory(): void
    {
        $dockerfile = self::fileContents(self::DOCKERFILE_PATH);

        self::assertStringNotContainsString(
            'COMPOSER_ALLOW_SUPERUSER',
            $dockerfile,
            'The image no longer runs Composer as root, so COMPOSER_ALLOW_SUPERUSER must be removed: keeping it '.
            'would silence the warning that signals someone ran Composer as root and recreated root-owned files (BKL-325).',
        );

        self::assertStringContainsString(
            'mkdir -p /composer',
            $dockerfile,
            'The Dockerfile must pre-create /composer (mode 1777) so a fresh composer_cache volume copies a '.
            'directory writable by any UID (BKL-325).',
        );

        self::assertStringContainsString(
            'chmod 1777 /composer',
            $dockerfile,
            'The Dockerfile must make /composer mode 1777, not just create it: an empty named volume copies '.
            'this directory\'s content, owner AND mode, so a default (root-only) mode would still leave a fresh '.
            'composer_cache volume unwritable by the host UID (BKL-325).',
        );
    }

    public function testPhpServiceSetsHomeToAWritableDirectory(): void
    {
        $phpService = self::phpService();

        self::assertArrayHasKey(
            'environment',
            $phpService,
            'The php service must declare an `environment:` map (BKL-325).',
        );
        self::assertIsArray($phpService['environment']);

        self::assertArrayHasKey(
            'HOME',
            $phpService['environment'],
            'The php service must set HOME explicitly: the host UID it now runs under has no passwd entry, so '.
            'Docker would otherwise default HOME to "/", which is not writable (BKL-325).',
        );

        self::assertSame(
            '/tmp',
            $phpService['environment']['HOME'],
            'HOME must be a directory writable by any UID — /tmp is world-writable and always present in the '.
            'php-fpm-alpine image (BKL-325).',
        );
    }

    /**
     * @return array<string, mixed>
     */
    private static function phpService(): array
    {
        $composePath = self::COMPOSE_PATH;

        self::assertFileExists($composePath);

        $config = Yaml::parseFile($composePath);

        self::assertIsArray($config);
        self::assertArrayHasKey('services', $config);
        self::assertArrayHasKey('php', $config['services']);
        self::assertIsArray($config['services']['php']);

        return $config['services']['php'];
    }

    private static function fileContents(string $path): string
    {
        self::assertFileExists($path);

        return (string) file_get_contents($path);
    }
}
