#!/usr/bin/env python3
"""Require bilingual, reproducible diagnosis cards with checked QA references."""

from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
GUIDES = (ROOT / "docs/TROUBLESHOOTING.md", ROOT / "docs/TROUBLESHOOTING.en.md")
CASES = {
    "DOC09-SMTP": ("mail-template-variables.php",),
    "DOC09-VIDEO": ("joomla-provider-lifecycle.php", "joomla-video-duration.php"),
    "DOC09-STORAGE-ACL": ("materials-http.py", "acl-det-04-matrix.py"),
    "DOC09-CI": ("ci-plan.py", "release-workflow.py"),
}


def check(text, guide):
    assert "## FAQ" in text, guide
    assert len(re.findall(r"^### .+\?\s*$", text, re.MULTILINE)) >= 5, guide
    rows = re.findall(r"^\| \*\*(DOC09-[A-Z-]+)\*\* \| ([^|]+) \| ([^|]+) \|$", text, re.MULTILINE)
    assert len(rows) == len(CASES) and {ident for ident, _, _ in rows} == set(CASES), guide
    for ident, reproduction, restore in rows:
        assert len(reproduction.strip()) > 100 and len(restore.strip()) > 100, ident
        assert all(f"../tests/{fixture}" in restore for fixture in CASES[ident]), ident
    for target in re.findall(r"\]\(([^)#]+\.(?:md|py|php))(?:#[^)]+)?\)", text):
        path = (guide.parent / target).resolve()
        assert path.is_relative_to(ROOT) and path.is_file(), (guide, target)


for guide in GUIDES:
    text = guide.read_text(encoding="utf-8")
    check(text, guide)
    for original, altered in (("DOC09-CI", "DOC09-OTHER"), ("../tests/ci-plan.py", "../tests/unknown.py")):
        try:
            check(text.replace(original, altered), guide)
        except AssertionError:
            pass
        else:
            raise AssertionError(("DOC-09: missing case or broken regression link accepted", guide, original))

book = (ROOT / "docs/QA_TESTBOOK.md").read_text(encoding="utf-8")
block = book.split("## DOC-09 — troubleshooting e FAQ", 1)[1].split("\n## ", 1)[0]
for index, case in enumerate(CASES, 1):
    assert case in block
    assert re.search(rf"^\| DOC-09/criterion_0{index} \| .+ \| In attesa \|$", block, re.MULTILINE), index

print("DOC-09: four bilingual reproduction/recovery cards, QA and regression links validated")
