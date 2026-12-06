#!/usr/bin/env python3
"""Check that the actual package update preserves Joomla-owned customizations."""
import os
from pathlib import Path
import sys

FILES = {
    "templates/cassiopeia/html/com_jlms/course/default.php":
        b"<?php echo 'CORE05_UPGRADE_SITE_OVERRIDE';\n",
    "administrator/templates/atum/html/com_jlms/dashboard/default.php":
        b"<?php echo 'CORE05_UPGRADE_ADMIN_OVERRIDE';\n",
    "language/overrides/it-IT.override.ini":
        b'COM_JLMS_ALL_COURSES="CORE06_UPGRADE_SITE_IT"\n',
    "language/overrides/en-GB.override.ini":
        b'COM_JLMS_ALL_COURSES="CORE06_UPGRADE_SITE_EN"\n',
    "administrator/language/overrides/it-IT.override.ini":
        b'COM_JLMS_MAIL_TOKEN_USER_FULLNAME_DESC="CORE06_UPGRADE_ADMIN_IT"\n',
    "administrator/language/overrides/en-GB.override.ini":
        b'COM_JLMS_MAIL_TOKEN_USER_FULLNAME_DESC="CORE06_UPGRADE_ADMIN_EN"\n',
}


def main():
    if len(sys.argv) != 3 or os.environ.get("JLMS_TEST_DISPOSABLE") != "1":
        raise RuntimeError("Disposable installed Joomla fixture required")
    root = Path(sys.argv[1]).resolve(strict=True)
    if not (root / "administrator/components/com_jlms").is_dir():
        raise RuntimeError("JD Learn package not installed")
    paths = {root / name: data for name, data in FILES.items()}
    if sys.argv[2] == "prepare":
        if any(path.exists() for path in paths):
            raise RuntimeError("Refusing to overwrite an existing customization")
        for path, data in paths.items():
            path.parent.mkdir(parents=True, exist_ok=True)
            with path.open("xb") as handle:
                handle.write(data)
    elif sys.argv[2] == "verify":
        for path, data in paths.items():
            if not path.is_file() or path.read_bytes() != data:
                raise RuntimeError(f"Native override lost or modified: {path}")
        for path in paths:
            path.unlink()
        print("CORE-05/06: all six native overrides survived the actual package update")
    else:
        raise RuntimeError("Expected prepare or verify")


if __name__ == "__main__":
    main()
