import {readFile} from 'node:fs/promises';
import assert from 'node:assert/strict';

export async function verifyAuthoringAccessibility(browser) {
    const page = await browser.newPage();
    try {
        await page.setContent(`<form id="jlms-material-upload">
            <div class="control-group"><label for="jform_upload">File</label>
                <input id="jform_upload" type="file" name="jform[upload]" aria-describedby="existing">
                <small id="existing">Existing help</small><small id="jform_upload-desc">Allowed formats</small></div>
            <div class="control-group"><fieldset id="jform_preview"><legend>Preview</legend>
                <label><input type="radio" name="jform[preview]" value="0">No</label>
                <label><input type="radio" name="jform[preview]" value="1">Yes</label></fieldset>
                <small id="jform_preview-desc">Public visibility</small></div></form>
            <form id="adminForm"><div class="js-editor-tinymce">
                <label for="jform_presentation_description">Description</label>
                <textarea id="jform_presentation_description" class="joomla-editor-tinymce" tabindex="0"
                    style="display:none" aria-hidden="true">Stored body</textarea>
            </div></form>
            <form id="jlms-lesson-form"><div class="js-editor-tinymce" aria-hidden="true">
                <textarea id="jform_body" class="joomla-editor-tinymce" aria-hidden="true">Lesson text</textarea>
            </div></form>
            <textarea id="outside" tabindex="0" aria-hidden="true">Other editor</textarea>`);
        const script = await readFile(new URL('../component/media/js/authoring-accessibility.js', import.meta.url), 'utf8');
        await page.addScriptTag({content: script});
        assert.equal(await page.getByLabel('File').getAttribute('aria-describedby'), 'existing jform_upload-desc');
        assert.equal(await page.getByRole('group', {name: 'Preview'}).getAttribute('aria-describedby'), 'jform_preview-desc');
        assert.match(await page.locator('#jlms-material-upload').ariaSnapshot(), /group "Preview"/);
        const courseEditor = page.locator('#jform_presentation_description');
        assert.equal(await courseEditor.getAttribute('aria-hidden'), 'true');
        await courseEditor.evaluate(field => { field.style.display = ''; });
        await page.waitForFunction(() => !document.getElementById('jform_presentation_description').hasAttribute('aria-hidden'));
        const source = page.getByRole('textbox', {name: 'Description'});
        assert.equal(await source.inputValue(), 'Stored body');
        await source.fill('Updated body');
        await courseEditor.evaluate(field => { field.style.display = 'none'; });
        await page.waitForFunction(() => document.getElementById('jform_presentation_description').getAttribute('aria-hidden') === 'true');
        await courseEditor.evaluate(field => { field.style.display = ''; });
        assert.equal(await source.inputValue(), 'Updated body');
        assert.equal(await page.locator('#jform_body').getAttribute('aria-hidden'), 'true');
        assert.equal(await page.locator('#outside').getAttribute('aria-hidden'), 'true');
    } finally {
        await page.close();
    }
}
