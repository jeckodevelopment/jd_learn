#!/usr/bin/env python3
"""SECDEV-02: evidence-backed developer-side signoff, separate from site QA.

This is a regression/traceability gate over reviewed implementation contracts.
The full CI executes the referenced tests; the gate alone cannot substitute
for those tests, all real-world permutations, or manual acceptance.
"""
from __future__ import annotations

import argparse
from collections import Counter
from copy import deepcopy
import json
from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]

# Checked scenarios for each remaining technical residual, reviewed against
# merged native Joomla / HTTP integration regressions.
# format: source file, ((executable test, exact scenario marker), ...)
CASES = {}
# Reconciled software criteria retain executable evidence; site QA remains separate.
COMPLETED_CASES = {
    "CORE-12/media_providers": (
        "libraries/jlms/src/Video/VideoProviderRegistry.php",
        ("tests/run.php", "provider does not claim capabilities for another provider source"),
        ("tests/joomla-provider-lifecycle.php", "all four extensions installed"),
        ("tests/materials-http.py", "Promotional sheet exposes no protected file content or titles"),
        ("tests/html5-http.py", "descriptor uses a protected controller rather than a storage URL"),
        ("tests/joomla-video.php", "classroom never exposes reference"),
    ),
    "CORE-07/menu_matrix": (
        "component/site/src/Controller/DisplayController.php",
        ("tests/categories-http.py", "CORE-07: explicit menu Itemid selects the authorised English category"),
        ("tests/joomla-categories.php", "native category and category-index menus in both languages"),
    ),
    "CORE-08/scope": (
        "plugins/privacy/jdlearn/src/Extension/Jdlearn.php",
        ("tests/joomla-preassignment.php", "CORE-08: detached history is no longer exported under the Joomla account"),
        ("tests/joomla-preassignment.php", "CORE-08: removal releases the erased user's checkout"),
        ("tests/joomla-smoke.php", "CORE-08 guest identity must not produce JD Learn privacy domains."),
    ),
    "CORE-11/content_events": (
        "component/site/src/Helper/PublicContentPreparation.php",
        ("tests/joomla-course-fields.php", "CORE-11: pre-event input and post-event HTML enforce the public allowlist"),
        ("tests/joomla-course-fields.php", "CORE-11: content plugin preparation rejects mismatched source identity"),
        (
            "tests/joomla-learning.php",
            "CORE-11: authorised classroom lesson dispatches content plugins and reapplies the HTML allowlist",
        ),
        (
            "tests/joomla-pathways.php",
            "CORE-11: public pathway descriptions pass through Joomla content plugins and HTML filtering",
        ),
        (
            "tests/joomla-publication.php",
            "CORE-11 public course view dispatches content plugins and reapplies the HTML allowlist",
        ),
        (
            "tests/joomla-teachers.php",
            "CORE-11 public teacher view dispatches content plugins and reapplies the HTML allowlist",
        ),
        (
            "tests/joomla-categories.php",
            "CORE-11: visible category descriptions dispatch Joomla content plugins and reapply the HTML allowlist",
        ),
        (
            "tests/joomla-publication.php",
            "CORE-11 public lesson preview dispatches content plugins and reapplies the HTML allowlist",
        ),
    ),
    "CORE-14/index_acl": (
        "plugins/finder/jlms/src/Extension/Jlms.php",
        ("tests/joomla-categories.php", "CORE-14: course save event removes an index link after access is restricted"),
        ("tests/joomla-categories.php", "CORE-14: native category save event removes a descendant index link"),
    ),
    "CORE-15/native_workflow": (
        "component/administrator/src/Application/PublicationService.php",
        ("tests/joomla-publication.php", "native workflow exposes a review transition for the course version"),
        ("tests/joomla-publication.php", "CORE-15: lesson writes are rejected without mutation while its course version is in review"),
        ("tests/joomla-publication.php", "CORE-15: programme writes are rejected without mutation while its course version is in review"),
        ("tests/joomla-pathways.php", "CORE-15: invalid transition rejected"),
        ("tests/joomla-pathways.php", "CORE-15: rejected transition preserves states, revisions and course links"),
        ("tests/joomla-teachers.php", "CORE-03/04: unauthorised logged-in viewer cannot bulk restore teacher profiles"),
    ),
    "CORE-20/native_completeness": (
        "component/administrator/src/Model/CoursesModel.php",
        ("tests/joomla-courses-ui.php", "CORE-20: malformed admin filter and total fail closed: "),
        ("tests/joomla-courses-ui.php", "CORE-20: clearing malformed filter restores valid list and total: "),
        ("tests/courses-ui-http.py", "Native selection toolbar exposes edit and programme"),
        ("tests/courses-ui-http.py", "Native search, filters, sort and limit fields are present"),
        ("tests/courses-ui-http.py", "Out-of-range pagination returns the last valid course page"),
        ("tests/curriculum-builder-http.py", "Editable curriculum exposes a course-scoped add-module action in the Joomla toolbar"),
        ("tests/curriculum-builder-http.py", "Validation failure preserves editor input"),
        ("tests/quiz-authoring-http.py", "question bank applies combined search, state, category and language filters"),
        ("tests/quiz-authoring-http.py", "restore returns to unpublished bank filter"),
        ("tests/roster-http.py", "out-of-range roster pagination returns the last valid page"),
        ("tests/roster-http.py", "native status filter"),
    ),
    "CORE-18/smtp": (
        "component/administrator/src/Infrastructure/MailQueue.php",
        ("tests/joomla-smoke.php", "JD Learn mail template is not registered in Joomla:"),
        ("tests/joomla-roster.php", "MAIL-10 accepts every canonical template filter"),
    ),
    "CORE-22/us07_update_changelog": (
        "tools/release_changelog.py",
        ("tests/release-workflow.py", "record.findtext('changelogurl')==expected_changelog_url"),
        ("tests/release-workflow.py", "original_xml.replace(b'1.0.0',b'0.9.9')"),
    ),
    "CORE-22/release_updates": (
        "tools/release_feed.py",
        ("tests/install-package.php", "retained-data mode must not alter state"),
        ("tests/release-workflow.py", "record.findtext('sha256')==hashlib.sha256(archive.read_bytes()).hexdigest()"),
    ),
    "CORE-05/layout_coverage": (
        "component/media/css/site.css",
        ("tests/core05-native-override-loader.php", "CORE-05 native Joomla layout override verified"),
        ("tests/core05-06-upgrade-overrides.py", "all six native overrides survived the actual package update"),
    ),
    "CORE-06/strings": (
        "component/administrator/src/Infrastructure/MailTemplateLanguageFactory.php",
        ("tests/mail-template-variables.php", "CORE-06 missing native localized mail default"),
        ("tests/joomla-associations.php", "CORE-06 native default mail language resolution verified in IT/EN"),
        ("tests/certificate-pdf.php", "CORE-06 frozen heading"),
    ),
}
# Real SMTP/update-site verification is manual acceptance, independent from
# the implementation criteria and their evidence.
MANUAL_ACCEPTANCE_PENDING = {
    "CORE-18/smtp",
    "CORE-22/release_updates",
}
MANDATORY_CI = (
    "python3 tests/secdev02-psr12-phpcs.py",
    "python3 tests/secdev02-package-core-boundary.py",
    "php tests/secdev02-joomla-api-inventory.php",
    "php tests/secdev02-compat6-disabled.php",
    "python3 tests/secdev02-core-ci-wiring.py",
    "python3 tests/secdev02-core-residual-split.py",
)
EXPECTED_SECDEV = {"criterion_01", "criterion_02", "criterion_03", "criterion_04"}


def inspect(root: Path, cases: dict = CASES,
            manual_pending: set = MANUAL_ACCEPTANCE_PENDING, override: dict | None = None
            ) -> tuple[list[str], dict]:
    errors = []
    replacements = override or {}

    def content(path: str) -> str:
        if path in replacements:
            return replacements[path]
        return (root / path).read_text(encoding="utf-8")

    try:
        plan = json.loads(content("docs/SECDEV_02_CORE_RESIDUAL_CLASSIFICATION_2026-11-25.json"))
        criteria = json.loads(content("docs/FUNCTIONAL_CRITERIA_1.0.0.json"))
        workflow = content(".github/workflows/ci.yml")
        checks = content("tools/check.py")
    except (OSError, ValueError) as exc:
        return [f"Cannot verify canonical SECDEV-02 input: {exc}"], {}
    expected = {f"{p['service']}/{p['criterion']}": p for p in plan["criteria"]}
    actual = {
        f"{service}/{item['id']}": item
        for service, units in criteria["requirements"].items()
        if service.startswith("CORE-")
        for item in units if item["status"] != "implemented"
    }
    # US-07 was added after the historical SECDEV-02 review and is now
    # implemented; its own manual test stays outside that historical ledger.
    post_audit = {"CORE-22/us07_update_changelog"}
    historical = {key: item for key, item in actual.items() if key not in post_audit}
    if set(historical) != set(expected) or len(plan["criteria"]) != len(expected):
        errors.append("Historical residual ledger differs from the canonical CORE inventory")
    manual_rows = plan.get("manual_acceptance_pending", [])
    planned_manual = {
        f"{row.get('service')}/{row.get('criterion')}" for row in manual_rows if isinstance(row, dict)
    }
    if planned_manual != manual_pending or len(planned_manual) != len(manual_rows):
        errors.append("Manual acceptance plan differs from the reviewed external CORE cases")
    if set(cases) != {key for key, row in expected.items() if row.get("acceptance_class") == "developer_work_pending"}:
        errors.append("Every developer-side CORE residual needs an executable evidence case")
    if set(cases) & manual_pending or post_audit & manual_pending or set(historical) != set(expected):
        errors.append("Implementation criteria and manual acceptance scope are conflated")
    if len(cases) != 0 or len(manual_pending) != 2:
        errors.append("Technical/manual separation must be reviewed: expected 0/2")
    for key in manual_pending:
        service, criterion = key.split("/", 1)
        unit = next((x for x in criteria["requirements"].get(service, []) if x["id"] == criterion), {})
        if unit.get("status") != "implemented":
            errors.append(f"{key}: manual acceptance must not downgrade implemented software")
    if {x["id"] for x in criteria["requirements"]["SECDEV-02"]} != EXPECTED_SECDEV:
        errors.append("SECDEV-02 general criteria inventory drifted")
    # Software closure requires explicit criterion-specific evidence and CI wiring;
    # manual AC-111 is deliberately not inferred from these technical checks.
    technical_proofs = {
        "criterion_01": {"tests/secdev02-psr12-phpcs.py", "tests/secdev02-psr4-hygiene.py",
                         "tests/secdev02-core-ci-wiring.py"},
        "criterion_02": {"tests/sec-p2-php-security-floor.php", "tests/secdev02-compat6-disabled.php",
                         "tests/secdev02-joomla-native-runtime.php", "tests/secdev02-joomla-api-inventory.php"},
        "criterion_03": {"tests/secdev02-package-core-boundary.py", "tests/secdev02-joomla-api-gate.py",
                         "tests/secdev02-installed-core-integrity.py"},
    }
    for unit in criteria["requirements"]["SECDEV-02"][:3]:
        if unit["status"] == "implemented":
            required = technical_proofs[unit["id"]]
            if not required <= set(unit.get("evidence", [])) or any(
                path not in workflow or not (root / path).is_file() for path in required
            ):
                errors.append(f"{unit['id']}: technical acceptance silently promoted without mandatory evidence")
    if any(x["status"] != "implemented" for x in criteria["requirements"]["SECDEV-02"][3:]):
        errors.append("Signed-off Joomla core decision criterion unexpectedly downgraded")

    for key, row in expected.items():
        target = "developer_work_pending" if key in cases else "site_external_only"
        if row.get("acceptance_class") != target:
            errors.append(f"{key}: technical vs external historical classification changed")
        if actual.get(key, {}).get("status") != "unverifiable":
            errors.append(f"{key}: canonical manual acceptance silently completed")

    for gate in MANDATORY_CI:
        if gate not in workflow:
            errors.append("Mandatory API, PSR-12, package or CORE CI gate absent: " + gate)

    for key in COMPLETED_CASES:
        service, criterion = key.split("/", 1)
        unit = next((u for u in criteria["requirements"][service] if u["id"] == criterion), {})
        if unit.get("status") != "implemented" or key in expected:
            errors.append(f"{key}: reconciled software criterion not implemented")
    for key, evidence in {**cases, **COMPLETED_CASES}.items():
        source, *tests = evidence
        if len(tests) < 2 or len(set(tests)) != len(tests):
            errors.append(f"{key}: at least two distinct technical scenarios are required")
        if not source.startswith(("component/", "libraries/", "plugins/", "tools/", "packages/")) or not (root / source).is_file():
            errors.append(f"{key}: implementation source missing: {source}")
        for path, marker in tests:
            if not path.startswith("tests/") or len(marker) < 18:
                errors.append(f"{key}: invalid scenario test")
                continue
            try:
                code = content(path)
            except OSError:
                errors.append(f"{key}: test absent: {path}")
                continue
            if marker not in code:
                errors.append(f"{key}: named regression scenario missing in {path}: {marker}")
            if path not in workflow and path not in checks:
                errors.append(f"{key}: scenario test not invoked by mandatory CI: {path}")

    return errors, {
        "baseline": "1.0.0",
        "technical_criteria_reviewed": len(cases),
        "technical_evidence_scenarios": sum(len(v) - 1 for v in cases.values()),
        "technical_scope_ready_for_manual_qa": len(cases) if not errors else 0,
        "environmental_criteria_pending_manual_acceptance": len(manual_pending),
        "canonical_core_criteria_pending": len(actual),
        "new_core_criteria_pending_outside_historical_review": sorted(set(actual) & post_audit),
        "canonical_secdev_criteria_pending": sum(
            item["status"] != "implemented"
            for item in criteria["requirements"]["SECDEV-02"]
        ),
        "note": (
            "Engineering signoff is limited to documented CI behavioral scenarios, "
            "code and target runtime. It does NOT prove the full cross-product of "
            "roles, provider services, hosting, real templates, or site acceptance."
        ),
    }


def self_test() -> None:
    failures, _ = inspect(ROOT)
    assert not failures, failures
    criteria_path = ROOT / "docs/FUNCTIONAL_CRITERIA_1.0.0.json"
    criteria = json.loads(criteria_path.read_text(encoding="utf-8"))
    for unit in criteria["requirements"]["CORE-11"]:
        if unit["id"] == "content_events":
            unit["status"] = "unverifiable"
    failures, _ = inspect(ROOT, override={
        "docs/FUNCTIONAL_CRITERIA_1.0.0.json": json.dumps(criteria),
    })
    assert any("reconciled software criterion not implemented" in x for x in failures)
    evidence = deepcopy(CASES)
    evidence["CORE-09/tags_context"] = (
        "component/administrator/src/Table/TeacherTable.php",
        ("tests/joomla-teachers.php", "CORE-09: Joomla persists tag association by teacher item ID"),
        ("tests/joomla-teachers.php", "CORE-09: native teacher tag can be removed"),
    )
    assert any("Every developer-side CORE residual needs an executable evidence case" in x for x in inspect(ROOT, evidence)[0])
    workflow = (ROOT / ".github/workflows/ci.yml").read_text(encoding="utf-8")
    assert any("Mandatory" in x for x in inspect(
        ROOT, override={".github/workflows/ci.yml": workflow.replace(MANDATORY_CI[0], "")}
    )[0])
    criteria_path = "docs/FUNCTIONAL_CRITERIA_1.0.0.json"
    criteria = json.loads((ROOT / criteria_path).read_text(encoding="utf-8"))
    criteria["requirements"]["SECDEV-02"][0]["status"] = "implemented"
    criteria["requirements"]["SECDEV-02"][0]["evidence"] = []
    assert any("silently promoted" in x for x in inspect(
        ROOT, override={criteria_path: json.dumps(criteria)}
    )[0])


def main() -> int:
    p = argparse.ArgumentParser()
    p.add_argument("--self-test", action="store_true")
    p.add_argument("--require-technical-signoff", action="store_true")
    args = p.parse_args()
    if args.self_test:
        self_test()
        print("SECDEV-02 engineering evidence negative fixtures: OK")
        return 0
    failures, report = inspect(ROOT)
    print(json.dumps(report, ensure_ascii=False, sort_keys=True))
    for failure in failures:
        print("SECDEV-02 technical evidence: " + failure, file=sys.stderr)
    if args.require_technical_signoff and failures:
        print("SECDEV-02 implementation signoff BLOCKED", file=sys.stderr)
    return 1 if failures else 0


if __name__ == "__main__":
    raise SystemExit(main())
