#!/usr/bin/env python3
"""Join disposable HTTP 5xx samples to safe metadata in the native JD Learn log."""

from collections import Counter
import json
from pathlib import Path
import re
import sys

PHASES = {"ramp_to_sustained", "sustained", "ramp_to_peak", "peak", "controlled_recovery"}
ROUTES = {"video.playback", "video.save", "video.close", "quiz.start", "quiz.save", "quiz.submit",
          "classroom", "quiz", "courses", "other"}
# Only parse the structured suffix written by PublicLearningError::logFailure.
DETAIL = re.compile(
    r"^[^\r\n]*\tcom_jlms\t[A-Za-z ]{1,80}; correlation=([a-f0-9]{16}); "
    r"code=(?:COM_JLMS_[A-Z0-9_]{1,70}|JINVALID_TOKEN); "
    r"type=([A-Za-z_][A-Za-z_0-9\\]{0,180}); line=([0-9]{1,7})\s*$"
)
TYPES = {
    "Error", "TypeError", "ValueError", "RuntimeException", "LogicException", "InvalidArgumentException",
    "DomainException", "UnexpectedValueException", "mysqli_sql_exception", "PDOException",
    "Joomla\\Database\\Exception\\ExecutionFailureException",
    "Joomla\\Database\\Exception\\ConnectionFailureException",
    "Joomla\\Database\\Exception\\UnsupportedAdapterException",
}


def correlate(requests, log):
    by_ref = {}
    ambiguous = set()
    for line in log:
        entry = DETAIL.fullmatch(line)
        if entry:
            ref, kind, lineno = entry.groups()
            detail = (kind if kind in TYPES else "other_exception", int(lineno))
            if ref in by_ref and by_ref[ref] != detail:
                ambiguous.add(ref)
            by_ref[ref] = detail
    rows = []
    for req in requests:
        sample, phase, route, status, ref = (req[k] for k in ("sample", "phase", "route", "status", "reference"))
        if (not re.fullmatch(r"s[1-9][0-9]{0,9}", sample) or phase not in PHASES or route not in ROUTES
                or type(status) is not int or not 500 <= status <= 599
                or (ref is not None and not re.fullmatch(r"[a-f0-9]{16}", ref))):
            raise ValueError("Invalid disposable HTTP error record")
        row = {"sample": sample, "phase": phase, "route": route, "status": status}
        if ref in by_ref and ref not in ambiguous:
            row["match"] = "matched"
            row["exception_type"], row["line"] = by_ref[ref]
        else:
            row["match"] = ("ambiguous_log_entry" if ref in ambiguous else
                            "no_reference" if ref is None else "no_log_entry")
        rows.append(row)
    return {"schema": 1, "count": len(rows), "match_counts": dict(Counter(r["match"] for r in rows)), "errors": rows}


def main():
    source, log, report = map(Path, sys.argv[1:])
    requests = json.loads(source.read_text())
    if log.is_file():
        with log.open(encoding="utf-8", errors="replace") as stream:
            evidence = correlate(requests, stream)
    else:
        evidence = correlate(requests, ())
    report.write_text(json.dumps(evidence, indent=2) + "\n")


if __name__ == "__main__":
    main()
