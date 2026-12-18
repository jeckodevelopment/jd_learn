/** Preview and confirmation are distinct steps; the server remains authoritative. */
export function guardManualEnrollment(root, host = window) {
    const selection = root.querySelector('#jlms-manual-selection');
    const form = root.querySelector('#jlms-manual-form');
    const status = root.querySelector('#jlms-manual-preview-stale');
    const button = form?.querySelector('button[type="submit"]');
    if (!selection || !form || !status || !button) return;

    const selected = key => selection.elements.namedItem('filter[' + key + ']');
    const preview = key => form.elements.namedItem('jform[' + key + ']');
    const identity = ['user_id', 'language', 'preassignment'];
    const baseline = identity.map(key => preview(key)?.value);
    const values = () => identity.map(key => key === 'preassignment'
        ? (selected(key)?.checked ? '1' : '0') : selected(key)?.value);
    let stale = false;
    const refresh = () => {
        const current = values();
        if (stale || identity.some((key, index) => baseline[index] === undefined ||
            current[index] !== baseline[index] || preview(key)?.value !== baseline[index])) {
            stale = true;
            button.disabled = true;
            const checkbox = preview('confirmation');
            if (checkbox) {
                checkbox.checked = false;
                checkbox.disabled = true;
            }
            if (!status.textContent) status.textContent = status.dataset.message;
        }
        return stale;
    };
    for (const type of ['input', 'change']) {
        selection.addEventListener(type, refresh);
        form.addEventListener(type, refresh);
    }
    form.addEventListener('submit', event => {
        if (refresh()) event.preventDefault();
    });
    // Browser restores can change current form values without dispatching input/change.
    host.addEventListener('pageshow', refresh);
    refresh();
}

if (typeof document !== 'undefined') {
    const root = document.getElementById('jlms-manual-enrollment');
    if (root) guardManualEnrollment(root);
}
