<?php

declare(strict_types=1);

namespace LumineAdmin\Doctrine;

/**
 * Builds LIKE patterns that match user input literally.
 *
 * Wildcards are escaped with `!`, not a backslash: a backslash is written differently
 * in an SQL string literal on each platform, `!` needs no quoting anywhere. Every LIKE
 * fed by this class must end with {@see self::ESCAPE_CLAUSE}; without it PostgreSQL and
 * MySQL fall back to a backslash escape and SQLite and SQL Server to none at all.
 */
final class LikePattern
{
    public const ESCAPE_CLAUSE = "ESCAPE '" . self::ESCAPE_CHAR . "'";

    private const ESCAPE_CHAR = '!';

    public static function contains(string $value): string
    {
        return '%' . self::escape($value) . '%';
    }

    public static function startsWith(string $value): string
    {
        return self::escape($value) . '%';
    }

    public static function endsWith(string $value): string
    {
        return '%' . self::escape($value);
    }

    private static function escape(string $value): string
    {
        // strtr() with an array is single-pass: an inserted escape character is never re-escaped.
        return strtr($value, [
            self::ESCAPE_CHAR => self::ESCAPE_CHAR . self::ESCAPE_CHAR,
            '%' => self::ESCAPE_CHAR . '%',
            '_' => self::ESCAPE_CHAR . '_',
        ]);
    }
}
