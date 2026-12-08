/** Install a private, already validated track without another network request. */
export function addLocalCaptions(video, encoded) {
  if (!encoded || typeof video.addTextTrack !== 'function' || typeof VTTCue !== 'function') return false;
  try {
    const captions = JSON.parse(encoded);
    if (typeof captions.language !== 'string' || !Array.isArray(captions.cues) || !captions.cues.length) return false;
    const cues = captions.cues.map(cue => {
      const text = cue.text.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
      return new VTTCue(cue.start_ms / 1000, cue.end_ms / 1000, text);
    });
    const track = video.addTextTrack('captions', captions.language, captions.language);
    track.mode = 'disabled';
    for (const cue of cues) track.addCue(cue);
    return true;
  } catch { return false; }
}

/** Native media element; source URL is an authorised same-origin controller, never a file path. */
export async function create(container, descriptor, emit, signal) {
  signal?.throwIfAborted();
  const url = new URL(descriptor.options.url, location.href);
  if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) throw new Error('media origin');
  const video = document.createElement('video'); video.controls = true; video.autoplay = false;
  video.preload = 'metadata'; video.playsInline = true; video.setAttribute('aria-label', container.dataset.title);
  video.setAttribute('controlsList', 'nodownload');
  const handlers = new Map(); let rejectReady, timer, destroyed = false;
  const destroy = () => {
    if (destroyed) return; destroyed = true;
    clearTimeout(timer); signal?.removeEventListener('abort', abort);
    for (const [event, handler] of handlers) video.removeEventListener(event, handler);
    video.pause(); video.removeAttribute('src'); video.load(); video.remove();
  };
  const abort = () => { destroy(); rejectReady?.(new DOMException('Playback cancelled', 'AbortError')); };
  signal?.addEventListener('abort', abort, {once:true});
  for (const event of ['play','pause','ended','seeking','seeked','waiting','stalled','ratechange','error']) {
    const handler = () => {
      emit(['waiting','stalled'].includes(event) ? 'buffering' : event);
      if (event === 'error') { destroy(); rejectReady?.(new Error('media unavailable')); }
    };
    handlers.set(event,handler); video.addEventListener(event,handler);
  }
  const ready = new Promise((resolve,reject) => {
    rejectReady = reject;
    const loaded = () => { clearTimeout(timer); resolve(); };
    handlers.set('loadedmetadata',loaded); video.addEventListener('loadedmetadata',loaded);
    const failed = () => { destroy(); reject(new Error('media unavailable')); };
    handlers.set('abort',failed); video.addEventListener('abort',failed);
    timer=setTimeout(()=>{destroy();reject(new Error('media timeout'));},30000);
  });
  addLocalCaptions(video, descriptor.options.local_captions);
  container.append(video); video.src = url.href;
  await ready; signal?.throwIfAborted();
  return {
    textTracks: async () => Array.from(video.textTracks || []).map((track, id) => ({id: String(id), language: track.language || '', label: track.label || '', kind: track.kind, active: track.mode === 'showing'}))
      .filter(track => ['subtitles', 'captions'].includes(track.kind)),
    setTextTrack: async id => {
      for (let index = 0; index < (video.textTracks?.length || 0); index++) {
        const track = video.textTracks[index];
        if (['subtitles', 'captions'].includes(track.kind)) track.mode = String(index) === String(id) ? 'showing' : 'disabled';
      }
      return id;
    },
    playbackRates: async () => ('playbackRate' in video ? [0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] : [1]),
    setPlaybackRate: async rate => { video.playbackRate = rate; return video.playbackRate; },
    sample: async () => ({position_ms:Math.round(video.currentTime*1000),duration_ms:Math.round(video.duration*1000),
      rate_milli:Math.round(video.playbackRate*1000),playing:!video.paused && !video.ended}),
    pause:()=>video.pause(), seek:ms=>{video.currentTime=ms/1000;}, destroy
  };
}
