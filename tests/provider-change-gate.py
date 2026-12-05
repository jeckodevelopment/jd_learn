#!/usr/bin/env python3
"""PBASE-03: positive and negative provider maintenance fixtures."""
from pathlib import Path
import sys
import unittest

ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT / "tools"))
from provider_change_gate import maintenance_errors, provider_scope  # noqa: E402


def edit(*paths):
    return {path: (b"old", b"new") for path in paths}


YOUTUBE = "plugins/jlmsvideo/youtube/src/Extension/Youtube.php"
VIMEO = "plugins/jlmsvideo/vimeo/media/js/player.js"
MANIFEST = "plugins/jlmsvideo/youtube/youtube.xml"
SHARED = "libraries/jlms/src/Video/VideoProviderInterface.php"
CONTRACT = "docs/VIDEO_PROVIDER_ROLES_1.0.0.md"
MANUAL = "docs/VIDEO.md"
CHANGELOG = "CHANGELOG.md"
TEST = "tests/video-http.py"
YOUTUBE_GUIDE = "plugins/jlmsvideo/youtube/docs/README.md"
VIMEO_GUIDE = "plugins/jlmsvideo/vimeo/docs/README.md"


class ProviderMaintenanceTest(unittest.TestCase):
    def test_unrelated_and_doc_only(self):
        self.assertEqual([], maintenance_errors(edit("component/site/tmpl/course/default.php")))
        self.assertEqual([], maintenance_errors(edit(YOUTUBE_GUIDE, MANUAL)))

    def test_missing_all_artifacts(self):
        errors = maintenance_errors(edit(YOUTUBE))
        self.assertEqual(5, len(errors))
        for path in (CONTRACT, MANUAL, CHANGELOG, YOUTUBE_GUIDE):
            self.assertIn("update " + path, errors)

    def test_complete_provider_change(self):
        self.assertEqual([], maintenance_errors(edit(
            YOUTUBE, CONTRACT, MANUAL, CHANGELOG, YOUTUBE_GUIDE, TEST,
        )))

    def test_two_providers(self):
        changes = edit(YOUTUBE, VIMEO, CONTRACT, MANUAL, CHANGELOG, TEST, YOUTUBE_GUIDE)
        self.assertEqual(["update " + VIMEO_GUIDE], maintenance_errors(changes))
        changes.update(edit(VIMEO_GUIDE))
        self.assertEqual([], maintenance_errors(changes))

    def test_shared_contract(self):
        self.assertEqual([], maintenance_errors(edit(SHARED, CONTRACT, MANUAL, CHANGELOG, TEST)))
        self.assertEqual(4, len(maintenance_errors(edit(SHARED))))

    def test_deletion_and_empty_update(self):
        changes = edit(YOUTUBE, CONTRACT, MANUAL, CHANGELOG, YOUTUBE_GUIDE, TEST)
        changes[YOUTUBE] = (b"old", None)
        changes[YOUTUBE_GUIDE] = (b"old", None)
        changes[TEST] = (b"old", b" ")
        self.assertEqual(2, len(maintenance_errors(changes)))

    def test_irrelevant_test_and_gate_self_edit(self):
        changes = edit(YOUTUBE, CONTRACT, MANUAL, CHANGELOG, YOUTUBE_GUIDE,
                       "tests/calendar.php", "tests/provider-change-gate.py")
        self.assertEqual(["add or update a relevant provider regression test"], maintenance_errors(changes))

    def test_manifest_version_date_only(self):
        before = b'<extension><version>1.0.0</version><config><field name="test"/></config></extension>'
        after = b'<extension><version>1.0.1</version><creationDate>2026-12-05</creationDate><config><field name="test"/></config></extension>'
        self.assertEqual((set(), False), provider_scope({MANIFEST: (before, after)}))
        self.assertEqual([], maintenance_errors({MANIFEST: (before, after)}))

    def test_manifest_behavior(self):
        before = b'<extension><version>1.0.0</version><config><field name="test"/></config></extension>'
        after = before.replace(b'name="test"', b'name="changed"')
        self.assertEqual(({"youtube"}, False), provider_scope({MANIFEST: (before, after)}))
        self.assertEqual(5, len(maintenance_errors({MANIFEST: (before, after)})))

    def test_manifest_add_remove(self):
        manifest = b'<extension><config/></extension>'
        self.assertEqual(({"youtube"}, False), provider_scope({MANIFEST: (None, manifest)}))
        self.assertEqual(({"youtube"}, False), provider_scope({MANIFEST: (manifest, None)}))


if __name__ == "__main__":
    unittest.main()
