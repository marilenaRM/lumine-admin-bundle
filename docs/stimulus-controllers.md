# Stimulus Controllers

LumineAdminBundle ships 33 Stimulus controllers located in `assets/controllers/`.

## Eager vs. Lazy loading

Controllers are split into two loading strategies:

### Eager (8 controllers)

Loaded on every page, immediately at bootstrap. Most of these are wired directly in `layout.html.twig` and must be initialized before any user interaction; `lumine-dirty-form` is eager for a different reason — it has to be connected before the user can reach the form it guards.

| Controller | Role |
|---|---|
| `lumine-dirty-form` | Edit pages (disables submit until change) — must observe the form from the first keystroke |
| `lumine-layout` | Sidebar open/close, dark-mode toggle |
| `lumine-modal-action` | Modal action container, declared on `<body>` in the layout |
| `lumine-confirm-modal` | Confirmation dialog rendered in the layout |
| `lumine-modal-crud` | CRUD create/edit modal, declared on `<body>` in the layout |
| `lumine-inline-create` | Inline-create modal declared on `<body>` in the layout |
| `lumine-notifications` | Notifications panel, declared on the root of `templates/components/NotificationsPanel.html.twig`, rendered unconditionally by the layout header |
| `lumine-toast` | Flash message display, declared on the root of `templates/components/FlashMessages.html.twig` |

### Lazy (25 controllers)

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
| `lumine-dropdown` | Table action column dropdowns |
| `lumine-form-guard` | Edit pages (navigation guard) |
| `lumine-media-upload` | `FileField` / `ImageField` |
| `lumine-nav-group` | Collapsible sidebar navigation groups |
| `lumine-password` | `PasswordField` |
| `lumine-reactive-form` | Create, edit, inline modal CRUD, relation-manager and inline create forms with computed/reactive fields |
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

`lumine-dirty-form` and `lumine-form-guard` set a `data-lumine-<identifier>-ready` attribute on their element once `connect()` has run its initial update, and remove it on `disconnect()` — useful for tests and integrations that need to wait for effective connection rather than racing the chunk. `lumine-form-guard` is still lazily fetched, so the marker remains the only reliable way to wait for it.

Both controllers drive the same submit buttons on an edit form, so neither owns `disabled` outright: each raises its own veto — `data-lumine-block-invalid` for `lumine-form-guard`, `data-lumine-block-clean` for `lumine-dirty-form` — and `assets/submit_blocking.js` keeps the button disabled while *any* `data-lumine-block-*` attribute stands. A submit is therefore enabled only once the form is both valid and modified, whichever order the two connect in.

Detection is by prefix, not by a shared list: a controller that needs to block submission picks its own `data-lumine-block-<reason>` attribute and calls `setVeto()` / `clearVeto()` — there is nothing to register, and no way for one controller to overrule another's veto by writing `disabled` behind its back.

Markers and vetoes are retracted on `disconnect()`, and on a `turbo:before-cache` dispatched while a Turbo visit is under way, between `turbo:visit` and `turbo:load`. Turbo clones the body before Stimulus disconnects, so anything left standing at that instant comes back on a back navigation — a marker would then claim a connection that has not happened yet, on a form whose cloned inputs have lost their values. Turbo also dispatches `turbo:before-cache` on a page it is not leaving: writing `location.hash`, as `lumine-wizard` does on every step change and `lumine-tabs` on every tab switch, makes it cache the page that stays on screen, without any visit. All three `trackTurboVisit()` consumers then keep their marker and their veto, so Save stays disabled on an untouched form (BKL-333).

A `<turbo-frame data-turbo-action>` navigation that Turbo promotes to a page-level visit dispatches the exact same `turbo:visit` (`detail: {url, action}`) and `turbo:before-cache` (no `detail`) events as a real page-replacing visit, on Turbo `8.0.23` (`tests/Application/importmap.php`) — there is no public event data that tells the two apart. `lumine-dirty-form`, `lumine-form-guard` and `lumine-reactive-form` therefore all retract their veto or marker on such a promoted visit even though the page they are attached to is not actually replaced. Worse, retracting there protects nothing: `proposeVisitIfNavigatedWithAction()` snapshots the whole page before the frame renders, and `Visit.cacheSnapshot()` caches that snapshot, not the live page — so `turbo:before-cache` on a promoted visit only clears the marker or veto on the page still on screen, re-enabling Save on a form nobody touched (BKL-346).

## Field hydration handshake (BKL-293)

`lumine-dirty-form` decides whether a form was modified by comparing it against a snapshot of its initial state. That comparison is only sound once every field holds the value the page load is meant to end on — and some fields are filled by JS, after the guard has already connected. Left alone, such a write reads as a user modification: an untouched edit form offers an enabled Save, which then stays enabled even after the user types something and reverts it by hand. Making the guard eager makes this *more* likely, not less, since it now connects at bootstrap, ahead of the lazily fetched field controllers it shares the form with.

`assets/hydration.js` holds the contract. A participating controller calls `markHydrated(element, identifier)` when it has finished writing its initial values; the guard calls `awaitHydration(root, callback)` and re-takes its snapshot when every participant inside its own element has reported in.

Membership is deliberately narrow — only controllers that write a value **`FormData` can see**, during or after their own `connect()`. Today that is `lumine-reactive-form` alone: it blanks fields whose `data-reactive-visible-when` condition hides them, synchronously, and fills `data-reactive-computed` fields from the compute endpoint one debounce and one round trip later. The other field controllers were checked and do not qualify: `lumine-rich-text` and `lumine-code-editor` only *read* `textarea.value` at connect to seed their editor and write it back on submit, `lumine-tags` reads its hidden input without writing it until a tag changes, `lumine-autocomplete` writes only its visible combobox input, which has no `name`, and `lumine-media-upload`, `lumine-builder` and `lumine-repeater` write only on user interaction.

Two properties matter as much as the handshake itself:

- **The wait is bounded, but elapsing is not giving up.** A participant can fail to signal in ways no consumer can observe — its chunk never resolves, its `connect()` throws, its identifier sits on an element it was never registered for. After `HYDRATION_TIMEOUT` the snapshot is re-taken regardless, so the guard is never left inoperative. The listener stays armed past that point, though: a participant can also be merely *slow*, and a compute endpoint answering past the delay is ordinary on a loaded machine — precisely the condition this defect appears under. Dropping that late signal would freeze the baseline on a value the participant was still about to overwrite, so the snapshot is simply re-taken a second time. The initial snapshot is taken at `connect()` as before, so the Save button is never in an undefined state while the wait is pending.
- **An edit during the wait wins.** If the user types before hydration completes, the snapshot is *not* re-taken: folding their keystroke into the baseline would report the form as pristine and disable Save on exactly the change they meant to keep, which is the defect this whole mechanism exists to prevent. The price is a form that stays dirty even if that edit is manually reverted — the harmless direction to be wrong in.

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

25 of the bundle's 33 controllers are annotated this way. The remaining 8 stay eager because they back UI that must be initialized before any interaction — deferring them would risk a flash of uninitialized content, or a window in which a user action is silently dropped:

| Controller | Why it stays eager |
|---|---|
| `lumine-dirty-form` | Builds its reference snapshot of the form from the values it can see when it connects, so a keystroke landing before that is absorbed into the snapshot and the form believes it is still pristine — Save then stays disabled on the very edit the user just made (BKL-293). Being in the initial bundle shrinks that window to the gap between parse and Stimulus bootstrap; it does not close it, which is why the snapshot is also re-taken after field hydration (see below) |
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
