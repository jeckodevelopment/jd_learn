#!/usr/bin/env python3
"""Offline PERF-01 contract test. No Joomla, network, or benchmark runner."""

import copy
import importlib.util
import json
from pathlib import Path
import subprocess
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "tools/perf01_plan.py"
spec = importlib.util.spec_from_file_location("perf01_plan", SCRIPT)
module = importlib.util.module_from_spec(spec)
spec.loader.exec_module(module)
profile = module.read_json(module.PROFILE)


def rejects(check, *args):
    try:
        check(*args)
    except ValueError:
        return
    raise AssertionError("Invalid fixture was accepted")


module.check_profile(profile)
for index, key, value in (
    (1, "seconds", 3599), (3, "to", 499), (4, "exploratory", False),
    (5, "to", 601), (6, "from", 500), (0, "seconds", True),
):
    changed = copy.deepcopy(profile)
    changed["phases"][index][key] = value
    rejects(module.check_profile, changed)

changed = copy.deepcopy(profile)
changed["without_exploration"]["recovery_from"] = 600
rejects(module.check_profile, changed)

fields = module.read_json(module.TEMPLATE)
rejects(module.check_environment, fields, fields)
env = dict.fromkeys(fields, "synthetic fixture")
env["candidate_commit"] = "a" * 40
for key in module.LIMIT_FIELDS:
    env[key] = 4
for key in module.SAFETY_FIELDS:
    env[key] = True
module.check_environment(env, fields)
for key, value in (("ram_mib", 0), ("php_worker_limit", True), ("isolated_test_site", False),
                   ("synthetic_data_only", False), ("candidate_commit", "main"), ("probe_region", " ")):
    rejects(module.check_environment, {**env, key: value}, fields)
rejects(module.check_environment, {**env, "target": "invalid"}, fields)

with tempfile.TemporaryDirectory() as work:
    path = Path(work) / "environment.json"
    path.write_text(json.dumps(env), encoding="utf-8")
    for args, status in (([], "missing"), (["--environment", str(path)], "declared_not_verified")):
        result = subprocess.run([sys.executable, str(SCRIPT), *args], check=True, capture_output=True, text=True)
        plan = json.loads(result.stdout)
        assert plan["kind"] == "plan_only"
        assert plan["execution_authorized"] is False
        assert plan["manual_acceptance"] == "not_run"
        assert plan["environment_status"] == status

print("PERF-01: plan-only profile, phase timing and environment declaration validated offline")
