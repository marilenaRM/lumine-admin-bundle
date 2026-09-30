<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Tag;

#[AsAdminResource(label: 'Inline Create Conditional Tag', slug: 'inline-create-conditional-tag', order: 9999)]
final class ConditionalCreateTagResource extends AbstractResource
{
    public static bool $visible = true;
    public static bool $disabled = false;
    public static mixed $lastSubject = 'never-called';

    public static function reset(): void
    {
        self::$visible = true;
        self::$disabled = false;
        self::$lastSubject = 'never-called';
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
        return ActionCollection::make([
            CreateAction::make()
                ->visibleWhen(static function (mixed $subject): bool {
                    self::$lastSubject = $subject;

                    return self::$visible;
                })
                ->disabledWhen(static fn (mixed $subject): bool => self::$disabled),
        ]);
    }
}
