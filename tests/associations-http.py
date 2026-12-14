"""Native language switcher, routing and association manager on a disposable Joomla site."""
from pathlib import Path
from urllib.request import build_opener, HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin, urlencode
from http.cookiejar import CookieJar
from html.parser import HTMLParser
import json, os, re, subprocess, sys, time

root = Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE') != '1':
    raise RuntimeError('Disposable Joomla site required')
fixture = json.loads((root.parent / 'associations-fixture.json').read_text())
config = root / 'configuration.php'
original = config.read_text()
base = 'http://127.0.0.1:8093'
log = open(root.parent / 'associations-http.log', 'w+')
server = None
checks = 0

class Page(HTMLParser):
    def __init__(self, text):
        super().__init__(convert_charrefs=True)
        self.links = []
        self.canonicals = []
        self.meta = {}
        self.forms = []
        self.iframes = {}
        self.form = None
        self.anchor = None
        self.feed(text)
    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == 'link' and attrs.get('rel') == 'canonical':
            self.canonicals.append(attrs.get('href', ''))
        if tag == 'meta' and 'content' in attrs:
            self.meta[attrs.get('property') or attrs.get('name')] = attrs['content']
        if tag == 'a' and 'href' in attrs:
            self.anchor = attrs | {'_text':''}
            self.links.append(self.anchor)
        if tag == 'iframe' and attrs.get('id'):
            self.iframes[attrs['id']] = attrs
        if tag == 'form':
            self.form = {'action': attrs.get('action', ''), 'fields': {}}
            self.forms.append(self.form)
        if tag == 'input' and self.form is not None and 'name' in attrs:
            self.form['fields'][attrs['name']] = attrs.get('value', '')
    def handle_data(self, data):
        if self.anchor is not None: self.anchor['_text'] += data
    def handle_endtag(self, tag):
        if tag == 'form': self.form = None
        if tag == 'a': self.anchor = None

http = build_opener(HTTPCookieProcessor(CookieJar()))
def get(path):
    with http.open(urljoin(base, path), timeout=20) as response:
        return response.geturl(), response.read().decode('utf-8')
def expect(value, message):
    global checks
    if not value: raise RuntimeError(message)
    checks += 1
try:
    subprocess.run(['php', 'tests/associations-http-fixture.php', str(root)], check=True)
    fixture = json.loads((root.parent / 'associations-fixture.json').read_text())
    server = subprocess.Popen(['php', '-S', '127.0.0.1:8093', '-t', str(root)], stdout=log, stderr=log)
    for _ in range(40):
        try: get('/administrator/index.php'); break
        except OSError: time.sleep(.2)
    # CORE-05/06: exercise the native template and language override loaders
    # together on actual translated course pages. Never replace site-owned files.
    template = root / 'templates/cassiopeia/html/com_jlms/course/default.php'
    source = root / 'components/com_jlms/tmpl/course/default.php'
    overrides = {
        root / 'language/overrides/en-GB.override.ini': 'CORE06 English catalogue link',
        root / 'language/overrides/it-IT.override.ini': 'CORE06 Italian catalogue link',
    }
    created = []
    try:
        for path in [template, *overrides]:
            if path.exists():
                raise RuntimeError('Refusing to overwrite existing Joomla override: ' + str(path))
        template.parent.mkdir(parents=True, exist_ok=True)
        with template.open('x', encoding='utf-8') as output:
            created.append(template)
            output.write(source.read_text(encoding='utf-8') + '\n<!-- core05-native-course-override -->\n')
        for path, label in overrides.items():
            path.parent.mkdir(parents=True, exist_ok=True)
            with path.open('x', encoding='utf-8') as output:
                created.append(path)
                output.write('COM_JLMS_ALL_COURSES="' + label + '"\n')
        for language, course_id, label, other_label in [
            ('en', fixture['en'], 'CORE06 English catalogue link', 'CORE06 Italian catalogue link'),
            ('it', fixture['it'], 'CORE06 Italian catalogue link', 'CORE06 English catalogue link'),
        ]:
            _, rendered = get('/index.php?option=com_jlms&view=course&id=' + str(course_id) + '&lang=' + language)
            expect('<!-- core05-native-course-override -->' in rendered, 'CORE-05 native course override ' + language)
            expect('id="jlms-course"' in rendered, 'CORE-05 retains native course DOM ' + language)
            expect(label in rendered and other_label not in rendered, 'CORE-06 native language override ' + language)
            expect('PRIVATE_TRANSLATION_BODY' not in rendered, 'CORE-04/05 override does not expose protected lesson ' + language)
    finally:
        for path in reversed(created):
            path.unlink()
    _, restored = get('/index.php?option=com_jlms&view=course&id=' + str(fixture['en']) + '&lang=en')
    expect('core05-native-course-override' not in restored and 'CORE06 English catalogue link' not in restored,
           'CORE-05/06 fallback to shipped layout and language after removal')
    for sef in [0, 1]:
        changed, count = re.subn(r'public\s+\$sef\s*=\s*[^;]+;', f'public $sef = {sef};', original)
        if count != 1: raise RuntimeError('SEF configuration fixture missing')
        config.write_text(changed)
        _, html = get('/index.php?option=com_jlms&view=course&id=' + str(fixture['en']) + '&lang=en')
        expect('id="jlms-course"' in html and 'association-en' in html, 'English course sheet missing')
        page = Page(html)
        expect(not page.canonicals and 'noindex' in page.meta.get('robots', ''), 'Protected English course must not expose a public canonical')
        italian = next((a['href'] for a in page.links if a.get('_text', '').strip().startswith('Italiano')), None)
        expect(italian is not None, 'Native mod_languages Italian link absent')
        _, translated = get(italian)
        expect('id="jlms-course"' in translated and 'association-it' in translated, 'Native language switch must resolve associated course, not catalog home')
        translated_seo = Page(translated)
        expect(not translated_seo.canonicals and 'noindex' in translated_seo.meta.get('robots', ''), 'Protected translated course must remain non-indexable')
        expect('PRIVATE_TRANSLATION_BODY' not in translated and 'data-course-id="'+str(fixture['it'])+'"' in translated, 'Public translation contains no protected lesson body')
        _, untranslated = get('/index.php?option=com_jlms&view=course&id='+str(fixture['all'])+'&lang=en')
        target = next(a['href'] for a in Page(untranslated).links if a.get('_text', '').strip().startswith('Italiano'))
        _, fallback = get(target)
        expect('id="jlms-courses"' in fallback and 'id="jlms-course"' not in fallback, 'Missing translation uses native language home fallback')
        # The catalog and single-course teacher links must both open the dedicated profile.
        for language, teacher_name in (('en', 'Association teacher EN'), ('it', 'Docente associazione IT')):
            for url, link_class in [
                ('/index.php?option=com_jlms&view=courses&lang=' + language
                 + '&' + urlencode({'filter[search]': 'association-' + language}), 'jlms-course-card__teacher'),
                ('/index.php?option=com_jlms&view=course&id=' + str(fixture[language]) + '&lang=' + language
                 + '&Itemid=' + str(fixture['course_menus'][language]), 'jlms-course-teacher__identity'),
            ]:
                _, source = get(url)
                links = [a['href'] for a in Page(source).links
                         if link_class in a.get('class', '').split() and teacher_name in a['_text']]
                expect(bool(links), 'Expected teacher link in ' + link_class)
                for link in links:
                    _, profile = get(link)
                    menu_id = fixture['teacher_menus'][language]['default']
                    expect('id="jlms-teacher-profile"' in profile and 'itemid-' + str(menu_id) in profile
                           and teacher_name in profile,
                           'Teacher link uses dedicated menu, in SEF mode ' + str(sef) + ': ' + link_class)
        # CORE-07: dedicated native course menus, in both switch directions.
        for source_lang, target_lang, target_label in (('en', 'it', 'Italiano'), ('it', 'en', 'English')):
            source_id = fixture[source_lang]
            source_menu = fixture['course_menus'][source_lang]
            target_menu = fixture['course_menus'][target_lang]
            _, source_page = get('/index.php?option=com_jlms&view=course&id=' + str(source_id)
                                 + '&lang=' + source_lang + '&Itemid=' + str(source_menu))
            expect('id="jlms-course"' in source_page and 'itemid-' + str(source_menu) in source_page,
                   'CORE-07 direct course menu preserves its native context')
            switch = next((a['href'] for a in Page(source_page).links
                           if a.get('_text', '').strip().startswith(target_label)), None)
            expect(switch is not None, 'CORE-07 native reverse/forward switch exists')
            _, destination = get(switch)
            expect('id="jlms-course"' in destination
                   and 'data-course-id="' + str(fixture[target_lang]) + '"' in destination
                   and 'itemid-' + str(target_menu) in destination,
                   'CORE-07 translated course uses the destination menu and resource')
            expect('PRIVATE_TRANSLATION_BODY' not in destination,
                   'CORE-07 translated menu does not disclose protected lesson content')
        teacher_url = ('/index.php?option=com_jlms&view=teacher&id='
            + str(fixture['teacher_en']) + '&lang=en')
        _, teacher_english = get(teacher_url)
        expect('id="jlms-teacher-profile"' in teacher_english
            and 'Association teacher EN' in teacher_english,
            'Direct English teacher profile route renders under SEF mode ' + str(sef))
        teacher_page = Page(teacher_english)
        teacher_italian = next((a['href'] for a in teacher_page.links
            if a.get('_text', '').strip().startswith('Italiano')), None)
        expect(teacher_italian is not None,
            'Native language switch is available on the teacher profile in SEF mode ' + str(sef))
        _, translated_teacher = get(teacher_italian)
        expect('id="jlms-teacher-profile"' in translated_teacher
            and 'Docente associazione IT' in translated_teacher
            and 'Docente associazione IT biography' in translated_teacher,
            'Teacher language switch resolves the associated Italian profile in SEF mode ' + str(sef))
        # AC-124: both native menu layouts, direct links and actual language switch.
        for layout in ('default', 'courses'):
            menu_id = fixture['teacher_menus']['en'][layout]
            target_menu = fixture['teacher_menus']['it'][layout]
            route = teacher_url + '&layout=' + layout + '&Itemid=' + str(menu_id)
            _, menu_teacher = get(route)
            expect(
                'id="jlms-teacher-profile"' in menu_teacher and 'itemid-' + str(menu_id) in menu_teacher,
                'Teacher direct native menu uses the selected context',
            )
            expect(
                ('id="jlms-teacher-presentation"' in menu_teacher) == (layout == 'default'),
                'Teacher layout must render presentation only for the full profile',
            )
            # Restrict assertions to the teacher course list, not menu/module labels.
            courses = menu_teacher.split('id="jlms-teacher-courses"', 1)[1].split('</ul>', 1)[0]
            expect(
                'association-en' in courses and 'association-other-en' not in courses
                and 'association-it' not in courses,
                'Teacher courses are scoped to published content in the active language',
            )
            switch = next(
                a['href'] for a in Page(menu_teacher).links if a.get('_text', '').strip().startswith('Italiano')
            )
            _, translated_menu = get(switch)
            expect(
                'id="jlms-teacher-profile"' in translated_menu
                and 'Docente associazione IT' in translated_menu
                and 'itemid-' + str(target_menu) in translated_menu,
                'Teacher language switch selects the corresponding destination layout menu',
            )
            expect(
                ('id="jlms-teacher-presentation"' in translated_menu) == (layout == 'default'),
                'Teacher language switch preserves the selected layout',
            )
            courses = translated_menu.split('id="jlms-teacher-courses"', 1)[1].split('</ul>', 1)[0]
            expect(
                'association-it' in courses and 'association-en' not in courses,
                'Translated teacher lists only courses visible in the destination language',
            )
        wrong_language = '/index.php?option=com_jlms&view=teacher&id=' + str(fixture['teacher_it']) + '&lang=en'
        try:
            get(wrong_language)
        except HTTPError as error:
            expect(error.code == 404, 'Direct teacher request in the wrong language fails closed')
        else:
            raise RuntimeError('Direct wrong-language teacher profile did not fail closed')
    tagged_route = ('/index.php?option=com_tags&view=tag&'
                    + urlencode({'id[0]': fixture['native_tag'], 'lang': 'en'}) + '&Itemid=')
    _, tagged = get(tagged_route + str(fixture['tag_menus']['all']))
    expect('association-en' in tagged and 'CI tagged native article' in tagged,
           'Native Tagged Items lists the public course promotion and ordinary article')
    expect('association-other-en' not in tagged and 'association-tag-hidden' not in tagged,
           'Tagged Items hides a draft and respects restricted ancestor categories')
    expect('PRIVATE_TRANSLATION_BODY' not in tagged,
           'Tagged promotion does not reveal lesson content')
    _, filtered_tags = get(tagged_route + str(fixture['tag_menus']['courses'])
                           + '&' + urlencode({'types[0]': fixture['native_tag_type']}))
    expect('association-en' in filtered_tags and 'CI tagged native article' not in filtered_tags,
           'Native tag filter includes the JD Learn course type without articles')
    course_link = next(a['href'] for a in Page(filtered_tags).links if a['_text'].strip() == 'association-en')
    _, public_course = get(course_link)
    expect('id="jlms-course"' in public_course and 'PRIVATE_TRANSLATION_BODY' not in public_course,
           'Native tagged result opens the public promotional sheet, not reserved delivery')
    url, html = get('/administrator/index.php')
    login = next(f for f in Page(html).forms if 'username' in f['fields'])
    data = login['fields'] | {'username':'cioperator','passwd':'Ci-only-Long-Password-2026'}
    with http.open(urljoin(url, login['action']), data=urlencode(data).encode(), timeout=20) as response: response.read()
    native_workflow = '/administrator/index.php?option=com_workflow&extension=com_jlms.course'
    workflow_id = str(fixture['workflow'])
    _, stages = get(native_workflow + '&view=stages&workflow_id=' + workflow_id)
    expect('In review' in stages and 'COM_JLMS_IN_REVIEW' not in stages,
           'Native Joomla stage list loads the JD Learn backend language')
    _, transitions = get(native_workflow + '&view=transitions&workflow_id=' + workflow_id)
    expect('Send new course for review' in transitions and 'COM_JLMS_SUBMIT_REVIEW_DRAFT' not in transitions,
           'Native Joomla transition list renders the translated stored keys')
    _, html = get('/administrator/index.php?option=com_associations&view=associations&itemtype=com_jlms.course&language=en-GB')
    expect('association-en' in html and 'association-it' in html, 'Core associations manager must list courses with mapped access/category fields')
    _, side_by_side = get(
        '/administrator/index.php?option=com_associations&view=association&layout=edit&task=association.edit'
        '&itemtype=com_jlms.course&id=' + str(fixture['en'])
    )
    expect('reference-association' in side_by_side and 'target-association' in side_by_side,
           'Native association manager opens the paired editors for a published course')
    native_pair_url = (
        '/administrator/index.php?option=com_associations&view=association&layout=edit&task=association.edit'
        '&itemtype=com_jlms.course&id=' + str(fixture['aside_en'])
    )
    _, pair = get(native_pair_url)
    native_frames = Page(pair).iframes
    _, _ = get(urljoin(base + '/administrator/', native_frames['reference-association']['src']))
    target_uri = urljoin(base + '/administrator/', native_frames['target-association']['data-editurl'])
    target_uri += '&task=course.edit&id=' + str(fixture['aside_it'])
    # Model the native sidebyside.js payload after Select Target. The target's
    # own ID is mirrored in its language selector and the other language holds
    # the reference. Exercise the real tokenised Joomla course.apply endpoint.
    for marker in ('Initial native target summary', 'Existing native target summary'):
        _, target_html = get(target_uri)
        target_form = next(form for form in Page(target_html).forms if 'jform[revision]' in form['fields'])
        target_fields = target_form['fields'] | {
            'task': 'course.apply', 'jform[language]': 'it-IT', 'jform[catid]': fixture['catid'],
            'jform[catalog_access]': 1, 'jform[content_access]': 2, 'jform[enrollment_mode]': 'auto',
            'jform[summary]': marker, 'jform[associations][en-GB]': fixture['aside_en'],
            'jform[associations][it-IT]': fixture['aside_it'],
        }
        action = urljoin(base + '/administrator/', target_form['action'])
        with http.open(action, data=urlencode(target_fields).encode(), timeout=20) as response:
            saved_target = response.read().decode('utf-8')
        expect('Invalid course translation' not in saved_target and marker in saved_target,
               'Save Target must accept the native selector payload')
        _, reopened_target = get(target_uri)
        expect(marker in reopened_target, 'The target summary is persisted on reopening')
        subprocess.run(
            ['php', 'tests/associations-http-fixture.php', str(root), 'verify-target', marker], check=True
        )
    _, html = get('/administrator/index.php?option=com_jlms&task=course.edit&id='+str(fixture['other_en']))
    expect('id="jlms-course-associations"' in html and 'jform[associations][it-IT]' in html, 'Native course editor association controls missing')
    editor = next(f for f in Page(html).forms if 'jform[revision]' in f['fields'])
    fields = editor['fields'] | {'task':'course.apply','jform[catid]':fixture['catid'],'jform[language]':'en-GB',
        'jform[catalog_access]':1,'jform[content_access]':2,'jform[enrollment_mode]':'auto',
        'jform[associations][en-GB]':0,'jform[associations][it-IT]':fixture['other_it']}
    with http.open(urljoin(base,editor['action']),data=urlencode(fields).encode(),timeout=20) as response:
        saved=response.read().decode('utf-8')
    expect('id="jlms-course-associations"' in saved and re.search(r'<option[^>]+value="'+str(fixture['other_it'])+r'"[^>]+selected',saved), 'Native HTTP save must retain selected translation')
    subprocess.run(['php','tests/associations-http-fixture.php',str(root),'verify'],check=True)
    print(json.dumps({'native_multilingual_http_checks':checks,'sef_modes':[0,1],'status':'passed'}))
except Exception:
    log.flush(); log.seek(0); print(log.read()[-12000:], file=sys.stderr)
    raise
finally:
    config.write_text(original)
    if server is not None:
        server.terminate()
        try: server.wait(timeout=5)
        except subprocess.TimeoutExpired: server.kill(); server.wait()
    subprocess.run(['php', 'tests/associations-http-fixture.php', str(root), 'disable'], check=True)
    log.close()
