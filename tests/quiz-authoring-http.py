"""Native Joomla question/quiz forms, subform filtering, CSRF and private answer-key boundaries."""
from pathlib import Path
from html import unescape
from html.parser import HTMLParser
from urllib.request import build_opener,HTTPCookieProcessor,Request
from urllib.error import HTTPError
from urllib.parse import urljoin,urlencode
from http.cookiejar import CookieJar
import json,subprocess,sys,os,time,re
root=Path(sys.argv[1]).resolve()
if os.environ.get('JLMS_TEST_DISPOSABLE')!='1':raise RuntimeError('Disposable Joomla site required')
f=json.loads((root.parent/'quiz-authoring-fixture.json').read_text());base='http://127.0.0.1:8093'
class Page(HTMLParser):
 def __init__(self,html):
  super().__init__(convert_charrefs=True);self.forms=[];self.current=None;self.base=None;self.feed(html)
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='base':self.base=a.get('href')
  if tag=='form':
   self.current={'id':a.get('id',''),'action':a.get('action',''),'fields':{},'input_names':[]}
   self.forms.append(self.current)
  if tag=='input' and self.current is not None and 'name' in a:
   self.current['fields'][a['name']]=a.get('value','')
   self.current['input_names'].append(a['name'])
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

log=open(root.parent/'quiz-authoring-http.log','w+')
server=subprocess.Popen(['php','-S','127.0.0.1:8093','-t',str(root)],stdout=log,stderr=log)
admin=client();guest=client()
def form_page(path,form_id):
 u,b,_=request(admin,path);page=Page(b.decode());return u,next(x for x in page.forms if x['id']==form_id)
try:
 for _ in range(40):
  try:u,b,_=request(admin,'/administrator/index.php');break
  except OSError:
   if server.poll() is not None:raise RuntimeError('HTTP server exited')
   time.sleep(.2)
 page=Page(b.decode());form=next(x for x in page.forms if 'username'in x['fields']and'passwd'in x['fields'])
 request(admin,urljoin(urljoin(u,page.base or ''),form['action']),fields=form['fields']|{'username':'cioperator','passwd':'Ci-only-Long-Password-2026'})
 bank='/administrator/index.php?option=com_jlms&view=questionbank'
 _,b,_=request(admin,bank);bank_html=b.decode()
 expect('id="jlms-question-list"'in bank_html and'PRIVATE_QUIZ_PROMPT_V2'in bank_html and'id="jlms-question-form"'not in bank_html,'native question list is separate from its editor')
 for field in ['search','published','catid','language']:
  expect(f'id="filter_{field}"' in bank_html,'question bank renders Joomla Search Tools field '+field)
 expect('value="fr-FR"' in bank_html and 'Français' in bank_html,'question bank language filter uses configured native Joomla languages')
 expect('Actions for: %s' not in bank_html and '<th scope="col" class="text-end">Actions</th>' in bank_html,'question action heading uses a plain translated label')
 filtered=bank+'&'+urlencode({'filter[search]':'id:'+str(f['question_id']),'filter[published]':'1','filter[catid]':str(f['category_id']),'filter[language]':'*'})
 _,filtered_html,_=request(admin,filtered)
 expect('PRIVATE_QUIZ_PROMPT_V2' in filtered_html.decode() and 'PRIVATE_QUIZ_PROMPT_V1' not in filtered_html.decode(),'question bank applies combined search, state, category and language filters')
 filtered_form = next(form for form in Page(filtered_html.decode()).forms if form['id']=='adminForm')
 expect(filtered_form['fields']['filter[search]']=='id:'+str(f['question_id']),
        'the active search is shown in the controller response')
 for _ in range(2):
  _,cleared_html,_=request(admin,bank)
  cleared=cleared_html.decode()
  empty_form=next(form for form in Page(cleared).forms if form['id']=='adminForm')
  expect(empty_form['fields']['filter[search]']=='','Clear and reload do not restore the previous search')
  for key in ('catid','published','language'):
   select=re.search(r'<select[^>]*id="filter_'+key+r'"[^>]*>(.*?)</select>',cleared,re.S)
   expect(select is not None and not re.search(r'<option[^>]*\bselected\b',select[1]),
          'Clear and reload do not restore previous '+key)
 legacy=bank.replace('view=questionbank','view=questions')+'&'+urlencode({'filter[category_id]':f['category_id'],'filter[published]':'1','filter[level]':'1'})
 _,native_counts,_=request(admin,legacy)
 expect(b'id="jlms-question-list"' in native_counts and b'PRIVATE_QUIZ_PROMPT_V2' in native_counts,
        'Joomla category-counter route opens the filtered question bank')
 for state in ('0','2','-2'):
  state_route=bank.replace('view=questionbank','view=questions')+'&'+urlencode(
   {'filter[category_id]':f['category_id'],'filter[published]':state,'filter[level]':'1'})
  _,state_html,_=request(admin,state_route)
  expect(b'PRIVATE_QUIZ_PROMPT_V2' not in state_html,
         'Native category counter preserves the selected state: '+state)
 request(admin,'/administrator/index.php?option=com_jlms&task=questionbank.save',expected=405)
 new_question='/administrator/index.php?option=com_jlms&view=question'
 u, question_response, _ = request(admin, new_question)
 question_html = question_response.decode()
 group = re.search(r'<fieldset id="jlms-question-answer-options"[^>]*>\s*'
                   r'<legend>Answer options</legend>(.*?)</fieldset>', question_html, re.S)
 expect(group is not None and 'jlms-question-answer-options-help' in group[1]
        and '<joomla-field-subform' in group[1] and 'for="jform_options"' not in question_html,
        'The native repeatable answers have a contextual fieldset and help, with no orphan label')
 form = next(x for x in Page(question_html).forms if x['id'] == 'adminForm')
 fields = {k:v for k,v in form['fields'].items() if 'options' not in k}
 request(admin,'/administrator/index.php?option=com_jlms&task=questionbank.duplicate',expected=405)
 request(admin,'/administrator/index.php?option=com_jlms&task=questionbank.delete',expected=405)
 row_keys=sorted({m.group(1)for key in form['fields']if(m:=re.fullmatch(r'jform\[options\]\[([^\]]+)\]\[option_id\]',key))and not m.group(1).endswith('X')})
 expect(len(row_keys)>=2,'native repeatable form renders at least two real option rows')
 checkbox_name=f'jform[options][{row_keys[0]}][correct]';checkbox_value=form['fields'].get(checkbox_name)
 expect(checkbox_value=='1','a selected native correct-answer checkbox submits value 1')
 # Ordinary synthetic links in both native editor fields: no external navigation or real credentials.
 editorial_links=('<p><strong>Editorial formatting</strong> '
                  '<a href="https://example.invalid/lesson?topic=theory#section">Normal link</a> '
                  '<a href="https://example.invalid/lesson?token=QA_DUMMY_ONLY">Dummy parameter</a></p>')
 def expect_editorial_links(html,step):
  for field in ('prompt','explanation'):
   stored=re.search(r'<textarea\b[^>]*id="jform_'+field+r'"[^>]*>(.*?)</textarea>',html,re.S)
   expect(stored is not None,step+' native '+field+' editor is present')
   value=unescape(stored[1])
   expect('<strong>Editorial formatting</strong>' in value
          and 'href="https://example.invalid/lesson?topic=theory#section"' in value
          and 'rel="noreferrer noopener"' in value and 'Dummy parameter' in value
          and 'QA_DUMMY_ONLY' not in value,
          step+' '+field+' keeps formatting and ordinary link, removes sensitive destination')
 fields|={'jform[id]':'0','jform[revision]':'1','jform[catid]':f['category_id'],'jform[language]':'*',
          'jform[state]':'1','jform[kind]':'true_false','jform[prompt]':'<p>HTTP_PRIVATE_QUESTION</p>'+editorial_links,
          'jform[default_points]':'2','jform[explanation]':'<p>HTTP_PRIVATE_ANSWER_KEY</p>'+editorial_links}
 for i,(row_key,label)in enumerate(zip(row_keys[:2],['True','False'])):
  fields|={f'jform[options][{row_key}][option_id]':f'http{i}',f'jform[options][{row_key}][label]':label}
 fields[checkbox_name]=checkbox_value
 bad={k:v for k,v in fields.items()if not re.fullmatch('[a-f0-9]{32}',k)}
 request(admin,urljoin(u,form['action']),fields=bad,expected=403)
 _,invalid_form,_=request(admin,urljoin(u,form['action']),fields=fields|{'jform[prompt]':''},expected=422)
 expect(b'The form contains invalid fields' in invalid_form and b'Question' in invalid_form,'native form validation identifies its invalid field')
 result,b,_=request(admin,urljoin(u,form['action']),fields=fields|{'task':'questionbank.save'})
 expect('view=questionbank' in result and b'HTTP_PRIVATE_QUESTION' in b,
        'Save & Close creates the question and returns to the list')
 match=next((row for row in re.finditer(r'<tr data-question-id="([0-9]+)">(.*?)</tr>',b.decode(),re.S)
             if 'HTTP_PRIVATE_QUESTION' in row[2]),None)
 expect(match is not None,'the created question is listed with its ID')
 question_id=int(match[1])
 expect(question_id>f['question_id'],'HTTP create received a distinct native ID')
 edit_url, edit_form=form_page(new_question+'&id='+str(question_id),'adminForm')
 expect(edit_form['fields']['jform[id]']==str(question_id),'created question opens for editing')
 _,created_editor,_=request(admin,edit_url)
 expect_editorial_links(created_editor.decode(),'creation')
 updated_fields=fields|{'task':'questionbank.save','jform[id]':str(question_id),
                       'jform[revision]':edit_form['fields']['jform[revision]'],
                       'jform[prompt]':'<p>HTTP_PRIVATE_QUESTION_UPDATED</p>'+editorial_links}
 result,b,_=request(admin,urljoin(edit_url,edit_form['action']),fields=updated_fields)
 expect('view=questionbank' in result and b'HTTP_PRIVATE_QUESTION_UPDATED' in b,
        'Save & Close updates the question and returns to the list')
 _,edit_form=form_page(new_question+'&id='+str(question_id),'adminForm')
 _,updated_editor,_=request(admin,edit_url)
 expect_editorial_links(updated_editor.decode(),'update')
 # Ordinary two-tab save: keep the latest editable revision separate from the old prompt.
 result, recovered, _ = request(admin, urljoin(edit_url, edit_form['action']),
                                 fields=updated_fields|{'jform[prompt]':'<p>HTTP_OLD_TAB_PROMPT</p>'})
 expect('view=question&id=' in result and b'The question changed or is locked.' in recovered,
        'a stale question save returns to its current editor with a question-specific warning')
 readonly = re.search(rb'<textarea[^>]+id="jlms-question-conflict-prompt"[^>]*>(.*?)</textarea>',
                      recovered, re.S)
 expect(readonly is not None and b'HTTP_OLD_TAB_PROMPT' in readonly[1]
        and b'HTTP_PRIVATE_QUESTION_UPDATED' in recovered and b'&lt;p&gt;' in readonly[1],
        'unsaved markup is an escaped read-only copy, and the current question is still the newer revision')
 _, after, _ = request(admin, edit_url)
 expect(b'HTTP_OLD_TAB_PROMPT' not in after and b'HTTP_PRIVATE_QUESTION_UPDATED' in after,
        'recovery was shown once; a fresh edit does not include the old prompt')
 # SEC-P1 / SECDEV-04: test protected bank state transitions over real HTTP.
 # Use the unreferenced question created by this test: preserve fixture questions
 # and their pinned revisions for the subsequent quiz-authoring/upgrade checks.
 state_token=next((key for key in edit_form['fields'] if re.fullmatch(r'[a-f0-9]{32}',key)),None)
 expect(state_token is not None,'editor form includes a Joomla CSRF token')
 for command in ['trash','restore','delete','duplicate']:
  endpoint='/administrator/index.php?option=com_jlms&task=questionbank.'+command
  request(admin,endpoint+'&id='+str(question_id),expected=405)
  request(admin,endpoint,fields={'id':str(question_id)},expected=403)
 # Permanent deletion is not permitted for live questions even with a valid token.
 delete_url='/administrator/index.php?option=com_jlms&task=questionbank.delete'
 request(admin,delete_url,fields={'id':str(question_id),state_token:'1'},expected=409)
 trash_url='/administrator/index.php?option=com_jlms&task=questionbank.trash'
 _,trashed,_=request(admin,trash_url,fields={'id':str(question_id),state_token:'1'})
 trashed_page=trashed.decode()
 expect('HTTP_PRIVATE_QUESTION' in trashed_page,'question appears in trash after protected POST')
 expect('Question moved to Trash.' in trashed_page and re.search(r'>\s*Restore\s*</button>',trashed_page),
        'question bank translates the trash notice and restore action')
 expect('JLIB_APPLICATION_SUCCESS_ITEM_TRASHED' not in trashed_page and 'JTOOLBAR_RESTORE' not in trashed_page,
        'question bank does not expose untranslated legacy keys')
 request(admin,trash_url,fields={'id':str(question_id),state_token:'1'},expected=409)
 restore_url='/administrator/index.php?option=com_jlms&task=questionbank.restore'
 _,restored,_=request(admin,restore_url,fields={'id':str(question_id),state_token:'1'})
 restored_page=restored.decode()
 expect('HTTP_PRIVATE_QUESTION' in restored_page,'restore returns to unpublished bank filter')
 expect('Question restored.' in restored_page and 'JLIB_APPLICATION_SUCCESS_ITEM_RESTORED' not in restored_page,
        'question bank translates the restore confirmation')
 request(admin,restore_url,fields={'id':str(question_id),state_token:'1'},expected=409)
 unchecked_name=f'jform[options][{row_keys[1]}][correct]'
 blank_option=fields|{'jform[id]':'0','jform[kind]':'single','jform[prompt]':'<p>HTTP_EMPTY_CHECKBOX_QUESTION</p>',unchecked_name:''}
 _,b,_=request(admin,urljoin(u,form['action']),fields=blank_option);expect('HTTP_EMPTY_CHECKBOX_QUESTION'in b.decode(),'native single-choice form accepts Joomla empty unchecked checkbox value')
 # Trash and Restore advance the revision; reopen to simulate a current editor.
 edit_url,edit_form=form_page(edit_url,'adminForm')
 invalid_answers=fields|{
  'jform[id]':str(question_id), 'jform[revision]':edit_form['fields']['jform[revision]'],
  'jform[language]':'fr-FR', 'jform[kind]':'multiple', 'jform[prompt]':'<p>HTTP_UNSAVED_QUESTION</p>',
  checkbox_name:'', unchecked_name:'',
  f'jform[options][{row_keys[0]}][label]':'Unsaved answer A',
  f'jform[options][{row_keys[1]}][label]':'Unsaved answer B',
 }
 recovery_url,question_recovery,_=request(admin,urljoin(edit_url,edit_form['action']),fields=invalid_answers)
 recovered_question=question_recovery.decode()
 recovered_question_fields=next(x for x in Page(recovered_question).forms if x['id']=='adminForm')['fields']
 expect('view=question' in recovery_url and f'id={question_id}' in recovery_url and
        'Select at least one correct answer' in recovered_question and
        all(marker in recovered_question for marker in ('HTTP_UNSAVED_QUESTION','Unsaved answer A','Unsaved answer B')),
        'invalid answer selection returns to the same question with the warning and entered text')
 expect(recovered_question_fields['jform[revision]']==edit_form['fields']['jform[revision]'] and
        re.search(r'<option(?=[^>]*value="fr-FR")(?=[^>]*selected)[^>]*>',recovered_question) and
        re.search(r'<option(?=[^>]*value="multiple")(?=[^>]*selected)[^>]*>',recovered_question),
        'question recovery preserves its revision, language and type')
 _,saved_question,_=request(admin,edit_url)
 expect(b'HTTP_UNSAVED_QUESTION' not in saved_question and b'HTTP_PRIVATE_QUESTION_UPDATED' in saved_question,
        'failed validation does not commit a new revision and recovered input is consumed once')
 _,too_many_answers,_=request(admin,urljoin(u,form['action']),fields=fields|{unchecked_name:checkbox_value})
 expect(b'Select at least one correct answer' in too_many_answers,
        'true/false still rejects more than one correct answer')
 request(guest,'/index.php?option=com_jlms&view=questionbank',expected=404)
 _,public,_=request(guest,'/index.php?option=com_jlms&view=courses');expect(b'HTTP_PRIVATE_ANSWER_KEY'not in public and b'PRIVATE_QUIZ_PROMPT'not in public,'public catalog contains no bank content or grading data')
 _,login,_=request(guest,bank);expect(b'HTTP_PRIVATE_ANSWER_KEY'not in login and b'id="jlms-question-form"'not in login,'native backend sign-in protects question editing')
 quiz='/administrator/index.php?option=com_jlms&view=quiz&id='+str(f['course_id'])+'&version_id='+str(f['version_id'])+'&lesson_id='+str(f['lesson_id'])
 u,form=form_page(quiz,'jlms-quiz-form');fields={k:v for k,v in form['fields'].items()if'questions'not in k}
 fields|={'jform[title]':'Quiz HTTP edit','jform[module_id]':f['module_id'],'jform[required]':'1','jform[assessment]':'graded','jform[threshold]':'70','jform[max_attempts]':'3','jform[time_minutes]':'0','jform[retry_minutes]':'0','jform[selection_mode]':'fixed','jform[feedback_policy]':'pass_or_exhausted','jform[shuffle_questions]':'0','jform[shuffle_options]':'0','jform[questions][item0][revision_id]':f['first_revision'],'jform[questions][item0][points]':'3'}
 start, end = '2030-01-15 09:00:00', '2030-01-15 11:00:00'
 expect(all('jform['+key+']' in fields for key in ('publish_up','publish_down')),
        'Quiz has both native availability calendars')
 fields |= {'jform[publish_up]':start,'jform[publish_down]':end}
 fields['jform[body]']='<p>HTTP <strong>quiz introduction</strong> content.</p>'
 request(admin,'/administrator/index.php?option=com_jlms&task=quiz.save',expected=405)
 bad={k:v for k,v in fields.items()if not re.fullmatch('[a-f0-9]{32}',k)};request(admin,urljoin(u,form['action']),fields=bad,expected=403)
 mandatory_practice=fields|{'jform[assessment]':'practice','jform[title]':'HTTP unsaved practice quiz'}
 practice_url,practice_recovery,_=request(admin,urljoin(u,form['action']),fields=mandatory_practice)
 practice_html=practice_recovery.decode()
 practice_fields=next(x for x in Page(practice_html).forms if x['id']=='jlms-quiz-form')['fields']
 expect('view=quiz' in practice_url and 'A practice quiz cannot be required.' in practice_html and
        practice_fields.get('jform[title]')=='HTTP unsaved practice quiz' and
        practice_fields['jform[revision]']==fields['jform[revision]'],
        'required practice returns to the editor with a specific error and retains the unsaved title')
 _,still_stored=form_page(quiz,'jlms-quiz-form')
 expect(still_stored['fields'].get('jform[title]')!='HTTP unsaved practice quiz',
        'required practice is rejected without modifying the stored quiz')
 invalid_draw=fields|{'jform[selection_mode]':'random','jform[draw_count]':'2','jform[title]':'HTTP unsaved random quiz','jform[questions][item0][points]':'7'}
 _,recovery,_=request(admin,urljoin(u,form['action']),fields=invalid_draw)
 recovery_html=recovery.decode()
 recovered=next(x for x in Page(recovery_html).forms if x['id']=='jlms-quiz-form')['fields']
 expect('Number of questions to draw: enter a number between 1 and the number of questions in the pool.' in recovery_html,
        'random draw outside the pool shows a field-specific warning in the editor')
 expect(recovered.get('jform[draw_count]')=='2' and recovered.get('jform[title]')=='HTTP unsaved random quiz'
        and any(k.startswith('jform[questions][') and k.endswith('[points]') and value=='7' for k,value in recovered.items()),
        'invalid draw retains count, title and the question pool row')
 _,stored_form=form_page(quiz,'jlms-quiz-form')
 expect(stored_form['fields'].get('jform[title]')!='HTTP unsaved random quiz',
        'invalid post does not mutate quiz and one-shot recovery does not repeat')
 _,bad_window,_=request(admin,urljoin(u,form['action']),
                         fields=fields|{'jform[publish_up]':end,'jform[publish_down]':start})
 invalid_window = next(x for x in Page(bad_window.decode()).forms if x['id']=='jlms-quiz-form')['fields']
 expect(invalid_window.get('jform[revision]')==fields['jform[revision]']
        and invalid_window.get('jform[publish_up]','').replace('T',' ')==end,
        'Reversed availability returns to the editor without committing or losing input')
 saved_url,b,_=request(admin,urljoin(u,form['action']),fields=fields|{'jform[selection_mode]':'random','jform[draw_count]':'1'})
 expect('view=curriculum' in saved_url and ('id='+str(f['course_id'])+'&version_id='+str(f['version_id'])) in saved_url
        and 'Quiz HTTP edit' in b.decode() and b'id="jlms-quiz-form"' not in b,
        'Save & Close accepts the corrected quiz and returns to the same course version curriculum')
 _,saved_quiz,_=request(admin,quiz)
 expect('name="jform[body]"' in saved_quiz.decode() and '<strong>quiz introduction</strong>' in unescape(saved_quiz.decode()),
        'reopened quiz editor round-trips formatted introduction')
 request(admin,urljoin(u,form['action']),fields=fields,expected=409)
 current_url,current=form_page(quiz,'jlms-quiz-form')
 current_fields=current['fields']
 for key,date in (('publish_up',start),('publish_down',end)):
  expect(current_fields.get('jform['+key+']','').replace('T',' ')==date,
         'Native quiz calendar round-trips '+key+' in the course timezone')
 cleared=fields|{key:current_fields[key] for key in ('jform[revision]','jform[expected_version_revision]')}
 cleared|={'jform[publish_up]':'','jform[publish_down]':''}
 request(admin,urljoin(current_url,current['action']),fields=cleared)
 _,saved=form_page(quiz,'jlms-quiz-form')
 expect(saved['fields'].get('jform[publish_up]')==saved['fields'].get('jform[publish_down]')=='',
        'Both quiz availability bounds can be cleared')
 _,outline,_=request(admin,'/administrator/index.php?option=com_jlms&view=curriculum&id='+str(f['course_id'])+'&version_id='+str(f['version_id']))
 expect('view=quiz'in outline.decode()and'Quiz HTTP edit'in outline.decode(),'curriculum links to dedicated quiz editor')
 request(guest,'/index.php?option=com_jlms&view=quiz',expected=401) # Student view now exists, but requires native identity.
 # JOO-04: save the actual rendered native Scheduler form without running it.
 scheduler_new = '/administrator/index.php?option=com_scheduler&task=task.add&type=jlms.quiz.expire'
 scheduler_url, scheduler_html, _ = request(admin, scheduler_new)
 scheduler_form = next(form for form in Page(scheduler_html.decode()).forms if form['id'] == 'task-form')
 minute_input = 'jform[execution_rules][interval-minutes]'
 minute_count = scheduler_form['input_names'].count(minute_input)
 selector = '/administrator/index.php?option=com_scheduler&view=select&layout=edit'
 _, task_types, _ = request(admin, selector)
 native_link = re.search(r'<a\b[^>]*href="([^"]+)"[^>]*aria-label="[^"]*Global Check-in[^"]*"',
                         task_types.decode(), re.IGNORECASE | re.DOTALL)
 expect(native_link is not None, 'Scheduler exposes native Global Check-in for comparison')
 _, native_form = form_page(urljoin(scheduler_url, unescape(native_link.group(1))), 'task-form')
 native_count = native_form['input_names'].count(minute_input)
 print(json.dumps({'scheduler_control': 'interval-minutes', 'jd_learn_count': minute_count,
                   'core_checkin_count': native_count}))
 expect(minute_count == native_count == 1,
        f'Scheduler renders exactly one native minutes input: found {minute_count}, core={native_count}')
 def save_disabled_scheduler_task(form_url, form, task_type, title, params):
  token = next((name for name in form['fields'] if re.fullmatch(r'[a-f0-9]{32}', name)), None)
  expect(token is not None, 'native Scheduler form has a Joomla token')
  post = {
      token: '1', 'task': 'task.apply', 'jform[id]': '0',
      'jform[title]': title, 'jform[type]': task_type, 'jform[state]': '0', 'jform[priority]': '0',
      'jform[execution_rules][rule-type]': 'interval-minutes', minute_input: '5',
      'jform[execution_rules][exec-day]': '', 'jform[execution_rules][exec-time]': '',
      'jform[params][individual_log]': '0',
  } | params
  destination = urljoin(form_url, form['action'])
  post_request = Request(destination, data=urlencode(post).encode())
  try:
   with admin.open(post_request, timeout=25) as response:
    return response.status, response.geturl(), response.read().decode()
  except HTTPError as error:
   return error.code, error.geturl(), error.read().decode()
 def scheduler_result(result, title, expected_limit=None):
  status, result_url, html = result
  page = Page(html)
  saved = next((form for form in page.forms if form['id'] == 'task-form'), None)
  fields = saved['fields'] if saved else {}
  if status == 200 and fields.get('jform[id]', '0').isdigit() and int(fields.get('jform[id]', '0')) > 0:
   _, response_html, _ = request(admin, result_url)
   persisted_html = response_html.decode()
   stored = next(form for form in Page(persisted_html).forms if form['id'] == 'task-form')
   values = stored['fields']
   if values.get('jform[title]') == title and values.get(minute_input) == '5':
    disabled = re.search(r'<select\b[^>]*name="jform\[state\]"[^>]*>(.*?)</select>', persisted_html, re.DOTALL)
    disabled = disabled and re.search(r'<option\b(?=[^>]*\bvalue="0")(?=[^>]*\bselected)[^>]*>',
                                     disabled.group(1))
    if disabled and (expected_limit is None or values.get('jform[params][limit]') == expected_limit):
     return 'saved'
  notices = re.findall(r'<joomla-alert\b[^>]*>(.*?)</joomla-alert>',html,re.DOTALL|re.IGNORECASE)
  return 'HTTP '+str(status)+' '+unescape(re.sub(r'<[^>]+>',' ', ' '.join(notices))).strip()[:300]
 # The native routine is a read-only control for Scheduler markup. Save and
 # independently reload the actual JD Learn routine to verify persistence.
 scheduler_url, scheduler_form = form_page(scheduler_new, 'task-form')
 expect('jform[params][limit]' in scheduler_form['fields'],
        'Scheduler renders the JD Learn task batch-limit field')
 plugin_result = scheduler_result(save_disabled_scheduler_task(
     scheduler_url, scheduler_form, 'jlms.quiz.expire', 'CI Scheduler quiz interval', {'jform[params][limit]': '5'}),
     'CI Scheduler quiz interval', '5')
 print(json.dumps({'scheduler_jd_learn_save': plugin_result}))
 expect(plugin_result == 'saved',
        'native Scheduler saves a disabled JD Learn task with a five-minute interval')
 print(json.dumps({'quiz_authoring_http_checks':checks,'status':'passed','native_forms':'passed','answer_key_boundary':'passed'}))
except Exception:
 log.flush();log.seek(0);print(log.read()[-8000:],file=sys.stderr);raise
finally:
 server.terminate()
 try:server.wait(timeout=5)
 except subprocess.TimeoutExpired:server.kill();server.wait()
 log.close()
