<?php

/**
 * RelationField — ManyToOne relationship in the admin.
 *
 * Use RelationField::forEntity() (not ::make()) to configure ManyToOne fields.
 * The third argument is the property used as the dropdown label.
 * A Closure is accepted for composite labels.
 */

declare(strict_types=1);

namespace App\Admin;

use App\Entity\Category;
use App\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Products', icon: 'shopping-bag', order: 2)]
final class ProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setSortable()->setSearchable(),
            NumberField::make('price')->setLabel('Price (€)'),
            BooleanField::make('inStock')->setLabel('In stock'),

            // ManyToOne: Product → Category
            // Third arg is the property shown in the dropdown and list
            RelationField::forEntity('category', Category::class, 'name'),

            // With a Closure for composite label:
            // RelationField::forEntity('category', Category::class, fn(Category $c) => $c->getCode() . ' — ' . $c->getName()),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }
}
