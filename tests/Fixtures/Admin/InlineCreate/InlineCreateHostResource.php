<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ModalAction;
use LumineAdmin\Action\ModalActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Category;
use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Tests\Application\Entity\Tag;

#[AsAdminResource(label: 'Inline Create Host', slug: 'inline-create-host', order: 9999)]
final class InlineCreateHostResource extends AbstractResource
{
    public static string $targetSlug = 'tag';

    public static function reset(): void
    {
        self::$targetSlug = 'tag';
    }

    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name'),
            ...self::relationFields(),
        ]);
    }

    public function configureModalActions(): ModalActionCollection
    {
        return ModalActionCollection::make([
            ModalAction::make('pick')
                ->setLabel('Pick')
                ->form(self::relationFields())
                ->action(static function (): void {})
                ->skipRecordPermissionCheck(),
        ]);
    }

    /** @return list<RelationField> */
    private static function relationFields(): array
    {
        return [
            // Autocomplete branch of FieldRow.html.twig.
            RelationField::forEntity('category', Category::class, 'name')
                ->nullable()
                ->searchable('category')
                ->withAllowCreate(self::$targetSlug),
            // Plain select branch of FieldRow.html.twig.
            RelationField::forEntity('tags', Tag::class, 'name')
                ->multiple()
                ->withAllowCreate(self::$targetSlug),
        ];
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
        ]);
    }
}
