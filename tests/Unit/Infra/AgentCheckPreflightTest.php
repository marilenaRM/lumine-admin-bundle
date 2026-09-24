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
 * 1. No statement that reaches the container (a top-level `docker compose exec`,
 *    or a `run ...` call using the script's helper) may run before the preflight
 *    — the script's first statement used to be one, so a down stack aborted it
 *    under `set -eu` with only Docker's raw message.
 * 2. The service probe must not discard Compose's stderr — doing so reported an
 *    unreachable daemon as a stopped service, and sent the operator to a command
 *    that failed identically.
 */
final class AgentCheckPreflightTest extends TestCase
{
    private const SCRIPT = __DIR__.'/../../../bin/agent-check';

    public function testTheStoppedServiceIsReportedWithTheCommandThatFixesIt(): void
    {
        $source = self::scriptSource();

        self::assertMatchesRegularExpression(
            '/if ! printf .*\| grep -qx php; then/',
            $source,
            'bin/agent-check must still test whether the `php` service appears among the running ones — '
            .'without that guard it falls through to the first `docker compose exec` and dies under `set -eu` '
            .'with Docker\'s raw message, which is the pre-BKL-295 behaviour.',
        );

        self::assertStringContainsString(
            'docker compose up -d --build',
            $source,
            'The stopped-service branch must name the command that starts the stack (BKL-295): failing without '
            .'saying what to run is the defect this script was changed to remove.',
        );
    }

    public function testNoComposeExecRunsBeforeTheServicePreflight(): void
    {
        $lines = self::scriptLines();

        $preflightLine = self::firstLineMatching($lines, '/docker compose ps\b.*--services/');
        // Only top-level statements: an indented `docker compose exec` sits
        // inside the run() helper, whose body executes when it is called
        // further down, so hoisting that definition is behaviour-neutral and
        // must not match here. `run(` (the definition, no whitespace after
        // `run`) must not match either — only a call, `run ...`, counts.
        $firstStatementLine = self::firstLineMatching($lines, '/^(?:docker compose exec\b|run\s)/');

        self::assertNotNull($preflightLine, 'bin/agent-check no longer probes the running services before its checks.');
        self::assertNotNull($firstStatementLine, 'bin/agent-check no longer runs any statement that reaches the container — this test is stale.');

        self::assertGreaterThan(
            $preflightLine,
            $firstStatementLine,
            \sprintf(
                'The first statement that reaches the container (line %d) must come after the service preflight '
                .'(line %d), otherwise a down stack aborts the script under `set -eu` before it can say why (BKL-295).',
                (int) $firstStatementLine,
                (int) $preflightLine,
            ),
        );
    }

    public function testTheServiceProbeKeepsComposeStderr(): void
    {
        $lines = self::scriptLines();
        $probeLine = self::firstLineMatching($lines, '/docker compose ps\b.*--services/');

        self::assertNotNull($probeLine, 'bin/agent-check no longer probes the running services before its checks.');

        // Asserted positively: "no 2>/dev/null" is a substring match that a
        // single space (`2> /dev/null`) or a line continuation walks straight
        // through, while requiring 2>&1 pins the behaviour that matters.
        self::assertMatchesRegularExpression(
            '/2>\s*&1/',
            $lines[$probeLine],
            'The service probe must merge Compose\'s stderr into the captured output (`2>&1`): discarding it '
            .'reports an unreachable daemon as a stopped service, and the advised `docker compose up -d --build` '
            .'then fails the same way (BKL-295).',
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
