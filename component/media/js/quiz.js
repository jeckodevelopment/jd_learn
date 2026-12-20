/** Preserve authoritative HTTP denials even when Joomla returns an HTML error or login page. */
async function quizResponse(response) {
    if (response.redirected) {
        const error = new Error('Quiz authorization unavailable'); error.status = 401; throw error;
    }
    let result;
    try { result = await response.json(); }
    catch (cause) {
        if (response.ok) throw cause; // An unreadable successful response is an uncertain acknowledgement.
        const error = new Error('Quiz request failed'); error.status = response.status; throw error;
    }
    if (!response.ok || result?.error) {
        const error = new Error(result?.message || 'Quiz request failed'); error.status = response.status;
        error.code = result?.data?.code; throw error;
    }
    if (!result?.data?.attempt) throw new Error('Quiz acknowledgement incomplete');
    return result.data;
}

/** Serialised mutations retain their UUID and exact body across network retries. No answer keys or local storage. */
export class QuizTransport {
    constructor(urls, common, request = globalThis.fetch.bind(globalThis), pause = ms => new Promise(r => setTimeout(r, ms))) {
        this.urls = urls; this.common = common; this.request = request; this.pause = pause;
    }
    async send(operation, payload) {
        const body = new URLSearchParams({...this.common, ...payload}).toString();
        for (let retry = 0; ; retry++) {
            let response;
            try { response = await this.request(this.urls[operation], {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'}, body}); }
            catch (error) { if (retry >= 3) throw error; await this.pause(Math.min(8000, 1000 * 2 ** retry)); continue; }
            try { return await quizResponse(response); }
            catch (error) {
                if (retry >= 3 || (error.status !== undefined && error.status < 500)) throw error;
                await this.pause(Math.min(8000, 1000 * 2 ** retry));
            }
        }
    }
}

/** Accessible hints only; server deadlines remain authoritative. */
export function quizWarning(left, previous, total) {
    if (left === null || left <= 0) return null;
    if (left <= 60 && previous > 60) return 'one_minute';
    if (total >= 300 && left <= 300 && previous > 300) return 'five_minutes';
    return null;
}

// Keep the 20 s average without synchronizing quiz tabs opened together.
export function quizSaveDelay(random = Math.random()) {
    return Math.round(18000 + random * 4000);
}

/** The browser owns the generic beforeunload prompt; never put answers in storage or URLs. */
export function quizExitRisk(state, currentAnswers, acknowledgedAnswers, busy, pending) {
    return state === 'open' && (currentAnswers !== acknowledgedAnswers || busy || pending !== null);
}

export function initialiseQuiz(options, document = globalThis.document, location = globalThis.location) {
    const root = document.getElementById('jlms-quiz'); if (!root) return;
    const form = document.getElementById('jlms-quiz-form'), status = document.getElementById('jlms-quiz-status');
    const transport = new QuizTransport(options.urls, {enrollment_id: options.enrollment, lesson_id: options.lesson, [options.token]: 1});
    const uuid = () => globalThis.crypto.randomUUID();
    let attempt = options.attempt, busy = false, halted = false, pending = null, submitted = false, submitQueued = false, navigatingInternally = false;
    let flushQueuedSubmit = () => {};
    let baseline = '', clockStart = performance.now(), serverAnchor = options.server_now;
    let savedAt = Number.isFinite(options.answers_saved_at) ? options.answers_saved_at : null;
    let pollBusy = false, pollAfter = 0, pollBackoff = 1, previousLeft = Infinity;
    const labels = options.labels, clockNow = () => serverAnchor + (performance.now() - clockStart) / 1000;
    const read = () => {
        const answers = {};
        for (const field of form.querySelectorAll('[data-question-id]')) answers[field.dataset.questionId] = [...field.querySelectorAll('input:checked')].map(x => x.value).sort();
        return JSON.stringify(answers);
    };
    baseline = read();
    const formatCount = (label, first, second) => label?.replace('%1$d', String(first)).replace('%2$d', String(second));
    const refreshSummary = () => {
        const answers = JSON.parse(read());
        const values = Object.values(answers);
        for (const jump of form.querySelectorAll('[data-jlms-quiz-jump]')) {
            const answered = (answers[jump.dataset.jlmsQuizJump] ?? []).length > 0;
            const state = jump.querySelector('[data-jlms-quiz-jump-state]');
            if (state) state.textContent = answered ? labels.has_answer : labels.no_answer;
            jump.setAttribute('data-jlms-answered', answered ? '1' : '0');
        }
        const total = values.length, answered = values.filter(value => value.length > 0).length;
        const summary = document.getElementById('jlms-quiz-answered');
        const unanswered = document.getElementById('jlms-quiz-unanswered');
        if (summary) summary.textContent = formatCount(labels.answer_summary, answered, total);
        if (unanswered) unanswered.textContent = formatCount(labels.unanswered_summary, total - answered, total);
        return formatCount(labels.answer_summary, answered, total);
    };
    const message = key => {
        if (key === 'saved' && savedAt === null) key = 'unchanged';
        status.textContent = key === 'saved' ? labels.saved + ' ' + new Date(savedAt * 1000).toLocaleTimeString() : labels[key] ?? '';
        if (key === 'unchanged') status.removeAttribute?.('data-jlms-state-display');
        else status.setAttribute?.('data-jlms-state-display', key === 'saved' ? 'success' : key === 'saving' || key === 'dirty' ? 'warning' : 'error');
    };
    const changed = () => {
        refreshSummary();
        if (!halted && labels.dirty && read() !== baseline && !busy) message('dirty');
    };
    form.addEventListener('change', changed);
    for (const jump of form.querySelectorAll('[data-jlms-quiz-jump]')) {
        jump.addEventListener('click', event => {
            const question = document.getElementById('jlms-quiz-question-' + jump.dataset.jlmsQuizJump);
            if (!question) return;
            event.preventDefault();
            question.focus();
            question.scrollIntoView({block: 'start'});
        });
    }
    refreshSummary();
    const fail = error => {
        // An uncertain mutation stays immutable until retried; a confirmed rejection stops this tab.
        if ([400,401,403,404,409,413,422,429].includes(error.status)) {
            halted = true; pending = null; submitQueued = false;
            for (const control of form.querySelectorAll('input, button, select, textarea')) control.disabled = true;
        }
        const frozenClosed = error.status === 409 && error.code === 'COM_JLMS_QUIZ_CLOSED'
            && Number.isFinite(attempt?.window_close_at) && clockNow() >= attempt.window_close_at;
        if (frozenClosed) { message('window_closed'); return; }
        const reason = error.status === 403 ? ({COM_JLMS_LEARNING_WINDOW: 'window',
            COM_JLMS_LESSON_CLOSED: 'lesson_closed', COM_JLMS_LESSON_NOT_YET_AVAILABLE: 'lesson_not_yet',
            COM_JLMS_COURSE_DELIVERY_SUSPENDED: 'delivery_suspended'})[error.code] : null;
        message(reason && labels[reason] ? reason : error.status === 404 && labels.unavailable ? 'unavailable' : [401,403,404].includes(error.status) ? 'access' : error.status === 409 ? 'conflict' : 'error');
    };
    const navigate = url => {
        navigatingInternally = true;
        try { location.assign(url); } catch (error) { navigatingInternally = false; throw error; }
    };
    const reload = () => { const url = new URL(location.href); url.searchParams.delete('attempt_id'); navigate(url.href); };
    const applyTiming = data => {
        const next = data.attempt;
        if (attempt?.deadline !== null && next.deadline !== null && next.deadline > attempt.deadline) {
            previousLeft = Infinity;
            if (document.getElementById('jlms-quiz-warning')) document.getElementById('jlms-quiz-warning').textContent = '';
            if (document.getElementById('jlms-quiz-extension')) document.getElementById('jlms-quiz-extension').textContent = `${labels.extended} ${data.extension_seconds} s`;
        }
        attempt = next; serverAnchor = data.server_now; clockStart = performance.now();
        if (document.getElementById('jlms-quiz-duration')) document.getElementById('jlms-quiz-duration').textContent = String(data.time_seconds);
    };
    const sync = async () => {
        if (pollBusy || halted || clockNow() < pollAfter) return false;
        pollBusy = true;
        try {
            const url = new URL(options.urls.state, location.href);
            const values = {enrollment_id: options.enrollment, lesson_id: options.lesson, attempt_id: attempt.id, compact: '1'};
            let response;
            if (attempt.deadline !== null && clockNow() >= attempt.deadline) {
                // Explicit CSRF-protected settlement; never send unacknowledged answers.
                const body = new URLSearchParams({...values, [options.token]: 1}).toString();
                response = await globalThis.fetch(url, {method:'POST', credentials:'same-origin', cache:'no-store',
                    headers:{'Content-Type':'application/x-www-form-urlencoded;charset=UTF-8'}, body});
            } else {
                for (const [key, value] of Object.entries(values)) url.searchParams.set(key, value);
                response = await globalThis.fetch(url, {credentials:'same-origin', cache:'no-store'});
            }
            const data = await quizResponse(response);
            const next = data.attempt;
            if (next.state !== 'open') {
                halted = true; pending = null; submitQueued = false;
                reload(); return true;
            }
            if (next.id !== attempt.id || next.revision !== attempt.revision) { const error = new Error('Quiz changed'); error.status = 409; throw error; }
            // No answer values or baseline are replaced by a read. Dirty selections remain in the form.
            applyTiming(data); pollBackoff = 1; return true;
        } catch (error) { fail(error); pollBackoff = Math.min(30, pollBackoff * 2); return false; }
        finally { pollAfter = clockNow() + pollBackoff; pollBusy = false; flushQueuedSubmit(); }
    };
    const hasExitRisk = () => quizExitRisk(attempt?.state, read(), baseline, busy, pending);
    const lessonLink = document.getElementById('jlms-quiz-back');
    lessonLink?.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey
            || (lessonLink.target && lessonLink.target !== '_self') || !hasExitRisk()) return;
        event.preventDefault();
        // An ordinary classroom link must not depend on optional browser unload dialogs.
        if (globalThis.confirm(labels.exit_unsaved)) navigate(lessonLink.href);
    });
    globalThis.addEventListener('pageshow', () => { navigatingInternally = false; });
    // Best-effort browser prompt for reload, tab close and other navigation.
    // No unreliable automatic save is attempted while the page is unloading.
    globalThis.addEventListener('beforeunload', event => {
        if (navigatingInternally || !hasExitRisk()) return;
        event.preventDefault();
        event.returnValue = '';
    });
    const save = async (submit = false) => {
        if (busy || pollBusy || halted || !attempt || attempt.state !== 'open') return false;
        busy = true; message('saving');
        try {
            if (pending) {
                const data = await transport.send(pending.operation, pending.payload); baseline = pending.payload.answers_json; pending = null;
                applyTiming(data);
                if (Number.isFinite(data.answers_saved_at)) savedAt = data.answers_saved_at;
                if (attempt.state !== 'open') { reload(); return true; }
            }
            const answers = read();
            if (!submit && answers === baseline) { if (await sync()) message('saved'); return !halted; }
            const payload = {attempt_id: attempt.id, revision: attempt.revision, mutation_id: uuid(), answers_json: answers};
            pending = {operation: submit ? 'submit' : 'save', payload};
            const data = await transport.send(pending.operation, pending.payload); pending = null; baseline = answers; applyTiming(data);
            if (Number.isFinite(data.answers_saved_at)) savedAt = data.answers_saved_at;
            message(!submit && labels.dirty && read() !== baseline ? 'dirty' : 'saved');
            if (submit || attempt.state !== 'open') reload();
            return true;
        } catch (error) { fail(error); return false; }
        finally { busy = false; flushQueuedSubmit(); }
    };
    flushQueuedSubmit = () => {
        if (!submitQueued || busy || pollBusy) return;
        submitQueued = false;
        if (halted || !attempt || attempt.state !== 'open') { submitted = false; return; }
        save(true).then(ok => { if (!ok) submitted = false; });
    };
    form.addEventListener('submit', async event => {
        event.preventDefault(); if (halted || submitted) return;
        const summary = refreshSummary();
        if (!globalThis.confirm(summary ? summary + '\n\n' + labels.confirm : labels.confirm)) return;
        submitted = true;
        if (busy || pollBusy) { submitQueued = true; message('saving'); return; }
        if (!await save(true)) submitted = false;
    });
    document.getElementById('jlms-quiz-save')?.addEventListener('click', () => save());
    // The class remains a compatibility fallback for previously installed overrides.
    const clearButtons = form.querySelectorAll('[data-jlms-quiz-clear]');
    const buttons = clearButtons.length ? clearButtons : form.querySelectorAll('.jlms-quiz-clear');
    for (const button of buttons) button.addEventListener('click', () => {
        const question = button.closest('[data-question-id]');
        if (!question) return;
        for (const input of question.querySelectorAll('input[type="radio"], input[type="checkbox"]')) input.checked = false;
        changed();
    });
    document.getElementById('jlms-quiz-start')?.addEventListener('click', async event => {
        if (busy || halted) return;
        const button = event.currentTarget;
        busy = true; button.disabled = true; message('saving');
        try {
            pending ??= {operation: 'start', payload: {mutation_id: uuid()}};
            await transport.send(pending.operation, pending.payload); pending = null; reload();
        } catch (error) { fail(error); button.disabled = halted; }
        finally { busy = false; }
    });
    if (attempt?.state === 'open') message('saved');
    const tick = globalThis.setInterval(async () => {
        if (halted || !attempt || attempt.state !== 'open') return;
        const left = attempt.deadline === null ? null : Math.max(0, Math.ceil(attempt.deadline - clockNow()));
        const warning = quizWarning(left, previousLeft, (attempt.deadline ?? 0) - (attempt.started_at ?? 0));
        if (warning && document.getElementById('jlms-quiz-warning')) document.getElementById('jlms-quiz-warning').textContent = labels[warning];
        if (left !== null) previousLeft = left;
        const deadline = attempt.deadline === null ? '' : new Date(attempt.deadline * 1000).toISOString().slice(0, 19).replace('T', ' ') + ' UTC';
        document.getElementById('jlms-quiz-timer').textContent = left === null ? '' : `${Math.floor(left / 60)}:${String(left % 60).padStart(2,'0')} · ${labels.deadline ?? ''}: ${deadline}`;
        const frozenClosed = Number.isFinite(attempt.window_close_at) && clockNow() >= attempt.window_close_at;
        if (frozenClosed) {
            for (const control of form.querySelectorAll('input, button, select, textarea')) control.disabled = true;
        }
        if ((left === 0 || frozenClosed) && !busy && !pollBusy && clockNow() >= pollAfter) {
            // Read the authoritative deadline, sending no new answers at local expiry.
            await sync();
        }
    }, 1000);
    const autosave = globalThis.setInterval(() => {
        if (attempt?.state === 'open' && (attempt.deadline === null || clockNow() < attempt.deadline)
            && (!Number.isFinite(attempt.window_close_at) || clockNow() < attempt.window_close_at)) save();
    }, quizSaveDelay());
    globalThis.addEventListener('pagehide', () => { clearInterval(tick); clearInterval(autosave); });
}
if (globalThis.document && globalThis.Joomla) initialiseQuiz(Joomla.getOptions('com_jlms.quiz'));
