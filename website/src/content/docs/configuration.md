---
title: Configuration Reference
description: All lumine_admin.yaml keys, route table, and bundle configuration options.
---

## Full configuration

Every key below is optional and shown with the default applied by the
configuration tree (`LumineAdmin\LumineAdminBundle::configure()`). The block is
exhaustive: it lists every node the bundle accepts.

```yaml
# config/packages/lumine_admin.yaml
lumine_admin:
    title: 'Administration'      # Displayed in the navbar and browser <title>
    route_prefix: '/admin'       # URL prefix for all admin routes
    primary_color: 'indigo'      # Tailwind color name for buttons and accents
    dark_mode: false             # Static default — users can toggle at runtime
    showcase_features: false     # Demo/dev only — never force true in production
    locales: ['en', 'fr']        # Locales exposed in the admin language switcher
    rtl_locales: ['ar', 'he', 'fa', 'ur']   # Locales rendered right-to-left

    security:
        guard_role: 'ROLE_ADMIN'     # Role required to access any admin page
        logout_route: 'app_logout'   # Route behind the sidebar logout link

    events:
        enabled: true              # Master switch for all CRUD events
        create: true               # Dispatch BeforeCreate / AfterCreate
        update: true               # Dispatch BeforeUpdate / AfterUpdate
        delete: true               # Dispatch BeforeDelete / AfterDelete
        replicate: true            # Dispatch BeforeReplicate / AfterReplicate

    impersonation:
        enabled: false             # Opt-in: show switch_user UI in the sidebar

    audit_log:
        enabled: false             # Opt-in: persist CRUD mutations
        entity_class: null         # FQCN of your audit-log entity — required
```

## Keys

The most frequently tuned keys are detailed below. `showcase_features`,
`locales`, `rtl_locales`, `events`, `impersonation` and `audit_log` are
documented in the repository's [full configuration
reference](https://github.com/marilenaRM/lumine-admin-bundle/blob/main/docs/configuration.md).

### `title`

| Default | Type |
|---|---|
| `'Administration'` | `string` |

Displayed in the sidebar header, page `<title>`, and flash messages.

### `route_prefix`

| Default | Type |
|---|---|
| `'/admin'` | `string` |

Prefix for all auto-generated routes (`admin_dashboard`, `admin_resource_list`, etc.). Change it if `/admin` conflicts with an existing route.

### `primary_color`

| Default | Type |
|---|---|
| `'indigo'` | `string` |

Any Tailwind v4 color name: `blue`, `violet`, `emerald`, `rose`, etc. Used for primary buttons and focus rings.

The base layout maps the semantic `primary-*` CSS variables to this palette at
runtime. Import Tailwind with `theme(static)` and declare the `primary` namespace
as shown in the Getting Started stylesheet, so every selectable palette is emitted
by the host stylesheet.

### `dark_mode`

| Default | Type |
|---|---|
| `false` | `bool` |

Static default loaded on first visit. Users can toggle dark mode at runtime via the navbar button; the choice is stored in `localStorage`.

### `security.guard_role`

| Default | Type |
|---|---|
| `'ROLE_ADMIN'` | `string` |

Minimum role required to access **any** admin page. Individual actions can require a stricter role via `->requireRole()` or resource-level `canCreate/Edit/Delete/Show()`.

### `security.logout_route`

| Default | Type |
|---|---|
| `'app_logout'` | `string` |

Name of the application route behind the logout link rendered at the bottom of
the admin sidebar, next to the current user. The bundle does not declare this
route — it belongs to your firewall configuration.

The value is exposed to Twig as `admin.logout_route`, alongside
`admin.logout_route_exists`, which is `true` only when the name resolves in the
router's route collection. The sidebar renders the link under that condition, so
a missing or misspelled route name hides the logout link instead of raising an
error. If the logout link never appears, check that the route name configured
here matches the one declared by your firewall.

The bundle never redirects to a login page itself: unauthenticated or
insufficiently privileged requests raise Symfony's standard
`AccessDeniedException`, which your firewall's entry point handles. There is no
`login_route` option.

---

## Routes

Routes are generated automatically from `route_prefix`:

| Name | Path | Route methods | Action |
|---|---|---|---|
| `admin_dashboard` | `/admin` | ANY | Dashboard |
| `admin_dashboard_slug` | `/admin/dashboard/{slug}` | GET | Dashboard by slug (multiple dashboards) |
| `admin_locale_switch` | `/admin/_locale` | POST | Persist the selected admin locale in the session |
| `admin_notifications_mark_read` | `/admin/_notifications/mark-read` | POST | Mark one or all notifications as read |
| `admin_notifications_clear` | `/admin/_notifications/clear` | POST | Clear all notifications |
| `admin_autocomplete` | `/admin/autocomplete/{resourceSlug}/{field}` | GET | AJAX autocomplete for RelationField |
| `admin_inline_create_form` | `/admin/inline-create/{resourceSlug}` | GET | Inline create form |
| `admin_inline_create_submit` | `/admin/inline-create/{resourceSlug}` | POST | Inline create submit |
| `admin_reactive_compute` | `/admin/reactive/compute` | POST | Computes server-side values for reactive computed fields. |
| `admin_resource_reorder` | `/admin/{resourceSlug}/reorder` | POST | Drag-and-drop reorder |
| `admin_resource_list` | `/admin/{resourceSlug}` | ANY | List (LiveComponent) |
| `admin_resource_new` | `/admin/{resourceSlug}/new` | ANY | Create |
| `admin_resource_export` | `/admin/{resourceSlug}/export` | GET | CSV export (`?format=xlsx` for Excel if `phpoffice/phpspreadsheet` is installed) |
| `admin_resource_import` | `/admin/{resourceSlug}/import` | GET/POST | CSV import |
| `admin_relation_list` | `/admin/{resourceSlug}/{id}/relation/{relationship}` | GET | List related records on a dedicated page |
| `admin_relation_new` | `/admin/{resourceSlug}/{id}/relation/{relationship}/new` | GET/POST | Create related record |
| `admin_relation_edit` | `/admin/{resourceSlug}/{id}/relation/{relationship}/{relId}/edit` | GET/POST | Edit related record |
| `admin_relation_delete` | `/admin/{resourceSlug}/{id}/relation/{relationship}/{relId}/delete` | POST | Delete related record |
| `admin_resource_show` | `/admin/{resourceSlug}/{id}` | ANY | Detail |
| `admin_resource_edit` | `/admin/{resourceSlug}/{id}/edit` | ANY | Edit |
| `admin_resource_delete` | `/admin/{resourceSlug}/{id}/delete` | POST | Delete |
| `admin_resource_restore` | `/admin/{resourceSlug}/{id}/restore` | POST | Restore a soft-deleted record |
| `admin_resource_force_delete` | `/admin/{resourceSlug}/{id}/force-delete` | POST | Permanently delete a soft-deleted record |
| `admin_resource_replicate` | `/admin/{resourceSlug}/{id}/replicate` | POST | Duplicate a record |
| `admin_resource_bulk` | `/admin/{resourceSlug}/bulk/{action}` | POST | Bulk action |
| `admin_modal_action_form` | `/admin/{resourceSlug}/{id}/modal/{action}` | GET | Modal action form |
| `admin_modal_action_submit` | `/admin/{resourceSlug}/{id}/modal/{action}` | POST | Modal action submit |
| `admin_resource_modal_form` | `/admin/{resourceSlug}/inline-modal/{action}/{id}` | GET | Inline modal CRUD form |
| `admin_resource_modal_submit` | `/admin/{resourceSlug}/inline-modal/{action}/{id}` | POST | Inline modal CRUD submit |

`ANY` means the current route loader does not restrict the HTTP method at the routing layer.
The `id` and `relId` route parameters accept any non-slash string value (numeric IDs, UUIDs, slugs). Doctrine's default `find()` resolves the primary key's own value (an int or string id, or the string form of a `Uuid`/`Ulid` primary key mapped with Symfony's `uuid`/`ulid` Doctrine type); override `findDataItem()` when the route carries another property, such as a slug.

Autoconfigured custom admin pages add GET routes before the resource catch-all route. For example, a page declaring `/features` generates `admin_page_features` at `/admin/features`. `#[AdminAction]` routes are added to the same collection, in the same position — before `admin_resource_list`/`admin_resource_bulk` — which is why they take priority over the resource catch-all even though they live in application code, not in the bundle's own route loader.

Import them in your app:

```yaml
# config/routes/lumine_admin.yaml
lumine_admin:
    resource: '@LumineAdminBundle/config/routes.yaml'
```

---

## Without Symfony Flex

If the Flex recipe was not applied automatically, create the files manually:

```yaml
# config/routes/lumine_admin.yaml
lumine_admin:
    resource: '@LumineAdminBundle/config/routes.yaml'
```

```yaml
# config/packages/lumine_admin.yaml
lumine_admin:
    title: 'Administration'
    security:
        guard_role: 'ROLE_ADMIN'
        logout_route: 'app_logout'
```

Register the bundle in `config/bundles.php`:

```php
LumineAdmin\LumineAdminBundle::class => ['all' => true],
```
