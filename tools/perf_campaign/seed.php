<?php

declare(strict_types=1);

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\LanguageFactoryInterface;
use Joomla\CMS\Session\Session;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\Session\SessionInterface;

$dsn = 'mysql:host=db;dbname=jlms_perf;charset=utf8mb4';

$work = realpath($argv[1] ?? '');
$mode = $argv[2] ?? '';
$nonce = getenv('JLMS_PERF_NONCE');
$password = getenv('JLMS_PERF_PASSWORD');
if (
    !$work || !in_array($mode, ['smoke', 'diagnostic', 'campaign', 'instrumented'], true)
    || getenv('JLMS_TEST_DISPOSABLE') !== '1' || getenv('JLMS_TEST_DSN') !== $dsn
    || !is_string($nonce) || !preg_match('/\A[a-f0-9]{32}\z/', $nonce)
    || !is_string($password) || strlen($password) < 20
    || !is_file($work . '/isolated-marker') || !hash_equals($nonce, trim(file_get_contents($work . '/isolated-marker')))
) {
    throw new RuntimeException('Dedicated disposable performance environment required');
}
$root = $work . '/joomla';
require $root . '/configuration.php';
$config = new JConfig();
if ($config->host !== 'db' || $config->db !== 'jlms_perf' || $config->dbprefix !== 'joomla_') {
    throw new RuntimeException('Not the dedicated performance database');
}
$pdo = new PDO($dsn, getenv('JLMS_TEST_USER'), getenv('JLMS_TEST_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
if ((int) $pdo->query('SELECT COUNT(*) FROM joomla_jlms_courses')->fetchColumn() !== 0) {
    throw new RuntimeException('Refusing to overwrite an existing data set');
}
$pdo->exec(
    "UPDATE joomla_extensions SET enabled=1, params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.playback_enabled',1)"
    . " WHERE type='plugin' AND folder='jlmsvideo' AND element='youtube'"
);
$pdo->exec(
    "UPDATE joomla_extensions SET params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),"
    . "'$.video_external_policy','embed','$.certificate_enabled',1,'$.material_scan_required',0,"
    . "'$.material_php_delivery',1)"
    . " WHERE type='component' AND element='com_jlms'"
);
$_SERVER['HTTP_HOST'] = '127.0.0.1:8093';
$_SERVER['SERVER_NAME'] = '127.0.0.1';
$_SERVER['SERVER_PORT'] = '8093';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/administrator/index.php?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = '/administrator/index.php';
$_SERVER['PHP_SELF'] = '/administrator/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/administrator/index.php';
require __DIR__ . '/bootstrap-defines.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';
require __DIR__ . '/component-defines.php';
$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')
    ->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')
    ->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->loadLanguage($container->get(LanguageFactoryInterface::class)->createLanguage('en-GB', false));
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$admin = (int) $db->setQuery("SELECT id FROM #__users WHERE username='perfoperator'")->loadResult();
if (!$admin) {
    throw new RuntimeException('Missing disposable operator');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($admin));
$operator = $app->getIdentity();
$component = $app->bootComponent('com_jlms');
$categories = $app->bootComponent('com_categories')->getMVCFactory();
$category = static function (string $extension, string $title) use ($categories): int {
    $categoryModel = $categories->createModel('Category', 'Administrator', ['ignore_request' => true]);
    $saved = $categoryModel->save([
        'id' => 0, 'parent_id' => 1, 'extension' => $extension, 'title' => $title,
        'alias' => strtolower(str_replace(' ', '-', $title)), 'published' => 1, 'language' => '*', 'access' => 1,
    ]);
    if (!$saved) {
        throw new RuntimeException('Cannot initialize synthetic category');
    }
    return (int) $categoryModel->getState('category.id');
};
$catid = $category('com_jlms.course', 'Synthetic Courses');
$questionCategory = $category('com_jlms.question', 'Synthetic Questions');
$question = $component->getQuestionBankService()->save($operator, [
    'id' => 0, 'revision' => 1, 'catid' => $questionCategory, 'language' => '*',
    'state' => '1', 'kind' => 'single', 'prompt' => '<p>Which option equals one?</p>',
    'options' => [
        ['option_id' => 'first', 'label' => 'One', 'correct' => '1'],
        ['option_id' => 'second', 'label' => 'Two', 'correct' => '0'],
    ],
    'default_points' => '1', 'explanation' => 'Synthetic fixture.',
]);
$qrev = (int) $db->setQuery('SELECT current_revision_id FROM #__jlms_questions WHERE id=' . $question)->loadResult();
$sqlite = new PDO('sqlite:' . $work . '/fixture.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$actorCap = $mode === 'instrumented' ? 600 : 500;
$actors = $sqlite->query('SELECT * FROM actor ORDER BY position LIMIT ' . $actorCap)->fetchAll(PDO::FETCH_ASSOC);
if ($mode === 'smoke') {
    $one = [];
    foreach ($actors as $a) {
        $one[$a['activity']] ??= $a;
    }
    $actors = array_values($one);
}
$selectedCourses = array_fill_keys(array_column($actors, 'course_id'), true);
$flows = [];
$model = $component->getMVCFactory()->createModel('Course', 'Administrator', ['ignore_request' => true]);
$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$picture = imagecreatetruecolor(320, 240);
imagefilledrectangle($picture, 0, 0, 319, 239, imagecolorallocate($picture, 46, 85, 129));
imagepng($picture, $work . '/synthetic-material.png');
$storage = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
    static fn () => \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
);
$asset = (object) ($storage->stage($work . '/synthetic-material.png', 'synthetic-material.png') + [
    'status' => 'ready', 'created_at' => gmdate('Y-m-d H:i:s'), 'modified_at' => gmdate('Y-m-d H:i:s'),
    'created_by' => $admin, 'modified_by' => $admin,
]);
$db->insertObject('#__jlms_assets', $asset, 'id');
foreach ($sqlite->query('SELECT id FROM course ORDER BY id')->fetchAll(PDO::FETCH_COLUMN) as $fixtureCourse) {
    if ($mode === 'smoke' && !isset($selectedCourses[$fixtureCourse])) {
        continue;
    }
    $label = 'Synthetic course ' . $fixtureCourse;
    $saved = $model->save([
        'id' => 0, 'revision' => 1, 'title' => $label, 'alias' => 'perf-course-' . $fixtureCourse,
        'catid' => $catid, 'language' => '*', 'catalog_access' => 1, 'content_access' => 1,
        'enrollment_mode' => 'auto', 'certificate_enabled' => 'enabled',
        'presentation_description' => '<p>Synthetic load course.</p>',
        'summary' => 'Synthetic load course.',
    ]);
    if (!$saved) {
        throw new RuntimeException('Cannot initialize synthetic course');
    }
    $id = (int) $model->getState('course.id');
    $revision = static fn (): int => (int) $db->setQuery(
        'SELECT revision FROM #__jlms_courses WHERE id=' . $id
    )->loadResult();
    $version = $authoring->createDraft($operator, $id, $revision());
    $scope = static fn (): array => ['course_id' => $id, 'version_id' => $version, 'expected_version_revision'
        => (int) $db->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $version)->loadResult()];
    $module = $authoring->saveModule($operator, $scope() + ['id' => 0, 'title' => 'Synthetic module']);
    $text = $authoring->saveLesson($operator, $scope() + [
        'id' => 0, 'module_id' => $module, 'title' => 'Synthetic reading',
        'kind' => 'text', 'required' => '1', 'body' => '<p>Synthetic reading.</p>',
    ]);
    $video = $authoring->saveLesson($operator, $scope() + [
        'id' => 0, 'module_id' => $module, 'title' => 'Synthetic video',
        'kind' => 'video', 'required' => '0', 'provider_key' => 'youtube',
        'source_reference' => 'dQw4w9WgXcQ', 'duration_seconds' => '3600', 'duration_confirmed' => '1',
        'body' => '<p>Synthetic telemetry, no external content fetched.</p>',
    ]);
    $quiz = $component->getQuizAuthoringService()->save($operator, $scope() + [
        'lesson_id' => 0, 'revision' => 1, 'module_id' => $module, 'title' => 'Synthetic quiz',
        'required' => '0', 'assessment' => 'graded', 'threshold' => '70', 'max_attempts' => '0',
        'time_minutes' => '0', 'retry_minutes' => '0', 'selection_mode' => 'fixed',
        'feedback_policy' => 'pass_or_exhausted', 'questions' => [['revision_id' => $qrev, 'points' => '1']],
    ]);
    $attachment = (object) [
        'course_version_id' => $version, 'lesson_id' => $text, 'asset_id' => (int) $asset->id,
        'title' => 'Synthetic material', 'ordering' => 1, 'state' => 1, 'preview' => 0,
        'created_by' => $admin, 'modified_by' => $admin,
        'created_at' => gmdate('Y-m-d H:i:s'), 'modified_at' => gmdate('Y-m-d H:i:s'),
    ];
    $db->insertObject('#__jlms_attachments', $attachment, 'id');
    $material = (int) $attachment->id;
    $publish = 0;
    foreach ($publication->transitions($operator, $id, $version) as $transition) {
        $publishOptions = new \Joomla\Registry\Registry($transition->options);
        if ((string) $publishOptions->get('publishing') === '1') {
            $publish = (int) $transition->id;
            break;
        }
    }
    if ($publish === 0) {
        throw new RuntimeException('Cannot publish synthetic course through the native workflow');
    }
    $publication->transition($operator, $id, $version, $revision(), $scope()['expected_version_revision'], $publish);
    $edition = (int) $db->setQuery(
        'SELECT id FROM #__jlms_editions WHERE course_version_id=' . $version
    )->loadResult();
    if ($edition < 1) {
        throw new RuntimeException('Missing published synthetic edition');
    }
    $flows[$fixtureCourse] = compact('id', 'video', 'quiz', 'text', 'version', 'edition', 'material');
}

$active = array_fill_keys(array_column($actors, 'learner_id'), true);
$chunkSize = 300;
$bulk = static function (string $table, array $columns, array $rows) use ($pdo, $chunkSize): void {
    if (!$rows) {
        return;
    }
    if (count($rows) > $chunkSize) {
        throw new RuntimeException('An insert exceeded the disposable fixture batch size');
    }
    $tuple = '(' . implode(', ', array_fill(0, count($columns), '?')) . ')';
    $sql = 'INSERT INTO joomla_' . $table . ' (' . implode(', ', $columns) . ') VALUES '
        . implode(', ', array_fill(0, count($rows), $tuple));
    $pdo->prepare($sql)->execute(array_merge(...$rows));
};
$now = gmdate('Y-m-d H:i:s');
$subjectId = static fn (int $id): string => sprintf('00000000-0000-4000-8000-%012d', $id);
$hash = password_hash($password, PASSWORD_BCRYPT);
$users = $subjects = $groups = $actorNames = [];
$rows = $enrollmentIds = $progressRows = [];
$registered = $rowId = 0;
$flushUsers = static function () use ($bulk, &$users, &$groups, &$subjects): void {
    $bulk('users', ['id', 'name', 'username', 'email', 'password', 'block', 'registerDate', 'params'], $users);
    $bulk('user_usergroup_map', ['user_id', 'group_id'], $groups);
    $bulk('jlms_subjects', ['subject_key', 'user_id', 'created_at'], $subjects);
    $users = $groups = $subjects = [];
};
$flushLearning = static function () use ($bulk, &$rows, &$progressRows): void {
    $bulk('jlms_enrollments', [
        'id', 'user_id', 'subject_key', 'course_id', 'course_version_id', 'edition_id',
        'status', 'origin', 'required_total', 'started_at', 'last_activity_at', 'created_at', 'modified_at',
    ], $rows);
    $bulk('jlms_lesson_progress', [
        'enrollment_id', 'course_version_id', 'lesson_id', 'source_revision',
        'coverage_json', 'state', 'last_activity_at',
    ], $progressRows);
    $rows = $progressRows = [];
};

$pdo->beginTransaction();
try {
    foreach ($sqlite->query('SELECT * FROM learner ORDER BY id') as $learner) {
        $key = (int) $learner['id'];
        if ($mode === 'smoke' && !isset($active[$key])) {
            continue;
        }
        $id = 100000 + $key;
        $users[] = [$id, 'Synthetic Student', $learner['login'], $learner['email'], $hash, 0, $now, '{}'];
        $groups[] = [$id, 2];
        $subjects[] = [$subjectId($id), $id, $now];
        ++$registered;
        if (isset($active[$key])) {
            $actorNames[$key] = $learner['login'];
        }
        if (count($users) === $chunkSize) {
            $flushUsers();
        }
    }
    $flushUsers();

    foreach ($sqlite->query('SELECT * FROM enrolment ORDER BY learner_id, course_id') as $row) {
        $student = (int) $row['learner_id'];
        $courseKey = (int) $row['course_id'];
        if ($mode === 'smoke' && (!isset($active[$student]) || !isset($flows[$courseKey]))) {
            continue;
        }
        $r = $flows[$courseKey];
        $id = 100000 + $student;
        $started = !isset($active[$student]) && $row['state'] !== 'not_started';
        $timestamp = $started ? gmdate('Y-m-d H:i:s', time() - 86400 * (int) $row['progressed_days_ago']) : null;
        $rows[] = [++$rowId, $id, $subjectId($id), $r['id'], $r['version'], $r['edition'], 'active',
            'auto', 1, $timestamp, $timestamp, $now, $now];
        if (isset($active[$student])) {
            $enrollmentIds[$student][$courseKey] = $rowId;
        } elseif ($timestamp) {
            $progressRows[] = [$rowId, $r['version'], $r['text'], 1, '[]', 'started', $timestamp];
        }
        if (count($rows) === $chunkSize) {
            $flushLearning();
        }
    }
    $flushLearning();

    if ($mode !== 'smoke' && ($registered !== 10000 || count($flows) !== 500 || $rowId !== 100000)) {
        throw new RuntimeException('Fixture does not conform to the full population');
    }
    $pdo->commit();
} catch (Throwable $error) {
    $pdo->rollBack();
    throw $error;
}
$runActors = [];
foreach ($actors as $item) {
    $student = (int) $item['learner_id'];
    $courseKey = (int) $item['course_id'];
    $runActors[] = [
        'user' => $actorNames[$student], 'enrollment' => $enrollmentIds[$student][$courseKey],
        'activity' => $item['activity'], 'flow' => $flows[$courseKey],
        'start_offset_s' => (int) $item['start_offset_s'],
        'think_min_s' => (int) $item['think_min_s'], 'think_max_s' => (int) $item['think_max_s'],
    ];
}
file_put_contents($work . '/actors.json', json_encode([
    'nonce' => $nonce, 'mode' => $mode, 'registered' => $registered, 'enrollments' => $rowId,
    'actors' => $runActors,
], JSON_THROW_ON_ERROR), LOCK_EX);
chmod($work . '/actors.json', 0600);
printf(
    "Synthetic Joomla fixture: %d students, %d courses, %d enrollments; peak PHP memory %.1f MiB; no HTTP traffic.\n",
    $registered,
    count($flows),
    $rowId,
    memory_get_peak_usage(true) / 1048576
);
