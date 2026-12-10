#!/usr/bin/env python3
"""Read recorded samples and lab observations. No requests and no automatic acceptance."""

import argparse
import json
from pathlib import Path
import runpy

ROOT = Path(__file__).resolve().parents[2]


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--reports", type=Path, required=True)
    parser.add_argument("--mode", choices=("smoke", "diagnostic", "campaign"), required=True)
    args = parser.parse_args()
    folder = args.reports
    model = runpy.run_path(str(ROOT / "tools/perf03_report.py"))
    template = json.loads((ROOT / "docs/PERF03_EVIDENCE_TEMPLATE.json").read_text())
    observed = json.loads((folder / "observations.json").read_text())
    checks = json.loads((folder / "database-integrity.json").read_text())
    template.update(
        source="measured" if args.mode == "campaign" else "synthetic_fixture",
        candidate_commit=(folder / "candidate-sha").read_text().strip(),
        site_region="runner_local", probe_region="runner_local",
    )
    for phase in template["plateaus"]:
        measured = observed["observations"].get(phase, {})
        template["plateaus"][phase].update(
            continuous_seconds=measured.get("seconds_observed"), active_learners_min=measured.get("observed_active_min")
        )
    for key in ("confirmed_lost", "confirmed_duplicate"):
        template["integrity"][key] = checks[key]
    template["integrity"]["cross_user_exposure"] = observed["cross_user_exposure"]
    with (folder / "samples.csv").open(newline="", encoding="utf-8") as handle:
        report = model["evaluate"](template, handle)
    # This local PHP dev-server result cannot substitute for measured hosting and browser validation.
    report["environment_limit"] = "disposable local Joomla; PHP CLI workers; no live provider or hosting acceptance"
    if args.mode == "diagnostic":
        report["diagnostic_reached_targets"] = all(
            template["plateaus"][phase]["continuous_seconds"] is not None
            and template["plateaus"][phase]["continuous_seconds"] >= 120
            and template["plateaus"][phase]["active_learners_min"] is not None
            and template["plateaus"][phase]["active_learners_min"] >= target
            for phase, target in (("sustained", 300), ("peak", 500))
        )
    (folder / "response-report.json").write_text(json.dumps(report, indent=2) + "\n")
    if any(entry["findings"] for entry in template["integrity"].values()):
        return 2
    if args.mode == "diagnostic" and not report["diagnostic_reached_targets"]:
        return 3
    if args.mode == "campaign" and report["assessment"] != "within_budgets":
        return 3
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
