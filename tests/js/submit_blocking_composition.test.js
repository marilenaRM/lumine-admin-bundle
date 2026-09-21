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

    it('leaves no marker nor veto in a Turbo snapshot', async () => {
        const { form, submit, flush, teardown } = mountForm({ identifiers: BOTH_ORDERS[0] });
        await flush();
        expect(submit.disabled).toBe(true);

        // Turbo clones the body on turbo:before-cache, BEFORE Stimulus disconnects.
        // Whatever stands at that instant is what a back navigation restores.
        // A page that is left goes through a Turbo visit, which dispatches
        // turbo:visit before it caches the page.
        document.dispatchEvent(new Event('turbo:visit'));
        document.dispatchEvent(new Event('turbo:before-cache'));

        expect(form.hasAttribute('data-lumine-dirty-form-ready')).toBe(false);
        expect(form.hasAttribute('data-lumine-form-guard-ready')).toBe(false);
        expect(submit.hasAttribute('data-lumine-block-clean')).toBe(false);
        expect(submit.hasAttribute('data-lumine-block-invalid')).toBe(false);
        expect(submit.disabled).toBe(false);
        teardown();
    });

    it('keeps its markers and vetoes on a turbo:before-cache that no Turbo visit preceded', async () => {
        // Pristine AND invalid, so that both controllers raise a veto.
        const { form, submit, flush, teardown } = mountForm({ identifiers: BOTH_ORDERS[0], initialValue: '' });
        await flush();
        expect(form.hasAttribute('data-lumine-dirty-form-ready')).toBe(true);
        expect(form.hasAttribute('data-lumine-form-guard-ready')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-clean')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-invalid')).toBe(true);

        // What Turbo dispatches when lumine-wizard writes location.hash on a step
        // change: a before-cache with no visit, while the page stays on screen (BKL-333).
        document.dispatchEvent(new Event('turbo:before-cache'));

        expect(form.hasAttribute('data-lumine-dirty-form-ready')).toBe(true);
        expect(form.hasAttribute('data-lumine-form-guard-ready')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-clean')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-invalid')).toBe(true);
        expect(submit.disabled).toBe(true);
        teardown();
    });

    it('stops treating turbo:before-cache as a departure once the Turbo visit has loaded', async () => {
        const { form, submit, flush, teardown } = mountForm({ identifiers: BOTH_ORDERS[0], initialValue: '' });
        await flush();

        // A Turbo visit that ended without replacing this form and without caching
        // the page (a page refresh, the visit that follows a redirect), then a step change.
        document.dispatchEvent(new Event('turbo:visit'));
        document.dispatchEvent(new Event('turbo:load'));
        document.dispatchEvent(new Event('turbo:before-cache'));

        expect(form.hasAttribute('data-lumine-dirty-form-ready')).toBe(true);
        expect(form.hasAttribute('data-lumine-form-guard-ready')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-clean')).toBe(true);
        expect(submit.hasAttribute('data-lumine-block-invalid')).toBe(true);
        expect(submit.disabled).toBe(true);
        teardown();
    });

    it('honours an unknown controller veto through the data-lumine-block- prefix', async () => {
        const { input, submit, flush, teardown } = mountForm({ identifiers: BOTH_ORDERS[0] });
        await flush();

        // A third controller raises its own veto without either of ours knowing it.
        submit.toggleAttribute('data-lumine-block-quota', true);

        // Making the form valid and dirty lifts BOTH our vetoes — the stranger's must hold.
        input.value = 'Marie';
        input.dispatchEvent(new Event('input', { bubbles: true }));
        await flush();

        expect(submit.disabled).toBe(true);
        expect(submit.getAttribute('aria-disabled')).toBe('true');
        teardown();
    });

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
