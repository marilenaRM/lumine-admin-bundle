---
title: Security
description: Per-resource guard role, per-action roles, per-field visibility, and resource-level permission hooks.
---

## Global guard role

The `security.guard_role` key in `lumine_admin.yaml` applies to **every** admin page. Users without this role receive Symfony's normal access-denied handling.

```yaml
lumine_admin:
    security:
        guard_role: 'ROLE_ADMIN'
        logout_route: 'app_logout'
```

`logout_route` names the application route behind the sidebar logout link; the link is hidden when that route is not registered. The bundle performs no login redirect of its own, so there is no `login_route` option — see the [Configuration reference](/lumine-admin-bundle/configuration/#securitylogout_route).

---

## Per-action role

Restrict individual actions more strictly with `->requireRole()`:

```php
use LumineAdmin\Action\{ActionCollection, CreateAction, DeleteAction, EditAction, ShowAction};

public function configureActions(): ActionCollection
{
    return ActionCollection::make([
        CreateAction::make()->requireRole('ROLE_ADMIN'),
        ShowAction::make(),                                    // accessible to all ROLE_ADMIN
        EditAction::make()->requireRole('ROLE_ADMIN'),
        DeleteAction::make()->requireRole('ROLE_SUPER_ADMIN'),
    ]);
}
```

---

## Resource-level permission hooks

Override `canCreate()`, `canEdit()`, `canDelete()`, or `canShow()` on your resource for dynamic conditions. The return type is `bool|string`:

- `true` — allow (default)
- `false` — deny (403)
- `string` — require the given Symfony role

```php
// String role: delegates to denyAccessUnlessGranted()
public function canDelete(): bool|string
{
    return 'ROLE_SUPER_ADMIN';
}

// Dynamic condition via injected Security
public function canEdit(): bool|string
{
    return $this->security->isGranted('ROLE_ADMIN')
        && $this->security->isGranted('IS_AUTHENTICATED_FULLY');
}
```

`$this->security` is automatically injected into every resource. Resource-level checks run before `->requireRole()` when both are set.

Duplicating a record with `ReplicateAction` creates one, so it also requires `canCreate()` and the `CreateAction` checks (configured, `requireRole()`, `visibleWhen()`/`disabledWhen()`); a resource without a `CreateAction` cannot replicate.

---

## Computed-field preview

`POST /admin/reactive/compute` checks the global guard role, then answers only a caller who could open a form showing the requested fields: without `relationship`, the create or edit checks at resource level; with `relationship`, `LUMINE_ADMIN_EDIT` on the parent resource plus the relation manager's create/edit action and its role. It receives no record, so record-level hooks are never applied. See the [full security reference](https://github.com/marilenaRM/lumine-admin-bundle/blob/main/docs/security.md) for details.

---

## Per-field permissions

### `hideWhen()`

Hides the field completely from all views (index, form, detail) when the condition is true:

```php
TextField::make('internalNote')
    ->hideWhen(fn (Security $s) => !$s->isGranted('ROLE_SUPER_ADMIN'))
```

### `readOnlyWhen()`

Makes the field visible but disables the form input:

```php
TextField::make('email')
    ->readOnlyWhen(fn (Security $s) => !$s->isGranted('ROLE_ADMIN'))
```

The callable receives the Symfony `Security` service as its only argument.

---

## Bulk action role

Custom bulk actions can also require a role:

```php
BulkDeleteAction::make()->requireRole('ROLE_ADMIN')
```

---

## Row action role

```php
RowAction::make('send_email')
    ->setLabel('Send email')
    ->setRoute('app_user_send_email', fn ($entity) => ['id' => $entity->getId()])
    ->requireRole('ROLE_ADMIN')
```
