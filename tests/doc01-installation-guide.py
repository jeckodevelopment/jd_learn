#!/usr/bin/env python3
"""DOC-01: verify paired first-start guides and their actual package copies."""
from io import BytesIO
from pathlib import Path
import re
import xml.etree.ElementTree as ET
import zipfile

ROOT = Path(__file__).resolve().parents[1]
GUIDES = ("INSTALLATION.md", "INSTALLATION.en.md")
MARKERS = (
    "Joomla 6.x", "PHP 8.3", "MySQL 8.0.13", "MariaDB 10.6", "InnoDB",
    "utf8mb4", "SHA256SUMS.txt", "pkg_jlms.xml", "com_jlms", "YouTube",
    "Vimeo", "Cloudflare Stream", "HTML5", "playback_enabled",
    "video_external_policy", "blocked", "video_delivery_mode", "disabled",
    "JLMS_SECRET_", "site_consent", "ClamAV", "jlms.mail.dispatch",
    "SMTP", "Scheduler", "PNG", "HTTPS", "IMP-10", "SHA-256",
)
manifest = ET.parse(ROOT / "component/jlms.xml")
assert manifest.find("./administration/files/folder[.='docs']") is not None
version = ET.parse(ROOT / "packages/pkg_jlms.xml").findtext("version")
package = ROOT / "dist" / f"pkg_jlms-{version}-dev.zip"
assert package.is_file(), "DOC-01 requires the built development package"
with zipfile.ZipFile(package) as outer:
    with zipfile.ZipFile(BytesIO(outer.read("constituents/com_jlms.zip"))) as child:
        for name in GUIDES:
            source = ROOT / "docs" / name
            installed = ROOT / "component/administrator/docs" / name
            data = source.read_bytes()
            assert data == installed.read_bytes(), ("DOC-01 source drift", name)
            assert data == child.read(f"administrator/docs/{name}"), ("DOC-01 package drift", name)
            body = data.decode("utf-8")
            assert re.findall(r"^## ([1-6])\\.", body, re.M) == list("123456"), name
            for marker in MARKERS:
                assert marker in body, (name, marker)
            for relative in re.findall(r"\\]\\(([^)#]+\\.md)\\)", body):
                assert (source.parent / relative).is_file(), (name, relative)
                assert (installed.parent / relative).is_file(), (name, relative)
            state = "Non eseguita" if name == GUIDES[0] else "Not run"
            assert state in body, ("DOC-01 manual acceptance must be explicit", name)
            for index in ("README.md", "component/administrator/docs/README.md"):
                assert name in (ROOT / index).read_text(encoding="utf-8"), (index, name)

print("DOC-01: paired first-start guides, source/package parity and safety markers verified")
