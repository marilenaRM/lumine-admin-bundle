<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\RelationManagers;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Relation\AbstractRelationManager;

final class ConditionalCreateOnlyCommentsRelationManager extends AbstractRelationManager
{
    public static bool $visible = true;
    public static bool $disabled = false;
    public static mixed $subject = 'never-called';

    protected string $relationship = 'comments';

    public static function reset(): void
    {
        self::$visible = true;
        self::$disabled = false;
        self::$subject = 'never-called';
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('content'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make()
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$subject = $subject;

                    return self::$visible;
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$disabled),
        ]);
    }
}
