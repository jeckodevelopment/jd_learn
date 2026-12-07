#!/usr/bin/env python3
"""SECDEV-02 CORE-05/06/09: fail-closed contracts for native UI, languages and tags.

Source-level checks only: no claim that every override, locale or tag ACL has
been accepted in a real Joomla installation.
"""
from __future__ import annotations

from pathlib import Path
import re
import sys

ROOT = Path(__file__).resolve().parents[1]
VARIABLES = (
    "--jlms-color-primary", "--jlms-color-text", "--jlms-color-surface",
    "--jlms-space-unit", "--jlms-radius", "--jlms-content-width",
)
VIEW_ROOTS = ("#jlms-courses", "#jlms-categories", "#jlms-dashboard", "#jlms-pathways")
REQUIRED_LANG_KEYS = (
    "COM_JLMS", "COM_JLMS_COURSES", "COM_JLMS_INVALID_COURSE",
)


def ini_keys(contents: str) -> dict[str, int]:
    counts: dict[str, int] = {}
    for line in contents.splitlines():
        if not line or line.lstrip().startswith((";", "#")):
            continue
        match = re.match(r"^([A-Z][A-Z0-9_]+)=", line)
        if match:
            key = match.group(1)
            counts[key] = counts.get(key, 0) + 1
    return counts


def validate(root: Path) -> list[str]:
    errors: list[str] = []
    css = (root / "component/media/css/site.css").read_text(encoding="utf-8")
    guide = (root / "docs/FRONTEND_CSS.md").read_text(encoding="utf-8")
    for variable in VARIABLES:
        if variable not in css or variable not in guide:
            errors.append(f"CORE-05: missing documented CSS variable {variable}")
    for selector in VIEW_ROOTS:
        if selector not in css:
            errors.append(f"CORE-05: missing public view root {selector}")
    if "templates/NOME/html/com_jlms/courses/default.php" not in guide:
        errors.append("CORE-05: native Joomla override example missing")
    for locale in ("it-IT", "en-GB"):
        admin = root / f"component/administrator/language/{locale}/com_jlms.ini"
        site = root / f"component/site/language/{locale}/com_jlms.ini"
        for language_file in (admin, site):
            keys = ini_keys(language_file.read_text(encoding="utf-8"))
            for key in REQUIRED_LANG_KEYS:
                if keys.get(key) != 1:
                    errors.append(f"CORE-06: missing or duplicate {key} in {language_file.relative_to(root)}")
    content_helper = (root / "component/site/src/Helper/PublicContentPreparation.php").read_text(encoding="utf-8")
    public_content_contexts = (
        "com_jlms.course", "com_jlms.teacher", "com_jlms.category", "com_jlms.pathway",
    )
    for context in public_content_contexts:
        if f"'{context}'" not in content_helper:
            errors.append(f"CORE-11: public content context is not allowlisted: {context}")
    if "'com_jlms.lesson'" not in content_helper:
        errors.append("CORE-11: lesson content context is not allowlisted for gated previews/classroom")
    course_view = (root / "component/site/src/View/Course/HtmlView.php").read_text(encoding="utf-8")
    teacher_view = (root / "component/site/src/View/Teacher/HtmlView.php").read_text(encoding="utf-8")
    pathway_view = (root / "component/site/src/View/Pathway/HtmlView.php").read_text(encoding="utf-8")
    classroom_view = (root / "component/site/src/View/Classroom/HtmlView.php").read_text(encoding="utf-8")
    teacher_model = (root / "component/site/src/Model/TeacherModel.php").read_text(encoding="utf-8")
    finder = (root / "plugins/finder/jlms/src/Extension/Jlms.php").read_text(encoding="utf-8")
    for token in ("ContentPrepareEvent", "onContentPrepare", "PluginHelper::importPlugin('content')",
                  "CoursePresentation::html($item->text)", "com_jlms.course", "com_jlms.teacher"):
        if token not in content_helper:
            errors.append(f"CORE-11: missing guarded public content plugin contract {token}")
    if "PublicContentPreparation::html(" not in course_view or "PublicContentPreparation::html(" not in teacher_view:
        errors.append("CORE-11: public course/teacher views must prepare editorial content")
    if "PublicContentPreparation::html(" not in pathway_view:
        errors.append("CORE-11: public pathway view must prepare editorial content")
    pathway_model = (root / "component/site/src/Model/PathwayModel.php").read_text(encoding="utf-8")
    pathway_authorization = pathway_model.find("getPathwayService()")
    pathway_detail = pathway_model.find("->detail(")
    pathway_dispatch = pathway_view.find("PublicContentPreparation::html(")
    if (
        pathway_authorization < 0 or pathway_detail < pathway_authorization or pathway_dispatch < 0
        or pathway_dispatch < pathway_view.find("$this->item = $this->get('Item')")
    ):
        errors.append("CORE-11: pathway dispatch must follow its service publication/ACL/language gate")
    if (
        "foreach ($this->item['fields'] as &$positionFields)" not in course_view
        or "($field->type ?? '') !== 'editor'" not in course_view
        or "foreach ($this->profile->fields as $field)" not in teacher_view
        or "($field->type ?? '') !== 'editor'" not in teacher_view
    ):
        errors.append("CORE-11: public course/teacher editor fields must run content plugins after field filtering")
    category_view = (root / "component/site/src/View/Category/HtmlView.php").read_text(encoding="utf-8")
    lesson_preview_model = (root / "component/site/src/Model/LessonpreviewModel.php").read_text(
        encoding="utf-8"
    )
    category_authorization = category_view.find("getCatalogService()->category(")
    category_dispatch = category_view.find("PublicContentPreparation::html(")
    if (
        category_authorization < 0
        or category_dispatch < 0
        or category_authorization > category_dispatch
        or "if ($guestCategory)" not in category_view
    ):
        errors.append("CORE-11: category content plugins must run only after public category authorization")
    category_source = category_view.find("$this->category->description = PublicContentPreparation::html(")
    category_view_load = category_view.find("$this->category = $this->getModel()->getCategory()")
    if category_source < 0 or category_view_load < 0 or category_source < category_view_load:
        errors.append("CORE-11: category description dispatch must follow the category model access check")
    preview_authorization = lesson_preview_model.find("$service->publicLessonPreview(")
    preview_dispatch = lesson_preview_model.find("PublicContentPreparation::publicLessonPreview(")
    if (
        preview_authorization < 0
        or preview_dispatch < 0
        or preview_authorization > preview_dispatch
        or "$lesson->id" not in lesson_preview_model[preview_dispatch:]
        or "$lesson" not in lesson_preview_model[preview_dispatch:]
    ):
        errors.append("CORE-11: public lesson preview content plugins must follow the preview access gate")
    classroom_dispatch = classroom_view.find("PublicContentPreparation::classroomLessonBody(")
    classroom_transcript_dispatch = classroom_view.find(
        "PublicContentPreparation::classroomLessonTranscript("
    )
    classroom_field_dispatch = classroom_view.find("PublicContentPreparation::classroomLessonField(")
    classroom_item_load = classroom_view.find("$this->item = $this->get('Item')")
    classroom_unlock_guards = (
        classroom_view.find("empty($lesson->prerequisite_blocked)"),
        classroom_view.find("empty($lesson->schedule_blocked)"),
    )
    classroom_template = (root / "component/site/tmpl/classroom/default.php").read_text(encoding="utf-8")
    # CORE-11 body, transcript and Editor-field dispatch follows classroom access guards
    if (
        classroom_dispatch < 0
        or classroom_transcript_dispatch < 0
        or classroom_field_dispatch < 0
        or "($field['type'] ?? '') !== 'editor'" not in classroom_view
        or "($field['type'] ?? '') === 'editor'" not in classroom_template
        or classroom_item_load < 0
        or any(
            guard < classroom_item_load
            or guard > classroom_dispatch
            or guard > classroom_transcript_dispatch
            or guard > classroom_field_dispatch
            for guard in classroom_unlock_guards
        )
    ):
        errors.append("CORE-11: classroom body/transcript/Editor plugins must run after access resolution and only for unlocked lessons")
    if "FieldsHelper::getFields('com_jlms.teacher'" not in teacher_model or "field->language" not in teacher_model:
        errors.append("CORE-10: teacher field language scoping lost")
    if "CASE WHEN a.language" not in finder or "cat.language" not in finder:
        errors.append("CORE-14: effective course/category search language lost")
    table = (root / "component/administrator/src/Table/CourseTable.php").read_text(encoding="utf-8")
    installer = (root / "component/administrator/src/Infrastructure/EditorialInstaller.php").read_text(encoding="utf-8")
    for token in (
        "TaggableTableInterface", "TaggableTableTrait",
        "use TaggableTableTrait;", "com_jlms.course",
    ):
        if token not in table:
            errors.append(f"CORE-09: native table tag integration removed: {token}")
    for token in ("new ContentType($db)", "com_jlms.", "core_content_item_id", "core_catid"):
        if token not in installer:
            errors.append(f"CORE-09: Joomla content-type mapping removed: {token}")
    pathway_table = (root / "component/administrator/src/Table/PathwayTable.php").read_text(encoding="utf-8")
    pathway_model = (root / "component/administrator/src/Model/PathwayModel.php").read_text(encoding="utf-8")
    pathway_form = (root / "component/administrator/forms/pathway.xml").read_text(encoding="utf-8")
    pathway_view = (root / "component/administrator/src/View/Pathway/HtmlView.php").read_text(
        encoding="utf-8"
    )
    if "ToolbarHelper::versions('com_jlms.pathway', $id)" not in pathway_view:
        errors.append("CORE-16: pathway editor must expose Joomla version history for saved records")
    if "implements VersionableModelInterface" not in pathway_model:
        errors.append("CORE-16: pathway model must implement Joomla version history")

    for token in ("TaggableTableInterface", "use TaggableTableTrait;", "com_jlms.pathway"):
        if token not in pathway_table:
            errors.append(f"CORE-09: pathway Joomla taggable table contract removed: {token}")
    for token in ("'pathway' => 'PathwayTable'", "default => 'description'"):
        if token not in installer:
            errors.append(f"CORE-09: pathway UCM mapping removed: {token}")
    if 'name="tags" type="tag"' not in pathway_form or "getTagIds((int) $item->id, $this->typeAlias)" not in pathway_model:
        errors.append("CORE-09: pathway native tag editor field or rehydration removed")
    if "PluginHelper::importPlugin('behaviour', 'taggable')" not in pathway_model or "'tags'," not in pathway_model:
        errors.append("CORE-09: pathway native tag persistence hook removed")
    teacher_table = (root / "component/administrator/src/Table/TeacherTable.php").read_text(encoding="utf-8")
    teacher_form = (root / "component/administrator/forms/teacher.xml").read_text(encoding="utf-8")
    admin_teacher = (root / "component/administrator/src/Model/TeacherModel.php").read_text(encoding="utf-8")
    for token in ("TaggableTableInterface", "use TaggableTableTrait;", "com_jlms.teacher"):
        if token not in teacher_table:
            errors.append(f"CORE-09: teacher Joomla tagging contract removed: {token}")
    if 'name="catid"' in teacher_form or 'extension="com_jlms.teacher"' in teacher_form:
        errors.append("CORE-01: technical category must not be exposed in the teacher form")
    if 'name="tags" type="tag"' not in teacher_form:
        errors.append("CORE-09: native teacher tag field missing")
    teacher_filters = (root / "component/administrator/forms/filter_teachers.xml").read_text(encoding="utf-8")
    teacher_list = (root / "component/administrator/tmpl/teachers/default.php").read_text(encoding="utf-8")
    if 'name="category_id"' in teacher_filters or "category_title" in teacher_filters + teacher_list:
        errors.append("CORE-01: technical category must not be exposed in the teacher list")
    for token in ("'catid', 'state', 'access', 'language', 'tags'", "'tags',",
                  "getTagIds((int) $item->id, $this->typeAlias)"):
        if token not in admin_teacher:
            errors.append(f"CORE-04/09: teacher editor tag/ACL contract removed: {token}")
    for path in (
        "component/administrator/src/Table/TeacherTable.php",
        "component/administrator/src/Table/PathwayTable.php",
        "component/administrator/src/Model/PathwayModel.php",
    ):
        source = (root / path).read_text(encoding="utf-8")
        if "ancestor.published = -2" not in source:
            errors.append(f"CORE-01/04: nested trashed category guard missing: {path}")
    return errors


def self_test() -> None:
    assert ini_keys("AA=one\nBB=two\nAA=three\n; AA=comment\n") == {"AA": 2, "BB": 1}
    assert ini_keys("COM_JLMS=\"JD Learn\"\n# note\n") == {"COM_JLMS": 1}
    assert not ini_keys("only prose\n;ignored=true\n")


if __name__ == "__main__":
    if "--self-test" in sys.argv:
        self_test()
        print("SECDEV-02 native UI, language and tags negative fixtures: OK")
    else:
        issues = validate(ROOT)
        for issue in issues:
            print(issue, file=sys.stderr)
        if issues:
            sys.exit(1)
        print("SECDEV-02 CORE-05/06/09 native source contracts: OK (Joomla acceptance separate)")
