#!/usr/bin/env bash
set -euo pipefail
umask 077
test "${JLMS_TEST_DISPOSABLE:-}" = 1
test "${JLMS_TEST_DSN:-}" = 'mysql:host=db;dbname=jlms_perf;charset=utf8mb4'
work="$PWD/.runtime/perf-lab"
report="$PWD/.runtime/perf-evidence"
test "$(cat "$work/candidate-sha")" = "$GITHUB_SHA"
# Only generated in this same job. Never place passwords, Joomla config or raw logs in uploadable evidence.
source "$work/runner.env"
export JLMS_PERF_NONCE JLMS_PERF_PASSWORD
PHP_CLI_SERVER_WORKERS=8 setsid php -d opcache.enable_cli=1 -S 127.0.0.1:8093 -t "$work/joomla" > "$work/server.log" 2>&1 &
server=$!
trap 'kill -TERM -- "-$server" 2>/dev/null || true' EXIT
for n in {1..30}; do
  if curl --silent --fail --noproxy '*' 'http://127.0.0.1:8093/index.php?option=com_jlms&view=courses' > /dev/null; then
    break
  fi
  sleep 1
done
status=0
python3 tools/perf_campaign/run.py --work "$work" --mode "$PERF_MODE" || status=$?
for name in samples.csv observations.json candidate-sha package-sha256; do
  if test -f "$work/$name"; then cp "$work/$name" "$report/$name"; fi
done
if test -f "$work/private-http-errors.json"; then
  python3 tools/perf_campaign/error_report.py "$work/private-http-errors.json" \
    "$work/private-logs/custom-logging.php" "$report/http-5xx-diagnostics.json"
fi
php tools/perf_campaign/audit.php "$work" > "$report/database-integrity.json"
if test -f "$report/observations.json"; then
  python3 tools/perf_campaign/summarize.py --reports "$report" --mode "$PERF_MODE"
fi
exit "$status"
