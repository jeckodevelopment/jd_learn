"""Real Joomla frontend identity, CSRF, ownership and mid-session group revocation."""
from pathlib import Path
import runpy
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
from base64 import b64decode
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
fixture=json.loads((root.parent/'learning-fixture.json').read_text())
base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True);self.forms=[];self.current=None;self.base=None;self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='base':self.base=a.get('href')
  if tag=='form':self.current={'id':a.get('id',''),'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a:self.current['fields'][a['name']]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
log=open(root.parent/'learning-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(http,path,fields=None,expected=200):
 try:
  with http.open(urljoin(base,path),data=None if fields is None else urlencode(fields).encode(),timeout=20) as r:status=r.status;url=r.geturl();body=r.read().decode('utf-8')
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read().decode('utf-8',errors='replace')
 if status!=expected:raise RuntimeError('HTTP '+str(status)+' expected '+str(expected)+' for '+path+'; '+re.sub(r'<[^>]+>',' ',body)[-3000:])
 if status == 200 and '/administrator/' not in url:
  verify_rendered_dom(body)
 return url,body
checks=0
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1

def login(http,username):
 url,html=request(http,'/index.php?option=com_users&view=login')
 page=Page(html);form=next((f for f in page.forms if 'username' in f['fields'] and 'password' in f['fields']),None)
 expect(form is not None,'Native frontend login form is available')
 fields=dict(form['fields']);fields.update(username=username,password='Ci-only-Learner-Password-2026')
 return request(http,urljoin(urljoin(url,page.base or ''),form['action']),fields)
def admissions(action, mode):
 script = str(Path(__file__).with_name('joomla-learning.php'))
 return json.loads(subprocess.check_output(['php', script, str(root), action + '-admissions', mode]))

try:
 guest=client()
 for i in range(40):
  try:request(guest,'/index.php?option=com_jlms&view=courses');break
  except OSError:
   if server.poll() is not None:raise RuntimeError('HTTP server exited')
   time.sleep(.2)
 else:raise RuntimeError('HTTP server not ready')
 course='/index.php?option=com_jlms&view=course&id='+str(fixture['course_id'])
 _,html=request(guest,course);expect('LEARNING_PRIVATE_BODY_' not in html,'Public sheet contains no lesson bodies')
 # HTTP-06: public task dispatch cannot mutate on GET, including mixed case tasks.
 for task in ('enrollment.start', 'enrollment.request', 'lesson.complete', 'lesson.begin'):
  request(guest,'/index.php?option=com_jlms&task='+task,expected=405)
 # Method check must precede CSRF and identity checks.
 request(guest,'/index.php?option=com_jlms&task=enrollment.unrecognised',expected=404)
 request(guest,'/index.php?option=com_jlms&task=lesson.unrecognised',expected=404)
 for task in ('enrollment.start', 'enrollment.request', 'lesson.complete'):
  request(guest,'/index.php?option=com_jlms&task='+task,{},expected=403)
 # HTTP-06: resume is deliberately read-only; a POST cannot follow the redirect.
 request(guest,'/index.php?option=com_jlms&task=enrollment.resume',{},expected=405)
 # Oversized lesson-start POST must be rejected before CSRF, parsing or persistence.
 _,large_begin=request(guest,'/index.php?option=com_jlms&task=lesson.begin',{'padding':'x'*4200},expected=413)
 large_json=json.loads(large_begin)
 expect(large_json['success'] is False and large_json['data']['code']=='COM_JLMS_INVALID_INPUT',
        'HTTP-06 oversized lesson.begin returns a bounded safe JSON error')
 # JSON lesson begin uses the same Joomla CSRF boundary and never returns a successful write.
 _,begin_denied=request(guest,'/index.php?option=com_jlms&task=lesson.begin',{},expected=403)
 expect('COM_JLMS' in begin_denied or 'JINVALID_TOKEN' in begin_denied,'HTTP-06 lesson begin uses JSON error contract')
 # HTTP-03/05: JSON errors provide a server-generated correlation ID and a controlled code.
 error_requests = set()
 for task in ('lesson.begin', 'audio.save'):
  for fields, status, code in (
      (None, 405, 'COM_JLMS_METHOD_NOT_ALLOWED'),
      ({}, 403, 'JINVALID_TOKEN'),
      ({'padding': 'x' * 4200}, 413, 'COM_JLMS_INVALID_INPUT'),
  ):
   _, body = request(guest, '/index.php?option=com_jlms&task=' + task, fields, expected=status)
   response = json.loads(body)
   data = response['data']
   expect(response['success'] is False and data['code'] == code,
          'HTTP-03/05 JSON error returns the controlled application code')
   expect(set(data) == {'code', 'request_id'} and re.fullmatch(r'[0-9a-f]{16}', data['request_id']),
          'HTTP-03/05 JSON error exposes only code and opaque server correlation ID')
   expect(data['request_id'] not in error_requests,
          'HTTP-03/05 each error response has a fresh correlation ID')
   error_requests.add(data['request_id'])
 student=client();login(student,'cilearnerhttp')
 url,html=request(student,course);page=Page(html);form=next((f for f in page.forms if f['id']=='jlms-start-form'),None)
 expect(form is not None,'Authorised student sees start form')
 fields=dict(form['fields']);bad=dict(fields)
 for key in list(bad):
  if re.fullmatch('[a-f0-9]{32}',key):bad.pop(key)
 request(student,urljoin(url,form['action']),bad,expected=403)
 before_admissions = admissions('close', 'auto')
 try:
  _,closed = request(student,course)
  expect('jlms-course-admissions-closed' in closed and 'id="jlms-start-form"' not in closed,
         'closed admissions hide the automatic start form')
  _,stale_start = request(student,urljoin(url,form['action']),fields)
  expect('jlms-course-admissions-closed' in stale_start and 'id="jlms-classroom"' not in stale_start,
         'stale start returns to the course without starting learning')
 finally:
  after_admissions = admissions('reopen', 'auto')
 expect(before_admissions == after_admissions and after_admissions['enrollments'] == 0,
        'closed admissions create no enrollment from a stale form')
 classroom_url,html=request(student,urljoin(url,form['action']),fields)
 expect('id="jlms-classroom"' in html and 'LEARNING_PRIVATE_BODY_1' in html,'Start opens protected text classroom')
 expect('value="0"' in html and 'noindex, nofollow' in html,'Classroom starts at zero and is not indexable')
 enrollment=int(re.search(r'data-enrollment-id="([1-9][0-9]*)"',html).group(1))
 direct='/index.php?option=com_jlms&view=classroom&id='+str(enrollment)
 admissions('close', 'auto')
 try:
  _,existing = request(student,course)
  expect('id="jlms-course-resume"' in existing,'closed admissions still allow the enrolled learner to resume')
 finally:
  admissions('reopen', 'auto')
 request(guest,direct,expected=401)
 # CORE-05: independently override the classroom through Joomla's native loader.
 override=root/'templates/cassiopeia/html/com_jlms/classroom/default.php'
 source=root/'components/com_jlms/tmpl/classroom/default.php'
 override.parent.mkdir(parents=True,exist_ok=True)
 with override.open('x',encoding='utf-8') as output:
  try:
   output.write(source.read_text(encoding='utf-8')+'\n<!-- core05-classroom-override -->\n')
   output.flush()
   _,custom=request(student,direct)
   expect('<!-- core05-classroom-override -->' in custom and 'LEARNING_PRIVATE_BODY_1' in custom,
    'CORE-05 native classroom override retains owner content')
   expect(any(f['id']=='jlms-complete-form' for f in Page(custom).forms),
    'CORE-05 native classroom override retains completion form')
   request(guest,direct,expected=401)
  finally:
   override.unlink()
 _,restored=request(student,direct)
 expect('core05-classroom-override' not in restored and 'id="jlms-classroom"' in restored,
  'CORE-05 fallback to distributed classroom after removal')
 again_url,again=request(student,urljoin(url,form['action']),fields)
 expect(int(re.search(r'data-enrollment-id="([1-9][0-9]*)"',again).group(1))==enrollment,'Repeated start uses same enrollment')
 page=Page(html);completion=next(f for f in page.forms if f['id']=='jlms-complete-form')
 done_fields=dict(completion['fields'])
 _,done=request(student,urljoin(classroom_url,completion['action']),done_fields)
 expect('value="33"' in done,'First required lesson persists 33 percent')
 expect('class="jlms-lesson-already-completed"' in done and 'id="jlms-complete-form"' not in done,
        'Completed text lesson shows its state instead of another completion form')
 _,done=request(student,urljoin(classroom_url,completion['action']),done_fields)
 expect('value="33"' in done,'Repeated completion does not double count')
 # STU-03: a second independent browser session sees the same account progress.
 second_device=client()
 login(second_device,'cilearnerhttp')
 _,second_view=request(second_device,direct)
 expect('id="jlms-progress-meter"' in second_view and 'value="33"' in second_view,
        'STU-03 independent session reads confirmed account progress')
 _,second_course=request(second_device,direct+'&lesson_id='+str(fixture['lessons'][1]))
 second_form=next(f for f in Page(second_course).forms if f['id']=='jlms-complete-form')
 second_bad={k:v for k,v in second_form['fields'].items() if not re.fullmatch('[a-f0-9]{32}',k)}
 request(second_device,urljoin(direct,second_form['action']),second_bad,expected=403)
 _,still_confirmed=request(student,direct)
 expect('value="33"' in still_confirmed,'STU-03 rejected save preserves confirmed progress in first session')
 # Change group membership outside the web process, keeping the same authenticated cookie/session.
 subprocess.run(['php',str(Path(__file__).with_name('joomla-learning.php')),str(root),'revoke',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 request(student,direct,expected=403)
 request(student,urljoin(classroom_url,completion['action']),done_fields,expected=403)
 subprocess.run(['php',str(Path(__file__).with_name('joomla-learning.php')),str(root),'grant',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 _,resumed=request(student,direct)
 expect('value="33"' in resumed,'Restored group resumes existing progress with same session')
 other=client();login(other,'cilearnerother');request(other,direct,expected=404)
 for lesson in fixture['lessons'][1:3]:
  u,h=request(student,direct+'&lesson_id='+str(lesson));form=next(f for f in Page(h).forms if f['id']=='jlms-complete-form')
  _,done=request(student,urljoin(u,form['action']),form['fields'])
 expect('id="jlms-course-completed"' in done and 'value="100"' in done,'All required lessons complete the course')
 expect('id="jlms-course-completed" role="status" data-jlms-state-display="success"' in done
        and 'class="jlms-state-icon" aria-hidden="true"' in done, 'UI-08: completion indicator has visible text and decorative icon')
 _,second_finished=request(second_device,direct)
 expect('id="jlms-course-completed"' in second_finished and 'value="100"' in second_finished,
        'STU-03 second session observes completion without local state')
 dashboard = '/index.php?option=com_jlms&view=mycourses'
 review_id = f'id="jlms-my-course-resume-{enrollment}"'
 card_id = f'id="jlms-my-course-{enrollment}"'
 _,my_courses = request(student, dashboard)
 expect(review_id in my_courses and 'value="100"' in my_courses, 'My Courses can review a completed course')
 _,review_lesson=request(student,direct+'&lesson_id='+str(fixture['lessons'][0]))
 expect('class="jlms-lesson-already-completed"' in review_lesson and 'id="jlms-complete-form"' not in review_lesson
        and 'LEARNING_PRIVATE_BODY_1' in review_lesson,
        'Review retains the completed text lesson without offering a redundant action')
 fixture_script = str(Path(__file__).with_name('joomla-learning.php'))
 auto_course = '/index.php?option=com_jlms&view=course&id=' + str(fixture['course_id'])
 auto_url,open_auto = request(other,auto_course)
 auto_form = next(form for form in Page(open_auto).forms if form['id'] == 'jlms-start-form')
 subprocess.run(['php', fixture_script, str(root), 'suspend-delivery'], check=True)
 try:
  _,paused_auto = request(other,auto_course)
  expect('jlms-start-form' not in paused_auto and 'Learning delivery is suspended' in paused_auto,
         'Open admissions do not offer automatic start while delivery is paused')
  _,stale_paused = request(other,urljoin(auto_url,auto_form['action']),auto_form['fields'])
  course_marker = r'<article\b[^>]*\bid="jlms-course"[^>]*\bdata-course-id="' + str(fixture['course_id']) + '"'
  expect(re.search(course_marker,stale_paused) and 'Learning delivery is suspended' in stale_paused
         and 'jlms-start-form' not in stale_paused and 'jlms-classroom' not in stale_paused,
         'The same browser’s stale automatic form returns to the course without starting')
  _,suspended = request(student, dashboard)
  card = suspended.split(card_id, 1)[-1].split('</article>', 1)[0]
  expect(card_id in suspended and 'Course delivery suspended' in card and 'value="100"' in card
         and review_id not in suspended, 'Suspended delivery retains completed history but removes Review')
  request(student, direct, expected=403)
 finally:
  subprocess.run(['php', fixture_script, str(root), 'restore-delivery'], check=True)
 _,resumed_auto = request(other,auto_course)
 expect(any(form['id']=='jlms-start-form' for form in Page(resumed_auto).forms)
        and 'jlms-course-resume' not in resumed_auto,
        'the unassigned visitor can start normally after delivery is restored; no enrollment was created')
 _,restored = request(student, dashboard)
 expect(review_id in restored and 'value="100"' in restored, 'Resumed delivery restores Review without losing progress')
 approval = '/index.php?option=com_jlms&view=course&id=' + str(fixture['approval_course_id'])
 approval_url, open_course = request(student, approval)
 stale_form = next(form for form in Page(open_course).forms if form['id'] == 'jlms-enrollment-request-form')
 approval_before = admissions('close', 'approval')
 try:
  _,closed_approval = request(student,approval)
  expect('jlms-course-admissions-closed' in closed_approval and 'jlms-enrollment-request-form' not in closed_approval,
         'closed admissions hide the approval request form')
  _,stale_approval = request(student, urljoin(approval_url, stale_form['action']), stale_form['fields'])
  expect('jlms-course-admissions-closed' in stale_approval and 'jlms-course-approval-pending' not in stale_approval,
         'stale approval form returns to the closed course without a pending request')
 finally:
  approval_after = admissions('reopen', 'approval')
 expect(approval_before == approval_after and approval_after == {'enrollments': 0, 'requests': 0},
        'closed admissions do not create a request or enrollment')
 _, pending_course = request(student, urljoin(approval_url, stale_form['action']), stale_form['fields'])
 expect('id="jlms-course-approval-pending"' in pending_course
        and 'id="jlms-enrollment-request-form"' not in pending_course
        and 'Your account is authorised to access this course.' not in pending_course,
        'first approval request is accepted as pending without offering a second request')
 fixture_script = str(Path(__file__).with_name('joomla-learning.php'))
 def approval_fixture(mode, *args):
  return json.loads(subprocess.check_output(['php', fixture_script, str(root), mode, *args]))

 pending_state = approval_fixture('inspect-approval')
 my_courses_path='/index.php?option=com_jlms&view=mycourses'
 _,owner_history=request(student,my_courses_path)
 pending_section=re.search(r'<section data-jlms-pending-admissions.*?</section>',owner_history,re.S)
 expect(pending_section and 'Enrollment requests awaiting approval' in pending_section[0]
        and ('view=course' in pending_section[0] or '/course/' in pending_section[0])
        and 'view=classroom' not in pending_section[0] and '/classroom/' not in pending_section[0],
        'My Courses displays the pending decision as a catalogue link without an enrollment action')
 _,other_history=request(other,my_courses_path)
 expect('data-jlms-pending-admissions' not in other_history and approval_fixture('inspect-approval')==pending_state,
        'Ordinary My Courses views show only their own decisions and do not mutate history')
 _,completed_only=request(student,my_courses_path+'&filter%5Bprogress%5D=completed')
 expect('data-jlms-pending-admissions' not in completed_only,'A decision is not completed enrollment history')
 # #1634: an approval form opened before admissions closed is a normal stale UI action.
 admin=client()
 admin_url,admin_login=request(admin,'/administrator/index.php')
 admin_form=next(x for x in Page(admin_login).forms if 'username' in x['fields'] and 'passwd' in x['fields'])
 request(admin,urljoin(admin_url,admin_form['action']),dict(admin_form['fields'],username='cioperator',passwd='Ci-only-Long-Password-2026'))
 registry='/administrator/index.php?option=com_jlms&view=enrollments&id='+str(fixture['approval_course_id'])
 reg_url,reg_html=request(admin,registry)
 expect('view=manualenrollment' not in reg_html, 'Approval roster does not offer manual enrollment')
 manual_url='/administrator/index.php?option=com_jlms&view=manualenrollment&id='+str(fixture['approval_course_id'])
 _,info=request(admin,manual_url+'&filter%5Buser_id%5D='+str(fixture['http_user_id']))
 expect('Use the dedicated approval workflow for this course.' in info and 'id="jlms-manual-selection"' not in info
        and approval_fixture('inspect-approval')==pending_state,
        'A stale manual preview for the now-approval course shows a recovery message and changes nothing')
 approval_form=next(x for x in Page(reg_html).forms if x['fields'].get('jform[decision]')=='approved')
 admissions('close','approval')
 try:
  _,registry_closed=request(admin,registry)
  actions={x['fields'].get('jform[decision]') for x in Page(registry_closed).forms}
  expect('jlms-pending-requests' in registry_closed and 'New admissions are closed for this course.' in registry_closed
         and 'approved' not in actions and 'rejected' in actions,
         'Closed admissions explain why approval is unavailable and preserve pending requests')
  _,stale_decision=request(admin,urljoin(reg_url,approval_form['action']),approval_form['fields'])
  expect('jlms-pending-requests' in stale_decision and 'New admissions are closed for this course.' in stale_decision
         and approval_fixture('inspect-approval')==pending_state,
         'Stale approval returns to its roster without mutating the request')
 finally:
  admissions('reopen','approval')
 _,registry_restored=request(admin,registry)
 expect(any(x['fields'].get('jform[decision]')=='approved' for x in Page(registry_restored).forms),
        'Reopening admissions restores the approval action for the same pending request')
 expect(pending_state['enrollments'] == 0 and len(pending_state['requests']) == 1
        and pending_state['requests'][0]['status'] == 'pending',
        'exactly one pending request exists before mode changes')
 try:
  for mode in ('auto', 'explicit'):
   expect(approval_fixture('set-approval-course-mode', mode) == pending_state,
          f'changing mode to {mode} preserves the request')
   _, changed_mode = request(student, approval)
   expect('id="jlms-course-approval-pending"' in changed_mode
          and 'id="jlms-start-form"' not in changed_mode
          and 'id="jlms-enrollment-request-form"' not in changed_mode,
          f'pending request retains precedence on the course detail in {mode} mode')
   expect(approval_fixture('inspect-approval') == pending_state,
          f'reading the course detail in {mode} mode changes no request or enrollment')
 finally:
  approval_fixture('set-approval-course-mode', 'approval')

 # Open two copies of the legitimate roster form and decide the request in only one.
 fresh_url, fresh_registry = request(admin, registry)
 first_decision = next(x for x in Page(fresh_registry).forms if x['fields'].get('jform[decision]') == 'rejected')
 stale_url, stale_registry = request(admin, registry)
 stale_decision = next(x for x in Page(stale_registry).forms if x['fields'].get('jform[decision]') == 'approved')
 rejection_fields = dict(first_decision['fields'], **{'jform[reason]': 'PRIVATE_APPROVAL_REASON_FOR_CI'})
 _, decision_roster = request(admin, urljoin(fresh_url, first_decision['action']), rejection_fields)
 expect('Enrollment request decision saved.' in decision_roster, 'Native rejection is applied once')
 rejected_state = approval_fixture('inspect-approval')
 recovered_url, recovered_roster = request(admin, urljoin(stale_url, stale_decision['action']), stale_decision['fields'])
 expect('view=enrollments' in recovered_url
        and ('id=' + str(fixture['approval_course_id'])) in recovered_url
        and 'The roster has been refreshed; no decision was applied.' in recovered_roster
        and not any(x['fields'].get('jform[decision]') for x in Page(recovered_roster).forms)
        and approval_fixture('inspect-approval') == rejected_state,
        'A stale administrative decision returns to its current roster, with no change or duplicate')
 _,after_decision=request(student,my_courses_path)
 expect('data-jlms-pending-admissions' not in after_decision,'The resolved decision leaves the pending section')
 _, rejected_course = request(student, approval)
 expect('data-jlms-approval-state="rejected"' in rejected_course
        and 'id="jlms-enrollment-request-form"' not in rejected_course
        and 'PRIVATE_APPROVAL_REASON_FOR_CI' not in rejected_course
        and 'Your account is authorised to access this course.' not in rejected_course,
        'declined course shows the private decision state without exposing the internal reason')
 _, stale_course = request(student, urljoin(approval_url, stale_form['action']), stale_form['fields'])
 expect('A decision has already been made on this request.' in stale_course
        and 'data-jlms-approval-state="rejected"' in stale_course,
        'stale approval form returns to the course with an explanatory message')
 state_after = json.loads(subprocess.check_output(['php', fixture_script, str(root), 'inspect-approval']))
 expect(state_after == rejected_state and len(state_after['requests']) == 1
        and state_after['requests'][0]['status'] == 'rejected' and state_after['enrollments'] == 0,
        'stale submission neither mutates nor duplicates decision and creates no enrollment')
 try:
  approval_fixture('set-approval-course-mode', 'auto')
  _, auto_after_rejection = request(student, approval)
  expect('id="jlms-start-form"' in auto_after_rejection
         and 'data-jlms-approval-state="rejected"' not in auto_after_rejection,
         'past rejection is not rendered as a block after switching to auto')
 finally:
  approval_fixture('set-approval-course-mode', 'approval')
 # #1639: ordinary native logout submissions retain Joomla's session handling.
 logout_client = client()
 login(logout_client, 'cilearnerhttp')
 try:
  for mode in ('logout-default', 'logout-configured', 'logout-restricted'):
   settings = approval_fixture(mode)
   active_url, active_body = request(logout_client, classroom_url)
   page = Page(active_body)
   logout_form = next(form for form in page.forms if form['id'] == f"login-form-{settings['module']}")
   fields = logout_form['fields']
   expect(fields['task'] == 'user.logout', 'The native Joomla logout task remains unchanged')
   destination = b64decode(fields['return']).decode()
   if mode == 'logout-configured':
    expect(destination == f"index.php?Itemid={settings['home']}", 'An explicit Joomla return remains unchanged')
   _, final_body = request(logout_client, urljoin(urljoin(active_url, page.base or ''), logout_form['action']), fields)
   expect('id="jlms-classroom"' not in final_body and 'LEARNING_PRIVATE_BODY_' not in final_body,
          'Native logout lands outside the classroom without returning lesson content')
   if mode == 'logout-default':
    course_id = fixture['course_id']
    public_course = re.search(r'<article id="jlms-course"[^>]*data-course-id="' + str(course_id) + '"', final_body)
    expect(public_course, 'Default classroom logout returns to the guest-visible sheet for the same course')
   else:
    expect(re.search(r'<body[^>]*\bitemid-' + str(settings['home']) + r'\b', final_body),
           'Configured return or unavailable course leads to Joomla’s public home menu item')
    if mode == 'logout-restricted':
     expect(destination == base + '/', 'A guest-hidden course uses the site root as its return')
   request(logout_client, classroom_url, expected=401)
   login(logout_client, 'cilearnerhttp')
   _, resumed_body = request(logout_client, classroom_url)
   pattern = r'<progress id="jlms-progress-meter"[^>]*\bvalue="([0-9]+)"'
   before_meter = re.search(pattern, active_body)
   after_meter = re.search(pattern, resumed_body)
   expect(before_meter and after_meter and before_meter[1] == after_meter[1],
          'The same learner keeps the recorded progress after logging back in')
  settings = approval_fixture('logout-default')
  ordinary_url, ordinary_body = request(logout_client, course)
  ordinary_form = next(form for form in Page(ordinary_body).forms if form['id'] == f"login-form-{settings['module']}")
  expect(b64decode(ordinary_form['fields']['return']).decode() == ordinary_url,
         'Logout on an ordinary public course keeps the original module return')
  # #1877: exercise native logout from a successfully rendered learner overview.
  for mode in ('logout-default', 'logout-configured'):
   settings = approval_fixture(mode)
   active_url, active_body = request(logout_client, '/index.php?option=com_jlms&view=dashboard')
   page = Page(active_body)
   expect('id="jlms-dashboard-summary"' in active_body, 'The learner opens the protected dashboard from My courses')
   form = next(f for f in page.forms if f['id'] == f"login-form-{settings['module']}")
   fields = form['fields']
   expect(fields['task'] == 'user.logout', 'Dashboard leaves session closure to native Joomla logout')
   if mode == 'logout-configured':
    expect(b64decode(fields['return']).decode() == f"index.php?Itemid={settings['home']}",
           'Dashboard preserves a configured Joomla logout destination')
   _, final_body = request(logout_client, urljoin(urljoin(active_url, page.base or ''), form['action']), fields)
   expect('id="jlms-dashboard"' not in final_body and 'LEARNING_PRIVATE_BODY_' not in final_body,
          'Native dashboard logout returns without showing private content')
   if mode == 'logout-default':
    expect('id="jlms-courses"' in final_body, 'Default overview logout reaches the public JD Learn catalogue')
   else:
    expect(re.search(r'<body[^>]*\bitemid-' + str(settings['home']) + r'\b', final_body),
           'Configured overview logout reaches the native Joomla home menu item')
   request(logout_client, active_url, expected=401)
   login(logout_client, 'cilearnerhttp')
  # #1986: My courses is a different authenticated view from the overview.
  for mode in ('logout-default', 'logout-configured'):
   settings = approval_fixture(mode)
   active_url, active_body = request(logout_client, '/index.php?option=com_jlms&view=mycourses')
   page = Page(active_body)
   expect('jlms-my-courses-view' in active_body, 'The learner opens the dedicated My courses view')
   form = next(f for f in page.forms if f['id'] == f"login-form-{settings['module']}")
   fields = form['fields']
   expect(fields['task'] == 'user.logout', 'My courses leaves logout to Joomla')
   if mode == 'logout-configured':
    expect(b64decode(fields['return']).decode() == f"index.php?Itemid={settings['home']}",
           'My courses preserves the explicit Joomla logout destination')
   _, final_body = request(logout_client, urljoin(urljoin(active_url, page.base or ''), form['action']), fields)
   if mode == 'logout-default':
    expect('id="jlms-courses"' in final_body and 'jlms-my-courses-view' not in final_body,
           'Default My courses logout opens the public catalogue')
   else:
    expect(re.search(r'<body[^>]*\bitemid-' + str(settings['home']) + r'\b', final_body),
           'Configured My courses logout opens the Joomla home menu item')
   request(logout_client, active_url, expected=401)
   login(logout_client, 'cilearnerhttp')
  # #2110: reuse Joomla's native logout handling from My certificates as well.
  for mode in ('logout-default', 'logout-configured'):
   settings = approval_fixture(mode)
   active_url, active_body = request(logout_client, '/index.php?option=com_jlms&view=mycertificates')
   page = Page(active_body)
   expect('id="jlms-my-certificates-view"' in active_body, 'The learner opens the dedicated My certificates view')
   form = next(f for f in page.forms if f['id'] == f"login-form-{settings['module']}")
   fields = form['fields']
   expect(fields['task'] == 'user.logout', 'My certificates leaves session closure to native Joomla logout')
   if mode == 'logout-configured':
    expect(b64decode(fields['return']).decode() == f"index.php?Itemid={settings['home']}",
           'My certificates preserves the configured Joomla logout destination')
   _, final_body = request(logout_client, urljoin(urljoin(active_url, page.base or ''), form['action']), fields)
   expect('id="jlms-my-certificates-view"' not in final_body, 'Logout never returns to the private certificate view')
   if mode == 'logout-default':
    expect('id="jlms-courses"' in final_body, 'Default My certificates logout opens the public catalogue')
   else:
    expect(re.search(r'<body[^>]*\bitemid-' + str(settings['home']) + r'\b', final_body),
           'Configured My certificates logout opens the Joomla home menu item')
   _, guest_error = request(logout_client, active_url, expected=401)
   expect('COM_JLMS_LOGIN_REQUIRED' not in guest_error and 'Sign in with your account to open the course.' in guest_error,
          'Direct guest request remains protected and explains the login requirement')
   login(logout_client, 'cilearnerhttp')
 finally:
  approval_fixture('logout-cleanup')
 print(json.dumps({'learning_http_checks':checks,'status':'passed','group_revocation_same_session':'passed','ownership':'passed','csrf':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-6000:],file=sys.stderr);raise
finally:
 server.terminate()
 try:server.wait(timeout=5)
 except subprocess.TimeoutExpired:server.kill();server.wait()
 log.close()
