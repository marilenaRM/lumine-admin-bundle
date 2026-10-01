# LumineAdminBundle

[![CI](https://github.com/marilenaRM/lumine-admin-bundle/actions/workflows/ci.yml/badge.svg)](https://github.com/marilenaRM/lumine-admin-bundle/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.3-8892BF)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-6.4%7C7.x%7C8.x-000000)](https://symfony.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Modern Symfony admin panel — auto-generated CRUD from annotated Resource classes.

**CRUD auto-generated · Live search · Sidebar · Tailwind CSS v4 · Symfony UX · Chart.js dashboard**

---

## Quick Start (5 min)

### 1. Install

```bash
composer require marilenarm/lumine-admin-bundle
```

The bundle package requires Symfony and Symfony UX LiveComponent. Doctrine ORM is optional but required for the built-in Doctrine data providers and query features. The admin UI templates also expect these packages in the consuming application:

```bash
composer require symfony/asset symfony/asset-mapper symfony/ux-live-component symfonycasts/tailwind-bundle
```

For chart widgets, install Chart.js in your importmap:

```bash
php bin/console importmap:require chart.js
```

Modal actions load their forms through Turbo Frames. Keep Turbo in your frontend entrypoint:

```bash
php bin/console importmap:require @hotwired/turbo
```

```js
import '@hotwired/turbo';
```

Excel `.xlsx` export is optional:

```bash
composer require phpoffice/phpspreadsheet
```

> **With Symfony Flex** — `config/packages/lumine_admin.yaml` and `config/routes/lumine_admin.yaml` are generated automatically. Skip to step 4.
> Contrib recipes require `"allow-contrib": true` — run `composer config extra.symfony.allow-contrib true` if files are not generated.

### 2. Register routes (without Flex)

```yaml
# config/routes/lumine_admin.yaml
lumine_admin:
    resource: '@LumineAdminBundle/config/routes.yaml'
```

### 3. Configure (without Flex)

```yaml
# config/packages/lumine_admin.yaml
lumine_admin:
    title: 'My Administration'
    route_prefix: '/admin'
    primary_color: 'indigo'
    security:
        guard_role: 'ROLE_ADMIN'
        logout_route: 'app_logout'
```

This is a subset of the available keys. The bundle also exposes `dark_mode`,
`showcase_features`, `locales`, `rtl_locales`, `events`, `impersonation` and
`audit_log` — every key, type and default is listed in the
[Configuration reference](docs/configuration.md).

### 4. Add Tailwind sources

```css
/* assets/styles/app.css */
@import "tailwindcss" theme(static);
@source "../vendor/marilenarm/lumine-admin-bundle/templates/**/*.twig";

@theme {
    /* Declares the semantic utilities overridden by primary_color at runtime. */
    --color-primary-50: var(--color-indigo-50);
    --color-primary-100: var(--color-indigo-100);
    --color-primary-200: var(--color-indigo-200);
    --color-primary-300: var(--color-indigo-300);
    --color-primary-400: var(--color-indigo-400);
    --color-primary-500: var(--color-indigo-500);
    --color-primary-600: var(--color-indigo-600);
    --color-primary-700: var(--color-indigo-700);
    --color-primary-800: var(--color-indigo-800);
    --color-primary-900: var(--color-indigo-900);
    --color-primary-950: var(--color-indigo-950);
}
```

`theme(static)` keeps the Tailwind palettes available so the bundle can switch the
`primary-*` utilities at runtime from `lumine_admin.primary_color`.

```bash
php bin/console tailwind:build
```

### 5. Create your first Resource

```bash
php bin/console make:admin:resource Product
```

Or manually:

```php
// src/Admin/ProductResource.php
#[AsAdminResource(label: 'Products', icon: 'shopping-bag', order: 1)]
final class ProductResource extends AbstractResource
{
    public function getEntityClass(): string { return Product::class; }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setSortable()->setSearchable(),
            NumberField::make('price')->setLabel('Price (€)'),
            BooleanField::make('inStock')->setLabel('In stock'),
            DateTimeField::make('createdAt')->setSortable()->hideOnForm(),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            CreateAction::make(),
            EditAction::make(),
            DeleteAction::make()->requireRole('ROLE_SUPER_ADMIN'),
        ]);
    }
}
```

### 6. Enable autodiscovery

```yaml
# config/services.yaml
App\Admin\:
    resource: '../src/Admin/'
    autoconfigure: true
    autowire: true
```

Open **`/admin`** — done.

---

## Features

| Feature | Details |
|---|---|
| CRUD | Auto-generated list, create, edit, delete, show |
| Data source | Doctrine entities by default, or any DTO / non-Doctrine class served through a custom `DataProviderInterface` (routed automatically per resource). See [DTO and non-Doctrine backends](docs/resources.md#dto-and-non-doctrine-backends) |
| Live search | Debounced AJAX via Symfony UX LiveComponent |
| Sorting, columns & pagination | Column sort, per-resource page size, resource-scoped toggleable column preferences |
| Fields | TextField, EmailField, TextareaField, UrlField, TelephoneField, NumberField, MoneyField, PercentField, BooleanField, DateTimeField, ChoiceField, EnumField, RelationField, OneToManyField, CollectionField, FileField, ImageField, RichTextField, ColorField, PasswordField, TagsField, RangeField, SlugField, KeyValueField, HiddenField, IdField |
| Infolists | Dedicated read-only detail layouts with sections, text, badges, icons, images, media, rich text, key/value data and repeatable/table entries |
| Form layout | `Section`, `Tabs`, `Wizard` — grouped forms with validation-aware navigation and URL-hash persistence |
| Actions | CreateAction, EditAction, DeleteAction, ShowAction, ExportAction, ImportAction + per-action role |
| Bulk actions | BulkDeleteAction + custom BulkAction(callable) — checkboxes, select-all, bar with CSRF protection |
| Row actions | RowAction(route + params callable) — custom buttons per row linking to any route |
| Modal actions | ModalAction(form + callable) — row-level modal forms with CSRF protection |
| Column filters | TextFilter, BooleanFilter, DateRangeFilter, NumberRangeFilter, EntityFilter, SelectFilter and an opt-in QueryBuilderFilter with whitelisted AND/OR rules — URL-persisted via LiveComponent |
| Global search | Cross-resource LiveComponent search via `isGloballySearchable()` and `configureGlobalSearchFields()` |
| Dashboard and list metrics | StatsCard, PieChart, LineChart, BarChart, shared dashboard filters, table widgets, service-injected custom widgets (class-string DI), multiple dashboards per domain, and filter-aware resource list cards |
| Relations | RelationField and relation managers for related-record CRUD from a detail page |
| Navigation | `configureNavigation()` — group sidebar resources via `NavigationGroup`, add external links via `NavigationLink`, insert dividers via `NavigationSeparator`; `setBadge(callable)` adds a live counter badge on any resource link |
| Maker | `make:admin:resource` — interactive, autocomplete entity names |
| Dark mode | Toggle in navbar, persisted to `localStorage` |
| i18n | 20 locales bundled, including right-to-left Arabic — see [shipped locales](docs/configuration.md#locales-shipped-with-the-bundle) |
| Export | CSV export (built-in); Excel `.xlsx` export when `phpoffice/phpspreadsheet` is installed — active filters applied, formula-injection safe |
| Soft delete | Implement `SoftDeletableInterface` (or add a `deletedAt` property) — delete moves entities to trash, "Show deleted" toggle in list, Restore button per row |
| Security | Global guard, prioritized Symfony voters for resources/records, per-action role override |

---

## Requirements

Bundle package:

- PHP 8.3+
- Symfony 6.4 | 7.x | 8.x
- Doctrine ORM 2.17+ | 3.x _(optional — required for Doctrine data providers and built-in query features)_
- `symfony/ux-live-component`

Consuming application UI integration:

- `symfony/asset-mapper` + `symfony/asset`
- `symfonycasts/tailwind-bundle`
- `@hotwired/turbo` in importmap — required for modal actions and the inline create form (`<turbo-frame>`)
- Chart.js in importmap for chart widgets

Optional:

- `phpoffice/phpspreadsheet` for Excel `.xlsx` export, declared as a Composer suggestion

---

## Documentation

- [Field reference](docs/fields.md)
- [Infolist reference](docs/infolists.md)
- [Resource reference](docs/resources.md)
- [Action reference](docs/actions.md)
- [Filter reference](docs/filters.md)
- [Layout reference](docs/layouts.md)
- [Relation reference](docs/relations.md)
- [Dashboard reference](docs/dashboard.md)
- [Custom page reference](docs/pages.md)
- [Security reference](docs/security.md)
- [Configuration reference](docs/configuration.md)
- [Demo coverage matrix](https://github.com/marilenaRM/lumine-admin-app/blob/main/docs/demo-coverage.md) (in the demo app repo)
- [Public API and BC policy](docs/public-api.md)
- [Examples](examples/)
- [CHANGELOG](CHANGELOG.md)
- [Contributing](CONTRIBUTING.md)

---

## Local development (Docker)

The bundle ships a self-contained test application under `tests/Application/`,
so the suite runs on its own — no external demo app required.

```bash
make install    # build image + start containers + composer install + importmap:install
make test       # prepare the test database and run the PHPUnit suite
make phpstan    # static analysis (PHPStan level 0)
make test-js    # Vitest suite for the Stimulus controllers
make sh         # shell into the PHP container
```

Looking for the running showcase — dashboards, CRUD screens and demo data at
`http://localhost:8081`? That lives in the companion **demo application**
repository, which consumes this bundle through a Composer path repository.

The container runs under your host UID, see CONTRIBUTING.md for migrating an
older checkout.

See [CONTRIBUTING.md](CONTRIBUTING.md) for the full contributor workflow.

---

## License

MIT — see [LICENSE](LICENSE).
