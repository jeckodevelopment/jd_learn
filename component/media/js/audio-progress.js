const config = globalThis.Joomla?.getOptions?.('com_jlms.audio');
const player = document.querySelector('#jlms-audio-player');

if (config && player) {
  const status = document.querySelector('#jlms-audio-progress-status');
  const unavailable = document.querySelector('#jlms-audio-unavailable');
  let mediaFailed = false;
  const reportFailure = () => {
    mediaFailed = true;
    if (unavailable) unavailable.hidden = false;
  };
  // Media source errors do not bubble; capture covers both source and player.
  player.addEventListener('error', reportFailure, true);
  if (player.error || player.networkState === 3) reportFailure();
  const recoverAvailability = () => {
    // HAVE_FUTURE_DATA is sufficient to play; loadedmetadata alone is not.
    if (player.error || player.networkState === 3 || player.readyState < 3) return;
    mediaFailed = false;
    if (unavailable) unavailable.hidden = true;
  };
  for (const event of ['canplay', 'playing']) player.addEventListener(event, recoverAvailability);
  let queued = null;
  let lastSent = Number(config.resumeMs || 0);
  let request = null;
  let timer = 0;

  const position = () => Math.max(0, Math.floor(player.currentTime * 1000));
  let feedbackTimer = 0;
  let feedbackState = 'idle';
  const setStatus = key => {
    if (!status) return;
    if (feedbackTimer) window.clearTimeout(feedbackTimer);
    feedbackTimer = 0;
    feedbackState = key;
    if (status.dataset) status.dataset.state = key;
    status.textContent = config.labels?.[key] || '';
    status.setAttribute?.('role', key === 'error' ? 'alert' : 'status');
    status.setAttribute?.('aria-live', key === 'error' ? 'assertive' : 'polite');
    if (key === 'saved') {
      feedbackTimer = window.setTimeout(() => {
        if (feedbackState === 'saved') {
          status.textContent = '';
          feedbackState = 'idle';
          if (status.dataset) status.dataset.state = 'idle';
        }
      }, 5000);
    }
  };
  const wait = ms => new Promise(resolve => globalThis.setTimeout(resolve, ms));
  const retryable = error => !error.status || error.status === 408 || error.status === 429 || error.status >= 500;

  const send = async (value, keepalive, attempt = 0) => {
    const body = new URLSearchParams({ enrollment_id: String(config.enrollment), lesson_id: String(config.lesson),
      position_ms: String(value), [config.token]: '1' });
    try {
      const response = await fetch(config.url, { method: 'POST', body, credentials: 'same-origin', cache: 'no-store',
        keepalive, headers: { Accept: 'application/json' } });
      let result;
      try { result = await response.json(); } catch { throw new Error('invalid-response'); }
      if (!response.ok || result.success !== true) {
        const error = new Error('audio-progress');
        error.status = response.status;
        throw error;
      }
      lastSent = value;
      setStatus('saved');
    } catch (error) {
      if (!keepalive && attempt === 0 && retryable(error)) {
        await wait(500);
        return send(value, keepalive, 1);
      }
      // Retain the failed point for the next player event, but don't create a retry loop.
      if (queued === null) queued = value;
      setStatus('error');
    }
  };

  const flush = keepalive => {
    if (request || queued === null) return request;
    const value = queued;
    queued = null;
    if (value === lastSent) return;
    // Keep a previous error visible until the server actually confirms a save.
    if (feedbackState !== 'error') setStatus('saving');
    request = send(value, keepalive).finally(() => {
      request = null;
      if (queued !== null && queued !== value) void flush(keepalive);
    });
    return request;
  };

  const canSave = () => !mediaFailed && player.readyState > 0;
  const queue = () => {
    if (!canSave()) return;
    queued = position();
    void flush(false);
  };
  player.addEventListener('loadedmetadata', () => {
    const saved = Number(config.resumeMs || player.dataset.resumeMs || 0) / 1000;
    if (Number.isFinite(saved) && saved > 0 && (!Number.isFinite(player.duration) || saved < player.duration)) {
      try { player.currentTime = saved; } catch { /* Wait for the browser's seekable range. */ }
    }
  }, { once: true });
  player.addEventListener('timeupdate', () => {
    if (!timer) timer = window.setTimeout(() => { timer = 0; queue(); }, 12000);
  });
  for (const event of ['pause', 'seeked', 'ended']) player.addEventListener(event, queue);
  window.addEventListener('pagehide', () => {
    if (timer) { window.clearTimeout(timer); timer = 0; }
    if (!canSave()) return;
    queued = position();
    void flush(true);
  });
}
