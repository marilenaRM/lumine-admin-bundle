<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Replicate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ReplicateAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Tag;

#[AsAdminResource(label: 'Create-guarded replicable tags', slug: 'replicate-create-guarded-tag')]
final class CreateGuardedReplicableTagResource extends AbstractResource
{
    public static ?string $createRole = null;
    public static bool $withCreateAction = true;
    public static bool $createVisible = true;
    public static bool $createDisabled = false;
    public static bool $canCreate = true;
    public static mixed $lastCreateSubject = 'never-called';

    public static function reset(): void
    {
        self::$createRole = null;
        self::$withCreateAction = true;
        self::$createVisible = true;
        self::$createDisabled = false;
        self::$canCreate = true;
        self::$lastCreateSubject = 'never-called';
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
        $actions = [
            ShowAction::make(),
            EditAction::make(),
            ReplicateAction::make(),
        ];

        if (self::$withCreateAction) {
            $create = CreateAction::make()
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$lastCreateSubject = $subject;

                    return self::$createVisible;
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$createDisabled);

            if (null !== self::$createRole) {
                $create->requireRole(self::$createRole);
            }

            $actions[] = $create;
        }

        return ActionCollection::make($actions);
    }

    public function canCreate(): bool|string
    {
        return self::$canCreate;
    }
}
