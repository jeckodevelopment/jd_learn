#!/usr/bin/env python3
"""HTTP-01--06: inventory and probe the shipped Joomla MVC task surface.

This complements (does not replace) the object-specific positive, ACL,
concurrency and replay fixtures. Native editorial checkout/history and the
one-use email confirmation link retain their documented Joomla semantics.
"""
from __future__ import annotations

import json
from pathlib import Path
import re
import runpy
import subprocess
from urllib.error import HTTPError
from urllib.parse import urlencode, urljoin
from urllib.request import build_opener, HTTPCookieProcessor, HTTPRedirectHandler, Request

ROOT = Path(__file__).resolve().parents[1]
# Each listed action is a real routed task, not a proposed external REST API.
POST = {
    "site": {
        "audio": "save",
        "video": "playback renew save close",
        "quiz": "start save submit",
        "enrollment": "start request",
        "lesson": "begin complete",
        "mailconsent": "request revoke revokelink",
        "teacher": "save apply cancel",
        "coursemessage": "preview test queue",
    },
    "administrator": {
        "quiz": "save delete",
        "course": "apply save cancel programme programmerules trash restore purge",
        "lesson": "metadata save delete reorder duplicate move",
        "courses": "programme",
        "teacher": "apply save cancel trash restore publish unpublish purge",
        "pathway": "apply save cancel trash restore archive publish unpublish purge",
        "quiztime": "save",
        "material": "upload reuse save delete scan",
        "videofile": "upload scan",
        "mailqueue": "reconcile",
        "curriculum": "createversion restoreversion saveteachingrules transition duplicatecourse saveorder",
        "quizextend": "apply",
        "quizreview": "cancel",
        "certificate": "regenerate recoverhistorical recovermissing previewbulk queuebulk",
        "questionbank": "save checkout checkin duplicate delete trash restore",
        "coursemessage": "preview test queue",
        "coursepreview": "playback",
        "enrollmentstate": "apply",
        "courseoperations": "apply",
        "manualenrollment": "apply",
        "enrollmentapproval": "decide",
        "courseannouncement": "notify",
        "enrollmentmigration": "apply",
        "categoryreassignment": "reassign",
        "cloudflarecredential": "replace remove",
        "module": "save delete reorder duplicate",
    },
}
READ = {
    "site": {
        "enrollment": "resume",
        "attachment": "publicpreview publiclessonpreview preview audio download inline",
        "media": "stream",
        "certificate": "download",
        "mailconsent": "confirm",
    },
    "administrator": {
        "material": "download preview",
        "certificate": "download",
        "coursepreview": "stream",
    },
}
DUAL = {"site": {"quiz": "state"}, "administrator": {}}
# Native Joomla editing may check out a record; loadhistory uses core history
# authorization and token checks. These are not student learning mutations.
NATIVE = {
    "site": {"teacher": "edit"},
    "administrator": {
        "course": "add edit loadhistory",
        "teacher": "add edit loadhistory",
        "pathway": "add edit loadhistory",
        "mailqueue": "display",
    },
}
# Every controller family retains a distinct installed-Joomla regression.
# A family reference does not assert a positive scenario for every task.
FAMILIES = {
    "site": {
        "audio": "tests/learning-http.py",
        "video": "tests/video-http.py",
        "quiz": "tests/quiz-attempts-http.py",
        "enrollment": "tests/learning-http.py",
        "lesson": "tests/learning-http.py",
        "mailconsent": "tests/dashboard-http.py",
        "teacher": "tests/joomla-editor-access.php",
        "coursemessage": "tests/dashboard-http.py",
        "attachment": "tests/materials-http.py",
        "media": "tests/html5-http.py",
        "certificate": "tests/dashboard-http.py",
    },
    "administrator": {
        "quiz": "tests/quiz-authoring-http.py",
        "course": "tests/editorial-http.py",
        "lesson": "tests/curriculum-builder-http.py",
        "courses": "tests/courses-ui-http.py",
        "teacher": "tests/joomla-teachers.php",
        "pathway": "tests/http-smoke.py",
        "quiztime": "tests/quiz-time-http.py",
        "material": "tests/materials-http.py",
        "videofile": "tests/html5-http.py",
        "mailqueue": "tests/joomla-smoke.php",
        "curriculum": "tests/publication-impact-http.py",
        "quizextend": "tests/quiz-deadline-http.py",
        "quizreview": "tests/quiz-review-http.py",
        "certificate": "tests/joomla-teaching-rules.php",
        "questionbank": "tests/quiz-authoring-http.py",
        "coursemessage": "tests/joomla-smoke.php",
        "coursepreview": "tests/http-smoke.py",
        "enrollmentstate": "tests/enrollment-state-http.py",
        "courseoperations": "tests/manual-enrollment-http.py",
        "manualenrollment": "tests/manual-enrollment-http.py",
        "enrollmentapproval": "tests/joomla-enrollment-state.php",
        "courseannouncement": "tests/joomla-smoke.php",
        "enrollmentmigration": "tests/joomla-enrollment-migration.php",
        "categoryreassignment": "tests/joomla-categories.php",
        "cloudflarecredential": "tests/joomla-cloudflare.php",
        "module": "tests/curriculum-builder-http.py",
    },
}
JSON_ERRORS = {
    "site": {
        "audio.save", "lesson.begin", "video.playback", "video.renew",
        "video.save", "video.close", "quiz.start", "quiz.save", "quiz.submit", "quiz.state",
    },
    "administrator": {"lesson.metadata", "coursepreview.playback", "curriculum.saveorder"},
}


def tasks(mapping: dict[str, str]) -> set[str]:
    return {f"{controller}.{action}" for controller, actions in mapping.items() for action in actions.split()}


def validate() -> None:
    inventory = runpy.run_path(str(ROOT / "tests/sec-p1-controller-gates.py"))["DISPATCH_TASKS"]
    workflow = (ROOT / ".github/workflows/ci.yml").read_text(encoding="utf-8")
    for client in POST:
        actual = {
            f"{name.removesuffix('Controller.php').lower()}.{action}"
            for name, actions in inventory[client].items() for action in actions
        }
        if client == "site":
            actual -= {"enrollment.begin", "enrollment.complete"}
            actual |= {"lesson.begin", "lesson.complete"}
        groups = [tasks(group[client]) for group in (POST, READ, DUAL, NATIVE)]
        assert set.union(*groups) == actual, f"HTTP task inventory drift: {client}"
        assert sum(len(group) for group in groups) == len(actual), f"Duplicate HTTP policy: {client}"
        assert set(FAMILIES[client]) == {task.split(".")[0] for task in actual}
        for source in FAMILIES[client].values():
            assert (ROOT / source).is_file() and source in workflow, f"Missing installed regression: {source}"
    admin = ROOT / "component/administrator/src/Controller"
    for path in admin.glob("*Controller.php"):
        source = path.read_text(encoding="utf-8")
        handler = "public function display(" if path.name == "DisplayController.php" else "public function execute("
        start = source.index(handler)
        body = source[source.index("{", start) + 1:].lstrip()
        assert body.startswith("$this->app->setHeader('Cache-Control', 'private, no-store', true);"), path
    for client in JSON_ERRORS:
        for controller in {task.split(".")[0] for task in JSON_ERRORS[client]}:
            path = ROOT / "component" / client / "src/Controller" / f"{controller.title()}Controller.php"
            source = path.read_text(encoding="utf-8")
            assert "'request_id' => $request" in source, f"Missing error correlation: {path}"
    assert "tests/http-smoke.py" in workflow


class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


def run_probes(root: Path, base: str, admin_client, guest_client) -> int:
    """Probe the real dispatch with no token or wrong verb; check DB invariants."""
    snapshot = ["php", str(ROOT / "tests/http-core-state.php"), str(root)]
    before = subprocess.check_output(snapshot, text=True)
    count = 0
    identifiers = set()
    failures = []

    def probe(client: str, task: str, method: str, expected: int) -> None:
        nonlocal count
        http = admin_client if client == "administrator" else guest_client
        cookies = next(h.cookiejar for h in http.handlers if isinstance(h, HTTPCookieProcessor))
        opener = build_opener(HTTPCookieProcessor(cookies), NoRedirect())
        prefix = "/administrator/index.php" if client == "administrator" else "/index.php"
        query = urlencode({"option": "com_jlms", "task": task, "format": "raw"})
        request = Request(urljoin(base, prefix + "?" + query),
                          data=b"" if method == "POST" else None, method=method)
        try:
            with opener.open(request, timeout=20) as response:
                status, headers, body = response.status, response.headers, response.read()
        except HTTPError as error:
            status, headers, body = error.code, error.headers, error.read()
        assert status == expected, f"HTTP policy {client} {task} {method}: {status}, expected {expected}"
        assert "no-store" in headers.get("Cache-Control", "").lower(), f"HTTP cache policy: {client} {task}"
        if task in JSON_ERRORS[client]:
            response = json.loads(body)
            data = response["data"]
            assert response["success"] is False and set(data) == {"code", "request_id"}
            assert re.fullmatch(r"(?:COM_JLMS_[A-Z_]+|JINVALID_TOKEN)", data["code"])
            assert re.fullmatch(r"[a-f0-9]{16}", data["request_id"])
            assert data["request_id"] not in identifiers, "HTTP error correlation must be fresh"
            identifiers.add(data["request_id"])
        count += 1

    def check_probe(client: str, task: str, method: str, expected: int) -> None:
        try:
            probe(client, task, method, expected)
        except (AssertionError, ValueError, KeyError, TypeError) as error:
            failures.append(f"{client} {task} {method}: {type(error).__name__}: {error}")

    for client in POST:
        for task in sorted(tasks(POST[client])):
            check_probe(client, task, "GET", 405)
            check_probe(client, task, "POST", 403)
        for task in sorted(tasks(READ[client])):
            check_probe(client, task, "POST", 405)
        for task in sorted(tasks(DUAL[client])):
            check_probe(client, task, "PUT", 405)
            check_probe(client, task, "POST", 403)
        for controller in sorted(FAMILIES[client]):
            check_probe(client, controller + ".unrecognised", "GET", 404)
    after = subprocess.check_output(snapshot, text=True)
    if before != after:
        failures.append("HTTP rejected requests changed persisted JD Learn state")
    assert not failures, "HTTP contract failures:\n" + "\n".join(failures)
    return count


if __name__ == "__main__":
    validate()
    print("HTTP-01--06: complete routed task inventory, cache and JSON error contracts passed")
