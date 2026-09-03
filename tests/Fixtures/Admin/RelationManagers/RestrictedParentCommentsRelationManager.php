<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Relation\AbstractRelationManager;

final class RestrictedParentCommentsRelationManager extends AbstractRelationManager
{
    protected string $relationship = 'comments';

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('author'),
            TextField::make('content'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make()->requireRole('ROLE_SUPER_ADMIN'),
            DeleteAction::make(),
        ]);
    }
}
