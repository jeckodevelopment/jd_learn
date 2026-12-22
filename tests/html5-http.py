"""Native MP4 upload and Joomla access checks using protected PHP byte delivery."""
from pathlib import Path
from html.parser import HTMLParser
from html import unescape
from base64 import b64decode
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlsplit,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re,uuid,hashlib
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
fixture=json.loads((root.parent/'html5-fixture.json').read_text());base='http://127.0.0.1:8093'
script=Path(__file__).with_name('html5-fixture.php')
def command(mode,*args):
 r=subprocess.run(['php',str(script),str(root),mode,*map(str,args)],check=True,capture_output=True,text=True)
 return r.stdout.strip()
def state():return json.loads(command('state'))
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
checks=0
def expect(ok,message):
 global checks
 if not ok:raise RuntimeError(message)
 checks+=1
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
def request(http,path,fields=None,expected=200,headers=None,method=None,data=None):
 if fields is not None:data=urlencode(fields).encode()
 req=Request(urljoin(base,path),data=data,headers=headers or {},method=method)
 try:
  with http.open(req,timeout=25) as r:status=r.status;url=r.geturl();body=r.read();result_headers=r.headers
 except HTTPError as error:status=error.code;url=error.geturl();body=error.read();result_headers=error.headers
 if status!=expected:raise RuntimeError('HTTP '+str(status)+' expected '+str(expected)+' for '+path+'; '+re.sub(r'<[^>]+>',' ',body.decode('utf-8',errors='replace'))[-2000:])
 return url,body,result_headers

# Preserve the shared Joomla settings for the retained-data checks after this suite.
params_snapshot=command('snapshot-params')
original_params=json.loads(json.loads(params_snapshot) or '{}')

log=open(root.parent/'html5-http.log','w+')
server=subprocess.Popen(['php','-d','output_buffering=1048576','-d','zlib.output_compression=1',
 '-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
scanner=None
admin=client();student=client();guest=client()
source=root.parent/'html5-source.mp4';replacement=root.parent/'html5-replacement.mp4';unsupported=root.parent/'html5-unsupported.mp4'
for path,color,codec in [(source,'black','libx264'),(replacement,'blue','libx264'),(unsupported,'red','mpeg4')]:
 subprocess.run(['ffmpeg','-v','error','-y','-f','lavfi','-i','color=c='+color+':s=160x90:r=10','-t','10','-c:v',codec,'-pix_fmt','yuv420p','-movflags','+faststart',str(path)],check=True)
def admin_page():return request(admin,'/administrator/index.php?option=com_jlms&view=curriculum&id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&edit_lesson='+str(fixture['lesson_id']))
def upload(name,content,expected=200,no_token=False,page=None,lesson_context=True):
 url,body,_=admin_page() if page is None else page
 form=next(f for f in Page(body.decode()).forms if f['id']=='jlms-video-upload-'+str(fixture['lesson_id']))
 fields=dict(form['fields'])
 if not lesson_context:
  fields.pop('return_context',None)
 if no_token:fields={k:v for k,v in fields.items() if not re.fullmatch('[a-f0-9]{32}',k)}
 boundary='JDVideo'+uuid.uuid4().hex;parts=[]
 for key,value in fields.items():parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="'+key+'"\r\n\r\n'+str(value)+'\r\n').encode())
 parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="jform[upload]"; filename="'+name+'"\r\nContent-Type: video/mp4\r\n\r\n').encode()+content+b'\r\n')
 parts.append(('--'+boundary+'--\r\n').encode())
 return request(admin,urljoin(url,form['action']),data=b''.join(parts),headers={'Content-Type':'multipart/form-data; boundary='+boundary},expected=expected)
def materials_page():
 return request(admin,'/administrator/index.php?option=com_jlms&view=materials&id='+str(fixture['course_id'])+'&version_id='+str(fixture['version_id'])+'&material_scope='+str(fixture['lesson_id']))
def upload_poster(content):
 url,body,_=materials_page()
 form=next(f for f in Page(body.decode()).forms if f['id']=='jlms-material-upload')
 fields=form['fields']|{'jform[title]':'Private poster','jform[description]':'','jform[lesson_id]':str(fixture['lesson_id']),'jform[replace_id]':'0','jform[preview]':'0','jform[publish_up]':'','jform[publish_down]':''}
 boundary='JDPoster'+uuid.uuid4().hex
 parts=[]
 for key,value in fields.items():
  parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="'+key+'"\r\n\r\n'+str(value)+'\r\n').encode())
 parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="jform[upload]"; filename="poster.png"\r\nContent-Type: image/png\r\n\r\n').encode()+content+b'\r\n')
 parts.append(('--'+boundary+'--\r\n').encode())
 return request(admin,urljoin(url,form['action']),data=b''.join(parts),headers={'Content-Type':'multipart/form-data; boundary='+boundary})
def scan_poster(attachment):
 url,body,_=materials_page()
 form=next(f for f in Page(body.decode()).forms if f['fields'].get('task')=='material.scan' and f['fields'].get('jform[id]')==str(attachment))
 return request(admin,urljoin(url,form['action']),fields=form['fields'])
def login(http,username):
 u,b,_=request(http,'/index.php?option=com_users&view=login');page=Page(b.decode());form=next(f for f in page.forms if 'username'in f['fields'] and 'password'in f['fields'])
 fields=form['fields']|{'username':username,'password':'Ci-only-Learner-Password-2026'}
 return request(http,urljoin(urljoin(u,page.base or ''),form['action']),fields=fields)
try:
 for _ in range(40):
  try:u,b,_=request(admin,'/administrator/index.php');break
  except OSError:
   if server.poll() is not None:raise RuntimeError('HTTP server exited')
   time.sleep(.2)
 page=Page(b.decode());form=next(f for f in page.forms if 'username'in f['fields'] and 'passwd'in f['fields'])
 request(admin,urljoin(urljoin(u,page.base or ''),form['action']),fields=form['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 request(admin,'/administrator/index.php?option=com_jlms&task=videofile.upload',expected=405)
 upload('video.mp4',source.read_bytes(),expected=403,no_token=True)
 upload('fake.mp4',b'not a video',expected=422)
 upload('bad.php.mp4',source.read_bytes(),expected=422)
 upload('unsupported.mp4',unsupported.read_bytes(),expected=422)
 expect(json.loads(command('deny-student-upload'))['student_upload']=='denied','specific author permission is required before binary processing')
 upload('lesson.mp4',source.read_bytes());first=state();asset=first['asset'];old_key=asset['storage_key']
 expect(first['lesson']['duration_ms']==10000 and asset['mime_type']=='video/mp4','real ffprobe detected the duration and media type')
 expect(asset['status']=='ready' and json.loads(asset['scan_json'])['result']=='not_configured','scanner absence is explicit')
 expect(asset['sha256']==hashlib.sha256(source.read_bytes()).hexdigest(),'stored video hash verified')
 initial_params=json.loads(first['lesson']['params_json'])
 expect(initial_params['video_threshold_basis_points']==8500 and 'Initial transcript' in initial_params['video_transcript'],'initial upload preserves editorial threshold and transcript')
 expect(initial_params['video_captions_language']=='en' and 'Initial caption' in initial_params['video_captions_vtt'],'first upload preserves local captions')
 _,edit_page,_=admin_page()
 expect(b'name="jform[video_captions_vtt]"' in edit_page and b'Initial caption' in edit_page,'native caption form reloads the track')
 # Reuse the material suite's root so both existing files and the poster survive the upgrade.
 poster_root=Path(original_params.get('material_storage_root') or root.parent/'html5-materials')
 poster_root.mkdir(mode=0o700,exist_ok=True)
 command('configure',json.dumps({'material_storage_root':str(poster_root),'material_php_delivery':1,'material_scan_required':0}))
 poster_bytes=b64decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGMQMgkDAAD4AJ3MaiF4AAAAAElFTkSuQmCC')
 upload_poster(poster_bytes)
 poster=next(p for p in state()['poster_candidates'] if p['title']=='Private poster')
 invalid=subprocess.run(['php',str(script),str(root),'edit','2147483647'],capture_output=True,text=True)
 expect(invalid.returncode!=0 and not json.loads(state()['lesson']['params_json']).get('video_poster_asset_id'),'forged poster rejected')
 before_invalid=state()['lesson']
 invalid_caption=subprocess.run(['php',str(script),str(root),'edit',str(poster['asset_id']),'WEBVTT\n\n00:00:01.000 --> 00:00:99.000\nInvalid'],capture_output=True,text=True)
 expect(invalid_caption.returncode!=0 and state()['lesson']==before_invalid,'invalid caption cannot change the lesson')
 command('edit',poster['asset_id'])
 edited=state()
 expect(edited['lesson']['media_asset_id']==first['lesson']['media_asset_id']and edited['lesson']['duration_ms']==10000 and edited['lesson']['source_revision']==first['lesson']['source_revision'],'ordinary edits ignore forged asset/duration fields and preserve the server source')
 # VID-02: the editor explains setup before asking for a file. A stale native form
 # returns to the lesson; direct requests and authorization retain HTTP semantics.
 ready_page=admin_page()
 expect(b'type="submit">Upload MP4</button>' in ready_page[1],'the MP4 button is translated')
 form_id='jlms-video-upload-'+str(fixture['lesson_id'])
 command('configure',json.dumps({'video_storage_root':'','video_ffprobe_path':''}))
 _,managed_page,_=admin_page()
 expect(any(f['id']==form_id for f in Page(managed_page.decode()).forms),'managed storage and built-in metadata allow upload without ffprobe')
 command('configure',json.dumps({'video_storage_root':fixture['video_root']}))
 _,external_page,_=admin_page()
 expect(any(f['id']==form_id for f in Page(external_page.decode()).forms),'external storage also works without ffprobe')
 # An explicitly public external root must still fail closed.
 command('configure',json.dumps({'video_storage_root':str(root/'images')}))
 upload('blocked.mp4',replacement.read_bytes(),expected=503,page=ready_page,lesson_context=False)
 expect(state()['lesson']==edited['lesson'],'Invalid MP4 storage never replaces the existing source')
 command('configure',json.dumps({'video_storage_root':fixture['video_root'],'video_max_mib':1}))
 upload('oversized.mp4',b'x'*(1048576+1),expected=413)
 expect(state()['lesson']==edited['lesson'],'MP4 size policy rejects oversized replacements without data loss')
 command('configure',json.dumps({'video_storage_root':'','video_ffprobe_path':'','video_max_mib':250}))
 upload('managed.mp4',replacement.read_bytes())
 managed=state()['asset']
 managed_key=managed['storage_key']
 managed_file=root/'media/com_jlms/private/videos'/managed_key
 expect(managed_key.endswith('.php') and managed_file.is_file(),'managed video uses protected PHP storage')
 expect(replacement.read_bytes() not in managed_file.read_bytes(),'managed video is encrypted at rest')
 command('configure',json.dumps({'video_storage_root':fixture['video_root'],'video_ffprobe_path':'/usr/bin/ffprobe'}))
 upload('lesson-v2.mp4',replacement.read_bytes());current=state();new_key=current['asset']['storage_key'];movie=replacement.read_bytes()
 expect(new_key!=old_key and (Path(fixture['video_root'])/old_key).read_bytes()==source.read_bytes(),'replacement retains the original immutable blob')
 expect(current['lesson']['source_revision']>first['lesson']['source_revision'],'replacement increments the source revision')
 current_params=json.loads(current['lesson']['params_json'])
 expect(current_params['video_threshold_basis_points']==9000 and 'Edited transcript' in current_params['video_transcript'],'replacement preserves edited threshold and transcript')
 expect(current_params['video_poster_asset_id']==int(poster['asset_id']),'replacement preserves the selected poster')
 expect(current_params['local_video']['sha256']==current['asset']['sha256'],'replacement refreshes file-derived metadata')
 expect('Edited caption' in current_params['video_captions_vtt'] and current_params['video_captions_needs_review'],'replacement preserves caption text but requires explicit review')
 command('edit',poster['asset_id'])
 expect(not json.loads(state()['lesson']['params_json']).get('video_captions_needs_review'),'explicit author review re-enables valid captions')
 _,preview_form_html,_=admin_page()
 preview_page=Page(preview_form_html.decode())
 preview_token=next(k for form in preview_page.forms for k in form['fields'] if re.fullmatch('[a-f0-9]{32}',k))
 preview_fields={preview_token:'1','course_id':fixture['course_id'],'version_id':fixture['version_id'],'lesson_id':fixture['lesson_id']}
 _,preview_body,preview_headers=request(admin,'/administrator/index.php?option=com_jlms&task=coursepreview.playback&format=raw',fields=preview_fields)
 preview_options=json.loads(preview_body)['data']['options']
 preview_track=json.loads(preview_options['local_captions'])
 preview_stream_url=urljoin(base+'/administrator/index.php',preview_options['url'])
 preview_stream_path=urlsplit(preview_stream_url)
 expect(preview_stream_path.path.endswith('/administrator/index.php') and
  parse_qs(preview_stream_path.query).get('task')==['coursepreview.stream'],
  'editorial HTML5 preview stays within its authorized administrator session')
 _,preview_bytes,preview_stream_headers=request(admin,preview_stream_url,
  headers={'Range':'bytes=0-63'},expected=206)
 expect(preview_bytes==movie[:64] and 'no-store' in preview_stream_headers['Cache-Control'],
  'administrator-only editorial video preview streams protected bytes without a frontend login')
 _,preview_head,preview_head_headers=request(admin,preview_stream_url,method='HEAD')
 expect(preview_head==b'' and int(preview_head_headers['Content-Length'])==len(movie)
  and 'no-store' in preview_head_headers.get('Cache-Control',''),'AC-61 authorized admin preview HEAD is bodyless and private')
 _,preview_full,preview_get_headers=request(admin,preview_stream_url)
 expect(preview_full==movie and 'no-store' in preview_get_headers.get('Cache-Control',''),'AC-61 authorized admin preview GET is exact and private')
 expect(preview_track['cues'][0]['text']=='Edited caption' and 'no-store' in preview_headers['Cache-Control'],'authorized editorial preview delivers private caption cues')

 # Mandatory unavailable scanning must block publication; a later clean scan can promote the same immutable file.
 command('configure',json.dumps({'material_scan_required':1,'material_clamd_socket':str(root.parent/'missing-html5-clamd.sock')}))
 _,scan_page,_=admin_page();scan_form=next(f for f in Page(scan_page.decode()).forms if f['fields'].get('task')=='videofile.scan')
 request(admin,urljoin(base,scan_form['action']),fields=scan_form['fields'])
 expect(state()['asset']['status']=='quarantine','required scanner unavailability quarantines local video')
 failed_publish=subprocess.run(['php',str(script),str(root),'publish'],capture_output=True,text=True)
 expect(failed_publish.returncode!=0 and state()['version']['status']=='draft','quarantined video cannot publish')
 socket=root.parent/'html5-clamd.sock'
 scanner=subprocess.Popen(['python3',str(Path(__file__).with_name('clamd-fixture.py')),str(socket)],stdout=log,stderr=log)
 for _ in range(40):
  if socket.exists():break
  if scanner.poll() is not None:raise RuntimeError('Scanner fixture exited')
  time.sleep(.1)
 command('configure',json.dumps({'material_scan_required':1,'material_clamd_socket':str(socket)}))
 _,scan_page,_=admin_page();scan_form=next(f for f in Page(scan_page.decode()).forms if f['fields'].get('task')=='videofile.scan')
 request(admin,urljoin(base,scan_form['action']),fields=scan_form['fields'])
 expect(state()['asset']['status']=='ready' and json.loads(state()['asset']['scan_json'])['result']=='clean','clean protocol scan promotes the private video')
 scan_poster(poster['id'])
 command('publish');published=state();stamp=published['version']['structure_hash'];version_revision=published['version']['revision']
 # Published replacements must not be accepted even with a real upload and a valid native token.
 _,admin_html,_=admin_page();expect('id="jlms-video-upload-' not in admin_html.decode(),'published lesson exposes no upload form')
 scan=next(f for f in Page(admin_html.decode()).forms if f['fields'].get('task')=='videofile.scan')
 request(admin,'/administrator/index.php?option=com_jlms&task=videofile.upload',fields=scan['fields']|{'task':'videofile.upload'},expected=409)
 request(admin,urljoin(base,scan['action']),fields=scan['fields']);after_scan=state()
 expect(after_scan['version']['structure_hash']==stamp and after_scan['version']['revision']==version_revision,'security rescan leaves teaching version and hash immutable')
 login(student,'cilearnerhttp');u,b,_=request(student,'/index.php?option=com_jlms&view=course&id='+str(fixture['course_id']))
 form=next(f for f in Page(b.decode()).forms if f['id']=='jlms-start-form');classroom,b,_=request(student,urljoin(u,form['action']),fields=form['fields']);html=b.decode()
 poster_match=re.search(r'<img id="jlms-video-poster"[^>]*src="([^"]+)"',html)
 expect(poster_match is not None,'authorized classroom shows local poster')
 poster_url=unescape(poster_match.group(1))
 _,poster_body,poster_headers=request(student,poster_url)
 expect(poster_body==poster_bytes and poster_headers['Content-Type'].startswith('image/png'),'protected poster returns original image bytes')
 request(guest,poster_url,expected=401)
 # A private poster is optional even when the separate local video delivery stays active.
 command('configure',json.dumps({'material_php_delivery':0}))
 try:
  _,poster_disabled,_=request(student,classroom)
  disabled_html=poster_disabled.decode()
  expect('id="jlms-video-poster"' not in disabled_html and 'id="jlms-player-status"' in disabled_html
         and 'id="jlms-player"' in disabled_html,'Disabled material delivery does not render a broken private poster')
 finally:
  command('configure',json.dumps({'material_php_delivery':1}))
 expect('id="jlms-video-region"'in html and new_key not in html and 'task=media.stream'not in html,'classroom contains no physical key or media URL before explicit load')
 config=None
 for block in re.findall(r'<script[^>]*>(.*?)</script>',html,re.S):
  try:
   data=json.loads(block)
   if isinstance(data,dict)and 'com_jlms.video'in data:config=data['com_jlms.video'];break
  except json.JSONDecodeError:pass
 expect(config is not None and config['provider']=='html5','native video script options loaded')
 fields={'enrollment_id':config['enrollment'],'lesson_id':config['lesson'],config['token']:'1','consent':'1'}
 _,body,grant_headers=request(student,config['urls']['playback'],fields=fields)
 grant=json.loads(body)['data']
 media=grant['options']['url']
 expect({'private','no-store'} <= {part.strip().lower() for part in grant_headers['Cache-Control'].split(',')},'PVD-04 private HTML5 playback grant')
 expect(set(grant['options']) <= {'url','autoplay','preload','local_captions'},'PVD-04 HTML5 grant contains only expected player options')
 expect(json.loads(grant['options']['local_captions'])=={'language':'en','cues':[{'start_ms':1000,'end_ms':3000,'text':'Edited caption'}]},'authorized descriptor includes validated caption cues')
 expect('Edited caption' not in html,'caption cues are not embedded before authorized playback')
 expect(new_key not in media and 'media.stream'in media,'descriptor uses a protected controller rather than a storage URL')
 _,denied,_=request(guest,config['urls']['playback'],fields=fields,expected=403)
 expect(b'Edited caption' not in denied,'unauthorized playback cannot disclose caption text')
 request(guest,media,expected=401)
 other=client()
 login(other,'cilearnerother')
 request(other,media,expected=404)
 request(other,poster_url,expected=404)
 for actor,http_client,expected_status in [('guest',guest,401),('foreign learner',other,404)]:
  for method,extra in [('HEAD',{}),('GET',{'Range':'bytes=0-31'})]:
   _,denied,deny_headers=request(http_client,media,method=method,headers=extra,expected=expected_status)
   expect((denied==b'' if method=='HEAD' else denied!=movie[:32]) and
    deny_headers.get('Content-Range') is None,'AC-61 '+actor+' private video HEAD/Range fails closed')
 _,body,headers=request(student,media,headers={'Range':'bytes=0-31'},expected=206)
 expect(body==movie[:32] and headers['Content-Range']=='bytes 0-31/'+str(len(movie)),'bounded PHP delivery supports exact single ranges')
 expect(headers['Content-Type']=='video/mp4'and headers['Content-Disposition'].startswith('inline')and 'no-store'in headers['Cache-Control'],'protected inline headers')
 _,body,headers=request(student,media,method='HEAD');expect(body==b''and int(headers['Content-Length'])==len(movie),'HEAD never sends video bytes')
 _,binary,identity_headers=request(student,media,headers={'Accept-Encoding':'gzip'})
 expect(binary==movie and identity_headers.get('Content-Encoding') is None
  and identity_headers.get('Content-Length')==str(len(movie)),
  'PERF-07 raw video bypasses PHP compression and matches its declared byte length')
 _,tail,identity_range=request(student,media,headers={'Range':'bytes=-64','Accept-Encoding':'gzip'},expected=206)
 expect(tail==movie[-64:] and identity_range.get('Content-Encoding') is None
  and 'no-transform' in identity_range.get('Cache-Control',''),
  'PERF-07 suffix Range is byte-exact and intermediaries must not transform it')
 request(student,media,headers={'Range':'bytes=999999999-'},expected=416)
 request(student,media,headers={'Range':'bytes=0-1,4-5'},expected=416)
 request(student,media,fields={},expected=405)
 command('reject');request(student,media,expected=503);command('restore')
 command('delivery','disabled');request(student,media,expected=503);command('delivery','php_bounded')
 protected=urljoin(base,media)
 _,body,headers=request(student,protected,headers={'Range':'bytes=32-63'},expected=206)
 expect(body==movie[32:64]and headers.get('X-Accel-Redirect')is None,'protected PHP streaming returns exact bytes without web-server-specific headers')
 command('delivery','x_accel')
 _,body,headers=request(student,media,headers={'Range':'bytes=32-63'},expected=206)
 expect(body==movie[32:64]and headers.get('X-Accel-Redirect')is None,'legacy delivery settings upgrade to protected PHP streaming')
 command('delivery','php_bounded')
 _,body,_=request(student,protected,method='HEAD');expect(body==b'','protected PHP HEAD sends no body')
 subprocess.run(['php',str(Path(__file__).with_name('joomla-learning.php')),str(root),'revoke',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 request(student,protected,headers={'Range':'bytes=64-95'},expected=403)
 request(student,poster_url,expected=403)
 for method in ('GET','HEAD'):
  _,denied,deny_headers=request(student,protected,method=method,expected=403)
  expect((denied==b'' if method=='HEAD' else denied!=movie) and
    deny_headers.get('Content-Range') is None,'AC-61 revoked owner loses GET and HEAD')
 subprocess.run(['php',str(Path(__file__).with_name('joomla-learning.php')),str(root),'grant',str(fixture['http_user_id']),str(fixture['group_id'])],check=True,capture_output=True)
 _,body,_=request(student,protected,headers={'Range':'bytes=64-95'},expected=206);expect(body==movie[64:96],'restored entitlement resumes with the same browser session')
 print(json.dumps({'qa_case':'AC-61-video-role-matrix','status':'passed',
      'roles':['administrator preview','owner','foreign learner','guest','revoked owner'],
      'methods':['GET','HEAD','Range'],'asset_sha256':hashlib.sha256(movie).hexdigest(),
      'scope':'native disposable Joomla protected MP4 endpoints; no automatic acceptance'}))
 # Loading and ranges do not award progress. Ordered, wall-time-bounded samples still govern completion.
 payload=fields|{'session_id':grant['session_id'],'source_revision':grant['source_revision'],'sequence':1,'duration_ms':10000,
 'events_json':json.dumps([{'id':1,'type':'ended','position_ms':10000,'client_ms':0,'rate_milli':1000,'playing':False}])}
 _,body,_=request(student,config['urls']['save'],fields=payload);expect(json.loads(body)['data']['covered_ms']==0,'load/range/ended event alone award no credit')
 time.sleep(9.1)
 payload|={'sequence':2,'events_json':json.dumps([{'id':2,'type':'play','position_ms':0,'client_ms':1,'rate_milli':1000,'playing':True},{'id':3,'type':'position','position_ms':9000,'client_ms':9001,'rate_milli':1000,'playing':True}])}
 _,body,_=request(student,config['urls']['save'],fields=payload);done=json.loads(body)['data'];expect(done['lesson_completed']and done['course_percent']==100,'HTML5 uses the same server-validated 90 percent completion rule')
 expect(state()['version']['structure_hash']==stamp,'playback never changes frozen teaching content')
 print(json.dumps({'html5_http_checks':checks,'status':'passed','protected_php_streaming':'passed','probe':'real ffprobe','browser_playback':'not exercised'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-8000:],file=sys.stderr);raise
finally:
 for process in [server,scanner]:
  if process is None:continue
  process.terminate()
  try:process.wait(timeout=5)
  except subprocess.TimeoutExpired:process.kill();process.wait()
 log.close()
 command('restore-params',params_snapshot)
 if command('snapshot-params')!=params_snapshot:
  raise RuntimeError('HTML5 suite did not restore the Joomla component settings')
