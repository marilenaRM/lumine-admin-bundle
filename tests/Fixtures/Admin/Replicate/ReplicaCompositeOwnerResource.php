<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Replicate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ReplicateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Fixtures\Entity\ReplicaCompositeOwner;

#[AsAdminResource(label: 'Replica composite owners', slug: 'replica-composite-owner')]
final class ReplicaCompositeOwnerResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return ReplicaCompositeOwner::class;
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
            ReplicateAction::make(),
        ]);
    }
}
