<?php

declare(strict_types=1);

// Aggregate observations for this single disposable runner. No HTTP, no raw queries/logs,
// no credentials, no service management. Do not collect on installed customer sites.
$work = realpath($argv[1] ?? '');
$server = filter_var($argv[2] ?? '', FILTER_VALIDATE_INT);
$nonce = getenv('JLMS_PERF_NONCE');
$dsn = 'mysql:host=db;dbname=jlms_perf;charset=utf8mb4';
if (
    !$work || !$server || getenv('GITHUB_ACTIONS') !== 'true' || getenv('PERF_MODE') !== 'instrumented'
    || getenv('JLMS_TEST_DISPOSABLE') !== '1' || getenv('JLMS_TEST_DSN') !== $dsn
    || !is_string($nonce) || !preg_match('/\A[a-f0-9]{32}\z/', $nonce)
    || !is_file($work . '/isolated-marker') || !hash_equals($nonce, trim(file_get_contents($work . '/isolated-marker')))
) {
    throw new RuntimeException('Dedicated disposable performance environment required');
}

function readMetric(string $path): ?string
{
    $value = @file_get_contents($path);
    return $value === false ? null : trim($value);
}

function numberMetric(string $path): ?int
{
    $value = readMetric($path);
    return $value !== null && ctype_digit($value) ? (int) $value : null;
}

function statusMap(PDO $pdo, string $sql): array
{
    $values = [];
    foreach ($pdo->query($sql, PDO::FETCH_NUM) as [$key, $value]) {
        $values[$key] = ctype_digit((string) $value) ? (int) $value : $value;
    }
    return $values;
}

function workers(int $server): ?int
{
    // Count live PHP server group processes, not busy workers or FPM occupancy.
    if (!is_dir('/proc/' . $server)) {
        return null;
    }
    $count = 0;
    foreach (glob('/proc/[0-9]*/stat') ?: [] as $path) {
        $stat = readMetric($path);
        if ($stat !== null && preg_match('/^\d+ \(.+\) [A-Z] \d+ (\d+) /', $stat, $m) && (int) $m[1] === $server) {
            ++$count;
        }
    }
    return $count ?: null;
}

function cpuUsec(): ?int
{
    $stat = readMetric('/sys/fs/cgroup/cpu.stat');
    if ($stat !== null && preg_match('/^usage_usec (\d+)$/m', $stat, $m)) {
        return (int) $m[1];
    }
    $n = numberMetric('/sys/fs/cgroup/cpuacct/cpuacct.usage');
    return $n === null ? null : intdiv($n, 1000);
}

function cpuQuota(): ?float
{
    $max = readMetric('/sys/fs/cgroup/cpu.max');
    if ($max !== null && preg_match('/^(\d+) (\d+)$/', $max, $m) && (int) $m[2] > 0) {
        return (int) $m[1] / (int) $m[2];
    }
    $q = numberMetric('/sys/fs/cgroup/cpu/cpu.cfs_quota_us');
    $p = numberMetric('/sys/fs/cgroup/cpu/cpu.cfs_period_us');
    return $q && $p ? $q / $p : null;
}

$pdo = new PDO($dsn, getenv('JLMS_TEST_USER'), getenv('JLMS_TEST_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$quota = cpuQuota();
$cpuList = readMetric('/proc/self/status');
$affinity = null;
if ($cpuList !== null && preg_match('/^Cpus_allowed_list:\s+([0-9,-]+)$/m', $cpuList, $m)) {
    $affinity = 0;
    foreach (explode(',', $m[1]) as $range) {
        $bounds = array_map('intval', explode('-', $range));
        $affinity += count($bounds) === 2 ? $bounds[1] - $bounds[0] + 1 : 1;
    }
}
$cpuCapacity = $quota !== null && $affinity ? min($quota, (float) $affinity) : ($quota ?? $affinity);
$memLimit = numberMetric('/sys/fs/cgroup/memory.max') ?? numberMetric('/sys/fs/cgroup/memory/memory.limit_in_bytes');
$xml = simplexml_load_file($work . '/joomla/administrator/manifests/files/joomla.xml');
$environment = [
    'kind' => 'environment', 'scope' => 'PHP job cgroup, includes load client; DB is a separate sidecar',
    'joomla' => $xml === false ? null : (string) $xml->version, 'php' => PHP_VERSION,
    'database' => $pdo->query('SELECT VERSION()')->fetchColumn(),
    'db_variables' => statusMap($pdo, "SHOW GLOBAL VARIABLES WHERE Variable_name IN ('max_connections','long_query_time','innodb_buffer_pool_size')"),
    'cpu_quota_cores' => $quota, 'cpu_affinity_cores' => $affinity, 'cpu_capacity_cores' => $cpuCapacity,
    'ram_cgroup_limit_bytes' => $memLimit,
    'storage_mount_total_bytes' => disk_total_space($work), 'storage_mount_free_bytes' => disk_free_space($work),
    'php_cli_worker_limit' => 8, 'php_fpm' => false, 'php_opcache_configured' => true,
    'joomla_page_cache' => 'disabled', 'session' => 'Joomla native disposable configuration',
    'scheduler' => 'not dispatched; outgoing mail disabled', 'backend_provider' => 'simulated',
    'region' => 'runner_local', 'sample_interval_s' => 15,
    'storage_probe' => 'single small fsync write and reread in disposable mount; not DB or protected-media I/O',
];
echo json_encode($environment, JSON_THROW_ON_ERROR) . PHP_EOL;
flush();
$prevClock = $prevCPU = null;
$probePath = $work . '/telemetry-storage-probe';
while (is_dir('/proc/' . $server)) {
    $clock = hrtime(true) / 1e9;
    $cpu = cpuUsec();
    $pct = $cpuCapacity && $cpu !== null && $prevCPU !== null && $clock > $prevClock
        ? min(100.0, max(0.0, ($cpu - $prevCPU) / 1e6 / ($clock - $prevClock) / $cpuCapacity * 100))
        : null;
    $prevClock = $clock;
    $prevCPU = $cpu;
    $writeMs = $readMs = null;
    // The tiny storage probe uses only synthetic bytes in this job's private directory.
    $start = hrtime(true);
    $handle = @fopen($probePath, 'wb');
    if ($handle !== false) {
        if (fwrite($handle, str_repeat('Q', 4096)) === 4096 && fflush($handle) && fsync($handle)) {
            $writeMs = (hrtime(true) - $start) / 1e6;
        }
        fclose($handle);
    }
    $start = hrtime(true);
    $buffer = @file_get_contents($probePath);
    if ($buffer !== false && strlen($buffer) === 4096) {
        $readMs = (hrtime(true) - $start) / 1e6;
    }
    $status = statusMap($pdo, "SHOW GLOBAL STATUS WHERE Variable_name IN ('Threads_connected','Max_used_connections','Innodb_row_lock_waits','Slow_queries')");
    $status['mail_pending'] = (int) $pdo->query("SELECT COUNT(*) FROM joomla_jlms_mail_queue WHERE state IN ('pending','retry','sending')")->fetchColumn();
    $status['pdf_pending'] = (int) $pdo->query("SELECT COUNT(*) FROM joomla_jlms_certificate_documents WHERE status = 'pending_render'")->fetchColumn();
    $status['pdf_recovery_jobs'] = (int) $pdo->query("SELECT COUNT(*) FROM joomla_jlms_jobs WHERE kind = 'certificate_recovery' AND status IN ('queued','running')")->fetchColumn();
    // Count unresolved rows (including deferred/failed rows), not only the default pending status.
    $status['outbox_pending'] = (int) $pdo->query("SELECT COUNT(*) FROM joomla_jlms_outbox WHERE processed_at IS NULL")->fetchColumn();
    $sample = [
        'kind' => 'sample', 'monotonic_s' => $clock, 'cpu_percent' => $pct,
        'ram_bytes' => numberMetric('/sys/fs/cgroup/memory.current') ?? numberMetric('/sys/fs/cgroup/memory/memory.usage_in_bytes'),
        'php_server_group_processes' => workers($server),
        'storage_read_ms' => $readMs, 'storage_write_ms' => $writeMs,
        'database' => $status,
    ];
    echo json_encode($sample, JSON_THROW_ON_ERROR) . PHP_EOL;
    flush();
    sleep(15);
}
