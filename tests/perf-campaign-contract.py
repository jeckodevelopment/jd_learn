#!/usr/bin/env python3
"""Offline tests for the manually started performance harness, without traffic."""

import asyncio
import json
from pathlib import Path
import runpy
import threading
from unittest.mock import patch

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
diagnostic = model["phases"]("diagnostic")
assert [(p["to"], p["seconds"]) for p in diagnostic if p["id"] in {"sustained", "peak"}] == [
    (300, 120), (500, 120),
]
assert sum(p["seconds"] for p in diagnostic) == 900
assert sum(model["MIX"].values()) == 500
assert model["phases"]("smoke")[0]["to"] == 4
page = model["Page"]('<form id="form" action="/index.php"><input name="username"><input name="password"></form>')
assert page.forms == [["form", "/index.php", {"username": "", "password": ""}]]
payload = json.dumps({"com_jlms.video": {"token": "fake"}})
assert model["options"](f'<script type="application/json">{payload}</script>', "com_jlms.video") == {"token": "fake"}

class FakeStudent:
    spec = {"user": "synthetic", "activity": "browse", "start_offset_s": 0, "think_min_s": 0, "think_max_s": 0}

    def __init__(self, failures, stop):
        self.failures = list(failures)
        self.stop = stop
        self.logged_in = self.recovering = self.failed = False
        self.cycles = self.calls = 0

    def login(self, _password):
        self.logged_in = True

    def browse(self):
        self.calls += 1
        if self.failures:
            raise self.failures.pop(0)
        self.stop.set()


async def actor(failures, smoke=False):
    stop = threading.Event()
    fake = FakeStudent(failures, stop)
    enabled = asyncio.Event()
    enabled.set()
    events = []

    def note(event, flow, stage, reason=None):
        events.append((event, flow, stage, reason))
        if event == "recovery":
            assert fake.recovering and fake.cycles == 0

    study = model["study"]
    with patch.dict(study.__globals__, {"RECOVERY_DELAYS": (0, 0, 0)}), patch("random.Random.random", return_value=0):
        await asyncio.wait_for(study(fake, "fixture", enabled, stop, smoke, note), timeout=2)
    return fake, events


request_error = model["RequestFailure"]
fake, events = asyncio.run(actor([request_error("http_503")]))
assert not fake.failed and not fake.recovering and fake.cycles == 1 and fake.calls == 2
assert [e[0] for e in events] == ["entered", "error", "recovery", "recovered"]
assert ("error", "browse", "browse", "http_503") in events

fake, events = asyncio.run(actor([request_error("timeout") for _ in range(5)]))
assert fake.failed and fake.cycles == 0 and fake.calls == 4
assert events[-1] == ("exited", "browse", "browse", "timeout")

for reason, smoke in (("http_403", False), ("timeout", True), ("mutation_rejected", False)):
    fake, events = asyncio.run(actor([request_error(reason)], smoke=smoke))
    assert fake.failed and fake.calls == 1 and events[-1][-1] == reason

fake, events = asyncio.run(actor([model["IsolationError"]("not included in report")]))
assert fake.failed and fake.stop.is_set()
assert events[-1] == ("safety_stop", "browse", "browse", None)


wf = (ROOT / ".github/workflows/performance-manual.yml").read_text()
assert wf.split("permissions:", 1)[0].split("\non:\n", 1)[1].startswith("  workflow_dispatch:\n")
assert all(trigger not in wf.split("permissions:", 1)[0] for trigger in ("push:", "schedule:", "pull_request:"))
assert "          - diagnostic" in wf
assert 'test "$CANDIDATE_COMMIT" = "$GITHUB_SHA"' in wf
assert 'test "$CONFIRMATION" = "RUN DISPOSABLE JD LEARN LOAD"' in wf
assert "paths:" not in wf and "path: .runtime/perf-evidence/" in wf
for path in ("ci.yml", "release.yml"):
    normal = (ROOT / ".github/workflows" / path).read_text()
    assert "perf_campaign/execute.sh" not in normal
    assert "performance-manual.yml" not in normal
print("Manual performance contract: isolated target, manual trigger, thresholds and safe report boundary verified offline")
