"""Native article-style course list, Search Tools, selected actions and compact editor."""
from pathlib import Path
from html.parser import HTMLParser
from html import unescape
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode,urlparse,parse_qs
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable site required')
f=json.loads((root.parent/'courses-ui-fixture.json').read_text());base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True)
  self.forms = []
  self.links = []
  self.current = None
  self.base = None
  self.select = None
  self.multiple = False
  self.textarea = None
  self.feed(html)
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
  if tag=='select':
   self.select=a.get('name') if self.current is not None and 'disabled' not in a else None
   self.multiple='multiple' in a
  if tag=='option' and self.select and self.current is not None:
   if 'selected' in a or (not self.multiple and self.select not in self.current['fields']):
    self.current['fields'][self.select]=a.get('value','')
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
def form(html,task):return next(x for x in Page(html).forms if x['fields'].get('task')==task)
log=open(root.parent/'courses-ui-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
try:
 for _ in range(40):
  try:url,html=request('/administrator/index.php');break
  except OSError:time.sleep(.2)
 page=Page(html);login=next(x for x in page.forms if 'username' in x['fields'] and 'passwd' in x['fields'])
 request(urljoin(urljoin(url,page.base or ''),login['action']),login['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 # Regression: PR #475 initially made Attestati return HTTP 500 because
 # populateState() called getState() before Joomla marked state initialized.
 certificate_path='/administrator/index.php?option=com_jlms&view=certificates'
 cert_url,cert_html=request(certificate_path)
 expect('id="jlms-admin-certificates"' in cert_html,'Certificate administrator view renders HTTP 200')
 expect('certificate-column-groups.js' in cert_html,
        'Certificate administrator loads the scoped native column ID adapter')
 expect('back-to-dashboard' in cert_html and 'Back to dashboard' in cert_html,
        'Certificate list exposes a translated dashboard button in the Joomla toolbar')
 cert_page=Page(cert_html)
 dashboard_link=next((x for x in cert_page.links
                      if parse_qs(urlparse(x).query).get('option')==['com_jlms']
                      and parse_qs(urlparse(x).query).get('view')==['dashboard']),None)
 expect(dashboard_link is not None,'Certificate list links to the JD Learn dashboard')
 dashboard_url=urljoin(urljoin(cert_url,cert_page.base or ''),dashboard_link)
 expect(urlparse(dashboard_url).path=='/administrator/index.php',
        'Certificate dashboard link resolves in the administrator client')
 _,dashboard_html=request(dashboard_url)
 expect('id="jlms-admin-dashboard"' in dashboard_html,'Dashboard link opens the JD Learn dashboard')
 _,pathways_html=request('/administrator/index.php?option=com_jlms&view=pathways')
 expect('name="filter[pathway_state]"' in pathways_html and 'All except trashed' in pathways_html
        and 'JGLOBAL_FILTER_SELECT_STATUS' not in pathways_html,'Pathway default state is translated')
 _,teacher_edit_html=request('/administrator/index.php?option=com_jlms&task=teacher.add')
 expect('Teacher photo' in teacher_edit_html and 'Course cover' not in teacher_edit_html,
        'Teacher editor shows a dedicated photo label')
 expect('id="adminForm"' in cert_html and 'name="filter[search]"' in cert_html
        and 'name="filter[status]"' in cert_html and 'name="list[fullordering]"' in cert_html,
        'Certificate list native Search Tools are available')
 _,cert_filtered=request(certificate_path+'&'+urlencode({'filter[status]':'ready','list[limit]':'20'}))
 expect('id="jlms-admin-certificates"' in cert_filtered,
        'Certificate list renders with an active Joomla status filter')
 path='/administrator/index.php?option=com_jlms&view=courses'
 def listing(filters=None,order='a.title ASC',limit='20',start='0'):
  fields={'filter[search]':'List UI','filter[published]':'','filter[category_id]':'','filter[access]':'','filter[author_id]':'','filter[teacher_id]':'','filter[language]':'','filter[checked_out]':'','list[fullordering]':order,'list[limit]':limit,'limitstart':start}
  fields.update(filters or {})
  return request(path,fields)
 def visible(html):return [int(x) for x in re.findall(r'data-course-id="([0-9]+)"',html)]
 url,html=listing()
 expect(visible(html)==[f['courses']['Alpha'],f['courses']['Bravo'],f['courses']['Zebra']],'Search Tools title ordering renders only matching courses')
 page=Page(html);admin_form=next(x for x in page.forms if 'boxchecked' in x['fields'])
 expect(all(name in admin_form['fields'] for name in ['filter[search]','filter[published]','filter[category_id]','filter[access]','filter[author_id]','filter[teacher_id]','filter[language]','list[fullordering]','list[limit]']),'Native search, filters, sort and limit fields are present')
 expect('List UI assigned teacher' in html,'Teacher filter options are rendered with the available teacher profile')
 expect(len(re.findall(r'<option\b[^>]*>\s*Select teacher\s*</option>',html))==1 and 'COM_JLMS_TEACHER_FILTER_SELECT' not in html,
        'Teacher filter renders one translated placeholder, from the native XML option')
 expect(html.count('<joomla-field-fancy-select')>=4,'Category, access, author and teacher Search Tools use Joomla searchable selectors')
 _,teacher_filtered=listing({'filter[teacher_id]':str(f['teacher_id'])})
 expect(visible(teacher_filtered)==[f['courses']['Alpha'],f['courses']['Bravo']],'Native teacher filter returns only courses assigned to that profile')
 teacher_url,teacher_html=request('/administrator/index.php?option=com_jlms&view=teachers')
 expect('COM_JLMS_TEACHERS' not in teacher_html and 'Teachers' in re.search(r'<title[^>]*>(.*?)</title>',teacher_html,re.S).group(1),'Teacher heading and browser title use the translated label')
 teacher_form=next(x for x in Page(teacher_html).forms if 'boxchecked' in x['fields'])
 expect(all(name in teacher_form['fields'] for name in ['filter[search]','filter[published]','filter[language]','list[fullordering]','list[limit]']),'SCR-13: teacher list uses native Search Tools and pagination')
 teacher_link=next((x for x in Page(teacher_html).links if parse_qs(urlparse(x).query).get('view')==['courses'] and parse_qs(urlparse(x).query).get('filter[teacher_id]')==[str(f['teacher_id'])]),None)
 expect(teacher_link is not None,'Teacher course count links to the matching filtered course list')
 _,linked_courses=request(teacher_link)
 expect(visible(linked_courses)==[f['courses']['Alpha'],f['courses']['Bravo']],'Teacher course count link opens the matching course filter')
 # LCM-04: Restore and Unpublish share a database state but redirect to different lists.
 teacher_path='/administrator/index.php?option=com_jlms&view=teachers'
 teacher_marker='data-teacher-id="'+str(f['teacher_id'])+'"'
 def teacher_status(status):
  return request(teacher_path+'&'+urlencode({
   'filter[published]':status,'filter[search]':'List UI assigned teacher','filter[access]':'1',
  }))
 def teacher_action(page_url,page_html,task):
  teacher_page=Page(page_html)
  bulk_form=next(x for x in teacher_page.forms if 'boxchecked' in x['fields'])
  expect(task in page_html, 'Teachers toolbar exposes '+task+' in the applicable filter')
  fields=bulk_form['fields']|{'task':task,'boxchecked':'1','cid[]':str(f['teacher_id'])}
  return request(urljoin(urljoin(page_url,teacher_page.base or ''),bulk_form['action']),fields)
 published_url,published_html=teacher_status('1')
 expect(teacher_marker in published_html,'Published teacher is visible before the toolbar action')
 unpublished_url,unpublished_html=teacher_action(published_url,published_html,'teacher.unpublish')
 expect(parse_qs(urlparse(unpublished_url).query).get('filter[published]')==['0']
        and teacher_marker in unpublished_html and 'teacher.restore' not in unpublished_html,
        'Unpublish opens the Unpublished list and keeps the teacher visible, not the Trash toolbar')
 unpublished_form=next(x for x in Page(unpublished_html).forms if 'boxchecked' in x['fields'])
 unpublished_query=parse_qs(urlparse(unpublished_url).query)
 expect(unpublished_form['fields'].get('filter[search]')=='List UI assigned teacher'
        and unpublished_query.get('filter[search]')==['List UI assigned teacher']
        and unpublished_query.get('filter[access]')==['1'],
        'Unpublish preserves search text and access level in the redirected list')
 teacher_action(unpublished_url,unpublished_html,'teacher.trash')
 trashed_url,trashed_html=teacher_status('-2')
 expect(teacher_marker in trashed_html,'Explicit Trash view shows the trashed teacher')
 restored_url,restored_html=teacher_action(trashed_url,trashed_html,'teacher.restore')
 restored_query=parse_qs(urlparse(restored_url).query)
 expect(restored_query.get('filter[published]')==['-2']
        and restored_query.get('filter[search]')==['List UI assigned teacher']
        and restored_query.get('filter[access]')==['1']
        and teacher_marker not in restored_html,
        'Restore returns to filtered Trash without the restored teacher')
 restored_item_url,restored_item_html=teacher_status('0')
 expect(teacher_marker in restored_item_html,'Restored teacher is Unpublished')
 teacher_action(restored_item_url,restored_item_html,'teacher.publish')
 _,republished_html=teacher_status('1')
 expect(teacher_marker in republished_html,'Teacher is published again through the native toolbar')
 _,_ = request(teacher_path,{'filter[published]':'','filter[search]':''})
 expect('joomla-toolbar-button' in html and 'courses.programme' in html and 'course.edit' in html,'Native selection toolbar exposes edit and programme')
 expect('LIST_UI_PRIVATE_LESSON_BODY' not in html and 'COM_JLMS_FOUNDATION_NOTICE' not in html,'List excludes lesson content and development warning')
 _,filtered=listing({'filter[published]':'1'});expect(visible(filtered)==[f['courses']['Alpha']],'Published filter over HTTP')
 _,persisted=request(path);expect(visible(persisted)==[f['courses']['Alpha']],'Native list filters persist on return')
 _,empty=listing({'filter[search]':'No course matches this text'});expect('id="jlms-courses-empty"' in empty and not visible(empty),'Empty list keeps native Search Tools available')
 _,paged=listing(limit='1');first=visible(paged);expect(len(first)==1,'Native pagination applies requested page size')
 _,page2=listing(limit='1',start='1');expect(len(visible(page2))==1 and visible(page2)!=first,'Pagination reaches the next matching course')
 _,last_page=listing(limit='1',start='50')
 expect(visible(last_page)==[f['courses']['Zebra']],'Out-of-range pagination returns the last valid course page')
 _,reset=listing({'filter[published]':'1'},limit='1',start='50');expect(visible(reset)==[f['courses']['Alpha']],'Changing filters resets pagination to the first page')
 url,html=listing();admin_form=next(x for x in Page(html).forms if 'boxchecked' in x['fields']);token=next(k for k in admin_form['fields'] if re.fullmatch('[a-f0-9]{32}',k))
 request('/administrator/index.php?option=com_jlms&task=courses.programme',expected=405)
 request(path,{'task':'courses.programme','cid[]':str(f['courses']['Alpha'])},expected=403)
 request(path,{'task':'courses.programme',token:'1'},expected=422)
 request(path,{'task':'courses.programme',token:'1','cid[]':'malformed'},expected=422)
 dest,programme=request(path,{'task':'courses.programme',token:'1','cid[]':str(f['courses']['Alpha'])})
 expect(parse_qs(urlparse(dest).query).get('view')==['curriculum'] and 'List UI module' in programme,'Selected Programme action opens the authorized course')
 edit='/administrator/index.php?option=com_jlms&task=course.edit&id='+str(f['courses']['Alpha'])
 _,editor=request(edit)
 expect(all('id="'+x+'"' in editor for x in ['jlms-course-editor-layout','jlms-course-editor-sidebar','jlms-course-general','jlms-course-programme','jlms-course-access-publication','jlms-course-access-settings','jlms-course-calendar','jlms-course-image-fields','jlms-course-teacher-fields','jlms-course-teaching-rules','jlms-course-options']),'Core course fields are grouped into five focused editor tabs')
 expect('jlms-course-images' not in editor and 'jlms-course-teachers-settings' not in editor,'Separate image and teacher tabs are removed')
 expect(all(editor.count('name="jform['+x+']"')==1 for x in ['title','content_access','catalog_access','enrollment_mode','presentation_description','presentation_image']) and editor.count('name="jform[teacher_ids][]"')==1,'Core fields are rendered once across the grouped form')
 expect('<joomla-field-fancy-select' in editor and 'name="jform[teacher_ids][]"' in editor,'Course teacher assignment uses the native searchable multi-select')
 expect('id="jlms-course-programme-summary"' in editor and 'List UI module' in editor,'Editor Programme tab summarizes the saved outline')
 expect(editor.count('task="course.programme"')==2 and 'task="course.programmeRules"' in editor,
        'Authorized published-course editor sees the native toolbar and both Programme-tab actions')
 expect('COM_JLMS_COURSE_PROGRAMME_HELP' not in editor and 'COM_JLMS_COURSES_SEARCH' not in html,'New UI labels are translated')
 expect('Anteprima email di annuncio' in editor or 'Preview announcement email' in editor,'Announcement preview is translated on the published course editor')
 preview_links=[x for x in Page(editor).links if parse_qs(urlparse(x).query).get('view')==['courseannouncement']]
 expect(len(preview_links)==1,'Published course editor exposes exactly one announcement preview link in native toolbar')
 expect('announcement-preview' in editor and 'view=courseannouncement' in editor,'Announcement preview uses Joomla native toolbar link button')
 expect(not re.search(r'<p><a[^>]*view=courseannouncement',editor,re.S),'Announcement preview is not repeated as a form-body button')

 # One native save creates a course and opens its programme without losing the submitted description.
 new_url,new_html=request('/administrator/index.php?option=com_jlms&task=course.add')
 new_form=next(x for x in Page(new_html).forms if 'jform[title]' in x['fields'])
 new_fields=new_form['fields']|{'task':'course.programme','jform[title]':'Saved directly into programme','jform[alias]':'saved-into-programme','jform[catid]':str(f['categories']['parent']),'jform[language]':'*','jform[presentation_description]':'<p>Preserved on opening programme</p>','jform[catalog_access]':'1','jform[content_access]':'2','jform[enrollment_mode]':'auto'}
 saved_url,saved_html=request(urljoin(new_url,new_form['action']),new_fields)
 expect(parse_qs(urlparse(saved_url).query).get('view')==['curriculum'] and 'Saved directly into programme' in saved_html and 'id="jlms-module-form"' in saved_html and 'id="jlms-version-form"' not in saved_html,'Native save-and-open creates the course and reaches its programme')
 new_id=int(parse_qs(urlparse(saved_url).query)['id'][0])
 _,reopened=request('/administrator/index.php?option=com_jlms&task=course.edit&id='+str(new_id))
 expect('Preserved on opening programme' in reopened,'Save-and-open preserves submitted course content')
 expect(not [x for x in Page(reopened).links if parse_qs(urlparse(x).query).get('view')==['courseannouncement']],
        'Draft course cannot preview announcement')
 tag_edit='/administrator/index.php?option=com_jlms&task=course.edit&id='+str(new_id)
 def save_course_tags(editor_html, tags=None, expose=True):
  tag_form=next(x for x in Page(editor_html).forms if 'jform[title]' in x['fields'])
  payload=tag_form['fields']|{'task':'course.apply'}
  payload.pop('jform[tags][]',None)
  if tags is not None:
   payload['jform[tags][]'] = str(tags)
  if not expose:
   payload.pop('jform[tags_present]', None)
  request(urljoin(tag_edit,tag_form['action']),payload)
  return request(tag_edit)[1]
 tag_id=str(f['tag_id'])
 expect(reopened.count('name="jform[tags][]"')==1 and 'CI course editor tag' in reopened,
        'Course editor renders native Tags selector once')
 tagged=save_course_tags(reopened,tag_id)
 expect(next(x for x in Page(tagged).forms if 'jform[title]' in x['fields'])['fields'].get('jform[tags][]')==tag_id,
        'Selected tag persists after course save and reload')
 kept=save_course_tags(tagged,expose=False)
 expect(next(x for x in Page(kept).forms if 'jform[title]' in x['fields'])['fields'].get('jform[tags][]')==tag_id,
        'Course saves omitting the tag field preserve the existing tag')
 cleared=save_course_tags(kept)
 expect('jform[tags][]' not in next(x for x in Page(cleared).forms if 'jform[title]' in x['fields'])['fields'],
        'Submitting the empty visible tag selector removes its last tag')
 # AUT-04: use the restore URL emitted by Joomla's native history modal.
 history=f['history']
 history_edit='/administrator/index.php?option=com_jlms&task=course.edit&id='+str(history['course_id'])
 _,history_editor=request(history_edit)
 def title_field(source):
  editor_form=next(x for x in Page(source).forms if 'jform[title]' in x['fields'])
  return editor_form['fields']['jform[title]']
 expect(title_field(history_editor)=='Course editorial changed','Current editorial revision is visible before restore')
 history_modal='/administrator/index.php?'+urlencode({
  'option':'com_contenthistory','view':'history','layout':'modal','tmpl':'component',
  'item_id':f"com_jlms.course.{history['course_id']}",token:'1',
 })
 modal_url,modal=request(history_modal)
 load_links=re.findall(r'data-url="([^"]*course\.loadhistory[^"]*)"',modal)
 expect(len(load_links)==1,'Native Joomla history modal emits one Restore action')
 expect(str(history['version_id']) in modal,'Original revision appears in native content history')
 restore_url=urljoin(modal_url,unescape(load_links[0]))+'&'+urlencode({'version_id':history['version_id']})
 restored_url,restored_editor=request(restore_url)
 expect(parse_qs(urlparse(restored_url).query).get('view')==['course'],
        'Restore returns to the native course editor')
 restored_title=title_field(restored_editor)
 if restored_title!='Course editorial baseline':
  messages=re.findall(r'<joomla-alert\b[^>]*>(.*?)</joomla-alert>',restored_editor,re.S)
  message_text=' '.join(re.sub('<[^>]+>',' ',item).strip() for item in messages)
  options=re.search(r'"joomla.messages"\s*:\s*\{[^}]*\}',restored_editor)
  if options:
   message_text+=' '+options.group(0)
  raise RuntimeError(f'Restore kept the fixture title {restored_title!r}; Joomla messages: {message_text[:1000]}')
 expect(restored_title=='Course editorial baseline','Restore applies the historical editorial title')
 # Destructive course purge is never available via GET or without CSRF.
 request('/administrator/index.php?option=com_jlms&task=course.purge',expected=405)
 request(path,{'task':'course.purge','cid[]':str(f['courses']['Alpha'])},expected=403)
 # Course trash/restore over HTTP: disallow GET, missing CSRF, then restore to draft.
 request('/administrator/index.php?option=com_jlms&task=course.trash',expected=405)
 request(path,{'task':'course.trash','cid[]':str(new_id)},expected=403)
 request('/administrator/index.php?option=com_jlms&task=course.restore',expected=405)
 request(path,{'task':'course.restore','cid[]':str(new_id)},expected=403)
 list_url,list_html=listing()
 token_form=next(x for x in Page(list_html).forms if 'boxchecked' in x['fields'])
 lifecycle_token=next(k for k in token_form['fields'] if re.fullmatch('[a-f0-9]{32}',k))
 trashed_url,trashed_html=request(path,{'task':'course.trash',lifecycle_token:'1','cid[]':str(new_id)})
 expect('JTRASHED' not in trashed_html,'Trash results render translated status')
 trashed_url,trashed_html=listing({'filter[published]':'-2','filter[search]':'Saved directly into programme'})
 expect(visible(trashed_html)==[new_id],'Trashed view shows selected course only')
 _,restored_html=request(path,{'task':'course.restore',lifecycle_token:'1','cid[]':str(new_id)})
 draft_url,draft_html=listing({'filter[published]':'0','filter[search]':'Saved directly into programme'})
 expect(new_id in visible(draft_html),'Restored course appears as unpublished, not published')
 # Restricted editor: native backend login in a fresh session.
 client=build_opener(HTTPCookieProcessor(CookieJar()))
 url,login_html=request('/administrator/index.php');page=Page(login_html);login=next(x for x in page.forms if 'username' in x['fields'] and 'passwd' in x['fields'])
 request(urljoin(urljoin(url,page.base or ''),login['action']),login['fields']|{'username':'cieditor','passwd':'Ci-only-Editor-Password-2026'})
 _,limited=request(path);expect('List UI Alpha' not in limited,'Restricted list never exposes the uneditable course')
 _,own_draft=request('/administrator/index.php?option=com_jlms&task=course.edit&id='+str(f['courses']['Bravo']))
 expect(any(x['fields'].get('jform[title]')=='List UI Bravo' for x in Page(own_draft).forms),
        'Delegated author opens the editor for their own draft')
 # Use the Curriculum form controls, not the number of copies in Joomla's toolbar.
 draft_form_html=re.search(r'<form\b[^>]*\bid="adminForm"[^>]*>(.*?)</form>',own_draft,re.S)
 expect(draft_form_html is not None,'Delegated course editor renders the native form')
 curriculum_form=draft_form_html.group(1)
 programme_action='task="course.programme"' in curriculum_form
 rules_action='task="course.programmeRules"' in curriculum_form
 readonly='This editor is read-only' in own_draft
 restricted_copy='You do not have permission to copy all contents' in curriculum_form
 expect(programme_action and rules_action and not readonly and not restricted_copy,
        f'Delegated author can open their existing draft from Curriculum: '
        f'programme={programme_action}, rules={rules_action}, readonly={readonly}, restricted_copy={restricted_copy}')
 limited_form=next(x for x in Page(limited).forms if 'boxchecked' in x['fields']);limited_token=next(k for k in limited_form['fields'] if re.fullmatch('[a-f0-9]{32}',k))
 request(path,{'task':'courses.programme',limited_token:'1','cid[]':str(f['courses']['Alpha'])},expected=403)
 # ACL-DET-02: even a valid session token cannot let an author
 # replace or remove the provider credential. No real token is used.
 credential_path='/administrator/index.php?option=com_jlms&task=cloudflarecredential.'
 for task in ('replace','remove'):
  _,denied=request(credential_path+task,expected=403)
  expect('CI_SYNTHETIC_TOKEN' not in denied,'Credential GET never exposes submitted data')
  _,denied=request('/administrator/index.php?option=com_jlms',
                   {'task':'cloudflarecredential.'+task,limited_token:'1',
                    'cloudflare_api_token':'CI_SYNTHETIC_TOKEN'},expected=403)
  expect('CI_SYNTHETIC_TOKEN' not in denied,'Delegated credential mutation is denied without disclosure')
 # SCR-13 / #2052: delegated preview must follow actual native lesson links.
 # The fixture grants materials.manage only on Bravo, never on Alpha.
 bravo_preview='/administrator/index.php?'+urlencode({
     'option':'com_jlms','view':'coursepreview','id':f['courses']['Bravo'],
     'version_id':f['versions']['Bravo']})
 preview_url,preview_html=request(bravo_preview)
 expect('id="jlms-course-preview"' in preview_html and 'List UI module' in preview_html,
        'Delegated editor opens the authorized programme preview')
 lesson_link=next((x for x in Page(preview_html).links
                   if 'lesson_id' in parse_qs(urlparse(x).query)),None)
 expect(lesson_link is not None,'Delegated editor receives an authorized lesson preview link')
 _,lesson_html=request(urljoin(preview_url,lesson_link))
 expect('id="jlms-course-preview-lesson"' in lesson_html
        and 'LIST_UI_PRIVATE_LESSON_BODY' in lesson_html,
        'Delegated lesson preview renders the scoped text without a 403')
 alpha_preview='/administrator/index.php?'+urlencode({
     'option':'com_jlms','view':'coursepreview','id':f['courses']['Alpha'],
     'version_id':f['versions']['Alpha']})
 _,denied_html=request(alpha_preview,expected=403)
 expect('LIST_UI_PRIVATE_LESSON_BODY' not in denied_html,
        'Delegated editor cannot preview the other course')
 print(json.dumps({'courses_ui_http_checks':checks,'status':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-8000:],file=sys.stderr);raise
finally:server.terminate();server.wait(timeout=5);log.close()
