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

/**
 * BKL-395: an application voter (VoterGrantedCreateTagVoter) grants LUMINE_ADMIN_CREATE over this role, which no test
 * user holds. Every create entry point must follow the voter, never evaluate canCreate() on its own.
 */
#[AsAdminResource(label: 'Voter Granted Create Tag', slug: 'inline-create-voter-granted-tag', order: 9999)]
final class VoterGrantedCreateTagResource extends AbstractResource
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
        return 'ROLE_INLINE_CREATE_VOTER_GRANTED';
    }
}
