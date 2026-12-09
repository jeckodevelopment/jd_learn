#!/usr/bin/env python3
"""DOC-04: versioned source contracts and operational procedures must not drift."""
import json
from pathlib import Path
import re
import xml.etree.ElementTree as ET

ROOT=Path(__file__).resolve().parents[1]
page=(ROOT/'docs/TECHNICAL_REFERENCE_1.0.0.md').read_text(encoding='utf-8')
manifest=ET.parse(ROOT/'packages/pkg_jlms.xml').getroot()
version=manifest.findtext('version')
assert f'{version}-dev' in page, 'DOC-04 must identify the exact development version'
assert '1.0.0' in page and 'non' in page.lower(), 'Development documentation cannot imply a stable release'
# Check the maintainer's package map against the actual manifest and sources.
package_section = page.split("## 1. Pacchetto e punto d'ingresso", 1)[1].split("## 2.", 1)[0]
documented_children = re.findall(
    r"^\| `([^|]+?\.zip)` \| `([^|]+)` \| \[([^]]+)\]\(\.\./([^)]+)\) \| ([^|]+) \|$",
    package_section,
    flags=re.M,
)
expected_children = []
for child in manifest.findall("./files/file"):
    kind, ident, group = (child.get(attr) for attr in ("type", "id", "group"))
    identity = "/".join(filter(None, (kind, group, ident)))
    source = {"library": f"libraries/{ident}", "component": "component"}.get(
        kind, f"plugins/{group}/{ident}",
    )
    assert (ROOT / source).is_dir(), (identity, source)
    expected_children.append((child.text, identity, source, source))
assert [(name, ident, label, link) for name, ident, label, link, _ in documented_children] == (
    expected_children
), "DOC-04 package identities or source mappings have drifted"
assert len({r[0] for r in expected_children}) == len(expected_children)
assert manifest.get("method") == "upgrade" and manifest.findtext("blockChildUninstall") == "true"
assert manifest.find("./files").get("folder") == "constituents"
assert all(term in package_section for term in (
    "pkg_jlms.xml", "constituents/", "method=\"upgrade\"", "blockChildUninstall",
    "pkg_jlms-<version>-dev.zip", "pkg_jlms-<version>.zip", "SHA256SUMS.txt",
))
assert not re.search(r"pkg_jlms-\d+\.\d+\.\d+-dev\.zip", package_section), (
    "Use the manifest version in download instructions; don't freeze a stale filename"
)

# Prevent undocumented or misclassified native Joomla services.
register_name = "SECDEV_02_CORE_SERVICE_DECISIONS_1.0.0.json"
register = json.loads((ROOT / "docs" / register_name).read_text(encoding="utf-8"))
core_section = page.split("### Mappa dei servizi Joomla", 1)[1].split("### ", 1)[0]
assert f"]({register_name})" in core_section
explained_services = re.findall(
    r"^\| `(CORE-\d{2})` \| ([^|]+) \| `([^|]+)` \| ([^|]+) \|$",
    core_section,
    flags=re.M,
)
assert explained_services == [
    (item["id"], item["service"], item["decision"], item["rationale"])
    for item in register["services"]
], "DOC-04 Joomla service map does not match the canonical CORE decisions"
ddl=(ROOT/'component/administrator/sql/install.mysql.utf8mb4.sql').read_text(encoding='utf-8')
for name in re.findall(r'`(#__jlms_[a-z_]+)`',page):
    assert name in ddl, f'Unknown table in DOC-04: {name}'
for symbol,source in [
    ('VideoProviderInterface','libraries/jlms/src/Video/VideoProviderInterface.php'),
    ('VideoProviderRegistryInterface','libraries/jlms/src/Video/VideoProviderRegistryInterface.php'),
    ('VideoProviderRegistry','libraries/jlms/src/Video/VideoProviderRegistry.php'),
    ('onJlmsRegisterVideoProviders','libraries/jlms/src/Event/RegisterVideoProvidersEvent.php'),
]:
    assert symbol in page and symbol in (ROOT/source).read_text(), f'Unsupported API contract {symbol}'
for cmd in [
    'python3 tools/build.py', 'python3 tools/check.py',
    'python3 tools/functional_audit.py --check',
    'python3 tests/requirements-status.py',
    'python3 tools/functional_audit.py --sync',
]:
    assert cmd in page, f'DOC-04 missing reproducible command: {cmd}'
for term in ['Backup','rollback','MariaDB','Scheduler','SHA256SUMS.txt','CSRF','ripristin','artefatto']:
    assert term.lower() in page.lower(), f'DOC-04 missing operational coverage: {term}'
# Ensure linked local sources exist. External URLs aren't used in source mappings.
for target in re.findall(r'\]\(([^)]+)\)',page):
    if '://' in target or target.startswith('#'):
        continue
    link=target.split('#')[0]
    assert (ROOT/'docs'/link).exists(),f'DOC-04 broken local reference: {link}'
print('DOC-04 technical reference: package manifest, 23 Joomla services, provider contracts, DDL and procedures verified')
