<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use PHPUnit\Framework\TestCase;

/**
 * Guards the second half of BKL-295: `bin/agent-check` must fail saying why
 * when its compose stack is unusable, instead of running checks that each fail
 * on their own.
 *
 * Two invariants carry that behaviour, and both regressed at least once while
 * the fix was being written:
 *
 * 1. No `docker compose exec` may run before the preflight — the script's first
 *    statement used to be one, so a down stack aborted it under `set -eu` with
 *    only Docker's raw message.
 * 2. The service probe must not discard Compose's stderr — doing so reported an
 *    unreachable daemon as a stopped service, and sent the operator to a command
 *    that failed identically.
 */
final class AgentCheckPreflightTest extends TestCase
{
    private const SCRIPT = __DIR__.'/../../../bin/agent-check';

    public function testNoComposeExecRunsBeforeTheServicePreflight(): void
    {
        $lines = self::scriptLines();

        $preflightLine = self::firstLineMatching($lines, '/docker compose ps\b.*--services/');
        $firstExecLine = self::firstLineMatching($lines, '/docker compose exec\b/');

        self::assertNotNull($preflightLine, 'bin/agent-check no longer probes the running services before its checks.');
        self::assertNotNull($firstExecLine, 'bin/agent-check no longer runs any `docker compose exec` — this test is stale.');

        self::assertGreaterThan(
            $preflightLine,
            $firstExecLine,
            \sprintf(
                'The first `docker compose exec` (line %d) must come after the service preflight (line %d), '
                .'otherwise a down stack aborts the script under `set -eu` before it can say why (BKL-295).',
                (int) $firstExecLine,
                (int) $preflightLine,
            ),
        );
    }

    public function testTheServiceProbeKeepsComposeStderr(): void
    {
        $lines = self::scriptLines();
        $probeLine = self::firstLineMatching($lines, '/docker compose ps\b.*--services/');

        self::assertNotNull($probeLine, 'bin/agent-check no longer probes the running services before its checks.');

        self::assertStringNotContainsString(
            '2>/dev/null',
            $lines[$probeLine],
            'The service probe must not discard Compose\'s stderr: an unreachable daemon would then be reported '
            .'as a stopped service, and the advised `docker compose up -d --build` fails the same way (BKL-295).',
        );
    }

    public function testScriptStillFailsOnErrorAndUnsetVariables(): void
    {
        self::assertMatchesRegularExpression(
            '/^set -eu$/m',
            self::scriptSource(),
            'bin/agent-check must keep `set -eu`, otherwise a failing check no longer stops the pipeline.',
        );
    }

    /**
     * @param list<string> $lines
     */
    private static function firstLineMatching(array $lines, string $pattern): ?int
    {
        foreach ($lines as $index => $line) {
            if (str_starts_with(ltrim($line), '#')) {
                continue;
            }

            if (1 === preg_match($pattern, $line)) {
                return $index;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function scriptLines(): array
    {
        return explode("\n", self::scriptSource());
    }

    private static function scriptSource(): string
    {
        self::assertFileExists(self::SCRIPT);

        return (string) file_get_contents(self::SCRIPT);
    }
}
