<?php

declare(strict_types=1);

// Helpers for the disposable job's resource collector; no action at import.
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
