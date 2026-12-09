<?php

declare(strict_types=1);

$work = realpath($argv[1] ?? '');
$nonce = getenv('JLMS_PERF_NONCE');
$dsn = 'mysql:host=db;dbname=jlms_perf;charset=utf8mb4';
if (
    !$work || getenv('JLMS_TEST_DISPOSABLE') !== '1' || getenv('JLMS_TEST_DSN') !== $dsn
    || !is_string($nonce) || !preg_match('/\A[a-f0-9]{32}\z/', $nonce)
    || !is_file($work . '/isolated-marker') || !hash_equals($nonce, trim(file_get_contents($work . '/isolated-marker')))
) {
    throw new RuntimeException('Dedicated disposable performance environment required');
}
$pdo = new PDO($dsn, getenv('JLMS_TEST_USER'), getenv('JLMS_TEST_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$raw = is_file($work . '/private-proofs.json') ? file_get_contents($work . '/private-proofs.json') : '{}';
$proofs = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
$checked = $lost = 0;
$certificateChecks = $duplicate = 0;
$probe = $pdo->prepare(
    'SELECT (SELECT COUNT(*) FROM joomla_jlms_attempts a WHERE a.enrollment_id = ?) AS attempts, '
    . '(SELECT COUNT(*) FROM joomla_jlms_lesson_progress p WHERE p.enrollment_id = ? AND p.covered_ms > 0) AS video, '
    . '(SELECT COUNT(*) FROM joomla_jlms_certificates c WHERE c.enrollment_id = ?) AS certificates'
);
foreach ($proofs as $id => $proof) {
    $id = (int) $id;
    $probe->execute([$id, $id, $id]);
    $rows = $probe->fetch(PDO::FETCH_ASSOC);
    if ($proof['quiz'] > 0) {
        ++$checked;
        $lost += (int) ((int) $rows['attempts'] < $proof['quiz']);
    }
    if ($proof['video']) {
        ++$checked;
        $lost += (int) ((int) $rows['video'] < 1);
    }
    if ($proof['certificate']) {
        ++$checked;
        ++$certificateChecks;
        $lost += (int) ((int) $rows['certificates'] < 1);
        $duplicate += (int) ((int) $rows['certificates'] > 1);
    }
}
$status = [];
$counters = $pdo->query(
    "SHOW GLOBAL STATUS WHERE Variable_name IN ('Threads_connected','Max_used_connections',"
    . "'Innodb_row_lock_waits','Slow_queries')",
    PDO::FETCH_NUM
);
foreach ($counters as [$key, $value]) {
    $status[$key] = (int) $value;
}
echo json_encode([
    'confirmed_lost' => ['checked' => $checked, 'findings' => $lost],
    'confirmed_duplicate' => ['checked' => $certificateChecks, 'findings' => $duplicate],
    'database_counters_at_end' => $status,
], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . PHP_EOL;
