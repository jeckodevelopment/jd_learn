#!/usr/bin/env python3
"""PERF-10 evidence reconciliation without any site, network or load."""
import copy
import csv
import io
import json
from pathlib import Path
import runpy
import subprocess
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT / "tools"))
model = runpy.run_path(str(ROOT / "tools/perf10_report.py"))
assemble = model["assemble"]
plan, budgets = model["plan"], model["budgets"]
evidence = plan.read_json(ROOT / "docs/PERF03_EVIDENCE_TEMPLATE.json")
environment = plan.read_json(plan.TEMPLATE)
meta = plan.read_json(ROOT / "docs/PERF10_OBSERVATIONS_TEMPLATE.json")
for key, value in environment.items():
    environment[key] = (True if key in plan.SAFETY_FIELDS else
                        100 if key in plan.LIMIT_FIELDS else "a" * 40 if key == "candidate_commit" else "test")
evidence.update(candidate_commit="a" * 40, site_region="test", probe_region="test")
evidence["saturation"] = {"state": "not_observed_within_cap", "active_learners": 500, "limiting_resource": None}
for item in evidence["integrity"].values():
    item.update(checked=1, findings=0)
meta.update(candidate_commit="a" * 40, source="synthetic_fixture", instrumentation="Synthetic fixture counters",
            residual_limits="No actual measurements")
meta["cache"].update(cold_check="cleared_before_observation", plateaus="warmed_before_plateaus")
meta["providers"] = dict.fromkeys(model["PROVIDERS"], "passed")
out = io.StringIO()
writer = csv.writer(out)
writer.writerow(budgets.FIELDS)
for phase, window in meta["windows"].items():
    active, seconds = budgets.PLATEAUS.get(phase, (0, 60))
    requests = 0
    if phase in budgets.PLATEAUS:
        evidence["plateaus"][phase].update(active_learners_min=active, continuous_seconds=seconds)
        for op, limit in budgets.LIMITS.items():
            for n in range(25):
                writer.writerow((f"{phase}-{op}-{n}", phase, "backend", op, "ok", limit))
                requests += 1
    window.update(seconds=seconds, registered_students=10000, sessions_peak=1000, active_students_min=active,
                  in_flight_peak=25, backend_requests=requests, technical_errors=0)
    window["telemetry"] = dict.fromkeys(model["METRICS"], 0)

samples = out.getvalue()
report = assemble(environment, meta, evidence, samples)
assert report["assessment"] == "synthetic_only" and report["manual_acceptance"] == "not_asserted"
assert report["backend"]["latency"]["peak"]["page"]["p95_ms"] == 1500
assert report["windows"]["peak"]["backend_requests_per_second"] == 100 / 600
assert report["backend"]["saturation_reported"]["state"] == "not_observed_within_cap"

meta["source"] = evidence["source"] = "measured"  # Exercise measured path with controlled data, not a result.
assert assemble(environment, meta, evidence, samples)["assessment"] == "review_required"
missing = copy.deepcopy(meta)
missing["cache"]["cold_check"] = None
missing["windows"]["peak"]["backend_requests"] = None
missing["windows"]["peak"]["telemetry"]["db_lock_waits"] = None
missing["providers"]["vimeo"] = "not_run"
report = assemble(environment, missing, evidence, samples)
assert report["assessment"] == "incomplete"
assert {"cache_observation_missing", "browser_not_run:vimeo", "missing:peak/db_lock_waits"} <= set(report["incomplete"])
failed = copy.deepcopy(meta)
failed["providers"]["youtube"] = "failed"
assert assemble(environment, failed, evidence, samples)["assessment"] == "outside_budgets"

wrong_counts = copy.deepcopy(meta)
wrong_counts["windows"]["peak"]["backend_requests"] += 1
for bad_environment, bad_meta in (
    ({**environment, "candidate_commit": "b" * 40}, meta),
    (environment, {**meta, "candidate_commit": "b" * 40}),
    (environment, {**meta, "backend_provider": "live"}),
    (environment, wrong_counts),
):
    try:
        assemble(bad_environment, bad_meta, evidence, samples)
    except ValueError:
        pass
    else:
        raise AssertionError("Incompatible evidence accepted")

with tempfile.TemporaryDirectory() as work:
    cmd = [sys.executable, str(ROOT / "tools/perf10_report.py")]
    for name, value in (("environment", environment), ("observations", meta), ("evidence", evidence),
                        ("samples", samples)):
        path = Path(work) / name
        path.write_text(value if name == "samples" else json.dumps(value), encoding="utf-8")
        cmd.extend(["--" + name, str(path)])
    result = subprocess.run(cmd, check=True, capture_output=True, text=True)
    assert json.loads(result.stdout)["assessment"] == "review_required"
print("PERF-10: offline report, mixed evidence rejection, throughput, telemetry and no auto-acceptance verified")
