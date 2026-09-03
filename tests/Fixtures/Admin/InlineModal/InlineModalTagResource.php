<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineModal;

use LumineAdmin\Tests\Application\Entity\Tag;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Inline Modal Tags', slug: 'inline-modal-tag', order: 9800)]
final class InlineModalTagResource extends AbstractResource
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
            CreateAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }
}
