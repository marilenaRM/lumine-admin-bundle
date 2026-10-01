# Maintainer Audit

Date: 2026-06-08

Re-measured: 2026-10-01 (BKL-396), after a first correction on 2026-09-30 (BKL-390). The statements of fact about this repository were checked against the code at commit `ce6ac4e`. A finding that no longer holds is rewritten to the current state, and the original finding is kept in the past tense where it explains the history. Opinions and recommendations are those of the original audit. The Demo App findings concern the separate `lumine-admin-app` repository and were not re-measured. The sentences on search escaping, soft-delete reflection and `Stringable` identifiers describe the fixes of BKL-394, BKL-392 and BKL-393, merged together with this revision.

Scope: repository analysis only. No production code was changed.

## Executive Summary

LumineAdminBundle is no longer a minimal CRUD MVP. The current source exposes a broad admin-bundle surface: resource discovery, generated CRUD routes, LiveComponent list/search/filtering, global search, dashboard widgets, rich field types, form layouts, import/export, bulk and modal actions, relation managers, soft delete, a maker, bundled translations and assets.

The architecture is recognizable and Symfony-aligned: the bundle uses `AbstractBundle`, autoconfiguration tags for resources and dashboards, a service route loader, private-by-default service wiring, Twig templates, Stimulus controllers for client-only behavior, and LiveComponent for server-reactive lists/search.

At the time of the audit, the main maintainer risk was not missing features but release discipline: the public API had grown faster than the docs, tests, validation script, and backlog metadata, and several features were implemented but undocumented or only lightly covered. The demo app acted as both showcase and integration fixture without a clear contract for what must stay stable. It has since moved to the separate `lumine-admin-app` repository, and the bundle's own fixture is the test application under `tests/Application/`.

## Repository Map

- `src/LumineAdminBundle.php`: bundle configuration, default parameters, autoconfiguration, asset/translation/Twig/stimulus prepend wiring.
- `config/services.yaml`: bundle service discovery, resource and dashboard tagged iterators, route loader registration.
- `config/routes.yaml` and `src/Routing/AdminRouteLoader.php`: generated admin routes from `lumine_admin.route_prefix`.
- `src/Resource/AbstractResource.php`: primary extension point for entity class, fields, actions, filters, permissions, query overrides, soft delete, navigation badge, global search, relation managers.
- `src/Controller/AdminController.php`: CRUD orchestration, export/import, bulk actions, soft delete restore, relation manager CRUD, modal action forms.
- `src/Component/ResourceListComponent.php`: list LiveComponent with URL-persisted search, pagination, sorting, filters, soft-delete toggle, row/action resolution.
- `src/Component/GlobalSearchComponent.php`: resource-wide global search LiveComponent.
- `src/Field`, `src/Filter`, `src/Action`, `src/Dashboard`, `src/Navigation`, `src/Relation`: public API families.
- `templates/`, `assets/controllers/`, `translations/`: bundled UI, Stimulus behavior, and the `LumineAdminBundle` translation domain in 20 locales.
- `tests/Application/`: the Symfony test application (`LumineAdmin\Tests\Application\Kernel`) that the bundle's own test suite boots. The demo application lives in the separate `lumine-admin-app` repository.
- `tests/`: unit, functional, component and integration PHPUnit tests, plus the Vitest tests under `tests/js/`.
- `BACKLOG.md`: the ticket list. `ROADMAP.md`, `DECISIONS.md` and `RELEASE_CHECKLIST.md`: roadmap, decision log and release checklist. `docs/internal/archive/`: the historical backlogs.

## Public API Assessment

The main public contract is resource classes extending `AbstractResource`. This is pragmatic and easy to adopt, but it makes every public/protected method on `AbstractResource`, every field/action/filter constructor, and every route name a de facto API.

Current extension points that should be treated as stable:

- `getEntityClass()`, `configureFields()`, `configureActions()`.
- Permission hooks: `canCreate()`, `canEdit()`, `canDelete()`, `canShow()`, and record-level show/edit/delete hooks.
- Query hooks: `findDataCollection()` and `findDataItem()`.
- Optional hooks: filters, bulk actions, row actions, modal actions, relation managers, global search fields.
- Dashboard hooks: `configureWidgets()` and `configureNavigation()`.

Before tagging a stable release, each public class family needs an explicit support posture:

- Which methods are stable user API.
- Which classes are extension points.
- Which classes are internal implementation details.
- Which route names and template blocks are supported for downstream customization.

`docs/public-api.md` now gives that posture: stability levels, the stable extension points of each family, the supported routes and Twig blocks, the internal classes and services, and the policy for public and protected methods.

## Architecture Strengths

- Bundle bootstrapping is compact and idiomatic for modern Symfony. `AbstractBundle::configure()`, `prependExtension()`, `loadExtension()`, and autoconfiguration are used coherently.
- Resource and dashboard discovery use explicit tags with tagged iterators, which keeps application integration simple.
- The LiveComponent list is correctly rooted with `{{ attributes }}` and uses URL-backed live props for shareable state.
- Stimulus controllers are narrowly scoped and generally clean up listeners/resources in `disconnect()` where needed.
- At the time of the audit, the demo app exercised real workflows: tabs, wizard, relation managers, import, export, modal actions, dynamic dashboard widgets, badges, filters, and global search. The demo now lives in the `lumine-admin-app` repository.
- Tests are not limited to smoke tests. There are focused field/action/filter unit tests, component tests, and functional controller coverage.

## Release Blockers

1. `bin/agent-check` was empty; it is now implemented.

   `bin/agent-check` is the canonical local gate described under "Running validation" in `CONTRIBUTING.md`. Through the Docker Compose `php` service it runs `composer validate`, PHPStan, the PHPUnit suite after creating the test database if needed and updating its schema, then `lint:container`, `lint:twig templates` and `lint:yaml --parse-tags config`; it then runs the Vitest suite on the host through `bin/test-js`, which skips it when npm is absent. CI does not call it (see Validation and CI).

2. Documentation was behind the implemented public API; the APIs this audit listed are now documented.

   Import actions and modal actions are covered in `docs/actions.md`, relation managers in `docs/relations.md`, the wizard layout in `docs/layouts.md`, global search in `docs/resources.md`, record-level permissions and hidden/read-only fields in `docs/security.md`, table widgets and dynamic widget callbacks in `docs/dashboard.md`, the restore route in the route table of `docs/configuration.md`, and the eight concrete filters in `docs/filters.md`. `ImportAction::withColumnMapping()` is not documented in any reference page under `docs/` or on the website.

3. Backlog files were stale and internally inconsistent; they are now consolidated.

   `BACKLOG.md` is the ticket list, with `ROADMAP.md`, `DECISIONS.md` and `RELEASE_CHECKLIST.md` beside it at the repository root. The older Markdown backlogs, `docs/internal/archive/BACKLOG-BUNDLE.md` and `docs/internal/archive/BACKLOG-DEMO.md`, open with a banner marking them as historical. Whether every ticket status matches the source was not re-measured here.

4. Static analysis is in place; coding-style gates are not.

   PHPStan runs at level 0 (`phpstan.neon`) in `bin/agent-check`, in `make phpstan` and in the CI `PHPStan` job. `bin/agent-check` also runs the `lint:container`, `lint:twig` and `lint:yaml` commands, which CI does not. The repository has no coding-style fixer, Rector or Psalm configuration. Given the broad public API and dynamic form/query behavior, a higher PHPStan level and a coding-style check remain part of release quality.

5. Optional dependencies are now declared and documented.

   XLSX export checks for `PhpOffice\PhpSpreadsheet` at runtime and exposes `lumine_xlsx_available` as a Twig global. `composer.json` lists `phpoffice/phpspreadsheet`, `doctrine/orm`, `doctrine/doctrine-bundle` and `symfony/ux-turbo` under `suggest`, and the frontend expectations (AssetMapper and importmap, Tailwind, Stimulus, LiveComponent, Chart.js) are documented in `docs/assets.md` and in the "Requirements" section of `README.md`.

## High-Priority Findings

### Validation and CI

- CI (`.github/workflows/ci.yml`) runs the PHPUnit suite through the Dagger module on every cell of `.dagger/src/matrix-versions.json`, the single list of tested PHP, Symfony and Doctrine ORM combinations, which covers both Doctrine ORM majors that `composer.json` allows. It also runs PHPStan, `composer validate`, a coverage report uploaded to Codecov, and the Vitest suite. It runs no frontend asset build, no coding-style check and none of the Symfony lints, and has no deprecation budget beyond `SYMFONY_DEPRECATIONS_HELPER=weak` in `phpunit.xml.dist`.
- The Makefile `test` target recreates the test database and runs PHPUnit through Docker Compose, and `bin/agent-check` wraps the full local gate (see Release Blockers).
- The root `phpunit.xml.dist` is the only PHPUnit configuration. Its `KERNEL_CLASS` is `LumineAdmin\Tests\Application\Kernel`, the test application under `tests/Application/`, and its single `AdminBundle` suite runs `tests/Unit`, `tests/Functional`, `tests/Component` and `tests/Integration`.

### Documentation

- README's "Documentation" section links 12 of the 17 Markdown pages directly under `docs/`; `docs/assets.md`, `docs/rtl.md`, `docs/stimulus-controllers.md` and `docs/GUIDE-UTILISATEUR.md` are not linked from it, and `docs/demo-coverage.md` is replaced by a link to the demo application's own matrix.
- The route table of `docs/configuration.md` and its copy in `website/src/content/docs/configuration.md` are guarded by `tests/Unit/Infra/DocumentedRoutesTest.php`: every documented route must exist with the same path and methods, every generated route must be documented, the row count must match the route loader, and the documented controller must match it.
- Layouts, actions and filters have dedicated references (`docs/layouts.md`, `docs/actions.md`, `docs/filters.md`) alongside `docs/fields.md`.
- No class under `src/` declares a static `new()` factory, and the field, action and filter APIs use `make()`, so the `new()`/`make()` mix this audit reported is gone.

### Security

- Global admin access is consistently guarded by `lumine_admin.security.guard_role`.
- Resource-level and action-level permissions are supported, plus record-level hooks for show/edit/delete.
- Export is authorized by its own `LUMINE_ADMIN_EXPORT` attribute, which the bundle's fallback `ResourcePermissionVoter` resolves with `canShow()`. `docs/security.md` documents both the attribute and its fallback mapping, and states that `canShowRecord()` is not applied to each exported row.
- Modal actions check the global guard role, the modal action's `requireRole()`, its `visibleWhen()`/`disabledWhen()` against the record, and `LUMINE_ADMIN_EDIT` on the record unless the action calls `skipRecordPermissionCheck()`; the fallback voter resolves that attribute with `canEdit()` then `canEditRecord()`. The "Modal Actions" section of `docs/security.md` documents these checks.
- Import checks the global guard role, that an `import` action is configured, `LUMINE_ADMIN_IMPORT` (resolved by the fallback voter with `canCreate()`), the import action's `requireRole()` and its `visibleWhen()`/`disabledWhen()`, which is a reasonable default.
- The "Hidden and Read-Only Fields" section of `docs/security.md` defines hidden and read-only fields as presentation only, not a security boundary, whereas a field's `setPermission()` is enforced by `FieldCollection` and `FormSectionBuilder`.

### Doctrine and Query Behavior

- `findDataCollection()` may return a `QueryBuilder` with any root alias; `e` is only the alias its default implementation uses. On the Doctrine path the bundle reads the root alias from the returned query builder (`AbstractResource::resolveRootAlias()`, which throws a `\LogicException` when there is none) and uses it for the soft-delete condition, search, relation joins, sorting, filters, counts and exports. `ResourceListComponent`, the Previous/Next lookup and `DoctrineOrmDataProvider::countCollection()` read it from the query builder too. A filter extending `AbstractFilter` whose field is a relation path (`relation.field`) is applied on that relation's join alias, and skipped when `relation` is not an association; any other such filter whose alias is `e`, the default, is rewritten to the detected alias, and one given another alias with `setAlias()` keeps it. Code that builds its own query instead of starting from `findDataCollection()`, for example `GlobalSearchComponent` and `buildGenericDataQuery()` (used when there is no `EntityManager` or the entity is transient), uses its own fixed `e` alias.
- `buildFilteredQueryBuilder()` calls `ClassMetadata::getSingleIdentifierFieldName()` for the default sort and the reorder tie-break, and Doctrine throws a `MappingException` for an entity with a composite identifier. Composite identifiers are unsupported: the list, the export and the record pages (show, edit, delete, restore, replicate, relations) all fail on them, because `findDataItem(int|string $id)` takes a scalar identifier, which the default Doctrine provider resolves with `find($id)`, and the Previous/Next lookup calls `buildFilteredQueryBuilder()`. Counting uses `COUNT(<root alias>)`, which Doctrine resolves to the first identifier field; it does not call `getSingleIdentifierFieldName()`. The generated routes constrain `{id}` to `[^/]+` rather than to digits, so they accept any non-slash string and plain string identifiers work. `getEntityIdentifier()` casts an identifier object that implements `\Stringable`, such as a Symfony `Uuid`, to its string form (BKL-393). The neutral `buildGenericDataQuery()` path sorts by a fixed `e.id` by default.
- Search applies a case-insensitive `LIKE` on `LOWER(<root alias>.<field>)` to the searchable fields the current user may see. `LikePattern` escapes the `LIKE` wildcards in the user's input, and every `LIKE` the bundle builds from it declares its escape character with an explicit `ESCAPE` clause (BKL-394), so a search containing `%` or `_` matches them literally whatever the platform's default escape character. Nothing in the list search checks that a searchable field maps to a string column or is not an association; that still needs either a constraint or a test.
- Soft delete is supported through `SoftDeletableInterface`, or through a `deletedAt` property fallback. `isSoftDeletable()` accepts the fallback only when the property is typed `?\DateTimeImmutable` or `?\DateTimeInterface`; any other type is ignored. `isEntityDeleted()`, `softDelete()` and `restore()` then read and write the property by reflection on `getEntityClass()` rather than on the runtime class of the entity, so a Doctrine proxy sees a private `deletedAt` declared on the entity class (BKL-392). The convention is documented under "Soft Delete" in `docs/resources.md`.

### Frontend and UX

- LiveComponent usage is appropriate for resource lists and global search.
- Stimulus controllers are correctly used for local behavior: tabs, wizard, slug, tags, rich text, collection rows, chart lifecycle, modal action dialog, password reveal, bulk selection.
- The templates carry no Alpine.js attribute (`x-data`, `x-show`, `x-on:`, `@click`): DEC-006 removed Alpine.js in favor of Stimulus, and `docs/assets.md` states that the bundle does not require it. The public website still names Alpine.js in its landing-page tagline (`website/src/content/docs/index.mdx`) and in its `CollectionField` description (`website/src/content/docs/fields.md`).
- `symfony/ux-icons` is now a required dependency and 5 template files render icons through it, but 28 template files and 3 Stimulus controllers (`lumine_builder_controller.js`, `lumine_collection_controller.js`, `lumine_tags_controller.js`) still carry inline SVG, which is hard to theme and maintain.
- Chart.js is imported in `assets/controllers/chart_controller.js`; the "Chart.js" section of `docs/assets.md` documents adding it to the consuming application's importmap.

### Demo App

The demo application moved to the separate `lumine-admin-app` repository; this repository keeps the test application under `tests/Application/`. The findings below are the original audit's and were not re-measured against `lumine-admin-app`, except the navigation finding, re-measured against the test application.

- The demo is valuable and broad. It should be treated as an integration contract, not merely a screenshot fixture.
- The duplicate `OrderResource` navigation entry this audit reported concerns the demo's dashboard; the test application's `AppDashboard` (`tests/Application/src/Admin/AppDashboard.php`) has listed it in a single group since this repository was created.
- Demo resources include business logic in closures for actions/imports. That is acceptable for a demo, but docs should distinguish demo shortcuts from recommended app architecture.
- The demo app's `extra.symfony.allow-contrib` is false while README installation notes mention contrib recipes. That may be intentional for local path development, but it is another place where setup expectations should be clarified.

## Medium-Priority Findings

- `GlobalSearchComponent::getResults()` validates the configured global search fields, against the entity's `ClassMetadata` on the Doctrine path and against the data provider's resource metadata otherwise, and throws an `\InvalidArgumentException` naming the resource and the invalid fields; `testInvalidFieldThrowsInvalidArgumentException` in `tests/Component/GlobalSearchComponentTest.php` covers it. An association name passes this check.
- `ResourceRegistry` throws a `\LogicException` naming both resource classes when two resources share a slug, and an `\InvalidArgumentException` for a slug listed in `ResourceRegistry::RESERVED_SLUGS`; `tests/Unit/Registry/ResourceRegistryTest.php` covers both.
- `DashboardRegistry` throws a `\LogicException` when two dashboards declare the same non-empty slug, and `get()` returns the first dashboard marked as default, else the first one registered; `tests/Unit/Dashboard/DashboardRegistryTest.php` covers the duplicate slug.
- Import reads the first CSV row as the header. With `withColumnMapping()`, the header names select the columns, and a mapped header missing from the file is not reported. Without it, that row is skipped without being checked and values are mapped by position to `withColumns()`, as `docs/actions.md` documents. No test feeds a header that lacks a configured column.
- CSV and XLSX export strip tags, decode HTML entities, replace tabs and carriage returns with spaces and prefix a value beginning with `=`, `+`, `-` or `@` with a single quote; XLSX writes every cell as an explicit string. `tests/Functional/AdminControllerTest.php` covers the prefixes for both formats and the tab and carriage-return replacement for CSV.
- Doctrine ORM is optional: `composer.json` lists `doctrine/orm` under `suggest` and `require-dev`, not `require`, and README marks it optional. README's "Requirements" section lists fewer Symfony majors than `composer.json` allows and the CI matrix tests (tracked in BKL-270); keep README, docs, `composer.json` and the CI matrix aligned.
- README lists `symfony/asset-mapper` and `symfony/asset` under the consuming application's UI integration, not under the bundle package, which matches `composer.json`, where both are `require-dev` only.

## Test Coverage Observations

The original audit counted 50 test files. At commit `ce6ac4e` the repository had 276 PHPUnit test files (193 unit, 65 functional, 9 component, 9 integration) and 36 Vitest files under `tests/js/`, counted with `git ls-tree -r --name-only ce6ac4e tests | grep -c 'Test\.php$'` and `git ls-tree -r --name-only ce6ac4e tests/js | grep -c '\.test\.js$'`. Existing coverage appears broad for field value rendering and core CRUD flows.

The additional coverage this audit recommended, with the tests that now provide it:

- Bundle configuration tree defaults and custom values: `tests/Unit/DependencyInjection/LumineAdminBundleTest.php`.
- Route loader output, including route names, methods, prefixes, and ID constraints: `tests/Unit/Routing/AdminRouteLoaderTest.php` and `tests/Unit/Infra/DocumentedRoutesTest.php`.
- Resource registry duplicate slug behavior: `tests/Unit/Registry/ResourceRegistryTest.php`.
- Export authorization and format behavior: the export tests of `tests/Functional/AdminControllerTest.php`.
- Import success/error/batch behavior: the import tests of `tests/Functional/AdminControllerTest.php`.
- Modal action authorization, validation failure, domain exception, and success: the modal action tests of `tests/Functional/AdminControllerTest.php`.
- Relation manager create/edit/delete authorization and ownership checks: the relation tests of `tests/Functional/AdminControllerTest.php` and `tests/Functional/RelationManagerConditionalActionsTest.php`.
- Global search permissions, soft delete exclusion, and invalid field configuration: `tests/Component/GlobalSearchComponentTest.php`.
- Demo-level smoke tests for the advanced resources that serve as examples: these belong to `lumine-admin-app` and were not re-measured.

## Documentation Plan

The docs split this audit suggested is in place: `docs/resources.md`, `docs/actions.md`, `docs/filters.md`, `docs/layouts.md`, `docs/relations.md`, `docs/dashboard.md`, `docs/security.md` and `docs/assets.md` all exist.

## Backlog Hygiene

The backlog has been split, under other names than this audit suggested: `ROADMAP.md`, `DECISIONS.md` and `RELEASE_CHECKLIST.md` sit at the repository root beside `BACKLOG.md`, and the older backlogs are archived under `docs/internal/archive/`, the two Markdown ones behind a banner marking them as historical.

## Suggested Release Checklist

The authoritative checklist is now `RELEASE_CHECKLIST.md`; the list below is this audit's original suggestion.

- `bin/agent-check` is implemented and runs the same checks locally and in CI.
- All public API docs are current.
- README requirements match `composer.json`.
- Optional dependencies are declared in `suggest` and documented.
- CI includes PHPUnit, static analysis, coding style, and frontend asset validation.
- Demo app install path is documented and reproducible.
- Backlog status is reconciled with source.
- CHANGELOG documents the current public surface and BC expectations.

## Immediate Next Steps

1. Implement `bin/agent-check` as the canonical Docker-based quality gate. Done; CI does not call it.
2. Reconcile README and docs with the actual route loader, public APIs, and composer requirements. The route table is guarded by a test and `docs/public-api.md` classifies the public API; README's Symfony requirement still lags `composer.json` (BKL-270).
3. Add static analysis and coding-style tooling before expanding features. PHPStan is in place at level 0; there is no coding-style tooling.
4. Decide whether Alpine.js remains part of the public frontend contract or is replaced by Stimulus. Decided by DEC-006: replaced by Stimulus.
5. Convert stale backlog content into current roadmap, decision log, and release checklist. Done: `ROADMAP.md`, `DECISIONS.md`, `RELEASE_CHECKLIST.md`.
