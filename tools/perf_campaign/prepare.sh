#!/usr/bin/env bash
# Provision only this job's disposable Joomla, never an arbitrary deployment.
set -euo pipefail
umask 077
test "${JLMS_TEST_DISPOSABLE:-}" = 1
test "${JLMS_TEST_DSN:-}" = 'mysql:host=db;dbname=jlms_perf;charset=utf8mb4'
case "${PERF_MODE:-}" in smoke|diagnostic|campaign|instrumented) ;; *) exit 1 ;; esac
work="$PWD/.runtime/perf-lab"
mkdir -p "$PWD/.runtime"
mkdir "$work" "$work/joomla" "$work/private-logs" "$PWD/.runtime/perf-evidence"
export JLMS_PERF_NONCE="$(openssl rand -hex 16)"
export JLMS_PERF_PASSWORD="$(openssl rand -hex 24)"
printf '%s\n' "$JLMS_PERF_NONCE" > "$work/isolated-marker"
printf 'JLMS_PERF_NONCE=%s\nJLMS_PERF_PASSWORD=%s\n' "$JLMS_PERF_NONCE" "$JLMS_PERF_PASSWORD" > "$work/runner.env"
curl --fail --location --retry 3 --retry-all-errors --output "$work/joomla.zip"   'https://downloads.joomla.org/cms/joomla6/6-2-1/Joomla_6-2-1-Stable-Full_Package.zip?format=zip'   || curl --fail --location --retry 3 --retry-all-errors --output "$work/joomla.zip"   'https://github.com/joomla/joomla-cms/releases/download/6.2.1/Joomla_6.2.1-Stable-Full_Package.zip'
printf '1587c4ec74131ac4cbcf44bce20af22f364486c4169d5c569fb53cf8029c169c  %s\n' "$work/joomla.zip" | sha256sum -c
unzip -q "$work/joomla.zip" -d "$work/joomla"
php "$work/joomla/installation/joomla.php" install --site-name="JD Learn disposable performance"   --admin-user="Disposable Operator" --admin-username=perfoperator --admin-password="$(openssl rand -hex 24)Aa1"   --admin-email=operator@jdlearn.invalid --db-type=mysqli --db-host=db --db-user="$JLMS_TEST_USER"   --db-pass="$JLMS_TEST_PASSWORD" --db-name=jlms_perf --db-prefix=joomla_ --db-encryption=0   --public-folder="" --no-interaction
python3 tools/build.py
version=$(python3 -c 'import xml.etree.ElementTree as E; print(E.parse("packages/pkg_jlms.xml").findtext("version"))')
php "$work/joomla/cli/joomla.php" extension:install --path="$PWD/dist/pkg_jlms-$version-dev.zip" --no-interaction
php tests/secdev02-compat6-disabled.php "$work/joomla"
chmod u+w "$work/joomla/configuration.php"
python3 - "$work/joomla/configuration.php" "$work/private-logs" <<'PY'
from pathlib import Path
import re
import sys
p = Path(sys.argv[1])
s = p.read_text()
# Keep all course routes explicit and keep outgoing mail off in the disposable site.
for key, value in (("sef", 0), ("sef_rewrite", 0), ("mailonline", 0), ("caching", 0)):
    s, count = re.subn(rf"(?m)^(\s*public \${key} = )[^;]+;", rf"\g<1>{value};", s)
    if count != 1:
        raise SystemExit(f"Missing disposable Joomla configuration field: {key}")
# Enable only JD Learn error logs, in a directory outside both Joomla and the uploaded evidence.
php_path = "'" + sys.argv[2].replace(chr(92), chr(92) * 2).replace("'", chr(92) + "'") + "'"
logging = {"log_path": php_path, "log_categories": "'com_jlms'",
           "log_category_mode": "0", "log_priorities": "['error']"}
for key, value in logging.items():
    s, count = re.subn(rf"(?m)^(\s*public \${key} = )[^;]+;", lambda m: m[1] + value + ";", s)
    if count == 0:
        s, count = re.subn(r"(?m)^}(?=\s*$)", lambda _: "    public $" + key + " = " + value + ";\n}", s)
    if count != 1:
        raise SystemExit(f"Cannot set disposable logging field: {key}")
p.write_text(s)
PY
python3 tools/perf02_fixture.py --output "$work/fixture.sqlite"
php tools/perf_campaign/seed.php "$work" "$PERF_MODE"
printf '%s\n' "$GITHUB_SHA" > "$work/candidate-sha"
sha256sum "$PWD/dist/pkg_jlms-$version-dev.zip" | cut -d' ' -f1 > "$work/package-sha256"
