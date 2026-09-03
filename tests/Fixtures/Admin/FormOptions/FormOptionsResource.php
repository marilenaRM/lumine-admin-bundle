<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\FormOptions;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Product;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[AsAdminResource(label: 'Form Options Products', slug: 'product-form-options')]
final class FormOptionsResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setLabel('Name'),
            TextField::make('description')->setLabel('Description'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
        ]);
    }

    /**
     * On create: add a form-level constraint that always fails to prove the options are applied.
     * On edit: no extra constraints.
     */
    public function configureFormOptions(string $operation): array
    {
        if ($operation === 'create') {
            return [
                'constraints' => [
                    new Callback(static function (mixed $data, ExecutionContextInterface $context): void {
                        $context->buildViolation('configureFormOptions create constraint triggered')->addViolation();
                    }),
                ],
            ];
        }

        return [];
    }
}
