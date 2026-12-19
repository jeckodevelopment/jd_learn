<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-curriculum.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required.');
}
// Set fixture plugin state before Joomla caches its enabled-plugin list.
// The retained-data mode must not alter state, so it can detect upgrade regressions.
if (($argv[2] ?? '') !== 'retained') {
    $fixtureDb = new \PDO(
        getenv('JLMS_TEST_DSN'),
        getenv('JLMS_TEST_USER'),
        getenv('JLMS_TEST_PASSWORD'),
        [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
    );
    $fixtureDb->exec("UPDATE joomla_extensions SET enabled=1 WHERE type='plugin' AND folder='jlmsvideo'");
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

require_once __DIR__ . '/helpers/joomla-curriculum.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-curriculum.bootstrap-defines-02.php';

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
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException('Test Joomla operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();

$service = $component->getCurriculumService();
$actor = $app->getIdentity();
$catid = (int) $db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$data = ['id' => 0,'title' => 'Curriculum fixture','alias' => 'curriculum-test','catid' => $catid,'language' => '*',
    'catalog_access' => 1,'content_access' => 2,'enrollment_mode' => 'auto','summary' => 'Fixture','revision' => 1];
if (!$model->save($data)) {
    throw new \RuntimeException('Curriculum fixture course failed: ' . $model->getError());
}
$course = (int) $model->getState('course.id');
$version = $service->createDraft($actor, $course, 1);
$checks = 0;





curriculumExpect(
    $service->createDraft($actor, $course, 1) === $version,
    'repeat draft start must reuse existing draft'
);
$stale = scopeInput();
$module = $service->saveModule($actor, scopeInput() + ['id' => 0,'title' => 'First module','status' => 'published']);
$second = $service->saveModule($actor, scopeInput() + ['id' => 0,'title' => 'Second module']);
curriculumDenied(fn () => $service->saveModule($actor, $stale + ['id' => $module,'revision' => 1,'title'
    => 'Stale overwrite']), 'stale aggregate revision rejected');
$anonymous = new \Joomla\CMS\User\User();
curriculumDenied(fn () => $service->outline($anonymous, $course), 'anonymous cannot read draft');
curriculumDenied(fn () => $service->saveModule($anonymous, scopeInput() + ['id' => 0,'title'
    => 'No access']), 'anonymous cannot mutate draft');
$service->saveTeachingRules($actor, scopeInput() + ['mode' => 'learning','sequence_mode'
    => 'free','video_threshold' => '90','public_previews' => '1']);
$unsafeLessonBody = '<p>First lesson <strong>Safe text</strong></p>'
    . '<script>TEST_LES_SECRET</script><iframe src="https://example.invalid/embed"></iframe>'
    . '<img src="https://example.invalid/tracker" onerror="alert(1)">'
    . '<a href="https://example.invalid/open">Safe link</a>'
    . '<a href="https://example.invalid/?apiKey=TEST_CREDENTIAL">Secret link</a>';
$allowedRichBody = \Jlms\Component\Jlms\Administrator\Application\CoursePresentation::html($unsafeLessonBody);
curriculumExpect(
    str_contains($allowedRichBody, '<strong>Safe text</strong>')
    && str_contains($allowedRichBody, 'href="https://example.invalid/open"')
    && !preg_match('/<script|<iframe|<img|onerror=|javascript:/i', $allowedRichBody)
    && !str_contains($allowedRichBody, 'TEST_CREDENTIAL')
    && substr_count($allowedRichBody, 'href=') === 1,
    'LES-02 JD Learn allowlist preserves safe markup and strips dangerous embeds and URLs'
);
$firstLesson = $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $module,'title'
    => 'Text introduction',
    'kind' => 'text','required' => '1','body' => $unsafeLessonBody,'preview' => 1,'public_preview'
        => '1','completion_rule' => 'forged','release_after_days' => '2']);
$row = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE id=' . $firstLesson)->loadObject();
curriculumExpect($row->completion_rule === 'manual' && (int)$row
    ->preview === 1, 'explicit text preview is saved while derived completion rules ignore mass assignment');
curriculumExpect((int)$row->release_after_days === 2, 'relative lesson release is validated and persisted');
curriculumExpect(
    str_contains($row->body, 'First lesson') && str_contains($row->body, 'Safe text')
    && !preg_match('/<script|<iframe|<img|onerror=|javascript:|TEST_CREDENTIAL/i', $row->body),
    'LES-02 native Joomla editor policy may reduce markup to text but cannot retain active HTML'
);
curriculumExpect(
    !str_contains($row->body, 'TEST_CREDENTIAL') && str_contains($row->body, 'Secret link'),
    'LES-02 lesson storage cannot persist credential-bearing outbound URLs'
);
$video = $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $module,'title'
    => 'Video draft','kind' => 'video',
    'required' => '0','body' => '','provider_key' => 'youtube',
    'video_alternative_lesson_id' => $firstLesson,
    'source_reference' => 'https://youtu.be/dQw4w9WgXcQ']);
$row = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE id=' . $video)->loadObject();
$source = json_decode($row->source_json, true, 32, JSON_THROW_ON_ERROR);
curriculumExpect($source['reference'] === 'dQw4w9WgXcQ' && $row->completion_rule === 'video_coverage'
    && (int)$row->required === 0, 'video normalised and optional flag retained');
$videoParams = json_decode((string) $row->params_json, true, 16, JSON_THROW_ON_ERROR);
curriculumExpect(
    ($videoParams['video_alternative_lesson_id'] ?? 0) === $firstLesson,
    'SCR-08: explicit lesson alternative persists in the native draft video parameters'
);
$priorAlternativeRevision = versionRevision();
curriculumDenied(fn() => $service->saveLesson($actor, scopeInput() + [
    'id' => 0, 'module_id' => $module, 'title' => 'Forged other-kind alternative',
    'kind' => 'text', 'body' => '<p>wrong kind</p>', 'required' => '0',
    'video_alternative_lesson_id' => $firstLesson
]), 'SCR-08: non-video kind cannot accept a forged video alternative');
curriculumExpect(
    versionRevision() === $priorAlternativeRevision,
    'SCR-08: invalid alternative leaves the teaching version revision unchanged'
);
curriculumDenied(fn() => $service->saveLesson($actor, scopeInput() + [
    'id' => $video, 'revision' => recordRevision('lessons', $video), 'module_id' => $module,
    'title' => 'Video draft', 'kind' => 'video', 'required' => '0', 'body' => '',
    'provider_key' => 'youtube', 'source_reference' => 'https://youtu.be/dQw4w9WgXcQ',
    'video_alternative_lesson_id' => $video
]), 'SCR-08: a video cannot designate itself as an alternative');

$videoPreviewRejected = false;
try {
    $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $module,'title'
        => 'Video preview','kind' => 'video',
        'required' => '0','body' => '','public_preview' => '1','provider_key' => 'youtube','source_reference'
            => 'https://youtu.be/dQw4w9WgXcQ']);
} catch (\DomainException $error) {
    $videoPreviewRejected = $error->getMessage() === 'COM_JLMS_INVALID_INPUT';
}
curriculumExpect($videoPreviewRejected, 'public preview is limited to text lessons');
$before = versionRevision();
curriculumDenied(fn () => $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $module,'title'
    => 'Invalid video','kind' => 'video',
    'required' => '1','body' => '','provider_key' => 'youtube','source_reference'
        => 'https://127.0.0.1/private']), 'unsafe source rejected');
curriculumExpect(versionRevision() === $before, 'failed validation does not mutate aggregate');
$service->reorder($actor, 'module', scopeInput() + ['id' => $second,'direction' => 'up']);
$outline = $service->outline($actor, $course, $version);
curriculumExpect((int)$outline['modules'][0]->id === $second, 'module ordering persisted');
$service->reorder($actor, 'lesson', scopeInput() + ['id' => $video,'direction' => 'up']);
$outline = $service->outline($actor, $course, $version);
curriculumExpect((int)$outline['lessons'][0]->id === $video, 'lesson ordering persisted');
curriculumExpect(
    !property_exists($outline['lessons'][0], 'source_json'),
    'ordinary outline keeps the video source out of its projection'
);
$publicationOutline = $service->outline($actor, $course, $version, withDraftPublicationSources: true);
$editorVideo = $publicationOutline['lessons'][0];
$editorSource = json_decode($editorVideo->source_json, true, 16, JSON_THROW_ON_ERROR);
curriculumExpect(
    (int) $editorVideo->id === $video
    && $editorVideo->completion_rule === 'video_coverage'
    && $editorSource['reference'] === 'dQw4w9WgXcQ',
    'draft editor preflight sees the configured source and actual completion rule'
);

$document = $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $module,'title'
    => 'Document lesson','kind' => 'document','required' => '1','body' => '<p>Read the attached document</p>']);
$documentRow = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE id=' . $document)->loadObject();
curriculumExpect($documentRow->kind === 'document' && $documentRow->completion_rule === 'manual' && $documentRow
    ->provider_key === null, 'document lessons use manual completion and no video source');
curriculumDenied(fn () => $service->deleteItem($actor, 'module', scopeInput() + ['id' => $module,'revision'
    => recordRevision('modules', $module),'confirmation' => '1']), 'non-empty module cannot be removed');
$service->saveModule($actor, scopeInput() + ['id' => $second,'revision'
    => recordRevision('modules', $second),'title' => 'Updated module']);
$secondRevision = recordRevision('modules', $second);
curriculumDenied(fn () => $service->saveModule($actor, scopeInput() + ['id' => $second,'revision'
    => $secondRevision - 1,'title' => 'Old module revision']), 'stale item revision rejected');
// Cross-parent IDs must fail even for an actor who can manage both courses.
$data['alias'] = 'curriculum-foreign';
$data['title'] = 'Foreign course';
if (!$model->save($data)) {
    throw new \RuntimeException('Foreign fixture failed');
}
$foreignCourse = (int)$model->getState('course.id');
$foreignVersion = $service->createDraft($actor, $foreignCourse, 1);
$foreignModule = $service->saveModule($actor, ['course_id' => $foreignCourse,'version_id' => $foreignVersion,
    'expected_version_revision' => 1,'id' => 0,'title' => 'Foreign module']);
$foreignAlternative = $service->saveLesson($actor, [
    'course_id' => $foreignCourse, 'version_id' => $foreignVersion,
    'expected_version_revision' => recordRevision('course_versions', $foreignVersion),
    'id' => 0, 'module_id' => $foreignModule, 'title' => 'Foreign local lesson',
    'kind' => 'text', 'body' => '<p>Must remain private to its version.</p>', 'required' => '0'
]);
curriculumDenied(fn() => $service->saveLesson($actor, scopeInput() + [
    'id' => $video, 'revision' => recordRevision('lessons', $video), 'module_id' => $module,
    'title' => 'Video draft', 'kind' => 'video', 'required' => '0', 'body' => '',
    'provider_key' => 'youtube', 'source_reference' => 'https://youtu.be/dQw4w9WgXcQ',
    'video_alternative_lesson_id' => $foreignAlternative
]), 'SCR-08: cross-version alternative is rejected before any draft mutation');
curriculumDenied(fn () => $service->saveLesson($actor, scopeInput() + ['id' => 0,'module_id' => $foreignModule,
    'title' => 'Wrong parent','kind' => 'text','required' => '1','body' => 'not allowed']), 'foreign module rejected');
curriculumDenied(
    fn () => $service->outline($actor, $course, $foreignVersion),
    'foreign teaching version is not disclosed through another course'
);
$db->setQuery("UPDATE #__jlms_course_versions SET status='published' WHERE id=" . $version)->execute();
curriculumDenied(fn () => $service->saveModule($actor, scopeInput() + ['id' => $module,'revision'
    => recordRevision(
        'modules',
        $module
    ),'title' => 'Change published history']), 'published teaching history immutable');
$db->setQuery("UPDATE #__jlms_course_versions SET status='draft' WHERE id=" . $version)->execute();
$dependentInput = scopeInput() + [
    'id' => 0, 'module_id' => $module, 'title' => 'Draft dependent',
    'kind' => 'text', 'required' => '0', 'body' => '<p>Draft only.</p>',
    'required_lesson_ids' => [$firstLesson],
];
$dependent = $service->saveLesson($actor, $dependentInput);
$outgoingQuery = 'SELECT COUNT(*) FROM #__jlms_prerequisites WHERE lesson_id=' . $dependent;
$prerequisiteQuery = $outgoingQuery . ' AND required_lesson_id=' . $firstLesson;
curriculumExpect((int) $db->setQuery($prerequisiteQuery)->loadResult() === 1, 'draft prerequisite exists');
$prerequisiteDelete = scopeInput() + [
    'id' => $firstLesson, 'revision' => recordRevision('lessons', $firstLesson), 'confirmation' => '1',
];
curriculumDenied(
    fn () => $service->deleteItem($actor, 'lesson', $prerequisiteDelete),
    'a prerequisite referenced by another draft lesson cannot be removed'
);
$dependentDelete = scopeInput() + [
    'id' => $dependent, 'revision' => recordRevision('lessons', $dependent), 'confirmation' => '1',
];
$service->deleteItem($actor, 'lesson', $dependentDelete);
curriculumExpect(!(int) $db->setQuery($outgoingQuery)->loadResult(), 'outgoing prerequisite removed');
$prerequisiteLessonQuery = 'SELECT COUNT(*) FROM #__jlms_lessons WHERE id=' . $firstLesson;
curriculumExpect((int) $db->setQuery($prerequisiteLessonQuery)->loadResult() === 1, 'prerequisite lesson remains');
$service->deleteItem($actor, 'lesson', scopeInput() + ['id' => $firstLesson,'revision'
    => recordRevision('lessons', $firstLesson),'confirmation' => '1']);
curriculumExpect(!(int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_lessons WHERE id=' . $firstLesson)
    ->loadResult(), 'draft lesson deleted');
$service->deleteItem($actor, 'module', scopeInput() + ['id' => $second,'revision'
    => recordRevision('modules', $second),'confirmation' => '1']);
curriculumExpect(!(int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_modules WHERE id=' . $second)
    ->loadResult(), 'empty draft module deleted');
$app->getInput()->set('id', $course);
$app->getInput()->set('version_id', null);
$curriculumModel = $factory->createModel('Curriculum', 'Administrator', ['ignore_request' => true]);
curriculumExpect((int)$curriculumModel->getOutline()['version']
    ->id === $version, 'latest draft resolves when version_id is omitted');
curriculumExpect((bool)$curriculumModel->getForm([], false) && (bool)$curriculumModel
    ->getLessonForm(), 'native curriculum forms load');
$outline = $service->outline($actor, $course, $version);
curriculumExpect(
    count($outline['modules']) === 1 && count($outline['lessons']) === 2,
    'final outline remains coherent with the document lesson'
);
// Rendering is tested over HTTP, where Joomla initialises its document and toolbar.
echo json_encode(['curriculum_checks' => $checks,'status' => 'passed','course_id' => $course,'version_id'
    => $version], JSON_THROW_ON_ERROR) . PHP_EOL;
