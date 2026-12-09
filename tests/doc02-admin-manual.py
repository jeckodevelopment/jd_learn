#!/usr/bin/env python3
"""DOC-02: bundled offline IT/EN operations, matched anchors and safe guardrails."""
from html.parser import HTMLParser
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
SECTIONS = ("video", "mail", "certificates", "security", "recovery", "author", "learner", "acl", "hosting", "overrides")
class Manual(HTMLParser):
    def __init__(self):
        super().__init__()
        self.ids = set()
        self.links = []
    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if "id" in attrs:
            assert attrs["id"] not in self.ids, ("duplicate id", attrs["id"])
            self.ids.add(attrs["id"])
        if tag == "a" and attrs.get("href", "").startswith("#"):
            self.links.append(attrs["href"][1:])
for language in ("it-IT", "en-GB"):
    path = ROOT / "component/administrator/help" / language / "manual.html"
    body = path.read_text(encoding="utf-8")
    parser = Manual()
    parser.feed(body)
    assert len(parser.ids) >= 33, (language, len(parser.ids))
    assert set(parser.links) <= parser.ids, (language, set(parser.links) - parser.ids)
    for name in SECTIONS:
        anchor = "operations-" + name
        assert anchor in parser.ids and anchor in parser.links, (language, anchor)
    for marker in ("YouTube", "Vimeo", "Cloudflare", "HTML5", "SMTP", "PDF", "ACL"):
        assert marker in body, (language, marker)
    for marker in ("SQL", "consent", "back up") if language == "en-GB" else ("SQL", "consenso", "backup"):
        assert marker.lower() in body.lower(), (language, marker)
    recovery = body.split('<article id="operations-recovery">', 1)[1].split('</article>', 1)[0]
    for marker in ("database", "Scheduler", "checksum", "secret", "SQL", "Cloudflare Stream", "HTML5"):
        assert marker.lower() in recovery.lower(), (language, marker)
    for section, markers in {
        "acl": ("core.manage", "core.execute.transition", "jlms.enrollments.manage", "jlms.certificates.revoke"),
        "hosting": ("PHP 8.3", "MySQL 8.0.13", "MariaDB 10.6", "Scheduler", "Cloudflare Stream", "HTML5"),
        "overrides": ("html/com_jlms/", "--jlms-color-primary", "CSRF", "WAM"),
        "author": ("quiz", "video"),
        "learner": ("quiz", "video"),
    }.items():
        chapter = body.split(f'<article id="operations-{section}">', 1)[1].split('</article>', 1)[0]
        for marker in markers:
            assert marker.lower() in chapter.lower(), (language, section, marker)
print("DOC-02/CFG-04: ten matching offline IT/EN chapters, valid anchors and role/hosting/ACL guidance")

# DOC-02 criterion_04: keep the screen-by-screen review tied to the actual
# administrator views and to both shipped manuals. The broader DOC-05 gate
# checks each contextual help page and relative link; this assertion prevents
# the DOC-02 review matrix from silently becoming stale.
admin = ROOT / "component/administrator"
views = {path.parent.name.lower() for path in (admin / "src/View").glob("*/HtmlView.php")}
review_path = ROOT / "docs/DOC02_SCREEN_REVIEW_1.0.0.md"
review = review_path.read_text(encoding="utf-8")
reviewed = {
    match.group(1).lower()
    for match in re.finditer(r"\| [^|]+ \| `([^`]+)` \|", review)
}
assert len(reviewed) == len(views), (len(reviewed), len(views))
assert reviewed == views, (views - reviewed, reviewed - views)
for language in ("it-IT", "en-GB"):
    manual = (admin / "help" / language / "manual.html").read_text(encoding="utf-8")
    for view in views:
        assert f'id="{view}"' in manual, (language, view)
        assert f"manual.html#{view}" in review, (language, view)
print(f"DOC-02: {len(views)}/{len(views)} admin screens reviewed against offline IT/EN manual chapters")
