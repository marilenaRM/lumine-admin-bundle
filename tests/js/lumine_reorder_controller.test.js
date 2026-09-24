import { afterEach, describe, expect, it, vi } from 'vitest';
import { Application } from '@hotwired/stimulus';
import ReorderController from '../../assets/controllers/lumine_reorder_controller.js';

// JSDOM does not implement DragEvent or DataTransfer
if (typeof globalThis.DataTransfer === 'undefined') {
    globalThis.DataTransfer = class DataTransfer {
        effectAllowed = 'none';
        dropEffect = 'none';
    };
}
if (typeof globalThis.DragEvent === 'undefined') {
    globalThis.DragEvent = class DragEvent extends Event {
        constructor(type, init = {}) {
            super(type, init);
            this.dataTransfer = init.dataTransfer ?? new globalThis.DataTransfer();
        }
    };
}

describe('lumine_reorder_controller', () => {
    afterEach(() => {
        document.body.innerHTML = '';
        vi.restoreAllMocks();
        vi.useRealTimers();
    });

    it('drop reorders DOM and calls fetch with correct ids', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true }));
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: false }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="false">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');

        rows[0].dispatchEvent(new DragEvent('dragstart', { bubbles: true, dataTransfer: new DataTransfer() }));
        rows[2].dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer: new DataTransfer() }));

        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(fetch).toHaveBeenCalledOnce();

        const [url, options] = fetch.mock.calls[0];
        expect(url).toBe('/admin/tag/reorder');
        expect(options.method).toBe('POST');
        expect(options.headers['X-CSRF-Token']).toBe('test-csrf-token');

        const body = JSON.parse(options.body);
        expect(body).toHaveProperty('ids');
        expect(Array.isArray(body.ids)).toBe(true);

        app.stop();
    });

    it('disabled value leaves rows non-draggable', async () => {
        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="true">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');
        rows.forEach((row) => {
            expect(row.getAttribute('draggable')).not.toBe('true');
        });

        app.stop();
    });

    // BKL-343: the dragstart listener is now bound even on a disabled row
    // (native link drops must keep working), so its own disabledValue guard
    // is what stops a reorder drag from starting.
    it('disabled value blocks dragstart from starting a reorder drag', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true }));
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: false }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="true">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');

        rows[0].dispatchEvent(new DragEvent('dragstart', { bubbles: true, dataTransfer: new DataTransfer() }));

        expect(rows[0].classList.contains('opacity-50')).toBe(false);

        rows[2].dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer: new DataTransfer() }));

        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(fetch).not.toHaveBeenCalled();
        expect(Array.from(rows).map((row) => row.dataset.id)).toEqual(['1', '2', '3']);

        app.stop();
    });

    it('prefers-reduced-motion skips visual classes but still reorders and calls fetch', async () => {
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: true }));
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="false">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');

        rows[0].dispatchEvent(new DragEvent('dragstart', { bubbles: true, dataTransfer: new DataTransfer() }));

        expect(rows[0].classList.contains('opacity-50')).toBe(false);

        rows[2].dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer: new DataTransfer() }));

        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(fetch).toHaveBeenCalledOnce();

        app.stop();
    });

    it('flipping disabled to true after connect unsets draggable on already-bound rows', async () => {
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: false }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="false">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const root = document.querySelector('[data-controller="lumine-reorder"]');
        root.setAttribute('data-lumine-reorder-disabled-value', 'true');

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');
        rows.forEach((row) => {
            expect(row.getAttribute('draggable')).toBe('false');
        });

        app.stop();
    });

    // BKL-343: a Live re-render can flip `disabled` to true between a
    // dragstart (recorded while still enabled) and the drop on another row;
    // the drop handler must re-check the value itself instead of trusting
    // the drag source it captured earlier.
    it('drop guard blocks a drag started before disabled flipped true', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true }));
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: false }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="false">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const root = document.querySelector('[data-controller="lumine-reorder"]');
        let rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');

        rows[0].dispatchEvent(new DragEvent('dragstart', { bubbles: true, dataTransfer: new DataTransfer() }));

        root.setAttribute('data-lumine-reorder-disabled-value', 'true');
        await new Promise((resolve) => setTimeout(resolve, 0));

        rows[2].dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer: new DataTransfer() }));

        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(fetch).not.toHaveBeenCalled();
        rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');
        expect(Array.from(rows).map((row) => row.dataset.id)).toEqual(['1', '2', '3']);

        app.stop();
    });

    it('flipping disabled to false after connect re-enables dragging', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true }));
        vi.stubGlobal('matchMedia', vi.fn().mockReturnValue({ matches: false }));

        const app = Application.start();
        app.register('lumine-reorder', ReorderController);

        document.body.innerHTML = `
            <div
                data-controller="lumine-reorder"
                data-lumine-reorder-reorder-url-value="/admin/tag/reorder"
                data-lumine-reorder-csrf-token-value="test-csrf-token"
                data-lumine-reorder-disabled-value="true">
                <table><tbody>
                    <tr data-lumine-reorder-target="row" data-id="1">Row 1</tr>
                    <tr data-lumine-reorder-target="row" data-id="2">Row 2</tr>
                    <tr data-lumine-reorder-target="row" data-id="3">Row 3</tr>
                </tbody></table>
            </div>`;

        await new Promise((resolve) => setTimeout(resolve, 0));

        const root = document.querySelector('[data-controller="lumine-reorder"]');
        root.setAttribute('data-lumine-reorder-disabled-value', 'false');

        await new Promise((resolve) => setTimeout(resolve, 0));

        const rows = document.querySelectorAll('[data-lumine-reorder-target="row"]');
        rows.forEach((row) => {
            expect(row.getAttribute('draggable')).toBe('true');
        });

        rows[0].dispatchEvent(new DragEvent('dragstart', { bubbles: true, dataTransfer: new DataTransfer() }));
        rows[2].dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer: new DataTransfer() }));

        await new Promise((resolve) => setTimeout(resolve, 0));

        expect(fetch).toHaveBeenCalledOnce();

        const [, options] = fetch.mock.calls[0];
        const body = JSON.parse(options.body);
        expect(body.ids).toEqual(['2', '3', '1']);

        app.stop();
    });
});
