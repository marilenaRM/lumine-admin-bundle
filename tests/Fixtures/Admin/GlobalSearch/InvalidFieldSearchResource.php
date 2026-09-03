<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\GlobalSearch;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'CanShowFalseGSResource', slug: 'product-canshow-false-gs', order: 9991)]
final class InvalidFieldSearchResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([TextField::make('name')]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([ShowAction::make()]);
    }

    public function isGloballySearchable(): bool
    {
        return true;
    }

    public function canShow(): bool|string
    {
        return false;
    }

    public function configureGlobalSearchFields(): array
    {
        return ['name'];
    }
}
