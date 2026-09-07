# LumineAdminBundle — Guide d'intégration

## 1. Installation

```bash
composer require marilenarm/lumine-admin-bundle
```

## 2. Enregistrement du bundle

```php
// config/bundles.php
return [
    // ...
    LumineAdmin\LumineAdminBundle::class => ['all' => true],
];
```

## 3. Configuration

```yaml
# config/packages/lumine_admin.yaml
lumine_admin:
    title: 'Mon Administration'
    route_prefix: '/admin'
    primary_color: 'indigo'
    dark_mode: false
    security:
        guard_role: 'ROLE_ADMIN'
        logout_route: 'app_logout'
```

Ce bloc ne montre qu'un sous-ensemble des clés. Le bundle expose également `showcase_features`, `locales`, `rtl_locales` et `impersonation`, détaillées dans **docs/configuration.md**, ainsi que `events` et `audit_log`, pour lesquelles l'arbre de configuration fait foi (`LumineAdmin\LumineAdminBundle::configure()`).

## 4. Import des routes

```yaml
# config/routes/lumine_admin.yaml
lumine_admin:
    resource: '@LumineAdminBundle/config/routes.yaml'
```

## 5. Créer une ressource

### Via la commande Maker

```bash
php bin/console make:admin:resource User
```

### Manuellement

```php
// src/Admin/UserResource.php
<?php

declare(strict_types=1);

namespace App\Admin;

use App\Entity\User;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\DateTimeField;
use LumineAdmin\Field\EmailField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Utilisateurs', icon: 'user', order: 1)]
final class UserResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return User::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name')->setSortable()->setSearchable(),
            EmailField::make('email')->setSortable()->setSearchable(),
            BooleanField::make('isActive')->setLabel('Actif'),
            DateTimeField::make('createdAt')->setLabel('Créé le')->setSortable()->hideOnForm(),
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

## 6. Autodiscovery (services.yaml)

```yaml
# config/services.yaml
App\Admin\:
    resource: '../src/Admin/'
    autoconfigure: true
    autowire: true
```

## 7. Accès

URL par défaut : `http://localhost/admin`

## Développement local (Docker)

Voir le **README.md** à la racine — `make install` suffit pour démarrer.

## Limites connues

- `RelationField` s'appuie sur `EntityType` (bridge Doctrine) et requiert donc `doctrine/orm`, alors que le reste du bundle démarre sans Doctrine.
- `make:admin:resource` n'est disponible que si `symfony/maker-bundle` **et** `doctrine/orm` sont installés.
- Le bundle ne fournit aucun CSS compilé : le build Tailwind de l'application consommatrice doit scanner ses templates via `@source` (voir la section Tailwind du **README.md**).
- Les actions modales, le CRUD en modale (`inlineModal()`) et le formulaire de création inline chargent leur contenu dans un `<turbo-frame>` : sans l'asset JavaScript `@hotwired/turbo` dans l'entrypoint de l'application, la modale s'ouvre mais reste bloquée sur son état de chargement, **sans aucune erreur serveur** (voir `docs/assets.md`). Sur une ressource en `inlineModal()`, la création perd son seul point d'entrée dans l'interface ; l'édition reste atteignable par la page *Voir*, si la ressource expose une action *Show*.
