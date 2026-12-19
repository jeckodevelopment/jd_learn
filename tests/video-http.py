"""Real Joomla frontend identity, CSRF, ownership and mid-session group revocation."""
from pathlib import Path
import runpy
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor,HTTPRedirectHandler
from urllib.error import HTTPError
from urllib.parse import parse_qs,urljoin,urlencode,urlsplit
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
fixture=json.loads((root.parent/'video-fixture.json').read_text())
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
log=open(root.parent/'video-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
class ObserveRedirect(HTTPRedirectHandler):
 def __init__(self):self.hops=[]
 def redirect_request(self,req,fp,code,msg,headers,newurl):
  self.hops.append((req.get_method(),code,newurl))
  return super().redirect_request(req,fp,code,msg,headers,newurl)
def client(redirect=None):
 return build_opener(HTTPCookieProcessor(CookieJar()), *([redirect] if redirect else []))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(http, path, fields=None, expected=200):
    try:
        with http.open(urljoin(base, path), data=None if fields is None else urlencode(fields).encode(), timeout=20) as response:
            status = response.status
            url = response.geturl()
            headers = response.headers
            body = response.read().decode('utf-8')
    except HTTPError as error:
        status = error.code
        url = error.geturl()
        headers = error.headers
        body = error.read().decode('utf-8', errors='replace')
    if status != expected:
        raise RuntimeError('HTTP ' + str(status) + ' expected ' + str(expected) + ' for ' + path + '; ' + re.sub(r'<[^>]+>', ' ', body)[-3000:])
    # PVD-04: actual HTTP headers, including rejected requests, not only queued headers.
    if path in video_task_urls:
        directives = {part.strip().lower() for value in headers.get_all('Cache-Control', []) for part in value.split(',')}
        expect({'private', 'no-store'} <= directives and 'public' not in directives, 'PVD-04 private no-store video response: ' + path)
    if status == 200 and '/administrator/' not in url:
        verify_rendered_dom(body)
    return url, body
video_task_urls=set()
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
try:
 guest=client()
 for i in range(40):
  try:request(guest,'/index.php?option=com_jlms&view=courses');break
  except OSError:
   if server.poll() is not None:raise RuntimeError('HTTP server exited')
   time.sleep(.2)
 student=client();login(student,'cilearner')
 direct='/index.php?option=com_jlms&view=classroom&id='+str(fixture['enrollment_id'])+'&lesson_id='+str(fixture['lesson_id'])
 _,html=request(student,direct)
 expect('id="jlms-video-region"' in html and 'id="jlms-complete-form"' not in html,'Video classroom has player region and no manual completion')
 expect('id="jlms-video-load"' not in html and 'id="jlms-video-stop"' not in html,'Classroom renders native player controls without JD Learn load or stop buttons')
 expect('dQw4w9WgXcQ' not in html and 'youtube.com/iframe_api' not in html,'Classroom HTML contains no media reference or remote SDK')
 options=None
 for script in re.findall(r'<script[^>]*>(.*?)</script>',html,re.S):
  try:
   data=json.loads(script)
   if isinstance(data,dict) and 'com_jlms.video' in data:options=data['com_jlms.video'];break
  except json.JSONDecodeError:pass
 expect(options is not None,'Native Joomla script options contain safe player settings')
 expect(options['saveIntervalSeconds'] == 27,'PERF-05 configured native video save interval reaches the classroom')
 video_task_urls.update(options['urls'][operation] for operation in ('playback','save','renew','close'))
 fields={'enrollment_id':fixture['enrollment_id'],'lesson_id':fixture['lesson_id'],'consent':'1',options['token']:'1'}
 # The manual form must work from the actual classroom with native Joomla routing and CSRF.
 manual_path=direct.replace('&lesson_id='+str(fixture['lesson_id']), '&lesson_id='+str(fixture['manual_lesson_id']))
 manual_url,manual_html=request(student,manual_path)
 manual_page=Page(manual_html)
 manual_form=next((form for form in manual_page.forms if form['id']=='jlms-complete-form'),None)
 expect(manual_form is not None,'Explicitly manual video renders the native completion form')
 manual_fields=dict(manual_form['fields'])
 expect(manual_fields.get('task')=='lesson.complete'
        and manual_fields.get('jform[enrollment_id]')==str(fixture['enrollment_id'])
        and manual_fields.get('jform[lesson_id]')==str(fixture['manual_lesson_id'])
        and manual_fields.get(options['token'])=='1','Manual video form has the exact lesson, enrollment and token')
 manual_action=urljoin(urljoin(manual_url,manual_page.base or ''),manual_form['action'])
 request(student,manual_action,manual_fields|{'jform[lesson_id]':str(fixture['lesson_id'])},expected=403)
 # CORE-13 / SCR-06: use the same direct course menu and SEF classroom entry
 # as a student. Check the real form destination AND the post/redirect/get.
 config=root/'configuration.php'
 original=config.read_bytes()
 changed,count=re.subn(rb'public\s+\$sef\s*=\s*[^;]+;',b'public $sef = 1;',original)
 expect(count==1,'SEF test configuration is available')
 changed,rewrite_count=re.subn(rb'public\s+\$sef_rewrite\s*=\s*[^;]+;',b'public $sef_rewrite = 0;',changed)
 expect(rewrite_count==1,'SEF rewrite test configuration is available')
 config.write_bytes(changed)
 try:
  observer=ObserveRedirect()
  sef_student=client(observer)
  login(sef_student,'cilearner')
  enrollment_id=str(fixture['enrollment_id'])
  lesson_id=str(fixture['manual_lesson_id'])
  sef_path='/index.php/ci-video-course/classroom/'+enrollment_id+'?lesson_id='+lesson_id
  origin,html=request(sef_student,sef_path)
  sef_page=Page(html)
  form=next((x for x in sef_page.forms if x['id']=='jlms-complete-form'),None)
  expect(form is not None,'Manual video renders under the course SEF context')
  action=urljoin(urljoin(origin,sef_page.base or ''),form['action'])
  route=urlsplit(action)
  expect(route.path.endswith('/ci-video-course/classroom/'+enrollment_id)
         and parse_qs(route.query).get('lesson_id')==[lesson_id],
         'Manual video POST targets the exact SEF classroom, not the public course page')
  observer.hops.clear()
  final,rendered=request(sef_student,action,form['fields'])
  expect(len(observer.hops)==1 and observer.hops[0][:2]==('POST',303),
         'Manual confirmation replies to the POST with a single 303')
  expect(urlsplit(final).path==route.path and parse_qs(urlsplit(final).query).get('lesson_id')==[lesson_id]
         and 'id="jlms-video-region"' in rendered,
         'Manual confirmation lands on the same lesson in the same Joomla menu')
  expect('jlms-lesson-already-completed' in rendered and 'id="jlms-complete-form"' not in rendered,
         'Completed manual video shows the recorded status without a redundant action in SEF')
 finally:
  config.write_bytes(original)
 _,manual_review=request(student,manual_path)
 expect('id="jlms-video-region"' in manual_review and 'jlms-lesson-already-completed' in manual_review
        and 'id="jlms-complete-form"' not in manual_review,
        'Reopening the completed manual video in the original session preserves status without a second action')
 # CFG-03: shared public error contract, including correlation and redaction.
 error_requests=set()
 def video_error(body,code):
  response=json.loads(body)
  expect(response['success'] is False,'CFG-03 rejected video operation')
  data=response['data']
  expect(set(data)=={'code','request_id'} and data['code']==code,
         'CFG-03 exact public video error contract')
  expect(re.fullmatch(r'[0-9a-f]{16}',data['request_id']) is not None,
         'CFG-03 opaque correlation identifier')
  expect(data['request_id'] not in error_requests,'CFG-03 distinct request identifiers')
  error_requests.add(data['request_id'])
  expect('dQw4w9WgXcQ' not in body and 'Bearer ' not in body,
         'CFG-03 no media reference or provider credentials in errors')
 # HTTP-06: all JSON video tasks refuse GET before processing state/consent.
 for operation in ('playback','save','renew','close'):
  _,get_denied=request(student,options['urls'][operation],expected=405)
  video_error(get_denied,'COM_JLMS_METHOD_NOT_ALLOWED')
  denied_json=json.loads(get_denied)
  expect(denied_json['success'] is False and denied_json['data']['code']=='COM_JLMS_METHOD_NOT_ALLOWED',
         'HTTP-06 GET video '+operation+' returns safe Joomla JSON contract')
  expect('dQw4w9WgXcQ' not in get_denied and 'Bearer ' not in get_denied,'no media/provider secrets in rejected video response')
 # Unrecognised tasks never reach public controller methods.
 request(student,'/index.php?option=com_jlms&task=video.unknown',expected=404)
 # Same-session POST without a Joomla token is rejected for each mutating task.
 for operation in ('playback','save','renew','close'):
  _,csrf_denied=request(student,options['urls'][operation],{'enrollment_id':fixture['enrollment_id'],'lesson_id':fixture['lesson_id']},expected=403)
  video_error(csrf_denied,'JINVALID_TOKEN')
  expect(json.loads(csrf_denied)['success'] is False,'HTTP-06 CSRF failure is JSON for video '+operation)
 bad=dict(fields);bad.pop(options['token']);request(student,options['urls']['playback'],bad,expected=403)
 bad = dict(fields)
 bad['consent'] = '0'
 _, consent_denied = request(student, options['urls']['playback'], bad, expected=403)
 video_error(consent_denied,'COM_JLMS_VIDEO_CONSENT_REQUIRED')
 _,body=request(student,options['urls']['playback'],fields);grant=json.loads(body)['data']
 expect(grant['provider']=='youtube' and grant['options']['reference']=='dQw4w9WgXcQ','Authorised consent POST returns safe playback descriptor')
 expect(set(grant)=={'tracking','session_id','source_revision','next_sequence','resume_ms','lesson_completed','duration_ms','provider','options','expires_at'},'PVD-04 exact public playback envelope')
 other=client();login(other,'cilearnerother')
 request(other,options['urls']['playback'],fields,expected=403) # CSRF is bound to the authenticated session.
 save=fields|{'session_id':grant['session_id'],'source_revision':grant['source_revision'],'sequence':'1','duration_ms':'10000','events_json':'[]'}
 request(student,options['urls']['save'],save,expected=422)
 save['events_json']=json.dumps([{'id':1,'type':'ended','position_ms':10000,'client_ms':0,'rate_milli':1000,'playing':False}])
 _,body=request(student,options['urls']['save'],save);result=json.loads(body)['data']
 expect(result['covered_ms']==9000,'Ended alone adds no coverage to previous 90 percent')
 _,body=request(student,options['urls']['save'],save);expect(json.loads(body)['data']['replay'],'HTTP replay is idempotent')
 bad=save|{'source_revision':grant['source_revision']+1};request(student,options['urls']['save'],bad,expected=409)
 request(student,options['urls']['renew'],expected=405)
 request(student,options['urls']['renew'],save|{'consent':'0'},expected=403)
 request(student,options['urls']['renew'],save|{'consent':'1'},expected=409)
 bad=save|{'events_json':'x'*65537}
 _,oversized=request(student,options['urls']['save'],bad,expected=413)
 video_error(oversized,'COM_JLMS_VIDEO_EVENTS_INVALID')
 oversize_json=json.loads(oversized)
 expect(oversize_json['success'] is False and oversize_json['data']['code']=='COM_JLMS_VIDEO_EVENTS_INVALID',
        'HTTP-06 oversized video.save returns safe JSON without processing events')
 expect('dQw4w9WgXcQ' not in oversized and 'Bearer ' not in oversized,
        'HTTP-06 oversized video request does not disclose provider reference or credentials')
 _,body=request(student,options['urls']['close'],fields|{'session_id':grant['session_id']});expect(json.loads(body)['data']['closed'],'Explicit player close expires session')
 request(student,options['urls']['save'],save,expected=409)
 print(json.dumps({'video_http_checks':checks,'status':'passed','real_browser_sdk_playback':False}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-6000:],file=sys.stderr);raise
finally:
 server.terminate()
 try:server.wait(timeout=5)
 except subprocess.TimeoutExpired:server.kill();server.wait()
 log.close()
