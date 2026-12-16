#!/usr/bin/env python3
"""FE-10 frontend contracts: preserve the IDs/data hooks consumed by JS.

Pure structural check: Joomla browser/ACL and third-party overrides need manual QA.
"""
from pathlib import Path
import json
import re

ROOT = Path(__file__).resolve().parents[1]
SITE = ROOT / "component/site/tmpl"
JS = ROOT / "component/media/js"

# Literal IDs consumed by existing scripts. The source parser below checks that
# the inventory cannot drift silently when JS adds or removes selectors.
PAIRS = {
    "classroom-outline.js": {
        "layout": "classroom",
        "ids": {
            "jlms-classroom-outline-toggle", "jlms-classroom-outline",
        },
        "attrs": {"data-show-label", "data-hide-label", "aria-expanded"},
    },
    "lesson-progress.js": {
        "layout": "classroom",
        "ids": {"jlms-lesson-progress-status"},
        "dynamic": {"jlms-classroom-lesson-"},
        "attrs": {"data-jlms-lesson-state"},
    },
    "audio-progress.js": {
        "layout": "classroom",
        "ids": {"jlms-audio-player", "jlms-audio-progress-status"},
        "attrs": {"data-resume-ms"},
    },
    "video.js": {
        "layout": "classroom",
        "ids": {
            "jlms-player", "jlms-player-status", "jlms-video-region", "jlms-video-poster",
            "jlms-video-speed", "jlms-video-speed-control",
            "jlms-video-language", "jlms-video-language-control",
            "jlms-progress-meter",
        },
        "attrs": set(),
    },
    "quiz.js": {
        "layout": "quiz",
        "ids": {
            "jlms-quiz", "jlms-quiz-form", "jlms-quiz-status",
            "jlms-quiz-warning", "jlms-quiz-extension", "jlms-quiz-duration",
            "jlms-quiz-save", "jlms-quiz-start", "jlms-quiz-timer",
        },
        "classes": {"jlms-quiz-clear"},
        "attrs": {"data-question-id", "data-jlms-quiz-clear"},
    },
}
for file, spec in PAIRS.items():
    js = (JS / file).read_text(encoding="utf-8")
    markup = (SITE / spec["layout"] / "default.php").read_text(encoding="utf-8")
    # JS selectors and ID strings are guarded by the inventory and must have
    # matching HTML producers; dynamic records use a separately declared prefix.
    for hook in spec["ids"]:
        assert any(q + hook + q in js or q + "#" + hook + q in js for q in ("\u0027", "\u0022", "\u0060")), (file, hook, "JS selector missing")
        assert re.search(r'id="' + re.escape(hook) + r'"', markup), (file, hook, "HTML id missing")
    for prefix in spec.get("dynamic", set()):
        assert prefix in js and 'id="' + prefix in markup, (file, prefix, "dynamic id prefix")
    for name in spec.get("classes", set()):
        assert "." + name in js and name in markup, (file, name, "JS class hook")
    for name in spec["attrs"]:
        assert name in markup, (file, name, "HTML attribute missing")

# The JS modules are registered in Joomla WAM and loaded from the component,
# not duplicated in a theme-specific asset bundle.
asset = json.loads((ROOT / "component/media/joomla.asset.json").read_text(encoding="utf-8"))
js_uris = {v["uri"] for v in asset["assets"] if v["type"] == "script"}
for jsfile in PAIRS:
    assert "com_jlms/" + jsfile in js_uris, (jsfile, "WAM asset missing")
assert any(v["name"] == "com_jlms.site" and v["uri"] == "com_jlms/site.css"
           for v in asset["assets"]), "frontend stylesheet missing"

# Existing public roots and their overrideable layout files.
roots = {
    "courses": "jlms-courses",
    "course": "jlms-course",
    "pathways": "jlms-pathways",
    "pathway": "jlms-pathway",
    "categories": "jlms-categories",
    "category": "jlms-category",
    "dashboard": "jlms-dashboard",
    "classroom": "jlms-classroom",
    "quiz": "jlms-quiz",
    "teacher": "jlms-teacher-profile",
    "teacheredit": "jlms-teacher-profile-form",
    "lessonpreview": "jlms-public-lesson-preview",
    "mailconsentrevoke": "jlms-mail-consent-revoke",
}
for view, element_id in roots.items():
    source = (SITE / view / "default.php").read_text(encoding="utf-8")
    assert 'id="' + element_id + '"' in source, (view, "root not preserved")
inventory = (ROOT / "docs/FRONTEND_CONTRACT_INVENTORY.md").read_text(encoding="utf-8")
for view in ("lessonpreview", "mailconsentrevoke"):
    assert f"`{view}/default.php`" in inventory, view
for hook in ("jlms-public-preview-materials", "jlms-mail-consent-revoke-form",
             "jlms-mail-consent-link-completed", "jlms-mail-consent-link-invalid"):
    assert hook in inventory, hook
revoke = (SITE / "mailconsentrevoke/default.php").read_text(encoding="utf-8")
assert 'method="post"' in revoke and "HTMLHelper::_('form.token')" in revoke
assert 'name="token"' in revoke
assert (ROOT / "docs/FRONTEND_CONTRACT_INVENTORY.md").is_file()
print(f"FE-10 frontend inventory contracts: {len(roots)} views, {len(PAIRS)} JS modules, OK")

# Native behaviour hooks must remain present independently of legacy CSS/DOM fallbacks.
for script, attr in [('lesson-progress.js', 'data-jlms-lesson-state'), ('quiz.js', 'data-jlms-quiz-clear')]:
    assert '[' + attr in (JS / script).read_text(encoding='utf-8'), (script, attr)

# UI-25: distinguish successful POST from expired/used/malformed links.
controller = (ROOT / "component/site/src/Controller/MailconsentController.php").read_text()
view = (ROOT / "component/site/src/View/Mailconsentrevoke/HtmlView.php").read_text()
revoke_link = controller.split("public function revokeLink()", 1)[1].split("public function revoke()", 1)[0]
assert "!== 'POST'" in revoke_link and "checkToken('post', false)" in revoke_link
assert "revokeByToken($token)" in revoke_link
assert "($ok ? '&done=1' : '')" in revoke_link
assert "set('com_jlms.mailconsent.revocation_completed', $ok)" in revoke_link
assert "get('com_jlms.mailconsent.revocation_completed', false) === true" in view
assert "remove('com_jlms.mailconsent.revocation_completed')" in view
# Joomla templates already provide the page's main landmark. Keep one named region.
assert '<main' not in revoke and 'role="main"' not in revoke
assert 'aria-labelledby="jlms-mail-consent-revoke-title"' in revoke
assert 'jlms-card jlms-mail-consent-revoke__panel' in revoke
assert 'COM_JLMS_MAIL_CONSENT_LINK_SCOPE' in revoke
assert 'COM_JLMS_MAIL_CONSENT_LINK_ALTERNATIVE' in revoke
assert 'view=preferences' in revoke
for locale in ('it-IT', 'en-GB'):
    language = (ROOT / 'component/site/language' / locale / 'com_jlms.ini').read_text()
    for key in ('COM_JLMS_MAIL_CONSENT_LINK_SCOPE', 'COM_JLMS_MAIL_CONSENT_LINK_ALTERNATIVE'):
        assert key + '=' in language, (locale, key)
print("Visual-08 UI-25 consent view source contracts: OK")
