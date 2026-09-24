<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Field\DateField;
use LumineAdmin\Field\EnumField;
use LumineAdmin\Field\TextField;

enum TestStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}

enum GroupableFieldTraitTestLabelledStatus: string
{
    case Active = 'active';

    public function label(): string
    {
        return 'Actif';
    }
}

enum GroupableFieldTraitTestPureStatus
{
    case Draft;

    public function label(): string
    {
        return 'Brouillon';
    }
}

enum GroupableFieldTraitTestPlainPureStatus
{
    case Draft;
}

final class GroupableFieldTraitTest extends TestCase
{
    public function testDefaultIsNotGroupable(): void
    {
        self::assertFalse(DateField::make('createdAt')->isGroupable());
    }

    public function testGroupableFlipsToTrue(): void
    {
        self::assertTrue(DateField::make('createdAt')->groupable()->isGroupable());
    }

    public function testGroupableReturnsSameInstance(): void
    {
        $field = DateField::make('createdAt');
        self::assertSame($field, $field->groupable());
    }

    public function testGroupableFalseRestoresDefault(): void
    {
        $field = DateField::make('createdAt')->groupable()->groupable(false);
        self::assertFalse($field->isGroupable());
    }

    public function testGetGroupSortValueForDateTimeImmutable(): void
    {
        $field = DateField::make('createdAt');
        self::assertSame('2024-06-15', $field->getGroupSortValue(new \DateTimeImmutable('2024-06-15')));
    }

    public function testGetGroupSortValueForBackedEnum(): void
    {
        $field = EnumField::forEnum('status', TestStatus::class);
        self::assertSame('active', $field->getGroupSortValue(TestStatus::Active));
    }

    public function testGetGroupSortValueForNull(): void
    {
        $field = TextField::make('name');
        self::assertSame('', $field->getGroupSortValue(null));
    }

    public function testGetGroupSortValueForPlainString(): void
    {
        $field = TextField::make('name');
        self::assertSame('hello', $field->getGroupSortValue('hello'));
    }

    public function testGetGroupLabelForDateTimeImmutable(): void
    {
        $field = DateField::make('createdAt');
        self::assertSame('15/06/2024', $field->getGroupLabelFor(new \DateTimeImmutable('2024-06-15')));
    }

    public function testGetGroupLabelForNull(): void
    {
        $field = TextField::make('name');
        self::assertSame('', $field->getGroupLabelFor(null));
    }

    public function testGroupLabelOfABackedEnumOnANonEnumFieldFallsBackToItsValue(): void
    {
        self::assertSame('active', TextField::make('status')->getGroupLabelFor(TestStatus::Active));
    }

    public function testGroupLabelOfABackedEnumOnANonEnumFieldUsesItsLabel(): void
    {
        self::assertSame('Actif', TextField::make('status')->getGroupLabelFor(GroupableFieldTraitTestLabelledStatus::Active));
    }

    public function testGroupLabelOfAPureEnumUsesItsLabel(): void
    {
        self::assertSame('Brouillon', TextField::make('status')->getGroupLabelFor(GroupableFieldTraitTestPureStatus::Draft));
    }

    public function testGroupLabelOfAPureEnumWithoutLabelKeepsItsName(): void
    {
        self::assertSame('Draft', TextField::make('status')->getGroupLabelFor(GroupableFieldTraitTestPlainPureStatus::Draft));
    }

    public function testGroupSortValueOfAPureEnumWithALabelStaysItsName(): void
    {
        self::assertSame('Draft', TextField::make('status')->getGroupSortValue(GroupableFieldTraitTestPureStatus::Draft));
    }
}
