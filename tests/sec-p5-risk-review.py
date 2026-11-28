#!/usr/bin/env python3
"""SEC-P5 source risk-review gate; NOT penetration testing or host acceptance."""
import copy
import json
import re
import runpy
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
REVIEW = ROOT / "docs/SEC_P5_RISK_REVIEW_1.0.0.json"
FINDINGS = ROOT / "docs/SEC_P2_FINDINGS_1.0.0.json"
NEGATIVE = ROOT / "docs/SEC_P5_NEGATIVE_E2E_1.0.0.json"


def inspect(review, findings, negative, root=ROOT):
    assert review["schema"] == 1 and review["baseline"] == "1.0.0"
    assert re.fullmatch(r"[0-9a-f]{40}", review["source_snapshot_commit"])
    assert review["candidate_kind"] == "development_snapshot_not_final_release_candidate"
    assert review["independent_penetration_test_performed"] is False
    assert review["live_host_examined"] is False
    assert review["manual_acceptance_performed"] is False
    assert review["final_go_no_go_taken"] is False
    assert "stable_release_blocked" in review["current_outcome"]
    assert len(review["source_ledgers"]) >= 4
    for reference in review["source_ledgers"]:
        assert (root / reference).is_file(), reference

    original = {f["id"]: f for f in findings["findings"]}
    reviewed = review["reviewed_findings"]
    assert len(reviewed) == len(original)
    assert len({f["id"] for f in reviewed}) == len(reviewed)
    blockers = set()
    for finding in reviewed:
        source = original[finding["id"]]
        assert finding["severity"] == source["severity"]
        assert finding["surface"] == source["surface"]
        assert finding["status"] == source["status"]
        assert len(finding["risk_statement"]) >= 40
        assert finding["mitigation_evidence"] == source["evidence"]
        assert len(finding["remaining_action"]) >= 30
        assert all((root / path).is_file() for path in finding["mitigation_evidence"])
        if source.get("release_blocker"):
            blockers.add(finding["id"])
            assert finding["review_result"] == "hosting_not_verified_release_blocker"
            assert finding["status"] == "deployment_verification_pending"
        else:
            assert finding["review_result"] == "shipped_scope_mitigation_confirmed_by_existing_source_and_test_evidence"
            assert finding["status"] == "mitigated"
    assert blockers == set(review["blocked_release_on"])
    assert len(blockers) >= 2
    suites = {s["id"] for s in negative["suites"]}
    assert len(suites) >= 5
    assert suites == set(review["reviewed_negative_suites"])
    # Re-run the source/CI mitigation markers, not just the risk document.
    source_gate = runpy.run_path(str(root / "tests/sec-p2-findings-gate.py"))
    unmitigated, external_pending = source_gate["inspect"](root, findings)
    assert unmitigated == 0 and external_pending >= len(blockers)


def main():
    review = json.loads(REVIEW.read_text(encoding="utf-8"))
    findings = json.loads(FINDINGS.read_text(encoding="utf-8"))
    negative = json.loads(NEGATIVE.read_text(encoding="utf-8"))
    inspect(review, findings, negative)
    broken = copy.deepcopy(review)
    broken["reviewed_findings"].pop()
    try:
        inspect(broken, findings, negative)
    except (AssertionError, KeyError):
        pass
    else:
        raise AssertionError("Omitted finding accepted")
    broken = copy.deepcopy(review)
    next(f for f in broken["reviewed_findings"] if f["id"] == "VIDEO-LEGACY-STORAGE")["status"] = "mitigated"
    try:
        inspect(broken, findings, negative)
    except (AssertionError, KeyError):
        pass
    else:
        raise AssertionError("Unverified hosted finding falsely cleared")
    broken = copy.deepcopy(review)
    broken["reviewed_negative_suites"].pop()
    try:
        inspect(broken, findings, negative)
    except (AssertionError, KeyError):
        pass
    else:
        raise AssertionError("Missing negative suite accepted")
    print(f"SEC-P5 reviewed: {len(review['reviewed_findings'])} risks, "
          f"{len(review['reviewed_negative_suites'])} negative suites, "
          f"{len(review['blocked_release_on'])} release blockers retained")


if __name__ == "__main__":
    main()
