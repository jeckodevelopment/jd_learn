"""Native profile fields, teacher menu layouts and linked-account editing in a disposable site."""
from pathlib import Path
import runpy
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlparse,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable site required')
fixture=json.loads((root.parent/'editorial-fixture.json').read_text())
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True)
  self.forms=[]
  self.links=[]
  self.current=None
  self.textarea=None
  self.base=''
  self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='base':
   self.base=a.get('href','')
  if tag=='form':self.current={'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a and 'disabled' not in a:
   if a.get('type') not in ['checkbox','radio'] or 'checked' in a:self.current['fields'][a['name']]=a.get('value','')
  if tag=='textarea':
   self.textarea=a.get('name') if self.current is not None else None
   if self.textarea:self.current['fields'][self.textarea]=''
  if tag=='a' and a.get('href'):self.links.append(a['href'])
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
  if tag=='textarea':self.textarea=None
 def handle_data(self,data):
  if self.current is not None and self.textarea:self.current['fields'][self.textarea]+=data
base='http://127.0.0.1:8093'
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
client=build_opener(HTTPCookieProcessor(CookieJar()))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(path,fields=None,expected=200,http=None):
 try:
  with (http or client).open(urljoin(base,path),data=None if fields is None else urlencode(fields).encode(),timeout=20) as response:
   status=response.status;url=response.geturl();body=response.read().decode('utf-8')
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read().decode('utf-8')
 if status!=expected:raise RuntimeError(f'Unexpected HTTP {status}, expected {expected}: {body[-1500:]}')
 if status == 200 and '/administrator/' not in url:
  verify_rendered_dom(body)
 return url,body
checks=0
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1
try:
 for attempt in range(40):
  try:request('/index.php?option=com_jlms&view=courses');break
  except OSError:time.sleep(.2)
 path='/index.php?option=com_jlms&view=teacher&id='+str(fixture['teacher'])
 _,html=request(path)
 expect('id="jlms-teacher-profile"' in html and 'own@example.invalid' in html,'Public profile renders permitted native fields')
 expect('Editorially updated course' in html,'Teacher page lists its published courses')
 expect('jlms-course-card__title' in html and 'jlms-teacher-profile__portrait' in html,'Visual-07 shared card and local portrait')
 _,directory=request('/index.php?option=com_jlms&view=teachers')
 expect('jlms-teacher-card' in directory and 'jlms-teachers-search' in directory,'Visual-07 directory search and cards')
 _,no_match=request(path+'&layout=courses&filter[search]=no-such-teacher-course-visual07')
 expect('id="jlms-teacher-courses-empty"' in no_match and 'Editorially updated course' not in no_match,'Visual-07 search retains teacher scope')
 _,courses=request(path+'&layout=courses')
 expect('id="jlms-teacher-presentation"' not in courses and 'Editorially updated course' in courses,'Courses-by-teacher menu layout renders the filtered list')
 request('/index.php?option=com_jlms&view=teacheredit&id='+str(fixture['teacher']),expected=403)
 request('/index.php?option=com_jlms&view=teacher&id=2147483647',expected=404)
 url,html=request('/index.php?option=com_users&view=login')
 form=next(f for f in Page(html).forms if 'username' in f['fields'])
 fields=dict(form['fields']);fields.update(username='cieditor',password='Ci-only-Editor-Password-2026')
 request(urljoin(url,form['action']),fields)
 _,html=request(path)
 link=next(x for x in Page(html).links if parse_qs(urlparse(x).query).get('task')==['teacher.edit'])
 # A Manager-equivalent without global teacher management only sees the authorized directory rows and author filter.
 def admin_login(username,password):
  http=build_opener(HTTPCookieProcessor(CookieJar()))
  u,body=request('/administrator/index.php',http=http)
  page=Page(body)
  login=next(f for f in page.forms if 'username' in f['fields'] and 'passwd' in f['fields'])
  request(urljoin(urljoin(u,page.base),login['action']),login['fields']|{'username':username,'passwd':password},http=http)
  return http
 limited=admin_login('cieditor','Ci-only-Editor-Password-2026')
 directory_path='/administrator/index.php?option=com_jlms&view=teachers'
 _,limited_list=request(directory_path,http=limited)
 select=re.search(r'<select\b[^>]*name="filter\[created_by\]"[^>]*>(.*?)</select>',limited_list,re.S)
 expect(select is not None and f'value="{fixture["teacher_author"]}"' in select.group(1),
  'Restricted teacher directory renders the author selector for a linked profile')
 target=f'data-teacher-id="{fixture["teacher"]}"'
 _,filtered=request(directory_path+f'&filter[created_by]={fixture["teacher_author"]}',http=limited)
 expect(target in filtered and 'Updated public teacher' not in filtered, 'Restricted directory author filter preserves available profile scope')
 admin=admin_login('cioperator','Ci-only-Long-Password-2026')
 admin_url,admin_body=request('/administrator/index.php?option=com_jlms&task=teacher.edit&id='+str(fixture['teacher']),http=admin)
 admin_page=Page(admin_body)
 admin_form=next(f for f in admin_page.forms if 'jform[title]' in f['fields'])
 for url_locked in (link,path.replace('view=teacher','view=teacheredit')):
  _,locked=request(url_locked)
  expect('id="jlms-teacher-profile"' in locked and 'jlms-teacher-profile-form' not in locked
   and 'This profile cannot be opened for editing.' in locked and 'own@example.invalid' in locked,
   'Another editor checkout returns to the unchanged public profile without a save form')
 request(urljoin(urljoin(admin_url,admin_page.base),admin_form['action']),
  admin_form['fields']|{'task':'teacher.cancel'},http=admin)
 url,html=request(link)
 form=next(f for f in Page(html).forms if 'jform[bio]' in f['fields'])
 expect('jform[catid]' not in form['fields'] and 'jform[user_id]' not in form['fields'],'Own profile editor hides category and protected account binding')
 expect('jlms-teacher-edit__preview' in html and 'value="teacher.cancel"' in html,'Visual-07 preview and native cancel')

 expect(all(label in html for label in ('Teacher photo', 'Alternative text', 'Decorative image', 'Full public address')),
  'Own-profile form translates image and website fields in English')
 fields=dict(form['fields']);fields.update({'task':'teacher.save','jform[bio]':'Pending profile correction','jform[website]':'javascript:alert(1)'})
 url,html=request(urljoin(url,form['action']),fields)
 form=next(f for f in Page(html).forms if 'jform[bio]' in f['fields'])
 expect(form['fields']['jform[bio]']=='Pending profile correction','Rejected profile changes preserve the input for correction')
 website='ftp://example.invalid/profilo'
 url,html=request(urljoin(url,form['action']),form['fields']|{'task':'teacher.save','jform[website]':website})
 form=next(f for f in Page(html).forms if 'jform[bio]' in f['fields'])
 expect('Website: enter a valid HTTP or HTTPS address, or leave this field empty.' in html
  and form['fields']['jform[website]']==website
  and form['fields']['jform[bio]']=='Pending profile correction',
  'Unsupported scheme identifies the Website field and preserves both edits')
 fields=dict(form['fields'])
 fields.update({
  'task':'teacher.save',
  'jform[website]':'',
  'jform[bio]':'Profile <em>edited</em> from the public page\nSecond biography line.',
  'jform[com_fields][teaching-contact]':'frontend@example.invalid',
 })
 _,html=request(urljoin(url,form['action']),fields)
 expect('Profile edited from the public page' in html and 'frontend@example.invalid' in html,'Linked teacher saves their profile and native field from the frontend: '+re.sub(r'\s+',' ',re.sub(r'<[^>]*>',' ',html))[:10000])
 expect('Teacher profile saved.' in html and 'Course saved.' not in html, 'Save confirms teacher profile, not course')
 expect('<em>edited</em>' not in html and 'Second biography line.' in html, 'Biography is rendered as plain text with lines')
 _,html=request(link)
 saved=next(f for f in Page(html).forms if 'jform[bio]' in f['fields'])
 expect(saved['fields']['jform[bio]'].strip()=='Profile edited from the public page\nSecond biography line.',
  'Reopened teacher editor retains newline but not the original markup')
 stale_bio='Unsaved text from the second teacher profile tab.'
 stale_fields=fields|{'jform[bio]':stale_bio}
 _,stale_html=request(urljoin(url,form['action']),stale_fields)
 stale_form=next(f for f in Page(stale_html).forms if 'jform[bio]' in f['fields'])
 expect('Your changes were not saved because this teacher profile was updated elsewhere.' in stale_html
  and 'The course was changed elsewhere.' not in stale_html, 'Stale teacher edit explains the profile conflict')
 expect(stale_form['fields']['jform[bio]']==stale_bio, 'Stale teacher form retains the second tab biography')
 _,public_html=request(path)
 expect('Profile edited from the public page' in public_html and stale_bio not in public_html,
  'The first accepted biography remains published after the conflicting save')
 print(json.dumps({'editorial_http_checks':checks,'status':'passed'}))
finally:server.terminate();server.wait(timeout=5)
