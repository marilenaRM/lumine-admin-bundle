<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Conditional Relation Articles', slug: 'article-conditional-relation', order: 1016)]
final class ConditionalActionsArticleResource extends AbstractResource
{
    public static bool $recordEditable = true;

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
            EditAction::make(),
        ]);
    }

    public function canEditRecord(object $record): bool
    {
        return self::$recordEditable;
    }

    public function configureRelationManagers(): array
    {
        return [ConditionalActionsCommentsRelationManager::class];
    }
}
