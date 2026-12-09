#!/usr/bin/env python3
"""Fail-closed traceability check for HTTP-06/criterion_03 edge acceptance.

Verifies that every core HTTP edge case from docs/RELEASE_SCOPE_MATRIX.md listed
in docs/HTTP_06_EDGE_ACCEPTANCE_1.0.0.json is wired to an active CI HTTP suite
in .github/workflows/ci.yml with concrete assertion markers, and that Phase 2
deferred endpoints are tracked separately without polluting the 1.0.0 gate.
"""
import copy
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
MANIFEST = ROOT / "docs/HTTP_06_EDGE_ACCEPTANCE_1.0.0.json"
WORKFLOW = ROOT / ".github/workflows/ci.yml"

REQUIRED_BASELINE_IDS = {f"HTTP06-{i:02d}" for i in range(1, 30)}


def inspect(manifest: dict, workflow: str, root: Path = ROOT) -> None:
    """Validate the HTTP-06 edge acceptance manifest against CI and test files."""
    assert manifest.get("schema") == 1, "Invalid schema version"
    assert manifest.get("baseline") == "1.0.0", "Invalid baseline"
    assert manifest.get("scope_source") == "docs/RELEASE_SCOPE_MATRIX.md", "Invalid scope_source"
    purpose = manifest.get("purpose", "")
    assert "RELEASE_SCOPE_MATRIX.md" in purpose and "manual Joomla acceptance" in purpose

    core_cases = manifest.get("core_cases")
    assert isinstance(core_cases, list) and len(core_cases) >= 29, "Missing core HTTP edge cases"

    deferred = manifest.get("deferred_phase2")
    assert isinstance(deferred, list) and len(deferred) >= 4, "Missing deferred_phase2 entries"

    seen_ids: set[str] = set()
    for entry in core_cases:
        case_id = entry.get("id", "")
        assert case_id and case_id not in seen_ids, f"Duplicate or empty case ID: {case_id}"
        seen_ids.add(case_id)

        assert entry.get("area"), f"Missing area for {case_id}"
        assert isinstance(entry.get("requirements"), list) and entry["requirements"], f"Missing requirements for {case_id}"
        assert entry.get("route_or_task"), f"Missing route_or_task for {case_id}"
        assert entry.get("edge_condition"), f"Missing edge_condition for {case_id}"
        assert entry.get("expected_outcome"), f"Missing expected_outcome for {case_id}"
        assert entry.get("manual_acceptance") in {"pending", "passed", "failed"}, f"Invalid manual_acceptance for {case_id}"

        ci_command = entry.get("ci_command", "")
        test_file = entry.get("test_file", "")
        assert ci_command and ci_command in workflow, f"CI does not execute {case_id}: {ci_command}"
        test_path = root / test_file
        assert test_file and test_path.is_file(), f"Missing test file for {case_id}: {test_file}"

        source = test_path.read_text(encoding="utf-8")
        assertions = entry.get("assertions")
        assert isinstance(assertions, list) and assertions, f"Missing assertions for {case_id}"
        missing = [marker for marker in assertions if marker not in source]
        assert not missing, f"Assertion markers missing in {test_file} for {case_id}: {missing}"

    missing_baseline = sorted(REQUIRED_BASELINE_IDS - seen_ids)
    assert not missing_baseline, f"Missing baseline HTTP-06 IDs: {missing_baseline}"

    for entry in deferred:
        case_id = entry.get("id", "")
        assert case_id and case_id not in seen_ids, f"Duplicate or empty deferred ID: {case_id}"
        seen_ids.add(case_id)
        assert entry.get("status") == "deferred_phase2", f"Invalid deferred status for {case_id}"
        assert entry.get("rationale"), f"Missing rationale for {case_id}"


def run_self_tests(manifest: dict, workflow: str) -> None:
    """Negative fixtures proving broken CI wiring, missing markers, or duplicates fail closed."""
    broken = copy.deepcopy(manifest)
    broken["core_cases"][0]["ci_command"] = "python3 tests/nonexistent-http.py .runtime/joomla"
    try:
        inspect(broken, workflow)
    except AssertionError:
        pass
    else:
        raise AssertionError("Missing CI command was accepted")

    broken = copy.deepcopy(manifest)
    broken["core_cases"][0]["assertions"] = ["ASSERTION_THAT_DOES_NOT_EXIST_HTTP06"]
    try:
        inspect(broken, workflow)
    except AssertionError:
        pass
    else:
        raise AssertionError("Missing assertion marker was accepted")

    broken = copy.deepcopy(manifest)
    broken["core_cases"][1]["id"] = broken["core_cases"][0]["id"]
    try:
        inspect(broken, workflow)
    except AssertionError:
        pass
    else:
        raise AssertionError("Duplicate case ID was accepted")


def main() -> None:
    manifest = json.loads(MANIFEST.read_text(encoding="utf-8"))
    workflow = WORKFLOW.read_text(encoding="utf-8")
    if "--self-test" in sys.argv:
        run_self_tests(manifest, workflow)
        print("HTTP-06 edge acceptance self-test: passed")
        return

    inspect(manifest, workflow)
    run_self_tests(manifest, workflow)
    print(
        f"HTTP-06 edge acceptance wiring: {len(manifest['core_cases'])} core cases, "
        f"{len(manifest['deferred_phase2'])} deferred_phase2, passed"
    )


if __name__ == "__main__":
    main()
