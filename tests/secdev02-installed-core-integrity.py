#!/usr/bin/env python3
"""Compare installed official Joomla files before/after JD Learn installation and upgrades."""
import argparse
import hashlib
import json
from pathlib import Path, PurePosixPath
import tempfile
from zipfile import ZipFile


def digest(path):
    if not path.is_file() or path.is_symlink():
        raise ValueError(f"Missing or unsafe Joomla core file: {path.name}")
    return hashlib.sha256(path.read_bytes()).hexdigest()


def inventory(root, archive):
    root = root.resolve()
    files = {}
    with ZipFile(archive) as source:
        for item in source.infolist():
            name = PurePosixPath(item.filename)
            if name.is_absolute() or ".." in name.parts:
                raise ValueError("Unsafe Joomla archive member")
            if item.is_dir() or not name.parts or name.parts[0] == "installation":
                continue
            path = root.joinpath(*name.parts)
            if not path.resolve().is_relative_to(root):
                raise ValueError("Joomla core path escapes installed root")
            # Joomla may remove some shipped files while installing itself.
            # Snapshot only those present before any JD Learn package is installed.
            if path.exists() or path.is_symlink():
                files[str(name)] = digest(path)
    if not files:
        raise ValueError("Empty installed Joomla core inventory")
    return files


def verify(root, archive, expected):
    actual = inventory(root, archive)
    if actual != expected:
        changed = sorted(key for key in actual.keys() | expected.keys()
                         if actual.get(key) != expected.get(key))
        raise ValueError("Installed Joomla core files changed: " + ", ".join(changed[:20]))


def self_test():
    with tempfile.TemporaryDirectory() as folder:
        root = Path(folder) / "site"
        root.mkdir()
        archive = Path(folder) / "core.zip"
        with ZipFile(archive, "w") as target:
            target.writestr("index.php", "original")
            target.writestr("installation/index.php", "installer")
        core = root / "index.php"
        core.write_text("original")
        expected = inventory(root, archive)
        (root / "jdlearn.php").write_text("extension")
        verify(root, archive, expected)
        for replacement in ("modified", None):
            if replacement is None:
                core.unlink()
            else:
                core.write_text(replacement)
            try:
                verify(root, archive, expected)
            except ValueError:
                pass
            else:
                raise AssertionError("Modified or deleted core file accepted")
        print("SECDEV-02 installed Joomla core integrity negative fixtures: OK")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("mode", nargs="?", choices=("snapshot", "verify"))
    parser.add_argument("root", nargs="?", type=Path)
    parser.add_argument("archive", nargs="?", type=Path)
    parser.add_argument("record", nargs="?", type=Path)
    parser.add_argument("--self-test", action="store_true")
    args = parser.parse_args()
    if args.self_test:
        self_test()
        return
    if not all((args.mode, args.root, args.archive, args.record)):
        parser.error("mode, root, archive and record are required")
    if args.mode == "snapshot":
        files = inventory(args.root, args.archive)
        if len(files) < 1000:
            raise ValueError("Installed Joomla core inventory unexpectedly incomplete")
        args.record.write_text(json.dumps(files, sort_keys=True), encoding="utf-8")
        print(f"SECDEV-02 installed Joomla core snapshot: {len(files)} official files")
    else:
        expected = json.loads(args.record.read_text(encoding="utf-8"))
        if len(expected) < 1000:
            raise ValueError("Incomplete core baseline")
        verify(args.root, args.archive, expected)
        print(f"SECDEV-02 installed Joomla core unchanged: {len(expected)} official files")


if __name__ == "__main__":
    main()
