export function initClassroomOutline({ documentRef = globalThis.document,
  matchMedia = globalThis.matchMedia?.bind(globalThis),
  ResizeObserverClass = globalThis.ResizeObserver } = {}) {
  const toggle = documentRef?.querySelector('#jlms-classroom-outline-toggle');
  const outline = documentRef?.querySelector('#jlms-classroom-outline');
  const classroom = documentRef?.querySelector('#jlms-classroom');
  if (!toggle || !outline || !classroom) return;

  const mobile = matchMedia?.('(max-width: 48rem)');
  const threshold = 768;
  let compact = null;
  const setExpanded = expanded => {
    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    toggle.textContent = toggle.dataset[expanded ? 'hideLabel' : 'showLabel'];
    // A breakpoint can close the outline while a keyboard user is inside it.
    // Restore focus to the visible controlling button before hiding its target.
    if (!expanded && outline.contains?.(documentRef.activeElement)) toggle.focus();
    outline.hidden = !expanded;
  };
  const syncCompact = narrow => {
    if (compact === narrow) return;
    compact = narrow;
    toggle.hidden = false;
    // Desktop starts open; compact containers start closed. Preserve a manual
    // choice until crossing the layout breakpoint, without persistent storage.
    setExpanded(!compact);
  };
  toggle.addEventListener('click', () => {
    setExpanded(toggle.getAttribute('aria-expanded') !== 'true');
  });

  if (typeof ResizeObserverClass === 'function') {
    const observer = new ResizeObserverClass(entries => {
      const width = entries[0]?.contentRect?.width;
      if (Number.isFinite(width)) syncCompact(width <= threshold);
    });
    observer.observe(classroom);
    // The initial state is safe even before the first ResizeObserver callback.
    syncCompact(classroom.getBoundingClientRect?.().width <= threshold);
  } else if (mobile) {
    const syncViewport = () => syncCompact(mobile.matches);
    syncViewport();
    if (typeof mobile.addEventListener === 'function') mobile.addEventListener('change', syncViewport);
    else mobile.addListener?.(syncViewport);
  } else {
    syncCompact(classroom.getBoundingClientRect?.().width <= threshold);
  }
}

initClassroomOutline();
