#!/usr/bin/env python3
"""FE-09 static regression contract: public Joomla teachers directory."""
from pathlib import Path
import xml.etree.ElementTree as ET

root = Path(__file__).resolve().parents[1]
model = (root / "component/site/src/Model/TeachersModel.php").read_text()
view = (root / "component/site/src/View/Teachers/HtmlView.php").read_text()
layout = (root / "component/site/tmpl/teachers/default.php").read_text()
router = (root / "component/site/src/Service/Router.php").read_text()
metadata = root / "component/site/tmpl/teachers/default.xml"
ET.parse(metadata)
assert "TeacherProfiles::available" in model, "Directory must use canonical visibility ACL"
assert "getIdentity()" in model and "getTag()" in model
assert "getStoreId" in model and "getPagination" not in model
assert "t.bio,t.image,t.params_json" in model
assert "user_id" not in model and "email" not in model and "username" not in model
assert "get('Items')" in view and "get('Pagination')" in view
assert "getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site')" in view
controller = (root / 'component/site/src/Controller/DisplayController.php').read_text()
assert "'teachers'" in controller and "in_array(" in controller, 'Teachers directory must be permitted by the frontend controller'
assert "new RouterViewConfiguration('teachers')" in router
assert "new RouterViewConfiguration('teacher')" in router
assert "setParent($teachers)" not in router, "Existing teacher routes must be preserved"
assert "view=teacher&id=" in layout and "Route::_(" in layout
assert "strip_tags" in layout and "$this->escape" in layout
assert "jlms-course-grid" in layout and "jlms-teacher-card" in layout
assert "getPagesLinks()" in layout
assert "teacher->user_id" not in layout and "teacher->email" not in layout
for lang in ("it-IT", "en-GB"):
    catalog = (root / f"component/site/language/{lang}/com_jlms.ini").read_text()
    for key in ("COM_JLMS_TEACHERS", "COM_JLMS_TEACHERS_EMPTY",
                "COM_JLMS_MENU_TEACHERS_TITLE", "COM_JLMS_MENU_TEACHERS_DESC"):
        assert key + "=" in catalog, (lang, key)
print("FE-09 directory static contract OK")

# Visual-07: shared catalogue card, authorised counts, local portraits and menu options.
profile = (root / "component/site/tmpl/teacher/default.php").read_text()
profile_view = (root / "component/site/src/View/Teacher/HtmlView.php").read_text()
edit = (root / "component/site/tmpl/teacheredit/default.php").read_text()
assert "TeacherDisplay::portrait" in layout and "jlms-teacher-avatar--fallback" in layout
assert "visibleTeacherCourseCounts" in view and "visibleTeacherCourseCounts" in profile_view
assert "CatalogSearch::pattern" in model
assert "CatalogPagination::apply" in view and "CatalogPagination::apply" in profile_view
assert "CatalogCard::resolve(__DIR__)" in profile and "!== (int) $this->profile->id" in profile_view
assert "teacher_show_search" in metadata.read_text()
assert "teacher.cancel" in edit and "formnovalidate" in edit and "form.token" in edit
assert "PUBLIC_FIELDS" in (root / "component/site/src/Model/TeachereditModel.php").read_text()

for lang in ("it-IT", "en-GB"):
    catalog = (root / f"component/site/language/{lang}/com_jlms.ini").read_text()
    for key in ("COM_JLMS_TEACHER_IMAGE", "COM_JLMS_COURSE_IMAGE_ALT", "COM_JLMS_COURSE_IMAGE_DECORATIVE",
                "COM_JLMS_DOC06_TEACHER_IMAGE_ALT", "COM_JLMS_DOC06_TEACHER_IMAGE_DECORATIVE",
                "COM_JLMS_TEACHER_WEBSITE", "COM_JLMS_DOC06_TEACHER_WEBSITE", "COM_JLMS_TEACHER_PROFILE_SAVED"):
        assert catalog.count(key + "=") == 1, (lang, key)

# The backend must not render a mutating editor or release another user's checkout.
admin_view = (root / "component/administrator/src/View/Teacher/HtmlView.php").read_text()
admin_edit = (root / "component/administrator/tmpl/teacher/edit.php").read_text()
locked_toolbar = admin_view.split("if ($this->readOnly) {", 1)[1].split("$this->form =", 1)[0]
assert "->checked_out" in admin_view and "$checkedOut !== (int) $actor->id" in admin_view
assert "ToolbarHelper::back('JTOOLBAR_CLOSE'" in locked_toolbar and "return;" in locked_toolbar
assert not any(f"ToolbarHelper::{action}(" in locked_toolbar for action in ("versions", "apply", "save", "cancel"))
locked_layout = admin_edit.split("if ($this->readOnly) {", 1)[1].split("return;", 1)[0]
assert "COM_JLMS_TEACHER_CHECKED_OUT" in locked_layout and "$this->escape" in locked_layout
assert "<form" not in locked_layout and admin_edit.index("return;") < admin_edit.index("<form")
for lang in ("it-IT", "en-GB"):
    admin_catalog = (root / f"component/administrator/language/{lang}/com_jlms.ini").read_text()
    assert admin_catalog.count("COM_JLMS_TEACHER_CHECKED_OUT=") == 1, lang

assert "$params->get('page_title', '')" in (root / "component/site/src/View/Teacher/HtmlView.php").read_text()
assert '$this->escape($this->pageHeading)' in profile

# CORE-10: Joomla Hide skips the term without dropping or orphaning the value.
field_output = profile.split('id="jlms-teacher-fields"', 1)[1].split('COM_JLMS_TEACHER_COURSES', 1)[0]
shown, hidden = field_output.split('if (TeacherDisplay::fieldShowsLabel($field))', 1)[1].split('else :', 1)
assert '<dt>' in shown and '<dd>' in shown and 'TeacherDisplay::fieldHtml($field)' in shown
assert '<dt>' not in hidden and '<dd>' not in hidden and 'TeacherDisplay::fieldHtml($field)' in hidden
