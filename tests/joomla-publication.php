<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-publication.functions.php';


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

require_once __DIR__ . '/helpers/joomla-publication.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-publication.bootstrap-defines-02.php';

use Joomla\CMS\Factory;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Document\FactoryInterface;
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
// Site MVC views run under this administrator CLI harness; provide the
// application pathway service that their public breadcrumb helper expects.
$container->set('AdministratorPathway', new \Joomla\CMS\Pathway\Pathway());
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException('Test Joomla operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$app->getSession()->set('user', $app->getIdentity());
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();


$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$catalog = $component->getCatalogService();
$actor = $app->getIdentity();
$catid = (int) $db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$data = ['id' => 0,'title' => 'Publication fixture','alias' => 'publication-test','catid' => $catid,'language' => '*',
    'catalog_access' => 1,'content_access' => 2,'enrollment_mode' => 'auto','presentation_description'
        => '<p>Course presentation for the publication fixture.</p>',
    'presentation_difficulty' => 'beginner','presentation_estimated_minutes' => '45','summary'
        => 'Public summary','revision' => 1];
if (!$model->save($data)) {
    throw new \RuntimeException('Publication fixture failed: ' . $model->getError());
}
$course = (int) $model->getState('course.id');
$version = $authoring->createDraft($actor, $course, 1);
$checks = 0;
$writeFixture = static function (
    string $table,
    object $record,
    string $key = 'id',
    bool $nulls = false
) use ($db): void {
    $db->updateObject($table, $record, $key, $nulls);
};






$materialChanges = new \ReflectionMethod(
    \Jlms\Component\Jlms\Administrator\Application\PublicationImpact::class,
    'materialChanges'
);
$original = ['title' => 'Handout', 'ordering' => 3, 'asset_id' => 10, 'sha256' => 'before', 'status' => 'ready'];
$replacement = array_replace($original, ['asset_id' => 11, 'sha256' => 'after']);
$diff = $materialChanges->invoke(null, ['lesson-a:10:1' => $original], ['lesson-a:11:1' => $replacement]);
pubExpect(
    $diff['changed'] === 1 && $diff['added'] === 0 && $diff['removed'] === 0
    && $diff['details'][0]['previous_file'] === 10 && $diff['details'][0]['current_file'] === 11,
    'material replacement reports one change and the two immutable file identifiers'
);
$diff = $materialChanges->invoke(null, ['lesson-a:10:1' => $original], ['lesson-b:11:1' => $replacement]);
pubExpect(
    $diff['changed'] === 0 && $diff['added'] === 1 && $diff['removed'] === 1,
    'different material scopes stay separate'
);
$second = array_replace($original, ['asset_id' => 12]);
$diff = $materialChanges->invoke(
    null,
    ['lesson-a:10:1' => $original, 'lesson-a:12:1' => $second],
    ['lesson-a:11:1' => $replacement]
);
pubExpect(
    $diff['changed'] === 0 && $diff['added'] === 1 && $diff['removed'] === 2,
    'ambiguous material matches stay separate'
);

$guest = new \Joomla\CMS\User\User();
pubExpect(
    $catalog->publicTags($guest, 'en-GB', $catid) === [],
    'public tag choices exclude courses that are still drafts'
);
$hidden = static function () use ($catalog, $guest, $course): bool {
    try {
        $catalog->course($guest, 'en-GB', $course);
    } catch (\RuntimeException $error) {
        return $error->getCode() === 404;
    }
    return false;
};
pubExpect($hidden(), 'draft absent from public direct lookup');
pubDenied(fn()=>pubTransition(), 'empty structure rejected');
pubExpect(!(int)$db->setQuery(('SELECT COUNT(*) FROM #__workflow_associations WHERE '
    . 'extension=\'com_jlms.course\' AND item_id=') . $course)
        ->loadResult(), 'failed publish has no workflow side effects');
$module = $authoring->saveModule($actor, pubScope() + ['id' => 0,'title' => 'Published chapter']);
$app->loadLanguage();
\Joomla\CMS\Plugin\PluginHelper::importPlugin('system', 'fields');
$fieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
if (
    !$fieldModel->save(['id' => 0,'context' => 'com_jlms.lesson','title' => 'Lesson reference','label'
        => 'Lesson reference','name' => 'lesson-reference','type' => 'text',
    'state' => 1,'access' => 2,'language' => '*','group_id' => 0,'default_value' => '','description'
        => '','params' => ['showlabel' => 1],'fieldparams' => ['filter' => 'string']])
) {
    throw new \RuntimeException('Native lesson field fixture failed: ' . $fieldModel->getError());
}
$lessonField = (int)$fieldModel->getState('field.id');
$lessonLocaleFields = [];
foreach (['en-GB' => 'lesson-reference-en', 'it-IT' => 'lesson-reference-it'] as $locale => $name) {
    if (
        !$fieldModel->save(['id' => 0, 'context' => 'com_jlms.lesson', 'title' => $name, 'label' => $name,
            'name' => $name, 'type' => 'text', 'state' => 1, 'access' => 2, 'language' => $locale,
            'group_id' => 0, 'default_value' => '', 'description' => '', 'params' => [],
            'fieldparams' => ['filter' => 'string']])
    ) {
        throw new \RuntimeException('Localized lesson field fixture failed: ' . $fieldModel->getError());
    }
    $lessonLocaleFields[$locale] = (int) $fieldModel->getState('field.id');
}
$englishCurriculumModel = $factory->createModel('Curriculum', 'Administrator', ['ignore_request' => true]);
$italianCurriculumModel = $factory->createModel('Curriculum', 'Administrator', ['ignore_request' => true]);
$englishLessonForm = $englishCurriculumModel->getLessonForm('en-GB');
$italianLessonForm = $italianCurriculumModel->getLessonForm('it-IT');
pubExpect(
    $englishLessonForm->getField('lesson-reference-en', 'com_fields') !== false
    && $englishLessonForm->getField('lesson-reference-it', 'com_fields') === false
    && $italianLessonForm->getField('lesson-reference-it', 'com_fields') !== false
    && $italianLessonForm->getField('lesson-reference-en', 'com_fields') === false,
    'lesson form exposes only fields matching the selected content language plus neutral fields'
);
foreach (['course' => 'Course context fixture', 'teacher' => 'Teacher context fixture'] as $section => $title) {
    if (
        !$fieldModel->save(['id' => 0,'context' => 'com_jlms.' . $section,'title' => $title,'label' => $title,
        'name' => $section . '-context-fixture','type' => 'text','state' => 1,'access' => 1,'language'
            => '*','group_id' => 0,
        'default_value' => '','description' => '','params' => [],'fieldparams' => ['filter' => 'string']])
    ) {
        throw new \RuntimeException('Native context fixture failed: ' . $fieldModel->getError());
    }
}

pubDenied(
    fn() => $authoring->saveLesson($actor, pubScope() + ['id' => 0, 'module_id' => $module, 'title'
        => 'Wrong-language lesson', 'kind' => 'text', 'required' => '1', 'body' => '<p>Wrong locale</p>',
        'com_fields' => ['lesson-reference-it' => 'ITALIAN_VALUE']]),
    'COM_JLMS_INVALID_INPUT'
);
$lesson = $authoring->saveLesson($actor, pubScope() + ['id' => 0,'module_id' => $module,'title'
    => 'Published lesson','kind' => 'text','required' => '1',
    'body' => '<p>SECRET_LESSON_BODY</p>','public_preview' => '1','com_fields' => ['lesson-reference'
        => 'LESSON_FIELD_SNAPSHOT', 'lesson-reference-en' => 'LESSON_FIELD_EN']]);
pubDenied(fn()=>pubTransition(), 'public preview requires explicit course setting');
$authoring->saveTeachingRules($actor, pubScope() + ['mode' => 'learning','sequence_mode'
    => 'free','video_threshold' => '90','public_previews' => '1']);

$reviewChoice = null;
foreach ($publication->transitions($actor, $course, $version) as $candidate) {
    $options = new \Joomla\Registry\Registry($candidate->options);
    if ((string)$options->get('jlms_action', '') === 'review') {
        $reviewChoice = $candidate;
        break;
    }
}
pubExpect((bool)$reviewChoice, 'native workflow exposes a review transition for the course version');
$publication->transition(
    $actor,
    $course,
    $version,
    pubRevision('courses', $course),
    pubRevision('course_versions', $version),
    (int)$reviewChoice->id
);
pubExpect($publication->isInReview($course), 'course version enters native review');
$reviewedLesson = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE id=' . (int)$lesson)->loadObject();
$lessonWriteDeniedInReview = false;
try {
    $authoring->saveLesson($actor, pubScope() + [
        'id' => $lesson,
        'revision' => (int)$reviewedLesson->revision,
        'module_id' => $module,
        'title' => 'Edited during review',
        'kind' => 'text',
        'required' => '1',
        'body' => '<p>Must remain unchanged during review</p>',
    ]);
} catch (\DomainException $error) {
    $lessonWriteDeniedInReview = $error->getMessage() === 'COM_JLMS_VERSION_IN_REVIEW';
}
$lessonAfterReview = $db->setQuery('SELECT * FROM #__jlms_lessons WHERE id=' . (int)$lesson)->loadObject();
pubExpect(
    $lessonWriteDeniedInReview
    && (int)$lessonAfterReview->revision === (int)$reviewedLesson->revision
    && $lessonAfterReview->body === $reviewedLesson->body,
    'CORE-15: lesson writes are rejected without mutation while its course version is in review'
);
$moduleBeforeReview = $db->setQuery('SELECT * FROM #__jlms_modules WHERE id=' . (int)$module)->loadObject();
$moduleWriteDeniedInReview = false;
try {
    $authoring->saveModule($actor, pubScope() + [
        'id' => $module,
        'revision' => (int)$moduleBeforeReview->revision,
        'title' => 'Edited module during review',
    ]);
} catch (\DomainException $error) {
    $moduleWriteDeniedInReview = $error->getMessage() === 'COM_JLMS_VERSION_IN_REVIEW';
}
$moduleAfterReview = $db->setQuery('SELECT * FROM #__jlms_modules WHERE id=' . (int)$module)->loadObject();
pubExpect(
    $moduleWriteDeniedInReview
    && (int)$moduleAfterReview->revision === (int)$moduleBeforeReview->revision
    && $moduleAfterReview->title === $moduleBeforeReview->title,
    'CORE-15: programme writes are rejected without mutation while its course version is in review'
);
$returnChoice = null;
foreach ($publication->transitions($actor, $course, $version) as $candidate) {
    $options = new \Joomla\Registry\Registry($candidate->options);
    if ((string)$options->get('jlms_action', '') === 'return') {
        $returnChoice = $candidate;
        break;
    }
}
pubExpect((bool)$returnChoice, 'native workflow exposes return from review to draft');
$publication->transition(
    $actor,
    $course,
    $version,
    pubRevision('courses', $course),
    pubRevision('course_versions', $version),
    (int)$returnChoice->id
);
pubExpect(!$publication->isInReview($course), 'course version returns to draft and unlocks authoring');
pubExpect(
    (string)$db->setQuery('SELECT value FROM #__fields_values WHERE field_id=' . $lessonField . ' AND item_id='
        . $db->quote((string)$lesson))->loadResult() === 'LESSON_FIELD_SNAPSHOT',
    'native custom field value saved with draft lesson'
);
$courseFieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
if (
    !$courseFieldModel->save(['id' => 0,'context' => 'com_jlms.course','title' => 'Course reference','label'
        => 'Course reference','name' => 'course-reference','type' => 'text',
    'state' => 1,'access' => 2,'language' => '*','group_id' => 0,'default_value' => '','description'
        => '','params' => ['showlabel' => 1],'fieldparams' => ['filter' => 'string']])
) {
    throw new \RuntimeException('Native course field fixture failed: ' . $courseFieldModel->getError());
}
$courseField = (int)$courseFieldModel->getState('field.id');
if (!$courseFieldModel->setFieldValue($courseField, $course, 'COURSE_FIELD_SNAPSHOT')) {
    throw new \RuntimeException('Native course field value fixture failed.');
}
pubExpect(
    (string)$db->setQuery('SELECT value FROM #__fields_values WHERE field_id=' . $courseField . ' AND item_id='
        . $db->quote((string)$course))->loadResult() === 'COURSE_FIELD_SNAPSHOT',
    'native custom field value saved for the course'
);
pubDenied(fn()=>pubTransition(1), 'stale publication revision rejected');
$choices = $publication->transitions($actor, $course);
pubDenied(fn()=>$publication->transition(
    $guest,
    $course,
    $version,
    pubRevision('courses', $course),
    pubRevision('course_versions', $version),
    (int)$choices[0]->id
), 'guest publication denied');
// A draft video is valid authoring input but not a publishable lesson yet.
$video = $authoring->saveLesson($actor, pubScope() + ['id' => 0,'module_id' => $module,'title'
    => 'Unsupported video','kind' => 'video','required' => '0','body' => '','provider_key'
        => 'youtube','source_reference' => 'dQw4w9WgXcQ']);
pubDenied(fn()=>pubTransition(), 'unsupported video blocks entire publication');
$authoring->deleteItem($actor, 'lesson', pubScope() + ['id' => $video,'revision' => 1,'confirmation' => '1']);
// A required lesson must have a non-empty overlap with the published course window.
$lessonOpen = gmdate('Y-m-d H:i:s', time() + 7200);
$courseClose = gmdate('Y-m-d H:i:s', time() + 3600);
$authoring->saveLesson($actor, pubScope() + ['id' => $lesson,'revision' => 1,'module_id' => $module,'title'
    => 'Published lesson','kind' => 'text',
    'required' => '1','body' => '<p>SECRET_LESSON_BODY</p>','public_preview' => '1','publish_up' => $lessonOpen]);
$writeFixture('#__jlms_courses', (object)['id' => $course,'publish_down' => $courseClose], 'id');
$unreachableRejected = false;
try {
    $publication->transition(
        $actor,
        $course,
        $version,
        pubRevision('courses', $course),
        pubRevision('course_versions', $version),
        (int)$publication->transitions($actor, $course)[0]->id
    );
} catch (\DomainException $error) {
    $unreachableRejected = $error->getMessage() === 'COM_JLMS_LESSON_UNREACHABLE';
}
pubExpect($unreachableRejected, 'publication rejects a required lesson outside the course window');
$writeFixture('#__jlms_courses', (object)['id' => $course,'publish_down' => null], 'id', true);
$authoring->saveLesson($actor, pubScope() + ['id' => $lesson,'revision' => 2,'module_id' => $module,'title'
    => 'Published lesson','kind' => 'text',
    'required' => '1','body' => '<p>SECRET_LESSON_BODY</p>','public_preview' => '1','publish_up'
        => '','publish_down' => '']);
$writeFixture('#__jlms_lessons', (object)['id' => $lesson,'release_after_days' => 5], 'id');
$optionalEntry = $authoring->saveLesson($actor, pubScope() + [
    'id' => 0, 'module_id' => $module, 'title' => 'Optional day-zero lesson', 'kind' => 'text',
    'required' => '0', 'body' => '<p>Optional entry.</p>',
]);
$publicationBlockers = static function () use ($authoring, $actor, $course, $version): array {
    $outline = $authoring->outline($actor, $course, $version, true);
    return \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $outline['course'],
        $outline['modules'],
        $outline['lessons'],
        $outline['attachments'],
        false,
        $authoring->teachingRules($actor, $course, $version),
        [],
        $outline['prerequisites']
    )['blockers'];
};
// Simulate an existing draft text lesson with legacy empty markup.
$invalidText = 'COM_JLMS_PUBLICATION_TEXT_INVALID';
pubExpect(!in_array($invalidText, $publicationBlockers(), true), 'Preflight accepts valid text lessons');
$invalidTextLesson = (object) ['id' => $optionalEntry, 'body' => '<p> </p>'];
$writeFixture('#__jlms_lessons', $invalidTextLesson, 'id');
try {
    pubExpect(in_array($invalidText, $publicationBlockers(), true), 'Preflight flags invalid legacy text');
    $outline = $authoring->outline($actor, $course, $version, true);
    foreach ($outline['lessons'] as $outlineLesson) {
        pubExpect(!property_exists($outlineLesson, 'body'), 'Draft outline does not return text bodies');
    }
    $textRejected = false;
    try {
        $publication->transition(
            $actor,
            $course,
            $version,
            pubRevision('courses', $course),
            pubRevision('course_versions', $version),
            (int) $publication->transitions($actor, $course)[0]->id
        );
    } catch (\DomainException $error) {
        $textRejected = $error->getMessage() === $invalidText;
    }
    pubExpect($textRejected, 'Publication rejects the same invalid text lesson with the same diagnostic');
} finally {
    $restoredTextLesson = (object) ['id' => $optionalEntry, 'body' => '<p>Optional entry.</p>'];
    $writeFixture('#__jlms_lessons', $restoredTextLesson, 'id');
}
pubExpect(!in_array($invalidText, $publicationBlockers(), true), 'Preflight clears the blocker after text is restored');
pubExpect(
    in_array('COM_JLMS_REQUIRED_INITIAL_LESSON_REQUIRED', $publicationBlockers(), true),
    'draft preflight rejects a delayed required lesson even when an optional lesson opens on day zero'
);
$dripWithoutEntryRejected = false;
try {
    $publication->transition(
        $actor,
        $course,
        $version,
        pubRevision('courses', $course),
        pubRevision('course_versions', $version),
        (int)$publication->transitions($actor, $course)[0]->id
    );
} catch (\DomainException $error) {
    $dripWithoutEntryRejected = $error->getMessage() === 'COM_JLMS_REQUIRED_INITIAL_LESSON_REQUIRED';
}
pubExpect($dripWithoutEntryRejected, 'publication rejects a programme with no required day-zero entry lesson');
$writeFixture('#__jlms_lessons', (object)['id' => $lesson,'release_after_days' => null], 'id', true);
pubExpect(
    !in_array('COM_JLMS_REQUIRED_INITIAL_LESSON_REQUIRED', $publicationBlockers(), true),
    'draft preflight clears the day-zero blocker when the required lesson delay is removed'
);
$laterRequired = $authoring->saveLesson($actor, pubScope() + [
    'id' => 0, 'module_id' => $module, 'title' => 'Later required lesson', 'kind' => 'text',
    'required' => '1', 'body' => '<p>Later required lesson.</p>',
]);
$sequence = ['mode' => 'learning', 'sequence_mode' => 'sequential', 'public_previews' => '1'];
$authoring->saveTeachingRules($actor, pubScope() + $sequence);
$writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'release_after_days' => 1], 'id');
$sequenceBlocker = 'COM_JLMS_SEQUENTIAL_INITIAL_LESSON_REQUIRED';
pubExpect(in_array($sequenceBlocker, $publicationBlockers(), true), 'Preflight checks the actual sequential entry');
$expectScheduleBlocker = static function (string $expected): void {
    try {
        pubTransition();
    } catch (\DomainException $error) {
        pubExpect($error->getMessage() === $expected, 'Publication returns the same schedule blocker as preflight');
        return;
    }
    pubExpect(false, 'An unusable programme must remain a draft');
};
$expectScheduleBlocker($sequenceBlocker);
$writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'release_after_days' => null], 'id', true);
$delayed = (object) ['id' => $laterRequired, 'release_after_days' => 1,
    'publish_down' => gmdate('Y-m-d H:i:s', time() + 7200)];
$writeFixture('#__jlms_lessons', $delayed, 'id');
$windowBlocker = 'COM_JLMS_LESSON_UNREACHABLE';
pubExpect(in_array($windowBlocker, $publicationBlockers(), true), 'Required drip beyond the cutoff is blocked');
$expectScheduleBlocker($windowBlocker);
pubExpect(
    $db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $version)->loadResult() === 'draft',
    'Failed schedule checks leave the draft editable'
);
$delayed->publish_down = gmdate('Y-m-d H:i:s', time() + 172800);
$writeFixture('#__jlms_lessons', $delayed, 'id');
pubExpect(
    !array_intersect([$windowBlocker, $sequenceBlocker], $publicationBlockers()),
    'A delayed later step still fits once the closing time is moved'
);
$authoring->saveTeachingRules($actor, pubScope() + array_replace($sequence, ['sequence_mode' => 'free']));
$authoring->deleteItem($actor, 'lesson', pubScope() + [
    'id' => $laterRequired, 'revision' => 1, 'confirmation' => '1',
]);
$authoring->deleteItem($actor, 'lesson', pubScope() + ['id' => $optionalEntry,'revision' => 1,'confirmation' => '1']);
$writeFixture('#__jlms_lessons', (object)['id' => $lesson,'kind' => 'document'], 'id');
$missingDocumentReported = false;
try {
    pubTransition();
} catch (\Jlms\Component\Jlms\Administrator\Application\DocumentPublicationException $error) {
    $missingDocumentReported = $error->getMessage() === 'COM_JLMS_DOCUMENT_MATERIAL_REQUIRED'
        && $error->lessonTitle === 'Published lesson';
}
pubExpect($missingDocumentReported, 'publication identifies the document lesson missing its private material');
pubExpect(
    $db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $version)->loadResult() === 'draft',
    'missing document material leaves the course version in draft'
);
$writeFixture('#__jlms_lessons', (object)['id' => $lesson,'kind' => 'text'], 'id');
// CORE-23: simulate an independent Joomla subscriber using the public contract.
$publicEvents = [];
$publicEventListener = static function (\Jlms\Contracts\Event\CourseTransitionEvent $event) use (
    &$publicEvents,
    $db,
    $publication,
    $course,
    $version
): void {
    $payload = $event->getArguments();
    $committed = $db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $version)->loadResult();
    $denied = false;
    try {
        $publication->transition(
            new \Joomla\CMS\User\User(),
            $course,
            $version,
            pubRevision('courses', $course),
            pubRevision('course_versions', $version),
            (int) $payload['transitionId']
        );
    } catch (\DomainException $error) {
        $denied = $error->getMessage() === 'JERROR_ALERTNOAUTHOR';
    }
    $publicEvents[] = [$payload, $committed, $denied];
};
$app->getDispatcher()->addListener(\Jlms\Contracts\Event\CourseTransitionEvent::NAME, $publicEventListener);
// Native plugin veto must roll back frozen version, pointer and edition as one unit.
$veto = static function ($event): void {
    if ($event->getArgument('extension') === 'com_jlms.course') {
        $event->setStopTransition();
    }
};
$app->getDispatcher()->addListener('onWorkflowBeforeTransition', $veto);
pubDenied(fn()=>pubTransition(), 'workflow veto aborts publication');
$app->getDispatcher()->removeListener('onWorkflowBeforeTransition', $veto);
pubExpect($db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $version)->loadResult() === 'draft'
    && !(int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_editions WHERE course_id=' . $course)
        ->loadResult(), 'veto rolls back teaching snapshot and default edition');
// The core Workflow helper does not propagate a false model result; the service must.
$afterVeto = static function ($event): void {
    if ($event->getContext() === 'com_jlms.course') {
        $event->addResult(false);
    }
};
$app->getDispatcher()->addListener('onContentChangeState', $afterVeto);
pubDenied(fn()=>pubTransition(), 'failed native state callback rolls back publication');
$app->getDispatcher()->removeListener('onContentChangeState', $afterVeto);
pubExpect($hidden(), 'failed state callback leaves public course hidden');
$beforeLog = (int) $db->setQuery(("SELECT COUNT(*) FROM #__action_logs WHERE "
    . "extension='com_jlms.course' AND item_id=") . (int) $course)->loadResult();
pubExpect($publicEvents === [], 'CORE-23: no public notification for rolled-back transitions');
pubTransition();
$app->getDispatcher()->removeListener(\Jlms\Contracts\Event\CourseTransitionEvent::NAME, $publicEventListener);
pubExpect(count($publicEvents) === 1, 'CORE-23: independent subscriber receives exactly one committed event');
[$payload, $committed, $denied] = $publicEvents[0];
pubExpect(
    array_keys($payload) === ['actorId', 'courseId', 'versionId', 'transitionId', 'action']
    && $payload['actorId'] === (int) $actor->id && $payload['courseId'] === $course
    && $payload['versionId'] === $version && $payload['action'] === 'publish'
    && is_int($payload['transitionId']) && $payload['transitionId'] > 0
    && $committed === 'published' && $denied,
    'CORE-23: minimal committed payload and subscriber cannot bypass publication authorization'
);
$publishedLog = $db->setQuery(("SELECT message FROM #__action_logs WHERE "
    . "extension='com_jlms.course' AND item_id=") . (int) $course . " ORDER BY id DESC LIMIT 1")->loadResult();
pubExpect(
    (int) $db->setQuery("SELECT COUNT(*) FROM #__action_logs WHERE extension='com_jlms.course' AND item_id="
        . (int) $course)->loadResult() === $beforeLog + 1
    && is_string($publishedLog) && str_contains($publishedLog, '"action":"publish"'),
    'CORE-17: exactly one native Joomla actionlog event for committed publication; no entry for vetoed transactions'
);
$frozen = $db->setQuery('SELECT * FROM #__jlms_course_versions WHERE id=' . $version)->loadObject();
pubExpect($frozen->status === 'published' && strlen($frozen->structure_hash) === 64 && $frozen
    ->published_at !== null, 'publication freezes hash and timestamp');
$writeFixture('#__jlms_courses', (object)['id' => $course,'content_access' => 1], 'id');
$previousSiteRoot = \Joomla\CMS\Uri\Uri::root(true);
try {
    // In CLI Joomla derives the base from REQUEST_URI rather than the script directory.
    // Model the HTTP administrator application's frontend root for the native site router.
    \Joomla\CMS\Uri\Uri::root(true, '');
    $queuedMailBefore = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_mail_queue')->loadResult();
    $preview = $component->getCourseAnnouncementService()->preview($actor, $course);
    $previewBody = $preview['body_text'] . $preview['body_html'];
    $previewCourseUrl = (string) ($preview['template_data']['COURSE_URL'] ?? '');
    $previewCoursePath = (string) parse_url($previewCourseUrl, PHP_URL_PATH);
    pubExpect(
        $previewCoursePath !== ''
        && !str_contains($previewCoursePath, '/administrator/')
        && str_contains($preview['body_text'], $previewCourseUrl)
        && str_contains(
            $preview['body_html'],
            htmlspecialchars($previewCourseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        ),
        'announcement preview uses the same public course URL in text and HTML'
    );
    pubExpect(
        $preview['eligible']
        && str_contains($preview['body_text'], 'Course presentation for the publication fixture.')
        && str_contains($preview['body_html'], 'Course presentation for the publication fixture.')
        && str_contains($preview['body_html'], '45 min')
        && !preg_match('/\{(?:COURSE_DESCRIPTION|COURSE_DURATION|COURSE_START_DATE|CONTACT_EMAIL)\}/', $previewBody)
        && (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_mail_queue')->loadResult() === $queuedMailBefore,
        'announcement preview resolves public context and blanks unset recognized placeholders without notifying'
    );
    // MAIL-11: exercise the controller's actual service after an operator confirms the preview.
    $announcementFixtureUser = new \Joomla\CMS\User\User();
    $announcementUserData = [
        'name' => 'CI Announcement Recipient',
        'username' => 'ciannouncementrecipient',
        'email' => 'ciannouncementrecipient@example.invalid',
        'groups' => [2],
        'password' => 'Ci-only-Announcement-Password-2026',
        'password2' => 'Ci-only-Announcement-Password-2026',
    ];
    if (!$announcementFixtureUser->bind($announcementUserData) || !$announcementFixtureUser->save()) {
        throw new \RuntimeException('MAIL-11 could not create the synthetic announcement recipient.');
    }
    $announcementUserId = (int) $announcementFixtureUser->id;
    $announcementService = $component->getCourseAnnouncementService();
    $announcementQueueScope = "template_id='com_jlms.course.published' AND course_id=" . (int) $course;
    $announcementConsentScope = 'user_id=' . $announcementUserId;
    try {
        $db->setQuery(
            "INSERT INTO #__jlms_mail_consents (user_id,state,origin,policy_version,requested_at,confirmed_at)"
            . " VALUES (" . $announcementUserId . ",'confirmed','dashboard','ci-test',UTC_TIMESTAMP(),UTC_TIMESTAMP())"
        )->execute();
        $announcementBaseline = $announcementService->preview($actor, $course);
        $announcementCount = $announcementService->notify($actor, $course);
        $announcementRows = $db->setQuery(
            'SELECT recipient_user_id,state FROM #__jlms_mail_queue WHERE ' . $announcementQueueScope
        )->loadAssocList();
        pubExpect(
            $announcementCount === (int) $announcementBaseline['eligible_count']
                && count($announcementRows) === $announcementCount
                && count(array_filter(
                    $announcementRows,
                    static fn (array $row): bool =>
                        (int) $row['recipient_user_id'] === $announcementUserId && $row['state'] === 'pending'
                )) === 1,
            'MAIL-11 confirmation queues the valid active consent recipient exactly once'
        );
        try {
            $announcementService->notify($actor, $course);
            throw new \LogicException('MAIL-11 duplicate announcement should not be queued.');
        } catch (\RuntimeException $error) {
            pubExpect(
                $error->getMessage() === 'COM_JLMS_COURSE_ANNOUNCEMENT_ALREADY_QUEUED'
                    && (int) $db->setQuery(
                        'SELECT COUNT(*) FROM #__jlms_mail_queue WHERE ' . $announcementQueueScope
                    )->loadResult() === $announcementCount,
                'MAIL-11 replay preserves the one campaign and its queued rows'
            );
        }
        // Probe the same pre-SMTP predicate without invoking the CI environment's mail transport.
        $announcementQueuedRecipient = $db->setQuery(
            'SELECT * FROM #__jlms_mail_queue WHERE ' . $announcementQueueScope
            . ' AND recipient_user_id=' . $announcementUserId
        )->loadObject();
        $announcementMailQueue = new \Jlms\Component\Jlms\Administrator\Infrastructure\MailQueue($db);
        $announcementEligibility = new \ReflectionMethod($announcementMailQueue, 'announcementEligible');
        pubExpect(
            $announcementEligibility->invoke($announcementMailQueue, $announcementQueuedRecipient) === true,
            'MAIL-11 confirmed recipient remains eligible immediately before SMTP'
        );
        $db->setQuery(
            "UPDATE #__jlms_mail_consents SET state='revoked' WHERE " . $announcementConsentScope
        )->execute();
        pubExpect(
            $announcementEligibility->invoke($announcementMailQueue, $announcementQueuedRecipient) === false,
            'MAIL-11 consent revocation invalidates the queued recipient before SMTP'
        );
    } finally {
        $db->setQuery('DELETE FROM #__jlms_mail_queue WHERE ' . $announcementQueueScope)->execute();
        $db->setQuery('DELETE FROM #__jlms_course_announcement_campaigns WHERE course_id=' . (int) $course)->execute();
        $db->setQuery('DELETE FROM #__jlms_mail_unsubscribe_tokens WHERE ' . $announcementConsentScope)->execute();
        $db->setQuery('DELETE FROM #__jlms_mail_consents WHERE ' . $announcementConsentScope)->execute();
        $announcementFixtureUser->delete();
    }
} finally {
    \Joomla\CMS\Uri\Uri::root(true, $previousSiteRoot);
    $writeFixture('#__jlms_courses', (object)['id' => $course,'content_access' => 2], 'id');
}
$courseSnapshot = json_decode((string)$frozen->fields_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
pubExpect(
    ($courseSnapshot['fields']['course-reference']['values'][0] ?? '') === 'COURSE_FIELD_SNAPSHOT',
    'publication freezes native course custom fields into the assigned teaching version'
);
$lessonSnapshot = json_decode(
    (string)$db->setQuery('SELECT fields_snapshot_json FROM #__jlms_lessons WHERE id=' . $lesson)->loadResult(),
    true,
    32,
    JSON_THROW_ON_ERROR
);
pubExpect(
    ($lessonSnapshot['fields']['lesson-reference']['id'] ?? 0) === $lessonField,
    'publication records stable native field identity with frozen lesson values'
);
pubExpect(($lessonSnapshot['fields']['lesson-reference']['values'][0]
    ?? '') === 'LESSON_FIELD_SNAPSHOT', 'publication freezes lesson custom field value');
pubExpect(
    ($lessonSnapshot['fields']['lesson-reference-en']['language'] ?? '') === 'en-GB'
    && ($lessonSnapshot['fields']['lesson-reference-en']['values'][0] ?? '') === 'LESSON_FIELD_EN',
    'publication freezes lesson custom field locale with its value'
);
pubExpect(
    (bool)$courseFieldModel->setFieldValue($courseField, $course, 'COURSE_FIELD_CURRENT_VALUE'),
    'course editorial field can change after publishing'
);
$unchangedCourseSnapshot = json_decode((string)$db
    ->setQuery('SELECT fields_snapshot_json FROM #__jlms_course_versions WHERE id=' . $version)
    ->loadResult(), true, 32, JSON_THROW_ON_ERROR);
pubExpect(
    ($unchangedCourseSnapshot['fields']['course-reference']['values'][0] ?? '') === 'COURSE_FIELD_SNAPSHOT',
    'later editorial field changes do not rewrite the frozen course snapshot'
);
pubExpect((int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_editions WHERE course_id=' . $course)
    ->loadResult() === 1, 'one default edition created');
$assoc = (new \Joomla\CMS\Workflow\Workflow('com_jlms.course', $app, $db))->getAssociation($course);
pubExpect((bool)$assoc, 'native workflow association exists');
$publicCourse = $catalog->course($guest, 'en-GB', $course);
pubExpect((int)$publicCourse->id === $course, 'published promotional course available without content level');
pubExpect(property_exists($publicCourse, 'catalog_access') && (int)$publicCourse
    ->catalog_access === 1, 'public course projection includes the catalog access level used by SEO metadata');

// CORE-11: exercise the course content event through the public MVC view.
$courseViewEvents = [];
$courseViewListener = static function (ContentPrepareEvent $event) use (&$courseViewEvents, $course): void {
    $item = $event->getItem();
    if ($event->getContext() !== 'com_jlms.course' || (int) ($item->id ?? 0) !== $course) {
        return;
    }
    $courseViewEvents[] = [$event->getContext(), (int) $item->id];
    $item->text .= '<strong>PUBLIC_COURSE_VIEW_PLUGIN</strong>'
        . '<script>CI_COURSE_VIEW_ACTIVE_SCRIPT</script>';
};
$app->getDispatcher()->addListener('onContentPrepare', $courseViewListener);
$previousCourseViewId = $app->getInput()->getInt('id', 0);
try {
    $app->getInput()->set('id', $course);
    $courseView = $factory->createView('Course', 'Site', 'Html');
    $courseView->addTemplatePath(dirname(__DIR__) . '/component/site/tmpl/course');
    $courseDocument = $container->get(FactoryInterface::class)->createDocument('html');
    $courseDocument->getWebAssetManager()->getRegistry()->addExtensionRegistryFile('com_jlms');
    $courseView->setDocument($courseDocument);
    $app->loadDocument($courseDocument);
    $courseView->setModel($factory->createModel('Course', 'Site', ['ignore_request' => true]), true);
    ob_start();
    try {
        $courseView->display();
    } finally {
        ob_end_clean();
    }
    $preparedCourseDescription = (string) ($courseView->item['presentation']['description'] ?? '');
    pubExpect(
        $courseViewEvents === [['com_jlms.course', $course]]
        && str_contains($preparedCourseDescription, '<strong>PUBLIC_COURSE_VIEW_PLUGIN</strong>')
        && !preg_match('/<script\\b|<iframe\\b/i', $preparedCourseDescription),
        'CORE-11 public course view dispatches content plugins and reapplies the HTML allowlist'
    );
} finally {
    $app->getDispatcher()->removeListener('onContentPrepare', $courseViewListener);
    $app->getInput()->set('id', $previousCourseViewId);
}
// Compare the persisted learning state, not just row counts, around public preview reads.
$previewLearningState = static function () use ($db): array {
    $state = [];
    foreach (
        ['enrollments', 'lesson_progress', 'progress_sessions', 'attempts', 'certificates',
            'certificate_documents'] as $table
    ) {
        $rows = $db->setQuery('SELECT * FROM #__jlms_' . $table)->loadAssocList();
        $encoded = array_map(static fn (array $row): string => json_encode($row, JSON_THROW_ON_ERROR), $rows);
        sort($encoded, SORT_STRING);
        $state[$table] = hash('sha256', implode("\n", $encoded));
    }
    return $state;
};
$beforePublicPreview = $previewLearningState();
$previewCounts = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $course)
    ->loadResult();
$previewAttemptCounts = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_attempts')->loadResult();
$publicPreview = $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson);
pubExpect(str_contains((string)$publicPreview->body, 'SECRET_LESSON_BODY'), ('explicitly selected text lesson is '
    . 'available as a public preview despite restricted full-content access'));
pubExpect((int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $course)
    ->loadResult() === $previewCounts
    && (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_attempts')
        ->loadResult() === $previewAttemptCounts, 'public preview creates no enrolment or quiz attempt');
// A published historical version may contain active markup authored before
// the stricter LES-02 editor contract. Public previews must sanitize on read.
$originalPreviewBody = (string) $db->setQuery(
    'SELECT body FROM #__jlms_lessons WHERE id=' . (int) $lesson
)->loadResult();
$writeFixture('#__jlms_lessons', (object) [
    'id' => $lesson,
    'body' => '<p>SAFE_PREVIEW_LEGACY</p><script>PRIVATE_LES_SCRIPT</script>'
        . '<iframe src="https://example.invalid/embed"></iframe>'
        . '<a href="https://example.invalid/?accessToken=TEST_CREDENTIAL">Unsafe link</a>'
        . '<a href="https://example.invalid/help">Safe link</a>',
], 'id');
$legacyPublicPreview = $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson);
pubExpect(
    str_contains($legacyPublicPreview->body, 'SAFE_PREVIEW_LEGACY')
    && str_contains($legacyPublicPreview->body, 'Safe link')
    && !preg_match('/<script|<iframe|TEST_CREDENTIAL/i', $legacyPublicPreview->body)
    && substr_count($legacyPublicPreview->body, 'href=') <= 1,
    'LES-02 public lesson preview strips historical active embeds and credential links'
);
$writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'body' => $originalPreviewBody], 'id');

$missingPreviewRejected = false;
try {
    $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson + 99999);
} catch (\RuntimeException $error) {
    $missingPreviewRejected = $error->getCode() === 404;
}
pubExpect($missingPreviewRejected, 'unselected lesson ID is not previewable');

 // A corrupt legacy schedule must be handled like an unavailable public lesson,
 // without returning an unhandled InvalidArgumentException or exposing its body.
$writeFixture('#__jlms_lessons', (object)['id' => $lesson, 'release_after_days' => 3651], 'id');
$invalidScheduleRejected = false;
try {
    $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson);
} catch (\RuntimeException $error) {
    $invalidScheduleRejected = $error->getCode() === 404;
}
pubExpect($invalidScheduleRejected, 'malformed public preview lesson schedule fails closed with 404');
$outlineAfterMalformed = $catalog->outline($guest, 'en-GB', $course);
pubExpect(
    !str_contains(json_encode($outlineAfterMalformed), 'SECRET_LESSON_BODY')
    && !in_array($lesson, array_map('intval', array_merge(...array_map(static fn (array $rows): array
        => array_map(static fn (object $row): int => (int) $row
            ->id, $rows), array_values($outlineAfterMalformed['lessons'] ?: [[]])))), true),
    'public outline cannot reveal protected lesson bodies on malformed schedule'
);
$writeFixture('#__jlms_lessons', (object)['id' => $lesson, 'release_after_days' => null], 'id', true);
pubExpect(
    str_contains((string) $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson)->body, 'SECRET_LESSON_BODY'),
    'valid restored schedule permits only the explicitly selected text preview'
);

$previewOriginalKind = (string) $db->setQuery(
    'SELECT kind FROM #__jlms_lessons WHERE id=' . (int) $lesson
)->loadResult();
try {
    $writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'kind' => 'document'], 'id', true);
    pubExpect(
        (int) $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson)->id === $lesson,
        'an explicitly selected available document lesson can be previewed anonymously'
    );
    $writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'kind' => 'audio'], 'id', true);
    $audioPreviewDenied = false;
    try {
        $catalog->publicLessonPreview($guest, 'en-GB', $course, $lesson);
    } catch (\RuntimeException $error) {
        $audioPreviewDenied = $error->getCode() === 404;
    }
    pubExpect($audioPreviewDenied, 'audio lessons remain excluded from anonymous preview');
} finally {
    $writeFixture('#__jlms_lessons', (object) ['id' => $lesson, 'kind' => $previewOriginalKind], 'id', true);
}

// CORE-11: the public preview model dispatches content plugins only after the
// preview service has accepted the selected, currently available lesson.
$previewOriginalBody = (string) $db->setQuery(
    'SELECT body FROM #__jlms_lessons WHERE id=' . (int) $lesson
)->loadResult();
$writeFixture('#__jlms_lessons', (object) [
    'id' => $lesson,
    'body' => '<p>CI_PUBLIC_PREVIEW_PLUGIN_MARKER</p>',
], 'id');
$previewPluginDispatches = [];
$app->getDispatcher()->addListener(
    'onContentPrepare',
    static function (\Joomla\CMS\Event\Content\ContentPrepareEvent $event) use (
        &$previewPluginDispatches
    ): void {
        if ($event->getContext() !== 'com_jlms.lesson') {
            return;
        }
        $item = $event->getItem();
        if (!str_contains((string) ($item->text ?? ''), 'CI_PUBLIC_PREVIEW_PLUGIN_MARKER')) {
            return;
        }
        $previewPluginDispatches[] = [
            'id' => (int) ($item->id ?? 0),
            'keys' => array_keys(get_object_vars($item)),
        ];
        $item->text = str_replace(
            'CI_PUBLIC_PREVIEW_PLUGIN_MARKER',
            '<strong>PREPARED_PUBLIC_PREVIEW</strong><script>CI_PREVIEW_ACTIVE_SCRIPT</script>',
            (string) $item->text
        );
    }
);
$previewInput = $app->getInput();
$previousPreviewCourseId = $previewInput->getInt('course_id', 0);
$previousPreviewLessonId = $previewInput->getInt('lesson_id', 0);
$previewIdentity = $app->getIdentity();
try {
    $previewInput->set('course_id', $course);
    $previewInput->set('lesson_id', $lesson);
    $previewModel = $factory->createModel('Lessonpreview', 'Site', ['ignore_request' => true]);
    $preparedPublicPreview = $previewModel->getItem();
    $preparedPreviewBody = (string) $preparedPublicPreview['lesson']->body;
    pubExpect(
        str_contains($preparedPreviewBody, '<strong>PREPARED_PUBLIC_PREVIEW</strong>')
        && !preg_match('/<script\\b|<iframe\\b/i', $preparedPreviewBody),
        'CORE-11 public lesson preview dispatches content plugins and reapplies the HTML allowlist'
    );
    pubExpect(
        $previewPluginDispatches === [[
            'id' => $lesson,
            'keys' => ['id', 'text', 'catid', 'language', 'title', 'jcfields'],
        ]],
        'CORE-11 public lesson preview passes only public editorial metadata to content plugins'
    );

    foreach (['course_id' => $course, 'lesson_id' => $lesson] as $key => $validId) {
        $previewInput->set($key, (string) $validId . 'x');
        $malformedPreviewRejected = false;
        try {
            $previewModel->getItem();
        } catch (\RuntimeException $error) {
            $malformedPreviewRejected = $error->getCode() === 404;
        }
        pubExpect($malformedPreviewRejected, 'EDGE-02 malformed preview ID cannot select another object');
        $previewInput->set($key, $validId);
    }
    $previewInput->set('lesson_id', $lesson + 99999);
    $unavailablePreviewRejected = false;
    try {
        $previewModel->getItem();
    } catch (\RuntimeException $error) {
        $unavailablePreviewRejected = $error->getCode() === 404;
    }
    pubExpect(
        $unavailablePreviewRejected && count($previewPluginDispatches) === 1,
        'CORE-11 unavailable public lesson preview is rejected before content plugin dispatch'
    );
} finally {
    $writeFixture('#__jlms_lessons', (object) [
        'id' => $lesson,
        'body' => $previewOriginalBody,
    ], 'id', true);
    $previewInput->set('course_id', $previousPreviewCourseId);
    $previewInput->set('lesson_id', $previousPreviewLessonId);
    $app->loadIdentity($previewIdentity);
}

pubExpect(
    $previewLearningState() === $beforePublicPreview,
    'EDGE-02 public preview reads and rejected requests leave learning and certificate rows unchanged'
);

$learnerEnrollment = $component->getLearningService()->start($actor, 'en-GB', $course, str_repeat('r', 40));
$classroom = $component->getLearningService()->classroom($actor, 'en-GB', $learnerEnrollment, $lesson);
pubExpect(
    ($classroom['lesson']->custom_fields[0]['values'][0] ?? '') === 'LESSON_FIELD_SNAPSHOT',
    'assigned classroom renders frozen lesson custom field value'
);
pubExpect(
    !str_contains(json_encode($catalog->outline($guest, 'en-GB', $course)), 'SECRET_LESSON_BODY'),
    'public outline contains no protected body'
);
pubDenied(fn()=>$authoring->saveModule($actor, pubScope() + ['id' => 0,'title'
    => 'Change history']), 'published authoring is immutable');
$ids = [$course];
pubExpect(!$model->publish($ids, 0), 'direct state change bypass rejected');
// Current category/access/language/date must be rechecked without a stale shared cache.
foreach (
    [['catalog_access',2],['language','it-IT'],['publish_up','2099-01-01 00:00:00'],['publish_down'
    ,'2000-01-01 00:00:00']] as [$field,$value]
) {
    $writeFixture('#__jlms_courses', (object)['id' => $course,$field => $value], 'id', true);
    pubExpect($hidden(), 'current ' . $field . ' hides direct lookup');
    $writeFixture('#__jlms_courses', (object)['id' => $course,$field => match ($field) {
        'catalog_access'=>1,'language'=>'*',default=>null
    }], 'id', true);
}
$writeFixture('#__categories', (object)['id' => $catid,'published' => 0], 'id');
pubExpect($hidden(), 'unpublished category hides course');
$writeFixture('#__categories', (object)['id' => $catid,'published' => 1], 'id');
// Test a restricted ancestor through a real nested category.
$child = new \Joomla\CMS\Table\Category($db);
$child->setLocation($catid, 'last-child');
$child->bind(['title' => 'Child category','description' => '','alias' => 'publication-child','extension'
    => 'com_jlms.course','published' => 1,'access' => 1,'language' => '*','params' => '{}','metadata' => '{}']);
if (!$child->check() || !$child->store()) {
    throw new \RuntimeException('Child category fixture failed');
}
$writeFixture('#__jlms_courses', (object)['id' => $course,'catid' => (int)$child->id], 'id');
$writeFixture('#__categories', (object)['id' => $catid,'access' => 2], 'id');
pubExpect($hidden(), 'restricted ancestor hides direct course URL');
$writeFixture('#__categories', (object)['id' => $catid,'access' => 1], 'id');
pubExpect((bool)$catalog->course($guest, 'en-GB', $course), 'restored ancestor visibility is current');
$filtered = $db->setQuery($catalog->query($guest, 'en-GB', $catid))->loadObjectList();
pubExpect(
    in_array($course, array_map(static fn($c)=>(int)$c->id, $filtered), true),
    'category filter includes descendants'
);
pubTransition();
pubExpect($hidden(), 'native unpublish hides course');
pubExpect($db->setQuery('SELECT structure_hash FROM #__jlms_course_versions WHERE id=' . $version)
    ->loadResult() === $frozen->structure_hash, 'unpublish preserves frozen teaching history');
pubTransition();
pubExpect((int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_editions WHERE course_id=' . $course)
    ->loadResult() === 1, 'republish creates no duplicate edition');
// ISC-05: a deliberate new teaching version is distinct from access renewal.
$editionHistory = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_editions WHERE course_id=' . (int) $course . ' ORDER BY id'
)->loadAssocList();
$enrollmentHistory = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_enrollments WHERE course_id=' . (int) $course . ' ORDER BY id'
)->loadAssocList();
$previousEditions = $editionHistory();
$previousEnrollments = $enrollmentHistory();
$nextVersion = $authoring->createDraft($actor, $course, pubRevision('courses', $course));
$publishChoice = null;
foreach ($publication->transitions($actor, $course, $nextVersion) as $candidate) {
    $options = new \Joomla\Registry\Registry($candidate->options);
    $action = (string)$options->get('jlms_action', (string)$options
        ->get('publishing') === '1' ? 'publish' : 'unpublish');
    if ($action === 'publish') {
        $publishChoice = $candidate;
        break;
    }
}
pubExpect((bool)$publishChoice, 'new teaching version has a publish transition');
// CFG-02: changing an inherited global default affects only the next published version.
$cfgParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
$cfgOriginal = $cfgParams->get('certificate_enabled', 0);
$cfgFrozenRules = json_decode((string) $frozen->rules_json, true, 32, JSON_THROW_ON_ERROR);
$cfgNextEnabled = !$cfgFrozenRules['certificate_enabled'];
$cfgParams->set('certificate_enabled', $cfgNextEnabled ? 1 : 0);
try {
    $nextImpact = $publication->updateImpact($actor, $course, $nextVersion, (int)$publishChoice->id);
    pubExpect(
        is_array($nextImpact) && isset($nextImpact['fingerprint']),
        'new version publication impact can be reviewed'
    );
    $nextRequired = (int) $db->setQuery(
        'SELECT id FROM #__jlms_lessons WHERE course_version_id=' . (int) $nextVersion . ' AND required=1',
        0,
        1
    )->loadResult();
    $unreachable = (object) [
        'id' => $nextRequired,
        'release_after_days' => 1,
        'publish_down' => gmdate('Y-m-d H:i:s', time() + 7200),
    ];
    $writeFixture('#__jlms_lessons', $unreachable, 'id');
    $badImpact = $publication->updateImpact($actor, $course, $nextVersion, (int) $publishChoice->id);
    $updateRejected = false;
    try {
        $publication->transition(
            $actor,
            $course,
            $nextVersion,
            pubRevision('courses', $course),
            pubRevision('course_versions', $nextVersion),
            (int) $publishChoice->id,
            (string) $badImpact['fingerprint']
        );
    } catch (\DomainException $error) {
        $updateRejected = $error->getMessage() === $windowBlocker;
    }
    pubExpect($updateRejected, 'Publish update rejects a new required release after the cutoff');
    pubExpect(
        $editionHistory() === $previousEditions && $enrollmentHistory() === $previousEnrollments,
        'Impossible update preserves all historical editions and enrollments'
    );
    $unreachable->release_after_days = null;
    $unreachable->publish_down = null;
    $writeFixture('#__jlms_lessons', $unreachable, 'id', true);
    $nextImpact = $publication->updateImpact($actor, $course, $nextVersion, (int) $publishChoice->id);
    $publication->transition(
        $actor,
        $course,
        $nextVersion,
        pubRevision('courses', $course),
        pubRevision('course_versions', $nextVersion),
        (int)$publishChoice->id,
        (string)$nextImpact['fingerprint']
    );
    $cfgOld = $db->setQuery('SELECT * FROM #__jlms_course_versions WHERE id=' . $version)->loadObject();
    $cfgNewRules = json_decode(
        (string) $db->setQuery('SELECT rules_json FROM #__jlms_course_versions WHERE id=' . $nextVersion)->loadResult(),
        true,
        32,
        JSON_THROW_ON_ERROR
    );
    pubExpect(
        $cfgOld->rules_json === $frozen->rules_json && $cfgOld->structure_hash === $frozen->structure_hash
        && $cfgNewRules['certificate_enabled'] === $cfgNextEnabled,
        'CFG-02: global default affects new publication, not assigned teaching rules or structure hash'
    );
} finally {
    $cfgParams->set('certificate_enabled', $cfgOriginal);
}
$nextSnapshot = json_decode((string)$db
    ->setQuery('SELECT fields_snapshot_json FROM #__jlms_course_versions WHERE id=' . $nextVersion)
    ->loadResult(), true, 32, JSON_THROW_ON_ERROR);
$oldSnapshot = json_decode((string)$db
    ->setQuery('SELECT fields_snapshot_json FROM #__jlms_course_versions WHERE id=' . $version)
    ->loadResult(), true, 32, JSON_THROW_ON_ERROR);
pubExpect(
    ($nextSnapshot['fields']['course-reference']['values'][0] ?? '') === 'COURSE_FIELD_CURRENT_VALUE'
    && ($oldSnapshot['fields']['course-reference']['values'][0] ?? '') === 'COURSE_FIELD_SNAPSHOT',
    'new teaching version captures current course fields while preserving the prior snapshot'
);
pubExpect(
    (int)$db->setQuery(('SELECT ed.course_version_id FROM #__jlms_enrollments AS e INNER '
        . 'JOIN #__jlms_editions AS ed ON ed.id=e.edition_id WHERE e.id=') . (int)$learnerEnrollment)
            ->loadResult() === $version,
    'existing learner remains assigned to the original teaching version after update publication'
);
$publishedEditions = $editionHistory();
pubExpect(
    count($previousEditions) === 1 && count($publishedEditions) === 2
    && $publishedEditions[0] === $previousEditions[0]
    && (int) $publishedEditions[1]['course_version_id'] === $nextVersion
    && $enrollmentHistory() === $previousEnrollments,
    'ISC-05 new publication creates a separate default edition without resetting existing enrollments'
);
// CAT-01: bound literal search patterns must preserve visible '%' and '_'
// characters, with matching SQL semantics on both MySQL and MariaDB.
foreach (
    [
    ['Course 100% ready', '100%', 1],
    ['Course 100% ready', '100_', 0],
    ['unit_7', 'unit_7', 1],
    ['unitX7', 'unit_7', 0],
    ['a!b', 'a!b', 1],
    ['aXb', 'a!b', 0],
    // SECDEV-03: SQL-looking visitor input must be bound and treated as literal text.
    ['A normal course', "' OR 1=1 --", 0],
    ["' OR 1=1 --", "' OR 1=1 --", 1],
    ['A normal course', "'; DROP TABLE courses; --", 0],
    ['A normal course', 'UNION SELECT * FROM users', 0],
    ['aXb', '%_! OR 1=1', 0],
    ['%_! OR 1=1', '%_! OR 1=1', 1],
    ] as [$title, $needle, $expected]
) {
    $pattern = \Jlms\Component\Jlms\Site\Helper\CatalogSearch::pattern($needle);
    // The title is a trusted test fixture; visitor text must never be interpolated into SQL.
    $query = $db->createQuery()
        ->select($db->quote($title) . " LIKE :catalogProbe ESCAPE '!'")
        ->bind(':catalogProbe', $pattern);
    pubExpect(
        (int) $db->setQuery($query)->loadResult() === $expected,
        'SECDEV-03/CAT-01: bound search is literal on the actual database'
    );
}
// CFG-01: every distributed course notification override must survive native model save and reload.
$cfgModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$cfgData = $data;
$cfgData['title'] = 'Configuration inheritance fixture';
$cfgData['alias'] = 'configuration-inheritance-fixture';
$cfgOverrides = [];
foreach (\Jlms\Component\Jlms\Administrator\Application\MailPreferences::EVENTS as $event) {
    if ($event !== 'announcement') {
        $cfgOverrides['mail_' . $event] = 'disabled';
    }
}
pubExpect($cfgModel->save($cfgData + $cfgOverrides), 'CFG-01: native course preference save');
$cfgId = (int) $cfgModel->getState('course.id');
$cfgItem = $cfgModel->getItem($cfgId);
foreach ($cfgOverrides as $field => $value) {
    pubExpect($cfgItem->$field === $value, 'CFG-01: course override survives reload: ' . $field);
}
$cfgInherit = array_fill_keys(array_keys($cfgOverrides), 'inherit');
pubExpect(
    $cfgModel->save(['id' => $cfgId, 'revision' => $cfgItem->revision] + $cfgInherit),
    'CFG-01: restoring inheritance via native model save'
);
$cfgItem = $cfgModel->getItem($cfgId);
foreach ($cfgInherit as $field => $value) {
    pubExpect($cfgItem->$field === $value, 'CFG-01: inheritance restored: ' . $field);
}
// #1763: exercise first publication of a newly authored text-only consultation course.
$consultationModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$consultationData = $data;
$consultationData['title'] = 'First publication consultation fixture';
$consultationData['alias'] = 'first-publication-consultation-fixture';
pubExpect($consultationModel->save($consultationData + $cfgOverrides), 'Fresh consultation course saves');
$consultationCourse = (int) $consultationModel->getState('course.id');
$consultationVersion = $authoring->createDraft(
    $actor,
    $consultationCourse,
    pubRevision('courses', $consultationCourse)
);
$consultationScope = static fn (): array => [
    'course_id' => $consultationCourse,
    'version_id' => $consultationVersion,
    'expected_version_revision' => pubRevision('course_versions', $consultationVersion),
];
$consultationModule = $authoring->saveModule(
    $actor,
    $consultationScope() + ['id' => 0, 'title' => 'Consultation chapter']
);
foreach (['First reference', 'Second reference'] as $title) {
    $authoring->saveLesson($actor, $consultationScope() + [
        'id' => 0, 'module_id' => $consultationModule, 'title' => $title, 'kind' => 'text',
        'required' => '0', 'body' => '<p>Saved reference text: ' . $title . '.</p>',
    ]);
}
$authoring->saveTeachingRules($actor, $consultationScope() + [
    'mode' => 'consultation', 'sequence_mode' => 'free', 'video_threshold' => '90',
]);
$consultationOutline = $authoring->outline($actor, $consultationCourse, $consultationVersion, true);
$consultationRules = $authoring->teachingRules($actor, $consultationCourse, $consultationVersion);
pubExpect(
    (int) $consultationOutline['version']->version_no === 1
        && $consultationOutline['version']->status === 'draft'
        && $consultationRules['mode'] === 'consultation'
        && count($consultationOutline['modules']) === 1
        && count($consultationOutline['lessons']) === 2,
    'Fresh V1 stays a two-lesson consultation draft until approved'
);
$consultationReadiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $consultationOutline['course'],
    $consultationOutline['modules'],
    $consultationOutline['lessons'],
    $consultationOutline['attachments'],
    false,
    $consultationRules
);
pubExpect($consultationReadiness['blockers'] === [], 'Valid consultation V1 preflight has no blockers');
$consultationChoices = $publication->transitions($actor, $consultationCourse, $consultationVersion);
pubExpect((bool) $consultationChoices, 'Consultation V1 exposes its native publication transition');
$publication->transition(
    $actor,
    $consultationCourse,
    $consultationVersion,
    pubRevision('courses', $consultationCourse),
    pubRevision('course_versions', $consultationVersion),
    (int) $consultationChoices[0]->id
);
$consultationPublished = $authoring->outline($actor, $consultationCourse, $consultationVersion);
pubExpect(
    $consultationPublished['version']->status === 'published'
        && count($consultationPublished['lessons']) === 2
        && array_reduce(
            $consultationPublished['lessons'],
            static fn (bool $valid, object $lesson): bool => $valid && $lesson->kind === 'text'
                && (int) $lesson->required === 0,
            true
        ),
    'First publication succeeds without converting optional text into required learning'
);
echo json_encode(['publication_checks' => $checks,'status' => 'passed','course_id'
    => $course], JSON_THROW_ON_ERROR) . PHP_EOL;
