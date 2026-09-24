<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use LumineAdmin\Routing\AdminRouteLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Route;

/**
 * Guards four hand-maintained route tables against the routes
 * `AdminRouteLoader` actually produces: the two internal/public copies of
 * `docs/configuration.md` (name, path, methods) and the French/English
 * `ARCHITECTURE.md` tables (name, path, methods, and — only there — the
 * controller). The ARCHITECTURE tables also check the controller because they
 * are the only documentation naming which class and method handles each
 * route; a wrong controller there is silently invisible everywhere else.
 *
 * Nothing generates the tables from the loader, so renaming a route, adding
 * one, or restricting its HTTP method can leave the documentation silently
 * false. Both optional registries are left `null`, which naturally excludes
 * the dynamic page and `#[AdminAction]` routes that have no place in a static
 * table.
 */
final class DocumentedRoutesTest extends TestCase
{
    private const string CONFIGURATION_HEADER = '| Name | Path | Route methods | Action |';
    private const string ARCHITECTURE_HEADER = '| Route name | Pattern | Route methods | Controller method |';

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function documentationFileProvider(): iterable
    {
        yield 'internal reference' => ['docs/configuration.md', self::CONFIGURATION_HEADER];
        yield 'public website copy' => ['website/src/content/docs/configuration.md', self::CONFIGURATION_HEADER];
        yield 'architecture (fr)' => ['ARCHITECTURE.md', self::ARCHITECTURE_HEADER];
        yield 'architecture (en)' => ['ARCHITECTURE.en.md', self::ARCHITECTURE_HEADER];
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function architectureFileProvider(): iterable
    {
        yield 'architecture (fr)' => ['ARCHITECTURE.md', self::ARCHITECTURE_HEADER];
        yield 'architecture (en)' => ['ARCHITECTURE.en.md', self::ARCHITECTURE_HEADER];
    }

    #[DataProvider('documentationFileProvider')]
    public function testEveryDocumentedRouteExistsWithSamePathAndMethod(string $relativePath, string $header): void
    {
        $documented = self::documentedRoutes($relativePath, $header);
        $routes = (new AdminRouteLoader('/admin'))();

        $mismatches = [];
        foreach ($documented as $name => $expected) {
            $route = $routes->get($name);

            if (!$route instanceof Route) {
                $mismatches[] = \sprintf('  - "%s" is documented but AdminRouteLoader produces no such route', $name);

                continue;
            }

            if ($expected['path'] !== $route->getPath()) {
                $mismatches[] = \sprintf(
                    '  - "%s" is documented with path "%s" but the loader produces "%s"',
                    $name,
                    $expected['path'],
                    $route->getPath(),
                );
            }

            $actualMethods = self::normalizeMethods($route);
            if ($expected['methods'] !== $actualMethods) {
                $mismatches[] = \sprintf(
                    '  - "%s" is documented with methods "%s" but the loader produces "%s"',
                    $name,
                    $expected['methods'],
                    $actualMethods,
                );
            }
        }

        self::assertSame(
            [],
            $mismatches,
            \sprintf(
                "The following rows of %s do not match the routes AdminRouteLoader produces:\n%s",
                $relativePath,
                implode("\n", $mismatches),
            ),
        );
    }

    #[DataProvider('documentationFileProvider')]
    public function testEveryGeneratedRouteIsDocumented(string $relativePath, string $header): void
    {
        $documented = self::documentedRoutes($relativePath, $header);
        $routes = (new AdminRouteLoader('/admin'))();

        $undocumented = [];
        foreach ($routes as $name => $route) {
            if (!\array_key_exists($name, $documented)) {
                $undocumented[] = \sprintf('  - "%s" (%s)', $name, $route->getPath());
            }
        }

        self::assertSame(
            [],
            $undocumented,
            \sprintf(
                "The following routes produced by AdminRouteLoader have no row in %s:\n%s",
                $relativePath,
                implode("\n", $undocumented),
            ),
        );
    }

    #[DataProvider('documentationFileProvider')]
    public function testDocumentedRouteCountMatchesLoader(string $relativePath, string $header): void
    {
        $routes = (new AdminRouteLoader('/admin'))();
        $documented = self::documentedRoutes($relativePath, $header);

        self::assertGreaterThan(
            0,
            \count($documented),
            \sprintf('Parsed zero route rows from %s — the parser is broken, not the documentation.', $relativePath),
        );
        self::assertCount(
            \count($routes),
            $documented,
            \sprintf('%s documents %d routes but AdminRouteLoader produces %d.', $relativePath, \count($documented), \count($routes)),
        );
    }

    /**
     * Only the ARCHITECTURE tables name the controller, so only they can be
     * checked against `Route::getDefault('_controller')`.
     */
    #[DataProvider('architectureFileProvider')]
    public function testDocumentedControllerMatchesLoader(string $relativePath, string $header): void
    {
        $documented = self::documentedRoutes($relativePath, $header);
        $routes = (new AdminRouteLoader('/admin'))();

        $mismatches = [];
        foreach ($documented as $name => $expected) {
            $route = $routes->get($name);

            if (!$route instanceof Route) {
                continue;
            }

            $controller = (string) $route->getDefault('_controller');
            $shortController = self::shortController($controller);
            $documentedController = trim($expected['last'], '`');

            if ($documentedController !== $shortController) {
                $mismatches[] = \sprintf(
                    '  - "%s" is documented with controller "%s" but the loader produces "%s"',
                    $name,
                    $documentedController,
                    $shortController,
                );
            }
        }

        self::assertSame(
            [],
            $mismatches,
            \sprintf(
                "The following rows of %s do not match the controller AdminRouteLoader produces:\n%s",
                $relativePath,
                implode("\n", $mismatches),
            ),
        );
    }

    private static function shortController(string $controller): string
    {
        [$class, $method] = explode('::', $controller, 2);
        $lastBackslash = strrpos($class, '\\');

        return (false === $lastBackslash ? $class : substr($class, $lastBackslash + 1)) . '::' . $method;
    }

    private static function normalizeMethods(Route $route): string
    {
        $methods = $route->getMethods();

        return [] === $methods ? 'ANY' : implode('/', $methods);
    }

    /**
     * Reads a route table by delimiting it: its header row, then every
     * contiguous line that follows until the table ends.
     *
     * Anchoring on the header rather than on the shape of a row is what makes
     * a malformed row fail instead of vanish. A row is skipped by no rule
     * here, so an escaped `|` in the Action prose — an established habit in
     * this doc tree, see `docs/layouts.md` — or a missing trailing pipe fails
     * the test rather than silently dropping the route from the comparison.
     * It also separates this table from the two-column `| Route | Purpose |`
     * one further down `docs/configuration.md`, which documents notification
     * routes and whose rows a shape-based match would wrongly swallow.
     *
     * A duplicated route name is treated the same way: it used to silently
     * overwrite the first occurrence, so a duplicated row with a wrong path
     * or method escaped every check above (the count test only counts
     * distinct keys). It is now reported as a malformed line instead.
     *
     * @return array<string, array{path: string, methods: string, last: string}>
     */
    private static function documentedRoutes(string $relativePath, string $header): array
    {
        $absolutePath = \dirname(__DIR__, 3) . '/' . $relativePath;
        $contents = file_get_contents($absolutePath);

        self::assertIsString($contents, \sprintf('Could not read "%s".', $relativePath));

        // `/u` is not decorative: without it `\R` matches the bare byte 0x85, which is
        // the third byte of `✅` (E2 9C 85). A row carrying one would be split in two,
        // and the orphan fragment — not starting with `|` — would end the scan early,
        // dropping every row below it from the comparison.
        $lines = preg_split('/\R/u', $contents) ?: [];
        $headerIndex = array_search($header, array_map(trim(...), $lines), true);

        self::assertIsInt(
            $headerIndex,
            \sprintf('No route table found in %s: expected a header row "%s".', $relativePath, $header),
        );

        $routes = [];
        $malformed = [];

        foreach (\array_slice($lines, $headerIndex + 2) as $offset => $line) {
            $line = trim($line);

            if (!str_starts_with($line, '|')) {
                break;
            }

            $cells = array_map(trim(...), explode('|', $line));

            if (6 === \count($cells)
                && 1 === preg_match('/^`(admin_[a-z_]+)`$/', $cells[1], $name)
                && 1 === preg_match('/^[A-Z]+(?:\/[A-Z]+)*$/', $cells[3])
            ) {
                if (\array_key_exists($name[1], $routes)) {
                    $malformed[] = \sprintf('  - line %d: duplicate row for "%s"', $headerIndex + 3 + $offset, $name[1]);

                    continue;
                }

                $routes[$name[1]] = ['path' => trim($cells[2], '`'), 'methods' => $cells[3], 'last' => $cells[4]];

                continue;
            }

            $malformed[] = \sprintf('  - line %d: %s', $headerIndex + 3 + $offset, $line);
        }

        self::assertSame(
            [],
            $malformed,
            \sprintf(
                "The route table in %s has rows this test cannot read, so the routes they document are unchecked:\n%s",
                $relativePath,
                implode("\n", $malformed),
            ),
        );

        return $routes;
    }
}
