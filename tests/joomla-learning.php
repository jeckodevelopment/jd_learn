<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-learning.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? "");
if (!$root || getenv("JLMS_TEST_DISPOSABLE") !== "1") {
    throw new \RuntimeException("Disposable Joomla site required.");
}
// Set fixture plugin state before Joomla caches its enabled-plugin list.
// Retained checks must not alter state. Workers inherit the parent's committed setup;
// rewriting extension settings concurrently can deadlock before the test barrier.
$nonFixtureModes = [
    'retained', 'worker', 'start-worker', 'close-admissions', 'reopen-admissions',
    'logout-default', 'logout-configured', 'logout-restricted', 'logout-cleanup',
    'suspend-delivery', 'restore-delivery', 'set-approval-course-mode', 'inspect-approval', 'reject-approval',
];
if (!in_array($argv[2] ?? '', $nonFixtureModes, true)) {
    $fixtureDb = new \PDO(getenv("JLMS_TEST_DSN"), getenv("JLMS_TEST_USER"), getenv("JLMS_TEST_PASSWORD"), [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
    ]);
    $fixtureDb->exec("UPDATE joomla_extensions SET enabled=1 WHERE type='plugin' AND folder='jlmsvideo'");
    $fixtureDb->exec(
        "UPDATE joomla_extensions SET " .
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.mail_to_user',0) " .
            "WHERE type='plugin' AND folder='user' AND element='joomla'",
    );
    unset($fixtureDb);
}

// Simulate the web request context required by AdministratorApplication in a CLI smoke test.
$_SERVER["HTTP_HOST"] = "localhost";
$_SERVER["SERVER_NAME"] = "localhost";
$_SERVER["SERVER_PORT"] = "80";
$_SERVER["REQUEST_METHOD"] = "GET";
$_SERVER["REQUEST_URI"] = "/administrator/index.php?option=com_jlms";
$_SERVER["SCRIPT_NAME"] = "/administrator/index.php";
$_SERVER["PHP_SELF"] = "/administrator/index.php";
$_SERVER["SCRIPT_FILENAME"] = $root . "/administrator/index.php";

require_once __DIR__ . '/helpers/joomla-learning.bootstrap-defines-01.php';
require $root . "/administrator/includes/defines.php";
require $root . "/administrator/includes/framework.php";

require_once __DIR__ . '/helpers/joomla-learning.bootstrap-defines-02.php';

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
$container
    ->alias("session.web", "session.web.administrator")
    ->alias("session", "session.web.administrator")
    ->alias(Session::class, "session.web.administrator")
    ->alias(SessionInterface::class, "session.web.administrator");
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->loadLanguage(
    $container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage("en-GB", false),
);
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException("Test Joomla operator missing.");
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent("com_jlms");
$factory = $component->getMVCFactory();

$learning = $component->getLearningService();
$logoutMode = $argv[2] ?? '';
if (in_array($logoutMode, ['logout-default', 'logout-configured', 'logout-restricted', 'logout-cleanup'], true)) {
    $fixtureName = ($argv[3] ?? '') === 'quiz' ? 'quiz-attempts-fixture.json' : 'learning-fixture.json';
    $fixture = json_decode(
        file_get_contents(dirname($root) . '/' . $fixtureName),
        true,
        flags: JSON_THROW_ON_ERROR
    );
    $courseId = (int) $fixture['course_id'];
    $home = (int) $db->setQuery('SELECT id FROM #__menu WHERE home = 1 AND client_id = 0')->loadResult();
    $title = $db->quote('JD Learn CI logout');
    $moduleId = (int) $db->setQuery('SELECT id FROM #__modules WHERE title = ' . $title)->loadResult();
    if ($moduleId > 0) {
        $db->setQuery('DELETE FROM #__modules_menu WHERE moduleid = ' . $moduleId)->execute();
        $db->setQuery('DELETE FROM #__modules WHERE id = ' . $moduleId)->execute();
    }
    $courseUpdate = (object) [
        'id' => $courseId,
        'catalog_access' => $logoutMode === 'logout-restricted' ? 2 : 1,
    ];
    $db->updateObject('#__jlms_courses', $courseUpdate, 'id');
    if ($logoutMode !== 'logout-cleanup') {
        $module = (object) [
            'id' => 0,
            'title' => 'JD Learn CI logout',
            'note' => '',
            'content' => '',
            'position' => 'sidebar-right',
            'published' => 1,
            'module' => 'mod_login',
            'access' => 2,
            'showtitle' => 0,
            'params' => json_encode(['logout' => $logoutMode === 'logout-configured' ? $home : 0]),
            'client_id' => 0,
            'language' => '*',
        ];
        $db->insertObject('#__modules', $module, 'id');
        $menuAssignment = (object) ['moduleid' => (int) $module->id, 'menuid' => 0];
        $db->insertObject('#__modules_menu', $menuAssignment);
    }
    echo json_encode(['home' => $home, 'module' => (int) ($module->id ?? 0)], JSON_THROW_ON_ERROR);
    exit;
}

if (in_array($argv[2] ?? '', ['suspend-delivery', 'restore-delivery'], true)) {
    $fixture = json_decode(
        file_get_contents(dirname($root) . '/learning-fixture.json'),
        true,
        flags: JSON_THROW_ON_ERROR
    );
    $courseId = (int) $fixture['course_id'];
    if ($courseId < 1) {
        throw new \RuntimeException('Course delivery fixture missing.');
    }
    $courseUpdate = (object) [
        'id' => $courseId,
        'delivery_enabled' => $argv[2] === 'restore-delivery' ? 1 : 0,
    ];
    $db->updateObject('#__jlms_courses', $courseUpdate, 'id');
    exit(0);
}

if (in_array($argv[2] ?? '', ['close-admissions', 'reopen-admissions'], true)) {
    $fixture = json_decode(
        file_get_contents(dirname($root) . '/learning-fixture.json'),
        true,
        16,
        JSON_THROW_ON_ERROR
    );
    $key = ($argv[3] ?? '') === 'approval' ? 'approval_course_id' : 'course_id';
    $courseId = (int) $fixture[$key];
    $owner = (int) $fixture['http_user_id'];
    if ($courseId < 1 || $owner < 1) {
        throw new \RuntimeException('Admission fixtures missing.');
    }
    $courseUpdate = (object) [
        'id' => $courseId,
        'admissions_open' => $argv[2] === 'reopen-admissions' ? 1 : 0,
    ];
    $db->updateObject('#__jlms_courses', $courseUpdate, 'id');
    $scope = ' WHERE course_id=' . $courseId . ' AND user_id=' . $owner;
    $enrollments = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments' . $scope)->loadResult();
    $requests = (int) $db->setQuery(
        'SELECT COUNT(*) FROM #__jlms_enrollment_requests AS r'
        . ' INNER JOIN #__jlms_editions AS e ON e.id=r.edition_id'
        . ' WHERE e.course_id=' . $courseId . ' AND r.user_id=' . $owner
    )->loadResult();
    echo json_encode(['enrollments' => $enrollments, 'requests' => $requests], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(0);
}
if (in_array($argv[2] ?? '', ['inspect-approval', 'reject-approval', 'set-approval-course-mode'], true)) {
    $fixture = json_decode(
        file_get_contents(dirname($root) . '/learning-fixture.json'),
        true,
        16,
        JSON_THROW_ON_ERROR
    );
    $edition = (int) $fixture['approval_edition_id'];
    $owner = (int) $fixture['http_user_id'];
    if ($edition < 1 || $owner < 1) {
        throw new \RuntimeException('Approval fixtures missing.');
    }
    $scope = ' WHERE edition_id=' . $edition . ' AND user_id=' . $owner;
    if ($argv[2] === 'set-approval-course-mode') {
        $mode = $argv[3] ?? '';
        if (!in_array($mode, ['approval', 'auto', 'explicit'], true)) {
            throw new \RuntimeException('Unexpected fixture enrollment mode.');
        }
        $courseUpdate = (object) ['id' => (int) $fixture['approval_course_id'], 'enrollment_mode' => $mode];
        $db->updateObject('#__jlms_courses', $courseUpdate, 'id');
    }
    if ($argv[2] === 'reject-approval') {
        $db->setQuery(
            "UPDATE #__jlms_enrollment_requests SET status='rejected', reason='PRIVATE_APPROVAL_REASON_FOR_CI'"
            . ', revision=revision+1' . $scope . " AND status='pending'"
        )->execute();
        if ($db->getAffectedRows() !== 1) {
            throw new \RuntimeException('Exactly one pending fixture request expected.');
        }
    }
    $requests = $db->setQuery('SELECT id, status, revision FROM #__jlms_enrollment_requests' . $scope)->loadAssocList();
    $enrollments = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments' . $scope)->loadResult();
    echo json_encode(['requests' => $requests, 'enrollments' => $enrollments], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(0);
}
if (($argv[2] ?? "") === "retained") {
    $owner = (int) $db->setQuery("SELECT id FROM #__users WHERE username='cilearner'")->loadResult();
    $saved = $db
        ->setQuery(
            "SELECT id, required_total, completed_total, completed_at FROM " .
                "#__jlms_enrollments WHERE user_id=" .
                $owner,
        )
        ->loadObject();
    if (
        !$saved ||
        (int) $saved->required_total !== 3 ||
        (int) $saved->completed_total !== 3 ||
        !$saved->completed_at ||
        $learning->classroom(new \Joomla\CMS\User\User($owner), "en-GB", (int) $saved->id)["percent"] !== 100
    ) {
        throw new \RuntimeException("Package update lost learning history");
    }
    echo json_encode(["learning_upgrade" => "passed", "required_completed" => 3], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(0);
}
if (in_array($argv[2] ?? "", ["worker", "start-worker"], true)) {
    echo "ready\n";
    fflush(STDOUT);
    fgets(STDIN);
    $workerActor = new \Joomla\CMS\User\User((int) $argv[3]);
    if ($argv[2] === "start-worker") {
        echo $learning->start($workerActor, "en-GB", (int) $argv[4], $argv[6]) . PHP_EOL;
    } else {
        $learning->complete($workerActor, "en-GB", (int) $argv[4], (int) $argv[5], $argv[6]);
        echo "worker passed\n";
    }
    exit(0);
}
if (in_array($argv[2] ?? "", ["revoke", "grant"], true)) {
    $id = (int) $argv[3];
    $name = $db->setQuery("SELECT username FROM #__users WHERE id=" . $id)->loadResult();
    if ($name !== "cilearnerhttp") {
        throw new \RuntimeException("Not an HTTP test account");
    }
    $groupId = (int) $argv[4];
    if (
        $db->setQuery("SELECT title FROM #__usergroups WHERE id=" . $groupId)->loadResult() !==
        "CI learning entitlement"
    ) {
        throw new \RuntimeException("Not a fixture group");
    }
    $argv[2] === "revoke"
        ? \Joomla\CMS\User\UserHelper::removeUserFromGroup($id, $groupId)
        : \Joomla\CMS\User\UserHelper::addUserToGroup($id, $groupId);
    echo "fixture access changed\n";
    exit(0);
}
$checks = 0;




$groupModel = $app
    ->bootComponent("com_users")
    ->getMVCFactory()
    ->createModel("Group", "Administrator", ["ignore_request" => true]);
if (!$groupModel->save(["id" => 0, "parent_id" => 2, "title" => "CI learning entitlement"])) {
    throw new \RuntimeException("Core group fixture failed: " . $groupModel->getError());
}
$learningGroup = (int) $groupModel->getState("group.id");
$level = (object) [
    "title" => "CI learning access",
    "ordering" => 0,
    "rules" => json_encode([$learningGroup], JSON_THROW_ON_ERROR),
];
$db->insertObject("#__viewlevels", $level, "id");
$learningLevel = (int) $level->id;
$student = fixtureStudent("cilearner");
$other = fixtureStudent("cilearnerother");
$httpStudent = fixtureStudent("cilearnerhttp");
$actor = $app->getIdentity();
$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$catid = (int) $db
    ->setQuery("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND " . "alias='ci-courses'")
    ->loadResult();
$model = $factory->createModel("Course", "Administrator", ["ignore_request" => true]);
if (
    !$model->save([
        "id" => 0,
        "revision" => 1,
        "title" => "Learning fixture",
        "alias" => "learning-fixture",
        "catid" => $catid,
        "language" => "*",
        "catalog_access" => 1,
        "content_access" => $learningLevel,
        "enrollment_mode" => "auto",
        "presentation_description" => "<p>Course presentation for the publication fixture.</p>",
        "summary" => "Text learning fixture",
    ])
) {
    throw new \RuntimeException($model->getError());
}
$course = (int) $model->getState("course.id");
$version = $authoring->createDraft($actor, $course, 1);
$scope = static function () use ($db, $course, $version): array {
    return [
        "course_id" => $course,
        "version_id" => $version,
        "expected_version_revision" => (int) $db
            ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $version)
            ->loadResult(),
    ];
};
$module = $authoring->saveModule($actor, $scope() + ["id" => 0, "title" => "Learning chapter"]);
$lessons = [];
for ($i = 1; $i <= 4; $i++) {
    $schedule =
        $i === 2
            ? [
                "publish_up" => gmdate("Y-m-d H:i:s", time() + 3600),
                "publish_down" => gmdate("Y-m-d H:i:s", time() + 7200),
            ]
            : [];
    $lessons[] = $authoring->saveLesson(
        $actor,
        $scope() + [
                "id" => 0,
                "module_id" => $module,
                "title" => "Learning lesson " . $i,
                "kind" => "text",
                "required" => $i === 4 ? "0" : "1",
                "body" =>
                    "<p>LEARNING_PRIVATE_BODY_" . $i . '</p><img src="x" onerror="alert(1)"><script>alert(2)</script>',
            ] +
            $schedule,
    );
}
$cr = (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $course)->loadResult();
$publication->transition(
    $actor,
    $course,
    $version,
    $cr,
    $scope()["expected_version_revision"],
    (int) $publication->transitions($actor, $course)[0]->id,
);
// Independent workers race a first admission using different idempotency keys.
$admissions = learningWorkers([0, 0], "start-worker");
learningExpect(
    count($admissions) === 2 && (int) $admissions[0] > 0 && $admissions[0] === $admissions[1],
    "HTTP-04 concurrent admission returns one enrollment across independent keys"
);
$key = bin2hex(random_bytes(16));
$enrollment = $learning->start($student, "en-GB", $course, $key);
learningExpect((int) $admissions[0] === $enrollment, "HTTP-04 later admission reuses the concurrent result");
learningExpect($learning->start($student, "en-GB", $course, $key) === $enrollment, "same start key reuses enrollment");
learningExpect(
    $learning->start($student, "en-GB", $course, bin2hex(random_bytes(16))) === $enrollment,
    "natural enrollment uniqueness across keys",
);
$localizedSnapshot = [
    "_schema" => 1,
    "fields" => [
        "lesson-field-default" => ["label" => "Default", "type" => "text", "access" => 1,
            "language" => "*", "values" => ["SHARED_VALUE"]],
        "lesson-field-editor" => ["label" => "Editorial", "type" => "editor", "access" => 1,
            "language" => "*", "values" => ["<p>CI_CLASSROOM_EDITOR_FIELD_PLUGIN_MARKER</p>"]],
        "lesson-field-en" => ["label" => "English", "type" => "text", "access" => 1,
            "language" => "en-GB", "values" => ["ENGLISH_VALUE"]],
        "lesson-field-it" => ["label" => "Italian", "type" => "text", "access" => 1,
            "language" => "it-IT", "values" => ["ITALIAN_VALUE"]],
        "lesson-field-private" => ["label" => "Private", "type" => "text", "access" => 999,
            "language" => "en-GB", "values" => ["PRIVATE_VALUE"]],
    ],
];
// An old snapshot without field IDs still needs current native Joomla field identity.
// New snapshots retain the immutable value and stable native ID.
// Joomla FieldsHelper also uses the session identity during native model writes.
$previousFieldSessionIdentity = $app->getSession()->get('user');
$app->getSession()->set('user', $actor);
PluginHelper::importPlugin('system', 'fields');
$lessonFieldGroupModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Group', 'Administrator', ['ignore_request' => true]);
learningExpect(
    $lessonFieldGroupModel->save([
        'id' => 0, 'context' => 'com_jlms.lesson', 'title' => 'Learning fixture field group',
        'description' => '', 'note' => '', 'params' => [], 'state' => 1, 'access' => 1, 'language' => '*',
    ]),
    'Native lesson field group created'
);
$lessonFieldGroup = (int) $lessonFieldGroupModel->getState('group.id');
$lessonFieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
$lessonFieldIds = [];
foreach ($localizedSnapshot['fields'] as $name => &$snapshotField) {
    learningExpect(
        $lessonFieldModel->save([
            'id' => 0, 'context' => 'com_jlms.lesson', 'title' => $snapshotField['label'],
            'label' => $snapshotField['label'], 'name' => $name, 'type' => $snapshotField['type'],
            'state' => 1, 'access' => 1, 'language' => $snapshotField['language'],
            'group_id' => $name === 'lesson-field-default' ? $lessonFieldGroup : 0,
            'default_value' => '', 'description' => '', 'params' => ['display' => 2],
            'fieldparams' => [],
        ]),
        'Native lesson field definition created'
    );
    $fieldId = (int) $lessonFieldModel->getState('field.id');
    $lessonFieldIds[$name] = $fieldId;
    learningExpect(
        $lessonFieldModel->setFieldValue($fieldId, (int) $lessons[0], 'NATIVE_CURRENT_VALUE'),
        'Native lesson field association exists'
    );
    // Keep the neutral and English fields in the legacy shape to exercise existing packages.
    if (!in_array($name, ['lesson-field-default', 'lesson-field-en'], true)) {
        $snapshotField['id'] = $fieldId;
    }
}
unset($snapshotField);
$app->getSession()->set('user', $previousFieldSessionIdentity);
$localizedSnapshotRow = (object) [
    "id" => $lessons[0],
    "fields_snapshot_json" => json_encode($localizedSnapshot, JSON_THROW_ON_ERROR),
];
$db->updateObject("#__jlms_lessons", $localizedSnapshotRow, "id");
$englishClassroom = $learning->classroom($student, "en-GB", $enrollment, $lessons[0]);
$italianClassroom = $learning->classroom($student, "it-IT", $enrollment, $lessons[0]);
$preparedClassroomLessons = [];
$preparedClassroomTranscripts = [];
$preparedClassroomFields = [];
$app->getDispatcher()->addListener(
    'onContentPrepare',
    static function (\Joomla\CMS\Event\Content\ContentPrepareEvent $event) use (
        &$preparedClassroomLessons,
        &$preparedClassroomTranscripts,
        &$preparedClassroomFields
    ): void {
        if ($event->getContext() !== 'com_jlms.lesson') {
            return;
        }
        $item = $event->getItem();
        if (str_contains((string) $item->text, 'CI_CLASSROOM_LESSON_PLUGIN_MARKER')) {
            $preparedClassroomLessons[] = [(int) $item->id, isset($item->title)];
            $item->text = str_replace(
                'CI_CLASSROOM_LESSON_PLUGIN_MARKER',
                '<strong>PREPARED_CLASSROOM_LESSON</strong><script>CI_PRIVATE_SCRIPT</script>',
                $item->text
            );
            return;
        }
        if (str_contains((string) $item->text, 'CI_CLASSROOM_EDITOR_FIELD_PLUGIN_MARKER')) {
            $preparedClassroomFields[] = [(int) $item->id, isset($item->title)];
            $item->text = str_replace(
                'CI_CLASSROOM_EDITOR_FIELD_PLUGIN_MARKER',
                '<strong>PREPARED_CLASSROOM_EDITOR_FIELD</strong><script>CI_PRIVATE_SCRIPT</script>',
                $item->text
            );
            return;
        }
        if (str_contains((string) $item->text, 'CI_CLASSROOM_TRANSCRIPT_PLUGIN_MARKER')) {
            $preparedClassroomTranscripts[] = [(int) $item->id, isset($item->title)];
            $item->text = str_replace(
                'CI_CLASSROOM_TRANSCRIPT_PLUGIN_MARKER',
                '<em>PREPARED_CLASSROOM_TRANSCRIPT</em><script>CI_PRIVATE_SCRIPT</script>',
                $item->text
            );
        }
    }
);
$preparedClassroomBody = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::classroomLessonBody(
    (int) $lessons[0],
    '<p>CI_CLASSROOM_LESSON_PLUGIN_MARKER</p>',
    (object) ['id' => (int) $lessons[0], 'title' => 'Authorised lesson', 'language' => 'en-GB']
);
$preparedVideoTranscript = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::classroomLessonTranscript(
    (int) $lessons[0],
    '<p>CI_CLASSROOM_TRANSCRIPT_PLUGIN_MARKER</p>',
    (object) ['id' => (int) $lessons[0], 'title' => 'Authorised video lesson', 'language' => 'en-GB']
);
$preparedEditorField = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::classroomLessonField(
    (int) $lessons[0],
    '<p>CI_CLASSROOM_EDITOR_FIELD_PLUGIN_MARKER</p>',
    (object) ['id' => (int) $lessons[0], 'title' => 'Authorised lesson', 'language' => 'en-GB']
);
$preparedAudioTranscript = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::classroomLessonTranscript(
    (int) $lessons[0],
    '<p>CI_CLASSROOM_TRANSCRIPT_PLUGIN_MARKER</p>',
    (object) ['id' => (int) $lessons[0], 'title' => 'Authorised audio lesson', 'language' => 'en-GB']
);
learningExpect(
    $preparedClassroomLessons === [[(int) $lessons[0], true]]
    && $preparedClassroomTranscripts === [[(int) $lessons[0], true], [(int) $lessons[0], true]]
    && str_contains($preparedClassroomBody, '<strong>PREPARED_CLASSROOM_LESSON</strong>')
    && !str_contains($preparedClassroomBody, '<script>')
    && str_contains($preparedVideoTranscript, '<em>PREPARED_CLASSROOM_TRANSCRIPT</em>')
    && $preparedClassroomFields === [[(int) $lessons[0], true]]
    && str_contains($preparedEditorField, '<strong>PREPARED_CLASSROOM_EDITOR_FIELD</strong>')
    && !str_contains($preparedEditorField, '<script>')
    && str_contains($preparedAudioTranscript, '<em>PREPARED_CLASSROOM_TRANSCRIPT</em>')
    && !str_contains($preparedVideoTranscript, '<script>')
    && !str_contains($preparedAudioTranscript, '<script>'),
    'CORE-11: authorised classroom lesson dispatches content plugins and reapplies the HTML allowlist'
);
$englishFieldNames = array_column($englishClassroom["lesson"]->custom_fields, "name");
$italianFieldNames = array_column($italianClassroom["lesson"]->custom_fields, "name");
$englishEditorField = array_values(array_filter(
    $englishClassroom["lesson"]->custom_fields,
    static fn(array $field): bool => $field["name"] === "lesson-field-editor"
))[0] ?? null;
learningExpect(
    $englishFieldNames === ["lesson-field-default", "lesson-field-editor", "lesson-field-en"]
    && $italianFieldNames === ["lesson-field-default", "lesson-field-editor", "lesson-field-it"]
    && ($englishEditorField["type"] ?? "") === "editor"
    && ($englishEditorField["values"][0] ?? "") === "<p>CI_CLASSROOM_EDITOR_FIELD_PLUGIN_MARKER</p>",
    "CORE-10: classroom lesson fields follow effective course language and Joomla view-level access"
);
// Changing only native field/group visibility applies on the next classroom read.
$defaultFieldId = $lessonFieldIds['lesson-field-default'];
$currentFields = static fn (): array => array_column(
    $learning->classroom($student, 'en-GB', $enrollment, $lessons[0])['lesson']->custom_fields,
    'values',
    'name'
);
$beforeFieldVisibility = $currentFields();
$enrollmentBeforeFieldVisibility = $db->setQuery(
    'SELECT * FROM #__jlms_enrollments WHERE id=' . (int) $enrollment
)->loadAssoc();
$hiddenByPolicy = static function (string $table, object $change, object $restore) use ($currentFields): void {
    fixtureUpdate($table, $change);
    try {
        learningExpect(
            !isset($currentFields()['lesson-field-default']),
            'Current native visibility hides legacy field'
        );
    } finally {
        fixtureUpdate($table, $restore);
    }
    learningExpect(
        ($currentFields()['lesson-field-default'][0] ?? '') === 'SHARED_VALUE',
        'Restoring visibility returns the same frozen value, not the current native value'
    );
};
$hiddenByPolicy(
    'fields',
    (object) ['id' => $defaultFieldId, 'access' => 3],
    (object) ['id' => $defaultFieldId, 'access' => 1]
);
$hiddenByPolicy(
    'fields',
    (object) ['id' => $defaultFieldId, 'state' => 0],
    (object) ['id' => $defaultFieldId, 'state' => 1]
);
$hiddenByPolicy(
    'fields',
    (object) ['id' => $defaultFieldId, 'language' => 'it-IT'],
    (object) ['id' => $defaultFieldId, 'language' => '*']
);
$hiddenByPolicy(
    'fields',
    (object) ['id' => $defaultFieldId, 'params' => '{"display":0}'],
    (object) ['id' => $defaultFieldId, 'params' => '{"display":2}']
);
$hiddenByPolicy(
    'fields_groups',
    (object) ['id' => $lessonFieldGroup, 'access' => 3],
    (object) ['id' => $lessonFieldGroup, 'access' => 1]
);
$hiddenByPolicy(
    'fields_groups',
    (object) ['id' => $lessonFieldGroup, 'state' => 0],
    (object) ['id' => $lessonFieldGroup, 'state' => 1]
);
$editorFieldId = $lessonFieldIds['lesson-field-editor'];
fixtureUpdate('fields', (object) ['id' => $editorFieldId, 'name' => 'renamed-native-lesson-field']);
try {
    learningExpect($currentFields() === $beforeFieldVisibility, 'Stable native ID survives a definition rename');
} finally {
    fixtureUpdate('fields', (object) ['id' => $editorFieldId, 'name' => 'lesson-field-editor']);
}
learningExpect(
    $currentFields() === $beforeFieldVisibility
    && $db->setQuery('SELECT fields_snapshot_json FROM #__jlms_lessons WHERE id=' . (int) $lessons[0])
        ->loadResult() === $localizedSnapshotRow->fields_snapshot_json
    && $db->setQuery('SELECT * FROM #__jlms_enrollments WHERE id=' . (int) $enrollment)
        ->loadAssoc() === $enrollmentBeforeFieldVisibility,
    'CORE-10: current field visibility neither widens frozen access nor changes values, enrollment or progress'
);
// An audio lesson exercises both by-reference Joomla bindings even without
// a ready attachment, which legitimately produces no audio player.
$audioLessonId = (int) $lessons[0];
$originalKind = $englishClassroom["lesson"]->kind;
try {
    fixtureUpdate("jlms_lessons", (object) ["id" => $audioLessonId, "kind" => "audio"]);
    $audioClassroom = $learning->classroom($student, "en-GB", $enrollment, $audioLessonId);
    learningExpect(
        $audioClassroom["lesson"]->kind === "audio" && $audioClassroom["lesson"]->resume_ms === 0
            && property_exists($audioClassroom["lesson"], "audio_attachment")
            && $audioClassroom["lesson"]->audio_attachment === null,
        "an authorized audio lesson resolves its saved position without breaking the classroom",
    );
} finally {
    fixtureUpdate("jlms_lessons", (object) ["id" => $audioLessonId, "kind" => $originalKind]);
}

fixtureUpdate("jlms_courses", (object) ["id" => $course, "admissions_open" => 0]);
learningExpect(
    $learning->start($student, "en-GB", $course, bin2hex(random_bytes(16))) === $enrollment,
    "closed admissions preserve access to an existing enrollment",
);
learningDenied(
    fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
    409,
    "closed admissions reject a new self-service enrollment",
);
fixtureUpdate("jlms_courses", (object) ["id" => $course, "admissions_open" => 1, "delivery_enabled" => 0]);
learningDenied(
    fn() => $learning->classroom($student, "en-GB", $enrollment),
    403,
    "suspended course delivery blocks an existing enrollment",
);
$admissionCounts = static function () use ($db): array {
    return array_map(
        static fn (string $table): int => (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_' . $table)->loadResult(),
        ['subjects', 'enrollments', 'mail_queue']
    );
};
$beforePausedStart = $admissionCounts();
learningDenied(
    fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
    403,
    "automatic enrollment cannot start when delivery is suspended despite open admissions",
);
learningExpect($admissionCounts() === $beforePausedStart, "suspended start has no subject, enrollment or outbox write");

fixtureUpdate("jlms_courses", (object) ["id" => $course, "delivery_enabled" => 1]);
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 0,
    "resuming delivery preserves existing progress",
);

// LCM-01: inactive lifecycle states must not be bypassable by direct calls,
// even if a stale configuration still leaves admissions and delivery enabled.
foreach ([0, 2, -2] as $inactiveState) {
    fixtureUpdate(
        "jlms_courses",
        (object) [
            "id" => $course,
            "state" => $inactiveState,
            "admissions_open" => 1,
            "delivery_enabled" => 1,
        ],
    );
    learningDenied(
        fn() => $learning->classroom($student, "en-GB", $enrollment),
        404,
        "LCM-01 inactive course denies direct classroom",
    );
    learningDenied(
        fn() => $learning->resourceContext($student, "en-GB", $enrollment, $lessons[0]),
        404,
        "LCM-01 inactive course denies direct material context",
    );
    learningDenied(
        fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[0], bin2hex(random_bytes(16))),
        404,
        "LCM-01 inactive course denies direct completion",
    );
}
fixtureUpdate(
    "jlms_courses",
    (object) ["id" => $course, "state" => 1, "admissions_open" => 1, "delivery_enabled" => 1],
);
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 0,
    "LCM-01 inactive direct requests preserve progress",
);

learningExpect(
    (int) $db
        ->setQuery("SELECT COUNT(*) FROM #__jlms_enrollments WHERE user_id=" . (int) $student->id)
        ->loadResult() === 1,
    "one enrollment persisted",
);
learningExpect(
    $db->setQuery("SELECT started_at FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult() === null,
    "enrollment alone grants no learning credit",
);
$editionForCapacity = (int) $db
    ->setQuery("SELECT edition_id FROM #__jlms_enrollments WHERE id=" . $enrollment)
    ->loadResult();
fixtureUpdate("jlms_editions", (object) ["id" => $editionForCapacity, "capacity" => 1]);
learningDenied(
    fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
    409,
    "edition capacity excludes additional enrollment",
);
fixtureUpdate("jlms_editions", (object) ["id" => $editionForCapacity, "capacity" => null], true);
$otherCourse = (int) $db
    ->setQuery("SELECT id FROM #__jlms_courses WHERE state=1 AND id<>" . $course . " LIMIT 1")
    ->loadResult();
learningDenied(
    fn() => $learning->start($student, "en-GB", $otherCourse, $key),
    409,
    "start key cannot be reused for another course",
);
learningExpect(
    (int) $db
        ->setQuery("SELECT COUNT(*) FROM #__jlms_enrollments WHERE user_id=" . (int) $student->id)
        ->loadResult() === 1,
    "conflicting start rolls back new enrollment",
);
$view = $learning->classroom($student, "en-GB", $enrollment);
learningExpect(
    $view["percent"] === 0 && str_contains($view["lesson"]->body, "LEARNING_PRIVATE_BODY_1"),
    "authorised student reads first text",
);
$scheduled = $learning->classroom($student, "en-GB", $enrollment, $lessons[1]);
learningExpect(
    $scheduled["lesson"]->schedule_blocked &&
        $scheduled["lesson"]->schedule_state === "upcoming" &&
        $scheduled["lesson"]->body === "" &&
        preg_match('/ [+-]\d{2}:\d{2}$/D', $scheduled["lesson"]->schedule_available_at) === 1,
    "future required lesson displays its release time without exposing content",
);
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[1], bin2hex(random_bytes(16))),
    403,
    "scheduled lesson cannot be completed early",
);
learningDenied(
    fn() => $learning->resourceContext($student, "en-GB", $enrollment, $lessons[1]),
    403,
    "scheduled lesson materials are protected before release",
);
fixtureUpdate("jlms_lessons", (object) ["id" => $lessons[1], "publish_up" => null, "publish_down" => null], true);
fixtureUpdate("jlms_lessons", (object) ["id" => $lessons[2], "release_after_days" => 2]);
$relative = $learning->classroom($student, "en-GB", $enrollment, $lessons[2]);
learningExpect(
    $relative["lesson"]->schedule_state === "awaiting_start" &&
        $relative["lesson"]->schedule_after_days === 2 &&
        $relative["lesson"]->body === "",
    "relative lesson stays private until the student starts learning",
);
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[2], bin2hex(random_bytes(16))),
    403,
    "relative lesson cannot be completed before course start",
);
fixtureUpdate(
    "jlms_enrollments",
    (object) ["id" => $enrollment, "started_at" => gmdate("Y-m-d H:i:s", time() - 86400)],
);
$relative = $learning->classroom($student, "en-GB", $enrollment, $lessons[2]);
learningExpect(
    $relative["lesson"]->schedule_state === "upcoming" &&
        preg_match('/ [+-]\d{2}:\d{2}$/D', $relative["lesson"]->schedule_available_at) === 1,
    "relative lesson shows its course-local release time",
);
learningDenied(
    fn() => $learning->resourceContext($student, "en-GB", $enrollment, $lessons[2]),
    403,
    "relative lesson materials are protected before release",
);
fixtureUpdate("jlms_enrollments", (object) ["id" => $enrollment, "started_at" => null], true);
fixtureUpdate("jlms_lessons", (object) ["id" => $lessons[2], "release_after_days" => null], true);
learningExpect(
    !str_contains($view["lesson"]->body, "<script") && !str_contains($view["lesson"]->body, "onerror"),
    "delivery strips active markup",
);
// Regression for an older stored snapshot: classroom reads must not depend
// on the sanitation policy used by the original privileged author.
$originalBody = (string) $db->setQuery(
    'SELECT body FROM #__jlms_lessons WHERE id=' . (int) $lessons[0]
)->loadResult();
fixtureUpdate('jlms_lessons', (object) [
    'id' => $lessons[0],
    'body' => '<p>LEGACY_SAFE_LESSON</p><iframe src="https://example.invalid/embed"></iframe>'
        . '<script>LEGACY_LES_SCRIPT</script>'
        . '<a href="https://example.invalid/?accessToken=TEST_CREDENTIAL">Private URL</a>'
        . '<a href="https://example.invalid/public">Safe URL</a>',
]);
$legacyView = $learning->classroom($student, 'en-GB', $enrollment, $lessons[0]);
learningExpect(
    str_contains($legacyView['lesson']->body, 'LEGACY_SAFE_LESSON')
    && str_contains($legacyView['lesson']->body, 'Safe URL')
    && !preg_match('/<iframe|<script|TEST_CREDENTIAL/i', $legacyView['lesson']->body)
    && substr_count($legacyView['lesson']->body, 'href=') <= 1,
    'LES-02 legacy lesson HTML and credentials are sanitized again at protected delivery'
);
fixtureUpdate('jlms_lessons', (object) ['id' => $lessons[0], 'body' => $originalBody]);

learningDenied(fn() => $learning->classroom($other, "en-GB", $enrollment), 404, "foreign enrollment hidden");
learningDenied(
    fn() => $learning->classroom(new \Joomla\CMS\User\User(), "en-GB", $enrollment),
    401,
    "guest classroom rejected",
);
learningDenied(
    fn() => $learning->complete($other, "en-GB", $enrollment, $lessons[0], bin2hex(random_bytes(16))),
    404,
    "foreign completion rejected",
);
$foreign = (int) $db
    ->setQuery("SELECT id FROM #__jlms_lessons WHERE course_version_id<>" . $version . " LIMIT 1")
    ->loadResult();
learningDenied(fn() => $learning->classroom($student, "en-GB", $enrollment, $foreign), 404, "foreign lesson hidden");
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $foreign, bin2hex(random_bytes(16))),
    404,
    "foreign lesson completion rejected",
);
// Independent PHP processes use the actual database locks, without a pcntl dependency.

learningWorkers([$lessons[0], $lessons[0]]);
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "concurrent duplicate completion counts once and rounds down",
);
$completeKey = bin2hex(random_bytes(16));
$learning->complete($student, "en-GB", $enrollment, $lessons[0], $completeKey);
$learning->complete($student, "en-GB", $enrollment, $lessons[0], $completeKey);
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[1], $completeKey),
    409,
    "same key with different payload rejected",
);
$learning->complete($student, "en-GB", $enrollment, $lessons[3], bin2hex(random_bytes(16)));
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "optional lesson gives no required credit",
);
// ISC-05: renewal of Joomla access is not a new training edition.
$renewalEnrollmentRows = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_enrollments WHERE user_id=' . (int) $student->id
        . ' AND course_id=' . (int) $course . ' ORDER BY id'
)->loadAssocList();
$renewalEditionRows = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_editions WHERE course_id=' . (int) $course . ' ORDER BY id'
)->loadAssocList();
$renewalProgressRows = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_lesson_progress WHERE enrollment_id=' . (int) $enrollment . ' ORDER BY lesson_id'
)->loadAssocList();
$beforeRenewal = [$renewalEnrollmentRows(), $renewalEditionRows(), $renewalProgressRows()];
// Revoke a core group while keeping the same User object with its old cached access levels.
$student->getAuthorisedViewLevels();
\Joomla\CMS\User\UserHelper::removeUserFromGroup((int) $student->id, $learningGroup);
learningDenied(
    fn() => $learning->classroom($student, "en-GB", $enrollment),
    403,
    "current group revocation overrides cached identity",
);
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[0], $completeKey),
    403,
    "idempotent replay still checks current entitlement",
);
learningDenied(
    fn() => $learning->start($student, "en-GB", $course, $key),
    403,
    "start replay cannot restore revoked access",
);
\Joomla\CMS\User\UserHelper::addUserToGroup((int) $student->id, $learningGroup);
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "restoring group retains history",
);
$renewalKey = bin2hex(random_bytes(16));
learningExpect(
    $learning->start($student, "en-GB", $course, $renewalKey) === $enrollment
        && $learning->start($student, "en-GB", $course, $renewalKey) === $enrollment,
    "ISC-05: fresh start and replay after entitlement restoration keep the original enrollment",
);
learningExpect(
    [$renewalEnrollmentRows(), $renewalEditionRows(), $renewalProgressRows()] === $beforeRenewal,
    "ISC-05: restored access does not create an edition or reset the persisted learning history",
);
$viewLevelRules = $db->setQuery(
    "SELECT rules FROM #__viewlevels WHERE id=" . $learningLevel,
)->loadResult();
$viewLevelUpdate = (object) ["id" => $learningLevel, "rules" => "[]"];
$db->updateObject("#__viewlevels", $viewLevelUpdate, "id");
$student->clearAccessRights();
try {
    learningDenied(
        fn() => $learning->classroom($student, "en-GB", $enrollment),
        403,
        "fresh authorization denies classroom after viewing-level revocation",
    );
    learningDenied(
        fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[0], $completeKey),
        403,
        "viewing-level revocation blocks completion replay before any write",
    );
    learningDenied(
        fn() => $learning->start($student, "en-GB", $course, $key),
        403,
        "viewing-level revocation blocks enrollment replay without restoring access",
    );
} finally {
    $viewLevelRestore = (object) ["id" => $learningLevel, "rules" => $viewLevelRules];
    $db->updateObject("#__viewlevels", $viewLevelRestore, "id");
    $student->clearAccessRights();
}
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "restoring the viewing level refreshes the same session and preserves history",
);
fixtureUpdate("users", (object) ["id" => (int) $student->id, "block" => 1]);
learningDenied(
    fn() => $learning->classroom($student, "en-GB", $enrollment),
    403,
    "fresh account block overrides session state",
);
fixtureUpdate("users", (object) ["id" => (int) $student->id, "block" => 0]);
fixtureUpdate("jlms_enrollments", (object) ["id" => $enrollment, "status" => "suspended"]);
learningDenied(fn() => $learning->start($student, "en-GB", $course, $key), 403, "start cannot reactivate a suspension");
fixtureUpdate(
    "jlms_enrollments",
    (object) [
        "id" => $enrollment,
        "status" => "active",
        "ends_at" => "2000-01-01 00:00:00",
    ],
);
learningDenied(fn() => $learning->classroom($student, "en-GB", $enrollment), 403, "expired educational window denied");
fixtureUpdate("jlms_enrollments", (object) ["id" => $enrollment, "ends_at" => null], true);
$edition = (int) $db->setQuery("SELECT edition_id FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult();
fixtureUpdate("jlms_editions", (object) ["id" => $edition, "status" => "closed"]);
learningDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[1], bin2hex(random_bytes(16))),
    403,
    "closed edition rejects progress",
);
fixtureUpdate("jlms_editions", (object) ["id" => $edition, "status" => "open"]);
fixtureUpdate("categories", (object) ["id" => $catid, "published" => 0]);
learningDenied(
    fn() => $learning->classroom($student, "en-GB", $enrollment),
    404,
    "category withdrawal blocks direct classroom",
);
fixtureUpdate("categories", (object) ["id" => $catid, "published" => 1]);
// EDGE-14: removing a native catalogue level must not leave the classroom accessible
// just because the separate content level is still valid.
$edgeLevel = (object) ["title" => "CI removed catalogue level", "ordering" => 0, "rules" => "[1]"];
$db->insertObject("#__viewlevels", $edgeLevel, "id");
fixtureUpdate("jlms_courses", (object) ["id" => $course, "catalog_access" => (int) $edgeLevel->id]);
$db->setQuery("DELETE FROM #__viewlevels WHERE id=" . (int) $edgeLevel->id)->execute();
try {
    learningDenied(
        fn() => $learning->classroom($student, "en-GB", $enrollment),
        404,
        "EDGE-14: deleted catalogue level blocks enrolled classroom without public fallback",
    );
    $invalidReferences = \Jlms\Component\Jlms\Administrator\Application\CourseReferenceDiagnostics::hasInvalid($db);
    $references = \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::courseReferences(
        $invalidReferences
    );
    learningExpect(
        $references["severity"] === "error",
        "EDGE-14: removed viewing level produces administrative configuration warning",
    );
} finally {
    fixtureUpdate("jlms_courses", (object) ["id" => $course, "catalog_access" => 1]);
}
// The category FK prevents ordinary removal; a wrong-extension category is also invalid.
fixtureUpdate("jlms_courses", (object) ["id" => $course, "catid" => 1]);
try {
    learningDenied(
        fn() => $learning->classroom($student, "en-GB", $enrollment),
        404,
        "EDGE-14: wrong category reference blocks enrolled classroom",
    );
    $invalidReferences = \Jlms\Component\Jlms\Administrator\Application\CourseReferenceDiagnostics::hasInvalid($db);
    $references = \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::courseReferences(
        $invalidReferences
    );
    learningExpect(
        $references["severity"] === "error",
        "EDGE-14: wrong category reference produces administrative configuration warning",
    );
} finally {
    fixtureUpdate("jlms_courses", (object) ["id" => $course, "catid" => $catid]);
}
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "EDGE-14: explicit reference repair preserves existing learning history",
);
// LCM-01: publishing state, not promotional scheduling, gates existing classrooms.
$catalog = $component->getCatalogService();
$storedProgress = (int) $db
    ->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" . $enrollment)
    ->loadResult();
foreach ([0, 2, -2] as $blockedState) {
    fixtureUpdate(
        "jlms_courses",
        (object) [
            "id" => $course,
            "state" => $blockedState,
            "publish_down" => "2000-01-01 00:00:00",
        ],
    );
    learningDenied(
        fn() => $catalog->course($student, "en-GB", $course),
        404,
        "nonpublished course absent from public catalog",
    );
    learningDenied(
        fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
        404,
        "nonpublished course rejects new admission",
    );
    learningDenied(
        fn() => $learning->classroom($student, "en-GB", $enrollment),
        404,
        "nonpublished archived or trashed course rejects existing classroom",
    );
    learningDenied(
        fn() => $learning->complete($student, "en-GB", $enrollment, $lessons[1], bin2hex(random_bytes(16))),
        404,
        "nonpublished course rejects progress mutation",
    );
    learningExpect(
        (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult() ===
            $storedProgress,
        "nonpublished lifecycle retains progress",
    );
}
fixtureUpdate("jlms_courses", (object) ["id" => $course, "state" => 1, "publish_down" => "2000-01-01 00:00:00"]);
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["percent"] === 33,
    "promotional end date alone does not revoke the enrolled classroom",
);
fixtureUpdate("jlms_courses", (object) ["id" => $course, "publish_down" => null], true);
learningWorkers([$lessons[1], $lessons[2]]);
$done = $learning->classroom($student, "en-GB", $enrollment);
learningExpect(
    $done["percent"] === 100 && $done["completed_at"] !== null,
    "concurrent distinct requirements complete course once",
);
$stamp = $done["completed_at"];
$learning->complete($student, "en-GB", $enrollment, $lessons[1], bin2hex(random_bytes(16)));
learningExpect(
    $learning->classroom($student, "en-GB", $enrollment)["completed_at"] === $stamp,
    "completion date is immutable on replay",
);
learningExpect(
    (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult() === 3,
    "required counter is exact",
);
learningExpect(
    array_map(
        "intval",
        $db
            ->setQuery(
                "SELECT group_id FROM #__user_usergroup_map WHERE user_id=" . (int) $student->id . " ORDER BY group_id",
            )
            ->loadColumn(),
    ) === [2, $learningGroup],
    "LMS has assigned no additional groups",
);
fixtureUpdate("jlms_courses", (object) ["id" => $course, "enrollment_mode" => "approval"]);
learningDenied(
    fn() => $learning->start($httpStudent, "en-GB", $course, bin2hex(random_bytes(16))),
    409,
    "approval mode cannot bypass request workflow",
);
fixtureUpdate("jlms_courses", (object) ["id" => $course, "enrollment_mode" => "auto"]);
// Independent native text-course fixture: do not change the course used by HTTP and migration tests.
learningExpect(
    $model->save([
        "id" => 0,
        "revision" => 1,
        "title" => "Text certificate fixture",
        "alias" => "text-certificate-fixture",
        "catid" => $catid,
        "language" => "*",
        "catalog_access" => 1,
        "content_access" => $learningLevel,
        "enrollment_mode" => "auto",
        "certificate_enabled" => "enabled",
        "presentation_description" => "<p>Text certificate fixture.</p>",
        "summary" => "Certificate fixture",
    ]),
    "Certificate text fixture saved"
);
$certCourse = (int) $model->getState("course.id");
$certVersion = $authoring->createDraft($actor, $certCourse, 1);
$certScope = static fn(): array => [
    "course_id" => $certCourse,
    "version_id" => $certVersion,
    "expected_version_revision" => (int) $db
        ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $certVersion)->loadResult(),
];
$certModule = $authoring->saveModule($actor, $certScope() + ["id" => 0, "title" => "Certificate chapter"]);
$certLessons = [];
for ($i = 1; $i <= 4; $i++) {
    $certLessons[] = $authoring->saveLesson(
        $actor,
        $certScope() + [
            "id" => 0,
            "module_id" => $certModule,
            "title" => "Certificate lesson " . $i,
            "kind" => "text",
            "required" => $i >= 3 ? "0" : "1",
            "body" => "<p>Certificate text.</p>",
        ]
    );
}
$publication->transition(
    $actor,
    $certCourse,
    $certVersion,
    (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $certCourse)->loadResult(),
    $certScope()["expected_version_revision"],
    (int) $publication->transitions($actor, $certCourse)[0]->id
);
$certEnrollment = $learning->start($student, "en-GB", $certCourse, bin2hex(random_bytes(16)));
$certRows = static fn(): array => $db->setQuery(
    "SELECT d.* FROM #__jlms_certificate_documents AS d JOIN #__jlms_certificates AS c"
    . " ON c.id=d.certificate_id WHERE c.enrollment_id=" . $certEnrollment . " ORDER BY d.id"
)->loadAssocList();
learningExpect($certRows() === [], "CERT-02: publication and enrollment do not issue certificates");
$learning->complete($student, "en-GB", $certEnrollment, $certLessons[2], bin2hex(random_bytes(16)));
learningExpect($certRows() === [], "CERT-02: optional text completion issues no certificate");
$originalEnrollment = $enrollment;
$enrollment = $certEnrollment;
try {
    learningWorkers([$certLessons[0], $certLessons[1]]);
} finally {
    $enrollment = $originalEnrollment;
}
$certSnapshot = $certRows();
learningExpect(
    count($certSnapshot) === 1 && $certSnapshot[0]["serial"] !== ""
    && $certSnapshot[0]["status"] === "pending_render",
    "CERT-04: concurrent required text completions issue exactly one document"
);
$certDone = $learning->classroom($student, "en-GB", $certEnrollment);
learningExpect($certDone["percent"] === 100, "CERT-02: text course is actually completed");
// #1786: a completed learner may read history, but the live teaching calendar gates new writes.
$courseRecord = $db->setQuery(
    'SELECT params_json, publish_down FROM #__jlms_courses WHERE id=' . $certCourse
)->loadObject();
$originalCourseParams = $courseRecord->params_json;
$calendarParams = json_decode($originalCourseParams, true, 32, JSON_THROW_ON_ERROR);
$calendarParams['calendar'] ??= ['_schema' => 1, 'timezone' => 'UTC'];
$calendarParams['calendar']['ends_at'] = gmdate('Y-m-d H:i:s', time() - 60);
$historicalLesson = $certLessons[3];
$optionalProgress = static fn(): array => $db->setQuery(
    'SELECT state, revision FROM #__jlms_lesson_progress WHERE enrollment_id=' . $certEnrollment
        . ' AND lesson_id=' . $historicalLesson
)->loadAssocList();
try {
    fixtureUpdate('jlms_courses', (object) [
        'id' => $certCourse,
        'params_json' => json_encode($calendarParams, JSON_THROW_ON_ERROR),
    ]);
    $historical = $learning->classroom($student, 'en-GB', $certEnrollment, $historicalLesson);
    learningExpect(
        !$historical['learning_window_open'] && $historical['percent'] === 100
            && str_contains($historical['lesson']->body, 'Certificate text.'),
        '#1786 review remains readable without reopening the teaching window'
    );
    learningDenied(
        fn() => $learning->beginLesson(
            $student,
            'en-GB',
            $certEnrollment,
            $historicalLesson,
            bin2hex(random_bytes(16))
        ),
        403,
        '#1786 historical review cannot start optional progress'
    );
    learningDenied(
        fn() => $learning->complete($student, 'en-GB', $certEnrollment, $historicalLesson, bin2hex(random_bytes(16))),
        403,
        '#1786 historical review cannot complete an optional lesson'
    );
    learningExpect(
        $optionalProgress() === [] && $certRows() === $certSnapshot,
        '#1786 historical writes changed nothing'
    );
    fixtureUpdate('jlms_courses', (object) [
        'id' => $certCourse,
        'params_json' => $originalCourseParams,
        'publish_down' => null,
    ], true);
    $activePresentation = $learning->classroom($student, 'en-GB', $certEnrollment, $historicalLesson);
    learningExpect($activePresentation['presentation_available'] === true, '#2138 available presentation is linked');
    fixtureUpdate('jlms_courses', (object) [
        'id' => $certCourse,
        'publish_down' => gmdate('Y-m-d H:i:s', time() - 60),
    ]);
    $promotionalReview = $learning->classroom($student, 'en-GB', $certEnrollment, $historicalLesson);
    learningExpect($promotionalReview['learning_window_open'], '#1786 promotion-only end does not close teaching');
    learningExpect(
        $promotionalReview['presentation_available'] === false && $promotionalReview['percent'] === 100,
        '#2138 unavailable presentation is hidden without changing historical progress'
    );
    $learning->complete($student, 'en-GB', $certEnrollment, $historicalLesson, bin2hex(random_bytes(16)));
    learningExpect(
        ($optionalProgress()[0]['state'] ?? null) === 'completed' && $certRows() === $certSnapshot,
        '#1786 optional completion still works while teaching is open'
    );
} finally {
    fixtureUpdate('jlms_courses', (object) [
        'id' => $certCourse,
        'params_json' => $originalCourseParams,
        'publish_down' => $courseRecord->publish_down,
    ], true);
}
$certKey = bin2hex(random_bytes(16));
$learning->complete($student, "en-GB", $certEnrollment, $certLessons[1], $certKey);
$learning->complete($student, "en-GB", $certEnrollment, $certLessons[1], $certKey);
learningExpect($certRows() === $certSnapshot, "CERT-04: text completion replay preserves the document");
// CFG-02: changing valid global certificate presentation and policy cannot rewrite an issued document.
$cfgParams = \Joomla\CMS\Component\ComponentHelper::getParams("com_jlms");
$cfgSaved = [];
foreach (["certificate_enabled" => 0, "certificate_heading" => "CFG-02 changed heading"] as $field => $value) {
    $cfgSaved[$field] = $cfgParams->get($field);
    $cfgParams->set($field, $value);
}
try {
    $learning->complete($student, "en-GB", $certEnrollment, $certLessons[1], $certKey);
    learningExpect($certRows() === $certSnapshot, "CFG-02: valid settings cannot rewrite issued snapshots");
} finally {
    foreach ($cfgSaved as $field => $value) {
        $cfgParams->set($field, $value);
    }
}
$db->transactionStart();
try {
    $db->setQuery("UPDATE #__jlms_courses SET params_json='invalid' WHERE id=" . $certCourse)->execute();
    $issuer = new \Jlms\Component\Jlms\Administrator\Application\CertificateIssuer($db);
    $certStamp = (string) $db->setQuery(
        "SELECT completed_at FROM #__jlms_enrollments WHERE id=" . $certEnrollment
    )->loadResult();
    learningExpect(
        !$issuer->issueForCompletedEnrollment($certEnrollment, $certVersion, $certStamp),
        "CERT-04: existing issuance short-circuits even if current configuration is invalid"
    );
    learningExpect($certRows() === $certSnapshot, "CERT-04: invalid current settings do not mutate issued documents");
} finally {
    $db->transactionRollback();
}
learningExpect(
    $model->save([
        'id' => 0,
        'revision' => 1,
        'title' => 'Approval fixture',
        'alias' => 'approval-fixture',
        'catid' => $catid,
        'language' => '*',
        'catalog_access' => 1,
        'content_access' => $learningLevel,
        'enrollment_mode' => 'approval',
        'presentation_description' => '<p>Approval course fixture.</p>',
        'summary' => 'Enrollment approval fixture',
    ]),
    'Approval course fixture saved'
);
$approvalCourse = (int) $model->getState('course.id');
$approvalVersion = $authoring->createDraft($actor, $approvalCourse, 1);
$approvalScope = static fn(): array => [
    'course_id' => $approvalCourse,
    'version_id' => $approvalVersion,
    'expected_version_revision' => (int) $db
        ->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $approvalVersion)->loadResult(),
];
$approvalModule = $authoring->saveModule($actor, $approvalScope() + ['id' => 0, 'title' => 'Approval module']);
$authoring->saveLesson($actor, $approvalScope() + [
    'id' => 0,
    'module_id' => $approvalModule,
    'title' => 'Approval lesson',
    'kind' => 'text',
    'required' => '1',
    'body' => '<p>Approval lesson fixture.</p>',
]);
$publication->transition(
    $actor,
    $approvalCourse,
    $approvalVersion,
    (int) $db->setQuery('SELECT revision FROM #__jlms_courses WHERE id=' . $approvalCourse)->loadResult(),
    $approvalScope()['expected_version_revision'],
    (int) $publication->transitions($actor, $approvalCourse)[0]->id
);
$approvalEdition = (int) $db->setQuery('SELECT id FROM #__jlms_editions WHERE course_version_id=' . $approvalVersion)
    ->loadResult();
learningExpect($approvalEdition > 0, 'Approval default edition exists');
// EDGE-03: optional content obeys the frozen navigation mode without chaining later lessons.
foreach (['free', 'sequential'] as $sequenceMode) {
    $sequenceModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
    $sequenceSaved = $sequenceModel->save([
        'id' => 0,
        'revision' => 1,
        'title' => 'Navigation fixture ' . $sequenceMode,
        'alias' => 'navigation-fixture-' . $sequenceMode,
        'catid' => $catid,
        'language' => '*',
        'catalog_access' => 1,
        'content_access' => $learningLevel,
        'enrollment_mode' => 'auto',
        'presentation_description' => '<p>Navigation course fixture.</p>',
    ]);
    learningExpect($sequenceSaved, 'EDGE-03: navigation course is saved');
    $sequenceCourse = (int) $sequenceModel->getState('course.id');
    $sequenceVersion = $authoring->createDraft($actor, $sequenceCourse, 1);
    $sequenceScope = static fn(): array => [
        'course_id' => $sequenceCourse,
        'version_id' => $sequenceVersion,
        'expected_version_revision' => (int) $db
            ->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $sequenceVersion)->loadResult(),
    ];
    $sequenceModule = $authoring->saveModule($actor, $sequenceScope() + ['id' => 0, 'title' => 'Navigation module']);
    $sequenceIds = [];
    foreach (['A', 'B', 'C', 'D'] as $name) {
        $sequenceIds[] = $authoring->saveLesson($actor, $sequenceScope() + [
            'id' => 0,
            'module_id' => $sequenceModule,
            'title' => 'Navigation lesson ' . $name,
            'kind' => 'text',
            'required' => $name === 'C' ? '0' : '1',
            'body' => '<p>Navigation lesson content.</p>',
            'required_lesson_ids' => $name === 'C' ? [$sequenceIds[0]] : [],
        ]);
    }
    $authoring->saveTeachingRules($actor, $sequenceScope() + ['mode' => 'learning', 'sequence_mode' => $sequenceMode]);
    $publication->transition(
        $actor,
        $sequenceCourse,
        $sequenceVersion,
        (int) $db->setQuery('SELECT revision FROM #__jlms_courses WHERE id=' . $sequenceCourse)->loadResult(),
        $sequenceScope()['expected_version_revision'],
        (int) $publication->transitions($actor, $sequenceCourse)[0]->id
    );
    [$requiredA, $requiredB, $optionalC, $requiredD] = $sequenceIds;
    $sequenceEnrollment = $learning->start($other, 'en-GB', $sequenceCourse, bin2hex(random_bytes(16)));
    $explicitBlock = $learning->classroom($other, 'en-GB', $sequenceEnrollment, $optionalC)['lesson'];
    learningExpect(
        $explicitBlock->prerequisite_blocked && $explicitBlock->blocked_by_id === $requiredA,
        'EDGE-03: explicit prerequisite blocks the optional lesson in both modes'
    );
    $learning->complete($other, 'en-GB', $sequenceEnrollment, $requiredA, bin2hex(random_bytes(16)));
    $afterA = $learning->classroom($other, 'en-GB', $sequenceEnrollment, $optionalC)['lesson'];
    learningExpect(
        $sequenceMode === 'sequential'
            ? $afterA->prerequisite_blocked && $afterA->blocked_by_id === $requiredB
            : !$afterA->prerequisite_blocked,
        'EDGE-03: only sequential mode also requires the unfinished previous required lesson'
    );
    $learning->complete($other, 'en-GB', $sequenceEnrollment, $requiredB, bin2hex(random_bytes(16)));
    $afterB = $learning->classroom($other, 'en-GB', $sequenceEnrollment, $requiredD)['lesson'];
    learningExpect(!$afterB->prerequisite_blocked, 'EDGE-03: an incomplete optional lesson does not block the next');
}

file_put_contents(
    dirname($root) . "/learning-fixture.json",
    json_encode(
        [
            "course_id" => $course,
            "lessons" => $lessons,
            "http_user_id" => (int) $httpStudent->id,
            "group_id" => $learningGroup,
            "access_level_id" => $learningLevel,
            "approval_course_id" => $approvalCourse,
            "approval_edition_id" => $approvalEdition,
        ],
        JSON_THROW_ON_ERROR,
    ),
);
echo json_encode(
    [
        "learning_checks" => $checks,
        "status" => "passed",
        "concurrent_workers" => 4,
    ],
    JSON_THROW_ON_ERROR,
) . PHP_EOL;
