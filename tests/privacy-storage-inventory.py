#!/usr/bin/env python3
"""Fail when production JD Learn JavaScript starts using undocumented browser storage."""
from collections import Counter
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
DOCS = (
    ROOT / 'docs/PRIVACY_COOKIES.md',
    ROOT / 'docs/PRIVACY_COOKIES_EN.md',
)
EXPECTED = {'jdlearn.video.speed.v1', 'jdlearn.video.language.v1'}
CALL = re.compile(r"""\blocalStorage\s*(?:\?\.)?\s*\.?(?:getItem|setItem|removeItem)\s*\(\s*(['"])([^'"]+)\1""")
ANY_CALL = re.compile(r'\blocalStorage\b')
roots = [ROOT / 'component/media/js', ROOT / 'plugins/jlmsvideo']
seen = set()
for base in roots:
    for path in base.rglob('*.js'):
        source = path.read_text(encoding='utf-8')
        calls = list(CALL.finditer(source))
        # Every usage must be an explicit, statically reviewable key; fail closed
        # instead of silently dropping computed/dynamic localStorage access.
        if len(calls) != len(list(ANY_CALL.finditer(source))):
            raise AssertionError(f'Untracked or dynamic localStorage usage: {path.relative_to(ROOT)}')
        seen.update(match.group(2) for match in calls)
if seen != EXPECTED:
    raise AssertionError(f'Browser storage inventory differs: expected={sorted(EXPECTED)}, found={sorted(seen)}')
for doc in DOCS:
    content = doc.read_text(encoding='utf-8')
    for key in EXPECTED:
        if not any(line.startswith('| `' + key + '` |') for line in content.splitlines()):
            raise AssertionError(f'{doc.name} lacks inventory row for {key}')
print('Privacy storage inventory: two documented first-party keys; no untracked direct calls')

# PRI-03: review all explicit outbound browser sinks in shipped scripts.
# The static inventory is intentionally fail-closed on additions; the existing
# provider and HTTP tests separately exercise consent and authenticated grants.
NETWORK_SINK = re.compile(
    r"\b(?:fetch|sendBeacon|XMLHttpRequest|WebSocket|EventSource)\s*\("
    r"|\.(?:src|href)\s*="
    r"|\bnew\s+Image\b"
    r"|https?://"
    r"|createElement\(['\"](?:iframe|script|img)['\"]"
)
EXPECTED_NETWORK = {
    'component/media/js/audio-progress.js': {
        "const response = await fetch(config.url, { method: 'POST', body, credentials: 'same-origin', cache: 'no-store',",
    },
    # Native first-party migration preview for the mapping form only.
    'component/media/js/enrollment-migration.js': {
        "const response = await fetch(url, { credentials: 'same-origin', redirect: 'error' });",
    },
    'component/media/js/lesson-progress.js': {
        "response = await fetch(config.url, { method: 'POST', body, credentials: 'same-origin', cache: 'no-store',",
    },
    'component/media/js/quiz.js': {
        "response = await globalThis.fetch(url, {method:'POST', credentials:'same-origin', cache:'no-store',",
        "response = await globalThis.fetch(url, {credentials:'same-origin', cache:'no-store'});",
    },
    'component/media/js/curriculum.js': {'link.href = location.href;'},
    'component/media/js/video-metadata.js': {
        'constructor(form, config, host = window, transport = (...args) => fetch(...args), importer = url => import(url)) {',
    },
    'component/media/js/video.js': {
        'constructor(config, root, transport = (...args) => globalThis.fetch(...args), importer = path => import(path)) {',
    },
    'plugins/jlmsvideo/cloudflarestream/media/js/player.js': {
        "const script = document.createElement('script');",
        "script.src = 'https://embed.cloudflarestream.com/embed/sdk.latest.js';",
        "const frame = document.createElement('iframe');",
        "const playerUrl = new URL('https://' + domain + '/' + token + '/iframe');",
        'frame.src = playerUrl.href;',
    },
    'plugins/jlmsvideo/html5/media/js/player.js': {
        'container.append(video); video.src = url.href;',
    },
    'plugins/jlmsvideo/vimeo/media/js/player.js': {
        "const script = document.createElement('script');",
        "script.src = 'https://player.vimeo.com/api/player.js';",
        "const url = new URL('https://player.vimeo.com/video/' + descriptor.options.reference);",
        "const frame = document.createElement('iframe'); frame.src = url.href;",
    },
    'plugins/jlmsvideo/youtube/media/js/player.js': {
        "const script = document.createElement('script');",
        "script.src = 'https://www.youtube.com/iframe_api';",
        "const frame = document.createElement('iframe');",
        "const url = new URL('https://www.youtube-nocookie.com/embed/' + encodeURIComponent(descriptor.options.reference));",
        'frame.src = url.href;',
    },
}
for base in roots:
    for path in base.rglob('*.js'):
        rel = path.relative_to(ROOT).as_posix()
        source = path.read_text(encoding='utf-8')
        observed = Counter(line.strip() for line in source.splitlines() if NETWORK_SINK.search(line))
        expected = Counter(EXPECTED_NETWORK.get(rel, set()))
        if observed != expected:
            raise AssertionError(f'Unreviewed browser network sink: {rel}: {observed - expected}; missing: {expected - observed}')
        if rel in EXPECTED_NETWORK and rel.startswith('component/') and 'fetch(' in source:
            assert "credentials: 'same-origin'" in source or "credentials:'same-origin'" in source, rel
classroom = (ROOT / 'component/site/tmpl/classroom/default.php').read_text(encoding='utf-8')
assert 'id="jlms-video-poster"' in classroom
poster = classroom.split('id="jlms-video-poster"', 1)[1].split('>', 1)[0]
assert 'video_poster_attachment_id' in classroom and 'http://' not in poster and 'https://' not in poster
print('PRI-03 browser sink inventory: first-party requests and explicit provider adapters only')
