# Field Reference

## Available Fields

| Class | Form Type | Rendered value | Notes |
|---|---|---|---|
| `TextField` | `TextType` | Escaped string | Default field type |
| `EmailField` | `EmailType` | Escaped string | Same as TextField, semantic |
| `TextareaField` | `TextareaType` | Escaped string | `->setRows(int)` |
| `NumberField` | `NumberType` | Number (monospace) | Handles null, int, float, string |
| `MoneyField` | `MoneyType` | `1 299,00 €` (monospace) | `->setCurrency('EUR')` |
| `PercentField` | `PercentType` | `15%` (monospace) | `->withStoredAsFractional(bool)`, `->withDecimals(int)` |
| `UrlField` | `UrlType` | Clickable link, truncated | Opens in a new tab (`target="_blank" rel="noopener noreferrer"`) — `->withTruncateLength(int)` |
| `TelephoneField` | `TelType` | Clickable `tel:` link | — |
| `HiddenField` | `HiddenType` | *(never rendered)* | Always hidden from index and detail, regardless of layout modifiers |
| `IdField` | `TextType` | `<code>` monospace or `—` | Always read-only, hidden from forms, and copyable — for primary key display |
| `BooleanField` | `CheckboxType` | `Oui` / `Non` badge | Handles null as `—` |
| `DateTimeField` | `DateTimeType` | `dd/mm/yyyy HH:mm` | Configurable format |
| `DateField` | `DateType` | `dd/mm/yyyy` | `->withFormat(string)` — default `d/m/Y` |
| `TimeField` | `TimeType` | `HH:mm` | `->withFormat(string)` — default `H:i` |
| `ChoiceField` | `ChoiceType` | Label of selected value | `->setChoices()`, `->expanded()`, `->multiple()` |
| `CountryField` | `ChoiceType` | Localized country name (+ optional flag emoji) | `->withFlag()`, `->withLocale(string)` |
| `CurrencyField` | `ChoiceType` | Code / name / symbol per `->withDisplayFormat()` | `->withDisplayFormat('code'\|'name'\|'symbol')` |
| `LanguageField` | `ChoiceType` | Localized language name | `->withLocale(string)` |
| `LocaleField` | `ChoiceType` | Localized locale name | `->withLocale(string)` |
| `TimezoneField` | `TimezoneType` | Localized timezone name | Grouped by continent (native Symfony); `->withLocale(string)` |
| `EnumField` | `EnumType` | Translated case if the enum implements `TranslatableInterface`, else `->label()`, else `->value` | `forEnum(name, FQN)` — PHP 8.1+ BackedEnum |
| `RelationField` | `EntityType` | `__toString()` of related entity | ManyToOne, ManyToMany, OneToMany |
| `CollectionField` | `CollectionType` | Comma-separated labels | `forType(name, EntryType::class)` — inline editing |
| `FileField` | `FileUploadType` | Download link | `->setUploadDir()`, `->setAllowedMimeTypes()`, `->setMaxSize()` |
| `ImageField` | `ImageUploadType` | `<img>` thumbnail | Extends FileField — `->setThumbnailWidth()`, `->setThumbnailHeight()` |
| `AvatarField` | `ImageUploadType` | Round `<img>` or initials badge | Round variant of ImageField — `->withSize(int)`, `->withNameField(string)` for the initials fallback when no image is set |
| `RichTextField` | `RichTextType` (textarea + Stimulus) | List: plain text excerpt (150 chars) · Detail: sanitized HTML | `->withToolbar(['bold','italic',...])` — uses `document.execCommand`; detail view strips unsafe tags/attrs |
| `CodeEditorField` | `CodeEditorType` (textarea + Stimulus, CodeMirror 6) | `<code>` monospace excerpt (150 chars) | `->withLanguage(string)` — see [CodeEditorField](#codeeditorfield) below; requires CodeMirror in the app importmap (see [assets.md](assets.md#codemirror-codeeditorfield)) |
| `ColorField` | `TextType` (`type=color`) | Color swatch + hex code | Validates `#RGB` / `#RRGGBB` format on render |
| `RangeField` | `RangeType` | Numeric value (monospace) | `->min()`, `->max()`, `->step()` — HTML5 attrs only, no server-side constraint |
| `KeyValueField` | `KeyValueType` (JSON textarea) | Key/value table | `->setRows(int)` — invalid JSON raises a form error |
| `TagsField` | `TagsType` (hidden JSON + Stimulus) | Indigo pills | `separator` option (default `,`) — tags containing the separator are silently rejected; use `separator: ''` for JSON storage |
| `ArrayField` | `RepeaterType` (add/remove rows) | Gray badges, truncated | `->withTruncateAt(int)` (default 6, `0` disables) — a list of scalars; unlike TagsField (single pill input) it reuses RepeaterField's add/remove-row Stimulus controller; unlike KeyValueField, entries have no key |
| `SlugField` | `SlugType` (text, `lumine_slug` block) | `<code>` monospace or `—` | `->generatedFrom('fieldName')` — auto-generates from source field via Stimulus; locked when non-empty, regenerate button to reset |

---

## Common Modifiers

All fields extend `AbstractField` and share these modifiers:

```php
TextField::make('name')
    ->setLabel('Full name')      // override auto-generated label
    ->setSortable()               // enable column sorting on index
    ->setSearchable()             // include in full-text search
    ->toggleable()                // let the user hide/show this index column
    ->hideOnIndex()               // show on form/detail only
    ->hideOnForm()                // show on index/detail only
    ->onlyOnDetail()              // show on detail view only, hidden on index and form
```

### Field permissions (`->setPermission()`)

Every field implements `SecuredFieldInterface` and accepts a role or an expression:

```php
TextField::make('salary')
    ->setPermission('ROLE_HR');

TextField::make('internalNote')
    ->setPermission(new Expression('is_granted("ROLE_MANAGER")'));
```

`getPermission()` returns the configured `string|Expression|null`. Fields whose permission is not granted to the current user are removed from both the list and the form. See [Security Reference](security.md) for how permissions are evaluated and how this interacts with resource- and record-level authorization.

**Warning:** a restricted field's property must have a default value that satisfies all its validation constraints. If the property's default is rejected by its constraints, a user lacking the permission cannot create the entity — the form displays a validation error but no visible field can correct it. See [Permission Validation Conflict Detection](security.md#permission-validation-conflict-detection-dev-time-diagnostic) for the diagnostic mechanism and remedies.

### Sortable columns (`->setSortable()`)

The list, its LiveComponent re-render and the CSV/XLSX export honor a `sort` query value only for a field declared in `configureFields()` that is sortable, not hidden by `hideWhen()` and granted by `setPermission()` — the reorder field of a `reorderable()` resource is the one exception, honored even when undeclared. Any other value, including an undeclared relation path, falls back to the default order.

To sort by a related entity's property, declare a dotted field:

```php
TextField::make('customer.name')
    ->setSortable()
    ->hideOnForm();
```

Relation sorts need Doctrine and are ignored on the agnostic data-provider path.

### Toggleable index columns (`->toggleable()`)

Calling `toggleable()` on a field shown on the index adds it to the accessible **Columns** menu:

```php
TextField::make('internalReference')
    ->setSearchable()
    ->toggleable();
```

Column preferences are stored in browser `localStorage` under a resource-specific key. The server always renders every authorized list field, so all columns remain visible when JavaScript or client storage is unavailable. Hiding a column is presentation-only: searchable hidden columns still participate in search, and CSV/XLSX exports still contain every configured list field. Use `hideWhen()` and authorization rules for sensitive data.

### Groupable index columns (`->groupable()`)

Calling `groupable()` on an index-visible field makes it available in the **Group by** selector on the list page:

```php
DateField::make('createdAt')
    ->setLabel('Order date')
    ->setSortable()
    ->groupable();

EnumField::forEnum('status', OrderStatus::class)
    ->groupable();

RelationField::forEntity('customer', Customer::class)
    ->groupable();
```

When a group field is active, rows are sorted by the group field first (the user can toggle ascending/descending) and group-header rows are injected at each group boundary. The active grouping is persisted in the URL (`groupBy`/`groupDir` query params). Pagination still operates on the flat page slice — groups may span across pages.

**Value grouping rules** (applied by `getGroupSortValue()`):

| Value type | Group key |
|---|---|
| `\DateTimeInterface` | `Y-m-d` (day granularity) |
| `\BackedEnum` | `(string) $value->value` |
| `\UnitEnum` | `$value->name` |
| `null` | `''` (empty bucket, rendered as *"—"* by the template) |
| scalar / `Stringable` | `(string) $value` |

**Label rules** (applied by `getGroupLabelFor()`): `\DateTimeInterface` → `d/m/Y`; `\BackedEnum` → `$value->label()` if the method exists, else `->value` (on an `EnumField`, a case implementing `TranslatableInterface` is translated first — see [EnumField](#enumfield)); `\UnitEnum` (pure enum) → `$value->label()` if the method exists, else `->name`; scalar / `Stringable` → `(string) $value`; `null` / empty → translated `group.empty` placeholder.

Grouping interacts with other features as follows:

| Feature | Behaviour |
|---|---|
| Sorting | Secondary sort within each group; group direction is independent |
| Pagination | Flat slice — groups may split across pages |
| Tabs | Independent — both `tab` and `groupBy` persist in the URL |
| Column summaries | Not computed per group: the footer shows, as without grouping, each summarized column's current-page value and filtered-query value (see [Column summaries](#column-summaries)) |
| Export (CSV/XLSX) | Ignored — exports always produce a flat file |

---

### Badge modifier (`->badge()`)

Any field can render its value as a colored badge pill on the index list.
Supported on all field types including `BooleanField`, `NumberField`, `DateTimeField`, and `MoneyField`.

Supported colors: `gray` (default), `green`, `red`, `yellow`, `blue`, `indigo`, `purple`, `pink`.

```php
// Static color map — resolves by string value (or BackedEnum->value)
EnumField::forEnum('status', ArticleStatus::class)
    ->badge()
    ->colors([
        ArticleStatus::Draft->value     => 'gray',
        ArticleStatus::Published->value => 'green',
        ArticleStatus::Archived->value  => 'red',
    ])

// colors()/color() auto-enable badge mode — ->badge() is implicit
BooleanField::make('isActive')
    ->colors(['1' => 'green', '0' => 'red'])

// Callback — receives the raw value
TextField::make('priority')
    ->color(fn ($v) => $v > 5 ? 'red' : 'green')

// No map/callback — always gray
ChoiceField::make('type')
    ->setChoices(['Article' => 'article', 'Page' => 'page'])
    ->badge()
```

`null` values always render as `—` regardless of badge mode. Unknown/invalid color strings fall back to `gray`.
Calling both `->colors()` and `->color()` on the same field throws a `LogicException`.

### Badge icons (`->icons()`)

Associates an icon with each value of a badge field, alongside `->colors()`. Keyed the same way (string value, or `BackedEnum->value` / `UnitEnum->name`).

```php
EnumField::forEnum('status', OrderStatus::class)
    ->badge()
    ->colors([
        OrderStatus::Processing->value => 'yellow',
        OrderStatus::Shipped->value    => 'blue',
    ])
    ->icons([
        OrderStatus::Processing->value => 'spinner',
        OrderStatus::Shipped->value    => 'package',
    ])
```

`->icons()` auto-enables badge mode — `->badge()` is implicit. Icons are resolved through the configured `IconRendererInterface` (`->withIconRenderer()`); values with no matching key render without an icon. `null` values still render as `—`.

### Field help text (`->withHelp()`)

Attaches a short explanatory text displayed below the field widget on new/edit forms.

```php
NumberField::make('securityStock')
    ->withHelp('Orders below this threshold trigger a low-stock alert.')
```

Help text only appears in **form context** (new/edit pages). It has no effect on index columns or detail view entries.

The text is passed through the translator, in the form's `translation_domain` when the resource sets one via `configureFormOptions()` (like `form_label()`), otherwise in the application's default domain (`messages`); a translation key or a plain literal string both work:

```yaml
# translations/messages.en.yaml
product.help.security_stock: 'Orders below this threshold trigger a low-stock alert.'
```

```php
NumberField::make('securityStock')
    ->withHelp('product.help.security_stock')
```

> **Distinction from `Section::withDescription()`:** `Section::withDescription()` sets a subtitle under the section card title — it is always visible on the form and applies to the whole section. `withHelp()` is per-field and only appears directly below that specific field's widget.

---

### Conditional fields (`->withVisibleWhen()`, `->withDisabledWhen()`, `->withRequiredWhen()`)

Every field accepts `withVisibleWhen(string $watchField, string $op, mixed $value)`, `withDisabledWhen(...)` and `withRequiredWhen(...)`, same signature. Each hides, disables or requires the field depending on the current value of another field on the same form. A second call to the same method replaces the first — only one condition of each kind per field.

```php
ChoiceField::make('type')
    ->setChoices(['Product' => 'product', 'Event' => 'event'])

DateField::make('eventDate')
    ->withVisibleWhen('type', 'eq', 'event')
    ->withRequiredWhen('type', 'eq', 'event')

BooleanField::make('isFree')

MoneyField::make('price')
    ->withDisabledWhen('isFree', 'eq', '1')
```

Operators (`current` is `$watchField`'s current form value, `value` is the third argument):

| Operator | True when | Value |
|---|---|---|
| `eq` | `current == value` (loose equality) | any |
| `neq` | `current != value` (loose inequality) | any |
| `gt` / `gte` / `lt` / `lte` | `parseFloat(current) > / >= / < / <= parseFloat(value)` — the watched field's value is the left-hand side | numeric |
| `in` | `current` is one of an array, matched with strict `includes()` | array of strings |
| `nin` | `current` is none of an array, matched with strict `includes()` | array of strings |
| `empty` | `current` is falsy or `''` | ignored |
| `not_empty` | `current` is truthy and not `''` | ignored |

`in`/`nin` compare against the string the browser reads out of the form, so pass string values (`['1', '2']`); an integer list never matches. Any operator string other than the ones above evaluates to `false` — a typo in `$op` hides the field for good, with no validation on either side.

**Where it runs.** The condition is JSON-encoded into the field widget's `data-reactive-visible-when`, `data-reactive-disabled-when` and `data-reactive-required-when` attributes and evaluated only in the browser, by the `lumine-reactive-form` Stimulus controller, on connect and on every `input`/`change` event of the form. That controller is attached to every entity form the bundle renders: the create page, the edit page, the inline modal CRUD form, relation-manager create/edit forms and the inline create form. The controller only scans `input`, `select` and `textarea` elements, so a condition on a field that renders as a group of inputs (an expanded `ChoiceField`, a `CollectionField`) is not evaluated.

`$watchField` names another field of the same form. Its current value is read from the browser: a checkbox reads `'1'` when checked and `''` otherwise, a radio group reads the checked value or `''`, anything else reads its `value` string. A watched field absent from the form reads as `''`.

**What the server does.** None of it — it does not hide, disable, require or validate anything. A field hidden or disabled in the browser is still a field the server-side form processes:

- `withVisibleWhen()`: when the condition is not met, the wrapper (`[data-reactive-wrapper]`, or the closest `div`) is hidden **and the input value is cleared**, so submitting a hidden text-like field sends an empty value — including on the edit page's initial render of a stored record.
- `withDisabledWhen()`: sets the `disabled` property (plus `aria-disabled`). A disabled input is not submitted by the browser, and Symfony's form handling treats the missing field as empty on `handleRequest()` — the stored value is cleared exactly as if the user had emptied it.
- `withRequiredWhen()`: only toggles the HTML `required` attribute (plus `aria-required`). It enforces nothing server-side; add a Symfony validation constraint on the entity (`Assert\When`, a `Callback`, …) if the rule matters.

These conditions are UI behaviour, not a security boundary — the same caveat as visibility callbacks in the [Public API policy](public-api.md).

### Computed fields (`->withComputedFrom()`)

A computed field is disabled on the form and its value is calculated from other field values. The browser previews it through a POST request to `/admin/reactive/compute` as the user types. On a relation-manager form, that preview evaluates the relation manager's own `configureFields()`, not the parent resource's. On form submission (create, edit, modal CRUD, relation-manager forms, and inline create), the bundle recomputes the field after submitted values have been mapped to the object and before validation runs, so validation constraints on the computed property see the new value. The result is persisted.

The preview request is answered only for a user allowed to create or edit the resource (or, on a relation-manager form, to edit the parent and use the relation manager's create/edit action); others get no preview. See [Computed-Field Preview Endpoint](security.md#computed-field-preview-endpoint). Accepted gap: `InlineCreateController` checks the voter `Create` permission and that a `create` action is configured, but not `CreateAction::requireRole()` or its conditional visibility/disabled state. A user who passes those inline-create checks but fails both the create path (e.g. `CreateAction::requireRole()`) and the resource-level edit path still reaches the inline-create form, just without a live preview — the endpoint answers 403 and the browser silently ignores it. A user who passes the edit checks still gets the preview. Tracked as BKL-377.

The `withComputedFrom()` method takes watched field names and a closure that receives an array keyed by field name:

```php
MoneyField::make('amount')
    ->withComputedFrom(['daysWorked', 'dailyRate'], function (array $values): string {
        $amount = (float) ($values['daysWorked'] ?? 0) * (float) ($values['dailyRate'] ?? 0);

        return number_format($amount, 2, '.', '');
    })
```

**Input values:** The closure receives the watched properties' current **typed model values** when run at submit: `float`, `int`, `string`, `DateTimeInterface`, an enum case, or — for a `RelationField` — the related entity (a `Collection` of entities when `multiple()`). For a watched field not on the form (removed by `hideOnForm()` or denied by `setPermission()`), the closure reads its stored value from the object. Conversely, the browser's preview sends raw form submission strings — the id for a single relation, and nothing at all under its own name for a `multiple()` relation, whose bracketed key the preview controller does not normalize — so write closures that handle both — cast to the expected type, as the example does. Do not watch a relation with a closure that casts to a scalar: compare on the entity's identifier instead, or do not watch a relation at all.

**Restrictions:**

- A computed field removed from the form by `hideOnForm()` or a denied `setPermission()` is neither previewed nor written to the object.
- A computed property without a setter is skipped; validation still runs on the property, but it keeps its previous value.
- Single pass: a computed field watching another computed field reads that field's pre-submit stored value, not a value computed earlier in the same submission.
- Modal actions (`ModalAction`, `BulkAction`) form fields are never concerned; `ComputedFieldListener` is not attached to action forms.

The example above rounds a float result to two decimals with `number_format()`, which is enough for a single multiplication. The test application's `QuoteResource` (`tests/Application/src/Admin/QuoteResource.php`) — which computes a quote's `amount` and `totalAmount` from its billing type, daily rate or monthly salary, number of days and tax rate — goes further: it computes in integer cents, and the tax rate in integer basis points, to avoid float drift across chained divisions and multiplications. See that file for the pattern.

---

## Field Details

### TextField

```php
TextField::make('name')
    ->setLabel('Product name')
    ->setSortable()
    ->setSearchable()
    ->groupable()   // opt-in: allows this field to be used as a table group
```

`->groupable()` adds the field to the list page's **Group by** selector; `configureTableGroups()` only overrides the label the selector shows for it. See [Table Grouping](resources.md#table-grouping).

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

```php
NumberField::make('quantity')
    ->setLabel('Quantity')
    ->setSortable()
    ->summarize()
```

Renders `null` as `—`, integers and floats as-is.

### MoneyField

```php
MoneyField::make('price')
    ->setLabel('Price')
    ->setCurrency('EUR')   // default; also: USD, GBP, CHF
    ->setSortable()
```

Renders as `1 299,00 €` (non-breaking thousands separator) when the current locale is `fr`; other locales use their own decimal and thousands separators (see [`LOCALE_SEPARATORS`](../src/Field/MoneyField.php)), overridable with `withLocale()`, `withDecimalSeparator()` and `withThousandsSeparator()`.

`MoneyField` passes only `currency` to Symfony's `MoneyType`; it does not set the `input` option, which stays `float`. The submitted amount therefore reaches the property as a `float` rounded to two decimals: a `float`-typed property receives it as-is, and a `string`-typed property (typically mapped to a Doctrine `decimal` column) receives PHP's string conversion of that float — exact for ordinary amounts, but limited to `float` precision (about 15 significant digits), not the precision of the decimal column. See [DEC-037](../DECISIONS.md) for why the bundle does not pass `input: 'string'`.

### Column summaries

`NumberField` and `MoneyField` can render aggregates in the table footer:

```php
use LumineAdmin\Table\TableSummary;

NumberField::make('daysRequested')->summarize(); // sum by default
MoneyField::make('totalPrice')->summarize(TableSummary::avg());
MoneyField::make('shippingCost')->summarize('max');
```

Supported operations are `sum`, `avg`, `min`, `max` and `count`. Each summarized column displays two independently calculated values: the current page and the complete filtered query. Search, filters and soft-delete visibility therefore affect the filtered total; pagination affects only the page value. Both values use the source field's `renderValue()` method, including the configured currency for `MoneyField`.

All filtered-query summaries are selected in one aggregate query per component render. Page summaries reuse the entities already loaded for the visible table page. Summary rows are UI metadata and are not appended to CSV or XLSX exports; exports continue to contain one row per record.

### PercentField

```php
PercentField::make('discountPercent')
    ->setLabel('Discount')
    ->summarize()
```

Renders `null` as `—`, otherwise the value followed by a `%` suffix (e.g. `20%`).

By default the underlying value is treated as a plain percentage number — `20` is stored and displayed as `20%`. Call `->withStoredAsFractional()` when the column stores a fraction of 1 instead (`0.15` stored ↔ `15%` displayed):

```php
PercentField::make('vatRate')
    ->withStoredAsFractional()   // 0.15 in the database, "15%" on screen
    ->withDecimals(1)            // number of decimals shown — default 0
```

`->withDecimals(int)` controls both the display precision (`renderValue()`) and the `PercentType` `scale` form option. Supports `->badge()` and `->summarize()` like `NumberField`/`MoneyField`.

### UrlField

```php
UrlField::make('website')
    ->setLabel('Website')
    ->withTruncateLength(60)   // default: 40 — display text only, the href keeps the full URL
```

Renders `null`/empty as `—`, otherwise a clickable `<a>` opening in a new tab (`target="_blank" rel="noopener noreferrer"`). The visible link text is truncated beyond `->withTruncateLength()` characters (ellipsis appended); the `href` attribute always contains the untruncated, escaped URL.

### TelephoneField

```php
TelephoneField::make('phone')
    ->setLabel('Phone')
```

Renders `null`/empty as `—`, otherwise a clickable `tel:` link. The link text preserves the original formatting (spaces, dashes); the `tel:` URI strips everything except digits and a leading `+`.

### HiddenField

```php
HiddenField::make('referralSource')
```

Renders using `HiddenType` — submitted with the form but never displayed as a visible widget. Always excluded from the index and detail views, regardless of `hideOnIndex()`/`hideOnDetail()`/`onlyOnDetail()` calls. Typical use: silently carrying a technical value (a tracking token, a computed default) through the form round-trip without exposing it in the UI.

### IdField

```php
IdField::make('id')
    ->setLabel('ID')
```

Renders the raw identifier value in monospace (`null` as `—`). Intended for displaying a primary key:

- Always read-only (`isReadOnly()` returns `true` — independent of `readOnlyWhen()`).
- Always hidden from forms (`isShownOnForm()` returns `false` — an identifier is assigned by the persistence layer, never user-editable).
- Always copyable (`isCopyable()` returns `true`) via `CopyableFieldInterface`, without needing an explicit `->copyable()` call.
- Shown on index and detail views by default, like any other field.

### ChoiceField

```php
ChoiceField::make('status')
    ->setLabel('Status')
    ->setChoices(['Active' => 'active', 'Inactive' => 'inactive'])
    ->expanded()       // renders as radio buttons instead of select
    ->multiple()       // renders as checkboxes; renderValue handles array values
```

> **Architectural note:** `CountryField`, `CurrencyField`, `LanguageField`, `LocaleField` and `TimezoneField` extend `AbstractField` directly rather than `ChoiceField` (which is `final` and cannot be extended) — they duplicate ChoiceField's rendering pattern (escaped label, `—` fallback, badge support) instead of inheriting it.

### CountryField

```php
CountryField::make('country')
    ->setLabel('Country')
    ->withFlag()          // prefixes the localized name with an emoji flag
    ->withLocale('en')    // override display locale — defaults to \Locale::getDefault()
```

Requires the ISO 3166-1 alpha-2 code as the stored value (e.g. `FR`). Labels and the emoji flag are resolved via `symfony/intl`'s `Countries` class. Invalid/legacy codes fall back to the raw escaped value instead of crashing.

### CurrencyField

```php
CurrencyField::make('currency')
    ->setLabel('Currency')
    ->withDisplayFormat('symbol')  // 'code' | 'name' | 'symbol' — default 'name'
```

Requires the ISO 4217 code as the stored value (e.g. `EUR`). `->withDisplayFormat()` throws `\InvalidArgumentException` for any value outside `code`/`name`/`symbol`.

### LanguageField

```php
LanguageField::make('language')
    ->setLabel('Language')
```

Requires an ISO 639-1/639-2 code as the stored value (e.g. `fr`).

### LocaleField

```php
LocaleField::make('locale')
    ->setLabel('Locale')
```

Requires a locale code as the stored value (e.g. `fr_FR`). `->withLocale()` here configures the *display* locale for the rendered label — not the stored value, which stays the raw locale code.

### TimezoneField

```php
TimezoneField::make('timezone')
    ->setLabel('Timezone')
```

Uses Symfony's native `TimezoneType` (grouped by continent, e.g. `Europe/`, `America/`) with `intl: true` — the stored value is the raw IANA identifier (e.g. `Europe/Paris`).

### EnumField

```php
// Use forEnum() — not new()
EnumField::forEnum('status', StatusEnum::class)
    ->setLabel('Status')
    ->groupable()   // opt-in: allows grouping rows by this enum value
```

`StatusEnum` must be a PHP 8.1+ `BackedEnum`. The bundle labels a case in this order:

1. if the enum implements `Symfony\Contracts\Translation\TranslatableInterface`, `$case->trans($translator)` in the current locale;
2. otherwise `$value->label()` if the method exists;
3. otherwise `$value->value`.

This order applies to index and detail values, CSV/XLSX exports, dashboard table widgets and group headers. Infolist `TextEntry`, `BadgeEntry` and `IconEntry` follow it too, for the display text only (see `docs/infolists.md`). The enum options of `SelectFilter` and `DashboardFilter` follow it too, with the case name instead of `->value` as the last step. A case that implements both `TranslatableInterface` and `label()` is shown translated; `label()` stays available to your own code, such as chart data. An enum with only `label()` renders as before. Relation-manager tables do not pass a translator to their fields, so a translatable enum falls back there to `label()`, or to `->value` when it has no `label()`.

The edit form uses Symfony's `EnumType`, which labels a `TranslatableInterface` case with its translation and any other case with its name; `label()` is not used there.

```php
enum StatusEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::Inactive => 'Inactif',
        };
    }
}
```

A translatable enum reads its labels from the application's `messages` catalogues:

```php
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum StatusEnum: string implements TranslatableInterface
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('status.' . $this->value, locale: $locale);
    }
}
```

```yaml
# translations/messages.en.yaml
status.active: Active
status.inactive: Inactive
```

### BooleanField

```php
BooleanField::make('isActive')
    ->setLabel('Active')
```

Renders `true` as **Oui**, `false`/`null`/`0` as **Non**.

### DateTimeField

```php
DateTimeField::make('createdAt')
    ->setLabel('Created at')
    ->setSortable()
    ->hideOnForm()           // audit field — no form input
```

Default format: `d/m/Y H:i`. Pass a custom format to `renderValue()` if needed.

### DateField

```php
DateField::make('birthDate')
    ->setLabel('Date of birth')
    ->setSortable()
    ->withFormat('d M Y')   // default: d/m/Y
    ->groupable()           // opt-in: allows grouping rows by date
```

Renders `null` as `—`. Accepts any `\DateTimeInterface` and formats it with PHP's `date()` format string.
Uses Symfony's `DateType` with `widget: single_text` → renders `<input type="date">` in forms.

### TimeField

```php
TimeField::make('openingTime')
    ->setLabel('Opening time')
    ->withFormat('H:i:s')   // default: H:i
```

Renders `null` as `—`. Accepts any `\DateTimeInterface`. Uses Symfony's `TimeType` with `widget: single_text` → renders `<input type="time">` in forms.

### RelationField

```php
// Use forEntity() — not new()
RelationField::forEntity('category', Category::class, 'name')
```

| Parameter | Type | Description |
|---|---|---|
| `$name` | `string` | Property name on the parent entity |
| `$entityClass` | `class-string` | Target entity FQCN |
| `$choiceLabel` | `string\|Closure` | Property or callable for the dropdown label |

Renders the related object via `__toString()`. Falls back to class name if `__toString()` not defined.

**ManyToMany** — add `->multiple()` to render as comma-separated badges and use a multi-select on the form:

```php
RelationField::forEntity('tags', Tag::class, 'name')
    ->multiple()
```

**OneToMany (read-only)** — displayed as an embedded table on the detail view. Not editable:

```php
RelationField::forEntity('comments', Comment::class, 'content')
    ->readOnly()
    ->onlyOnDetail()
```

### CollectionField

```php
// Use forType() — not new()
CollectionField::forType('phoneNumbers', PhoneNumberType::class)
    ->setLabel('Phone numbers')
    ->setEntryOptions(['label' => false])
    ->allowAdd()       // default: true — renders "+ Add entry" button
    ->allowDelete()    // default: true — renders "×" button on each row
    ->onlyOnDetail()   // hide on index; show on detail view and form
```

The form uses Symfony's `CollectionType` with `by_reference=false`. The UI is handled by the bundled `lumine-collection` Stimulus controller: existing entries have inline remove buttons, and the "Add entry" button clones Symfony's `data-prototype`. `entryType` must be a compound Symfony form type for multi-field entries.

### BuilderField

Supports **heterogeneous content blocks** — each block has its own Symfony form type and schema. Data is stored as a JSON string in a `text` column (never a Doctrine `json` column).

```php
// Entity: Article::$content (Doctrine type: 'text', nullable: true)

BuilderField::make('content')
    ->addBlock(
        BuilderBlockDefinition::make('text', 'Text block', TextBlockType::class)
            ->withIcon('document-text')
    )
    ->addBlock(
        BuilderBlockDefinition::make('image', 'Image block', ImageBlockType::class)
            ->withFormOptions(['label' => false])
    )
    ->allowReorder()
    ->setLabel('Content')
    ->hideOnIndex()
```

Each `BuilderBlockDefinition` is immutable: `withFormOptions()` and `withIcon()` return a new clone.

The stored JSON looks like:
```json
[{"_type":"text","body":"Hello"},{"_type":"image","src":"/uploads/foo.jpg"}]
```

The UI is handled by the bundled `lumine-builder` Stimulus controller: a dropdown picker lets the user choose a block type, each block is rendered as a card with remove/reorder buttons, and the form fields come from per-type Symfony form types rendered server-side as prototypes.

#### API

| Method | Description |
|---|---|
| `BuilderField::make(string $name)` | Named constructor |
| `->addBlock(BuilderBlockDefinition $def)` | Register a block type |
| `->allowReorder(bool $allow = true)` | Enable up/down reorder buttons |
| `BuilderBlockDefinition::make(string $name, string $label, string $formType)` | Immutable factory — `$label` is a translation key or literal text |
| `->withFormOptions(array $options)` | Pass options to the block's form type (clone-based) |
| `->withIcon(string $icon)` | Icon slug for the block type picker (clone-based) |

#### Notes

- `getFormOptions()` throws `\LogicException` if no block has been added with `addBlock()`.
- The entity property must be a `text` column — Doctrine `json` type is incompatible with `DISTINCT` on PostgreSQL.
- `renderValue()` shows a summary like `2× Text block, 1× Image block` on the index page.
- The block label is translated the same way as help text (the form's `translation_domain`, otherwise the application's default domain) in the form's block headers, the add button, the type menu, and blocks added in the browser (through the JSON block-definitions map); the index, detail and export summary translate it through `BuilderField::withTranslator()` in the application's default domain. Relation-manager tables pass no translator to their fields, and dashboard table widgets do not wire `BuilderField`, so a `BuilderField` shown there renders its block labels untranslated.

### FileField

The entity property stores the **filename** (a plain string). The form handles upload and saves the file automatically.

```php
FileField::make('document')
    ->setLabel('Contract')
    ->setUploadDir('uploads/contracts')       // relative to public/, default: uploads/
    ->setAllowedMimeTypes(['application/pdf'])
    ->setMaxSize('10M')
    ->hideOnIndex()
```

The index view renders a download link. The form shows the current filename and a replacement file input.

> **Production note:** The upload directory is created automatically on first upload (`mkdir 0775`, recursive).
> Ensure the PHP process has write access to `public/` — or pre-create the directories in your deploy script.
> If creation fails, a `RuntimeException` is thrown with the target directory path (HTTP 500). There is currently no graceful flash-error fallback.

#### Orphan file deletion

To automatically delete the previous file when a new file replaces it:

```php
FileField::make('document')
    ->setUploadDir('uploads/contracts')
    ->setDeleteOrphans(true)
```

Default is `false`. Works on both `FileField` and `ImageField`.

### ImageField

Extends `FileField`. Restricts MIME types to images and renders a thumbnail on index.

```php
ImageField::make('photo')
    ->setLabel('Photo')
    ->setUploadDir('uploads/images/products')  // default: uploads/images/
    ->setMaxSize('5M')
    ->setThumbnailWidth(64)   // default: 48
    ->setThumbnailHeight(64)  // default: 48
```

The form shows the current image preview + a replacement file input.

> **Security — SVG opt-in:** `image/svg+xml` is excluded from the default MIME list because SVG files can contain embedded JavaScript (stored XSS). To allow SVG uploads, opt-in explicitly and ensure your application sanitizes SVG content before serving it:
>
> ```php
> ImageField::make('logo')
>     ->setAllowedMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
> ```
>
> **Warning:** Never serve user-uploaded SVG files directly without sanitization.

### AvatarField

Round variant of `ImageField` (extends `FileField` directly — `ImageField` is `final` — mirroring its image MIME allowlist and Vich detection). Renders a round thumbnail, with an initials badge fallback when no image is set.

```php
AvatarField::make('photo')
    ->setLabel('Photo')
    ->withSize(48)               // diameter in px, default: 40
    ->withNameField('name')      // property read for the initials fallback
```

`->withNameField(string $field)` names a *sibling* property on the same entity (not a nested path) — e.g. `'name'` or `'fullName'`. The initials are the first letter of the first and last words of that property's value (`"Alice Dupont"` → `AD`; a single word uses its first two letters; a blank/missing name falls back to `?`).

Because `FieldInterface::renderValue()` only ever receives the avatar field's own value — never the parent entity — the initials fallback is resolved by the list and detail pages specifically (where the entity is in scope), via `AvatarField::renderAvatar($imageValue, $nameValue)`. Contexts that only have the raw field value (CSV export, dashboard table widgets, embedded `OneToMany` tables) fall back to the plain image-only rendering and show nothing when there is no image.

### CodeEditorField

Code editor with syntax highlighting, backed by [CodeMirror 6](https://codemirror.net/). Requires CodeMirror in the application's importmap — see [assets.md](assets.md#codemirror-codeeditorfield).

```php
CodeEditorField::make('snippet')
    ->setLabel('Snippet')
    ->withLanguage(CodeEditorField::LANG_PHP)  // default: 'plain'
    ->hideOnIndex()
```

Supported languages (`CodeEditorField::LANG_*` constants): `plain`, `javascript`, `json`, `html`, `css`, `php`, `markdown`. `->withLanguage()` throws `InvalidArgumentException` on any other value. The editor theme (light/dark) follows the admin's dark-mode toggle automatically, live — no page reload needed.

The `lumine-code-editor` Stimulus controller (`stimulusFetch: 'lazy'`) only imports the specific `@codemirror/lang-*` package matching the configured language, so a `plain` editor never downloads a language-mode bundle. On submit, the controller syncs CodeMirror's document back into the underlying (visually hidden) `<textarea>` before the form posts.

### ArrayField

Editable list of scalar values — add/remove rows of plain text. Distinct from `TagsField` (single pill-style input) and `KeyValueField` (key/value pairs, no add/remove rows).

```php
ArrayField::make('relatedTopics')
    ->setLabel('Related topics')
    ->allowAdd()           // default: true
    ->allowDelete()        // default: true
    ->withTruncateAt(6)    // list-page badge cap before collapsing into "+N" — default: 6, 0 disables
```

Reuses `RepeaterType` and the bundled `lumine-repeater` Stimulus controller as-is — entries are a bare `TextType` with no configured columns, which already renders through `RepeaterField`'s existing non-compound row path. No new form type or controller was needed for the add/remove-row UI.

### VichUploaderBundle integration (optional)

If `vich/uploader-bundle` is installed, `FileField` and `ImageField` automatically delegate to `VichFileType` / `VichImageType`. No configuration required — detection is done via `class_exists()`.

```php
// Your entity must already declare @Vich\UploadableField — the bundle detects Vich automatically
FileField::make('documentFile')
ImageField::make('imageFile')
```

---

## Filters

Filters are declared in `configureFilters()` on your Resource and applied to the QueryBuilder. Their state is persisted in the URL via LiveComponent.

```php
public function configureFilters(): FilterCollection
{
    return FilterCollection::make([
        TextFilter::make('name')->setLabel('Name'),
        BooleanFilter::make('isActive')->setLabel('Active'),
        DateRangeFilter::make('createdAt')->setLabel('Created between'),
    ]);
}
```

### TextFilter

Appends `WHERE e.field LIKE :val` (case-insensitive prefix/suffix wildcard).

```php
TextFilter::make('name')->setLabel('Name')
```

### BooleanFilter

Three-state select: **All** / **Yes** / **No**.

```php
BooleanFilter::make('isActive')->setLabel('Active')
```

### DateRangeFilter

Two date inputs (from / to). Generates:

- Both filled → `WHERE e.field BETWEEN :from AND :to`
- From only → `WHERE e.field >= :from`
- To only → `WHERE e.field <= :to`

```php
DateRangeFilter::make('createdAt')->setLabel('Created between')
```

### EntityFilter

Select populated with all entities of the associated class. Generates `WHERE IDENTITY(e.relation) = :id`. The choice label defaults to `__toString()`.

```php
EntityFilter::make('category')->setLabel('Category')
EntityFilter::make('category')->setChoiceLabel('name')
```

---

## Filter UI

When `configureFilters()` returns at least one filter, a filter bar is automatically rendered above the table:

- Each filter type renders its appropriate input (text input, select, or date range picker).
- An active filter count badge appears next to the "Filters" label when filters are active.
- A **Reset filters** button appears when at least one filter is active.
- Filter state is persisted in the URL via LiveComponent (`url: true` LiveProp).

---

## LayoutTag Summary

| Method | Index | Form | Detail |
|---|---|---|---|
| *(none)* | ✓ | ✓ | ✓ |
| `hideOnIndex()` | ✗ | ✓ | ✓ |
| `hideOnForm()` | ✓ | ✗ | ✓ |
| `onlyOnDetail()` | ✗ | ✗ | ✓ |

---

## Section — Form Layout Component

`Section` groups fields into a labeled card block on the `new` and `edit` pages.  
It is **not** a field — it implements `FieldOrSectionInterface`, not `FieldInterface`.

```php
use LumineAdmin\Field\Section;

Section::make('Contenu')
    ->withDescription('Corps principal de l\'article')  // optional subtitle
    ->withCollapsible()                                  // Stimulus accordion, open by default
    ->withColumns(2)                                     // CSS Grid — defaults to 1
    ->withFields([
        TextareaField::make('content')->setLabel('Contenu')->hideOnIndex(),
        ImageField::make('coverImage')->setLabel('Image')->hideOnIndex(),
    ])
```

### API

| Method | Description |
|---|---|
| `Section::make(string $title)` | Named constructor |
| `->withDescription(string $description)` | Optional subtitle shown under the title |
| `->withCollapsible(bool $collapsible = true)` | Adds a Stimulus toggle, expanded by default |
| `->withColumns(int $n)` | Inner CSS Grid columns (min. 1) |
| `->withFields(FieldInterface[] $fields)` | Fields to group |

`description()`, `collapsible()`, `columns()` and `fields()` are deprecated: each still works, emits an `E_USER_DEPRECATED` notice and forwards to its `with*` counterpart. Use the `with*` methods in new code.

### Notes

- Fields inside a Section inherit all standard modifiers (`hideOnIndex()`, `hideOnForm()`, `setSortable()`, etc.).  
  Add `->hideOnIndex()` to fields that should not appear as list columns.
- `FieldCollection::getFormFields()`, `getListFields()`, etc. transparently flatten Section children.
- The detail (`show`) page renders sections as labeled groups without the collapsible or column grid.

---

## Tabs — Form Layout Component

`Tabs` groups fields into a tab-navigated card on the `new`, `edit`, and `show` pages.  
It is **not** a field — it implements `FieldOrSectionInterface`, not `FieldInterface`.

```php
use LumineAdmin\Field\Tabs;

Tabs::make()
    ->tab('Général', [
        TextField::make('title')->setLabel('Titre'),
        TextField::make('slug')->setLabel('Slug'),
    ])
    ->tab('SEO', [
        TextField::make('metaTitle')->setLabel('Meta titre')->hideOnIndex(),
        TextareaField::make('metaDescription')->setLabel('Meta description')->hideOnIndex(),
    ], description: 'Métadonnées lues par les moteurs de recherche', columns: 2)
    ->tab('Publication', [
        EnumField::forEnum('status', ArticleStatus::class)->setLabel('Statut'),
        DateTimeField::make('publishedAt')->setLabel('Publié le'),
    ])
```

### API

| Method | Description |
|---|---|
| `Tabs::make()` | Named constructor |
| `->tab(string $label, FieldInterface[] $fields = [], ?string $description = null, ?int $columns = null)` | Adds a named tab with its fields; `description` and `columns` are applied through `Tab::withDescription()` / `Tab::withColumns()` |
| `->addTab(Tab $tab)` | Adds a `Tab` built and configured elsewhere |
| `->getTabs()` | Returns `Tab[]` — internal use |

### Notes

- Fields inside Tabs inherit all standard modifiers (`hideOnIndex()`, `hideOnForm()`, `hideWhen()`, etc.).
- `FieldCollection::getFormFields()`, `getListFields()`, etc. transparently flatten Tabs children.
- Tab switching uses the bundled `lumine-tabs` Stimulus controller — no page reload.
- Validation errors on inactive tabs show a red badge on the tab label.
- The active tab persists via the URL hash (`#tabs-1-N`) — survives page reload.
- Tabs with all fields hidden (security or `hideOnForm()`) are not rendered.
- A tab's `description` is shown above its fields on the `new`, `edit` and `show` pages; `columns` lays out form fields in a grid (values below `1` are normalized to `1`) and has no effect on `show`, which lists fields as label/value rows.
- A `Callout` can be placed alongside fields inside a tab; it renders as a styled notice block and is not submitted with the form.

---

## Wizard — Multi-step Form Layout Component

`Wizard` groups fields into a multi-step card with sequential navigation on the `new`, `edit`, and `show` pages.  
It is **not** a field — it implements `FieldOrSectionInterface`, not `FieldInterface`.

```php
use LumineAdmin\Field\Wizard;

Wizard::make()
    ->step('Informations', [
        TextField::make('title')->setLabel('Titre'),
        TextField::make('slug')->setLabel('Slug'),
    ])
    ->step('Contenu', [
        TextareaField::make('content')->setLabel('Contenu')->hideOnIndex(),
        ImageField::make('coverImage')->setLabel('Image')->hideOnIndex(),
    ])
    ->step('Publication', [
        EnumField::forEnum('status', ArticleStatus::class)->setLabel('Statut'),
        DateTimeField::make('publishedAt')->setLabel('Publié le')->hideOnIndex(),
    ])
```

### API

| Method | Description |
|---|---|
| `Wizard::make()` | Named constructor |
| `->step(string $label, FieldInterface[] $fields)` | Adds a named step with its fields |
| `->getSteps()` | Returns `Step[]` — internal use |

### Notes

- Fields inside a Wizard inherit all standard modifiers (`hideOnIndex()`, `hideOnForm()`, `hideWhen()`, etc.).
- `FieldCollection::getFormFields()`, `getListFields()`, etc. transparently flatten Wizard children.
- Step navigation uses the bundled `lumine-wizard` Stimulus controller — no page reload.
- All step panels remain in the DOM so all fields are included in form submission.
- On the show (detail) page, each step is rendered as a separate labeled card.
- Wizard steps with all fields hidden (security or `hideOnForm()`) are not rendered.
- The stepper header allows free navigation between steps (not strictly sequential).

---

## Callout — Contextual Notice

`Callout` inserts a contextual notice block on the `new` and `edit` pages.  
It implements `FieldOrSectionInterface`, **not** `FieldInterface` — it is not submitted with the form and has no database column.

```php
use LumineAdmin\Field\Callout;

Callout::make('my_callout')
    ->withTitle('Content Guidelines')
    ->withMessage('Write clear, structured content. Use headings, short paragraphs, and relevant examples.')
    ->withVariant('info')
```

### API

| Method | Description |
|---|---|
| `Callout::make(string $name)` | Named constructor |
| `->withTitle(string $title)` | Sets the callout heading (translation key or raw string) |
| `->withMessage(string $message)` | Sets the callout body (translation key or raw string) |
| `->withVariant(string $variant)` | Visual style: `info` (default), `warning`, `danger`, `success` |
| `->withIcon(string $icon)` | Overrides the default UX Icon for the variant |

### Notes

- Variants map to ARIA roles: `warning`/`danger` → `role="alert"`, `info`/`success` → `role="note"`.
- `Callout` can be placed at the top level of `configureFields()` or inside a `Tab` alongside regular fields.
- Translation keys are resolved through the bundle translation domain.
- Because `Callout` is not a `FieldInterface`, it is ignored by `getFormFields()`, `getListFields()` and all filter/sort logic.
