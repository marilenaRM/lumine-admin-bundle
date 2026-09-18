/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'
import { setVeto, clearVeto } from '../submit_blocking.js'

const BLOCK_ATTRIBUTE = 'data-lumine-block-invalid'
const READY_ATTRIBUTE = 'data-lumine-form-guard-ready'

export default class extends Controller {
    static targets = ['submit']

    #turboVisitPending = false
    #onFormChange = () => this.#update()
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
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        document.addEventListener('turbo:visit', this.#onTurboVisit)
        document.addEventListener('turbo:load', this.#onTurboLoad)
        document.addEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#update()
        this.element.setAttribute(READY_ATTRIBUTE, '')
    }

    disconnect() {
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
        document.removeEventListener('turbo:visit', this.#onTurboVisit)
        document.removeEventListener('turbo:load', this.#onTurboLoad)
        document.removeEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#retract()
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

    #update() {
        const valid = this.element.checkValidity()
        for (const btn of this.submitTargets) {
            setVeto(btn, BLOCK_ATTRIBUTE, !valid)
        }
    }
}
