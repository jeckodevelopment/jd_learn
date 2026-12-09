#!/usr/bin/env python3
"""REL dossier exercises sanitized, synthetic-only evidence."""

from contextlib import redirect_stderr, redirect_stdout
from copy import deepcopy
from hashlib import sha256
import io
import json
from pathlib import Path
import runpy
import sys
import tempfile
from unittest.mock import patch

ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "tools/rel_candidate_dossier.py"
model = runpy.run_path(str(SCRIPT))
requirements = model["scope"]((ROOT / model["REGISTRY"]).read_text())
assert len(requirements) >= 234 and "REP-01" not in requirements
assert "MAIL-11.1" in requirements["MAIL-11"]
template = json.loads((ROOT / "docs/REL_01_02_REVIEW_TEMPLATE.json").read_text())
assert set(template["checks"]) == model["MANUAL"] | model["AUTOMATED"]
assert {entry["outcome"] for entry in template["checks"].values()} == {"not_run"}
assert template["candidate_evidence_sha256"] is None
assemble = model["assemble"]
payload = b"synthetic release bytes"
commit = "b" * 40
candidate = {
    "schema_version": 2, "status": "candidate_not_approved", "manual_joomla_acceptance": "not_asserted",
    "version": "1.0.0", "source_commit": commit, "package_sha256": sha256(payload).hexdigest(),
    "package_filename": "pkg_jlms-1.0.0.zip",
}
raw = json.dumps(candidate).encode()
digest = sha256(raw).hexdigest()
review = {
    "schema": 1, "source": "synthetic_fixture", "candidate_evidence_sha256": digest, "anomalies": [],
    "checks": {key: {"outcome": "passed", "evidence": "synthetic receipt"} for key in
               model["MANUAL"] | model["AUTOMATED"]},
    "cases": [
        {"requirement": key, "scenario": sorted(values)[0], "method": "manual",
         "outcome": "passed", "evidence": "synthetic receipt"}
        for key, values in requirements.items()
    ],
}
exports = {}
for offset, (lane, (path, names)) in enumerate(model["CI"].items(), 1):
    exports[lane] = {
        "run": {"path": path, "event": "workflow_dispatch", "head_sha": commit,
                "head_repository": {"full_name": "jeckodevelopment/jd_learn"},
                "id": offset, "run_attempt": 2, "status": "completed", "conclusion": "success"},
        "jobs": {"total_count": len(names), "jobs": [
            {"name": name, "run_id": offset, "head_sha": commit, "run_attempt": 2, "status": "completed",
             "conclusion": "success"} for name in sorted(names)
        ]},
    }

assert assemble(candidate, digest, requirements, review, exports)["assessment"] == "synthetic_only"
# Exercise measured status branches without producing or attributing a real report.
review["source"] = "review_log"
performance = {"requirement": "PERF-10", "candidate_commit": commit, "source": "measured",
               "assessment": "review_required"}
full = assemble(candidate, digest, requirements, review, exports, performance)
assert full["assessment"] == "review_required" and full["manual_acceptance"] == "not_asserted"
assert full["publication"] == "not_authorized"
assert assemble(candidate, digest, requirements, review, exports)["assessment"] == "incomplete"
assert assemble(candidate, digest, requirements, review, exports,
                {**performance, "source": "synthetic_fixture"})["performance"] == "synthetic_only"
short = deepcopy(review)
missing = short["cases"].pop()["requirement"]
short["checks"].pop("restore")
report = assemble(candidate, digest, requirements, short, exports, performance)
assert report["functional"]["without_passed_case"] == [missing]
assert report["checks"]["restore"] == "not_run" and report["assessment"] == "incomplete"
pending = deepcopy(review)
pending["cases"].append({**review["cases"][0], "method": "automated", "outcome": "not_run"})
report = assemble(candidate, digest, requirements, pending, exports, performance)
assert report["assessment"] == "incomplete" and len(report["functional"]["not_run_cases"]) == 1
skipped = deepcopy(exports)
job = skipped["verification"]["jobs"]["jobs"].pop()
skipped["verification"]["jobs"]["jobs"].append({**job, "conclusion": "skipped"})
report = assemble(candidate, digest, requirements, review, skipped, performance)
assert report["ci"]["verification"]["pending"] == [job["name"]] and report["assessment"] == "incomplete"
issue = {"id": "REGRESSION-1", "severity": "major", "state": "open", "reproduction": "synthetic steps",
         "decision": "synthetic disposition", "evidence": "synthetic receipt"}
failed = deepcopy(review)
failed["anomalies"].append(issue)
failed["checks"]["restore"] = {"outcome": "failed", "anomaly": issue["id"], "evidence": "synthetic failure"}
report = assemble(candidate, digest, requirements, failed, exports, performance)
assert report["assessment"] == "issues_present" and report["unresolved_major_or_critical"] == [issue["id"]]
assert "synthetic steps" not in json.dumps(report)

invalid = []
for case in (
    {**review["cases"][0], "requirement": "REP-01"},
    {**review["cases"][0], "scenario": "AC-999999"},
    {**review["cases"][0], "outcome": "failed", "anomaly": "MISSING"},
    review["cases"][0],
):
    invalid.append(({**review, "cases": [*review["cases"], case]}, exports, performance))
stale = deepcopy(exports)
stale["verification"]["jobs"]["jobs"][0]["run_attempt"] = 1
invalid.append((review, stale, performance))
pr_from_other_base = deepcopy(exports)
pr_from_other_base["verification"]["run"]["event"] = "pull_request"
invalid.append((review, pr_from_other_base, performance))
invalid.append((review, exports, {**performance, "candidate_commit": "a" * 40}))
invalid.append(({**review, "candidate_evidence_sha256": "0" * 64}, exports, performance))
for invalid_review, invalid_ci, invalid_perf in invalid:
    try:
        assemble(candidate, digest, requirements, invalid_review, invalid_ci, invalid_perf)
    except ValueError:
        pass
    else:
        raise AssertionError("Wrong scope, absent finding or candidate mismatch accepted")

with tempfile.TemporaryDirectory() as work:
    folder = Path(work)
    evidence = folder / "candidate.json"
    evidence.write_bytes(raw)
    package = folder / candidate["package_filename"]
    package.write_bytes(payload)
    log = folder / "review.json"
    log.write_text(json.dumps({**review, "source": "synthetic_fixture"}))
    argv = [str(SCRIPT), "--candidate", str(evidence), "--package", str(package), "--review", str(log)]
    got_commits = []

    def fixture_registry(requested_commit):
        got_commits.append(requested_commit)
        return (ROOT / model["REGISTRY"]).read_text()

    def run_cli():
        out, err = io.StringIO(), io.StringIO()
        with patch.object(sys, "argv", argv), patch.dict(
            model["main"].__globals__, registry_at=fixture_registry
        ), redirect_stdout(out), redirect_stderr(err):
            try:
                status = model["main"]()
            except SystemExit as exc:
                status = exc.code
        return status, out.getvalue(), err.getvalue()

    code, stdout, stderr = run_cli()
    assert code == 4 and json.loads(stdout)["assessment"] == "synthetic_only", stderr
    package.write_bytes(b"wrong bytes")
    code, stdout, stderr = run_cli()
    assert code == 1 and not stdout
    assert got_commits == [commit]

print("REL-01/02 offline dossier: exact package, scope, missing results, anomalies and CI attempts verified")
