<?php

/** Clean candidate package installation on a second disposable Joomla prefix. */

declare(strict_types=1);

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site required.');
}
$db = new PDO(
    getenv('JLMS_TEST_DSN'),
    getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$rows = $db->query(
    "SELECT element,enabled,params FROM pbase04_extensions "
    . "WHERE type='plugin' AND folder='jlmsvideo' ORDER BY element"
)->fetchAll(PDO::FETCH_ASSOC);
$expected = ['cloudflarestream', 'html5', 'vimeo', 'youtube'];
if (array_column($rows, 'element') !== $expected) {
    throw new RuntimeException('PBASE-04: clean installation lacks a bundled provider.');
}
foreach ($rows as $row) {
    $key = $row['element'];
    $params = json_decode($row['params'] ?: '{}', true, 32, JSON_THROW_ON_ERROR);
    $manifest = simplexml_load_file($root . '/plugins/jlmsvideo/' . $key . '/' . $key . '.xml');
    if ($manifest === false || !is_file($root . '/plugins/jlmsvideo/' . $key . '/docs/README.md')) {
        throw new RuntimeException('PBASE-04: installed manifest or guide missing: ' . $key);
    }
    $defaults = $manifest->xpath('//field[@name="playback_enabled"]');
    if (
        count($defaults) !== 1 || (string) $defaults[0]['default'] !== '0'
        || (int) ($params['playback_enabled'] ?? 0) !== 0
        || !empty($params['api_token_ref']) || !empty($params['account_id'])
    ) {
        throw new RuntimeException('PBASE-04: unsafe clean provider default: ' . $key);
    }
}
// DAT-08: the clean package must not seed courses, versions, teaching content or learner data.
foreach (['courses', 'course_versions', 'modules', 'lessons', 'enrollments', 'attempts'] as $table) {
    if ((int) $db->query('SELECT COUNT(*) FROM pbase04_jlms_' . $table)->fetchColumn() !== 0) {
        throw new RuntimeException('DAT-08: installation created unexpected records in ' . $table);
    }
}
$config = $db->query(
    "SELECT params FROM pbase04_extensions WHERE type='component' AND element='com_jlms'"
)->fetchColumn();
if (!is_string($config)) {
    throw new RuntimeException('DAT-08: installed component configuration missing.');
}
$params = json_decode($config ?: '{}', true, 32, JSON_THROW_ON_ERROR);
$componentConfig = simplexml_load_file($root . '/administrator/components/com_jlms/config.xml');
if ($componentConfig === false) {
    throw new RuntimeException('DAT-08: component configuration form unavailable.');
}
$safeDefaults = [
    'video_external_policy' => 'blocked',
    'video_delivery_mode' => 'disabled',
    'certificate_enabled' => '0',
    'material_php_delivery' => '0',
    'material_storage_root' => '',
    'video_storage_root' => '',
    'material_clamd_socket' => '',
];
foreach ($safeDefaults as $key => $default) {
    $field = $componentConfig->xpath('//field[@name="' . $key . '"]');
    if (
        count($field) !== 1 || (string) $field[0]['default'] !== $default
        || (string) ($params[$key] ?? $default) !== $default
    ) {
        throw new RuntimeException('DAT-08: unsafe clean component default: ' . $key);
    }
}
foreach (['material_max_mib' => '20', 'video_max_mib' => '250'] as $name => $default) {
    $field = $componentConfig->xpath('//field[@name="' . $name . '"]');
    if (count($field) !== 1 || (string) $field[0]['default'] !== $default) {
        throw new RuntimeException('DAT-04: unexpected upload default: ' . $name);
    }
}
if (!is_file($root . '/libraries/jlms/bootstrap.php')) {
    throw new RuntimeException('PBASE-04: shared library not installed.');
}
// Only the opt-in email task is seeded; all other routines are available
// without writing active scheduled instances to a fresh Joomla site.
$tasks = $db->query(
    "SELECT type,state,execution_rules FROM pbase04_scheduler_tasks WHERE type LIKE 'jlms.%'"
)->fetchAll(PDO::FETCH_ASSOC);
if (count($tasks) !== 1 || $tasks[0]['type'] !== 'jlms.mail.dispatch' || (int) $tasks[0]['state'] !== 0) {
    throw new RuntimeException('JOO-04: clean installation must seed only the disabled email task.');
}
$rule = json_decode($tasks[0]['execution_rules'], true, 16, JSON_THROW_ON_ERROR);
if ($rule['rule-type'] !== 'interval-minutes' || (int) $rule['interval-minutes'] !== 5) {
    throw new RuntimeException('JOO-04: clean installation must preserve the five minute email interval.');
}
echo json_encode([
    'pbase04_clean_install' => 'passed',
    'providers' => 4,
    'playback_default' => 'off',
    'teaching_content' => 0,
], JSON_THROW_ON_ERROR) . PHP_EOL;
