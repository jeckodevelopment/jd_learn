#!/usr/bin/env python3
"""Check JD Learn wording, localization, and pluralization contracts."""
from pathlib import Path
import re
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]

def read(path):
    return (ROOT / path).read_text(encoding="utf-8")


def catalog(scope, lang):
    content = read(f"component/{scope}/language/{lang}/com_jlms.ini")
    return dict(re.findall(r'^([A-Z][A-Z_0-9]+)="(.+)"$', content, re.M))


form = ET.fromstring(read("component/administrator/forms/filter_teachers.xml"))
search = form.find("./fields[@name='filter']/field[@name='search']")
assert search is not None
assert search.get("label") == "COM_JLMS_TEACHERS_SEARCH"
assert search.get("description") == "COM_JLMS_TEACHERS_SEARCH_HELP"

curriculum = read("component/administrator/tmpl/curriculum/default.php")
assert "<legend><?= Text::_('COM_JLMS_CUSTOM_FIELDS') ?></legend>" in curriculum
assert "$fieldset->label === 'JFIELD_CUSTOM_FIELDS'" in curriculum
assert "? 'COM_JLMS_CUSTOM_FIELDS' : $fieldset->label" in curriculum

for key, view in (
    ("COM_JLMS_COURSE_MODULE_COUNT", "course"),
    ("COM_JLMS_TEACHER_VISIBLE_COURSES", "teacher"),
    ("COM_JLMS_MY_CERTIFICATES_COUNT", "mycertificates"),
):
    assert f"Text::plural('{key}'," in read(f"component/site/tmpl/{view}/default.php")

for lang, label, legend, subject, module, cert in (
    ("en-GB", "Search teachers", "Custom fields", "Course update", "module", "certificate available"),
    ("it-IT", "Cerca docenti", "Campi aggiuntivi", "Aggiornamento del corso", "modulo", "attestato disponibile"),
):
    admin = catalog("administrator", lang)
    site = catalog("site", lang)
    assert admin["COM_JLMS_TEACHERS_SEARCH"] == label
    assert "id:123" in admin["COM_JLMS_TEACHERS_SEARCH_HELP"]
    assert admin["COM_JLMS_CUSTOM_FIELDS"] == legend
    mail = "COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED"
    assert admin[mail + "_SUBJECT"] == f"{subject}: {{COURSE_TITLE}}"
    assert set(re.findall(r"\{[A-Z_]+\}", admin[mail + "_BODY"])) == {
        "{USER_FULLNAME}", "{COURSE_TITLE}", "{DASHBOARD_URL}", "{SITE_NAME}",
    }
    assert set(re.findall(r"\{[A-Z_]+\}", admin[mail + "_HTMLBODY"])) == {
        "{USER_FULLNAME_HTML}", "{COURSE_TITLE_HTML}", "{DASHBOARD_URL}", "{SITE_NAME_HTML}",
    }
    for count in (0, 1, 2):
        suffix = "_1" if count == 1 else ""
        for key, singular in (("COM_JLMS_COURSE_MODULE_COUNT", module), ("COM_JLMS_MY_CERTIFICATES_COUNT", cert)):
            rendered = site[key + suffix] % count
            assert rendered.startswith(f"{count} ")
            assert (rendered == f"{count} {singular}") == (count == 1)

profile = read("component/site/tmpl/teacher/default.php")
assert "$this->search !== '' ? 'COM_JLMS_TEACHER_NO_MATCHING_COURSES' : 'COM_JLMS_TEACHER_NO_COURSES'" in profile
provider_form = read("component/administrator/src/Model/CurriculumModel.php")
assert "$field->addAttribute('description', $description)" in provider_form
assert "$field->addAttribute('disabled', 'true')" in provider_form
assert "$option->addAttribute('value', $storedProvider)" in provider_form
assert "$option->addAttribute('disabled', 'true')" in provider_form
for lang, singular, plural in (
    ("en-GB", "visible course", "visible courses"),
    ("it-IT", "corso visibile", "corsi visibili"),
):
    site = catalog("site", lang)
    admin = catalog("administrator", lang)
    for count in (0, 1, 2):
        key = "COM_JLMS_TEACHER_VISIBLE_COURSES" + ("_1" if count == 1 else "")
        assert site[key] % count == f"{count} {singular if count == 1 else plural}"
    assert site["COM_JLMS_TEACHER_NO_MATCHING_COURSES"] != site["COM_JLMS_TEACHER_NO_COURSES"]
    assert admin["COM_JLMS_VIDEO_PROVIDER_STORED_UNAVAILABLE"] % "youtube"
    assert admin["COM_JLMS_VIDEO_PROVIDER_NONE_DESC"] != admin["COM_JLMS_VIDEO_PROVIDER_STORED_UNAVAILABLE_DESC"]

teachers = read("component/administrator/tmpl/teachers/default.php")
assert re.search(
    r"aria-label=.*?escape\(Text::plural\(\s*'COM_JLMS_TEACHER_COURSE_COUNT_FOR',"
    r"\s*\(int\) \$item->course_count,\s*\$item->title\s*\)\)",
    teachers,
    re.S,
)
for lang, singular, plural in (
    ("en-GB", "course assigned to", "courses assigned to"),
    ("it-IT", "corso assegnato a", "corsi assegnati a"),
):
    admin = catalog("administrator", lang)
    key = "COM_JLMS_TEACHER_COURSE_COUNT_FOR"
    for count, suffixes in ((0, ("",)), (1, ("_1", "_ONE")), (2, ("",)), (25, ("",))):
        for suffix in suffixes:
            raw = admin[key + suffix]
            assert raw.startswith("%1$d ") and raw.endswith(" %2$s")
            rendered = raw.replace("%1$d", str(count)).replace("%2$s", "A & B")
            assert rendered == f"{count} {singular if count == 1 else plural} A & B"

print("Teacher search, lesson fieldset, Course update, and frontend plural contracts OK")

access = ET.fromstring(read('component/administrator/access.xml'))
field = access.find("section[@name='field']")
assert field is not None
assert [action.attrib for action in field] == [{'name': 'core.edit.value', 'title': 'JACTION_EDITVALUE'}]

fieldgroup = access.find("section[@name='fieldgroup']")
assert fieldgroup is not None
assert [action.attrib for action in fieldgroup] == [
    {'name': 'core.edit.value', 'title': 'JACTION_EDITVALUE'},
]
assert access.find("section[@name='component']/action[@name='core.edit.value']") is None

for scope in ("administrator", "site"):
    for lang, teacher, course in (
        ("en-GB", "teacher profile", "The course"),
        ("it-IT", "profilo docente", "Il corso"),
    ):
        strings = catalog(scope, lang)
        assert teacher in strings["COM_JLMS_TEACHER_REVISION_CONFLICT"]
        assert strings["COM_JLMS_REVISION_CONFLICT"].startswith(course)

# Completed audio retains native listening/transcript controls without a second completion prompt.
audio = (ROOT / "component/site/tmpl/classroom/default.php").read_text().split(
    "elseif ($selected->kind === 'audio')", 1
)[1].split("elseif ($selected->kind === 'quiz')", 1)[0]
assert '<audio id="jlms-audio-player" controls' in audio and 'id="jlms-audio-transcript"' in audio
assert audio.index("$selectedCompleted") < audio.index("COM_JLMS_LESSON_COMPLETED") < audio.index(
    "elseif ($canMarkComplete)"
) < audio.index('id="jlms-complete-form"')

# Pathway checkboxes follow record-level state-edit permissions on the active list.
pathway_list = (ROOT / "component/administrator/tmpl/pathways/default.php").read_text()
assert "isset($this->stateSelectableIds[(int) $item->id])" in pathway_list
assert "COM_JLMS_PATHWAY_STATE_UNAVAILABLE" in pathway_list

# A rejected publication/archive request renders only static copy and a fixed list link.
# No denied request is dispatched by this check.
paths = (ROOT / "component/administrator/src/Controller/PathwayController.php").read_text()
transition = paths.split("private function transition(", 1)[1].split("private function showStateDeniedNotice(", 1)[0]
assert transition.index("checkToken('post', false)") < transition.index("changeStates($ids, $target)")
assert transition.index("changeStates($ids, $target)") < transition.index("showStateDeniedNotice($target, $message)")
notice = paths.split("private function showStateDeniedNotice(", 1)[1].split("public function trash(", 1)[0]
assert "in_array($target, [1, 2], true)" in notice and "getType() !== 'html'" in notice
assert notice.index("authorise('jlms.pathways.manage', 'com_jlms')") < notice.index("http_response_code(403)")
assert "index.php?option=com_jlms&view=pathways" in notice and "$escape($list)" in notice
assert "COM_JLMS_PATHWAY_STATE_DENIED_NOTICE" in notice and "COM_JLMS_PATHWAY_RETURN_TO_LIST" in notice

# Delegated curriculum editors retain the outline, not dead lesson links.
preview_model = (ROOT / "component/administrator/src/Model/CoursepreviewModel.php").read_text()
preview_layout = (ROOT / "component/administrator/tmpl/coursepreview/default.php").read_text()
assert "authorise('jlms.materials.manage', 'com_jlms.course.' . $courseId)" in preview_model
assert preview_model.index("if ($lessonId && !$canPreviewLesson)") < preview_model.index("->previewLists(")
assert "COM_JLMS_COURSE_PREVIEW_LESSON_PERMISSION" in preview_model
assert "COM_JLMS_COURSE_PREVIEW_LESSON_PERMISSION" in preview_layout
assert preview_layout.index("if ($this->preview['lesson_preview_available'])") < preview_layout.index(
    "'&lesson_id=' . (int) $entry->id")
