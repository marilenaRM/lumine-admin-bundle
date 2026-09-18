# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Added

- `LICENSE` at the repository root — MIT, `Copyright (c) 2026 Marilena Ruffelaere`. `composer.json` has declared `"license": "MIT"` and the README badge has linked to `LICENSE` since before the rename, with no such file present (BKL-269)
- `FieldCollection::isFieldPermissionGranted()` now public (previously private) — `FormSectionBuilder` delegates to it instead of duplicating the permission evaluation; `FieldCollection::getPermissionDeniedFormFields(Security): array` enumerates form fields excluded solely because their `setPermission()` is not granted (BKL-306)
- `Tab::withDescription()` and `Tab::withColumns()`, mirroring the existing `Section` methods, plus `Tabs::addTab(Tab $tab)` to attach a pre-built tab — `Tabs.html.twig` now renders the tab panel description and column grid when set, and stays a single-column stack when not (BKL-292)
- `Tabs::tab()` accepts two optional trailing arguments, `?string $description = null` and `?int $columns = null`, applied to the tab it builds through `Tab::withDescription()` and `Tab::withColumns()`; until now both options were reachable only by building the `Tab` by hand and attaching it with `addTab()`. Existing `tab()` calls behave as before (BKL-312)
- `ExportAction::hasLabelOverride()` and `ImportAction::hasLabelOverride()`, `true` once `withLabel()` has been called. The list templates use it to choose the translation domain of the button label; a template overriding `@LumineAdmin/resource/list.html.twig` or `@LumineAdmin/components/ResourceList.html.twig` needs it to do the same (BKL-314)
- Enum cases implementing `Symfony\Contracts\Translation\TranslatableInterface` are now displayed through `trans()` in the current locale: index and detail values, CSV/XLSX exports, dashboard table widgets, group headers, and the enum options of `SelectFilter` and `DashboardFilter`. The bundle passes its translator to `EnumField` through a new `withTranslator()`, as it already does for `ChoiceField`, `BooleanField` and `RepeaterField`. An enum with only `label()` renders exactly as before; relation-manager tables still fall back to `label()`, or to `->value` for an enum without it. **Behavior change:** a case that implements both `TranslatableInterface` and `label()` is now shown translated instead of with `label()`. See DEC-027 (BKL-319)

### Changed

- `README.md` H1 retitled from `# AdminBundle` to `# LumineAdminBundle`; `composer.json` gained the Packagist-facing `keywords`, `homepage`, `authors` and `support` keys, with no pre-existing key altered (BKL-269)
- The Composer package was renamed from `sensiolabs/lumine-admin-bundle` to `marilenarm/lumine-admin-bundle`, and the PHP root namespace from `Sensiolabs\LumineAdminBundle` to `LumineAdmin` (bundle class now `LumineAdmin\LumineAdminBundle`), per DEC-022 — SensioLabs does not maintain the project and the LICENSE carries a personal copyright; executed before any tag exists (no tags locally or on origin, and Packagist returns 404 for the old name, both verified on 2026-09-03), so there are no published consumers and no BC break (the companion `lumine-admin-app` repository consumes the bundle through a Composer `path` repository and is renamed alongside, BKL-300); the Flex recipe `bundles` key, the PSR-4 autoload maps, the Twig `is instanceof(...)` FQCNs and the documented `vendor/…` Tailwind `@source` paths were all updated; the Twig namespace `@LumineAdmin`, the `lumine_admin` config key and the `LumineAdminBundle` translation domain derive from the unchanged bundle class name and are untouched (BKL-299)

### Fixed

- A field removed from the form by `setPermission()` kept its default value, which Symfony Validator constraints on the property still evaluated. If those constraints rejected the default, the form redisplayed with an error and no visible field could correct it — a deadlock, not a permission denial. Under `kernel.debug`, `FieldPermissionValidationGuard` now detects this contradiction during form building and throws `FieldPermissionValidationConflictException` naming the field, entity, property, violations and three remedies; production behavior is unchanged (BKL-306)
- Six documented URLs pointed at repositories and sites that do not exist: `recipe/manifest.json`'s post-install `Documentation:` link (`sensiolabs/lumine-admin-bundle`), `website/astro.config.mjs`'s `social.github` and `editLink.baseUrl` (`marilenaRM/admin-bundle`, missing the `lumine-` prefix) and its GitHub Pages `site` fallback (`sensiolabs.github.io`), and two `NavigationLink` examples in `website/src/content/docs/navigation.md` advertising the same nonexistent Pages site. All now point at the actual repository (BKL-269)
- `lumine-autocomplete` never submitted the entity it displayed as selected. `RelationField` renders an `EntityType`, so the controller's hidden target is a `<select>` carrying only the options the server rendered, and the controller assigned `select.value = id` — a silent no-op when no matching `<option>` exists. Two consequences: an entity created through inline create looked selected and was then dropped on save (the owning record persisted with a NULL relation), and the `multiple` branch assigned `JSON.stringify(ids)` to a `<select multiple>`, which matches no option value, so **ordinary multi-select of existing entities was silently dropped as well** — independently of inline create. The controller now creates any missing option and sets the selection properly (BKL-285)
- The `lumine-inline-create` Stimulus controller's `+` trigger buttons were rendered outside the controller's DOM scope (the controller sat on the modal component's wrapper div), making the feature inert in the browser. The controller now lives on `<body>` like the other modal controllers, and post-create auto-selection now routes to the opener's autocomplete field rather than using the declared but unwired `lumine-autocomplete` outlet. `InlineCreateModal`'s root element is now the `<dialog>` itself instead of a wrapper `<div>`: a `class` passed to `<twig:LumineAdmin:InlineCreateModal>` now replaces the default `<dialog>` styling, and `data-lumine-inline-create-*-value` overrides passed to the component are no longer read (the values live on `<body>`) (BKL-285)
- `lumine-modal-action`, `lumine-modal-crud` and `lumine-toast` carried the `stimulusFetch: 'lazy'` marker while being declared on elements present in the initial DOM of every page — `<body>` for the two modals, the unconditionally-rendered root of `templates/components/FlashMessages.html.twig` for the toast. The stimulus-bundle loader registers nothing until the dynamic import resolves, so a modal trigger clicked in that window had its `data-action` unbound and the click was silently dropped, while a flash message rendered in it stayed visible but could not be dismissed and had its auto-hide timer start late; the marker also deferred nothing, since the chunk downloads on every page regardless. The three controllers are now eager, and a guard test (`testControllersOnGlobalMountPointsAreEager`) fails if a controller declared on a global mount point still carries the lazy marker (BKL-296)
- `lumine-notifications` carried the `stimulusFetch: 'lazy'` marker while being declared on the root of `templates/components/NotificationsPanel.html.twig`, rendered unconditionally by the layout header on every page. Same defect shape as BKL-296: the chunk downloads on every page regardless of the marker, and a click on the bell trigger before the dynamic import resolves has no bound `data-action` and is silently dropped. The controller is now eager, moved from `LAZY_CONTROLLERS` to `EAGER_CONTROLLERS`, and `testControllersOnGlobalMountPointsAreEager`'s `GLOBAL_TEMPLATES` now also covers `NotificationsPanel.html.twig` (BKL-297)
- The `db` service published `${POSTGRES_PORT:-5432}:5432` while the tracked `.env` set `POSTGRES_PORT=5432`. Because Compose auto-loads `.env`, the first stack started on a machine took host port 5432 and every other checkout's or worktree's `docker compose up` failed to bind — and fixing only `docker-compose.yml` would have been inert, since `.env` still supplied the value. Both now default the host port to an OS-assigned ephemeral one; an explicit `POSTGRES_PORT` still pins it, and the container-internal port stays 5432, so every `DATABASE_URL` targeting `db:5432` is unaffected. `tests/Unit/Infra/DockerComposePortTest.php` guards the two regression routes with a separate assertion each: the effective host port resolved from the two files together, and the default declared in `docker-compose.yml` on its own. The second is not redundant — while `.env` pins `POSTGRES_PORT=0` the effective port stays `0` even if the compose file reverts to a fixed `5432`, which would still bind 5432 wherever that file is resolved without this repository's `.env` (BKL-295)
- `./bin/agent-check` aborted on its very first statement when its stack was down, printing only Docker's raw `service "php" is not running`. That statement was itself a `docker compose exec` (the git `safe.directory` setup) and the script runs under `set -eu`, so none of the nine checks it exists to run ever started, and nothing said what to do about it. It now verifies `docker`, `docker compose` and the `php` service before any `exec` and exits naming `docker compose up -d --build`. That first statement, the git `safe.directory` setup, also ran from `/srv`, where a worktree's `.git` is a gitfile pointing at a path not mounted in the container, so git aborted with `fatal: not a git repository` even for a `--global` operation; it now runs from a neutral directory. The service probe keeps Compose's stderr, so an unreachable daemon is reported as such instead of as a stopped service, and `tests/Unit/Infra/AgentCheckPreflightTest.php` guards both invariants — no `docker compose exec` above the preflight, and no discarded stderr on the probe (BKL-295)
- The sidebar never showed its "Impersonating" banner nor its exit link during a real impersonation: it tested `is_granted('ROLE_PREVIOUS_ADMIN')`, a role Symfony no longer grants to a switched user in any version the bundle supports. It now tests `is_granted('IS_IMPERSONATOR')`, which `AuthenticatedVoter` grants when the token is a `SwitchUserToken`. `ImpersonationTest` used to fake that state by logging in a user whose stored roles contained the literal `ROLE_PREVIOUS_ADMIN`; it now switches through `?_switch_user=`, asserts the banner, the exit link and the switched identity, and exits through that link (BKL-308)
- The sidebar hardcoded `_switch_user` in its switch-user input and in its "Exit impersonation" link, so an application that set `security.firewalls.<name>.switch_user.parameter` got a form its firewall ignored and an exit link that did nothing. The input now uses the parameter configured on the firewall that handles the current request, and the link is generated by Symfony's `impersonation_exit_path()`, which keeps the current URL. When that firewall has no `switch_user` configuration, the banner is shown without its exit link, because `impersonation_exit_path()` would otherwise throw. No configuration option was added. An application that overrides `@LumineAdmin/components/Sidebar.html.twig` keeps the hardcoded name until it ports the change. `ImpersonationTest` now covers switching and exiting on a firewall with a custom parameter, and an impersonation rendered on a firewall without `switch_user` (BKL-320)
- A label given to `ExportAction::withLabel()` or `ImportAction::withLabel()` was always translated in the `LumineAdminBundle` domain, so an application translation key rendered raw, and the CSV export button of the `Admin:ResourceList` header ignored a custom label altogether, always showing `Export CSV`. A custom label is now translated in the application's default domain, like column, row-action, bulk-action and link-action labels; the bundle's own labels (`action.export`, `action.export_csv`, `action.import`) stay in `LumineAdminBundle`, and the Excel export button keeps `action.export_xlsx`. **Behavior change:** an application that localized a custom Export/Import label by adding it to its own `LumineAdminBundle` catalogue now sees the raw key and must move that entry to its default-domain catalogue (`messages.<locale>.yaml`); an `ExportAction` that is not placed in the header now shows its custom label on the CSV button instead of `Export CSV`. See DEC-026 (BKL-314)
- The `confirmLabel` Stimulus target of `ConfirmDeleteModal` sat on the Cancel button instead of the confirm button, so a bulk action declaring `requiresConfirmation()` relabelled Cancel with the action's label while the confirm button kept showing "Delete". The target now sits on the confirm button; a single-record delete, which passes no label, still shows "Delete" (BKL-326)

### Added

- ORM-agnostic filter criteria model (`Sensiolabs\LumineAdminBundle\DataProvider\Criteria`: `Expression`, `Comparison`, `CompositeExpression`, `CollectionComparison`, and the `Operator`/`Combinator`/`ValueType` enums) plus `DataQueryInterface::where(Expression)`, letting filters express criteria without depending on Doctrine; `DoctrineDataQuery::where()` translates the tree to parameterized DQL while keeping operator injection structurally impossible (BKL-265)
- Bundle translations for `de`, `es`, `it`, `pt`, `nl` and `pl`, alongside the existing `en`/`fr` (`translations/LumineAdminBundle.*.yaml`), with an automated key-parity test (`tests/Unit/Translation/LocaleParityTest.php`) guarding every locale against the `en` reference
- `UrlField`, `TelephoneField`, `PercentField`, `HiddenField` and `IdField` — trivial field types for URLs, phone numbers, percentages, form-only hidden values and read-only identifiers
- `CountryField`, `CurrencyField`, `LanguageField`, `LocaleField` and `TimezoneField` — Intl field types backed by `symfony/intl` (now an explicit dependency), rendering localized names in the current admin locale
- `CodeEditorField` (CodeMirror 6 via importmap, lazy Stimulus controller, dark-mode aware), `AvatarField` (round `ImageField` variant with initials fallback) and `ArrayField` (scalar-list editing reusing the repeater controller)
- Public `@LumineAdmin/form_theme.html.twig` form theme to render arbitrary Symfony forms with the admin design system (Tailwind, dark mode) inside `#[AdminAction]`/`#[AsAdminPage]` pages
- Split-button mode for `ActionGroup` via `withPrimaryAction()` — a direct primary action button plus a caret dropdown for the remaining items, backward compatible
- RTL support — bundle templates migrated to Tailwind v4 logical properties, with `dir="rtl"` on `<html>` for configurable RTL locales (`lumine_admin.rtl_locales`)
- Per-page "Demonstrated features" showcase callout via the optional `getShowcasedFeatures()` hook on `AbstractResource`/`AbstractDashboard`, gated by the `lumine_admin.showcase_features` flag (disabled by default)
- Demo app: the demo resources and dashboards now declare their showcased features (via the `ShowcaseFeature` catalog), so the showcase callout is populated across the demo
- Transactional `validateUsing()`, `before()` and `after()` lifecycle hooks for custom modal and bulk business actions, with safe user interruption messages
- Shared conditional action API (`visibleWhen()`, `disabledWhen()`, `requiresConfirmation()`, `handle()`) with server enforcement for CRUD, modal and bulk workflows and record actions on detail pages
- Opt-in `QueryBuilderFilter` with whitelisted text, boolean, number, date and single-relation rules combined through `AND`/`OR`
- Toggleable resource-list columns with accessible controls and per-resource browser persistence
- Filter-aware resource list `StatsCard` widgets through `AbstractResource::configureListWidgets()` and `ResourceListState`
- Prioritized Symfony voter authorization through `AdminPermission` and `AdminAuthorizationSubject`
- CI/CD workflow (GitHub Actions, PHP 8.3, PostgreSQL 16)
- `docs/fields.md` — field reference
- `docs/configuration.md` — configuration reference
- `docs/public-api.md` — public API and backward compatibility policy
- `examples/` — annotated usage examples
- Demo app: field-level permissions (`setPermission()` with a role and with an `Expression`) demonstrated on `EmployeeResource`/`UserResource`, with a dedicated `ROLE_HR` demo user (BKL-259)
- Demo app: action lifecycle hooks (`before()`/`after()`), a colored action badge (`withBadgeColor()`) and real `NotificationService` dispatch demonstrated on order cancellation (BKL-260)
- Demo app: enriched Weather fixtures (10 cities × 7-day forecast) plus a data-driven Weather dashboard with line/bar/pie charts and aggregate stat cards (BKL-263)
- `Sensiolabs\LumineAdminBundle\DataProvider\InMemoryCriteriaEvaluator` — public in-memory executor for a `GenericDataQuery` criteria tree (promoted from the test fixtures), reusable by custom in-memory/remote/file data providers; backed-enum record values compare by their backing value (BKL-275)
- Demo app: the Weather domain now sources its 10-city/7-day forecast from the live Open-Meteo API (CC BY 4.0, no API key) through a dedicated scoped HTTP client, with responses cached for 1h and a deterministic in-memory fallback when the network is unavailable; attribution shown on the Weather dashboard subtitle (BKL-274)
- 12 additional bundle locales — `ar` (RTL), `cs`, `da`, `el`, `fi`, `hu`, `ja`, `ko`, `ru`, `tr`, `uk`, `zh_CN` — bringing the bundle to 20 locales, each with full key parity against `en` (machine-translated, flagged for native review in `CONTRIBUTING.md`); `ar` is the first shipped RTL locale, exercising the existing `lumine_admin.rtl_locales` support (BKL-272)
- `ModalAction` implements `TooltipActionInterface` (via `TooltipActionTrait`): `withTooltip()` on a modal action now renders an escaped `title` tooltip (previously a silent no-op) (BKL-273)
- Per-resource data-provider routing: `#[AsDataProvider(Foo::class)]` / the `lumine_admin.data_provider` tag register a `DataProviderInterface` implementation for specific resource classes; `DataProviderRegistry` (aliased to `DataProviderInterface`) routes each operation to the declared provider with the previous global alias as fallback and dirty-set `flush()` semantics — zero tagged providers keeps the historical single-alias behavior unchanged (BKL-277)
- `symfony/ux-twig-component` promoted to a direct dependency (`^2.33|^3.0`); 8 presentational partials of `templates/components/` migrated to anonymous TwigComponents with typed props and `{{ attributes }}` on the root element, under new component names: `<twig:LumineAdmin:StatsCard>`, `<twig:LumineAdmin:Table>`, `<twig:LumineAdmin:Pagination>`, `<twig:LumineAdmin:FlashMessages>`, and the four `<twig:LumineAdmin:widgets:BarChart|LineChart|PieChart|TableWidget>`; the legacy snake_case widget template paths (`@LumineAdmin/components/widgets/*.html.twig`) are kept as one-line compatibility wrappers so `WidgetInterface::getTemplate()` keeps working for consuming apps (BKL-279)
- `symfony/ux-turbo` declared as a Composer `suggest` (the bundle only relies on the `<turbo-frame>` custom element, not on any PHP feature of the package); `README.md` Requirements and `docs/assets.md` now document that consuming applications must add `@hotwired/turbo` to their importmap for modal actions and the inline create form to work, and describe the resulting symptom (frame stuck loading) when it is missing (BKL-280)
- The four layout-level modal partials of `templates/components/` — `confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig`, `inline_create_modal.html.twig` — migrated to anonymous TwigComponents (`<twig:LumineAdmin:ConfirmDeleteModal>`, `<twig:LumineAdmin:ModalActionModal>`, `<twig:LumineAdmin:ModalCrudModal>`, `<twig:LumineAdmin:InlineCreateModal>`) with `{{ attributes }}` on the root element; the `<turbo-frame>` ids (`modal-action-frame`, `lumine-modal-crud-frame`, `inline-create-frame`) and the Stimulus `data-controller`/target attributes are kept as static literals, unchanged, so the existing controllers and server-rendered Turbo Stream responses keep targeting them by name (BKL-283)
- The remaining layout macro/include templates of `templates/components/` — `_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig` — and the global navigation templates `sidebar.html.twig`/`notifications_panel.html.twig` migrated to anonymous TwigComponents (`<twig:LumineAdmin:Section>`, `<twig:LumineAdmin:FieldRow>` (new, extracted from the `field_row` macro), `<twig:LumineAdmin:FormFields>`, `<twig:LumineAdmin:Callout>`, `<twig:LumineAdmin:Tabs>`, `<twig:LumineAdmin:Wizard>`, `<twig:LumineAdmin:PageShowcase>`, `<twig:LumineAdmin:Sidebar>`, `<twig:LumineAdmin:NotificationsPanel>`), completing the TwigComponent migration effort started in BKL-279; `{{ attributes }}` is rendered on every component's root element except `FormFields` (a rootless multi-component fragment) (BKL-284)

### Changed

- The eight built-in filters (`TextFilter`, `BooleanFilter`, `TernaryFilter`, `EntityFilter`, `DateRangeFilter`, `NumberRangeFilter`, `SelectFilter`, `QueryBuilderFilter`) now build neutral criteria expressions via `DataQueryInterface::where()` instead of reaching into a Doctrine `QueryBuilder`, so the same filter classes can run against non-Doctrine data providers (BKL-265)
- Migrated the last inline `style` attribute in a bundle template (`infolist/_entry.html.twig`) to a CSS custom property consumed by a utility class, keeping bundle and demo templates free of static inline styles (BKL-262, `/twig-declass`)
- The ORM-agnostic autocomplete path now restricts its search allowlist to text fields via the new `ResourceMetadataInterface::isTextSearchable()`, matching the Doctrine path (previously any non-association mapped field was searchable) (BKL-267)
- Extracted the duplicated ORM-agnostic query construction from the resource-list and export paths into `AbstractResource::buildGenericDataQuery()`, symmetric to `buildFilteredQueryBuilder()` (BKL-268)
- A resource whose entity class is not Doctrine-mapped (a DTO) now routes through the neutral `GenericDataQuery` path at every decision point (list, count, export, adjacent-record navigation, global search, autocomplete; summary row and tab badges degrade to empty) even when `doctrine/orm` is installed, decided per resource via `ClassMetadataFactory::isTransient()`; the demo Weather domain drops its `setWeatherCriteria()`/empty-QueryBuilder side-channel and executes the neutral query through the promoted evaluator (BKL-275)
- Promoted the rich stable multi-key in-memory sort into the public `InMemoryCriteriaEvaluator::sort()`; the in-memory fixture provider and the Weather demo provider both delegate to it (BKL-274)
- Dashboard `getTitle()`/`getSubtitle()` values without a `nav.`/`dashboard.` prefix are now resolved through the app's default `messages` translation domain (page title, breadcrumb and heading); bundle-prefixed keys keep resolving in the bundle domain and plain literals render unchanged via the translator's id fallback — no BC break; the three demo dashboards migrate to localized `dashboard_page.<slug>.*` keys (BKL-276)
- Symfony 8 constraints: all `symfony/*` requirements widened to `^6.4|^7.0|^8.0` (root + demo app) while keeping the minimum PHP at `>=8.3` — projects on PHP 8.4 can install the bundle with Symfony 8, PHP 8.3 projects stay on Symfony 7; forward-compat deprecations fixed (`TaggedLocator`→`AutowireLocator`, `Voter::voteOnAttribute` `?Vote` parameter, `property_info`/Doctrine config, routing `errors.php`, Twig `??` precedence); CI gains a PHP-8.4/Symfony-8.0 matrix job. Note: Symfony 8 itself requires PHP ≥ 8.4, so native SF8 runs only on PHP 8.4+ (BKL-271)
- ⚠️ **Potentially breaking:** the legacy template paths `@LumineAdmin/components/stats_card.html.twig`, `table.html.twig`, `pagination.html.twig` and `flash_messages.html.twig` are removed (renamed in PascalCase as anonymous TwigComponents, see Added above); any consuming app overriding one of these templates by path must switch to overriding the corresponding `<twig:LumineAdmin:*>` component template instead (BKL-279)
- `lumine_toast_controller.js`, `lumine_modal_action_controller.js` and `lumine_modal_crud_controller.js` are now lazy-loaded (`stimulusFetch: 'lazy'`), matching the rest of the non-global Stimulus controllers; `lumine_layout_controller.js` and `lumine_confirm_modal_controller.js` stay eager as globally-present components; `<twig:LumineAdmin:FlashMessages>` now always renders its `data-controller="lumine-toast"` container (previously omitted when there was no flash message), so the lazy controller has a stable element to connect to (BKL-281)
- `GlobalSearchComponent` (topbar, rendered on every admin page) now renders with `loading: 'lazy'` instead of eagerly on first page load, deferring its LiveComponent AJAX render until the element scrolls into view (near-immediate in practice, since the search bar sits in the always-visible topbar); a lightweight static placeholder (search icon + disabled input, same translated label) is shown until then. The three hardcoded inline SVGs in `templates/components/GlobalSearch.html.twig` (magnifying glass, loading spinner, result-row arrow) are replaced with `ux_icon()` calls (`heroicons:magnifying-glass`, `heroicons:arrow-path`, `heroicons:arrow-right`), matching the rest of the bundle (BKL-282)
- ⚠️ **Potentially breaking:** the legacy template paths `@LumineAdmin/components/confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig` and `inline_create_modal.html.twig` are removed (renamed in PascalCase as anonymous TwigComponents, see Added above); any consuming app overriding one of these templates by path must switch to overriding the corresponding `<twig:LumineAdmin:*>` component template instead (BKL-283)
- ⚠️ **Potentially breaking:** the legacy template paths `@LumineAdmin/components/_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig`, `sidebar.html.twig` and `notifications_panel.html.twig` are removed (renamed in PascalCase as anonymous TwigComponents, see Added above); any consuming app overriding one of these templates by path, or importing the `field_row` macro from `_section.html.twig`, must switch to the corresponding `<twig:LumineAdmin:*>` component instead (BKL-284)

## [0.9.0] — 2026-05-22

### Added

- **E9 — Tests & Quality**
  - Controller edge case tests: 404 (unknown slug), 403 (unconfigured action), 422 (invalid form)
  - Maker tests via `CommandTester`: field detection from ClassMetadata, default options, unknown entity guard
  - Lines coverage: 80.72% (PCOV)

- **E8 — Maker interactive mode**
  - `make:admin:resource` guided wizard: entity autocomplete, delete toggle, role prompt, summary before generate

- **E7 — Charts & Dashboard**
  - `AbstractDashboard` + `DashboardRegistry` — pluggable dashboard via tagged service
  - `StatsCard`, `PieChart`, `LineChart`, `BarChart` widgets
  - Stimulus `chart_controller.js` + Chart.js v4 via AssetMapper importmap

- **E6 — LiveComponent tests**
  - `ResourceListComponentTest`: live search, sort ASC/DESC, pagination pages 1 & 2

- **E4 — Missing views**
  - `ShowAction` + `show.html.twig` detail view
  - Runtime dark mode toggle (navbar button + `localStorage`)

- **E3 — Field system**
  - `LayoutTag` enum: `HIDE_ON_INDEX`, `HIDE_ON_FORM`, `ONLY_ON_DETAIL`
  - API: `hideOnIndex()`, `hideOnForm()`, `onlyOnDetail()`

- **E2 — CRUD hooks**
  - `AbstractResource::findDataCollection()` — overridable QueryBuilder
  - `AbstractResource::findDataItem()` — overridable entity lookup

- **E1 — i18n**
  - EN + FR translations (`translations/AdminBundle.{en,fr}.yaml`)
  - 30+ keys: actions, nav, flash messages, pagination, modal

### Changed

- Widget fluent setters renamed to `with*` prefix (`withData()`, `withColors()`, `withDescription()`)

---

## [0.1.0] — Initial

### Added

- `AbstractResource` + `#[AsAdminResource]` attribute
- `ResourceRegistry` with auto-tagging via `registerForAutoconfiguration()`
- `AdminController` — dynamic CRUD (list, new, edit, delete)
- `ResourceListComponent` — LiveComponent with live search, sort, pagination
- Fields: `TextField`, `EmailField`, `NumberField`, `BooleanField`, `DateTimeField`, `RelationField`
- Actions: `CreateAction`, `EditAction`, `DeleteAction`, `ShowAction` + `requireRole()`
- `AdminRouteLoader` — dynamic routes from `%admin.route_prefix%`
- Tailwind CSS v4 layout with Alpine.js sidebar, flash toasts, confirm delete modal
- `make:admin:resource` Maker command
- Docker dev stack (PHP 8.3-FPM, Nginx, PostgreSQL 16)
