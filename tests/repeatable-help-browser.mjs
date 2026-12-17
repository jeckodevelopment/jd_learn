import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const script = await readFile(new URL('../component/media/js/repeatable-help.js', import.meta.url), 'utf8');
const scopes = [
 {id:'jlms-quiz-editor', group:'questions', keys:['revision_id','points'], labels:['Question revision','Points']},
 {id:'jlms-pathway-editor', group:'courses', keys:['course_id','ordering'], labels:['Course','Ordering']},
];

function tipId(group,key) {
 return `tip-jform_${group}__${group}X__${key}`;
}

function row({group,keys,labels}, index) {
 return `<tr class="subform-repeatable-group">${keys.map((key,i) => {
  const name=`jform[${group}][${group}${index}][${key}]`;
  const id=`jform_${group}__${group}${index}__${key}`;
  const describedBy=`${index === 0 ? id : name}-desc`;
  const type=i===0 ? `<select id="${id}" name="${name}" aria-describedby="${describedBy} ${group}-extra"><option>1</option></select>`
   : `<input type="number" id="${id}" name="${name}" aria-describedby="${describedBy} ${group}-extra">`;
  return `<td><label for="${id}">${labels[i]}</label>${type}</td>`;
 }).join('')}</tr>`;
}

export async function verifyRepeatableHelp(browser) {
 const page=await browser.newPage();
 try {
  await page.setContent(scopes.map(scope => `<section id="${scope.id}">
   <p id="${scope.group}-extra">Additional valid description</p>
   <joomla-field-subform class="subform-repeatable-table jlms-repeatable-help"><table><thead><tr>
   ${scope.labels.map((label,i)=>`<th scope="col">${label}
    <span tabindex="0" aria-labelledby="${tipId(scope.group,scope.keys[i])}"></span>
    <div role="tooltip" id="${tipId(scope.group,scope.keys[i])}">Localized help for ${label}</div></th>`).join('')}
   </tr></thead><tbody class="subform-repeatable-container">${row(scope,0)}</tbody>
   </table></joomla-field-subform></section>`).join('')
    + '<input id="outside" aria-describedby="outside-desc"><label for="outside">Unrelated form</label>');
  await page.addScriptTag({content:script,type:'module'});
  const describe=async scope=>page.locator(`#${scope.id} tbody :is(input, select)`).evaluateAll(fields=>fields.map(field=>{
   const tokens=field.getAttribute('aria-describedby').split(/\s+/);
   return {
    refs:tokens.map(id=>[id,document.querySelectorAll(`[id="${CSS.escape(id)}"]`).length,
     document.getElementById(id)?.textContent.trim()]),
    label:field.labels[0]?.textContent,
   };
  }));
  for (const scope of scopes) {
   const expected=scope.labels.map((label,i)=>({label,refs:[
    [`${tipId(scope.group,scope.keys[i])}`,1,`Localized help for ${label}`],
    [`${scope.group}-extra`,1,'Additional valid description'],
   ]}));
   assert.deepEqual(await describe(scope),expected);
   await page.locator(`#${scope.id} joomla-field-subform`).evaluate((subform,html)=>{
    const rows=subform.querySelector('tbody');
    rows.insertAdjacentHTML('beforeend',html);
    subform.dispatchEvent(new CustomEvent('subform-row-add',{bubbles:true,detail:{row:rows.lastElementChild}}));
   },row(scope,1));
   assert.deepEqual(await describe(scope),[...expected,...expected]);
   await page.locator(`#${scope.id} tbody tr`).last().evaluate(last=>last.remove());
   assert.deepEqual(await describe(scope),expected);
   assert.equal(await page.locator(`#${scope.id} th [tabindex="0"][aria-labelledby]`).count(),2);
  }
  assert.equal(await page.locator('#outside').getAttribute('aria-describedby'),'outside-desc');
 } finally {
  await page.close();
 }
}
