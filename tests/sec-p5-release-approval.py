#!/usr/bin/env python3
"""Offline SEC-P5 approval gate regressions. All approvals are synthetic."""
from copy import deepcopy
import hashlib
import json
import os
import runpy
from pathlib import Path
import subprocess
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
module = runpy.run_path(str(ROOT / "tools/sec_p5_release_approval.py"))
REQUIRED_CHECKS = module["REQUIRED_CHECKS"]
validate = module["validate"]
decode = module["decode"]

candidate = {
    "schema_version": 2, "status": "candidate_not_approved",
    "manual_joomla_acceptance": "not_asserted", "version": "1.0.0",
    "source_commit": "a" * 40, "package_sha256": "b" * 64,
}
raw = json.dumps(candidate).encode()
digest = hashlib.sha256(raw).hexdigest()
approval = {
    "schema": 1, "decision": "go", "candidate_evidence_sha256": digest,
    "version": candidate["version"], "source_commit": candidate["source_commit"],
    "package_sha256": candidate["package_sha256"], "approved_by": "Synthetic reviewer",
    "approved_on": "2026-01-01", "rationale": "Synthetic test only, never a production decision.",
    "open_critical_high": 0, "open_release_blockers": [],
    "checks": {key: {"status": "passed", "evidence": "fixture-only evidence"} for key in REQUIRED_CHECKS},
}
assert validate(approval, candidate, digest)
for change in (
    {"decision": "no-go"}, {"candidate_evidence_sha256": "0" * 64},
    {"source_commit": "c" * 40}, {"package_sha256": "d" * 64},
    {"version": "1.0.1"}, {"approved_by": ""}, {"approved_on": "9999-12-31"},
    {"rationale": " "}, {"open_critical_high": 1}, {"open_critical_high": False},
    {"open_release_blockers": ["VIDEO-LEGACY-STORAGE"]}, {"checks": {}},
):
    try:
        validate({**approval, **change}, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Invalid approval accepted")
for key in REQUIRED_CHECKS:
    for mode in ("missing", "pending", "no evidence"):
        broken = deepcopy(approval)
        if mode == "missing":
            del broken["checks"][key]
        elif mode == "pending":
            broken["checks"][key]["status"] = "pending"
        else:
            broken["checks"][key]["evidence"] = ""
        try:
            validate(broken, candidate, digest)
        except ValueError:
            pass
        else:
            raise AssertionError("Invalid check accepted")
try:
    decode('{"decision":"no-go","decision":"go"}')
except ValueError:
    pass
else:
    raise AssertionError("Duplicate key accepted")
with tempfile.TemporaryDirectory() as tmp:
    path = Path(tmp) / "candidate.json"
    path.write_bytes(raw)
    def run(payload, expected):
        env = dict(os.environ)
        env.pop("JDLEARN_SEC_P5_APPROVAL", None)
        if payload is not None:
            env["JDLEARN_SEC_P5_APPROVAL"] = payload
        result = subprocess.run(
            [sys.executable, str(ROOT / "tools/sec_p5_release_approval.py"), "--candidate", str(path)],
            env=env, capture_output=True, text=True,
        )
        assert (result.returncode == 0) == expected
        assert "Synthetic reviewer" not in result.stdout + result.stderr
        assert "fixture-only evidence" not in result.stdout + result.stderr
    run(None, False)
    run("invalid-json", False)
    run(json.dumps(approval), True)
    path.write_bytes(raw + b"\n")
    run(json.dumps(approval), False)

# The current development review is an actual NO-GO, not a future approval.
decision = json.loads((ROOT / "docs/SEC_P5_RELEASE_DECISION_1.0.0.json").read_text())
risk = json.loads((ROOT / "docs/SEC_P5_RISK_REVIEW_1.0.0.json").read_text())
assert decision["decision"] == "no-go"
assert decision["final_release_authorized"] is False
assert decision["manual_joomla_acceptance_performed"] is False
assert set(risk["blocked_release_on"]) <= set(decision["open_release_blockers"])
assert decision["independent_penetration_test_performed"] is False
assert decision["source_commit"] and decision["ci_run_id"]
assert len(decision["rationale"]) >= 20
workflow = (ROOT / ".github/workflows/release.yml").read_text()
publish = workflow.split("  publish:", 1)[1]
verify = publish.index("--output dist/RELEASE_CANDIDATE_EVIDENCE.json --verify")
gate = publish.index("python3 tools/sec_p5_release_approval.py --candidate dist/RELEASE_CANDIDATE_EVIDENCE.json")
release = publish.index("gh release create")
ftps = publish.index("python3 tools/publish_update_feed_ftps.py")
assert verify < gate < release < ftps
assert "JDLEARN_SEC_P5_APPROVAL: ${{ secrets.JDLEARN_SEC_P5_APPROVAL }}" in publish
assert "environment: jdlearn-release-production" in publish
ci = (ROOT / ".github/workflows/ci.yml").read_text()
assert "python3 tests/sec-p5-release-approval.py" in ci
print("SEC-P5 approval gate: synthetic positive and fail-closed regressions passed; no release authorized")
