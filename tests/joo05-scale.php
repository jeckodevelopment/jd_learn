<?php

/** JOO-05: representative data volume in the disposable schema only. */

declare(strict_types=1);

if (
    getenv('JLMS_TEST_DISPOSABLE') !== '1'
    || getenv('JLMS_TEST_DSN') !== 'mysql:host=db;dbname=jlms_test;charset=utf8mb4'
) {
    throw new RuntimeException('Dedicated disposable CI database required.');
}
$db = new PDO(
    getenv('JLMS_TEST_DSN'),
    getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);
$expect = static function (bool $ok, string $message): void {
    if (!$ok) {
        throw new RuntimeException('JOO-05: ' . $message);
    }
};
$bulk = static function (string $table, array $columns, array $rows) use ($db): void {
    foreach (array_chunk($rows, 500) as $chunk) {
        $tuple = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
        $sql = 'INSERT INTO ci_jlms_' . $table . ' (' . implode(',', $columns) . ') VALUES '
            . implode(',', array_fill(0, count($chunk), $tuple));
        $db->prepare($sql)->execute(array_merge(...$chunk));
    }
};
foreach (['courses', 'course_versions', 'editions', 'subjects', 'enrollments'] as $table) {
    $expect((int) $db->query('SELECT COUNT(*) FROM ci_jlms_' . $table)->fetchColumn() === 0, 'empty ' . $table);
}
$now = '2026-01-01 12:00:00';
$first = 100001;
$firstUser = 200001;
$subject = static fn (int $id): string => sprintf('00000000-0000-4000-8000-%012d', $id);
$db->beginTransaction();
try {
    $courses = $versions = $editions = [];
    for ($i = 0; $i < 500; $i++) {
        $id = $first + $i;
        $courses[] = [$id, 1, 'scale-' . $id, 'Scale ' . $id, 1, 2, 1, '{}', $now, $now];
        $versions[] = [$id, $id, 1, 'published', 'Scale ' . $id, '{}', '{}', '{}', $now, $now];
        $editions[] = [$id, $id, $id, 'Edition', 'scale', $now, $now];
    }
    $bulk('courses', ['id','catid','alias','title','catalog_access','content_access','state',
        'params_json','created_at','modified_at'], $courses);
    $bulk('course_versions', ['id','course_id','version_no','status','title_snapshot','rules_json',
        'presentation_json','fields_snapshot_json','created_at','modified_at'], $versions);
    $bulk('editions', ['id','course_id','course_version_id','title','code','created_at','modified_at'], $editions);
    $subjects = [];
    for ($i = 0; $i < 10000; $i++) {
        $user = $firstUser + $i;
        $subjects[] = [$subject($user), $user, $now];
    }
    $bulk('subjects', ['subject_key','user_id','created_at'], $subjects);

    // Every student is enrolled in a popular course and nine distinct other courses.
    // Insert in bounded batches; never build a 100,000-row statement or persistent dataset.
    for ($start = 0; $start < 10000; $start += 50) {
        $enrollments = [];
        for ($i = $start; $i < $start + 50; $i++) {
            $user = $firstUser + $i;
            for ($n = 0; $n < 10; $n++) {
                $course = $n === 0 ? $first : $first + 1 + (($i * 13 + $n - 1) % 499);
                $enrollments[] = [$user, $subject($user), $course, $course, $course, 'active', 'auto',
                    1, $now, $now, $now];
            }
        }
        $bulk('enrollments', ['user_id','subject_key','course_id','course_version_id','edition_id',
            'status','origin','required_total','last_activity_at','created_at','modified_at'], $enrollments);
    }
    $expect((int) $db->query('SELECT COUNT(*) FROM ci_jlms_courses')->fetchColumn() === 500, '500 courses');
    $expect((int) $db->query('SELECT COUNT(*) FROM ci_jlms_subjects')->fetchColumn() === 10000, '10000 subjects');
    $expect(
        (int) $db->query('SELECT COUNT(*) FROM ci_jlms_enrollments')->fetchColumn() === 100000,
        '100000 enrollments'
    );

    $owner = $firstUser + 4321;
    // Same owner filter, joins and ordering as DashboardService::query.
    $dashboard = 'SELECT e.id,e.user_id,e.course_id FROM ci_jlms_enrollments e'
        . ' LEFT JOIN ci_jlms_course_versions v ON v.id=e.course_version_id AND v.course_id=e.course_id'
        . ' LEFT JOIN ci_jlms_editions ed ON ed.id=e.edition_id AND ed.course_id=e.course_id'
        . ' AND ed.course_version_id=e.course_version_id LEFT JOIN ci_jlms_courses c ON c.id=e.course_id'
        . ' WHERE e.user_id=' . $owner . ' ORDER BY e.last_activity_at DESC,e.id DESC';
    $reportCourse = $first + 42;
    $report = 'SELECT e.id,e.course_id FROM ci_jlms_enrollments e WHERE e.course_id=' . $reportCourse
        . ' AND e.course_version_id=' . $reportCourse . " AND e.status='active' ORDER BY e.id";
    $plans = [];
    foreach (['dashboard' => [$dashboard, 'ix_dashboard'], 'report' => [$report, 'ix_reports']] as $name => $case) {
        [$sql, $index] = $case;
        $plan = $db->query('EXPLAIN ' . $sql . ' LIMIT 25')->fetchAll(PDO::FETCH_ASSOC);
        $access = array_values(array_filter($plan, static fn (array $row): bool => $row['table'] === 'e'));
        $expect(count($access) === 1, $name . ' enrollment access in EXPLAIN');
        $entry = $access[0];
        $expect(in_array($index, explode(',', (string) $entry['possible_keys']), true), $name . ' suitable index');
        $expect($entry['key'] !== null && !in_array($entry['type'], ['ALL', 'index'], true), $name . ' no full scan');
        $plans[$name] = ['key' => $entry['key'], 'type' => $entry['type'], 'rows' => (int) $entry['rows']];
    }
    $page1 = $db->query($dashboard . ' LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
    $page2 = $db->query($dashboard . ' LIMIT 5 OFFSET 5')->fetchAll(PDO::FETCH_ASSOC);
    $combined = array_merge($page1, $page2);
    $expect(count($page1) === 5 && count($page2) === 5, 'bounded owner pages');
    $expect(count(array_unique(array_column($combined, 'id'))) === 10, 'disjoint owner pages');
    foreach ($combined as $row) {
        $expect((int) $row['user_id'] === $owner, 'no foreign enrollment in owner history');
    }
    $reports = $db->query($report . ' LIMIT 25')->fetchAll(PDO::FETCH_ASSOC);
    $expect(count($reports) === 25, 'bounded report page');
    foreach ($reports as $row) {
        $expect((int) $row['course_id'] === $reportCourse, 'report scoped to selected course');
    }
    echo json_encode([
        'JOO-05 indexed query plans' => $plans,
        'subjects' => 10000,
        'courses' => 500,
        'enrollments' => 100000,
        'scope' => 'SQL scale and isolation; not HTTP concurrency or hosting acceptance',
        'status' => 'passed',
    ], JSON_THROW_ON_ERROR) . PHP_EOL;
} finally {
    $db->rollBack();
}
$expect((int) $db->query('SELECT COUNT(*) FROM ci_jlms_enrollments')->fetchColumn() === 0, 'dataset rolled back');
