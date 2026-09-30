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

#[AsAdminResource(label: 'Header Conditions Hidden Users', slug: 'user-header-conditions-hidden', order: 1032)]
final class HeaderExportImportHiddenUserResource extends AbstractResource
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
            ExportAction::make()->withFormats(['csv', 'xlsx'])->withPlacement(ActionPlacement::Header)->visibleWhen(static fn (): bool => false),
            ImportAction::make()->withPlacement(ActionPlacement::Header)->visibleWhen(static fn (): bool => false),
        ]);
    }
}
