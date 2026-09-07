# Stimulus Controllers

LumineAdminBundle ships 33 Stimulus controllers located in `assets/controllers/`.

## Eager vs. Lazy loading

Controllers are split into two loading strategies:

### Eager (7 controllers)

Loaded on every page, immediately at bootstrap. These controllers are wired directly in `layout.html.twig` and must be initialized before any user interaction.

| Controller | Role |
|---|---|
| `lumine-layout` | Sidebar open/close, dark-mode toggle |
| `lumine-modal-action` | Modal action container, declared on `<body>` in the layout |
| `lumine-confirm-modal` | Confirmation dialog rendered in the layout |
| `lumine-modal-crud` | CRUD create/edit modal, declared on `<body>` in the layout |
| `lumine-inline-create` | Inline-create modal declared on `<body>` in the layout |
| `lumine-notifications` | Notifications panel, declared on the root of `templates/components/NotificationsPanel.html.twig`, rendered unconditionally by the layout header |
| `lumine-toast` | Flash message display, declared on the root of `templates/components/FlashMessages.html.twig` |

### Lazy (26 controllers)

Loaded on-demand via `stimulusFetch: 'lazy'`. The browser downloads the controller JS only when a matching `data-controller` attribute is detected in the DOM. Pages that do not use a given feature pay zero cost for it.

| Controller | When it appears |
|---|---|
| `chart` | Dashboard widgets (imports Chart.js) |
| `lumine-autocomplete` | `AutocompleteField` |
| `lumine-builder` | `BuilderField` |
| `lumine-bulk` | List pages with bulk actions |
| `lumine-clipboard` | `ClipboardField` |
| `lumine-code-editor` | `CodeEditorField` (imports CodeMirror 6) |
| `lumine-collapsible` | Collapsible sections and filter panels |
| `lumine-collection` | `CollectionField` |
| `lumine-dirty-form` | Edit pages (disables submit until change) |
| `lumine-dropdown` | Table action column dropdowns |
| `lumine-form-guard` | Edit pages (navigation guard) |
| `lumine-media-upload` | `FileField` / `ImageField` |
| `lumine-nav-group` | Collapsible sidebar navigation groups |
| `lumine-password` | `PasswordField` |
| `lumine-reactive-form` | Edit forms with computed/reactive fields |
| `lumine-reorder` | Reorderable list items |
| `lumine-repeater` | `RepeaterField` |
| `lumine-rich-text` | `RichTextField` |
| `lumine-row-link` | Table rows (click row → Show page) |
| `lumine-shortcuts` | Edit / Show page action shortcuts |
| `lumine-slug` | `SlugField` |
| `lumine-table-columns` | Column visibility manager |
| `lumine-tabs` | Forms and panels with tabs |
| `lumine-tags` | `TagsField` |
| `lumine-toggle` | Collapsible section toggles |
| `lumine-wizard` | Multi-step wizard forms |

`lumine-dirty-form` and `lumine-form-guard` set a `data-lumine-<identifier>-ready` attribute on their element once `connect()` has run its initial update, and remove it on `disconnect()` — useful for tests and integrations that need to wait for effective connection rather than racing the lazy-loaded chunk.

Both controllers drive the same submit buttons on an edit form, so neither owns `disabled` outright: each raises its own veto — `data-lumine-block-invalid` for `lumine-form-guard`, `data-lumine-block-clean` for `lumine-dirty-form` — and `assets/submit_blocking.js` keeps the button disabled while *any* `data-lumine-block-*` attribute stands. A submit is therefore enabled only once the form is both valid and modified, whichever order the two lazy-loaded controllers connect in.

Detection is by prefix, not by a shared list: a controller that needs to block submission picks its own `data-lumine-block-<reason>` attribute and calls `setVeto()` / `clearVeto()` — there is nothing to register, and no way for one controller to overrule another's veto by writing `disabled` behind its back.

Markers and vetoes are retracted on `disconnect()` **and** on `turbo:before-cache`. Turbo clones the body before Stimulus disconnects, so anything left standing at that instant comes back on a back navigation — a marker would then claim a connection that has not happened yet, on a form whose cloned inputs have lost their values.

## Lazy loading (BKL-220)

Symfony UX Stimulus supports per-controller lazy loading: a controller file is only fetched by the browser once a matching `data-controller` attribute shows up in the DOM. This is opt-in via a magic comment on the **first line** of the controller file:

```js
/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    // ...
}
```

The AssetMapper / UX Stimulus bridge reads this comment at bundle-generation time and registers the controller as a dynamic `import()` instead of a static one in `controllers.json`. Simple pages (e.g. a list view with no `RepeaterField`, no dashboard chart) never download the JS for controllers they don't use, which keeps the initial JS payload small.

26 of the bundle's 33 controllers are annotated this way. The remaining 7 stay eager because they back universal, layout-level UI that must be initialized before any interaction — deferring them would risk a flash of uninitialized content:

| Controller | Why it stays eager |
|---|---|
| `lumine-layout` | Sidebar open/close, dark-mode toggle — present on every page |
| `lumine-modal-action` | Declared on `<body>`, so its chunk downloads on every page anyway — lazy would only delay registration, and a trigger clicked before the chunk resolves has no bound action and is silently ignored |
| `lumine-confirm-modal` | Confirmation dialog rendered in the layout on every page |
| `lumine-modal-crud` | Declared on `<body>`, so its chunk downloads on every page anyway — lazy would only delay registration, and a trigger clicked before the chunk resolves has no bound action and is silently ignored |
| `lumine-inline-create` | Declared on `<body>`, so its chunk downloads on every page anyway — lazy would only delay registration, and a `+` trigger clicked before the chunk resolves has no bound action and is silently ignored |
| `lumine-notifications` | Declared on the root of `templates/components/NotificationsPanel.html.twig`, rendered unconditionally by the layout header, so its chunk downloads on every page anyway — lazy would only delay registration, and a click on the bell trigger before the chunk resolves has no bound action and is silently ignored |
| `lumine-toast` | Declared on the root of `templates/components/FlashMessages.html.twig`, rendered unconditionally by the layout on every page, so its chunk downloads regardless — lazy would only delay registration, and a flash message shown before the chunk resolves has no bound dismiss action until it does, its auto-hide timer starting only once the controller connects |

## Adding a new controller

1. Create `assets/controllers/lumine_<name>_controller.js`.
2. Decide eager vs. lazy:
   - **Eager**: the controller must be mounted before any user interaction on every page. Add it to `layout.html.twig` and do **not** add the annotation.
   - **Lazy**: add `/* stimulusFetch: 'lazy' */` as the **first line** of the file.
   - A controller declared in a template rendered unconditionally on every page (e.g. `layout.html.twig`, `templates/components/FlashMessages.html.twig`, `templates/components/NotificationsPanel.html.twig`) must be eager — `testControllersOnGlobalMountPointsAreEager` in `StimulusLazyLoadingTest.php` fails otherwise.
3. Update `tests/Unit/Stimulus/StimulusLazyLoadingTest.php` — add the filename to either `EAGER_CONTROLLERS` or `LAZY_CONTROLLERS`. The `testAllControllersAreClassified` test will fail if you forget.
