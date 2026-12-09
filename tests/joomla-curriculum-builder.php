<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-curriculum-builder.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required.');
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

require_once __DIR__ . '/helpers/joomla-curriculum-builder.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-curriculum-builder.bootstrap-defines-02.php';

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
$operator = $container->get(UserFactoryInterface::class)->loadUserById($userId);
$app->loadIdentity($operator);
// ComponentHelper::filterText reads the native session user via Factory::getUser().
// A CLI fixture must establish both parts of a web login, otherwise the HTML
// policy is evaluated for Public while MVC authorisation uses the operator.
$app->getSession()->set('user', $operator);
if ((int) Factory::getUser()->id !== (int) $app->getIdentity()->id) {
    throw new \RuntimeException('Fixture session and application identities must match.');
}
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();


$service = $component->getCurriculumService();
$actor = $app->getIdentity();
$checks = 0;





$file = dirname($root) . '/curriculum-builder-fixture.json';
$mode = $argv[2] ?? '';
if (in_array($mode, ['checkpoint','retained','state'], true)) {
    $f = json_decode(file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
    $snapshot = builderSnapshot($f['course'], $f['version']);
    if ($mode === 'state') {
        echo json_encode($snapshot, JSON_THROW_ON_ERROR);
        return;
    }
    if ($mode === 'checkpoint') {
        $f['snapshot'] = $snapshot;
        file_put_contents($file, json_encode($f, JSON_THROW_ON_ERROR));
        return;
    }
    builderExpect($f['snapshot'] === $snapshot, 'Builder ordering and moves retained after package upgrade');
    echo json_encode(['curriculum_builder_retained_checks' => $checks,'status' => 'passed']) . PHP_EOL;
    return;
}
$source = (int) $db->setQuery("SELECT id FROM #__jlms_courses WHERE alias='quiz-runtime-fixture'")->loadResult();
$original = builderRow('courses', $source);
$published = builderRow('course_versions', (int)$original->current_version_id);
$sourceBefore = builderSnapshot($source, (int)$published->id);
$learning = static fn(): array => [$db->setQuery('SELECT * FROM #__jlms_enrollments ORDER BY id')
    ->loadAssocList(),$db->setQuery('SELECT * FROM #__jlms_attempts ORDER BY id')->loadAssocList(),$db
        ->setQuery('SELECT * FROM #__jlms_lesson_progress ORDER BY enrollment_id,lesson_id')->loadAssocList()];
$learningBefore = $learning();
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$course = $model->duplicate(['course_id' => $source,'version_id' => $published->id,'revision' => $original
    ->revision,'expected_version_revision' => $published->revision,'title' => 'Curriculum builder fixture']);
$outline = $service->outline($actor, $course);
$version = (int)$outline['version']->id;
// EDGE-03: the proposal follows module order, not global lesson IDs or
// the last optional activity. Empty modules inherit the preceding required one.
$proposalModules = array_map(static fn($id) => (object) ['id' => $id], [19, 7, 31, 11]);
$proposalLessons = [
    (object) ['id' => 92, 'module_id' => 7, 'required' => 1],
    (object) ['id' => 44, 'module_id' => 11, 'required' => 1],
    (object) ['id' => 12, 'module_id' => 7, 'required' => 1],
    (object) ['id' => 83, 'module_id' => 7, 'required' => 0],
];
builderExpect(
    \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::prerequisiteProposals(
        $proposalModules,
        $proposalLessons
    ) === [19 => 0, 7 => 12, 31 => 12, 11 => 44],
    'EDGE-03: preceding required activity is proposed across module boundaries'
);

$scope = static fn(): array => ['course_id' => $course,'version_id' => $version,'expected_version_revision'
    => builderRow('course_versions', $version)->revision];
$m1 = $service->saveModule($actor, $scope() + ['id' => 0,'title' => 'Builder module one']);
$m2 = $service->saveModule($actor, $scope() + ['id' => 0,'title' => 'Builder module two']);
$l1 = $service->saveLesson($actor, $scope() + ['id' => 0,'module_id' => $m1,'title'
    => 'Builder lesson one','kind' => 'text','body' => '<p>Preserve this body</p>','required' => '1']);
$l2 = $service->saveLesson($actor, $scope() + ['id' => 0,'module_id' => $m1,'title'
    => 'Builder lesson two','kind' => 'text','body' => '<p>Second body</p>','required' => '0']);
\Joomla\CMS\Plugin\PluginHelper::importPlugin('system', 'fields');
$fieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
if (
    !$fieldModel->save(['id' => 0,'context' => 'com_jlms.lesson','title' => 'Lesson editorial fixture',
    'label' => 'Lesson editorial fixture','name' => 'lesson-editorial-fixture','type' => 'text',
    'state' => 1,'access' => 1,'language' => '*','group_id' => 0,'required' => 1,'default_value' => '',
    'description' => '','params' => [],'fieldparams' => ['filter' => 'string']])
) {
    throw new \RuntimeException('Native lesson field fixture failed: ' . $fieldModel->getError());
}
$lessonField = (int)$fieldModel->getState('field.id');
if (!$fieldModel->setFieldValue($lessonField, $l1, 'Persisted lesson custom value')) {
    throw new \RuntimeException('Native lesson field fixture value failed.');
}

$beforeInvalidNativeField = builderSnapshot($course, $version);
builderDenied(
    fn() => $service->saveLesson($actor, $scope() + [
        'id' => $l1, 'revision' => builderRow('lessons', $l1)->revision,
        'module_id' => $m1, 'title' => 'Uncommitted required field edit',
        'kind' => 'text', 'body' => '<p>Preserve this body</p>', 'required' => '1',
        'com_fields' => ['lesson-editorial-fixture' => ''],
    ]),
    'COM_JLMS_INVALID_INPUT'
);
builderExpect(
    builderSnapshot($course, $version) === $beforeInvalidNativeField
    && $db->setQuery('SELECT value FROM #__fields_values WHERE field_id=' . $lessonField
        . ' AND item_id=' . $db->quote((string) $l1))->loadResult() === 'Persisted lesson custom value',
    'DAT-01: invalid required lesson field does not modify the native value or draft'
);
$optionalLessonField = (object) ['id' => $lessonField, 'required' => 0];
$db->updateObject('#__fields', $optionalLessonField, 'id');

$outline = $service->outline($actor, $course, $version);
$ids = array_map(static fn($m): int => (int)$m->id, $outline['modules']);
$order = array_reverse($ids);
$stale = $scope() + ['kind' => 'module','order' => $order];
$revision = $service->saveOrder($actor, $stale);
builderExpect(
    $revision === (int)$stale['expected_version_revision'] + 1,
    'One version bump for an atomic sibling permutation'
);
builderExpect(array_map(static fn($m): int => (int)$m->id, $service
    ->outline(
        $actor,
        $course,
        $version
    )['modules']) === $order, 'Persisted module order matches the submitted exact permutation');
builderDenied(fn()=>$service->saveOrder($actor, $stale), 'COM_JLMS_REVISION_CONFLICT');
$stable = builderSnapshot($course, $version);
builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order_json'
    => '{invalid']), 'COM_JLMS_INVALID_INPUT');
builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order_json'
    => 'null']), 'COM_JLMS_INVALID_INPUT');
builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order'
    => [$m1,$m1]]), 'COM_JLMS_INVALID_INPUT');
builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order'
    => [$m1]]), 'COM_JLMS_REVISION_CONFLICT');
builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order'
    => array_merge($ids, [2147483647])]), 'COM_JLMS_REVISION_CONFLICT');
builderExpect(
    builderSnapshot($course, $version) === $stable,
    'Rejected permutations change neither records nor revisions'
);
$lessonOrder = $scope() + ['kind' => 'lesson','module_id' => $m1,'order' => [$l2,$l1]];
$service->saveOrder($actor, $lessonOrder);
builderExpect(array_map(static fn($l): int => (int)$l->id, array_values(array_filter($service
    ->outline($actor, $course, $version)['lessons'], static fn($l): bool => (int)$l
        ->module_id === $m1))) === [$l2,$l1], 'Lesson order persists within its module');
$old = builderRow('lessons', $l1);
$move = $scope() + ['id' => $l1,'revision' => $old->revision,'module_id' => $m2];
$service->moveLesson($actor, $move);
$new = builderRow('lessons', $l1);
builderExpect((int)$new->module_id === $m2 && (int)$new->revision === (int)$old
    ->revision + 1, 'Move preserves identity and bumps lesson revision');
foreach (
    ['logical_key','course_version_id','body','kind','required','source_revision','source_json'
    ,'media_asset_id'] as $key
) {
    builderExpect($new->$key === $old->$key, 'Move preserves ' . $key);
}
builderDenied(fn()=>$service->moveLesson($actor, $move), 'COM_JLMS_REVISION_CONFLICT');
$foreignModule = (int)$sourceBefore[2][0]['id'];
builderDenied(fn()=>$service->moveLesson($actor, $scope() + ['id' => $l1,'revision' => $new
    ->revision,'module_id' => $foreignModule]), 'COM_JLMS_RESOURCE_NOT_FOUND');
$quiz = array_values(array_filter($service->outline($actor, $course, $version)['lessons'], static fn($l): bool
    => $l->kind === 'quiz'))[0];
$quizBefore = $db->setQuery('SELECT * FROM #__jlms_quizzes WHERE lesson_id=' . (int)$quiz->id)->loadAssocList();
$service->moveLesson($actor, $scope() + ['id' => $quiz->id,'revision' => $quiz->revision,'module_id' => $m2]);
builderExpect($quizBefore === $db->setQuery('SELECT * FROM #__jlms_quizzes WHERE lesson_id=' . (int)$quiz->id)
    ->loadAssocList(), 'Quiz move keeps definition and question revision references intact');
$guest = new \Joomla\CMS\User\User(0);
builderDenied(fn()=>$service->saveOrder($guest, $scope() + ['kind' => 'module','order'
    => $order]), 'JERROR_ALERTNOAUTHOR');
builderDenied(fn()=>$service->moveLesson($guest, $scope() + ['id' => $l1,'revision' => $new
    ->revision,'module_id' => $m1]), 'JERROR_ALERTNOAUTHOR');
$other = (int)$db->setQuery("SELECT id FROM #__users WHERE username='cilearnerhttp'")->loadResult();
builderExpect($other > 0, 'Disposable learner exists for checkout guard');
builderCheckout('courses', $course, $other);
try {
    builderDenied(fn()=>$service->saveOrder($actor, $scope() + ['kind' => 'module','order'
        => $order]), 'JERROR_ALERTNOAUTHOR');
} finally {
    builderCheckout('courses', $course, null);
}
builderCheckout('lessons', $l1, $other);
try {
    builderDenied(fn()=>$service->moveLesson($actor, $scope() + ['id' => $l1,'revision' => $new
        ->revision,'module_id' => $m1]), 'JERROR_ALERTNOAUTHOR');
} finally {
    builderCheckout('lessons', $l1, null);
}
builderCheckout('course_versions', $version, $other);
try {
    builderDenied(fn()=>$service->moveLesson($actor, $scope() + ['id' => $l1,'revision' => $new
        ->revision,'module_id' => $m1]), 'JERROR_ALERTNOAUTHOR');
} finally {
    builderCheckout('course_versions', $version, null);
}
builderDenied(fn()=>$service->saveOrder($actor, ['course_id' => $source,'version_id' => $published
    ->id,'expected_version_revision' => $published->revision,'kind' => 'module','order'
        => array_column($sourceBefore[2], 'id')]), 'COM_JLMS_VERSION_IMMUTABLE');
builderExpect($sourceBefore === builderSnapshot($source, (int)$published
    ->id), 'Published source untouched by every draft operation');
builderExpect($learningBefore === $learning(), 'No enrollment, attempt or progress mutation');

// SCR-08 / SCR-13: a copied module must point to its copied alternative,
// not back to an old video or text lesson. This copies only draft authoring
// entities; enrolments and student history remain untouched.
$videoAlternative = $service->saveLesson($actor, $scope() + [
    'id' => 0, 'module_id' => $m1, 'title' => 'Video with alternative',
    'kind' => 'video', 'required' => '0',
    'body' => '<p>Provider requires consent.</p>',
    'provider_key' => 'youtube', 'source_reference' => 'dQw4w9WgXcQ',
    'video_alternative_lesson_id' => $l2,
]);
$copiedModule = (new \Jlms\Component\Jlms\Administrator\Application\CourseVersionCopy($db))
    ->item($actor, 'module', builderRow('modules', $m1), $version, 'Copy with alternative');
$copyLessons = $db->setQuery('SELECT id, kind, title, params_json FROM #__jlms_lessons WHERE module_id=' .
    (int) $copiedModule)->loadObjectList();
$copyTextId = 0;
$copyVideoAlternativeId = 0;
foreach ($copyLessons as $copied) {
    if ($copied->title === 'Builder lesson two') {
        $copyTextId = (int) $copied->id;
    }
    if ($copied->title === 'Video with alternative') {
        $params = json_decode((string) $copied->params_json, true, 16, JSON_THROW_ON_ERROR);
        $copyVideoAlternativeId = (int) ($params['video_alternative_lesson_id'] ?? 0);
    }
}
builderExpect(
    $copyTextId > 0 && $copyVideoAlternativeId === $copyTextId
    && $copyVideoAlternativeId !== $l2,
    'SCR-08: copying a module remaps the internal alternative to the duplicated lesson'
);
builderExpect(
    $learningBefore === $learning(),
    'SCR-13: duplicating authoring alternatives does not mutate any learner progress'
);

file_put_contents($file, json_encode(['course' => $course,'version' => $version,'m1' => $m1,'m2' => $m2,'l1'
    => $l1,'l2' => $l2,'source' => $source,'source_version' => (int)$published->id,'snapshot'
        => builderSnapshot($course, $version)], JSON_THROW_ON_ERROR));
echo json_encode(['curriculum_builder_native_checks' => $checks,'status' => 'passed']) . PHP_EOL;
