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
    "schema": 2, "decision": "go", "candidate_evidence_sha256": digest,
    "version": candidate["version"], "source_commit": candidate["source_commit"],
    "package_sha256": candidate["package_sha256"], "approved_by": "Synthetic reviewer",
    "approved_on": "2026-01-01", "rationale": "Synthetic test only, never a production decision.",
    "open_critical_high": 0, "open_release_blockers": [],
    "checks": {key: {"status": "passed", "evidence": "fixture-only evidence"} for key in REQUIRED_CHECKS},
}
review = {
    "candidate_evidence_sha256": digest,
    "reviewed_by": "Synthetic security reviewer",
    "reviewed_on": "2026-01-01",
    "scan_report": "fixture-only evidence: scan",
    "platform": {
        layer: {
            "status": "reviewed", "version": "fixture version", "rationale": "Synthetic example only.",
            "evidence": "fixture-only evidence: inventory",
        }
        for layer in module["REQUIRED_PLATFORM"] | module["OPTIONAL_PLATFORM"]
    },
    "findings": [
        {
            "id": key, "severity": "high", "release_blocker": True, "disposition": "fixed",
            "rationale": "Synthetic example only.", "evidence": "fixture-only evidence: rationale",
            "retest": "fixture-only evidence: retest",
        }
        for key in sorted(module["required_blocker_ids"]())
    ],
}
approval["security_review"] = review

assert validate(approval, candidate, digest)
# The internal review policy is version-specific and does not waive any finding.
internal = deepcopy(approval)
internal.update(schema=3, assessment_mode="internal_automated_human_review",
                assessment_limitations="Synthetic review scope only; no external assessment.")
internal["checks"]["sec_p5_internal_assessment_and_retest"] = internal["checks"].pop("sec_p5_independent_assessment_and_retest")
assert validate(internal, candidate, digest)
for invalid in (
    {**internal, "assessment_mode": "independent"},
    {**internal, "assessment_limitations": ""},
    {**internal, "open_critical_high": 1},
    {**internal, "security_review": {}},
    {**internal, "checks": approval["checks"]},
):
    try:
        validate(invalid, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Invalid internal approval accepted")
try:
    validate({**internal, "version": "1.0.1"}, {**candidate, "version": "1.0.1"}, digest)
except ValueError:
    pass
else:
    raise AssertionError("Internal review policy accepted for another release")
# A product-distribution review still requires security evidence for the
# candidate and all findings. A third-party server's patch inventory is not
# substituted for reference-stack compatibility.
product = deepcopy(internal)
product["schema"] = 4
product["checks"]["supported_stack_security_advisories"] = product["checks"].pop("host_joomla_php_patches")
product_review = product["security_review"]
product_review["platform_scope"] = "supported_reference_stack"
product_review["deployment_operations"] = {
    "status": "separate_operational_review",
    "responsibility": "Synthetic hosting operator maintains own supported platform.",
    "evidence": "fixture-only evidence: operational checklist",
}
web = product_review["platform"]["webserver"]
web.pop("version")
web.update(status="compatibility_reviewed", integration="Fixture native PHP interface",
           tested_behavior="Synthetic compatibility behavior only.",
           version_limitations="Synthetic server patch inventory is not asserted.")
assert validate(product, candidate, digest)
for change in (
    {"platform_scope": ""},
    {"deployment_operations": {}},
    {"platform": {}},
    {"findings": []},
):
    bad = deepcopy(product)
    bad["security_review"].update(change)
    try:
        validate(bad, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Incomplete product distribution review accepted")
for field in ("integration", "tested_behavior", "version_limitations"):
    bad = deepcopy(product)
    bad["security_review"]["platform"]["webserver"][field] = ""
    try:
        validate(bad, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Missing webserver compatibility evidence accepted")
for check in module["PRODUCT_CHECKS"]:
    bad = deepcopy(product)
    del bad["checks"][check]
    try:
        validate(bad, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Missing product release check accepted")
for change in ({"open_critical_high": 1}, {"decision": "no-go"},
               {"candidate_evidence_sha256": "0" * 64}, {"assessment_limitations": ""}):
    try:
        validate({**product, **change}, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Invalid product approval accepted")
try:
    validate({**product, "version": "1.0.1"}, {**candidate, "version": "1.0.1"}, digest)
except ValueError:
    pass
else:
    raise AssertionError("Product internal review policy accepted for another release")
bad = deepcopy(product)
bad["security_review"]["platform"]["php"] = deepcopy(web)
try:
    validate(bad, candidate, digest)
except ValueError:
    pass
else:
    raise AssertionError("Skipped core reference runtime version")
bad = deepcopy(product)
bad["security_review"]["findings"][0]["disposition"] = "open"
try:
    validate(bad, candidate, digest)
except ValueError:
    pass
else:
    raise AssertionError("Unresolved known blocker accepted in product scope")

for change in (
    {"schema": 1}, {"security_review": {}}, {"decision": "no-go"}, {"candidate_evidence_sha256": "0" * 64},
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
for field, replacement in (
    ("candidate_evidence_sha256", "9" * 64),
    ("reviewed_on", "2026-01-02"),
    ("scan_report", ""),
    ("platform", {}),
    ("findings", []),
    ("findings", review["findings"] + review["findings"]),
    ("findings", [{**review["findings"][0], "retest": ""}, *review["findings"][1:]]),
    ("findings", [{**review["findings"][0], "disposition": "open"}, *review["findings"][1:]]),
    ("findings", [{**review["findings"][0], "disposition": "false_positive"}, *review["findings"][1:]]),
):
    bad = {**approval, "security_review": {**review, field: replacement}}
    try:
        validate(bad, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Invalid security review accepted")

skip_core = deepcopy(approval)
skip_core["security_review"]["platform"]["php"]["status"] = "not_applicable"
reviewed_false_positive = dict(
    review["findings"][0], id="SYNTHETIC-FINDING", release_blocker=False, disposition="false_positive",
)
unexplained = deepcopy(approval)
unexplained["security_review"]["findings"].append({**reviewed_false_positive, "rationale": ""})
open_high_risk = deepcopy(approval)
open_high_risk["security_review"]["findings"].append({**reviewed_false_positive, "disposition": "open"})
for invalid in (skip_core, unexplained, open_high_risk):
    try:
        validate(invalid, candidate, digest)
    except ValueError:
        pass
    else:
        raise AssertionError("Skipped required layer or unresolved safety decision")
with_optional_and_reviewed_false_positive = deepcopy(approval)
with_optional_and_reviewed_false_positive["security_review"]["platform"]["clamav"]["status"] = "not_applicable"
with_optional_and_reviewed_false_positive["security_review"]["findings"].append(reviewed_false_positive)
assert validate(with_optional_and_reviewed_false_positive, candidate, digest)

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
        assert "Synthetic security reviewer" not in result.stdout + result.stderr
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
public_verify = publish.index("Verify public ZIP, changelog and documentation before promoting update feed")
assert verify < gate < release < public_verify
assert "dist/jdlearn.xml" in publish[release:public_verify]
assert "public update feed differs from candidate" in publish[public_verify:]
assert "JDLEARN_FTPS_" not in publish
assert "publish_update_feed_ftps.py" not in publish
assert "JDLEARN_SEC_P5_APPROVAL: ${{ secrets.JDLEARN_SEC_P5_APPROVAL }}" in publish
assert "environment: jdlearn-release-production" in publish
ci = (ROOT / ".github/workflows/ci.yml").read_text()
assert "python3 tests/sec-p5-release-approval.py" in ci
print("SEC-P5 approval gate: synthetic positive and fail-closed regressions passed; no release authorized")
