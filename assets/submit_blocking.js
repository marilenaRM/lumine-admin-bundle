const BLOCK_PREFIX = 'data-lumine-block-'

/**
 * Several controllers can veto the submission of the same form — lumine-form-guard
 * while it is invalid, lumine-dirty-form while it is pristine — and they are both
 * lazily fetched, so neither may own `disabled` outright: whichever connected last
 * would decide the state on its own.
 *
 * Instead each raises its own `data-lumine-block-*` attribute on the button, and the
 * button stays disabled while any of them stands. Detection is by prefix rather than
 * by a shared list, so a controller added later only has to pick a new
 * `data-lumine-block-<reason>` attribute — there is no registry to keep in sync, and
 * no way for one controller to silently overrule another's veto.
 *
 * @param {Element} btn
 */
function applyVetoes(btn) {
    const blocked = Array.from(btn.attributes).some((attribute) => attribute.name.startsWith(BLOCK_PREFIX))

    btn.disabled = blocked
    btn.setAttribute('aria-disabled', blocked ? 'true' : 'false')
}

/**
 * Raise or withdraw one controller's veto on a single button.
 *
 * @param {Element} btn
 * @param {string} attribute a `data-lumine-block-*` attribute owned by the caller
 * @param {boolean} blocked
 */
export function setVeto(btn, attribute, blocked) {
    btn.toggleAttribute(attribute, blocked)
    applyVetoes(btn)
}

/**
 * Withdraw one controller's veto from every button of a form.
 *
 * Queries the DOM rather than Stimulus targets: this also runs from `disconnect()`,
 * by which point the scope has been torn down and `submitTargets` is empty.
 *
 * @param {Element} form
 * @param {string} attribute a `data-lumine-block-*` attribute owned by the caller
 */
export function clearVeto(form, attribute) {
    for (const btn of form.querySelectorAll(`[${attribute}]`)) {
        btn.removeAttribute(attribute)
        applyVetoes(btn)
    }
}
