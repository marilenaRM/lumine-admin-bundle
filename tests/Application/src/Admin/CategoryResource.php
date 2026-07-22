<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Application\Admin;

use Sensiolabs\LumineAdminBundle\Tests\Application\Admin\Showcase\ShowcaseFeature;
use Sensiolabs\LumineAdminBundle\Tests\Application\Entity\Category;
use Sensiolabs\LumineAdminBundle\Action\ActionCollection;
use Sensiolabs\LumineAdminBundle\Action\CreateAction;
use Sensiolabs\LumineAdminBundle\Action\DeleteAction;
use Sensiolabs\LumineAdminBundle\Action\EditAction;
use Sensiolabs\LumineAdminBundle\Action\ShowAction;
use Sensiolabs\LumineAdminBundle\Attribute\AsAdminResource;
use Sensiolabs\LumineAdminBundle\Field\FieldCollection;
use Sensiolabs\LumineAdminBundle\Field\OneToManyField;
use Sensiolabs\LumineAdminBundle\Field\TextField;
use Sensiolabs\LumineAdminBundle\Resource\AbstractResource;

#[AsAdminResource(label: 'resource.category.label', icon: 'tag', order: 5)]
final class CategoryResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Category::class;
    }

    public function getShowcasedFeatures(): array
    {
        return ShowcaseFeature::descriptors(
            ShowcaseFeature::OneToManyField,
        );
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')
                ->setLabel('category.field.name')
                ->setSortable()
                ->setSearchable(),
            OneToManyField::make('products')
                ->setLabel('category.field.products')
                ->setColumns(['name', 'price']),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            ShowAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }
}
