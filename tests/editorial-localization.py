#!/usr/bin/env python3
"""Regressions for translated editorial messages, menu types and state labels."""
from pathlib import Path
import re
from xml.etree import ElementTree

ROOT = Path(__file__).resolve().parents[1]


def read(path):
    return (ROOT / path).read_text(encoding="utf-8")


def label(ini, key):
    values = re.findall(rf'^{key}="([^"]+)"$', ini, re.M)
    assert len(values) == 1, (key, values)
    return values[0]


teacher = read("component/administrator/src/Controller/TeacherController.php")
toolbar = read("component/administrator/src/View/Teachers/HtmlView.php")
publication = read("component/administrator/tmpl/curriculum/default.php")
assert "protected $text_prefix = 'COM_JLMS_TEACHER';" in teacher
assert "ToolbarHelper::custom('teacher.restore', 'refresh', 'refresh', 'COM_JLMS_RESTORE', true)" in toolbar
block = publication.split('id="jlms-publication-status"', 1)[1].split('COM_JLMS_VERSION', 1)[0]
assert re.findall(r"(1|2|-2|default) => '(J[A-Z]+)'", block) == [
    ("1", "JPUBLISHED"), ("2", "JARCHIVED"), ("-2", "JTRASHED"), ("default", "JUNPUBLISHED"),
]
layouts = {}
for layout in ("dashboard", "mycourses"):
    xml = ROOT / f"component/site/tmpl/{layout}/default.xml"
    layouts[layout] = ElementTree.parse(xml).find("layout")
    view = read(f"component/site/src/View/{layout.capitalize()}/HtmlView.php")
    assert "'view'] ?? '') === '" + layout + "'" in view
    assert "get('page_heading', '')" in view and "(string) $menu->title" in view

for view in ("categories", "category"):
    assert "Text::plural('COM_JLMS_CATEGORY_VISIBLE_COURSE_COUNT'," in read(f"component/site/tmpl/{view}/default.php")
for loc, labels in {
    "en-GB": ("Teacher saved.", "Restore", "My learning", "My courses", "%d visible course", "%d visible courses"),
    "it-IT": ("Docente salvato.", "Ripristina", "La mia formazione", "I miei corsi", "%d corso visibile", "%d corsi visibili"),
}.items():
    save, restore, dashboard, courses, one, many = labels
    admin = f"component/administrator/language/{loc}/com_jlms"
    ini, sys = read(admin + ".ini"), read(admin + ".sys.ini")
    assert label(ini, "COM_JLMS_TEACHER_SAVE_SUCCESS") == save
    assert label(ini, "COM_JLMS_RESTORE") == restore
    for cat in (ini, sys):
        assert label(cat, layouts["dashboard"].attrib["title"]) == dashboard
        assert label(cat, layouts["mycourses"].attrib["title"]) == courses
        assert label(cat, layouts["dashboard"].findtext("message")) != label(cat, layouts["mycourses"].findtext("message"))
    site = read(f"component/site/language/{loc}/com_jlms.ini")
    assert label(site, "COM_JLMS_CATEGORY_VISIBLE_COURSE_COUNT_1") == one
    assert label(site, "COM_JLMS_CATEGORY_VISIBLE_COURSE_COUNT") == many
    key = "COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED"
    action = label(ini, key)
    assert label(ini, "COM_JLMS_VIDEO_EMBED") in action
    assert label(ini, "COM_JLMS_VIDEO_SITE_CONSENT") in action
    assert ("valid consent" if loc == "en-GB" else "consenso valido") in action
    legacy = label(ini, "COM_JLMS_VIDEO_CLICK_LEGACY")
    assert ("blocked" if loc == "en-GB" else "bloccati") in legacy

# Backend summary and module badge use Joomla plural rules.
assert "Text::plural('COM_JLMS_PROGRAMME_LESSON_COUNT', count($lessons))" in publication
for token, field in (("MODULE", "modules"), ("LESSON", "lessons")):
    assert f"Text::plural('COM_JLMS_PROGRAMME_{token}_COUNT', count($this->outline['{field}']))" in publication

for locale, module, modules, lesson, lessons in (
    ("en-GB", "module", "modules", "lesson", "lessons"),
    ("it-IT", "modulo", "moduli", "lezione", "lezioni"),
):
    catalog = read(f"component/administrator/language/{locale}/com_jlms.ini")
    for token, one, many in (("MODULE", module, modules), ("LESSON", lesson, lessons)):
        key = f"COM_JLMS_PROGRAMME_{token}_COUNT"
        forms = {1: label(catalog, key + "_1")}
        forms.update({count: label(catalog, key) for count in (0, 2)})
        assert [forms[count] % count for count in (0, 1, 2)] == [f"0 {many}", f"1 {one}", f"2 {many}"]

# The native mail-template name appears through both Joomla language catalogues.
for suffix in (".ini", ".sys.ini"):
    catalog = read(f"component/administrator/language/it-IT/com_jlms{suffix}")
    assert label(catalog, "COM_JLMS_MAIL_COURSE_UPDATED_TITLE") == "Aggiornamento significativo del corso"

print("Localized teacher actions, editorial states, native menu titles, category counts and video policy: OK")
