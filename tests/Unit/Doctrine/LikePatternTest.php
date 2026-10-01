<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Doctrine;

use LumineAdmin\Doctrine\LikePattern;
use PHPUnit\Framework\TestCase;

final class LikePatternTest extends TestCase
{
    public function testContainsEscapesWildcardsAndEscapeCharacter(): void
    {
        // The backslash is no longer special: it stays a single, unescaped character.
        self::assertSame('%100!%!_ready\\soon!!%', LikePattern::contains('100%_ready\\soon!'));
    }

    public function testStartsWithEscapesWildcards(): void
    {
        self::assertSame('50!%%', LikePattern::startsWith('50%'));
    }

    public function testEndsWithEscapesWildcards(): void
    {
        self::assertSame('%!_x', LikePattern::endsWith('_x'));
    }

    public function testPlainValueIsOnlyWrapped(): void
    {
        self::assertSame('%plain%', LikePattern::contains('plain'));
    }

    public function testMultibyteValue(): void
    {
        self::assertSame('%é!!!%%', LikePattern::contains('é!%'));
    }

    public function testEscapeClauseDeclaresTheEscapeCharacter(): void
    {
        self::assertSame("ESCAPE '!'", LikePattern::ESCAPE_CLAUSE);
    }
}
