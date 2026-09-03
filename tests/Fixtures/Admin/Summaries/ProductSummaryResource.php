<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Summaries;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\MoneyField;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Summary products', slug: 'product-summary')]
final class ProductSummaryResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            MoneyField::make('price')->setCurrency('EUR')->withLocale('fr')->summarize(),
            NumberField::make('id')->summarize('count'),
            TextField::make('name')->setSearchable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make();
    }
}
