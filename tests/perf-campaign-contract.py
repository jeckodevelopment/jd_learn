#!/usr/bin/env python3
"""Offline tests for the manually started performance harness, without traffic."""

import json
from pathlib import Path
import runpy

ROOT = Path(__file__).resolve().parents[1]
model = runpy.run_path(str(ROOT / "tools/perf_campaign/run.py"))
target = model["target"]
assert target("/index.php?option=com_jlms&view=courses").startswith("http://127.0.0.1:8093/")
assert target("/index.php/index.php?option=com_users") == "http://127.0.0.1:8093/index.php?option=com_users"
for uri in ("https://example.invalid/index.php", "https://example.invalid/index.php/index.php",
            "/administrator/index.php/index.php", "/index.php/index.php/index.php", "//example.invalid/index.php",
            "http://127.0.0.1:8080/index.php", "http://localhost:8093/index.php", "/administrator/index.php",
            "http://name@127.0.0.1:8093/index.php", "/index.php#fragment"):
    try:
        target(uri)
    except model["CampaignError"]:
        pass
    else:
        raise AssertionError("Off-lab, different port, or non-frontend request accepted")
phases = model["phases"]("campaign")
assert [(p["to"], p["seconds"]) for p in phases if p["id"] in {"sustained", "peak"}] == [(300, 3600), (500, 600)]
assert all(p["to"] <= 500 for p in phases)
assert sum(model["MIX"].values()) == 500
assert model["phases"]("smoke")[0]["to"] == 4
page = model["Page"]('<form id="form" action="/index.php"><input name="username"><input name="password"></form>')
assert page.forms == [["form", "/index.php", {"username": "", "password": ""}]]
payload = json.dumps({"com_jlms.video": {"token": "fake"}})
assert model["options"](f'<script type="application/json">{payload}</script>', "com_jlms.video") == {"token": "fake"}

wf = (ROOT / ".github/workflows/performance-manual.yml").read_text()
assert wf.split("permissions:", 1)[0].split("\non:\n", 1)[1].startswith("  workflow_dispatch:\n")
assert all(trigger not in wf.split("permissions:", 1)[0] for trigger in ("push:", "schedule:", "pull_request:"))
assert 'test "$CANDIDATE_COMMIT" = "$GITHUB_SHA"' in wf
assert 'test "$CONFIRMATION" = "RUN DISPOSABLE JD LEARN LOAD"' in wf
assert "paths:" not in wf and "path: .runtime/perf-evidence/" in wf
for path in ("ci.yml", "release.yml"):
    normal = (ROOT / ".github/workflows" / path).read_text()
    assert "perf_campaign/execute.sh" not in normal
    assert "performance-manual.yml" not in normal
print("Manual performance contract: isolated target, manual trigger, thresholds and safe report boundary verified offline")
