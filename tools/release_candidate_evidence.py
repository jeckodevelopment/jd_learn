#!/usr/bin/env python3
"""Bind a JD Learn release candidate to its actual ZIP, feed, release notes and changelog entry.

This is an integrity record, never a release approval or manual acceptance.
"""
import argparse
import hashlib
import json
from pathlib import Path
import re
import xml.etree.ElementTree as ET
import zipfile
from release_changelog import changelog_bytes, changelog_filename, changelog_url
import rel_delivery


def sha256(path):
    return hashlib.sha256(path.read_bytes()).hexdigest()


def verify(args):
    package = Path(args.package)
    feed = Path(args.feed)
    sums = Path(args.checksums)
    notes = Path(args.notes)
    changelog = Path(args.changelog)
    update_changelog = Path(args.update_changelog)
    assert re.fullmatch(r"(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)", args.version)
    assert re.fullmatch(r"[a-f0-9]{40}", args.commit), "Full commit SHA required"
    assert changelog.is_file(), "Candidate changelog is missing"
    assert package.is_file() and package.name == f"pkg_jlms-{args.version}.zip"
    assert feed.is_file() and sums.is_file() and notes.is_file()
    digest = sha256(package)
    entries = [line.split() for line in sums.read_text().splitlines() if line.strip()]
    assert len(entries) == 1 and len(entries[0]) == 2, "Exactly one checksum required"
    assert entries[0][0] == digest, "Checksum file differs from package bytes"
    assert entries[0][1].removeprefix("*") == package.name, (
        "Checksum must name the downloadable package without a directory"
    )
    with zipfile.ZipFile(package) as z:
        assert z.testzip() is None, "Corrupt Joomla ZIP"
        manifest = ET.fromstring(z.read("pkg_jlms.xml"))
        assert manifest.findtext("version") == args.version, "Manifest version differs"
        assert manifest.get("type") == "package" and manifest.findtext("packagename") == "jlms"
    update = ET.parse(feed).getroot().find("./update")
    assert update is not None and update.findtext("version") == args.version
    assert update.findtext("client") == "site", "Joomla package update feed must declare the site client"
    assert update.findtext("sha256") == digest, "Joomla feed checksum mismatch"
    expected_url = (
        f"https://github.com/jeckodevelopment/jd_learn/releases/download/"
        f"v{args.version}/{package.name}"
    )
    assert update.findtext("./downloads/downloadurl") == expected_url
    assert args.release_notes.strip(), "Release notes must not be empty"
    assert update_changelog.name == changelog_filename(args.version)
    assert update.findtext("changelogurl") == changelog_url(args.version), "Incorrect Joomla changelog URL"
    assert update_changelog.read_bytes() == changelog_bytes(args.version, args.release_notes), (
        "Joomla changelog differs from the exact version and validated release notes"
    )
    source = notes.read_text(encoding="utf-8")
    changelog_source = changelog.read_text(encoding="utf-8")
    release_notes_in_changelog = re.search(
        rf"(?ms)^## {re.escape(args.version)} — candidata non pubblicata\s*$(.*?)(?=^## |\Z)",
        changelog_source,
    )
    assert release_notes_in_changelog, "Versioned candidate changelog section is missing"
    def normalize(value):
        return " ".join(value.split())
    assert normalize(args.release_notes) in normalize(release_notes_in_changelog.group(1)), (
        "Release notes do not match the versioned changelog candidate"
    )
    assert "## Incompatibilità e limitazioni note" in source
    assert "## Gate prima di pubblicare le note definitive" in source
    assert "non" in source.lower() and "pubblicata" in source.lower()
    record = {
        "schema_version": 2,
        "status": "candidate_not_approved",
        "manual_joomla_acceptance": "not_asserted",
        "version": args.version,
        "source_commit": args.commit,
        "package_filename": package.name,
        "package_sha256": digest,
        "feed_sha256": sha256(feed),
        "update_changelog_sha256": sha256(update_changelog),
        "update_changelog_url": changelog_url(args.version),
        "draft_release_notes_sha256": sha256(notes),
        "changelog_sha256": sha256(changelog),
        "actual_release_notes_sha256": hashlib.sha256(args.release_notes.encode("utf-8")).hexdigest(),
        "release_asset_url": expected_url,
    }
    if args.delivery:
        delivery = Path(args.delivery)
        assert delivery.name == rel_delivery.filename(args.version), "Wrong documentation archive name"
        expected = rel_delivery.build_delivery(args.version, args.commit, package, args.release_notes)
        assert delivery.read_bytes() == expected, "Documentation delivery differs from the exact candidate"
        record["documentation_filename"] = delivery.name
        record["documentation_sha256"] = sha256(delivery)
    return record


def main():
    parser = argparse.ArgumentParser()
    for flag in ("version", "commit", "package", "feed", "checksums", "notes", "changelog", "output"):
        parser.add_argument("--" + flag, required=True)
    parser.add_argument("--release-notes", required=True)
    parser.add_argument("--delivery")
    parser.add_argument("--update-changelog", required=True)
    parser.add_argument("--verify", action="store_true")
    args = parser.parse_args()
    evidence = verify(args)
    output = Path(args.output)
    if args.verify:
        assert output.is_file(), "Evidence record missing"
        assert json.loads(output.read_text(encoding="utf-8")) == evidence, (
            "Candidate evidence does not match source or package"
        )
    else:
        output.parent.mkdir(parents=True, exist_ok=True)
        output.write_text(json.dumps(evidence, indent=2, sort_keys=True) + "\n", encoding="utf-8")
    print(f"DOC-10 release candidate {'verified' if args.verify else 'recorded'}: {args.version}")


if __name__ == "__main__":
    main()
