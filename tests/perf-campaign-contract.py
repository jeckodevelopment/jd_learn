#!/usr/bin/env python3
"""Offline tests for the manually started performance harness, without traffic."""

import asyncio
from email.message import Message
from io import BytesIO, StringIO
import json
from pathlib import Path
import runpy
import threading
from unittest.mock import Mock, patch
from urllib.error import HTTPError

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


def response(status, content_type, payload, reference=None):
    headers = Message()
    headers["Content-Type"] = content_type
    if reference is not None:
        headers["X-JLMS-Request-Id"] = reference
    return HTTPError("http://127.0.0.1:8093/index.php", status, "fixture", headers, BytesIO(payload))


ref = "0123456789abcdef"
assert model["error_reference"](response(500, "text/html", b"private HTML", ref)) == ref
payload = json.dumps({"data": {"request_id": ref, "raw": "private SQL"}}).encode()
assert model["error_reference"](response(500, "application/json", payload)) == ref
assert model["error_reference"](response(500, "application/json", payload + b" " * 4097)) is None
assert model["error_reference"](response(500, "text/html", b"private", "<bad-header>")) is None

stream = StringIO()
rec = model["Recorder"](stream, lambda: "peak")
student = model["Student"]({"flow": {}, "enrollment": 3}, rec)
student.opener = Mock()
student.opener.open.side_effect = response(500, "application/json", payload)
try:
    student.request("/index.php?option=com_jlms&task=video.playback&private=do-not-export")
except request_error as exc:
    assert exc.reason == "http_500"
else:
    raise AssertionError("Expected HTTP 500")
assert stream.getvalue().splitlines()[1].startswith("s1,peak,backend,other,unexpected_error,")
assert rec.server_errors == [{"sample": "s1", "phase": "peak", "route": "video.playback",
                              "status": 500, "reference": ref}]

error_report = runpy.run_path(str(ROOT / "tools/perf_campaign/error_report.py"))
prefix = "PRIVATE DATE\tERROR\tPRIVATE CLIENT\tcom_jlms\tVideo operation failed"
tail = f"; correlation={ref}; code=COM_JLMS_SAVE_FAILED;"
log = prefix + tail + " type=Joomla\\Database\\Exception\\ExecutionFailureException; line=439"
result = error_report["correlate"](rec.server_errors + [
    {"sample": "s2", "phase": "peak", "route": "quiz", "status": 500, "reference": None},
    {"sample": "s3", "phase": "peak", "route": "quiz.save", "status": 503, "reference": "f" * 16},
], [log, prefix + "; unstructured SQL secret"])
assert result["match_counts"] == {"matched": 1, "no_reference": 1, "no_log_entry": 1}
assert result["errors"][0]["exception_type"].endswith("ExecutionFailureException")
assert result["errors"][0]["line"] == 439
assert all(x not in json.dumps(result) for x in (ref, "PRIVATE", "SQL secret", "do-not-export"))
assert all("reference" not in row for row in result["errors"])
ambiguous = error_report["correlate"](rec.server_errors, [log, log.replace("line=439", "line=777")])
assert ambiguous["match_counts"] == {"ambiguous_log_entry": 1}
execute = (ROOT / "tools/perf_campaign/execute.sh").read_text()
assert '"$work/private-logs/custom-logging.php" "$report/http-5xx-diagnostics.json"' in execute
assert 'cp "$work/private-' not in execute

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
