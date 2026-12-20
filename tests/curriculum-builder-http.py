"""Contextual curriculum navigation, native editors, moves, ordering and denial paths."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlparse,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable site required')
f=json.loads((root.parent/'curriculum-builder-fixture.json').read_text());base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True)
  self.forms=[]
  self.current=None
  self.base=None
  self.select=None
  self.multiple=False
  self.links=[]
  self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='a' and a.get('href'):self.links.append(a['href'])
  if tag=='base':self.base=a.get('href')
  if tag=='form':self.current={'action':a.get('action',''),'fields':{}};self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a and 'disabled' not in a:
   if a.get('type') not in ['radio','checkbox'] or 'checked' in a:self.current['fields'][a['name']]=a.get('value','')
  if tag=='select':
   self.select=a.get('name') if self.current is not None else None
   self.multiple='multiple' in a
   if self.multiple and self.select:
    self.current['fields'][self.select]=[]
  if tag=='option' and self.select and self.current is not None:
   if self.multiple:
    if 'selected' in a:
     self.current['fields'].setdefault(self.select,[]).append(a.get('value',''))
   elif self.select not in self.current['fields'] or 'selected' in a:
    self.current['fields'][self.select]=a.get('value','')
 def handle_endtag(self,tag):
  if tag=='form':self.current=None
  if tag=='select':self.select=None
client=build_opener(HTTPCookieProcessor(CookieJar()))
def request(path,fields=None,expected=200):
 try:
  with client.open(Request(urljoin(base,path),data=None if fields is None else urlencode(fields,doseq=True).encode()),timeout=25) as response:
   status=response.status
   url=response.geturl()
   body=response.read().decode()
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
log=open(root.parent/'curriculum-builder-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
def state():return json.loads(subprocess.check_output(['php',str(Path(__file__).with_name('joomla-curriculum-builder.php')),str(root),'state'],text=True))
def link(html,key,value):return next(x for x in Page(html).links if parse_qs(urlparse(x).query).get(key)==[str(value)])
def modules(html):return re.findall(r'<section id="jlms-module-([0-9]+)"',html)
def lesson_ids(html,module):
 outline=re.search(r'<ol[^>]+data-sort-kind="lesson"[^>]+data-module-id="'+str(module)+r'">(.*?)</ol>',html,re.S)
 return re.findall(r'<li id="jlms-lesson-([0-9]+)"',outline[1])
try:
 for _ in range(40):
  try:url,html=request('/administrator/index.php');break
  except OSError:time.sleep(.2)
 page=Page(html);login=next(x for x in page.forms if 'username' in x['fields'] and 'passwd' in x['fields'])
 request(urljoin(urljoin(url,page.base or ''),login['action']),login['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 path='/administrator/index.php?option=com_jlms&view=curriculum&id='+str(f['course'])+'&version_id='+str(f['version'])
 url,html=request(path)
 draft_outline_html=html
 expect('id="jlms-lesson-form"' not in html and 'id="jlms-module-form"' not in html,'Default outline has no unsolicited editing forms')
 expect('data-drag-handle="module"' in html and 'data-drag-handle="lesson"' in html,'Draft exposes scoped drag handles')
 expect('curriculum.js' in html and 'curriculum.css' in html,'Native WAM loads curriculum assets')
 toolbar_module=next((x for x in Page(html).links if parse_qs(urlparse(x).query).get('new_module')==['1']),None)
 expect(toolbar_module is not None and parse_qs(urlparse(toolbar_module).query).get('id')==[str(f['course'])],'Editable curriculum exposes a course-scoped add-module action in the Joomla toolbar')
 # AUT-01: a rejected module form must keep its native draft context and
 # must not partially create a module in the published/editable outline.
 _,module_page=request(toolbar_module)
 module_form=form(module_page,'module.save')
 module_before=state()
 _,module_rejected=request(module_form['action'],module_form['fields']|{'jform[title]':''})
 retry_module=form(module_rejected,'module.save')
 expect(retry_module['fields'].get('jform[title]')=='',
        'Required module title rejection retains the submitted empty value')
 expect('data-recovered-input="1"' in module_rejected, 'Recovered module starts with unsaved input')
 for key in ['jform[course_id]','jform[version_id]']:
  expect(retry_module['fields'].get(key)==module_form['fields'].get(key),
         'Rejected module retains its course/version context: '+key)
 expect(state()==module_before,'Rejected module title cannot leave a partial module')
 _,editor=request(link(html,'edit_lesson',f['l1']));edit=form(editor,'lesson.save')
 field='jform[com_fields][lesson-editorial-fixture]'
 expect(field in edit['fields'] and edit['fields'][field]=='Persisted lesson custom value',
        'Native Joomla lesson field is loaded into the existing editor')
 expect(edit['fields']['jform[id]']==str(f['l1']) and edit['fields']['jform[module_id]']==str(f['m2']),'Lesson title opens its native scoped editor')
 materials=next(x for x in Page(editor).links if parse_qs(urlparse(x).query).get('view')==['materials'] and parse_qs(urlparse(x).query).get('lesson_id')==[str(f['l1'])])
 _,materials_html=request(materials)
 expect(form(materials_html,'material.upload')['fields']['jform[lesson_id]']==str(f['l1']),'Materials form selects the clicked lesson')
 lesson_before=state()
 unsaved_field='Uncommitted native lesson value'
 _,failed=request(edit['action'],edit['fields']|{'jform[title]':'   ','jform[body]':'<p>UNSAVED_BUILDER_BODY</p>',field:unsaved_field})
 expect('Enter a lesson title of 1 to 255 characters on one line.' in failed, 'Lesson validation names the lesson title, not course settings')
 expect('UNSAVED_BUILDER_BODY' in failed and not form(failed,'lesson.save')['fields']['jform[title]'].strip(),'Validation failure preserves editor input')
 expect('data-recovered-input="1"' in failed, 'Recovered lesson starts with unsaved input')
 expect(form(failed,'lesson.save')['fields'].get(field)==unsaved_field,
        'Rejected lesson save retains its native Joomla custom field value')
 expect(state()==lesson_before,'Rejected lesson save leaves the original lesson and programme unchanged')
 saved=form(failed,'lesson.save')
 saved_field='Caffè e già: l’opera — prova & esempio'
 _,html=request(saved['action'],saved['fields']|{'jform[title]':'Builder lesson updated via HTTP','jform[body]':'<p>Saved programme content</p>',field:saved_field})
 _,lesson_reopened=request(link(html,'edit_lesson',f['l1']))
 expect('data-recovered-input="0"' in lesson_reopened, 'A saved lesson does not retain the recovery flag')
 expect(form(lesson_reopened,'lesson.save')['fields'].get(field)==saved_field,
        'Native field correction reopens as the original Unicode text, not display entities')
 # A rejected first save of a new lesson must also retain authorized native
 # field input, not just the fields of a previously persisted lesson.
 _,new_lesson=request(path+'&new_lesson=1&module_id='+str(f['m2']))
 fresh=form(new_lesson,'lesson.save')
 expect(field in fresh['fields'],'New lesson editor exposes the authorized Joomla field')
 new_before=state()
 new_value='Unsaved Joomla field in a new lesson'
 _,new_failed=request(fresh['action'],fresh['fields']|{'jform[title]':'',field:new_value})
 expect(form(new_failed,'lesson.save')['fields'].get(field)==new_value,
        'Rejected first lesson save retains its native custom field')
 expect(state()==new_before,'Rejected first lesson save creates no partial lesson')
 expect('Builder lesson updated via HTTP' in html and 'id="jlms-lesson-form"' not in html,'Save returns to a compact outline')
 # Moving uses a separate action, preserving the lesson identity and body.
 _,movehtml=request(path+'&item_action=move_lesson&item_id='+str(f['l1']));move=form(movehtml,'lesson.move')
 before=state();_,html=request(move['action'],move['fields']|{'jform[module_id]':str(f['m1'])});after=state()
 moved=next(x for x in after[3] if int(x['id'])==f['l1'])
 expect(int(moved['module_id'])==f['m1'] and moved['body']=='<p>Saved programme content</p>','Contextual move persists destination without losing content')
 expect(f['l1'] in [int(x) for x in lesson_ids(html,f['m1'])],'Outline immediately shows moved lesson in its destination')
 # Every mutation requires POST and a native token.
 for task in ['curriculum.saveOrder','lesson.move']:
  _,body=request('/administrator/index.php?option=com_jlms&task='+task+('&format=json' if task=='curriculum.saveOrder' else ''),expected=405)
  request('/administrator/index.php?option=com_jlms',{'task':task,'format':'json'},expected=403)
 # Exact full permutation uses CAS; replay and forged membership cannot change data.
 orderform=form(html,'module.reorder');ids=modules(html);fields=orderform['fields']|{'task':'curriculum.saveOrder','format':'json','jform[kind]':'module'}
 fields['jform[order_json]']=json.dumps(list(reversed(ids)))
 _,body=request(orderform['action'],fields);result=json.loads(body)
 expect(result['success'] is True and result['data']['revision']>int(fields['jform[expected_version_revision]']),'JSON order saves with a fresh version revision')
 _,html=request(path);expect(modules(html)==list(reversed(ids)),'Reordered outline is persisted in server output')
 stable=state();_,body=request(orderform['action'],fields,expected=409)
 expect(json.loads(body)['success'] is False and state()==stable,'Stale ordering is rejected without partial writes')
 current=form(html,'module.reorder');bad=current['fields']|{'task':'curriculum.saveOrder','format':'json','jform[kind]':'module','jform[order][0]':ids[0]}
 request(current['action'],bad,expected=409);expect(state()==stable,'Partial or foreign sibling lists cannot replace an outline')
 # Keyboard/non-JS route exposes an ordinary protected confirmation form, no GET writes.
 up=next(x for x in Page(html).links if parse_qs(urlparse(x).query).get('item_action')==['order_module'] and parse_qs(urlparse(x).query).get('direction')==['up'])
 before=state();_,confirm=request(up);expect(state()==before,'Opening a keyboard order link never mutates data')
 command=form(confirm,'module.reorder');_,html=request(command['action'],command['fields'])
 expect(modules(html)!=modules(confirm),'Native fallback command reorders without JavaScript')
 # Add video is scoped to the clicked module; quiz also selects the clicked module.
 _,video=request(path+'&new_lesson=1&lesson_kind=video&module_id='+str(f['m2']));videoform=form(video,'lesson.save')
 expect(videoform['fields']['jform[module_id]']==str(f['m2']) and videoform['fields']['jform[kind]']=='video','Add video selects both the clicked module and activity kind')
 _,quiz=request('/administrator/index.php?option=com_jlms&view=quiz&id='+str(f['course'])+'&version_id='+str(f['version'])+'&module_id='+str(f['m2']))
 expect(form(quiz,'quiz.save')['fields']['jform[module_id]']==str(f['m2']),'Add quiz selects the clicked module')
 request(path+'&new_lesson=1&module_id=2147483647',expected=404)
 request(path+'&edit_lesson=2147483647',expected=404)
 request(path+'&item_action=copy_lesson&item_id=2147483647',expected=404)
 # A published source has no draft controls, even with an edit query.
 _,published=request('/administrator/index.php?option=com_jlms&view=curriculum&id='+str(f['source'])+'&version_id='+str(f['source_version']))
 expect('data-drag-handle' not in published and 'data-order-kind' not in published and 'id="jlms-lesson-form"' not in published,'Published programme remains read only')
 attempt_tools={'quiztime','quizreview'}
 def assessment_links(body):
  return {params['view'][0]:(link,params) for link in Page(body).links
          if (params:=parse_qs(urlparse(link).query)).get('view',[''])[0] in attempt_tools}
 pub_assessment=assessment_links(published)
 expect(set(pub_assessment)==attempt_tools and not assessment_links(draft_outline_html),
        'Published quiz exposes operational actions, draft does not')
 for target,params in pub_assessment.values():
  expect(params.get('id')==[str(f['source'])] and len(params.get('lesson_id',[]))==1,
         'Published quiz action refers to its own course and lesson')
  request(target)
 expect(not any(parse_qs(urlparse(link).query).get('view')==['quiz'] for link in Page(published).links),
        'Published quiz remains free of definition editor links')

 # EDGE-03: exercise the server-rendered native selector after a rules change.
 _,rules_html=request(path+'&edit_rules=1')
 rules=form(rules_html,'curriculum.saveTeachingRules')
 request(rules['action'],rules['fields']|{'jform[mode]':'learning','jform[sequence_mode]':'sequential'})
 snapshot=state()
 expect(json.loads(snapshot[1]['rules_json'])['sequence_mode']=='sequential',
        'EDGE-03: sequential rules were actually saved')
 ordered_modules=sorted(snapshot[2],key=lambda m:(int(m['ordering']),int(m['id'])))
 previous=0
 proposals={}
 for m in ordered_modules:
  mid=int(m['id'])
  for lesson in sorted((entry for entry in snapshot[3] if int(entry['module_id'])==mid),key=lambda entry:(int(entry['ordering']),int(entry['id']))):
   if int(lesson['required'])==1:
    previous=int(lesson['id'])
  proposals[mid]=previous
 field_name='jform[required_lesson_ids][]'
 first_module=next(iter(proposals))
 _,default_lesson=request(path+'&new_lesson=1')
 expect(form(default_lesson,'lesson.save')['fields'].get(field_name)==([str(proposals[first_module])] if proposals[first_module] else []),
        'EDGE-03: implicit first-module lesson proposal matches explicit selection')
 quiz_path='/administrator/index.php?option=com_jlms&view=quiz&id='+str(f['course'])+'&version_id='+str(f['version'])
 _,default_quiz=request(quiz_path)
 expect(form(default_quiz,'quiz.save')['fields'].get(field_name)==([str(proposals[first_module])] if proposals[first_module] else []),
        'EDGE-03: implicit first-module quiz proposal matches explicit selection')
 request(quiz_path+'&module_id=2147483647',expected=404)
 for mid,previous in proposals.items():
  for kind in ('text','video','document','audio'):
   _,new_html=request(path+'&new_lesson=1&module_id='+str(mid)+'&lesson_kind='+kind)
   expect(form(new_html,'lesson.save')['fields'].get(field_name)==([str(previous)] if previous else []),
          'EDGE-03: native '+kind+' editor follows the ordered required predecessor')
  _,quiz_html=request('/administrator/index.php?option=com_jlms&view=quiz&id='+str(f['course'])+'&version_id='+str(f['version'])+'&module_id='+str(mid))
  expect(form(quiz_html,'quiz.save')['fields'].get(field_name)==([str(previous)] if previous else []),
         'EDGE-03: quiz creation proposes the same predecessor as ordinary lessons')
 mid=next(mid for mid,previous in proposals.items() if previous)
 _,new_html=request(path+'&new_lesson=1&module_id='+str(mid))
 new_form=form(new_html,'lesson.save')
 rejected=new_form['fields']|{'jform[title]':''}
 rejected.pop(field_name,None)
 _,rejected_html=request(new_form['action'],rejected)
 expect(form(rejected_html,'lesson.save')['fields'].get(field_name)==[],
        'EDGE-03: rejected first save preserves the explicitly empty selection')
 expect(state()==snapshot,'EDGE-03: opening and rejecting the proposal does not write the draft')
 _,rules_html=request(path+'&edit_rules=1')
 rules=form(rules_html,'curriculum.saveTeachingRules')
 request(rules['action'],rules['fields']|{'jform[sequence_mode]':'free'})
 _,free_html=request(path+'&new_lesson=1&module_id='+str(mid))
 expect(form(free_html,'lesson.save')['fields'].get(field_name)==[],
        'EDGE-03: free mode leaves prerequisites unselected')
 _,free_quiz=request(quiz_path+'&module_id='+str(mid))
 expect(form(free_quiz,'quiz.save')['fields'].get(field_name)==[],
        'EDGE-03: free mode leaves quiz prerequisites unselected')
 subprocess.run(['php',str(Path(__file__).with_name('joomla-curriculum-builder.php')),str(root),'checkpoint'],check=True)
 print(json.dumps({'curriculum_builder_http_checks':checks,'status':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-8000:],file=sys.stderr);raise
finally:server.terminate();server.wait(timeout=5);log.close()
