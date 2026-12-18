import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const script = await readFile(new URL('../component/media/js/search-filter-labels.js', import.meta.url), 'utf8');

export async function verifySearchFilterLabels(browser) {
 const page = await browser.newPage();
 try {
  await page.setContent(`<section data-jlms-remove-filter="Rimuovi elemento">
   <joomla-field-fancy-select>
    <select aria-label="Docente"><option value="">Seleziona docente</option><option selected value="2">Ada &amp; Lea</option></select>
    <button data-button aria-label="Remove item: Ada &amp; Lea" title="Remove item: Ada &amp; Lea">Remove item</button>
   </joomla-field-fancy-select></section>
   <joomla-field-fancy-select id="outside"><button data-button aria-label="Remove item">Remove item</button></joomla-field-fancy-select>`);
  const region = page.locator('[data-jlms-remove-filter]');
  const widget = region.locator('joomla-field-fancy-select');
  await region.evaluate(el => el.addEventListener('click', event => {
   if (event.target.matches('button[data-button]')) {
    el.querySelector('select').value = '';
   }
  }));
  await page.addScriptTag({content:script,type:'module'});
  const localized = widget.getByRole('button', {name:'Rimuovi elemento: Ada & Lea'});
  await localized.waitFor();
  assert.equal(await localized.getAttribute('title'),'Rimuovi elemento: Ada & Lea');
  assert.equal(await localized.textContent(),'Rimuovi elemento');
  await localized.focus();
  await page.keyboard.press('Enter');
  assert.equal(await widget.locator('select').inputValue(),'');
  await widget.evaluate(el => {
   el.querySelector('button').remove();
   el.insertAdjacentHTML('beforeend', '<button data-button aria-label="Remove item: Seleziona docente">Remove item</button>');
  });
  await widget.getByRole('button',{name:'Rimuovi elemento: Seleziona docente'}).waitFor();
  assert.equal(await page.locator('#outside button').getAttribute('aria-label'),'Remove item');
 } finally {await page.close();}
}
