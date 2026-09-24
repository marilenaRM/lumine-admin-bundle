<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Reorder;

use Doctrine\ORM\QueryBuilder;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Entity\ArticleStatus;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\EnumField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\SelectFilter;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Table\TableGroup;
use LumineAdmin\Table\TableGroupCollection;
use LumineAdmin\TableTab\TableTab;
use LumineAdmin\TableTab\TableTabCollection;

#[AsAdminResource(label: 'Reorderable Articles', slug: 'article-reorder')]
final class ReorderableArticleResource extends AbstractResource
{
    public function __construct()
    {
        parent::__construct();
        $this->reorderable('viewCount');
    }

    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')
                ->setLabel('Title')
                ->setSortable()
                ->setSearchable(),
            EnumField::forEnum('status', ArticleStatus::class)
                ->setLabel('Status')
                ->groupable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            EditAction::make(),
            ShowAction::make(),
        ]);
    }

    public function configureTableTabs(): TableTabCollection
    {
        return TableTabCollection::make([
            TableTab::make('all', 'table_tab.all')
                ->withOrder(0),
            TableTab::make('draft', 'article.tab_scope.draft')
                ->withQuery(static function (QueryBuilder $qb): void {
                    $qb->andWhere($qb->getRootAliases()[0].'.status = :tab_status')
                       ->setParameter('tab_status', ArticleStatus::Draft);
                })
                ->withOrder(1)
                ->withBadge(),
        ]);
    }

    public function configureTableGroups(): TableGroupCollection
    {
        return TableGroupCollection::make([
            TableGroup::make('status')->withLabel('Status'),
        ]);
    }

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make([
            SelectFilter::make('status')
                ->setLabel('Status')
                ->options(ArticleStatus::class),
        ]);
    }
}
