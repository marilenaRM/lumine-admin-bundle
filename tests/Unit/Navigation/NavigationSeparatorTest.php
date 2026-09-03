<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Navigation;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Navigation\NavigationSeparator;

final class NavigationSeparatorTest extends TestCase
{
    public function testMakeReturnsInstance(): void
    {
        $separator = NavigationSeparator::make();

        self::assertInstanceOf(NavigationSeparator::class, $separator);
    }

    public function testMakeReturnsNewInstanceEachTime(): void
    {
        $a = NavigationSeparator::make();
        $b = NavigationSeparator::make();

        self::assertNotSame($a, $b);
    }
}
