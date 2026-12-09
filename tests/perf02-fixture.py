#!/usr/bin/env python3
"""Verify the full data model locally, without starting Joomla or sending traffic."""

from collections import Counter
import importlib.util
from pathlib import Path
import sqlite3
import subprocess
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "tools/perf02_fixture.py"
spec = importlib.util.spec_from_file_location("perf02_fixture", SCRIPT)
model = importlib.util.module_from_spec(spec)
spec.loader.exec_module(model)


def dump(path):
    with sqlite3.connect(path) as db:
        return "\n".join(db.iterdump())


with tempfile.TemporaryDirectory() as work:
    path = Path(work) / "fixture.sqlite"
    again = Path(work) / "again.sqlite"
    cmd = [sys.executable, str(SCRIPT), "--output", str(path), "--seed", "36"]
    subprocess.run(cmd, check=True, capture_output=True)
    model.create_fixture(again, 36)
    assert dump(path) == dump(again)
    assert list(model.actors(37)) != list(model.actors(36))
    with sqlite3.connect(path) as db:
        assert db.execute("PRAGMA integrity_check").fetchone() == ("ok",)
        assert not db.execute("PRAGMA foreign_key_check").fetchall()
        counts = {"learner": 10000, "course": 500, "resource": 1500, "enrolment": 100000}
        for table, count in counts.items():
            assert db.execute(f"SELECT COUNT(*) FROM {table}").fetchone() == (count,)
        assert db.execute("SELECT COUNT(*) FROM learner WHERE email NOT LIKE '%@jdlearn.invalid'").fetchone() == (0,)
        assert db.execute("SELECT DISTINCT n FROM (SELECT count(*) n FROM enrolment GROUP BY learner_id)").fetchall() == [(10,)]
        assert db.execute("SELECT DISTINCT n FROM (SELECT count(*) n FROM enrolment GROUP BY course_id)").fetchall() == [(200,)]
        assert dict(db.execute("SELECT state, COUNT(*) FROM enrolment GROUP BY state")) == {
            "not_started": 40000, "in_progress": 50000, "completed": 10000,
        }
        passed = db.execute("SELECT passed, COUNT(*) FROM quiz_attempt GROUP BY passed").fetchall()
        assert {k for k, n in passed if n > 0} == {0, 1}
        for n in (300, 500, 600):
            actual = Counter(dict(db.execute("SELECT activity, COUNT(*) FROM actor WHERE position <= ? GROUP BY activity", (n,))))
            assert actual == Counter(video=n * 60 // 100, quiz=n * 20 // 100, browse=n * 15 // 100, progress=n * 5 // 100)
            assert db.execute("SELECT COUNT(DISTINCT learner_id) FROM actor WHERE position <= ?", (n,)).fetchone() == (n,)
        assert db.execute("""
            SELECT COUNT(*) FROM actor JOIN enrolment USING (learner_id,course_id)
            WHERE (activity='quiz' AND state<>'not_started')
               OR (activity IN ('video','progress') AND state<>'in_progress')
        """).fetchone() == (0,)
        assert db.execute("""
            SELECT COUNT(*) FROM enrolment WHERE
              (state='not_started' AND (progress<>0 OR progressed_days_ago<>0))
              OR (state='in_progress' AND (progress NOT BETWEEN 1 AND 99 OR progressed_days_ago=0))
              OR (state='completed' AND (progress<>100 OR progressed_days_ago=0))
        """).fetchone() == (0,)
        assert db.execute("SELECT COUNT(DISTINCT start_offset_s) FROM actor").fetchone()[0] > 1
        assert db.execute("SELECT COUNT(DISTINCT course_id), COUNT(DISTINCT learner_id) FROM burst").fetchone() == (1, 40)
        assert db.execute("SELECT kind, COUNT(*) FROM burst GROUP BY kind ORDER BY kind").fetchall() == [
            ("course_entry", 20), ("quiz_submit", 20),
        ]
        assert db.execute(
            "SELECT COUNT(*) FROM burst JOIN quiz_attempt USING (learner_id,course_id)"
        ).fetchone() == (0,)
        assert dict(db.execute("SELECT key,value FROM fixture_meta"))["execution_authorized"] == "false"
    before = path.read_bytes()
    assert subprocess.run(cmd, capture_output=True).returncode != 0
    assert path.read_bytes() == before

print("PERF-02: 10,000 learners, 500 courses, 100,000 enrolments and reproducible independent cohorts verified offline")
