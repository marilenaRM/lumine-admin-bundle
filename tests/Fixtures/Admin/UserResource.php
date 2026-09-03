<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\DateTimeField;
use LumineAdmin\Field\EmailField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\Entity\User;

#[AsAdminResource(label: 'Utilisateurs', icon: 'user', order: 1)]
final class UserResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return User::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')
                ->setLabel('Nom')
                ->setSortable()
                ->setSearchable(),
            EmailField::make('email')
                ->setSortable()
                ->setSearchable(),
            BooleanField::make('isActive')
                ->setLabel('Actif'),
            DateTimeField::make('createdAt')
                ->setLabel('Créé le')
                ->setSortable()
                ->hideOnForm(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
            DeleteAction::make()->requireRole('ROLE_SUPER_ADMIN'),
        ]);
    }
}
