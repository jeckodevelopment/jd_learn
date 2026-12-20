#!/usr/bin/env python3
"""FE-03: classroom presentation and CSS/JS contract smoke checks."""
from pathlib import Path
import re
ROOT = Path(__file__).resolve().parents[1]
view = (ROOT / "component/site/tmpl/classroom/default.php").read_text()
service = (ROOT / "component/administrator/src/Application/LearningService.php").read_text()
js = (ROOT / "component/media/js/classroom-outline.js").read_text()
css = (ROOT / "component/media/css/site.css").read_text()

for old in ('id="jlms-classroom"', 'id="jlms-classroom-outline-toggle"',
            'id="jlms-classroom-outline"', 'id="jlms-lesson-content"',
            'id="jlms-progress-meter"', 'id="jlms-classroom-dashboard"'):
    assert old in view, old
assert 'class="jlms-classroom-module"' in view
assert '<details id="jlms-classroom-module-' in view
assert '<summary class="jlms-classroom-module__summary">' in view
assert re.search(r"if\s*\(\$currentModule\)\s*:\s*\?>\s*</ol></details>", view)
assert '$selectedModule === $currentModule' in view
assert 'id="jlms-classroom-teachers"' in view
assert "TeacherProfiles::current($this->db, $actor, $language, (int) $course->id)" in service
assert "'teachers' => $publicTeachers" in service
assert 'ResizeObserverClass' in js and 'observer.observe(classroom)' in js
assert "matchMedia?.('(max-width: 48rem)')" in js
assert "outline.hidden = !expanded" in js and "toggle.hidden = false" in js
assert 'aria-expanded' in js
assert 'container: jlms-classroom / inline-size' in css
assert '@container jlms-classroom (max-width: 48rem)' in css
assert '--jlms-classroom-sticky-offset' in css
assert 'position: static' in css and 'position: sticky' in css
for task in ('lesson.complete', 'attachment.download', 'video', 'quiz'):
    assert task in view, task
# SCR-06: manual video completion exists only for an explicitly authored
# manual video rule and still uses the CSRF-protected native completion action.
assert "$selected->completion_rule === 'manual'" in view
assert "$selected->provider_key === 'youtube' && $selected->completion_rule === 'video_coverage'" in view
video_region = view.split('id="jlms-video-region"', 1)[1].split('id="jlms-video-speed-control"', 1)[0]
assert 'id="jlms-complete-form"' in video_region
assert 'name="task" value="lesson.complete"' in video_region
assert "HTMLHelper::_('form.token')" in video_region
# SCR-08: explicit local alternative is a same-site course-scoped navigation,
# not an external player link and not a completion endpoint.
assert 'id="jlms-video-alternative"' in view
assert "if (!empty($item['video_alternative']))" in view
alt_section = view.split('id="jlms-video-alternative"', 1)[1].split('id="jlms-player-status"', 1)[0]
assert "'&lesson_id=' . (int) $item['video_alternative']['id']" in alt_section
assert "COM_JLMS_VIDEO_ALTERNATIVE_NO_CREDIT" in alt_section
assert 'task=video.playback' not in alt_section
assert 'video_alternative' in service
assert "in_array($entry->kind, ['text', 'document', 'audio'], true)" in service
# #2138: availability of the promotional sheet is independent of classroom access.
assert re.search(r"if \(\$item\['presentation_available'\]\)\s*:\s*\?>\s*<a id=\"jlms-classroom-back\"", view)
assert "'presentation_available' => $this->catalog->presentationAvailable(" in service
# #2125: consultative readings use visit labels for both the server rendering and the JS receipt.
classroom_view = (ROOT / "component/site/src/View/Classroom/HtmlView.php").read_text()
assert "'COM_JLMS_LESSON_VISITED' : 'COM_JLMS_LESSON_NOT_VISITED'" in view
assert "$consultationMode && $entryVisited => 'active'" in view
assert "$consultationMode ? 'COM_JLMS_LESSON_VISITED' : 'COM_JLMS_LESSON_IN_PROGRESS'" in classroom_view
assert "useScript('com_jlms.lessonProgress')" in classroom_view
for locale in ("en-GB", "it-IT"):
    strings = (ROOT / f"component/site/language/{locale}/com_jlms.ini").read_text()
    for key in ("COM_JLMS_LESSON_VISITED", "COM_JLMS_LESSON_NOT_VISITED"):
        assert strings.count(f"{key}=") == 1, (locale, key)
print('FE-03 classroom responsive outline and compatibility: OK')

# Visual-03: both layouts preserve explicit collapse and public preview separation.
assert 'grid-template-columns: minmax(0, 7fr) minmax(0, 3fr)' in css
assert '[id="jlms-classroom-outline"][hidden] + [id="jlms-lesson-content"]' in css
preview = (ROOT / "component/site/tmpl/lessonpreview/default.php").read_text()
preview_model = (ROOT / "component/site/src/Model/LessonpreviewModel.php").read_text()
assert "TeacherProfiles::current" in preview_model
assert "$course->title" in preview and "COM_JLMS_BACK_TO_COURSE" in preview
assert "attachment.publiclessonpreview" in preview
for private_hook in ("lesson.complete", "video.playback", "enrollment_id", 'id="jlms-player"'):
    assert private_hook not in preview, private_hook

# Visual-03: locked entries never become links; status and requirement are separate.
assert "$entry->schedule_state === 'available' && empty($entry->prerequisite_blocked)" in view
assert "COM_JLMS_LESSON_NOT_STARTED" in view
assert "<summary><?= Text::_('COM_JLMS_COURSE_MATERIALS') ?>" in view
assert "$lesson->duration_ms" in preview
assert "l.duration_ms" in (ROOT / "component/administrator/src/Application/CatalogService.php").read_text()
assert ":where(.jlms-lesson__body, #jlms-lesson-body)" in css
for language in ("it-IT", "en-GB"):
    assert (ROOT / f"component/site/language/{language}/com_jlms.ini").read_text().count("COM_JLMS_LESSON_NOT_STARTED=") == 1
