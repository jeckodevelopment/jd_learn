import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';
let checks=0; const check=(...args)=>{assert.equal(...args);checks++;};
const source=await readFile(new URL('../component/media/js/video-metadata.js',import.meta.url),'utf8');
const {VideoMetadataEditor,validDuration}=await import('data:text/javascript;base64,'+Buffer.from(source).toString('base64'));
for(const value of [0,999,28800001,NaN,Infinity,'1000'])check(validDuration(value),false);
check(validDuration(1000),true);
const original=globalThis.FormData;
const controls=Object.fromEntries(Object.entries({kind:'video',provider_key:'youtube',source_reference:'dQw4w9WgXcQ',privacy_hash:'',duration_mode:'auto',duration_ticket:'',sdk_duration_ms:''}).map(([key,value])=>[key,{value,addEventListener(){}}]));
const status={textContent:''},preview={hidden:true,replaceChildren(){}};
const root={hidden:true,querySelector:sel=>sel==='[role="status"]'?status:sel==='[data-preview]'?preview:{addEventListener(){}}};
const form={elements:{namedItem:name=>controls[name.slice(6,-1)]},querySelector:()=>root};
const host={location:new URL('https://school.example/administrator/index.php'),addEventListener(){}};
let calls=0,imports=0,destroyed=0;
const config={policy:'site_consent',url:'/metadata',labels:{consent:'consent',detected:'Duration %s',play:'play',loading:'loading',failed:'failed',metadata_unavailable:'Duration unavailable after timeout',youtube_referrer:'YouTube site identification failed',youtube_csp:'CSP blocked',youtube_timeout:'YouTube timeout',server_unavailable:'Server unavailable',network_error:'Network failure',response_error:'Invalid response',adapter_error:'Local player module missing',player_error:'Player startup failed'}};
const ticket='a'.repeat(64);
globalThis.FormData=class extends Array{constructor(){super(['jform[source_reference]',controls.source_reference.value],['jform[body]','private text'],['task','lesson.save'],['b'.repeat(32),'1']);}};
const transport=async(_url,options)=>{calls++;check(options.body.get('task'),'lesson.metadata');check(options.body.has('jform[body]'),false);check(options.body.get('b'.repeat(32)),'1');return {ok:true,json:async()=>({success:true,data:{provider:'youtube',duration_ms:null,ticket,options:{reference:'dQw4w9WgXcQ'},adapter_url:'/media/plg_jlmsvideo_youtube/js/player.js'}})};};
const editor=new VideoMetadataEditor(form,config,host,transport,async()=>{imports++;return {create:async()=>({sample:async()=>({duration_ms:12000}),destroy:async()=>{destroyed++;}})};});
clearTimeout(editor.timer); // Keep the constructor's deferred probe from racing the controlled cases.
await editor.probe(editor.generation);check(calls,0);check(imports,0);
for (const provider of ['youtube','vimeo','cloudflarestream']) {
  controls.provider_key.value=provider;
  for (const bridge of [{}, {isAllowed:false}, {isAllowed:()=>{throw Error('CMP');}}, {isAllowed:()=>1}, {isAllowed:()=>false}]) {
    host.JlmsConsent=bridge;
    await editor.probe(editor.generation);check(calls,0);check(imports,0);
  }
}
delete host.JlmsConsent;
controls.provider_key.value='youtube';
config.policy='embed';
for (const state of [{disabled:true}, {selectedOptions:[{disabled:true}]}]) {
  Object.assign(controls.provider_key,state);
  editor.schedule();
  check(root.hidden,true);
  await editor.probe(editor.generation);
  check(calls,0);
  check(imports,0);
  for (const key of Object.keys(state)) delete controls.provider_key[key];
}
await editor.probe(editor.generation);clearTimeout(editor.timer);clearInterval(editor.poller);
check(controls.duration_ticket.value,ticket);check(controls.sdk_duration_ms.value,'12000');check(imports,1);
editor.clear();check(controls.duration_ticket.value,'');check(destroyed,1);
let resolve;
editor.transport=()=>new Promise(r=>resolve=r);const pending=editor.probe(editor.generation);editor.clear();
resolve({ok:true,json:async()=>({success:true,data:{provider:'youtube',duration_ms:9999,ticket}})});await pending;
check(controls.duration_ticket.value,'');check(imports,1);
editor.transport=async()=>({ok:true,json:async()=>({success:true,data:{provider:'youtube',duration_ms:10000,ticket}})});
await editor.probe(editor.generation);check(controls.sdk_duration_ms.value,'10000');check(imports,1);editor.clear();
editor.transport=async()=>({ok:false,status:422,json:async()=>({success:false,message:'YouTube provider disabled by administrator'})});
await editor.probe(editor.generation);
check(status.textContent,'YouTube provider disabled by administrator');
editor.transport=async()=>({ok:false,status:503,json:async()=>({success:false,message:'server private trace must not leak'})});
await editor.probe(editor.generation);
check(status.textContent,'Server unavailable');
editor.transport=transport;
editor.importer=async()=>({create:async(_container,_data,emit)=>{emit('error','youtube_referrer');throw new Error('youtube_referrer');}});
await editor.probe(editor.generation);
check(status.textContent,'YouTube site identification failed');
check(controls.duration_ticket.value,'');
editor.transport=async()=>({ok:true,json:async()=>({success:true,data:{provider:'youtube',duration_ms:null,ticket,options:{reference:'dQw4w9WgXcQ'},adapter_url:'/media/plg_jlmsvideo_youtube/js/player.js'}})});
editor.importer=async()=>({create:async()=>{throw Error('player timeout');}});
await editor.probe(editor.generation);
check(status.textContent,'YouTube timeout');
for (const provider of ['vimeo', 'cloudflarestream']) {
  controls.provider_key.value=provider;
  editor.transport=async()=>({ok:true,status:200,json:async()=>({success:true,data:{provider,duration_ms:null,ticket,adapter_url:`/media/plg_jlmsvideo_${provider}/js/player.js`}})});
  await editor.probe(editor.generation);
  check(status.textContent,'Player startup failed');
  editor.transport=async()=>({ok:false,status:503,json:async()=>({success:false,message:'opaque provider trace'})});
  await editor.probe(editor.generation);
  check(status.textContent,'Server unavailable');
  check(controls.duration_ticket.value,'');
}
controls.provider_key.value='youtube';
editor.transport=async()=>{throw Error('connection refused');};
await editor.probe(editor.generation);
check(status.textContent,'Network failure');
editor.transport=async()=>({ok:true,status:200,json:async()=>{throw SyntaxError('invalid JSON');}});
await editor.probe(editor.generation);
check(status.textContent,'Invalid response');
editor.transport=async()=>({ok:true,status:200,json:async()=>({success:true,data:{provider:'youtube',duration_ms:null,ticket,options:{reference:'dQw4w9WgXcQ'},adapter_url:'/media/plg_jlmsvideo_youtube/js/player.js'}})});
editor.importer=async()=>{throw Error('module HTTP 404');};
await editor.probe(editor.generation);
check(status.textContent,'Local player module missing');
editor.importer=async()=>({create:async()=>{throw Error('unexpected SDK problem');}});
await editor.probe(editor.generation);
check(status.textContent,'Player startup failed');
// A player that remains at duration=0 must finish with a useful manual-fallback
// message instead of leaving the author at the misleading "preview ready" state.
const realSetInterval=globalThis.setInterval,realClearInterval=globalThis.clearInterval;
let pollCallback=null,pollId=0,clearedPollId=null;
globalThis.setInterval=callback=>{pollCallback=callback;pollId++;return pollId;};
globalThis.clearInterval=id=>{clearedPollId=id;};
editor.transport=async()=>({ok:true,status:200,json:async()=>({success:true,data:{provider:'youtube',duration_ms:null,ticket,options:{reference:'dQw4w9WgXcQ'},adapter_url:'/media/plg_jlmsvideo_youtube/js/player.js'}})});
editor.importer=async()=>({create:async()=>({sample:async()=>({duration_ms:0}),destroy:async()=>{}})});
let timeoutMessage=''; const report=editor.message.bind(editor); editor.message=function(key){report(key);if(key==='metadata_unavailable')timeoutMessage=this.status.textContent;};
await editor.probe(editor.generation);
check(status.textContent,'play');check(typeof pollCallback,'function');
editor.player=null; // Prevent asynchronous SDK samples from racing the timeout-only assertion.
for(let index=0;index<181;index++){pollCallback();await Promise.resolve();}
check(timeoutMessage,'Duration unavailable after timeout');check(clearedPollId,pollId);check(editor.poller,null);
editor.clear();globalThis.setInterval=realSetInterval;globalThis.clearInterval=realClearInterval;
// Safari/WebKit may reject a native fetch called with the VideoMetadataEditor receiver.
const originalFetch = globalThis.fetch;
let nativeCalls = 0;
globalThis.fetch = function (_url, options) {
  check(this === globalThis || this === undefined, true);
  nativeCalls++;
  check(options.body.get('task'), 'lesson.metadata');
  return Promise.resolve({ok:true,status:200,json:async()=>({
    success:true,data:{provider:'youtube',duration_ms:14000,ticket}
  })});
};
const nativeEditor = new VideoMetadataEditor(form, config, host, undefined, async()=>{throw Error('unexpected adapter');});
clearTimeout(nativeEditor.timer);
await nativeEditor.probe(nativeEditor.generation);
check(nativeCalls, 1);
check(controls.sdk_duration_ms.value, '14000');
nativeEditor.clear();
globalThis.fetch = originalFetch;
globalThis.FormData=original;
for (const lang of ['en-GB','it-IT']) {
  const language = await readFile(new URL(`../component/administrator/language/${lang}/com_jlms.ini`,import.meta.url),'utf8');
  const message = language.split('\n').find(line=>line.startsWith('COM_JLMS_VIDEO_METADATA_SERVER_UNAVAILABLE='));
  check(!!message,true);check(message.includes('YouTube'),false);
}
// A temporary Vimeo SDK error must not poison the next preview attempt.
const vmSource=await readFile(new URL('../plugins/jlmsvideo/vimeo/media/js/player.js',import.meta.url),'utf8');
const vm=await import('data:text/javascript;base64,'+Buffer.from(vmSource).toString('base64'));
let appends=0;
globalThis.document={createElement:()=>({remove(){}}),head:{append(script){appends++;if(appends===1)script.onerror();else {globalThis.Vimeo={Player:class{ready(){return Promise.resolve();}on(){}off(){}destroy(){return Promise.resolve();}}};script.onload();}}}};
const vmHost={dataset:{title:'Preview'},append(){}};
let failed=false;try{await vm.create(vmHost,{options:{reference:'123456789'}},()=>{});}catch{failed=true;}
check(failed,true);check(appends,1);
const recovered=await vm.create(vmHost,{options:{reference:'123456789'}},()=>{});check(appends,2);await recovered.destroy();
delete globalThis.document;delete globalThis.Vimeo;
console.log(JSON.stringify({video_metadata_client_checks:checks,status:'passed',scope:'controlled transport/SDK; no live providers'}));
