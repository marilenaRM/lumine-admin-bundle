<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\TabLayout;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\MoneyField;
use LumineAdmin\Field\Tab;
use LumineAdmin\Field\Tabs;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Tab Layout Products', slug: 'product-tab-layout')]
final class TabLayoutProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            Tabs::make()
                ->addTab(
                    Tab::make('Details', [
                        TextField::make('name')->required(),
                        MoneyField::make('price')->setCurrency('EUR'),
                    ])
                        ->withDescription('Fields shown in a two-column grid.')
                        ->withColumns(2)
                )
                ->tab('Availability', [
                    BooleanField::make('inStock')->withSwitch(),
                ]),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
            ShowAction::make(),
        ]);
    }
}
