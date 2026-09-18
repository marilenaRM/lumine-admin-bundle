<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class EnumField extends AbstractField implements GroupableFieldInterface
{
    use GroupableFieldTrait;

    /** @var class-string<\BackedEnum> */
    private string $enumClass;

    private ?TranslatorInterface $translator = null;

    /** @param class-string<\BackedEnum> $enumClass */
    public static function forEnum(string $name, string $enumClass): static
    {
        $field = new static($name);
        $field->enumClass = $enumClass;

        return $field;
    }

    public function withTranslator(TranslatorInterface $translator): static
    {
        $this->translator = $translator;

        return $this;
    }

    public function getFormType(): string
    {
        return EnumType::class;
    }

    public function getFormOptions(): array
    {
        if (!isset($this->enumClass)) {
            throw new \LogicException(sprintf('Call %s::forEnum() instead of new() to build an EnumField.', self::class));
        }

        return array_merge(parent::getFormOptions(), ['class' => $this->enumClass]);
    }

    public function renderValue(mixed $value): string
    {
        if ($value === null) {
            return '<span class="text-ink-400">—</span>';
        }

        $label = $value instanceof \BackedEnum ? $this->resolveLabel($value) : (string) $value;

        $escaped = htmlspecialchars($label, ENT_QUOTES);

        return $this->isBadge() ? $this->wrapWithBadge($escaped, $value) : $escaped;
    }

    public function getGroupLabelFor(mixed $value): string
    {
        return $value instanceof \BackedEnum ? $this->resolveLabel($value) : parent::getGroupLabelFor($value);
    }

    private function resolveLabel(\BackedEnum $value): string
    {
        return match (true) {
            $this->translator !== null && $value instanceof TranslatableInterface => $value->trans($this->translator),
            method_exists($value, 'label') => (string) $value->label(),
            default => (string) $value->value,
        };
    }
}
