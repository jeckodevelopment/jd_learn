/**
 * Keep Joomla's native controls and existing localized inline help.
 * Only a visible TinyMCE source textarea should be advertised to assistive technology.
 */
const describe = (control, id) => {
    const help = document.getElementById(id);
    if (!control || !help || !control.closest('.control-group')?.contains(help)) {
        return;
    }
    const references = (control.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    if (!references.includes(id)) {
        control.setAttribute('aria-describedby', [...references, id].join(' '));
    }
};

const materials = document.getElementById('jlms-material-upload');
if (materials) {
    describe(materials.querySelector('input[type="file"][name="jform[upload]"]'), 'jform_upload-desc');
    describe(materials.querySelector('fieldset#jform_preview'), 'jform_preview-desc');
}

const editorFields = [
    document.querySelector('#adminForm textarea.joomla-editor-tinymce#jform_presentation_description'),
    document.querySelector('#jlms-lesson-form textarea.joomla-editor-tinymce#jform_body'),
].filter(field => field?.closest('.js-editor-tinymce'));
for (const field of editorFields) {
    let exposed = false;
    const synchronize = () => {
        const sourceVisible = !field.hidden && field.getClientRects().length > 0
            && getComputedStyle(field).visibility === 'visible'
            && !field.parentElement?.closest('[aria-hidden="true"]');
        if (sourceVisible && field.getAttribute('aria-hidden') === 'true') {
            // Joomla's native Toggle Editor can retain the rich mode's ARIA state.
            field.removeAttribute('aria-hidden');
            exposed = true;
        } else if (!sourceVisible && exposed) {
            // Restore only the attribute removed by this workaround.
            field.setAttribute('aria-hidden', 'true');
            exposed = false;
        }
    };
    new MutationObserver(synchronize).observe(field, {
        attributes: true,
        attributeFilter: ['class', 'style', 'hidden', 'aria-hidden'],
    });
    synchronize();
}
