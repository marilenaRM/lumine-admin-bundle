<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Dashboard\Widget\StatsCard;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\DateTimeField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Filter\BooleanFilter;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\QueryBuilderFilter;
use LumineAdmin\Filter\TextFilter;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Resource\ResourceListState;
use LumineAdmin\Tests\Fixtures\Entity\Product;

#[AsAdminResource(label: 'Produits', icon: 'shopping-bag', order: 2)]
final class ProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')
                ->setLabel('Nom du produit')
                ->setSortable()
                ->setSearchable(),
            NumberField::make('price')
                ->setLabel('Prix (€)')
                ->setSortable(),
            TextField::make('description')
                ->setLabel('Description')
                ->hideOnIndex(),
            BooleanField::make('inStock')
                ->setLabel('En stock'),
            DateTimeField::make('createdAt')
                ->setLabel('Créé le')
                ->setSortable()
                ->hideOnForm(),
        ]);
    }

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make([
            TextFilter::make('name')->setLabel('Name'),
            BooleanFilter::make('inStock')->setLabel('In Stock'),
            QueryBuilderFilter::make('advanced')
                ->setLabel('Advanced filters')
                ->addTextField('name', 'Name')
                ->addBooleanField('inStock', 'In stock')
                ->addNumberField('price', 'Price')
                ->addDateField('createdAt', 'Created at'),
        ]);
    }

    public function configureListWidgets(): array
    {
        return [
            StatsCard::make('Matching products')
                ->withValue(function (EntityManagerInterface $em, ResourceListState $state): int {
                    $qb = $this->buildFilteredQueryBuilder($em, $this->configureFields(), $state->toCriteria());
                    $alias = $qb->getRootAliases()[0];

                    return (int) $qb->select(sprintf('COUNT(%s)', $alias))
                        ->resetDQLPart('orderBy')
                        ->getQuery()
                        ->getSingleScalarResult();
                }),
        ];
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
