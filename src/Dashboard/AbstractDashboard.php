<?php

declare(strict_types=1);

namespace LumineAdmin\Dashboard;

use LumineAdmin\Attribute\AsDashboard;
use LumineAdmin\Dashboard\Filter\DashboardFilter;
use LumineAdmin\Dashboard\Widget\WidgetInterface;
use LumineAdmin\Navigation\NavigationItemInterface;

abstract class AbstractDashboard
{
    /**
     * @return array<WidgetInterface|class-string<WidgetInterface>>
     */
    abstract public function configureWidgets(): array;

    /**
     * Returns navigation items rendered in the sidebar.
     *
     * Only consulted for the **default** dashboard: the one returned by
     * DashboardRegistry::get() (the first with isDefault():true, or the
     * first registered dashboard otherwise). A non-default dashboard's
     * configureNavigation() is never read for the sidebar, even while that
     * dashboard's own page is being viewed. When two or more dashboards are
     * registered, an automatic "Dashboards" section already links every
     * dashboard the current user may access, so a non-default dashboard
     * remains reachable without this method. A NavigationDashboard item
     * returned here places an additional link inside the default
     * dashboard's own navigation, which may duplicate that section.
     *
     * @return NavigationItemInterface[]
     */
    public function configureNavigation(): array
    {
        return [];
    }

    public function getTitle(): string
    {
        return 'nav.dashboard';
    }

    public function getSubtitle(): string
    {
        return 'dashboard.subtitle';
    }

    /** @return DashboardFilter[] */
    public function configureFilters(): array
    {
        return [];
    }

    /**
     * Bundle capabilities this dashboard demonstrates.
     *
     * Each descriptor is an associative array:
     *   - key:   stable identifier for the feature
     *   - label: translatable label (translation key or literal text)
     *   - doc:   optional URL to the related documentation page
     *
     * Returning an empty list (the default) renders no showcase callout, so the
     * hook is fully backward compatible.
     *
     * @return list<array{key: string, label: string, doc?: string}>
     */
    public function getShowcasedFeatures(): array
    {
        return [];
    }

    final public function getDashboardAttribute(): ?AsDashboard
    {
        $reflection = new \ReflectionClass($this);
        $attributes = $reflection->getAttributes(AsDashboard::class);

        if ($attributes === []) {
            return null;
        }

        return $attributes[0]->newInstance();
    }

    final public function getSlug(): string
    {
        return $this->getDashboardAttribute()?->slug ?? '';
    }

    final public function getLabel(): string
    {
        return $this->getDashboardAttribute()?->label ?? '';
    }

    final public function getIcon(): string
    {
        return $this->getDashboardAttribute()?->icon ?? 'heroicons:squares-2x2';
    }

    final public function getRequiredRole(): ?string
    {
        return $this->getDashboardAttribute()?->requiredRole;
    }

    final public function isDefault(): bool
    {
        return $this->getDashboardAttribute()?->default ?? false;
    }
}
