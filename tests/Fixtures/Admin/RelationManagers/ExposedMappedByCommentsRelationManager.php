<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Relation\AbstractRelationManager;

final class ExposedMappedByCommentsRelationManager extends AbstractRelationManager
{
    protected string $relationship = 'comments';

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('author'),
            TextField::make('content'),
            RelationField::forEntity('article', Article::class),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
        ]);
    }
}
