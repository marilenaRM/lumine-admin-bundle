<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ToggleableColumns;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\DateTimeField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\Section;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\Entity\Product;

/**
 * Resource with toggleable fields — including one nested inside a Section.
 * Used to test the lumine-table-columns Stimulus controller wiring.
 */
#[AsAdminResource(label: 'Toggleable products', slug: 'toggleable-product')]
final class ToggleableProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')
                ->setLabel('Name')
                ->setSortable(),
            NumberField::make('price')
                ->setLabel('Price')
                ->toggleable(),
            Section::make('Details')
                ->withCollapsible()
                ->withFields([
                    BooleanField::make('inStock')
                        ->setLabel('In stock')
                        ->toggleable(),
                ]),
            DateTimeField::make('createdAt')
                ->setLabel('Created at')
                ->toggleable()
                ->hideOnForm(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make();
    }
}
