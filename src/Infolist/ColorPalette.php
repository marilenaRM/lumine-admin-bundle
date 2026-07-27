<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Infolist;

/** @internal */
final class ColorPalette
{
    private const array COLORS = ['gray', 'green', 'red', 'yellow', 'blue', 'indigo', 'purple', 'pink'];

    public static function normalize(mixed $color): string
    {
        return \is_string($color) && \in_array($color, self::COLORS, true) ? $color : 'gray';
    }

    /**
     * Tailwind utility classes (background + text, light + dark) for a badge of the
     * given color. Single source of truth shared by the field badge renderer
     * ({@see \Sensiolabs\LumineAdminBundle\Field\AbstractField::wrapWithBadge()}) and
     * the infolist badge entry so both render identically. Returned as literal class
     * strings so the host app's Tailwind build picks them up when scanning the bundle.
     */
    public static function badgeClasses(mixed $color): string
    {
        return match (self::normalize($color)) {
            'green'  => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
            'red'    => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
            'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
            'blue'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
            'indigo' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300',
            'purple' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
            'pink'   => 'bg-pink-100 text-pink-800 dark:bg-pink-900/30 dark:text-pink-300',
            default  => 'bg-ink-100 text-ink-800 dark:bg-ink-700 dark:text-ink-300',
        };
    }
}
