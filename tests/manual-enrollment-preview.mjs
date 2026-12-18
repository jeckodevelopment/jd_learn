import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
const source = readFileSync(new URL('../component/media/js/manual-enrollment.js', import.meta.url));
const {guardManualEnrollment} = await import('data:text/javascript;base64,' + source.toString('base64'));
const node = props => ({...props, listeners:{}, addEventListener(k, fn){this.listeners[k]=fn;}});
function fixture() {
    const current = {'filter[user_id]':{value:'10'},'filter[language]':{value:'en-GB'},'filter[preassignment]':{checked:false}};
    const approved = {'jform[user_id]':{value:'10'},'jform[language]':{value:'en-GB'},
        'jform[preassignment]':{value:'0'},'jform[reason]':{value:'Keep the reason'},'jform[confirmation]':{checked:true}};
    const button={disabled:false}, notice={textContent:'',dataset:{message:'Preview again'}};
    const selection=node({elements:{namedItem:id=>current[id]}});
    const form=node({elements:{namedItem:id=>approved[id]},querySelector:()=>button});
    const host=node();
    const root={querySelector:id=>({'#jlms-manual-selection':selection,'#jlms-manual-form':form,'#jlms-manual-preview-stale':notice})[id]};
    guardManualEnrollment(root,host);
    let submits=0;
    const submit=()=>{form.listeners.submit({preventDefault(){submits++;}});return submits;};
    return {current,approved,form,selection,host,button,notice,submit};
}
for (const field of ['user_id','language','preassignment']) {
    const f=fixture();
    assert.equal(f.button.disabled,false);
    assert.equal(f.submit(),0);
    if (field==='preassignment') f.current['filter['+field+']'].checked=true;
    else f.current['filter['+field+']'].value='changed';
    f.selection.listeners.input();
    assert.equal(f.button.disabled,true);
    assert.equal(f.approved['jform[confirmation]'].checked,false);
    assert.equal(f.approved['jform[reason]'].value,'Keep the reason');
    assert.equal(f.notice.textContent,'Preview again');
    assert.equal(f.submit(),1);
}
const restored=fixture();
restored.current['filter[user_id]'].value='11';
restored.host.listeners.pageshow();
assert.equal(restored.button.disabled,true);
restored.current['filter[user_id]'].value='10';
restored.selection.listeners.change();
assert.equal(restored.button.disabled,true);
const previewChanged=fixture();
previewChanged.approved['jform[user_id]'].value='11';
assert.equal(previewChanged.submit(),1);
assert.equal(previewChanged.notice.textContent,'Preview again');
assert.equal(fixture().button.disabled,false);
console.log('Manual enrollment preview guard: passed');
