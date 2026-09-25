<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\TextFilter;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Orders by customer', slug: 'order-by-customer', order: 999)]
final class OrderByCustomerResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Order::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('customer.name')->setLabel('order.field.customer')->setSortable()->hideOnForm(),
        ]);
    }

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make([
            TextFilter::make('customerName')->withField('customer.name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([]);
    }
}
