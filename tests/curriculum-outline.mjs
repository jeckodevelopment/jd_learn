import {readFile} from 'node:fs/promises';
import assert from 'node:assert/strict';
const source = await readFile(new URL('../component/media/js/curriculum.js', import.meta.url), 'utf8');
const {dropOrder, persistOrder, initOutline, initUnsavedEditor, initNewQuizRequired} = await import(`data:text/javascript;base64,${Buffer.from(source).toString('base64')}`);
let checks = 0;
const equal = (a,b) => {assert.deepEqual(a,b);checks++;};
equal(dropOrder(['1','2','3'], '3', '1'), ['3','1','2']);
equal(dropOrder(['1','2','3'], '1', '3', true), ['2','3','1']);
equal(dropOrder(['1','2','3'], '9', '1'), ['1','2','3']);
equal(dropOrder(['1','2','3'], '1', '1'), ['1','2','3']);
const ids=['1','2','3'];dropOrder(ids,'1','3');equal(ids,['1','2','3']);
// Native quiz defaults apply only to new quizzes with untouched Required choices.
function quizFixture(id) {
    const assessment = new EventTarget(); assessment.value = 'graded';
    const required = [new EventTarget(), new EventTarget()]; required.value = '1';
    const fields = {'jform[lesson_id]': {value:id}, 'jform[assessment]': assessment, 'jform[required]': required};
    initNewQuizRequired({elements:{namedItem: name => fields[name]}});
    return {required, choose(value) {assessment.value = value; assessment.dispatchEvent(new Event('change'));}};
}
const newQuiz = quizFixture('0');
newQuiz.choose('practice'); equal(newQuiz.required.value,'0');
newQuiz.choose('graded'); equal(newQuiz.required.value,'1');
newQuiz.required[1].dispatchEvent(new Event('change'));
newQuiz.choose('practice'); equal(newQuiz.required.value,'1');
const existingQuiz = quizFixture('42');
existingQuiz.choose('practice'); equal(existingQuiz.required.value,'1');
// Exercise serialized token/CAS and transport success, conflict, malformed and network failures.
globalThis.FormData = class {constructor() {this.values=[['task','module.reorder'],['jform[course_id]','8'],['jform[version_id]','9'],['jform[expected_version_revision]','4'],['nativeToken','1']];} [Symbol.iterator]() {return this.values[Symbol.iterator]();}};
const form={action:'/administrator/index.php'};
const group={dataset:{sortKind:'lesson',moduleId:'10'}};
const transport=async (url, options) => {
 equal(url,form.action);equal(options.credentials,'same-origin');
 equal(options.body.get('nativeToken'),'1');equal(options.body.get('jform[expected_version_revision]'),'4');
 equal(JSON.parse(options.body.get('jform[order_json]')),['2','1']);equal(options.body.get('jform[module_id]'),'10');equal(options.body.get('task'),'curriculum.saveOrder');
 return {ok:true,json:async()=>({success:true,data:{revision:5}})};
};
equal(await persistOrder(form,group,['2','1'],transport),5);
for (const response of [{ok:false,json:async()=>({success:false})},{ok:true,json:async()=>({success:false})},{ok:true,json:async()=>({success:true,data:{revision:'bad'}})},{ok:true,json:async()=>{throw Error('invalid JSON');}}]) {await assert.rejects(persistOrder(form,group,['2','1'],async()=>response));checks++;}
await assert.rejects(persistOrder(form,group,['2','1'],async()=>{throw Error('offline');}));checks++;
// Real drop listener with a minimal DOM: conflict restores order, while success reloads all revisions.
for (const success of [false,true]) {
 const listeners={},status={dataset:{saving:'Saving',error:'Failed',reload:'Reload'},textContent:'',append(){}};
 const list={dataset:{sortKind:'module',moduleId:'0'},children:[],append(item){this.children=this.children.filter(x=>x!==item);this.children.push(item);}};
 const row=id=>({dataset:{itemId:id},parentElement:list,hasAttribute:name=>name==='data-item-id',classList:{add(){},remove(){}},getBoundingClientRect:()=>({top:0,height:100}),closest(){return this;}});
 const a=row('1'),b=row('2');list.children=[a,b];
 const root={dataset:{editorMode:''},classList:{add(){}},querySelector:s=>s==='#jlms-reorder-form'?form:status,addEventListener:(type,callback)=>{listeners[type]=callback;},setAttribute(){},removeAttribute(){}};
 globalThis.document={createElement:()=>({})};globalThis.location={href:'https://example.invalid/programme'};
 let reloaded=0;
 initOutline(root,()=>{reloaded++;},async()=>({ok:success,json:async()=>({success,data:{revision:5}})}));
 const handle={closest:()=>a};
 listeners.dragstart({target:{closest:()=>handle},dataTransfer:{setData(){}},preventDefault(){}});
 await listeners.drop({target:{closest:()=>b},clientY:99,preventDefault(){}});
 equal(list.children.map(x=>x.dataset.itemId),success?['2','1']:['1','2']);equal(reloaded,success?1:0);
 if (!success) equal(status.textContent,'Failed');
 // Cross-module target must not send a request or move the source.
 const outsider=row('3');outsider.parentElement={};
 listeners.dragstart({target:{closest:()=>handle},dataTransfer:{setData(){}},preventDefault(){}});
 const before=list.children.slice();await listeners.drop({target:{closest:()=>outsider},clientY:99,preventDefault(){throw Error('foreign drop intercepted');}});equal(list.children,before);
}
let boundWhileEditing=false;
initOutline({dataset:{editorMode:'lesson'},querySelector:()=>form,addEventListener(){boundWhileEditing=true;}});
equal(boundWhileEditing,false);
console.log(JSON.stringify({curriculum_outline_checks:checks,status:'passed'}));

// Leaving the focused editor must protect input, but not cancel a valid save.
{
 const listeners = {}, events = {};
 const title = {name:'jform[title]', id:'title', type:'text', value:'Original'};
 const body = {name:'jform[body]', id:'body', type:'textarea', value:'<p>Original</p>'};
 const required = {name:'jform[required]', id:'required', type:'checkbox', checked:true};
 const hidden = {name:'token', id:'token', type:'hidden', value:'one'};
 const form = {elements:[title,body,required,hidden],addEventListener:(name,fn)=>{events[name]=fn;}};
 let confirmCount=0, allow=false;
 const host = {addEventListener:(name,fn)=>{listeners[name]=fn;},location:{href:'https://test.invalid/editor'},
  confirm(message){equal(message,'Discard edits?');confirmCount++;return allow;}};
 let registry = {};
 const guard = initUnsavedEditor({querySelector:()=>form,dataset:{unsavedWarning:'Discard edits?'},
  addEventListener:(name,fn)=>{events[name]=fn;}},host,()=>registry);
 const unload = () => {let warned=false; const event={preventDefault(){warned=true;}};listeners.beforeunload(event);return warned;};
 equal(guard.dirty(),false); equal(unload(),false);
 title.value='Changed'; equal(unload(),true);
 title.value='Original'; equal(unload(),false);
 required.checked=false; equal(unload(),true); required.checked=true;
 hidden.value='renewed'; equal(unload(),false);
 // Rich text can change without a bubbling input event or textarea synchronisation.
 let editorDirty=false;
 registry={body:{getType:()=> 'tinymce',getRawInstance:()=>({isDirty:()=>editorDirty})}};
 equal(unload(),false); editorDirty=true; equal(unload(),true);
 const saved={defaultPrevented:false};events.submit(saved);equal(unload(),false);
 equal(unload(),true); // A save intent permits only its own first navigation.
 events.submit(saved);
 // Late Joomla validation cancellation must leave the warning enabled.
 saved.defaultPrevented=true;equal(unload(),true);
 events.submit({defaultPrevented:false});listeners.pointerdown();equal(unload(),true);
 events.submit({defaultPrevented:false});listeners.keydown();equal(unload(),true);
 editorDirty=false; body.value='<p>Saved to textarea by editor, validation rejected</p>';equal(unload(),true);
 body.value='<p>Original</p>';equal(unload(),false);
 // Non-iframe editors expose current text through the Joomla decorator API.
 registry={body:{getType:()=> 'codemirror',getValue:()=>'<p>Edited</p>'}};equal(unload(),true);
 registry={body:{getValue(){throw Error('editor unavailable');}}};equal(unload(),true);
 listeners.pageshow();equal(unload(),true);
 let registered=false;
 equal(initUnsavedEditor({querySelector:()=>null},{addEventListener(){registered=true;}}),undefined);
 equal(registered,false);
 const click = function (href, target='', other={}) {
  const link={href:'https://test.invalid'+href,target,hasAttribute:()=>false,getAttribute:()=>href};
  const event={button:0,target:{closest:()=>link},defaultPrevented:false,
   preventDefault(){this.defaultPrevented=true;},...other};
  events.click(event);return event.defaultPrevented;
 };
 registry={}; title.value='Dirty';
 equal(click('/lesson/2'),true);equal(title.value,'Dirty');equal(confirmCount,1);equal(unload(),true);
 equal(click('/lesson/2','_blank'),false);equal(click('/lesson/2','',{ctrlKey:true}),false);
 equal(click('/editor#heading'),false);equal(confirmCount,1);
 allow=true;equal(click('/editor?order=down'),false);equal(confirmCount,2);
 equal(unload(),false);equal(unload(),true);
 equal(click('/lesson/2'),false);listeners.pointerdown();equal(unload(),true);
 // The native toolbar sits outside root. Mouse and keyboard clicks use the same guard.
 const toolbar = (inToolbar, href) => {
  const link={href:'https://test.invalid'+href,target:'',hasAttribute:()=>false,getAttribute:()=>href};
  const event={button:0,target:{closest:x=>x==='a[href]'||(x==='#toolbar a[href]'&&inToolbar)?link:null},
   defaultPrevented:false,preventDefault(){this.defaultPrevented=true;}};
  listeners.click(event);return event.defaultPrevented;
 };
 const exit='/administrator/index.php?option=com_jlms&task=course.edit&id=5';
 const rules='/administrator/index.php?option=com_jlms&view=curriculum&id=5&edit_rules=1#jlms-teaching-rules';
 allow=false; equal(toolbar(false,exit),false);
 equal(toolbar(true,exit),true); equal(title.value,'Dirty');
 equal(toolbar(true,rules),true); equal(title.value,'Dirty');
 allow=true; equal(toolbar(true,rules),false); equal(unload(),false);
 title.value='Original';allow=false;equal(toolbar(true,rules),false);
 const recovered = initUnsavedEditor({
  querySelector:()=>form,dataset:{unsavedWarning:'Discard edits?',recoveredInput:'1'},
  addEventListener:(name,fn)=>{events[name]=fn;}
 },host,()=>registry);
 equal(recovered.dirty(),true);equal(toolbar(true,rules),true);equal(title.value,'Original');
 allow=true;equal(toolbar(true,rules),false);equal(unload(),false);
 console.log(JSON.stringify({unsaved_editor_checks:48,status:'passed'}));
}
