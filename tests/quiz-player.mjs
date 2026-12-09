import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';
const source = await readFile(new URL('../component/media/js/quiz.js',import.meta.url),'utf8');
const {QuizTransport, quizSaveDelay} = await import('data:text/javascript;base64,'+Buffer.from(source).toString('base64'));
assert.deepEqual([0,0.5,1].map(quizSaveDelay), [18000,20000,22000]);
const bodies = []; let calls=0;
const transport = new QuizTransport({save:'/save'},{token:1},async (url,opts)=>{
 bodies.push(opts.body);calls++; if(calls===1)throw new Error('offline');
 if(calls===2)return {status:503};
 return {status:200,ok:true,json:async()=>({data:{attempt:{revision:2}}})};
},async()=>{});
const payload={attempt_id:1,revision:1,mutation_id:'fixed-retry-uuid',answers_json:'{"10":["a"]}'};
assert.equal((await transport.send('save',payload)).attempt.revision,2);
assert.equal(calls,3);assert.equal(new Set(bodies).size,1);
let rejected=0;
const conflict=new QuizTransport({save:'/save'},{},async()=>{rejected++;return {status:409,ok:false,json:async()=>({error:true,message:'Conflict'})};},async()=>{});
await assert.rejects(()=>conflict.send('save',payload),e=>e.status===409);assert.equal(rejected,1);
// A committed mutation may lose its JSON acknowledgement; retries must be byte-identical.
const unreadableBodies=[];
const unreadable=new QuizTransport({submit:'/submit'},{},async (url,opts)=>{
 unreadableBodies.push(opts.body);
 if(unreadableBodies.length===1)return {status:200,ok:true,json:async()=>{throw new SyntaxError('truncated');}};
 return {status:200,ok:true,json:async()=>({data:{attempt:{revision:2,state:'submitted'}}})};
},async()=>{});
assert.equal((await unreadable.send('submit',payload)).attempt.state,'submitted');
assert.equal(unreadableBodies.length,2);assert.equal(new Set(unreadableBodies).size,1);
for(const [response,expected] of [
 [{status:403,ok:false,json:async()=>{throw new SyntaxError('HTML denial');}},403],
 [{status:200,ok:true,redirected:true,json:async()=>{throw new SyntaxError('login page');}},401],
]){
 let attempts=0;
 const denied=new QuizTransport({save:'/save'},{},async()=>{attempts++;return response;},async()=>{});
 await assert.rejects(()=>denied.send('save',payload),e=>e.status===expected);
 assert.equal(attempts,1);
}
// SCR-07: exhaustion never manufactures a successful acknowledgement or mutates the retry body.
const exhaustedBodies=[],exhaustedPauses=[];
const exhausted=new QuizTransport({save:'/save'},{token:1},async (url,opts)=>{
 exhaustedBodies.push(opts.body);throw new Error('offline');
},async ms=>exhaustedPauses.push(ms));
await assert.rejects(()=>exhausted.send('save',payload),/offline/);
assert.equal(exhaustedBodies.length,4);
assert.equal(new Set(exhaustedBodies).size,1);
assert.deepEqual(exhaustedPauses,[1000,2000,4000]);
console.log(JSON.stringify({quiz_transport_checks:16,status:'passed'}));

// Exercise the actual view adapter with a small DOM and transport double, without claiming browser certification.
const {initialiseQuiz} = await import('data:text/javascript;base64,'+Buffer.from(source).toString('base64'));
const {webcrypto} = await import('node:crypto');
const originals = Object.fromEntries(['fetch','setInterval','clearInterval','addEventListener','crypto','confirm'].map(k=>[k,Object.getOwnPropertyDescriptor(globalThis,k)]));
try {
 Object.defineProperty(globalThis,'crypto',{value:webcrypto,configurable:true});
 const intervals=[];globalThis.setInterval=(callback,ms)=>{intervals.push({callback,ms});return intervals.length;};
 globalThis.clearInterval=()=>{};globalThis.addEventListener=()=>{};globalThis.confirm=()=>true;
 const input={value:'first',checked:false};const events=new Map(),saved=[];
 const field={dataset:{questionId:'10'},querySelectorAll:selector=>selector==='input:checked'?(input.checked?[input]:[]):[input]};
 const clearButton={addEventListener:(event,callback)=>events.set('clear',callback),closest:selector=>{assert.equal(selector,'[data-question-id]');return field;}};
 let nativeClear=true;
 const form={querySelectorAll:selector=>selector==='[data-question-id]'?[field]:selector==='[data-jlms-quiz-clear]'&&nativeClear?[clearButton]:selector==='.jlms-quiz-clear'&&!nativeClear?[clearButton]:[],addEventListener:(event,callback)=>events.set(event,callback)};
 const status={textContent:''}, answerSummary={textContent:''}, unansweredSummary={textContent:''};
 const elements={'jlms-quiz':{},'jlms-quiz-form':form,'jlms-quiz-status':status,'jlms-quiz-answered':answerSummary,'jlms-quiz-unanswered':unansweredSummary,'jlms-quiz-timer':{},'jlms-quiz-save':{addEventListener:(event,callback)=>events.set('save',callback)}};
 const document={getElementById:id=>elements[id]??null};
 const moves=[];const location={href:'https://example.invalid/index.php?option=com_jlms&view=quiz&id=2&lesson_id=3&attempt_id=1',assign:url=>moves.push(url)};
 const options={urls:{save:'/save',submit:'/submit',state:'/state'},enrollment:2,lesson:3,token:'csrf',server_now:1000,attempt:{id:1,revision:1,state:'open',deadline:null},labels:{saved:'Saved',saving:'Saving',error:'Error',conflict:'Conflict',access:'Access unavailable',window:'Window closed',delivery_suspended:'Delivery suspended',confirm:'Submit?',answer_summary:'%1$d of %2$d answered',unanswered_summary:'Unanswered: %1$d',dirty:'Unsaved'}};
 let conflictMode=false, holdSave=false, releaseSave, denyRead=false, denialCode=null, serverRevision=1, reads=0;
 globalThis.fetch=async(url,request)=>{
  if(request.method!=='POST'){
   reads++;
   if(denyRead)return {status:403,ok:false,json:async()=>{if(denialCode)return {error:true,data:{code:denialCode}};throw new SyntaxError('HTML denial');}};
   return {status:200,ok:true,json:async()=>({data:{server_now:1000,attempt:{id:1,revision:serverRevision,state:'open',deadline:null}}})};
  }
  saved.push({url,body:new URLSearchParams(request.body)});
  if(conflictMode)return {status:409,ok:false,json:async()=>({error:true,message:'Conflict'})};
  if(holdSave)return await new Promise(resolve=>{releaseSave=resolve;});
  const revision=Number(new URLSearchParams(request.body).get('revision'))+1;serverRevision=revision;
  return {status:200,ok:true,json:async()=>({data:{server_now:1010,attempt:{id:1,revision,state:'open',deadline:null}}})};
 };
 initialiseQuiz(options,document,location);
 assert.equal(answerSummary.textContent,'0 of 1 answered');
 input.checked=true;events.get('change')();
 assert.equal(answerSummary.textContent,'1 of 1 answered');
 assert.equal(unansweredSummary.textContent,'Unanswered: 0');
 assert.equal(status.textContent,'Unsaved');
 events.get('clear')();assert.equal(input.checked,false,'native data hook clears choices without a class or fieldset');
 assert.equal(answerSummary.textContent,'0 of 1 answered');
 const autosave=intervals.find(x=>x.ms>=18000 && x.ms<=22000).callback;
 const flush=()=>new Promise(resolve=>setImmediate(resolve));
 autosave();await flush();assert.equal(saved.length,0);assert.equal(reads,1); // Untimed quiz still checks authorization without a write.
 for (const checked of [true,false,true,false,true]) {input.checked=checked;events.get('change')();}
 assert.equal(saved.length,0,'rapid changes do not create individual writes');
 autosave();await flush();
 assert.equal(saved.length,1);assert.equal(saved[0].body.get('revision'),'1');assert.equal(saved[0].body.get('answers_json'),'{"10":["first"]}');
 input.checked=false;holdSave=true;autosave();await flush();assert.equal(saved.length,2);
 let confirmation='';
 globalThis.confirm=value=>{confirmation=value;return true;};
 let submitPrevented=false;events.get('submit')({preventDefault(){submitPrevented=true;}});assert.equal(submitPrevented,true);assert.match(confirmation,/0 of 1 answered/);assert.equal(saved.length,2);assert.equal(status.textContent,'Saving');
 holdSave=false;releaseSave({status:200,ok:true,json:async()=>({data:{server_now:1020,attempt:{id:1,revision:3,state:'open',deadline:null}}})});
 await flush();await flush();assert.equal(saved.length,3);assert.equal(saved[2].url,'/submit');assert.equal(moves.length,1);
 const confirmed=status.textContent;autosave();await flush();assert.equal(status.textContent,confirmed); // No false newer save timestamp.
 input.checked=true;conflictMode=true;events.get('save')();await flush();
 assert.equal(saved[3].body.get('revision'),'4');assert.equal(saved[3].body.get('answers_json'),'{"10":["first"]}');assert.equal(status.textContent,'Conflict');
 input.checked=true;autosave();await flush();assert.equal(saved.length,4);assert.equal(moves.length,1); // Stale tab stops without overwriting.
 // An idle untimed attempt must detect revocation, then never transmit edited answers.
 conflictMode=false;denyRead=true;input.checked=false;serverRevision=1;
 nativeClear=false;events.delete('clear');initialiseQuiz(options,document,location);
 input.checked=true;events.get('clear')();assert.equal(input.checked,false,'legacy override clear hook remains compatible');
 const idleAutosave=intervals.filter(x=>x.ms>=18000 && x.ms<=22000).at(-1).callback;
 idleAutosave();await flush();assert.equal(status.textContent,'Access unavailable');
 const writesAfterDenial=saved.length;
 input.checked=true;idleAutosave();events.get('save')();await flush();
 await events.get('submit')({preventDefault(){}});
 assert.equal(saved.length,writesAfterDenial);
 // STA-03 known educational and delivery denials are distinct and halt the tab.
 for(const [code,label] of [['COM_JLMS_LEARNING_WINDOW','Window closed'],['COM_JLMS_COURSE_DELIVERY_SUSPENDED','Delivery suspended']]){
  denialCode=code;input.checked=false;initialiseQuiz(options,document,location);
  const poll=intervals.filter(x=>x.ms>=18000 && x.ms<=22000).at(-1).callback;
  poll();await flush();assert.equal(status.textContent,label);
  input.checked=true;events.get('save')();await flush();assert.equal(saved.length,writesAfterDenial);
 }
 console.log(JSON.stringify({quiz_view_adapter_checks:18,status:'passed'}));
} finally {
 for(const [key,descriptor] of Object.entries(originals)){if(descriptor)Object.defineProperty(globalThis,key,descriptor);else delete globalThis[key];}
}

const {quizWarning} = await import('data:text/javascript;base64,'+Buffer.from(source).toString('base64'));
assert.equal(quizWarning(300,301,600),'five_minutes');
assert.equal(quizWarning(299,300,600),null);
assert.equal(quizWarning(60,61,600),'one_minute');
assert.equal(quizWarning(40,Infinity,600),'one_minute');
assert.equal(quizWarning(null,Infinity,0),null);
assert.equal(quizWarning(0,1,600),null);
assert.equal(quizWarning(120,121,180),null);
console.log(JSON.stringify({quiz_warning_checks:7,status:'passed'}));
