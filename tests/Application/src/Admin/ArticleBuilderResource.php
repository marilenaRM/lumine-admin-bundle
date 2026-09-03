<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

use LumineAdmin\Tests\Application\Admin\Showcase\ShowcaseFeature;
use LumineAdmin\Tests\Application\Entity\Article;
use LumineAdmin\Tests\Application\Form\TextBlockType;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BuilderBlockDefinition;
use LumineAdmin\Field\BuilderField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Builder Articles', slug: 'article-builder')]
final class ArticleBuilderResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function getShowcasedFeatures(): array
    {
        return ShowcaseFeature::descriptors(
            ShowcaseFeature::BuilderField,
        );
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')->setLabel('Title'),
            BuilderField::make('content')
                ->addBlock(
                    BuilderBlockDefinition::make('text', 'Text block', TextBlockType::class)
                )
                ->setLabel('Content')
                ->hideOnIndex(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            EditAction::make(),
        ]);
    }
}
