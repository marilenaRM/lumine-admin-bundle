<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infolist;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Infolist\TextEntry;
use Symfony\Component\PropertyAccess\PropertyAccess;

final class AbstractEntryTest extends TestCase
{
    public function testItResolvesAndFormatsAProperty(): void
    {
        $record = new class {
            public function getFirstName(): string
            {
                return 'Ada';
            }
        };

        $entry = TextEntry::make('firstName')
            ->label('Name')
            ->placeholder('Missing')
            ->columnSpan(2)
            ->formatStateUsing(static fn (string $state): string => strtoupper($state));

        self::assertSame('ADA', $entry->resolveState($record, PropertyAccess::createPropertyAccessor()));
        self::assertSame('Name', $entry->getLabel());
        self::assertSame('Missing', $entry->getPlaceholder());
        self::assertSame(2, $entry->getColumnSpan());
    }

    public function testItSupportsComputedState(): void
    {
        $record = new \stdClass();
        $entry = TextEntry::make('computed')->stateUsing(static fn (object $current): string => $current::class);

        self::assertSame(\stdClass::class, $entry->resolveState($record, PropertyAccess::createPropertyAccessor()));
    }

    public function testItFailsClearlyForAnUnknownProperty(): void
    {
        $entry = TextEntry::make('missing');

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Unable to read infolist entry "missing"');
        $entry->resolveState(new \stdClass(), PropertyAccess::createPropertyAccessor());
    }

    public function testItGeneratesAReadableDefaultLabel(): void
    {
        self::assertSame('Created At', TextEntry::make('createdAt')->getLabel());
    }

    public function testItRejectsAnInvalidColumnSpan(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        TextEntry::make('name')->columnSpan(0);
    }

    public function testDisplayStateUsingReceivesTheFormattedStateAndTheRecord(): void
    {
        $record = new class {
            public function getStatus(): string
            {
                return 'draft';
            }
        };
        $received = [];

        $entry = TextEntry::make('status')
            ->formatStateUsing(static fn (string $state): string => strtoupper($state))
            ->displayStateUsing(function (string $state, object $record) use (&$received): string {
                $received = [$state, $record];

                return 'display:' . $state;
            });

        $data = $entry->buildRenderedData($record, PropertyAccess::createPropertyAccessor());

        self::assertSame(['DRAFT', $record], $received);
        self::assertSame('display:DRAFT', $data['state']);
    }

    public function testDisplayStateUsingDoesNotAffectResolveState(): void
    {
        $record = new \stdClass();
        $entry = TextEntry::make('computed')
            ->stateUsing(static fn (object $current): string => 'raw')
            ->displayStateUsing(static fn (string $state): string => 'display:' . $state);

        self::assertSame('raw', $entry->resolveState($record, PropertyAccess::createPropertyAccessor()));
    }

    public function testDisplayStateUsingDoesNotAffectEmptiness(): void
    {
        $record = new \stdClass();
        $entry = TextEntry::make('computed')
            ->stateUsing(static fn (object $current): ?string => null)
            ->displayStateUsing(static fn (?string $state): string => 'placeholder text');

        $data = $entry->buildRenderedData($record, PropertyAccess::createPropertyAccessor());

        self::assertTrue($data['empty']);
        self::assertSame('placeholder text', $data['state']);
    }
}
