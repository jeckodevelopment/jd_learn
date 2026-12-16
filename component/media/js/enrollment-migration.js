const editor = document.querySelector('#jlms-migration-map');
const fields = editor?.querySelector('[data-jlms-migration-map-fields]');
const confirm = document.querySelector('#jlms-migration-confirm');
const submit = confirm?.querySelector('button[type="submit"]');
const notice = document.querySelector('#jlms-migration-preview-stale');

if (fields && notice) {
    const choices = [...fields.querySelectorAll('select')];
    const previewValues = choices.map((choice) =>
        [...choice.options].find((option) => option.defaultSelected)?.value ?? '0');
    const isStale = () => choices.some((choice, index) => choice.value !== previewValues[index]);
    const refresh = () => {
        const stale = isStale();
        notice.hidden = !stale;
        if (submit) {
            submit.disabled = stale;
        }
        return stale;
    };

    editor.addEventListener('change', refresh);
    window.addEventListener('pageshow', refresh);
    confirm?.addEventListener('submit', (event) => {
        if (refresh()) {
            event.preventDefault();
        }
    });
    fields.disabled = false;
    refresh();
}
