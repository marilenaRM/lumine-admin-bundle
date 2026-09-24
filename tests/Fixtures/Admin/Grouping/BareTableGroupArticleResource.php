<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Grouping;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\DateField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Table\TableGroup;
use LumineAdmin\Table\TableGroupCollection;

#[AsAdminResource(label: 'Bare Table Group Articles', slug: 'article-grouping-bare')]
final class BareTableGroupArticleResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')
                ->setLabel('Title'),
            DateField::make('publishedAt')
                ->setLabel('article.field.publication_date')
                ->groupable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ShowAction::make(),
        ]);
    }

    public function configureTableGroups(): TableGroupCollection
    {
        return TableGroupCollection::make([
            TableGroup::make('publishedAt'),
        ]);
    }
}
