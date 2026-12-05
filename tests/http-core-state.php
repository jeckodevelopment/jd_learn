<?php

declare(strict_types=1);

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required');
}
$pdo = new \PDO(
    getenv('JLMS_TEST_DSN'),
    getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'),
    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
);
$tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
$hashes = [];
foreach ($tables as $table) {
    if (!preg_match('/\Ajoomla_jlms_[a-z0-9_]+\z/D', $table)) {
        continue;
    }
    $rows = $pdo->query('SELECT * FROM `' . $table . '`')->fetchAll(\PDO::FETCH_ASSOC);
    $serialized = array_map('serialize', $rows);
    sort($serialized, SORT_STRING);
    $hashes[$table] = hash('sha256', serialize($serialized));
}
if (count($hashes) < 40) {
    throw new \RuntimeException('Incomplete JD Learn state snapshot');
}
ksort($hashes);
echo json_encode($hashes, JSON_THROW_ON_ERROR) . PHP_EOL;
