<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Showcase;

use LumineAdmin\Tests\Application\Entity\Product;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Showcase products', slug: 'showcase-product')]
final class ShowcaseProductResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Product::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setSearchable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make();
    }

    public function getShowcasedFeatures(): array
    {
        return [
            ['key' => 'text_field', 'label' => 'Text field', 'doc' => 'https://example.test/docs/fields/text'],
            ['key' => 'searchable', 'label' => 'Searchable column'],
        ];
    }
}
