import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';
const source = (await readFile(new URL('../component/media/js/video.js', import.meta.url), 'utf8'))
  .replaceAll('import.meta.url', JSON.stringify('https://school.example/media/com_jlms/js/video.js'));
const {VideoLesson, videoSaveDelay} = await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));
const listeners = new Map();
globalThis.window = {addEventListener: (k,v) => listeners.set(k,v), removeEventListener: k => listeners.delete(k)};
globalThis.document = {hidden:false, addEventListener(){},removeEventListener(){},getElementById(){return null;},createElement:tag=>({tag,options:[],append(option){this.options.push(option);}})};
const elements = Object.fromEntries(['#jlms-player-status','#jlms-player','#jlms-video-language-control']
  .map(k => [k, {textContent:'',addEventListener(){},replaceChildren(){}}]));
elements['#jlms-video-language']={value:'',options:[],addEventListener(){},removeEventListener(){},replaceChildren(){this.options=[];},append(option){this.options.push(option);}};
elements['#jlms-youtube-finish']={hidden:true};
elements['#jlms-video-poster']={hidden:false};
const root = {querySelector:k=>elements[k]};
let calls = 0;
const config = {policy:'site_consent',provider:'youtube',enrollment:1,lesson:2,token:'csrf',
  urls:{save:'/save',playback:'/playback',close:'/close'},labels:{consent:'consent',policy:'site blocked',offline:'offline',error:'error',saving:'saving',saved:'saved'}};
const lesson = new VideoLesson(config,root,async () => { calls++; throw Error('unexpected remote load'); });
await lesson.start(); assert.equal(calls,0); assert.equal(elements['#jlms-player-status'].textContent,'consent');
// A provider blocked by the site must not request consent or start playback, including in preview.
for (const preview of [false, true]) {
  for (const policy of ['blocked', 'unknown']) {
    let calls = 0;
    window.JlmsConsent = {isAllowed: () => { calls++; return true; }};
    const candidate = new VideoLesson({...config, policy, preview}, root,
      async () => { calls++; throw Error('unexpected request'); },
      async () => { calls++; throw Error('unexpected adapter'); });
    await candidate.start();
    assert.equal(elements['#jlms-player-status'].textContent, 'site blocked');
    assert.equal(elements['#jlms-video-poster'].hidden, false);
    assert.equal(calls, 0);
    await candidate.destroy();
  }
}
// An authorized, incomplete HTML5 draft is not an access revocation.
for (const [status, code, label] of [
  [422, 'COM_JLMS_VIDEO_FILE_MISSING', 'missing file'],
  [403, 'JERROR_ALERTNOAUTHOR', 'denied'],
  [404, 'COM_JLMS_RESOURCE_NOT_FOUND', 'denied'],
  [422, 'UNKNOWN', 'request failed'],
]) {
  const preview = new VideoLesson({...config, policy:'embed', provider:'html5', preview:true,
    previewUrl:'/preview', labels:{...config.labels,source_missing:'missing file',denied:'denied',startup_request:'request failed'}},
    root, async()=>({ok:false,status,json:async()=>({success:false,data:{code}})}),
    async()=>{throw Error('unexpected adapter');});
  await preview.start();
  assert.equal(elements['#jlms-player-status'].textContent,label);
  await preview.destroy();
}
// PRI-03: malformed, throwing and non-boolean CMP results fail closed for every external provider.
for (const provider of ['youtube', 'vimeo', 'cloudflarestream']) {
  for (const bridge of [undefined, {}, {isAllowed: false}, {isAllowed: () => { throw Error('CMP'); }},
    {isAllowed: () => 'true'}, {isAllowed: () => false}]) {
    window.JlmsConsent = bridge;
    let attempts = 0;
    const candidate = new VideoLesson({...config, provider}, root,
      async () => { attempts++; throw Error('unexpected request'); },
      async () => { attempts++; throw Error('unexpected adapter'); });
    await candidate.start();
    assert.equal(attempts, 0);
    assert.equal(elements['#jlms-player-status'].textContent, 'consent');
    assert.equal(elements['#jlms-video-poster'].hidden, false);
    await candidate.destroy();
  }
}
window.JlmsConsent = {isAllowed:()=>false}; await lesson.start();assert.equal(calls,0);
lesson.config.policy='embed'; lesson.session={session_id:'session',source_revision:1,duration_ms:10000};
lesson.duration=10000; lesson.stopped=false;
lesson.message('ready');
lesson.queue=[{id:1,type:'play',position_ms:0,client_ms:0,rate_milli:1000,playing:true}];
const bodies=[]; let attempt=0;
lesson.transport=async (_url,options)=>{
  assert.equal(elements['#jlms-player-status'].textContent, attempt === 0 ? '' : 'offline', 'routine saves stay quiet and retries preserve the actionable warning');
  bodies.push(options.body.toString());
  if (++attempt===1) throw Error('network');
  return {ok:true,json:async()=>({success:true,data:{next_sequence:2,lesson_completed:false,course_percent:0}})};
};
await lesson.flush();assert.ok(lesson.pending);assert.equal(lesson.sequence,1);assert.equal(elements['#jlms-player-status'].textContent,'offline');
lesson.queue.push({id:2,type:'pause',position_ms:1000,client_ms:1000,rate_milli:1000,playing:false});
await lesson.flush();
assert.equal(bodies.length,1,'an immediate request must not bypass backoff');
const savedClock = Object.getOwnPropertyDescriptor(globalThis,'performance');
Object.defineProperty(globalThis,'performance',{configurable:true,value:{now:()=>lesson.retryAt + 1}});
await lesson.flush();
Object.defineProperty(globalThis,'performance',savedClock);
assert.equal(bodies[0],bodies[1]);assert.equal(lesson.queue.length,1);assert.equal(lesson.sequence,2);assert.equal(elements['#jlms-player-status'].textContent,'','successful retry clears the previous warning without announcing a technical status');
// A completed lesson CTA becomes visible only after a server-confirmed
// ended YouTube video; a mere ended notification is not completion.
lesson.youtubeEnded=true;
assert.equal(elements['#jlms-youtube-finish'].hidden,true);
const confirmedPercent = {textContent:'0%'};
const confirmedLabel = {querySelector:k => k === '[data-jlms-course-progress-percent]' ? confirmedPercent : null};
const confirmedMeter = {value:0,textContent:'0%',labels:[confirmedLabel]};
const confirmedDisplay = {dataset:{jlmsStateDisplay:'active'}};
const confirmedState = {textContent:'In progress',closest:() => confirmedDisplay};
document.getElementById=k=>k === 'jlms-progress-meter' ? confirmedMeter : null;
document.querySelector=k=>k === '[data-jlms-lesson-state="2"]' ? confirmedState : null;
lesson.config.labels.lesson_completed = 'Completed';
lesson.transport=async()=>({ok:true,json:async()=>({success:true,data:{next_sequence:3,lesson_completed:true,course_percent:33}})});
await lesson.flush();
assert.equal(elements['#jlms-youtube-finish'].hidden,false);
assert.equal(confirmedMeter.value,33,'video save updates the authoritative progress meter');
assert.equal(confirmedMeter.textContent,'33%','progress fallback agrees with its numeric value');
assert.equal(confirmedPercent.textContent,'33%','progress label no longer remains at 0%');
assert.equal(confirmedState.textContent,'Completed','label on the active lesson is updated without reload');
assert.equal(confirmedDisplay.dataset.jlmsStateDisplay,'success');
lesson.renderConfirmedProgress({course_percent:101,lesson_completed:false});
assert.equal(confirmedMeter.value,33,'invalid acknowledgement is not rendered');
const legacyLabel = {querySelector:()=>null,childElementCount:0,textContent:'Avanzamento del corso: 33%'};
confirmedMeter.labels=[legacyLabel];
lesson.renderConfirmedProgress({course_percent:100,lesson_completed:true});
assert.equal(legacyLabel.textContent,'Avanzamento del corso: 100%','plain legacy labels retain the localized prefix');
document.getElementById=()=>null;
delete document.querySelector;
lesson.queue.push({id:3,type:'pause',position_ms:1000,client_ms:2000,rate_milli:1000,playing:false});
lesson.transport=async()=>({ok:false,status:403,json:async()=>{throw new SyntaxError('HTML denial');}});
let destroyed=0;lesson.player={destroy:async()=>destroyed++};
await lesson.flush();assert.equal(lesson.stopped,true);assert.equal(destroyed,1);
assert.equal(lesson.pending,null,'a permanent denial cannot keep a batch eligible for retry');
assert.equal(elements['#jlms-youtube-finish'].hidden,true,'Stopping the player hides the finished panel');
// YouTube can be ready for commands before it knows the duration.
lesson.session = {session_id:'youtube-test', source_revision:1, duration_ms:10000};
lesson.stopped = false;
lesson.tracking = true;
lesson.queue = [];
let duration = 0, positionDuringMismatch = 0, mismatchPlayerDestroyed = 0;
lesson.config.labels.duration = 'Duration mismatch; progress cannot be saved';
const mismatchPlayer = {
  sample: async () => ({
    position_ms:positionDuringMismatch, duration_ms:duration, rate_milli:1000, playing:true
  }),
  destroy(){mismatchPlayerDestroyed++;}
};
lesson.player = mismatchPlayer;
await lesson.record('seeked');
assert.equal(lesson.stopped, false);
assert.equal(lesson.queue.length, 0, 'uninitialised YouTube metadata still waits quietly');
duration = 20000;
await lesson.record('seeked');
assert.equal(lesson.stopped, false, 'mismatched duration at startup cannot remove the player');
assert.equal(lesson.player, mismatchPlayer);
assert.equal(mismatchPlayerDestroyed, 0);
assert.deepEqual(lesson.queue, [], 'an invalid sample never reaches the save queue');
lesson.message('ready');
assert.equal(elements['#jlms-player-status'].textContent, lesson.config.labels.duration);
duration = 10000;
await lesson.record('play');
assert.equal(lesson.queue.length, 1);
assert.equal(lesson.queue[0].type, 'seeked', 'the first valid sample only establishes an anchor');
const validBeforeGap = lesson.queue[0];
duration = 20000;
positionDuringMismatch = 4000;
await lesson.record('position');
assert.equal(lesson.stopped, false);
assert.deepEqual(lesson.queue, [validBeforeGap], 'preserve already validated observations');
assert.equal(lesson.duration, 10000, 'do not change the duration used by valid queued observations');
lesson.message('saved');
assert.equal(elements['#jlms-player-status'].textContent, lesson.config.labels.duration);
duration = 10000;
positionDuringMismatch = 6000;
await lesson.record('position');
assert.equal(lesson.queue[1].type, 'seeked', 'resume without granting credit for the untracked gap');
assert.equal(lesson.queue[1].position_ms, 6000);
assert.equal(elements['#jlms-player-status'].textContent, '');
assert.equal(mismatchPlayerDestroyed, 0);
lesson.session = null;
lesson.queue = [];
await lesson.destroy();assert.equal(listeners.size,0);
// #2265: Safari/Stream briefly reports NaN while seeking to the saved playhead.
// A valid duration does not make an invalid position safe to serialize.
const safariResume = new VideoLesson({...config,provider:'cloudflarestream',labels:{...config.labels,denied:'denied'}},root);
let samplePosition = 10630;
let samplePlaying = false;
let savedEvents;
safariResume.stopped = false;
safariResume.started = performance.now();
safariResume.session = {session_id:'safari-resume',source_revision:1,duration_ms:25000};
safariResume.player = {
  sample: async()=>({duration_ms:25000,position_ms:samplePosition,rate_milli:1000,playing:samplePlaying}),
  destroy(){}
};
safariResume.transport = async (_url, options)=>{
  savedEvents = JSON.parse(new URLSearchParams(options.body).get('events_json'));
  return {ok:true,json:async()=>({success:true,data:{next_sequence:2,lesson_completed:false,course_percent:0}})};
};
for (const event of ['seeking','seeked','seeked']) await safariResume.record(event);
samplePosition = Number.NaN;
await safariResume.record('seeking');
assert.equal(safariResume.queue.length,3,'transient non-numeric playhead must not join the batch');
samplePosition = 10630;
await safariResume.record('seeked');
await safariResume.record('pause');
assert.equal(safariResume.queue.length,5);
assert.equal(safariResume.queue[3].type,'seeked');
await safariResume.flush();
assert.equal(savedEvents.length,5);
assert.ok(savedEvents.every(event=>Number.isInteger(event.position_ms)));
assert.equal(safariResume.stopped,false,'valid resume events must not remove the player');
// A later missing sample while playing must break coverage rather than bridge it.
samplePlaying = true; await safariResume.record('play');
samplePosition = Number.NaN; await safariResume.record('position');
samplePosition = 13000; await safariResume.record('position');
assert.equal(safariResume.queue.at(-1).type,'seeked','first valid sample after gap must reset coverage anchor');
safariResume.transport = async()=>({ok:false,status:422,json:async()=>({success:false,data:{code:'COM_JLMS_VIDEO_EVENTS_INVALID'}})});
await safariResume.flush();
assert.equal(elements['#jlms-player-status'].textContent,'error','a 422 is a video/save error, not an access revocation');
assert.equal(safariResume.stopped,true);
await safariResume.destroy();
const consultationPlayer = new VideoLesson(config,root,async()=>{throw Error('untracked consultation must not call telemetry endpoints');});
let consultationSamples=0;consultationPlayer.tracking=false;consultationPlayer.stopped=false;
consultationPlayer.player={sample:async()=>{consultationSamples++;throw Error('consultation playback must not sample progress');}};
await consultationPlayer.record('position');assert.equal(consultationSamples,0);assert.equal(consultationPlayer.queue.length,0);
await consultationPlayer.destroy();
// The default browser transport keeps the global fetch receiver and loads the adapter after authorization.
const originalFetch = globalThis.fetch;
const startup = [];
globalThis.fetch = async function (url) {
  assert.equal(this, globalThis);
  startup.push(url);
  return {ok:true,json:async()=>({success:true,data:{provider:'youtube', session_id:'auto', duration_ms:10000, options:{}}})};
};
const automatic = new VideoLesson({...config, policy:'site_consent'}, root, undefined, async url => {
  startup.push(url);
  return {create:async()=>({sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false}),destroy(){}})};
});
await automatic.start();
assert.deepEqual(startup, []);
assert.equal(elements['#jlms-video-poster'].hidden,false,'Local poster remains visible before provider consent');
automatic.config.policy = 'embed';
await automatic.start();
assert.deepEqual(startup, ['/playback','https://school.example/media/plg_jlmsvideo_youtube/js/player.js']);
assert.equal(automatic.stopped, false);
assert.equal(elements['#jlms-video-poster'].hidden,true,'Provider controls are not covered by the poster');
await automatic.stop(false);
assert.equal(elements['#jlms-video-poster'].hidden,false,'Poster returns on teardown');
// Regression PR #573: reopening a completed lesson must never seek to its
// persisted last position; a partially watched lesson still resumes normally.
for (const [completed, expectedSeeks] of [[true, []], [false, [3000]]]) {
  const seeks = [];
  const replay = new VideoLesson({...config, policy:'embed'}, root,
    async () => ({ok:true,json:async()=>({success:true,data:{
      provider:'youtube', session_id:'replay-session', source_revision:1,
      duration_ms:10000, tracking:true, resume_ms:completed ? 9999 : 3000,
      lesson_completed:completed, options:{},
    }})}),
    async () => ({create:async()=>({
      seek:async ms => {seeks.push(ms);},
      sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false}),
      destroy(){},
    })}));
  await replay.start();
  assert.deepEqual(seeks,expectedSeeks,
    completed ? 'Completed lesson must start at zero' : 'Partial lesson must resume at saved position');
  assert.equal(replay.stopped,false);
  await replay.stop(false);
  replay.session=null;
  await replay.destroy();
}
const extensionCalls=[];
const extension = new VideoLesson({...config, policy:'embed', provider:'demo_provider'}, root, async url => {
  extensionCalls.push(url);
  return {ok:true,json:async()=>({success:true,data:{provider:'demo_provider',session_id:'extension',duration_ms:10000,options:{}}})};
}, async url => {
  extensionCalls.push(url);
  return {create:async()=>({sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false}),destroy(){}})};
});
await extension.start();
assert.deepEqual(extensionCalls, ['/playback','https://school.example/media/plg_jlmsvideo_demo_provider/js/player.js']);
assert.equal(extension.stopped, false);
await extension.stop(false);
automatic.session = null;
await automatic.destroy();
globalThis.fetch = originalFetch;
console.log(JSON.stringify({video_player_checks:12,status:'passed',environment:'mock DOM/SDK transport; no live provider playback'}));
// Exercise the local provider adapters against SDK doubles, including privacy parameters and cleanup.
const moduleFromFile = async path => import('data:text/javascript;base64,' + Buffer.from(await readFile(path,'utf8')).toString('base64'));
const youtube = await moduleFromFile(new URL('../plugins/jlmsvideo/youtube/media/js/player.js',import.meta.url));
// A browser can deny the external SDK before issuing a request.
const securityListeners = new Map();
const originalDocument = globalThis.document;
const originalReady = globalThis.onYouTubeIframeAPIReady;
let sdkAttempts = 0;
delete globalThis.YT;
globalThis.document = {
  createElement: () => ({remove(){}}),
  addEventListener: (type, callback) => securityListeners.set(type, callback),
  removeEventListener: type => securityListeners.delete(type),
  head: {append: script => {
    sdkAttempts++;
    queueMicrotask(() => {
      if (sdkAttempts === 1) securityListeners.get('securitypolicyviolation')({
        disposition:'enforce', blockedURI:'https://www.youtube.com',
      });
      else script.onerror();
    });
  }},
};
await assert.rejects(youtube.create({}, {}, () => {}), {message:'youtube_csp'});
await assert.rejects(youtube.create({}, {}, () => {}), {message:'youtube_sdk'});
assert.equal(sdkAttempts, 2);
assert.equal(securityListeners.size, 0);
assert.equal(globalThis.onYouTubeIframeAPIReady, originalReady);
globalThis.document = originalDocument;
let ytFrame, ytDestroyed=0;
globalThis.location={origin:'https://school.example'};
globalThis.YT={Player:class {
  constructor(frame,options){ytFrame=frame;queueMicrotask(()=>options.events.onReady());}
  getCurrentTime(){return 1.5;} getDuration(){return 10;}getPlaybackRate(){return ytRate;}getAvailablePlaybackRates(){return [0.5,1,1.5];}setPlaybackRate(rate){ytRate=rate;}getPlayerState(){return 1;}
  pauseVideo(){}seekTo(){}destroy(){ytDestroyed++;}
}};
const frames=[];
let ytRate=1;
const originalProviderStorage=globalThis.localStorage;
globalThis.localStorage={getItem:key=>key==='jdlearn.video.language.v1'?'fr-CA':null};
document.createElement=tag=>({tag,dataset:{},remove(){},set src(value){this.url=value;},get src(){return this.url;}});
const box={dataset:{title:'Lesson'},append:frame=>{frames.push(frame);}};
const youtubeBox = {...box, append: frame => {
  box.append(frame);
  assert.equal(ytFrame, undefined, 'SDK attaches only after iframe is inserted into the DOM');
}};

const yt=await youtube.create(youtubeBox,{options:{reference:'dQw4w9WgXcQ',locale:'it-IT'}},()=>{},new AbortController().signal);
const ytUrl = new URL(ytFrame.src);
assert.equal(ytUrl.origin,'https://www.youtube-nocookie.com');
assert.equal(ytFrame.onload, undefined, 'Do not gate API attachment on iframe load');
assert.equal(ytUrl.pathname,'/embed/dQw4w9WgXcQ');
assert.equal(ytUrl.searchParams.get('enablejsapi'),'1');
assert.equal(ytUrl.searchParams.get('origin'),location.origin);
assert.equal(ytUrl.searchParams.get('autoplay'),'0');
assert.equal(ytUrl.searchParams.get('rel'),'0','Keep related recommendations to the source channel where supported');
assert.equal(ytUrl.searchParams.get('cc_lang_pref'),'fr-ca');
assert.equal(ytUrl.searchParams.get('cc_load_policy'),'1');
assert.equal(ytFrame.referrerPolicy,'strict-origin-when-cross-origin');
assert.equal(ytFrame.allow,'autoplay; encrypted-media; fullscreen; picture-in-picture');
assert.equal(ytUrl.searchParams.get('autoplay'),'0', 'No automatic playback without user action');
assert.equal((await yt.sample()).position_ms,1500);assert.deepEqual(await yt.playbackRates(),[0.5,1,1.5]);assert.equal(await yt.setPlaybackRate(1.5),1.5);yt.destroy();assert.equal(ytDestroyed,1);
const aborted=new AbortController();aborted.abort();await assert.rejects(youtube.create(box,{options:{}},()=>{},aborted.signal));
globalThis.localStorage={getItem:()=>'<script>'};
ytFrame=undefined;
const ytWithoutPreference=await youtube.create(youtubeBox,{options:{reference:'dQw4w9WgXcQ',locale:'it-IT'}},()=>{},new AbortController().signal);
assert.equal(new URL(ytFrame.src).searchParams.has('cc_lang_pref'),false);assert.equal(new URL(ytFrame.src).searchParams.has('cc_load_policy'),false);ytWithoutPreference.destroy();
globalThis.localStorage={getItem:()=>{throw Error('storage unavailable');}};
ytFrame=undefined;
const ytWithoutStorage=await youtube.create(youtubeBox,{options:{reference:'dQw4w9WgXcQ',locale:'it-IT'}},()=>{},new AbortController().signal);
assert.equal(new URL(ytFrame.src).searchParams.has('cc_lang_pref'),false);ytWithoutStorage.destroy();
globalThis.localStorage={getItem:key=>key==='jdlearn.video.language.v1'?'fr-CA':null};
const vimeo=await moduleFromFile(new URL('../plugins/jlmsvideo/vimeo/media/js/player.js',import.meta.url));
let vmHandlers=0,vmDestroyed=0,vmInstance;
globalThis.Vimeo={Player:class{
  constructor(){vmInstance=this;}
  ready(){return Promise.resolve();}on(){vmHandlers++;}off(){vmHandlers--;}
  getCurrentTime(){return Promise.resolve(2);}getDuration(){return Promise.resolve(10);}
  getPlaybackRate(){return Promise.resolve(1);}setPlaybackRate(rate){return Promise.resolve(rate);}getPaused(){return Promise.resolve(false);}getEnded(){return Promise.resolve(false);}
  getTextTracks(){return Promise.resolve([{language:'en',label:'English',kind:'captions',mode:'disabled'},{language:'fr',label:'Français',kind:'captions',mode:'showing'}]);}
  enableTextTrack(language,kind){this.enabled=[language,kind];return Promise.resolve();}disableTextTrack(){this.enabled=null;return Promise.resolve();}
  destroy(){vmDestroyed++;return Promise.resolve();}
}};
const vm=await vimeo.create(box,{options:{reference:'12345',privacy_hash:'abc123'}},()=>{},new AbortController().signal);
const frameUrl=new URL(frames.at(-1).src);assert.equal(frameUrl.searchParams.get('dnt'),'1');assert.equal(frameUrl.searchParams.get('h'),'abc123');
assert.equal((await vm.sample()).duration_ms,10000);assert.deepEqual(await vm.playbackRates(),[0.5,0.75,1,1.25,1.5,1.75,2]);assert.equal(await vm.setPlaybackRate(1.5),1.5);await vm.destroy();assert.equal(vmHandlers,0);assert.equal(vmDestroyed,1);
const vmTracks=await vm.textTracks();assert.equal(vmTracks.length,2);assert.equal(vmTracks[1].active,true);
await vm.setTextTrack(vmTracks[0].id);assert.deepEqual(vmInstance.enabled,['en','captions']);
await vm.setTextTrack('');
console.log(JSON.stringify({provider_adapter_checks:10,status:'passed',environment:'SDK doubles; no live remote video'}));

// A revoked consent must also settle an SDK instance that never reaches ready.
for (const [name,adapter] of [['YT',youtube],['Vimeo',vimeo]]) {
 const signal=new AbortController(); let made;
 if (name==='YT') globalThis.YT={Player:class{constructor(){made=true;}destroy(){}}};
 else globalThis.Vimeo={Player:class{constructor(){made=true;}ready(){return new Promise(()=>{});}destroy(){return Promise.resolve();}on(){}}};
 const result=adapter.create({...box, append: frame => {box.append(frame); queueMicrotask(() => frame.onload?.());}}, {options:{reference:'12345',locale:'it-IT'}},()=>{},signal.signal);
 await new Promise(resolve=>setTimeout(resolve,0));assert.ok(made);signal.abort();
 await assert.rejects(result,{name:'AbortError'});
}
console.log(JSON.stringify({provider_pending_abort_checks:4,status:'passed'}));
const cf=await moduleFromFile(new URL('../plugins/jlmsvideo/cloudflarestream/media/js/player.js',import.meta.url));
let cfHandlers=0, cfPaused=0;
globalThis.Stream=()=>({currentTime:3,duration:10,playbackRate:1,paused:false,ended:false,
 addEventListener(){cfHandlers++;},removeEventListener(){cfHandlers--;},pause(){cfPaused++;}});
const cfPlayer=await cf.create(box,{options:{domain:'customer-ci.cloudflarestream.com',token:'a.b.c'}},()=>{},new AbortController().signal);
assert.match(frames.at(-1).src,/^https:\/\/customer-ci\.cloudflarestream\.com\/a\.b\.c\/iframe\?/);
assert.equal(new URL(frames.at(-1).src).searchParams.get('defaultTextTrack'),'fr-ca');
assert.equal((await cfPlayer.sample()).position_ms,3000);assert.equal(cfPlayer.playbackRates,undefined);cfPlayer.pause();assert.equal(cfPaused,1);
cfPlayer.destroy();assert.equal(cfHandlers,0);
globalThis.localStorage={getItem:()=>'<script>'};
const cfWithoutPreference=await cf.create(box,{options:{domain:'customer-ci.cloudflarestream.com',token:'a.b.c'}},()=>{},new AbortController().signal);
assert.equal(new URL(frames.at(-1).src).searchParams.has('defaultTextTrack'),false);cfWithoutPreference.destroy();
if(originalProviderStorage===undefined)delete globalThis.localStorage;else globalThis.localStorage=originalProviderStorage;
await assert.rejects(cf.create(box,{options:{domain:'evil.example',token:'a.b.c'}},()=>{},new AbortController().signal));
const cfAbort=new AbortController();
globalThis.Stream=()=>({duration:0,addEventListener(){},removeEventListener(){}});
const pendingCf=cf.create(box,{options:{domain:'customer-ci.cloudflarestream.com',token:'a.b.c'}},()=>{},cfAbort.signal);
await new Promise(resolve=>setTimeout(resolve,0));cfAbort.abort();await assert.rejects(pendingCf,{name:'AbortError'});
console.log(JSON.stringify({cloudflare_adapter_checks:6,status:'passed',environment:'Stream SDK double'}));
// Renewal keeps the telemetry session and monotone event IDs while recreating only the remote iframe.
const renewalConfig={...config,policy:'embed',provider:'cloudflarestream',urls:{save:'/save',renew:'/renew',close:'/close'},labels:{...config.labels,renewed:'renewed'}};
const renewal=new VideoLesson(renewalConfig,root);
renewal.session={session_id:'same-session',source_revision:1,duration_ms:10000,options:{renew_after_seconds:40}};
renewal.stopped=false;renewal.started=performance.now();renewal.aborter=new AbortController();
let oldDestroyed=0, created=0, seekPosition;
const sample=async()=>({position_ms:4000,duration_ms:10000,rate_milli:1000,playing:false});
renewal.player={sample,pause(){},destroy:async()=>oldDestroyed++};
renewal.adapter={create:async()=>{created++;return{sample,pause(){},destroy(){},seek:ms=>{seekPosition=ms;}};}};
renewal.transport=async(url,options)=>{
 const fields=Object.fromEntries(options.body);
 if(url==='/renew'){
  assert.equal(fields.session_id,'same-session');assert.equal(fields.consent,'1');
  return{ok:true,json:async()=>({success:true,data:{provider:'cloudflarestream',source_revision:1,options:{token:'new.token.signature',renew_after_seconds:40}}})};
 }
 return{ok:true,json:async()=>({success:true,data:{next_sequence:renewal.sequence+1,course_percent:0}})};
};
await renewal.renew();assert.equal(oldDestroyed,1);assert.equal(created,1);assert.equal(seekPosition,4000);
assert.equal(renewal.session.session_id,'same-session');assert.equal(renewal.session.options.token,'new.token.signature');
assert.equal(elements['#jlms-player-status'].textContent,'renewed');await renewal.destroy();
console.log(JSON.stringify({cloudflare_client_renew_checks:8,status:'passed'}));
const html5=await moduleFromFile(new URL('../plugins/jlmsvideo/html5/media/js/player.js',import.meta.url));
location.href='https://school.example/index.php?option=com_jlms';
let videoNode, removed=0, pauses=0;
document.createElement=tag=>{
 if(tag==='option')return {value:'',textContent:''};
 assert.equal(tag,'video');const handlers=new Map();
 const element={currentTime:2,duration:10,playbackRate:1,paused:false,ended:false,
  textTracks:[{language:'en',label:'English',kind:'captions',mode:'disabled'},{language:'it',label:'Italiano',kind:'subtitles',mode:'disabled'}],
  setAttribute(){},removeAttribute(){},load(){},pause(){pauses++;},remove(){removed++;},
  addEventListener:(event,handler)=>handlers.set(event,handler),removeEventListener:event=>handlers.delete(event),
  set src(value){this.url=value;queueMicrotask(()=>handlers.get('loadedmetadata')?.());},get src(){return this.url;},handlers};
 videoNode=element;return element;
};
const native=await html5.create(box,{options:{url:'/index.php?option=com_jlms&task=media.stream&enrollment_id=1&lesson_id=2&source_revision=3'}},()=>{},new AbortController().signal);
assert.equal(videoNode.preload,'metadata');assert.equal(videoNode.autoplay,false);assert.equal(videoNode.controls,true);assert.deepEqual(await native.playbackRates(),[0.5,0.75,1,1.25,1.5,1.75,2]);assert.equal(await native.setPlaybackRate(1.5),1.5);assert.equal(videoNode.playbackRate,1.5);
const nativeTracks=await native.textTracks();assert.equal(nativeTracks.length,2);await native.setTextTrack('1');assert.equal(videoNode.textTracks[1].mode,'showing');assert.equal(videoNode.textTracks[0].mode,'disabled');await native.setTextTrack('');assert.equal(videoNode.textTracks[1].mode,'disabled');
assert.equal((await native.sample()).position_ms,2000);native.seek(5000);assert.equal(videoNode.currentTime,5);
native.destroy();native.destroy();assert.equal(removed,1);assert.equal(videoNode.handlers.size,0);
await assert.rejects(html5.create(box,{options:{url:'https://elsewhere.example/private.mp4'}},()=>{},new AbortController().signal));
const localConsent=new VideoLesson({...config,provider:'html5',policy:'blocked'},root);
assert.equal(localConsent.allowed(),true);await localConsent.destroy();
console.log(JSON.stringify({html5_adapter_checks:9,status:'passed',environment:'native media-element double; no browser decoder'}));


const speedOptions=[0.5,0.75,1,1.25,1.5,1.75,2].map(value=>({value:String(value),hidden:false}));
const speedSelect={options:speedOptions,value:'1',addEventListener(){},removeEventListener(){}};
const speedControl={hidden:true};
const speedStatus={textContent:''};
const speedMount={replaceChildren(){}};
const speedRoot={querySelector:selector=>({'#jlms-player-status':speedStatus,'#jlms-player':speedMount,
  '#jlms-video-speed':speedSelect,'#jlms-video-speed-control':speedControl})[selector]};
const previousStorage=globalThis.localStorage;
let savedSpeed=null;
globalThis.localStorage={getItem:key=>key==='jdlearn.video.speed.v1'?savedSpeed:null,setItem:(key,value)=>{if(key==='jdlearn.video.speed.v1')savedSpeed=value;}};
const speedLesson=new VideoLesson({...config,labels:{...config.labels,rate_unavailable:'unsupported'}},speedRoot);
let appliedSpeed=1;
speedLesson.player={playbackRates:async()=>[0.5,1,1.5],setPlaybackRate:async rate=>{appliedSpeed=rate;return rate;},
  sample:async()=>({position_ms:1000,duration_ms:10000,rate_milli:Math.round(appliedSpeed*1000),playing:false}),pause(){},destroy:async()=>{}};
speedLesson.session={session_id:'speed',source_revision:1,duration_ms:10000};speedLesson.started=performance.now();speedLesson.stopped=false;
await speedLesson.configurePlaybackSpeed(speedLesson.player);
assert.equal(speedControl.hidden,false);assert.equal(speedOptions.find(option=>option.value==='0.75').hidden,true);
speedSelect.value='1.5';await speedLesson.changePlaybackRate();
assert.equal(appliedSpeed,1.5);assert.equal(savedSpeed,'1.5');assert.equal(speedLesson.queue.at(-1).rate_milli,1500);
appliedSpeed=1;await speedLesson.record('ratechange');assert.equal(speedSelect.value,'1');
speedLesson.session=null;speedLesson.queue=[];await speedLesson.destroy();
// STU-05: restore the browser preference on a fresh lesson, not just the original instance.
const restoredSpeed=new VideoLesson(config,speedRoot);
let restoredRate=1;
await restoredSpeed.configurePlaybackSpeed({playbackRates:async()=>[1,1.5,2],setPlaybackRate:async rate=>{restoredRate=rate;return rate;}});
assert.equal(restoredRate,1.5);assert.equal(speedSelect.value,'1.5');
await restoredSpeed.destroy();
const differentCapabilities=new VideoLesson(config,speedRoot);
await differentCapabilities.configurePlaybackSpeed({playbackRates:async()=>[0.5,1,2],setPlaybackRate:async rate=>rate});
assert.equal(speedSelect.value,'1');assert.equal(savedSpeed,'1.5');
await differentCapabilities.destroy();
const unsupportedLesson=new VideoLesson(config,speedRoot);
await unsupportedLesson.configurePlaybackSpeed({playbackRates:async()=>[1],setPlaybackRate:async rate=>rate});
assert.equal(speedControl.hidden,true);await unsupportedLesson.destroy();

// The saved caption language is applied only when a matching exposed track exists.
let captionTrack=''; let captionPreference='fr-CA';
Object.defineProperty(globalThis,'localStorage',{configurable:true,value:{getItem:key=>key==='jdlearn.video.language.v1'?captionPreference:null,
  setItem:(key,value)=>{if(key==='jdlearn.video.language.v1')captionPreference=value;},
  removeItem:key=>{if(key==='jdlearn.video.language.v1')captionPreference=null;}}});
const languageLesson=new VideoLesson(config,root);
languageLesson.player={textTracks:async()=>[
  {id:'en',language:'en',label:'English'},{id:'fr',language:'fr',label:'Français'}],
  setTextTrack:async id=>{captionTrack=id;}};
await languageLesson.configureCaptionLanguage(languageLesson.player);
assert.equal(elements['#jlms-video-language-control'].hidden,false);
assert.equal(captionTrack,'fr');assert.equal(elements['#jlms-video-language'].value,'fr');
assert.deepEqual(elements['#jlms-video-language'].options.map(option=>option.value),['','en','fr']);
assert.equal(elements['#jlms-video-language'].options[0].textContent,config.labels.error);
languageLesson.config.labels.captions_off='Disattivati';
await languageLesson.configureCaptionLanguage(languageLesson.player);
assert.equal(elements['#jlms-video-language'].options[0].textContent,'Disattivati');
elements['#jlms-video-language'].value='en';await languageLesson.changeCaptionLanguage();
assert.equal(captionTrack,'en');assert.equal(captionPreference,'en');
const freshLanguage=new VideoLesson(config,root);
await freshLanguage.configureCaptionLanguage({textTracks:async()=>[{id:'en-new',language:'en',label:'English'}],
  setTextTrack:async id=>{captionTrack=id;}});
assert.equal(captionTrack,'en-new');assert.equal(elements['#jlms-video-language'].value,'en');
await freshLanguage.destroy();
const absentLanguage=new VideoLesson(config,root);
await absentLanguage.configureCaptionLanguage({textTracks:async()=>[{id:'de',language:'de',label:'Deutsch'}],
  setTextTrack:async()=>{throw Error('must not select an unavailable saved language');}});
assert.equal(elements['#jlms-video-language'].value,'');assert.equal(captionPreference,'en');
await absentLanguage.destroy();
await languageLesson.configureCaptionLanguage(languageLesson.player);
elements['#jlms-video-language'].value='';await languageLesson.changeCaptionLanguage();
assert.equal(captionTrack,'');assert.equal(captionPreference,null);
await languageLesson.destroy();
// A separate browser or blocked storage defaults safely; no account progress is involved.
Object.defineProperty(globalThis,'localStorage',{configurable:true,value:{getItem(){throw Error('blocked');}}});
const noStorage=new VideoLesson(config,speedRoot);
await noStorage.configurePlaybackSpeed({playbackRates:async()=>[1,2],setPlaybackRate:async rate=>rate});
assert.equal(speedSelect.value,'1');assert.equal(speedControl.hidden,false);
await noStorage.destroy();
if(previousStorage===undefined) delete globalThis.localStorage; else Object.defineProperty(globalThis,'localStorage',{configurable:true,value:previousStorage});
console.log(JSON.stringify({player_preference_checks:23,status:'passed',coverage:'dynamic playback speed and caption tracks, local preferences, unsupported player, preview-safe presentation'}));

// A video's playback grant must not overlap the lesson.begin transaction on page load.
let releaseLessonBegin;
const lessonBeginPending = new Promise(resolve => { releaseLessonBegin = resolve; });
globalThis.__jlmsLessonBegin = {enrollment:1, lesson:2, settled:lessonBeginPending};
const serializedCalls=[];
const serializedLesson = new VideoLesson({...config,policy:'embed',provider:'youtube'}, root,
  async url => {
    serializedCalls.push(url);
    return {ok:true,json:async()=>({success:true,data:{provider:'youtube',session_id:'serialized',
      source_revision:1,duration_ms:10000,options:{}}})};
  }, async () => ({create:async()=>({destroy(){}, sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false})})}));
const gatedStart = serializedLesson.start();
await Promise.resolve();
assert.deepEqual(serializedCalls,[], 'playback must wait until lesson.begin settles');
releaseLessonBegin();
await gatedStart;
assert.deepEqual(serializedCalls,['/playback']);
assert.equal(serializedLesson.stopped,false);
await serializedLesson.stop(false);
await serializedLesson.destroy();
// A receipt for another lesson must never delay the current video.
globalThis.__jlmsLessonBegin = {enrollment:1,lesson:999,settled:new Promise(()=>{})};
const unrelatedCalls=[];
const unrelatedLesson = new VideoLesson({...config,policy:'embed',provider:'youtube'},root,
  async url => {unrelatedCalls.push(url);return {ok:true,json:async()=>({success:true,data:{provider:'youtube',
    session_id:'unrelated',source_revision:1,duration_ms:10000,options:{}}})};},
  async()=>({create:async()=>({destroy(){},sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false})})}));
await unrelatedLesson.start();
assert.deepEqual(unrelatedCalls,['/playback']);
await unrelatedLesson.stop(false);
await unrelatedLesson.destroy();
delete globalThis.__jlmsLessonBegin;
console.log(JSON.stringify({video_lesson_begin_serialization_checks:5,status:'passed'}));

// PRO-05: failure of any supported player must not turn a tracked lesson into
// a manual completion, nor allow a late ended event to award progress.
for (const provider of ['youtube', 'vimeo', 'cloudflarestream', 'html5']) {
  for (const phase of ['grant', 'adapter', 'playback']) {
    const requests = [];
    let emit;
    const failureLesson = new VideoLesson({
      ...config, policy:'embed', provider,
      labels:{...config.labels,startup_request:'request failed',startup_provider:'player failed'},
    }, root, async (url, options) => {
      requests.push(url);
      if (url === '/playback' && phase === 'grant') {
        return {ok:false,status:503,json:async()=>({success:false})};
      }
      if (url === '/playback') {
        return {ok:true,json:async()=>({success:true,data:{
          provider, session_id:'failure-session', source_revision:1,
          duration_ms:10000, tracking:true, options:{},
        }})};
      }
      throw Error('A failed player must not request completion or save progress');
    }, async () => ({create:async (_mount, _grant, onEvent) => {
      if (phase === 'adapter') throw Error('simulated adapter failure');
      emit = onEvent;
      return {sample:async()=>({position_ms:0,duration_ms:10000,rate_milli:1000,playing:false}),destroy(){}};
    }}));
    await failureLesson.start();
    if (phase === 'playback') {
      assert.equal(failureLesson.stopped,false);
      emit('error');
      // Allow the asynchronous teardown to finish before simulating a stale
      // callback from an SDK whose playback session has already been stopped.
      await new Promise(resolve=>setTimeout(resolve,0));
      emit('ended');
      await failureLesson.chain;
    }
    assert.equal(failureLesson.stopped,true,provider + ': ' + phase);
    assert.equal(failureLesson.tracking,false,provider + ': tracking stops');
    assert.deepEqual(requests,['/playback'],provider + ': no progress/completion write');
    assert.equal(elements['#jlms-youtube-finish'].hidden,true);
    assert.equal(elements['#jlms-player-status'].textContent,
      phase === 'grant' ? 'request failed' : 'player failed');
    // Teardown must not turn this deliberately failed session into a save.
    failureLesson.session=null;
    failureLesson.queue=[];
    await failureLesson.destroy();
  }
}
console.log(JSON.stringify({provider_failure_checks:12,status:'passed',environment:'common player lifecycle with SDK doubles'}));

// SCR-08: local help follows the decision without requesting access itself.
{
  const cmpElements={...elements};
  const help=cmpElements['#jlms-video-external-help']={hidden:true};
  const assistance=cmpElements['#jlms-video-external-assistance']={hidden:true};
  const retry=cmpElements['#jlms-video-startup-retry']={hidden:true};
  const preferences=cmpElements['#jlms-video-consent-preferences']={hidden:true};
  const uiEvents=new Map();
  for (const [label,control] of [['preferences',preferences],['retry',retry]]) {
    control.addEventListener=(name,action)=>uiEvents.set(label+':'+name,action);
    control.removeEventListener=name=>uiEvents.delete(label+':'+name);
  }
  let loads=0, opened=[];
  const old=window.JlmsConsent;
  const candidate=new VideoLesson({...config,provider:'vimeo',policy:'site_consent'}, {querySelector:k=>cmpElements[k]},
    async()=>{loads++;throw Error('consent not granted');},
    async()=>{loads++;throw Error('adapter not requested');});
  try {
    window.JlmsConsent={isAllowed:()=>false,openPreferences:key=>opened.push(key)};
    await candidate.start();
    assert.equal(help.hidden,false);
    assert.equal(preferences.hidden,false);
    assert.equal(retry.hidden,true);
    assert.equal(assistance.hidden,true);
    await uiEvents.get('preferences:click')();
    assert.deepEqual(opened,['vimeo']);
    assert.equal(candidate.allowed(),false);
    assert.equal(loads,0);

    window.JlmsConsent.openPreferences=()=>{throw Error('CMP not available');};
    await uiEvents.get('preferences:click')();
    assert.equal(assistance.hidden,false);
    window.JlmsConsent={isAllowed:()=>false,get openPreferences(){throw Error('CMP getter');}};
    candidate.message('consent');
    assert.equal(preferences.hidden,true);
    assert.equal(assistance.hidden,false);
    candidate.message('startup_provider');
    assert.equal(retry.hidden,false);
    assert.equal(assistance.hidden,true);
    candidate.message('policy');
    assert.equal(retry.hidden,true);
    assert.equal(assistance.hidden,false);
    candidate.message('ready');
    assert.equal(help.hidden,true);
    assert.equal(loads,0);
  } finally {
    await candidate.destroy();
    window.JlmsConsent=old;
  }
  assert.equal(uiEvents.size,0);
}
console.log(JSON.stringify({scr08_local_help:'passed'}));

// PERF-05: deterministic timers, the production adapter callback path, and one immutable in-flight batch.
assert.deepEqual([15,20,30,undefined].map(seconds=>[videoSaveDelay(seconds,0), videoSaveDelay(seconds,1)]),
  [[15000,17000],[18000,22000],[28000,30000],[18000,22000]]);
const perfOriginals=Object.fromEntries(['setTimeout','clearTimeout','performance']
  .map(k=>[k,Object.getOwnPropertyDescriptor(globalThis,k)]));
const oldRandom=Math.random;
try {
  let now=0,timerId=0,position=0,playing=true;
  const timers=new Map(), sends=[];
  globalThis.setTimeout=(callback,delay)=>{timers.set(++timerId,{callback,at:now+delay});return timerId;};
  globalThis.clearTimeout=id=>timers.delete(id);
  Object.defineProperty(globalThis,'performance',{configurable:true,value:{now:()=>now}});
  Math.random=()=>0.5;
  const candidate=new VideoLesson({...config,saveIntervalSeconds:30},root,async (url,options)=>{
    assert.equal(url,'/save');
    sends.push({body:options.body.toString(),at:now,keepalive:options.keepalive});
    if (sends.length===1) return {ok:false,status:503,json:async()=>{throw new SyntaxError('HTML outage');}};
    const batch=Number(options.body.get('sequence'));
    if (sends.length===3) return {ok:true,status:200,json:async()=>({success:true,data:{}})};
    return {ok:true,json:async()=>({success:true,data:{next_sequence:batch+1,lesson_completed:false,course_percent:0}})};
  });
  const tick=async()=>{
    assert.equal(timers.size,1);
    const [[id,{callback,at}]]=timers; timers.delete(id); now=at;
    await callback();
  };
  Object.assign(candidate,{session:{session_id:'perf05',source_revision:1,duration_ms:120000},
    stopped:false,started:0,player:{sample:async()=>({position_ms:position,duration_ms:120000,rate_milli:1000,playing}),
      pause(){playing=false;},destroy(){}}});
  candidate.schedule();
  await candidate.record('play');
  for(now=1000;now<=28000;now+=1000) { position=now;await candidate.record('position'); }
  assert.equal(sends.length,0,'sampling never sends a request');
  await tick();
  assert.equal(sends[0].at,29000);
  assert.equal(JSON.parse(new URLSearchParams(sends[0].body).get('events_json')).length,29);
  assert.ok(candidate.pending);
  position=29000;
  for(let i=0;i<5;i++) {await candidate.record('pause');await candidate.flushExtra();}
  assert.equal(sends.length,1,'pause cannot escape the retry deadline');
  assert.equal(timers.values().next().value.at,31250);
  await tick();
  assert.equal(sends[0].body,sends[1].body);
  assert.equal(candidate.sequence,2);
  assert.equal(timers.values().next().value.at,32250,'queued final events are coalesced behind the minimum gap');
  await tick();
  assert.equal(candidate.sequence,2,'incomplete acknowledgement does not consume the sequence');
  await tick();
  assert.equal(sends[2].body,sends[3].body);
  assert.equal(candidate.sequence,3);
  assert.equal(candidate.pending,null);
  for(let i=0;i<4;i++){now+=1000;await candidate.record('position');}
  assert.equal(candidate.queue.length,0,'there is no idle stream of paused samples');
  await tick();
  assert.equal(sends.length,4,'an idle timer does not issue a request');
  playing=true;
  for(let i=0;i<81;i++) await candidate.record('play');
  assert.equal(candidate.queue.length,80,'the in-memory queue is bounded');
  assert.equal(playing,false,'buffer saturation pauses playback rather than accumulating indefinitely');
  await candidate.flush(true);
  assert.equal(sends.at(-1).keepalive,true,'navigation sends a single bounded best effort write');
  assert.equal(JSON.parse(new URLSearchParams(sends.at(-1).body).get('events_json')).length,80);
  assert.ok(sends.at(-1).body.length<64000,'the largest tested body fits the browser keepalive budget');
  await candidate.stop(false);
  assert.equal(timers.size,0,'stopped playback cancels retry and cadence timers');
  candidate.session=null;
  await candidate.destroy();
} finally {
  Math.random=oldRandom;
  for(const [key,descriptor] of Object.entries(perfOriginals)) Object.defineProperty(globalThis,key,descriptor);
}
console.log(JSON.stringify({perf05_video_cadence:'passed',coverage:'cadence, immutable backoff, paused idle, navigation'}));

// Navigating while the final observation is queued behind the ordinary pause/end debounce
// must not discard an otherwise eligible save. Do not waive the retry deadline.
{
  const sends=[];
  const last = new VideoLesson({...config,policy:'embed'},root,async (url,options)=>{
    assert.equal(url,'/save');sends.push(options);
    return {ok:true,json:async()=>({success:true,data:{next_sequence:2,lesson_completed:true,course_percent:100}})};
  });
  const finalSample={id:1,type:'ended',position_ms:10000,client_ms:10000,rate_milli:1000,playing:false};
  Object.assign(last,{stopped:false,session:{session_id:'leave-video',source_revision:1},duration:10000,
    queue:[finalSample],extraSave:true,lastSaveAt:performance.now()});
  await last.flush(false);
  assert.equal(sends.length,0,'ordinary extra saves remain coalesced');
  last.retryAt=performance.now()+60000;
  await last.flush(true);
  assert.equal(sends.length,0,'navigation cannot skip the retry deadline');
  last.retryAt=0;
  await last.flush(true);
  assert.equal(sends.length,1,'navigation can flush the final queued sample without waiting for the debounce');
  assert.equal(sends[0].keepalive,true);
  assert.deepEqual(JSON.parse(sends[0].body.get('events_json')),[finalSample]);
  last.session=null;
  await last.destroy();
}
console.log(JSON.stringify({video_final_sample_on_exit:'passed'}));
