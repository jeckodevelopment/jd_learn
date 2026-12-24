/** Local adapter modules contain no remote requests until create() after consent + server grant. */
const providerErrors = new Set([
  'youtube_csp', 'youtube_sdk', 'youtube_referrer', 'youtube_embed',
  'youtube_invalid', 'youtube_playback', 'youtube_missing', 'youtube_timeout',
  'vimeo_sdk', 'vimeo_timeout', 'vimeo_restricted', 'vimeo_password', 'vimeo_playback',
  'cloudflare_sdk', 'cloudflare_timeout', 'cloudflare_playback',
]);

// Keep scheduled intervals inside the configured 15–30 s envelope, including its edges.
export function videoSaveDelay(seconds, random = Math.random()) {
  const centre = 1000 * (Number.isInteger(seconds) ? Math.min(30, Math.max(15, seconds)) : 20);
  const low = Math.max(15000, centre - 2000), high = Math.min(30000, centre + 2000);
  return Math.round(low + (high - low) * random);
}

const batchLimit = 80;
const extraSaveGap = 1000;
const youtubeBufferLimit = 15000;

export class VideoLesson {
  constructor(config, root, transport = (...args) => globalThis.fetch(...args), importer = path => import(path)) {
    this.config = config; this.root = root; this.transport = transport; this.importer = importer;
    this.queue = []; this.pending = null; this.id = 0; this.sequence = 1; this.stopped = true; this.tracking = true;
    this.chain = Promise.resolve(); this.generation = 0;
    this.retryCount = 0; this.retryAt = 0; this.lastSaveAt = -Infinity; this.extraSave = false;
    this.status = root.querySelector('#jlms-player-status');
    this.externalHelp = root.querySelector('#jlms-video-external-help');
    this.preferences = root.querySelector('#jlms-video-consent-preferences');
    this.startupRetry = root.querySelector('#jlms-video-startup-retry');
    this.assistance = root.querySelector('#jlms-video-external-assistance');
    this.openPreferences = async () => {
      try {
        await window.JlmsConsent.openPreferences(this.config.provider);
      } catch {
        if (this.assistance && this.externalHelp && !this.externalHelp.hidden) this.assistance.hidden = false;
      }
    };
    this.retryStartup = () => window.location.reload();
    this.preferences?.addEventListener('click', this.openPreferences);
    this.startupRetry?.addEventListener('click', this.retryStartup);
    this.poster = root.querySelector('#jlms-video-poster');
    this.youtubeFinish = root.querySelector('#jlms-youtube-finish');
    this.youtubeEnded = false;
    this.youtubeBufferTimer = null;
    this.youtubeBufferWarning = false;
    this.durationMismatch = false;
    this.youtubeRetry = null;
    this.rateSelect = root.querySelector('#jlms-video-speed');
    this.languageSelect = root.querySelector('#jlms-video-language');
    this.onRateChange = () => this.changePlaybackRate();
    this.onLanguageChange = () => this.changeCaptionLanguage();
    this.rateSelect?.addEventListener('change', this.onRateChange);
    this.languageSelect?.addEventListener('change', this.onLanguageChange);
    this.onConsent = () => {
      if (this.allowed()) this.start();
      else { this.stop(true); this.message(this.config.policy === 'click' ? 'policy' : 'consent'); }
    };
    this.onPageShow = event => { if (event.persisted) this.start(); };
    this.onVisibility = () => { if (document.hidden) { this.clearYoutubeBufferWarning(); this.player?.pause(); if (!this.config.preview && this.tracking) this.record('pause').then(() => this.flushExtra()); } };
    this.onPageHide = () => { this.player?.pause(); if (!this.config.preview && this.tracking) this.flush(true); this.stop(false); };
    this.onOffline = () => { this.player?.pause(); this.message('offline'); };
    window.addEventListener('jlms:consent-changed', this.onConsent);
    window.addEventListener('pagehide', this.onPageHide);
    window.addEventListener('pageshow', this.onPageShow);
    window.addEventListener('offline', this.onOffline);
    document.addEventListener('visibilitychange', this.onVisibility);
  }
  handleAdapterEvent(event, reason) {
    if (this.config.provider === 'youtube') this.observeYoutubeBuffering(event);
    if (event === 'error') {
      this.message('startup_provider');
      this.stop(false);
      return;
    }
    if (this.config.provider === 'youtube') {
      if (event === 'play') {
        this.youtubeEnded = false;
        if (this.youtubeFinish) this.youtubeFinish.hidden = true;
      } else if (event === 'ended') this.youtubeEnded = true;
    }
    if (this.tracking) this.record(event).then(() => {
      if (['pause', 'ended'].includes(event)) this.flushExtra();
    });
  }
  observeYoutubeBuffering(event) {
    if (['play', 'pause', 'ended', 'error'].includes(event)) {
      this.clearYoutubeBufferWarning();
      return;
    }
    if (event !== 'buffering' || this.stopped || document.hidden || !this.config.labels?.youtube_stalled
      || this.youtubeBufferTimer !== null || this.youtubeBufferWarning) return;
    this.youtubeBufferTimer = setTimeout(() => {
      this.youtubeBufferTimer = null;
      if (this.stopped || document.hidden || !this.allowed() || !this.status) return;
      this.youtubeBufferWarning = true;
      this.message('youtube_stalled');
      // Keep native controls intact. Reload only on an explicit learner action.
      if (this.config.labels.youtube_retry && typeof this.status.after === 'function') {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-outline-primary';
        button.textContent = this.config.labels.youtube_retry;
        button.addEventListener('click', () => globalThis.location.reload());
        this.status.after(button);
        this.youtubeRetry = button;
      }
    }, youtubeBufferLimit);
  }
  clearYoutubeBufferWarning() {
    clearTimeout(this.youtubeBufferTimer);
    this.youtubeBufferTimer = null;
    if (this.youtubeBufferWarning && this.status?.textContent === this.config.labels.youtube_stalled) {
      this.status.textContent = this.durationMismatch ? this.config.labels.duration || this.config.labels.error : '';
    }
    this.youtubeBufferWarning = false;
    this.youtubeRetry?.remove();
    this.youtubeRetry = null;
  }
  allowed() {
    if (this.config.provider === 'html5' || this.config.policy === 'embed') return true;
    if (this.config.policy !== 'site_consent') return false;
    try {
      return window.JlmsConsent?.isAllowed?.(this.config.provider) === true;
    } catch { return false; }
  }
  message(key) {
    if (!this.status) return;
    if (this.externalHelp) {
      const consent = key === 'consent';
      const startupFailure = ['startup_request', 'startup_module', 'startup_provider'].includes(key);
      let hasPreferences = false;
      try { hasPreferences = consent && typeof window.JlmsConsent?.openPreferences === 'function'; } catch { /* Optional site hook. */ }
      this.externalHelp.hidden = !(consent || startupFailure || key === 'policy');
      if (this.preferences) this.preferences.hidden = !hasPreferences;
      if (this.startupRetry) this.startupRetry.hidden = !startupFailure;
      if (this.assistance) this.assistance.hidden = hasPreferences || startupFailure || this.externalHelp.hidden;
    }
    // Routine playback and successful autosaves must not announce technical state.
    if (['ready', 'saved', 'saving'].includes(key)) {
      if (this.youtubeBufferWarning || this.durationMismatch) return;
      if (!this.status.textContent || key !== 'saving') this.status.textContent = '';
      return;
    }
    this.status.textContent = this.config.labels[key] || this.config.labels.error;
  }
  async configurePlaybackSpeed(player) {
    const control = this.root.querySelector('#jlms-video-speed-control');
    const select = this.rateSelect;
    if (!control || !select || typeof player.playbackRates !== 'function' || typeof player.setPlaybackRate !== 'function') return;
    try {
      const rates = [...new Set((await player.playbackRates()).map(Number)
        .filter(rate => Number.isFinite(rate) && rate >= 0.5 && rate <= 2))].sort((a, b) => a - b);
      if (rates.length < 2 || !rates.includes(1)) { control.hidden = true; return; }
      for (const option of select.options) option.hidden = !rates.includes(Number(option.value));
      let rate = this.currentRate ?? 1;
      if (!this.ratePreferenceLoaded) {
        this.ratePreferenceLoaded = true;
        try {
          const saved = Number(globalThis.localStorage?.getItem('jdlearn.video.speed.v1'));
          if (rates.includes(saved)) rate = saved;
        } catch { /* Playback remains available when browser storage is disabled. */ }
      }
      if (!rates.includes(rate)) rate = 1;
      try {
        if (rate !== 1) {
          const applied = Number(await player.setPlaybackRate(rate));
          if (!Number.isFinite(applied) || Math.abs(applied - rate) > 0.001) rate = 1;
        }
      } catch { rate = 1; }
      this.currentRate = rate;
      select.value = String(rate);
      control.hidden = false;
    } catch {
      control.hidden = true;
    }
  }
  async changePlaybackRate() {
    if (!this.player || !this.rateSelect || typeof this.player.setPlaybackRate !== 'function') return;
    const previous = this.currentRate ?? 1, requested = Number(this.rateSelect.value);
    try {
      const applied = Number(await this.player.setPlaybackRate(requested));
      if (!Number.isFinite(applied) || Math.abs(applied - requested) > 0.001) throw new Error('unsupported');
      this.currentRate = applied;
      try { globalThis.localStorage?.setItem('jdlearn.video.speed.v1', String(applied)); } catch { /* Optional preference. */ }
      await this.record('ratechange');
    } catch {
      this.rateSelect.value = String(previous);
      this.message('rate_unavailable');
    }
  }
  async configureCaptionLanguage(player) {
    const control = this.root.querySelector('#jlms-video-language-control');
    const select = this.languageSelect;
    if (!control || !select || typeof player.textTracks !== 'function' || typeof player.setTextTrack !== 'function') return;
    try {
      const tracks = (await player.textTracks()).filter(track => track && typeof track.language === 'string' && track.language.trim());
      if (!tracks.length) { control.hidden = true; return; }
      const byLanguage = new Map();
      for (const track of tracks) {
        const language = track.language.trim().toLowerCase();
        if (!byLanguage.has(language)) byLanguage.set(language, track);
      }
      let saved = '';
      try { saved = globalThis.localStorage?.getItem('jdlearn.video.language.v1')?.toLowerCase() || ''; } catch { /* Optional preference. */ }
      const selected = saved && (byLanguage.has(saved) ? saved : [...byLanguage.keys()].find(language => language.split('-')[0] === saved.split('-')[0]))
        || [...byLanguage].find(([, track]) => track.active)?.[0] || '';
      select.replaceChildren();
      const off = document.createElement('option'); off.value = ''; off.textContent = this.config.labels.captions_off || this.config.labels.error; select.append(off);
      for (const [language, track] of byLanguage) {
        const option = document.createElement('option'); option.value = language;
        option.textContent = track.label || language; select.append(option);
      }
      if (selected && selected !== [...byLanguage].find(([, track]) => track.active)?.[0]) await player.setTextTrack(byLanguage.get(selected).id);
      select.value = selected;
      control.hidden = false;
    } catch { control.hidden = true; }
  }
  async changeCaptionLanguage() {
    if (!this.player || !this.languageSelect || typeof this.player.setTextTrack !== 'function') return;
    const language = this.languageSelect.value;
    try {
      const tracks = await this.player.textTracks();
      const track = tracks.find(item => item.language.trim().toLowerCase() === language);
      await this.player.setTextTrack(track?.id ?? '');
      try {
        if (language) globalThis.localStorage?.setItem('jdlearn.video.language.v1', language);
        else globalThis.localStorage?.removeItem('jdlearn.video.language.v1');
      } catch { /* Optional browser preference. */ }
    } catch { this.message('captions_unavailable'); }
  }
  async request(task, values, keepalive = false) {
    if (this.config.preview) {
      const body = new URLSearchParams({course_id: this.config.course, version_id: this.config.version,
        lesson_id: this.config.lesson, [this.config.token]: '1'});
      const response = await this.transport(this.config.previewUrl, {method: 'POST', body,
        credentials: 'same-origin', cache: 'no-store', keepalive, headers: {'Accept': 'application/json'}});
      const json = await response.json();
      if (!response.ok || json.success !== true) {
        const reason = response.status === 422 && json?.data?.code === 'COM_JLMS_VIDEO_FILE_MISSING'
          ? 'preview_source_missing' : 'request';
        const error = new Error(reason); error.status = response.status; throw error;
      }
      return json.data;
    }
    const body = new URLSearchParams({...values, enrollment_id: this.config.enrollment,
      lesson_id: this.config.lesson, [this.config.token]: '1'});
    const response = await this.transport(this.config.urls[task], {method: 'POST', body,
      credentials: 'same-origin', cache: 'no-store', keepalive, headers: {'Accept': 'application/json'}});
    if (response.redirected) { const error = new Error('request'); error.status = 401; throw error; }
    let json;
    try { json = await response.json(); }
    catch (error) {
      if (!response.ok) error.status = response.status;
      throw error;
    }
    if (!response.ok || json?.success !== true) {
      const error = new Error('request'); error.status = response.status; throw error;
    }
    return json.data;
  }
  async start() {
    if (!this.stopped || this.starting) return;
    if (!this.allowed()) { this.message(this.config.policy === 'site_consent' ? 'consent' : 'policy'); return; }
    const generation = ++this.generation; this.starting = true;
    this.durationMismatch = false;
    this.telemetryGap = false;
    let failure = 'startup_request';
    this.message('loading');
    this.youtubeEnded = false;
    if (this.youtubeFinish) this.youtubeFinish.hidden = true;
    try {
      // lesson.begin and video.playback both write the enrollment/progress rows.
      // Wait for the bounded, idempotent start receipt to settle before opening
      // the video transaction; failure remains visible in the lesson UI.
      const receipt = globalThis.__jlmsLessonBegin;
      if (!this.config.preview && receipt && Number(receipt.enrollment) === Number(this.config.enrollment)
        && Number(receipt.lesson) === Number(this.config.lesson)) {
        await receipt.settled;
      }
      if (generation !== this.generation || !this.allowed()) return;
      const grant = await this.request('playback', {consent: '1'});
      if (!this.allowed() || generation !== this.generation) { if (!this.config.preview && grant.session_id) await this.request('close', {session_id: grant.session_id}); return; }
      // The PHP registry validates keys; Joomla plugins provide this conventional module path.
      if (grant.provider !== this.config.provider || !/^[a-z][a-z0-9_]{1,63}$/.test(grant.provider)) throw new Error('provider');
      this.tracking = !this.config.preview && grant.tracking !== false;
      this.session = this.tracking ? grant : null; this.sequence = 1; this.id = 0; this.queue = []; this.pending = null;
      this.retryCount = 0; this.retryAt = 0; this.lastSaveAt = -Infinity; this.extraSave = false;
      this.started = performance.now(); this.previous = null; this.aborter = new AbortController();
      failure = 'startup_module';
      const moduleUrl = new URL(`../../plg_jlmsvideo_${grant.provider}/js/player.js`, import.meta.url);
      moduleUrl.search = new URL(import.meta.url).search;
      const adapter = await this.importer(moduleUrl.href);
      if (!this.allowed() || generation !== this.generation) { if (!this.config.preview && grant.session_id) await this.request('close', {session_id: grant.session_id}); return; }
      this.adapter = adapter; this.stopped = false;
      failure = 'startup_provider';
      const player = await adapter.create(this.root.querySelector('#jlms-player'), grant, (event, reason) => this.handleAdapterEvent(event, reason), this.aborter.signal);
      if (this.stopped || generation !== this.generation || !this.allowed()) { await player.destroy(); return; }
      this.player = player;
      if (this.poster && this.config.provider === 'html5') {
        const media = this.root.querySelector('#jlms-player').querySelector?.('video');
        if (media) media.poster = this.poster.src;
      }
      await this.configurePlaybackSpeed(player);
      await this.configureCaptionLanguage(player);
      // A completed lesson can always be rewatched from the beginning without
      // resetting its completion record or launching an end-of-video seek.
      if (this.tracking && !grant.lesson_completed && grant.resume_ms) await player.seek(grant.resume_ms);
      if (this.tracking) await this.record('seeked');
      if (this.stopped || generation !== this.generation) return;
      if (this.tracking) { this.sampler = setInterval(() => this.record('position'), 1000); this.schedule(); this.scheduleRenew(); }
      if (this.poster) this.poster.hidden = true;
      this.message('ready');
    } catch (error) {
      if (generation === this.generation) {
        this.message(this.config.preview && error.status === 422 && error.message === 'preview_source_missing'
          ? 'source_missing' : error.status === 401 || error.status === 403 || error.status === 404
            ? 'denied' : providerErrors.has(error.message) ? 'startup_provider' : failure);
        await this.stop(false);
      }
    }
    finally { this.starting = false; }
  }
  record(type) {
    if (!this.tracking) return Promise.resolve();
    this.chain = this.chain.then(async () => {
      if (this.stopped || this.replacing || !this.player) return;
      const sample = await this.player.sample();
      if (this.stopped) return;
      // YouTube returns zero until metadata loads, which can require the first play.
      if (this.config.provider === 'youtube' && sample.duration_ms === 0) return;
      if (!Number.isInteger(sample.duration_ms) || sample.duration_ms < 1000 || sample.duration_ms > 28800000
        || Math.abs(sample.duration_ms - this.session.duration_ms) > Math.max(2000, Math.min(5000, Math.ceil(this.session.duration_ms / 100)))) {
        // Playback has already been authorised. Suspend credit, not the player.
        // Leave the last valid duration and queued observations available for saving.
        if (!this.durationMismatch && !this.youtubeBufferWarning) this.message('duration');
        this.durationMismatch = true;
        this.previous = null;
        return;
      }
      // Some SDKs temporarily report a non-numeric playhead during a seek.
      // Do not serialize NaN as null or grant coverage across the unobserved gap.
      if (!Number.isInteger(sample.position_ms)
        || ![250, 500, 750, 1000, 1250, 1500, 1750, 2000].includes(sample.rate_milli)
        || typeof sample.playing !== 'boolean') {
        this.telemetryGap = true;
        this.previous = null;
        return;
      }
      if (this.durationMismatch || this.telemetryGap) {
        this.durationMismatch = false;
        this.telemetryGap = true;
        if (this.status?.textContent === this.config.labels.duration) this.message('ready');
        // A fresh anchor prevents credit for the interval we could not validate.
        type = 'seeked';
      }
      this.duration = sample.duration_ms;
      if (type === 'ratechange' && this.rateSelect) this.rateSelect.value = String(sample.rate_milli / 1000);
      if (type === 'position' && !sample.playing && !this.previous?.playing) return;
      const now = Math.round(performance.now() - this.started);
      // SDKs differ in seek notifications: discontinuities also reset the server anchor.
      if (this.previous && type === 'position' && Math.abs(sample.position_ms - this.previous.position_ms
        - (now - this.previous.client_ms) * this.previous.rate_milli / 1000) > 500) type = 'seeked';
      const event = {id: ++this.id, type, position_ms: Math.max(0, Math.min(sample.duration_ms, sample.position_ms)),
        client_ms: now, rate_milli: sample.rate_milli, playing: sample.playing};
      if (this.queue.length >= batchLimit) {
        if (sample.playing) this.player.pause();
        this.message('offline'); return;
      }
      this.queue.push(event); this.previous = event; this.telemetryGap = false;
    }).catch(() => { this.message('error'); this.stop(false); });
    return this.chain;
  }
  schedule() {
    clearTimeout(this.timer);
    if (this.stopped || !this.session) return;
    const now = performance.now();
    const delay = this.pending && this.retryCount ? Math.max(this.retryAt, this.lastSaveAt + extraSaveGap) - now
      : this.extraSave ? this.lastSaveAt + extraSaveGap - now : videoSaveDelay(this.config.saveIntervalSeconds);
    this.timer = setTimeout(() => this.flush(), Math.max(0, delay));
  }
  flushExtra() {
    if (this.stopped || !this.queue.length) return;
    this.extraSave = true;
    return this.flush();
  }
  async flush(keepalive = false) {
    if (this.saving || !this.session) return;
    const now = performance.now();
    // On page exit there is no later debounce tick. Still respect backoff and the in-flight lock.
    if ((!this.pending && !this.queue.length) || now < this.retryAt
      || (!keepalive && this.extraSave && now < this.lastSaveAt + extraSaveGap)) { this.schedule(); return; }
    clearTimeout(this.timer);
    this.saving = true; this.lastSaveAt = now;
    const session = this.session;
    this.message('saving');
    if (!this.pending) {
      this.extraSave = false;
      this.pending = {session_id: session.session_id, source_revision: session.source_revision,
        sequence: this.sequence, duration_ms: this.duration, events_json: JSON.stringify(this.queue.splice(0, batchLimit))};
    }
    try {
      const result = await this.request('save', this.pending, keepalive);
      if (this.session !== session) return;
      if (result?.next_sequence !== this.sequence + 1) throw new Error('Video acknowledgement incomplete');
      this.sequence = result.next_sequence; this.pending = null; this.retryAt = 0; this.retryCount = 0;
      this.message(result.lesson_completed ? 'completed' : 'saved');
      // Only show a JD Learn call to action after the server confirms
      // completion of the ended YouTube lesson. It sits below the iframe,
      // never hides, masks or intercepts YouTube controls and links.
      if (this.config.provider === 'youtube' && this.youtubeEnded && result.lesson_completed
        && this.youtubeFinish) this.youtubeFinish.hidden = false;
      this.renderConfirmedProgress(result);
    } catch (error) {
      if (this.session !== session) return;
      if (error.status && error.status !== 429 && error.status < 500) {
        this.session = null; this.pending = null; this.queue = [];
        this.message(error.status === 409 ? 'conflict' : [401, 403, 404].includes(error.status) ? 'denied' : 'error');
        await this.stop(false);
      } else {
        const backoff = Math.min(24000, 2000 * 2 ** Math.min(this.retryCount, 4));
        this.retryCount = Math.min(5, this.retryCount + 1);
        this.retryAt = performance.now() + backoff * (1 + Math.random() / 4);
        this.player?.pause(); this.message('offline');
      }
    } finally { this.saving = false; this.schedule(); }
  }
  renderConfirmedProgress(result) {
    // The acknowledged percentage comes from the enrollment, not client-side playback.
    const percent = result.course_percent;
    const meter = document.getElementById('jlms-progress-meter');
    if (meter && Number.isInteger(percent) && percent >= 0 && percent <= 100) {
      const shown = `${percent}%`;
      meter.value = percent;
      meter.textContent = shown;
      const label = meter.labels?.[0];
      const value = label?.querySelector('[data-jlms-course-progress-percent]');
      if (value) value.textContent = shown;
      // Preserve marked-up legacy labels; change only the suffix of a plain label.
      else if (label?.childElementCount === 0) {
        label.textContent = label.textContent.replace(/\d{1,3}%\s*$/, shown);
      }
    }
    const lesson = Number(this.config.lesson);
    const completed = this.config.labels?.lesson_completed;
    if (result.lesson_completed === true && Number.isSafeInteger(lesson) && lesson > 0 && completed) {
      const state = document.querySelector?.(`[data-jlms-lesson-state="${lesson}"]`);
      if (state) {
        state.textContent = completed;
        const display = state.closest('[data-jlms-state-display]');
        if (display) display.dataset.jlmsStateDisplay = 'success';
      }
    }
  }
  scheduleRenew(delay) {
    clearTimeout(this.renewTimer);
    const seconds = delay ?? this.session?.options?.renew_after_seconds;
    if (!this.stopped && Number.isFinite(seconds) && seconds > 0) this.renewTimer = setTimeout(() => this.renew(), seconds * 1000);
  }
  async renew() {
    if (this.stopped || this.renewing) return;
    if (!this.allowed()) { await this.stop(true); return; }
    this.renewing = true; const generation = this.generation;
    try {
      this.player?.pause(); await this.record('pause'); await this.flush();
      if (this.pending || this.saving || this.queue.length) { this.scheduleRenew(5); return; }
      const grant = await this.request('renew', {session_id:this.session.session_id,
        source_revision:this.session.source_revision,consent:'1'});
      if (this.stopped || generation !== this.generation || !this.allowed()) return;
      const sample = await this.player.sample(); this.replacing = true;
      await this.player.destroy(); this.player = null;
      const player = await this.adapter.create(this.root.querySelector('#jlms-player'), grant, (event, reason) => this.handleAdapterEvent(event, reason),this.aborter.signal);
      if (this.stopped || generation !== this.generation || !this.allowed()) { await player.destroy(); return; }
      this.player = player; this.previous = null; this.session.options = grant.options;
      await this.configurePlaybackSpeed(player);
      await player.seek(sample.position_ms); this.replacing = false;
      await this.record('seeked'); this.message('renewed'); this.scheduleRenew();
    } catch (error) {
      if (error.status && error.status < 500 && error.status !== 429) {
        this.message(error.status === 409 ? 'conflict' : [401, 403, 404].includes(error.status) ? 'denied' : 'error');
        await this.stop(false);
      }
      else { this.message('offline'); this.scheduleRenew(5); }
    } finally { this.renewing = false; this.replacing = false; }
  }
  async stop(save) {
    ++this.generation; this.stopped = true; this.aborter?.abort();
    this.clearYoutubeBufferWarning();
    this.youtubeEnded = false;
    if (this.youtubeFinish) this.youtubeFinish.hidden = true;
    clearInterval(this.sampler); clearTimeout(this.timer); clearTimeout(this.renewTimer);
    const player = this.player; this.player = null;
    try { await player?.destroy(); } catch { /* Teardown must continue. */ }
    this.root.querySelector('#jlms-player').replaceChildren();
    if (this.poster) this.poster.hidden = false;
    this.tracking = false;
    const rateControl = this.root.querySelector('#jlms-video-speed-control');
    if (rateControl) rateControl.hidden = true;
    // On explicit stop save already observed samples, then expire the server session.
    if (save && !this.saving && this.session) {
      await this.flush();
      if (!this.pending) { try { await this.request('close', {session_id: this.session.session_id}); } catch {} }
    }
  }
  async destroy() {
    await this.stop(true);
    this.rateSelect?.removeEventListener('change', this.onRateChange);
    this.preferences?.removeEventListener('click', this.openPreferences);
    this.startupRetry?.removeEventListener('click', this.retryStartup);
    this.languageSelect?.removeEventListener('change', this.onLanguageChange);
    window.removeEventListener('jlms:consent-changed', this.onConsent);
    window.removeEventListener('pagehide', this.onPageHide);
    window.removeEventListener('pageshow', this.onPageShow);
    window.removeEventListener('offline', this.onOffline);
    document.removeEventListener('visibilitychange', this.onVisibility);
  }
}
if (typeof document !== 'undefined') {
  const config = globalThis.Joomla?.getOptions('com_jlms.video');
  const root = document.getElementById('jlms-video-region');
  if (config && root) new VideoLesson(config, root).start();
}
