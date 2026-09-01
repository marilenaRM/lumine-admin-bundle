/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'

const BLOCK_ATTRIBUTE = 'data-lumine-block-invalid'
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

    #onFormChange = () => this.#update()

    connect() {
        this.element.addEventListener('input', this.#onFormChange)
        this.element.addEventListener('change', this.#onFormChange)
        this.#update()
        this.element.setAttribute('data-lumine-form-guard-ready', '')
    }

    disconnect() {
        this.element.removeEventListener('input', this.#onFormChange)
        this.element.removeEventListener('change', this.#onFormChange)
        this.element.removeAttribute('data-lumine-form-guard-ready')

        // Withdraw this controller's veto, otherwise it would outlive it and keep
        // the button disabled for good. Query the DOM rather than submitTargets:
        // Stimulus has already torn the scope down by the time disconnect() runs.
        for (const btn of this.element.querySelectorAll(`[${BLOCK_ATTRIBUTE}]`)) {
            btn.removeAttribute(BLOCK_ATTRIBUTE)
            applyBlocks(btn)
        }
    }

    #update() {
        const valid = this.element.checkValidity()
        for (const btn of this.submitTargets) {
            btn.toggleAttribute(BLOCK_ATTRIBUTE, !valid)
            applyBlocks(btn)
        }
    }
}
