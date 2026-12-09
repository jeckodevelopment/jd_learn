#!/usr/bin/env python3
"""FE-10: contract smoke check for shared public cards and existing JS hooks.

Run: python3 tests/frontend-css-contract.py
No Joomla fixture required; browser/override acceptance remains manual.
"""
from pathlib import Path
import json
import re

ROOT = Path(__file__).resolve().parents[1]
LAYOUTS = {
    "component/site/tmpl/courses/default.php": ('jlms-card jlms-course-card', 'jlms-course-card-'),
    "component/site/tmpl/pathways/default.php": ('jlms-card jlms-course-card jlms-pathway-card', 'jlms-pathway-'),
    "component/site/tmpl/categories/default.php": ('jlms-card jlms-category-card', 'jlms-category-card-'),
    "component/site/tmpl/dashboard/_courses.php": ('jlms-card jlms-my-course', 'jlms-my-course-'),
}
for path, (classes, id_fragment) in LAYOUTS.items():
    source = (ROOT / path).read_text()
    assert f'class="{classes}"' in source, path
    assert id_fragment in source, path

css = (ROOT / "component/media/css/site.css").read_text()
assert ".jlms-card { box-sizing: border-box; min-width: 0; }" in css
assert ".jlms-card :where(h2, h3, p)" in css
for root in ("#jlms-courses", "#jlms-categories", "#jlms-dashboard", "#jlms-pathways"):
    assert root in css.split(".jlms-card {", 1)[0], root

# Critical ID and data-hook compatibility for the classroom and catalogs.
classroom = (ROOT / "component/site/tmpl/classroom/default.php").read_text()
js = (ROOT / "component/media/js/classroom-outline.js").read_text()
for hook in ("jlms-classroom-outline-toggle", "jlms-classroom-outline", "data-show-label", "data-hide-label"):
    assert hook in classroom, hook
for hook in ("#jlms-classroom-outline-toggle", "#jlms-classroom-outline", "aria-expanded"):
    assert hook in js, hook
assert 'data-course-id=' in (ROOT / "component/site/tmpl/courses/default.php").read_text()
assert 'data-enrollment-id=' in (ROOT / "component/site/tmpl/dashboard/_courses.php").read_text()
assert "require DashboardPartials::resolve('dashboard/_courses.php', __DIR__)" in (ROOT / "component/site/tmpl/mycourses/default.php").read_text()
assert 'jlms-dashboard-summary' in (ROOT / "component/site/tmpl/dashboard/default.php").read_text()
print("FE-10 shared CSS hooks and existing classroom JS contract: OK")

# UI-03: the shared low-specificity theme scope must include every native root.
registry = json.loads((ROOT / "docs/FRONTEND_DOM_CONTRACTS_1.0.0.json").read_text())
shared_scope = css.split("/* UI-03:", 1)[1].split("{", 1)[0]
for view in registry["views"].values():
    assert "#" + view["root"] in shared_scope, view["root"]
for token in ("font-family", "font-size", "line-height", "content-max-width", "grid-gap",
              "border-width", "color-border", "shadow", "font-size-small", "font-weight-strong"):
    assert "var(--jlms-" + token in css, token
pathway = (ROOT / "component/site/tmpl/pathway/default.php").read_text()
assert "jlms-pathway-course-<?= (int) $course['id'] ?>" in pathway
assert "jlms-pathway-course-<?= (int) $index ?>" not in pathway
assert "jlms-pathway-course-progress-<?= (int) $course['id'] ?>" in pathway

# UI-04: all installed views load the independent safety asset before site styles.
essential = (ROOT / "component/media/css/essential.css").read_text()
assert "focus-visible" in essential and "max-inline-size: 100%" in essential
assert essential.count("!important") == 1 and '[hidden]:not([hidden="until-found"])' in essential
asset = json.loads((ROOT / "component/media/joomla.asset.json").read_text())
assert any(v["name"] == "com_jlms.essential" and v["uri"] == "com_jlms/essential.css" for v in asset["assets"])
for name, view in registry["views"].items():
    assert "#" + view["root"] in essential, name
    source = (ROOT / "component/site/src/View" / name.title() / "HtmlView.php").read_text()
    assert "useStyle('com_jlms.essential')->useStyle('com_jlms.site')" in source, name
for prelude in re.findall(r"([^{}]+)\{", re.sub(r"/\*.*?\*/", "", css, flags=re.S)):
    if prelude.strip().startswith("@"):
        continue
    assert not re.search(r"#jlms-[\w-]+", re.sub(r":where\([^()]*\)", "", prelude)), prelude

# Visual-01: the new primitives are scoped to every registered root and keep
# native semantics/essential opt-out; new hooks are presentational only.
foundation = css.split("/* Visual-01:", 1)[1]
for view in registry["views"].values():
    assert "#" + view["root"] in foundation.split("{", 1)[0], view["root"]
for token in ("color-on-primary", "card-padding", "card-title-size", "action-height",
              "progress-height", "avatar-size", "color-success", "color-warning", "color-error"):
    assert "var(--jlms-" + token in foundation, token
for hook in (".jlms-card", ".jlms-button", ".jlms-button--secondary", ".jlms-button--text",
             ".jlms-teacher-avatar", ".jlms-teacher-avatar--fallback", ".jlms-state--success",
             ".jlms-state--error", ".jlms-course-card__action", ".jlms-my-course__action"):
    assert hook in foundation, hook
assert "--cassiopeia-color-primary" in css
assert "forced-colors: active" in foundation
assert "appearance: none" not in foundation and "!important" not in foundation
print("Visual-01 shared design primitives and compatibility: OK")

# UI-08: state decoration is adopted in the real layouts, not only opt-in CSS.
for path in ("courses/default.php", "pathway/default.php", "dashboard/_courses.php",
             "classroom/default.php", "quiz/default.php", "mailconsentrevoke/default.php"):
    source = (ROOT / "component/site/tmpl" / path).read_text()
    if path == "courses/default.php":
        source += (ROOT / "component/site/tmpl/courses/_catalog_card.php").read_text()
    assert 'data-jlms-state-display=' in source, path
    assert 'class="jlms-state-icon" aria-hidden="true"' in source, path
for state in ("success", "active", "warning", "error"):
    assert '[data-jlms-state-display="' + state + '"] > .jlms-state-icon::before' in css, state

# UI-26: shared heading rhythm applies to every distributed view, including the
# alternate teacher layout, without requiring new wrappers in legacy overrides.
contracts = json.loads((ROOT / "docs/FRONTEND_DOM_CONTRACTS_1.0.0.json").read_text())
common = css.split("/* Visual-08: common page-heading", 1)[1]
assert len(contracts["views"]) == 17
for name, entry in contracts["views"].items():
    layout = (ROOT / entry["layout"]).read_text()
    assert 'id="' + entry["root"] + '"' in layout, name
    assert "<h1" in layout, name
    assert "#" + entry["root"] in common, name
assert "margin-block-end: calc(2 * var(--jlms-space-unit))" in common
assert "font-weight: var(--jlms-font-weight-strong)" in common
assert "url(" not in common and "@import" not in common
assert "require __DIR__ . '/default.php'" in (ROOT / "component/site/tmpl/teacher/courses.php").read_text()
print("Visual-08 UI-26 native heading and token coverage: 17 views + alternate layout")
