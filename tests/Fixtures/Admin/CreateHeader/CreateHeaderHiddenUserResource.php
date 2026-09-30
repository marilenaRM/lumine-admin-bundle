<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\CreateHeader;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ActionPlacement;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\User;

#[AsAdminResource(label: 'Create Header Hidden Users', slug: 'user-create-header-hidden', order: 1030)]
final class CreateHeaderHiddenUserResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return User::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make()->withPlacement(ActionPlacement::Header)->visibleWhen(static fn (): bool => false),
        ]);
    }
}
