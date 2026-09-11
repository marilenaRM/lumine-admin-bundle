/**
 * Handshake between the field controllers that populate a form value from JS and the
 * guards that may only read a form once it has settled.
 *
 * `lumine-dirty-form` decides whether a form was modified by comparing it against a
 * snapshot of its initial state. That snapshot is only meaningful once every field holds
 * the value the page load is supposed to end on: a controller that writes into a field
 * after the snapshot was taken makes an untouched form look modified, and offers an
 * enabled Save on a form nobody edited.
 *
 * Only controllers that actually write a `FormData`-visible value during or after their
 * own `connect()` take part. As of BKL-293 that is `lumine-reactive-form` alone:
 *
 *   - it clears fields hidden by a `data-reactive-visible-when` condition, synchronously,
 *     during its initial evaluation;
 *   - it fills `data-reactive-computed` fields from the compute endpoint's response, one
 *     debounce plus one round trip after connect.
 *
 * The other field controllers were read and do not qualify. `lumine-rich-text` and
 * `lumine-code-editor` only ever *read* `textarea.value` at connect, to seed their
 * editor, and write it back on submit. `lumine-tags` reads its hidden input and renders
 * pills, without writing that input until a tag is added or removed. `lumine-autocomplete`
 * does write at connect, but into its visible combobox input, which carries no `name` and
 * is therefore invisible to `FormData`; the hidden input that is actually submitted is
 * left alone. `lumine-media-upload`, `lumine-builder` and `lumine-repeater` write only on
 * user interaction.
 *
 * Adding an identifier here is a deliberate act: every consumer waits on it, so one that
 * never signals costs every form the full fallback delay.
 */
export const HYDRATING_IDENTIFIERS = ['lumine-reactive-form']

/**
 * How long a consumer waits for a signal that may never arrive.
 *
 * A participating controller can fail to signal for reasons no consumer can observe: its
 * lazily fetched chunk never resolves, its `connect()` throws, or its identifier sits on
 * an element for which it was never registered. None of those may leave a consumer
 * waiting forever, so the wait is always bounded.
 */
export const HYDRATION_TIMEOUT = 1500

export const HYDRATED_EVENT = 'lumine:hydrated'

/**
 * @param {string} identifier a Stimulus identifier taking part in the handshake
 * @returns {string}
 */
export function hydratedAttribute(identifier) {
    return `data-${identifier}-hydrated`
}

/**
 * Announce that a controller has finished writing its initial values.
 *
 * Both an attribute and an event: the attribute lets a consumer that connects late see a
 * handshake that already happened, the event wakes the consumers that were waiting.
 *
 * @param {Element} element the controller's own element
 * @param {string} identifier the controller's Stimulus identifier
 */
export function markHydrated(element, identifier) {
    element.setAttribute(hydratedAttribute(identifier), '')
    element.dispatchEvent(new CustomEvent(HYDRATED_EVENT, { bubbles: true, detail: { identifier } }))
}

/**
 * Withdraw the announcement — on `disconnect()`, and before Turbo caches the page.
 *
 * Turbo clones the body before Stimulus disconnects, so a marker left standing at that
 * instant comes back on a back navigation and claims a hydration that has not happened
 * yet, on a form whose fields have been restored from the cache.
 *
 * @param {Element} element
 * @param {string} identifier
 */
export function clearHydrated(element, identifier) {
    element.removeAttribute(hydratedAttribute(identifier))
}

/**
 * @param {Element} root
 * @returns {boolean} whether any participating controller under `root` has yet to signal
 */
function hydrationPending(root) {
    for (const identifier of HYDRATING_IDENTIFIERS) {
        const selector = `[data-controller~="${identifier}"]`
        const candidates = [...root.querySelectorAll(selector)]
        // A consumer and a producer are routinely declared on the same element — the edit
        // form carries lumine-reactive-form and lumine-dirty-form together — and `root`
        // does not match its own `querySelectorAll`.
        if (root.matches(selector)) candidates.push(root)

        if (candidates.some((element) => !element.hasAttribute(hydratedAttribute(identifier)))) {
            return true
        }
    }

    return false
}

/**
 * Run `onSettled` once every participating controller under `root` has signalled, or once
 * the fallback delay has elapsed — whichever comes first, and exactly once.
 *
 * Called back synchronously when there is nothing to wait for, so a form without rich
 * fields pays nothing.
 *
 * @param {Element} root
 * @param {(reason: 'none-pending'|'hydrated'|'timeout') => void} onSettled
 * @param {number} [timeout]
 * @returns {() => void} cancels the wait; `onSettled` will not run
 */
export function awaitHydration(root, onSettled, timeout = HYDRATION_TIMEOUT) {
    if (!hydrationPending(root)) {
        onSettled('none-pending')

        return () => {}
    }

    let settled = false
    let timer = null

    const onHydrated = () => {
        if (!hydrationPending(root)) settle('hydrated')
    }

    const cleanup = () => {
        clearTimeout(timer)
        root.removeEventListener(HYDRATED_EVENT, onHydrated)
    }

    const settle = (reason) => {
        if (settled) return
        settled = true
        cleanup()
        onSettled(reason)
    }

    timer = setTimeout(() => settle('timeout'), timeout)
    root.addEventListener(HYDRATED_EVENT, onHydrated)

    return () => {
        settled = true
        cleanup()
    }
}
