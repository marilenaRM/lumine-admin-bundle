<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Unit\Infolist;

use PHPUnit\Framework\TestCase;
use Sensiolabs\LumineAdminBundle\Infolist\ColorPalette;

final class ColorPaletteTest extends TestCase
{
    public function testAllValidColorsAreReturned(): void
    {
        foreach (['gray', 'green', 'red', 'yellow', 'blue', 'indigo', 'purple', 'pink'] as $color) {
            self::assertSame($color, ColorPalette::normalize($color), "Color '{$color}' should be valid");
        }
    }

    public function testInvalidStringNormalizesToGray(): void
    {
        self::assertSame('gray', ColorPalette::normalize('magenta'));
        self::assertSame('gray', ColorPalette::normalize('javascript'));
        self::assertSame('gray', ColorPalette::normalize(''));
        self::assertSame('gray', ColorPalette::normalize('<script>'));
    }

    public function testNullNormalizesToGray(): void
    {
        self::assertSame('gray', ColorPalette::normalize(null));
    }

    public function testIntegerNormalizesToGray(): void
    {
        self::assertSame('gray', ColorPalette::normalize(42));
    }

    public function testArrayNormalizesToGray(): void
    {
        self::assertSame('gray', ColorPalette::normalize(['green']));
    }

    public function testBooleanNormalizesToGray(): void
    {
        self::assertSame('gray', ColorPalette::normalize(true));
        self::assertSame('gray', ColorPalette::normalize(false));
    }

    public function testCaseSensitivity(): void
    {
        // Color names are case-sensitive — 'Green' is not a valid color
        self::assertSame('gray', ColorPalette::normalize('Green'));
        self::assertSame('gray', ColorPalette::normalize('BLUE'));
    }

    public function testBadgeClassesForEachColor(): void
    {
        self::assertSame('bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300', ColorPalette::badgeClasses('green'));
        self::assertSame('bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300', ColorPalette::badgeClasses('red'));
        self::assertSame('bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300', ColorPalette::badgeClasses('yellow'));
        self::assertSame('bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300', ColorPalette::badgeClasses('blue'));
        self::assertSame('bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300', ColorPalette::badgeClasses('indigo'));
        self::assertSame('bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300', ColorPalette::badgeClasses('purple'));
        self::assertSame('bg-pink-100 text-pink-800 dark:bg-pink-900/30 dark:text-pink-300', ColorPalette::badgeClasses('pink'));
    }

    public function testBadgeClassesFallsBackToInkForGrayAndUnknown(): void
    {
        $ink = 'bg-ink-100 text-ink-800 dark:bg-ink-700 dark:text-ink-300';
        self::assertSame($ink, ColorPalette::badgeClasses('gray'));
        self::assertSame($ink, ColorPalette::badgeClasses('magenta'));
        self::assertSame($ink, ColorPalette::badgeClasses(''));
    }
}
