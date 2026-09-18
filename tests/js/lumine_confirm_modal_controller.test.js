import { afterEach, describe, expect, it, vi } from 'vitest';
import { Application } from '@hotwired/stimulus';
import ConfirmModalController from '../../assets/controllers/lumine_confirm_modal_controller.js';

Object.defineProperty(window, 'matchMedia', {
    writable: true,
    value: () => ({ matches: true }),
});

function renderConfirmModalFixture() {
    document.body.innerHTML = `
        <div data-controller="lumine-confirm-modal">
            <button id="open-bulk"
                    data-action="click->lumine-confirm-modal#open"
                    data-lumine-confirm-modal-form-id-param="bulk-form"
                    data-lumine-confirm-modal-title-param="Confirm publish"
                    data-lumine-confirm-modal-message-param="Publish selected records?"
                    data-lumine-confirm-modal-confirm-label-param="Publish">Open</button>
            <button id="open-delete"
                    data-action="click->lumine-confirm-modal#open"
                    data-lumine-confirm-modal-form-id-param="bulk-form">Open</button>
            <dialog data-lumine-confirm-modal-target="dialog" data-action="close->lumine-confirm-modal#onDialogClose">
                <h3 data-lumine-confirm-modal-target="title">Confirm deletion</h3>
                <p data-lumine-confirm-modal-target="message">Delete record?</p>
                <button data-action="click->lumine-confirm-modal#cancel">Cancel</button>
                <button data-lumine-confirm-modal-target="confirmLabel" data-action="click->lumine-confirm-modal#confirm">Delete</button>
            </dialog>
            <form id="bulk-form"></form>
        </div>`;
}

describe('lumine_confirm_modal_controller', () => {
    afterEach(() => {
        document.body.innerHTML = '';
        vi.restoreAllMocks();
    });

    it('confirms with requestSubmit so bulk submit handlers can append selected IDs', async () => {
        const app = Application.start();
        app.register('lumine-confirm-modal', ConfirmModalController);
        renderConfirmModalFixture();

        const dialog = document.querySelector('dialog');
        dialog.showModal = vi.fn();
        dialog.close = vi.fn(() => dialog.dispatchEvent(new Event('close')));
        const form = document.querySelector('form');
        form.requestSubmit = vi.fn();
        const confirmButton = dialog.querySelector('[data-lumine-confirm-modal-target="confirmLabel"]');

        await new Promise((resolve) => setTimeout(resolve, 0));
        document.getElementById('open-bulk').click();

        expect(dialog.querySelector('h3').textContent).toBe('Confirm publish');
        expect(dialog.querySelector('p').textContent).toBe('Publish selected records?');

        confirmButton.click();
        expect(form.requestSubmit).toHaveBeenCalledOnce();

        app.stop();
    });

    it('writes the passed confirmLabel on the confirm button, leaves Cancel untouched, and restores the default label on a later open', async () => {
        const app = Application.start();
        app.register('lumine-confirm-modal', ConfirmModalController);
        renderConfirmModalFixture();

        const dialog = document.querySelector('dialog');
        dialog.showModal = vi.fn();
        const cancelButton = dialog.querySelector('[data-action="click->lumine-confirm-modal#cancel"]');
        const confirmButton = dialog.querySelector('[data-lumine-confirm-modal-target="confirmLabel"]');

        await new Promise((resolve) => setTimeout(resolve, 0));
        document.getElementById('open-bulk').click();

        expect(confirmButton.textContent).toBe('Publish');
        expect(cancelButton.textContent).toBe('Cancel');

        // A later open with no confirmLabel param (a single-record delete) restores the
        // default label captured at connect() time, and never touches the Cancel button.
        document.getElementById('open-delete').click();
        expect(confirmButton.textContent).toBe('Delete');
        expect(cancelButton.textContent).toBe('Cancel');

        app.stop();
    });
});
