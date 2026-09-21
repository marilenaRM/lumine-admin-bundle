<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Integration;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Component\ResourceListComponent;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\SelectFilter;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ResourceListEnumSelectChoicesTest extends TestCase
{
    public function testEnumSelectFilterOptionsAreTranslatedThenLabelledThenNamed(): void
    {
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => 'translated:' . $id);

        $component = new ResourceListComponent(
            new ResourceRegistry([new EnumSelectChoicesResource()]),
            null,
            $this->createStub(DataProviderInterface::class),
            $this->createStub(PropertyAccessorInterface::class),
            $this->createStub(UrlGeneratorInterface::class),
            $this->createStub(Security::class),
            $translator,
            ['guard_role' => 'ROLE_ADMIN'],
        );
        $component->resourceSlug = 'enum-select-choices';

        self::assertSame([
            'translatable' => ['active' => 'translated:status.active', 'on_hold' => 'translated:status.on_hold'],
            'labelled' => ['active' => 'Actif', 'on_hold' => 'En pause'],
            'plain' => ['active' => 'Active', 'on_hold' => 'OnHold'],
        ], $component->getSelectFilterChoicesMap());
    }
}

#[AsAdminResource(slug: 'enum-select-choices', label: 'Enum select choices')]
final class EnumSelectChoicesResource extends AbstractResource
{
    public function getEntityClass(): string { return \stdClass::class; }
    public function configureFields(): FieldCollection { return FieldCollection::make(); }
    public function configureActions(): ActionCollection { return ActionCollection::make(); }

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make([
            SelectFilter::make('translatable')->options(EnumSelectChoicesTranslatableStatus::class),
            SelectFilter::make('labelled')->options(EnumSelectChoicesLabelledStatus::class),
            SelectFilter::make('plain')->options(EnumSelectChoicesPlainStatus::class),
        ]);
    }
}

enum EnumSelectChoicesTranslatableStatus: string implements TranslatableInterface
{
    case Active = 'active';
    case OnHold = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::OnHold => 'En pause',
        };
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, [], null, $locale);
    }
}

enum EnumSelectChoicesLabelledStatus: string
{
    case Active = 'active';
    case OnHold = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::OnHold => 'En pause',
        };
    }
}

enum EnumSelectChoicesPlainStatus: string
{
    case Active = 'active';
    case OnHold = 'on_hold';
}
