<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Conditional Create Only Articles', slug: 'article-conditional-create-only', order: 1017)]
final class ConditionalCreateOnlyArticleResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ShowAction::make(),
        ]);
    }

    public function configureRelationManagers(): array
    {
        return [ConditionalCreateOnlyCommentsRelationManager::class];
    }
}
