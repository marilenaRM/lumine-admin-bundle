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

// BKL-369 review: proves the ConditionalActionInterface branch of
// ReactiveFormController::isResourceActionGranted() is actually exercised — no EditAction is
// configured, and CreateAction is unconditionally hidden (visibleWhen(false) for a null
// subject), so only the conditional-visibility path is reachable.
#[AsAdminResource(label: 'Compute Conditional Orders', slug: 'order-compute-conditional', order: 9999)]
final class ComputeConditionalOrderResource extends AbstractResource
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
            CreateAction::make()->visibleWhen(static fn (): bool => false),
        ]);
    }
}
