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
telemetry=''
cleanup() {
  if test -n "$telemetry"; then kill -TERM "$telemetry" 2>/dev/null || true; wait "$telemetry" 2>/dev/null || true; fi
  kill -TERM -- "-$server" 2>/dev/null || true
}
trap cleanup EXIT
if test "$PERF_MODE" = instrumented; then
  php tools/perf_campaign/telemetry.php "$work" "$server" > "$report/resource-samples.jsonl" &
  telemetry=$!
fi
for n in {1..30}; do
  if test "$PERF_MODE" = instrumented; then
    # First successful native catalogue read on the newly started PHP server, then two warm reads.
    # Joomla page cache is disabled; DB buffer cache may be warm from fixture provisioning.
    if value=$(curl --silent --fail --max-time 10 --noproxy '*' --output /dev/null \
        --write-out '%{http_code},%{time_total}' 'http://127.0.0.1:8093/index.php?option=com_jlms&view=courses'); then
      printf 'phase,http_status,seconds\ncold_php_catalogue,%s\n' "$value" > "$report/cache-probe.csv"
      for i in 1 2; do
        if value=$(curl --silent --fail --max-time 10 --noproxy '*' --output /dev/null \
            --write-out '%{http_code},%{time_total}' 'http://127.0.0.1:8093/index.php?option=com_jlms&view=courses'); then
          printf 'warm_php_catalogue,%s\n' "$value" >> "$report/cache-probe.csv"
        fi
      done
      break
    fi
  elif curl --silent --fail --noproxy '*' 'http://127.0.0.1:8093/index.php?option=com_jlms&view=courses' > /dev/null; then
    break
  fi
  sleep 1
done
status=0
python3 tools/perf_campaign/run.py --work "$work" --mode "$PERF_MODE" || status=$?
if test -n "$telemetry"; then
  kill -TERM "$telemetry" 2>/dev/null || true
  wait "$telemetry" 2>/dev/null || true
  telemetry=''
fi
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
