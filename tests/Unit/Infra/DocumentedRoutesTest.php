<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use LumineAdmin\Routing\AdminRouteLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Route;

/**
 * Guards the two hand-maintained route tables in `docs/configuration.md` and
 * `website/src/content/docs/configuration.md` against the routes
 * `AdminRouteLoader` actually produces.
 *
 * Nothing generates the table from the loader, so renaming a route, adding
 * one, or restricting its HTTP method can leave the documentation silently
 * false. Both optional registries are left `null`, which naturally excludes
 * the dynamic page and `#[AdminAction]` routes that have no place in a static
 * table.
 */
final class DocumentedRoutesTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function documentationFileProvider(): iterable
    {
        yield 'internal reference' => ['docs/configuration.md'];
        yield 'public website copy' => ['website/src/content/docs/configuration.md'];
    }

    #[DataProvider('documentationFileProvider')]
    public function testEveryDocumentedRouteExistsWithSamePathAndMethod(string $relativePath): void
    {
        $documented = self::documentedRoutes($relativePath);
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
    public function testEveryGeneratedRouteIsDocumented(string $relativePath): void
    {
        $documented = self::documentedRoutes($relativePath);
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

    public function testDocumentedRouteCountMatchesLoader(): void
    {
        $routes = (new AdminRouteLoader('/admin'))();

        foreach (self::documentationFileProvider() as [$relativePath]) {
            $documented = self::documentedRoutes($relativePath);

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
    }

    private static function normalizeMethods(Route $route): string
    {
        $methods = $route->getMethods();

        return [] === $methods ? 'ANY' : implode('/', $methods);
    }

    /**
     * Parses the four-column route table structurally: a documented row is a
     * line whose pipe-delimited cells number four (plus the empty leading and
     * trailing fragments `explode('|', ...)` produces around them), whose
     * first cell is a backticked `admin_*` name and whose third cell is a
     * method token. This excludes `docs/configuration.md`'s second,
     * two-column table further down the file that documents notification
     * routes with a `| Route | Purpose |` shape — a plain `admin_` prefix
     * match would wrongly catch those two rows too.
     *
     * @return array<string, array{path: string, methods: string}>
     */
    private static function documentedRoutes(string $relativePath): array
    {
        $absolutePath = \dirname(__DIR__, 3) . '/' . $relativePath;
        $contents = file_get_contents($absolutePath);

        self::assertIsString($contents, \sprintf('Could not read "%s".', $relativePath));

        $routes = [];
        foreach (preg_split('/\R/', $contents) ?: [] as $line) {
            $cells = explode('|', $line);

            if (6 !== \count($cells)) {
                continue;
            }

            $name = trim($cells[1]);
            $path = trim($cells[2]);
            $methods = trim($cells[3]);

            if (1 !== preg_match('/^`(admin_[a-z_]+)`$/', $name, $nameMatch)) {
                continue;
            }

            if (1 !== preg_match('/^(?:ANY|[A-Z]+(?:\/[A-Z]+)*)$/', $methods)) {
                continue;
            }

            $routes[$nameMatch[1]] = [
                'path' => trim($path, '`'),
                'methods' => $methods,
            ];
        }

        return $routes;
    }
}
