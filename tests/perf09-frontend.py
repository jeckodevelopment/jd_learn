#!/usr/bin/env python3
"""Check packaged WAM payload per view and the core image/loading contract."""

import gzip
import json
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
MEDIA = ROOT / "component/media"
registry = json.loads((ROOT / "docs/FRONTEND_DOM_CONTRACTS_1.0.0.json").read_text())["views"]
wam = json.loads((MEDIA / "joomla.asset.json").read_text())
assets = {(row["type"], row["name"]): row for row in wam["assets"]}
assert wam["version"] == re.search(r"<version>([^<]+)", (ROOT / "component/jlms.xml").read_text())[1]
extra = {
    "classroom": {"classroomOutline", "lessonProgress", "audio", "video"},
    "quiz": {"quiz"},
}
for view in registry:
    view_class = (ROOT / "component/site/src/View" / view.capitalize() / "HtmlView.php").read_text()
    actual = {(kind.lower(), name) for kind, name in re.findall(r"use(Style|Script)\('com_jlms\.(\w+)'\)", view_class)}
    assert actual == {("style", "site"), ("style", "essential")} | {
        ("script", name) for name in extra.get(view, ())
    }, view
    budget = {"classroom": 28, "quiz": 22}.get(view, 18)
    sizes = 0
    for kind, name in sorted(actual):
        asset = assets[(kind, "com_jlms." + name)]
        assert set(asset.get("dependencies", ())) <= {"core"}, (view, name)
        file = MEDIA / {"style": "css", "script": "js"}[kind] / Path(asset["uri"]).name
        sizes += len(gzip.compress(file.read_bytes(), compresslevel=6, mtime=0))
    assert sizes <= budget * 1024, (view, sizes, budget)

layouts = ROOT / "component/site/tmpl"
primary = {"course/default.php", "pathway/default.php", "category/default.php", "teacher/default.php",
           "teacheredit/default.php", "classroom/default.php"}
total, eager_count = 0, 0
for layout in layouts.rglob("*.php"):
    source = layout.read_text()
    path = layout.relative_to(layouts).as_posix()
    for tag in re.findall(r"<img\b(?:<\?=.*?\?>|[^>])*?>", source, re.S):
        assert re.search(r'width="[1-9]\d*" height="[1-9]\d*"', tag) and 'decoding="async"' in tag, path
        if 'loading="lazy"' not in tag:
            assert path in primary, path
            eager_count += 1
        total += 1
assert total >= 14 and eager_count == len(primary)
for name in ("courses", "categories", "category", "pathways", "teachers", "teacher", "pathway", "mycourses",
             "mycertificates"):
    assert "getPagesLinks()" in (layouts / name / "default.php").read_text(), name
pathway = (layouts / "pathway/default.php").read_text()
assert "array_slice($this->item['courses'], $timelineStart, 20, true)" in pathway
for name in ("courses/default.php", "courses/_catalog_card.php", "pathways/default.php"):
    assert "<iframe" not in (layouts / name).read_text(), name
print(f"PERF-09: WAM gzip budgets for {len(registry)} views; dimensions/loading on {total} structured images")
