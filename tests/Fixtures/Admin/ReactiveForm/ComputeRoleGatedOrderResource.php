<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ReactiveForm;

use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

// BKL-369 review: proves the CreateAction::requireRole() branch of
// ReactiveFormController::isResourceActionGranted() is actually exercised — no EditAction
// is configured, so only the create path (voter permission granted, role denied) is reachable.
#[AsAdminResource(label: 'Compute Role Gated Orders', slug: 'order-compute-role-gated', order: 9999)]
final class ComputeRoleGatedOrderResource extends AbstractResource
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
            CreateAction::make()->requireRole('ROLE_COMPUTE_ROLE_X'),
        ]);
    }
}
