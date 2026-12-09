#!/usr/bin/env python3
"""Evaluate recorded PERF-03 inputs offline. No traffic, load, or release approval."""

import argparse
from collections import Counter, defaultdict
import csv
import json
from pathlib import Path
import re

FIELDS = ("sample_id", "phase", "scope", "operation", "outcome", "duration_ms")
PLATEAUS = {"sustained": (300, 3600), "peak": (500, 600)}
PHASES = set(PLATEAUS) | {
    "ramp_to_sustained", "ramp_to_peak", "ramp_above_peak", "above_peak",
    "controlled_recovery", "burst_course_entry", "burst_quiz_submit",
}
SCOPES = {"backend", "client_render", "provider_load", "playback"}
LIMITS = {"page": 1500, "progress_save": 800, "answer_save": 800, "quiz_submit": 2000}
OUTCOMES = {"ok", "unexpected_error", "timeout", "expected_denial"}
INTEGRITY = {"confirmed_lost", "confirmed_duplicate", "cross_user_exposure"}
TAG = re.compile(r"[A-Za-z0-9][A-Za-z0-9_.-]{0,63}")


def exact(obj, keys, label):
    if not isinstance(obj, dict) or set(obj) != set(keys):
        raise ValueError(f"{label}: wrong fields")


def nonnegative(value, label, missing=False):
    if value is None and missing:
        return
    if type(value) is not int or value < 0:
        raise ValueError(f"{label}: expected non-negative integer")


def check_evidence(data):
    exact(data, ("schema", "source", "candidate_commit", "site_region", "probe_region",
                 "plateaus", "integrity", "saturation"), "evidence")
    if type(data["schema"]) is not int or data["schema"] != 1 or data["source"] not in ("measured", "synthetic_fixture"):
        raise ValueError("Invalid evidence schema/source")
    sha = data["candidate_commit"]
    if sha is not None and (not isinstance(sha, str) or re.fullmatch(r"[a-f0-9]{40}", sha) is None):
        raise ValueError("Invalid candidate commit")
    for key in ("site_region", "probe_region"):
        value = data[key]
        if value is not None and (not isinstance(value, str) or not TAG.fullmatch(value)):
            raise ValueError(f"Invalid {key}")
    exact(data["plateaus"], PLATEAUS, "plateaus")
    for phase, info in data["plateaus"].items():
        exact(info, ("continuous_seconds", "active_learners_min"), phase)
        for key, value in info.items():
            nonnegative(value, f"{phase}/{key}", missing=True)
    exact(data["integrity"], INTEGRITY, "integrity")
    for name, info in data["integrity"].items():
        exact(info, ("checked", "findings"), name)
        checked, findings = info["checked"], info["findings"]
        nonnegative(checked, name, missing=True)
        nonnegative(findings, name, missing=True)
        if (checked is None) != (findings is None) or (checked is not None and findings > checked):
            raise ValueError(f"{name}: inconsistent checked/findings counts")
    observation = data["saturation"]
    exact(observation, ("state", "active_learners", "limiting_resource"), "saturation")
    state, active, resource = (observation[key] for key in ("state", "active_learners", "limiting_resource"))
    if state not in ("not_tested", "observed", "not_observed_within_cap"):
        raise ValueError("Unknown saturation state")
    nonnegative(active, "saturation/active_learners", missing=True)
    if state == "not_tested" and (active is not None or resource is not None):
        raise ValueError("Saturation marked untested but has an observation")
    if state != "not_tested" and not active:
        raise ValueError("Saturation observation requires an observed active learner count")
    if state == "observed" and (not isinstance(resource, str) or not TAG.fullmatch(resource)):
        raise ValueError("Observed saturation requires a limiting resource tag")
    if state == "not_observed_within_cap" and resource is not None:
        raise ValueError("Unobserved saturation cannot identify a limiting resource")


def load_samples(stream):
    reader = csv.reader(stream, strict=True)
    if next(reader, None) != list(FIELDS):
        raise ValueError("Wrong sample CSV header")
    seen = set()
    grouped = defaultdict(list)
    counts = defaultdict(Counter)
    for row in reader:
        if len(row) != len(FIELDS):
            raise ValueError(f"Line {reader.line_num}: wrong number of fields")
        sample, phase, scope, operation, outcome, duration = row
        if not TAG.fullmatch(sample) or sample in seen:
            raise ValueError(f"Line {reader.line_num}: missing/invalid/duplicate sample ID")
        seen.add(sample)
        if phase not in PHASES or scope not in SCOPES or outcome not in OUTCOMES:
            raise ValueError(f"Line {reader.line_num}: unknown phase, scope or outcome")
        if operation != "other" and (scope != "backend" or operation not in LIMITS):
            raise ValueError(f"Line {reader.line_num}: operation inconsistent with scope")
        if duration == "" and outcome == "timeout":
            elapsed = None
        elif re.fullmatch(r"[0-9]{1,9}", duration):
            elapsed = int(duration)
        else:
            raise ValueError(f"Line {reader.line_num}: invalid duration")
        key = (phase, scope, operation)
        counts[key][outcome] += 1
        if outcome == "ok":
            grouped[key].append(elapsed)
    return grouped, counts


def stats(values, counters):
    ordered = sorted(values)
    count = len(ordered)
    return {
        "successful": count,
        **{f"p{p}_ms": ordered[(p * count + 99) // 100 - 1] if count else None for p in (50, 95, 99)},
        **{name: counters[name] for name in ("unexpected_error", "timeout", "expected_denial")},
    }


def errors(counters):
    failures = counters["unexpected_error"] + counters["timeout"]
    valid = counters["ok"] + failures
    return {
        "valid": valid, "failed_or_timeout": failures, "expected_denial_excluded": counters["expected_denial"],
        "rate_percent": failures * 100 / valid if valid else None,
        "strictly_under_1_percent": failures * 100 < valid if valid else None,
    }


def evaluate(evidence, sample_stream):
    check_evidence(evidence)
    grouped, counts = load_samples(sample_stream)
    incomplete, failures = [], []
    if not evidence["candidate_commit"]:
        incomplete.append("candidate_missing")
    if not evidence["site_region"] or not evidence["probe_region"]:
        incomplete.append("region_missing")
    elif evidence["site_region"] != evidence["probe_region"]:
        incomplete.append("probe_not_in_reference_region")

    for name, info in sorted(evidence["integrity"].items()):
        if not info["checked"]:
            incomplete.append(f"integrity_unobserved:{name}")
        elif info["findings"]:
            failures.append(f"integrity_findings:{name}")

    latency, by_phase = {}, {}
    total_counts = Counter()
    for phase, (target, seconds) in PLATEAUS.items():
        window = evidence["plateaus"][phase]
        if (window["active_learners_min"] or 0) < target or (window["continuous_seconds"] or 0) < seconds:
            incomplete.append(f"required_window_not_proven:{phase}")
        phase_counts = Counter()
        for (row_phase, scope, _operation), row_counts in counts.items():
            if row_phase == phase and scope == "backend":
                phase_counts.update(row_counts)
        total_counts.update(phase_counts)
        by_phase[phase] = errors(phase_counts)
        if by_phase[phase]["strictly_under_1_percent"] is False:
            failures.append(f"technical_errors:{phase}")
        if not by_phase[phase]["valid"]:
            incomplete.append(f"no_valid_backend_samples:{phase}")
        latency[phase] = {}
        for op, limit in LIMITS.items():
            key = (phase, "backend", op)
            item = stats(grouped.get(key, ()), counts.get(key, Counter()))
            item["p95_budget_ms"] = limit
            p95 = item["p95_ms"]
            item["within_budget"] = p95 <= limit if p95 is not None else None
            if p95 is None:
                incomplete.append(f"no_successful_samples:{phase}/{op}")
            elif p95 > limit:
                failures.append(f"latency:{phase}/{op}")
            latency[phase][op] = item

    diagnostics = [
        {"phase": phase, "scope": scope, "operation": op, **stats(grouped.get(key, ()), counts[key])}
        for key in sorted(counts) for phase, scope, op in (key,)
        if scope != "backend" or phase not in PLATEAUS or op not in LIMITS
    ]
    total = errors(total_counts)
    if total["strictly_under_1_percent"] is False:
        failures.append("technical_errors:all_plateaus")
    return {
        "schema": 1, "requirement": "PERF-03", "acceptance": "AC-36", "manual_acceptance": "not_asserted",
        "source": evidence["source"], "candidate_commit": evidence["candidate_commit"],
        "site_region": evidence["site_region"], "probe_region": evidence["probe_region"],
        "plateaus": evidence["plateaus"],
        "assessment": "outside_budgets" if failures else "incomplete" if incomplete else "within_budgets",
        "failures": failures, "incomplete": incomplete, "latency": latency,
        "errors_by_plateau": by_phase, "errors_all_plateaus": total, "diagnostics_excluded_from_budgets": [
            item for item in diagnostics if item["scope"] != "backend" or item["phase"] not in PLATEAUS
        ],
        "other_backend_operations_without_latency_budget": [
            item for item in diagnostics if item["scope"] == "backend" and item["phase"] in PLATEAUS
        ],
        "integrity": evidence["integrity"], "saturation_reported": evidence["saturation"],
    }


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--samples", type=Path, required=True)
    parser.add_argument("--evidence", type=Path, required=True)
    args = parser.parse_args()
    try:
        evidence = json.loads(args.evidence.read_text(encoding="utf-8"))
        with args.samples.open(encoding="utf-8-sig", newline="") as stream:
            report = evaluate(evidence, stream)
    except (OSError, ValueError, csv.Error) as exc:
        parser.exit(1, f"PERF-03 input error: {exc}\n")
    print(json.dumps(report, indent=2, ensure_ascii=False))
    return {"within_budgets": 0, "outside_budgets": 2, "incomplete": 3}[report["assessment"]]


if __name__ == "__main__":
    raise SystemExit(main())
