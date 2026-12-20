#!/usr/bin/env python3
"""Check DOC-03 guide coverage, translations and source links."""
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
DOCS = ROOT / "docs"
MANUALS = DOCS / "manuals"
IMAGES = {
    "teacher": {"teacher-profile.svg"},
    "learner": {"learner-catalog.svg", "learner-classroom.svg", "learner-dashboard.svg"},
}
UI_KEYS = {
    "teacher": ("COM_JLMS_TEACHER_EDIT_PROFILE",),
    "learner": ("COM_JLMS_SHOW_CURRICULUM", "COM_JLMS_ENROLLMENT_REQUEST_SUBMIT",
                "COM_JLMS_DASHBOARD_RESUME"),
}
TRAINING = "QA_TESTBOOK.md"
WALKTHROUGH_TITLE = "DOC-03 — walkthrough docente e studente"


def read(path):
    return path.read_text(encoding="utf-8")


def verify_links(path, source):
    for alt, target in re.findall(r"!?\[([^\]]+)\]\(([^\s)]+)\)", source):
        file_name, _, anchor = target.partition("#")
        linked = (path.parent / file_name).resolve()
        assert linked.is_relative_to(DOCS) and linked.is_file(), (path, target)
        if anchor:
            headings = re.findall(r"^#+ (.+)$", read(linked), flags=re.M)
            slugs = {re.sub(r"[^\w -]", "", h.lower()).replace(" ", "-") for h in headings}
            assert anchor in slugs, (path, target)
        if linked.suffix == ".svg":
            assert len(alt) >= 55, (path, "diagram needs descriptive alt text", target)


def main():
    index = read(MANUALS / "README.md")
    verify_links(MANUALS / "README.md", index)
    for role, expected_images in IMAGES.items():
        for language, alternate, locale in (("it", "en", "it-IT"), ("en", "it", "en-GB")):
            path = MANUALS / f"{role}.{language}.md"
            guide = read(path)
            assert path.name in index and f"({role}.{alternate}.md)" in guide
            assert "(README.md)" in guide, path
            sections = re.split(r"^## (\d+)\. [^\n]+\n", guide, flags=re.M)
            assert sections[1::2] == ["1", "2", "3", "4"], path
            assert all(len(re.findall(r"^\d+\. ", section, flags=re.M)) >= 2
                       for section in sections[2::2]), path
            images = set(re.findall(r"\]\(\.\./assets/doc03/([^\s)]+\.svg)\)", guide))
            assert images == expected_images, (path, images)
            verify_links(path, guide)
            labels = read(ROOT / f"component/site/language/{locale}/com_jlms.ini")
            for key in UI_KEYS[role]:
                label = re.search(rf'^{key}="([^"]+)"$', labels, flags=re.M)
                assert label and f"**{label[1]}**" in guide, (path, key)
            if role == "teacher":
                labels = read(ROOT / f"component/administrator/language/{locale}/com_jlms.ini")
                course = re.search(r'^COM_JLMS_COURSE="([^"]+)"$', labels, flags=re.M)
                teachers = re.search(r'^COM_JLMS_TEACHERS="([^"]+)"$', labels, flags=re.M)
                assert course and teachers
                assert f"**{course[1]}**" in sections[4], path
                assert f"**{teachers[1]}**" in sections[4], path
                wrong_tab = f"**{teachers[1]}** tab" if language == "en" else f"scheda **{teachers[1]}**"
                assert wrong_tab not in sections[4], path
    walkthrough = read(DOCS / TRAINING).split("## " + WALKTHROUGH_TITLE + "\n", 1)[1]
    walkthrough = walkthrough.split("\n## ", 1)[0]
    assert "In attesa" in walkthrough and "DOC-P5" in walkthrough
    for case in ("D1", "D2", "S1", "S2", "V1"):
        assert f"**{case}**" in walkthrough
    print("DOC-03: four role/language guides, links, diagram alternatives, live labels and acceptance checklist OK")


if __name__ == "__main__":
    main()
