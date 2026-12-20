import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import vm from 'node:vm';

const source = await readFile(new URL('../component/media/js/lesson-progress.js', import.meta.url), 'utf8');
const flush = async () => { for (let i = 0; i < 5; i++) await new Promise(resolve => setImmediate(resolve)); };

async function scenario(result, hasCompleteForm = false, legacy = false, restoration = null) {
  const classes = new Set();
  const status = {
    dataset: { state: 'idle' }, attributes: {}, textContent: '',
    classList: { toggle(name, force) { if (force) classes.add(name); else classes.delete(name); } },
    setAttribute(name, value) { this.attributes[name] = value; }
  };
  const display = { dataset: { jlmsStateDisplay: 'neutral' } };
  const row = { textContent: '', closest(selector) {
    assert.equal(selector, '[data-jlms-state-display]');
    return legacy ? null : display;
  } };
  const completionHandlers = {};
  const completionButton = { disabled: false };
  const completeForm = {
    addEventListener(name, callback) { completionHandlers[name] = callback; },
    querySelector(selector) { return selector === 'button[type="submit"]' ? completionButton : null; }
  };
  const globalHandlers = {};
  const delays = new Map();
  let nextTimer = 1;
  let requestCount = 0;
  let reloadCount = 0;
  const history = { state: restoration?.state || {}, replaceState(value) { this.state = value; } };
  const config = {
    enrollment: 7, lesson: 12, idempotencyKey: 'same-key', token: 'csrf',
    url: '/index.php?option=com_jlms',
    completionRecorded: restoration?.recorded === true,
    labels: { pending: 'Saving', completed: 'Completed',
      inProgress: 'In progress', error: 'Not saved',
      completionRecorded: 'Completion recorded', completionNotRecorded: 'Completion not recorded' }
  };
  const context = {
    Joomla: { getOptions: () => config },
    history, location: { reload() { reloadCount++; } },
    document: { querySelector(selector) { return selector === '#jlms-lesson-progress-status' ? status :
      selector === (legacy ? '#jlms-classroom-lesson-12 > span' : '[data-jlms-lesson-state="12"]') ? row :
      selector === '#jlms-complete-form' && hasCompleteForm ? completeForm : null; } },
    URLSearchParams,
    AbortController,
    addEventListener(name, callback) { globalHandlers[name] = callback; },
    setTimeout(callback, delay) {
      if (delay === 500) { queueMicrotask(callback); return nextTimer++; }
      const id = nextTimer++;
      delays.set(id, { callback, delay });
      return id;
    },
    clearTimeout(id) { delays.delete(id); },
    async fetch(url, options) {
      requestCount++;
      assert.equal(options.method, 'POST');
      assert.equal(options.body.get('idempotency_key'), 'same-key');
      return { ok: result !== 'failure', status: result !== 'failure' ? 200 : 400,
        async json() { return result !== 'failure' ? { success: true, data: { state: result === 'completed' ? 'completed' : 'started' } } : { success: false }; } };
    }
  };
  context.globalThis = context;
  vm.runInNewContext(source, context);
  if (restoration?.state?.jlmsPendingCompletion !== '7:12') {
    assert.equal(status.dataset.state, 'idle', 'automatic start is silent while pending');
    assert.equal(status.textContent, '');
  }
  await context.__jlmsLessonBegin.settled;
  await flush();
  return { classes, status, row, display, delays, requestCount, completionHandlers, completionButton, globalHandlers, history,
    get reloadCount() { return reloadCount; } };
}

const success = await scenario('success');
assert.equal(success.requestCount, 1, 'Silent start still sends progress');
assert.equal(success.row.textContent, 'In progress', 'explicit hook works without legacy layout');
assert.equal(success.display.dataset.jlmsStateDisplay, 'active');
assert.equal(success.status.textContent, '');
assert.equal(success.status.dataset.state, 'idle');
assert.equal(success.classes.size, 0);
assert.equal([...success.delays.values()].some(t => t.delay === 5000), false);

const completed = await scenario('completed');
assert.equal(completed.row.textContent, 'Completed');
assert.equal(completed.display.dataset.jlmsStateDisplay, 'success');
assert.equal(completed.status.textContent, '', 'opening a completed lesson has no banner');

const legacy = await scenario('success', false, true);
assert.equal(legacy.row.textContent, 'In progress', 'legacy override retains progress state');
assert.equal(legacy.status.textContent, '');

const failure = await scenario('failure');
assert.equal(failure.requestCount, 1, 'Non-transient 400 is not retried');
assert.equal(failure.status.textContent, 'Not saved');
assert.equal(failure.status.dataset.state, 'error');
assert.equal(failure.status.attributes.role, 'alert');
assert.ok(failure.classes.has('alert') && failure.classes.has('alert-danger'));
assert.equal(failure.status.attributes['aria-live'], 'assertive');
assert.equal([...failure.delays.values()].some(t => t.delay === 5000), false);

const completion = await scenario('success', true);
assert.equal(typeof completion.completionHandlers.submit, 'function');
let prevented = 0;
completion.completionHandlers.submit({ preventDefault() { prevented++; } });
assert.equal(completion.status.dataset.state, 'saving', 'HTML completion is pending, not saved');
assert.equal(completion.status.textContent, 'Saving');
assert.equal(completion.completionButton.disabled, true);
completion.completionHandlers.submit({ preventDefault() { prevented++; } });
assert.equal(prevented, 1, 'Duplicate native completion submission must be blocked');
const markerState = completion.history.state;
assert.equal(markerState.jlmsPendingCompletion, '7:12');
completion.globalHandlers.pageshow({ persisted: true });
assert.equal(completion.reloadCount, 1, 'BFCache return must read the authoritative classroom GET');
assert.equal(completion.completionButton.disabled, true, 'Never enable a fresh POST from a stale document');
assert.equal(completion.requestCount, 1, 'No blind completion replay');
const restoredSaved = await scenario('completed', false, false, { state: markerState, recorded: true });
assert.equal(restoredSaved.status.textContent, 'Completion recorded');
assert.equal(restoredSaved.status.dataset.state, 'saved');
assert.equal(restoredSaved.history.state.jlmsPendingCompletion, undefined);
const restoredNotSaved = await scenario('failure', true, false, { state: markerState, recorded: false });
assert.equal(restoredNotSaved.status.textContent, 'Completion not recorded', 'Use server state, not the begin receipt');
assert.equal(restoredNotSaved.status.dataset.state, 'error');
assert.equal(restoredNotSaved.completionButton.disabled, false, 'Retry is available only after reading server state');
assert.equal(restoredNotSaved.history.state.jlmsPendingCompletion, undefined);
const unrelated = await scenario('success', true, false, { state: { jlmsPendingCompletion: '7:99' }, recorded: false });
assert.equal(unrelated.status.textContent, '', 'A different lesson must not consume the receipt marker');

console.log('FE-04 lesson progress save feedback: silent automatic start, errors and native manual completion behavior OK');
