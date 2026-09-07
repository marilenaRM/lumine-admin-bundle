<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Field\Tab;
use LumineAdmin\Field\TextField;

final class TabTest extends TestCase
{
    public function testMakeStoresLabel(): void
    {
        $tab = Tab::make('Général');

        self::assertSame('Général', $tab->getLabel());
    }

    public function testDefaultFieldsIsEmpty(): void
    {
        $tab = Tab::make('X');

        self::assertSame([], $tab->getFields());
    }

    public function testFieldsAreStoredAndReturned(): void
    {
        $a = TextField::make('a');
        $b = TextField::make('b');
        $tab = Tab::make('X', [$a, $b]);

        self::assertSame([$a, $b], $tab->getFields());
    }

    public function testDefaultsAreCorrect(): void
    {
        $tab = Tab::make('X');

        self::assertNull($tab->getDescription());
        self::assertSame(1, $tab->getColumns());
    }

    public function testDescriptionIsStoredAndReturned(): void
    {
        $tab = Tab::make('X')->withDescription('desc');

        self::assertSame('desc', $tab->getDescription());
    }

    public function testColumnsIsStoredAndClamped(): void
    {
        self::assertSame(2, Tab::make('X')->withColumns(2)->getColumns());
        self::assertSame(1, Tab::make('X')->withColumns(0)->getColumns());
        self::assertSame(1, Tab::make('X')->withColumns(-1)->getColumns());
    }

    public function testChainableFluentApi(): void
    {
        $tab = Tab::make('X')
            ->withDescription('desc')
            ->withColumns(3);

        self::assertSame('desc', $tab->getDescription());
        self::assertSame(3, $tab->getColumns());
    }
}
