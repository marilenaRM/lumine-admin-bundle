import { describe, it, expect, afterEach } from 'vitest';
import { Application } from '@hotwired/stimulus';
import DirtyFormController from '../../assets/controllers/lumine_dirty_form_controller.js';
import FormGuardController from '../../assets/controllers/lumine_form_guard_controller.js';

if (!globalThis.requestAnimationFrame) {
    globalThis.requestAnimationFrame = (cb) => setTimeout(cb, 0);
}

/**
 * Mount an edit-style form driven by BOTH lumine-form-guard and lumine-dirty-form,
 * as templates/resource/edit.html.twig does.
 *
 * `identifiers` controls the data-controller token order, which drives the order
 * the two controllers connect in. Both controllers are lazily fetched in the
 * browser, so that order is not guaranteed in production — every expectation here
 * must hold whichever way round they arrive.
 */
function mountForm({ identifiers, initialValue = 'Jean' } = {}) {
    const app = Application.start();
    app.register('lumine-dirty-form', DirtyFormController);
    app.register('lumine-form-guard', FormGuardController);

    const form = document.createElement('form');
    form.setAttribute('data-controller', identifiers);

    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'firstName';
    input.required = true;
    input.value = initialValue;
    form.appendChild(input);

    const submit = document.createElement('button');
    submit.type = 'submit';
    submit.setAttribute('data-lumine-dirty-form-target', 'submit');
    submit.setAttribute('data-lumine-form-guard-target', 'submit');
    form.appendChild(submit);

    document.body.appendChild(form);

    const flush = () => new Promise((r) => setTimeout(r, 0));

    return {
        form,
        input,
        submit,
        flush,
        teardown: () => {
            app.stop();
            document.body.innerHTML = '';
        },
    };
}

const BOTH_ORDERS = [
    'lumine-form-guard lumine-dirty-form',
    'lumine-dirty-form lumine-form-guard',
];

describe('submit blocking composition (form-guard + dirty-form)', () => {
    afterEach(() => {
        document.body.innerHTML = '';
    });

    for (const identifiers of BOTH_ORDERS) {
        describe(`data-controller="${identifiers}"`, () => {
            it('keeps submit disabled while the form is valid but pristine', async () => {
                const { submit, flush, teardown } = mountForm({ identifiers });
                await flush();

                // form-guard sees a valid form and dirty-form sees a pristine one.
                // The pristine veto must survive, whichever controller connected last.
                expect(submit.disabled).toBe(true);
                expect(submit.getAttribute('aria-disabled')).toBe('true');
                teardown();
            });

            it('enables submit once the form is both valid and dirty', async () => {
                const { input, submit, flush, teardown } = mountForm({ identifiers });
                await flush();

                input.value = 'Marie';
                input.dispatchEvent(new Event('input', { bubbles: true }));
                await flush();

                expect(submit.disabled).toBe(false);
                expect(submit.getAttribute('aria-disabled')).toBe('false');
                teardown();
            });

            it('keeps submit disabled while the form is dirty but invalid', async () => {
                const { input, submit, flush, teardown } = mountForm({ identifiers });
                await flush();

                // Emptying a required field makes the form dirty AND invalid
                input.value = '';
                input.dispatchEvent(new Event('input', { bubbles: true }));
                await flush();

                expect(submit.disabled).toBe(true);
                expect(submit.getAttribute('aria-disabled')).toBe('true');
                teardown();
            });
        });
    }

    it('releases the button once both controllers have disconnected', async () => {
        const { form, submit, flush, teardown } = mountForm({ identifiers: BOTH_ORDERS[0] });
        await flush();
        expect(submit.disabled).toBe(true);

        form.removeAttribute('data-controller');
        await flush();

        // A veto must not outlive the controller that raised it.
        expect(submit.disabled).toBe(false);
        expect(submit.getAttribute('aria-disabled')).toBe('false');
        teardown();
    });
});
