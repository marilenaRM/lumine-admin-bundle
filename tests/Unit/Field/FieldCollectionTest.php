<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use Symfony\Bundle\SecurityBundle\Security;

final class FieldCollectionTest extends TestCase
{
    public function testGetListFieldsWithoutSecurityReturnsIndexFields(): void
    {
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('secret')->hideOnIndex(),
        ]);

        self::assertCount(1, $collection->getListFields());
        self::assertSame('name', $collection->getListFields()[0]->getName());
    }

    public function testGetListFieldsFiltersHiddenFieldsWhenSecurityProvided(): void
    {
        $security = $this->createMock(Security::class);
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('internal')->hideWhen(fn (Security $s) => true),
        ]);

        $fields = $collection->getListFields($security);
        self::assertCount(1, $fields);
        self::assertSame('name', $fields[0]->getName());
    }

    public function testGetListFieldsKeepsFieldWhenHideWhenConditionIsFalse(): void
    {
        $security = $this->createMock(Security::class);
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('internal')->hideWhen(fn (Security $s) => false),
        ]);

        self::assertCount(2, $collection->getListFields($security));
    }

    public function testGetFormFieldsWithoutSecurityReturnsFormFields(): void
    {
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('computed')->hideOnForm(),
        ]);

        self::assertCount(1, $collection->getFormFields());
        self::assertSame('name', $collection->getFormFields()[0]->getName());
    }

    public function testGetFormFieldsFiltersHiddenFieldsWhenSecurityProvided(): void
    {
        $security = $this->createMock(Security::class);
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('secret')->hideWhen(fn (Security $s) => true),
        ]);

        $fields = $collection->getFormFields($security);
        self::assertCount(1, $fields);
        self::assertSame('name', $fields[0]->getName());
    }

    public function testHideWhenDoesNotAffectLayoutTagBehavior(): void
    {
        $security = $this->createMock(Security::class);
        $collection = FieldCollection::make([
            TextField::make('detail')->onlyOnDetail(),
        ]);

        self::assertCount(0, $collection->getListFields($security));
        self::assertCount(0, $collection->getFormFields($security));
    }

    public function testGetPermissionDeniedFormFieldsReturnsFieldDeniedByPermission(): void
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(false);
        $collection = FieldCollection::make([
            TextField::make('name'),
            TextField::make('salary')->setPermission('ROLE_HR'),
        ]);

        $fields = $collection->getPermissionDeniedFormFields($security);

        self::assertCount(1, $fields);
        self::assertSame('salary', $fields[0]->getName());
    }

    public function testGetPermissionDeniedFormFieldsReturnsEmptyWhenPermissionGranted(): void
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(true);
        $collection = FieldCollection::make([
            TextField::make('salary')->setPermission('ROLE_HR'),
        ]);

        self::assertSame([], $collection->getPermissionDeniedFormFields($security));
    }

    public function testGetPermissionDeniedFormFieldsExcludesFieldHiddenOnForm(): void
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(false);
        $collection = FieldCollection::make([
            TextField::make('salary')->setPermission('ROLE_HR')->hideOnForm(),
        ]);

        self::assertSame([], $collection->getPermissionDeniedFormFields($security));
    }

    public function testGetPermissionDeniedFormFieldsExcludesFieldHiddenByCondition(): void
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(false);
        $collection = FieldCollection::make([
            TextField::make('salary')->setPermission('ROLE_HR')->hideWhen(static fn (Security $s): bool => true),
        ]);

        self::assertSame([], $collection->getPermissionDeniedFormFields($security));
    }

    public function testGetPermissionDeniedFormFieldsExcludesFieldWithoutPermission(): void
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(false);
        $collection = FieldCollection::make([
            TextField::make('name'),
        ]);

        self::assertSame([], $collection->getPermissionDeniedFormFields($security));
    }
}
