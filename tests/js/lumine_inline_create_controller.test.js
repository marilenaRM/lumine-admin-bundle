import { describe, it, expect, afterEach, vi } from 'vitest';
import { Application, Controller } from '@hotwired/stimulus';
import InlineCreateController from '../../assets/controllers/lumine_inline_create_controller.js';

globalThis.requestAnimationFrame = (cb) => setTimeout(cb, 0);

Object.defineProperty(window, 'matchMedia', {
    writable: true,
    value: vi.fn(() => ({ matches: true })),
});

class StubAutocompleteController extends Controller {
    selectFromInlineCreate = vi.fn();
}

function createField({ resourceSlug, label, withAutocomplete = true }) {
    const wrapper = document.createElement('div');
    wrapper.setAttribute('data-reactive-wrapper', '');

    if (withAutocomplete) {
        const autocomplete = document.createElement('div');
        autocomplete.setAttribute('data-controller', 'lumine-autocomplete');
        wrapper.appendChild(autocomplete);
    }

    const button = document.createElement('button');
    button.setAttribute('type', 'button');
    button.setAttribute('data-action', 'click->lumine-inline-create#open');
    button.setAttribute('data-lumine-inline-create-resource-slug-param', resourceSlug);
    button.setAttribute('data-lumine-inline-create-label-param', label);
    wrapper.appendChild(button);

    return { wrapper, button };
}

function createDialog() {
    const dialog = document.createElement('dialog');
    dialog.setAttribute('data-lumine-inline-create-target', 'dialog');
    dialog.showModal = vi.fn(() => { dialog.setAttribute('open', ''); dialog.open = true; });
    dialog.close = vi.fn(() => {
        dialog.removeAttribute('open');
        dialog.open = false;
        dialog.dispatchEvent(new Event('close'));
    });

    const frame = document.createElement('div');
    frame.setAttribute('data-lumine-inline-create-target', 'frame');

    const title = document.createElement('span');
    title.setAttribute('data-lumine-inline-create-target', 'title');

    dialog.appendChild(frame);
    dialog.appendChild(title);

    return { dialog, frame, title };
}

async function mount({ baseUrl = 'https://example.com/create/PLACEHOLDER' } = {}) {
    const app = Application.start();
    app.register('lumine-inline-create', InlineCreateController);
    app.register('lumine-autocomplete', StubAutocompleteController);

    const body = document.createElement('div');
    body.setAttribute('data-controller', 'lumine-inline-create');
    body.setAttribute('data-lumine-inline-create-base-url-value', baseUrl);

    const form = document.createElement('form');
    const field1 = createField({ resourceSlug: 'tag', label: 'New Tag' });
    const field2 = createField({ resourceSlug: 'category', label: 'New Category' });
    const fieldNoAutocomplete = createField({ resourceSlug: 'plain', label: 'Plain Field', withAutocomplete: false });
    form.appendChild(field1.wrapper);
    form.appendChild(field2.wrapper);
    form.appendChild(fieldNoAutocomplete.wrapper);

    const { dialog, frame, title } = createDialog();

    body.appendChild(form);
    body.appendChild(dialog);
    document.body.appendChild(body);

    await new Promise((resolve) => setTimeout(resolve, 0));

    const controller = app.getControllerForElementAndIdentifier(body, 'lumine-inline-create');
    const getAutocomplete = (wrapper) => app.getControllerForElementAndIdentifier(
        wrapper.querySelector('[data-controller~="lumine-autocomplete"]'),
        'lumine-autocomplete',
    );

    return {
        app,
        body,
        form,
        dialog,
        frame,
        title,
        controller,
        field1,
        field2,
        fieldNoAutocomplete,
        autocomplete1: getAutocomplete(field1.wrapper),
        autocomplete2: getAutocomplete(field2.wrapper),
        teardown: () => { app.stop(); document.body.innerHTML = ''; },
    };
}

async function mountOutOfScope() {
    const app = Application.start();
    app.register('lumine-inline-create', InlineCreateController);

    const form = document.createElement('form');
    const field1 = createField({ resourceSlug: 'tag', label: 'New Tag' });
    form.appendChild(field1.wrapper);

    const controllerRoot = document.createElement('div');
    controllerRoot.setAttribute('data-controller', 'lumine-inline-create');
    controllerRoot.setAttribute('data-lumine-inline-create-base-url-value', 'https://example.com/create/PLACEHOLDER');

    const { dialog } = createDialog();
    controllerRoot.appendChild(dialog);

    document.body.appendChild(form);
    document.body.appendChild(controllerRoot);

    await new Promise((resolve) => setTimeout(resolve, 0));

    return {
        app,
        dialog,
        field1,
        teardown: () => { app.stop(); document.body.innerHTML = ''; },
    };
}

describe('lumine_inline_create_controller', () => {
    afterEach(() => {
        vi.restoreAllMocks();
        document.body.innerHTML = '';
    });

    it('open() sets title text and calls showModal', async () => {
        const { dialog, title, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'New Tag' }, currentTarget: null });

        expect(title.textContent).toBe('New Tag');
        expect(dialog.showModal).toHaveBeenCalledOnce();

        teardown();
    });

    it('open() sets frame src with encoded slug replacing PLACEHOLDER', async () => {
        const { frame, controller, teardown } = await mount({
            baseUrl: 'https://example.com/create/PLACEHOLDER',
        });

        controller.open({ params: { resourceSlug: 'my tag', label: 'My Tag' }, currentTarget: null });

        expect(frame.src).toBe('https://example.com/create/my%20tag');

        teardown();
    });

    it('close() calls dialog.close() when dialog is open', async () => {
        const { dialog, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'Tag' }, currentTarget: null });
        expect(dialog.open).toBe(true);

        controller.close();
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(dialog.close).toHaveBeenCalled();

        teardown();
    });

    it('close() does nothing when dialog is already closed', async () => {
        const { dialog, controller, teardown } = await mount();

        dialog.open = false;
        controller.close();

        expect(dialog.close).not.toHaveBeenCalled();

        teardown();
    });

    it('backdropClick() closes when click target is the dialog itself', async () => {
        const { dialog, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'Tag' }, currentTarget: null });

        const event = { target: dialog };
        controller.backdropClick(event);
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(dialog.close).toHaveBeenCalled();

        teardown();
    });

    it('backdropClick() does not close when click target is a child element', async () => {
        const { dialog, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'Tag' }, currentTarget: null });
        dialog.close.mockClear();

        const child = document.createElement('button');
        const event = { target: child };
        controller.backdropClick(event);
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(dialog.close).not.toHaveBeenCalled();

        teardown();
    });

    it('onDialogClose() resets frame src to empty string', async () => {
        const { frame, controller, teardown } = await mount();

        frame.src = 'https://example.com/create/tag';
        controller.onDialogClose();

        expect(frame.src).toBe('');

        teardown();
    });

    it('onSubmitEnd() ignores non-201 responses', async () => {
        const { dialog, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'Tag' }, currentTarget: null });
        dialog.close.mockClear();

        const response = new Response('', { status: 200 });
        await controller.onSubmitEnd({ detail: { fetchResponse: { response } } });

        expect(dialog.close).not.toHaveBeenCalled();

        teardown();
    });

    it('onSubmitEnd() dispatches success event and closes on 201 with id', async () => {
        const { body, dialog, controller, teardown } = await mount();

        controller.open({ params: { resourceSlug: 'tag', label: 'Tag' }, currentTarget: null });

        const successEvents = [];
        body.addEventListener('lumine-inline-create:success', (e) => successEvents.push(e.detail));

        const responseData = { id: 7, label: 'Tag A' };
        const response = new Response(JSON.stringify(responseData), {
            status: 201,
            headers: { 'Content-Type': 'application/json' },
        });

        await controller.onSubmitEnd({ detail: { fetchResponse: { response } } });
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(successEvents).toHaveLength(1);
        expect(successEvents[0].id).toBe('7');
        expect(successEvents[0].label).toBe('Tag A');
        expect(dialog.close).toHaveBeenCalled();

        teardown();
    });

    it('BKL-285 regression: clicking a trigger outside the dialog subtree opens the dialog', async () => {
        const { dialog, field1, teardown } = await mount();

        field1.button.click();
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(dialog.showModal).toHaveBeenCalledOnce();

        teardown();
    });

    it('BKL-285 pre-fix shape: a trigger outside the controller element does not bind and stays inert', async () => {
        const { dialog, field1, teardown } = await mountOutOfScope();

        field1.button.click();
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(dialog.showModal).not.toHaveBeenCalled();

        teardown();
    });

    it('routes a successful creation to the autocomplete of the field that opened the dialog', async () => {
        const { controller, field2, autocomplete1, autocomplete2, teardown } = await mount();

        field2.button.click();
        await new Promise((resolve) => setTimeout(resolve, 0));

        const responseData = { id: 42, label: 'Category A' };
        const response = new Response(JSON.stringify(responseData), {
            status: 201,
            headers: { 'Content-Type': 'application/json' },
        });

        await controller.onSubmitEnd({ detail: { fetchResponse: { response } } });
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(autocomplete2.selectFromInlineCreate).toHaveBeenCalledWith({ id: '42', label: 'Category A' });
        expect(autocomplete1.selectFromInlineCreate).not.toHaveBeenCalled();

        teardown();
    });

    it('non-autocomplete opener: success still dispatches the event and closes without throwing', async () => {
        const { controller, body, dialog, fieldNoAutocomplete, teardown } = await mount();

        fieldNoAutocomplete.button.click();
        await new Promise((resolve) => setTimeout(resolve, 0));

        const successEvents = [];
        body.addEventListener('lumine-inline-create:success', (e) => successEvents.push(e.detail));

        const responseData = { id: 9, label: 'Plain' };
        const response = new Response(JSON.stringify(responseData), {
            status: 201,
            headers: { 'Content-Type': 'application/json' },
        });

        await expect(
            controller.onSubmitEnd({ detail: { fetchResponse: { response } } }),
        ).resolves.not.toThrow();
        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(successEvents).toHaveLength(1);
        expect(successEvents[0].id).toBe('9');
        expect(dialog.close).toHaveBeenCalled();

        teardown();
    });
});
