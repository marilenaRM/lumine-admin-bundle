<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use LumineAdmin\Field\EnumCaseLabel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum EnumCaseLabelTestTranslatable: string implements TranslatableInterface
{
    case Active = 'active';

    public function label(): string
    {
        return 'Actif';
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

enum EnumCaseLabelTestTranslatableWithoutLabel: string implements TranslatableInterface
{
    case Active = 'active';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

enum EnumCaseLabelTestLabelled: string
{
    case Active = 'active';

    public function label(): string
    {
        return 'Actif';
    }
}

enum EnumCaseLabelTestPlain: string
{
    case Active = 'active';
}

enum EnumCaseLabelTestPureWithLabel
{
    case Draft;

    public function label(): string
    {
        return 'Brouillon';
    }
}

final class EnumCaseLabelTest extends TestCase
{
    #[DataProvider('labelPrecedenceProvider')]
    public function testLabelPrecedence(\UnitEnum $case, bool $withTranslator, string $expected): void
    {
        $translator = $withTranslator ? $this->translator() : null;

        self::assertSame($expected, EnumCaseLabel::resolve($case, $translator, fallback: 'fallback'));
    }

    public static function labelPrecedenceProvider(): array
    {
        return [
            'translatable case with a translator is translated' => [EnumCaseLabelTestTranslatable::Active, true, 'translated:status.active'],
            'translatable case without a translator keeps label()' => [EnumCaseLabelTestTranslatable::Active, false, 'Actif'],
            'translatable case without label() nor translator gets the fallback' => [EnumCaseLabelTestTranslatableWithoutLabel::Active, false, 'fallback'],
            'label()-only case with a translator keeps label()' => [EnumCaseLabelTestLabelled::Active, true, 'Actif'],
            'plain backed case gets the fallback, neither its value nor its name' => [EnumCaseLabelTestPlain::Active, true, 'fallback'],
            'pure case with label() keeps label()' => [EnumCaseLabelTestPureWithLabel::Draft, true, 'Brouillon'],
        ];
    }

    private function translator(): TranslatorInterface
    {
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => 'translated:' . $id);

        return $translator;
    }
}
