/** Controlled Chromium fixture for the actual ordinary classroom link and acknowledgement UI. */
import assert from 'node:assert/strict';
import {createServer} from 'node:http';
import {readFile} from 'node:fs/promises';

export async function verifyQuizSaveBrowser(browser) {
    const script = await readFile(new URL('../component/media/js/quiz.js', import.meta.url), 'utf8');
    let savedAt = null, answer = false, revision = 1, serverNow = 1000;
    const attempt = () => ({id: 1, state: 'open', started_at: 1000, deadline: null, revision});
    const server = createServer(async (request, response) => {
        if (request.url === '/quiz.js') {
            response.setHeader('Content-Type', 'text/javascript');
            return response.end(script);
        }
        if (request.url === '/save' || request.url.startsWith('/state?')) {
            response.setHeader('Content-Type', 'application/json');
            if (request.url === '/save') {
                let body = '';
                for await (const chunk of request) body += chunk;
                const answers = JSON.parse(new URLSearchParams(body).get('answers_json'));
                answer = answers['10'].includes('yes');
                savedAt = ++serverNow;
                revision++;
            }
            return response.end(JSON.stringify({data: {attempt: attempt(),
                answers_saved_at: request.url === '/save' ? savedAt : null, server_now: ++serverNow}}));
        }
        response.setHeader('Content-Type', 'text/html; charset=utf-8');
        if (request.url === '/lesson') return response.end('<h1>Lesson</h1>');
        const options = {enrollment: 2, lesson: 3, token: 'csrf', attempt: attempt(),
            server_now: ++serverNow, answers_saved_at: savedAt, urls: {save: '/save', state: '/state'},
            labels: {saved: 'Answers saved.', unchanged: 'No unsaved changes.', dirty: 'Not confirmed.',
                saving: 'Saving…', exit_unsaved: 'Return with unconfirmed answers?'}};
        return response.end(`<!doctype html><div id="jlms-quiz">
<form id="jlms-quiz-form"><fieldset data-question-id="10">
<label><input type="radio" name="answer" value="yes" ${answer ? 'checked' : ''}>Yes</label>
<label><input type="radio" name="answer" value="no">No</label></fieldset>
<button id="jlms-quiz-save" type="button">Save answers</button></form>
<p id="jlms-quiz-status" role="status"></p><div id="jlms-quiz-timer"></div>
<a id="jlms-quiz-back" href="/lesson">Back to the lesson</a></div>
<script>window.Joomla={getOptions:()=>(${JSON.stringify(options)})};</script>
<script type="module" src="/quiz.js"></script>`);
    });
    await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
    const base = `http://127.0.0.1:${server.address().port}`;
    const page = await browser.newPage();
    try {
        await page.goto(base + '/quiz');
        const status = page.getByRole('status'), back = page.getByRole('link', {name: 'Back to the lesson'});
        await page.getByText('No unsaved changes.').waitFor();
        await page.getByRole('radio', {name: 'Yes'}).check();
        const cancel = page.waitForEvent('dialog').then(dialog => {
            assert.equal(dialog.type(), 'confirm');
            assert.match(dialog.message(), /unconfirmed answers/);
            return dialog.dismiss();
        });
        await Promise.all([cancel, back.press('Enter')]);
        assert.equal(page.url(), base + '/quiz');
        assert.equal(await page.getByRole('radio', {name: 'Yes'}).isChecked(), true);
        await page.getByRole('button', {name: 'Save answers'}).press('Enter');
        await page.getByText(/^Answers saved\./).waitFor();
        const acknowledged = await status.textContent();
        serverNow += 100;
        await page.reload();
        await page.getByText(acknowledged, {exact: true}).waitFor();
        await Promise.all([
            page.waitForResponse(response => new URL(response.url()).pathname === '/state'),
            page.getByRole('button', {name: 'Save answers'}).click()
        ]);
        await page.getByText(acknowledged, {exact: true}).waitFor();
        let dialogs = 0;
        const unexpected = async dialog => { dialogs++; await dialog.dismiss(); };
        page.on('dialog', unexpected);
        await back.click();
        await page.waitForURL(base + '/lesson');
        page.off('dialog', unexpected);
        assert.equal(dialogs, 0);
        await page.goto(base + '/quiz');
        await page.getByText(acknowledged, {exact: true}).waitFor();
        await page.getByRole('radio', {name: 'No'}).check();
        const accepted = page.waitForEvent('dialog').then(dialog => {
            assert.equal(dialog.type(), 'confirm');
            return dialog.accept();
        });
        await Promise.all([accepted, back.click()]);
        await page.waitForURL(base + '/lesson');
        assert.equal(answer, true, 'confirmed departure does not save the unsent answer');
    } finally {
        await page.close();
        await new Promise(resolve => server.close(resolve));
    }
}
