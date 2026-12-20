const config = globalThis.Joomla?.getOptions?.('com_jlms.lessonProgress');

if (config && Number.isInteger(Number(config.enrollment)) && Number.isInteger(Number(config.lesson))) {
  const status = document.querySelector('#jlms-lesson-progress-status');
  const feedback = (text, state) => {
    if (!status) return;
    status.textContent = text;
    status.dataset.state = state;
    status.classList?.toggle('alert', state === 'error');
    status.classList?.toggle('alert-danger', state === 'error');
    // Failure is never dismissed automatically: the user must know it wasn't saved.
    status.setAttribute('role', state === 'error' ? 'alert' : 'status');
    status.setAttribute('aria-live', state === 'error' ? 'assertive' : 'polite');
  };
  // Manual completion is a native HTML POST followed by a server redirect.
  // Show only "saving" until that navigation confirms the result; a receipt
  // from the separate lesson.begin POST must not falsely report it as saved.
  const marker = `${config.enrollment}:${config.lesson}`;
  const history = globalThis.history;
  const hasPendingCompletion = () => history?.state?.jlmsPendingCompletion === marker;
  const markPendingCompletion = pending => {
    try {
      if (!history) return;
      const state = { ...history.state };
      if (pending) state.jlmsPendingCompletion = marker;
      else delete state.jlmsPendingCompletion;
      history.replaceState(state, '');
    } catch { /* Optional browser history enhancement; retain the native form. */ }
  };
  // On a fresh classroom render the controller has loaded authoritative progress.
  // Never use the earlier lesson.begin receipt as proof of the completion POST.
  const reconciledCompletion = hasPendingCompletion();
  if (reconciledCompletion) {
    markPendingCompletion(false);
    feedback(config.completionRecorded === true
      ? (config.labels?.completionRecorded || '')
      : (config.labels?.completionNotRecorded || ''), config.completionRecorded === true ? 'saved' : 'error');
  }
  let completing = false;
  const form = document.querySelector('#jlms-complete-form');
  if (form) {
    let submitted = false;
    const submitButton = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', event => {
      if (submitted) {
        event.preventDefault();
        return;
      }
      submitted = true;
      completing = true;
      markPendingCompletion(true);
      feedback(config.labels?.pending || '', 'saving');
      if (submitButton) submitButton.disabled = true;
      // A back/forward-cache restore displays stale HTML. Reload only the
      // classroom GET before enabling another POST; never retry the mutation.
      globalThis.addEventListener?.('pageshow', event => {
        if (event?.persisted && hasPendingCompletion()) {
          globalThis.location.reload();
          return;
        }
        submitted = false;
        completing = false;
        if (submitButton) submitButton.disabled = false;
        feedback('', 'idle'); // Restored page cannot know whether the POST completed.
      }, { once: true });
    });
  }

  const body = new URLSearchParams({ enrollment_id: String(config.enrollment), lesson_id: String(config.lesson),
    idempotency_key: String(config.idempotencyKey), [config.token]: '1' });

  const wait = ms => new Promise(resolve => globalThis.setTimeout(resolve, ms));
  const send = async attempt => {
    const controller = new AbortController();
    const timeout = globalThis.setTimeout(() => controller.abort(), 8000);
    let response;
    try {
      response = await fetch(config.url, { method: 'POST', body, credentials: 'same-origin', cache: 'no-store',
        headers: { Accept: 'application/json' }, signal: controller.signal });
    } catch (error) {
      if (attempt === 0) {
        await wait(500);
        return send(1);
      }
      throw error;
    } finally {
      globalThis.clearTimeout(timeout);
    }

    if ([408, 429].includes(response.status) || response.status >= 500) {
      if (attempt === 0) {
        await wait(500);
        return send(1);
      }
    }
    const result = await response.json();
    if (!response.ok || result.success !== true) throw new Error('lesson-progress');
    return result;
  };

  // A video playback session writes the same enrollment/progress rows. Expose the
  // bounded lesson-start receipt so video.js can avoid overlapping transactions.
  const beginReceipt = send(0).then(result => {
    const lessonId = Number(config.lesson);
    // Prefer the explicit behaviour hook. Keep the legacy selector for existing overrides.
    const row = document.querySelector(`[data-jlms-lesson-state="${lessonId}"]`)
      ?? document.querySelector(`#jlms-classroom-lesson-${lessonId} > span`);
    if (!completing) {
      if (row) {
        const completed = result.data?.state === 'completed';
        row.textContent = completed ? (config.labels?.completed || '') : (config.labels?.inProgress || '');
        const display = row.closest?.('[data-jlms-state-display]');
        if (display) display.dataset.jlmsStateDisplay = completed ? 'success' : 'active';
      }
    }
  }).catch(() => {
    if (!completing && !reconciledCompletion) feedback(config.labels?.error || '', 'error');
  });
  globalThis.__jlmsLessonBegin = {
    enrollment: Number(config.enrollment), lesson: Number(config.lesson), settled: beginReceipt
  };
}
