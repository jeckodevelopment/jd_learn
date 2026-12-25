#!/usr/bin/env python3
"""REL-03: collect reviewed documentation without deploying or changing the Joomla ZIP."""

import argparse
from hashlib import sha256
import io
import json
from pathlib import Path
import re
import zipfile

ROOT = Path(__file__).resolve().parents[1]
GUIDES = (
    "LICENSE",
    "component/administrator/help/it-IT/manual.html",
    "component/administrator/help/en-GB/manual.html",
    "docs/INSTALLATION.md",
    "docs/INSTALLATION.en.md",
    "docs/RELEASE_PROCEDURE.md",
    "docs/RELEASE_NOTES_CANDIDATE_1.0.0.md",
    "docs/RELEASE_SCOPE.md",
    "docs/RELEASE_SCOPE_MATRIX.md",
    "docs/REL_03_04_DELIVERY_BOUNDARIES_1.0.0.md",
    "docs/REL_01_02_CANDIDATE_DOSSIER_1.0.0.md",
    "docs/FRONTEND_CSS.md",
    "docs/FRONTEND_CONTRACT_INVENTORY.md",
    "docs/FRONTEND_DOM_CONTRACTS_1.0.0.json",
    "docs/UI_07_DOM_CONTRACT_1.0.0.md",
    "docs/ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv",
    "docs/EDITOR_PERMISSIONS.md",
    "docs/MAIL_SCHEDULER_SETUP.md",
    "docs/MATERIALS.md",
    "docs/VIDEO.md",
    "docs/CLOUDFLARE_STREAM.md",
    "docs/HTML5_VIDEO.md",
    "docs/TROUBLESHOOTING.md",
    "docs/TROUBLESHOOTING.en.md",
    "docs/PRIVACY_COOKIES.md",
    "docs/JOO_INSTALL_RECOVERY_PERFORMANCE.md",
    "docs/PERF11_OPERATIONS_HEALTH_1.0.0.md",
    # Guides referenced by the 27 core flows and role manuals, for offline delivery.
    "docs/COURSE_EDITOR.md",
    "docs/PUBLICATION.md",
    "component/administrator/docs/PATHWAYS.md",
    "docs/LEARNING.md",
    "docs/ENROLLMENT_ROSTER.md",
    "plugins/jlmsvideo/youtube/docs/README.md",
    "plugins/jlmsvideo/vimeo/docs/README.md",
    "docs/MAIL_TEMPLATES.md",
    "docs/DOC07_SAFE_OPERATIONS_1.0.0.md",
    "component/administrator/docs/ADMIN_DASHBOARD.md",
    "docs/QUIZ_AUTHORING.md",
    "docs/QUIZ_RUNTIME.md",
    "docs/TEACHERS.md",
    "docs/SEC_P3_PRIVACY_OPERATIONS_1.0.0.md",
    "docs/AUTHORING.md",
    "docs/COURSE_OPERATIONS.md",
    "docs/MANUAL_ENROLLMENT.md",
    "docs/LEARNER_DASHBOARD.md",
    "docs/manuals/README.md",
    *(f"docs/manuals/{role}.{lang}.md" for role in ("teacher", "learner") for lang in ("it", "en")),
    *(f"docs/assets/doc03/{name}.svg" for name in (
        "learner-catalog", "learner-dashboard", "learner-classroom", "teacher-profile",
    )),
)


def digest(content):
    return sha256(content).hexdigest()


def filename(version):
    if re.fullmatch(r"[1-9][0-9]*\.[0-9]+\.[0-9]+", version) is None:
        raise ValueError("Invalid stable version")
    return f"JD-Learn-{version}-documentation.zip"


def build_delivery(version, commit, package, notes, root=ROOT):
    name = filename(version)
    if re.fullmatch(r"[a-f0-9]{40}", commit) is None or package.name != f"pkg_jlms-{version}.zip":
        raise ValueError("Invalid delivery identity")
    if not notes.strip():
        raise ValueError("Missing versioned release notes")
    files = {}
    for rel in GUIDES:
        path = root / rel
        if not path.resolve().is_relative_to(root.resolve()) or path.is_symlink() or not path.is_file():
            raise ValueError("Missing or invalid guide: " + rel)
        content = path.read_bytes()
        if not content.strip():
            raise ValueError("Empty guide: " + rel)
        files[rel] = content
    files["RELEASE-NOTES.txt"] = (notes.rstrip() + "\n").encode()
    package_hash = digest(package.read_bytes())
    files["DELIVERY-INDEX.md"] = (
        f"# JD Learn {version} — documentazione / documentation\n\n"
        "Questo ZIP contiene le guide, non è un'estensione Joomla. / This ZIP is documentation, not an installer.\n\n"
        f"- Installabile / installer: `{package.name}`\n"
        f"- SHA-256: `{package_hash}`\n"
        f"- Sorgente / source commit: `{commit}`\n"
        "- [Guida alla consegna e indice per ruolo](docs/REL_03_04_DELIVERY_BOUNDARIES_1.0.0.md)\n"
        "- [Guida CSS e contratto frontend / CSS and frontend contract](docs/FRONTEND_CSS.md)\n"
        "- [Release notes](RELEASE-NOTES.txt)\n\n"
        "## Guide operative / Operational guides\n\n"
        "- [Manuali docente e studente / Teacher and learner manuals](docs/manuals/README.md)\n"
        "- [Editor dei corsi / Course editor](docs/COURSE_EDITOR.md) · [Programma / Curriculum](docs/AUTHORING.md) · [Pubblicazione / Publication](docs/PUBLICATION.md) · [Gestione corso / Course operations](docs/COURSE_OPERATIONS.md)\n"
        "- [Percorsi / Pathways](component/administrator/docs/PATHWAYS.md) · [Docenti / Teachers](docs/TEACHERS.md) · [Dashboard](component/administrator/docs/ADMIN_DASHBOARD.md)\n"
        "- [Aula / Learning](docs/LEARNING.md) · [Area personale / Learner dashboard](docs/LEARNER_DASHBOARD.md) · [Iscritti / Roster](docs/ENROLLMENT_ROSTER.md) · [Iscrizione manuale / Manual enrollment](docs/MANUAL_ENROLLMENT.md)\n"
        "- [Video](docs/VIDEO.md) · [YouTube](plugins/jlmsvideo/youtube/docs/README.md) · [Vimeo](plugins/jlmsvideo/vimeo/docs/README.md) · [Cloudflare Stream](docs/CLOUDFLARE_STREAM.md) · [HTML5](docs/HTML5_VIDEO.md)\n"
        "- [Quiz: preparazione / Authoring](docs/QUIZ_AUTHORING.md) · [Quiz: fruizione / Runtime](docs/QUIZ_RUNTIME.md) · [Materiali / Materials](docs/MATERIALS.md)\n"
        "- [Email: modelli / Templates](docs/MAIL_TEMPLATES.md) · [Scheduler](docs/MAIL_SCHEDULER_SETUP.md) · [Procedure amministrative / Safe operations](docs/DOC07_SAFE_OPERATIONS_1.0.0.md) · [Privacy](docs/SEC_P3_PRIVACY_OPERATIONS_1.0.0.md)\n\n"
        "Evidenza tecnica: non certifica l'accettazione. / This is not acceptance evidence.\n"
    ).encode()
    report = {
        "schema": 1, "version": version, "source_commit": commit, "documentation_archive": name,
        "package_filename": package.name, "package_sha256": package_hash, "acceptance": "not_asserted",
        "sha256_by_member": {rel: digest(data) for rel, data in sorted(files.items())},
    }
    files["DELIVERY-MANIFEST.json"] = (json.dumps(report, indent=2, sort_keys=True) + "\n").encode()
    output = io.BytesIO()
    # Stored entries, normalised permission bits and fixed timestamps are portable/reproducible.
    with zipfile.ZipFile(output, "w", compression=zipfile.ZIP_STORED) as archive:
        for rel, value in sorted(files.items()):
            entry = zipfile.ZipInfo(rel)
            entry.create_system = 3
            entry.external_attr = 0o100644 << 16
            archive.writestr(entry, value)
    return output.getvalue()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--version", required=True)
    parser.add_argument("--commit", required=True)
    parser.add_argument("--package", required=True, type=Path)
    parser.add_argument("--release-notes", required=True)
    parser.add_argument("--output", required=True, type=Path)
    args = parser.parse_args()
    try:
        if args.output.name != filename(args.version):
            raise ValueError("Use the versioned documentation archive name")
        data = build_delivery(args.version, args.commit, args.package, args.release_notes)
        args.output.write_bytes(data)
    except (OSError, ValueError):
        parser.exit(1, "REL-03: invalid documentation delivery or candidate identity\n")
    print("REL-03: release documentation prepared; no publication or acceptance")


if __name__ == "__main__":
    main()
