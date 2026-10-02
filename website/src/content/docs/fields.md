---
title: Field Reference
description: The most used field types, with modifiers, layout tags, and filters.
---

## Available fields

The field types below are the ones most commonly used. The bundle ships many
more; the repository's [full field
reference](https://github.com/marilenaRM/lumine-admin-bundle/blob/main/docs/fields.md)
lists them all.

| Class | Form type | Rendered value | Notes |
|---|---|---|---|
| `TextField` | `TextType` | Escaped string | Default field type |
| `EmailField` | `EmailType` | Escaped string | Same as TextField, semantic |
| `TextareaField` | `TextareaType` | Escaped string | `->setRows(int)` |
| `NumberField` | `NumberType` | Number (monospace) | Handles null, int, float, string |
| `MoneyField` | `MoneyType` | `1 299,00 €` | `->setCurrency('EUR')` |
| `BooleanField` | `CheckboxType` | `Oui` / `Non` badge | Handles null as Non |
| `DateTimeField` | `DateTimeType` | `dd/mm/yyyy HH:mm` | Configurable format |
| `ChoiceField` | `ChoiceType` | Label of selected value | `->setChoices()`, `->expanded()`, `->multiple()` |
| `EnumField` | `EnumType` | Translated case if the enum implements `TranslatableInterface`, else `->label()`, else `->value` | `forEnum(name, FQN)` — PHP 8.1+ BackedEnum |
| `RelationField` | `EntityType` | `__toString()` of related entity | ManyToOne, ManyToMany, OneToMany |
| `CollectionField` | `CollectionType` | Comma-separated labels | `forType(name, EntryType::class)` — inline editing |
| `FileField` | `FileUploadType` | Download link | `->setUploadDir()`, `->setAllowedMimeTypes()`, `->setMaxSize()` |
| `ImageField` | `ImageUploadType` | `<img>` thumbnail | Extends FileField — `->setThumbnailWidth()`, `->setThumbnailHeight()` |

---

## Common modifiers

All fields extend `AbstractField` and share these modifiers:

```php
TextField::make('name')
    ->setLabel('Full name')      // override auto-generated label
    ->setSortable()              // enable column sorting on index
    ->setSearchable()            // include in full-text search
    ->hideOnIndex()              // shown on form and detail only
    ->hideOnForm()               // shown on index and detail only
    ->onlyOnDetail()             // shown on detail view only
```

`setSortable()` only takes effect for a field declared this way: the list, its LiveComponent re-render and the export ignore a `sort` value that names an undeclared field, a hidden one, or one restricted by `setPermission()`. Sorting by a related entity's property needs a dotted field, e.g. `TextField::make('customer.name')->setSortable()->hideOnForm()` — the dotted name is not a valid form field name, so it must never reach the form.

### Conditional fields

Every field accepts `withVisibleWhen(string $watchField, string $op, mixed $value)`, `withDisabledWhen(...)` and `withRequiredWhen(...)` — same signature, one condition of each kind per field.

```php
DateField::make('eventDate')
    ->withVisibleWhen('type', 'eq', 'event')
    ->withRequiredWhen('type', 'eq', 'event')
```

Operators: `eq`/`neq` (loose comparison), `gt`/`gte`/`lt`/`lte` (numeric), `in`/`nin` (strict match against an array of **string** values — an integer list never matches), `empty`/`not_empty`. Any other operator string evaluates to `false`.

These conditions are evaluated **only in the browser**, by the `lumine-reactive-form` Stimulus controller, on the create page, the edit page, the inline modal CRUD form, relation-manager forms and the inline create form. The server enforces none of them: hiding a field also clears its value on submit, and a disabled field is simply not submitted — Symfony treats it as empty. Add a validation constraint on the entity if a required-when rule must actually be enforced. Not a security boundary.

### Computed fields

A computed field renders disabled in the form; the browser previews its calculated value as the user types. On submit, the bundle recomputes it from other field values and persists the result. Write your closure to accept both typed values (at submit) and raw strings (in the preview), typically by casting. A watched `RelationField` is the exception: at submit the closure receives the related entity (a `Collection` when `multiple()`), while the preview sends the id string for a single relation and nothing under its own name for a `multiple()` one — compare on the entity's identifier, or do not watch a relation.

```php
MoneyField::make('totalAmount')
    ->withComputedFrom(['quantity', 'unitPrice'], function (array $v): string {
        $amount = (float) ($v['quantity'] ?? 0) * (float) ($v['unitPrice'] ?? 0);

        return number_format($amount, 2, '.', '');
    })
```

A watched field not on the form contributes its stored value. A computed field removed by `hideOnForm()` or a denied `setPermission()` is neither previewed nor written. Single pass: a computed field reading another computed field sees its pre-submit value.

The preview request is answered only for a user allowed to create or edit the resource (or, on a relation-manager form, to edit the parent and use the relation manager's create/edit action); others get no preview. See [Computed-field preview](/security/#computed-field-preview).

### Layout tag summary

| Method | Index | Form | Detail |
|---|---|---|---|
| *(none)* | ✓ | ✓ | ✓ |
| `hideOnIndex()` | ✗ | ✓ | ✓ |
| `hideOnForm()` | ✓ | ✗ | ✓ |
| `onlyOnDetail()` | ✗ | ✗ | ✓ |

---

## Field details

### TextField

```php
TextField::make('name')
    ->setLabel('Product name')
    ->setSortable()
    ->setSearchable()
```

### EmailField

```php
EmailField::make('email')
    ->setSortable()
    ->setSearchable()
```

### TextareaField

```php
TextareaField::make('description')
    ->setLabel('Description')
    ->setRows(8)       // default: 4
    ->hideOnIndex()
```

### NumberField

Renders `null` as `—`, integers and floats as-is.

```php
NumberField::make('quantity')
    ->setLabel('Quantity')
    ->setSortable()
```

### MoneyField

Renders as `1 299,00 €` (non-breaking thousands separator) in the `fr` locale; other locales use their own separators. `MoneyField` passes only `currency` to Symfony's `MoneyType` — the `input` option stays `float`, so a `string`-typed property (a Doctrine `decimal` column) receives PHP's string conversion of the submitted float, exact for ordinary amounts but limited to `float` precision.

```php
MoneyField::make('price')
    ->setLabel('Price')
    ->setCurrency('EUR')   // default; also: USD, GBP, CHF
    ->setSortable()
```

### BooleanField

Renders `true` as **Oui**, `false`/`null`/`0` as **Non**.

```php
BooleanField::make('isActive')
    ->setLabel('Active')
```

### DateTimeField

Default format: `d/m/Y H:i`.

```php
DateTimeField::make('createdAt')
    ->setLabel('Created at')
    ->setSortable()
    ->hideOnForm()
```

### ChoiceField

```php
ChoiceField::make('status')
    ->setLabel('Status')
    ->setChoices(['Active' => 'active', 'Inactive' => 'inactive'])
    ->expanded()       // renders as radio buttons instead of select
    ->multiple()       // renders as checkboxes; renderValue handles array values
```

### EnumField

`StatusEnum` must be a PHP 8.1+ `BackedEnum`. If the enum implements `Symfony\Contracts\Translation\TranslatableInterface`, the case is shown translated in the current locale; otherwise the field calls `$value->label()` if the method exists, and falls back to `$value->value`. A case implementing both is shown translated.

```php
EnumField::forEnum('status', StatusEnum::class)
    ->setLabel('Status')
```

```php
enum StatusEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active   => 'Active',
            self::Inactive => 'Inactive',
        };
    }
}
```

### RelationField

```php
// ManyToOne
RelationField::forEntity('category', Category::class, 'name')

// ManyToMany — comma-separated badges, multi-select on form
RelationField::forEntity('tags', Tag::class, 'name')
    ->multiple()

// OneToMany — read-only embedded table on detail view
RelationField::forEntity('comments', Comment::class, 'content')
    ->readOnly()
    ->onlyOnDetail()
```

| Parameter | Type | Description |
|---|---|---|
| `$name` | `string` | Property name on the parent entity |
| `$entityClass` | `class-string` | Target entity FQCN |
| `$choiceLabel` | `string\|Closure` | Property or callable for the dropdown label |

### CollectionField

Inline editing for OneToMany collections with Symfony's `CollectionType` and a Stimulus controller (Add / Remove buttons, `data-prototype`).

```php
CollectionField::forType('phoneNumbers', PhoneNumberType::class)
    ->setLabel('Phone numbers')
    ->setEntryOptions(['label' => false])
    ->allowAdd()       // default: true
    ->allowDelete()    // default: true
    ->onlyOnDetail()
```

### FileField

The entity property stores the **filename** (plain string). The form handles upload automatically.

```php
FileField::make('document')
    ->setLabel('Contract')
    ->setUploadDir('uploads/contracts')       // relative to public/
    ->setAllowedMimeTypes(['application/pdf'])
    ->setMaxSize('10M')
    ->hideOnIndex()
```

### ImageField

Extends `FileField`. Restricts MIME types to images and renders a thumbnail on index.

```php
ImageField::make('photo')
    ->setUploadDir('uploads/images/products')
    ->setMaxSize('5M')
    ->setThumbnailWidth(64)   // default: 48
    ->setThumbnailHeight(64)  // default: 48
```

### VichUploaderBundle (optional)

If `vich/uploader-bundle` is installed, `FileField` and `ImageField` automatically delegate to `VichFileType` / `VichImageType`. No configuration required — detection via `class_exists()`.

```php
FileField::make('documentFile')
ImageField::make('imageFile')
```

---

## Filters

Filters are declared in `configureFilters()` on your resource and applied to the QueryBuilder. State is persisted in the URL via LiveComponent.

```php
public function configureFilters(): FilterCollection
{
    return FilterCollection::make([
        TextFilter::make('name')->setLabel('Name'),
        BooleanFilter::make('isActive')->setLabel('Active'),
        DateRangeFilter::make('createdAt')->setLabel('Created between'),
        EntityFilter::make('category')->setChoiceLabel('name'),
    ]);
}
```

### TextFilter

Appends `LOWER(e.field) LIKE LOWER(:param) ESCAPE '!'`, a case-insensitive *contains* match: the value is wrapped in `%...%` and its `%`, `_` and `!` characters are escaped.

```php
TextFilter::make('name')->setLabel('Name')
```

### BooleanFilter

Three-state select: **All** / **Yes** / **No**.

```php
BooleanFilter::make('isActive')->setLabel('Active')
```

### DateRangeFilter

Two date inputs (from / to).

- Both filled → `WHERE e.field BETWEEN :from AND :to`
- From only → `WHERE e.field >= :from`
- To only → `WHERE e.field <= :to`

```php
DateRangeFilter::make('createdAt')->setLabel('Created between')
```

### EntityFilter

Select populated with all entities of the associated class. Generates `WHERE IDENTITY(e.relation) = :id`.

```php
EntityFilter::make('category')->setLabel('Category')
EntityFilter::make('category')->setChoiceLabel('name')
```

### Filter UI

When `configureFilters()` returns at least one filter, a filter bar is rendered above the table with an active filter count badge, a **Reset filters** button, and URL persistence.

By default the filter bar is a single bordered card above the table. A resource can change its presentation by overriding `getFilterLayout()` and returning one of three `FilterLayout` cases: `Inline` (the default), `CollapsiblePanel` (a card with a toggle; the inputs are collapsed until opened, and the active filter count stays visible in the header) or `AboveContent` (a tinted card with the inputs below its header). The layout only changes the presentation, never the filtering.

```php
use LumineAdmin\Filter\FilterLayout;

public function getFilterLayout(): FilterLayout
{
    return FilterLayout::CollapsiblePanel;
}
```
