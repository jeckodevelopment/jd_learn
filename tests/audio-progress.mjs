import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const source = await readFile(new URL('../component/media/js/audio-progress.js', import.meta.url), 'utf8');
const listeners = new Map();
const playerListeners = new Map();
const player = {currentTime:12.345,duration:60,readyState:4,dataset:{},addEventListener:(name,fn)=>playerListeners.set(name,fn)};
const status = {textContent:''};
const unavailable = {hidden:true};
globalThis.Joomla = {getOptions:()=>({url:'/audio-save',enrollment:4,lesson:9,token:'csrf',labels:{saved:'saved',error:'error'}})};
globalThis.document = {querySelector:selector=>selector==='#jlms-audio-player'?player:selector==='#jlms-audio-unavailable'?unavailable:status};
globalThis.window = {setTimeout,clearTimeout,addEventListener:(name,fn)=>listeners.set(name,fn)};
let calls = [];
globalThis.fetch = async (_url,options) => {
  const body = new URLSearchParams(options.body);
  calls.push({position:body.get('position_ms'),token:body.get('csrf')});
  if(calls.length===1) return {ok:false,status:503,json:async()=>({success:false})};
  return {ok:true,status:200,json:async()=>({success:true})};
};
await import('data:text/javascript;base64,'+Buffer.from(source).toString('base64'));
playerListeners.get('pause')();
await new Promise(resolve=>setTimeout(resolve,650));
assert.deepEqual(calls,[{position:'12345',token:'1'},{position:'12345',token:'1'}],
  'transient failure retries the same saved audio position once');
assert.equal(status.textContent,'saved','successful retry reports the saved state');

globalThis.fetch = async (_url,options) => {
  const body = new URLSearchParams(options.body);
  calls.push({position:body.get('position_ms'),token:body.get('csrf')});
  return {ok:false,status:403,json:async()=>({success:false})};
};
player.currentTime=18;
playerListeners.get('seeked')();
await new Promise(resolve=>setTimeout(resolve,50));
assert.equal(calls.length,3,'permanent authorization failure is not retried');
assert.equal(calls[2].position,'18000','new position replaces a failed older queued point');
assert.equal(status.textContent,'error','permanent failure is visible to the learner');
player.currentTime=0;
player.readyState=0;
playerListeners.get('error')();
listeners.get('pagehide')();
playerListeners.get('pause')();
await new Promise(resolve=>setTimeout(resolve,50));
assert.equal(unavailable.hidden,false,'an unavailable media source shows the contextual warning');
assert.equal(calls.length,3,'unavailable audio cannot overwrite the saved position');
player.readyState=4;
player.error={code:4};
playerListeners.get('canplay')();
assert.equal(unavailable.hidden,false,'a readiness event does not clear a persistent media error');
player.error=null;
player.networkState=3;
playerListeners.get('playing')();
assert.equal(unavailable.hidden,false,'a missing source is not a recovery');
player.networkState=1;
player.currentTime=20;
globalThis.fetch = async (_url,options) => {
  const b = new URLSearchParams(options.body);
  calls.push({position:b.get('position_ms'),token:b.get('csrf')});
  return {ok:true,status:200,json:async()=>({success:true})};
};
playerListeners.get('canplay')();
assert.equal(unavailable.hidden,true,'confirmed media buffering clears the unavailable warning');
assert.equal(calls.length,3,'readiness by itself does not send progress');
playerListeners.get('pause')();
await new Promise(resolve=>setTimeout(resolve,50));
assert.equal(calls.at(-1).position,'20000','a playable source resumes legitimate position updates');
assert.equal(status.textContent,'saved','progress succeeds only after the server confirms the save');
console.log(JSON.stringify({audio_progress_retry_checks:13,status:'passed'}));
