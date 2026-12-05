#!/usr/bin/env python3
"""PBASE-03: enforce provider maintenance traceability on the actual PR diff."""
import argparse
from pathlib import Path
import subprocess
import xml.etree.ElementTree as ET

from provider_doc_gate import PROVIDERS

ROOT = Path(__file__).resolve().parents[1]
CONTRACT = "docs/VIDEO_PROVIDER_ROLES_1.0.0.md"
MANUAL = "docs/VIDEO.md"
CHANGELOG = "CHANGELOG.md"
SHARED_PREFIXES = (
    "libraries/jlms/src/Video/",
    "libraries/jlms/src/Event/RegisterVideoProvidersEvent.php",
    "component/administrator/src/Application/Video",
    "component/administrator/src/Application/DashboardProviderStatus.php",
    "component/site/src/Controller/VideoController.php",
    "component/media/js/video",
)
TEST_NAMES = ("video", "provider", "cloudflare", "html5", "playback", "consent")


def manifest_behavior(content):
    """Exclude version/date-only packaging changes, not actual XML behavior."""
    if content is None:
        return None
    root = ET.fromstring(content)
    for child in list(root):
        if child.tag in {"version", "creationDate"}:
            root.remove(child)

    def structure(node):
        return (
            node.tag, tuple(sorted(node.attrib.items())), (node.text or "").strip(),
            tuple(structure(child) for child in node),
        )

    return structure(root)


def provider_scope(changes):
    """Changes map path to (base bytes or None, candidate bytes or None)."""
    providers = set()
    shared = False
    for path, (before, after) in changes.items():
        if before == after:
            continue
        if any(path.startswith(prefix) for prefix in SHARED_PREFIXES):
            shared = True
        for provider in PROVIDERS:
            prefix = f"plugins/jlmsvideo/{provider}/"
            if not path.startswith(prefix):
                continue
            relative = path[len(prefix):]
            if relative == f"{provider}.xml":
                if manifest_behavior(before) != manifest_behavior(after):
                    providers.add(provider)
            elif relative.startswith(("src/", "services/", "media/")):
                providers.add(provider)
    return providers, shared


def maintenance_errors(changes):
    providers, shared = provider_scope(changes)
    if not providers and not shared:
        return []

    def updated(path):
        before, after = changes.get(path, (None, None))
        return after is not None and bool(after.strip()) and before != after

    errors = []
    for path in (CONTRACT, MANUAL, CHANGELOG):
        if not updated(path):
            errors.append(f"update {path}")
    for provider in sorted(providers):
        path = f"plugins/jlmsvideo/{provider}/docs/README.md"
        if not updated(path):
            errors.append(f"update {path}")
    if not any(
        updated(path) and path.startswith("tests/")
        and path.endswith((".php", ".py", ".mjs", ".js"))
        and any(term in Path(path).name.lower() for term in TEST_NAMES)
        and path != "tests/provider-change-gate.py"
        for path in changes
    ):
        errors.append("add or update a relevant provider regression test")
    return errors


def git(*args):
    return subprocess.check_output(["git", *args], cwd=ROOT)


def read_at(ref, path):
    result = subprocess.run(
        ["git", "show", f"{ref}:{path}"], cwd=ROOT,
        stdout=subprocess.PIPE, stderr=subprocess.PIPE, check=False,
    )
    if result.returncode:
        # A missing path is legitimate for additions/removals, but other git
        # errors must not be interpreted as a documentation update.
        existing = git("ls-tree", "-z", ref, "--", path)
        if existing:
            raise RuntimeError(f"Unable to read {path} at {ref}")
        return None
    return result.stdout


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--base-ref", required=True)
    args = parser.parse_args()
    base = git("merge-base", args.base_ref, "HEAD").decode().strip()
    paths = git("diff", "--name-only", "--no-renames", "-z", base, "HEAD")
    changes = {
        path: (read_at(base, path), read_at("HEAD", path))
        for path in paths.decode().split("\0") if path
    }
    errors = maintenance_errors(changes)
    if errors:
        for error in errors:
            print("PBASE-03: " + error)
        return 1
    print("PBASE-03: provider maintenance traceability passed (not manual acceptance)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
