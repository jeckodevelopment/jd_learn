from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
guide = ROOT / 'docs/TROUBLESHOOTING.md'
text = guide.read_text(encoding='utf-8')

for heading in (
    '## Video e provider',
    '## File e materiali',
    '## Accesso, iscrizioni e contenuti',
    '## Email e Scheduler',
    '## Raccolta dati per una segnalazione',
    '## Problemi CI e installazione',
):
    assert heading in text, f'Missing troubleshooting section: {heading}'

for path in re.findall(r'\]\(([^)#]+\.md)\)', text):
    assert (guide.parent / path).is_file(), f'Broken documentation link: {path}'

for unsafe in (
    'disattivare ACL',
    'non disattivare',
    'token',
    'URL firmati',
):
    assert unsafe.lower() in text.lower(), f'Missing safe-handling guidance: {unsafe}'

print('DOC-09 troubleshooting guide structure and links: OK')
