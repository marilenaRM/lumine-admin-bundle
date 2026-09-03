<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'No Create Tag', slug: 'no-create-tag', order: 9999)]
final class NoCreateTagResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Tag::class;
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
            CreateAction::make(),
        ]);
    }

    public function canCreate(): bool|string
    {
        return false;
    }
}
