<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @internal
 *
 * Each caller passes its own fallback: the case value for field values and backed-enum
 * group headers, the case name for pure-enum group headers and for filter options (DEC-032).
 */
final class EnumCaseLabel
{
    public static function resolve(\UnitEnum $case, ?TranslatorInterface $translator, string $fallback): string
    {
        return match (true) {
            $translator !== null && $case instanceof TranslatableInterface => $case->trans($translator),
            method_exists($case, 'label') => (string) $case->label(),
            default => $fallback,
        };
    }
}
