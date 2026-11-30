"""Real Joomla frontend identity, CSRF, ownership and mid-session group revocation."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlsplit,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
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
  if tag=='base':self.base=a.get('href')
  if tag=='a' and 'href' in a:
   self.links.append(a)
  if tag=='form':self.current={'id':a.get('id',''),'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a:self.current['fields'][a['name']]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
log=open(root.parent/'quiz-attempts-http.log','w+')
config_path=root/'configuration.php'
original_config=config_path.read_text()
server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
def request(http,path,fields=None,expected=200):
 try:
  with http.open(urljoin(base,path),data=None if fields is None else urlencode(fields).encode(),timeout=20) as r:status=r.status;url=r.geturl();body=r.read().decode('utf-8')
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read().decode('utf-8',errors='replace')
 if status!=expected:raise RuntimeError('HTTP '+str(status)+' expected '+str(expected)+' for '+path+'; '+re.sub(r'<[^>]+>',' ',body)[-3000:])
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
def restart_routing_server(sef):
 global server
 server.terminate()
 server.wait(timeout=10)
 config, count=re.subn(r'public\s+\$sef\s*=\s*[^;]+;',f'public $sef = {sef};',original_config)
 if count!=1:
  raise RuntimeError('SEF configuration missing')
 config_path.write_text(config)
 server=subprocess.Popen(['php','-d','opcache.enable_cli=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
 for _ in range(40):
  try:
   request(client(),'/index.php?option=com_jlms&view=courses')
   return
  except OSError:
   time.sleep(.2)
 raise RuntimeError('Routing server not ready')

def check_route(url,sef,menu_view,menu_id,view,attempt_id=None):
 parsed=urlsplit(url)
 params=parse_qs(parsed.query)
 enrollment=str(fixture['http_enrollment'])
 expect(params.get('lesson_id')==[str(fixture['lesson_id'])], 'Route retains lesson: '+url)
 if sef:
  expect(parsed.path.endswith('/quiz-routing-'+menu_view+'/'+view+'/'+enrollment),
   'SEF menu context for '+view+': '+url)
 else:
  expect(params.get('Itemid')==[str(menu_id)] and params.get('view')==[view]
   and params.get('id')==[enrollment], 'Non-SEF menu context for '+view+': '+url)
 if attempt_id is not None:
  expect(params.get('attempt_id')==[str(attempt_id)], 'History retains attempt: '+url)

def check_routing(student,guest,attempt_id=None):
 for sef in (0,1):
  restart_routing_server(sef)
  for menu_view,menu_id in fixture['routing_menus'].items():
   classroom='/index.php?'+urlencode({'option':'com_jlms','view':'classroom',
    'id':fixture['http_enrollment'],'lesson_id':fixture['lesson_id'],'Itemid':menu_id})
   classroom_url,html=request(student,classroom)
   quiz_link=next(a['href'] for a in Page(html).links if a.get('id')=='jlms-lesson-quiz')
   quiz_url=urljoin(classroom_url,quiz_link)
   check_route(quiz_url,sef,menu_view,menu_id,'quiz')
   quiz_url,quiz_html=request(student,quiz_url)
   expect('id="jlms-quiz"' in quiz_html and
    'data-enrollment-id="'+str(fixture['http_enrollment'])+'"' in quiz_html,
    'Quiz route resolves enrolled learner')
   check_route(quiz_url,sef,menu_view,menu_id,'quiz')
   request(guest,quiz_url,expected=401)
   if attempt_id is not None:
    history=next(a['href'] for a in Page(quiz_html).links
     if parse_qs(urlsplit(a['href']).query).get('attempt_id')==[str(attempt_id)])
    history_url=urljoin(quiz_url,history)
    check_route(history_url,sef,menu_view,menu_id,'quiz',attempt_id)
    history_url,quiz_html=request(student,history_url)
    check_route(history_url,sef,menu_view,menu_id,'quiz',attempt_id)
    expect('id="jlms-quiz-result"' in quiz_html,'History opens completed attempt')
   else:
    expect('id="jlms-quiz-start"' in quiz_html,'Initial quiz is ready to start')
   back=next(a['href'] for a in Page(quiz_html).links if a.get('id')=='jlms-quiz-back')
   back_url=urljoin(quiz_url,back)
   check_route(back_url,sef,menu_view,menu_id,'classroom')
   _,back_html=request(student,back_url)
   expect('id="jlms-classroom"' in back_html and 'id="jlms-lesson-quiz"' in back_html,
    'Quiz returns to its classroom lesson')
 restart_routing_server(1 if re.search(r'public\s+\$sef\s*=\s*1\s*;',original_config) else 0)

import uuid
try:
 guest=client()
 for i in range(40):
  try:request(guest,'/index.php?option=com_jlms&view=courses');break
  except OSError:time.sleep(.2)
 else:raise RuntimeError('Server not ready')
 path='/index.php?option=com_jlms&view=quiz&id='+str(fixture['http_enrollment'])+'&lesson_id='+str(fixture['lesson_id'])
 request(guest,path,expected=401)
 student=client();login(student,'cilearnerhttp')
 check_routing(student,guest)
 _,html=request(student,path)
 expect('id="jlms-quiz"' in html and 'PRIVATE_QUIZ_PROMPT_V1' not in html,'Prestart view has no questions or grading')
 config=None
 for script in re.findall(r'<script[^>]*>(.*?)</script>',html,re.S):
  try:
   data=json.loads(script)
   if isinstance(data,dict) and 'com_jlms.quiz' in data:config=data['com_jlms.quiz'];break
  except json.JSONDecodeError:pass
 expect(config is not None,'Native script options are present')
 common={'enrollment_id':fixture['http_enrollment'],'lesson_id':fixture['lesson_id'],config['token']:1}
 endpoint=lambda task:'/index.php?option=com_jlms&task=quiz.'+task+'&format=json'
 start={**common,'mutation_id':str(uuid.uuid4())}
 request(student,endpoint('start'),{k:v for k,v in start.items() if k!=config['token']},expected=403)
 request(student,endpoint('start'),expected=405)
 _,body=request(student,endpoint('start'),start);data=json.loads(body)['data'];attempt=data['attempt']
 expect(len(data['questions'])==2 and 'correct' not in data['questions'][0] and 'PRIVATE_CORRECT_EXPLANATION' not in body,'Start returns public snapshots only')
 _,replay=request(student,endpoint('start'),start);expect(json.loads(replay)['data']['attempt']['id']==attempt['id'],'Native HTTP start replay')
 _,html=request(student,path);expect('id="jlms-quiz-questions"' in html and 'id="jlms-quiz-submit"' in html and 'PRIVATE_CORRECT_EXPLANATION' not in html,'Native MVC active view and CSS hooks')
 payload={**common,'attempt_id':attempt['id'],'revision':attempt['revision'],'mutation_id':str(uuid.uuid4()),'answers_json':json.dumps({q['id']:['first','second'] if q['kind']=='multiple' else ['first'] for q in data['questions']})}
 _,saved=request(student,endpoint('save'),payload);saved=json.loads(saved)['data'];expect(saved['attempt']['revision']==2,'HTTP save increments revision')
 request(student,endpoint('save'),{**payload,'mutation_id':str(uuid.uuid4())},expected=409)
 submit={**payload,'revision':2,'mutation_id':str(uuid.uuid4())}
 _,done=request(student,endpoint('submit'),submit);done=json.loads(done)['data'];expect(done['attempt']['passed'] and done['course_completed'] and done['feedback_available'],'HTTP submit grades and completes')
 _,again=request(student,endpoint('submit'),submit);expect(json.loads(again)['data']['replay'],'HTTP submit replay idempotent')
 _,html=request(student,path);expect('id="jlms-quiz-result"' in html and 'PRIVATE_CORRECT_EXPLANATION' in html,'Closed result releases permitted feedback')
 check_routing(student,guest,attempt['id'])
 access=json.loads((root.parent/'learning-fixture.json').read_text())
 subprocess.run(['php','tests/joomla-learning.php',str(root),'revoke',str(access['http_user_id']),str(access['group_id'])],check=True,capture_output=True)
 try:request(student,endpoint('submit'),submit,expected=403)
 finally:subprocess.run(['php','tests/joomla-learning.php',str(root),'grant',str(access['http_user_id']),str(access['group_id'])],check=True,capture_output=True)
 expect(True,'Native HTTP replay rechecks current Joomla level')
 print(json.dumps({'quiz_http_checks':checks,'status':'passed'}))
except Exception:
 log.flush()
 log.seek(0)
 print(log.read()[-12000:],file=sys.stderr)
 raise
finally:
 config_path.write_text(original_config)
 server.terminate()
 try:server.wait(timeout=10)
 except subprocess.TimeoutExpired:server.kill()
 log.close()
 subprocess.run(['php','tests/joomla-quiz-attempts.php',str(root),'routing-cleanup'],check=True,capture_output=True)
