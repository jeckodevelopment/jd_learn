#!/usr/bin/env python3
"""Manually run the JD Learn synthetic campaign on the disposable local Joomla only."""

import argparse
import asyncio
from collections import Counter, deque
from concurrent.futures import ThreadPoolExecutor
import csv
from html.parser import HTMLParser
from http.client import HTTPException
from http.cookiejar import CookieJar
import json
import os
from pathlib import Path
import random
import re
import threading
import time
from urllib.error import HTTPError, URLError
from urllib.parse import parse_qs, urlencode, urljoin, urlsplit
from urllib.request import build_opener, HTTPCookieProcessor, HTTPRedirectHandler, ProxyHandler
import uuid

BASE = "http://127.0.0.1:8093"
PROFILE = Path(__file__).resolve().parents[2] / "docs/PERF01_PROFILE_1.0.0.json"
FIELDS = ("sample_id", "phase", "scope", "operation", "outcome", "duration_ms")
ACTIONS = {"video": {"playback", "save", "close"}, "quiz": {"start", "save", "submit"}}
MIX = {"video": 300, "quiz": 100, "browse": 75, "progress": 25}
RECOVERY_DELAYS = (1, 2, 4)


class CampaignError(RuntimeError):
    pass


class IsolationError(CampaignError):
    pass


class RequestFailure(CampaignError):
    def __init__(self, reason):
        super().__init__(reason)
        self.reason = reason


class AuthorizationExposure(CampaignError):
    pass


def target(value, base=BASE + "/"):
    """Never follow a redirect, action, URL or proxy outside the loopback lab."""
    parsed = urlsplit(urljoin(base, value))
    if (parsed.scheme, parsed.netloc) != ("http", "127.0.0.1:8093") or parsed.username or parsed.fragment:
        raise IsolationError("Unexpected destination outside disposable Joomla")
    # Joomla running under the PHP CLI server can emit this duplicate route
    # in native form actions. Normalize only that exact local alias.
    if parsed.path == "/index.php/index.php":
        parsed = parsed._replace(path="/index.php")
    if parsed.path not in ("", "/", "/index.php"):
        raise IsolationError("Only native frontend routes are permitted")
    return parsed.geturl()


class Redirects(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return super().redirect_request(req, fp, code, msg, headers, target(newurl, req.full_url))


class Page(HTMLParser):
    def __init__(self, body):
        super().__init__(convert_charrefs=True)
        self.forms = []
        self.links = {}
        self.current = None
        self.feed(body)

    def handle_starttag(self, tag, attrs):
        values = dict(attrs)
        if tag == "form":
            self.current = [values.get("id"), values.get("action") or "/index.php", {}]
            self.forms.append(self.current)
        if tag == "input" and self.current and values.get("name"):
            self.current[2][values["name"]] = values.get("value", "")
        if tag == "a" and values.get("id") and values.get("href"):
            self.links[values["id"]] = values["href"]

    def handle_endtag(self, tag):
        if tag == "form":
            self.current = None


def options(body, key):
    for script in re.findall(r"<script[^>]*>(.*?)</script>", body, re.S):
        try:
            values = json.loads(script)
        except ValueError:
            continue
        if isinstance(values, dict) and isinstance(values.get(key), dict):
            return values[key]
    raise CampaignError("Required native script options missing")


def phases(mode):
    rows = json.loads(PROFILE.read_text())["phases"]
    if mode == "smoke":
        return [{"id": "ramp_to_sustained", "from": 4, "to": 4, "seconds": 15}]
    if mode not in ("diagnostic", "campaign", "instrumented"):
        raise CampaignError("Unknown workload mode")
    safe = [dict(p) for p in rows if not p.get("exploratory")]
    safe[-1]["from"] = 500
    if [(p["to"], p["seconds"]) for p in safe if p["id"] in {"sustained", "peak"}] != [(300, 3600), (500, 600)]:
        raise CampaignError("Unapproved campaign profile")
    if mode == "instrumented":
        # Only the existing fixed, bounded disposable profile is permitted.
        expected = [("ramp_to_sustained", 0, 300, 300), ("sustained", 300, 300, 3600),
                    ("ramp_to_peak", 300, 500, 300), ("peak", 500, 500, 600),
                    ("ramp_above_peak", 500, 600, 300), ("above_peak", 600, 600, 300),
                    ("controlled_recovery", 600, 0, 300)]
        if [(p["id"], p["from"], p["to"], p["seconds"]) for p in rows] != expected:
            raise CampaignError("Unapproved instrumented profile")
        return [dict(p) for p in rows]
    if mode == "diagnostic":
        diagnostic_seconds = {"sustained": 120, "peak": 120, "controlled_recovery": 60}
        for phase in safe:
            phase["seconds"] = diagnostic_seconds.get(phase["id"], phase["seconds"])
    return safe


def load_actors(path, mode):
    data = json.loads(path.read_text())
    nonce = os.environ.get("JLMS_PERF_NONCE", "")
    if (not re.fullmatch(r"[a-f0-9]{32}", nonce) or data["nonce"] != nonce
            or data["mode"] != mode or os.environ.get("JLMS_TEST_DISPOSABLE") != "1"):
        raise CampaignError("Fixture not bound to this manual isolated run")
    actors = data["actors"]
    expected = (dict.fromkeys(MIX, 1) if mode == "smoke" else
                {name: count * 6 // 5 for name, count in MIX.items()} if mode == "instrumented" else MIX)
    if Counter(a["activity"] for a in actors) != expected or len({a["user"] for a in actors}) != len(actors):
        raise CampaignError("Incorrect cohort mix or duplicate synthetic accounts")
    if mode != "smoke" and (data["registered"], data["enrollments"]) != (10000, 100000):
        raise CampaignError("The full cohort requires the declared Joomla fixture")
    return data


def error_reference(response):
    """Use only the server-generated token; never keep error text or payloads."""
    token = response.headers.get("X-JLMS-Request-Id", "")
    if re.fullmatch(r"[a-f0-9]{16}", token):
        return token
    if response.headers.get_content_type() == "application/json":
        try:
            raw = response.read(4097)
            if len(raw) > 4096:
                return None
            body = json.loads(raw)
            if isinstance(body, dict) and isinstance(body.get("data"), dict):
                token = body["data"].get("request_id")
                if isinstance(token, str) and re.fullmatch(r"[a-f0-9]{16}", token):
                    return token
        except (ValueError, OSError, HTTPException):
            pass
    return None


def error_route(url):
    query = parse_qs(urlsplit(url).query)
    if query.get("option") != ["com_jlms"]:
        return "other"
    task = query.get("task", [""])[0]
    group, _, action = task.partition(".")
    if action in ACTIONS.get(group, ()):
        return task
    view = query.get("view", [""])[0]
    return view if view in ("classroom", "quiz", "courses") else "other"


class Recorder:
    def __init__(self, stream, phase_at):
        self.writer = csv.writer(stream)
        self.writer.writerow(FIELDS)
        self.phase_at = phase_at
        self.count = 0
        self.pending = 0
        self.in_flight = Counter()
        self.failures = deque(maxlen=200)
        self.server_errors = []
        self.lock = threading.Lock()
        self.stop = threading.Event()

    def begin(self, phase):
        with self.lock:
            self.pending += 1
            self.in_flight[phase] = max(self.in_flight[phase], self.pending)

    def record(self, phase, op, success, elapsed, server_error=None):
        with self.lock:
            self.count += 1
            self.pending -= 1
            sample = f"s{self.count}"
            self.writer.writerow((sample, phase, "backend", op, success, elapsed))
            if server_error is not None:
                self.server_errors.append({"sample": sample, "phase": phase, **server_error})
            self.failures.append(success not in ("ok", "expected_denial"))
            if len(self.failures) >= 30 and sum(self.failures) * 10 >= len(self.failures):
                self.stop.set()


class Student:
    def __init__(self, spec, recorder):
        self.spec = spec
        self.recorder = recorder
        self.opener = build_opener(ProxyHandler({}), HTTPCookieProcessor(CookieJar()), Redirects())
        self.flow = spec["flow"]
        self.enrollment = spec["enrollment"]
        self.logged_in = False
        self.cycles = 0
        self.failed = False
        self.recovering = False
        self.proof = {"quiz": 0, "video": False, "certificate": False}

    def request(self, path, operation="other", fields=None, marker=None, json_request=False, binary_prefix=None,
                expect_denied=False):
        if self.recorder.stop.is_set():
            raise CampaignError("Circuit breaker tripped")
        phase = self.recorder.phase_at()
        url = target(path)
        since = time.monotonic()
        result = "unexpected_error"
        server_error = None
        self.recorder.begin(phase)
        try:
            with self.opener.open(url, None if fields is None else urlencode(fields).encode(), timeout=12) as response:
                target(response.geturl())
                if expect_denied:
                    raise AuthorizationExposure("Unexpected successful authorization response")
                payload = response.read(2_000_001)
                if len(payload) > 2_000_000 or response.status != 200:
                    raise RequestFailure("response_contract")
                if binary_prefix is not None:
                    if not payload.startswith(binary_prefix):
                        raise RequestFailure("file_contract")
                    result = "ok"
                    return None
                body = payload.decode()
            if marker and marker not in body:
                raise RequestFailure("missing_expected_view")
            if json_request:
                value = json.loads(body)
                if value.get("success") is not True:
                    raise RequestFailure("mutation_rejected")
                body = value["data"]
            result = "ok"
            return body
        except HTTPError as exc:
            if expect_denied and exc.code in (403, 404):
                payload = exc.read(2_000_001)
                if len(payload) > 2_000_000:
                    raise CampaignError("Denied response exceeded the probe limit")
                if b'<p>Synthetic reading.</p>' in payload:
                    raise AuthorizationExposure("Unexpected content in denied response")
                result = "expected_denial"
                return True
            if 500 <= exc.code <= 599:
                server_error = {"status": exc.code, "route": error_route(url), "reference": error_reference(exc)}
            raise RequestFailure(f"http_{exc.code}") from None
        except (TimeoutError, URLError) as exc:
            if isinstance(exc, TimeoutError) or isinstance(getattr(exc, "reason", None), TimeoutError):
                result = "timeout"
            raise RequestFailure("timeout" if result == "timeout" else "transport") from None
        finally:
            self.recorder.record(phase, operation, result, round((time.monotonic() - since) * 1000), server_error)

    def login(self, password):
        body = self.request("/index.php?option=com_users&view=login")
        login_form = next((f for f in Page(body).forms if {"username", "password"} <= set(f[2])), None)
        if login_form is None:
            raise CampaignError("Native login form missing")
        _, action, form = login_form
        self.request(action, fields={**form, "username": self.spec["user"], "password": password})
        self.reading()
        self.logged_in = True

    def reading(self):
        path = f"/index.php?option=com_jlms&view=classroom&id={self.enrollment}&lesson_id={self.flow['text']}"
        return self.request(path, "page", marker='id="jlms-classroom"')

    def lecture(self, kind):
        view = "quiz" if kind == "quiz" else "classroom"
        path = f"/index.php?option=com_jlms&view={view}&id={self.enrollment}&lesson_id={self.flow[kind]}"
        body = self.request(path, "page", marker=f'id="jlms-{view}"')
        config = options(body, f"com_jlms.{kind}")
        fields = {"enrollment_id": self.enrollment, "lesson_id": self.flow[kind], config["token"]: 1}
        return fields

    def mutate(self, kind, action, fields, op="other"):
        if action not in ACTIONS[kind]:
            raise CampaignError("Unexpected operation")
        return self.request(f"/index.php?option=com_jlms&task={kind}.{action}&format=json", op, fields,
                            json_request=True)

    def begin_video(self):
        fields = {**self.lecture("video"), "consent": 1}
        grant = self.mutate("video", "playback", fields)
        if grant.get("tracking") is not True or grant.get("provider") != "youtube":
            raise CampaignError("Unexpected player grant")
        return fields, grant, time.monotonic()

    def save_video(self, context):
        fields, grant, since = context
        start = int(grant["resume_ms"])
        duration = int(grant["duration_ms"])
        # Leave headroom for the synthetic playback loop; no buffer or SDK is fetched.
        start = start if start < duration - 35000 else 0
        elapsed = min(30000, max(250, int((time.monotonic() - since) * 1000)))
        fields = {**fields, "session_id": grant["session_id"]}
        tracking = [
            {"id": 1, "type": "play", "position_ms": start, "client_ms": 0, "rate_milli": 1000, "playing": True},
            {"id": 2, "type": "position", "position_ms": min(duration, start + elapsed), "client_ms": elapsed,
             "rate_milli": 1000, "playing": True},
        ]
        saved = self.mutate("video", "save", {**fields, "duration_ms": duration, "events_json": json.dumps(tracking),
                            "sequence": grant["next_sequence"], "source_revision": grant["source_revision"]},
                            "progress_save")
        self.proof["video"] = self.proof["video"] or int(saved["covered_ms"]) > 0
        self.mutate("video", "close", fields)

    def begin_quiz(self):
        fields = self.lecture("quiz")
        state = self.mutate("quiz", "start", {**fields, "mutation_id": str(uuid.uuid4())})
        attempt = state["attempt"]
        return {**fields, "attempt_id": attempt["id"], "revision": attempt["revision"],
                "answers_json": json.dumps({str(q["id"]): ["first"] for q in state["questions"]})}

    def save_quiz(self, fields):
        saved = self.mutate("quiz", "save", {**fields, "mutation_id": str(uuid.uuid4())}, "answer_save")
        self.mutate("quiz", "submit", {**fields, "mutation_id": str(uuid.uuid4()),
                    "revision": saved["attempt"]["revision"]}, "quiz_submit")
        self.proof["quiz"] += 1

    def browse(self):
        self.request("/index.php?option=com_jlms&view=courses", "page", marker='id="jlms-courses"')
        self.reading()
        self.request(f"/index.php?option=com_jlms&task=attachment.download&format=raw&id={self.flow['material']}"
                     f"&enrollment_id={self.enrollment}", binary_prefix=b"\x89PNG")

    def complete(self):
        form = next((f for f in Page(self.reading()).forms if f[0] == "jlms-complete-form"), None)
        if form:
            self.request(form[1], "progress_save", fields=form[2], marker='id="jlms-classroom"')
        self.request(f"/index.php?option=com_jlms&task=certificate.download&enrollment_id={self.enrollment}",
                     binary_prefix=b"%PDF")
        self.proof["certificate"] = True


async def study(student, password, enabled, stop, smoke, note):
    async def perform(function, *args):
        return await asyncio.get_running_loop().run_in_executor(None, function, *args)

    rng = random.Random(student.spec["user"])
    kind = student.spec["activity"]
    started = False
    consecutive = 0
    if not smoke:
        await asyncio.sleep(student.spec["start_offset_s"] / 2)
    while not stop.is_set():
        if not enabled.is_set():
            await asyncio.sleep(0.25)
            continue
        stage = "login"
        try:
            if not student.logged_in:
                await perform(student.login, password)
                if not started:
                    note("entered", kind, stage)
                    started = True
            stage = f"{kind}_begin"
            think = rng.randint(student.spec["think_min_s"], student.spec["think_max_s"])
            if kind in {"video", "quiz"}:
                context = await perform(student.begin_video if kind == "video" else student.begin_quiz)
                await asyncio.sleep(1.2 if smoke else think)
                if stop.is_set():
                    break
                stage = f"{kind}_save"
                await perform(student.save_video if kind == "video" else student.save_quiz, context)
            else:
                stage = kind
                await perform(student.browse if kind == "browse" else student.complete)
            student.cycles += 1
            if consecutive:
                student.recovering = False
                note("recovered", kind, stage)
                consecutive = 0
            if smoke:
                return
            await asyncio.sleep(0.5 if kind in {"video", "quiz"} else think)
        except (IsolationError, AuthorizationExposure):
            note("safety_stop", kind, stage)
            student.failed = True
            stop.set()
            return
        except (CampaignError, OSError, ValueError, KeyError, TypeError, StopIteration) as exc:
            if stop.is_set():
                return
            reason = exc.reason if isinstance(exc, RequestFailure) else "scenario_contract"
            note("error", kind, stage, reason)
            # Do not replay a failed request or count this actor as active during recovery.
            # Only transport/server failures are eligible for a fresh scenario cycle.
            retryable = reason in ("timeout", "transport") or reason.startswith("http_5")
            if smoke or not retryable or consecutive == len(RECOVERY_DELAYS):
                note("exited", kind, stage, reason)
                student.failed = True
                return
            student.recovering = True
            note("recovery", kind, stage, reason)
            await asyncio.sleep(RECOVERY_DELAYS[consecutive] + rng.random())
            consecutive += 1


async def run(data, mode, samples, observations, proofs, private_errors):
    smoke = mode == "smoke"
    phases_to_run = phases(mode)
    password = os.environ.get("JLMS_PERF_PASSWORD", "")
    if len(password) < 20:
        raise CampaignError("Missing disposable identity secret")
    current = phases_to_run[0]["id"]
    recorder = Recorder(samples, lambda: current)
    students = [Student(row, recorder) for row in data["actors"]]
    enabled = [asyncio.Event() for _ in students]
    loop = asyncio.get_running_loop()
    loop.set_default_executor(ThreadPoolExecutor(max_workers=48))
    lifecycle = Counter()

    def note(event, flow, stage, reason=None):
        lifecycle[current, event, flow, stage, reason] += 1

    tasks = [asyncio.create_task(study(s, password, flag, recorder.stop, smoke, note))
             for s, flag in zip(students, enabled)]
    summary = {}
    auth = {"checked": 0, "findings": 0}
    try:
        # Check authenticated cross-account denial before the measured plateau.
        visitor, owner = students[:2]
        await loop.run_in_executor(None, visitor.login, password)
        auth["checked"] = 1
        try:
            path = f"/index.php?option=com_jlms&view=classroom&id={owner.enrollment}"
            await loop.run_in_executor(None, lambda: visitor.request(path, expect_denied=True))
        except AuthorizationExposure:
            auth["findings"] = 1
            recorder.stop.set()
        except CampaignError:
            auth["checked"] = 0
            recorder.stop.set()

        for phase in phases_to_run:
            if mode == "instrumented" and phase["id"] == "ramp_above_peak" and not all(
                summary.get(name, {}).get("seconds_observed", 0) >= duration
                and summary.get(name, {}).get("observed_active_min", 0) == count
                for name, duration, count in (("sustained", 3600, 300), ("peak", 600, 500))
            ):
                break
            current = phase["id"]
            start, observed = time.monotonic(), []
            while time.monotonic() - start < phase["seconds"] and not recorder.stop.is_set():
                elapsed = time.monotonic() - start
                # Reach the configured cohort before a plateau starts: live Joomla logins
                # take time and only authenticated learners count.
                grace = 30 if phase["id"] in {"ramp_to_sustained", "ramp_to_peak", "ramp_above_peak"} else 0
                ratio = min(1.0, elapsed / (phase["seconds"] - grace))
                count = round(phase["from"] + (phase["to"] - phase["from"]) * ratio)
                for index, flag in enumerate(enabled):
                    (flag.set if index < count else flag.clear)()
                active_now = sum(s.logged_in and not s.recovering and not task.done() and i < count
                                 for i, (s, task) in enumerate(zip(students, tasks)))
                observed.append(active_now)
                if smoke and all(t.done() for t in tasks):
                    break
                await asyncio.sleep(0.5 if smoke else 1)
            elapsed = int(time.monotonic() - start)
            summary[current] = {
                "seconds_observed": elapsed,
                "start_monotonic_s": round(start, 6),
                "end_monotonic_s": round(time.monotonic(), 6),
                "observed_active_min": min(observed, default=0),
                "observed_active_max": max(observed, default=0),
                "observed_active_start": observed[0] if observed else 0,
                "observed_active_end": observed[-1] if observed else 0,
                "active_samples": len(observed),
            }
            if recorder.stop.is_set():
                break
    finally:
        recorder.stop.set()
        outcomes = await asyncio.gather(*tasks, return_exceptions=True)
        for student, outcome in zip(students, outcomes):
            if isinstance(outcome, BaseException):
                student.failed = True
                note("exited", student.spec["activity"], "worker", "internal_error")
    total = sum(s.cycles for s in students)
    restartable = dict(Counter(s.spec["activity"] for s in students if s.cycles))
    observations.write_text(json.dumps({
        "source": {"smoke": "synthetic_smoke", "diagnostic": "disposable_diagnostic",
                   "campaign": "disposable_benchmark", "instrumented": "disposable_instrumented_benchmark"}[mode],
        "manual_acceptance": "not_asserted", "registered_students": data["registered"],
        "enrollments": data["enrollments"], "observations": summary,
        "requests_in_flight_peak": dict(recorder.in_flight), "completed_cycles": total,
        "actors_completed_by_flow": restartable,
        "backend_request_count": recorder.count, "cross_user_exposure": auth,
        "actor_lifecycle": [
            {"phase": phase, "event": event, "flow": flow, "stage": stage, "reason": reason, "count": count}
            for (phase, event, flow, stage, reason), count in lifecycle.items()
        ],
    }, indent=2) + "\n")
    proofs.write_text(json.dumps({s.enrollment: s.proof for s in students}) + "\n")
    private_errors.write_text(json.dumps(recorder.server_errors) + "\n")
    return 0 if (auth["checked"] and not auth["findings"] and not any(s.failed for s in students) and (
        total == 4 if smoke else len(summary) == len(phases_to_run) and all(s.cycles > 0 for s in students)
    )) else 2


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--work", type=Path, required=True)
    parser.add_argument("--mode", choices=("smoke", "diagnostic", "campaign", "instrumented"), required=True)
    args = parser.parse_args()
    try:
        data = load_actors(args.work / "actors.json", args.mode)
        marker = (args.work / "isolated-marker").read_text().strip()
        if marker != data["nonce"]:
            raise CampaignError("Local environment marker mismatch")
        with (args.work / "samples.csv").open("x", encoding="utf-8", newline="") as stream:
            return asyncio.run(run(data, args.mode, stream, args.work / "observations.json",
                                   args.work / "private-proofs.json", args.work / "private-http-errors.json"))
    except (OSError, ValueError, KeyError, TypeError, CampaignError):
        parser.exit(1, "Performance harness refused invalid or non-isolated setup\n")


if __name__ == "__main__":
    raise SystemExit(main())
