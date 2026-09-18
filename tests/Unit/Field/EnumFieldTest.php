<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use LumineAdmin\Field\EnumField;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum EnumFieldTestStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}

enum EnumFieldTestStatusWithLabel: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::Inactive => 'Inactif',
        };
    }
}

enum EnumFieldTestTranslatableStatus: string implements TranslatableInterface
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::Inactive => 'Inactif',
        };
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

final class EnumFieldTest extends TestCase
{
    use BadgeHtmlTrait;

    public function testGetFormType(): void
    {
        self::assertSame(
            EnumType::class,
            EnumField::forEnum('status', EnumFieldTestStatus::class)->getFormType(),
        );
    }

    public function testGetFormOptions(): void
    {
        $options = EnumField::forEnum('status', EnumFieldTestStatus::class)
            ->setLabel('Statut')
            ->getFormOptions();

        self::assertSame(EnumFieldTestStatus::class, $options['class']);
        self::assertSame('Statut', $options['label']);
        self::assertFalse($options['required']);
    }

    public function testGetFormOptionsThrowsWithoutForEnum(): void
    {
        $this->expectException(\LogicException::class);

        EnumField::make('status')->getFormOptions();
    }

    public function testRenderValueNull(): void
    {
        self::assertSame(
            '<span class="text-ink-400">—</span>',
            EnumField::forEnum('status', EnumFieldTestStatus::class)->renderValue(null),
        );
    }

    #[DataProvider('renderValueProvider')]
    public function testRenderValue(mixed $value, string $expected): void
    {
        self::assertSame(
            $expected,
            EnumField::forEnum('status', EnumFieldTestStatus::class)->renderValue($value),
        );
    }

    public static function renderValueProvider(): array
    {
        return [
            'active case uses value' => [EnumFieldTestStatus::Active, 'active'],
            'inactive case uses value' => [EnumFieldTestStatus::Inactive, 'inactive'],
            'string passthrough' => ['active', 'active'],
        ];
    }

    public function testRenderValueUsesLabelMethodWhenDefined(): void
    {
        self::assertSame(
            'Actif',
            EnumField::forEnum('status', EnumFieldTestStatusWithLabel::class)
                ->renderValue(EnumFieldTestStatusWithLabel::Active),
        );
    }

    public function testRenderValueEscapesXssFromStringValue(): void
    {
        self::assertSame(
            '&lt;b&gt;x&lt;/b&gt;',
            EnumField::forEnum('status', EnumFieldTestStatus::class)->renderValue('<b>x</b>'),
        );
    }

    public function testBadgeWrapsEnumValueInSpan(): void
    {
        $html = EnumField::forEnum('status', EnumFieldTestStatus::class)
            ->badge()
            ->renderValue(EnumFieldTestStatus::Active);
        self::assertStringContainsString('rounded-full', $html);
        self::assertStringContainsString('active', $html);
    }

    public function testBadgeUsesColorMap(): void
    {
        $html = EnumField::forEnum('status', EnumFieldTestStatus::class)
            ->badge()
            ->colors([EnumFieldTestStatus::Active->value => 'green'])
            ->renderValue(EnumFieldTestStatus::Active);
        self::assertSame(self::badgeHtml('green', 'active'), $html);
    }

    public function testBadgeUsesLabelMethodWhenDefined(): void
    {
        $html = EnumField::forEnum('status', EnumFieldTestStatusWithLabel::class)
            ->badge()
            ->renderValue(EnumFieldTestStatusWithLabel::Active);
        self::assertStringContainsString('Actif', $html);
        self::assertStringContainsString('rounded-full', $html);
    }

    public function testBadgeNullReturnsDash(): void
    {
        $html = EnumField::forEnum('status', EnumFieldTestStatus::class)
            ->badge()
            ->renderValue(null);
        self::assertSame('<span class="text-ink-400">—</span>', $html);
    }

    #[DataProvider('renderValuePrecedenceProvider')]
    public function testRenderValueLabelPrecedence(\BackedEnum $case, bool $withTranslator, string $expected): void
    {
        self::assertSame($expected, $this->enumField($case, $withTranslator)->renderValue($case));
    }

    public static function renderValuePrecedenceProvider(): array
    {
        return [
            'translatable case with a translator is translated and escaped once' => [EnumFieldTestTranslatableStatus::Active, true, 'Active &amp; &lt;ready&gt;'],
            'translatable case without a translator keeps label()' => [EnumFieldTestTranslatableStatus::Active, false, 'Actif'],
            'label()-only case with a translator keeps label()' => [EnumFieldTestStatusWithLabel::Active, true, 'Actif'],
            'plain case with a translator keeps its value' => [EnumFieldTestStatus::Active, true, 'active'],
        ];
    }

    #[DataProvider('groupLabelPrecedenceProvider')]
    public function testGroupLabelPrecedence(\BackedEnum $case, bool $withTranslator, string $expected): void
    {
        self::assertSame($expected, $this->enumField($case, $withTranslator)->getGroupLabelFor($case));
    }

    public static function groupLabelPrecedenceProvider(): array
    {
        return [
            'translatable case with a translator is translated, unescaped' => [EnumFieldTestTranslatableStatus::Active, true, 'Active & <ready>'],
            'translatable case without a translator keeps label()' => [EnumFieldTestTranslatableStatus::Active, false, 'Actif'],
            'label()-only case with a translator keeps label()' => [EnumFieldTestStatusWithLabel::Active, true, 'Actif'],
            'plain case with a translator keeps its value' => [EnumFieldTestStatus::Active, true, 'active'],
        ];
    }

    public function testBadgeWrapsTheTranslatedCase(): void
    {
        $html = EnumField::forEnum('status', EnumFieldTestTranslatableStatus::class)
            ->badge()
            ->colors([EnumFieldTestTranslatableStatus::Active->value => 'green'])
            ->withTranslator($this->translator())
            ->renderValue(EnumFieldTestTranslatableStatus::Active);

        self::assertSame(self::badgeHtml('green', 'Active &amp; &lt;ready&gt;'), $html);
    }

    public function testGroupLabelOfNullStaysEmptyWithATranslator(): void
    {
        $field = EnumField::forEnum('status', EnumFieldTestTranslatableStatus::class)->withTranslator($this->translator());

        self::assertSame('', $field->getGroupLabelFor(null));
    }

    private function enumField(\BackedEnum $case, bool $withTranslator): EnumField
    {
        $field = EnumField::forEnum('status', $case::class);

        return $withTranslator ? $field->withTranslator($this->translator()) : $field;
    }

    private function translator(): TranslatorInterface
    {
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(
            static fn (string $id): string => $id === 'status.active' ? 'Active & <ready>' : $id,
        );

        return $translator;
    }
}
