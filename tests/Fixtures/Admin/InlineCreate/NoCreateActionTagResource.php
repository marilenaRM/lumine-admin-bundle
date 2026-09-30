<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Tag;

#[AsAdminResource(label: 'Inline Create No Create Action Tag', slug: 'inline-create-no-create-action-tag', order: 9999)]
final class NoCreateActionTagResource extends AbstractResource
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
            EditAction::make(),
        ]);
    }
}
