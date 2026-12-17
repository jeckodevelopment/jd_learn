import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';

const source = readFileSync(new URL('../component/media/js/enrollment-migration.js', import.meta.url), 'utf8');

function eventNode(properties = {}) {
    const listeners = {};
    return {
        ...properties,
        addEventListener(type, fn) { listeners[type] = fn; },
        fire(type, event) { listeners[type]?.(event); },
    };
}

function fixture({ preview = '0', current = preview, eligible = true } = {}) {
    const select = {
        value: current,
        options: [{ value: '0' }, { value: '8', defaultSelected: preview === '8' }],
    };
    const fields = { disabled: true, querySelectorAll: () => [select] };
    const editor = eventNode({ querySelector: () => fields });
    const button = { disabled: false };
    const notice = { hidden: true };
    const confirm = eventNode({ querySelector: () => button });
    const window = eventNode();
    const document = { querySelector: (id) => ({
        '#jlms-migration-map': editor,
        '#jlms-migration-confirm': eligible ? confirm : null,
        '#jlms-migration-preview-stale': notice,
    })[id] };
    runInNewContext(source, { document, window });
    return { select, fields, editor, button, notice, confirm, window };
}

// The displayed zero-transfer preview is a valid explicit choice.
const zero = fixture();
assert.equal(zero.fields.disabled, false);
assert.equal(zero.button.disabled, false);
assert.equal(zero.notice.hidden, true);
zero.confirm.fire('submit', { preventDefault: () => assert.fail('Reviewed zero-transfer preview blocked') });

// A selection change locks confirmation until the preview is refreshed or the original choice restored.
zero.select.value = '8';
zero.editor.fire('change');
assert.equal(zero.button.disabled, true);
assert.equal(zero.notice.hidden, false);
let prevented = false;
zero.confirm.fire('submit', { preventDefault: () => { prevented = true; } });
assert.equal(prevented, true);
zero.select.value = '0';
zero.editor.fire('change');
assert.equal(zero.button.disabled, false);
assert.equal(zero.notice.hidden, true);

// A refreshed preview with the chosen mapping is confirmable.
const refreshed = fixture({ preview: '8' });
assert.equal(refreshed.button.disabled, false);
assert.equal(refreshed.notice.hidden, true);
refreshed.confirm.fire('submit', { preventDefault: () => assert.fail('Refreshed preview blocked') });

// Browser navigation can restore an unsaved selection without a change event.
refreshed.select.value = '0';
refreshed.window.fire('pageshow');
assert.equal(refreshed.button.disabled, true);
assert.equal(refreshed.notice.hidden, false);

// If server-side policy already blocks migration, there is no confirmation form.
const blocked = fixture({ eligible: false });
blocked.select.value = '8';
blocked.editor.fire('change');
assert.equal(blocked.notice.hidden, false);

console.log('Enrollment migration preview: 5 scenarios passed');
