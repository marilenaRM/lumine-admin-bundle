/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'
import { setVeto, clearVeto, trackTurboVisit } from '../submit_blocking.js'

const BLOCK_ATTRIBUTE = 'data-lumine-block-invalid'
const READY_ATTRIBUTE = 'data-lumine-form-guard-ready'

export default class extends Controller {
    static targets = ['submit']

    #turboVisit = trackTurboVisit()
    #onFormChange = () => this.#update()

    // See trackTurboVisit() (BKL-333) for why this only retracts during a Turbo visit.
    #onBeforeCache = () => {
        if (this.#turboVisit.isPending()) this.#retract()
    }

    connect() {
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        document.addEventListener('turbo:visit', this.#turboVisit.onVisit)
        document.addEventListener('turbo:load', this.#turboVisit.onLoad)
        document.addEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#update()
        this.element.setAttribute(READY_ATTRIBUTE, '')
    }

    disconnect() {
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
        document.removeEventListener('turbo:visit', this.#turboVisit.onVisit)
        document.removeEventListener('turbo:load', this.#turboVisit.onLoad)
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
