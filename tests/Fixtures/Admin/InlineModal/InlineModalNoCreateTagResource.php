<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineModal;

use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Inline Modal No Create Tags', slug: 'inline-modal-no-create-tag', order: 9801)]
final class InlineModalNoCreateTagResource extends AbstractResource
{
    public function __construct()
    {
        parent::__construct();
        $this->inlineModal();
    }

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
