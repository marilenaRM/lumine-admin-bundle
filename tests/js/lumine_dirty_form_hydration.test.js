import { describe, it, expect, afterEach, vi } from 'vitest';
import { Application } from '@hotwired/stimulus';
import DirtyFormController from '../../assets/controllers/lumine_dirty_form_controller.js';
import ReactiveFormController from '../../assets/controllers/lumine_reactive_form_controller.js';
import { markHydrated, HYDRATION_TIMEOUT } from '../../assets/hydration.js';

if (!globalThis.requestAnimationFrame) {
    globalThis.requestAnimationFrame = (cb) => setTimeout(cb, 0);
}

/**
 * Mount an edit form that declares both `lumine-reactive-form` and `lumine-dirty-form`,
 * the way templates/resource/edit.html.twig does, and register only `lumine-dirty-form`.
 *
 * That is the real loading order after BKL-293: `lumine-dirty-form` is eager, so it is
 * registered at bootstrap, while `lumine-reactive-form` is still lazy and connects
 * whenever its chunk resolves. Leaving it unregistered reproduces the window before that
 * happens, and lets each test decide when — or whether — hydration completes.
 *
 * `total` stands in for a `data-reactive-computed` field: the server renders it empty and
 * a controller fills it in later.
 */
function mountPendingForm() {
    const app = Application.start();
    app.register('lumine-dirty-form', DirtyFormController);

    const form = document.createElement('form');
    form.setAttribute('data-controller', 'lumine-reactive-form lumine-dirty-form');
    form.innerHTML = `
        <input type="text" name="firstName" value="Jean" />
        <input type="text" name="total" value="" />
        <input type="hidden" name="_token" value="abc123" />
        <button type="submit" data-lumine-dirty-form-target="submit"></button>
    `;
    document.body.appendChild(form);

    const flush = () => new Promise((r) => setTimeout(r, 0));

    return {
        app,
        form,
        firstName: form.querySelector('[name="firstName"]'),
        total: form.querySelector('[name="total"]'),
        submit: form.querySelector('button'),
        flush,
        teardown: () => {
            app.stop();
            document.body.innerHTML = '';
        },
    };
}

/** Type into a field the way a user does: assign, then announce. */
function type(input, value) {
    input.value = value;
    input.dispatchEvent(new Event('input', { bubbles: true }));
}

describe('lumine_dirty_form_controller — hydration of JS-populated fields', () => {
    afterEach(() => {
        // Unconditionally, so a failing assertion inside a fake-timer test cannot leave
        // them installed and hang every test that follows on a promise that never settles.
        vi.useRealTimers();
        document.body.innerHTML = '';
    });

    it('does not mistake a value written after connect for a user edit', async () => {
        const { firstName, total, form, submit, flush, teardown } = mountPendingForm();
        await flush();

        // State: connected on the server-rendered form, `total` still empty. Nothing has
        // been touched, so the guard vetoes Save.
        expect(submit.disabled).toBe(true);

        // A field controller hydrates `total`. Assigning `.value` fires no event — this is
        // exactly what lumine-reactive-form does when the compute response lands — so the
        // guard learns about it only through the handshake.
        total.value = '42.00';
        markHydrated(form, 'lumine-reactive-form');
        await flush();

        // State: form matches its loaded state, but the baseline was taken before `total`
        // was filled. Edit a field and put it back, which forces the guard to re-compare.
        type(firstName, 'Marie');
        await flush();
        expect(submit.disabled).toBe(false);

        type(firstName, 'Jean');
        await flush();

        // The form is byte-for-byte what it was on load, so Save must be vetoed again.
        // On origin/main this assertion fails: the baseline still holds `total: ''` while
        // the form now holds `total: '42.00'`, so the form is reported as modified for as
        // long as it is open.
        expect(submit.disabled).toBe(true);

        teardown();
    });

    it('still holds the pre-hydration baseline just before the fallback delay elapses', async () => {
        vi.useFakeTimers();
        const { firstName, total, submit, teardown } = mountPendingForm();
        await vi.advanceTimersByTimeAsync(0);

        // State: connected, waiting on a `lumine-reactive-form` that will never announce
        // itself — its chunk failed, or its connect() threw. It did write a value first.
        expect(submit.disabled).toBe(true);
        total.value = '42.00';

        await vi.advanceTimersByTimeAsync(HYDRATION_TIMEOUT - 1);

        // Nothing has resolved the wait, so `total: '42.00'` is still read as a change.
        // This is the state in which the next test's assertion is false.
        type(firstName, 'Marie');
        type(firstName, 'Jean');
        await vi.advanceTimersByTimeAsync(0);
        expect(submit.disabled).toBe(false);

        teardown();
    });

    it('re-takes the baseline anyway when a rich controller never signals', async () => {
        vi.useFakeTimers();
        const { firstName, total, submit, teardown } = mountPendingForm();
        await vi.advanceTimersByTimeAsync(0);

        expect(submit.disabled).toBe(true);
        total.value = '42.00';

        // Crossing the fallback delay re-takes the baseline without the missing signal.
        // Nothing is typed before this point: an edit would legitimately hold the rebase
        // off, and would prove nothing about the fallback.
        await vi.advanceTimersByTimeAsync(HYDRATION_TIMEOUT);

        type(firstName, 'Marie');
        type(firstName, 'Jean');
        await vi.advanceTimersByTimeAsync(0);
        expect(submit.disabled).toBe(true);

        // And the guard is still a guard: a real edit is still detected.
        type(firstName, 'Marie');
        await vi.advanceTimersByTimeAsync(0);
        expect(submit.disabled).toBe(false);

        teardown();
    });

    it('still honours a participant that signals after the fallback has elapsed', async () => {
        vi.useFakeTimers();
        const { firstName, total, form, submit, teardown } = mountPendingForm();
        await vi.advanceTimersByTimeAsync(0);

        // State: connected, baseline taken while `total` is still empty, nothing typed.
        expect(submit.disabled).toBe(true);

        // The fallback elapses with no signal. The baseline is re-taken from what is on
        // the page, which is still an empty `total`.
        await vi.advanceTimersByTimeAsync(HYDRATION_TIMEOUT);

        // Only *now* does the slow participant finish — a compute endpoint answering past
        // the delay, which is the ordinary case on a loaded machine and exactly the
        // condition this defect appears under.
        total.value = '42.00';
        markHydrated(form, 'lumine-reactive-form');
        await vi.advanceTimersByTimeAsync(0);

        // The late signal must still be honoured. If the fallback had stopped listening,
        // the baseline would keep an empty `total` the form no longer has, and this
        // untouched form would be permanently dirty.
        expect(submit.disabled).toBe(true);

        // And a manual edit-then-revert still lands back on clean, which is what the
        // frozen baseline made impossible.
        type(firstName, 'Marie');
        await vi.advanceTimersByTimeAsync(0);
        expect(submit.disabled).toBe(false);

        type(firstName, 'Jean');
        await vi.advanceTimersByTimeAsync(0);
        expect(submit.disabled).toBe(true);

        teardown();
    });

    it('keeps an edit made while hydration was still pending', async () => {
        const { firstName, form, submit, flush, teardown } = mountPendingForm();
        await flush();

        // State: connected, hydration still pending, nothing typed — Save vetoed.
        expect(submit.disabled).toBe(true);

        // The user types into the window between connect and hydration. This is the
        // keystroke BKL-293 is about: it must count as a modification.
        type(firstName, 'Marie');
        await flush();
        expect(submit.disabled).toBe(false);

        // Hydration now completes. Re-taking the baseline here would read 'Marie' as the
        // form's initial state and veto Save on the very change the user made — so the
        // rebase must stand down once an edit has been seen.
        markHydrated(form, 'lumine-reactive-form');
        await flush();

        expect(submit.disabled).toBe(false);

        teardown();
    });

    it('leaves an untouched form clean once lumine-reactive-form has computed a field', async () => {
        vi.useFakeTimers();
        const fetchMock = vi.fn().mockResolvedValue({
            ok: true,
            json: async () => ({ results: { total: '42.00' } }),
        });
        globalThis.fetch = fetchMock;

        const app = Application.start();
        app.register('lumine-dirty-form', DirtyFormController);

        const form = document.createElement('form');
        form.setAttribute('data-controller', 'lumine-reactive-form lumine-dirty-form');
        form.setAttribute('data-lumine-reactive-form-compute-url-value', '/compute');
        form.innerHTML = `
            <input type="text" name="article[qty]" value="5" />
            <input type="text" name="article[total]" value=""
                data-reactive-computed="true"
                data-reactive-watch='["qty"]' />
            <button type="submit" data-lumine-dirty-form-target="submit"></button>
        `;
        document.body.appendChild(form);
        await vi.advanceTimersByTimeAsync(0);

        const submit = form.querySelector('button');
        const qty = form.querySelector('[name="article[qty]"]');

        // State: the eager guard has connected and taken its baseline; the lazy
        // reactive-form controller has not been registered yet, so `total` is still empty.
        expect(submit.disabled).toBe(true);

        // Its chunk resolves. It computes `total` from the server, one debounce plus one
        // round trip later, and announces the end of hydration.
        app.register('lumine-reactive-form', ReactiveFormController);
        await vi.advanceTimersByTimeAsync(300);
        await vi.advanceTimersByTimeAsync(0);

        expect(fetchMock).toHaveBeenCalled();
        expect(form.querySelector('[name="article[total]"]').value).toBe('42.00');

        // Nobody has touched this form. Editing a field and reverting it forces a fresh
        // comparison, which must land back on "clean".
        //
        // On origin/main this fails: `total` was computed after the baseline was taken, so
        // the baseline holds an empty `total` the form no longer has, and Save is offered
        // on an untouched form — and stays offered after a manual revert.
        type(qty, '6');
        await vi.advanceTimersByTimeAsync(0);
        type(qty, '5');
        await vi.advanceTimersByTimeAsync(0);

        expect(submit.disabled).toBe(true);

        app.stop();
        document.body.innerHTML = '';
        vi.useRealTimers();
    });
});
