/** SEC-P4: real Chromium, production modules, intercepted provider SDKs.
 * No live provider, Joomla installation or site CMP is claimed by this fixture.
 */
import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const origin = 'https://school.example';
const providers = {
  youtube: {
    sdk: 'https://www.youtube.com/iframe_api',
    frame: 'https://www.youtube-nocookie.com/embed/',
    options: {reference: 'dQw4w9WgXcQ', locale: 'it-IT'},
    script: 'globalThis.YT={Player:class{constructor(frame,opts){queueMicrotask(()=>opts.events.onReady());}destroy(){}}};globalThis.onYouTubeIframeAPIReady();'
  },
  vimeo: {
    sdk: 'https://player.vimeo.com/api/player.js',
    frame: 'https://player.vimeo.com/video/',
    options: {reference: '12345'},
    script: 'globalThis.Vimeo={Player:class{constructor(frame){this.frame=frame;}ready(){return Promise.resolve();}on(){}off(){}destroy(){this.frame.remove();return Promise.resolve();}}};'
  },
  cloudflarestream: {
    sdk: 'https://embed.cloudflarestream.com/embed/sdk.latest.js',
    frame: 'https://customer-ci.cloudflarestream.com/',
    options: {domain: 'customer-ci.cloudflarestream.com', token: 'fixture.token.signature'},
    script: 'globalThis.Stream=()=>({duration:10,addEventListener(){},removeEventListener(){}});'
  }
};

async function snapshot(page) {
  return page.evaluate(async () => ({
    cookies: document.cookie,
    local: Object.keys(localStorage).sort(),
    session: Object.keys(sessionStorage).sort(),
    databases: (await indexedDB.databases()).map(db => db.name).sort(),
    caches: (await caches.keys()).sort(),
    accesses: [...window.storageAccesses]
  }));
}

export async function verifyPrivacyBrowser(browser) {
  const player = await readFile(new URL('../component/media/js/video.js', import.meta.url), 'utf8');
  let cases = 0;
  for (const [provider, fixture] of Object.entries(providers)) {
    const adapter = await readFile(new URL('../plugins/jlmsvideo/' + provider + '/media/js/player.js', import.meta.url), 'utf8');
    for (const viewport of [{width:1280,height:800}, {width:390,height:844}]) {
      const context = await browser.newContext({viewport, isMobile: viewport.width < 500, hasTouch: viewport.width < 500, serviceWorkers:'block'});
      const external = [], grants = [];
      try {
        await context.addInitScript(() => {
          if (window.top !== window) return;
          window.storageAccesses = [];
          for (const method of ['getItem','setItem','removeItem','clear']) {
            const original = Storage.prototype[method];
            Storage.prototype[method] = function (...args) {
              window.storageAccesses.push([this === localStorage ? 'local' : 'session',method,String(args[0] ?? '')]);
              return original.apply(this,args);
            };
          }
        });
        const config = {policy:'site_consent',provider,enrollment:1,lesson:2,token:'fixture',urls:{playback:'/grant'},
          labels:{consent:'consent',loading:'loading',error:'error',startup_request:'startup_request',startup_module:'startup_module',startup_provider:'startup_provider'}};
        await context.route('**/*', async route => {
          const url = route.request().url();
          if (url === origin + '/') {
            return route.fulfill({contentType:'text/html',body:'<!doctype html><meta name="viewport" content="width=device-width"><section id="fixture"><div id="jlms-player-status"></div><div id="jlms-player" data-title="Fixture"></div><div id="jlms-video-poster"></div></section><script type="module">import {VideoLesson} from "/media/com_jlms/js/video.js";window.fixture=new VideoLesson(' + JSON.stringify(config) + ',document.querySelector("#fixture"));await window.fixture.start();window.fixtureReady=true;</script>'});
          }
          if (url === origin + '/media/com_jlms/js/video.js') return route.fulfill({contentType:'text/javascript',body:player});
          if (url === origin + '/media/plg_jlmsvideo_' + provider + '/js/player.js') return route.fulfill({contentType:'text/javascript',body:adapter});
          if (url === origin + '/grant') {
            grants.push(route.request().method());
            return route.fulfill({json:{success:true,data:{provider,tracking:false,options:fixture.options}}});
          }
          if (url.startsWith(origin + '/')) return route.fulfill({status:404,body:''});
          external.push(url);
          if (url === fixture.sdk) return route.fulfill({contentType:'text/javascript',body:fixture.script});
          if (url.startsWith(fixture.frame)) return route.fulfill({contentType:'text/html',body:'<!doctype html><title>Intercepted player</title>'});
          return route.abort();
        });
        const page = await context.newPage();
        await page.goto(origin + '/');
        await page.waitForFunction(() => window.fixtureReady === true);
        const empty = {cookies:'',local:[],session:[],databases:[],caches:[],accesses:[]};
        assert.deepEqual(await snapshot(page),empty,provider + ': initial storage');
        for (const mode of ['absent','other','throw','nonboolean','denied']) {
          await page.evaluate(async ({mode,provider}) => {
            if (mode === 'absent') delete window.JlmsConsent;
            else window.JlmsConsent = {isAllowed:key => {
              if (mode === 'throw') throw Error('fixture CMP');
              if (mode === 'nonboolean') return 'true';
              return mode === 'other' && key !== provider;
            }};
            window.dispatchEvent(new Event('jlms:consent-changed'));
            await window.fixture.start();
          },{mode,provider});
          assert.deepEqual(external,[],provider + ': no third-party request in ' + mode);
          assert.deepEqual(grants,[],provider + ': no grant in ' + mode);
          assert.deepEqual(await snapshot(page),empty,provider + ': no storage access in ' + mode);
          assert.equal(await page.locator('#jlms-player iframe').count(),0);
          assert.equal((await context.cookies()).length,0);
        }
        await page.evaluate(async provider => {
          window.fixture.config.policy = 'blocked';
          window.JlmsConsent = {isAllowed:key => key === provider};
          await window.fixture.start();
          window.fixture.config.policy = 'site_consent';
        },provider);
        assert.deepEqual(external,[],provider + ': blocked policy overrides consent');
        assert.deepEqual(grants,[]);
        assert.deepEqual(await snapshot(page),empty);
        const iframeResponse = page.waitForResponse(response => response.url().startsWith(fixture.frame));
        await page.evaluate(provider => {
          window.JlmsConsent = {isAllowed:key => key === provider};
          window.dispatchEvent(new Event('jlms:consent-changed'));
        },provider);
        await iframeResponse;
        await page.waitForFunction(() => window.fixture.player && !window.fixture.starting);
        assert.equal(await page.locator('#jlms-player iframe').count(),1);
        assert.deepEqual(grants,['POST']);
        assert.ok(external.includes(fixture.sdk));
        assert.ok(external.some(url => url.startsWith(fixture.frame)));
        assert.ok(external.every(url => url === fixture.sdk || url.startsWith(fixture.frame)));
        await page.evaluate(() => {
          window.JlmsConsent = {isAllowed:() => false};
          window.dispatchEvent(new Event('jlms:consent-changed'));
        });
        await page.waitForFunction(() => window.fixture.stopped && !document.querySelector('#jlms-player iframe'));
        const count = external.length;
        await page.evaluate(async () => { await window.fixture.start(); });
        assert.equal(external.length,count,provider + ': no new launch after revocation');
        assert.deepEqual(grants,['POST']);
        const nextFrame = page.waitForResponse(response => response.url().startsWith(fixture.frame));
        await page.evaluate(provider => {
          window.JlmsConsent = {isAllowed:key => key === provider};
          window.dispatchEvent(new Event('jlms:consent-changed'));
        },provider);
        await nextFrame;
        await page.waitForFunction(() => window.fixture.player && !window.fixture.starting);
        assert.deepEqual(grants,['POST','POST'],provider + ': permission can be restored');
        await page.evaluate(async () => { window.JlmsConsent = {isAllowed:() => false}; await window.fixture.destroy(); });
        assert.equal(await page.locator('#jlms-player iframe').count(),0);
        const after = await snapshot(page);
        assert.deepEqual(after.local,[]);
        assert.deepEqual(after.session,[]);
        assert.deepEqual(after.databases,[]);
        assert.deepEqual(after.caches,[]);
        assert.equal(after.cookies,'');
        assert.equal((await context.cookies()).length,0);
        cases++;
      } finally { await context.close(); }
    }
  }
  console.log(JSON.stringify({sec_p4_browser_cases:cases,status:'passed',scope:'Chromium desktop/mobile viewport; intercepted SDK and iframe; not live CMP or provider acceptance'}));
}
