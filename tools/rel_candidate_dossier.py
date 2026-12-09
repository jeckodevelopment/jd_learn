#!/usr/bin/env python3
"""REL-01/02: assemble existing candidate evidence offline; never grant acceptance."""

import argparse
import csv
from hashlib import file_digest, sha256
import io
import json
from pathlib import Path
import re
import subprocess

ROOT = Path(__file__).resolve().parents[1]
REGISTRY = "docs/REQUIREMENTS_STATUS.csv"
SCENARIO = r"[A-Z][A-Z0-9]*(?:-[A-Z0-9]+)+(?:\.[0-9]+)?"
ID = r"[A-Za-z0-9][A-Za-z0-9._-]{0,99}"
MATRIX = {
    "Candidate plan and lightweight checks",
    "Curriculum navigation in Chromium (controlled fixture)",
    *(f"PHP {php} / {db}" for php in ("8.3", "8.4") for db in ("mysql:8.4", "mariadb:10.6")),
}
CI = {
    "verification": (".github/workflows/ci.yml", MATRIX),
    "requirements": (".github/workflows/requirements-csv.yml", {"validate-requirements"}),
}
MANUAL = {
    "scope_review", "disabled_options", "accessibility_manual", "security_roles",
    "upgrade_with_data", "restore", "youtube", "vimeo", "cloudflarestream", "html5",
}
AUTOMATED = {"accessibility_automated", "unique_dom_ids"}
OUTCOMES = {"passed", "failed", "blocked", "not_run"}


def require(ok, message):
    if not ok:
        raise ValueError(message)


def object_pairs(pairs):
    result = {}
    for key, value in pairs:
        require(key not in result, "Duplicate JSON field")
        result[key] = value
    return result


def decode(data):
    return json.loads(data, object_pairs_hook=object_pairs)


def matches(value, pattern):
    return isinstance(value, str) and re.fullmatch(pattern, value) is not None


def filled(value, minimum=8):
    return isinstance(value, str) and minimum <= len(value.strip()) <= 500


def digest(path):
    with path.open("rb") as stream:
        return file_digest(stream, "sha256").hexdigest()


def identity(candidate):
    require(isinstance(candidate, dict) and candidate.get("schema_version") == 2
            and candidate.get("status") == "candidate_not_approved"
            and candidate.get("manual_joomla_acceptance") == "not_asserted", "Not DOC-10 candidate evidence")
    version = candidate.get("version")
    commit = candidate.get("source_commit")
    package = candidate.get("package_sha256")
    require(matches(version, r"(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)")
            and matches(commit, r"[a-f0-9]{40}") and matches(package, r"[a-f0-9]{64}"),
            "Invalid candidate identity")
    require(candidate.get("package_filename") == f"pkg_jlms-{version}.zip", "Not the installable candidate")
    return commit, package


def scope(source):
    rows = csv.DictReader(io.StringIO(source))
    require({"Requisito", "Perimetro 1.0.0", "Scenari previsti"}.issubset(rows.fieldnames or ()),
            "Not the canonical requirements registry")
    result, known = {}, set()
    for row in rows:
        key, release = row["Requisito"], row["Perimetro 1.0.0"]
        require(matches(key, SCENARIO) and key not in known, "Invalid or duplicate requirement")
        known.add(key)
        require(release in {"1.0.0", "Misto", "Fase 2"}, "Unknown release scope")
        if release != "Fase 2":
            cases = [item.strip() for item in row["Scenari previsti"].split(";") if item.strip()]
            require(cases and all(matches(case, SCENARIO) for case in cases), "Invalid in-scope scenario mapping")
            result[key] = set(cases)
    require(result and {"REL-01", "REL-02"} <= set(result), "Incomplete scope")
    return result


def findings(items):
    require(isinstance(items, list), "Invalid anomaly list")
    result = {}
    for item in items:
        require(isinstance(item, dict), "Invalid anomaly")
        key = item.get("id")
        require(matches(key, ID) and key not in result, "Invalid or duplicate anomaly ID")
        require(item.get("severity") in ("critical", "major", "minor", "info")
                and item.get("state") in ("open", "fixed", "deferred"), "Invalid anomaly classification")
        require(all(filled(item.get(k)) for k in ("reproduction", "decision", "evidence")),
                "Missing anomaly reproduction, decision or evidence")
        if item["state"] == "fixed":
            require(filled(item.get("retest")), "Fixed anomaly needs retest evidence")
        result[key] = item
    return result


def outcome(item, known_findings):
    require(isinstance(item, dict) and item.get("outcome") in OUTCOMES, "Unknown result")
    value = item["outcome"]
    if value != "not_run":
        require(filled(item.get("evidence")), "Executed or blocked result has no evidence")
    if value == "failed":
        key = item.get("anomaly")
        require(matches(key, ID) and key in known_findings, "Failed result has no recorded anomaly")
    return value


def ci_matrix(exports, commit):
    require(isinstance(exports, dict) and set(exports) <= set(CI), "Unknown CI export")
    status = {}
    for lane, (path, expected) in CI.items():
        data = exports.get(lane)
        if data is None:
            status[lane] = {"run_id": None, "pending": sorted(expected), "failed": []}
            continue
        run, collection = data["run"], data["jobs"]
        require(run.get("path", "").split("@", 1)[0] == path and run.get("head_sha") == commit
                and run.get("event") in ("workflow_dispatch", "push") and run.get("head_repository", {}).get(
                    "full_name") == "jeckodevelopment/jd_learn", "CI export belongs to another source or workflow")
        require(type(run.get("id")) is int and run["id"] > 0 and type(run.get("run_attempt")) is int
                and run["run_attempt"] > 0, "Invalid CI run")
        jobs = collection["jobs"]
        require(isinstance(jobs, list) and collection.get("total_count") == len(jobs),
                "CI job export is incomplete or paginated")
        found = {}
        for job in jobs:
            name = job.get("name")
            if name not in expected:
                continue
            require(name not in found and job.get("run_id") == run["id"] and job.get("head_sha") == commit
                    and job.get("run_attempt") == run["run_attempt"], "Stale, mixed or duplicated CI job")
            found[name] = job
        pending, failed = [], []
        for name in sorted(expected):
            job = found.get(name, {})
            if job.get("status") != "completed" or job.get("conclusion") in (None, "skipped", "neutral"):
                pending.append(name)
            elif job["conclusion"] != "success":
                failed.append(name)
        if not pending and not failed and (run.get("status"), run.get("conclusion")) != ("completed", "success"):
            failed.append("workflow")
        status[lane] = {"run_id": run["id"], "pending": pending, "failed": failed}
    return status


def performance_status(report, commit):
    if report is None:
        return "not_run"
    require(isinstance(report, dict) and report.get("requirement") == "PERF-10"
            and report.get("candidate_commit") == commit, "Performance report belongs to another candidate")
    if report.get("source") == "measured":
        return {"review_required": "recorded_for_review", "outside_budgets": "failed",
                "incomplete": "incomplete"}.get(report.get("assessment"), "incomplete")
    return "synthetic_only"


def assemble(candidate, candidate_digest, requirements, log, exports, performance=None):
    commit, package = identity(candidate)
    require(isinstance(log, dict) and log.get("schema") == 1
            and log.get("candidate_evidence_sha256") == candidate_digest
            and log.get("source") in ("review_log", "synthetic_fixture"), "Wrong or stale review log")
    known = findings(log.get("anomalies"))
    checks = log.get("checks")
    require(isinstance(checks, dict) and set(checks) <= MANUAL | AUTOMATED,
            "Unknown functional/non-functional check")
    check_status = {
        key: outcome(checks[key], known) if key in checks else "not_run" for key in sorted(MANUAL | AUTOMATED)
    }
    covered, seen, failed, blocked, not_run = set(), set(), set(), set(), set()
    cases = log.get("cases")
    require(isinstance(cases, list), "Invalid functional case list")
    for item in cases:
        require(isinstance(item, dict), "Invalid functional case")
        key, case, method = item.get("requirement"), item.get("scenario"), item.get("method")
        require(matches(key, SCENARIO) and matches(case, SCENARIO) and case in requirements.get(key, ())
                and method in ("manual", "automated"), "Case outside approved scope or planned scenarios")
        reference = (key, case, method)
        require(reference not in seen, "Duplicate functional case")
        seen.add(reference)
        value = outcome(item, known)
        if value == "passed":
            covered.add(key)
        elif value == "failed":
            failed.add(reference)
        elif value == "blocked":
            blocked.add(reference)
        else:
            not_run.add(reference)
    pending = sorted(requirements.keys() - covered)
    ci = ci_matrix(exports, commit)
    perf = performance_status(performance, commit)
    unresolved = sorted(k for k, item in known.items()
                        if item["severity"] in ("critical", "major") and item["state"] != "fixed")
    invalid = failed or unresolved or "failed" in check_status.values() or perf == "failed" or any(
        item["failed"] for item in ci.values()
    )
    incomplete = (pending or blocked or not_run or set(check_status.values()) != {"passed"}
                  or perf != "recorded_for_review" or any(item["pending"] for item in ci.values()))
    return {
        "schema": 1, "requirements": ["REL-01", "REL-02"], "source_commit": commit,
        "package_sha256": package, "candidate_evidence_sha256": candidate_digest,
        "source": log["source"], "manual_acceptance": "not_asserted", "publication": "not_authorized",
        "assessment": ("synthetic_only" if log["source"] == "synthetic_fixture" else
                       "issues_present" if invalid else "incomplete" if incomplete else "review_required"),
        "functional": {"in_scope": len(requirements), "with_passed_case": len(covered),
                       "without_passed_case": pending, "failed_cases": sorted(failed), "blocked_cases": sorted(blocked),
                       "not_run_cases": sorted(not_run)},
        "checks": check_status, "ci": ci, "performance": perf, "unresolved_major_or_critical": unresolved,
        "anomalies": [{k: item[k] for k in ("id", "severity", "state")} for item in known.values()],
    }


def registry_at(commit):
    return subprocess.run(
        ["git", "show", f"{commit}:{REGISTRY}"], cwd=ROOT, check=True,
        capture_output=True, text=True, encoding="utf-8", timeout=15,
    ).stdout


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    for name in ("candidate", "package", "review"):
        parser.add_argument("--" + name, type=Path, required=True)
    for name in ("ci", "performance"):
        parser.add_argument("--" + name, type=Path)
    args = parser.parse_args()
    try:
        raw = args.candidate.read_bytes()
        candidate = decode(raw)
        commit, package = identity(candidate)
        require(args.package.name == candidate["package_filename"] and digest(args.package) == package,
                "ZIP differs from the specific DOC-10 candidate; unwrap the GitHub artifact first")
        registry = registry_at(commit)
        report = assemble(candidate, sha256(raw).hexdigest(), scope(registry), decode(args.review.read_bytes()),
                          decode(args.ci.read_bytes()) if args.ci else {},
                          decode(args.performance.read_bytes()) if args.performance else None)
    except (OSError, ValueError, TypeError, KeyError, AttributeError, csv.Error, subprocess.SubprocessError):
        parser.exit(1, "REL-01/02: invalid, mismatched or unavailable candidate evidence\n")
    print(json.dumps(report, indent=2, ensure_ascii=False))
    return {"review_required": 0, "issues_present": 2, "incomplete": 3, "synthetic_only": 4}[report["assessment"]]


if __name__ == "__main__":
    raise SystemExit(main())
