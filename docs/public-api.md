# Public API and Backward Compatibility Policy

This page defines which LumineAdminBundle extension points are covered by the public backward compatibility promise.

The policy applies to the next stabilized public release. Until then, unclassified classes must be treated as internal implementation details.

## Stability levels

| Level | Meaning |
|---|---|
| Stable extension point | Applications may use, extend, or override it. Public and protected methods documented in this page are covered by backward compatibility. |
| Stable value object or builder | Applications may instantiate and configure it through documented factories and fluent methods. The class itself is public, but subclassing is not supported unless explicitly stated. |
| Customization surface | Applications may rely on the documented name or block for integration, but markup, CSS classes, JavaScript internals, and private template includes may change. |
| Internal | Not covered by backward compatibility. These classes, services, methods, templates, and controllers may change between minor releases. |

Backward compatibility covers signatures, return types, documented semantics, route names, configuration keys, and documented Twig blocks. It does not cover private properties, private services, generated HTML structure, CSS utility classes, or undocumented constructor details.

## Stable extension points

### Resources

`LumineAdmin\Resource\AbstractResource` is the primary stable extension point. Application resources should extend it and be registered as autowired/autoconfigured services.

Stable methods to implement or override:

- `getEntityClass(): string`
- `configureFields(): FieldCollection`
- `configureInfolist(): ?Infolist`
- `configureActions(): ActionCollection`
- `configureFilters(): FilterCollection`
- `getFilterLayout(): FilterLayout`
- `configureListWidgets(): array`
- `configureBulkActions(): BulkActionCollection`
- `configureRowActions(): RowActionCollection`
- `configureModalActions(): ModalActionCollection`
- `configureActionGroups(): ActionGroupCollection`
- `configureRelationManagers(): array`
- `findDataCollection(): QueryBuilder`
- `findDataItem(int|string $id): ?object`
- `configureReplicateFields(): array`
- `instantiateEntity(): object`
- `getEntityIdentifier(object $entity): string|int`
- `canCreate(): bool|string|object`
- `getEntityLabel(object $entity): string`
- `canEdit(): bool|string|object`
- `canDelete(): bool|string|object`
- `canForceDelete(): bool|string|object`
- `canShow(): bool|string|object`
- `canEditRecord(object $record): bool`
- `canDeleteRecord(object $record): bool`
- `canForceDeleteRecord(object $record): bool`
- `canShowRecord(object $record): bool`
- `isGloballySearchable(): bool`
- `configureGlobalSearchFields(): array`
- `getPerPage(): int`

Authorization extension points are also public API:

- `Security\AdminPermission`
- `Security\AdminAuthorizationSubject`

Applications may register Symfony voters for these attributes and subjects. The bundle's fallback voter has priority `-255`, leaving higher-priority application voters in control when the access decision strategy is `priority`.

`findDataCollection()` may return a `QueryBuilder` using any valid Doctrine root alias. The bundle wraps the returned `QueryBuilder` in a `DoctrineDataQuery` and delegates collection and count operations to `DoctrineOrmDataProvider`. The returned `QueryBuilder` must define a root entity; if no root alias is available the bundle throws an explicit `\LogicException`.

Applications that use a persistence layer other than Doctrine ORM should register a custom `DataProviderInterface` implementation rather than overriding `findDataCollection()`. See the [Data Provider](#data-provider) section below.

Generated record routes accept any non-slash identifier segment. `findDataItem()` accepts `int|string`, so resources may resolve numeric IDs, UUIDs, slugs or other string identifiers as long as the value does not contain `/`. Generated record links use `getEntityIdentifier()` so resources whose Doctrine primary key is not named `id`, or whose public admin identifier is a slug, should override it. The default returns a `Stringable` identifier, such as a Symfony `Uuid`, as its string form.

`AsAdminResource` is a stable attribute for declaring label, slug, icon, order, and per-page metadata.

`Resource\ResourceListState` is a stable immutable value object passed to resource list `StatsCard` callbacks. Its getters expose the current search, filters, soft-delete visibility and active tab; `toCriteria()` returns the subset accepted by `buildFilteredQueryBuilder()`.

### Fields

The field classes in `LumineAdmin\Field` are stable value objects/builders:

- `TextField`, `EmailField`, `TextareaField`, `UrlField`, `TelephoneField`
- `NumberField`, `MoneyField`, `RangeField`, `PercentField`
- `BooleanField`, `ChoiceField`, `EnumField`
- `DateTimeField`
- `RelationField`, `OneToManyField`, `CollectionField`
- `FileField`, `ImageField`
- `RichTextField`, `ColorField`, `PasswordField`, `TagsField`, `SlugField`, `KeyValueField`
- `HiddenField`, `IdField`
- layout objects: `Section`, `Tabs`, `Tab`, `Wizard`, `Step`
- collections/interfaces used by resources: `FieldCollection`, `FieldInterface`, `FieldOrSectionInterface`, `ToggleableFieldInterface`, `GroupableFieldInterface`
- table grouping: `Table\TableGroup`, `Table\TableGroupCollection`

Applications may use the documented `make()` factory and fluent configuration methods, including `toggleable()` for opt-in index column visibility preferences and `groupable()` for table grouping. `new()` is deprecated in favour of `make()`; both work during the transition but `new()` emits an `E_USER_DEPRECATED` notice. Subclassing concrete field classes is not supported because the base constructor is final. New field types should implement `FieldInterface` or extend `AbstractField` only when they can follow the existing field contract.

`NumberField::summarize()` and `MoneyField::summarize()` are stable fluent APIs. They accept a lowercase operation name or the stable `Table\TableSummary` value object. `TableSummary::sum()`, `avg()`, `min()`, `max()` and `count()` configure the aggregate rendered for the current page and complete filtered query.

Field visibility and read-only callbacks are UI behavior. They must not be treated as a security boundary.

### Infolists

The following classes are stable builders for dedicated resource detail pages:

- `Infolist\Infolist`
- `Infolist\Section`
- entries: `TextEntry`, `BadgeEntry`, `IconEntry`, `ImageEntry`, `MediaEntry`, `RichTextEntry`, `KeyValueEntry`, `RepeatableEntry`, `TableEntry`
- collection/item contracts: `InfolistItemInterface`, `EntryInterface`, `AbstractEntry`

Applications may use the documented `Infolist::make()`, `Section::make()` and entry `make()` factories with their fluent configuration methods. `new()` is deprecated in favour of `make()` and emits an `E_USER_DEPRECATED` notice. Concrete built-in entries are stable value objects/builders; subclassing them is not supported unless explicitly documented. A custom `EntryInterface` implementation uses the plain-text fallback renderer; custom markup renderers are not currently a public extension point.

`AbstractResource::configureInfolist()` returning `null` preserves the field-based detail page. Returning an `Infolist` opts that resource into the dedicated entry renderer. Entry visibility and formatting are presentation behavior and are not an authorization boundary.

### Filters

The filter classes in `LumineAdmin\Filter` are stable value objects/builders:

- `TextFilter`
- `BooleanFilter`
- `DateRangeFilter`
- `NumberRangeFilter`
- `EntityFilter`
- `SelectFilter`
- `QueryBuilderFilter`
- `FilterCollection`
- `FilterInterface`
- `FilterLayout` (enum with the cases `Inline`, `CollapsiblePanel` and `AboveContent`)

Applications may use `make()`, `setLabel()`, `setAlias()`, and `withField()` as documented. `new()` is deprecated in favour of `make()` and emits an `E_USER_DEPRECATED` notice. The default filter alias is `e`; when a filter keeps that default the bundle automatically rewrites it to the resource's detected root alias before applying it. Calling `setAlias()` explicitly overrides this rewrite and the provided alias is used as-is. Custom filters may implement `FilterInterface` or extend `AbstractFilter`.

Applications may override `AbstractResource::getFilterLayout()` to return one of the `FilterLayout` cases; the method signature, the case names and the `Inline` default are covered by backward compatibility, see [Filter Layout](filters.md#filter-layout). The backing string values of the cases and the markup rendered for each layout are not covered: they are presentation details.

`FilterInterface::apply(DataQueryInterface $query, mixed $value): void` is a stable public contract. Custom filter implementations receive an ORM-agnostic `DataQueryInterface` rather than a Doctrine `QueryBuilder` directly, allowing the same filter class to be reused across different data providers. The bundle's built-in filters build neutral criteria expressions (see the [Criteria model](#criteria-model) below) and call `DataQueryInterface::where()`; they no longer assume a Doctrine implementation.

`QueryBuilderFilter` additionally exposes the documented `addTextField()`, `addBooleanField()`, `addNumberField()`, `addDateField()` and `addRelationField()` configuration methods. Its field/operator whitelist, parameterized-value behavior and flat `AND`/`OR` semantics are part of the public contract. Its internal rule rendering and LiveComponent orchestration remain internal.

### Actions

The action classes in `LumineAdmin\Action` are stable value objects/builders:

- CRUD actions: `CreateAction`, `ShowAction`, `EditAction`, `DeleteAction`, `ForceDeleteAction`, `ReplicateAction`
- data actions: `ExportAction`, `ImportAction`
- custom actions: `RowAction`, `BulkAction`, `BulkDeleteAction`, `BulkForceDeleteAction`, `ModalAction`, `ModalSecondaryAction`, `LinkAction`, `ActionGroup`
- collections/interfaces: `ActionCollection`, `RowActionCollection`, `BulkActionCollection`, `ModalActionCollection`, `ActionGroupCollection`, `ActionInterface`, `BulkActionInterface`, `ConditionalActionInterface`, `LifecycleActionInterface`
- capability interfaces implemented by the action classes above: `BadgeCapableInterface`, `BuiltInBulkActionInterface` (implemented only by the bundle's own `BulkDeleteAction` and `BulkForceDeleteAction`, so their label translates in the `LumineAdminBundle` domain), `ColorableActionInterface`, `ExternalUrlActionInterface`, `LabelableActionInterface`, `PlaceableActionInterface`, `ShortcutCapableInterface`, `TooltipActionInterface`, and the `ActionPlacement` enum used as the parameter type of `withPlacement()`
- business interruption: `ActionInterruptedException`

Applications may use the documented `make()` factory and fluent configuration methods. Subclassing concrete action classes is not supported because the base constructor is final. Custom actions should use the dedicated custom action classes or implement the relevant interface. `AbstractAction` (the internal base class of the built-in actions) and the traits in `LumineAdmin\Action` are internal implementation details, not an extension point.

`ImportAction::withColumnMapping(array<string, string> $mapping)` and `getColumnMapping()` are covered like the other fluent methods of `ImportAction`, together with the semantics documented in [Mapping columns by CSV header](actions.md#mapping-columns-by-csv-header): a non-empty mapping takes precedence over `withColumns()`, headers are matched exactly, and headers absent from the mapping are ignored.

Action roles configured with `requireRole()` are stable. The exact controller orchestration remains internal.

`BulkAction` and `ModalAction` expose stable `validateUsing()`, `before()` and `after()` builders. Validators return `null` to continue or a string/`TranslatableInterface` to interrupt. Their validation, hooks, handler and final flush are atomic on the Doctrine connection used by the bundle. `ActionInterruptedException` is the stable explicit interruption mechanism for hooks. These APIs are intentionally not added to `ActionInterface` or `BulkActionInterface`, preserving existing custom implementations.

A custom `BulkAction` handler is called as `(array $ids, DataProviderInterface $dataProvider, AbstractResource $resource)`, and this argument list is stable. The third argument was added in a backward-compatible way: a handler declaring only the first two parameters keeps working, because PHP ignores extra arguments passed to a userland callable. Some unusual handlers are affected, for example: an internal PHP function that accepts fewer than three arguments, used directly as a handler (`ArgumentCountError`); a handler whose optional third parameter has an incompatible type such as `?array` or `bool` (`TypeError`); a handler whose optional third parameter is untyped or typed `mixed`, `object` or a parent type of the resource, which silently receives the resource in place of its default (for example `function (array $ids, DataProviderInterface $dp, $dryRun = false)` sees a truthy `$dryRun`); and a variadic or `func_get_args()` handler, which sees one more element. These are examples, not an exhaustive list. See DEC-046 in `DECISIONS.md`.

`LifecycleActionInterface` describes the fluent configuration contract; it does not make a third-party action executable by itself. Implementations remain responsible for invoking their configured lifecycle around `execute()`, while the bundle controller supplies the transaction boundary to bulk action implementations.

### CRUD events

The eight classes of `LumineAdmin\Event` — `BeforeCreate`, `AfterCreate`, `BeforeUpdate`, `AfterUpdate`, `BeforeDelete`, `AfterDelete`, `BeforeReplicate`, `AfterReplicate` — are stable value objects.

Covered:

- The class names. The controller dispatches each event without an explicit event name, so the FQCN is the name to listen to.
- Their public readonly properties: `entity` and `resource` on the create, update and delete events; `original`, `clone` and `resource` on the replicate events.
- Stopping propagation of a `Before*` event vetoes the write it precedes.

These classes are `final`: subclassing is not supported.

See [Configuration: events](configuration.md#events) for the dispatch points, ordering, and the list of write paths that dispatch none of them.

### Dashboards and widgets

`LumineAdmin\Dashboard\AbstractDashboard` is a stable extension point. Applications may implement:

- `configureWidgets(): array`
- `configureNavigation(): array`
- `configureFilters(): array`

The following widget classes and interfaces are stable builders:

- `StatsCard`
- `PieChart`
- `LineChart`
- `BarChart`
- `AbstractTableWidget`
- `WidgetInterface`
- `ResolvableWidgetInterface`
- `ChartWidgetInterface`

The dashboard filter builders are also stable:

- `DashboardFilter`
- `DashboardFilters`

Dashboard services are discovered through autoconfiguration. Widget classes implementing `WidgetInterface` are also autoconfigured with the `lumine_admin.widget` tag and can be returned as class-strings from `configureWidgets()` for full DI resolution.

Widget closures may receive the active `DashboardFilters` instance as an optional second argument when the dashboard defines filters.

Widget and filter factories now use `make()` as the canonical name. `StatsCard::make()`, `PieChart::make()`, `LineChart::make()`, `BarChart::make()` and `DashboardFilter::make()` are deprecated in favour of their `make()` equivalents and emit an `E_USER_DEPRECATED` notice.

`StatsCard` instances returned by `AbstractResource::configureListWidgets()` instead receive `ResourceListState` through their value closure. `StatsCard::resolveResourceCallable()` is public orchestration used by the list component; applications normally configure the closure through `withValue()` rather than calling the resolver.

`AbstractChartWidget` is an internal base class shared by the built-in chart widgets. Applications should keep using `PieChart`, `LineChart`, `BarChart` or `ChartWidgetInterface` instead of extending it directly.

### Navigation

The following navigation classes are stable value objects/builders:

- `NavigationGroup`
- `NavigationLink`
- `NavigationDashboard`
- `NavigationSeparator`
- `NavigationItemInterface`

Applications may return them from `AbstractDashboard::configureNavigation()`. Only the default dashboard's `configureNavigation()` drives the sidebar — the default dashboard is the one `DashboardRegistry::get()` returns (the first with `default: true`, otherwise the first registered); a non-default dashboard's `configureNavigation()` is never read. When two or more dashboards are registered, the sidebar already adds an automatic "Dashboards" section linking every dashboard the current user may access; `NavigationDashboard` lets the default dashboard place a link to another dashboard inside its own navigation, which may duplicate that automatic section. Resource badge configuration through the protected `setBadge()` and `setBadgeColor()` methods on `AbstractResource` is stable for resource subclasses.

### Relation managers

`LumineAdmin\Relation\AbstractRelationManager` is a stable extension point for related-record CRUD on resource detail pages.

Stable methods to implement or override:

- `configureFields(): FieldCollection`
- `configureActions(): ActionCollection`
- `initializeNewEntity(object $entity, object $parentEntity, ?UserInterface $user): void`
- `getRelationship(): string`
- `getLabel(): string`
- `getRelatedEntityClass(ResourceMetadataInterface $metadata): string`

Generated relation routes accept non-slash parent and related identifier segments.

### Soft delete

`SoftDeletableInterface` is a stable optional integration point. Entities implementing it are treated as soft-deletable by the bundle.

The fallback convention that detects a `deletedAt` property is supported, but `SoftDeletableInterface` is the preferred public contract.

### Custom admin pages

`AsAdminPage`, `AbstractAdminPage` and their metadata/context methods are stable application extension points. Page routes are GET-only static paths. Their generated route names use `admin_page_<normalized_path>`; changing a declared page path therefore changes both its URL and route name.

See [Custom Admin Pages](pages.md) for the complete declaration, template and security contract.

## Data Provider

The data provider layer decouples the admin bundle from any specific persistence mechanism. Three interfaces form the stable extension surface:

### `DataProviderInterface`

`LumineAdmin\DataProvider\DataProviderInterface` is the primary extension point for replacing or augmenting data access. It defines:

- `findCollection(DataQueryInterface $query): iterable` — returns records matching the query, respecting pagination set via `setPage()`.
- `countCollection(DataQueryInterface $query): int` — total count ignoring pagination, used for paginator rendering.
- `findOne(string $resourceClass, mixed $id): ?object` — single-record lookup by identifier.
- `persist(object $record): void` — stages a record for insertion or update.
- `remove(object $record): void` — stages a record for deletion.
- `flush(): void` — commits pending writes to the underlying storage.
- `getResourceMetadata(string $resourceClass): ResourceMetadataInterface` — returns schema introspection (field names, identifiers, associations) so ORM-agnostic consumers (list search, global search, relation autocomplete) can validate user-supplied field names without Doctrine's `ClassMetadata`.

`DoctrineOrmDataProvider` is the default implementation and is only registered when `doctrine/orm` is present in the project. When `doctrine/orm` is absent the bundle expects an application-provided implementation. Import handlers (configured via `ImportAction::withHandler()`) receive the provider as their second argument — `fn(array $row, DataProviderInterface $provider)` — and persist through it rather than through an `EntityManagerInterface`.

#### Booting without `doctrine/orm`

The container compiles and boots without `doctrine/orm` installed. The core services (`AdminController`, `ResourceListComponent`, `InlineCreateController`, `NavigationResolver`) treat `EntityManagerInterface` as an optional dependency; the Doctrine-specific services are registered only when `doctrine/orm` is present. What this means in practice:

- **ORM-agnostic (work through `DataProviderInterface`):** create, edit and delete (persist/remove/flush), the show/detail page (`findOne`), the navigation sidebar, the **list** page (search, sort, filters and pagination through a neutral `GenericDataQuery` the provider executes), CSV/XLSX **export** and CSV **import**, the **global-search** field, and **relation autocomplete**. Search and autocomplete validate user-supplied field names through `ResourceMetadataInterface` (`getFieldNames()`/`isAssociation()`) before use.
- **Requires `doctrine/orm` (degrades gracefully when absent):**
  - Replicate, relation managers, and dashboard/table widgets aggregate through Doctrine metadata/queries; they respond `501` or render unresolved rather than fatally.
  - The list's summary row and per-tab badge counts (`getSummaries()`/`getTabBadgeCounts()`) are Doctrine SQL aggregates and render empty without `doctrine/orm` (the list rows themselves are agnostic).
  - On the agnostic list/export path, table tabs (a Doctrine `QueryBuilder` callback) and relation (dotted-field) filters/sorts require a Doctrine join and are unsupported; simple scalar criteria work.

The neutral path is not only for EM-less applications: a resource whose entity class is **not Doctrine-mapped** (a DTO) is routed through `GenericDataQuery` even when `doctrine/orm` is installed. The routing is decided per resource via `ClassMetadataFactory::isTransient()` — mapped entities keep the Doctrine path unchanged, transient classes get the agnostic path (with the same graceful degradations as above: adjacent-record navigation, summary row and tab badges are disabled for them).

#### Write contract for a custom provider

The create/edit/delete claim above holds, but it asks four things of a provider that Doctrine supplies for free. None of them raises an error when unmet — each fails silently — so they are requirements, not advice. The demo application's `TaskResource`, backed by `TaskDataProvider`, is the reference writable provider; `tests/Functional/TaskResourceCrudTest.php` exercises all four over HTTP, asserting each outcome in a request after the one that wrote it.

1. **The record class must be constructible with no arguments, or the resource must override `instantiateEntity()`.** Every create path builds its blank record through `AbstractResource::instantiateEntity()`, whose default is `new $entityClass()`. A record needing constructor arguments overrides that one method; nothing else in the resource changes.

2. **`persist()` must assign the identifier of a new record.** With no database sequence, identity is the provider's job. The controller reads the identifier immediately after creation, through `getEntityIdentifier()`, to build the post-submit redirect — a record still carrying its default id produces a redirect to something that does not exist.

3. **`findOne()` must return the stored instance, not a copy.** Editing mutates the object `findOne()` returned and then calls `flush()` alone; `persist()` is never called on the edit path. A provider that rebuilds its records — from a remote API, from a serialised row — loses every edit without a trace. Either hand back the live instance, or make `flush()` write back what was mutated.

4. **The record must outlive the request if the admin is to appear consistent.** A provider whose store is a per-request instance property answers `302` on a write and then serves the pre-write state on the next page load. This is what reduced `WeatherResource` to show-only (BKL-288). Hold the records somewhere that survives the request: a database, a cache, a file, or — in the test application — process state.

Two further limits follow from the field layer rather than the provider:

- **`RelationField` cannot appear in a non-Doctrine resource's form.** Its form type is Doctrine's `EntityType`, which queries an `EntityManager`. Use scalar and enum fields in forms, and render relations read-only in infolists if you need to show them.
- **Validation comes only from Symfony Validator attributes** on the record class. There is no mapping to infer constraints from, so a field that must not be empty needs its own `#[Assert\NotBlank]`.

#### `InMemoryCriteriaEvaluator`

`LumineAdmin\DataProvider\InMemoryCriteriaEvaluator` executes a `GenericDataQuery` criteria tree against plain PHP objects, so a custom provider (in-memory, remote API, file-based) never has to re-translate the criteria model:

- `matches(GenericDataQuery $query, object $record): bool` — evaluates the query's recorded expressions against one record. Simple comparisons and `AND`/`OR` composites are supported; association and collection criteria throw a `\LogicException` (they require a join semantics no in-memory evaluation can honour). Backed-enum record values are compared by their backing value.
- `propertyName(string $field, string $alias): string` — strips the query alias from a criteria field path (`e.city` → `city`) to resolve the record property.

The demo `WeatherDataProvider` is the reference consumer: it filters with `matches()`, then applies the query's sorts and pagination itself. It is registered via `#[AsDataProvider(WeatherForecast::class)]` and no longer delegates to Doctrine for any resource class.

To register a custom data provider, implement the interface and declare the service for the resource class(es) it serves with the `#[AsDataProvider]` attribute:

```php
namespace App\Admin;

use LumineAdmin\Attribute\AsDataProvider;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\DataQueryInterface;
use LumineAdmin\DataProvider\ResourceMetadataInterface;

#[AsDataProvider(Report::class)]
final class MyDataProvider implements DataProviderInterface
{
    public function findCollection(DataQueryInterface $query): iterable
    {
        // return records for $query->getResourceClass()
    }

    public function countCollection(DataQueryInterface $query): int
    {
        // return total count
    }

    public function findOne(string $resourceClass, mixed $id): ?object
    {
        // Return the stored instance itself: the edit path mutates what this
        // returns and then calls flush() alone, so a copy loses the edit.
        return $this->records[(int) $id] ?? null;
    }

    public function persist(object $record): void
    {
        // Assign the identifier of a new record — there is no sequence to do it,
        // and the post-submit redirect reads it straight after creation.
        if ($record->getId() === null) {
            $record->setId(++$this->nextId);
        }

        $this->records[(int) $record->getId()] = $record;
    }

    public function remove(object $record): void
    {
        unset($this->records[(int) $record->getId()]);
    }

    public function flush(): void
    {
        // Nothing to do when persist()/remove() already wrote through. A provider
        // that batches, or that must push mutations back to a remote store, commits
        // here — it is the only hook the edit path calls.
    }

    public function getResourceMetadata(string $resourceClass): ResourceMetadataInterface
    {
        // Schema introspection, so list search, global search and relation
        // autocomplete can validate user-supplied field names without Doctrine's
        // ClassMetadata. The six methods it must answer are listed below.
        return new MyReportMetadata();
    }
}
```

`$records` is shown as a plain property for brevity. In a real provider it has to outlive the request (see the write contract above), so back it with your actual storage rather than an instance array.

`App\Admin\MyDataProvider` only needs to be autowired/autoconfigured as a service; with autoconfiguration enabled (the Symfony default), the attribute alone applies the `lumine_admin.data_provider` tag — no YAML is required. The equivalent manual tag, for applications that declare services explicitly, is:

```yaml
# config/services.yaml
services:
    App\Admin\MyDataProvider:
        autowire: true
        tags:
            - { name: lumine_admin.data_provider, for: App\Admin\Report }
```

`#[AsDataProvider]` is repeatable and variadic: stack the attribute or pass several class-strings to one instance to register the same provider for multiple resource classes, e.g. `#[AsDataProvider(Report::class, Invoice::class)]`.

#### Per-resource routing and fallback

When at least one service carries the `lumine_admin.data_provider` tag, the bundle builds `LumineAdmin\DataProvider\DataProviderRegistry` and aliases `DataProviderInterface` to it, so the ~8 existing consumers keep injecting `DataProviderInterface` unchanged. The registry routes each call by an **exact class match** on the resource class FQCN — there is no hierarchy walk, so a provider tagged for a parent class is never used for a subclass:

- `findCollection()` and `countCollection()` route via `DataQueryInterface::getResourceClass()`.
- `findOne()` and `getResourceMetadata()` route via the `$resourceClass` argument.
- `persist()` and `remove()` route via `$record::class`.

A resource class with no tagged provider falls back to the **fallback provider**: whatever `DataProviderInterface` resolved to before the registry was interposed (`DoctrineOrmDataProvider` by default, or your own alias override). If a class has neither a tagged provider nor a fallback, the registry throws a runtime `\LogicException` naming the class — a fully tag-driven application (every resource DTO-backed, no Doctrine involved) is a legitimate setup, so this is only an error at the point an unregistered class is actually routed, not at compile time.

#### `flush()` semantics

`DataProviderRegistry::flush()` flushes every provider that received a `persist()`/`remove()` call since the last `flush()` (the **dirty set**), plus the fallback provider **unconditionally**, even when it received no write in that flush cycle. Tagged providers that are not dirty are never flushed. The dirty set is cleared by `flush()` and also reset between requests through the `kernel.reset` tag, so under a worker runtime (FrankenPHP, RoadRunner) a request that threw before reaching `flush()` leaves nothing dirty for the next one; PHP-FPM, which rebuilds the container per request, is unaffected.

The unconditional fallback flush exists because several bundle code paths call `flush()` without a prior `persist()`/`remove()` and rely on the underlying ORM's own change tracking — for example the edit submit flow and reorder actions detect in-place property changes through Doctrine's unit of work rather than an explicit `persist()`. If `flush()` only flushed the dirty set, those paths would never reach the fallback provider and Doctrine edits would silently no-op in a multi-provider application.

#### Compile-time guarantees

The bundle's `DataProviderRegistryPass` compiler pass builds the registry described above and enforces it at container compile time:

- Two different services tagged for the same resource class raise a `\LogicException` (ambiguous registration).
- A service tagged `lumine_admin.data_provider` without a `for` attribute raises a `\LogicException`.
- With **zero** tagged services, the pass changes nothing: no registry is built, no alias is touched, and the existing single-alias `DataProviderInterface` target (`DoctrineOrmDataProvider` by default, or an application override such as `DataProviderInterface: { alias: App\MyProvider }`) is used exactly as before. This is the historical, fully backward-compatible path — the same `\LogicException` as before is still raised if no alias or definition for `DataProviderInterface` exists at all.

### `DataQueryInterface`

`LumineAdmin\DataProvider\DataQueryInterface` is the stable ORM-agnostic query descriptor passed to `DataProviderInterface` methods. It exposes:

- `getResourceClass(): string` — the FQCN being queried.
- `where(Expression $expression): static` — adds a neutral criteria expression (see the [Criteria model](#criteria-model) below); the implementation translates it to its storage layer.
- `addCriteria(string $field, string $operator, mixed $value): static` — adds a simple filter criterion (immutable builder). Retained for backward compatibility; `where()` is the richer, preferred entry point.
- `addSort(string $field, string $direction): static` — adds an ordering directive (immutable builder).
- `setPage(int $page, int $itemsPerPage): static` — configures pagination (immutable builder).
- `getPage(): int` — current 1-based page.
- `getItemsPerPage(): int` — maximum items per page.

`DoctrineDataQuery` is the concrete Doctrine ORM implementation. It wraps a `QueryBuilder` and is only available when `doctrine/orm` is present. Its `where()` translates the criteria tree into DQL, binding every value as a parameter and resolving operators from the `Operator` enum (never from request data), keeping operator injection structurally impossible.

#### Criteria model

`LumineAdmin\DataProvider\Criteria` is the stable, ORM-agnostic extension point for expressing filter criteria. It is composed of pure value objects and enums:

- `Expression` — marker interface implemented by all criteria nodes.
- `Comparison` — a single field comparison: `field`, `Operator`, `value`, `association` (wrap the field in an association reference such as Doctrine `IDENTITY(...)`), and a `ValueType` binding hint.
- `CompositeExpression` — a group of expressions joined by a single `Combinator` (`And`/`Or`), translated as one parenthesized group.
- `CollectionComparison` — a comparison over a to-many association (`association`, `property`, `Operator`, `value`); a Doctrine provider joins the association and marks the query distinct.
- `Operator` — the closed set of comparison operators (`Equal`, `NotEqual`, `GreaterThan`, `GreaterThanOrEqual`, `LessThan`, `LessThanOrEqual`, `Contains`, `NotContains`, `StartsWith`, `EndsWith`, `In`, `NotIn`, `Between`, `IsNull`, `IsNotNull`).
- `Combinator` — `And` / `Or`.
- `ValueType` — `Auto` or `Decimal` (the latter tells a Doctrine provider to bind the string value as DECIMAL, preserving numeric precision on comparisons/boundaries).

Association criteria (`Comparison::$association === true`) and `CollectionComparison` require a provider capable of resolving associations and joins (the Doctrine provider); a purely in-memory provider may reject them.

### `ResourceMetadataInterface`

`LumineAdmin\DataProvider\ResourceMetadataInterface` abstracts mapping metadata so the bundle can inspect fields, identifiers and associations without depending on Doctrine `ClassMetadata`. It defines:

- `getFieldNames(): array` — names of all scalar/embedded fields.
- `getIdentifierFieldNames(): array` — names of identifier fields (primary key).
- `getAssociationTargetClass(string $field): string` — target FQCN for an association field.
- `isAssociation(string $field): bool` — whether a field is a mapped association.
- `isNullable(string $field): bool` — whether a scalar field accepts null.
- `isTextSearchable(string $field): bool` — whether a field is a scalar text field a `Contains` pattern can match. Return false for associations and for unknown names, so callers can filter `getFieldNames()` through it; this is what restricts the agnostic autocomplete and global-search allowlists to text columns.

`DoctrineResourceMetadata` is the Doctrine ORM implementation. Custom data providers that need metadata introspection should provide their own `ResourceMetadataInterface` implementation — all six methods, since the interface has no default implementations.

## Routes

Route names generated by the bundle are stable public API:

| Name | Stability notes |
|---|---|
| `admin_dashboard` | Stable name. Path follows `lumine_admin.route_prefix`. |
| `admin_page_<normalized_path>` | Generated for each custom page. GET-only; name and path follow the page declaration. |
| `admin_locale_switch` | Stable name. Persists the selected admin locale in the user session, POST. |
| `admin_resource_list` | Stable name. |
| `admin_resource_new` | Stable name. |
| `admin_resource_export` | Stable name. |
| `admin_resource_import` | Stable name. |
| `admin_resource_show` | Stable name. Non-slash `id` requirement. |
| `admin_resource_edit` | Stable name. Non-slash `id` requirement. |
| `admin_resource_delete` | Stable name. Non-slash `id` requirement, POST. |
| `admin_resource_restore` | Stable name. Non-slash `id` requirement, POST. |
| `admin_resource_bulk` | Stable name, POST. |
| `admin_relation_new` | Stable name. Non-slash parent `id` requirement. |
| `admin_relation_edit` | Stable name. Non-slash `id` and `relId` requirements. |
| `admin_relation_delete` | Stable name. Non-slash `id` and `relId` requirements, POST. |
| `admin_modal_action_form` | Stable name. Non-slash `id` requirement, GET. |
| `admin_modal_action_submit` | Stable name. Non-slash `id` requirement, POST. |

Route paths may change only with a documented backward compatibility plan. Route requirements, supported HTTP methods, and parameter names are part of the public contract once documented.

## Templates and Twig blocks

The following Twig blocks in `@LumineAdmin/layout.html.twig` are stable customization surfaces:

- `title`
- `stylesheets`
- `breadcrumb`
- `content`

Applications may override the top-level page templates if needed:

- `@LumineAdmin/layout.html.twig`
- `@LumineAdmin/dashboard.html.twig`
- `@LumineAdmin/resource/list.html.twig`
- `@LumineAdmin/resource/new.html.twig`
- `@LumineAdmin/resource/edit.html.twig`
- `@LumineAdmin/resource/show.html.twig`
- `@LumineAdmin/resource/import.html.twig`
- `@LumineAdmin/relation/form.html.twig`

Component and partial templates under `@LumineAdmin/components/**`, widget templates, and the bundled form theme are customization surfaces, not full BC contracts. They may be overridden by applications, but their internal markup, CSS classes, includes, data attributes, and local variable names may change between minor releases.

The LiveComponent root templates for `Admin:ResourceList` and `Admin:GlobalSearch` will keep rendering `{{ attributes }}` on their root element.

## Internal classes and services

The following classes are internal implementation details unless another section explicitly lists them as public:

- controllers in `LumineAdmin\Controller`
- registries in `LumineAdmin\Registry` and `LumineAdmin\Dashboard\DashboardRegistry`
- LiveComponent classes in `LumineAdmin\Component`
- route loader implementation in `LumineAdmin\Routing`
- form types in `LumineAdmin\Form\Type`
- form event listeners in `LumineAdmin\Form\EventListener`
- Twig extension classes in `LumineAdmin\Twig`
- maker internals in `LumineAdmin\Maker`
- service IDs, tags, and container parameters not documented in `docs/configuration.md`
- Stimulus controller internals under `assets/controllers`

The bundle class `LumineAdminBundle` is public only as the Symfony bundle entry point. Its internal configuration loading, prepend wiring, service imports, and private parameters are not application extension points.

## Public and protected method policy

For classes marked as stable extension points, documented public and protected methods are covered by backward compatibility. The bundle may add new optional methods or arguments only when PHP compatibility allows existing subclasses and callers to continue working.

For classes marked as stable builders/value objects, documented public methods are covered by backward compatibility. Protected methods are not an extension contract unless this page explicitly says so.

For internal classes, public methods are public for framework integration or testing convenience only. They are not covered by backward compatibility.

## Breaking changes and deprecations

A backward compatibility break includes:

- removing or renaming a stable class, interface, route name, configuration key, Twig block, or documented method;
- narrowing accepted argument types or widening required return types on stable APIs;
- changing documented semantics of permissions, filters, route parameters, or resource hooks;
- removing a documented template customization surface without replacement.

Backward compatibility breaks must be called out in the changelog and release notes. When practical, the bundle should provide a deprecation period before removal.
