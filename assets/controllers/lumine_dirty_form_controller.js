/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'

const BLOCK_ATTRIBUTE = 'data-lumine-block-clean'
const BLOCK_ATTRIBUTES = ['data-lumine-block-invalid', 'data-lumine-block-clean']

/**
 * Reflect the union of every veto standing against a submit button.
 *
 * An edit form carries both lumine-form-guard (vetoes while invalid) and
 * lumine-dirty-form (vetoes while pristine) on the same submit targets. Each owns
 * one block attribute and never writes the other's, so the resulting state no
 * longer depends on which lazy-loaded controller happened to connect last.
 *
 * @param {HTMLButtonElement} btn
 */
function applyBlocks(btn) {
    const blocked = BLOCK_ATTRIBUTES.some((attribute) => btn.hasAttribute(attribute))

    btn.disabled = blocked
    btn.setAttribute('aria-disabled', blocked ? 'true' : 'false')
}

export default class extends Controller {
    static targets = ['submit']

    #initialSnapshot = null
    #onFormChange = () => this.#update()

    connect() {
        this.#initialSnapshot = this.#buildSnapshot()
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        this.#update()
        this.element.setAttribute('data-lumine-dirty-form-ready', '')
    }

    disconnect() {
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
        this.element.removeAttribute('data-lumine-dirty-form-ready')

        // Withdraw this controller's veto, otherwise it would outlive it and keep
        // the button disabled for good. Query the DOM rather than submitTargets:
        // Stimulus has already torn the scope down by the time disconnect() runs.
        for (const btn of this.element.querySelectorAll(`[${BLOCK_ATTRIBUTE}]`)) {
            btn.removeAttribute(BLOCK_ATTRIBUTE)
            applyBlocks(btn)
        }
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
            btn.toggleAttribute(BLOCK_ATTRIBUTE, !isDirty)
            applyBlocks(btn)
        }
    }
}