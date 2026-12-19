import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';

const source = readFileSync(new URL('../component/media/js/enrollment-migration.js', import.meta.url), 'utf8');

function eventNode(properties = {}) {
    const listeners = {};
    return {
        ...properties,
        addEventListener(type, fn) { listeners[type] = fn; },
        fire(type, event) { listeners[type]?.(event); },
    };
}

function fixture({ preview = '0', current = preview, eligible = true } = {}) {
    const select = {
        value: current,
        options: [{ value: '0' }, { value: '8', defaultSelected: preview === '8' }],
    };
    const fields = { disabled: true, querySelectorAll: () => [select] };
    const editor = eventNode({ querySelector: () => fields });
    const button = { disabled: false };
    const notice = { hidden: true };
    const confirm = eventNode({ querySelector: () => button });
    const window = eventNode();
    const document = { querySelector: (id) => ({
        '#jlms-migration-map': editor,
        '#jlms-migration-confirm': eligible ? confirm : null,
        '#jlms-migration-preview-stale': notice,
    })[id] };
    runInNewContext(source, { document, window });
    return { select, fields, editor, button, notice, confirm, window };
}

// The displayed zero-transfer preview is a valid explicit choice.
const zero = fixture();
assert.equal(zero.fields.disabled, false);
assert.equal(zero.button.disabled, false);
assert.equal(zero.notice.hidden, true);
zero.confirm.fire('submit', { preventDefault: () => assert.fail('Reviewed zero-transfer preview blocked') });

// A selection change locks confirmation until the preview is refreshed or the original choice restored.
zero.select.value = '8';
zero.editor.fire('change');
assert.equal(zero.button.disabled, true);
assert.equal(zero.notice.hidden, false);
let prevented = false;
zero.confirm.fire('submit', { preventDefault: () => { prevented = true; } });
assert.equal(prevented, true);
zero.select.value = '0';
zero.editor.fire('change');
assert.equal(zero.button.disabled, false);
assert.equal(zero.notice.hidden, true);

// A refreshed preview with the chosen mapping is confirmable.
const refreshed = fixture({ preview: '8' });
assert.equal(refreshed.button.disabled, false);
assert.equal(refreshed.notice.hidden, true);
refreshed.confirm.fire('submit', { preventDefault: () => assert.fail('Refreshed preview blocked') });

// Browser navigation can restore an unsaved selection without a change event.
refreshed.select.value = '0';
refreshed.window.fire('pageshow');
assert.equal(refreshed.button.disabled, true);
assert.equal(refreshed.notice.hidden, false);

// If server-side policy already blocks migration, there is no confirmation form.
const blocked = fixture({ eligible: false });
blocked.select.value = '8';
blocked.editor.fire('change');
assert.equal(blocked.notice.hidden, false);


async function refreshFixture(success) {
    const location = new URL('https://test.invalid/administrator/index.php');
    const beforeReason={value:'riservato & non in URL'};
    const nextReason={value:''};
    let params, captured, mapping, impact, displayed, confirmButton;
    const window=eventNode({location,history:{state:null,replaceState(_a,_b,url){captured=url.href;}},removeEventListener(){}});
    const make = reason => {
        const choices=[{value:'8',options:[{value:'8',defaultSelected:true}]}];
        const fields={disabled:false,querySelectorAll:()=>choices};
        const editor=eventNode({action:location.href,querySelector:()=>fields,
            elements:{namedItem:n=>({value:n==='id'?'9':'16'})},
            replaceWith(node){mapping=node;}});
        const button={disabled:false};
        return {editor, fields, button, error:{hidden:true}, stale:{hidden:true}, confirm:eventNode({
            querySelector(selector){return selector.startsWith('[name=')?reason:button;}
        })};
    };
    const before=make(beforeReason),after=make(nextReason);
    const original={replaceWith(node){impact=node; displayed=after;}};
    displayed=before;mapping=before.editor;impact=original;
    const nextImpact={querySelector:n=>n==='#jlms-migration-preview-stale'?after.stale:null};
    const document={querySelector:n=>({
        '#jlms-migration-map':mapping,'#jlms-migration-impact':impact,
        '#jlms-migration-preview-stale':displayed.stale,'#jlms-migration-preview-error':displayed.error,
        '#jlms-migration-confirm':displayed.confirm,'#jlms-migration-impact h2':{focus(){}}
    })[n]};
    class FormData {constructor(form){assert.equal(form,before.editor);return [['id','9'],['enrollment_id','16'],['map[2]','8']];}}
    class DOMParser {parseFromString(){return {querySelector:n=>n==='#jlms-migration-map'?after.editor:nextImpact};}}
    runInNewContext(source,{URL,URLSearchParams,FormData,DOMParser,window,document,fetch:async url=>{
        params=url.searchParams;
        assert.equal(before.button.disabled,true);
        return {ok:success,text:async()=>''};
    }});
    // eventNode.fire is fire-and-forget; settle all promise microtasks before checking.
    before.editor.fire('submit',{preventDefault(){}});
    await new Promise(resolve=>setImmediate(resolve));
    assert.equal(params.get('map[2]'),'8');
    assert.equal(params.has('reason'),false);
    assert.ok(!params.toString().includes('riservato'));
    assert.equal(beforeReason.value,'riservato & non in URL');
    if(success){
        assert.equal(nextReason.value,beforeReason.value);
        assert.equal(after.button.disabled,false);
        assert.equal(new URL(captured).searchParams.get('map[2]'),'8');
    }else{
        assert.equal(nextReason.value,'');
        assert.equal(captured,undefined);
        assert.equal(before.error.hidden,false);
        assert.equal(before.fields.disabled,false);
    }
}
await refreshFixture(true);
await refreshFixture(false);
console.log('Enrollment migration preview: 7 scenarios passed');

