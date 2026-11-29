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
assert.equal(vimeo.mapVimeoError(new Error('private provider text')), 'vimeo_playback');
assert.equal(cloudflare.mapCloudflareError({message:'private provider text'}), 'cloudflare_playback');

globalThis.window = {addEventListener(){}, removeEventListener(){}};
globalThis.document = {addEventListener(){}, removeEventListener(){}, hidden:false};
const source = (await readFile(new URL('../component/media/js/video.js', import.meta.url), 'utf8'))
  .replaceAll('import.meta.url', JSON.stringify('https://school.example/media/com_jlms/js/video.js'));
const {VideoLesson} = await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));
const status = {textContent:''};
const root = {querySelector:selector => selector === '#jlms-player-status' ? status : null};
const keys = ['youtube_invalid','youtube_playback','youtube_missing','youtube_timeout','youtube_embed','youtube_referrer',
  'vimeo_sdk','vimeo_timeout','vimeo_restricted','vimeo_password','vimeo_playback',
  'cloudflare_sdk','cloudflare_timeout','cloudflare_playback'];
const labels = Object.fromEntries(keys.map(key => [key, 'translated:' + key]));
const lesson = new VideoLesson({provider:'youtube',policy:'embed',labels}, root);
lesson.stop = async () => {};
for (const key of keys) {
  lesson.handleAdapterEvent('error', key);
  assert.equal(status.textContent, labels[key], 'allowlisted localized message for ' + key);
}
console.log(JSON.stringify({provider_error_contracts:20,status:'passed',environment:'provider error mappers; no live provider calls'}));
