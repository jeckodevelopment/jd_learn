#!/usr/bin/env python3
"""PBASE-04: ensure all approved provider scenarios have traceable test references."""
import csv
from pathlib import Path
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
with (ROOT / "docs/specifications/Matrice_collaudo_plugin_video_1.0.csv").open(
    encoding="utf-8-sig", newline=""
) as stream:
    matrix = list(csv.DictReader(stream))
with (ROOT / "docs/PBASE04_COVERAGE.csv").open(encoding="utf-8", newline="") as stream:
    coverage = list(csv.DictReader(stream))
ids = [row["Test"] for row in matrix]
assert len(ids) == len(set(ids)) == 40
assert [row["Scenario"] for row in coverage] == ids
for row in coverage:
    tests = [path.strip() for path in row["Prove automatiche di riferimento"].split(";")]
    assert tests and all(path.startswith("tests/") and (ROOT / path).is_file() for path in tests), row
    assert row["Collaudo reale residuo"].strip(), row

# Provider installation/removal is delegated to the Joomla package adapter.
# No provider-specific install/uninstall script or uninstall SQL may be shipped.
for provider in ("youtube", "vimeo", "cloudflarestream", "html5"):
    manifest = ET.parse(ROOT / "plugins/jlmsvideo" / provider / (provider + ".xml")).getroot()
    assert manifest.find("scriptfile") is None and manifest.find("uninstall") is None, provider
package = ET.parse(ROOT / "packages/pkg_jlms.xml").getroot()
assert package.findtext("scriptfile") == "pkg_jlms_preflight.php" and package.find("uninstall") is None
package_script = (ROOT / "packages/pkg_jlms_preflight.php").read_text(encoding="utf-8")
assert "in_array($type, ['install', 'update'], true)" in package_script
assert "public function uninstall(InstallerAdapter $adapter): bool\n    {\n        return true;\n    }" in package_script
component = ET.parse(ROOT / "component/jlms.xml").getroot()
assert component.find("uninstall") is None
script = (ROOT / "component/script.php").read_text(encoding="utf-8")
uninstall = script.split("public function uninstall(", 1)[1]
assert "return true;" in uninstall and "Deliberately retain learning data and blobs." in uninstall
print("PBASE-04: 40 scenario references and provider lifecycle hook boundary verified")
