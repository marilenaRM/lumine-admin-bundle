<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infolist;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Infolist\AbstractEntry;
use LumineAdmin\Infolist\BadgeEntry;
use LumineAdmin\Infolist\IconEntry;
use LumineAdmin\Infolist\ImageEntry;
use LumineAdmin\Infolist\Infolist;
use LumineAdmin\Infolist\InfolistRenderer;
use LumineAdmin\Infolist\KeyValueEntry;
use LumineAdmin\Infolist\MediaEntry;
use LumineAdmin\Infolist\RepeatableEntry;
use LumineAdmin\Infolist\RichTextEntry;
use LumineAdmin\Infolist\Section;
use LumineAdmin\Infolist\TableEntry;
use LumineAdmin\Infolist\TextEntry;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum RendererTestTranslatableStatus: string implements TranslatableInterface
{
    case Draft = 'draft';
    case Published = 'published';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

enum RendererTestTranslatablePure implements TranslatableInterface
{
    case Active;

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('flag.' . $this->name, [], null, $locale);
    }
}

enum RendererTestLabelOnlyStatus: string
{
    case Draft = 'draft';

    public function label(): string
    {
        return 'Brouillon';
    }
}

enum RendererTestTranslatableWithLabelStatus: string implements TranslatableInterface
{
    case Draft = 'draft';

    public function label(): string
    {
        return 'Brouillon';
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

enum RendererTestStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}

enum RendererTestFlag
{
    case Enabled;
    case Disabled;
}

/** A non-enum value implementing TranslatableInterface, e.g. a Stringable VO (AC4/BKL-339 review). */
final class RendererTestTranslatableValue implements TranslatableInterface, \Stringable
{
    public function __construct(private readonly string $raw)
    {
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('vo.' . $this->raw, [], null, $locale);
    }

    public function __toString(): string
    {
        return $this->raw;
    }
}

/**
 * A custom entry that mutates 'state' after calling the stable parent::buildRenderedData()
 * (docs/public-api.md:99) — the renderer must not overwrite that mutation (BKL-339 review).
 */
final class RendererTestUppercaseEntry extends AbstractEntry
{
    public function buildRenderedData(object $record, PropertyAccessorInterface $accessor): array
    {
        $data = parent::buildRenderedData($record, $accessor);
        $data['state'] = strtoupper((string) $data['state']);

        return $data;
    }
}

final class InfolistRendererTest extends TestCase
{
    private InfolistRenderer $renderer;
    private PropertyAccessorInterface $accessor;

    protected function setUp(): void
    {
        $this->accessor = PropertyAccess::createPropertyAccessor();
        $this->renderer = new InfolistRenderer($this->accessor);
    }

    private function record(array $data): object
    {
        return (object) $data;
    }

    // --- normalizeState ---

    public function testNormalizeStateReturnsBackedEnumValue(): void
    {
        self::assertSame('active', InfolistRenderer::normalizeState(RendererTestStatus::Active));
    }

    public function testNormalizeStateReturnsUnitEnumName(): void
    {
        self::assertSame('Enabled', InfolistRenderer::normalizeState(RendererTestFlag::Enabled));
    }

    public function testNormalizeStateDateTimeIsFormatted(): void
    {
        $date = new \DateTimeImmutable('2024-03-15 10:30:00');
        self::assertSame('2024-03-15 10:30', InfolistRenderer::normalizeState($date));
    }

    public function testNormalizeStateStringableIsCast(): void
    {
        $obj = new class implements \Stringable {
            public function __toString(): string { return 'hello'; }
        };
        self::assertSame('hello', InfolistRenderer::normalizeState($obj));
    }

    public function testNormalizeStateBoolTrueReturnsString(): void
    {
        self::assertSame('true', InfolistRenderer::normalizeState(true));
    }

    public function testNormalizeStateBoolFalseReturnsString(): void
    {
        self::assertSame('false', InfolistRenderer::normalizeState(false));
    }

    public function testNormalizeStateNullReturnsNull(): void
    {
        self::assertNull(InfolistRenderer::normalizeState(null));
    }

    public function testNormalizeStateIntPassthrough(): void
    {
        self::assertSame(42, InfolistRenderer::normalizeState(42));
    }

    public function testNormalizeStateStringPassthrough(): void
    {
        self::assertSame('foo', InfolistRenderer::normalizeState('foo'));
    }

    // --- BadgeEntry ---

    public function testBuildEntryBadge(): void
    {
        $entry = BadgeEntry::make('status')->colors(['active' => 'green', 'inactive' => 'red']);
        $record = $this->record(['status' => 'active']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('badge', $data['type']);
        self::assertSame('active', $data['state']);
        self::assertSame('green', $data['color']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryBadgeEmpty(): void
    {
        $entry = BadgeEntry::make('status');
        $record = $this->record(['status' => null]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('badge', $data['type']);
        self::assertTrue($data['empty']);
    }

    // --- IconEntry ---

    public function testBuildEntryIcon(): void
    {
        $entry = IconEntry::make('featured')->icons(['yes' => 'star', 'no' => 'x-mark']);
        $record = $this->record(['featured' => 'yes']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('icon', $data['type']);
        self::assertSame('star', $data['icon']);
        self::assertSame('yes', $data['state']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryIconWithColor(): void
    {
        $entry = IconEntry::make('type')->icon('check')->color('green');
        $record = $this->record(['type' => 'ok']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('icon', $data['type']);
        self::assertSame('check', $data['icon']);
        self::assertSame('green', $data['color']);
    }

    // --- ImageEntry ---

    public function testBuildEntryImage(): void
    {
        $entry = ImageEntry::make('cover')
            ->urlUsing(fn (?string $s): ?string => null === $s ? null : '/uploads/' . $s)
            ->alt('Cover image')
            ->width(160)
            ->height(96);
        $record = $this->record(['cover' => 'photo.jpg']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('image', $data['type']);
        self::assertSame('/uploads/photo.jpg', $data['url']);
        self::assertSame('Cover image', $data['alt']);
        self::assertSame(160, $data['width']);
        self::assertSame(96, $data['height']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryImageNullUrlMarksEmpty(): void
    {
        $entry = ImageEntry::make('cover')->urlUsing(fn (?string $s): ?string => null);
        $record = $this->record(['cover' => null]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('image', $data['type']);
        self::assertNull($data['url']);
        self::assertTrue($data['empty']);
    }

    // --- MediaEntry ---

    public function testBuildEntryMedia(): void
    {
        $entry = MediaEntry::make('file')
            ->type('download')
            ->urlUsing(fn (?string $s): ?string => null === $s ? null : '/files/' . $s);
        $record = $this->record(['file' => 'doc.pdf']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('media', $data['type']);
        self::assertSame('/files/doc.pdf', $data['url']);
        self::assertSame('download', $data['mediaType']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryMediaNullUrlMarksEmpty(): void
    {
        $entry = MediaEntry::make('file')->urlUsing(fn (?string $s): ?string => null);
        $record = $this->record(['file' => null]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('media', $data['type']);
        self::assertNull($data['url']);
        self::assertTrue($data['empty']);
    }

    // --- RichTextEntry ---

    public function testBuildEntryRichText(): void
    {
        $entry = RichTextEntry::make('content');
        $record = $this->record(['content' => '<p>Hello <strong>world</strong><script>alert(1)</script></p>']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('rich_text', $data['type']);
        self::assertStringContainsString('<strong>world</strong>', (string) $data['state']);
        self::assertStringNotContainsString('<script>', (string) $data['state']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryRichTextEmpty(): void
    {
        $entry = RichTextEntry::make('content');
        $record = $this->record(['content' => null]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('rich_text', $data['type']);
        self::assertTrue($data['empty']);
    }

    // --- KeyValueEntry ---

    public function testBuildEntryKeyValue(): void
    {
        $entry = KeyValueEntry::make('meta');
        $record = $this->record(['meta' => ['lang' => 'fr', 'charset' => 'utf-8']]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('key_value', $data['type']);
        self::assertSame(['lang' => 'fr', 'charset' => 'utf-8'], $data['pairs']);
        self::assertFalse($data['empty']);
    }

    public function testBuildEntryKeyValueNullIsEmpty(): void
    {
        $entry = KeyValueEntry::make('meta');
        $record = $this->record(['meta' => null]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('key_value', $data['type']);
        self::assertSame([], $data['pairs']);
        self::assertTrue($data['empty']);
    }

    // --- RepeatableEntry ---

    public function testBuildEntryRepeatable(): void
    {
        $entry = RepeatableEntry::make('items')
            ->schema([TextEntry::make('value')]);
        $record = $this->record(['items' => [['value' => 'first'], ['value' => 'second']]]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('repeatable', $data['type']);
        self::assertCount(2, $data['rows']);
        self::assertSame('first', $data['rows'][0][0]['state']);
        self::assertSame('second', $data['rows'][1][0]['state']);
        self::assertFalse($data['empty']);
        self::assertArrayNotHasKey('_raw_items', $data);
        self::assertArrayNotHasKey('_schema', $data);
    }

    public function testBuildEntryRepeatableEmptyArray(): void
    {
        $entry = RepeatableEntry::make('items')->schema([TextEntry::make('value')]);
        $record = $this->record(['items' => []]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('repeatable', $data['type']);
        self::assertSame([], $data['rows']);
        self::assertTrue($data['empty']);
    }

    // --- TableEntry ---

    public function testBuildEntryTable(): void
    {
        $entry = TableEntry::make('comments')
            ->columns([
                TextEntry::make('author'),
                TextEntry::make('content'),
            ]);
        $record = $this->record(['comments' => [
            (object) ['author' => 'Alice', 'content' => 'Great!'],
            (object) ['author' => 'Bob', 'content' => 'Nice!'],
        ]]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('table', $data['type']);
        self::assertCount(2, $data['rows']);
        self::assertSame('Alice', $data['rows'][0][0]['state']);
        self::assertSame('Great!', $data['rows'][0][1]['state']);
        self::assertSame('Bob', $data['rows'][1][0]['state']);
        self::assertFalse($data['empty']);
        self::assertArrayNotHasKey('_raw_rows', $data);
        self::assertArrayNotHasKey('_columns', $data);
    }

    public function testBuildEntryTableEmptyIsEmpty(): void
    {
        $entry = TableEntry::make('rows')->columns([TextEntry::make('val')]);
        $record = $this->record(['rows' => []]);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('table', $data['type']);
        self::assertSame([], $data['rows']);
        self::assertTrue($data['empty']);
    }

    // --- TextEntry (default text type) ---

    public function testBuildEntryTextDefault(): void
    {
        $entry = TextEntry::make('title');
        $record = $this->record(['title' => 'Hello World']);
        $data = $this->renderer->buildEntry($entry, $record);

        self::assertSame('text', $data['type']);
        self::assertSame('Hello World', $data['state']);
        self::assertFalse($data['empty']);
        self::assertSame($entry, $data['entry']);
    }

    // --- buildSections ---

    public function testBuildSectionsWithSection(): void
    {
        $entry = TextEntry::make('name');
        $section = Section::make('Details', [$entry]);
        $infolist = Infolist::make([$section]);
        $record = $this->record(['name' => 'Symfony']);

        $sections = $this->renderer->buildSections($infolist, $record);

        self::assertCount(1, $sections);
        self::assertSame('section', $sections[0]['type']);
        self::assertSame($section, $sections[0]['section']);
        self::assertCount(1, $sections[0]['entries']);
        self::assertSame('Symfony', $sections[0]['entries'][0]['state']);
    }

    public function testBuildSectionsWithTopLevelEntry(): void
    {
        $entry = TextEntry::make('name');
        $infolist = Infolist::make([$entry]);
        $record = $this->record(['name' => 'Lumine']);

        $sections = $this->renderer->buildSections($infolist, $record);

        self::assertCount(1, $sections);
        self::assertSame('entry', $sections[0]['type']);
        self::assertSame('Lumine', $sections[0]['entry']['state']);
    }

    // --- buildRows ---

    public function testBuildRowsWithScalarValues(): void
    {
        $entry = TextEntry::make('value');
        $rows = $this->renderer->buildRows(['foo', 'bar'], [$entry]);

        self::assertCount(2, $rows);
        self::assertSame('foo', $rows[0][0]['state']);
        self::assertSame('bar', $rows[1][0]['state']);
    }

    public function testBuildRowsWithArrayValues(): void
    {
        $entry = TextEntry::make('name');
        $rows = $this->renderer->buildRows([['name' => 'Alice'], ['name' => 'Bob']], [$entry]);

        self::assertCount(2, $rows);
        self::assertSame('Alice', $rows[0][0]['state']);
        self::assertSame('Bob', $rows[1][0]['state']);
    }

    // --- Translatable enum states (BKL-339) ---

    private function translator(): TranslatorInterface
    {
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => 'translated:' . $id);

        return $translator;
    }

    public function testTextEntryTranslatesABackedTranslatableEnum(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('translated:status.draft', $data['state']);
    }

    public function testTextEntryTranslatesAPureTranslatableEnum(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('flag');
        $record = $this->record(['flag' => RendererTestTranslatablePure::Active]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('translated:flag.Active', $data['state']);
    }

    public function testBadgeEntryTranslatesStateAndKeepsColorOnTheRawValue(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = BadgeEntry::make('status')->colors(['draft' => 'green']);
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('translated:status.draft', $data['state']);
        self::assertSame('green', $data['color']);
    }

    public function testBadgeEntryColorCallbackReceivesTheEnumCaseInstance(): void
    {
        $received = null;
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = BadgeEntry::make('status')->color(function (mixed $state) use (&$received): string {
            $received = $state;

            return 'blue';
        });
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $renderer->buildEntry($entry, $record);

        self::assertSame(RendererTestTranslatableStatus::Draft, $received);
    }

    public function testIconEntryTranslatesStateAndKeepsIconOnTheRawValue(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = IconEntry::make('status')->icons(['draft' => 'star']);
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('star', $data['icon']);
        self::assertSame('translated:status.draft', $data['state']);
    }

    public function testLabelOnlyEnumShowsLabel(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestLabelOnlyStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('Brouillon', $data['state']);
    }

    public function testPlainBackedEnumKeepsItsValue(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestStatus::Active]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('active', $data['state']);
    }

    public function testPlainPureEnumKeepsItsName(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('flag');
        $record = $this->record(['flag' => RendererTestFlag::Enabled]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('Enabled', $data['state']);
    }

    public function testPlainStringStateEqualToACatalogueIdIsNotTranslated(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => 'draft']);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('draft', $data['state']);
    }

    public function testWithoutATranslatorATranslatableEnumWithLabelShowsLabel(): void
    {
        $renderer = new InfolistRenderer($this->accessor);
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableWithLabelStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('Brouillon', $data['state']);
    }

    public function testWithoutATranslatorATranslatableEnumWithoutLabelShowsItsValue(): void
    {
        $renderer = new InfolistRenderer($this->accessor);
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('draft', $data['state']);
    }

    public function testTableEntryColumnTranslatesATranslatableEnumInEachRow(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TableEntry::make('rows')->columns([BadgeEntry::make('status')]);
        $record = $this->record(['rows' => [
            (object) ['status' => RendererTestTranslatableStatus::Draft],
            (object) ['status' => RendererTestTranslatableStatus::Published],
        ]]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('translated:status.draft', $data['rows'][0][0]['state']);
        self::assertSame('translated:status.published', $data['rows'][1][0]['state']);
    }

    public function testBadgeEntryColorClosureReceivesTheBoolStateWhileTheDisplayIsTranslated(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $received = null;
        $entry = BadgeEntry::make('featured')
            ->color(function (mixed $state) use (&$received): string {
                $received = $state;

                return 'yellow';
            })
            ->displayStateUsing(static fn (bool $featured): TranslatableMessage => new TranslatableMessage($featured ? 'featured' : 'standard'));
        $record = $this->record(['featured' => true]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertTrue($received);
        self::assertSame('yellow', $data['color']);
        self::assertSame('translated:featured', $data['state']);
    }

    public function testIconEntryIconClosureReceivesTheBoolStateWhileTheDisplayIsTranslated(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $received = null;
        $entry = IconEntry::make('featured')
            ->icon(function (mixed $state) use (&$received): string {
                $received = $state;

                return 'star';
            })
            ->displayStateUsing(static fn (bool $featured): TranslatableMessage => new TranslatableMessage($featured ? 'featured' : 'standard'));
        $record = $this->record(['featured' => true]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertTrue($received);
        self::assertSame('star', $data['icon']);
        self::assertSame('translated:featured', $data['state']);
    }

    public function testBuiltEntryNeverExposesTheDisplayStateKey(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertArrayNotHasKey('_display_state', $data);
    }

    public function testBuiltEntryNeverExposesTheDisplayFromCallbackKey(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableStatus::Draft]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertArrayNotHasKey('_display_from_callback', $data);
    }

    // --- Review findings (BKL-339) ---

    public function testACustomSubclassMutatingStateAfterParentCallIsNotOverwritten(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = RendererTestUppercaseEntry::make('status');
        $record = $this->record(['status' => RendererTestTranslatableStatus::Published]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('PUBLISHED', $data['state']);
    }

    public function testATranslatableInterfaceRawStateWithoutACallbackIsNotTranslated(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('value')
            ->stateUsing(static fn (): RendererTestTranslatableValue => new RendererTestTranslatableValue('raw-value'));
        $record = $this->record([]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('raw-value', $data['state']);
    }

    public function testATranslatableInterfaceValueReturnedByDisplayStateUsingIsTranslated(): void
    {
        $renderer = new InfolistRenderer($this->accessor, $this->translator());
        $entry = TextEntry::make('value')
            ->stateUsing(static fn (): string => 'raw-value')
            ->displayStateUsing(static fn (string $state): RendererTestTranslatableValue => new RendererTestTranslatableValue($state));
        $record = $this->record([]);

        $data = $renderer->buildEntry($entry, $record);

        self::assertSame('translated:vo.raw-value', $data['state']);
    }
}
