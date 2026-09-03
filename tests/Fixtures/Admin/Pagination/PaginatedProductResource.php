<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Pagination;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Paginated Products', slug: 'product-paginated', perPage: 5)]
final class PaginatedProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setSearchable()->setSortable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ShowAction::make(),
        ]);
    }
}
