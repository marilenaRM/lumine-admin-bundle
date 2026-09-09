<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * Guards against BKL-295 regressing: the `db` service in `docker-compose.yml`
 * must not publish a fixed host port, otherwise concurrently-running compose
 * stacks of this project (e.g. several worktrees) collide on the same bind
 * and fail to start.
 *
 * The effective default host port can regress through either file — a fixed
 * default reintroduced in `docker-compose.yml` (e.g. `${POSTGRES_PORT:-5432}`)
 * or a fixed value reintroduced in `.env` (e.g. `POSTGRES_PORT=5432`) — so
 * this test resolves both together, the way Docker Compose itself would,
 * rather than inspecting either file in isolation.
 */
final class DockerComposePortTest extends TestCase
{
    public function testDbServiceHostPortDefaultsToEphemeral(): void
    {
        [$hostPortExpression, $containerPort] = self::dbPortEntryParts();

        $envVars = self::parseDotEnv(__DIR__.'/../../../.env');
        $resolvedHostPort = self::resolveExpression($hostPortExpression, $envVars);

        self::assertSame(
            '0',
            $resolvedHostPort,
            \sprintf(
                'Expected the db service host port to resolve to the ephemeral port "0" (Docker picks a free port), got "%s". '
                .'A fixed value here makes concurrent compose stacks of this project collide on the same host port bind (BKL-295).',
                $resolvedHostPort,
            ),
        );
        self::assertSame(
            '5432',
            $containerPort,
            'The db service container port must stay 5432 — this test only guards the host-side publication, not the internal port.',
        );
    }

    /**
     * The assertion above resolves the *effective* port, which `.env` alone
     * decides while it sets `POSTGRES_PORT`. That leaves the compose file's own
     * default unguarded: restoring `${POSTGRES_PORT:-5432}` there keeps the
     * effective port at `0` and stays green, yet anyone resolving this file
     * without this repository's `.env` — `--env-file`, `--project-directory`,
     * or the file reused elsewhere — would bind 5432 again.
     */
    public function testComposeFileOwnDefaultIsEphemeral(): void
    {
        [$hostPortExpression] = self::dbPortEntryParts();

        self::assertSame(
            '0',
            self::declaredDefault($hostPortExpression),
            'The default baked into docker-compose.yml must itself be the ephemeral port "0", '
            .'so the file cannot reintroduce a fixed host port when resolved without this repository\'s .env (BKL-295).',
        );
    }

    /**
     * Returns the literal default of a `${VAR:-default}` expression, or the
     * expression itself when it carries no default to fall back on.
     */
    private static function declaredDefault(string $expression): string
    {
        if (1 === preg_match('/^\$\{[A-Za-z_][A-Za-z0-9_]*:-(.*)\}$/', $expression, $matches)) {
            return $matches[1];
        }

        return $expression;
    }

    /**
     * @return array{0: string, 1: string} [hostPortExpression, containerPort]
     */
    private static function dbPortEntryParts(): array
    {
        $composePath = __DIR__.'/../../../docker-compose.yml';

        self::assertFileExists($composePath);

        $config = Yaml::parseFile($composePath);

        self::assertIsArray($config);
        self::assertArrayHasKey('services', $config);
        self::assertArrayHasKey('db', $config['services']);
        self::assertArrayHasKey('ports', $config['services']['db']);

        $ports = $config['services']['db']['ports'];

        self::assertIsArray($ports);
        self::assertCount(1, $ports, 'Expected exactly one port mapping on the db service.');

        $entry = (string) $ports[0];
        $lastColon = strrpos($entry, ':');

        self::assertNotFalse($lastColon, \sprintf('Port entry "%s" is not in "host:container" form.', $entry));

        return [
            substr($entry, 0, $lastColon),
            substr($entry, $lastColon + 1),
        ];
    }

    /**
     * Parses a simple `.env` file into `KEY => VALUE` pairs, ignoring blank
     * lines and `#` comments. Deliberately does not consult the real shell
     * environment: this test must reflect what the committed files declare,
     * not whatever happens to be exported in the process running it.
     *
     * @return array<string, string>
     */
    private static function parseDotEnv(string $path): array
    {
        self::assertFileExists($path);

        $vars = [];

        foreach (file($path, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            $trimmed = trim($line);

            if ('' === $trimmed || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (1 !== preg_match('/^([A-Za-z_][A-Za-z0-9_]*)=(.*)$/', $trimmed, $matches)) {
                continue;
            }

            $vars[$matches[1]] = trim($matches[2]);
        }

        return $vars;
    }

    /**
     * Resolves a Compose-style variable expression using the given `.env`
     * values only. Supports the `${VAR:-default}` form used in this
     * project's `docker-compose.yml`, plain `${VAR}` references, and bare
     * numeric literals (returned as-is).
     *
     * @param array<string, string> $envVars
     */
    private static function resolveExpression(string $expression, array $envVars): string
    {
        if (1 === preg_match('/^\$\{([A-Za-z_][A-Za-z0-9_]*):-(.*)\}$/', $expression, $matches)) {
            [, $name, $default] = $matches;

            // Compose's `:-` operator (colon form) falls back to the default
            // when the variable is empty or unset, unlike plain `-` which
            // only falls back when unset.
            $value = $envVars[$name] ?? '';

            return '' !== $value ? $value : $default;
        }

        if (1 === preg_match('/^\$\{([A-Za-z_][A-Za-z0-9_]*)\}$/', $expression, $matches)) {
            $name = $matches[1];

            self::assertArrayHasKey($name, $envVars, \sprintf('Variable "%s" has no default and is not set in .env.', $name));

            return $envVars[$name];
        }

        // Bare literal, e.g. a hardcoded "5432" with no variable indirection.
        return $expression;
    }
}
