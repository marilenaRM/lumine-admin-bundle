<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Security;

use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\TextField;
use LumineAdmin\Registry\ResourceRegistry;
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

    private function access(): InlineCreateAccess
    {
        return new InlineCreateAccess($this->createMock(Security::class), new ResourceRegistry([]));
    }
}
