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
use LumineAdmin\Tests\Fixtures\Entity\ReplicaDetail;

#[AsAdminResource(label: 'Replica details (deep)', slug: 'replica-detail-deep')]
final class DeepReplicaDetailResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return ReplicaDetail::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('note'),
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

    public function configureReplicateFields(): array
    {
        return ['record'];
    }
}
