<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Unit\Field;

use Sensiolabs\LumineAdminBundle\Infolist\ColorPalette;

/**
 * Builds the exact badge markup {@see \Sensiolabs\LumineAdminBundle\Field\AbstractField::wrapWithBadge()}
 * emits, so field tests assert against one place. The color classes come from
 * {@see ColorPalette::badgeClasses()} (verified independently in ColorPaletteTest).
 */
trait BadgeHtmlTrait
{
    private static function badgeHtml(string $color, string $inner): string
    {
        return sprintf(
            '<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold %s">%s</span>',
            ColorPalette::badgeClasses($color),
            $inner,
        );
    }
}
