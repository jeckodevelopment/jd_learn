import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { readFile } from 'node:fs/promises';
import { pathToFileURL } from 'node:url';
import path from 'node:path';

if (process.env.JLMS_TEST_DISPOSABLE !== '1' || !process.env.JLMS_PLAYWRIGHT_MODULE) {
  throw new Error('Disposable Joomla and Playwright required');
}
const { chromium } = await import(pathToFileURL(process.env.JLMS_PLAYWRIGHT_MODULE).href);
const root = path.resolve(process.argv[2]);
const fixture = JSON.parse(await readFile(path.join(root, '..', 'courses-ui-fixture.json'), 'utf8'));
const base = 'http://127.0.0.1:8094';
const server = spawn('php', ['-S', '127.0.0.1:8094', '-t', root], { stdio: 'ignore' });
let browser;
try {
  for (let i = 0; i < 50; i++) {
    try { await fetch(base + '/administrator/index.php'); break; }
    catch (error) {
      if (i === 49) throw error;
      await new Promise(resolve => setTimeout(resolve, 200));
    }
  }
  browser = await chromium.launch({ executablePath: '/usr/bin/chromium', args: ['--no-sandbox'], headless: true });
  for (const width of [1365, 390]) {
    const context = await browser.newContext({ viewport: { width, height: 900 } });
    const page = await context.newPage();
    await page.goto(base + '/administrator/index.php');
    await page.locator('input[name="username"]').fill('cioperator');
    await page.locator('input[name="passwd"]').fill('Ci-only-Long-Password-2026');
    await page.locator('#btn-login-submit').click();
    await page.goto(base + '/administrator/index.php?option=com_jlms&view=courses');
    const search = page.locator('input[name="filter[search]"]');
    await search.waitFor();
    await search.fill('List UI');
    await search.press('Enter');
    const rows = page.locator('tr[data-course-id]');
    await page.waitForFunction(() => document.querySelectorAll('tr[data-course-id]').length === 3);
    const ids = await rows.evaluateAll(items => items.map(item => Number(item.dataset.courseId)));
    assert.deepEqual([...ids].sort((a,b) => a-b), Object.values(fixture.courses).sort((a,b) => a-b));
    assert.equal(await search.inputValue(), 'List UI');
    const clear = page.getByRole('button', { name: /^(Clear|Clear filters)$/i }).first();
    await clear.click();
    await page.waitForFunction(() => {
      const field = document.querySelector('input[name="filter[search]"]');
      return field && field.value === '';
    });
    await search.fill('List UI Bravo');
    await search.press('Enter');
    await page.waitForFunction(() => document.querySelectorAll('tr[data-course-id]').length === 1);
    assert.equal(Number(await rows.first().getAttribute('data-course-id')), fixture.courses.Bravo);
    const row = rows.first();
    const checkbox = row.locator('input[type="checkbox"]').first();
    await checkbox.focus();
    await page.keyboard.press('Space');
    assert.equal(await checkbox.isChecked(), true);
    await page.keyboard.press('Space');
    assert.equal(await checkbox.isChecked(), false);
    await row.locator('a.jlms-admin-course-title').click();
    await page.locator('input[name="jform[title]"]').waitFor();
    assert.equal(await page.locator('input[name="jform[title]"]').inputValue(), 'List UI Bravo');
    const dimensions = await page.locator('form#adminForm').evaluate(form => ({
      width: document.documentElement.clientWidth,
      formWidth: form.getBoundingClientRect().width
    }));
    assert.ok(dimensions.formWidth <= dimensions.width + 1,
      `Course editor exceeds viewport at ${width}: ${JSON.stringify(dimensions)}`);
    await context.close();
  }
  console.log(JSON.stringify({ core20_native_browser: 'passed', viewports: [1365,390] }));
} finally {
  if (browser) await browser.close();
  server.kill();
}
