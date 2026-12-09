"""Versioned, deterministic Joomla package changelog from release notes."""
import html
import re
import xml.etree.ElementTree as ET


def changelog_filename(version):
    if not re.fullmatch(r"(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)", version):
        raise ValueError("Stable semantic version X.Y.Z required")
    return f"jdlearn-changelog-{version}.xml"


def changelog_url(version):
    return (
        "https://github.com/jeckodevelopment/jd_learn/releases/download/"
        f"v{version}/{changelog_filename(version)}"
    )


def changelog_bytes(version, notes):
    """Use native Joomla note items; treat notes as text, never executable HTML."""
    changelog_filename(version)
    if not notes.strip() or any(
        not (ord(c) in (9, 10, 13) or 32 <= ord(c) <= 0xD7FF
             or 0xE000 <= ord(c) <= 0xFFFD or 0x10000 <= ord(c) <= 0x10FFFF)
        for c in notes
    ):
        raise ValueError("Release notes must be nonempty XML-compatible text")
    root = ET.Element("changelogs")
    entry = ET.SubElement(root, "changelog")
    for tag, value in (("element", "pkg_jlms"), ("type", "package"), ("version", version)):
        ET.SubElement(entry, tag).text = value
    note = ET.SubElement(entry, "note")
    for line in notes.splitlines():
        if line.strip():
            # Joomla changelog items support HTML; escape the text layer.
            ET.SubElement(note, "item").text = html.escape(line, quote=False)
    ET.indent(root, space="  ")
    return ET.tostring(root, encoding="utf-8", xml_declaration=True)
