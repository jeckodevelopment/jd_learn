import assert from 'node:assert/strict';

const options = [
    { value: '0', textContent: 'All', selected: false, hidden: false },
    { value: '12', textContent: 'Rigoletto Course · v2 · published · #12', selected: false, hidden: false },
    { value: '13', textContent: 'Macbeth Course · v1 · draft · #13', selected: false, hidden: false },
];
class Select {}
const select = new Select();
select.options = options;
const listeners = {};
const search = {
    value: '',
    dataset: { rosterOptionSearch: 'filter_version' },
    addEventListener: (name, callback) => { listeners[name] = callback; },
};
globalThis.HTMLSelectElement = Select;
globalThis.document = {
    querySelectorAll: () => [search],
    getElementById: id => id === 'filter_version' ? select : null,
};

await import('../component/media/js/roster-filters.js');
search.value = 'macbeth';
listeners.input();
assert.equal(options[0].hidden, false, 'all option remains available');
assert.equal(options[1].hidden, true, 'nonmatching option is hidden');
assert.equal(options[2].hidden, false, 'matching option remains available case-insensitively');
search.value = '';
listeners.input();
assert.ok(options.every(option => !option.hidden), 'clearing search restores every option');

console.log('Roster filter tests passed');

// #1637: the two Joomla column controls retain distinct IDs and toggle targets.
let repair;
let disconnected = false;
globalThis.MutationObserver = class {
    constructor(callback) { repair = callback; }
    observe() {}
    disconnect() { disconnected = true; }
};
const nativeControls = new Map(
    ['jlms-certificates-list', 'jlms-unissued-list'].map(id => {
        const list = { id: 'columnList' };
        const toggle = { attrs: {}, setAttribute(name, value) { this.attrs[name] = value; } };
        return [id, { list, toggle, table: { id, previousElementSibling: null } }];
    }),
);
globalThis.document = {
    getElementById: id => id === 'jlms-admin-certificates' ? {
        querySelector: key => nativeControls.get(key.slice(1))?.table,
    } : null,
};
await import('../component/media/js/certificate-column-groups.js');
assert.equal(typeof repair, 'function', 'adapter waits for native controls when needed');
for (const { list, toggle, table } of nativeControls.values()) {
    table.previousElementSibling = {
        querySelector: selector => selector.startsWith('ul') ? list : toggle,
    };
}
repair();
for (const [id, { list, toggle }] of nativeControls) {
    assert.equal(list.id, id + '-column-list');
    assert.equal(toggle.attrs['aria-controls'], list.id);
}
assert.equal(disconnected, true, 'adapter stops observing once both menus are labelled');
console.log('Native certificate column controls use distinct IDs');
