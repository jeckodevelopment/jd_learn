<?php

declare(strict_types=1);

/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required.');
}
// Set fixture plugin state before Joomla caches its enabled-plugin list.
// The retained-data mode must not alter state, so it can detect upgrade regressions.
if (($argv[2] ?? '') !== 'retained') {
    $fixtureDb = new \PDO(getenv('JLMS_TEST_DSN'), getenv('JLMS_TEST_USER'), getenv('JLMS_TEST_PASSWORD'), [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
    $fixtureDb->exec("UPDATE joomla_extensions SET enabled=1 WHERE type='plugin' AND folder='jlmsvideo'");
    $fixtureDb->exec(("UPDATE joomla_extensions SET "
        . "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.mail_to_user',0) "
        . "WHERE type='plugin' AND folder='user' AND element='joomla'"));
    unset($fixtureDb);
}

// Simulate the web request context required by AdministratorApplication in a CLI smoke test.
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/administrator/index.php?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = '/administrator/index.php';
$_SERVER['PHP_SELF'] = '/administrator/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/administrator/index.php';

require_once __DIR__ . '/helpers/materials-fixture.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/materials-fixture.bootstrap-defines-02.php';

use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Jlms\Contracts\Event\RegisterVideoProvidersEvent;
use Jlms\Contracts\Video\VideoProviderRegistry;

$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')
    ->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')
    ->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->loadLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)
    ->createLanguage('en-GB', false));
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException('Test Joomla operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();



$mode = $argv[2] ?? '';
if ($mode === 'storage-mode') {
    $managed = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
        static fn(): \Joomla\Registry\Registry => new \Joomla\Registry\Registry()
    );
    $external = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
        static fn(): \Joomla\Registry\Registry => new \Joomla\Registry\Registry([
            'material_storage_root' => dirname($root) . '/private-materials',
        ])
    );
    $plain = (object) ['storage' => 'local', 'storage_key' => str_repeat('a', 64) . '.blob'];
    $guarded = (object) ['storage' => 'local', 'storage_key' => str_repeat('b', 64) . '.php'];
    if ($managed->remove($plain) || $external->remove($guarded)) {
        throw new \RuntimeException('LES-03 storage mode mismatch must not acknowledge deletion.');
    }
    echo 'storage mode passed' . PHP_EOL;
    exit(0);
}
if ($mode === 'set-lesson-kind') {
    $fixturePath = dirname($root) . '/materials-fixture.json';
    $fixture = json_decode(
        file_get_contents($fixturePath),
        true,
        16,
        JSON_THROW_ON_ERROR
    );
    $kind = (string) ($argv[3] ?? '');
    $preview = $argv[4] ?? null;
    if (!in_array($kind, ['text', 'document'], true) || ($preview !== null && !in_array($preview, ['0', '1'], true))) {
        throw new \RuntimeException('Invalid lesson fixture kind or preview flag');
    }
    $lessonId = (int) $fixture['lesson_id'];
    if ($lessonId < 1) {
        throw new \RuntimeException('Test lesson missing');
    }
    $lesson = $db->setQuery(
        'SELECT l.module_id, l.title, l.required, l.body, l.kind, l.preview, l.revision AS lesson_revision, '
        . 'l.course_version_id, v.course_id, v.revision '
        . 'FROM #__jlms_lessons AS l INNER JOIN #__jlms_course_versions AS v ON v.id = l.course_version_id '
        . 'WHERE l.id = ' . $lessonId
    )->loadObject();
    if (!$lesson || (int) $lesson->course_id !== (int) $fixture['course_id']) {
        throw new \RuntimeException('Test lesson missing');
    }
    $publicPreview = $preview ?? (string) $lesson->preview;
    if ($lesson->kind === $kind && (string) $lesson->preview === $publicPreview) {
        echo 'lesson fixture unchanged';
        exit(0);
    }
    $curriculum = $component->getCurriculumService();
    $versionRevision = (int) $lesson->revision;
    if ($publicPreview === '1') {
        $curriculum->saveTeachingRules($app->getIdentity(), [
            'course_id' => (int) $lesson->course_id,
            'version_id' => (int) $lesson->course_version_id,
            'expected_version_revision' => $versionRevision,
            'public_previews' => '1',
        ]);
        $versionRevision = (int) $db->setQuery(
            'SELECT revision FROM #__jlms_course_versions WHERE id = ' . (int) $lesson->course_version_id
        )->loadResult();
    }
    $curriculum->saveLesson($app->getIdentity(), [
        'course_id' => (int) $lesson->course_id,
        'version_id' => (int) $lesson->course_version_id,
        'expected_version_revision' => $versionRevision,
        'id' => $lessonId,
        'revision' => (int) $lesson->lesson_revision,
        'module_id' => (int) $lesson->module_id,
        'title' => (string) $lesson->title,
        'kind' => $kind,
        'required' => (string) $lesson->required,
        'body' => (string) $lesson->body,
        'public_preview' => $publicPreview,
    ]);
    echo 'lesson fixture updated';
    exit(0);
}
if ($mode === 'publish-material-fixture') {
    $fixturePath = dirname($root) . '/materials-fixture.json';
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $courseId = (int) $fixture['course_id'];
    $versionId = (int) ($argv[3] ?? $fixture['version_id']);
    $publication = $component->getPublicationService();
    $actor = $app->getIdentity();
    $revision = static function (string $table, int $id) use ($db): int {
        return (int) $db->setQuery('SELECT revision FROM #__jlms_' . $table . ' WHERE id=' . $id)->loadResult();
    };
    $selectTransition = static function (array $choices, string $action): ?object {
        foreach ($choices as $choice) {
            $options = new \Joomla\Registry\Registry($choice->options);
            $state = (string) $options->get('publishing');
            $resolvedAction = (string) $options->get('jlms_action', $state === '1' ? 'publish' : 'unpublish');
            if ($resolvedAction === $action && ($action !== 'publish' || $state === '1')) {
                return $choice;
            }
        }
        return null;
    };
    $transition = $selectTransition($publication->transitions($actor, $courseId, $versionId), 'publish');
    if (!$transition) {
        $review = $selectTransition($publication->transitions($actor, $courseId, $versionId), 'review');
        if (!$review) {
            throw new \RuntimeException('No workflow transition can publish the materials fixture.');
        }
        $publication->transition(
            $actor,
            $courseId,
            $versionId,
            $revision('courses', $courseId),
            $revision('course_versions', $versionId),
            (int) $review->id
        );
        $transition = $selectTransition($publication->transitions($actor, $courseId, $versionId), 'publish');
    }
    if (!$transition) {
        throw new \RuntimeException('Materials fixture has no publish transition.');
    }
    $fingerprint = isset($argv[3])
        ? $publication->updateImpact($actor, $courseId, $versionId, (int) $transition->id)['fingerprint']
        : null;
    $publication->transition(
        $actor,
        $courseId,
        $versionId,
        $revision('courses', $courseId),
        $revision('course_versions', $versionId),
        (int) $transition->id,
        $fingerprint
    );
    $status = (string) $db->setQuery(
        'SELECT status FROM #__jlms_course_versions WHERE id=' . $versionId
    )->loadResult();
    if ($status !== 'published') {
        throw new \RuntimeException('Materials fixture publication did not freeze the version.');
    }
    echo 'materials fixture published';
    exit(0);
}
if ($mode === 'configure') {
    $changes = json_decode($argv[3] ?? '{}', true, 8, JSON_THROW_ON_ERROR);
    $allowed = ['material_storage_root', 'material_max_mib', 'material_scan_required',
         'material_clamd_socket', 'material_php_delivery', 'material_orphan_retention_hours'];
    if (array_diff(array_keys($changes), $allowed)) {
        throw new \RuntimeException('Unexpected fixture configuration');
    }
    $row = $db->setQuery(("SELECT extension_id, params FROM #__extensions WHERE "
        . "type='component' AND element='com_jlms'"))->loadObject();
    $row->params = json_encode(array_replace(json_decode($row->params ?: '{}', true), $changes), JSON_THROW_ON_ERROR);
    $db->updateObject('#__extensions', $row, 'extension_id');
    echo "configured\n";
    exit(0);
}
$fixturePath = dirname($root) . '/materials-fixture.json';
if ($mode === 'denied') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    try {
        $component->getMaterialService()->administration(new \Joomla\CMS\User\User((int)$fixture[
            'http_user_id']), (int)$fixture['course_id'], (int)$fixture['version_id']);
    } catch (\RuntimeException $error) {
        if ($error->getCode() === 403) {
            echo 'material ACL passed';
            exit(0);
        }
        throw $error;
    }
    throw new \RuntimeException('Material-specific ACL bypassed');
}
if ($mode === 'retained') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $course = $db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id='
        . (int) $fixture['course_id'])->loadObject();
    $count = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_attachments WHERE course_version_id='
        . (int) $course->current_version_id)->loadResult();
    if ($count < 2) {
        throw new \RuntimeException('Package update lost materials');
    }
    $firstId = (int)$db->setQuery('SELECT id FROM #__jlms_attachments WHERE course_version_id=' . (int)$course
        ->current_version_id . ' ORDER BY id LIMIT 1')->loadResult();
    $download = $component->getMaterialService()->adminDownload($app
        ->getIdentity(), (int)$fixture['course_id'], (int)$course->current_version_id, $firstId);
    fclose($download['handle']);
    echo json_encode(['materials_upgrade' => 'passed','attachments' => $count], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(0);
}
if ($mode === 'cleanup') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $params = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
    $rootPath = (string) $params->get('material_storage_root', '');
    if ($rootPath === '' || !is_dir($rootPath)) {
        throw new \RuntimeException('Private material storage is not configured.');
    }
    $now = gmdate('Y-m-d H:i:s');
    $createOrphan = static function (int $ageHours) use ($db, $rootPath, $userId, $now): array {
        $key = bin2hex(random_bytes(32)) . '.blob';
        $blob = $rootPath . DIRECTORY_SEPARATOR . $key;
        if (file_put_contents($blob, 'orphan-fixture-' . $ageHours) === false) {
            throw new \RuntimeException('Could not create private cleanup fixture.');
        }
        chmod($blob, 0600);
        $asset = (object)['storage' => 'local','storage_key' => $key,'sha256'
            => hash_file('sha256', $blob),'byte_size' => filesize($blob),
            'mime_type' => 'text/plain','original_name' => 'orphan.txt','asset_revision' => 1,'status'
                => 'ready','scan_json' => '{}',
            'created_by' => $userId,'created_at' => gmdate('Y-m-d H:i:s', time() - (
                $ageHours * 3600)),'modified_by' => $userId,'modified_at' => $now];
        $db->insertObject('#__jlms_assets', $asset, 'id');
        return [(int)$asset->id,$blob];
    };
    // Age actual referenced assets beyond the retention threshold: historical
    // references, rather than a recent creation date, must protect them.
    $referenced = $db->setQuery(
        'SELECT DISTINCT f.id, f.storage_key, f.created_at FROM #__jlms_assets AS f '
        . 'JOIN #__jlms_attachments AS a ON a.asset_id = f.id WHERE a.course_version_id='
        . (int) $fixture['version_id'] . " AND f.storage = 'local'"
    )->loadObjectList();
    if (!$referenced) {
        throw new \RuntimeException('Expected referenced material assets in cleanup fixture');
    }
    foreach ($referenced as $asset) {
        $aged = (object) [
            'id' => (int) $asset->id,
            'created_at' => gmdate('Y-m-d H:i:s', time() - 96 * 3600),
        ];
        $db->updateObject('#__jlms_assets', $aged, 'id');
    }
    [$expiredId,$expiredBlob] = $createOrphan(96);
    [$retainedId,$retainedBlob] = $createOrphan(30);
    $app->bootComponent('com_scheduler');
    $options = \Joomla\Component\Scheduler\Administrator\Helper\SchedulerHelper::getTaskOptions();
    $option = $options->findOption('jlms.materials.cleanup');
    if ($option === null) {
        throw new \RuntimeException('Native scheduler does not expose the material cleanup routine.');
    }
    $record = (object)['id' => 0,'type' => 'jlms.materials.cleanup','params' => '{"limit":100}','taskOption'
        => $option];
    $task = new \Joomla\Component\Scheduler\Administrator\Task\Task($record);
    $event = new \Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent('onExecuteTask', ['subject'
        => $task,'params' => (object)['limit' => 100]]);
    $app->getDispatcher()->dispatch('onExecuteTask', $event);
    $expiredRemaining = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_assets WHERE id=' . $expiredId)->loadResult();
    $retainedRemaining = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_assets WHERE id=' . $retainedId)
        ->loadResult();
    $attached = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_attachments WHERE course_version_id='
        . (int)$fixture['version_id'])->loadResult();
    if (
        ($event->getResultSnapshot()['status'] ?? null) !== \Joomla\Component\Scheduler\Administrator\Task\Status::OK
        || $expiredRemaining !== 0 || $retainedRemaining !== 1 || is_file($expiredBlob)
            || !is_file($retainedBlob) || $attached < 1
    ) {
        throw new \RuntimeException(('Scheduled cleanup must apply the configured retention window to '
            . 'unreferenced assets.'));
    }
    // CORE-19: an obstructed blob must survive a failed run and be safely retried.
    [$retryId, $retryBlob] = $createOrphan(96);
    $retryBytes = file_get_contents($retryBlob);
    if (!unlink($retryBlob) || !mkdir($retryBlob, 0700)) {
        throw new \RuntimeException('Could not simulate a blocked cleanup target.');
    }
    $runCleanup = static function () use ($app, $option): int {
        // Joomla's Task constructor decodes params in place; build a fresh record on every run.
        $record = (object) [
            'id' => 0,
            'type' => 'jlms.materials.cleanup',
            'params' => '{"limit":100}',
            'taskOption' => $option,
        ];
        $task = new \Joomla\Component\Scheduler\Administrator\Task\Task($record);
        $event = new \Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent(
            'onExecuteTask',
            ['subject' => $task, 'params' => (object) ['limit' => 100]]
        );
        $app->getDispatcher()->dispatch('onExecuteTask', $event);
        return (int) ($event->getResultSnapshot()['status'] ?? -1);
    };
    $exists = static function (int $id) use ($db): bool {
        return (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_assets WHERE id=' . $id)->loadResult() === 1;
    };
    try {
        if (
            $runCleanup() !== \Joomla\Component\Scheduler\Administrator\Task\Status::KNOCKOUT
            || !$exists($retryId) || !is_dir($retryBlob)
        ) {
            throw new \RuntimeException('CORE-19: failed cleanup must preserve the record and target.');
        }
    } finally {
        if (!rmdir($retryBlob) || file_put_contents($retryBlob, $retryBytes) === false) {
            throw new \RuntimeException('Could not restore the blocked fixture.');
        }
    }
    if (
        $runCleanup() !== \Joomla\Component\Scheduler\Administrator\Task\Status::OK
        || $exists($retryId) || file_exists($retryBlob)
        || $runCleanup() !== \Joomla\Component\Scheduler\Administrator\Task\Status::OK
        || !$exists($retainedId) || !is_file($retainedBlob)
        || (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_attachments WHERE course_version_id='
            . (int) $fixture['version_id'])->loadResult() !== $attached
    ) {
        throw new \RuntimeException('CORE-19: cleanup retry and replay must preserve retained and attached assets.');
    }
    foreach ($referenced as $asset) {
        if (!$exists((int) $asset->id) || !is_file($rootPath . DIRECTORY_SEPARATOR . $asset->storage_key)) {
            throw new \RuntimeException('MAT-06: aged referenced assets must survive scheduled cleanup and replay');
        }
        $original = (object) ['id' => (int) $asset->id, 'created_at' => $asset->created_at];
        $db->updateObject('#__jlms_assets', $original, 'id');
    }
    $db->setQuery('DELETE FROM #__jlms_assets WHERE id=' . $retainedId)->execute();
    @unlink($retainedBlob);
    echo "material cleanup passed\n";
    exit(0);
}
if ($mode === 'hidden') {
    $courseId = (int) ($argv[3] ?? 0);
    if ($courseId < 1) {
        throw new \RuntimeException('Course id required.');
    }
    $db->setQuery('UPDATE #__jlms_courses SET state = 0 WHERE id = ' . $courseId)->execute();
    echo "course hidden\n";
    exit(0);
}
if ($mode === 'pagination-draft') {
    // This disposable fixture creates list volumes directly; real HTTP uploads
    // and version publication are exercised separately in materials-http.py.
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $courseId = (int) $fixture['course_id'];
    $currentId = (int) $fixture['version_id'];
    $revision = (int) $db->setQuery('SELECT revision FROM #__jlms_courses WHERE id=' . $courseId)->loadResult();
    $actor = $app->getIdentity();
    $draft = $component->getCurriculumService()->createDraft($actor, $courseId, $revision);
    $lesson = (int) $db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id=' . $draft)->loadResult();
    $copied = $db->setQuery('SELECT id, title, preview, lesson_id FROM #__jlms_attachments WHERE course_version_id='
        . $draft)->loadAssocList('title');
    $sample = $copied['Public sample'];
    $lessonSample = $copied['Lesson public sample'];
    if (
        (int) $sample['preview'] !== 1 || (int) $lessonSample['preview'] !== 1
        || (int) $lessonSample['lesson_id'] !== $lesson || $lesson === (int) $fixture['lesson_id']
        || (int) $copied['Course handout']['preview'] !== 0
    ) {
        throw new \RuntimeException('Draft copy must preserve independent preview flags and remap lesson ownership');
    }
    $materials = $component->getMaterialService();
    if (
        $materials->publicPreviewList($courseId, $draft)['total'] !== 0
        || $materials->publicLessonPreviewList($courseId, $draft, $lesson)['total'] !== 0
        || $materials->publicPreviewList($courseId, $currentId)['total'] < 1
    ) {
        throw new \RuntimeException('Draft preview flags must not expose the new version before publication');
    }
    $storage = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
        static fn(): \Joomla\Registry\Registry => \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
    );
    $now = gmdate('Y-m-d H:i:s');
    $source = tempnam(dirname($root), 'mat-page-');
    if ($source === false) {
        throw new \RuntimeException('Cannot create pagination fixture');
    }
    try {
        $ordering = 100;
        foreach (['course' => [null, 0], 'lesson' => [$lesson, 0], 'public' => [$lesson, 1]] as $group => $scope) {
            for ($i = 1; $i <= 20; $i++) {
                $title = sprintf('MAT %s page %02d', $group, $i);
                file_put_contents($source, $title . PHP_EOL);
                $staged = $storage->stage($source, 'pagination.txt');
                $asset = (object) ($staged + $storage->scan((object) $staged) + [
                    'asset_revision' => 1, 'created_by' => (int) $actor->id, 'modified_by' => (int) $actor->id,
                    'created_at' => $now, 'modified_at' => $now,
                ]);
                $db->insertObject('#__jlms_assets', $asset, 'id');
                $link = (object) [
                    'course_version_id' => $draft, 'lesson_id' => $scope[0], 'asset_id' => (int) $asset->id,
                    'title' => $title, 'description' => '', 'ordering' => $ordering++, 'state' => 1,
                    'preview' => $scope[1], 'revision' => 1, 'created_by' => (int) $actor->id,
                    'modified_by' => (int) $actor->id, 'created_at' => $now, 'modified_at' => $now,
                ];
                $db->insertObject('#__jlms_attachments', $link, 'id');
            }
        }
    } finally {
        unlink($source);
    }
    echo json_encode([
        'version' => $draft, 'lesson' => $lesson, 'sample' => (int) $sample['id'],
        'lesson_sample' => (int) $lessonSample['id'],
    ], JSON_THROW_ON_ERROR);
    exit(0);
}
if ($mode === 'preview-scope') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $materials = $component->getMaterialService();
    $courseId = (int) $fixture['course_id'];
    $versionId = (int) $fixture['version_id'];
    $lessonId = (int) $fixture['lesson_id'];
    $valid = $materials->publicLessonPreviewList($courseId, $versionId, $lessonId);
    $foreign = $materials->publicLessonPreviewList((int) $fixture['foreign_course_id'], $versionId, $lessonId);
    if ($valid['total'] < 1 || $foreign['total'] !== 0 || $foreign['items'] !== []) {
        throw new \RuntimeException('EDGE-02 lesson preview list must enforce the current course/version scope');
    }
    echo "preview scope passed\n";
    exit(0);
}
if ($mode === 'learner-material-snapshot') {
    $id = (int) ($argv[3] ?? 0);
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $enrollment = $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE id=' . $id)->loadAssoc();
    if (!$enrollment || (int) $enrollment['user_id'] !== (int) $fixture['http_user_id']) {
        throw new \RuntimeException('Material snapshot requires the disposable learner enrollment');
    }
    $progress = $db->setQuery('SELECT * FROM #__jlms_lesson_progress WHERE enrollment_id='
        . $id . ' ORDER BY lesson_id')->loadAssocList();
    $sessions = $db->setQuery('SELECT * FROM #__jlms_progress_sessions WHERE enrollment_id='
        . $id . ' ORDER BY id')->loadAssocList();
    echo json_encode([$enrollment, $progress, $sessions], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(0);
}
if ($mode === 'inspect') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $rows = $db->setQuery(('SELECT a.id, a.title, a.lesson_id, a.preview, a.asset_id, a.description, a.ordering, '
        . 'a.state, a.publish_up, a.publish_down, a.revision, '
        . 'f.status, f.storage_key, f.sha256, f.scan_json FROM '
        . '#__jlms_attachments AS a JOIN #__jlms_assets AS f ON '
        . 'f.id=a.asset_id WHERE a.course_version_id=') . (int)$fixture['version_id'] . ' ORDER BY a.id')
            ->loadAssocList();
    $version = $db->setQuery('SELECT status, revision, structure_hash FROM #__jlms_course_versions WHERE id='
        . (int)$fixture['version_id'])->loadAssoc();
    $foreign = $db->setQuery('SELECT id FROM #__jlms_attachments WHERE course_version_id='
        . (int)$fixture['foreign_version_id'])->loadAssocList();
    echo json_encode(['files' => $rows,'version' => $version,'foreign_files' => $foreign], JSON_THROW_ON_ERROR)
        . PHP_EOL;
    exit(0);
}
$learningFixture = json_decode(file_get_contents(dirname($root)
    . '/learning-fixture.json'), true, 16, JSON_THROW_ON_ERROR);
$actor = $app->getIdentity();
$author = $component->getCurriculumService();
$catid = (int)$db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
$level = (int)$db->setQuery('SELECT content_access FROM #__jlms_courses WHERE id='
    . (int)$learningFixture['course_id'])->loadResult();
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$fixture = [];
foreach (['materials-fixture','materials-foreign'] as $alias) {
    if (
        !$model->save(['id' => 0,'revision' => 1,'title' => $alias,'alias' => $alias,'catid'
            => $catid,'language' => '*',
        'catalog_access' => 1,'content_access' => $level,'enrollment_mode' => 'auto','presentation_description'
            => '<p>Course presentation for the publication fixture.</p>', 'summary' => 'Protected materials fixture'])
    ) {
        throw new \RuntimeException($model->getError());
    }
    $courseId = (int)$model->getState('course.id');
    $versionId = $author->createDraft($actor, $courseId, 1);
    $module = $author->saveModule($actor, ['course_id' => $courseId,'version_id'
        => $versionId,'expected_version_revision' => 1,'id' => 0,'title' => 'Materials chapter']);
    $lesson = $author->saveLesson($actor, ['course_id' => $courseId,'version_id'
        => $versionId,'expected_version_revision' => 2,'id' => 0,'module_id' => $module,
        'title' => 'Materials text','kind' => 'text','required' => '1','body' => '<p>PROTECTED_MATERIAL_LESSON</p>']);
    $component->getMaterialService()->administration($actor, $courseId, $versionId);
    if ($alias === 'materials-fixture') {
        $fixture = ['course_id' => $courseId,'version_id' => $versionId,'lesson_id' => $lesson];
    } else {
        $fixture['foreign_course_id'] = $courseId;
        $fixture['foreign_version_id'] = $versionId;
    }
}
$fixture['http_user_id'] = $learningFixture['http_user_id'];
$fixture['group_id'] = $learningFixture['group_id'];
file_put_contents($fixturePath, json_encode($fixture, JSON_THROW_ON_ERROR));
echo "materials prepared\n";
