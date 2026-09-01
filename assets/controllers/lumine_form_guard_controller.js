/* stimulusFetch: 'lazy' */
import { Controller } from '@hotwired/stimulus'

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
    }

    #update() {
        const valid = this.element.checkValidity()
        for (const btn of this.submitTargets) {
            btn.disabled = !valid
            btn.setAttribute('aria-disabled', valid ? 'false' : 'true')
        }
    }
}