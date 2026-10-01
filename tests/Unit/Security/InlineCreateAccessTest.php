<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Security;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Security\AdminAuthorizationSubject;
use LumineAdmin\Security\InlineCreateAccess;
use LumineAdmin\Tests\Application\Entity\Category;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

final class InlineCreateAccessTest extends TestCase
{
    public function testAFieldThatIsNotARelationIsReturnedUnchanged(): void
    {
        $options = ['attr' => ['data-lumine-inline-create' => '1'], 'required' => true];

        self::assertSame($options, $this->access()->withoutUnauthorizedInlineCreate(TextField::make('name'), $options));
    }

    public function testARelationWithoutInlineCreateIsReturnedUnchanged(): void
    {
        $field = RelationField::forEntity('category', Category::class, 'name');
        $options = $field->getFormOptions();

        self::assertSame($options, $this->access()->withoutUnauthorizedInlineCreate($field, $options));
    }

    public function testAnUnknownTargetSlugLosesOnlyTheButtonAttributes(): void
    {
        $field = RelationField::forEntity('category', Category::class, 'name')->withAllowCreate('unknown-slug');
        $options = $field->getFormOptions();
        $options['attr']['data-other'] = 'kept';

        $result = $this->access()->withoutUnauthorizedInlineCreate($field, $options);

        self::assertSame(['data-other' => 'kept'], $result['attr']);
        unset($options['attr']);
        unset($result['attr']);
        self::assertSame($options, $result);
    }

    public function testTheAttrKeyIsDroppedWhenItBecomesEmpty(): void
    {
        $field = RelationField::forEntity('category', Category::class, 'name')->withAllowCreate('unknown-slug');
        $options = ['attr' => [
            'data-lumine-inline-create' => '1',
            'data-lumine-inline-create-resource-slug' => 'unknown-slug',
        ]];

        self::assertSame([], $this->access()->withoutUnauthorizedInlineCreate($field, $options));
    }

    /**
     * InlineCreateAccess has no canCreate() check of its own: the voter (ResourcePermissionVoter, or an application
     * voter that overrides it) is the only judge, exactly like the create page (DEC-049). The role returned by
     * canCreate() is therefore never asked here, and a false is not a denial by itself.
     */
    #[DataProvider('provideCanCreateValues')]
    public function testTheVoterIsTheOnlyJudgeOfCanCreate(bool|string $canCreate): void
    {
        $calls = [];

        $reason = (new InlineCreateAccess($this->security($calls, true), new ResourceRegistry([])))
            ->denialReason($this->resourceWithCanCreate($canCreate));

        self::assertNull($reason);
        self::assertSame(['LUMINE_ADMIN_CREATE'], array_column($calls, 'attribute'));
    }

    /**
     * @return iterable<string, array{bool|string}>
     */
    public static function provideCanCreateValues(): iterable
    {
        yield 'role string' => ['ROLE_INLINE_CREATE_TAG'];
        yield 'false' => [false];
    }

    /**
     * Pinning test: the denial message is the create page's (AdminController::denyResourcePermission()), and the
     * chain stops at the voter.
     */
    public function testAVoterDenialNamesThePermissionAndTheResource(): void
    {
        $calls = [];

        $reason = (new InlineCreateAccess($this->security($calls, false), new ResourceRegistry([])))
            ->denialReason($this->resourceWithCanCreate(true));

        self::assertSame('Access denied for admin permission "LUMINE_ADMIN_CREATE" on resource "category".', $reason);
        self::assertSame(['LUMINE_ADMIN_CREATE'], array_column($calls, 'attribute'));
        self::assertInstanceOf(AdminAuthorizationSubject::class, $calls[0]['subject']);
    }

    private function access(): InlineCreateAccess
    {
        return new InlineCreateAccess($this->createMock(Security::class), new ResourceRegistry([]));
    }

    /**
     * Its create action has no required role and no condition, so only the voter and canCreate() can be at play.
     */
    private function resourceWithCanCreate(bool|string $canCreate): AbstractResource
    {
        return new class($canCreate) extends AbstractResource {
            public function __construct(private readonly bool|string $canCreate)
            {
                parent::__construct();
            }

            public function getEntityClass(): string { return Category::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make([CreateAction::make()]); }
            public function canCreate(): bool|string|object { return $this->canCreate; }
        };
    }

    /**
     * Answers $createGranted for LUMINE_ADMIN_CREATE, denies every other attribute, and records every isGranted() call.
     *
     * @param list<array{attribute: mixed, subject: mixed}> $calls
     */
    private function security(array &$calls, bool $createGranted): Security
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturnCallback(
            static function (mixed $attribute, mixed $subject = null) use (&$calls, $createGranted): bool {
                $calls[] = ['attribute' => $attribute, 'subject' => $subject];

                return $attribute === 'LUMINE_ADMIN_CREATE' && $createGranted;
            },
        );

        return $security;
    }
}
