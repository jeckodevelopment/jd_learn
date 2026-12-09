#!/usr/bin/env python3
"""PERF-01: render and validate a local plan; never generate load or contact a host."""

import argparse
import json
from pathlib import Path
import re

DOCS = Path(__file__).resolve().parents[1] / "docs"
PROFILE = DOCS / "PERF01_PROFILE_1.0.0.json"
TEMPLATE = DOCS / "PERF01_ENVIRONMENT_TEMPLATE.json"
REQUIRED_PHASES = (
    "ramp_to_sustained", "sustained", "ramp_to_peak", "peak",
    "ramp_above_peak", "above_peak", "controlled_recovery",
)
LIMIT_FIELDS = ("cpu_vcpus", "ram_mib", "php_worker_limit", "database_connection_limit")
SAFETY_FIELDS = ("isolated_test_site", "synthetic_data_only")


def read_json(path):
    return json.loads(path.read_text(encoding="utf-8"))


def check_profile(profile):
    if (profile.get("schema"), profile.get("requirement"), profile.get("acceptance"), profile.get("unit")) != (
        1, "PERF-01", "AC-36", "distinct_active_learners",
    ):
        raise ValueError("Invalid PERF-01 profile header")
    rows = profile.get("phases", [])
    if not isinstance(rows, list) or not all(isinstance(row, dict) for row in rows):
        raise ValueError("Invalid PERF-01 phases")
    if tuple(row.get("id") for row in rows) != REQUIRED_PHASES:
        raise ValueError("Invalid PERF-01 phase order")
    for row in rows:
        values = [row.get(key) for key in ("from", "to", "seconds")]
        if not all(type(value) is int and value >= 0 for value in values) or values[2] == 0:
            raise ValueError("Non-positive duration or invalid learner target")
    if rows[0]["from"] != 0 or rows[-1]["to"] != 0:
        raise ValueError("Schedule must start and finish at zero")
    if any(left["to"] != right["from"] for left, right in zip(rows, rows[1:])):
        raise ValueError("Discontinuous target between phases")
    for index, target, seconds in ((1, 300, 3600), (3, 500, 600)):
        row = rows[index]
        if (row["from"], row["to"], row["seconds"]) != (target, target, seconds):
            raise ValueError("Required plateau or duration changed")
    skip = profile.get("without_exploration")
    if skip != {"skip_exploratory": True, "recovery_from": 500} or skip["skip_exploratory"] is not True:
        raise ValueError("Non-exploratory recovery must start at the peak target")
    above = rows[5]
    if not 500 < above["to"] <= 600 or above["from"] != above["to"]:
        raise ValueError("Exploratory target must be above 500 and within profile cap")
    if tuple(row.get("exploratory", False) for row in rows) != (False, False, False, False, True, True, False):
        raise ValueError("Exploration must remain distinct from required plateaus")


def check_environment(environment, fields):
    if not isinstance(environment, dict) or set(environment) != set(fields):
        raise ValueError("Environment declaration fields differ from the template")
    for key, value in environment.items():
        if key in SAFETY_FIELDS:
            valid = value is True
        elif key in LIMIT_FIELDS:
            valid = type(value) is int and value > 0
        elif key == "candidate_commit":
            valid = isinstance(value, str) and re.fullmatch(r"[a-f0-9]{40}", value) is not None
        else:
            valid = isinstance(value, str) and bool(value.strip()) and len(value) <= 160
        if not valid:
            raise ValueError(f"Missing or invalid declaration: {key}")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--environment", type=Path, help="Local filled JSON declaration, not a network target")
    args = parser.parse_args()
    try:
        profile = read_json(PROFILE)
        check_profile(profile)
        environment = read_json(args.environment) if args.environment else None
        if args.environment:
            check_environment(environment, read_json(TEMPLATE))
    except (OSError, ValueError) as exc:
        parser.exit(1, f"PERF-01: {exc}\n")
    print(json.dumps({
        "kind": "plan_only",
        "execution_authorized": False,
        "manual_acceptance": "not_run",
        "environment_status": "declared_not_verified" if environment else "missing",
        "environment": environment,
        "profile": profile,
    }, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    main()
