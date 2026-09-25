<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\ImageField;
use LumineAdmin\Field\MoneyField;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Relation\AbstractRelationManager;

final class OrderItemRelationManager extends AbstractRelationManager
{
    protected string $relationship = 'items';

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            ImageField::make('productCoverImage')
                ->setLabel('order_item.field.image')
                ->setUploadDir('uploads/images/products')
                ->setThumbnailWidth(56)
                ->setThumbnailHeight(56)
                ->hideOnForm()
                ->hideOnDetail(),
            RelationField::forEntity('product', Product::class)
                ->setLabel('order_item.field.product'),
            NumberField::make('quantity')
                ->setLabel('order_item.field.quantity'),
            MoneyField::make('unitPrice')
                ->setLabel('order_item.field.unit_price'),
            MoneyField::make('subtotal')
                ->setLabel('order_item.field.subtotal')
                ->withComputedFrom(
                    ['quantity', 'unitPrice'],
                    static fn (array $v): string => number_format((float) ($v['quantity'] ?? 0) * (float) ($v['unitPrice'] ?? 0), 2, '.', ''),
                )
                ->hideOnIndex()
                ->hideOnDetail(),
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
