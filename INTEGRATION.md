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
    route_prefix: '/admin'        # non fonctionnel Phase 1 — hardcodé
    primary_color: 'indigo'
    dark_mode: false
    security:
        guard_role: 'ROLE_ADMIN'
        logout_route: 'app_logout'
```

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
            DateTimeField::make('createdAt')->setLabel('Créé le')->setSortable()->hideInForm(),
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

## Limitations Phase 1

- `route_prefix` est hardcodé à `/admin` dans le contrôleur
- Pas de RelationField (ManyToOne/OneToMany)
- Pas de LiveComponent / Twig Component UX
- Tailwind CSS via CDN (remplacer par AssetMapper + Tailwind CLI en production)
