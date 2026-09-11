<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Documentation;

use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\ResourceMetadataInterface;
use PHPUnit\Framework\TestCase;

/**
 * Pins `docs/public-api.md` to the two data-provider interfaces it documents.
 *
 * This is not speculative coverage: the drift has already shipped twice in this one
 * file. The `ResourceMetadataInterface` list documented five of its six methods, and
 * BKL-289 published a `MyDataProvider` example that implemented six of
 * `DataProviderInterface`'s seven — so a reader copying the example advertised as a
 * working implementation got a class that cannot be instantiated. Both were found by
 * review rather than by any test, which is the gap this closes.
 *
 * Deliberately narrow: it asserts that every method *appears*, not that the prose
 * describing it is right. Nothing mechanical can check the latter.
 */
final class PublicApiProviderDocsTest extends TestCase
{
    private static function doc(): string
    {
        $path = \dirname(__DIR__, 3) . '/docs/public-api.md';
        self::assertFileExists($path);

        return (string) file_get_contents($path);
    }

    /**
     * @return list<array{string, string}>
     */
    public static function interfaceProvider(): array
    {
        return [
            'DataProviderInterface' => [DataProviderInterface::class, 'DataProviderInterface'],
            'ResourceMetadataInterface' => [ResourceMetadataInterface::class, 'ResourceMetadataInterface'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('interfaceProvider')]
    public function testEveryInterfaceMethodIsDocumented(string $interface, string $shortName): void
    {
        $doc = self::doc();
        $missing = [];

        foreach ((new \ReflectionClass($interface))->getMethods() as $method) {
            if (!str_contains($doc, $method->getName() . '(')) {
                $missing[] = $method->getName();
            }
        }

        self::assertSame(
            [],
            $missing,
            sprintf('docs/public-api.md documents no %s::%s() — the interface grew and the page did not.', $shortName, implode('()/', $missing)),
        );
    }

    public function testTheExampleProviderImplementsTheWholeInterface(): void
    {
        $doc = self::doc();

        $start = strpos($doc, 'final class MyDataProvider implements DataProviderInterface');
        self::assertNotFalse($start, 'The MyDataProvider example is gone; this guard is now pointless and should be removed or re-pointed.');

        $end = strpos($doc, "\n```", $start);
        self::assertNotFalse($end);
        $example = substr($doc, $start, $end - $start);

        $missing = [];
        foreach ((new \ReflectionClass(DataProviderInterface::class))->getMethods() as $method) {
            if (!str_contains($example, 'function ' . $method->getName() . '(')) {
                $missing[] = $method->getName();
            }
        }

        self::assertSame(
            [],
            $missing,
            sprintf(
                'The documented MyDataProvider example does not implement %s. It is presented as a working implementation, so a reader who copies it gets a class PHP refuses to instantiate.',
                implode(', ', array_map(static fn (string $m): string => $m . '()', $missing)),
            ),
        );
    }
}
