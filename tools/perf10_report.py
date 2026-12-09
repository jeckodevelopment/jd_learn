#!/usr/bin/env python3
"""Assemble sanitized benchmark evidence from local files, never run a benchmark."""

import argparse
import csv
from hashlib import sha256
import io
import json
from pathlib import Path

import perf01_plan as plan
import perf03_report as budgets

MODES = ("cold_check", "sustained", "peak", "recovery")
METRICS = (
    "cpu_peak_percent", "ram_peak_mib", "php_workers_peak", "db_connections_peak",
    "db_lock_waits", "db_slow_queries", "storage_read_p95_ms", "storage_write_p95_ms",
    "mail_backlog_peak", "pdf_backlog_peak",
)
PROVIDERS = ("youtube", "vimeo", "cloudflarestream")
COUNTERS = ("seconds", "registered_students", "sessions_peak", "active_students_min", "in_flight_peak",
            "backend_requests", "technical_errors")
BROWSER_OUTCOMES = ("not_run", "passed", "failed")


def assemble(environment, observations, evidence, samples):
    plan.check_environment(environment, plan.read_json(plan.TEMPLATE))
    budgets.exact(observations, ("candidate_commit", "source", "cache", "backend_provider", "windows", "providers",
                                 "instrumentation", "residual_limits"), "observations")
    backend = budgets.evaluate(evidence, io.StringIO(samples))
    if (observations["source"], observations["candidate_commit"]) != (backend["source"], backend["candidate_commit"]):
        raise ValueError("Observations and response samples have different candidate/source")
    if (environment["candidate_commit"], environment["region"], environment["probe_region"]) != (
        backend["candidate_commit"], backend["site_region"], backend["probe_region"],
    ):
        raise ValueError("Evidence and environment have different candidate/locations")
    if observations["backend_provider"] != "simulated":
        raise ValueError("Backend load evidence must exclude live external providers")
    budgets.exact(observations["cache"], ("cold_check", "plateaus"), "cache")
    cache = observations["cache"]
    if cache["cold_check"] not in (None, "cleared_before_observation"):
        raise ValueError("Unknown cold-cache observation")
    if cache["plateaus"] not in (None, "warmed_before_plateaus"):
        raise ValueError("Unknown warm-cache observation")
    incomplete = list(backend["incomplete"])
    if not all(cache.values()):
        incomplete.append("cache_observation_missing")
    for field in ("instrumentation", "residual_limits"):
        value = observations[field]
        if value is None:
            incomplete.append(field + "_missing")
        elif type(value) is not str or not value.strip() or len(value) > 500:
            raise ValueError(f"{field}: expected short sanitized text")

    budgets.exact(observations["windows"], MODES, "windows")
    windows = {}
    for mode, window in observations["windows"].items():
        budgets.exact(window, (*COUNTERS, "telemetry"), mode)
        budgets.exact(window["telemetry"], METRICS, mode + "/telemetry")
        for name, value in [(key, window[key]) for key in COUNTERS] + list(window["telemetry"].items()):
            budgets.nonnegative(value, f"{mode}/{name}", missing=True)
            if value is None:
                incomplete.append(f"missing:{mode}/{name}")
        seconds, requests, errors = (window[field] for field in ("seconds", "backend_requests", "technical_errors"))
        if seconds == 0 or (requests is not None and errors is not None and errors > requests):
            raise ValueError(f"{mode}: invalid duration or errors")
        if window["telemetry"]["cpu_peak_percent"] is not None and window["telemetry"]["cpu_peak_percent"] > 100:
            raise ValueError(f"{mode}: use normalized aggregate CPU 0–100")
        declared, opened, active = (window[field] for field in
                                    ("registered_students", "sessions_peak", "active_students_min"))
        if active is not None and (
            (declared is not None and active > declared) or (opened is not None and active > opened)
        ):
            raise ValueError(f"{mode}: active students exceed the population or peak sessions")
        if mode in budgets.PLATEAUS:
            proof = backend["plateaus"][mode]
            error_counts = backend["errors_by_plateau"][mode]
            pairs = (
                (seconds, proof["continuous_seconds"]), (active, proof["active_learners_min"]),
                (requests, error_counts["valid"]), (errors, error_counts["failed_or_timeout"]),
            )
            if any(left is not None and right is not None and left != right for left, right in pairs):
                raise ValueError(f"{mode}: durations, active counts or sample totals do not reconcile")
        windows[mode] = {
            **window,
            "backend_requests_per_second": requests / seconds if requests is not None and seconds else None,
            "technical_error_percent": errors * 100 / requests if errors is not None and requests else None,
        }

    providers = observations["providers"]
    budgets.exact(providers, PROVIDERS, "provider browser observations")
    for name, outcome in providers.items():
        if outcome not in BROWSER_OUTCOMES:
            raise ValueError(f"{name}: unknown browser outcome")
        if outcome == "not_run":
            incomplete.append(f"browser_not_run:{name}")
    saturation = backend["saturation_reported"]
    if saturation["state"] == "not_tested":
        incomplete.append("limiting_resource_not_assessed")
    failures = backend["failures"] + [f"browser_failed:{name}" for name, value in providers.items() if value == "failed"]
    return {
        "schema": 1, "requirement": "PERF-10", "acceptance": "AC-36", "manual_acceptance": "not_asserted",
        "source": backend["source"], "candidate_commit": backend["candidate_commit"],
        "assessment": ("synthetic_only" if backend["source"] == "synthetic_fixture" else
                       "outside_budgets" if failures else "incomplete" if incomplete else "review_required"),
        "environment": environment, "cache": cache, "backend_provider": "simulated",
        "windows": windows, "provider_browser_checks": providers,
        "instrumentation": observations["instrumentation"], "residual_limits": observations["residual_limits"],
        "failures": failures, "incomplete": incomplete, "backend": backend,
        "samples_sha256": sha256(samples.encode("utf-8")).hexdigest(),
    }


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    for name in ("environment", "observations", "evidence", "samples"):
        parser.add_argument("--" + name, type=Path, required=True)
    args = parser.parse_args()
    try:
        # Keep original newlines for the sample fingerprint; strip only an optional CSV BOM.
        samples = args.samples.read_bytes().decode("utf-8-sig")
        report = assemble(plan.read_json(args.environment), plan.read_json(args.observations),
                          plan.read_json(args.evidence), samples)
    except (OSError, ValueError, csv.Error) as exc:
        parser.exit(1, f"PERF-10 input error: {exc}\n")
    print(json.dumps(report, indent=2, ensure_ascii=False))
    return {"review_required": 0, "outside_budgets": 2, "incomplete": 3, "synthetic_only": 4}[report["assessment"]]


if __name__ == "__main__":
    raise SystemExit(main())
