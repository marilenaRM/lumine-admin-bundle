<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Inline Create Guarded Products', slug: 'inline-create-guarded-product', order: 9999)]
final class GuardedProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name'),
            TextField::make('description')
                ->readOnlyWhen(fn () => true),
            TextField::make('coverImage')
                ->setPermission('ROLE_NO_ONE_HAS_THIS'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
        ]);
    }
}
