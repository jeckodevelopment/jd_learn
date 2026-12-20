/** Draft outline enhancement. Native links/forms remain usable without JavaScript. */
export function dropOrder(ids, source, target, after = false) {
    if (!ids.includes(source) || !ids.includes(target) || source === target || new Set(ids).size !== ids.length) return ids.slice();
    const next = ids.filter(id => id !== source);
    next.splice(next.indexOf(target) + Number(after), 0, source);
    return next;
}

export async function persistOrder(form, group, order, transport = fetch) {
    const fields = new URLSearchParams(new FormData(form));
    fields.set('task', 'curriculum.saveOrder');
    fields.set('format', 'json');
    fields.set('jform[kind]', group.dataset.sortKind);
    fields.set('jform[module_id]', group.dataset.moduleId);
    // One bounded JSON value avoids PHP max_input_vars truncating large sibling lists.
    fields.set('jform[order_json]', JSON.stringify(order));
    const response = await transport(form.action, {method: 'POST', body: fields, credentials: 'same-origin', headers: {Accept: 'application/json'}});
    const result = await response.json();
    if (!response.ok || result.success !== true || (!Number.isSafeInteger(result.data?.revision) || result.data.revision < 1)) throw new Error('ORDER_NOT_SAVED');
    return result.data.revision;
}

/** Hide and exclude irrelevant controls without clearing their editor values. */
export function initLessonFields(root) {
    const form = root.querySelector('#jlms-lesson-form');
    if (!form) return;
    const groups = Array.from(form.querySelectorAll('.control-group[data-showon]')).flatMap(group => {
        const conditions = JSON.parse(group.dataset.showon);
        return conditions.some(condition => condition.field === 'jform[kind]')
            ? [{group, conditions, controls: Array.from(group.querySelectorAll('input, select, textarea, button'))
                .filter(control => !control.disabled)}]
            : [];
    });
    const refresh = () => {
        for (const {group, conditions, controls} of groups) {
            // The component lesson XML only combines single-select conditions with AND.
            const visible = conditions.every(({field, sign, values}) => {
                const matches = values.includes(form.elements.namedItem(field)?.value);
                return sign === '!=' ? !matches : matches;
            });
            group.hidden = !visible;
            group.inert = !visible;
            for (const control of controls) control.disabled = !visible;
        }
    };
    form.addEventListener('change', refresh);
    form.addEventListener('click', event => {
        const toggle = event.target.closest?.('.js-tiny-toggler-button');
        const textarea = toggle?.closest('.js-editor-tinymce')?.querySelector(
            'textarea[name="jform[audio_transcript]"], textarea[name="jform[video_transcript]"]');
        if (!textarea) return;
        // Joomla toggles TinyMCE before this bubbling handler. The visible native
        // textarea must not retain the editor's stale accessibility attribute.
        requestAnimationFrame(() => {
            if (!textarea.closest('[hidden], [inert]') && textarea.getClientRects().length &&
                getComputedStyle(textarea).visibility === 'visible') textarea.removeAttribute('aria-hidden');
        });
    });
    refresh();
}

/** Protect the focused editor; never persist lesson content in browser storage. */
export function initUnsavedEditor(root, host = window, editors = () => globalThis.Joomla?.editors?.instances ?? {}) {
    const form = root.querySelector('.jlms-focused-editor form');
    if (!form) return;
    const controls = Array.from(form.elements).filter(field => field.name &&
        !['hidden', 'submit', 'button', 'reset'].includes(field.type));
    const value = field => {
        const editor = editors()[field.id];
        if (editor?.getType?.() === 'tinymce') {
            // TinyMCE normalises HTML during init. Its public dirty API avoids a false
            // warning on untouched HTML and also sees edits inside the iframe.
            return editor.getRawInstance().isDirty() ? {editorChanged: true} : field.value;
        }
        if (editor?.getValue) return editor.getValue();
        if (field.type === 'checkbox' || field.type === 'radio') return field.checked;
        if (field.multiple) return Array.from(field.selectedOptions, option => option.value);
        return field.value;
    };
    // Textareas may be enhanced asynchronously; their original value is the baseline.
    const initial = controls.map(field => JSON.stringify(field.type === 'checkbox' || field.type === 'radio'
        ? field.checked : field.multiple ? Array.from(field.selectedOptions, option => option.value) : field.value));
    let submission = null, departure = null;
    // The server can render recovered values after rejecting a save. Even when
    // the user has not edited this render, those values are not persisted.
    const dirty = () => root.dataset?.recoveredInput === '1' || controls.some((field, index) => {
        try { return JSON.stringify(value(field)) !== initial[index]; }
        catch { return true; } // An unavailable editor must not silently discard input.
    });
    form.addEventListener('submit', event => {
        submission = event;
        // Honour Joomla validators that cancel later in the same event dispatch.
        // Native form navigation is queued after submit dispatch, so a zero-delay
        // timer can expire before beforeunload. Consume this intent once there.
        // Any later interaction also clears an abandoned submission intent.
    });
    // Native beforeunload is best-effort. Confirm ordinary programme navigation
    // explicitly while the editor still exists, so cancelling retains its inputs.
    const confirmNavigation = event => {
        const link = event.target.closest?.('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey ||
            event.shiftKey || event.altKey || link.hasAttribute('download') ||
            (link.target && link.target.toLowerCase() !== '_self')) return;
        const next = new URL(link.href), current = new URL(host.location.href);
        if (next.origin !== current.origin || (next.pathname === current.pathname && next.search === current.search &&
            link.getAttribute('href').includes('#'))) return;
        if (!dirty()) return;
        if (!host.confirm(root.dataset.unsavedWarning)) {
            event.preventDefault();
            return;
        }
        departure = event;
    };
    if (root.dataset?.unsavedWarning) {
        root.addEventListener('click', confirmNavigation);
        // Joomla renders the native toolbar outside the curriculum container.
        host.addEventListener('click', event => {
            if (event.target.closest?.('#toolbar a[href]')) confirmNavigation(event);
        });
    }
    for (const type of ['pointerdown', 'keydown', 'input', 'change']) {
        host.addEventListener(type, () => { submission = null; departure = null; }, true);
    }
    host.addEventListener('beforeunload', event => {
        const saving = submission && !submission.defaultPrevented;
        const leaving = departure && !departure.defaultPrevented;
        submission = null; departure = null;
        if (saving || leaving || !dirty()) return;
        event.preventDefault();
        event.returnValue = ''; // Browser supplies its own translated confirmation.
    });
    host.addEventListener('pageshow', () => { submission = null; departure = null; });
    return {dirty};
}

export function initOutline(root, reload = () => location.reload(), transport = fetch) {
    const form = root.querySelector('#jlms-reorder-form');
    if (!form || root.dataset.editorMode) return;
    // Reordering reloads record revisions; keep it out of a form with unsaved input.
    root.classList.add('jlms-sort-enabled');
    const status = root.querySelector('#jlms-order-status');
    let source = null, busy = false;
    const items = group => Array.from(group.children).filter(item => item.hasAttribute('data-item-id'));
    const fail = () => {
        status.textContent = status.dataset.error;
        const link = document.createElement('a');
        link.href = location.href;
        link.textContent = status.dataset.reload;
        link.className = 'ms-2';
        status.append(link);
    };
    // One normal POST form for keyboard commands; GET fallbacks expose a confirmation.
    root.addEventListener('click', event => {
        const link = event.target.closest('a[data-order-kind]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button > 0) return;
        event.preventDefault();
        if (busy) return;
        form.elements.namedItem('task').value = `${link.dataset.orderKind}.reorder`;
        form.elements.namedItem('jform[id]').value = link.dataset.orderId;
        form.elements.namedItem('jform[direction]').value = link.dataset.direction;
        busy = true;
        form.submit();
    });
    root.addEventListener('dragstart', event => {
        const handle = event.target.closest('[data-drag-handle]');
        if (busy || !handle) { event.preventDefault(); return; }
        const item = handle.closest('[data-item-id]');
        source = {item, group: item.parentElement};
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', item.dataset.itemId);
        item.classList.add('jlms-dragging');
    });
    root.addEventListener('dragover', event => {
        const target = event.target.closest('[data-item-id]');
        if (source && !busy && target && target !== source.item && target.parentElement === source.group) {
            event.preventDefault(); event.dataTransfer.dropEffect = 'move';
        }
    });
    root.addEventListener('dragend', () => {
        source?.item.classList.remove('jlms-dragging'); source = null;
    });
    root.addEventListener('drop', async event => {
        const target = event.target.closest('[data-item-id]');
        if (!source || busy || !target || target === source.item || target.parentElement !== source.group) return;
        event.preventDefault();
        const {item, group} = source;
        const before = items(group), ids = before.map(row => row.dataset.itemId);
        const bounds = target.getBoundingClientRect();
        const order = dropOrder(ids, item.dataset.itemId, target.dataset.itemId, event.clientY > bounds.top + bounds.height / 2);
        if (order.every((id, index) => id === ids[index])) return;
        const byId = new Map(before.map(row => [row.dataset.itemId, row]));
        order.forEach(id => group.append(byId.get(id)));
        busy = true; root.setAttribute('aria-busy', 'true'); status.textContent = status.dataset.saving;
        try {
            await persistOrder(form, group, order, transport);
            // Reload all record revisions and server-rendered links, not just the version CAS.
            reload();
        } catch {
            before.forEach(row => group.append(row)); fail(); busy = false;
        } finally {
            root.removeAttribute('aria-busy'); item.classList.remove('jlms-dragging'); source = null;
        }
    });
}
/** Keep a fresh proposal aligned with the selected module until the author edits it. */
export function initPrerequisiteProposal(root, proposals = globalThis.Joomla?.getOptions?.('com_jlms.prerequisiteProposals')) {
    if (!proposals || !Object.keys(proposals).length) return;
    const form = root.querySelector('.jlms-focused-editor form, #jlms-quiz-form');
    const module = form?.elements.namedItem('jform[module_id]');
    const prerequisites = form?.elements.namedItem('jform[required_lesson_ids][]');
    if (!module || !prerequisites?.multiple) return;
    let changedByAuthor = false;
    let proposing = false;
    const selection = () => JSON.stringify(Array.from(prerequisites.selectedOptions, option => option.value));
    let lastProposal = selection();
    const noteAuthorChange = () => {
        if (!proposing) changedByAuthor = true;
    };
    prerequisites.addEventListener('input', noteAuthorChange);
    prerequisites.addEventListener('change', noteAuthorChange);
    module.addEventListener('change', () => {
        // A restored form or enhanced select may change its values without emitting change.
        if (changedByAuthor || selection() !== lastProposal) {
            changedByAuthor = true;
            return;
        }
        const proposal = String(proposals[module.value] ?? 0);
        for (const option of prerequisites.options) {
            option.selected = option.value === proposal;
        }
        lastProposal = selection();
        proposing = true;
        try {
            prerequisites.dispatchEvent(new Event('change', {bubbles: true}));
        } finally {
            proposing = false;
        }
    });
}

/** Choose a sensible default only for a new quiz whose Required field is untouched. */
export function initNewQuizRequired(form) {
    if (!form || form.elements.namedItem('jform[lesson_id]')?.value !== '0') return;
    const assessment = form.elements.namedItem('jform[assessment]');
    const required = form.elements.namedItem('jform[required]');
    if (!assessment || !required) return;
    const initial = required.value;
    let changed = false;
    for (const option of required) option.addEventListener('change', () => { changed = true; });
    assessment.addEventListener('change', () => {
        if (!changed) required.value = assessment.value === 'practice' ? '0' : initial;
    });
}

if (typeof document !== 'undefined') {
    const root = document.getElementById('jlms-admin-curriculum');
    if (root) { initLessonFields(root); initUnsavedEditor(root); initOutline(root); initPrerequisiteProposal(root); }
    const quiz = document.getElementById('jlms-quiz-editor');
    if (quiz) { initPrerequisiteProposal(quiz); initNewQuizRequired(quiz.querySelector('#jlms-quiz-form')); }
}
