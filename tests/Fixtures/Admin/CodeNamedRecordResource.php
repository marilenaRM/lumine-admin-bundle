<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\Entity\CodeNamedRecord;

#[AsAdminResource(label: 'Code records', slug: 'code-record')]
final class CodeNamedRecordResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return CodeNamedRecord::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('code')->setLabel('Code'),
            TextField::make('name')->setLabel('Name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ShowAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public function getEntityIdentifier(object $entity): string|int
    {
        return $entity->getCode();
    }
}
