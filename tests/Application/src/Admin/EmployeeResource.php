<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Admin;

use LumineAdmin\Tests\Application\Admin\Showcase\ShowcaseFeature;
use LumineAdmin\Tests\Application\Entity\Department;
use LumineAdmin\Tests\Application\Entity\Employee;
use Doctrine\ORM\QueryBuilder;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ShowAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\DateField;
use LumineAdmin\Field\EmailField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\MoneyField;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Field\Section;
use LumineAdmin\Field\TextField;
use LumineAdmin\Filter\BooleanFilter;
use LumineAdmin\Filter\EntityFilter;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\TableTab\TableTab;
use LumineAdmin\TableTab\TableTabCollection;
use Symfony\Component\ExpressionLanguage\Expression;

#[AsAdminResource(label: 'resource.employee.label', icon: 'users', order: 21)]
final class EmployeeResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return Employee::class;
    }

    public function getShowcasedFeatures(): array
    {
        return ShowcaseFeature::descriptors(
            ShowcaseFeature::FormTabs,
            ShowcaseFeature::TableSummary,
            ShowcaseFeature::Copyable,
            ShowcaseFeature::Filters,
            ShowcaseFeature::TableTabs,
            ShowcaseFeature::GlobalSearch,
            ShowcaseFeature::FieldPermissions,
        );
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            Section::make('employee.section.contact')
                ->withDescription('employee.section.contact_description')
                ->withColumns(2)
                ->withFields([
                    TextField::make('firstName')
                        ->setSortable()
                        ->setSearchable()
                        ->required(),
                    TextField::make('lastName')
                        ->setSortable()
                        ->setSearchable()
                        ->required(),
                    EmailField::make('email')
                        ->copyable()
                        ->required(),
                ]),
            Section::make('employee.section.employment')
                ->withDescription('employee.section.employment_description')
                ->withColumns(2)
                ->withFields([
                    RelationField::forEntity('department', Department::class, 'name'),
                    DateField::make('hireDate')
                        ->setSortable()
                        ->required()
                        ->setPermission(new Expression("is_granted('ROLE_HR') or is_granted('ROLE_ADMIN')")),
                    MoneyField::make('salary')
                        ->required()
                        ->summarize('sum')
                        ->setPermission('ROLE_HR'),
                    BooleanField::make('isActive')
                        ->withSwitch()
                        ->withHelp('employee.field.is_active_help'),
                ]),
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

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make([
            BooleanFilter::make('isActive'),
            EntityFilter::make('department'),
        ]);
    }

    public function configureTableTabs(): TableTabCollection
    {
        return TableTabCollection::make([
            TableTab::make('all', 'table_tab.all'),
            TableTab::make('active', 'employee.tab_scope.active')
                ->withQuery(static function (QueryBuilder $qb): void {
                    $qb->andWhere($qb->getRootAliases()[0] . '.isActive = :tab_active')
                       ->setParameter('tab_active', true);
                })
                ->withBadge(),
            TableTab::make('inactive', 'employee.tab_scope.inactive')
                ->withQuery(static function (QueryBuilder $qb): void {
                    $qb->andWhere($qb->getRootAliases()[0] . '.isActive = :tab_inactive')
                       ->setParameter('tab_inactive', false);
                }),
        ]);
    }

    public function isGloballySearchable(): bool
    {
        return true;
    }

    public function configureGlobalSearchFields(): array
    {
        return ['firstName', 'lastName', 'email'];
    }
}
