#!/usr/bin/env python3
"""Exercise offline PERF-03 report rules using only synthetic inputs."""

import copy
import csv
import importlib.util
import io
import json
from pathlib import Path
import subprocess
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "tools/perf03_report.py"
spec = importlib.util.spec_from_file_location("perf03_report", SCRIPT)
model = importlib.util.module_from_spec(spec)
spec.loader.exec_module(model)
profile = json.loads((ROOT / "docs/PERF01_PROFILE_1.0.0.json").read_text(encoding="utf-8"))
assert model.PLATEAUS == {
    row["id"]: (row["to"], row["seconds"]) for row in profile["phases"] if row["id"] in {"sustained", "peak"}
}
template = ROOT / "docs/PERF03_EVIDENCE_TEMPLATE.json"
evidence = json.loads(template.read_text(encoding="utf-8"))
evidence.update(candidate_commit="a" * 40, site_region="eu-test", probe_region="eu-test")
for phase, active, seconds in (("sustained", 300, 3600), ("peak", 500, 600)):
    evidence["plateaus"][phase].update(active_learners_min=active, continuous_seconds=seconds)
for info in evidence["integrity"].values():
    info.update(checked=4, findings=0)


def data_csv(rows):
    stream = io.StringIO()
    writer = csv.writer(stream)
    writer.writerow(model.FIELDS)
    writer.writerows(rows)
    stream.seek(0)
    return stream


def baseline():
    for phase in ("sustained", "peak"):
        for op, limit in (("page", 1500), ("progress_save", 800), ("answer_save", 800), ("quiz_submit", 2000)):
            for n in range(25):
                yield (f"{phase}-{op}-{n}", phase, "backend", op, "ok", limit)


def rejects(rows, meta=evidence):
    try:
        model.evaluate(meta, data_csv(rows))
    except ValueError:
        return
    raise AssertionError("Invalid input accepted")


rows = list(baseline())
separate = [
    ("browser-1", "peak", "client_render", "other", "ok", 18000),
    ("provider-1", "peak", "provider_load", "other", "timeout", ""),
    ("player-1", "sustained", "playback", "other", "unexpected_error", 60000),
    ("peak-burst-1", "burst_quiz_submit", "backend", "quiz_submit", "timeout", ""),
    ("denial-1", "peak", "backend", "page", "expected_denial", 45000),
]
report = model.evaluate(evidence, data_csv(rows + separate))
assert report["assessment"] == "within_budgets" and report["manual_acceptance"] == "not_asserted"
assert report["source"] == "synthetic_fixture"
assert report["errors_all_plateaus"]["valid"] == 200
assert report["errors_by_plateau"]["peak"]["expected_denial_excluded"] == 1
assert len(report["diagnostics_excluded_from_budgets"]) == 4
assert report["saturation_reported"]["state"] == "not_tested"
assert report["latency"]["peak"]["page"]["p95_ms"] == 1500

# 1/100 valid requests is precisely 1%, even with many expected denials.
timeout = ("timeout-1", "peak", "backend", "page", "timeout", "")
test = rows.copy()
test[-1] = timeout
rate = model.evaluate(evidence, data_csv(test + separate))
assert rate["errors_by_plateau"]["peak"]["rate_percent"] == 1.0
assert rate["assessment"] == "outside_budgets" and "technical_errors:peak" in rate["failures"]
assert model.evaluate(evidence, data_csv(rows + [timeout]))["assessment"] == "within_budgets"
assert "duplicate" not in str(rate["failures"])

# Nearest rank on 25 values uses position 24. A single slow sample does not move p95.
with_tail = rows.copy()
with_tail[24] = (*rows[24][:-1], 5500)
report = model.evaluate(evidence, data_csv(with_tail))
assert report["latency"]["sustained"]["page"]["p95_ms"] == 1500
assert report["latency"]["sustained"]["page"]["p99_ms"] == 5500
with_tail[23] = (*rows[23][:-1], 1501)
assert "latency:sustained/page" in model.evaluate(evidence, data_csv(with_tail))["failures"]

missing = model.evaluate(evidence, data_csv(row for row in rows if row[3] != "answer_save"))
assert missing["assessment"] == "incomplete" and "no_successful_samples:peak/answer_save" in missing["incomplete"]
assert model.evaluate(evidence, data_csv([]))["assessment"] == "incomplete"
for change, key in (
    ({"probe_region": "other"}, "probe_not_in_reference_region"),
    ({"plateaus": {**evidence["plateaus"], "peak": {"continuous_seconds": 599, "active_learners_min": 500}}}, "required_window_not_proven:peak"),
):
    missing = model.evaluate({**evidence, **change}, data_csv(rows))
    assert missing["assessment"] == "incomplete" and key in missing["incomplete"]
unknown_integrity = copy.deepcopy(evidence)
unknown_integrity["integrity"]["cross_user_exposure"].update(checked=0, findings=0)
assert model.evaluate(unknown_integrity, data_csv(rows))["assessment"] == "incomplete"
damaged = copy.deepcopy(evidence)
damaged["integrity"]["confirmed_duplicate"]["findings"] = 1
assert "integrity_findings:confirmed_duplicate" in model.evaluate(damaged, data_csv(rows))["failures"]
observed = {"state": "observed", "active_learners": 550, "limiting_resource": "php_workers"}
assert model.evaluate({**evidence, "saturation": observed}, data_csv(rows))["saturation_reported"] == observed

rejects([rows[0], rows[0]])
rejects([(*rows[0][:-1], -1)])
rejects([("bad", "peak", "playback", "quiz_submit", "ok", 50)])
rejects(rows, {**evidence, "saturation": {"state": "observed", "active_learners": None, "limiting_resource": None}})

with tempfile.TemporaryDirectory() as work:
    base = Path(work)
    input_csv, meta = base / "samples.csv", base / "evidence.json"
    input_csv.write_text(data_csv(rows).read(), encoding="utf-8")
    meta.write_text(json.dumps(evidence), encoding="utf-8")
    cmd = [sys.executable, str(SCRIPT), "--samples", str(input_csv), "--evidence", str(meta)]
    result = subprocess.run(cmd, check=True, capture_output=True, text=True)
    assert json.loads(result.stdout)["assessment"] == "within_budgets"
    meta.write_text(json.dumps(damaged), encoding="utf-8")
    assert subprocess.run(cmd, capture_output=True).returncode == 2

print("PERF-03: latency boundaries, strict error rate, integrity, absent evidence and scope separation verified offline")
