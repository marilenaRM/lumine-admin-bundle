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

#[AsAdminResource(label: 'Header Conditions Disabled Users', slug: 'user-header-conditions-disabled', order: 1033)]
final class HeaderExportImportDisabledUserResource extends AbstractResource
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
            ExportAction::make()->withFormats(['csv', 'xlsx'])->withPlacement(ActionPlacement::Header)->disabledWhen(static fn (): bool => true),
            ImportAction::make()->withPlacement(ActionPlacement::Header)->disabledWhen(static fn (): bool => true),
        ]);
    }
}
