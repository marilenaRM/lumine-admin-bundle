<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Tag;

#[AsAdminResource(label: 'Inline Create Role Gated Tag', slug: 'inline-create-role-gated-tag', order: 9999)]
final class RoleGatedTagResource extends AbstractResource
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
            CreateAction::make()->requireRole('ROLE_INLINE_CREATE_TAG'),
        ]);
    }
}
