<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Application\Admin;

use Sensiolabs\LumineAdminBundle\Tests\Application\Admin\Showcase\ShowcaseFeature;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\Product;
use Sensiolabs\LumineAdminBundle\Action\ActionCollection;
use Sensiolabs\LumineAdminBundle\Action\ShowAction;
use Sensiolabs\LumineAdminBundle\Attribute\AsAdminResource;
use Sensiolabs\LumineAdminBundle\Field\FieldCollection;
use Sensiolabs\LumineAdminBundle\Field\TextField;
use Sensiolabs\LumineAdminBundle\Resource\AbstractResource;

#[AsAdminResource(label: 'resource.private_product.label', icon: 'lock-closed', slug: 'private-product', order: 999)]
final class PrivateProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function getShowcasedFeatures(): array
    {
        return ShowcaseFeature::descriptors(
            ShowcaseFeature::GlobalSearch,
        );
    }

    public function isGloballySearchable(): bool
    {
        return true;
    }

    public function configureGlobalSearchFields(): array
    {
        return ['description'];
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setLabel('product.field.name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ShowAction::make(),
        ]);
    }
}
