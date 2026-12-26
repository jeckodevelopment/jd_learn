#!/usr/bin/env python3
"""Check documented core flows and admin screens; gate publication on human evidence."""

import argparse
import csv
from html.parser import HTMLParser
import json
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
MATRIX = ROOT / "docs/CORE_FLOW_DOCUMENTATION_1.0.0.json"
REQUIRED = frozenset((
    "installation_upgrade", "course_editing", "programme_lessons",
    "course_publication", "catalogue_search", "pathways",
    "student_progress", "enrolments", "provider_setup",
    "provider_cloudflare", "provider_html5", "provider_youtube",
    "provider_vimeo", "mail_templates", "mail_dispatch",
    "certificates", "course_archive", "administration_acl",
    "dashboard", "frontend_overrides", "release_qa",
    "quiz_authoring", "quiz_attempts", "materials", "teachers", "privacy",
    "troubleshooting",
))
LOCALES = ("it-IT", "en-GB")
SAFE = re.compile(r"[A-Za-z0-9_./-]+\.(?:md|html)")
STATE = ("pending", "passed", "failed")


class ChapterIds(HTMLParser):
    def __init__(self):
        super().__init__()
        self.ids = set()

    def handle_starttag(self, tag, attrs):
        if tag == "section":
            ident = dict(attrs).get("id")
            if ident:
                if ident in self.ids:
                    raise ValueError(f"DOC-08: duplicate manual chapter {ident}")
                self.ids.add(ident)


def project_file(value, kind, root, allowed=("docs", "component", "plugins")):
    if not isinstance(value, str) or not SAFE.fullmatch(value):
        raise ValueError(f"DOC-08: invalid {kind} reference")
    relative = Path(value)
    actual = (root / relative).resolve()
    if (relative.is_absolute() or ".." in relative.parts or relative.parts[0] not in allowed
            or not actual.is_relative_to(root / relative.parts[0])):
        raise ValueError(f"DOC-08: unsafe {kind} reference")
    if not actual.is_file() or len(actual.read_text(encoding="utf-8").strip()) < 150:
        raise ValueError(f"DOC-08: missing or empty {kind}: {value}")
    return actual


def acceptance(state, evidence, label, release, root):
    if state not in STATE:
        raise ValueError(f"DOC-08: invalid manual acceptance for {label}")
    if state == "passed":
        project_file(evidence, f"manual report for {label}", root, allowed=("docs",))
        if not evidence.startswith("docs/acceptance/") or not evidence.endswith(".md"):
            raise ValueError(f"DOC-08: {label} needs a dedicated Markdown acceptance report")
    elif evidence is not None:
        raise ValueError(f"DOC-08: no passing evidence allowed for {label}: {state}")
    if release and state != "passed":
        raise ValueError(f"DOC-08: manual acceptance pending or failed for {label}; publication blocked")


def check(matrix, release=False, root=ROOT):
    if matrix.get("schema") != 2 or matrix.get("version") != "1.0.0":
        raise ValueError("DOC-08: unknown matrix schema or version")
    mode = matrix.get("review_mode", "independent")
    if mode not in ("independent", "internal_cumulative"):
        raise ValueError("DOC-08: unknown review scope")
    if mode == "internal_cumulative":
        policy = matrix.get("review_policy")
        if policy != "docs/acceptance/RELEASE_INTERNAL_VALIDATION_POLICY_1.0.0_2026-12-26.md":
            raise ValueError("DOC-08: missing authorized internal review policy")
        project_file(policy, "internal review policy", root, allowed=("docs",))
    with (root / "docs/REQUIREMENTS_STATUS.csv").open(newline="", encoding="utf-8-sig") as file:
        scope = {
            row["Requisito"] for row in csv.DictReader(file) if row["Perimetro 1.0.0"] != "Fase 2"
        }
    rows = matrix.get("flows")
    if not isinstance(rows, list) or not all(isinstance(row, dict) for row in rows):
        raise ValueError("DOC-08: flows must be an array of objects")
    ids = [row.get("id") for row in rows]
    if (not all(isinstance(ident, str) for ident in ids)
            or len(ids) != len(set(ids)) or set(ids) != REQUIRED):
        raise ValueError("DOC-08: incomplete, duplicated or out-of-scope core flow inventory")
    for row in rows:
        ident = row["id"]
        guide = row.get("guide")
        if not isinstance(guide, str) or not guide.endswith(".md"):
            raise ValueError(f"DOC-08: operational guide must be Markdown for {ident}")
        project_file(guide, "operational guide", root)
        if row.get("guide_review") != "mapped" or not str(row.get("title", "")).strip():
            raise ValueError(f"DOC-08: missing reviewed title/guide for {ident}")
        if row.get("requirement") not in scope:
            raise ValueError(f"DOC-08: unknown or deferred requirement for {ident}")
        acceptance(row.get("manual_acceptance"), row.get("evidence"), ident, release, root)

    screens = matrix.get("screen_coverage", {})
    manuals = screens.get("manuals")
    expected = {
        file.parent.name.lower()
        for file in (root / "component/administrator/src/View").glob("*/HtmlView.php")
    }
    if not expected or screens.get("review") != "mapped" or not isinstance(manuals, dict) or set(manuals) != set(LOCALES):
        raise ValueError("DOC-08: missing backend inventory or localized manuals")
    for locale, manual in manuals.items():
        if manual != f"component/administrator/help/{locale}/manual.html":
            raise ValueError(f"DOC-08: wrong installed manual for {locale}")
        parser = ChapterIds()
        parser.feed(project_file(manual, "admin manual", root).read_text(encoding="utf-8"))
        missing = expected - parser.ids
        if missing:
            raise ValueError(f"DOC-08: missing admin chapters in {locale}: {', '.join(sorted(missing))}")
    acceptance(screens.get("manual_acceptance"), screens.get("evidence"), "admin guides IT/EN", release, root)
    acceptance(matrix.get("release_acceptance"), matrix.get("release_evidence"), "overall DOC-P5 review", release, root)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--release", action="store_true", help="require the recorded human-reviewed acceptance in the authorized scope")
    args = parser.parse_args()
    try:
        check(json.loads(MATRIX.read_text(encoding="utf-8")), args.release)
    except ValueError as exc:
        parser.exit(1, f"{exc}\n")
    print(f"DOC-08: {len(REQUIRED)} core flows and bilingual admin manuals; manual acceptance required={args.release}")


if __name__ == "__main__":
    main()
