/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'
import { setVeto, clearVeto } from '../submit_blocking.js'

const BLOCK_ATTRIBUTE = 'data-lumine-block-clean'
const READY_ATTRIBUTE = 'data-lumine-dirty-form-ready'

export default class extends Controller {
    static targets = ['submit']

    #initialSnapshot = null
    #onFormChange = () => this.#update()
    #onBeforeCache = () => this.#retract()

    connect() {
        this.#initialSnapshot = this.#buildSnapshot()
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        document.addEventListener('turbo:before-cache', this.#onBeforeCache)
        this.#update()
        this.element.setAttribute(READY_ATTRIBUTE, '')
    }

    disconnect() {
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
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