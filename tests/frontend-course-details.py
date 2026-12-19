#!/usr/bin/env python3
"""FE-02 source contract: public outline, course CTA and responsive layout.

A structural check only. Joomla/ACL and cross-template acceptance remain manual.
"""
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
VIEW = (ROOT / "component/site/tmpl/course/default.php").read_text()
SERVICE = (ROOT / "component/administrator/src/Application/CatalogService.php").read_text()
STYLE = (ROOT / "component/media/css/site.css").read_text()

# Existing enrollment flows must survive moving the form; no second form/CTA.
for hook in ('id="jlms-course-access"', 'id="jlms-course-login"',
             'id="jlms-start-form"', 'id="jlms-enrollment-request-form"',
             'id="jlms-course-facts"', 'id="jlms-course-outline"',
             'id="jlms-course-materials"', 'id="jlms-course-teachers"',
             'id="jlms-course-back"'):
    assert VIEW.count(hook) == 1, (hook, VIEW.count(hook))
for task in ('enrollment.start', 'enrollment.request'):
    assert VIEW.count('name="task" value="' + task + '"') == 1, task
assert VIEW.count("HTMLHelper::_('form.token')") == 2
assert VIEW.index('id="jlms-course-summary"') < VIEW.index('id="jlms-course-sidebar"')
assert VIEW.index('id="jlms-course-main"') < VIEW.index('id="jlms-course-sidebar"')
assert VIEW.index('id="jlms-course-description"') < VIEW.index('id="jlms-course-fields-after-content"') < VIEW.index('id="jlms-course-sidebar"')
assert VIEW.index('id="jlms-course-sidebar"') < VIEW.index('id="jlms-course-outline"')
assert VIEW.count('<details id="jlms-module-') == 1
assert VIEW.count('</details>') == 1
assert 'moduleIndex++ === 0' in VIEW
assert 'id="jlms-lesson-' in VIEW and 'jlms-lesson__title' in VIEW
assert 'jlms-lesson__public-preview' in VIEW
assert "CoursePresentation::fromSnapshot(" not in VIEW  # view model still supplies safe presentation

# #1773 / #1934: explicit terminal/suspended notices replace the generic
# eligibility copy, retaining the existing unavailability hook for overrides.
assert "($this->enrollmentState['access'] ?? null) === 'suspended'" in VIEW
assert "($this->enrollmentState['enrollment_status'] ?? null) === 'cancelled'" in VIEW
assert re.search(r'\$showAccessText\s*=\s*!\$isEnrollmentSuspended\s*&&\s*!\$isEnrollmentCancelled'
                 r"\s*&&\s*!\$this->pendingApproval\s*&&\s*\$this->approvalStatus !== 'rejected';", VIEW)
assert 'if ($showAccessText) :' in VIEW
assert "Text::_($unavailableEnrollmentLabel)" in VIEW
assert "$isEnrollmentSuspended => 'COM_JLMS_COURSE_ENROLLMENT_SUSPENDED'" in VIEW
assert "$isEnrollmentCancelled => 'COM_JLMS_COURSE_ENROLLMENT_CANCELLED'" in VIEW
for lang in ('it-IT', 'en-GB'):
    ini = (ROOT / 'component/site/language' / lang / 'com_jlms.ini').read_text()
    for state in ('SUSPENDED', 'CANCELLED'):
        assert ini.count(f'COM_JLMS_COURSE_ENROLLMENT_{state}="') == 1, (lang, state)

# Public server projection: only identifiers, titles and schedule metadata,
# no lesson body, attachment URL, provider video details or private quiz.
rows = SERVICE.split('private function outlineRows(', 1)[1].split('public function outline(', 1)[0]
rows = re.sub(r"""(['"])\s*\.\s*\1""", '', rows)
assert "->select('id, title')" in rows
assert re.search(r"->select\(\s*\(*\s*'id, module_id, title, kind, required, preview, publish_up, publish_down, release_after_days, completion_rule, '", rows)
assert 'l.body' not in rows and "l.video" not in rows
outline = SERVICE.split('public function outline(', 1)[1].split('public function publicLessonPreview', 1)[0]
assert outline.index('$this->course($actor, $language, $id)') < outline.index('$this->metadataCache?->outline(')
assert 'LessonAvailability::state(' in outline
assert "=== 'available'" in outline and "if (!$publishable)" in outline
assert "catch (\\InvalidArgumentException $exception)" in outline
assert outline.index('$this->metadataCache?->outline(') < outline.index('LessonAvailability::state(')
assert "TeacherProfiles::current(" in outline

for css in ('[id="jlms-course-layout"]', "grid-template-areas: \"main sidebar\" \"supplement sidebar\"",
            'grid-template-areas: "main" "sidebar" "supplement"', '[id="jlms-course-sidebar"]',
            "position: sticky", "position: static", "@container jlms-course-page",
            ":where(#jlms-course-outline) .jlms-module__summary:focus-visible"):
    assert css in STYLE, css
print("FE-02 public course detail layout and protection contracts: OK")

# Visual-02: native identity and cover precede the sidebar; the access form
# appears once and comes before the public outline in reading order.
assert VIEW.index('id="jlms-course-teachers"') < VIEW.index('id="jlms-course-layout"')
assert VIEW.index('id="jlms-course-main"') < VIEW.index('id="jlms-course-cover"')
assert VIEW.index('id="jlms-course-access"') < VIEW.index('id="jlms-course-facts"')
assert VIEW.index('id="jlms-course-completion"') < VIEW.index('id="jlms-course-supplemental"')
assert 'jlms-teacher-avatar--fallback' in VIEW
assert 'COM_JLMS_COURSE_MODULE_COUNT' in VIEW
assert 'object-fit: contain' in STYLE

# #1503: scope the public coverage hint to visible, required tracked videos.
assert "AND required = 1 AND completion_rule = 'video_coverage'" in rows
assert "JSON_EXTRACT(params_json, '$.video_threshold_basis_points')" in rows
assert "THEN params_json" not in rows
assert "$this->item['completion']" in VIEW and "['required_video_thresholds']" in VIEW
assert "if ($completionVideoLabel !== '')" in VIEW
