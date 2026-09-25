<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ReactiveForm;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\MoneyField;
use LumineAdmin\Field\NumberField;
use LumineAdmin\Relation\AbstractRelationManager;

final class ComputeGuardedOrderItemsRelationManager extends AbstractRelationManager
{
    protected string $relationship = 'items';

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            NumberField::make('quantity'),
            MoneyField::make('unitPrice'),
            MoneyField::make('subtotal')
                ->withComputedFrom(
                    ['quantity', 'unitPrice'],
                    static function (array $v): string {
                        ++ComputeGuardedOrderResource::$computeEvaluations;

                        return number_format((float) ($v['quantity'] ?? 0) * (float) ($v['unitPrice'] ?? 0), 2, '.', '');
                    },
                )
                ->hideOnIndex()
                ->hideOnDetail(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        // BKL-369 review: create and edit hold DIFFERENT roles on purpose, so a test proving
        // "create role alone is enough" or "edit role alone is enough" also proves the
        // controller checks them with OR, not AND.
        return ActionCollection::make([
            CreateAction::make()->requireRole('ROLE_COMPUTE_RELATION_CREATE'),
            EditAction::make()->requireRole('ROLE_COMPUTE_RELATION_EDIT'),
        ]);
    }
}
