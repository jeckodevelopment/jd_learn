function bindPreview(pendingReason = '') {
    const editor = document.querySelector('#jlms-migration-map');
    const fields = editor?.querySelector('[data-jlms-migration-map-fields]');
    const confirm = document.querySelector('#jlms-migration-confirm');
    const submit = confirm?.querySelector('button[type="submit"]');
    const notice = document.querySelector('#jlms-migration-preview-stale');
    const requestError = document.querySelector('#jlms-migration-preview-error');
    const reason = confirm?.querySelector('[name="jform[reason]"]');
    if (!fields || !notice) return;
    if (reason && pendingReason !== '') reason.value = pendingReason;

    const choices = [...fields.querySelectorAll('select')];
    const previewValues = choices.map((choice) =>
        [...choice.options].find((option) => option.defaultSelected)?.value ?? '0');
    let refreshing = false;
    const isStale = () => choices.some((choice, index) => choice.value !== previewValues[index]);
    const refresh = () => {
        const stale = isStale();
        notice.hidden = !stale;
        if (submit) submit.disabled = stale || refreshing;
        return stale || refreshing;
    };

    editor.addEventListener('change', refresh);
    window.addEventListener('pageshow', refresh);
    confirm?.addEventListener('submit', (event) => {
        if (refresh()) event.preventDefault();
    });
    fields.disabled = false;
    refresh();

    if (!requestError) return;
    editor.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (refreshing) return;
        // Only the mapping form participates in the GET; the reason never leaves
        // this page until the ordinary confirmation POST.
        const params = new URLSearchParams(new FormData(editor));
        const url = new URL(editor.action);
        url.search = params.toString();
        if (url.origin !== window.location.origin) return;
        refreshing = true;
        requestError.hidden = true;
        fields.disabled = true;
        refresh();
        try {
            const response = await fetch(url, { credentials: 'same-origin', redirect: 'error' });
            if (!response.ok) throw new Error('Migration preview unavailable');
            const preview = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextEditor = preview.querySelector('#jlms-migration-map');
            const impact = document.querySelector('#jlms-migration-impact');
            const nextImpact = preview.querySelector('#jlms-migration-impact');
            if (!nextEditor || !impact || !nextImpact || !nextImpact.querySelector('#jlms-migration-preview-stale') ||
                !['id', 'enrollment_id'].every(name => nextEditor.elements.namedItem(name)?.value === params.get(name))) {
                throw new Error('Unexpected migration preview');
            }
            const retained = reason?.value ?? pendingReason;
            window.history.replaceState(window.history.state, '', url);
            window.removeEventListener('pageshow', refresh);
            editor.replaceWith(nextEditor);
            impact.replaceWith(nextImpact);
            bindPreview(retained);
            document.querySelector('#jlms-migration-impact h2')?.focus();
        } catch {
            // Keep the original text, choices and server-issued confirmation.
            // Stale inputs still cannot submit against that confirmation.
            requestError.hidden = false;
            refreshing = false;
            fields.disabled = false;
            refresh();
        }
    });
}

bindPreview();
