#!/usr/bin/env python3
"""Build a deterministic SQLite workload fixture offline; never contact Joomla."""

import argparse
from pathlib import Path
import random
import sqlite3

USERS = 10_000
COURSES = 500
PER_USER = 10
BASELINE = 300
PEAK = 500
EXPLORATION_MAX = 600
THINK_SECONDS = {"video": (15, 30), "quiz": (12, 45), "browse": (4, 20), "progress": (8, 25)}
MIX_BLOCK = ["video"] * 12 + ["quiz"] * 4 + ["browse"] * 3 + ["progress"]
SCHEMA = """
CREATE TABLE learner(id INTEGER PRIMARY KEY, login TEXT UNIQUE NOT NULL, email TEXT UNIQUE NOT NULL);
CREATE TABLE course(id INTEGER PRIMARY KEY, slug TEXT UNIQUE NOT NULL, category INTEGER NOT NULL,
                    language TEXT NOT NULL);
CREATE TABLE resource(course_id INTEGER NOT NULL REFERENCES course(id),
                      kind TEXT NOT NULL CHECK(kind IN ('video','quiz','material')),
                      label TEXT UNIQUE NOT NULL, PRIMARY KEY(course_id, kind));
CREATE TABLE enrolment(learner_id INTEGER NOT NULL REFERENCES learner(id),
                       course_id INTEGER NOT NULL REFERENCES course(id),
                       state TEXT NOT NULL CHECK(state IN ('not_started','in_progress','completed')),
                       progressed_days_ago INTEGER NOT NULL CHECK(progressed_days_ago >= 0),
                       progress INTEGER NOT NULL CHECK(progress BETWEEN 0 AND 100),
                       PRIMARY KEY(learner_id, course_id));
CREATE TABLE quiz_attempt(learner_id INTEGER NOT NULL, course_id INTEGER NOT NULL,
                          attempt_no INTEGER NOT NULL CHECK(attempt_no > 0),
                          score INTEGER NOT NULL CHECK(score BETWEEN 0 AND 100),
                          passed INTEGER NOT NULL CHECK(passed IN (0,1)),
                          PRIMARY KEY(learner_id, course_id, attempt_no),
                          FOREIGN KEY(learner_id,course_id) REFERENCES enrolment(learner_id,course_id));
CREATE TABLE actor(position INTEGER PRIMARY KEY, learner_id INTEGER NOT NULL UNIQUE,
                   course_id INTEGER NOT NULL, activity TEXT NOT NULL CHECK(activity IN ('video','quiz','browse','progress')),
                   start_offset_s INTEGER NOT NULL CHECK(start_offset_s BETWEEN 0 AND 19),
                   think_min_s INTEGER NOT NULL, think_max_s INTEGER NOT NULL CHECK(think_max_s >= think_min_s),
                   FOREIGN KEY(learner_id,course_id) REFERENCES enrolment(learner_id,course_id));
CREATE TABLE burst(kind TEXT NOT NULL CHECK(kind IN ('course_entry','quiz_submit')),
                   learner_id INTEGER NOT NULL, course_id INTEGER NOT NULL, offset_s INTEGER NOT NULL CHECK(offset_s = 0),
                   PRIMARY KEY(kind,learner_id),
                   FOREIGN KEY(learner_id,course_id) REFERENCES enrolment(learner_id,course_id));
CREATE TABLE fixture_meta(key TEXT PRIMARY KEY, value TEXT NOT NULL);
"""


def course_for(learner, position):
    # Consecutive users have different starts; 47 is coprime to 500, so each learner has ten distinct courses.
    return ((learner - 1) + 47 * position) % COURSES + 1


def state_marker(learner, position):
    return (learner * 37 + position * 17) % 100


def enrolments():
    for learner in range(1, USERS + 1):
        for slot in range(PER_USER):
            marker = state_marker(learner, slot)
            state = "not_started" if marker < 40 else "in_progress" if marker < 90 else "completed"
            progress = 0 if state == "not_started" else 100 if state == "completed" else 10 + marker
            age_days = 0 if not progress else 1 + (learner * 3 + slot * 11) % 180
            yield learner, course_for(learner, slot), state, age_days, progress


def actors(seed):
    rng = random.Random(seed)
    users = rng.sample(range(1, USERS + 1), EXPLORATION_MAX)
    for start in range(0, EXPLORATION_MAX, len(MIX_BLOCK)):
        activities = MIX_BLOCK.copy()
        rng.shuffle(activities)
        for offset, activity in enumerate(activities):
            index = start + offset
            learner = users[index]
            low, high = THINK_SECONDS[activity]
            slots = range(PER_USER)
            if activity == "quiz":
                slots = [slot for slot in slots if state_marker(learner, slot) < 40]
            elif activity in ("video", "progress"):
                slots = [slot for slot in slots if 40 <= state_marker(learner, slot) < 90]
            course = course_for(learner, rng.choice(slots))
            yield index + 1, learner, course, activity, rng.randrange(20), low, high


def write_fixture(db, seed):
    db.execute("PRAGMA foreign_keys=ON")
    db.executescript(SCHEMA)
    db.executemany("INSERT INTO learner VALUES (?,?,?)", (
        (n, f"perf02-{n:05d}", f"perf02-{n:05d}@jdlearn.invalid") for n in range(1, USERS + 1)
    ))
    db.executemany("INSERT INTO course VALUES (?,?,?,?)", (
        (n, f"perf02-course-{n:03d}", 1 + n % 15, "it-IT" if n % 3 else "en-GB") for n in range(1, COURSES + 1)
    ))
    db.executemany("INSERT INTO resource VALUES (?,?,?)", (
        (n, kind, f"perf02-{n:03d}-{kind}") for n in range(1, COURSES + 1)
        for kind in ("video", "quiz", "material")
    ))
    db.executemany("INSERT INTO enrolment VALUES (?,?,?,?,?)", enrolments())
    db.execute("""
        INSERT INTO quiz_attempt
        SELECT learner_id, course_id, 1, CASE state WHEN 'completed' THEN 85 ELSE 45 END,
               CASE state WHEN 'completed' THEN 1 ELSE 0 END
        FROM enrolment WHERE state='completed' OR (state='in_progress' AND progress >= 75)
    """)
    db.executemany("INSERT INTO actor VALUES (?,?,?,?,?,?,?)", actors(seed))
    rng = random.Random(seed)
    hotspot = rng.randrange(1, COURSES + 1)
    # Cohorts do not overlap and use not-started learners with no attempt history.
    eligible = [
        row[0] for row in db.execute(
            "SELECT learner_id FROM enrolment WHERE course_id=? AND state='not_started' ORDER BY learner_id",
            (hotspot,),
        )
    ]
    chosen = rng.sample(eligible, 40)
    db.executemany("INSERT INTO burst VALUES (?,?,?,0)", (
        ("course_entry" if i < 20 else "quiz_submit", user, hotspot) for i, user in enumerate(chosen)
    ))
    db.executemany("INSERT INTO fixture_meta VALUES (?,?)", (
        ("schema", "1"), ("seed", str(seed)), ("acceptance", "AC-36:not_run"),
        ("meaning", "offline_fixture_only"), ("execution_authorized", "false"),
    ))
    db.commit()


def create_fixture(output, seed):
    output.parent.mkdir(parents=True, exist_ok=True)
    with output.open("xb"):
        pass
    try:
        # Closing before removing on error keeps behavior consistent across platforms.
        db = sqlite3.connect(output)
        try:
            write_fixture(db, seed)
        finally:
            db.close()
    except Exception:
        output.unlink()
        raise


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--output", required=True, type=Path, help="New local .sqlite file")
    parser.add_argument("--seed", type=int, default=36)
    args = parser.parse_args()
    if args.output.suffix != ".sqlite":
        parser.error("--output must be a new .sqlite file")
    try:
        create_fixture(args.output, args.seed)
    except (OSError, sqlite3.Error) as exc:
        parser.exit(1, f"PERF-02: {exc}\n")
    print(f"PERF-02: synthetic offline fixture only; {USERS} learners, {COURSES} courses, {USERS * PER_USER} enrolments.")


if __name__ == "__main__":
    main()
