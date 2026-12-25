#!/usr/bin/env python3
"""Offline smoke tests for guarded Joomla package release preparation."""
from pathlib import Path
import hashlib
import html
import subprocess
import sys
import tempfile
import xml.etree.ElementTree as E
import zipfile

root=Path(__file__).resolve().parents[1]
def call(*args,expected=0):
    p=subprocess.run([sys.executable,*map(str,args)],cwd=root,text=True,capture_output=True)
    if (p.returncode==0)!=(expected==0):
        raise AssertionError(f'Unexpected exit {p.returncode}: {args}: {p.stdout} {p.stderr}')
call('tools/build.py','--release-version','1.0.0','--release-date','2026-11-17')
call('tests/extension-manifest-metadata.py','--zip','dist/pkg_jlms-1.0.0.zip','--version','1.0.0','--date','2026-11-17')
archive=root/'dist/pkg_jlms-1.0.0.zip'
assert archive.is_file()
# SECDEV-08: reproducible stable candidate, independently rebuilt at the same date.
first_package = archive.read_bytes()
first_checksum = (root / 'dist/SHA256SUMS.txt').read_text(encoding='utf-8')
assert first_checksum == hashlib.sha256(first_package).hexdigest() + '  ' + archive.name + '\n'
call('tools/build.py', '--release-version', '1.0.0', '--release-date', '2026-11-17')
assert archive.read_bytes() == first_package
assert (root / 'dist/SHA256SUMS.txt').read_text(encoding='utf-8') == first_checksum
with zipfile.ZipFile(archive) as z:
    m=E.fromstring(z.read('pkg_jlms.xml'))
    assert m.findtext('version')=='1.0.0'
    assert m.findtext('packagename')=='jlms'
    assert m.find('./updateservers/server') is not None
    assert len(m.findall('./files/file'))==12
with tempfile.TemporaryDirectory() as tmp:
    feed=Path(tmp)/'jdlearn.xml'
    url='https://github.com/jeckodevelopment/jd_learn/releases/download/v1.0.0/pkg_jlms-1.0.0.zip'
    update_changelog=Path(tmp)/'jdlearn-changelog-1.0.0.xml'
    notes='Prima versione stabile di JD Learn'
    options=['--release-notes',notes,'--changelog-output',update_changelog]
    call('tools/release_feed.py','--version','1.0.0','--zip',archive,'--url',url,'--output',feed,*options)
    record=E.parse(feed).getroot().find('./update')
    assert record.findtext('element')=='pkg_jlms'
    assert record.findtext('type')=='package'
    assert record.findtext('client')=='site', 'Match the installed Joomla package client_id=0'
    assert record.findtext('version')=='1.0.0'
    assert record.findtext('sha256')==hashlib.sha256(archive.read_bytes()).hexdigest()
    assert record.find('targetplatform').attrib['version']==r'6\.[0-9]+'
    expected_changelog_url='https://github.com/jeckodevelopment/jd_learn/releases/download/v1.0.0/jdlearn-changelog-1.0.0.xml'
    assert record.findtext('changelogurl')==expected_changelog_url
    entry=E.parse(update_changelog).getroot().find('./changelog')
    assert entry.findtext('element')=='pkg_jlms' and entry.findtext('type')=='package'
    assert entry.findtext('version')=='1.0.0' and entry.findtext('note/item')==notes
    call('tools/release_feed.py','--version','1.0.0','--zip',archive,'--url','https://example.invalid/malicious.zip','--output',feed,*options,expected=1)
    call('tools/release_feed.py','--version','1.0.0-dev','--zip',archive,'--url',url,'--output',feed,*options,expected=1)
    call('tools/release_feed.py','--version','1.0.0','--zip',archive,'--url',url,'--output',feed,'--release-notes','   ','--changelog-output',update_changelog,expected=1)
    sys.path.insert(0,str(root/'tools'))
    from release_changelog import changelog_bytes
    special='Novità & correzioni\n<em>test</em>'
    items=E.fromstring(changelog_bytes('1.0.0',special)).findall('./changelog/note/item')
    assert [html.unescape(item.text) for item in items]==special.splitlines()
    assert items[1].text=='&lt;em&gt;test&lt;/em&gt;'
    call('tools/build.py','--release-version','bad-version',expected=1)
    # DOC-10: bind release notes, source commit and feed to exactly one archive.
    sums=Path(tmp)/'SHA256SUMS.txt'
    checksum = f"{hashlib.sha256(archive.read_bytes()).hexdigest()}  {archive.name}\n"
    sums.write_text(checksum)
    # Run the real workflow steps in a local candidate layout, then verify the two
    # distributed files in a clean download directory.
    workflow = (root / '.github/workflows/release.yml').read_text(encoding='utf-8')
    generate = next(line.strip() for line in workflow.splitlines()
                    if 'sha256sum ' in line and '> dist/RELEASE_SHA256SUMS.txt' in line)
    verify = next(line.strip() for line in workflow.splitlines() if 'sha256sum --strict -c' in line)
    candidate_root = Path(tmp) / 'candidate'
    dist = candidate_root / 'dist'
    dist.mkdir(parents=True)
    (dist / archive.name).write_bytes(archive.read_bytes())
    subprocess.run(['bash', '-ec', generate, 'workflow'], cwd=candidate_root,
                   env={'VERSION': '1.0.0', 'PATH': '/usr/bin:/bin'}, check=True)
    subprocess.run(['bash', '-ec', verify, 'workflow'], cwd=candidate_root, check=True)
    downloaded = Path(tmp) / 'downloads'
    downloaded.mkdir()
    (downloaded / archive.name).write_bytes((dist / archive.name).read_bytes())
    received_sums = downloaded / 'RELEASE_SHA256SUMS.txt'
    received_sums.write_bytes((dist / received_sums.name).read_bytes())
    assert received_sums.read_text() == checksum
    subprocess.run(['sha256sum', '-c', received_sums.name], cwd=downloaded, check=True)
    evidence=Path(tmp)/'evidence.json'
    note=root/'docs/RELEASE_NOTES_CANDIDATE_1.0.0.md'
    changelog=Path(tmp)/'CHANGELOG.md'
    changelog.write_text(
        "## 1.0.0 — candidata non pubblicata\n\n"
        "Prima versione stabile di JD Learn\n",
        encoding='utf-8',
    )
    args=[
        '--version','1.0.0','--commit','a'*40,'--package',archive,
        '--feed',feed,'--checksums',sums,'--notes',note,'--changelog',changelog,
        '--release-notes','Prima versione stabile di JD Learn','--update-changelog',update_changelog,'--output',evidence,
    ]
    docs_zip=Path(tmp)/'JD-Learn-1.0.0-documentation.zip'
    delivery_args=[
        '--version','1.0.0','--commit','a'*40,'--package',archive,
        '--release-notes','Prima versione stabile di JD Learn','--output',docs_zip,
    ]
    call('tools/rel_delivery.py',*delivery_args)
    delivery_bytes=docs_zip.read_bytes()
    call('tools/rel_delivery.py',*delivery_args)
    assert delivery_bytes==docs_zip.read_bytes(), 'REL-03 deterministic document archive'
    import json
    from zipfile import ZipFile
    with ZipFile(docs_zip) as docs_archive:
        record=json.loads(docs_archive.read('DELIVERY-MANIFEST.json'))
        assert record['acceptance']=='not_asserted' and record['source_commit']=='a'*40
        assert record['package_sha256']==hashlib.sha256(archive.read_bytes()).hexdigest()
        assert 'component/administrator/help/it-IT/manual.html' in record['sha256_by_member']
        assert 'docs/manuals/learner.en.md' in record['sha256_by_member']
        assert 'docs/ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv' in record['sha256_by_member']
        # UI-07: the released guide must resolve the three normative frontend links offline.
        guide = docs_archive.read('docs/FRONTEND_CSS.md').decode('utf-8')
        index = docs_archive.read('DELIVERY-INDEX.md').decode('utf-8')
        assert '(docs/FRONTEND_CSS.md)' in index
        for frontend_doc in ('FRONTEND_CONTRACT_INVENTORY.md', 'FRONTEND_DOM_CONTRACTS_1.0.0.json',
                             'UI_07_DOM_CONTRACT_1.0.0.md'):
            member = 'docs/' + frontend_doc
            assert f']({frontend_doc})' in guide
            assert member in record['sha256_by_member']
            assert docs_archive.read(member) == (root / member).read_bytes()
        # DOC-08/DOC-03: deliver each core-flow guide and the role manual's operational links.
        flows = json.loads((root / 'docs/CORE_FLOW_DOCUMENTATION_1.0.0.json').read_text(encoding='utf-8'))['flows']
        role_guides = {'docs/AUTHORING.md', 'docs/COURSE_OPERATIONS.md',
                       'docs/MANUAL_ENROLLMENT.md', 'docs/LEARNER_DASHBOARD.md'}
        required_guides = {flow['guide'] for flow in flows} | role_guides
        assert required_guides <= set(record['sha256_by_member']), 'Missing offline core/role guide'
        for member in required_guides:
            assert docs_archive.read(member) == (root / member).read_bytes()
        for path, digest in record['sha256_by_member'].items():
            assert hashlib.sha256(docs_archive.read(path)).hexdigest()==digest
    args+=['--delivery',docs_zip]
    call('tools/release_candidate_evidence.py',*args)
    call('tools/release_candidate_evidence.py',*args,'--verify')
    sums.write_text(checksum.replace(f"  {archive.name}", f"  dist/{archive.name}"))
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    sums.write_text(checksum)
    signed=json.loads(evidence.read_text())
    assert signed['documentation_sha256']==hashlib.sha256(delivery_bytes).hexdigest()
    docs_zip.write_bytes(delivery_bytes+b'changed')
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    docs_zip.write_bytes(delivery_bytes)
    original_xml=update_changelog.read_bytes()
    update_changelog.write_bytes(original_xml.replace(b'1.0.0',b'0.9.9'))
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    update_changelog.write_bytes(original_xml.replace(b'Prima versione',b'Altra versione'))
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    update_changelog.write_bytes(original_xml)
    original_feed=feed.read_bytes()
    # Candidate validation must fail on an old feed even before evidence comparison.
    for client in (b'', b'<client>administrator</client>'):
        assert b'<client>site</client>' in original_feed
        feed.write_bytes(original_feed.replace(b'<client>site</client>', client))
        call('tools/release_candidate_evidence.py', *args, expected=1)
    feed.write_bytes(original_feed)
    feed.write_bytes(original_feed.replace(b'jdlearn-changelog-1.0.0.xml',b'jdlearn-changelog-0.9.9.xml'))
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    feed.write_bytes(original_feed)
    changed=list(args)
    different_changelog=Path(tmp)/'CHANGELOG-different.md'
    different_changelog.write_text(
        "## 1.0.0 — candidata non pubblicata\n\n"
        "Altre note non corrispondenti\n",
        encoding='utf-8',
    )
    mismatch=list(args)
    mismatch[mismatch.index('--changelog')+1]=different_changelog
    call('tools/release_candidate_evidence.py',*mismatch,expected=1)
    changed[changed.index('--release-notes')+1]='Different notes on same ZIP'
    call('tools/release_candidate_evidence.py',*changed,'--verify',expected=1)
    sums.write_text('0'*64+f"  {archive.name}\n")
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
    sums.write_text(f"{hashlib.sha256(archive.read_bytes()).hexdigest()}  {archive.name}\n")
    with evidence.open('r',encoding='utf-8') as stream:
        import json
        record=json.load(stream)
    assert record['status']=='candidate_not_approved'
    assert record['manual_joomla_acceptance']=='not_asserted'
    assert record['changelog_sha256']==hashlib.sha256(changelog.read_bytes()).hexdigest()
    assert record['update_changelog_sha256']==hashlib.sha256(update_changelog.read_bytes()).hexdigest()
    assert record['update_changelog_url']==expected_changelog_url
    record['package_sha256']='0'*64
    evidence.write_text(json.dumps(record))
    call('tools/release_candidate_evidence.py',*args,'--verify',expected=1)
print('Stable package and Joomla feed smoke checks passed (no public deployment)')
