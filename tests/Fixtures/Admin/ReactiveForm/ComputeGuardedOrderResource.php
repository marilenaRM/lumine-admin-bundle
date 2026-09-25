<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ReactiveForm;

use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Compute Guarded Orders', slug: 'order-compute-guarded', order: 9999)]
final class ComputeGuardedOrderResource extends AbstractResource
{
    public static int $computeEvaluations = 0;

    public function getEntityClass(): string
    {
        return Order::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('cancelledReason')
                ->withComputedFrom(
                    ['status'],
                    static function (array $v): string {
                        ++self::$computeEvaluations;

                        return 'computed:' . (string) ($v['status'] ?? '');
                    },
                )
                ->hideOnIndex()
                ->hideOnDetail(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
        ]);
    }

    public function canCreate(): bool|string
    {
        return 'ROLE_COMPUTE_CREATOR';
    }

    public function canEdit(): bool|string
    {
        return 'ROLE_COMPUTE_EDITOR';
    }

    public function configureRelationManagers(): array
    {
        return [ComputeGuardedOrderItemsRelationManager::class];
    }
}
