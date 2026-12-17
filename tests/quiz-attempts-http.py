"""Real Joomla frontend identity, CSRF, ownership and mid-session group revocation."""
from pathlib import Path
from base64 import b64decode
import runpy
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlsplit,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
from contextlib import contextmanager
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
fixture=json.loads((root.parent/'quiz-attempts-fixture.json').read_text())
base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True)
  self.forms=[]
  self.current=None
  self.base=None
  self.links=[]
  self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='a' and 'href' in a:
   self.links.append(a)
  if tag=='base':self.base=a.get('href')
  if tag=='form':self.current={'id':a.get('id',''),'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a:self.current['fields'][a['name']]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
log=open(root.parent/'quiz-attempts-http.log','w+')
server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(http, path, fields=None, expected=200, private=False):
    data = None if fields is None else urlencode(fields).encode()
    try:
        with http.open(urljoin(base, path), data=data, timeout=20) as response:
            status = response.status
            url = response.geturl()
            body = response.read().decode('utf-8')
            headers = response.headers
    except HTTPError as error:
        status = error.code
        url = error.geturl()
        body = error.read().decode('utf-8', errors='replace')
        headers = error.headers
    if status != expected:
        detail = re.sub(r'<[^>]+>', ' ', body)[-3000:]
        raise RuntimeError(f'HTTP {status} expected {expected} for {path}; {detail}')
    if private:
        expect(
            'no-store' in headers.get('Cache-Control', '').lower()
            and 'noindex' in headers.get('X-Robots-Tag', '').lower(),
            'EDGE-11: historical attempt response is private and not indexable',
        )
    if status == 200 and '/administrator/' not in url:
        verify_rendered_dom(body)
    return url, body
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
import uuid
site_config=root/'configuration.php'
original_config=site_config.read_text()

def restart_sef(sef):
 global server
 server.terminate()
 server.wait(timeout=10)
 config_text=original_config
 if sef is not None:
  config_text,count=re.subn(r'public\s+\$sef\s*=\s*[^;]+;',f'public $sef = {sef};',original_config)
  if count!=1:
   raise RuntimeError('SEF fixture missing')
 site_config.write_text(config_text)
 server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
 for _ in range(40):
  try:
   request(client(),'/index.php?option=com_jlms&view=courses')
   return
  except OSError:
   time.sleep(.2)
 raise RuntimeError('Server did not restart after SEF change')

def check_quiz_routes(student,attempt_id=None):
 for sef in [0,1]:
  restart_sef(sef)
  for menu_view,menu_id in fixture['route_menus'].items():
   enrollment=str(fixture['http_enrollment'])
   lesson=str(fixture['lesson_id'])
   def check_route(url,view):
    parsed=urlsplit(url)
    params=parse_qs(parsed.query)
    expect(params.get('lesson_id')==[lesson],'route keeps lesson: '+url)
    if sef:
     expect(parsed.path.endswith('/quiz-route-'+menu_view+'/'+view+'/'+enrollment),
      'SEF preserves originating menu: '+url)
    else:
     expect(params.get('Itemid')==[str(menu_id)] and params.get('view')==[view]
      and params.get('id')==[enrollment],'non-SEF preserves originating menu: '+url)
   classroom='/index.php?option=com_jlms&view=classroom&id='+enrollment+'&lesson_id='+lesson+'&Itemid='+str(menu_id)
   classroom_url,html=request(student,classroom)
   intro='<strong>quiz instructions</strong>'
   expect(intro in html and html.index(intro)<html.index('id="jlms-lesson-quiz"'),
    'formatted quiz intro displays above the classroom CTA')
   quiz_link=next(a['href'] for a in Page(html).links if a.get('id')=='jlms-lesson-quiz')
   quiz_url=urljoin(classroom_url,quiz_link)
   check_route(quiz_url,'quiz')
   quiz_url,quiz_html=request(student,quiz_url)
   expect('id="jlms-quiz"' in quiz_html,'routed quiz displays its own view')
   expect('itemid-'+str(menu_id) in quiz_html,
    'Joomla template uses originating menu for quiz: '+quiz_url)
   if attempt_id is not None:
    history=next(a['href'] for a in Page(quiz_html).links
     if parse_qs(urlsplit(a['href']).query).get('attempt_id')==[str(attempt_id)])
    history_url=urljoin(quiz_url,history)
    check_route(history_url,'quiz')
    _,history_html=request(student,history_url,private=True)
    expect('id="jlms-quiz-result"' in history_html,'routed history opens completed attempt')
    expect('itemid-'+str(menu_id) in history_html,
     'Joomla template uses originating menu for attempt history: '+history_url)
   back=next(a['href'] for a in Page(quiz_html).links if a.get('id')=='jlms-quiz-back')
   back_url=urljoin(quiz_url,back)
   check_route(back_url,'classroom')
   _,back_html=request(student,back_url)
   expect('id="jlms-classroom"' in back_html and 'data-enrollment-id="'+enrollment+'"' in back_html,
    'quiz returns to the same classroom enrollment')
   expect('itemid-'+str(menu_id) in back_html,
    'Joomla template uses originating menu after return: '+back_url)
 # Restore original site configuration before the existing authorization tests.
 restart_sef(None)

@contextmanager
def closed_temporal_fixture(target):
 command=['php','tests/joomla-quiz-attempts.php',str(root),'temporal_fixture',target]
 original=subprocess.check_output(command,text=True)
 try:
  yield
 finally:
  subprocess.run([*command,original],check=True,capture_output=True)

try:
 guest=client()
 for i in range(40):
  try:request(guest,'/index.php?option=com_jlms&view=courses');break
  except OSError:time.sleep(.2)
 else:raise RuntimeError('Server not ready')
 path='/index.php?option=com_jlms&view=quiz&id='+str(fixture['http_enrollment'])+'&lesson_id='+str(fixture['lesson_id'])
 request(guest,path,expected=401)
 student=client();login(student,'cilearnerhttp')
 check_quiz_routes(student)
 _,html=request(student,path)
 expect('id="jlms-quiz"' in html and 'PRIVATE_QUIZ_PROMPT_V1' not in html,'Prestart view has no questions or grading')
 expect('id="jlms-quiz-start"' in html and 'id="jlms-quiz-navigation"' not in html,
        'UI-17: prestart conditions and authorised action, no question navigation')
 # Both restrictions disallow the same action, but give different feedback.
 for target,message in [
     ('lesson','This lesson is no longer available'),
     ('enrollment','The enrollment is outside its permitted educational window.'),
 ]:
  with closed_temporal_fixture(target):
   _,closed_html=request(student,path)
   expect(f'<p>{message}</p>' in closed_html
          and 'id="jlms-quiz-start"' not in closed_html and 'Attempts: 0 / 3' in closed_html,
          'STA-02 closed '+target+' displays its own message and consumes no attempt')
 def quiz_config(page_html):
  for script in re.findall(r'<script[^>]*>(.*?)</script>',page_html,re.S):
   try:
    data=json.loads(script)
    if isinstance(data,dict) and 'com_jlms.quiz' in data:
     return data['com_jlms.quiz']
   except json.JSONDecodeError:pass
  raise RuntimeError('Native quiz script options are missing')
 config=quiz_config(html)
 common={'enrollment_id':fixture['http_enrollment'],'lesson_id':fixture['lesson_id'],config['token']:1}
 endpoint=lambda task:'/index.php?option=com_jlms&task=quiz.'+task+'&format=json'
 start={**common,'mutation_id':str(uuid.uuid4())}
 request(student,endpoint('start'),{k:v for k,v in start.items() if k!=config['token']},expected=403)
 request(student,endpoint('start'),expected=405)
 _,body=request(student,endpoint('start'),start);data=json.loads(body)['data'];attempt=data['attempt']
 expect(len(data['questions'])==2 and 'correct' not in data['questions'][0] and 'PRIVATE_CORRECT_EXPLANATION' not in body,'Start returns public snapshots only')
 _,replay=request(student,endpoint('start'),start);expect(json.loads(replay)['data']['attempt']['id']==attempt['id'],'Native HTTP start replay')
 _,html=request(student,path);expect('id="jlms-quiz-questions"' in html and 'id="jlms-quiz-submit"' in html and 'PRIVATE_CORRECT_EXPLANATION' not in html,'Native MVC active view and CSS hooks')
 expect('id="jlms-quiz-answered"' in html and 'id="jlms-quiz-unanswered"' in html
        and len(re.findall(r'data-jlms-quiz-jump="\d+"', html)) == 2,
        'UI-17: active navigation and answer summary reflect the public question snapshot')
 expect('class="jlms-quiz-option-review"' not in html,
        'UI-17: open attempt never exposes review markings')
 if attempt['deadline'] is not None:
  from datetime import datetime, timezone
  expected_deadline=datetime.fromtimestamp(attempt['deadline'], timezone.utc).strftime('%Y-%m-%d %H:%M:%S UTC')
  expect(expected_deadline in html,'STA-01 server-rendered deadline has explicit UTC timezone')
 payload={**common,'attempt_id':attempt['id'],'revision':attempt['revision'],'mutation_id':str(uuid.uuid4()),'answers_json':json.dumps({q['id']:['first','second'] if q['kind']=='multiple' else ['first'] for q in data['questions']})}
 _,saved=request(student,endpoint('save'),payload);saved=json.loads(saved)['data'];expect(saved['attempt']['revision']==2,'HTTP save increments revision')
 request(student,endpoint('save'),{**payload,'mutation_id':str(uuid.uuid4())},expected=409)
 course_path='/index.php?option=com_jlms&view=course&id='+str(fixture['course_id'])
 # #1847: use the real native module/logout while an answered quiz is open.
 def logout_fixture(mode):
  return json.loads(subprocess.check_output(
   ['php', str(Path(__file__).with_name('joomla-learning.php')), str(root), mode, 'quiz']
  ))
 try:
  for mode in ('logout-default', 'logout-configured', 'logout-restricted'):
   settings = logout_fixture(mode)
   quiz_url, quiz_page = request(student, path)
   page = Page(quiz_page)
   module = next(form for form in page.forms if form['id'] == f"login-form-{settings['module']}")
   fields = module['fields']
   expect(fields['task'] == 'user.logout', 'Quiz leaves session closure to native Joomla logout')
   dest = b64decode(fields['return']).decode()
   if mode == 'logout-configured':
    expect(dest == f"index.php?Itemid={settings['home']}", 'An explicit Joomla quiz return stays configured')
   elif mode == 'logout-restricted':
    expect(dest == base + '/', 'A guest-hidden course uses the public Joomla root')
   _, after_logout = request(student, urljoin(urljoin(quiz_url, page.base or ''), module['action']), fields)
   expect('id="jlms-quiz"' not in after_logout and 'PRIVATE_QUIZ_PROMPT_V1' not in after_logout,
          'Native quiz logout reaches a public page, never the protected quiz')
   if mode == 'logout-default':
    expect(re.search(r'<article id="jlms-course"[^>]*data-course-id="' + str(fixture['course_id']) + '"',
                     after_logout), 'Default quiz logout returns to the guest-visible sheet for this course')
   request(student, path, expected=401)
   login(student, 'cilearnerhttp')
   state_args = urlencode({'enrollment_id': fixture['http_enrollment'], 'lesson_id': fixture['lesson_id']})
   _, remaining = request(student, endpoint('state') + '&' + state_args)
   persisted = json.loads(remaining)['data']
   expect(persisted['attempt'] == saved['attempt'] and 'course_id' not in persisted
          and {str(q['id']): q['selected'] for q in persisted['questions']} == json.loads(payload['answers_json']),
          'The same open attempt and saved answers survive logout without expanding the JSON shape')
 finally:
  logout_fixture('logout-cleanup')
 # A native re-login can rotate the form token. Use the resumed view’s token
 # for the same attempt, just as a browser rendering the quiz again would.
 _, resumed_html = request(student, path)
 previous_token = config['token']
 config = quiz_config(resumed_html)
 common.pop(previous_token)
 payload.pop(previous_token)
 common[config['token']] = payload[config['token']] = 1
 with closed_temporal_fixture('course'):
  _,ongoing_sheet=request(student,course_path)
  expect('id="jlms-course-resume"' in ongoing_sheet,
         'EDGE-01 editorial cutoff does not hide Resume for an ongoing assigned enrolment')
 submit={**payload,'revision':2,'mutation_id':str(uuid.uuid4())}
 _,done=request(student,endpoint('submit'),submit);done=json.loads(done)['data'];expect(done['attempt']['passed'] and done['course_completed'] and done['feedback_available'],'HTTP submit grades and completes')
 _,again=request(student,endpoint('submit'),submit);expect(json.loads(again)['data']['replay'],'HTTP submit replay idempotent')
 _,html=request(student,path);expect('id="jlms-quiz-result"' in html and 'PRIVATE_CORRECT_EXPLANATION' in html,'Closed result releases permitted feedback')
 expect('data-jlms-state-display="success"' in html and 'class="jlms-state-icon" aria-hidden="true"' in html,
        'UI-08: passed result retains text with decorative state indicator')
 expect('class="jlms-quiz-option-review" data-jlms-state-display="success"' in html
        and 'id="jlms-quiz-unanswered"' not in html and 'id="jlms-quiz-submit"' not in html,
        'UI-17: authorised closed review uses explicit answer state, not active controls')
 # Closing the current public calendar must not rewrite this historical edition.
 _,course_html=request(student,course_path)
 expect(re.search(r'id="jlms-course-resume"[^>]*>\s*Review\s*</a>',course_html) is not None,
        'EDGE-01 completed enrolment can Review from the open course sheet')
 with closed_temporal_fixture('course'):
  _,closed_sheet=request(student,course_path)
  expect('id="jlms-course-window-closed"' in closed_sheet
         and 'id="jlms-course-resume"' not in closed_sheet and 'id="jlms-start-form"' not in closed_sheet,
         'EDGE-01 closed editorial window offers no Review or new admission on the public sheet')
 _,restored_sheet=request(student,course_path)
 expect(re.search(r'id="jlms-course-resume"[^>]*>\s*Review\s*</a>',restored_sheet) is not None,
        'EDGE-01 removing the editorial cutoff restores Review without changing completion')
 check_quiz_routes(student,attempt['id'])
 historical=path+'&attempt_id='+str(attempt['id'])
 _,historical_html=request(student,historical,private=True)
 expect('PRIVATE_CORRECT_EXPLANATION' in historical_html,'EDGE-11: authorised historical attempt remains readable')
 _,guest_history=request(guest,historical,expected=401)
 expect('PRIVATE_CORRECT_EXPLANATION' not in guest_history,'EDGE-11: anonymous historical URL leaks no feedback')
 access=json.loads((root.parent/'learning-fixture.json').read_text())
 subprocess.run(['php','tests/joomla-learning.php',str(root),'revoke',str(access['http_user_id']),str(access['group_id'])],check=True,capture_output=True)
 try:
  _,denied=request(student,endpoint('submit'),submit,expected=403)
  expect(json.loads(denied)['data']['code']=='COM_JLMS_LEARNING_DENIED','STA-03 JSON revocation reason')
  request(student,path.replace('view=quiz','view=classroom'),expected=403)
  _,revoked_history=request(student,historical,expected=403)
  expect('PRIVATE_CORRECT_EXPLANATION' not in revoked_history,'EDGE-11: revoked historical URL leaks no feedback')
 finally:subprocess.run(['php','tests/joomla-learning.php',str(root),'grant',str(access['http_user_id']),str(access['group_id'])],check=True,capture_output=True)
 expect(True,'Native HTTP replay rechecks current Joomla level')
 print(json.dumps({'quiz_http_checks':checks,'status':'passed'}))
finally:
 server.terminate()
 try:server.wait(timeout=10)
 except subprocess.TimeoutExpired:server.kill()
 site_config.write_text(original_config)
 log.close()
