"""Real uploads, immutable attachments, native login, protected ranges and scanner failure policy."""
from pathlib import Path
import runpy
from html.parser import HTMLParser
from html import unescape
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlparse,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re,uuid,hashlib
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
fixture=json.loads((root.parent/'materials-fixture.json').read_text());base='http://127.0.0.1:8093'
script=Path(__file__).with_name('materials-fixture.php')
def command(mode,*args):
 r=subprocess.run(['php',str(script),str(root),mode,*map(str,args)],capture_output=True,text=True)
 if r.returncode:
  raise RuntimeError('Fixture command '+mode+' failed: '+(r.stderr[-2000:]+' '+r.stdout[-2000:]))
 return r.stdout.strip()
def configure(**changes):command('configure',json.dumps(changes))
def files():return json.loads(command('inspect'))['files']
class Page(HTMLParser):
 def __init__(self,html):
  self.links = []
  super().__init__(convert_charrefs=True);self.forms=[];self.current=None;self.base=None;self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='base':self.base=a.get('href')
  if tag == 'a' and 'href' in a:
   self.links.append(a['href'])
  if tag=='form':self.current={'id':a.get('id',''),'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a:self.current['fields'][a['name']]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
checks=0
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
verify_rendered_dom = runpy.run_path(str(Path(__file__).resolve().parent / 'frontend-dom-runtime.py'))['verify_rendered']
def request(http,path,fields=None,expected=200,headers=None,method=None,data=None):
 if fields is not None:data=urlencode(fields).encode()
 req=Request(urljoin(base,path),data=data,headers=headers or {},method=method)
 try:
  with http.open(req,timeout=25) as r:status=r.status;url=r.geturl();body=r.read();result_headers=r.headers
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read();result_headers=error.headers
 if status!=expected:raise RuntimeError('HTTP '+str(status)+' expected '+str(expected)+' for '+path+'; '+re.sub(r'<[^>]+>',' ',body.decode('utf-8',errors='replace'))[-2000:])
 if status == 200 and '/administrator/' not in url and 'text/html' in result_headers.get('Content-Type', ''):
  verify_rendered_dom(body.decode('utf-8', errors='replace'))
 return url,body,result_headers
private=root.parent/'private-materials';private.mkdir(mode=0o700,exist_ok=True)
configure(material_storage_root=str(private),material_php_delivery=1,material_scan_required=0,material_max_mib=20,material_orphan_retention_hours=48)
log=open(root.parent/'materials-http.log','w+')
server=subprocess.Popen(['php','-d','upload_max_filesize=2M','-d','post_max_size=3M',
 '-d','display_errors=0','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
scanner=None
admin=client();student=client();guest=client()
def admin_page(course=None,version=None,replace=0,scope=0):
 course=fixture['course_id'] if course is None else course;version=fixture['version_id'] if version is None else version
 return request(admin,'/administrator/index.php?option=com_jlms&view=materials&id='+str(course)+'&version_id='+str(version)+'&replace_id='+str(replace)+'&material_scope='+str(scope))
def upload(name,content,title='Materiale',lesson=0,replace=0,expected=200,course=None,version=None,invalid_token=False,publish_up='',publish_down='',preview=0):
 url,body,_=admin_page(course,version,replace);html=body.decode();page=Page(html);form=next(f for f in page.forms if f['id']=='jlms-material-upload')
 expect('jform[publish_up]' in html and 'jform[publish_down]' in html and 'datetime-local' in html,'Material form exposes both course-time-zone availability fields')
 fields=dict(form['fields']);fields.update({'jform[title]':title,'jform[description]':'Extra facoltativo','jform[lesson_id]':str(lesson),'jform[replace_id]':str(replace),'jform[publish_up]':publish_up,'jform[publish_down]':publish_down,'jform[preview]':str(preview)})
 if invalid_token:
  fields={k:v for k,v in fields.items() if not re.fullmatch('[a-f0-9]{32}',k)}
 boundary='JDMaterial'+uuid.uuid4().hex;parts=[]
 for key,value in fields.items():parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="'+key+'"\r\n\r\n'+str(value)+'\r\n').encode())
 parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="jform[upload]"; filename="'+name+'"\r\nContent-Type: application/octet-stream\r\n\r\n').encode()+content+b'\r\n')
 parts.append(('--'+boundary+'--\r\n').encode())
 return request(admin,urljoin(url,form['action']),data=b''.join(parts),headers={'Content-Type':'multipart/form-data; boundary='+boundary},expected=expected)
def act_material(task,attachment):
 url,body,_=admin_page();forms=Page(body.decode()).forms
 form=next(f for f in forms if f['fields'].get('task')=='material.'+task and f['fields'].get('jform[id]')==str(attachment))
 return request(admin,urljoin(url,form['action']),fields=form['fields'])
def edit_material(attachment,changes,expected=200):
 url,body,_=admin_page()
 form=next(f for f in Page(body.decode()).forms if f['fields'].get('task')=='material.save'
           and f['fields'].get('jform[id]')==str(attachment))
 fields=dict(form['fields'])
 fields.update({'jform[title]':'Course handout','jform[description]':'Edited metadata',
                'jform[state]':'1','jform[ordering]':'0','jform[preview]':'0',
                'jform[publish_up]':'','jform[publish_down]':''})
 fields.update(changes)
 return request(admin,urljoin(url,form['action']),fields=fields,expected=expected)
def publish(expected=200):
 u,b,_=request(admin,'/administrator/index.php?option=com_jlms&view=curriculum&id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id']))
 h=b.decode();form=next(f for f in Page(h).forms if f['id']=='jlms-publication-form');fields=dict(form['fields'])
 transition_options=re.findall(r'<option value="([1-9][0-9]*)">([^<]+)</option>',h[h.index('id="jlms-transition"'):])
 publish_labels={'publish','approve and publish'}
 publish_options=[value for value,label in transition_options if unescape(label).strip().casefold() in publish_labels]
 expect(bool(publish_options),'Materials fixture exposes an explicit publication transition')
 fields['jform[transition_id]']=publish_options[0]
 return request(admin,urljoin(u,form['action']),fields=fields,expected=expected)
try:
 for _ in range(40):
  try:url,body,_=request(admin,'/administrator/index.php');break
  except OSError:
   if server.poll() is not None:raise RuntimeError('Server exited')
   time.sleep(.2)
 page=Page(body.decode());form=next(f for f in page.forms if 'username' in f['fields'] and 'passwd' in f['fields']);fields=dict(form['fields']);fields.update(username='cioperator',passwd='Ci-only-Long-Password-2026')
 request(admin,urljoin(urljoin(url,page.base or ''),form['action']),fields=fields)
 # The browser picker and the existing server policy must agree on audio types.
 _,materials_html,_=admin_page()
 class MaterialPicker(HTMLParser):
  accept = None
  def handle_starttag(self,tag,attrs):
   a=dict(attrs)
   if tag=='input' and a.get('name')=='jform[upload]' and a.get('type')=='file':
    self.accept=a.get('accept','')
 picker=MaterialPicker()
 picker.feed(materials_html.decode())
 expect(picker.accept is not None and {'.mp3','.ogg'} <= set(picker.accept.split(',')),
        'Native Extra materials file selector offers both permitted audio extensions')
 # LES-03: the Joomla-managed private folder is inside the document root,
 # but its immutable .php blob must not be disclosed over direct HTTP.
 configure(material_storage_root='')
 upload('managed-probe.txt',b'MANAGED_HTTP_PRIVATE_PROBE_2026\n','Managed private HTTP probe')
 managed_file=next(row for row in files() if row['title']=='Managed private HTTP probe')
 managed_path=root/'media'/'com_jlms'/'private'/managed_file['storage_key']
 expect(managed_path.is_file() and managed_path.suffix=='.php',
        'Managed storage uses guarded PHP file under the managed directory')
 stored=managed_path.read_bytes()
 expect(b'MANAGED_HTTP_PRIVATE_PROBE_2026' not in stored and stored.startswith(b'<?php http_response_code(404);'),
        'Managed private file is encrypted and begins with a direct-request guard')
 _,response,headers=request(guest,'/media/com_jlms/private/'+managed_file['storage_key'],expected=404)
 expect(b'MANAGED_HTTP_PRIVATE_PROBE_2026' not in response and
        b'<?php http_response_code' not in response and
        not response.startswith(stored[:32]),
        'Unauthenticated direct HTTP request cannot reveal the guarded blob')
 # LES-03: no alternate anonymous HEAD/Range probe can disclose ciphertext
 # or obtain metadata from the managed private PHP wrapper.
 for method,headers in [('HEAD',{}),('GET',{'Range':'bytes=0-15'})]:
  _,denied,denied_headers=request(guest,'/media/com_jlms/private/'+managed_file['storage_key'],expected=404,method=method,headers=headers)
  expect(denied==b'' if method=='HEAD' else b'MANAGED_HTTP_PRIVATE_PROBE_2026' not in denied and stored[:32] not in denied,
         'Managed private blob stays inaccessible to anonymous '+method+' requests')
  expect(denied_headers.get('Content-Range') is None,
         'Managed private blob never exposes a byte-range response')
 managed_download='/administrator/index.php?option=com_jlms&task=material.download&format=raw&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&id='+str(managed_file['id'])
 _,managed_body,_=request(admin,managed_download)
 expect(managed_body==b'MANAGED_HTTP_PRIVATE_PROBE_2026\n','Managed material is decrypted only on authorized delivery')
 # #1832: the ordinary back-office list must honor the same delivery setting as the download.
 _,enabled_editor,_=admin_page()
 expect(any('task=material.download' in link for link in Page(enabled_editor.decode()).links),
        'A ready attachment has a download link when PHP delivery is enabled')
 configure(material_php_delivery=0)
 try:
  _,php_disabled_editor,_=admin_page()
  disabled_edit_page=Page(php_disabled_editor.decode())
  expect(b'id="jlms-material-delivery-disabled"' in php_disabled_editor
         and b'Downloads are unavailable here and in public previews' in php_disabled_editor
         and b'Managed private HTTP probe' in php_disabled_editor
         and not any('task=material.download' in link for link in disabled_edit_page.links),
         'Disabled PHP delivery explains the omission without hiding the file metadata')
  expect(any('replace_id='+str(managed_file['id']) in link for link in disabled_edit_page.links)
         and any(form['id']=='jlms-material-upload' for form in disabled_edit_page.forms)
         and {'material.save','material.delete'} <= {
             form['fields'].get('task') for form in disabled_edit_page.forms
             if form['fields'].get('jform[id]')==str(managed_file['id'])},
         'Disabling PHP delivery leaves upload, replace, metadata editing and unlinking available in a draft')
 finally:
  configure(material_php_delivery=1)
 _,re_enabled_editor,_=admin_page()
 expect(any('task=material.download' in link for link in Page(re_enabled_editor.decode()).links)
        and b'id="jlms-material-delivery-disabled"' not in re_enabled_editor,
        'Re-enabling PHP delivery restores the ready attachment link')
 # SECDEV-06: one changed byte must fail authenticated decryption, never release plaintext.
 try:
  managed_path.write_bytes(stored[:-1]+bytes([stored[-1]^1]))
  _,tampered,_=request(admin,managed_download,expected=503)
  expect(b'MANAGED_HTTP_PRIVATE_PROBE_2026' not in tampered,'Tampered managed ciphertext is never delivered')
 finally:
  managed_path.write_bytes(stored)
 configure(material_storage_root=str(private))
 request(admin,managed_download,expected=503)
 configure(material_storage_root='')
 _,restored_managed,_=request(admin,managed_download)
 expect(restored_managed==managed_body,'Restoring the original storage mode recovers the immutable material')
 expect(command('storage-mode')=='storage mode passed','Mismatched storage modes cannot acknowledge deletion')
 act_material('delete',managed_file['id'])
 configure(material_storage_root=str(private))
 # No public fallback and no uploads with executable disguises.
 upload('notes.txt',b'CSRF must fail\n',expected=403,invalid_token=True)
 before_mismatch=files()
 for filename, payload in [('evil.php.pdf',b'%PDF-1.4\n%%EOF\n'),('fake.pdf',b'not a PDF document')]:
  _,rejected,_=upload(filename,payload,'Retained upload title')
  expect(b'jlms-material-upload' in rejected and b'Retained upload title' in rejected
         and b'Extra facoltativo' in rejected and files()==before_mismatch,
         'Rejected upload keeps the editor and metadata without creating a material')
 configure(material_storage_root=str(root/'images'))
 upload('notes.txt',b'Course notes\n',expected=503)
 configure(material_storage_root=str(private),material_max_mib=1)
 for scope in (0,fixture['lesson_id']):
  before_files=files()
  before_blobs=set(private.iterdir())
  size_url,size_page,_=upload('too-large.txt',b'x'*1048576+b'\n','Oversized handout',lesson=scope,
                              publish_up='2099-01-01T00:00:00')
  recovered_size=next(f for f in Page(size_page.decode()).forms if f['id']=='jlms-material-upload')
  expect(parse_qs(urlparse(size_url).query).get('view')==['materials']
         and recovered_size['fields'].get('jform[title]')=='Oversized handout'
         and recovered_size['fields'].get('jform[publish_up]')=='2099-01-01T00:00:00'
         and b'Extra facoltativo' in size_page and b'exceeds the effective upload limit' in size_page
         and b'Choose the file again' in size_page,
         'Component-size rejection returns to the editor with metadata and reselect guidance')
  _,reset_size,_=admin_page()
  expect(b'value="Oversized handout"' not in reset_size,'Component-size draft input is consumed on first render')
  expect(files()==before_files and set(private.iterdir())==before_blobs,
         'Oversized upload changes neither attachments nor private storage')
  upload('boundary.txt',b'x'*1048575+b'\n','Boundary size',lesson=scope)
  boundary_file=next(row for row in files() if row['title']=='Boundary size')
  expect((private/boundary_file['storage_key']).stat().st_size==1048576,'Exact configured limit is accepted in each scope')
  act_material('delete',boundary_file['id'])
 configure(material_max_mib=20)
 for scope in (0,fixture['lesson_id']):
  before_files=files()
  before_blobs=set(private.iterdir())
  # PHP file-size and entire multipart body limits are independent.
  for length in (2097153,3145729):
   upload('php-too-large.txt',b'x'*(length-1)+b'\n',lesson=scope,expected=413)
   expect(files()==before_files and set(private.iterdir())==before_blobs,
          'PHP upload/post limit rejection has no attachment or blob side effects')
  upload('php-boundary.txt',b'x'*2097151+b'\n','PHP boundary',lesson=scope)
  boundary_file=next(row for row in files() if row['title']=='PHP boundary')
  expect((private/boundary_file['storage_key']).stat().st_size==2097152,'PHP upload limit accepted exactly')
  # MAT-05: transfer a file spanning multiple sender chunks, including a cross-chunk range.
  boundary_url=('/administrator/index.php?option=com_jlms&task=material.download&format=raw'
                +'&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])
                +'&id='+str(boundary_file['id']))
  _,whole,delivery_headers=request(admin,boundary_url)
  expect(whole==b'x'*2097151+b'\n' and delivery_headers.get('Content-Length')=='2097152',
         'Multi-chunk protected delivery returns the complete original bytes')
  expect(delivery_headers.get('X-Content-Type-Options')=='nosniff'
         and 'no-store' in delivery_headers.get('Cache-Control',''),
         'Multi-chunk delivery preserves private response headers')
  _,span,range_headers=request(admin,boundary_url,headers={'Range':'bytes=65534-131073'},expected=206)
  expect(span==whole[65534:131074] and range_headers.get('Content-Range')=='bytes 65534-131073/2097152',
         'Range crossing chunk boundaries returns exactly the requested bytes')
  etag=delivery_headers.get('ETag')
  expect(bool(etag),'Protected transfer includes a stable entity tag')
  _,tail,_=request(admin,boundary_url,headers={'Range':'bytes=-2','If-Range':etag},expected=206)
  expect(tail==whole[-2:],'Current If-Range permits an exact partial transfer')
  _,fallback,_=request(admin,boundary_url,headers={'Range':'bytes=-2','If-Range':'"stale"'})
  expect(fallback==whole,'Stale If-Range returns the full authorized representation')
  _,head,head_headers=request(admin,boundary_url,method='HEAD',headers={'Range':'bytes=0-1'})
  expect(head==b'' and head_headers.get('Content-Length')=='2097152',
         'HEAD ignores Range and returns full length without content')
  act_material('delete',boundary_file['id'])
 _,empty_scope,_=admin_page()
 expect(b'0 materials in this scope' in empty_scope,'Empty material scope uses the plural')
 upload('notes.txt',b'OLD_PRIVATE_NOTES\n','Course handout')
 _,single_scope,_=admin_page()
 expect(b'1 material in this scope' in single_scope,'Single material scope uses the native singular')
 first=files()[0];old_key=first['storage_key'];old_hash=first['sha256']
 # MAT-08: edit real metadata, ordering and publication state without touching the blob.
 edit_material(first['id'],{'jform[state]':'0','jform[ordering]':'17',
                            'jform[publish_up]':'2099-01-01T10:00:00',
                            'jform[publish_down]':'2099-01-02T10:00:00'})
 edited=files()[0]
 expect(int(edited['state'])==0 and int(edited['ordering'])==17
        and edited['description']=='Edited metadata' and edited['asset_id']==first['asset_id']
        and int(edited['revision'])==int(first['revision'])+1 and edited['publish_up'] is not None
        and edited['publish_down'] is not None,'MAT-08: native editor persists metadata and state without replacing asset')
 stale_url,stale_page,_=admin_page(scope=-1)
 stale_form=next(form for form in Page(stale_page.decode()).forms
                 if form['fields'].get('task')=='material.save'
                 and form['fields'].get('jform[id]')==str(first['id']))
 edit_material(first['id'],{'jform[description]':'Second tab current description'})
 before_stale_save=files()
 recovered_url,recovered,_=request(admin,urljoin(stale_url,stale_form['action']),fields=stale_form['fields']|{
  'jform[title]':'Course handout','jform[description]':'First tab unsaved description'})
 expect(b'jlms-material-save-recovery' in recovered and b'First tab unsaved description' in recovered
        and b'Second tab current description' in recovered and files()==before_stale_save,
        'Stale save shows both descriptions without mutating the material or refreshing the stale submission')
 expect(parse_qs(urlparse(recovered_url).query).get('material_scope')==['-1'],
        'Ordinary stale save keeps the Course materials filter in its recovery URL')
 _,reopened,_=admin_page(scope=-1)
 expect(b'First tab unsaved description' not in reopened,'Rejected text is only shown on its one-use recovery page')
 edit_material(first['id'],{})
 cleared=files()[0]
 expect(cleared['publish_up'] is None and cleared['publish_down'] is None
        and int(cleared['state'])==1 and int(cleared['ordering'])==0,
        'MAT-08: clearing both availability dates persists SQL NULL')
 edit_material(first['id'],{'jform[publish_up]':'2099-01-01T10:00:00',
                            'jform[publish_down]':'2099-01-02T10:00:00'})
 upload('notes-v2.txt',b'NEW_PRIVATE_NOTES\n','Course handout',replace=first['id'])
 expect(files()[0]['publish_up'] is None and files()[0]['publish_down'] is None,
        'MAT-08: replacing the file can clear the previous availability window')
 first=files()[0]
 expect(first['storage_key']!=old_key and (private/old_key).exists() and hashlib.sha256((private/old_key).read_bytes()).hexdigest()==old_hash,'Replacement preserves immutable old blob')
 upload('lesson.txt',b'LESSON_PRIVATE_NOTES\n','Lesson handout',lesson=fixture['lesson_id'])
 before_lesson_preview=files()
 _,lesson_rejected,_=upload('lesson-preview.txt',b'LESSON_PREVIEW_MUST_STAY_PRIVATE\n',
  'Keep the material title for the author',lesson=fixture['lesson_id'],preview=1)
 expect(b'jlms-material-upload' in lesson_rejected and b'Keep the material title for the author' in lesson_rejected
        and b'Select a public text or document lesson' in lesson_rejected
        and b'Choose the file again' in lesson_rejected and files()==before_lesson_preview,
        'An ineligible preview keeps the author in the upload form without creating a public material')
 lesson_file=next(row for row in files() if row['title']=='Lesson handout')
 reuse_url,reuse_page,_=admin_page();reuse_form=next(f for f in Page(reuse_page.decode()).forms if f['fields'].get('task')=='material.reuse' and f['fields'].get('jform[id]')==str(lesson_file['id']))
 reuse_fields=dict(reuse_form['fields']);reuse_fields['jform[target_lesson_id]']='0'
 request(admin,urljoin(reuse_url,reuse_form['action']),fields=reuse_fields)
 reused=next(row for row in files() if row['id']!=lesson_file['id'] and row['title']=='Lesson handout')
 expect(reused['lesson_id'] is None and reused['asset_id']==lesson_file['asset_id'],'Reuse links the same private immutable asset into course scope')
 reuse_url,reuse_page,_=admin_page();reuse_form=next(f for f in Page(reuse_page.decode()).forms if f['fields'].get('task')=='material.reuse' and f['fields'].get('jform[id]')==str(lesson_file['id']))
 reuse_fields=dict(reuse_form['fields']);reuse_fields['jform[target_lesson_id]']='0'
 before_duplicate=files()
 returned_url,rejected,_=request(admin,urljoin(reuse_url,reuse_form['action']),fields=reuse_fields)
 expect(('jlms-admin-material-'+str(lesson_file['id'])).encode() in rejected
        and 'view=materials' in returned_url and b'already linked' in rejected and files()==before_duplicate,
        'Duplicate reuse keeps the context and leaves the material list unchanged')
 objects=[b'<</Type/Catalog/Pages 2 0 R>>',b'<</Type/Pages/Kids[3 0 R]/Count 1>>',b'<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 200]/Contents 4 0 R>>',b'<</Length 0>>stream\n\nendstream']
 pdf=b'%PDF-1.4\n';offsets=[0]
 for i,obj in enumerate(objects,1):offsets.append(len(pdf));pdf+=str(i).encode()+b' 0 obj\n'+obj+b'\nendobj\n'
 xref=len(pdf);pdf+=b'xref\n0 5\n0000000000 65535 f \n'+b''.join(('%010d 00000 n \n'%o).encode() for o in offsets[1:])+b'trailer<</Size 5/Root 1 0 R>>\nstartxref\n'+str(xref).encode()+b'\n%%EOF\n'
 upload('guida-à.pdf',pdf,'PDF handout',lesson=fixture['lesson_id'])
 upload('foreign.txt',b'FOREIGN_PRIVATE_NOTES\n','Foreign handout',course=fixture['foreign_course_id'],version=fixture['foreign_version_id'])
 expect(len(files())==4,'Course and lesson attachment scopes and explicit reuse persisted')
 _,all_scope,_=admin_page(); all_html=all_scope.decode()
 expect('id="jlms-material-scope-filter"' in all_html and 'value="0" selected' in all_html,'Material administration exposes a scope filter with all scopes selected by default')
 _,course_scope,_=admin_page(scope=-1); course_html=course_scope.decode()
 expect('id="jlms-material-scope-filter"' in course_html and 'value="-1" selected' in course_html and 'data-attachment-id="'+str(lesson_file['id'])+'"' not in course_html,'Course scope filter excludes lesson-only attachments')
 _,lesson_scope,_=admin_page(scope=fixture['lesson_id']); lesson_html=lesson_scope.decode()
 expect('2 materials in this scope' in lesson_html,'Two results in the lesson scope use the native plural')
 expect('value="'+str(fixture['lesson_id'])+'" selected' in lesson_html and 'data-attachment-id="'+str(lesson_file['id'])+'"' in lesson_html and 'data-attachment-id="'+str(reused['id'])+'"' not in lesson_html,'Lesson scope filter shows only attachments linked to that lesson')
 expect(command('denied')=='material ACL passed','Material authoring requires its specific permission')
 expect(json.loads(first['scan_json'])['result']=='not_configured','Absent scanner is explicit, never reported clean')
 # Mandatory scanner unavailable: quarantine, admin download blocked and publication refused.
 configure(material_scan_required=1,material_clamd_socket=str(root.parent/'missing-clamd.sock'))
 _,scan_required_page,_=admin_page()
 prior_row=scan_required_page.decode().split('id="jlms-admin-material-'+str(first['id'])+'"',1)[1].split('</section>',1)[0]
 expect('Required scan missing' in prior_row and 'task=material.download' not in prior_row,
        'A stored-ready asset without a clean scan offers no download when scanning becomes mandatory')
 expect(next(row for row in files() if row['id']==first['id'])['status']=='ready','Changing the required scan policy does not mutate the stored asset status')
 upload('pending.txt',b'PENDING_PRIVATE_NOTES\n','Pending handout')
 pending=files()[-1];expect(pending['status']=='quarantine','Mandatory unavailable scanner keeps quarantine')
 raw='/administrator/index.php?option=com_jlms&task=material.download&format=raw&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&id='+str(pending['id'])
 request(admin,raw,expected=404)
 _,failed,_=publish();expect('jlms-material-upload' not in failed.decode() and 'material' in failed.decode().lower(),'Publication validation returns curriculum response')
 # The curriculum controller uses an error message + redirect, so check the draft upload form remains available.
 _,draft,_=admin_page();expect('id="jlms-material-upload"' in draft.decode(),'Quarantined files prevent version publication')
 real_socket=os.environ.get('JLMS_REAL_CLAMD_SOCKET')
 scanner=None
 if real_socket:
  socket=real_socket
  if not Path(socket).is_socket():raise RuntimeError('Real ClamAV socket unavailable')
 else:
  socket=str(root.parent/'clamd.sock')
  scanner=subprocess.Popen([sys.executable,str(Path(__file__).with_name('clamd-fixture.py')),socket],stdout=subprocess.PIPE,text=True)
  if scanner.stdout.readline().strip()!='ready':raise RuntimeError('Scanner protocol fixture failed')
 configure(material_clamd_socket=socket)
 for row in files():act_material('scan',row['id'])
 expect(all(row['status']=='ready' for row in files()),'Clean scanner result promotes assets')
 expect(all(json.loads(row['scan_json']).get('engine')=='clamd' and json.loads(row['scan_json']).get('result')=='clean' for row in files()),'Clean files report real scanner result')
 if real_socket:
  eicar=b'X5O!P%@AP[4\\PZX54(P^)7CC)7}$EICAR-STANDARD-ANTIVIRUS-TEST-FILE!$H+H*'
  upload('eicar.txt',eicar,'Blocked handout')
  infected=files()[-1]
  expect(infected['status']=='rejected' and json.loads(infected['scan_json']).get('result')=='infected','Real ClamAV EICAR signature blocks asset')
 else:
  upload('infected.txt',b'FIXTURE_INFECTED\\n','Blocked handout')
  infected=files()[-1];expect(infected['status']=='rejected','Positive scanner fixture blocks asset')
 act_material('delete',infected['id'])
 before_invalid=set(private.iterdir());before_invalid_links=len(files())
 failed_url,failed_upload,_=upload('bad-window.txt',b'BAD_WINDOW\n','Invalid window',
  lesson=fixture['lesson_id'],publish_up='2099-01-02T00:00:00',publish_down='2099-01-01T00:00:00')
 expect(parse_qs(urlparse(failed_url).query).get('view')==['materials'],
        'Invalid material window returns to the same draft materials panel')
 recovered=next(f for f in Page(failed_upload.decode()).forms if f['id']=='jlms-material-upload')
 expect(recovered['fields'].get('jform[title]')=='Invalid window'
        and recovered['fields'].get('jform[publish_up]')=='2099-01-02T00:00:00'
        and recovered['fields'].get('jform[publish_down]')=='2099-01-01T00:00:00'
        and b'Extra facoltativo' in failed_upload and b'Choose the file again' in failed_upload,
        'Invalid window preserves editable metadata and asks to reselect the file')
 _,reset_upload,_=admin_page()
 expect(b'value="Invalid window"' not in reset_upload,
        'Material upload recovery is consumed by the first render')
 expect(set(private.iterdir())==before_invalid and len(files())==before_invalid_links,'An invalid date range is rejected before a blob or link is created')
 upload('scheduled.txt',b'SCHEDULED_PRIVATE\n','Scheduled handout',publish_up='2099-01-01T00:00:00',publish_down='2099-01-02T00:00:00')
 upload('public-sample.txt',b'PUBLIC_SAMPLE_CONTENT\n','Public sample',preview=1)
 command('set-lesson-kind','document','1')
 upload('lesson-public-sample.txt',b'LESSON_PUBLIC_SAMPLE_CONTENT\n','Lesson public sample',lesson=fixture['lesson_id'],preview=1)
 upload('scheduled-public-sample.txt',b'FUTURE_PUBLIC_SAMPLE\n','Future public sample',preview=1,publish_up='2099-01-01T00:00:00',publish_down='2099-01-02T00:00:00')
 u,b,_=request(admin,'/administrator/index.php?option=com_jlms&view=curriculum&id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id']))
 readiness=b.decode()
 readiness_codes=re.findall(r'data-readiness-code="([^"]+)"',readiness)
 attachment_state=[(row.get('title'),row.get('lesson_id'),row.get('preview'),row.get('publish_up'),row.get('publish_down'),row.get('status')) for row in files()]
 expect('COM_JLMS_READINESS_MATERIAL_SCHEDULED' in readiness_codes and 'COM_JLMS_MATERIAL_NOT_READY' not in readiness_codes,'A valid material schedule is a readiness notice, not a publication blocker; readiness codes='+repr(readiness_codes)+'; attachment state='+repr(attachment_state))
 # The dedicated publication integration test covers the workflow transition.
 # Seed this published snapshot through the authoritative service for the anonymous HTTP assertions.
 command('publish-material-fixture')
 _,published,_=admin_page()
 published_html=published.decode()
 published_version=json.loads(command('inspect'))['version']
 expect(published_version['status']=='published' and 'id="jlms-material-upload"' not in published_html,
        'Published material associations are immutable')
 preview_url='/administrator/index.php?option=com_jlms&view=coursepreview&id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&lesson_id='+str(fixture['lesson_id'])
 _,preview_page,_=request(admin,preview_url)
 expect(b'id="jlms-preview-course-materials"' in preview_page and b'Course handout' in preview_page and b'Public sample' not in preview_page and b'Future public sample' not in preview_page,
  'Student-style editorial preview shows available course materials for a text lesson, excluding public-only and future assets')
 _,last_editorial_page,_=request(admin,preview_url+'&course_material_page=10000&lesson_material_page=10000')
 expect(b'Course handout' in last_editorial_page and b'Public sample' not in last_editorial_page,
        'Out-of-range editorial material pages clamp without exposing public-only attachments')
 public_files={row['title']:row for row in files()}
 command('set-lesson-kind','document')
 lesson_preview='/index.php?option=com_jlms&view=lessonpreview&course_id='+str(fixture['course_id'])+'&lesson_id='+str(fixture['lesson_id'])
 expect(command('preview-scope')=='preview scope passed','Public lesson attachment metadata rejects a foreign course scope')
 _,document_preview,_=request(guest,lesson_preview)
 request(guest,lesson_preview+'x',expected=404)
 expect(b'Lesson public sample' in document_preview and b'Public sample' not in document_preview,
  'Anonymous document lesson preview lists only its explicitly public attachment')
 _,last_lesson_preview,_=request(guest,lesson_preview+'&lesson_material_page=10000')
 expect(b'Lesson public sample' in last_lesson_preview and b'Course handout' not in last_lesson_preview,
        'Out-of-range public lesson material page clamps without exposing private attachments')
 document_link=re.search(rb'href="([^"]*task=attachment\.publiclessonpreview[^"]*)"',document_preview)
 expect(document_link is not None,'Document lesson preview links through the public sample delivery action')
 document_path=urlparse(unescape(document_link.group(1).decode())).path+'?'+urlparse(unescape(document_link.group(1).decode())).query
 _,document_body,_=request(guest,document_path)
 expect(document_body==b'LESSON_PUBLIC_SAMPLE_CONTENT\n','Document lesson sample is delivered through the protected preview endpoint')
 preview_link=re.search(rb'href="([^"]*task=material\.preview[^"]*)"',preview_page)
 expect(preview_link is not None,'Text lesson preview includes a protected link to its available course material')
 preview_path=urlparse(unescape(preview_link.group(1).decode())).path+'?'+urlparse(unescape(preview_link.group(1).decode())).query
 _,preview_body,_=request(admin,preview_path)
 expect(preview_body==b'NEW_PRIVATE_NOTES\n','Course-scope material is delivered through the protected read-only preview endpoint')
 lesson_editor_preview='/administrator/index.php?option=com_jlms&task=material.preview&format=raw&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&lesson_id='+str(fixture['lesson_id'])+'&id='+str(lesson_file['id'])
 _,lesson_editor_body,_=request(admin,lesson_editor_preview)
 expect(lesson_editor_body==b'LESSON_PRIVATE_NOTES\n','Authorized document editor preview can read its linked private attachment')
 request(guest,lesson_editor_preview,expected=403)
 sample=public_files['Public sample'];future_sample=public_files['Future public sample']
 course_path='/index.php?option=com_jlms&view=course&id='+str(fixture['course_id'])
 _,public_page,_=request(guest,course_path)
 expect(b'id="jlms-course-materials"' in public_page and b'Public sample' in public_page and b'Course handout' not in public_page and b'Lesson handout' not in public_page and b'Future public sample' not in public_page,'Guest course page shows only explicitly public, currently available course material')
 expect(str(len(b'PUBLIC_SAMPLE_CONTENT\n')).encode()+b' B</span>' in public_page
        and b'0.00 MiB' not in public_page,'Guest course renders a useful size for its small public sample')
 _,last_public_material_page,_=request(guest,course_path+'&course_material_page=10000')
 expect(b'Public sample' in last_public_material_page,
        'Out-of-range public material page clamps to the last available page')
 public_url='/index.php?option=com_jlms&task=attachment.publicpreview&format=raw&course_id='+str(fixture['course_id'])+'&id='
 _,public_body,public_headers=request(guest,public_url+str(sample['id']))
 expect(public_body==b'PUBLIC_SAMPLE_CONTENT\n' and 'no-store' in public_headers.get('Cache-Control','') and 'noindex, nofollow' in public_headers.get('X-Robots-Tag',''),'Explicit course preview is downloadable without exposing the private asset path')
 request(guest,public_url+str(future_sample['id']),expected=404)
 configure(material_php_delivery=0)
 try:
  _,disabled_course,_=request(guest,course_path)
  _,disabled_lesson,_=request(guest,lesson_preview)
  expect(b'id="jlms-course-materials"' not in disabled_course and b'task=attachment.publicpreview' not in disabled_course,
   'Course preview does not advertise downloads while PHP delivery is disabled')
  expect(b'task=attachment.publiclessonpreview' not in disabled_lesson and b'Lesson public sample' not in disabled_lesson,
   'Lesson preview stays readable without advertising its unavailable attachment')
  _,disabled_editor,_=admin_page()
  expect(b'id="jlms-material-delivery-disabled"' in disabled_editor,
   'Materials editor explains why PHP-disabled attachments are missing from public previews')
  request(guest,public_url+str(sample['id']),expected=503)
  request(guest,document_path,expected=503)
 finally:
  configure(material_php_delivery=1)
 _,re_enabled,_=request(guest,public_url+str(sample['id']))
 expect(re_enabled==public_body,'Re-enabling PHP delivery restores the original public sample bytes')
 private_id=public_files['Course handout']['id'];lesson_id=public_files['Lesson handout']['id'];foreign_id=json.loads(command('inspect'))['foreign_files'][0]['id']
 # SEC-P1 targeted IDOR regression: the editor has valid access to both courses,
 # but cannot replay a foreign attachment ID under another course/version context.
 # Exercise both ordinary and byte-range reads so no private content leaks via an
 # alternate HTTP path; leave the complete cross-tenant review open.
 admin_download='/administrator/index.php?option=com_jlms&task=material.download&format=raw&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&id='
 foreign_admin_download='/administrator/index.php?option=com_jlms&task=material.download&format=raw&course_id='+str(fixture['foreign_course_id'])+'&version_id='+str(fixture['foreign_version_id'])+'&id='
 _,valid_admin,_=request(admin,admin_download+str(private_id))
 expect(valid_admin==b'NEW_PRIVATE_NOTES\n','Admin download works for the correctly scoped attachment')
 for invalid in [str(private_id)+'x','0','-1','92233720368547758080']:
  request(admin,admin_download+invalid,expected=400)
 for url in [admin_download+str(foreign_id),foreign_admin_download+str(private_id)]:
  for verb,headers in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-3'})]:
   _,denied,_=request(admin,url,method=verb,headers=headers,expected=404)
   expect(b'FOREIGN_PRIVATE_NOTES' not in denied and b'NEW_PRIVATE_NOTES' not in denied,
          'Foreign attachment is never returned across course/version scope on '+verb)
 preview_foreign='/administrator/index.php?option=com_jlms&task=material.preview&format=raw&course_id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&lesson_id='+str(fixture['lesson_id'])+'&id='+str(foreign_id)
 _,denied,_=request(admin,preview_foreign,expected=404)
 expect(b'FOREIGN_PRIVATE_NOTES' not in denied,'Foreign attachment cannot be read through editorial preview')
 for forbidden in [private_id,lesson_id,foreign_id]:request(guest,public_url+str(forbidden),expected=404)
 # MAT-04: no public endpoint may change the attachment's owner scope.
 lesson_public_url=('/index.php?option=com_jlms&task=attachment.publiclessonpreview&format=raw'
                    +'&course_id='+str(fixture['course_id'])+'&lesson_id='+str(fixture['lesson_id'])+'&id=')
 lesson_sample_id=public_files['Lesson public sample']['id']
 for wrong_url in [lesson_public_url+str(private_id),lesson_public_url+str(lesson_id),
                   lesson_public_url+str(foreign_id),lesson_public_url+str(sample['id']),
                   public_url+str(lesson_sample_id),public_url+str(future_sample['id'])]:
  for verb,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
   _,denied,_=request(guest,wrong_url,method=verb,headers=extra,expected=404)
   expect(b'PRIVATE_NOTES' not in denied and b'PUBLIC_SAMPLE_CONTENT' not in denied,
          'Public material owner and availability gates apply to '+verb)
 _,lesson_part,lesson_headers=request(guest,lesson_public_url+str(lesson_sample_id),
                                     headers={'Range':'bytes=0-5'},expected=206)
 expect(lesson_part==b'LESSON' and 'no-store' in lesson_headers.get('Cache-Control',''),
        'Explicit public lesson material permits only the requested bytes')
 _,lesson_head,lesson_headers=request(guest,lesson_public_url+str(lesson_sample_id),method='HEAD')
 expect(lesson_head==b'' and lesson_headers.get('Content-Length')==str(len(document_body)),
        'Explicit public lesson material HEAD discloses metadata without body')
 request(guest,public_url+str(sample['id']),method='POST',expected=405)
 _,head_body,head_headers=request(guest,public_url+str(sample['id']),method='HEAD')
 expect(head_body==b'' and head_headers.get('Content-Length')==str(len(b'PUBLIC_SAMPLE_CONTENT\n')),'Public preview HEAD returns metadata without a response body')
 frozen=json.loads(command('inspect'))['version']
 act_material('scan',first['id'])
 expect(json.loads(command('inspect'))['version']==frozen,'Published security rescan preserves teaching hash and revision')
 u,b,_=admin_page();scan_form=next(f for f in Page(b.decode()).forms if f['fields'].get('task')=='material.scan')
 forged=dict(scan_form['fields']);forged.update({'task':'material.save','jform[title]':'Forbidden edit','jform[state]':'1','jform[ordering]':'0'})
 request(admin,urljoin(u,scan_form['action']),fields=forged,expected=409)
 forged=dict(scan_form['fields']);forged.update({'task':'material.reuse','jform[target_lesson_id]':'0'})
 request(admin,urljoin(u,scan_form['action']),fields=forged,expected=409)
 # Student access uses native frontend login.
 url,body,_=request(student,'/index.php?option=com_users&view=login');page=Page(body.decode());form=next(f for f in page.forms if 'username' in f['fields'] and 'password' in f['fields'])
 fields=dict(form['fields']);fields.update(username='cilearnerhttp',password='Ci-only-Learner-Password-2026');request(student,urljoin(urljoin(url,page.base or ''),form['action']),fields=fields)
 course='/index.php?option=com_jlms&view=course&id='+str(fixture['course_id'])
 url,body,_=request(student,course);expect(b'NEW_PRIVATE_NOTES' not in body and b'Course handout' not in body,'Promotional sheet exposes no protected file content or titles')
 form=next(f for f in Page(body.decode()).forms if f['id']=='jlms-start-form');classroom,body,_=request(student,urljoin(url,form['action']),fields=form['fields'])
 enrollment=int(re.search(rb'data-enrollment-id="([1-9][0-9]*)"',body).group(1))
 expect(b'id="jlms-classroom-course-materials"' in body and b'id="jlms-lesson-resources"' in body and b'Course handout' in body and b'Lesson handout' in body and b'Scheduled handout' not in body,'Classroom separates resources and hides materials before their start date')
 classroom_materials_path='/index.php?option=com_jlms&view=classroom&id='+str(enrollment)+'&lesson_id='+str(fixture['lesson_id'])+'&course_material_page=10000&lesson_material_page=10000'
 _,last_classroom_material_page,_=request(student,classroom_materials_path)
 expect(b'Course handout' in last_classroom_material_page and b'Lesson handout' in last_classroom_material_page,
        'Out-of-range course and lesson material pages clamp to their last available pages')
 download='/index.php?option=com_jlms&task=attachment.download&format=raw&enrollment_id='+str(enrollment)+'&id='+str(first['id'])
 learner_snapshot=command('learner-material-snapshot',enrollment)
 _,binary,headers=request(student,download);expect(binary==b'NEW_PRIVATE_NOTES\n','Authorised download is exact')
 for task in ['download','inline','audio']:
  invalid=download.replace('attachment.download','attachment.'+task)+'x'
  if task=='audio':
   invalid+='&lesson_id='+str(fixture['lesson_id'])
  for verb,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
   _,denied,_=request(student,invalid,method=verb,headers=extra,expected=400)
   expect(b'NEW_PRIVATE_NOTES' not in denied,'Malformed material ID fails closed on '+task+' '+verb)
 pdf_id=next(f['id'] for f in files() if f['title']=='PDF handout')
 _,available_materials,_=request(student,classroom_materials_path)
 enabled_links=Page(available_materials.decode()).links
 expect(any('task=attachment.download' in link for link in enabled_links)
        and any('task=attachment.inline' in link for link in enabled_links),
        'Classroom offers protected material actions while PHP delivery is enabled')
 configure(material_php_delivery=0)
 try:
  _,disabled_materials,_=request(student,classroom_materials_path)
  disabled_links=Page(disabled_materials.decode()).links
  expect(b'Course handout' in disabled_materials and b'Lesson handout' in disabled_materials
         and b'file delivery is disabled on this site' in disabled_materials
         and not any('task=attachment.download' in link or 'task=attachment.inline' in link
                     for link in disabled_links),
         'Disabled PHP delivery keeps classroom materials and explains why no actions are offered')
 finally:
  configure(material_php_delivery=1)
 _,pdf_download,pdf_headers=request(student,download.rsplit('&id=',1)[0]+'&id='+str(pdf_id))
 expect(pdf_download==pdf and pdf_headers.get('Content-Type')=='application/pdf' and "filename*=UTF-8''" in pdf_headers.get('Content-Disposition',''),'PDF and UTF-8 filename delivered exactly')
 inline_url=download.replace('attachment.download','attachment.inline')
 inline_pdf=inline_url.rsplit('&id=',1)[0]+'&id='+str(pdf_id)
 _,inline_body,inline_headers=request(student,inline_pdf)
 expect(inline_body==pdf and inline_headers.get('Content-Disposition','').startswith('inline;')
        and inline_headers.get('Content-Type')=='application/pdf'
        and inline_headers.get('X-Content-Type-Options')=='nosniff'
        and 'no-store' in inline_headers.get('Cache-Control',''),'Authorized passive PDF preview has safe headers')
 _,pdf_range,_=request(student,inline_pdf,headers={'Range':'bytes=0-7'},expected=206)
 expect(pdf_range==pdf[:8],'Inline PDF honors the authorized byte range')
 for verb,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
  _,denied,_=request(student,inline_url,method=verb,headers=extra,expected=404)
  expect(b'NEW_PRIVATE_NOTES' not in denied,'Non-passive material cannot use inline delivery on '+verb)
 expect(headers.get('X-Content-Type-Options')=='nosniff' and 'attachment;' in headers.get('Content-Disposition','') and 'no-store' in headers.get('Cache-Control',''),'Protected response headers applied')
 _,part,headers=request(student,download,headers={'Range':'bytes=0-2'},expected=206);expect(part==b'NEW' and headers.get('Content-Range','').startswith('bytes 0-2/'),'Partial download is correct')
 _,suffix,_=request(student,download,headers={'Range':'bytes=-6'},expected=206);expect(suffix==b'NOTES\n','Suffix range is correct')
 request(student,download,headers={'Range':'bytes=999999-1000000'},expected=416)
 _,head,headers=request(student,download,method='HEAD');expect(head==b'' and int(headers.get('Content-Length'))==len(binary),'HEAD carries correct metadata and no body')
 expect(command('learner-material-snapshot',enrollment)==learner_snapshot,
        'MAT-07: authorized downloads, inline previews, HEAD and Range leave learning records unchanged')
 foreign_id=json.loads(command('inspect'))['foreign_files'][0]['id']
 request(student,download.rsplit('&id=',1)[0]+'&id='+str(foreign_id),expected=404)
 other=client();u,b,_=request(other,'/index.php?option=com_users&view=login');pg=Page(b.decode());login_form=next(f for f in pg.forms if 'username' in f['fields'] and 'password' in f['fields'])
 credentials=dict(login_form['fields']);credentials.update(username='cilearnerother',password='Ci-only-Learner-Password-2026')
 request(other,urljoin(urljoin(u,pg.base or ''),login_form['action']),fields=credentials)
 for verb,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
  _,denied,_=request(other,download,method=verb,headers=extra,expected=404)
  expect(b'NEW_PRIVATE_NOTES' not in denied,'Foreign enrollment is denied for every read variant')
 request(guest,download,expected=401)
 request(guest,'/private-materials/'+first['storage_key'],expected=404)
 # ACL-DET-04 / AC-61: same issued private links, all read variants
 # for guest and authenticated foreign learner; never use another environment.
 for actor,http_client,expected_status in [('guest',guest,401),('foreign learner',other,404)]:
  for path,marker in [(download,b'NEW_PRIVATE_NOTES'),(inline_pdf,b'%PDF-')]:
   for method,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
    _,denied,deny_headers=request(http_client,path,method=method,headers=extra,expected=expected_status)
    expect((denied==b'' if method=='HEAD' else marker not in denied)
        and deny_headers.get('Content-Range') is None,
        'AC-61 '+actor+' private material denial emits no protected bytes or range metadata')
 # Revoke the dedicated entitlement outside the web process, preserving the same session.
 learning_script=Path(__file__).with_name('joomla-learning.php')
 subprocess.run(['php',str(learning_script),str(root),'revoke',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 request(student,download,headers={'Range':'bytes=0-2'},expected=403)
 request(student,download,method='HEAD',expected=403)
 request(student,download.rsplit('&id=',1)[0]+'&id='+str(pdf_id),expected=403)
 request(student,download,expected=403)
 for verb,extra in [('GET',{}),('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
  _,denied,_=request(student,inline_pdf,method=verb,headers=extra,expected=403)
  expect(b'%PDF-' not in denied,'Revoked entitlement also blocks inline PDF on '+verb)
 subprocess.run(['php',str(learning_script),str(root),'grant',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 _,restored_content,_=request(student,download)
 expect(restored_content==binary,'Restored entitlement recovers protected download without data loss')
 expect(command('learner-material-snapshot',enrollment)==learner_snapshot,
        'AC-61 authorization checks and restored access preserve learning state')
 print(json.dumps({'qa_case':'AC-61-material-role-matrix','status':'passed',
      'roles':['administrator','owner','foreign learner','guest','revoked owner'],
      'methods':['GET','HEAD','Range'],'owner_content_sha256':hashlib.sha256(binary).hexdigest(),
      'scope':'native disposable Joomla material endpoints; no automatic acceptance'}))
 _,unchanged,_=request(student,classroom);expect(b'value="0"' in unchanged,'Downloading optional files gives no completion credit')
 # Same-size corruption is detected before returning bytes.
 key=first['storage_key'];original=(private/key).read_bytes();(private/key).write_bytes(b'X'*len(original))
 request(student,download,expected=503);(private/key).write_bytes(original)
 expect(command('cleanup')=='material cleanup passed','Native scheduler applies configured retention and preserves newer unreferenced assets')
 command('configure',json.dumps({'material_scan_required':0}))
 # MAT-01/02: native working copy, independent preview flags and actual second pages.
 copied=json.loads(command('pagination-draft'))
 new_version=copied['version']
 new_lesson=copied['lesson']
 new_preview='/administrator/index.php?option=com_jlms&view=coursepreview&id='+str(fixture['course_id'])+'&version_id='+str(new_version)+'&lesson_id='+str(new_lesson)
 _,first_editor,_=request(admin,new_preview)
 expect(b'MAT course page 01' in first_editor and b'MAT lesson page 01' in first_editor
        and b'MAT course page 20' not in first_editor and b'MAT lesson page 20' not in first_editor
        and b'MAT public page' not in first_editor,'Editorial preview first pages exclude public-only materials')
 expect(b'course_material_page=1' in first_editor and b'lesson_material_page=1' in first_editor,
        'Editorial preview exposes independent next-page navigation')
 _,course_second,_=request(admin,new_preview+'&course_material_page=1')
 expect(b'MAT course page 20' in course_second and b'MAT course page 01' not in course_second
        and b'MAT lesson page 01' in course_second,'Paging course does not advance the lesson list')
 _,lesson_second,_=request(admin,new_preview+'&course_material_page=1&lesson_material_page=1')
 expect(b'MAT course page 20' in lesson_second and b'MAT lesson page 20' in lesson_second
        and b'MAT lesson page 01' not in lesson_second,'Both editorial scopes reach real second pages')
 _,clamped_editor,_=request(admin,new_preview+'&course_material_page=10000&lesson_material_page=10000')
 expect(b'MAT course page 20' in clamped_editor and b'MAT lesson page 20' in clamped_editor,
        'Editorial preview clamps each out-of-range page to its own last page')
 # The draft copy has its own attachment IDs: changing its flag cannot change live visibility.
 request(guest,public_url+str(copied['sample']),expected=404)
 upload('private-sample.txt',b'NEW_PRIVATE_SAMPLE\n','Public sample',replace=copied['sample'],
        course=fixture['course_id'],version=new_version,preview=0)
 _,old_public,_=request(guest,public_url+str(sample['id']))
 expect(old_public==b'PUBLIC_SAMPLE_CONTENT\n','Draft preview changes leave live version unchanged')
 expect(command('publish-material-fixture',new_version)=='materials fixture published','Publish updated working copy with impact review')
 # A second user may enroll in the newly published version; the original student's assigned version stays unchanged.
 u,b,_=request(other,course)
 form=next(f for f in Page(b.decode()).forms if f['id']=='jlms-start-form')
 u,b,_=request(other,urljoin(u,form['action']),fields=form['fields'])
 def pages(href):
  q=parse_qs(urlparse(href).query)
  return q.get('course_material_page'),q.get('lesson_material_page')
 def page_link(html,course_page,lesson_page):
  target=([str(course_page)],[str(lesson_page)])
  link=next((href for href in Page(html.decode()).links if pages(href)==target),None)
  expect(link is not None,'Classroom navigation preserves both material pages: '+str(target))
  return link
 u,b,_=request(other,urljoin(u,page_link(b,1,0)))
 expect(b'MAT course page 20' in b and b'MAT lesson page 01' in b,'Only course resources moved to page two')
 u,b,_=request(other,urljoin(u,page_link(b,1,1)))
 expect(b'MAT course page 20' in b and b'MAT lesson page 01' not in b,'Lesson paging keeps the selected course page')
 _,b,_=request(other,urljoin(u,page_link(b,0,1)))
 expect(b'MAT course page 01' in b and b'MAT lesson page 01' not in b,'Course paging keeps the selected lesson page')
 request(guest,public_url+str(sample['id']),expected=404)
 request(guest,public_url+str(copied['sample']),expected=404)
 request(guest,lesson_preview,expected=404)
 new_lesson_preview='/index.php?option=com_jlms&view=lessonpreview&course_id='+str(fixture['course_id'])+'&lesson_id='+str(new_lesson)
 _,first_public,_=request(guest,new_lesson_preview)
 expect(b'MAT public page 01' in first_public and b'MAT public page 20' not in first_public
        and b'MAT lesson page' not in first_public and b'lesson_material_page=1' in first_public,
        'First public lesson page has only public attachments and next-page navigation')
 _,second_public,_=request(guest,new_lesson_preview+'&lesson_material_page=1')
 expect(b'MAT public page 20' in second_public and b'MAT public page 01' not in second_public
        and b'MAT lesson page' not in second_public and b'lesson_material_page=0' in second_public,
        'Public lesson second page has the final public material and previous navigation')
 _,last_public,_=request(guest,new_lesson_preview+'&lesson_material_page=10000')
 expect(b'MAT public page 20' in last_public and b'MAT public page 01' not in last_public,
        'Public lesson page clamps to its actual last page')
 new_sample_url='/index.php?option=com_jlms&task=attachment.publiclessonpreview&format=raw&course_id='+str(fixture['course_id'])+'&lesson_id='+str(new_lesson)+'&id='+str(copied['lesson_sample'])
 _,new_public,_=request(guest,new_sample_url)
 expect(new_public==b'LESSON_PUBLIC_SAMPLE_CONTENT\n','Copied explicit lesson sample is public only in the new current version')
 _,still_old,_=request(student,download)
 expect(still_old==binary,'Existing enrollment retains authorized material from its assigned version')
 expect(command('cleanup')=='material cleanup passed',
        'MAT-06: scheduled cleanup after version publication preserves historical references')
 _,after_cleanup,_=request(student,download)
 expect(after_cleanup==binary,'MAT-06: historical enrollment keeps the original bytes after cleanup')
 command('hidden',str(fixture['course_id']))
 request(guest,public_url+str(sample['id']),expected=404)
 request(guest,new_sample_url,expected=404)
 for verb,extra in [('HEAD',{}),('GET',{'Range':'bytes=0-2'})]:
  _,denied,_=request(guest,new_sample_url,method=verb,headers=extra,expected=404)
  expect(b'LESSON_PUBLIC_SAMPLE_CONTENT' not in denied,
         'Hidden catalog denies all public lesson delivery variants')
 print(json.dumps({'materials_http_checks':checks,'status':'passed','ranges':'passed','quarantine':'passed','revocation_same_session':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-6000:],file=sys.stderr);raise
finally:
 if scanner:
  scanner.terminate();scanner.wait(timeout=5)
 server.terminate()
 try:server.wait(timeout=5)
 except subprocess.TimeoutExpired:server.kill();server.wait()
 log.close()
