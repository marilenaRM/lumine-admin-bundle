<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Grouping;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\EnumField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Table\TableGroup;
use LumineAdmin\Table\TableGroupCollection;

#[AsAdminResource(label: 'Groupable Articles', slug: 'article-grouping')]
final class GroupableArticleResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')
                ->setLabel('Title')
                ->setSearchable()
                ->setSortable(),
            EnumField::forEnum('status', ArticleStatus::class)
                ->setLabel('Status')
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
            TableGroup::make('status')->withLabel('Status'),
        ]);
    }
}
