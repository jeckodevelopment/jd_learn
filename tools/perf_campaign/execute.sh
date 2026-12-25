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

if test "$PERF_MODE" = instrumented; then
  # The first collection exercises all declared queries and storage; the next also measures CPU.
  # Do not start the sustained run when collection is unavailable or malformed.
  ready=0
  for n in {1..35}; do
    if ! kill -0 "$telemetry" 2>/dev/null; then
      echo 'Telemetry collector exited during preflight; campaign not started' >&2
      exit 1
    fi
    if python3 - "$report/resource-samples.jsonl" <<'PY'
import json
import sys
from pathlib import Path

try:
    lines = Path(sys.argv[1]).read_text().splitlines()
    environment = json.loads(lines[0])
    samples = [json.loads(line) for line in lines[1:]]
    env_fields = ("joomla", "php", "database", "cpu_capacity_cores", "storage_mount_total_bytes")
    sample_fields = ("cpu_percent", "ram_bytes", "php_server_group_processes", "storage_read_ms", "storage_write_ms")
    db_fields = ("Threads_connected", "Innodb_row_lock_waits", "Slow_queries", "mail_pending",
                 "pdf_pending", "pdf_recovery_jobs", "outbox_pending")
    assert environment.get("kind") == "environment" and all(environment.get(k) is not None for k in env_fields)
    assert all(environment.get("db_variables", {}).get(k) is not None for k in
               ("max_connections", "long_query_time", "innodb_buffer_pool_size"))
    assert any(row.get("kind") == "sample" and all(isinstance(row.get(k), (int, float)) for k in sample_fields)
               and all(isinstance(row.get("database", {}).get(k), int) for k in db_fields) for row in samples)
except (AssertionError, IndexError, OSError, TypeError, ValueError):
    sys.exit(1)
PY
    then
      if kill -0 "$telemetry" 2>/dev/null; then
        ready=1
        break
      fi
    fi
    sleep 1
  done
  if test "$ready" != 1; then
    echo 'Telemetry preflight incomplete; campaign not started' >&2
    exit 1
  fi
fi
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
