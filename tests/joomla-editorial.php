<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-editorial.functions.php';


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

require_once __DIR__ . '/helpers/joomla-editorial.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-editorial.bootstrap-defines-02.php';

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
$app->loadLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage(
    'en-GB',
    false
));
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


$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$catalog = $component->getCatalogService();
$actor = $app->getIdentity();
$catid = (int) $db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;


use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;
$checks = 0;

$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$actor = $app->getIdentity();
$factory = $component->getMVCFactory();
$course = (int) $db->setQuery("SELECT id FROM #__jlms_courses WHERE alias='quiz-runtime-fixture'")->loadResult();
$source = $db->setQuery('SELECT * FROM #__jlms_courses WHERE id=' . $course)->loadObject();
$oldVersion = (int) $source->current_version_id;
$oldRows = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE ' .
    'course_version_id=' . $oldVersion . ' ORDER BY id')->loadAssocList();
$oldEnrollment = $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE ' .
    'course_id=' . $course . ' ORDER BY id')->loadAssocList();
$draft = $authoring->createDraft($actor, $course, (int) $source->revision);
editorialExpect($draft !== $oldVersion, 'Published course gets an independent working copy');
$outline = $authoring->outline($actor, $course, $draft);
editorialExpect(count($outline['lessons']) === count($oldRows), 'Working copy contains all lessons');
$quizzes = $db->setQuery('SELECT * FROM #__jlms_quizzes WHERE course_version_id=' . $draft)->loadObjectList();
editorialExpect(count($quizzes) > 0, 'Working copy contains editable quizzes');
foreach ($quizzes as $quiz) {
    editorialExpect(
        !isset(json_decode($quiz->selection_json, true)['published_pool_hash']),
        'Working quiz is unfrozen'
    );
    editorialExpect((int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_quiz_questions WHERE quiz_id=' .
         (int) $quiz->id)->loadResult() > 0, 'Question revision links are copied');
}
$revision = static fn(): int => (int) $db->setQuery('SELECT revision FROM #__jlms_course_versions ' .
    'WHERE id=' . $draft)->loadResult();
$authoring->saveLesson($actor, ['course_id' => $course,'version_id' => $draft,
    'expected_version_revision' => $revision(),
    'module_id' => (int)$outline['modules'][0]->id,'title' => 'New lesson in working copy','kind' => 'text'
        ,'required' => '0','body' => '<p>New content</p>']);
$current = $db->setQuery('SELECT * FROM #__jlms_courses WHERE id=' . $course)->loadObject();
editorialExpect(
    $authoring->createDraft($actor, $course, (int) $current->revision) === $draft,
    'Opening edit again reuses the working copy'
);
$transitions = $publication->transitions($actor, $course, $draft);
editorialExpect(count($transitions) > 0, 'Working copy has a native publication transition');
$review = null;
foreach ($transitions as $transition) {
    if ((new \Joomla\Registry\Registry($transition->options))->get('jlms_action') === 'review') {
        $review = $transition;
    }
}
editorialExpect($review !== null, 'Working copy can enter native review');
$publication->transition($actor, $course, $draft, (int)$current->revision, $revision(), (int)$review->id);
editorialExpect((int)$db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $course)
    ->loadResult() === $oldVersion, 'Review keeps the live edition assigned');
$current = $db->setQuery('SELECT * FROM #__jlms_courses WHERE id=' . $course)->loadObject();
$transitions = $publication->transitions($actor, $course, $draft);
$approval = null;
foreach ($transitions as $transition) {
    if ((new \Joomla\Registry\Registry($transition->options))->get('jlms_action') === 'publish') {
        $approval = $transition;
    }
}
editorialExpect($approval !== null, 'Reviewer has an explicit approval transition');
$impact = $publication->updateImpact($actor, $course, $draft, (int)$approval->id);
editorialExpect(
    is_array($impact) && isset($impact['fingerprint']),
    'Versioned approval presents the publication impact'
);
$publication->transition(
    $actor,
    $course,
    $draft,
    (int)$current->revision,
    $revision(),
    (int)$approval->id,
    $impact['fingerprint']
);
editorialExpect(
    (int)$db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadResult() === $draft,
    'Publication activates the edited version'
);
editorialExpect($oldRows === $db->setQuery('SELECT * FROM #__jlms_lessons WHERE course_version_id=' .
     $oldVersion . ' ORDER BY id')->loadAssocList(), 'Published source lessons retain all original data');
editorialExpect($oldEnrollment === $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE course_id=' .
     $course . ' ORDER BY id')->loadAssocList(), 'Existing enrollments and results stay unchanged');
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$item = $model->getItem($course);
editorialExpect($model->save([
    'id' => $course,
    'revision' => (int)$item->revision,
    'title' => 'Editorially updated course',
    'summary' => 'Editorial presentation updated',
]), 'Normal save updates a published course');
$history = $db->setQuery("SELECT * FROM #__history WHERE item_id='com_jlms.course." . $course .
     "' ORDER BY version_id DESC")->loadObjectList();
editorialExpect(count($history) > 0, 'Native Joomla history stores course revisions');
editorialExpect((int)$model->getItem($course)->state === 1, 'Normal save preserves publication state');
$oldHistory = end($history);
$oldEditorialData = json_decode($oldHistory->version_data, true, 64, JSON_THROW_ON_ERROR);
editorialExpect(
    $model->loadHistory((int)$oldHistory->version_id),
    'Native history restores editorial data through the guarded save'
);
editorialExpect(
    (int)$model->getItem($course)->current_version_id === $draft,
    'Restoring editorial history does not roll back teaching assignments'
);
$restoredEditorial = $model->getItem($course);
editorialExpect(
    (int) $restoredEditorial->state === 1
        && $restoredEditorial->title === $oldEditorialData['title']
        && $restoredEditorial->summary === $oldEditorialData['summary'],
    'EDGE-11: native restore restores title and presentation while preserving publication'
);
$item = $model->getItem($course);
editorialExpect($model->save([
    'id' => $course,
    'revision' => (int)$item->revision,
    'title' => 'Editorially updated course'
]), 'Course stays editable after history restoration');

// Native course fields participate in Joomla Content History and restore through
// the same guarded CourseModel save without changing the active teaching version.
PluginHelper::importPlugin('system', 'fields');
// Isolate the native Restore UI fixture from the custom-field definitions added below.
$historyModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
editorialExpect($historyModel->save([
    'id' => 0, 'title' => 'Course editorial baseline', 'alias' => 'editorial-history-fixture',
    'catid' => $catid, 'language' => '*', 'catalog_access' => 1,
    'content_access' => 1, 'enrollment_mode' => 'auto', 'summary' => 'History fixture',
    'presentation_description' => '<p>Editorial history presentation</p>',
]), 'Create isolated course revision fixture');
$historyId = (int) $historyModel->getState('course.id');
$firstRevision = (int) $db->setQuery(
    "SELECT MAX(version_id) FROM #__history WHERE item_id='com_jlms.course." . $historyId . "'"
)->loadResult();
editorialExpect($firstRevision > 0, 'Native Joomla stores the original editorial revision');
$teachingId = $authoring->createDraft($actor, $historyId, (int) $historyModel->getItem($historyId)->revision);
editorialExpect($historyModel->save([
    'id' => $historyId, 'revision' => (int) $historyModel->getItem($historyId)->revision,
    'title' => 'Course editorial changed',
]), 'Create a second editable course revision');
// Give the isolated fixture an active teaching snapshot, independently of editorial history.
$historyPublishedCourse = (object) ['id' => $historyId, 'state' => 1, 'current_version_id' => $teachingId];
$historyPublishedVersion = (object) ['id' => $teachingId, 'status' => 'published'];
$db->updateObject('#__jlms_courses', $historyPublishedCourse, 'id');
$db->updateObject('#__jlms_course_versions', $historyPublishedVersion, 'id');
$storedEditorialTitle = $db->setQuery('SELECT title FROM #__jlms_courses WHERE id=' . $historyId)->loadResult();
editorialExpect($storedEditorialTitle === 'Course editorial changed', 'The second title is persisted before restoring');
$snapshotJson = $db->setQuery('SELECT version_data FROM #__history WHERE version_id=' . $firstRevision)->loadResult();
$historySnapshot = json_decode((string) $snapshotJson, true, 64, JSON_THROW_ON_ERROR);
editorialExpect(
    $historySnapshot['title'] === 'Course editorial baseline',
    'Snapshot contains the original editorial title'
);
$loadedRevision = $historyModel->loadHistory($firstRevision);
if (!$loadedRevision) {
    $historicalShape = [
        'fields' => array_map('get_debug_type', (array) ($historySnapshot['com_fields'] ?? [])),
        'position' => get_debug_type($historySnapshot['catalog_position'] ?? null),
    ];
    throw new \RuntimeException('Native model restores selected editorial history: '
        . (string) $historyModel->getError() . ' ' . json_encode($historicalShape, JSON_THROW_ON_ERROR));
}
editorialExpect($loadedRevision, 'Native model restores the selected revision');
$storedEditorialTitle = $db->setQuery('SELECT title FROM #__jlms_courses WHERE id=' . $historyId)->loadResult();
editorialExpect(
    $storedEditorialTitle === 'Course editorial baseline',
    'The historical title is persisted by the model'
);
editorialExpect($historyModel->save([
    'id' => $historyId, 'revision' => (int) $historyModel->getItem($historyId)->revision,
    'title' => 'Course editorial changed',
]), 'Rewind the editable title for the separate native modal test');
$historyFixture = [
    'course_id' => $historyId, 'version_id' => $firstRevision, 'teaching_id' => $teachingId,
    'course' => $db->setQuery('SELECT state,current_version_id FROM #__jlms_courses WHERE id=' . $historyId)
        ->loadAssoc(),
    'didactic' => $db->setQuery('SELECT status,revision FROM #__jlms_course_versions WHERE id=' . $teachingId)
        ->loadAssoc(),
];
file_put_contents(dirname($root) . '/course-history-ui-fixture.json', json_encode(
    $historyFixture,
    JSON_THROW_ON_ERROR
));
$historyFieldModel = $app->bootComponent('com_fields')->getMVCFactory()->createModel(
    'Field',
    'Administrator',
    ['ignore_request' => true]
);
if (
    !$historyFieldModel->save(['id' => 0,'context' => 'com_jlms.course','title' => 'History reference',
        'name' => 'history-reference','type' => 'text',
    'state' => 1,'access' => 1,'language' => '*','group_id' => 0,
        'required' => 1,'default_value' => '','description' => ''
        ,'params' => [],'fieldparams' => ['filter' => 'string']])
) {
    throw new RuntimeException('Native course history field fixture failed: ' . $historyFieldModel->getError());
}
$historyField = (int)$historyFieldModel->getState('field.id');
$fieldValue = static fn(): string => (string)$db->
    setQuery('SELECT value FROM #__fields_values WHERE field_id=' . $historyField . ' AND item_id=' .
     $db->quote((string)$course))->loadResult();
$item = $model->getItem($course);
editorialExpect($model->save(['id' => $course,'revision' => (int)$item->revision,'title' => 'Course history target',
    'com_fields' => ['history-reference' => 'HISTORY_FIELD_ORIGINAL']]), 'Course field revision can be saved into ' .
        'native editorial history');
$targetHistory = null;
foreach (
    $db->setQuery("SELECT * FROM #__history WHERE item_id='com_jlms.course." . $course
    . "' ORDER BY version_id DESC")->loadObjectList() as $candidate
) {
    $snapshot = json_decode($candidate->version_data, true, 64, JSON_THROW_ON_ERROR);
    if (($snapshot['com_fields']['history-reference'] ?? null) === 'HISTORY_FIELD_ORIGINAL') {
        $targetHistory = $candidate;
        break;
    }
}
editorialExpect($targetHistory !== null, 'Native course history captures the field value with its editorial revision');
$item = $model->getItem($course);
editorialExpect($model->save(['id' => $course,'revision' => (int)$item->revision,'title' => 'Course history current',
    'com_fields' => ['history-reference' => 'HISTORY_FIELD_CURRENT']]), 'A later native field value can be saved ' .
        'before restoring history');
// EDGE-11: native definitions are current Joomla data, not historical teaching data.
$db->setQuery(
    'UPDATE #__fields SET title=' . $db->quote('Current history field definition')
    . ' WHERE id=' . $historyField
)->execute();
$fieldDefinitionBeforeRestore = $db->setQuery(
    'SELECT * FROM #__fields WHERE id=' . $historyField
)->loadAssoc();
$versionsBeforeRestore = $db->setQuery(
    'SELECT * FROM #__jlms_course_versions WHERE course_id=' . $course . ' ORDER BY id'
)->loadAssocList();
$assignedVersion = (int)$db->setQuery('SELECT current_version_id FROM ' .
    '#__jlms_courses WHERE id=' . $course)->loadResult();
$assignedLearners = $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE ' .
    'course_id=' . $course . ' ORDER BY id')->loadAssocList();
editorialExpect(
    $model->loadHistory((int)$targetHistory->version_id),
    'Native history restores course custom fields through the guarded save'
);
editorialExpect($fieldValue() === 'HISTORY_FIELD_ORIGINAL', 'Content History restores the custom field value');
editorialExpect(
    (int)$db->setQuery('SELECT current_version_id FROM ' .
        '#__jlms_courses WHERE id=' . $course)->loadResult() === $assignedVersion
    && $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE course_id=' . $course . ' ORDER BY id')
        ->loadAssocList() === $assignedLearners,
    'Content History field restore preserves the active teaching version and learner assignments'
);
editorialExpect(
    $fieldDefinitionBeforeRestore === $db->setQuery(
        'SELECT * FROM #__fields WHERE id=' . $historyField
    )->loadAssoc(),
    'EDGE-11: editorial restoration does not roll back native field definitions'
);
editorialExpect(
    $versionsBeforeRestore === $db->setQuery(
        'SELECT * FROM #__jlms_course_versions WHERE course_id=' . $course . ' ORDER BY id'
    )->loadAssocList(),
    'EDGE-11: editorial restoration leaves all teaching version rows unchanged'
);

// DAT-01: an empty required value may not be restored from an old
// revision, nor written through a direct model call. The native definition
// remains current; the stored field, course revision and teaching state stay put.
$beforeInvalidField = $model->getItem($course);
editorialExpect(!$model->save([
    'id' => $course,
    'revision' => (int) $beforeInvalidField->revision,
    'com_fields' => ['history-reference' => ''],
]), 'DAT-01: direct course save rejects an empty required Joomla field');
$invalidHistory = json_decode($targetHistory->version_data, true, 64, JSON_THROW_ON_ERROR);
$invalidHistory['com_fields']['history-reference'] = '';
$invalidHistoryRow = (object) [
    'version_id' => (int) $targetHistory->version_id,
    'version_data' => json_encode($invalidHistory, JSON_THROW_ON_ERROR),
];
$db->updateObject('#__history', $invalidHistoryRow, 'version_id');
try {
    editorialExpect(
        !$model->loadHistory((int) $targetHistory->version_id),
        'DAT-01: history restore rejects an empty currently required Joomla field'
    );
} finally {
    $originalHistoryRow = (object) [
        'version_id' => (int) $targetHistory->version_id,
        'version_data' => $targetHistory->version_data,
    ];
    $db->updateObject('#__history', $originalHistoryRow, 'version_id');
}
editorialExpect(
    $fieldValue() === 'HISTORY_FIELD_ORIGINAL'
    && (int) $model->getItem($course)->revision === (int) $beforeInvalidField->revision
    && $versionsBeforeRestore === $db->setQuery(
        'SELECT * FROM #__jlms_course_versions WHERE course_id=' . $course . ' ORDER BY id'
    )->loadAssocList(),
    'DAT-01: rejected native field writes preserve editorial value, revision and frozen programme'
);
$optionalHistoryField = (object) ['id' => $historyField, 'required' => 0];
$db->updateObject('#__fields', $optionalHistoryField, 'id');

// Repeatable Joomla fields can have more than one row for a field/item pair.
// Preserve the complete set in Content History and restore it through the same
// guarded model path used for scalar custom fields.
$setHistoryFieldValues = static function (array $values) use ($db, $historyField, $course): void {
    $db->setQuery($db->createQuery()->delete('#__fields_values')
        ->where('field_id = ' . (int) $historyField)
        ->where('item_id = ' . $db->quote((string) $course)))->execute();
    foreach ($values as $value) {
        $row = (object) ['field_id' => $historyField, 'item_id' => (string) $course, 'value' => $value];
        $db->insertObject('#__fields_values', $row);
    }
};
$historyFieldValues = static fn (): array => $db->setQuery($db->createQuery()->select('value')
    ->from('#__fields_values')->where('field_id = ' . (int) $historyField)
    ->where('item_id = ' . $db->quote((string) $course))->order('value'))->loadColumn();
$setHistoryFieldValues(['HISTORY_MULTI_A', 'HISTORY_MULTI_B']);
$item = $model->getItem($course);
editorialExpect($model->save([
    'id' => $course,
    'revision' => (int) $item->revision,
    'title' => 'Course repeatable field target',
]), 'Course save records repeatable native field values');
$repeatableHistory = null;
foreach (
    $db->setQuery("SELECT * FROM #__history WHERE item_id='com_jlms.course." . $course
    . "' ORDER BY version_id DESC")->loadObjectList() as $candidate
) {
    $snapshot = json_decode($candidate->version_data, true, 64, JSON_THROW_ON_ERROR);
    if (($snapshot['com_fields']['history-reference'] ?? null) === ['HISTORY_MULTI_A', 'HISTORY_MULTI_B']) {
        $repeatableHistory = $candidate;
        break;
    }
}
editorialExpect($repeatableHistory !== null, 'Content History stores every repeatable field value');
$setHistoryFieldValues(['HISTORY_MULTI_CHANGED']);
editorialExpect(
    $model->loadHistory((int) $repeatableHistory->version_id),
    'Content History restores repeatable field values through the guarded save'
);
editorialExpect(
    $historyFieldValues() === ['HISTORY_MULTI_A', 'HISTORY_MULTI_B'],
    'Content History restores the complete repeatable field value set'
);

// A field configured as multiple must remain an array even when its current
// value set contains only one row. Otherwise the native Fields plugin receives
// a scalar when Content History restores that revision.
$singletonFieldModel = $app->bootComponent('com_fields')->getMVCFactory()->createModel(
    'Field',
    'Administrator',
    ['ignore_request' => true]
);
editorialExpect($singletonFieldModel->save([
    'id' => 0,
    'context' => 'com_jlms.course',
    'title' => 'Repeatable course choice',
    'name' => 'repeatable-course-choice',
    'type' => 'list',
    'state' => 1,
    'access' => 1,
    'language' => '*',
    'group_id' => 0,
    'required' => 0,
    'default_value' => '',
    'description' => '',
    'note' => '',
    'ordering' => 0,
    'params' => [],
    'fieldparams' => [
        'multiple' => '1',
        'options' => [
            ['name' => 'Singleton option', 'value' => 'HISTORY_SINGLETON'],
            ['name' => 'Changed option', 'value' => 'HISTORY_SINGLETON_CHANGED'],
        ],
    ],
]), 'Joomla creates a native multiple-value field');
$singletonFieldId = (int) $singletonFieldModel->getState('field.id');
$setSingletonFieldValue = static function (string $value) use ($db, $singletonFieldId, $course): void {
    $db->setQuery($db->createQuery()->delete('#__fields_values')
        ->where('field_id = ' . $singletonFieldId)
        ->where('item_id = ' . $db->quote((string) $course)))->execute();
    $row = (object) ['field_id' => $singletonFieldId, 'item_id' => (string) $course, 'value' => $value];
    $db->insertObject('#__fields_values', $row);
};
$singletonFieldValue = static fn (): array => $db->setQuery($db->createQuery()->select('value')
    ->from('#__fields_values')->where('field_id = ' . $singletonFieldId)
    ->where('item_id = ' . $db->quote((string) $course))->order('value'))->loadColumn();
$setSingletonFieldValue('HISTORY_SINGLETON');
$item = $model->getItem($course);
editorialExpect($model->save([
    'id' => $course,
    'revision' => (int) $item->revision,
    'title' => 'Course singleton repeatable field target',
]), 'Course save records a singleton value from a multiple-value field');
$singletonHistory = null;
foreach (
    $db->setQuery("SELECT * FROM #__history WHERE item_id='com_jlms.course." . $course
    . "' ORDER BY version_id DESC")->loadObjectList() as $candidate
) {
    $snapshot = json_decode($candidate->version_data, true, 64, JSON_THROW_ON_ERROR);
    if (($snapshot['com_fields']['repeatable-course-choice'] ?? null) === ['HISTORY_SINGLETON']) {
        $singletonHistory = $candidate;
        break;
    }
}
editorialExpect($singletonHistory !== null, 'Content History preserves singleton array shape for a multiple field');
$setSingletonFieldValue('HISTORY_SINGLETON_CHANGED');
editorialExpect(
    $model->loadHistory((int) $singletonHistory->version_id),
    'Content History restores a singleton multiple value through the guarded save'
);
editorialExpect(
    $singletonFieldValue() === ['HISTORY_SINGLETON'],
    'Content History restores exactly the singleton value'
);

$historyCheckoutUserId = (int) $db->setQuery(
    'SELECT id FROM #__users WHERE id <> ' . (int) $app->getIdentity()->id . ' ORDER BY id LIMIT 1'
)->loadResult();
$courseBeforeDeniedHistoryRestore = $db->setQuery(
    'SELECT title,summary,state,revision,checked_out,current_version_id FROM #__jlms_courses WHERE id=' . $course
)->loadAssoc();
$courseFieldBeforeDeniedHistoryRestore = $fieldValue();
$courseHistoryCountBeforeDeniedRestore = (int) $db->setQuery(
    "SELECT COUNT(*) FROM #__history WHERE item_id='com_jlms.course." . $course . "'"
)->loadResult();
$db->setQuery('UPDATE #__jlms_courses SET checked_out=' . $historyCheckoutUserId . ' WHERE id=' . $course)->execute();
try {
    $deniedCourseHistoryRestore = $model->loadHistory((int) $targetHistory->version_id);
} finally {
    $db->setQuery('UPDATE #__jlms_courses SET checked_out=NULL WHERE id=' . $course)->execute();
}
$courseAfterDeniedHistoryRestore = $db->setQuery(
    'SELECT title,summary,state,revision,checked_out,current_version_id FROM #__jlms_courses WHERE id=' . $course
)->loadAssoc();
editorialExpect(
    $historyCheckoutUserId > 0 && !$deniedCourseHistoryRestore
        && $courseBeforeDeniedHistoryRestore === $courseAfterDeniedHistoryRestore
        && $courseFieldBeforeDeniedHistoryRestore === $fieldValue()
        && $courseHistoryCountBeforeDeniedRestore === (int) $db->setQuery(
            "SELECT COUNT(*) FROM #__history WHERE item_id='com_jlms.course." . $course . "'"
        )->loadResult()
        && (int) $db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadResult()
            === $assignedVersion,
    'CORE-16: course restore is denied during another editor checkout without changing fields, history or version'
);
$item = $model->getItem($course);
editorialExpect(
    $model->save(['id' => $course,'revision' => (int)$item->revision,'title' => 'Editorially updated course']),
    'History fixture restores the shared course title expected by later HTTP checks'
);

// Copy material associations and native MP4 references without copying blobs or progress.
foreach (['html5-fixture','materials-fixture'] as $alias) {
    $q = $db->createQuery()->select('*')->from('#__jlms_courses')->where('alias=:alias')->bind(':alias', $alias);
    $source = $db->setQuery($q)->loadObject();
    if (!$source || !$source->current_version_id) {
        continue;
    }
    $new = $authoring->createDraft($actor, (int)$source->id, (int)$source->revision);
    $oldAttachments = $db->
        setQuery('SELECT asset_id,title FROM #__jlms_attachments WHERE course_version_id=' .
         (int)$source->current_version_id . ' ORDER BY ordering,id')->loadAssocList();
    $newAttachments = $db->
        setQuery('SELECT asset_id,title FROM #__jlms_attachments WHERE course_version_id=' . $new .
         ' ORDER BY ordering,id')->loadAssocList();
    editorialExpect($oldAttachments === $newAttachments, 'Material associations share immutable stored files');
}

// Native teacher custom fields, with no category field in the profile editor.
PluginHelper::importPlugin('system', 'fields');
$fieldModel = $app->bootComponent('com_fields')->getMVCFactory()->createModel(
    'Field',
    'Administrator',
    ['ignore_request' => true]
);
$teacherRepeatableFieldModel = $app->bootComponent('com_fields')->getMVCFactory()->createModel(
    'Field',
    'Administrator',
    ['ignore_request' => true]
);
$teacherRepeatableFieldName = 'repeatable-teacher-contact';
editorialExpect($teacherRepeatableFieldModel->save([
    'id' => 0,
    'context' => 'com_jlms.teacher',
    'title' => 'Repeatable teacher contact',
    'name' => $teacherRepeatableFieldName,
    'type' => 'list',
    'state' => 1,
    'access' => 1,
    'language' => '*',
    'group_id' => 0,
    'required' => 0,
    'default_value' => '',
    'description' => '',
    'note' => '',
    'ordering' => 0,
    'params' => [],
    'fieldparams' => [
        'multiple' => '1',
        'options' => [
            ['name' => 'First contact', 'value' => 'TEACHER_CONTACT_A'],
            ['name' => 'Second contact', 'value' => 'TEACHER_CONTACT_B'],
            ['name' => 'Changed contact', 'value' => 'TEACHER_CONTACT_CHANGED'],
        ],
    ],
]), 'CORE-10: Joomla creates a repeatable field in the teacher context');
$teacherRepeatableFieldId = (int) $teacherRepeatableFieldModel->getState('field.id');
$field = ['id' => 0,'context' => 'com_jlms.teacher','title' => 'Public teaching contact','name' =>
     'teaching-contact','type' => 'text',
    'state' => 1,'access' => 1,'language' => '*','group_id' => 0,'required' => 0,'default_value' => ''
        ,'description' => '','note' => '','ordering' => 0,
    'params' => ['display' => 2],'fieldparams' => ['filter' => 'string']];
editorialExpect($fieldModel->save($field), 'Joomla creates a custom field in the teacher context');
$fieldId = (int)$fieldModel->getState('field.id');
$teacher = $factory->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
$data = ['id' => 0,'revision' => 1,'title' => 'Editorial teacher profile','alias' => 'editorial-teacher-profile'
    ,'state' => 1,'access' => 1,'language' => '*',
    'bio' => 'Teacher presentation','image' => '','user_id' => '','com_fields' => [
        'teaching-contact' => 'contact@example.invalid',
        $teacherRepeatableFieldName => ['TEACHER_CONTACT_A', 'TEACHER_CONTACT_B'],
    ]];
editorialExpect($teacher->save($data), 'Teacher creation still defaults to native category when omitted');
$teacherId = (int)$teacher->getState('teacher.id');
$setTeacherRepeatableValues = static function (array $values) use ($db, $teacherRepeatableFieldId, $teacherId): void {
    $db->setQuery($db->createQuery()->delete('#__fields_values')
        ->where('field_id = ' . $teacherRepeatableFieldId)
        ->where('item_id = ' . $db->quote((string) $teacherId)))->execute();
    foreach ($values as $value) {
        $row = (object) [
            'field_id' => $teacherRepeatableFieldId,
            'item_id' => (string) $teacherId,
            'value' => $value,
        ];
        $db->insertObject('#__fields_values', $row);
    }
};
$readTeacherRepeatableValues = static fn (): array => $db->setQuery($db->createQuery()->select('value')
    ->from('#__fields_values')->where('field_id = ' . $teacherRepeatableFieldId)
    ->where('item_id = ' . $db->quote((string) $teacherId))->order('value'))->loadColumn();
$teacherForm = $teacher->getForm([], false);
editorialExpect(
    $teacherForm->getField('catid') === false && $teacherForm->getField('tags') !== false,
    'CORE-01/09/20: teacher form hides technical category and retains native tags'
);
$q = $db->createQuery()->select('value')->from('#__fields_values')->where('field_id=:field AND item_id=:item')->bind(
    ':field',
    $fieldId,
    \Joomla\Database\ParameterType::INTEGER
)->bind(
    ':item',
    $teacherId,
    \Joomla\Database\ParameterType::INTEGER
);
editorialExpect(
    $db->setQuery($q)->loadResult() === 'contact@example.invalid',
    'Native system fields plugin saves the teacher field value'
);
$teacherHistory = null;
foreach (
    $db->setQuery(
        "SELECT * FROM #__history WHERE item_id='com_jlms.teacher." . (int)$teacherId
        . "' ORDER BY version_id DESC"
    )->loadObjectList() as $candidate
) {
    $snapshot = json_decode($candidate->version_data, true, 64, JSON_THROW_ON_ERROR);
    if (($snapshot['com_fields']['teaching-contact'] ?? null) === 'contact@example.invalid') {
        $teacherHistory = $candidate;
        break;
    }
}
editorialExpect(
    $teacherHistory !== null,
    'Native teacher history captures the profile custom field value'
);
$teacherHistoryData = $teacherHistory
    ? json_decode($teacherHistory->version_data, true, 64, JSON_THROW_ON_ERROR)
    : [];
editorialExpect(
    ($teacherHistoryData['com_fields'][$teacherRepeatableFieldName] ?? null)
        === ['TEACHER_CONTACT_A', 'TEACHER_CONTACT_B'],
    'CORE-10: teacher Content History preserves all values of a repeatable field'
);
$setTeacherRepeatableValues(['TEACHER_CONTACT_CHANGED']);
$item = $teacher->getItem($teacherId);
editorialExpect(
    $teacher->save([
        'id' => $teacherId,
        'revision' => (int)$item->revision,
        'bio' => 'Changed editorial teacher presentation',
        'com_fields' => [
            'teaching-contact' => 'contact-before-restore@example.invalid',
            $teacherRepeatableFieldName => ['TEACHER_CONTACT_CHANGED'],
        ]
    ]),
    'Teacher field value changes before Content History restoration'
);
editorialExpect(
    $teacher->loadHistory((int)$teacherHistory->version_id),
    'Native Content History restores teacher custom fields through the guarded save'
);
editorialExpect(
    (string)$db->setQuery($q)->loadResult() === 'contact@example.invalid',
    'Content History restores the teacher custom field value'
);
editorialExpect(
    $readTeacherRepeatableValues() === ['TEACHER_CONTACT_A', 'TEACHER_CONTACT_B'],
    'CORE-10: teacher Content History restores the complete repeatable field value set'
);
editorialExpect(
    $teacher->getItem($teacherId)->bio === 'Teacher presentation',
    'EDGE-11: native teacher history restores the editorial presentation'
);

$editorFixture = json_decode(
    file_get_contents(dirname($root) . '/editor-access-fixture.json'),
    true,
    32,
    JSON_THROW_ON_ERROR
);
$linked = new \Joomla\CMS\User\User((int)$editorFixture['user']);
$asset = new \Joomla\CMS\Table\Asset($db);
$asset->loadByName('com_jlms.teacher.' . $teacherId);
$rules = json_decode($asset->rules, true);
$rules['core.edit.own'][(string)$editorFixture['group']] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName('com_jlms.field.' . $fieldId);
$rules = json_decode($asset->rules, true);
$rules['core.edit.value'][(string)$editorFixture['group']] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$item = $teacher->getItem($teacherId);
editorialExpect($teacher->save([
    'id' => $teacherId,
    'revision' => (int)$item->revision,
    'user_id' => (int)$linked->id
]), 'Secretariat links a native account to its profile');
$teacher->setCurrentUser($linked);
$app->loadIdentity($linked);
$app->getSession()->set('user', $linked);
$item = $teacher->getItem($teacherId);
editorialExpect($teacher->save(['id' => $teacherId,'revision' => (int)$item->revision,'bio' =>
     'Teacher self-edited presentation','state' => 0,'user_id' => (int)$actor->id,
    'com_fields' => ['teaching-contact' => 'own@example.invalid']]), 'Linked teacher edits their presentation and ' .
        'permitted custom fields');
$item = $teacher->getItem($teacherId);
editorialExpect(
    (int)$item->state === 1 && (int)$item->user_id === (int)$linked->id,
    'Self editing cannot change publication or account ownership'
);
$app->loadIdentity($actor);
$app->getSession()->set('user', $actor);
$teacher->setCurrentUser($actor);
$item = $model->getItem($course);
editorialExpect($model->save([
    'id' => $course,
    'revision' => (int)$item->revision,
    'teacher_ids' => [$teacherId]
]), 'A published course can be assigned to the teacher');
file_put_contents(dirname($root) . '/editorial-fixture.json', json_encode([
    'course' => $course,
    'version' => $draft,
    'teacher' => $teacherId,
    'teacher_author' => (int) $teacher->getItem($teacherId)->created_by,
    'field' => $fieldId
], JSON_THROW_ON_ERROR));
echo json_encode(['editorial_checks' => $checks,'status' => 'passed']) . PHP_EOL;
