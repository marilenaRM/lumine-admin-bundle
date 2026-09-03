<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\FieldPermission;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\Entity\Product;

#[AsAdminResource(label: 'Secured Field Products', icon: 'shopping-bag', slug: 'secured-field-product')]
final class SecuredFieldProductResource extends AbstractResource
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
                ->setPermission('ROLE_SUPERADMIN'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            ShowAction::make(),
            EditAction::make(),
        ]);
    }
}
