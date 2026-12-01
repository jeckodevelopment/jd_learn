#!/usr/bin/env python3
"""CAT-02: public preview affordances must match the server's text and document policy."""
from pathlib import Path

root = Path(__file__).resolve().parents[1]
template = (root / "component/site/tmpl/course/default.php").read_text()
catalog = (root / "component/administrator/src/Application/CatalogService.php").read_text()
publication = (root / "component/administrator/src/Application/PublicationService.php").read_text()
readiness = (root / "component/administrator/src/Domain/PublicationReadiness.php").read_text()
curriculum = (root / "component/administrator/src/Application/CurriculumService.php").read_text()
lesson_form = (root / "component/administrator/forms/curriculum_lesson.xml").read_text()
link_guard = "!empty($this->item['public_previews']) && in_array((string) $lesson->kind, ['text', 'document'], true) && (int) $lesson->preview === 1"
assert link_guard in " ".join(template.split()), "Public preview link must require a supported lesson type, an enabled course rule and lesson preview flag"
assert "l.kind IN ('text', 'document')" in catalog, "Server must enforce the same text/document preview policy"
assert "l.preview = 1" in catalog and "if (!$rules['public_previews'])" in catalog, "Server preview opt-ins must remain enforced"
assert "['text', 'document']" in curriculum, "Lesson authoring must allow explicit text/document previews"
assert "!in_array($lesson->kind, ['text', 'document'], true)" in publication, "Publication must accept only text/document preview lessons"
assert "$publicPreviewLessonIds" in readiness and "['text', 'document']" in readiness, "Readiness must match selected lesson preview policy"
assert 'showon="kind:text,document"' in lesson_form, "Authoring form must expose the preview flag for both lesson types"
print("CAT-02 text/document public preview authoring, publication and route policy: OK")
