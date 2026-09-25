---
title: Navigation
description: Customise the sidebar with groups, external links, separators, and counter badges.
---

## Overview

By default, all resources are displayed as a flat list in the sidebar, ordered by their `order` attribute. Override `configureNavigation()` in your dashboard to customise the structure. Only the default dashboard's `configureNavigation()` is read for the sidebar.

## Navigation items

Four item types are available:

| Type | Description |
|---|---|
| `NavigationGroup` | Groups resources under a labelled section header |
| `NavigationLink` | External link, opens in a new tab |
| `NavigationDashboard` | Type-safe link to another dashboard |
| `NavigationSeparator` | Horizontal divider line |

## NavigationGroup

```php
use LumineAdmin\Navigation\NavigationGroup;

NavigationGroup::make('Catalogue')
    ->setIcon('package')
    ->add(ProductResource::class)
    ->add(CategoryResource::class)
```

Resources not added to any group are automatically rendered at the bottom as an unlabelled group.

## NavigationLink

```php
use LumineAdmin\Navigation\NavigationLink;

NavigationLink::make('Documentation', 'https://marilenarm.github.io/lumine-admin-bundle')
```

Renders an external link in the sidebar, opening in a new tab.

## NavigationDashboard

```php
use LumineAdmin\Navigation\NavigationDashboard;

NavigationDashboard::make(SalesDashboard::class, 'Sales')
```

Renders a type-safe link to another dashboard, referenced by class name instead of a hardcoded URL. When two or more dashboards are registered, an automatic "Dashboards" section already links every dashboard the current user may access, so a non-default dashboard stays reachable without any extra configuration — `NavigationDashboard` is a separate, additional link placed inside the default dashboard's own navigation, and may duplicate that automatic section. It is filtered by its own `setPermission()` and, like the automatic section, by the target dashboard's own required role.

## NavigationSeparator

```php
use LumineAdmin\Navigation\NavigationSeparator;

NavigationSeparator::make()
```

Inserts a horizontal divider line between sidebar items.

## Full example

```php
// src/Admin/AppDashboard.php
use LumineAdmin\Dashboard\AbstractDashboard;
use LumineAdmin\Navigation\NavigationGroup;
use LumineAdmin\Navigation\NavigationLink;
use LumineAdmin\Navigation\NavigationSeparator;

final class AppDashboard extends AbstractDashboard
{
    public function configureNavigation(): array
    {
        return [
            NavigationGroup::make('Catalogue')
                ->setIcon('package')
                ->add(ProductResource::class)
                ->add(CategoryResource::class),
            NavigationGroup::make('Users')
                ->setIcon('users')
                ->add(UserResource::class),
            NavigationSeparator::make(),
            NavigationLink::make('Documentation', 'https://marilenarm.github.io/lumine-admin-bundle'),
        ];
    }
}
```

---

## Counter badges

Add a live counter badge on any resource link by calling `setBadge()` in the resource constructor:

```php
use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Resource\AbstractResource;

final class OrderResource extends AbstractResource
{
    public function __construct()
    {
        parent::__construct();
        $this->setBadge(
            fn (EntityManagerInterface $em) => $em->getRepository(Order::class)->count(['status' => 'pending'])
        );
    }
}
```

The badge is:
- Resolved on every page load.
- Hidden when the count is `0`.
- Silently omitted if the callback throws an exception.
- Cached for the duration of the HTTP request (called at most once per request).
