"""Private owner history, Joomla forms, native menus and read-only resume via real HTTP."""
from pathlib import Path
import runpy
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlsplit,parse_qs
from http.cookiejar import CookieJar
from html.parser import HTMLParser
import json,os,re,subprocess,sys,time
verify_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify']
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
f=json.loads((root.parent/'dashboard-fixture.json').read_text());base='http://127.0.0.1:8093'
config = root / 'configuration.php'
original = config.read_text()
log = open(root.parent / 'dashboard-http.log', 'w+')
server = None
checks = 0
navActivated = False
viewLevelRevoked = False
class Page(HTMLParser):
 def __init__(self,text):super().__init__(convert_charrefs=True);self.forms=[];self.form=None;self.links=[];self.ids=[];self.feed(text)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if 'id'in a:self.ids.append(a['id'])
  if tag=='a'and'href'in a:self.links.append(a)
  if tag=='form':self.form={'id':a.get('id',''),'action':a.get('action',''),'fields':{}};self.forms.append(self.form)
  if tag=='input'and self.form is not None and'name'in a:self.form['fields'][a['name']]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.form=None
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(http,path,data=None,expected=200):
 try:
  with http.open(urljoin(base,path),data=None if data is None else urlencode(data).encode(),timeout=20)as r:status=r.status;url=r.geturl();headers=r.headers;text=r.read().decode('utf-8')
 except HTTPError as e:status=e.code;url=e.geturl();headers=e.headers;text=e.read().decode('utf-8',errors='replace')
 if status!=expected:raise RuntimeError('HTTP '+str(status)+' expected '+str(expected)+'; '+re.sub('<[^>]+>',' ',text)[-4000:])
 if status == 200 and '/administrator/' not in url:
  verify_rendered_dom(text)
 return url,text,headers
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1
def fixture(mode):return subprocess.check_output(['php','tests/dashboard-http-fixture.php',str(root),mode],text=True)
def login(http,name):
 url,html,_=request(http,'/index.php?option=com_users&view=login&lang=en');form=next(x for x in Page(html).forms if'username'in x['fields']and'password'in x['fields'])
 request(http,urljoin(url,form['action']),form['fields']|{'username':name,'password':'Ci-only-Dashboard-Password-2026'})
def enrollments(html):return set(map(int,re.findall(r'data-enrollment-id="([1-9][0-9]*)"',html)))
def card(html,enrollment):
 match=re.search(r'<article\b[^>]*id="jlms-my-course-'+str(enrollment)+r'"[^>]*>.*?</article>',html,re.S)
 if not match:
  raise RuntimeError('Missing rendered learner card '+str(enrollment))
 return match.group(0)
def blocked_card(html,enrollment,message):
 markup=card(html,enrollment)
 expect('jlms-my-course__next-action' in markup and message in markup,
  'blocked card shows its specific next action: '+str(enrollment))
 expect('jlms-my-course-resume-'+str(enrollment) not in markup,
  'blocked card has no resume/review action: '+str(enrollment))
def submit_progress_filter(http,url,html,menu_id,sef):
 form=next(x for x in Page(html).forms if x['id']=='jlms-dashboard-filters')
 action=urlsplit(urljoin(url,form['action']))
 fields=form['fields']|{'filter[progress]':'completed'}
 if not sef:
  expect(fields.get('Itemid')==str(menu_id),'GET form carries routed Itemid')
  language=parse_qs(action.query).get('lang')
  if language:
   expect(fields.get('lang')==language[0],'GET form carries routed language')
 # Match browser GET form submission: replace, do not append to, the query.
 target=action._replace(query=urlencode(fields),fragment='').geturl()
 _,filtered,_=request(http,target)
 expect('itemid-'+str(menu_id) in filtered,'Progress filter preserves active Joomla menu')
 expect(enrollments(filtered)=={f['completed']},'Context-preserving GET form filters completed history')
dashboard='/index.php?option=com_jlms&view=mycourses&lang=en'
overview='/index.php?option=com_jlms&view=dashboard&lang=en'
resume='/index.php?option=com_jlms&task=enrollment.resume&id='
try:
 fixture('enable');before=json.loads(fixture('snapshot'))
 server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
 guest=client()
 for _ in range(40):
  try:request(guest,'/index.php?option=com_jlms&view=courses&lang=en');break
  except OSError:time.sleep(.2)
 fixture('pagecache_on')
 try:
  catalog_url='/index.php?option=com_jlms&view=courses&lang=en&perf06=1'
  for _ in range(2):
   _,catalog_html,catalog_headers=request(client(),catalog_url)
   expect('jlms-catalog' in catalog_html and 'no-store' in catalog_headers.get('Cache-Control',''),
    'PERF-06 native page cache never intercepts the JD Learn response')
  request(guest,dashboard,expected=401)
 finally:
  fixture('pagecache_off')
 request(guest,dashboard,expected=401)
 _,guest_overview,_=request(guest,overview,expected=401)
 expect('Sign in with your account to open the course.' in guest_overview
  and 'COM_JLMS_LOGIN_REQUIRED' not in guest_overview,
  'Guest learner Dashboard renders the translated 401 error')
 expect('jlms-dashboard' not in Page(guest_overview).ids and not enrollments(guest_overview),
  'Denied learner Dashboard does not render private overview or enrollment data')
 request(guest,resume+str(f['active'])+'&lang=en',expected=401)
 student=client();login(student,'cidashboard')
 # #1773: a learner with a valid viewing level but suspended enrolment sees
 # one precise status, not a simultaneous authorisation message.
 second_student=client()
 login(second_student,'cidashboardother')
 sheet='/index.php?option=com_jlms&view=course&id='+str(f['course'])+'&lang=en'
 access_granted='Your account is authorised to access this course.'
 suspended_copy='Your enrolment is suspended. Contact the course manager to regain access to the classroom.'
 _,active_sheet,_=request(second_student,sheet)
 expect(access_granted in active_sheet and 'jlms-course-resume' in Page(active_sheet).ids
  and suspended_copy not in active_sheet,'Active course presentation keeps the classroom action')
 fixture('enrollment_suspended')
 try:
  _,suspended_sheet,_=request(second_student,sheet)
  expect(suspended_copy in suspended_sheet and access_granted not in suspended_sheet
   and 'jlms-course-existing-unavailable' in Page(suspended_sheet).ids,
   'Suspended course presentation explains enrolment state without contradictory copy')
  expect(not {'jlms-course-resume','jlms-start-form','jlms-enrollment-request-form'}.intersection(Page(suspended_sheet).ids),
   'Suspended presentation offers no classroom or admission action')
 finally:
  fixture('enrollment_reactivated')
 _,restored_sheet,_=request(second_student,sheet)
 expect(access_granted in restored_sheet and 'jlms-course-resume' in Page(restored_sheet).ids
  and suspended_copy not in restored_sheet,'Reactivated course presentation restores the classroom action')

 # CORE-21: two independent authenticated sessions + guest, exhaustive
 # task allowlist and private-view inventory derived from a fail-closed manifest.
 from urllib.request import Request, HTTPRedirectHandler
 matrix=runpy.run_path(str(Path(__file__).resolve().parent/'secdev02-core21-task-matrix.py'))
 expect(not matrix['validate'](Path(__file__).resolve().parents[1]),
  'CORE-21 manifest differs from actual protected Joomla controllers')
 class NoRedirect(HTTPRedirectHandler):
  def redirect_request(self,req,fp,code,msg,headers,newurl):return None
 def direct(http,path,method='GET'):
  # Preserve the original authenticated cookie jar but inspect a 303 itself,
  # not the ultimately reached public page, which may use different headers.
  handler=next(h for h in http.handlers if isinstance(h,HTTPCookieProcessor))
  raw=build_opener(HTTPCookieProcessor(handler.cookiejar),NoRedirect())
  probe=Request(urljoin(base,path),data=b'' if method=='POST' else None,method=method)
  try:
   with raw.open(probe,timeout=20) as result:
    code=result.status
    headers=result.headers
    body=result.read().decode('utf-8',errors='replace')
  except HTTPError as error:
   code=error.code
   headers=error.headers
   body=error.read().decode('utf-8',errors='replace')
  return code,headers,body
 empty=client()
 login(empty,'cidashboardempty')
 # UI-05: each personal view supports an independent native override, and a
 # shared partial can be overridden without copying its calling layout.
 template_root=root/'templates/cassiopeia/html/com_jlms'
 source_root=root/'components/com_jlms/tmpl'
 def override_file(relative):
  path=template_root/relative
  if path.exists():
   raise RuntimeError('Refusing to overwrite an existing template override: '+str(path))
  path.parent.mkdir(parents=True,exist_ok=True)
  path.write_text((source_root/relative).read_text()+'\n<!-- ui05-native-override -->\n')
  return path
 for view,root_id in [('dashboard','jlms-dashboard'),('mycourses','jlms-my-courses'),
                      ('mycertificates','jlms-my-certificates-view'),('preferences','jlms-preferences-view')]:
  path=override_file(view+'/default.php')
  try:
   url='/index.php?option=com_jlms&view='+view+'&lang=en&limit=50&limitstart=0'
   _,rendered,headers=request(student,url)
   expect('<!-- ui05-native-override -->' in rendered and root_id in Page(rendered).ids,
    'UI-05: standalone native personal layout '+view)
   expect('no-store' in headers.get('Cache-Control',''),'UI-05: private override retains no-store')
   request(guest,url,expected=401)
   if view=='mycourses':
    expect(f['active'] in enrollments(rendered) and f['other_enrollment'] not in enrollments(rendered),
     'UI-05: override retains owner-only history')
    _,other,_=request(empty,url)
    expect(not enrollments(other),'UI-05: independent user cannot obtain owner history')
  finally:
   path.unlink()
 path=override_file('dashboard/_courses.php')
 try:
  _,rendered,_=request(student,dashboard+'&limit=50&limitstart=0')
  expect('<!-- ui05-native-override -->' in rendered and f['active'] in enrollments(rendered),
   'UI-05: native standalone shared partial override')
  request(guest,dashboard,expected=401)
 finally:
  path.unlink()
 private_cases=0
 matrix_failures=[]
 def matrix_check(ok,message):
  if not ok:
   matrix_failures.append(message)
 for name,http in [('owner',student),('empty',empty),('guest',guest)]:
  for controller,actions in matrix['TASKS'].items():
   for action,method in actions.items():
    task=controller+'.'+action
    url='/index.php?option=com_jlms&task='+task+'&format=raw&lang=en'
    if task=='mailconsent.confirm':
     url+='&token=invalid-core21-fixture'
    code,headers,body=direct(http,url,method)
    # A native Joomla FormController edit GET without a record may redirect.
    # Every mutation POST must be rejected without valid CSRF.
    if task=='mailconsent.confirm':
     matrix_check(code in [302,303,400,403,404],
      'CORE-21 invalid consent link not rejected/redirected: '+name+' '+str(code))
    elif task.startswith('teacher.'):
     # Native FormController redirects on absent editor ID or failed CSRF.
     # Inspect the 303 itself, and never accept success for an invalid POST.
     matrix_check(code in [303,400,401,403,404,405],
      'CORE-21 teacher action unexpectedly accepted: '+name+' '+task+' '+str(code))
     if code==303:
      location=headers.get('Location','')
      matrix_check(bool(location) and urljoin(base+'/',location).startswith(base+'/'),
       'CORE-21 teacher redirect leaves Joomla origin: '+task+' '+location)
    else:
     matrix_check(400<=code<500,
      'CORE-21 unsafe task response '+name+' '+task+' HTTP '+str(code))
    matrix_check('no-store' in headers.get('Cache-Control','').lower(),
     'CORE-21 no-store missing '+name+' '+task+' HTTP '+str(code))
    matrix_check('LEARNING_PRIVATE_BODY_2' not in body and 'PRIVATE_CATEGORY_LESSON' not in body,
     'CORE-21 task exposed private lesson body '+name+' '+task)
    private_cases+=1
  for view in matrix['PRIVATE_VIEWS']:
   url='/index.php?option=com_jlms&view='+view+'&lang=en'
   code,headers,body=direct(http,url)
   matrix_check(200<=code<500,
    'CORE-21 private view '+view+' returned server error HTTP '+str(code))
   matrix_check('no-store' in headers.get('Cache-Control','').lower(),
    'CORE-21 private view '+view+' missing no-store for '+name)
   matrix_check('noindex' in headers.get('X-Robots-Tag','').lower(),
    'CORE-21 private view '+view+' missing noindex for '+name)
   if name!='owner':
    matrix_check('LEARNING_PRIVATE_BODY_2' not in body,
     'CORE-21 private view leaked owner content into '+name)
   private_cases+=1
 expect(private_cases == 3*(sum(len(a) for a in matrix['TASKS'].values())+
  len(matrix['PRIVATE_VIEWS'])),'CORE-21 complete HTTP case count diverged')
 print(json.dumps({'core21_private_http_cases':private_cases,
  'task_routes':sum(len(a) for a in matrix['TASKS'].values()),
  'private_views':len(matrix['PRIVATE_VIEWS']),'sessions':3,
  'unmet_expectations':matrix_failures},ensure_ascii=False))
 if matrix_failures:
  raise RuntimeError('CORE-21 exhaustive HTTP failures: '+'; '.join(matrix_failures))
 checks+=private_cases
 # #1609: Joomla Browser Page Title and Page Heading are independent.
 fixture('preferences_menu_enable')
 try:
  for mode, menu_id in f['preference_menus'].items():
   path = '/index.php?' + urlencode({'option':'com_jlms','view':'preferences','lang':'en','Itemid':menu_id})
   _, rendered, headers = request(student, path)
   title = re.search(r'<title>([^<]*)</title>', rendered)
   expected = 'QA Preferences Browser Title' if mode == 'explicit' else 'QA My communication choices'
   expect('jlms-preferences-view' in rendered
          and re.search(r'<h1[^>]*>\s*QA My communication choices\s*</h1>', rendered)
          and title and expected in title[1] and 'no-store' in headers.get('Cache-Control', ''),
          'Preferences honors native browser title separately from H1: ' + mode)
 finally:
  fixture('preferences_menu_disable')
 # FE-06: menu opt-in defaults off; toggling the active Joomla menu must be effective.
 menu_overview=overview+'&Itemid='+str(f['menus']['en-GB'])
 _,hidden_nav,_=request(student,menu_overview)
 expect('jlms-personal-navigation' not in Page(hidden_nav).ids,'personal navigation defaults off')
 fixture('navigation_on');navActivated=True
 _,direct_nav,_=request(student,overview)
 expect('jlms-personal-navigation' not in Page(direct_nav).ids,'direct links with unrelated active menu cannot enable local navigation')
 _,shown_nav,_=request(student,menu_overview)
 shown_page=Page(shown_nav)
 expect(verify_dom(shown_nav, root='jlms-dashboard') > 0, 'UI-07: no duplicate IDs with personal navigation enabled')
 expect('jlms-personal-navigation' in shown_page.ids,'navigation enabled on matching active Joomla menu')
 expect('aria-current="page"' in shown_nav and 'COM_JLMS_PERSONAL_NAV_LABEL' not in shown_nav,'current view and label localized')
 nav_section=shown_nav.split('<nav id="jlms-personal-navigation"',1)[1].split('</nav>',1)[0]
 expect(nav_section.count('<a ') == 3 and nav_section.count('aria-current="page"') == 1,'local nav links exactly the three other learner views')
 expect(len(shown_page.ids)==len(set(shown_page.ids)),'local nav does not duplicate IDs')
 fixture('navigation_off');navActivated=False
 for sef in [0,1]:
  text,count=re.subn(r'public\s+\$sef\s*=\s*[^;]+;',f'public $sef = {sef};',original)
  if count!=1:raise RuntimeError('SEF fixture missing')
  # Restart the PHP worker so a changed SEF setting cannot leave a stale router.
  server.terminate()
  server.wait(timeout=5)
  config.write_text(text)
  server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
  for _ in range(40):
   try:
    request(guest,'/index.php?option=com_jlms&view=courses&lang=en')
    break
   except OSError:
    time.sleep(.2)
  else:
   raise RuntimeError('HTTP fixture did not restart after changing SEF mode')
  # MAIL-07: normal course entry and read-only communication preview in both router modes.
  teacher = client()
  login(teacher, 'cidelegatedmailteacher')
  course_url = '/index.php?' + urlencode({
   'option': 'com_jlms', 'view': 'course', 'id': f['course'], 'lang': 'en',
   'Itemid': f['learning_menus']['course'],
  })
  course_page, rendered, _ = request(teacher, course_url)
  message_link = next(a['href'] for a in Page(rendered).links if a.get('id') == 'jlms-course-message-learners')
  compose_url, compose, headers = request(teacher, urljoin(course_page, message_link))
  expect('jlms-course-communication' in Page(compose).ids
         and 'no-store' in headers.get('Cache-Control', '')
         and 'noindex' in headers.get('X-Robots-Tag', ''),
         'MAIL-07: delegated site composer is private with SEF=' + str(sef))
  expect('cidashboard@example.invalid' not in compose, 'MAIL-07: roster omits learner addresses')
  form = next(x for x in Page(compose).forms if 'jform[course_id]' in x['fields'])
  if sef == 0:
   dry_fields = form['fields'] | {'jform[template][subject]': 'CI dry preview',
                                 'jform[template][htmlbody]': '<p>Hello {USER_FULLNAME_HTML}.</p>',
                                 'jform[enrollment_ids][]': str(f['active'])}
   _, preview_message, _ = request(teacher, urljoin(compose_url, form['action']), dry_fields)
   expect('jlms-message-preview' in Page(preview_message).ids and 'CI dry preview' in preview_message,
          'MAIL-07: delegated draft renders one dry preview; no send or queue action invoked')
   expect('This message is addressed to 1 active learner.' in preview_message
          and 'Sample recipient' in preview_message and 'Destinatario di esempio' not in preview_message,
          'the single-recipient preview and example recipient use the interface locale')
   before_empty = json.loads(fixture('communication_counts'))
   empty_fields = {key: value for key, value in dry_fields.items() if key != 'jform[enrollment_ids][]'}
   _, empty_draft, _ = request(teacher, urljoin(compose_url, form['action']), empty_fields)
   expect('Select at least one active learner to preview this message.' in empty_draft
          and 'CI dry preview' in empty_draft and 'Hello {USER_FULLNAME_HTML}.' in empty_draft
          and 'jlms-message-preview' not in Page(empty_draft).ids
          and 'jlms-communication-confirm' not in Page(empty_draft).ids,
          'the empty preview preserves the composition without a confirmation step')
   expect(json.loads(fixture('communication_counts')) == before_empty,
          'preview without recipients makes no persistent communication or queue entry')
   _, preview_message, _ = request(teacher, urljoin(compose_url, form['action']), dry_fields)
   # Keep a real preview in the same session, then post a stale two-person selection.
   # The refusal must clear automatic actions, not choose different recipients for the operator.
   counts_before = json.loads(fixture('communication_counts'))
   fixture('enrollment_suspended')
   try:
    stale_fields = list((dry_fields | {'jform[template][subject]': 'CI recover this draft',
      'jform[template][htmlbody]': '<p>Draft content to preserve.</p>'}).items())
    stale_fields.append(('jform[enrollment_ids][]', str(f['other_enrollment'])))
    recovery_url, recovered, _ = request(teacher, urljoin(compose_url, form['action']), stale_fields)
    recovery = Page(recovered)
    expect('Select the recipients again and create a new preview' in recovered
           and 'CI recover this draft' in recovered and 'Draft content to preserve.' in recovered,
           'stale preview returns to the composer and preserves the sanitized draft')
    expect('jlms-course-communication' in recovery.ids and 'jlms-message-preview' not in recovery.ids
           and 'jlms-communication-confirm' not in recovery.ids,
           'stale preview cannot be confirmed or sent')
    checkboxes = re.findall(r'<input\b[^>]*name="jform\[enrollment_ids\]\[\]"[^>]*>', recovered, re.S)
    values = {int(re.search(r'value="([0-9]+)"', checkbox)[1]) for checkbox in checkboxes}
    expect(f['active'] in values and f['other_enrollment'] not in values
           and all(not re.search(r'\bchecked\b', checkbox) for checkbox in checkboxes),
           'composer refreshes its recipient list without silently selecting anyone')
    compose_again = next(x for x in recovery.forms if 'jform[course_id]' in x['fields'])
    retry = compose_again['fields'] | {'jform[template][subject]': 'CI recover this draft',
      'jform[template][htmlbody]': '<p>Draft content to preserve.</p>', 'jform[enrollment_ids][]': str(f['active'])}
    _, refreshed_preview, _ = request(teacher, urljoin(recovery_url, compose_again['action']), retry)
    expect('jlms-message-preview' in Page(refreshed_preview).ids,
           'an explicit new choice makes a preview, but does not confirm it')
    expect(json.loads(fixture('communication_counts')) == counts_before,
           'recovery and fresh preview both leave communication jobs and outbox unchanged')
   finally:
    fixture('enrollment_reactivated')
  _, student_page, _ = request(student, course_url)
  expect(not any(a.get('id') == 'jlms-course-message-learners' for a in Page(student_page).links),
         'MAIL-07: ordinary course visitor is not shown a teacher action')
  # Public preview inherits catalog or single-course menu without changing access.
  preview=json.loads(fixture('preview_on'))
  try:
   for menu_view,menu_id in f['learning_menus'].items():
    course_url='/index.php?'+urlencode({'option':'com_jlms','view':'course','id':f['course'],
     'lang':'en','Itemid':menu_id})
    course_url,preview_course,_=request(student,course_url)
    link=next(a['href'] for a in Page(preview_course).links
     if 'jlms-lesson__public-preview' in a.get('class','').split())
    target=urljoin(course_url,link)
    parsed=urlsplit(target)
    params=parse_qs(parsed.query)
    expect(params.get('lesson_id')==[str(preview['lesson_id'])],'Preview retains lesson ID: '+target)
    if sef:
     expect(parsed.path.endswith('/learning-menu-'+menu_view+'/lessonpreview')
      and params.get('course_id')==[str(f['course'])],
      'Preview inherits native menu SEF: '+target)
    else:
     expect(params.get('Itemid')==[str(menu_id)] and params.get('view')==['lessonpreview']
      and params.get('course_id')==[str(f['course'])],'Preview inherits native menu non-SEF: '+target)
    _,rendered,_=request(student,target)
    expect('jlms-public-lesson-preview' in Page(rendered).ids,'Preview renders the authorized lesson')
    expect('jlms-complete-form' not in Page(rendered).ids and 'jlms-player' not in Page(rendered).ids,
     'Public preview must not render learning actions or a private player')
  finally:
   fixture('preview_off')
  # Classroom links inherit either the catalog or a dedicated single-course menu.
  # The enrollment ID must survive even when the menu itself has a course ID.
  for view,menu_id in f['learning_menus'].items():
   course_url='/index.php?option=com_jlms&view=course&id='+str(f['course'])+'&lang=en&Itemid='+str(menu_id)
   _,course_html,_=request(student,course_url)
   course_resume=next(a['href'] for a in Page(course_html).links if a.get('id')=='jlms-course-resume')
   target_url,learning_html,_=request(student,course_resume)
   expect('id="jlms-classroom"' in learning_html and 'LEARNING_PRIVATE_BODY_1' in learning_html
    and enrollments(learning_html)=={f['route_enrollment']},
    'classroom menu context resolves the latest owned enrollment: '+str(sef)+' '+target_url)
   def check_learning_route(url,lesson_id):
    parsed=urlsplit(url)
    params=parse_qs(parsed.query)
    expect(params.get('lesson_id')==[str(lesson_id)],'classroom keeps requested lesson: '+url)
    if sef:
     expect(parsed.path.endswith('/learning-menu-'+view+'/classroom/'+str(f['route_enrollment'])),
      'SEF classroom keeps the originating catalog/course menu alias: '+url)
    else:
     expect(params.get('Itemid')==[str(menu_id)] and params.get('id')==[str(f['route_enrollment'])]
      and params.get('view')==['classroom'],'non-SEF classroom keeps originating Itemid: '+url)
   check_learning_route(target_url,f['route_lesson'])
   next_lesson=next(a['href'] for a in Page(learning_html).links
    if parse_qs(urlsplit(a['href']).query).get('lesson_id')==[str(f['route_next_lesson'])])
   check_learning_route(urljoin(target_url,next_lesson),f['route_next_lesson'])
   _,next_html,_=request(student,urljoin(target_url,next_lesson))
   expect('id="jlms-classroom"' in next_html and enrollments(next_html)=={f['route_enrollment']}
    and any(a.get('aria-current')=='page' and
     parse_qs(urlsplit(a['href']).query).get('lesson_id')==[str(f['route_next_lesson'])]
     for a in Page(next_html).links),
    'classroom lesson navigation retains the latest owned enrollment')
  # Without dedicated menu items the three personal subviews retain the native dashboard menu.
  dashboard_menu=f['menus']['en-GB']
  summary_url,menu_summary,_=request(student,overview+'&Itemid='+str(dashboard_menu))
  expect(re.search(r'<h1>\s*dashboard-menu-en\s*</h1>',menu_summary),
   'dashboard heading inherits the title of the active native menu')
  for subview,link_id,root_id in [
   ('mycourses','jlms-dashboard-my-courses-link','jlms-my-courses'),
   ('mycertificates','jlms-dashboard-my-certificates-link','jlms-my-certificates-view'),
   ('preferences','jlms-dashboard-preferences-link','jlms-preferences-view')]:
   link=next(a['href'] for a in Page(menu_summary).links if a.get('id')==link_id)
   child_url=urljoin(summary_url,link)
   parsed=urlsplit(child_url)
   if sef:
    expect(parsed.path.endswith('/dashboard-menu-en/'+subview),'personal subview inherits dashboard menu: '+child_url)
   else:
    params=parse_qs(parsed.query)
    expect(params.get('Itemid')==[str(dashboard_menu)] and params.get('view')==[subview],
     'personal subview retains dashboard Itemid: '+child_url)
   _,child_html,_=request(student,child_url)
   expect(root_id in Page(child_html).ids,'personal route resolves the intended subview')
   expect('itemid-'+str(dashboard_menu) in child_html,
    'personal subview activates the originating dashboard menu in the Joomla template: '+child_url)
   if subview=='mycourses':
    submit_progress_filter(student,child_url,child_html,dashboard_menu,sef)
  # With no personal menu published, direct and catalog-origin links must
  # choose the catalog and actually activate it in Joomla's site template.
  fixture('route_catalog_only')
  try:
   catalog_id=f['learning_menus']['courses']
   for source in [overview,overview+'&Itemid='+str(catalog_id)]:
    source_url,source_html,_=request(student,source)
    for subview,link_id,root_id in [
     ('mycourses','jlms-dashboard-my-courses-link','jlms-my-courses'),
     ('mycertificates','jlms-dashboard-my-certificates-link','jlms-my-certificates-view'),
     ('preferences','jlms-dashboard-preferences-link','jlms-preferences-view')]:
     link=next(a['href'] for a in Page(source_html).links if a.get('id')==link_id)
     child_url=urljoin(source_url,link)
     parsed=urlsplit(child_url)
     if sef:
      expect(parsed.path.endswith('/learning-menu-courses/'+subview),
       'Personal link must not fall back to component/home: '+child_url)
     else:
      params=parse_qs(parsed.query)
      expect(params.get('Itemid')==[str(catalog_id)] and params.get('view')==[subview],
       'Personal link must retain catalog Itemid: '+child_url)
     _,child_html,child_headers=request(student,child_url)
     expect(root_id in Page(child_html).ids,
      'Catalog-context personal route renders its own view: '+subview)
     expect('itemid-'+str(catalog_id) in child_html,
      'Joomla template activates the catalog menu for '+subview+', not home')
     if subview=='mycourses':
      submit_progress_filter(student,child_url,child_html,catalog_id,sef)
     if subview=='mycertificates':
      expect('no-store' in child_headers.get('Cache-Control',''),
       'Certificate history stays private')
  finally:
   fixture('route_menus_restore')
  url,html,headers=request(student,dashboard+'&limit=50&limitstart=0')
  page=Page(html)
  _,summary_html,summary_headers=request(student,overview)
  summary_page=Page(summary_html)
  expect(verify_dom(summary_html, root='jlms-dashboard') > 0, 'UI-07: summary DOM does not duplicate component IDs')
  expect('data-jlms-summary-count' in summary_html and 'data-jlms-upcoming' in summary_html,
   'Visual-04: bounded summary previews and actual certificate count')
  expect('data-jlms-progress-tabs' in html and 'data-jlms-course-actions' in html,
   'Visual-04: course state navigation and adaptive action regions')
  expect('jlms-dashboard-summary' in summary_page.ids and 'jlms-dashboard-my-certificates-link' in summary_page.ids and 'jlms-dashboard-preferences-link' in summary_page.ids,'summary links to autonomous views')
  expect('jlms-my-courses' not in summary_page.ids and 'jlms-dashboard-filters' not in summary_page.ids and not enrollments(summary_html),'summary does not repeat full history')
  expect('no-store' in summary_headers.get('Cache-Control','') and 'noindex' in summary_headers.get('X-Robots-Tag',''),'summary is private and not indexed')
  expect('jlms-dashboard-my-courses-link' in summary_page.ids and 'jlms-dashboard-catalog' in summary_page.ids,'summary keeps existing navigation')
  expect('jlms-dashboard'in page.ids and'jlms-my-courses'in page.ids,'private dashboard CSS regions')
  expect('data-jlms-state-display="success"' in html and 'data-jlms-state-display="warning"' in html
         and 'class="jlms-state-icon" aria-hidden="true"' in html, 'UI-08: rendered learner states distinguish access and completion')
  expect(verify_dom(html, root='jlms-dashboard', scoped_class='jlms-my-course') > 0, 'UI-07: student CSS customization selector supported by rendered DOM')
  expect(len(page.ids)==len(set(page.ids)),'no duplicate public IDs')
  expect('no-store'in headers.get('Cache-Control','')and'noindex'in headers.get('X-Robots-Tag','')and'noindex, nofollow'in html,'private non-indexable response')
  expect(f['active']in enrollments(html)and f['other_enrollment']not in enrollments(html),'current owner data only')
  expect('LEARNING_PRIVATE_BODY'not in html and'PRIVATE_CATEGORY_LESSON'not in html and'rules_json'not in html,'dashboard has no teaching bodies or rules')
  _,forged,_=request(student,dashboard+'&user_id='+str(f['other'])+'&id='+str(f['other_enrollment']))
  expect(f['active']in enrollments(forged)and f['other_enrollment']not in enrollments(forged),'query parameters cannot select another account')
  _,filtered,_=request(student,dashboard+'&'+urlencode({'filter[progress]':'completed'}))
  expect(enrollments(filtered)=={f['completed']}and'jlms-dashboard-completed'in Page(filtered).ids,'native progress filter keeps expired completion history')
  expect('jlms-my-course-resume-'+str(f['completed'])not in Page(filtered).ids,'expired completed history does not expose review action')
  _,second,_=request(student,dashboard+'&limit=20&limitstart=20')
  expect(len(enrollments(second))==7,'pagination counts owner history across course languages')
  # Native ListModel retains limitstart in the session; return to the page containing the active enrollment.
  _,first_again,_=request(student,dashboard+'&limitstart=0')
  expect(f['active']in enrollments(first_again),'return from retained pagination to active enrollment')
  form=next(x for x in page.forms if x['id']=='jlms-dashboard-filters')
  expect('filter[progress]'in html and'completed'in html,'native filter form rendered')
  # STU-01: every normal access diagnosis is shown in the rendered learner
  # card, with a distinct suggestion and no unavailable CTA.
  for enrollment,message in [
   (f['completed'],'Check the catalogue for a new edition'),
   (f['suspended'],'Contact the course manager to review the suspended enrollment'),
   (f['cancelled'],'Check the catalogue to see whether you can submit a new enrollment request'),
   (f['pending'],'Wait for a decision on your request'),
   (f['future'],'Try again after the course access window opens')]:
   blocked_card(html,enrollment,message)
  fixture('history_migrated')
  try:
   _,migrated_history,_=request(student,dashboard+'&limit=50&limitstart=0')
   blocked_card(migrated_history,f['completed'],'This entry is kept for your records.')
   migrated_markup=card(migrated_history,f['completed'])
   expect('Enrollment migrated' in migrated_markup and 'value="100"' in migrated_markup
    and 'Wait for a decision on your request' not in migrated_markup,
    'migrated history renders 100% and the migrated notice, never the admissions message')
   blocked_card(migrated_history,f['pending'],'Wait for a decision on your request')
  finally:
   fixture('history_restore')
   request(student,dashboard+'&limit=20&limitstart=0')
  expect('jlms-my-course-resume-'+str(f['active']) in Page(html).ids,
   'available card keeps its resume action')
  target=next(a['href']for a in page.links if a.get('id')=='jlms-my-course-resume-'+str(f['active']))
  target_url,classroom,_=request(student,target)
  expect('id="jlms-classroom"'in classroom and'LEARNING_PRIVATE_BODY_2'in classroom,'resume opens last valid owned activity')
  expect('jlms-classroom-dashboard'in Page(classroom).ids,'classroom links back to private area')
  request(student,resume+str(f['other_enrollment'])+'&lang=en',expected=404)
  request(student,resume+str(f['active'])+'&lang=en',data={},expected=405)
  request(student,'/index.php?option=com_jlms&task=enrollment.resume&id[]=1&lang=en',expected=400)
  request(student,resume+str(f['suspended'])+'&lang=en',expected=403)
  _,italian,_=request(student,resume+str(f['italian'])+'&lang=en')
  expect('id="jlms-classroom"'in italian and'PRIVATE_CATEGORY_LESSON'in italian,'resume uses original course language without transferring enrollment')
  fixture('revoke')
  _,revoked,_=request(student,dashboard)
  expect(f['active']in enrollments(revoked)and'jlms-my-course-resume-'+str(f['active'])not in Page(revoked).ids,'mid-session revocation retains history and removes resume action')
  expect('Contact the site administrator to check your course access permissions.' in revoked,'blocked history offers a current-access next step')
  blocked_card(revoked,f['active'],'Contact the site administrator to check your course access permissions.')
  request(student,resume+str(f['active'])+'&lang=en',expected=403)
  request(student,'/index.php?option=com_jlms&view=classroom&id='+str(f['active'])+'&lang=en',expected=403)
  _,revoked_overview,_=request(student,overview)
  expect('jlms-dashboard-summary'in Page(revoked_overview).ids and 'jlms-dashboard-my-courses-link'in Page(revoked_overview).ids,'role revocation preserves owner-scoped personal navigation and history')
  _,revoked_course,_=request(student,'/index.php?option=com_jlms&view=course&id='+str(f['course'])+'&lang=en')
  expect('LEARNING_PRIVATE_BODY' not in revoked_course and 'PRIVATE_CATEGORY_LESSON' not in revoked_course,'revoked course page does not disclose lesson bodies')
  _,revoked_catalog,_=request(student,'/index.php?option=com_jlms&view=courses&lang=en')
  expect('LEARNING_PRIVATE_BODY' not in revoked_catalog and 'PRIVATE_CATEGORY_LESSON' not in revoked_catalog,'revoked learner retains only public catalog metadata')
  fixture('grant')
  _,restored,_=request(student,dashboard)
  expect('jlms-my-course-resume-'+str(f['active'])in Page(restored).ids,'same-session restored access reflected')
  # CORE-03: independently withdraw the Joomla viewing level while retaining
  # the user's group, then restore the same level in this authenticated session.
  fixture('viewlevel_revoke')
  viewLevelRevoked = True
  _,level_revoked,_=request(student,dashboard)
  blocked_card(level_revoked,f['active'],'Contact the site administrator to check your course access permissions.')
  request(student,resume+str(f['active'])+'&lang=en',expected=403)
  request(student,'/index.php?option=com_jlms&view=classroom&id='+str(f['active'])+'&lang=en',expected=403)
  _,level_revoked_course,_=request(student,'/index.php?option=com_jlms&view=course&id='+str(f['course'])+'&lang=en')
  expect('LEARNING_PRIVATE_BODY' not in level_revoked_course and 'PRIVATE_CATEGORY_LESSON' not in level_revoked_course,
   'viewing-level revocation blocks lesson bodies in the course page')
  _,level_revoked_catalog,_=request(student,'/index.php?option=com_jlms&view=courses&lang=en')
  expect('LEARNING_PRIVATE_BODY' not in level_revoked_catalog and 'PRIVATE_CATEGORY_LESSON' not in level_revoked_catalog,
   'viewing-level revocation blocks private lesson bodies in the public catalog')
  fixture('viewlevel_restore')
  viewLevelRevoked = False
  _,restored_level_classroom,_=request(student,resume+str(f['active'])+'&lang=en')
  expect('id="jlms-classroom"' in restored_level_classroom and 'LEARNING_PRIVATE_BODY_2' in restored_level_classroom,
   'restoring viewing level immediately restores the owned classroom in the same session')
  # #1805: the public publication calendar is not the owner's learning calendar.
  fixture('promotional_end')
  try:
   _,owner_history,_=request(student,dashboard)
   resume_id='jlms-my-course-resume-'+str(f['active'])
   owner_link=next((a for a in Page(owner_history).links if a.get('id')==resume_id),None)
   expect(owner_link is not None,'Ended publication leaves the current enrollment resume action')
   _,owner_classroom,_=request(student,owner_link['href'])
   expect('jlms-classroom' in Page(owner_classroom).ids and 'LEARNING_PRIVATE_BODY_2' in owner_classroom,
    'Ordinary owner resume still reaches the authorised classroom')
   for viewer in (guest,student):
    _,public_catalog,_=request(viewer,'/index.php?option=com_jlms&view=courses&lang=en')
    expect('jlms-course-card-'+str(f['course']) not in Page(public_catalog).ids,
     'Ended publication still excludes the course from the public catalogue')
    request(viewer,'/index.php?option=com_jlms&view=course&id='+str(f['course'])+'&lang=en',expected=404)
   fixture('learning_end')
   _,expired_history,_=request(student,dashboard)
   expect(f['active'] in enrollments(expired_history) and resume_id not in Page(expired_history).ids,
    'Actual learning-window expiration preserves history but suppresses resume')
   request(student,resume+str(f['active'])+'&lang=en',expected=403)
   fixture('learning_restore')
   fixture('revoke')
   _,private_history,_=request(student,dashboard)
   blocked_card(private_history,f['active'],'Contact the site administrator to check your course access permissions.')
   request(student,resume+str(f['active'])+'&lang=en',expected=403)
   fixture('grant')
  finally:
   fixture('windows_restore')
  fixture('course_off')
  _,unpublished,_=request(student,dashboard)
  blocked_card(unpublished,f['active'],'Contact the site administrator to check the course publication and availability')
  fixture('course_on')
  fixture('language_missing')
  _,missing_language,_=request(student,dashboard)
  blocked_card(missing_language,f['active'],'Change the site language and check whether the course is available')
  fixture('language_restore')
  fixture('block');request(student,dashboard,expected=403);fixture('unblock')
 _,html,_=request(empty,dashboard)
 expect('jlms-dashboard-empty'in Page(html).ids and not enrollments(html),'empty state without new enrollment')
 empty_catalog=next((a for a in Page(html).links if a.get('id')=='jlms-dashboard-empty-catalog'),None)
 expect(empty_catalog is not None,'SCR-05: empty personal history has a localized catalog link')
 _,empty_catalog_html,_=request(empty,empty_catalog['href'])
 expect('jlms-catalog' in empty_catalog_html and 'LEARNING_PRIVATE_BODY' not in empty_catalog_html and 'PRIVATE_CATEGORY_LESSON' not in empty_catalog_html,'SCR-05: empty-state link opens the authorized catalogue without private lesson bodies')
 admin=client();url,html,_=request(admin,'/administrator/index.php');form=next(x for x in Page(html).forms if'username'in x['fields']and'passwd'in x['fields'])
 request(admin,urljoin(url,form['action']),form['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 diagnostics_url,diagnostics,_=request(admin,'/administrator/index.php?option=com_jlms&view=dashboard&layout=diagnostics')
 expect('id="jlms-certificate-bulk-recovery"' in diagnostics,'certificate recovery controls are available to a certificate administrator')
 preview_form=next((form for form in Page(diagnostics).forms
                    if parse_qs(urlsplit(form['action']).query).get('task')==['certificate.previewbulk']),None)
 expect(preview_form is not None and 'name="mode"' in diagnostics and 'name="reason"' in diagnostics,
        'bulk recovery starts from an explicit preview form with a valid task parameter')
 expect(any(re.fullmatch(r'[a-f0-9]{32}',name) and value=='1' for name,value in preview_form['fields'].items()),
        'certificate bulk preview includes Joomla CSRF token')
 preview_url,preview_html,_=request(admin,urljoin(diagnostics_url,preview_form['action']),preview_form['fields']|{
  'mode':'selective','first':'2147483647','last':'2147483647','reason':'Disposable preview regression'})
 expect('cert_bulk_preview' in parse_qs(urlsplit(preview_url).query) and 'Documents in scope: 0' in preview_html,
        'normal preview submission returns to diagnostics with an explicit zero count for an empty range')
 confirm_form=next((form for form in Page(preview_html).forms
                    if parse_qs(urlsplit(form['action']).query).get('task')==['certificate.queuebulk']),None)
 expect(confirm_form is not None and confirm_form['fields'].get('confirmation')=='1'
        and bool(confirm_form['fields'].get('preview_token')),
        'queue confirmation has a valid action and remains a separate, explicit submission')
 _,html,_=request(admin,'/administrator/index.php?option=com_menus&task=item.edit&id='+str(f['menus']['en-GB']))
 expect('My learning' in html,'native menu manager recognizes dashboard layout metadata')
 _,chooser,_=request(admin,'/administrator/index.php?option=com_menus&view=menutypes&tmpl=component&client_id=0')
 learner_menu_views=[]
 for item in Page(chooser).links:
  if not item.get('data-request'):
   continue
  query=json.loads(item['data-request'])
  if isinstance(query,dict) and query.get('option')=='com_jlms' and query.get('view') in ('dashboard','mycourses'):
   learner_menu_views.append(query['view'])
 expect(sorted(learner_menu_views)==['dashboard','mycourses']
  and 'My learning' in chooser and 'My courses' in chooser,
  'native Menu Item Type chooser lists distinct dashboard and course history types')
 expect(json.loads(fixture('snapshot'))==before,'dashboard and resume GETs do not alter enrollment progress or consume attempts')
 print(json.dumps({'dashboard_http_checks':checks,'sef_modes':[0,1],'status':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-12000:],file=sys.stderr);raise
finally:
 try:
  fixture('language_restore')
  fixture('course_on')
  fixture('grant')
  if viewLevelRevoked:
   fixture('viewlevel_restore')
  fixture('unblock')
 except Exception:
  pass
 if navActivated: fixture('navigation_off')
 config.write_text(original)
 if server is not None:
  server.terminate()
  try:server.wait(timeout=5)
  except subprocess.TimeoutExpired:server.kill();server.wait()
 fixture('disable');log.close()
