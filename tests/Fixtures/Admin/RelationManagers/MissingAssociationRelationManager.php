<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Relation\AbstractRelationManager;

final class MissingAssociationRelationManager extends AbstractRelationManager
{
    protected string $relationship = 'missingComments';

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('author'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
        ]);
    }
}
