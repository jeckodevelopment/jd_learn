#!/usr/bin/env python3
"""CFG-05/06: verify traceability and release gate wiring; not site acceptance."""
import copy
import csv
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DOCS = ROOT / "docs"


def read_csv(path):
    with (DOCS / path).open(encoding="utf-8-sig", newline="") as stream:
        return list(csv.DictReader(stream, strict=True))


def read_json(path):
    return json.loads((DOCS / path).read_text(encoding="utf-8"))


def require(condition, message):
    if not condition:
        raise ValueError(message)


def unique_ids(rows, field):
    keys = [row[field] for row in rows]
    require(bool(keys) and len(keys) == len(set(keys)) and all(keys), "Duplicate or missing " + field)
    return set(keys)


def source(path):
    candidate = ROOT / path
    require(not Path(path).is_absolute() and candidate.resolve().is_relative_to(ROOT)
            and candidate.is_file(), "Missing or unsafe source: " + path)


def verify(baseline, status, catalogue, criteria, registry, dom, specification, check, workflow):
    require(registry["schema"] == 1 and registry["baseline"] == "1.0.0", "Registry version")
    ids = unique_ids(baseline, "Requisito")
    require(ids == unique_ids(status, "Requisito"), "Baseline/register drift")
    tests = unique_ids(catalogue, "Test")
    current = {row["Requisito"]: row for row in status}
    for row in baseline:
        key = row["Requisito"]
        require(row["Test previsti"] == current[key]["Scenari previsti"], "Test mapping drift: " + key)
        for ref in re.findall(r"\bAC-\d+\b", row["Test previsti"]):
            require(ref in tests, "Unknown acceptance scenario: " + key + "/" + ref)
    require(set(criteria["requirements"]) == {key for key, row in current.items()
            if row["Perimetro 1.0.0"] != "Fase 2"}, "Core criterion coverage drift")
    require(all(criteria["requirements"].values()), "Empty criterion group")

    normative = set(re.findall(r"^\|\s*(M-\d{2})\s*\|", specification, re.M))
    require(normative == unique_ids(registry["mockups"], "id"), "Mockup map differs from specification")
    require(set(registry["views"]) == set(dom["views"]), "Unmapped public view")
    for name, view in registry["views"].items():
        require(view["root"] == dom["views"][name]["root"], "DOM root drift: " + name)
        require(bool(view["requirements"]) and set(view["requirements"]) <= ids, "Unmapped view requirements: " + name)
        source(dom["views"][name]["layout"])
    for item in registry["mockups"]:
        require(bool(item["requirements"]) and set(item["requirements"]) <= ids, "Unmapped mockup requirements")
        require(set(item["views"]) <= set(registry["views"]), "Unknown mockup view")
        require(bool(item["views"] or item.get("admin")), "Empty mockup surface")
        for path in item.get("admin", []):
            source(path)
    require({r for item in registry["mockups"] for r in item["requirements"] if r.startswith("SCR-")}
            >= {"SCR-01", "SCR-02", "SCR-03", "SCR-05", "SCR-06", "SCR-07", "SCR-08",
                "SCR-09", "SCR-10", "SCR-11", "SCR-12", "SCR-13", "SCR-14", "SCR-15", "SCR-16"},
            "Missing SCR mockup trace")
    require(unique_ids(registry["trace"], "id") == {"scope", "defaults_fields", "permissions",
            "states_edges", "screens_css", "joomla", "acceptance"}, "Specification trace domains")
    for item in registry["trace"]:
        require(bool(item["sources"]), "Empty trace source")
        for path in item["sources"]:
            source(path)

    require(unique_ids(registry["gates"], "id") == {"schema", "endpoints", "build_install",
            "security", "accessibility", "providers", "performance"}, "Missing technical gate")
    require("python3 tools/check.py" in workflow, "Preflight is not invoked by CI")
    for gate in registry["gates"]:
        require(bool(gate["sources"]) and bool(gate["workflow"]) and bool(gate["manual"].strip()),
                "Incomplete technical gate: " + gate["id"])
        for path in gate["sources"]:
            source(path)
        for field, invocation in (("preflight", check), ("workflow", workflow)):
            for path in gate[field]:
                source(path)
                require(path in invocation, "Unwired test: " + path)


def main():
    args = [
        read_csv("specifications/Matrice_requisiti_test_LMS_1.0.csv"),
        read_csv("REQUIREMENTS_STATUS.csv"),
        read_csv("specifications/Catalogo_test_LMS_1.0.csv"),
        read_json("FUNCTIONAL_CRITERIA_1.0.0.json"),
        read_json("CFG_05_06_RELEASE_COMPLETENESS.json"),
        read_json("FRONTEND_DOM_CONTRACTS_1.0.0.json"),
        (DOCS / "specifications/Specifica_funzionale_LMS_Joomla_1.0.md").read_text(encoding="utf-8"),
        (ROOT / "tools/check.py").read_text(encoding="utf-8"),
        (ROOT / ".github/workflows/ci.yml").read_text(encoding="utf-8"),
    ]
    verify(*args)
    for mutation in ("acceptance", "mockup", "view", "gate", "ci"):
        bad = copy.deepcopy(args)
        if mutation == "acceptance":
            bad[2] = [row for row in bad[2] if row["Test"] != "AC-132"]
        elif mutation == "mockup":
            bad[4]["mockups"].pop()
        elif mutation == "view":
            bad[4]["views"].pop("classroom")
        elif mutation == "gate":
            bad[4]["gates"].pop()
        else:
            bad[8] = bad[8].replace("tests/joo05-scale.php", "")
        try:
            verify(*bad)
        except ValueError:
            pass
        else:
            raise AssertionError("Gate accepted drift: " + mutation)
    print("CFG-05/06: baseline, acceptance links, mockups, public views and technical gate wiring verified")
    print("Manual Joomla, real providers, accessibility, load and security acceptance remain separate")


if __name__ == "__main__":
    main()
