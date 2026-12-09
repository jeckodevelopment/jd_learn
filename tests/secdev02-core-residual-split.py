#!/usr/bin/env python3
"""SECDEV-02: prevent CORE implementation/acceptance scope from drifting.

The canonical register controls the statuses; the reconciliation adds a
separate, exhaustive work split. A pending verification is NOT automatically
a missing implementation, and a green CI job is NOT Joomla manual approval.
"""
from __future__ import annotations

from collections import Counter
from copy import deepcopy
import json
from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]
SOURCE = "docs/SECDEV_02_CORE_RESIDUAL_CLASSIFICATION_2026-11-25.json"
CANONICAL = "docs/FUNCTIONAL_CRITERIA_1.0.0.json"
LEDGER = "docs/SECDEV_02_CORE_SERVICE_DECISIONS_1.0.0.json"
CLASSIFICATIONS = {"developer_work_pending", "site_external_only"}
IMPLEMENTATION = {
    "no_additional_defect_confirmed",
    "expiry_override_fixed_this_pr",
    "teacher_tags_fixed_pr1042",
}
POST_AUDIT_REQUIREMENTS = {"CORE-22/us07_update_changelog"}
FIXED_SCOPE = {
    "expiry_override_fixed_this_pr": {"CORE-18/smtp", "CORE-19/idempotent_tasks"},
    "teacher_tags_fixed_pr1042": {"CORE-09/tags_context"},
}


def inspect(register: dict, ledger: dict, plan: dict) -> tuple[list[str], dict]:
    failures: list[str] = []
    requirements = register.get("requirements", {})
    expected = {
        f"{core}/{unit['id']}": (core, unit)
        for core, units in requirements.items()
        if core.startswith("CORE-") and isinstance(units, list)
        for unit in units
        if unit.get("status") != "implemented" and f"{core}/{unit['id']}" not in POST_AUDIT_REQUIREMENTS
    }
    late = next((unit for unit in requirements.get("CORE-22", [])
                 if unit.get("id") == "us07_update_changelog"), {})
    if late.get("status") not in {"missing", "implemented"} or not late.get("review"):
        failures.append("US-07 must be tracked separately from the November verification inventory")
    expected_services = {f"CORE-{i:02d}" for i in range(1, 24)}
    if {core for core in requirements if core.startswith("CORE-")} != expected_services:
        failures.append("CORE service set drift in the canonical register")
    if plan.get("schema_version") != 1 or plan.get("source_of_truth") != CANONICAL:
        failures.append("reconciliation must declare the canonical source of truth")
    entries = plan.get("criteria")
    if not isinstance(entries, list):
        return failures + ["criteria must be an array"], {}
    services = (
        {row.get("id"): row for row in ledger.get("services", [])}
        if isinstance(ledger.get("services"), list) else {}
    )
    reviewed_services = ledger.get("services", [])
    if (
        not isinstance(reviewed_services, list)
        or len(reviewed_services) != len(expected_services)
        or len(services) != len(expected_services)
        or set(services) != expected_services
    ):
        failures.append("CORE decisions missing or duplicated")
    keys = (
        [str(row.get("service")) + "/" + str(row.get("criterion")) for row in entries]
        if all(isinstance(row, dict) for row in entries) else []
    )
    if len(keys) != len(set(keys)) or set(keys) != set(expected):
        failures.append("reconciliation must cover each pending canonical criterion exactly once")
    if plan.get("pending_criteria_reviewed") != len(expected):
        failures.append("declared pending criterion count does not match canonical register")
    manual_rows = plan.get("manual_acceptance_pending")
    manual_expected = {"CORE-18/smtp", "CORE-22/release_updates"}
    if not isinstance(manual_rows, list):
        failures.append("manual acceptance cases must be listed separately")
        manual_rows = []
    manual_keys = [f"{r.get('service')}/{r.get('criterion')}" for r in manual_rows if isinstance(r, dict)]
    if len(manual_keys) != len(set(manual_keys)) or set(manual_keys) != manual_expected:
        failures.append("manual acceptance cases must remain separate and complete")
    for row in manual_rows:
        key = f"{row.get('service')}/{row.get('criterion')}"
        units = requirements.get(row.get("service"), [])
        unit = next((u for u in units if u.get("id") == row.get("criterion")), {})
        if unit.get("status") != "implemented" or row.get("acceptance_class") != "site_external_only":
            failures.append(f"{key}: manual acceptance must not downgrade implemented software")
        if not isinstance(row.get("manual_action"), str) or len(row["manual_action"].strip()) < 45:
            failures.append(f"{key}: specific manual acceptance action missing")
    if plan.get("services_reviewed") != len(expected_services):
        failures.append("declared service count is not 23")
    completed = set(plan.get("implemented_services_without_pending", []))
    if completed != {"CORE-17", "CORE-18", "CORE-21", "CORE-22"} or any(
        key.split("/", 1)[0] in completed for key in expected
    ):
        failures.append("Completed CORE services must have no pending implementation criterion")
    summary = Counter()
    for entry in entries:
        if not isinstance(entry, dict):
            failures.append("non-object criterion")
            continue
        key = str(entry.get("service")) + "/" + str(entry.get("criterion"))
        if key not in expected:
            failures.append(f"unknown pending criterion: {key}")
            continue
        core, unit = expected[key]
        if entry.get("canonical_status") != unit.get("status") or unit.get("status") != "unverifiable":
            failures.append(f"{key}: canonical verification status changed or misrepresented")
        if entry.get("label") != unit.get("label"):
            failures.append(f"{key}: label drift from canonical register")
        category = entry.get("acceptance_class")
        if category not in CLASSIFICATIONS:
            failures.append(f"{key}: unknown verification classification")
        else:
            summary[category] += 1
        finding = entry.get("implementation_finding")
        if finding not in IMPLEMENTATION:
            failures.append(f"{key}: unsupported implementation conclusion")
        if finding in FIXED_SCOPE:
            if key not in FIXED_SCOPE[finding]:
                failures.append(f"{key}: fix is assigned to unrelated criterion")
            summary["targeted_code_fix"] += 1
        for field in ("development_action", "manual_action"):
            if not isinstance(entry.get(field), str) or len(entry[field].strip()) < 45:
                failures.append(f"{key}: missing specific {field}")
        service = services.get(core, {})
        evidence = service.get("reconciliation", {}).get("existing_automated_evidence", [])
        if entry.get("automated_evidence") != evidence or not evidence:
            failures.append(f"{key}: automatic proof differs from reviewed CORE service")
        if entry.get("canonical_status") == "implemented":
            failures.append(f"{key}: pending verification cannot be labelled implemented")
    return failures, {
        "services_reviewed": len(expected_services),
        "pending_criteria": len(expected),
        "developer_work_pending": summary["developer_work_pending"],
        "site_external_acceptance_pending": len(plan.get("manual_acceptance_pending", [])),
        "criteria_touched_by_code_fix": summary["targeted_code_fix"],
        "manual_acceptance_executed": 0,
        "canonical_statuses_modified": 0,
        "note": "La classificazione separa residui software da accettazione manuale; non approva automaticamente SECDEV-02.",
    }


def inputs() -> tuple[dict, dict, dict]:
    return (
        json.loads((ROOT / CANONICAL).read_text(encoding="utf-8")),
        json.loads((ROOT / LEDGER).read_text(encoding="utf-8")),
        json.loads((ROOT / SOURCE).read_text(encoding="utf-8")),
    )


def self_test() -> None:
    original = inputs()
    assert inspect(*original)[0] == [], inspect(*original)
    register, ledger, plan = deepcopy(original)
    register["requirements"]["CORE-22"].pop()
    assert any("US-07 must be tracked separately" in x for x in inspect(register, ledger, plan)[0])
    register, ledger, plan = deepcopy(original)
    plan["criteria"].append({"service":"CORE-18","criterion":"smtp","canonical_status":"unverifiable"})
    assert any("reconciliation must cover each pending canonical criterion exactly once" in x for x in inspect(register, ledger, plan)[0])
    register, ledger, plan = deepcopy(original)
    ledger["services"].append(deepcopy(ledger["services"][0]))
    assert any("CORE decisions missing or duplicated" in x for x in inspect(register, ledger, plan)[0])
    register, ledger, plan = deepcopy(original)
    plan["manual_acceptance_pending"][0]["manual_action"] = ""
    assert any("specific manual acceptance action" in x for x in inspect(register, ledger, plan)[0])
    register, ledger, plan = deepcopy(original)
    register["requirements"]["CORE-18"][1]["status"] = "unverifiable"
    assert any("pending canonical criterion" in x or "cover each pending" in x for x in inspect(register, ledger, plan)[0])
    register, ledger, plan = deepcopy(original)
    plan["manual_acceptance_pending"].append(deepcopy(plan["manual_acceptance_pending"][0]))
    assert any("manual acceptance cases" in x for x in inspect(register, ledger, plan)[0])


if __name__ == "__main__":
    if "--self-test" in sys.argv:
        self_test()
        print("SECDEV-02 CORE residual classification negative fixtures: OK")
    else:
        problems, summary = inspect(*inputs())
        print(json.dumps(summary, ensure_ascii=False, sort_keys=True))
        for problem in problems:
            print("SECDEV-02: " + problem, file=sys.stderr)
        sys.exit(1 if problems else 0)
