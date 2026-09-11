<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\DataProvider\GenericDataQuery;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\EnumField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Admin\Showcase\ShowcaseFeature;
use LumineAdmin\Tests\Application\Task\Task;
use LumineAdmin\Tests\Application\Task\TaskStatus;

/**
 * Admin resource for Task records — the write-path counterpart of the read-only
 * WeatherResource.
 *
 * WeatherResource demonstrates that the list, filters, export and show pages are
 * ORM-agnostic, but it cannot demonstrate writes: its DTO is readonly and its
 * provider's dataset dies with the request. This resource exists to prove the
 * other half of the claim in docs/public-api.md — that create, edit and delete
 * really do work through DataProviderInterface without doctrine/orm — with
 * TaskDataProvider assigning identifiers in persist() and keeping its store in
 * process state so a write survives to the next request.
 *
 * Fields are scalar/enum only: RelationField renders a Doctrine EntityType, so
 * it cannot appear in a non-Doctrine resource's form.
 *
 * @see \LumineAdmin\Tests\Application\Task\TaskDataProvider
 * @see \LumineAdmin\Tests\Functional\TaskResourceCrudTest
 */
#[AsAdminResource(label: 'Tasks', icon: 'tabler:checkbox', order: 91, slug: 'task')]
final class TaskResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Task::class;
    }

    public function getShowcasedFeatures(): array
    {
        return ShowcaseFeature::descriptors(
            ShowcaseFeature::WritableDataProvider,
        );
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('title')
                ->setLabel('Title')
                ->setSortable()
                ->setSearchable(),
            BooleanField::make('urgent')
                ->setLabel('Urgent'),
            EnumField::forEnum('status', TaskStatus::class)
                ->setLabel('Status')
                ->setSortable(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            ShowAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    /**
     * Counts through the data provider with a neutral GenericDataQuery, so no
     * Doctrine metadata is needed — same reason as WeatherResource.
     */
    public function countDataCollection(): int
    {
        return $this->dataProvider?->countCollection(new GenericDataQuery(Task::class)) ?? 0;
    }

    public function getEntityIdentifier(object $entity): string|int
    {
        if (!$entity instanceof Task) {
            throw new \InvalidArgumentException(sprintf('Expected %s, got %s.', Task::class, $entity::class));
        }

        return $entity->getId() ?? throw new \LogicException('Task has no identifier yet — persist() must assign one.');
    }
}
