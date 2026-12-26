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

FINDINGS_LEDGER = Path(__file__).resolve().parents[1] / "docs/SEC_P2_FINDINGS_1.0.0.json"
INTERNAL_POLICY = Path(__file__).resolve().parents[1] / "docs/acceptance/RELEASE_INTERNAL_VALIDATION_POLICY_1.0.0_2026-12-26.md"
REQUIRED_PLATFORM = frozenset({"joomla", "php", "database", "webserver"})
OPTIONAL_PLATFORM = frozenset({"smtp", "clamav", "ffprobe", "video_providers"})
REQUIRED_CHECKS = frozenset({
    "full_ci", "sec_p1_threat_model", "sec_p2_hardening_and_advisories",
    "sec_p3_privacy_retention_restore", "sec_p4_live_cmp_and_storage",
    "sec_p5_independent_assessment_and_retest", "legacy_video_storage",
    "host_joomla_php_patches", "manual_joomla_acceptance", "imp10_release_acceptance",
    "incident_response_and_rollback",
})
INTERNAL_CHECKS = (REQUIRED_CHECKS - {"sec_p5_independent_assessment_and_retest"}) | {"sec_p5_internal_assessment_and_retest"}
PRODUCT_CHECKS = (INTERNAL_CHECKS - {"host_joomla_php_patches"}) | {"supported_stack_security_advisories"}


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


def reviewed_date(value):
    require(isinstance(value, str) and re.fullmatch(r"[0-9]{4}-[0-9]{2}-[0-9]{2}", value) is not None,
            "Missing review date")
    return date.fromisoformat(value)


def text_field(value, minimum=8):
    return isinstance(value, str) and minimum <= len(value.strip()) <= 2000


def required_blocker_ids():
    ledger = decode(FINDINGS_LEDGER.read_bytes())
    findings = ledger["findings"]
    require(isinstance(findings, list) and all(isinstance(item, dict) for item in findings),
            "Invalid security finding inventory")
    blockers = [item["id"] for item in findings if item.get("release_blocker") is True]
    require(bool(blockers) and len(set(blockers)) == len(blockers), "Missing or duplicate security blockers")
    return set(blockers)


def validate_security_review(review, approved_on, candidate_digest, product_scope=False):
    """Check dispositions; authenticate neither the reviewer nor the underlying evidence."""
    require(isinstance(review, dict) and review.get("candidate_evidence_sha256") == candidate_digest,
            "Missing security review for the exact candidate")
    require(text_field(review.get("reviewed_by"), 1), "Missing security reviewer")
    require(reviewed_date(review.get("reviewed_on")) <= approved_on, "Review postdates approval")
    require(text_field(review.get("scan_report")), "Missing scan or advisory report")
    if product_scope:
        require(review.get("platform_scope") == "supported_reference_stack", "Missing product platform scope")
        deployment = review.get("deployment_operations")
        require(isinstance(deployment, dict) and deployment.get("status") == "separate_operational_review",
                "Missing deployment responsibility record")
        require(text_field(deployment.get("responsibility"), 20) and text_field(deployment.get("evidence")),
                "Missing deployment maintenance evidence")
    platform = review.get("platform")
    require(isinstance(platform, dict) and set(platform) == REQUIRED_PLATFORM | OPTIONAL_PLATFORM,
            "Incomplete platform review")
    for layer, record in platform.items():
        require(isinstance(record, dict) and text_field(record.get("evidence")), "Missing platform evidence")
        require(text_field(record.get("rationale"), 20), "Missing platform rationale")
        status = record.get("status")
        if status == "not_applicable":
            require(layer in OPTIONAL_PLATFORM, "Required platform layer cannot be skipped")
        elif product_scope and status == "compatibility_reviewed":
            require(layer in {"webserver", "smtp", "video_providers"}, "Core reference version cannot be skipped")
            require(text_field(record.get("integration"), 4) and text_field(record.get("tested_behavior"), 20),
                    "Missing verified integration or behavior")
            require(text_field(record.get("version_limitations"), 20), "Missing integration version limitations")
        else:
            require(status == "reviewed" and text_field(record.get("version"), 1), "Missing reviewed version")

    findings = review.get("findings")
    ids = set()
    required = required_blocker_ids()
    require(isinstance(findings, list) and len(findings) <= 500, "Invalid security finding review")
    for item in findings:
        require(isinstance(item, dict), "Invalid security finding")
        key = item.get("id")
        require(isinstance(key, str) and re.fullmatch(r"[A-Za-z0-9][A-Za-z0-9._-]{0,99}", key)
                and key not in ids, "Invalid or duplicate finding ID")
        ids.add(key)
        severity = item.get("severity")
        disposition = item.get("disposition")
        blocking = item.get("release_blocker")
        require(severity in ("critical", "high", "medium", "low", "info", "unknown")
                and type(blocking) is bool, "Invalid finding classification")
        require(disposition in ("fixed", "open", "false_positive", "not_applicable"), "Undecided finding")
        require(text_field(item.get("rationale"), 20) and text_field(item.get("evidence")),
                "Finding has no documented disposition")
        if disposition == "fixed":
            require(text_field(item.get("retest")), "Fixed finding has no retest")
        if disposition == "open":
            require(not blocking and key not in required and severity in ("medium", "low", "info"),
                    "Confirmed or unclassified release blocker remains open")
        if key in required:
            require(disposition in ("fixed", "not_applicable"), "Known blocker has no remediation or scope decision")
    require(required <= ids, "Known release blockers omitted from review")


def validate(approval, candidate, candidate_digest):
    require(isinstance(approval, dict) and isinstance(candidate, dict), "Invalid record")
    require(type(approval.get("schema")) is int and approval["schema"] in (2, 3, 4), "Unknown approval schema")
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
    approved_date = reviewed_date(approved_on)
    require(approved_date <= date.today(), "Future approval date")
    require(type(approval.get("open_critical_high")) is int and approval["open_critical_high"] == 0,
            "Unresolved or unknown critical/high findings")
    require(approval.get("open_release_blockers") == [], "Unresolved release blockers")
    checks = approval.get("checks")
    required_checks = REQUIRED_CHECKS
    if approval["schema"] in (3, 4):
        require(candidate["version"] == "1.0.0" and INTERNAL_POLICY.is_file(), "Internal assessment policy unavailable")
        require(approval.get("assessment_mode") == "internal_automated_human_review", "Missing explicit internal assessment scope")
        require(text_field(approval.get("assessment_limitations"), 20), "Missing assessment limitations")
        required_checks = PRODUCT_CHECKS if approval["schema"] == 4 else INTERNAL_CHECKS
    else:
        require(approval.get("assessment_mode", "independent") == "independent", "Invalid independent assessment scope")
    require(isinstance(checks, dict) and set(checks) == required_checks, "Incomplete release check inventory")
    for check in checks.values():
        require(isinstance(check, dict) and check.get("status") == "passed", "Release check not passed")
        evidence = check.get("evidence")
        require(isinstance(evidence, str) and 8 <= len(evidence.strip()) <= 2000, "Missing evidence reference")
    validate_security_review(approval.get("security_review"), approved_date, candidate_digest,
                             product_scope=approval["schema"] == 4)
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
    print("SEC-P5: candidate-bound approval record validated (evidence is human-reviewed in the declared assessment scope)")


if __name__ == "__main__":
    main()
