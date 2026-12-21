/** UI-27: controlled browser fixtures of the distributed frontend primitives.
 * These are not Joomla page renders or a WCAG certification. Installed-site
 * template/override and ACL regressions run separately in the HTTP suites.
 */
import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';

const long = 'LongUnbrokenContent'.repeat(22);
const heading = '<header><h1>' + long + '</h1></header>';
const action = '<a class="jlms-button" href="#destination">Open course</a>';
const state = '<p data-jlms-state-display="success"><span class="jlms-state-icon" aria-hidden="true"></span>Completed</p>';
const card = '<article class="jlms-card jlms-course-card"><div class="jlms-course-card__content"><h2>' + long + '</h2><p>' + long + '</p>' + action + '</div></article>';
// Joomla system switcher geometry, independent of the selected template.
const switcher = '<fieldset><legend>Decorative image</legend><div class="switcher" style="width:18rem"><input type="radio" name="decorative" id="fixture-decorative-no" checked><label for="fixture-decorative-no">No</label><input type="radio" name="decorative" id="fixture-decorative-yes"><label for="fixture-decorative-yes">Yes</label></div></fieldset>';
const form = '<form><fieldset><legend>' + long + '</legend><label for="fixture-input">Search</label><input id="fixture-input" type="search" value="Example"><button class="btn btn-primary" type="submit">Apply</button></fieldset></form>';
const media = '<div class="jlms-lesson__body"><img alt="Illustration" width="1200" height="300" src="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22300%22/%3E"><pre>' + long + '</pre></div>';
const artwork = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%22120%22/%3E';
const layoutImage = '<img src="' + artwork + '" width="640" height="360" decoding="async" alt="Cover">';
const grid = '<div class="jlms-course-grid">' + card + '</div>';
const fixtures = {
 courses: ['jlms-catalog', '<details class="jlms-catalog-disclosure"><summary>Filters</summary>' + form + '</details>' + grid],
 course: ['jlms-course', '<div id="jlms-course-cover" class="jlms-course-cover">' + layoutImage +
   '</div><div class="jlms-module"><details><summary>Programme</summary><p>' + long + '</p></details>' + action + '</div>'],
 coursemessage: ['', '<section id="jlms-course-communication"><form>' +
   '<label for="fixture-message-subject">Subject</label><input id="fixture-message-subject" type="text" required>' +
   '<label for="fixture-message-body">Message</label><textarea id="fixture-message-body" required></textarea>' +
   '<fieldset><legend>Recipients</legend><label><input type="checkbox" checked>Sample learner</label></fieldset>' +
   '<button type="submit">Preview message</button></form></section>'],
 pathways: ['jlms-catalog jlms-pathways-catalog', '<div class="jlms-pathway-card__cover">' +
   layoutImage.replace('decoding=', 'loading="lazy" decoding=') + '</div>' + grid],
 pathway: ['jlms-course-page jlms-pathway-page', '<div class="jlms-pathway-timeline"><article class="jlms-card jlms-pathway-timeline__card"><h2 class="jlms-pathway-timeline__title">' + long + '</h2>' + state + action + '</article></div>'],
 categories: ['jlms-categories', '<div class="jlms-category-grid"><article class="jlms-card jlms-category-card"><h2>' + long + '</h2>' + action + '</article></div>'],
 category: ['jlms-category', grid],
 dashboard: ['jlms-dashboard jlms-learner-overview', '<div class="jlms-my-course-grid"><article class="jlms-card jlms-my-course"><h2>' + long + '</h2>' + state + action + '</article></div>'],
 mycourses: ['jlms-dashboard jlms-my-courses-view', '<div class="jlms-my-course-grid"><article class="jlms-card jlms-my-course"><h2>' + long + '</h2>' + state + action + '</article></div>'],
 mycertificates: ['jlms-dashboard jlms-my-certificates-view', '<div class="jlms-my-course-grid"><article class="jlms-card"><h2>' + long + '</h2>' + action + '</article></div>'],
 preferences: ['jlms-dashboard jlms-preferences-view', form],
 classroom: ['jlms-classroom', '<article class="jlms-lesson-content">' + media + state + action + '</article>'],
 quiz: ['jlms-quiz', '<fieldset class="jlms-quiz-question"><legend>' + long + '</legend><div class="jlms-quiz-question__option"><input id="answer" type="radio" name="answer"><label for="answer">' + long + '</label></div><button class="btn btn-primary">Submit</button></fieldset>' + state],
 teacher: ['jlms-teacher-profile--full', grid],
 teacheredit: ['form-validate', form.replace('<form>', '<div>').replace('</form>', '</div>') + switcher],
 teachers: ['jlms-catalog jlms-teachers-catalog', grid],
 lessonpreview: ['jlms-course', media + action],
 mailconsentrevoke: ['jlms-mail-consent-revoke', '<section class="jlms-card jlms-mail-consent-revoke__panel">' + state + action + '</section>'],
};

export async function verifyFrontendVisual(browser) {
 const registry = JSON.parse(await readFile(new URL('../docs/FRONTEND_DOM_CONTRACTS_1.0.0.json', import.meta.url), 'utf8'));
 const essential = await readFile(new URL('../component/media/css/essential.css', import.meta.url), 'utf8');
 const site = await readFile(new URL('../component/media/css/site.css', import.meta.url), 'utf8');
 assert.deepEqual(Object.keys(fixtures).sort(), Object.keys(registry.views).sort());
 const alternate = await readFile(new URL('../component/site/tmpl/teacher/courses.php', import.meta.url), 'utf8');
 assert.ok(alternate.includes("require __DIR__ . '/default.php'"));
 const entries = [...Object.entries(fixtures), ['teacher/courses', ['jlms-teacher-profile--compact', grid]]];
 let checks = 0;
 const page = await browser.newPage({viewport:{width:1280,height:850}});
 try {
  // Reported Cassiopeia colors, with no custom on-primary token.
  await page.setContent('<style>:root{--cassiopeia-color-primary:#112855;--body-color:#22262a}'
   + 'body{color:var(--body-color)} a:hover{color:var(--body-color)}' + site + '</style>'
   + '<section class="jlms-my-courses-view"><nav data-jlms-progress-tabs>'
   + '<a href="#all" aria-current="page">All courses</a><a href="#progress">In progress</a></nav></section>');
  const activeColors = async active => active.evaluate(el => {
   const style = getComputedStyle(el);
   return [style.color, style.backgroundColor];
  });
  await page.keyboard.press('Tab');
  const current = page.locator('[aria-current="page"]');
  assert.deepEqual(await activeColors(current), ['rgb(255, 255, 255)', 'rgb(17, 40, 85)']);
  assert.ok(await current.evaluate(el => el.matches(':focus-visible') && parseFloat(getComputedStyle(el).outlineWidth) >= 2));
  await current.hover();
  assert.deepEqual(await activeColors(current), ['rgb(255, 255, 255)', 'rgb(17, 40, 85)']);
  await page.locator('[data-jlms-progress-tabs]').evaluate(nav => {
   nav.firstElementChild.removeAttribute('aria-current');
   nav.lastElementChild.setAttribute('aria-current', 'page');
  });
  assert.equal(await current.textContent(), 'In progress');
  assert.deepEqual(await activeColors(current), ['rgb(255, 255, 255)', 'rgb(17, 40, 85)']);

  // Stock Cassiopeia loads this navigation rule after component CSS.
  // #2203: keep the desktop outline sticky and preserve both compact resets.
  await page.setContent('<style>' + site + '.container-component nav{position:relative}</style>'
   + '<main class="container-component"><section id="jlms-classroom" class="jlms-classroom">'
   + '<div id="jlms-classroom-layout"><nav id="jlms-classroom-outline">Programme</nav>'
   + '<article id="jlms-lesson-content">Lesson</article></div></section></main>');
  const outlinePosition = () => page.locator('#jlms-classroom-outline').evaluate(el => getComputedStyle(el).position);
  assert.equal(await outlinePosition(), 'sticky', 'Cassiopeia desktop syllabus stays sticky');
  await page.setViewportSize({width:1280,height:550});
  assert.equal(await outlinePosition(), 'static', 'short viewport switches off sticky');
  await page.setViewportSize({width:360,height:850});
  assert.equal(await outlinePosition(), 'static', 'narrow viewport switches off sticky');
  for (const [view, [classes, content]] of entries) {
   const contract = registry.views[view.split('/')[0]];
   const source = await readFile(new URL('../' + contract.layout, import.meta.url), 'utf8');
   assert.ok(source.includes('id="' + contract.root + '"'), view);
   for (const mode of ['default', 'independent', 'essential']) {
    for (const width of [320, 768, 1280]) {
     await page.setViewportSize({width,height:850});
     const custom = mode === 'independent';
     const narrow = view === 'teacheredit' ? '85%' : '100%';
     const host = custom ? 'width:min(' + narrow + ', 38rem);font-family:serif;' : 'width:100%;';
     const tokens = custom ? '--jlms-color-primary:#243b60;--jlms-color-on-primary:#fff;--jlms-color-surface:#fff;--jlms-color-text:#17263d;--jlms-radius:1rem;' : '';
     const rootTag = view === 'teacheredit' ? 'form' : 'section';
     await page.setContent('<!doctype html><html lang="en"><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:0;font:16px sans-serif;color:#17263d;background:#fff}'+essential+(mode==='essential'?'':site)+'</style><body><button id="outside">Host control</button><main style="'+host+'"><'+rootTag+' id="'+contract.root+'" class="'+classes+'" style="'+tokens+'">'+heading+content+'<p id="destination">End</p></'+rootTag+'></main></body></html>');
     const root = page.locator('#'+contract.root);
     const label = view + '/' + mode + '/' + width;
     const geometry = await root.evaluate(el=>({scroll:el.scrollWidth,client:el.clientWidth,doc:document.documentElement.scrollWidth,viewport:innerWidth}));
     assert.ok(geometry.scroll <= geometry.client + 2 && geometry.doc <= geometry.viewport + 2, label+' overflow '+JSON.stringify(geometry));
     if (view === 'teacheredit') {
      const switcherFits = await root.locator('.switcher').evaluate(el =>
       el.getBoundingClientRect().right <= el.closest('form').getBoundingClientRect().right);
      assert.ok(switcherFits,label+' native switcher reflows within the teacher form');
     }
     if (mode!=='essential' && ['course','pathways'].includes(view)) {
      const expectedFit = view === 'course' ? 'contain' : 'cover';
      const image = root.locator('img').first();
      await image.evaluate(el=>el.decode());
      const box = await image.evaluate(el=>({width:el.clientWidth,height:el.clientHeight,
       fit:getComputedStyle(el).objectFit,natural:el.naturalWidth}));
      assert.equal(box.fit,expectedFit,label+' editorial crop policy');
      assert.ok(box.width>0 && box.natural===60 && Math.abs(box.height-box.width*9/16)<=1,label+' reserved ratio');
     }
     const control = root.locator('a[href], button:not([disabled]), input:not([type=hidden]), summary').first();
     assert.ok(await control.isVisible(), label+' first control visible');
     await page.locator('#outside').focus();
     await page.keyboard.press('Tab');
     assert.ok(await control.evaluate(el=>document.activeElement===el && el.matches(':focus-visible') && getComputedStyle(el).outlineStyle!=='none' && parseFloat(getComputedStyle(el).outlineWidth)>=2), label+' keyboard focus');
     // ACC-01: native controls retain a readable name, and details open from the keyboard.
     if (await control.evaluate(el=>el.tagName==='SUMMARY')) {
      assert.ok((await control.textContent()).trim(),label+' summary name');
      await page.keyboard.press('Enter');
      assert.ok(await control.evaluate(el=>el.parentElement.open),label+' keyboard disclosure');
     }
     for(const input of await root.locator('input:not([type=hidden]),select,textarea').all()){
      if(await input.isVisible()){
       assert.ok(await input.evaluate(el=>Array.from(el.labels||[]).some(l=>l.textContent.trim())||
        !!el.getAttribute('aria-label')||!!el.getAttribute('aria-labelledby')),label+' form control name');
      }
     }
     await page.keyboard.press('Shift+Tab');
     assert.ok(await page.locator('#outside').evaluate(el=>document.activeElement===el),label+' reverse keyboard navigation');
     await page.keyboard.press('Tab');
     if (mode!=='essential' && await control.evaluate(el=>el.matches('.jlms-button,.btn-primary'))) {
      const contrast = await control.evaluate(el=>{
       const s=getComputedStyle(el);
       const lum=c=>{const rgb=c.match(/\d+(?:\.\d+)?/g).slice(0,3).map(v=>{const x=Number(v)/255;return x<=.04045?x/12.92:((x+.055)/1.055)**2.4;});return .2126*rgb[0]+.7152*rgb[1]+.0722*rgb[2];};
       const values=[lum(s.color),lum(s.backgroundColor)].sort((a,b)=>a-b);
       return (values[1]+.05)/(values[0]+.05);
      });
      assert.ok(contrast>=4.5,label+' primary action contrast '+contrast);
     }
     for(const status of await root.locator('[data-jlms-state-display]').all()){
      assert.ok((await status.textContent()).trim(),label+' text state');
      assert.equal(await status.locator('.jlms-state-icon').getAttribute('aria-hidden'),'true',label);
     }
     const outside = await page.locator('#outside').evaluate(el=>getComputedStyle(el).borderRadius);
     assert.notEqual(outside,'16px',label+' host control isolation');
     checks++;
    }
   }
  }
 } finally {await page.close();}
 console.log(JSON.stringify({visual09_browser_cases:checks,views:entries.length,status:'passed',scope:'controlled fixtures; installed Joomla and manual acceptance separate'}));
}
