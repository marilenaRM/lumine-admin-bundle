import { Controller } from '@hotwired/stimulus'
import { setVeto, clearVeto } from '../submit_blocking.js'
import { awaitHydration } from '../hydration.js'

const BLOCK_ATTRIBUTE = 'data-lumine-block-clean'
const READY_ATTRIBUTE = 'data-lumine-dirty-form-ready'

export default class extends Controller {
    static targets = ['submit']

    #initialSnapshot = null
    #userEdited = false
    #cancelHydrationWait = null
    #turboVisitPending = false
    #onFormChange = () => this.#recordEdit()
    #onTurboVisit = () => { this.#turboVisitPending = true }
    #onTurboLoad = () => { this.#turboVisitPending = false }

    /**
     * Retract only when Turbo is actually replacing the page.
     *
     * Turbo also dispatches `turbo:before-cache` on a page that stays on screen: writing
     * `location.hash`, as `lumine-wizard` does on every step change and `lumine-tabs` on
     * every tab switch, makes it cache the current page without any visit. Retracting
     * then left Save enabled on an untouched form, and nothing raised the veto again
     * until a field changed (BKL-333). A page is replaced only by a Turbo visit, which
     * dispatches `turbo:visit` before it caches the page and `turbo:load` once it is over.
     */
    #onBeforeCache = () => {
        if (this.#turboVisitPending) this.#retract()
    }

    connect() {
        this.#userEdited = false
        this.#initialSnapshot = this.#buildSnapshot()
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        document.addEventListener('turbo:visit', this.#onTurboVisit)
        document.addEventListener('turbo:load', this.#onTurboLoad)
        document.addEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#update()
        this.element.setAttribute(READY_ATTRIBUTE, '')
        this.#cancelHydrationWait = awaitHydration(this.element, () => this.#rebase())
    }

    disconnect() {
        this.#cancelHydrationWait?.()
        this.#cancelHydrationWait = null
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
        document.removeEventListener('turbo:visit', this.#onTurboVisit)
        document.removeEventListener('turbo:load', this.#onTurboLoad)
        document.removeEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#retract()
    }

    /**
     * Assigning `element.value` from JS fires no event, so an `input` or `change` reaching
     * this listener is a modification someone made deliberately — a keystroke, or a
     * controller announcing one on the user's behalf, as `lumine-toggle` does when it
     * flips its checkbox. Either way the form has left its initial state, and the
     * baseline must stop moving under it.
     */
    #recordEdit() {
        this.#userEdited = true
        this.#update()
    }

    /**
     * Re-take the baseline once the fields that populate themselves from JS have settled.
     *
     * Without this, a value written after `connect()` — a computed field arriving from the
     * compute endpoint, a conditional field being cleared — reads as a user modification,
     * and an untouched form offers an enabled Save. Making this controller eager widened
     * that gap rather than closing it: it now connects at bootstrap, ahead of the lazily
     * fetched field controllers it shares the form with.
     *
     * Skipped once the user has actually edited something. The current values then include
     * their edit, so folding them into the baseline would report the form as pristine and
     * disable Save on exactly the change they meant to keep — the defect this guard exists
     * to prevent (BKL-293). The cost of skipping is a form that stays dirty even if the
     * edit is manually reverted, which is the harmless direction to be wrong in.
     *
     * Runs twice when a participant reports after the fallback delay has already elapsed,
     * so it stays idempotent and keeps the cancellation handle: `disconnect()` must still
     * be able to tear down a listener that outlived the fallback.
     */
    #rebase() {
        if (this.#userEdited) return

        this.#initialSnapshot = this.#buildSnapshot()
        this.#update()
    }

    /**
     * Leave no trace of this controller on the DOM.
     *
     * Turbo caches a clone of the body before Stimulus disconnects, so a marker or a
     * veto left behind would be restored on a back navigation and claim a connection
     * that has not happened yet — while the cloned inputs have lost their values.
     */
    #retract() {
        this.element.removeAttribute(READY_ATTRIBUTE)
        clearVeto(this.element, BLOCK_ATTRIBUTE)
    }

    /**
     * Build a snapshot of the form's current state, excluding _token and file inputs.
     * Returns a JSON string for easy comparison.
     *
     * @returns {string}
     */
    #buildSnapshot() {
        const data = new FormData(this.element)
        const snapshot = {}

        for (const [key, value] of data.entries()) {
            if (key === '_token') continue
            // Skip file inputs (FormData gives File objects for file fields)
            if (value instanceof File) continue

            if (Object.prototype.hasOwnProperty.call(snapshot, key)) {
                const existing = snapshot[key]
                if (Array.isArray(existing)) {
                    existing.push(value)
                } else {
                    snapshot[key] = [existing, value]
                }
            } else {
                snapshot[key] = value
            }
        }

        return JSON.stringify(snapshot)
    }

    #update() {
        const isDirty = this.#buildSnapshot() !== this.#initialSnapshot
        for (const btn of this.submitTargets) {
            setVeto(btn, BLOCK_ATTRIBUTE, !isDirty)
        }
    }
}