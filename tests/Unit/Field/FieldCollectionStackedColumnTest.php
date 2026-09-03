<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\FieldInterface;
use LumineAdmin\Field\StackedColumn;
use LumineAdmin\Field\StackedColumnInterface;
use LumineAdmin\Field\Tab;
use LumineAdmin\Field\Tabs;
use LumineAdmin\Field\TextField;

final class FieldCollectionStackedColumnTest extends TestCase
{
    public function testGetColumnLayoutReturnsStackedColumnSlot(): void
    {
        $collection = FieldCollection::make([
            StackedColumn::make('identity')
                ->withLabel('Identity')
                ->withFields([
                    TextField::make('name'),
                    TextField::make('email'),
                ]),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(1, $layout);
        $this->assertInstanceOf(StackedColumnInterface::class, $layout[0]);
        $this->assertSame('Identity', $layout[0]->getLabel());
    }

    public function testGetColumnLayoutReturnsFlatFieldSlot(): void
    {
        $collection = FieldCollection::make([
            TextField::make('name'),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(1, $layout);
        $this->assertInstanceOf(FieldInterface::class, $layout[0]);
        $this->assertSame('name', $layout[0]->getName());
    }

    public function testGetColumnLayoutMixedSlotsOrder(): void
    {
        $collection = FieldCollection::make([
            StackedColumn::make('identity')
                ->withLabel('Identity')
                ->withFields([
                    TextField::make('name'),
                ]),
            TextField::make('status'),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(2, $layout);
        $this->assertInstanceOf(StackedColumnInterface::class, $layout[0]);
        $this->assertInstanceOf(FieldInterface::class, $layout[1]);
    }

    public function testGetColumnLayoutExcludesHiddenStackedColumn(): void
    {
        $collection = FieldCollection::make([
            StackedColumn::make('identity')
                ->withLabel('Identity')
                ->withFields([
                    TextField::make('name'),
                ])
                ->hideOnIndex(),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(0, $layout);
    }

    public function testGetColumnLayoutExcludesStackedColumnWithAllChildrenHidden(): void
    {
        $collection = FieldCollection::make([
            StackedColumn::make('identity')
                ->withLabel('Identity')
                ->withFields([
                    TextField::make('name')->hideOnIndex(),
                ]),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(0, $layout);
    }

    public function testGetColumnLayoutStackedChildFieldsAreAccessible(): void
    {
        $collection = FieldCollection::make([
            StackedColumn::make('identity')
                ->withLabel('Identity')
                ->withFields([
                    TextField::make('name'),
                    TextField::make('email'),
                ]),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(1, $layout);
        $this->assertInstanceOf(StackedColumnInterface::class, $layout[0]);
        $this->assertCount(2, $layout[0]->getStackedFields());
    }

    public function testGetColumnLayoutExpandsTabsFieldsAsFlat(): void
    {
        $collection = FieldCollection::make([
            Tabs::make()
                ->tab('Tab A', [
                    TextField::make('name'),
                    TextField::make('email')->hideOnIndex(),
                ])
                ->tab('Tab B', [
                    TextField::make('status'),
                ]),
        ]);

        $layout = $collection->getColumnLayout();

        $this->assertCount(2, $layout);
        $this->assertInstanceOf(FieldInterface::class, $layout[0]);
        $this->assertSame('name', $layout[0]->getName());
        $this->assertSame('status', $layout[1]->getName());
    }
}
