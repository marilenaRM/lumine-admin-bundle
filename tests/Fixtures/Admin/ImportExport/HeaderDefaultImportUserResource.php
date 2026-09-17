<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ImportExport;

use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ActionPlacement;
use LumineAdmin\Action\ExportAction;
use LumineAdmin\Action\ImportAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Header Default Import Users', slug: 'user-header-default-import', order: 1015)]
final class HeaderDefaultImportUserResource extends AbstractResource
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
            ExportAction::make()->withPlacement(ActionPlacement::Header)->withLabel('Send people out'),
            ImportAction::make()->withPlacement(ActionPlacement::Header),
        ]);
    }
}
