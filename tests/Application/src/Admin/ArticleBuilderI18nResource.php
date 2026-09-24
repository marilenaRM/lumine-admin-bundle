<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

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

/**
 * Regression fixture for BKL-338: a resource that overrides the form's
 * translation_domain via configureFormOptions() (BuilderField block labels
 * and withHelp() text must respect it, like form_label() does), and
 * declares two block types (the type menu, unreachable from
 * ArticleBuilderResource's single-type fixture).
 */
#[AsAdminResource(label: 'Builder Articles I18N', slug: 'article-builder-i18n')]
final class ArticleBuilderI18nResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Article::class;
    }

    public function configureFormOptions(string $operation): array
    {
        return match ($operation) {
            'edit' => ['translation_domain' => 'article_builder_i18n'],
            default => [],
        };
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')
                ->setLabel('Title')
                ->withHelp('article_builder_i18n.help.title'),
            BuilderField::make('content')
                ->addBlock(
                    BuilderBlockDefinition::make('text', 'article_builder_i18n.block.text', TextBlockType::class)
                )
                ->addBlock(
                    BuilderBlockDefinition::make('quote', 'article_builder_i18n.block.quote', TextBlockType::class)
                )
                ->setLabel('Content')
                ->withHelp('article_builder_i18n.help.content'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            EditAction::make(),
        ]);
    }
}
