/** Real browser navigation on a controlled fixture, not Joomla visual acceptance. */
import {createServer} from 'node:http';
import {readFile} from 'node:fs/promises';
import assert from 'node:assert/strict';
import {verifyFrontendVisual} from './frontend-visual-browser.mjs';
import {verifyRepeatableHelp} from './repeatable-help-browser.mjs';
import {verifyAuthoringAccessibility} from './authoring-accessibility-browser.mjs';
import {verifySearchFilterLabels} from './search-filter-labels-browser.mjs';
import {verifyPrivacyBrowser} from './sec-p4-browser.mjs';
import {verifyQuizSaveBrowser} from './quiz-save-browser.mjs';
const {chromium} = await import(process.env.JLMS_PLAYWRIGHT_MODULE || 'playwright');
const script = await readFile(new URL('../component/media/js/curriculum.js', import.meta.url), 'utf8');
const outlineScript = await readFile(new URL('../component/media/js/classroom-outline.js', import.meta.url), 'utf8');
const siteCss = await readFile(new URL('../component/media/css/site.css', import.meta.url), 'utf8');
const classroomHtml = narrow => `<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/site.css"></head><body>
<div style="width:${narrow ? '600px' : '100%'};max-width:100%"><section id="jlms-classroom">
<div id="jlms-classroom-layout" class="jlms-classroom-layout">
<button id="jlms-classroom-outline-toggle" class="jlms-classroom-outline-toggle" type="button" aria-controls="jlms-classroom-outline" aria-expanded="true" data-show-label="Show" data-hide-label="Hide" hidden>Show</button>
<nav id="jlms-classroom-outline"><details open class="jlms-classroom-module"><summary class="jlms-classroom-module__summary">Module</summary><ol><li class="jlms-classroom-lesson"><a href="#lesson" aria-current="page">Current lesson</a></li><li class="jlms-classroom-lesson"><a href="#next">Next lesson</a></li></ol></details></nav>
<article id="jlms-lesson-content" class="jlms-lesson-content"><div id="jlms-lesson-body"><p>Lesson body</p><div style="height:1800px"></div></div></article>
</div></section></div><script type="module" src="/classroom-outline.js"></script></body></html>`;
const html = `<!doctype html><html><body><section id="jlms-admin-curriculum" data-editor-mode="lesson">
<div class="jlms-focused-editor"><form action="/saved" method="get"><input id="title" name="title" value="Original" required>
<textarea id="body" name="body">Original text</textarea><button>Save</button></form></div>
<a href="/other">Leave</a><script type="module" src="/curriculum.js"></script></section></body></html>`;
const proposalHtml = quiz => `<!doctype html><html><body>
<section id="${quiz ? 'jlms-quiz-editor' : 'jlms-admin-curriculum'}" data-editor-mode="lesson">
<div class="jlms-focused-editor"><form id="${quiz ? 'jlms-quiz-form' : 'jlms-lesson-form'}">
<select id="module" name="jform[module_id]"><option value="10" selected>First</option>
<option value="20">Later</option><option value="30">Empty predecessor</option></select>
<select id="prerequisites" name="jform[required_lesson_ids][]" multiple>
<option value="101" selected>Required one</option><option value="102">Optional</option>
<option value="103">Required later</option></select></form></div>
<script>window.Joomla={getOptions:key=>key==='com_jlms.prerequisiteProposals'?{10:101,20:103,30:0}:null};</script>
<script type="module" src="/curriculum.js"></script></section></body></html>`;
const kindCondition = values => JSON.stringify([{field:'jform[kind]',sign:'=',values,op:''}]);
const lessonFieldsHtml = `<!doctype html><section id="jlms-admin-curriculum" data-editor-mode="lesson">
<div class="jlms-focused-editor"><form id="jlms-lesson-form">
<select name="jform[kind]"><option value="text">Text</option><option value="video" selected>Video</option><option value="audio">Audio</option></select>
<div class="control-group" data-showon='${kindCondition(['video'])}'><label for="video-url">Video URL</label><input id="video-url" name="jform[source_reference]" value="https://video.invalid/123" required></div>
<div class="control-group" data-showon='${kindCondition(['audio'])}'><div class="js-editor-tinymce"><label for="audio-transcript">Audio transcript</label><textarea id="audio-transcript" name="jform[audio_transcript]" aria-hidden="true" style="display:none"></textarea><button type="button" class="js-tiny-toggler-button">Toggle Editor</button></div><script>document.querySelector('.js-editor-tinymce').addEventListener('click', event => { if (!event.target.closest('.js-tiny-toggler-button')) return; const field=document.querySelector('#audio-transcript'); field.style.display=field.style.display==='none'?'block':'none'; });</script></div>
<div class="control-group"><input id="available-from" name="jform[publish_up]"></div>
</form></div><script type="module" src="/curriculum.js"></script></section>`;
const server = createServer((req,res) => {
 if (req.url === '/site.css') {res.setHeader('Content-Type','text/css');res.end(siteCss);return;}
 if (req.url === '/classroom-outline.js') {res.setHeader('Content-Type','text/javascript');res.end(outlineScript);return;}
 if (req.url === '/classroom' || req.url === '/classroom-narrow') {res.setHeader('Content-Type','text/html');res.end(classroomHtml(req.url.endsWith('narrow')));return;}
 res.setHeader('Content-Type', req.url === '/curriculum.js' ? 'text/javascript' : 'text/html');
 res.end(req.url === '/curriculum.js' ? script : req.url === '/' ? html
  : req.url === '/proposal-lesson' ? proposalHtml(false)
  : req.url === '/proposal-quiz' ? proposalHtml(true)
  : req.url === '/lesson-fields' ? lessonFieldsHtml : '<p>Arrived</p>');
});
await new Promise(resolve=>server.listen(0,'127.0.0.1',resolve));
const base=`http://127.0.0.1:${server.address().port}`;
let browser;
let checks=0;
try {
 browser=await chromium.launch(process.env.JLMS_BROWSER_CHANNEL === 'chrome' ? {channel:'chrome'} : {});
 const editor = await browser.newPage();
 await editor.goto(base+'/lesson-fields');
 const enabled = async selector => (await editor.locator(selector).isVisible()) && (await editor.locator(selector).isEnabled());
 const posted = async name => editor.locator('form').evaluate((form, field) => new FormData(form).has(field), name);
 const kind = editor.locator('[name="jform[kind]"]');
 const video = editor.locator('#video-url');
 await video.waitFor({state:'visible'});
 assert.ok(await enabled('#video-url'));
 await kind.selectOption('text');
 assert.equal(await video.isVisible(), false);
 assert.equal(await video.isEnabled(), false);
 assert.equal(await posted('jform[source_reference]'), false);
 assert.ok(await enabled('#available-from'));
 await kind.selectOption('audio');
 await editor.getByRole('button',{name:'Toggle Editor'}).press('Enter');
 await editor.getByRole('textbox',{name:'Audio transcript'}).waitFor({state:'visible'});
 assert.ok(await enabled('#audio-transcript'));
 assert.equal(await editor.locator('#audio-transcript').getAttribute('aria-hidden'), null);
 await editor.getByRole('button',{name:'Toggle Editor'}).press('Enter');
 assert.equal(await editor.getByRole('textbox',{name:'Audio transcript'}).count(),0);
 assert.equal(await video.isEnabled(), false);
 await kind.selectOption('video');
 assert.ok(await enabled('#video-url'));
 assert.equal(await video.inputValue(), 'https://video.invalid/123');
 assert.equal(await posted('jform[source_reference]'), true);
 assert.equal(await posted('jform[audio_transcript]'), false);
 await editor.close();
 checks++;
 for (const viewport of [{width:1280,height:800},{width:390,height:844}]) {
  const page=await browser.newPage({viewport});
  await page.goto(base); await page.locator('#title').click();
  let dialogs=0;
  page.on('dialog',async dialog=>{dialogs++;assert.equal(dialog.type(),'beforeunload');await dialog.dismiss();});
  await page.locator('a').click(); await page.waitForURL(base+'/other'); assert.equal(dialogs,0);checks++;
  await page.goto(base);await page.locator('#title').fill('Changed');
  await page.locator('a').click({noWaitAfter:true});
  await page.waitForTimeout(100);assert.equal(dialogs,1);assert.equal(await page.locator('#title').inputValue(),'Changed');checks++;
  // Joomla-style late cancellation must not bypass protection.
  await page.evaluate(()=>document.querySelector('form').addEventListener('submit',event=>event.preventDefault()));
  await page.locator('button').click();await page.locator('a').click({noWaitAfter:true});
  await page.waitForTimeout(100);assert.equal(dialogs,2);checks++;
  page.removeAllListeners('dialog');page.on('dialog',dialog=>dialog.accept());await page.goto(base);
  page.removeAllListeners('dialog');dialogs=0;page.on('dialog',async dialog=>{dialogs++;await dialog.dismiss();});
  await page.locator('#title').fill('Saved');await page.locator('button').click();
  await page.waitForURL('**/saved?**');assert.equal(dialogs,0);checks++;
  await page.goto(base);await page.locator('#title').fill('');await page.locator('button').click();
  await page.locator('a').click({noWaitAfter:true});await page.waitForTimeout(100);assert.equal(dialogs,1);checks++;
  // Model iframe edits without textarea input; native warning still must fire.
  page.removeAllListeners('dialog');page.on('dialog',dialog=>dialog.accept());await page.goto(base);
  page.removeAllListeners('dialog');dialogs=0;page.on('dialog',async dialog=>{dialogs++;await dialog.dismiss();});
  await page.locator('#title').click();
  await page.evaluate(()=>{window.Joomla={editors:{instances:{body:{getType:()=> 'tinymce',getRawInstance:()=>({isDirty:()=>true})}}}};});
  await page.locator('a').click({noWaitAfter:true});await page.waitForTimeout(100);assert.equal(dialogs,1);checks++;
  await page.close({runBeforeUnload:false});
  // Production structure with explicit confirmation for ordinary programme links.
  const guarded=await browser.newPage({viewport});
  await guarded.route(base+'/',route=>route.fulfill({contentType:'text/html',body:html.replace(
   'data-editor-mode="lesson"','data-editor-mode="lesson" data-unsaved-warning="Discard changes?"').replace(
   '<body><section','<body><div id="toolbar"><joomla-toolbar-button><a id="toolbar-back-to-course" href="/other?back=course"><span>Back to course</span></a></joomla-toolbar-button><joomla-toolbar-button><a id="toolbar-teaching-rules" href="/other?edit_rules=1#jlms-teaching-rules"><span>Teaching rules</span></a></joomla-toolbar-button><joomla-toolbar-button><a id="toolbar-add-module" href="/other?new_module=1#jlms-module-form">Add module</a></joomla-toolbar-button></div><section').replace(
   '<a href="/other">Leave</a>','<a id="lesson" href="/other">Other lesson</a><a id="order" href="/other?order=down">Move down</a>')}));
  await guarded.goto(base);await guarded.locator('#title').fill('Retain this');
  for (const link of ['#lesson','#order','#toolbar-back-to-course','#toolbar-teaching-rules','#toolbar-add-module']) {
   const pending=guarded.waitForEvent('dialog');
   const click=guarded.locator(link).press('Enter');
   const dialog=await pending;assert.equal(dialog.type(),'confirm');assert.equal(dialog.message(),'Discard changes?');
   await dialog.dismiss();await click;assert.equal(await guarded.locator('#title').inputValue(),'Retain this');
  }
  const messages=[];guarded.on('dialog',async dialog=>{messages.push(dialog.type());await dialog.accept();});
  await guarded.locator('#toolbar-teaching-rules span').click();
  await guarded.waitForURL(base+'/other?edit_rules=1#jlms-teaching-rules');
  assert.deepEqual(messages,['confirm']);
  await guarded.goto(base);
  await guarded.locator('#toolbar-teaching-rules span').click();
  await guarded.waitForURL(base+'/other?edit_rules=1#jlms-teaching-rules');
  assert.deepEqual(messages,['confirm']);await guarded.close();checks+=2;
  const recovered=await browser.newPage({viewport});
  await recovered.route(base+'/',route=>route.fulfill({contentType:'text/html',body:html.replace(
   'data-editor-mode="lesson"','data-editor-mode="lesson" data-recovered-input="1" data-unsaved-warning="Discard changes?"').replace(
   '<body><section','<body><div id="toolbar"><a id="rules" href="/other?edit_rules=1">Teaching rules</a></div><section').replace(
   'Original text','Recovered body')}));
  await recovered.goto(base);
  const recoveryDialog=recovered.waitForEvent('dialog');
  const recoveryClick=recovered.locator('#rules').press('Enter');
  const recoveryConfirm=await recoveryDialog;assert.equal(recoveryConfirm.type(),'confirm');
  await recoveryConfirm.dismiss();await recoveryClick;
  assert.equal(await recovered.locator('#body').inputValue(),'Recovered body');
  await recovered.close({runBeforeUnload:false});checks++;
  for (const editor of ['lesson','quiz']) {
   const proposalPage=await browser.newPage({viewport});
   proposalPage.on('dialog',dialog=>dialog.accept());
   const url=base+'/proposal-'+editor;
   const module=proposalPage.locator('#module');
   const field=proposalPage.locator('#prerequisites');
   const selected=()=>field.evaluate(select=>Array.from(select.selectedOptions,option=>option.value));
   await proposalPage.goto(url);
   assert.deepEqual(await selected(),['101']);checks++;
   await module.selectOption('20');assert.deepEqual(await selected(),['103']);checks++;
   await module.selectOption('30');assert.deepEqual(await selected(),[]);checks++;
   await module.selectOption('10');assert.deepEqual(await selected(),['101']);checks++;
   await field.selectOption(['102','103']);
   await module.selectOption('20');assert.deepEqual(await selected(),['102','103']);checks++;
   await field.selectOption([]);
   await module.selectOption('10');assert.deepEqual(await selected(),[]);checks++;
   // Enhanced widgets and browser restore can update values without a change event.
   await proposalPage.goto(url);
   await field.evaluate(select=>{for(const option of select.options)option.selected=option.value==='102';});
   await module.selectOption('20');assert.deepEqual(await selected(),['102']);checks++;
   // An input event is an explicit author decision even without a change event.
   await proposalPage.goto(url);
   await field.dispatchEvent('input');
   await module.selectOption('20');assert.deepEqual(await selected(),['101']);checks++;
   await proposalPage.close({runBeforeUnload:false});
  }
 }
 // STU-02: actual distributed CSS and JS, desktop, mobile and narrow template container.
 for (const [width,height,narrow,compact] of [[1280,800,false,false],[390,844,false,true],[1280,800,true,true],[320,568,false,true]]) {
  const page=await browser.newPage({viewport:{width,height}});
  await page.goto(base+(narrow?'/classroom-narrow':'/classroom'));
  const toggle=page.locator('#jlms-classroom-outline-toggle'), outline=page.locator('#jlms-classroom-outline');
  await page.waitForFunction(expected=>document.querySelector('#jlms-classroom-outline-toggle').hidden===false && document.querySelector('#jlms-classroom-outline').hidden===expected,compact);
  assert.equal(await outline.isVisible(),!compact);checks++;
  assert.equal(await toggle.isVisible(),true);checks++;
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),true);checks++;
  if(compact){
   await toggle.focus();await toggle.press('Enter');assert.equal(await outline.isVisible(),true);checks++;
   assert.equal(await toggle.getAttribute('aria-expanded'),'true');checks++;
   await toggle.press('Enter');assert.equal(await outline.isVisible(),false);checks++;
  }else{
   assert.equal(await outline.evaluate(node=>getComputedStyle(node).position),'sticky');checks++;
   const content=page.locator('#jlms-lesson-content');
   const expanded=await content.boundingBox();
   assert.ok((await outline.boundingBox()).x > expanded.x);checks++;
   await toggle.click();assert.equal(await outline.isVisible(),false);checks++;
   assert.ok((await content.boundingBox()).width > expanded.width);checks++;
   await toggle.click();assert.equal(await outline.isVisible(),true);checks++;
   await page.evaluate(()=>scrollTo(0,500));
   const rect=await outline.boundingBox();assert.ok(rect.y>=0&&rect.y<height);checks++;
   assert.equal(await outline.locator('a').last().isVisible(),true);checks++;
   // ACC-01: responsive collapse must never strand focus inside the hidden navigation.
   await outline.locator('a').first().focus();
   await page.setViewportSize({width:320,height:568});
   await page.waitForFunction(()=>document.querySelector('#jlms-classroom-outline').hidden);
   assert.equal(await toggle.evaluate(node=>document.activeElement===node),true);checks++;
  }
  await page.close();
 }
 const noJs=await browser.newPage({viewport:{width:390,height:844},javaScriptEnabled:false});
 await noJs.goto(base+'/classroom');
 assert.equal(await noJs.locator('#jlms-classroom-outline').isVisible(),true);checks++;
 assert.equal(await noJs.locator('#jlms-classroom-outline-toggle').isVisible(),false);checks++;
 await noJs.close();
 // ACC-01: exercise the actual native TextTrack and VTTCue API in Chromium.
 const captionsPage=await browser.newPage();
 try {
  await captionsPage.setContent('<video controls></video>');
  const playerSource=await readFile(new URL('../plugins/jlmsvideo/html5/media/js/player.js',import.meta.url),'utf8');
  const playerUrl='data:text/javascript;base64,'+Buffer.from(playerSource).toString('base64');
  const result=await captionsPage.evaluate(async url=>{
   const {addLocalCaptions}=await import(url);
   const video=document.querySelector('video');
   const installed=addLocalCaptions(video,JSON.stringify({language:'it',cues:[
    {start_ms:1000,end_ms:3000,text:'Voce & suono <testo>'}
   ]}));
   const track=video.textTracks[0];
   const initiallyDisabled=track.mode==='disabled';
   track.mode='showing';
   const cue=track.cues[0];
   return {installed,initiallyDisabled,mode:track.mode,language:track.language,kind:track.kind,
    start:cue.startTime,end:cue.endTime,text:cue.getCueAsHTML().textContent,requests:performance.getEntriesByType('resource').filter(entry=>entry.name.endsWith('.vtt')).length};
  },playerUrl);
  assert.deepEqual(result,{installed:true,initiallyDisabled:true,mode:'showing',language:'it',kind:'captions',
   start:1,end:3,text:'Voce & suono <testo>',requests:0});checks++;
 } finally {await captionsPage.close();}
 await verifyFrontendVisual(browser);
 await verifyPrivacyBrowser(browser);
 await verifyRepeatableHelp(browser);
 await verifyAuthoringAccessibility(browser);
 await verifyQuizSaveBrowser(browser);
 await verifySearchFilterLabels(browser);
 console.log(JSON.stringify({curriculum_browser_checks:checks,status:'passed',scope:'controlled desktop/mobile viewport fixture; not Joomla visual acceptance'}));
} finally {await browser?.close();await new Promise(resolve=>server.close(resolve));}
