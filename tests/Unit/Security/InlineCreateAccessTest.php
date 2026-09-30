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
     * The role check on canCreate() is unreachable through the real ResourcePermissionVoter (see the functional
     * matrix of InlineCreateButtonTest): it only matters when another voter grants LUMINE_ADMIN_CREATE, so it is pinned here.
     */
    public function testDeniesWhenTheCanCreateRoleIsNotGranted(): void
    {
        $calls = [];
        $resource = $this->resourceWithCanCreateRole();

        $reason = (new InlineCreateAccess($this->security($calls, false), new ResourceRegistry([])))->denialReason($resource);

        self::assertSame('Access denied: the role "ROLE_INLINE_CREATE_TAG" is required to create resource "category".', $reason);
        self::assertSame(['LUMINE_ADMIN_CREATE', 'ROLE_INLINE_CREATE_TAG'], array_column($calls, 'attribute'));
        self::assertInstanceOf(AdminAuthorizationSubject::class, $calls[0]['subject']);
        self::assertSame($resource, $calls[0]['subject']->resource);
    }

    /**
     * Positive twin of the test above (the role check is unreachable through the real voter, see the functional matrix):
     * proves the rest of the chain passes, so the sibling's denial can only come from the canCreate() role branch.
     */
    public function testAllowsWhenTheCanCreateRoleIsGranted(): void
    {
        $calls = [];
        $resource = $this->resourceWithCanCreateRole();

        $reason = (new InlineCreateAccess($this->security($calls, true), new ResourceRegistry([])))->denialReason($resource);

        self::assertNull($reason);
        self::assertSame(['LUMINE_ADMIN_CREATE', 'ROLE_INLINE_CREATE_TAG'], array_column($calls, 'attribute'));
        self::assertInstanceOf(AdminAuthorizationSubject::class, $calls[0]['subject']);
        self::assertSame($resource, $calls[0]['subject']->resource);
    }

    private function access(): InlineCreateAccess
    {
        return new InlineCreateAccess($this->createMock(Security::class), new ResourceRegistry([]));
    }

    /**
     * Its create action has no required role, so only the canCreate() role branch can produce the role denial.
     */
    private function resourceWithCanCreateRole(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return Category::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make([CreateAction::make()]); }
            public function canCreate(): bool|string|object { return 'ROLE_INLINE_CREATE_TAG'; }
        };
    }

    /**
     * Grants LUMINE_ADMIN_CREATE, answers $roleGranted for the role, and records every isGranted() call.
     *
     * @param list<array{attribute: mixed, subject: mixed}> $calls
     */
    private function security(array &$calls, bool $roleGranted): Security
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturnCallback(
            static function (mixed $attribute, mixed $subject = null) use (&$calls, $roleGranted): bool {
                $calls[] = ['attribute' => $attribute, 'subject' => $subject];

                return match ($attribute) {
                    'LUMINE_ADMIN_CREATE' => true,
                    'ROLE_INLINE_CREATE_TAG' => $roleGranted,
                    default => false,
                };
            },
        );

        return $security;
    }
}
