<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Relation\AbstractRelationManager;
use LumineAdmin\Tests\Application\Entity\Comment;
use Symfony\Component\Security\Core\User\UserInterface;

final class ConditionalActionsCommentsRelationManager extends AbstractRelationManager
{
    public static bool $createVisible = true;
    public static bool $createDisabled = false;
    public static mixed $createSubject = 'never-called';

    public static bool $editVisible = true;
    public static bool $editDisabled = false;
    public static mixed $editSubject = 'never-called';
    public static ?int $editHiddenForId = null;

    public static bool $deleteVisible = true;
    public static bool $deleteDisabled = false;
    public static mixed $deleteSubject = 'never-called';

    protected string $relationship = 'comments';

    protected bool $dedicatedPage = true;

    public static function reset(): void
    {
        self::$createVisible = true;
        self::$createDisabled = false;
        self::$createSubject = 'never-called';
        self::$editVisible = true;
        self::$editDisabled = false;
        self::$editSubject = 'never-called';
        self::$editHiddenForId = null;
        self::$deleteVisible = true;
        self::$deleteDisabled = false;
        self::$deleteSubject = 'never-called';
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('author')->hideOnForm(),
            TextField::make('content'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make()
                ->requireRole('ROLE_REL_CREATE')
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$createSubject = $subject;

                    return self::$createVisible;
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$createDisabled),
            EditAction::make()
                ->requireRole('ROLE_REL_EDIT')
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$editSubject = $subject;

                    return self::$editVisible && !($subject instanceof Comment && $subject->getId() === self::$editHiddenForId);
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$editDisabled),
            DeleteAction::make()
                ->requireRole('ROLE_REL_DELETE')
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$deleteSubject = $subject;

                    return self::$deleteVisible;
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$deleteDisabled),
        ]);
    }

    public function initializeNewEntity(object $entity, object $parentEntity, ?UserInterface $user): void
    {
        if ($entity instanceof Comment) {
            $entity->setAuthor($user?->getUserIdentifier() ?? '');
        }
    }
}
