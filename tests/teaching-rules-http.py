"""Versioned teaching rules through native forms and protected save commands."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlparse,parse_qs
from http.cookiejar import CookieJar
import hashlib
import json
import os
import re
import subprocess
import sys
import time
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable site required')
f=json.loads((root.parent/'teaching-rules-fixture.json').read_text());base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True);self.forms=[];self.current=None;self.base=None;self.select=None;self.textarea=None;self.links=[];self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='a' and a.get('href'):self.links.append(a['href'])
  if tag=='base':self.base=a.get('href')
  if tag=='form':self.current={'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a and 'disabled' not in a:
   if a.get('type') not in ['radio','checkbox'] or 'checked' in a:self.current['fields'][a['name']]=a.get('value','')
  if tag=='textarea':
   self.textarea=a.get('name') if self.current is not None and 'disabled' not in a else None
   if self.textarea:self.current['fields'][self.textarea]=''
  if tag=='select':self.select=a.get('name') if self.current is not None and 'disabled' not in a else None
  if tag=='option' and self.select and self.current is not None:
   if self.select not in self.current['fields'] or 'selected' in a:self.current['fields'][self.select]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
  if tag=='select':self.select=None
  if tag=='textarea':self.textarea=None
 def handle_data(self,data):
  if self.textarea and self.current is not None:self.current['fields'][self.textarea]+=data
client=build_opener(HTTPCookieProcessor(CookieJar()))
def request(path,fields=None,expected=200):
 try:
  with client.open(Request(urljoin(base,path),data=None if fields is None else urlencode(fields).encode()),timeout=25) as response:status=response.status;url=response.geturl();body=response.read().decode()
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read().decode()
 if status!=expected:raise RuntimeError(f'HTTP {status}, expected {expected}: '+re.sub('<[^>]+>',' ',body)[-3000:])
 return url,body
checks=0
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1
def action(html,name):return next(link for link in Page(html).links if parse_qs(urlparse(link).query).get('item_action')==[name])
def form(html,task):return next(x for x in Page(html).forms if x['fields'].get('task')==task)
log=open(root.parent/'teaching-rules-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
def state():return json.loads(subprocess.check_output(['php',str(Path(__file__).with_name('joomla-teaching-rules.php')),str(root),'state'],text=True))

try:
 for _ in range(40):
  try:url,html=request('/administrator/index.php');break
  except OSError:time.sleep(.2)
 page=Page(html);login=next(x for x in page.forms if 'username' in x['fields'] and 'passwd' in x['fields'])
 request(urljoin(urljoin(url,page.base or ''),login['action']),login['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 # CERT-03: exercise the native administrator download controller over HTTP.
 certificate_path = '/administrator/index.php?option=com_jlms&task=certificate.download&id=' + str(f['certificate_id'])
 def pdf_request(method='GET', headers=None, expected=200, target=certificate_path, opener=client):
  req = Request(urljoin(base, target), data=b'' if method == 'POST' else None, headers=headers or {}, method=method)
  try:
   with opener.open(req, timeout=25) as response:
    status, meta, body = response.status, response.headers, response.read()
  except HTTPError as error:
   status, meta, body = error.code, error.headers, error.read()
  response_text = body.decode(errors='replace')
  title = re.search(r'<title[^>]*>(.*?)</title>', response_text, re.I | re.S)
  alerts = re.findall(r'<(?:div|p)[^>]*class=[\"\'][^\"\']*alert[^\"\']*[\"\'][^>]*>(.*?)</(?:div|p)>', response_text, re.I | re.S)
  clean_title = re.sub(r'<[^>]+>', ' ', title.group(1)).strip() if title else ''
  alert_text = re.sub(r'<[^>]+>', ' ', alerts[0]).strip() if alerts else ''
  detail = 'title=' + clean_title + '; alerts=' + str(len(alerts)) + '; alert=' + alert_text[:300] + '; location=' + meta.get('Location', '')
  if status != expected:
   detail += '; body=' + re.sub(r'\\s+', ' ', re.sub(r'<[^>]+>', ' ', response_text)).strip()[-3000:]
  expect(status == expected, f'Certificate {method} expected {expected}, received {status}: {detail}')
  return meta, body
 meta, pdf = pdf_request()
 expect(pdf.startswith(b'%PDF-') and hashlib.sha256(pdf).hexdigest() == f['certificate_sha256'], 'GET serves the original PDF bytes')
 expect(meta.get_content_type() == 'application/pdf' and int(meta['Content-Length']) == len(pdf), 'GET has exact MIME and length')
 expect(meta['Content-Disposition'].startswith('attachment;') and '.pdf' in meta['Content-Disposition'], 'PDF has attachment filename')
 expect('no-store' in meta['Cache-Control'] and 'private' in meta['Cache-Control'], 'PDF cache is private and disabled')
 expect(meta['X-Content-Type-Options'] == 'nosniff' and 'noindex' in meta['X-Robots-Tag'], 'PDF disables sniffing and indexing')
 expect(meta['ETag'] == '"' + f['certificate_sha256'] + '"' and meta['Accept-Ranges'] == 'bytes', 'PDF exposes immutable checksum and byte ranges')
 head, empty = pdf_request('HEAD')
 expect(empty == b'' and head['ETag'] == meta['ETag'] and head['Content-Length'] == meta['Content-Length'], 'HEAD has matching metadata without bytes')
 partial, prefix = pdf_request(headers={'Range':'bytes=0-7'}, expected=206)
 expect(prefix == pdf[:8] and partial['Content-Range'] == f'bytes 0-7/{len(pdf)}', 'Range returns exact PDF prefix')
 _, suffix = pdf_request(headers={'Range':'bytes=-8'}, expected=206)
 expect(suffix == pdf[-8:], 'Suffix range returns exact PDF suffix')
 _, complete = pdf_request(headers={'Range':'bytes=0-7','If-Range':'"different"'})
 expect(complete == pdf, 'Stale If-Range returns complete PDF')
 for range_value in ('bytes=999999999-', 'bytes=8-2', 'bytes=0-1,4-5'):
  error_meta, error_body = pdf_request(headers={'Range':range_value}, expected=416)
  expect(not error_body.startswith(b'%PDF-') and error_meta.get_content_type() != 'application/pdf', 'Invalid range never exposes PDF bytes')
  expect(error_meta.get('Content-Range') == 'bytes */' + str(len(pdf)), 'Unsatisfied range reports the current representation length')
 for method, target, status in (
  ('POST', certificate_path, 405),
  ('GET', certificate_path + 'invalid', 400),
  ('GET', certificate_path.rsplit('=',1)[0] + '=2147483647', 404),
 ):
  error_meta, error_body = pdf_request(method, target=target, expected=status)
  expect(not error_body.startswith(b'%PDF-') and error_meta.get_content_type() != 'application/pdf', 'Error response does not deliver PDF')
  expect('no-store' in error_meta.get('Cache-Control', '') and 'private' in error_meta.get('Cache-Control', ''), 'Error response remains private and uncached')
  if status == 405:
   expect(error_meta.get('Allow') == 'GET, HEAD', 'Method error advertises the accepted download methods')
 # PERF-08: first authorised frontend download renders a pending PDF and releases the session.
 front=build_opener(HTTPCookieProcessor(CookieJar()))
 with front.open(urljoin(base,'/index.php?option=com_users&view=login'),timeout=20) as response:
  front_url=response.geturl()
  login_page=Page(response.read().decode())
 login_form=next(x for x in login_page.forms if 'username' in x['fields'] and 'password' in x['fields'])
 login_data=login_form['fields']|{'username':'cioperator','password':'Ci-only-Long-Password-2026'}
 with front.open(urljoin(urljoin(front_url,login_page.base or ''),login_form['action']),
                 data=urlencode(login_data).encode(),timeout=20) as response:
  response.read()
 pending_path='/index.php?option=com_jlms&task=certificate.download&enrollment_id='+str(f['pending_certificate_enrollment_id'])
 initial_headers, initial_pdf=pdf_request(target=pending_path,opener=front)
 replay_headers, replay_pdf=pdf_request(target=pending_path,opener=front)
 expect(initial_pdf.startswith(b'%PDF-') and initial_pdf==replay_pdf
  and initial_headers['ETag']==replay_headers['ETag'], 'PERF-08 pending PDF is rendered once and served on replay')
 # CERT-I: exercise the actual recovery diagnostics and historical job detail over HTTP.
 diagnostics = '/administrator/index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_integrity=1'
 _, diagnostic_html = request(diagnostics)
 expect('id="jlms-certificate-integrity"' in diagnostic_html, 'Certificate integrity section renders')
 recovery_panel = re.search(r'<details\b[^>]*id="jlms-certificate-bulk-recovery"[^>]*>', diagnostic_html)
 expect(recovery_panel is not None and not re.search(r'\bopen\b', recovery_panel.group(0)),
        'Bulk recovery section renders as a closed accordion by default')
 expect('COM_JLMS_CERT_INTEGRITY_TITLE' not in diagnostic_html, 'Integrity title is translated')
 expect('COM_JLMS_CERT_BULK_TITLE' not in diagnostic_html, 'Bulk recovery title is translated')
 job_links = [link for link in Page(diagnostic_html).links if 'cert_job_id' in parse_qs(urlparse(link).query)]
 expect(bool(job_links), 'Historical recovery jobs are linked')
 _, job_html = request(urljoin('/administrator/', job_links[0]))
 job_panel = re.search(r'<details\b[^>]*id="jlms-certificate-bulk-recovery"[^>]*>', job_html)
 expect(job_panel is not None and re.search(r'\bopen\b', job_panel.group(0)),
        'Historical recovery job detail renders with the accordion open')
 expect('COM_JLMS_CERT_BULK_STATUS_LINE' not in job_html, 'Recovery job detail status is translated')
 path='/administrator/index.php?option=com_jlms&view=curriculum&id='+str(f['course'])+'&version_id='+str(f['version'])+'&edit_rules=1'
 before=state();_,html=request(path);command=form(html,'curriculum.saveTeachingRules')
 expect('id="jlms-teaching-rules-form"' in html and command['fields']['jform[video_threshold]']=='50.25','Native form shows exact persisted threshold')
 expect(html.count('class="jlms-focused-editor"')==1 and 'id="jlms-module-form"' not in html and 'id="jlms-lesson-form"' not in html,'Rules use one focused editor')
 expect(state()==before,'Opening rules never changes the programme or learners')
 request('/administrator/index.php?option=com_jlms&task=curriculum.saveTeachingRules',expected=405)
 request('/administrator/index.php?option=com_jlms',{'task':'curriculum.saveTeachingRules'},expected=403)
 fields=command['fields']|{'jform[video_threshold]':'82.75'}
 request(command['action'],fields|{'jform[expected_version_revision]':'999999'});expect(state()==before,'Stale rules save is rejected')
 _,html=request(command['action'],fields|{'jform[video_threshold]':'101'})
 expect(state()==before and form(html,'curriculum.saveTeachingRules')['fields']['jform[video_threshold]']=='101','Invalid input remains recoverable without writes')
 _,html=request(command['action'],fields);after=state()
 expect(json.loads(after['version']['rules_json'])['video_threshold_basis_points']==8275,'POST saves exact threshold')
 expect(after['original']==before['original'] and after['learning']==before['learning'] and after['course']==before['course'],'Rule save preserves frozen source, learner history and course state')
 request(command['action'],fields);expect(state()==after,'Stale repeated save cannot mutate newer rules')
 _,html=request(path.replace('version_id='+str(f['version']),'version_id='+str(f['original'])))
 expect('id="jlms-teaching-rules-form"' not in html and '90%' in html,'Historical rules display read-only assigned threshold')
 request(command['action'],fields|{'jform[version_id]':str(f['original']),'jform[expected_version_revision]':before['original']['revision']});expect(state()==after,'Forged historical save is rejected')
 _,overview=request(path.replace('&edit_rules=1',''));transition=form(overview,'curriculum.transition')
 _,review=request(transition['action'],transition['fields'])
 expect('id="jlms-publication-threshold-change"' in review and '50.25%' in review and '82.75%' in review,'Publication review shows exact before/after threshold')
 expect(state()==after,'Review does not publish or change learning')
 # Native course task saves editorial input before opening the working rules editor.
 url,html=request('/administrator/index.php?option=com_jlms&task=course.edit&id='+str(f['course']))
 courseForm=next(x for x in Page(html).forms if 'jform[title]' in x['fields'])
 expect('task="course.programmeRules"' in html and 'jlms-course-programme' in html and 'jlms-course-teaching-rules' in html and 'jlms-course-access-publication' in html and html.index('id="jlms-course-programme"') < html.index('id="jlms-course-teaching-rules"') < html.index('id="jlms-course-access-publication"'),'Course editor places teaching rules in the programme context')
 url,html=request(urljoin(url,courseForm['action']),courseForm['fields']|{'task':'course.programmeRules','jform[title]':'Saved before rules editor'})
 expect('id="jlms-teaching-rules-form"' in html and 'Saved before rules editor' in html,'Native editorial save opens existing draft rules with saved context')
 expect(state()['learning']==before['learning'],'Save-and-open never migrates learning')
 subprocess.check_call(['php',str(Path(__file__).with_name('joomla-teaching-rules.php')),str(root),'checkpoint'])
 print(json.dumps({'teaching_rules_http_checks':checks,'status':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-8000:],file=sys.stderr);raise
finally:
 subprocess.check_call(['php',str(Path(__file__).with_name('joomla-teaching-rules.php')),str(root),
  'restore-storage-config'])
 server.terminate()
 server.wait(timeout=5)
 log.close()
