# Action Reference

For the public API and backward compatibility contract, see the [Public API and BC policy](public-api.md).

Actions declare which operations are available for a resource. Primary actions are configured with `configureActions()`, while bulk, row and modal actions use dedicated hooks on the resource.

```php
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ExportAction;
use LumineAdmin\Action\ImportAction;
use LumineAdmin\Action\ShowAction;

public function configureActions(): ActionCollection
{
    return ActionCollection::make([
        CreateAction::make(),
        ShowAction::make(),
        EditAction::make(),
        DeleteAction::make(),
        ExportAction::make()->withFormats(['csv', 'xlsx']),
        ImportAction::make()
            ->withColumns(['name', 'email'])
            ->withHandler($handler),
    ]);
}
```

Configured actions are stored by their action name. If two actions with the same name are added to the same collection, the later one replaces the earlier one.

## Common Action API

`CreateAction`, `ShowAction`, `EditAction`, `DeleteAction`, `ReplicateAction`, `ExportAction` and `ImportAction` are created with `::make()`.

`ExportAction` and `ImportAction` also accept `withLabel(string $label)`, which replaces the label of the import button and of the CSV export button; the Excel export button keeps its bundle label. A custom label is passed through `|trans` without a forced translation domain: pass a translation key to resolve it in your application's default domain, or a plain string to display it as-is. Without `withLabel()`, the buttons use the bundle's own labels from the `LumineAdminBundle` domain. `hasLabelOverride()` returns `true` once `withLabel()` has been called; a template that overrides `@LumineAdmin/resource/list.html.twig` or `@LumineAdmin/components/ResourceList.html.twig` uses it to pick the same domain. The CSV export button of the list component needs the second form, because its default text is `action.export_csv` rather than the action's own default label `action.export`:

```twig
{# import buttons, and the CSV export button of resource/list.html.twig #}
{{ action.label|trans({}, action.hasLabelOverride() ? null : 'LumineAdminBundle') }}

{# CSV export button of components/ResourceList.html.twig #}
{{ exportAction.hasLabelOverride() ? exportAction.label|trans : 'action.export_csv'|trans({}, 'LumineAdminBundle') }}
```

Primary, row, modal and built-in bulk actions share role, visibility, disabled-state and confirmation configuration:

```php
ModalAction::make('ship')
    ->requireRole('ROLE_MANAGER')
    ->visibleWhen(fn (Order $order): bool => $order->canShip())
    ->disabledWhen(fn (Order $order): bool => $order->isLocked())
    ->requiresConfirmation();
```

`visibleWhen()` and `disabledWhen()` receive the current record for CRUD, row and modal actions, and the selected records for bulk actions. Page-level actions such as create, import and export receive `null`. Conditions are UI hints and server-enforced guards on bundle endpoints; a stale or forged request receives HTTP 403.

`ConditionalActionInterface` exposes this common contract without changing `ActionInterface` or `BulkActionInterface`, so existing custom implementations remain compatible.

For `CreateAction`, `ShowAction`, `EditAction` and `DeleteAction`, `requireRole()` is checked after the corresponding admin voter permission:

| Action | Resource permission | Record permission |
|---|---|---|
| `CreateAction` | `LUMINE_ADMIN_CREATE` | none |
| `ShowAction` | `LUMINE_ADMIN_VIEW` | same permission with the record |
| `EditAction` | `LUMINE_ADMIN_EDIT` | same permission with the record |
| `DeleteAction` | `LUMINE_ADMIN_DELETE` | same permission with the record |

`ReplicateAction` does not fit this table: it has no resource-level vote taken without a record. `requireRole()` runs first (before the CSRF check, the record lookup and `visibleWhen()`/`disabledWhen()`), and `LUMINE_ADMIN_REPLICATE` is voted exactly once, with the record, last among the replicate checks — see [`ReplicateAction`](#replicateaction) below. Since replication creates a record, it then also applies the Create row: `CreateAction` configured, `LUMINE_ADMIN_CREATE`, its `requireRole()` and its `visibleWhen()`/`disabledWhen()` with a `null` subject.

The global `lumine_admin.security.guard_role` is always checked before resource actions.

Every action extending `AbstractAction` also stores a placement and a color, but only `ExportAction` and `ImportAction` currently render anything different because of them:

```php
use LumineAdmin\Action\ActionPlacement;
use LumineAdmin\Action\ExportAction;

ExportAction::make()
    ->withPlacement(ActionPlacement::Header)
    ->withColor('primary')
```

`withPlacement(ActionPlacement $placement)` (`PlaceableActionInterface`) sets `ActionPlacement::List` (the default, rendered inline above the list table) or `ActionPlacement::Header` (rendered in the list page's header, next to the breadcrumb). `getPlacement()` returns the current value. Only `templates/resource/list.html.twig`'s `header_actions` block reads `action.placement`, and it only renders an `export` or `import` action found there — no other action name produces a header button. A header `export` or `import` honors `requireRole()`, `visibleWhen()` and `disabledWhen()` like its inline counterpart: `visibleWhen()` returning `false` removes the button, and `disabledWhen()` returning `true` renders it greyed out (`aria-disabled="true"`, no `href`); a direct request to the export or import URL answers 403 in both cases. `ActionPlacement::Header` therefore only affects `export` and `import`: on a `CreateAction` (and on every other action) it has no effect, the "New" button always renders inline and honors `visibleWhen()`/`disabledWhen()`. `withColor(string $color)` (`ColorableActionInterface`) sets the action's visual color, one of `'default'` (the default), `'primary'`, `'danger'`, `'success'` or `'warning'`; any other value throws `\InvalidArgumentException`. `getColor()` returns the current value. Color is only read for the `export` and `import` buttons, both inline in the list body (`templates/components/ResourceList.html.twig`) and in the header (`templates/resource/list.html.twig`); no other action's button uses it. `withPlacement()`/`withColor()` are only available on classes extending `AbstractAction`: `CreateAction`, `ShowAction`, `EditAction`, `DeleteAction`, `ForceDeleteAction`, `ReplicateAction`, `ExportAction`, `ImportAction` and `LinkAction`. `RowAction`, `ModalAction`, `BulkAction`, `BulkDeleteAction` and `BulkForceDeleteAction` do not extend it and have neither method.

## CRUD Actions

### `CreateAction`

Enables the `admin_resource_new` route and the "New" button on the list page.

```php
CreateAction::make()
```

The controller creates a new instance of the resource entity class, builds a form from fields visible on forms, persists the entity and redirects to the resource list after a valid submission.

### `ShowAction`

Enables the `admin_resource_show` route and detail links.

```php
ShowAction::make()
```

The detail view renders fields visible on detail. Relation managers configured by the resource are displayed from the detail page.

### `EditAction`

Enables the `admin_resource_edit` route and edit links.

```php
EditAction::make()
```

The edit form uses fields visible on forms. On valid submission, the data provider is flushed and the user is redirected to the resource list.

### `DeleteAction`

Enables the `admin_resource_delete` route and delete controls.

```php
DeleteAction::make()->requireRole('ROLE_SUPER_ADMIN')
```

Delete is submitted with `POST` and a CSRF token. For soft-deletable resources, deletion calls the resource soft-delete behavior; otherwise the entity is removed. The restore route uses `LUMINE_ADMIN_RESTORE` plus the same `DeleteAction` and `requireRole()` requirement.

### `ForceDeleteAction`

Enables the `admin_resource_force_delete` route (`POST /admin/{resourceSlug}/{id}/force-delete`), permanently removing an entity that bypasses the resource's soft delete.

```php
ForceDeleteAction::make()->requireRole('ROLE_SUPER_ADMIN')
```

Only applies to a soft-deletable resource, and only to a record that is already soft-deleted (`isEntityDeleted()`); otherwise the route answers 404. `LUMINE_ADMIN_FORCE_DELETE` is voted twice: once at resource level, without a record, before the CSRF check; once with the record, after the record lookup and `visibleWhen()`/`disabledWhen()`. The controller checks, in order: `lumine_admin.security.guard_role`; that the resource is soft-deletable (404 otherwise); that the `force_delete` action is configured for the resource (403 otherwise); `requireRole()`; the `LUMINE_ADMIN_FORCE_DELETE` permission at resource level (no record yet); the CSRF token (`force_delete.<slug>.<id>`); the record lookup and its soft-deleted state (404); `visibleWhen()`/`disabledWhen()`; and the `LUMINE_ADMIN_FORCE_DELETE` permission again, checked with the record. On success it flashes `flash.force_deleted` and redirects to the resource list.

### `ReplicateAction`

Enables the `admin_resource_replicate` route and the "Duplicate" button (`action.replicate`) on the edit page and the detail page.

```php
ReplicateAction::make()
```

Requires `doctrine/orm`: without an entity manager the route answers HTTP 501.

The controller checks, in order: `lumine_admin.security.guard_role`; that the `replicate` action is configured for the resource (403 otherwise); `requireRole()`; the CSRF token (`replicate.<slug>.<id>`, 403 on mismatch); the record lookup (404); `visibleWhen()`/`disabledWhen()` (403 when denied); the `LUMINE_ADMIN_REPLICATE` permission checked with the record; then the create checks: `CreateAction` configured, `LUMINE_ADMIN_CREATE` (`canCreate()`), `CreateAction::requireRole()`, and its `visibleWhen()`/`disabledWhen()` evaluated with a `null` subject (403 when any fails; a resource with `ReplicateAction` but no `CreateAction` cannot replicate). The Duplicate button on the edit and detail pages is hidden when these checks fail. Without `doctrine/orm`, the 501 answer comes only after them.

On success it dispatches `BeforeReplicate` (see [Configuration: events](configuration.md#events)) — a stopped `BeforeReplicate` redirects to the original's edit page without creating anything — then persists and flushes the clone, dispatches `AfterReplicate` (the clone now has its generated identifier), flashes `flash.replicated` and redirects to the clone's edit page.

**What the duplicate contains.** The clone is a PHP `clone` of the record: a shallow copy where every property is copied as-is, object-valued properties reference the same instances, and the entity's own `__clone()` runs if it defines one. Every identifier field is then set to `null`, so replication relies on a generated identifier.

Owning-side associations follow one rule per kind. `ManyToOne` is always kept, by reference: the clone points at the same related record as the original. An owning `ManyToMany` **links** the clone's own owning collection to the same related records — the clone gets its own collection (a new `ArrayCollection`), so clearing or editing it in a `BeforeReplicate` listener never affects the original's collection or its join rows (BKL-379); the related records' inverse collections are not updated in memory. An owning `OneToOne` follows the rule introduced by BKL-373 (DEC-043) only when its join column is actually **unique according to the mapping** — a single join column whose `unique` flag is true (set explicitly with `#[JoinColumn(unique: true)]`, or by Doctrine itself, unless the declaring class uses single-table inheritance, "STI"), or, for a composite (multi-column) join, a table-level `<field>_uniq` constraint that Doctrine adds instead of a per-column flag:

- **unlisted, nullable join column**: the clone's association is set to `null`.
- **listed in `configureReplicateFields()`** (nullable or not): the related record is **copied** — a new instance with a generated identifier, same scalar data, its own unlisted inverse associations reset, its own owning `OneToOne`s under this same rule — one level deep, no recursion into grandchildren. `configureReplicateFields()` now accepts an owning `OneToOne` name for this purpose; listing a `ManyToOne` or an owning `ManyToMany` has no effect.
- **unlisted, NOT NULL join column, holding a value**: replication is **refused** with a `\LogicException` naming the entity, the association and `configureReplicateFields()`, raised before `BeforeReplicate` and before any persist or flush — nothing is written.
- **join column not unique according to the mapping** (STI is the common case, since Doctrine skips adding the flag there by default — but an explicit `#[JoinColumn(unique: true)]` on an STI association still triggers the rule above): none of the above applies — the association is kept by reference, exactly like a `ManyToOne`, whether or not it is listed.

A copied owning-`OneToOne` target's own inverse back-pointer, if the association is bidirectional, is reset to `null` like any unlisted inverse association of a copied record.

Inverse-side associations (`OneToMany`, the inverse side of `ManyToMany`, the inverse side of `OneToOne`) not returned by `AbstractResource::configureReplicateFields()` are emptied: the controller assigns an empty `ArrayCollection` to a collection-valued one, and `null` to a single-valued one (an inverse `OneToOne`).

Listing an inverse-side association in `configureReplicateFields()` duplicates or links its related records, depending on the cardinality of its owning side:

- **`OneToMany`, or the inverse side of `OneToOne`** (the owning side is `ManyToOne` or `OneToOne`): each related record is **copied** — a new instance with a generated identifier, its own inverse associations reset the same way (one level deep, no recursion into grandchildren) — re-pointed at the clone through the owning field, and persisted alongside the clone. A copied record's own owning-side associations, other than that back-reference, follow the same rule as the root: `ManyToOne` kept by reference, an owning `ManyToMany` given its own collection holding the same related records (BKL-379), and an owning `OneToOne` whose join column is unique according to the mapping nulled if nullable or refused with a `\LogicException` if NOT NULL (kept by reference instead, like a `ManyToOne`, when the join column is not unique per the mapping) — it can never be listed, since a copied record cannot itself declare `configureReplicateFields()`.
- **The inverse side of `ManyToMany`**: the clone is **linked** to the *same* related records — added to each one's owning collection — without duplicating anything.

```php
public function configureReplicateFields(): array
{
    return ['items'];
}
```

Here, listing `items` (a `OneToMany`) gives the clone new `OrderItem` copies of the original's items, each pointing back at the clone; the original keeps its own items unchanged. No `__clone()` method or Doctrine cascade is needed on either side for this to happen.

## `ExportAction`

`ExportAction` displays export buttons on the list page.

```php
ExportAction::make() // CSV only

ExportAction::make()->withFormats(['csv', 'xlsx'])
```

Supported formats:

| Format | Availability | Route |
|---|---|---|
| `csv` | Built in | `admin_resource_export` |
| `xlsx` | Requires `phpoffice/phpspreadsheet` | `admin_resource_export?format=xlsx` |

CSV is the default export format. XLSX links are rendered only when PhpSpreadsheet is installed and the action allows `xlsx`. The export endpoint rejects formats that are not declared by `withFormats()`.

Install the optional dependency in the consuming application when Excel export is needed:

```bash
composer require phpoffice/phpspreadsheet
```

Exported data comes from the resource list fields and uses the active search, sort and filter query parameters. Values are rendered through the field renderer, stripped of HTML and written as strings. CSV and XLSX exports prefix values starting with `=`, `+`, `-` or `@` with a single quote to avoid spreadsheet formula injection. The generated filename uses the resource slug and current date.

Effective authorization for the export endpoint is the global guard role, a configured `ExportAction`, `LUMINE_ADMIN_EXPORT`, the action `requireRole()` when set, and an allowed format.

## `ImportAction`

`ImportAction` enables CSV import for a resource.

```php
use LumineAdmin\Action\ImportAction;
use LumineAdmin\DataProvider\DataProviderInterface;
use Symfony\Component\Translation\TranslatableMessage;

ImportAction::make()
    ->withColumns(['name', 'email', 'roles'])
    ->withChunkSize(100)
    ->withHandler(function (array $row, DataProviderInterface $provider): string|TranslatableMessage|null {
        if ($row['name'] === '' || $row['email'] === '') {
            return new TranslatableMessage('user.import.error.required_columns');
        }

        $user = new User();
        $user->setName($row['name']);
        $user->setEmail($row['email']);
        $provider->persist($user);

        return null;
    })
```

The import form accepts a CSV file and displays the expected columns configured with `withColumns()`.

CSV handling:

| Step | Behavior |
|---|---|
| Header row | The first CSV row is always read as the header. It is skipped when values are mapped by position, and used to select columns when `withColumnMapping()` is set. |
| Column mapping | Without `withColumnMapping()`, row values are mapped by position to `withColumns()`. With it, they are selected by header name: see [Mapping columns by CSV header](#mapping-columns-by-csv-header). |
| Short rows | Missing values are padded with empty strings. |
| Long rows | Extra values beyond configured columns are ignored. |
| Flush | The data provider is flushed every `withChunkSize()` successful rows and once at the end. |

The handler receives the mapped row and the data provider. It should persist or update entities itself. Return `null` for success, or return a string to record a line-level error. Existing string errors remain supported and are passed through the translator, falling back to the original string when no message exists.

For localizable errors, return Symfony's `TranslatableMessage`. It carries the application translation key, parameters and optional domain without translating before the request locale is resolved:

```php
return new TranslatableMessage('user.import.error.invalid_email', [
    '%email%' => $row['email'],
]);
```

The bundle stores the CSV line number separately and translates the final `Line N: message` wrapper in the `LumineAdminBundle` domain. Throwing an exception also records a line-level error; exception messages are displayed as-is unless the application translation catalogue contains a matching key.

Errors shown to the user include:

| Error source | Result |
|---|---|
| Missing handler, or neither `withColumns()` nor `withColumnMapping()` | `ImportAction is not properly configured...` |
| Invalid or missing uploaded file | `No valid file uploaded.` |
| Handler returns a string or `TranslatableMessage` | Localized `Line N: message` |
| Handler throws an exception | `Line N: exception message` |
| Batch flush fails | `Batch flush failed: message` |
| Final flush fails | `Final flush failed: message` |

Import requires the action to be configured. Authorization checks the global guard role, `LUMINE_ADMIN_IMPORT` and the action `requireRole()`.

### Mapping columns by CSV header

`withColumnMapping(array $mapping)` selects CSV columns by header name instead of by position. It suits files whose columns are reordered, carry extra columns, or use headers that differ from the keys your handler expects. `$mapping` is an `array<string, string>`: each key is a header exactly as written in the first row of the CSV, each value is the key under which that cell is passed to the handler in `$row`. The default is an empty array, which keeps the positional behavior of `withColumns()`; `getColumnMapping()` returns the configured array.

```php
ImportAction::make()
    ->withColumnMapping(['Nom' => 'name', 'Courriel' => 'email'])
    ->withHandler(function (array $row, DataProviderInterface $provider): ?string {
        $user = new User();
        $user->setName($row['name']);
        $user->setEmail($row['email']);
        $provider->persist($user);

        return null;
    })
```

With this file, the handler receives `['name' => 'Alice', 'email' => 'alice@example.com']` for the first data row; the `ExtraColumn` column is ignored:

```text
Nom,Courriel,ExtraColumn
Alice,alice@example.com,ignored
```

Rules:

- A non-empty mapping takes precedence over `withColumns()`: row values come only from the mapping, and `withColumns()` is no longer required. A handler is still required. When both are set, `withColumns()` only feeds the expected-columns hint of the import page; when only the mapping is set, that hint is not displayed.
- Headers are matched exactly: case and surrounding whitespace matter. A UTF-8 byte-order mark, which the bundle's own CSV export and Excel's "CSV UTF-8" format write at the start of the file, is not stripped: it becomes part of the first header, so a mapping key for the first column does not match such a file.
- A CSV column whose header is not a key of the mapping is ignored.
- A mapped header that is missing from the file is not reported: its key is simply absent from `$row`. Read optional keys defensively (`$row['email'] ?? null`) or return a line-level error from the handler.
- A row shorter than the header gives an empty string for the missing cells. Values are the strings read from the CSV.
- If two headers are mapped to the same key, the right-most column of the file wins.
- The bundle does not check the mapped keys against the entity. The handler decides what to do with `$row`.

## Bulk Actions

Bulk actions are configured separately from primary actions:

```php
use LumineAdmin\Action\BulkAction;
use LumineAdmin\Action\BulkActionCollection;
use LumineAdmin\Action\BulkDeleteAction;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Resource\AbstractResource;

public function configureBulkActions(): BulkActionCollection
{
    return BulkActionCollection::make([
        BulkDeleteAction::make(),
        BulkAction::make('publish', function (array $ids, DataProviderInterface $dataProvider, AbstractResource $resource): void {
            foreach ($ids as $id) {
                $article = $resource->findDataItem($id);
                if ($article instanceof Article) {
                    $article->publish();
                }
            }
        })
            ->setLabel('Publish')
            ->setIcon('check')
            ->requireRole('ROLE_EDITOR'),
    ]);
}
```

Bulk action forms submit to `admin_resource_bulk` with `POST`, selected IDs and a CSRF token. The controller checks the global guard role and the bulk action `requireRole()`, executes the action, flushes the entity manager and redirects to the resource list.

### `BulkDeleteAction`

`BulkDeleteAction` deletes selected records.

```php
BulkDeleteAction::make()->requireRole('ROLE_SUPER_ADMIN')
```

It resolves each selected id through the resource's `findDataItem()`. Soft-deletable resources are soft-deleted; other resources are removed. Missing IDs are ignored.

### `BulkForceDeleteAction`

`BulkForceDeleteAction` permanently removes the selected records of a soft-deletable resource.

```php
BulkForceDeleteAction::make()->requireRole('ROLE_SUPER_ADMIN')
```

It requires the `LUMINE_ADMIN_FORCE_DELETE` permission and honours the `force_delete` action's `requireRole()`. It is offered only while the list shows deleted records (Show deleted). The action itself skips any selected record its resource does not consider soft-deleted, so it never bypasses the trash — even when called directly, bypassing the controller's own filter. Over HTTP, a request against a resource that is not soft-deletable gets a 404 from the controller; called directly, the action throws `\LogicException`.

Both built-in bulk actions implement `BuiltInBulkActionInterface`, and their label is translated in the `LumineAdminBundle` domain. A custom `BulkAction` label is translated in the application's default domain instead, like other application-provided labels.

### Custom `BulkAction`

`BulkAction::make(string $name, ?callable $handler = null)` creates a custom bulk action. The existing constructor handler remains supported; `->handle($handler)` is the common fluent alternative. `requiresConfirmation()` routes the submit through the shared confirmation dialog while preserving selected IDs.

The handler receives:

| Argument | Type | Description |
|---|---|---|
| `$ids` | `array<string>` | Selected submitted identifiers, as rendered by the resource's `getEntityIdentifier()` (they are not necessarily primary keys). |
| `$dataProvider` | `DataProviderInterface` | The data provider used by the bundle. |
| `$resource` | `AbstractResource` | The resource the action belongs to. |

Resolve each id with `$resource->findDataItem($id)`, as the built-in bulk actions do. A handler may declare only the first two parameters: the third is passed anyway and ignored, so two-argument handlers written before this change keep working.

Use a stable, URL-safe action name because it becomes the `{action}` route parameter.

On interruption, the bulk endpoint rolls back and redirects to the resource list with the validator or hook message in an error flash. Unexpected exceptions from `BulkAction` also roll back and produce a generic error flash. HTTP exceptions raised by application authorization remain unchanged.

## Business Action Lifecycle

Custom `BulkAction` and `ModalAction` builders support the same lifecycle hooks:

```php
use LumineAdmin\Action\ActionInterruptedException;
use Symfony\Component\Translation\TranslatableMessage;

ModalAction::make('approveExpense')
    ->validateUsing(static fn (Expense $expense): ?TranslatableMessage => $expense->getTotal() <= 0
        ? new TranslatableMessage('expense.total_must_be_positive')
        : null)
    ->before(static function (Expense $expense): void {
        if ($expense->isLocked()) {
            throw new ActionInterruptedException('This expense is locked.');
        }
    })
    ->handle(static fn (Expense $expense): mixed => $expense->approve())
    ->after(static fn (Expense $expense): mixed => $expense->recordApprovalAudit());
```

`validateUsing()` returns `null` to continue, or a string/`TranslatableInterface` to interrupt with a safe user-facing message. A `before()` hook may also interrupt explicitly by throwing `ActionInterruptedException`. The last callback configured for each hook replaces the previous one.

Callbacks run in this order: `validateUsing()`, `before()`, the handler, then `after()`. Modal callbacks receive the same `$record`, `$data`, `$dataProvider` arguments as the modal handler. Bulk callbacks receive the same `$ids`, `$dataProvider`, `$resource` arguments as the bulk handler. Authorization, CSRF validation and modal form validation happen before lifecycle callbacks.

The complete lifecycle and the controller flush run in one Doctrine transaction. An interruption or any exception from the validator, hooks, handler or flush rolls back database writes, including writes from an explicit handler-level `flush()` on the same connection. `after()` means after the handler but before the transaction commit, so an `after()` exception also rolls back the handler. The entity manager is cleared after rollback.

Doctrine cannot roll back external side effects such as sent email, API calls or filesystem changes. Use Messenger or a transactional outbox for effects that must happen only after a successful commit.

These hooks apply only to custom business actions. CRUD lifecycle remains covered by the configurable `BeforeCreate`, `AfterCreate`, `BeforeUpdate`, `AfterUpdate`, `BeforeDelete` and `AfterDelete` events; `BulkDeleteAction` does not duplicate them.

## Row Actions

Row actions add custom links to each row in the list.

```php
use LumineAdmin\Action\RowAction;
use LumineAdmin\Action\RowActionCollection;

public function configureRowActions(): RowActionCollection
{
    return RowActionCollection::make([
        RowAction::make('open_storefront')
            ->setLabel('Open')
            ->setIcon('external-link')
            ->setRoute('product_show', fn (object $entity) => [
                'slug' => $entity->getSlug(),
            ]),
    ]);
}
```

`setRoute()` is required before rendering. If no route is configured, URL generation throws a `LogicException`; the current list component catches URL generation failures and renders `#` for that row action.

The same role, visibility and disabled-state rules apply when a row or modal action is nested in an `ActionGroup`; groups with no visible items are omitted.

Row actions only generate links. `requireRole()`, `visibleWhen()` and `disabledWhen()` control list rendering. Authorization still belongs to the target route because the generated URL can point outside the bundle; protect sensitive targets with Symfony security.

## Modal Actions

Modal actions add row-level forms submitted from the list page.

```php
use LumineAdmin\Action\ModalAction;
use LumineAdmin\Action\ModalActionCollection;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Field\NumberField;

public function configureModalActions(): ModalActionCollection
{
    return ModalActionCollection::make([
        ModalAction::make('applyDiscount')
            ->setLabel('Apply discount')
            ->setIcon('percent')
            ->form([
                NumberField::make('percent')
                    ->setLabel('Percent')
                    ->setMin(1)
                    ->setMax(100),
            ])
            ->handle(function (object $record, array $data, DataProviderInterface $dataProvider): void {
                $record->applyDiscount((int) $data['percent']);
            })
            ->requireRole('ROLE_MANAGER'),
    ]);
}
```

Modal form fields use the same field objects as resource forms. `action()` remains a backward-compatible alias of `handle()`. Actions are rendered on both resource lists and record detail headers. The form is loaded with `GET admin_modal_action_form` and submitted with `POST admin_modal_action_submit`.

The modal handler receives:

| Argument | Type | Description |
|---|---|---|
| `$record` | `object` | The record addressed by the row action. |
| `$data` | `array` | Submitted form data keyed by field name. |
| `$dataProvider` | `DataProviderInterface` | Data provider used by the bundle. |

Authorization checks the global guard role, the modal action `requireRole()`, its visibility/disabled conditions and `LUMINE_ADMIN_EDIT` for the record unless `skipRecordPermissionCheck()` is configured. Conditions are checked on both GET and POST.

Error handling:

| Situation | Result |
|---|---|
| Unknown modal action | 404 response. |
| Invalid form | Form is re-rendered with HTTP 422. |
| Validator returns an interruption reason, or a hook throws `ActionInterruptedException` | The transaction is rolled back, the safe interruption message is flashed, and the form is re-rendered with HTTP 422. |
| Handler or hook throws `LogicException` or `InvalidArgumentException` | The transaction is rolled back, the exception message is flashed, and the form is re-rendered with HTTP 422. |
| Handler or hook throws another exception | The transaction is rolled back, a generic error flash is shown, and the form is re-rendered with HTTP 422. |
| Success | The transaction is committed, a success flash is shown, and the user is redirected to the resource list. |

Use modal actions for small record-level workflows. For full CRUD or multi-step workflows, prefer a dedicated route or resource.

### Secondary actions

A modal can attach one or more `ModalSecondaryAction`s to run instead of its primary `handle()`:

```php
use LumineAdmin\Action\ModalAction;
use LumineAdmin\Action\ModalSecondaryAction;
use LumineAdmin\DataProvider\DataProviderInterface;

ModalAction::make('ship')
    ->setLabel('Ship order')
    ->handle(fn (object $record, array $data, DataProviderInterface $dataProvider) => $record->ship())
    ->addSecondaryAction(
        ModalSecondaryAction::make('cancel')
            ->setLabel('Cancel instead')
            ->action(fn (object $record, array $data, DataProviderInterface $dataProvider) => $record->cancel()),
    );
```

`ModalSecondaryAction::make(string $name)` creates it; `setLabel(string $label)` sets its button label; `action(callable $handler)` sets the handler, called as `(object $record, array $data, DataProviderInterface $dataProvider): void`. `ModalAction::addSecondaryAction(ModalSecondaryAction $action)` attaches it, keyed by name. The submitted form carries a `_secondary_action` field naming which one of the modal's secondary actions runs in place of its primary handler; when absent, empty, or naming a secondary action that was never attached, the primary `handle()` runs as usual. Unlike the primary handler, a secondary action's `execute()` returns directly without going through `executeWithLifecycle()`: the modal's `validateUsing()`, `before()` and `after()` hooks are never called for it.

## Tooltips

Any action implementing `TooltipActionInterface` (all built-in actions and `RowAction`) accepts an optional tooltip:

```php
ShowAction::make()->withTooltip('View brand details')
EditAction::make()->withTooltip('Edit brand information')
RowAction::make('visit_website')
    ->withLabel('Visit')
    ->withTooltip('Open the brand website in a new tab')
```

The tooltip is rendered as both `title` (browser hover tooltip) and `aria-label` (screen reader accessible name) on the action element.

## LinkAction — External URLs

`LinkAction` renders a link to an absolute external URL, bypassing the Symfony router entirely.

```php
use LumineAdmin\Action\LinkAction;

public function configureActions(): ActionCollection
{
    return ActionCollection::make([
        CreateAction::make(),
        ShowAction::make(),
        EditAction::make(),
        DeleteAction::make(),
        LinkAction::make()
            ->withLabel('Visit website')
            ->withUrl('https://example.com')
            ->withTarget('_blank')        // optional, default: _blank
            ->withTooltip('Open the brand public website'),
    ]);
}
```

**URL validation** — only `http` and `https` schemes are accepted. Passing any other scheme (`javascript:`, `data:`, `ftp:`) throws `\InvalidArgumentException` at configuration time.

**Target values** — `_blank` (default), `_self`, `_parent`, `_top`. Any other value throws `\InvalidArgumentException`.

External links always include `rel="noopener noreferrer"` in the rendered HTML.

### Symfony route vs. absolute URL

| Scenario | Solution |
|---|---|
| Link to a Symfony route | `RowAction::setRoute()` or a built-in CRUD action — URL generated by the router |
| Link to an external absolute URL | `LinkAction::withUrl()` — bypasses the router |

## Action Badges

Actions implementing `BadgeCapableInterface` (all built-in actions except `ImportAction` and `ExportAction`) can display a numeric badge. The badge value is either a static integer or a callable that receives the data provider.

```php
EditAction::make()
    ->withBadge(3)
    ->withBadgeColor('red')
```

For dynamic badge counts, pass a callable:

```php
EditAction::make()
    ->withBadge(static function (DataProviderInterface $dataProvider): int {
        // Receives the DataProviderInterface and must return an int.
        // An exception thrown here is swallowed and the badge shows 0.
        return 0;
    })
    ->withBadgeColor('yellow')
```

**N+1 guard note:** Badge callables are wrapped in try-catch; any exception returns 0. Avoid triggering expensive queries that execute per action per render. Prefer pre-aggregated counts in a separate `badge_count` column or cached value instead of querying related entities.

Available badge colors: `gray`, `green`, `red`, `yellow`, `blue`, `indigo`, `purple`, `pink`.

## Keyboard Shortcuts

Actions implementing `ShortcutCapableInterface` (page and detail actions) register a global `keydown` listener via the `lumine-shortcuts` Stimulus controller. When the shortcut is pressed, the action link is activated.

```php
EditAction::make()
    ->withShortcut('ctrl+shift+e')
```

**Format:** `[ctrl+][meta+][alt+][shift+]key` where `key` is the lowercase name as in `KeyboardEvent.key`. The `meta` modifier corresponds to Cmd on macOS and Windows key on Windows.

Examples: `ctrl+s`, `meta+enter`, `alt+shift+d`, `shift+a`.

### Browser conflict list

Some shortcuts are intercepted by the browser or operating system and cannot be used reliably:

| Shortcut | Browser/OS conflict |
|---|---|
| Ctrl+S | Save page (all browsers) |
| Ctrl+F | Find in page (all browsers) |
| Ctrl+P | Print (all browsers) |
| Ctrl+Z | Undo (all browsers) |
| Ctrl+W | Close tab (all browsers) |
| Ctrl+T | New tab (all browsers) |
| Ctrl+R / F5 | Reload (all browsers) |
| Ctrl+L | Address bar focus (most browsers) |
| Ctrl+H | History (Chrome/Edge) |
| Meta+H | Hide app (macOS) |
| Meta+Q | Quit app (macOS) |
| Meta+W | Close window (macOS) |
| Alt+F4 | Close window (Windows) |

**Form field suppression:** Shortcuts are not triggered when the focused element is an `input`, `textarea`, or `select` element. This prevents interference with form data entry.
