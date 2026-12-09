#!/usr/bin/env python3
"""SEC-P5 publication gate: validate an explicit approval bound to a candidate.

The protected production environment supplies the human-reviewed record.
This validates the record, not the truth of an external security report.
Never print approval payloads, references, or environment contents.
"""
import argparse
import hashlib
import json
import os
from pathlib import Path
import re
from datetime import date

REQUIRED_CHECKS = frozenset({
    "full_ci", "sec_p1_threat_model", "sec_p2_hardening_and_advisories",
    "sec_p3_privacy_retention_restore", "sec_p4_live_cmp_and_storage",
    "sec_p5_independent_assessment_and_retest", "legacy_video_storage",
    "host_joomla_php_patches", "manual_joomla_acceptance", "imp10_release_acceptance",
    "incident_response_and_rollback",
})


def require(condition, message):
    if not condition:
        raise ValueError(message)


def strict_object(pairs):
    result = {}
    for key, value in pairs:
        require(key not in result, "Duplicate record field")
        result[key] = value
    return result


def decode(raw):
    return json.loads(raw, object_pairs_hook=strict_object)


def validate(approval, candidate, candidate_digest):
    require(isinstance(approval, dict) and isinstance(candidate, dict), "Invalid record")
    require(type(approval.get("schema")) is int and approval["schema"] == 1, "Unknown approval schema")
    require(candidate.get("schema_version") == 2 and candidate.get("status") == "candidate_not_approved",
            "Invalid candidate evidence")
    require(candidate.get("manual_joomla_acceptance") == "not_asserted", "Invalid candidate status")
    require(approval.get("decision") == "go", "No explicit GO decision")
    require(re.fullmatch(r"[a-f0-9]{64}", candidate_digest) is not None, "Invalid candidate digest")
    require(approval.get("candidate_evidence_sha256") == candidate_digest, "Approval is for another candidate")
    for key, pattern in (
        ("version", r"(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)"),
        ("source_commit", r"[a-f0-9]{40}"),
        ("package_sha256", r"[a-f0-9]{64}"),
    ):
        value = candidate.get(key)
        require(isinstance(value, str) and re.fullmatch(pattern, value) is not None,
                "Invalid candidate identity")
        require(approval.get(key) == value, "Approval identity mismatch")
    reviewer = approval.get("approved_by")
    rationale = approval.get("rationale")
    require(isinstance(reviewer, str) and 1 <= len(reviewer.strip()) <= 200, "Missing reviewer")
    require(isinstance(rationale, str) and 20 <= len(rationale.strip()) <= 4000, "Missing decision rationale")
    approved_on = approval.get("approved_on")
    require(isinstance(approved_on, str) and re.fullmatch(r"\d{4}-\d{2}-\d{2}", approved_on),
            "Missing approval date")
    require(date.fromisoformat(approved_on) <= date.today(), "Future approval date")
    require(type(approval.get("open_critical_high")) is int and approval["open_critical_high"] == 0,
            "Unresolved or unknown critical/high findings")
    require(approval.get("open_release_blockers") == [], "Unresolved release blockers")
    checks = approval.get("checks")
    require(isinstance(checks, dict) and set(checks) == REQUIRED_CHECKS, "Incomplete release check inventory")
    for check in checks.values():
        require(isinstance(check, dict) and check.get("status") == "passed", "Release check not passed")
        evidence = check.get("evidence")
        require(isinstance(evidence, str) and 8 <= len(evidence.strip()) <= 2000, "Missing evidence reference")
    return True


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--candidate", required=True, type=Path)
    args = parser.parse_args()
    try:
        raw = args.candidate.read_bytes()
        candidate = decode(raw)
        approval = decode(os.environ.get("JDLEARN_SEC_P5_APPROVAL", ""))
        validate(approval, candidate, hashlib.sha256(raw).hexdigest())
    except (OSError, ValueError, TypeError, KeyError):
        # Do not echo the JSON, validation exception or evidence references.
        raise SystemExit("SEC-P5: publication blocked; missing, invalid or mismatched release approval") from None
    print("SEC-P5: candidate-bound approval record validated (external evidence is human-reviewed)")


if __name__ == "__main__":
    main()
