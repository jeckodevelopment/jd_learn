from html.parser import HTMLParser
from urllib.request import build_opener, HTTPCookieProcessor, Request
from urllib.error import HTTPError
from urllib.parse import urljoin, urlencode, urlsplit, parse_qs
from http.cookiejar import CookieJar
from pathlib import Path
import os,json,subprocess,hashlib,uuid,re
W=Path(os.environ['W']); F=json.loads((W/'materials-fixture.json').read_text())
BASE='http://127.0.0.1:18092'; S=BASE+'/index.php'; A=BASE+'/administrator/index.php'
P=os.environ['P']; FS=os.environ['FS']
class Page(HTMLParser):
 def __init__(self,body):
  super().__init__(convert_charrefs=True); self.links=[]; self.forms=[]; self.form=None; self.base=''; self.feed(body.decode(errors='replace'))
 def handle_starttag(self,t,attrs):
  d=dict(attrs)
  if t=='a' and 'href' in d:self.links.append(d['href'])
  if t=='base':self.base=d.get('href','')
  if t=='form':
   self.form=[d.get('id',''),d.get('action',''),{}]; self.forms.append(self.form)
  if t=='input' and self.form and 'name' in d:self.form[2][d['name']]=d.get('value','')
 def handle_endtag(self,t):
  if t=='form':self.form=None
def client():return build_opener(HTTPCookieProcessor(CookieJar()))
def req(j,u,*,fields=None,headers=None,data=None,method=None):
 u=urljoin(BASE,u); assert u.startswith(BASE+'/'),u
 if fields is not None:data=urlencode(fields).encode()
 r=Request(u,data=data,headers=headers or {},method=method)
 try:h=j.open(r,timeout=12)
 except HTTPError as e:h=e
 with h:return h.status,h.geturl(),h.headers,h.read()
def ok(j,u,**kw):
 status,end,h,b=req(j,u,**kw); assert status==200,(status,end);return end,h,b
def act(j,url,page,form,changes=None,**kw):
 _,action,fields=form; return ok(j,urljoin(page.base or url,action),fields=fields|(changes or {}),**kw)
def login(j,user,pwd,back=False):
 u,h,b=ok(j,A if back else S+'?option=com_users&view=login')
 p=Page(b); k='passwd' if back else 'password'
 f=next(x for x in p.forms if 'username' in x[2] and k in x[2]);act(j,u,p,f,{'username':user,k:pwd})
def fixture(mode,*args):
 return subprocess.check_output([P,FS,str(W/'site'),mode,*args],text=True).strip()
def upload(j,content,expected=200):
 u,h,b=ok(j,A+'?option=com_jlms&view=materials&id='+str(F['course_id'])+'&version_id='+str(F['version_id'])+'&material_scope=0')
 p=Page(b);_,action,fields=next(x for x in p.forms if x[0]=='jlms-material-upload')
 key='QA-'+uuid.uuid4().hex; bdr=b'--'+key.encode();parts=[]
 fields|={'jform[title]':'CORE-12 private QA handout','jform[description]':'Synthetic fixture','jform[lesson_id]':'0','jform[preview]':'0','jform[publish_up]':'','jform[publish_down]':''}
 for k,v in fields.items():parts.append(bdr+b'\r\n'+f'Content-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode())
 parts.append(bdr+b'\r\nContent-Disposition: form-data; name="jform[upload]"; filename="core12-qa.txt"\r\nContent-Type: text/plain\r\n\r\n'+content+b'\r\n'+bdr+b'--\r\n')
 status,_,headers,response=req(j,urljoin(p.base or u,action),data=b''.join(parts),headers={'Content-Type':'multipart/form-data; boundary='+key})
 assert status==expected,(status,expected,re.sub(rb'<[^>]+>',b' ',response)[-250:])
 return json.loads(fixture('inspect'))['files']
def evaluate(j,d,body,expected):
 got=[]
 for method,extra,b_expected in [('GET',{},body),('HEAD',{},b''),('GET',{'Range':'bytes=65520-65583'},body[65520:65584])]:
  s,_,h,b=req(j,d,method=method,headers=extra);got.append([method,bool(extra),s,h.get('X-QA-Cache')])
  assert 'Apache' in h.get('Server',''),(s,'Not a native Apache response')
  if expected:
   assert s==(206 if extra else 200) and b==b_expected,(s,len(b),len(b_expected))
   assert 'private' in h.get('Cache-Control','') and 'no-store' in h.get('Cache-Control','')
   assert h.get('ETag')
   if method=='HEAD':assert int(h.get('Content-Length','0'))==len(body)
   if extra:assert h.get('Content-Range')==f'bytes 65520-65583/{len(body)}'
  else:
   assert s in (401,403,404) and body[:32] not in b and body[65520:65584] not in b and not h.get('Content-Range'),(s,len(b))
   assert h.get('Content-Disposition') is None
 return got
def run():
 assert os.name=='nt' and os.environ.get('JLMS_TEST_DISPOSABLE')=='1'
 assert W.resolve() not in (W/'site').resolve().parents or (W/'site').resolve().parent==W.resolve()
 j=client();student=client();guest=client();other=client()
 file=b'WINDOWS-LES03-SYNTHETIC\n'+b''.join(f'Test range line {i:06}\n'.encode() for i in range(5000))
 login(j,'cioperator','Ci-only-Long-Password-2026',True)
 private=(W/'private-materials').resolve();public=(W/'site'/'images').resolve()
 assert private.parent==W.resolve() and (W/'site').resolve() not in private.parents and public.parent==(W/'site').resolve()
 private.mkdir(exist_ok=True)
 def cfg(path): fixture('configure',json.dumps({'material_storage_root':str(path),'material_php_delivery':1,'material_scan_required':0}))
 cfg(private)
 first=upload(j,file)
 assert len(first)==1 and first[0]['title']=='CORE-12 private QA handout' and first[0]['status']=='ready'
 assert sum(n.is_file() for n in private.iterdir())>=1
 public_before={str(x.relative_to(public)) for x in public.rglob('*') if x.is_file()}
 cfg(public)
 rejected=upload(j,b'WINDOWS-PUBLIC-ROOT-MUST-NEVER-WRITE\n',503)
 assert rejected==first
 assert {str(x.relative_to(public)) for x in public.rglob('*') if x.is_file()}==public_before
 print('Windows storage outside DocumentRoot accepts legitimate native upload; configuring public images root rejects 503 and creates no public file or attachment.',flush=True)
 cfg(private);print(fixture('publish-material-fixture'),flush=True)
 promo=S+'?option=com_jlms&view=course&id='+str(F['course_id'])
 for http in (guest,student):
  _,_,b=ok(http,promo);assert b'CORE-12 private QA handout' not in b and b'core12-qa.txt' not in b
 login(student,'qa-win-learner','Ephemeral-Win-QA-2026-Only!')
 login(other,'qa-win-other','Ephemeral-Win-QA-2026-Only!')
 u,h,b=ok(student,promo);p=Page(b);form=next(x for x in p.forms if x[0]=='jlms-start-form')
 room,_,b=act(student,u,p,form);p=Page(b)
 links=[urljoin(p.base or room,x) for x in p.links if 'attachment.download' in x];assert len(links)==1
 resource=links[0];assert resource.startswith(BASE+'/index.php')
 print(json.dumps({'active':evaluate(student,resource,file,True),'guest':evaluate(guest,resource,file,False),'other':evaluate(other,resource,file,False),'bytes':len(file),'SHA256':hashlib.sha256(file).hexdigest()}),flush=True)
 print('Native Windows Apache and Joomla acceptance: external protected-root GET/HEAD/Range returns exact bytes, independent and anonymous sessions denied; public configured root refused without writes; restored external root works.')
if __name__=='__main__':run()
