#!/usr/bin/env python3
"""Read recorded samples and lab observations. No requests and no automatic acceptance."""

import argparse
import csv
from collections import Counter
import json
from pathlib import Path
import runpy

ROOT = Path(__file__).resolve().parents[2]


def peak_value(values):
    valid = [v for v in values if isinstance(v, (int, float))]
    return max(valid, default=None)


def p95(values):
    ordered = sorted(v for v in values if isinstance(v, (int, float)))
    return ordered[(95 * len(ordered) + 99) // 100 - 1] if ordered else None


def resource_report(folder, observed):
    path = folder / "resource-samples.jsonl"
    rows, bad_rows = [], 0
    if path.exists():
        for line in path.read_text().splitlines():
            try:
                rows.append(json.loads(line))
            except ValueError:
                bad_rows += 1
    environment = next((r for r in rows if r.get("kind") == "environment"), None)
    all_samples = [r for r in rows if r.get("kind") == "sample"]
    windows = {}
    for phase, info in observed["observations"].items():
        samples = [r for r in all_samples if info["start_monotonic_s"] <= r["monotonic_s"] <= info["end_monotonic_s"]]
        db = [r["database"] for r in samples]
        # Deltas use the first and last observed sample in each window, not fictitious exact phase boundaries.
        def delta(name):
            values = [d.get(name) for d in db]
            return values[-1] - values[0] if len(values) > 1 and all(isinstance(v, int) for v in values) and values[-1] >= values[0] else None
        windows[phase] = {
            "sample_count": len(samples),
            "sample_span_s": round(samples[-1]["monotonic_s"] - samples[0]["monotonic_s"], 3) if samples else None,
            "cpu_peak_percent": peak_value(r.get("cpu_percent") for r in samples),
            "ram_peak_bytes": peak_value(r.get("ram_bytes") for r in samples),
            "php_server_group_processes_peak": peak_value(r.get("php_server_group_processes") for r in samples),
            "db_connections_peak": peak_value(d.get("Threads_connected") for d in db),
            "db_row_lock_waits_delta": delta("Innodb_row_lock_waits"),
            "db_slow_queries_delta": delta("Slow_queries"),
            "storage_probe_read_p95_ms": p95(r.get("storage_read_ms") for r in samples),
            "storage_probe_fsync_write_p95_ms": p95(r.get("storage_write_ms") for r in samples),
            "mail_pending_peak": peak_value(d.get("mail_pending") for d in db),
            "pdf_pending_render_peak": peak_value(d.get("pdf_pending") for d in db),
            "pdf_recovery_jobs_peak": peak_value(d.get("pdf_recovery_jobs") for d in db),
            "outbox_unprocessed_peak": peak_value(d.get("outbox_pending") for d in db),
            "database_first": db[0] if db else None, "database_last": db[-1] if db else None,
        }
    cache = folder / "cache-probe.csv"
    cache_rows = []
    if cache.exists():
        with cache.open(newline="") as stream:
            cache_rows = list(csv.DictReader(stream))
    cache_ok = len(cache_rows) == 3 and [r.get("phase") for r in cache_rows] == ["cold_php_catalogue", "warm_php_catalogue", "warm_php_catalogue"] and all(r.get("http_status") == "200" for r in cache_rows)
    return {
        "environment": environment, "windows": windows, "samples": len(all_samples),
        "invalid_sample_lines": bad_rows,
        "cache_probe_available": cache_ok,
        "limitations": [
            "CPU/RAM scope is the job container (server plus client); MySQL sidecar is separate.",
            "Live PHP server group process count is not busy-worker occupancy; no FPM is used.",
            "Storage p95 describes synthetic 4 KiB probes on the job mount, not DB-side I/O.",
            "DB counters use declared long_query_time and exclude raw query logging.",
            "Joomla cache is off; initial and repeated catalogue timings are PHP startup/warm observations, not a fully cold database.",
            "No Scheduler dispatch or outgoing email; pending counts are observed, not an asserted drain. Outbox count includes all rows without processed_at.",
        ],
    }


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--reports", type=Path, required=True)
    parser.add_argument("--mode", choices=("smoke", "diagnostic", "campaign", "instrumented"), required=True)
    args = parser.parse_args()
    folder = args.reports
    model = runpy.run_path(str(ROOT / "tools/perf03_report.py"))
    template = json.loads((ROOT / "docs/PERF03_EVIDENCE_TEMPLATE.json").read_text())
    observed = json.loads((folder / "observations.json").read_text())
    checks = json.loads((folder / "database-integrity.json").read_text())
    template.update(
        source="measured" if args.mode in ("campaign", "instrumented") else "synthetic_fixture",
        candidate_commit=(folder / "candidate-sha").read_text().strip(),
        site_region="runner_local", probe_region="runner_local",
    )
    for phase in template["plateaus"]:
        measured = observed["observations"].get(phase, {})
        template["plateaus"][phase].update(
            continuous_seconds=measured.get("seconds_observed"), active_learners_min=measured.get("observed_active_min")
        )
    for key in ("confirmed_lost", "confirmed_duplicate"):
        template["integrity"][key] = checks[key]
    template["integrity"]["cross_user_exposure"] = observed["cross_user_exposure"]
    with (folder / "samples.csv").open(newline="", encoding="utf-8") as handle:
        report = model["evaluate"](template, handle)
    if args.mode == "instrumented":
        telemetry = resource_report(folder, observed)
        above = observed["observations"].get("above_peak", {})
        with (folder / "samples.csv").open(newline="", encoding="utf-8") as handle:
            groups, counts = model["load_samples"](handle)
        total = Counter()
        for (phase, scope, _operation), values in counts.items():
            if phase == "above_peak" and scope == "backend":
                total.update(values)
        errors = model["errors"](total)
        latency = {}
        for op, limit in model["LIMITS"].items():
            key = ("above_peak", "backend", op)
            item = model["stats"](groups.get(key, ()), counts.get(key, Counter()))
            item["p95_budget_ms"] = limit
            item["within_budget"] = item["p95_ms"] <= limit if item["p95_ms"] is not None else None
            latency[op] = item
        covered = above.get("seconds_observed", 0) >= 300 and above.get("observed_active_min", 0) == 600
        budgets_ok = all(item["within_budget"] is True for item in latency.values())
        if covered and budgets_ok and errors["strictly_under_1_percent"] is True and report["assessment"] == "within_budgets":
            template["saturation"] = {
                "state": "not_observed_within_cap", "active_learners": 600, "limiting_resource": None,
            }
            report["saturation_reported"] = template["saturation"]
        # A failed/incomplete plateau requires resource review; do not infer a limiting resource automatically.
        telemetry["above_peak"] = {"covered": covered, "active_learners": above.get("observed_active_min"),
                                   "latency": latency, "errors": errors,
                                   "saturation_reported": template["saturation"]}
        telemetry["manual_acceptance"] = "not_asserted"
        metrics = ("cpu_peak_percent", "ram_peak_bytes", "php_server_group_processes_peak", "db_connections_peak", "db_row_lock_waits_delta", "db_slow_queries_delta", "storage_probe_read_p95_ms", "storage_probe_fsync_write_p95_ms", "mail_pending_peak", "pdf_pending_render_peak", "pdf_recovery_jobs_peak", "outbox_unprocessed_peak")
        telemetry["missing_required_windows_or_metrics"] = [
            f"{phase}/{metric}" for phase in ("sustained", "peak", "above_peak", "controlled_recovery")
            for metric in metrics if telemetry["windows"].get(phase, {}).get(metric) is None
        ]
        telemetry["complete_for_review"] = bool(telemetry["environment"] and telemetry["cache_probe_available"] and not telemetry["invalid_sample_lines"] and not telemetry["missing_required_windows_or_metrics"])
        (folder / "resource-report.json").write_text(json.dumps(telemetry, indent=2) + "\n")

    # This local PHP dev-server result cannot substitute for measured hosting and browser validation.
    report["environment_limit"] = "disposable local Joomla; PHP CLI workers; no live provider or hosting acceptance"
    if args.mode == "diagnostic":
        report["diagnostic_reached_targets"] = all(
            template["plateaus"][phase]["continuous_seconds"] is not None
            and template["plateaus"][phase]["continuous_seconds"] >= 120
            and template["plateaus"][phase]["active_learners_min"] is not None
            and template["plateaus"][phase]["active_learners_min"] >= target
            for phase, target in (("sustained", 300), ("peak", 500))
        )
    (folder / "response-report.json").write_text(json.dumps(report, indent=2) + "\n")
    if any(entry["findings"] for entry in template["integrity"].values()):
        return 2
    if args.mode == "diagnostic" and not report["diagnostic_reached_targets"]:
        return 3
    if args.mode == "instrumented" and not telemetry["complete_for_review"]:
        return 3
    if args.mode in ("campaign", "instrumented") and report["assessment"] != "within_budgets":
        return 3
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
