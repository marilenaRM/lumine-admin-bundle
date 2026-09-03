<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\BulkDelete;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\BulkDeleteAction;
use LumineAdmin\Action\BulkActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Restricted Bulk Delete Products', slug: 'product-bulk-restricted', order: 1010)]
final class CanDeleteRestrictedProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([]);
    }

    public function configureBulkActions(): BulkActionCollection
    {
        return BulkActionCollection::make([
            BulkDeleteAction::make(),
        ]);
    }

    public function canDeleteRecord(object $record): bool
    {
        if (!$record instanceof Product) {
            return false;
        }

        return !str_starts_with($record->getName(), 'Protected');
    }
}
