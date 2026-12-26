#!/usr/bin/env python3
"""Exercise the documentation publication gate without publishing anything."""

import copy
import importlib.util
import json
from pathlib import Path
import tempfile

ROOT = Path(__file__).resolve().parents[1]
spec = importlib.util.spec_from_file_location("doc08_gate", ROOT / "tools/doc08_gate.py")
gate = importlib.util.module_from_spec(spec)
spec.loader.exec_module(gate)
data = json.loads(gate.MATRIX.read_text(encoding="utf-8"))


def rejects(matrix, reason, **kwargs):
    try:
        gate.check(matrix, **kwargs)
    except ValueError as exc:
        assert reason in str(exc), exc
    else:
        raise AssertionError("DOC-08 accepted invalid evidence: " + reason)


gate.check(data)
if data["release_acceptance"] != "passed":
    rejects(data, "publication blocked", release=True)
else:
    gate.check(data, release=True)

with tempfile.TemporaryDirectory() as tmp:
    root = Path(tmp)
    # Isolate all fixtures; never mark real project acceptance as passed.
    refs = {row["guide"] for row in data["flows"]}
    refs.update(data["screen_coverage"]["manuals"].values())
    refs.add("docs/REQUIREMENTS_STATUS.csv")
    if data.get("review_mode") == "internal_cumulative":
        refs.add(data["review_policy"])
    refs.update(str(p.relative_to(ROOT)) for p in (ROOT / "component/administrator/src/View").glob("*/HtmlView.php"))
    for ref in refs:
        path = root / ref
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_bytes((ROOT / ref).read_bytes())
    positive = copy.deepcopy(data)
    for index, row in enumerate(positive["flows"] + [positive["screen_coverage"], positive]):
        path = f"docs/acceptance/synthetic-{index}.md"
        (root / path).parent.mkdir(exist_ok=True)
        (root / path).write_text(("Synthetic report, never a project QA result. " * 7) + "\n", encoding="utf-8")
        if row is positive:
            row.update(release_acceptance="passed", release_evidence=path)
        else:
            row.update(manual_acceptance="passed", evidence=path)
    gate.check(positive, release=True, root=root)
    changed = copy.deepcopy(positive)
    changed["review_mode"] = "unverified"
    rejects(changed, "unknown review scope", release=True, root=root)
    changed = copy.deepcopy(positive)
    changed.update(review_mode="internal_cumulative", review_policy=None)
    rejects(changed, "missing authorized internal review policy", release=True, root=root)

    for overrides, reason in (
        ({"id": "unexpected"}, "inventory"),
        ({"guide": "../private.md"}, "unsafe operational guide"),
        ({"guide": "docs/missing.md"}, "missing or empty operational guide"),
        ({"requirement": "UNKNOWN-01"}, "unknown or deferred requirement"),
        ({"evidence": "docs/INSTALLATION.md"}, "dedicated Markdown acceptance report"),
        ({"evidence": "../private.md"}, "unsafe manual report"),
        ({"manual_acceptance": "failed", "evidence": None}, "publication blocked"),
    ):
        changed = copy.deepcopy(positive)
        changed["flows"][0].update(overrides)
        rejects(changed, reason, release=True, root=root)
    changed = copy.deepcopy(positive)
    changed["release_evidence"] = None
    rejects(changed, "invalid manual report for overall", release=True, root=root)
    changed = copy.deepcopy(positive)
    changed["screen_coverage"].update(manual_acceptance="pending", evidence=None)
    rejects(changed, "admin guides IT/EN", release=True, root=root)
    fragment = root / positive["screen_coverage"]["manuals"]["en-GB"]
    fragment.write_text(fragment.read_text(encoding="utf-8").replace('id="dashboard"', 'id="other-dashboard"'), encoding="utf-8")
    rejects(positive, "missing admin chapters in en-GB", release=True, root=root)

workflow = (ROOT / ".github/workflows/release.yml").read_text(encoding="utf-8")
publish = workflow.split("\n  publish:\n", 1)[1]
value = "run: python3 tools/doc08_gate.py --release"
assert workflow.count(value) == 1
assert publish.index("Require SEC-P5 approval") < publish.index(value) < publish.index("gh release create")
assert "if: inputs.version == '1.0.0'\n        " + value in publish
print("DOC-08: inventory, localized chapters, positive/negative evidence and publication guard passed")
