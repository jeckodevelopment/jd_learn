#!/usr/bin/env python3
"""Check the inventory of non-obvious Joomla form controls and IT/EN help."""
import re
from pathlib import Path
from xml.etree import ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
ADMIN = ROOT / "component/administrator"
INVENTORY = {'config': ['catalog_page_size',
            'catalog_default_order',
            'video_external_policy',
            'video_storage_root',
            'video_ffprobe_path',
            'video_max_mib',
            'video_delivery_mode',
            'material_max_mib',
            'material_php_delivery',
            'material_scan_required',
            'certificate_heading',
            'certificate_subheading',
            'certificate_footer',
            'certificate_accent_color',
            'mail_teacher_assignment_enabled',
            'mail_approval_enabled',
            'mail_rejection_enabled',
            'save_history',
            'history_limit'],
 'course': ['version_note',
            'presentation_image_alt',
            'presentation_image_decorative',
            'presentation_objectives',
            'presentation_audience',
            'presentation_difficulty',
            'catalog_access',
            'content_access',
            'presentation_seo_title',
            'presentation_seo_description',
            'calendar_publish_up',
            'calendar_publish_down',
            'calendar_starts_at',
            'calendar_ends_at'],
 'curriculum_lesson': ['module_id',
                       'required_lesson_ids',
                       'required',
                       'publish_up',
                       'publish_down',
                       'provider_key',
                       'source_reference',
                       'privacy_hash',
                       'duration_mode'],
 'quiz': ['required_lesson_ids',
          'required',
          'assessment',
          'threshold',
          'max_attempts',
          'time_minutes',
          'retry_minutes',
          'selection_mode',
          'draw_count',
          'shuffle_questions',
          'shuffle_options',
          'feedback_policy',
          'revision_id',
          'points'],
 'question': ['kind', 'default_points', 'correct', 'explanation'],
 'pathway': ['cover_alt', 'cover_decorative', 'course_id', 'ordering'],
 'teacher': ['image_alt', 'image_decorative', 'website', 'user_id'],
 'material_upload': ['lesson_id', 'upload'],
 'courseoperations': ['reason', 'confirmation'],
 'enrollmentmigration': ['confirmation'],
 'enrollmentstate': ['confirmation'],
 'manualenrollment': ['confirmation'],
 'quizextend': ['confirmation'],
 'quizreview': ['confirmation']}
FORM_CONTRACTS = {
    ("config", "catalog_page_size"): ("6", "9", "12", "24"),
    ("config", "video_max_mib"): ("1", "250", "MiB"),
    ("config", "material_max_mib"): ("1", "20", "MiB"),
    ("config", "history_limit"): ("0", "20"),
    ("quiz", "threshold"): ("0", "70", "100"),
    ("quiz", "points"): ("1", "10000"),
    ("quiz", "max_attempts"): ("0", "3", "100"),
    ("quiz", "time_minutes"): ("0", "1440"),
    ("quiz", "retry_minutes"): ("0", "10080"),
    ("quiz", "draw_count"): ("1", "200"),
    ("pathway", "ordering"): ("0", "9999"),
    ("courseoperations", "reason"): ("500",),
}


def catalog(locale):
    lines = (ADMIN / "language" / locale / "com_jlms.ini").read_text(
        encoding="utf-8"
    ).splitlines()
    result = {}
    for line in lines:
        if line.startswith("COM_JLMS_DOC06_"):
            key, text = line.split('="', 1)
            assert text.endswith('"') and key not in result, (locale, key)
            result[key] = text[:-1]
    return result


def main():
    it, en = (catalog(locale) for locale in ("it-IT", "en-GB"))
    seen = set()
    for form, names in INVENTORY.items():
        path = ADMIN / ("config.xml" if form == "config" else f"forms/{form}.xml")
        fields = list(ET.parse(path).iter("field"))
        for name in names:
            matches = [field for field in fields if field.get("name") == name]
            assert len(matches) == 1, (form, name)
            field = matches[0]
            key = field.get("description")
            assert key and key.startswith("COM_JLMS_DOC06_"), (form, name)
            assert field.get("label") and field.get("type") != "hidden", (form, name)
            assert key not in seen and key in it and key in en, key
            seen.add(key)
            assert it[key] != en[key], key
            for value in (it[key], en[key]):
                assert len(value) >= 35 and not any(mark in value for mark in '<>"'), key
                for expected in FORM_CONTRACTS.get((form, name), ()):
                    assert re.search(rf"(?<!\w){expected}(?!\w)", value), (key, expected)
                if (form, name) in FORM_CONTRACTS:
                    for attribute in ("min", "max", "default", "maxlength"):
                        number = field.get(attribute, "")
                        if number.isdigit():
                            assert re.search(rf"(?<!\w){number}(?!\w)", value), (key, attribute)
    assert seen == set(it) == set(en), (seen ^ set(it), seen ^ set(en))
    question = ET.parse(ADMIN / "forms/question.xml").getroot()
    options = question.find(".//field[@name='options']")
    assert options is not None
    correct = options.find(".//field[@name='correct']")
    assert correct is not None
    config = ET.parse(ADMIN / "config.xml").getroot()
    logo = config.find(".//field[@name='certificate_logo']")
    assert logo is not None
    for locale, invalid_answer in (("it-IT", "errata"), ("en-GB", "incorrect")):
        localized = (ADMIN / "language" / locale / "com_jlms.ini").read_text(
            encoding="utf-8"
        ).splitlines()
        for field in (options, correct):
            key = field.get("description")
            values = [line for line in localized if line.startswith(f'{key}="')]
            assert len(values) == 1 and invalid_answer in values[0], (locale, key)
        logo_key = logo.get("description")
        values = [line for line in localized if line.startswith(f'{logo_key}="')]
        assert len(values) == 1, (locale, logo_key)
        assert all(term in values[0] for term in ("JPEG", "PNG", "GIF", "WebP", "AVIF", "GD", "SVG"))
    print(f"DOC-06: {len(seen)} native field descriptions validated in it-IT and en-GB")


if __name__ == "__main__":
    main()
