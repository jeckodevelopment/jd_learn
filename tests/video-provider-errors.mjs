import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const moduleFromFile = async path => import('data:text/javascript;base64,'
  + Buffer.from(await readFile(path, 'utf8')).toString('base64'));
const youtube = await moduleFromFile(new URL('../plugins/jlmsvideo/youtube/media/js/player.js', import.meta.url));
const vimeo = await moduleFromFile(new URL('../plugins/jlmsvideo/vimeo/media/js/player.js', import.meta.url));
const cloudflare = await moduleFromFile(new URL('../plugins/jlmsvideo/cloudflarestream/media/js/player.js', import.meta.url));

assert.equal(youtube.mapYoutubeError(2), 'youtube_invalid');
assert.equal(youtube.mapYoutubeError(5), 'youtube_playback');
assert.equal(youtube.mapYoutubeError(100), 'youtube_missing');
assert.equal(youtube.mapYoutubeError(101), 'youtube_embed');
assert.equal(youtube.mapYoutubeError(150), 'youtube_embed');
assert.equal(youtube.mapYoutubeError(153), 'youtube_referrer');
assert.equal(youtube.mapYoutubeError(999), 'youtube_playback');
assert.equal(vimeo.mapVimeoError({name:'PrivacyError'}), 'vimeo_restricted');
assert.equal(vimeo.mapVimeoError({name:'EmbedSettingsError'}), 'vimeo_restricted');
assert.equal(vimeo.mapVimeoError({name:'PasswordError'}), 'vimeo_password');
assert.equal(vimeo.mapVimeoError(new Error('player timeout')), 'vimeo_timeout');
assert.equal(vimeo.mapVimeoError(new Error('vimeo_sdk')), 'vimeo_sdk');
assert.equal(vimeo.mapVimeoError(new Error('private provider text')), 'vimeo_playback');

assert.equal(cloudflare.mapCloudflareError({message:'private provider text'}), 'cloudflare_playback');

// A failed Cloudflare SDK script load must not poison later attempts.
let scriptAttempts = 0;
const streamFrame = {src:'', title:'', referrerPolicy:'', allow:'', allowFullscreen:false, remove(){}};
const container = {dataset:{title:'Lesson'}, append() {}};
globalThis.Stream = undefined;
globalThis.document = {
  createElement: tag => tag === 'script' ? {remove(){}} : streamFrame,
  head: {append(script) {
    scriptAttempts++;
    queueMicrotask(() => {
      if (scriptAttempts === 1) script.onerror();
      else {
        globalThis.Stream = () => ({
          duration:10,currentTime:0,playbackRate:1,paused:true,ended:false,
          addEventListener(){},removeEventListener(){},pause(){},
        });
        script.onload();
      }
    });
  }},
};
const descriptor = {options:{domain:'customer-ci.cloudflarestream.com',token:'a.b.c'}};
await assert.rejects(cloudflare.create(container,descriptor,()=>{},new AbortController().signal),
  error => error.message === 'cloudflare_sdk');
const streamPlayer = await cloudflare.create(container,descriptor,()=>{},new AbortController().signal);
assert.equal(scriptAttempts,2,'a second attempt loads a fresh SDK script');
assert.equal(streamFrame.referrerPolicy, 'strict-origin', 'Stream sees the embedding origin but not the lesson URL');
assert.equal((await streamPlayer.sample()).duration_ms,10000);
streamPlayer.destroy();


// Simulate both SDK error channels with no request to Vimeo.
const vimeoEvents = [];
let instance;
class FakeVimeoPlayer {
  constructor() { this.handlers = new Map(); instance = this; }
  ready() { return Promise.resolve(); }
  on(name, fn) { this.handlers.set(name,fn); }
  off(name) { this.handlers.delete(name); }
  event(name, data) { this.handlers.get(name)?.(data); }
  async setPlaybackRate() {
    this.event('error', {method:'setPlaybackRate',name:'RangeError'});
    throw new RangeError('rate unavailable');
  }
  async destroy() {}
}
globalThis.Vimeo = {Player:FakeVimeoPlayer};
globalThis.document = {createElement(){return {remove(){}};}};
const vimeoPlayer = await vimeo.create({dataset:{title:'Synthetic Vimeo'},append(){}},
  {options:{reference:'1234'}},(...args)=>vimeoEvents.push(args));
assert.deepEqual(await vimeoPlayer.playbackRates(), [1], 'the probe falls back to normal speed');
assert.deepEqual(vimeoEvents, [], 'refused optional rate does not make playback unavailable');
await assert.rejects(vimeoPlayer.setPlaybackRate(1.5), RangeError);
assert.deepEqual(vimeoEvents, [], 'explicit refused rate stays an ordinary method rejection');
instance.event('error',{method:'play',name:'PrivacyError'});
instance.event('error',{method:'setPlaybackRate',name:'EmbedSettingsError'});
instance.event('error',{name:'Error'});
instance.event('play');
assert.deepEqual(vimeoEvents,[['error','vimeo_restricted'],['error','vimeo_restricted'],
  ['error','vimeo_playback'],['play']]);
await vimeoPlayer.destroy();
delete globalThis.Vimeo;

globalThis.window = {addEventListener(){}, removeEventListener(){}};
globalThis.document = {addEventListener(){}, removeEventListener(){}, hidden:false, getElementById(){return null;}};
const source = (await readFile(new URL('../component/media/js/video.js', import.meta.url), 'utf8'))
  .replaceAll('import.meta.url', JSON.stringify('https://school.example/media/com_jlms/js/video.js'));
const {VideoLesson} = await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));
const status = {textContent:''};
const root = {querySelector:selector => selector === '#jlms-player-status' ? status : null};
const keys = ['youtube_invalid','youtube_playback','youtube_missing','youtube_timeout','youtube_embed','youtube_referrer',
  'vimeo_sdk','vimeo_timeout','vimeo_restricted','vimeo_password','vimeo_playback',
  'cloudflare_sdk','cloudflare_timeout','cloudflare_playback'];
const labels = {...Object.fromEntries(keys.map(key => [key, 'translated:' + key])), startup_provider:'Video unavailable', error:'Playback error', ready:'Player ready', saving:'Saving', saved:'Saved', offline:'Offline', completed:'Completed'};
const lesson = new VideoLesson({provider:'youtube',policy:'embed',labels}, root);
lesson.stop = async () => {};
for (const key of keys) {
  lesson.handleAdapterEvent('error', key);
  assert.equal(status.textContent, labels.startup_provider, 'generic localized message for ' + key);
}
lesson.handleAdapterEvent('error', 'private provider text');
assert.equal(status.textContent, labels.startup_provider);
lesson.message('ready');
assert.equal(status.textContent, '');
lesson.message('saving');
assert.equal(status.textContent, '');
lesson.message('offline');
lesson.message('saving');
assert.equal(status.textContent, labels.offline);
lesson.message('saved');
assert.equal(status.textContent, '');
lesson.message('completed');
assert.equal(status.textContent, labels.completed);
console.log(JSON.stringify({provider_error_contracts:34,status:'passed',environment:'provider error mappers; no live provider calls'}));


// The SDK can stay in buffering after readiness without reporting an error.
// The warning is an affordance, not a second player or a completion signal.
const timerFns = new Map();
const savedSet = globalThis.setTimeout, savedClear = globalThis.clearTimeout;
let timerSerial = 0, reloads = 0, inserted = null;
const previousLocation = globalThis.location;
try {
  globalThis.setTimeout = (fn, delay) => {timerFns.set(++timerSerial, {fn, delay});return timerSerial;};
  globalThis.clearTimeout = id => timerFns.delete(id);
  globalThis.location = {reload(){reloads++;}};
  document.createElement = tag => {
    assert.equal(tag,'button');
    return {addEventListener(_type,fn){this.activate=fn;},remove(){inserted=null;}};
  };
  const alert = {textContent:'',after(button){inserted=button;}};
  const mount = {replaceChildren(){}};
  const playback = new VideoLesson({provider:'youtube',policy:'embed',labels:{
    ...labels,youtube_stalled:'The stream is not loading',youtube_retry:'Retry the video'
  }},{querySelector:selector=>({'#jlms-player-status':alert,'#jlms-player':mount}[selector]??null)});
  playback.stopped=false;playback.tracking=false;
  playback.handleAdapterEvent('buffering');
  playback.handleAdapterEvent('buffering');
  assert.equal(timerFns.size,1,'duplicate buffering callbacks cannot extend the deadline');
  assert.equal(alert.textContent,'','an ordinary short buffer is silent');
  const [[id,{fn,delay}]]=timerFns;
  assert.equal(delay,15000);
  timerFns.delete(id);fn();
  assert.equal(alert.textContent,'The stream is not loading');
  playback.message('saved');
  assert.equal(alert.textContent,'The stream is not loading','a progress save does not clear a playback warning');
  assert.equal(inserted.type,'button');
  assert.equal(reloads,0);
  inserted.activate();
  assert.equal(reloads,1,'retry uses a normal reload only after the learner requests it');
  playback.handleAdapterEvent('play');
  assert.equal(alert.textContent,'');
  assert.equal(inserted,null);
  playback.handleAdapterEvent('buffering');
  playback.handleAdapterEvent('pause');
  assert.equal(timerFns.size,0,'a deliberate pause cancels the watchdog');
  playback.handleAdapterEvent('buffering');
  await playback.destroy();
  assert.equal(timerFns.size,0,'leaving discards the watchdog');
} finally {
  globalThis.setTimeout=savedSet;globalThis.clearTimeout=savedClear;globalThis.location=previousLocation;
}
console.log(JSON.stringify({youtube_buffering_recovery:'passed'}));
