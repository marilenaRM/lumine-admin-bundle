<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Table;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Table\TableGroup;

final class TableGroupTest extends TestCase
{
    public function testMakeStoresField(): void
    {
        self::assertSame('createdAt', TableGroup::make('createdAt')->getField());
    }

    public function testDefaultLabelHumanizesFieldName(): void
    {
        $label = TableGroup::make('createdAt')->getLabel();
        self::assertNotEmpty($label);
        self::assertNotSame('', $label);
    }

    public function testWithLabelOverridesDefaultLabel(): void
    {
        $group = TableGroup::make('createdAt');
        $returned = $group->withLabel('Custom');
        self::assertSame('Custom', $returned->getLabel());
    }

    public function testWithLabelReturnsNewInstance(): void
    {
        $group = TableGroup::make('createdAt');
        $returned = $group->withLabel('Custom');
        self::assertNotSame($group, $returned);
        self::assertInstanceOf(TableGroup::class, $returned);
    }

    public function testWithLabelDoesNotMutateOriginal(): void
    {
        $group = TableGroup::make('createdAt');
        $originalLabel = $group->getLabel();
        $group->withLabel('Custom');
        self::assertSame($originalLabel, $group->getLabel());
    }

    public function testWithLabelIsFluent(): void
    {
        $group = TableGroup::make('status')->withLabel('Order Status');
        self::assertInstanceOf(TableGroup::class, $group);
        self::assertSame('Order Status', $group->getLabel());
    }

    public function testHasLabelOverrideIsFalseForBareEntry(): void
    {
        self::assertFalse(TableGroup::make('createdAt')->hasLabelOverride());
    }

    public function testHasLabelOverrideIsTrueAfterWithLabel(): void
    {
        $group = TableGroup::make('createdAt');
        $withLabel = $group->withLabel('Custom');

        self::assertTrue($withLabel->hasLabelOverride());
        self::assertFalse($group->hasLabelOverride());
    }

    public function testGetLabelStillHumanizesFieldNameWhenNoOverride(): void
    {
        self::assertSame('Created At', TableGroup::make('createdAt')->getLabel());
    }
}
