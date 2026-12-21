<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-video.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? "");
if (!$root || getenv("JLMS_TEST_DISPOSABLE") !== "1") {
    throw new \RuntimeException("Disposable Joomla site required.");
}
// Set fixture plugin state before Joomla caches its enabled-plugin list.
// The retained-data mode must not alter state, so it can detect upgrade regressions.
if (!in_array($argv[2] ?? "", ["retained", "manual-worker", "video-worker"], true)) {
    $fixtureDb = new \PDO(getenv("JLMS_TEST_DSN"), getenv("JLMS_TEST_USER"), getenv("JLMS_TEST_PASSWORD"), [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
    ]);
    $fixtureDb->exec("UPDATE joomla_extensions SET enabled=1 WHERE type='plugin' AND folder='jlmsvideo'");
    $fixtureDb->exec(
        "UPDATE joomla_extensions SET " .
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.mail_to_user',0) WHERE " .
            "type='plugin' AND folder='user' AND element='joomla'",
    );
    $fixtureDb->exec(
        "UPDATE joomla_extensions SET " .
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.playback_enabled',1) WHERE " .
            "type='plugin' AND folder='jlmsvideo' AND element IN ('youtube','vimeo')",
    );
    $fixtureDb->exec(
        "UPDATE joomla_extensions SET " .
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}')," .
            "'$.video_external_policy','embed','$.video_save_interval_seconds',27) " .
            "WHERE type='component' AND element='com_jlms'",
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

require_once __DIR__ . '/helpers/joomla-video.bootstrap-defines-01.php';
require $root . "/administrator/includes/defines.php";
require $root . "/administrator/includes/framework.php";

require_once __DIR__ . '/helpers/joomla-video.bootstrap-defines-02.php';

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

if (in_array($argv[2] ?? "", ["manual-worker", "video-worker"], true)) {
    $payload = json_decode($argv[3], true, 16, JSON_THROW_ON_ERROR);
    $workerStudent = new \Joomla\CMS\User\User($payload["user"]);
    $workerLearning = $component->getLearningService();
    // The CLI pipe must not mark HTTP headers as sent before Joomla starts its session.
    fwrite(STDOUT, "ready\n");
    fflush(STDOUT);
    if (trim((string) fgets(STDIN)) !== "go") {
        throw new \RuntimeException("PRO-06 worker barrier failed");
    }
    $snapshotGate = $payload["snapshot_gate"] ?? null;
    if ($argv[2] === "manual-worker") {
        if ($snapshotGate !== null) {
            videoWaitForFixtureSignal($snapshotGate . ".read");
        }
        $workerLearning->complete(
            $workerStudent,
            "en-GB",
            $payload["enrollment"],
            $payload["lesson"],
            $payload["key"]
        );
        if ($snapshotGate !== null) {
            file_put_contents($snapshotGate . ".commit", "committed");
        }
    } else {
        $monitor = null;
        if ($snapshotGate !== null) {
            $db->setQuery("SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ")->execute();
            $db->setQuery("SET SESSION innodb_snapshot_isolation = ON")->execute();
            $monitor = new class ($snapshotGate) implements \Joomla\Database\QueryMonitorInterface {
                public int $enrollmentReads = 0;

                public function __construct(private readonly string $gate)
                {
                }

                public function startQuery(string $sql, ?array $boundParams = null): void
                {
                    if (
                        str_starts_with(ltrim(strtoupper($sql)), 'SELECT *')
                        && str_contains($sql, 'jlms_enrollments')
                        && str_ends_with(trim(strtoupper($sql)), 'FOR UPDATE')
                        && ++$this->enrollmentReads === 1
                    ) {
                        // Only the test controls timing. The manual worker commits
                        // after the video read view exists and before the locking read.
                        file_put_contents($this->gate . ".read", "ready");
                        videoWaitForFixtureSignal($this->gate . ".commit");
                    }
                }

                public function stopQuery(): void
                {
                }
            };
            $db->setMonitor($monitor);
        }
        $workerVideo = new \Jlms\Component\Jlms\Administrator\Application\VideoProgressService(
            $db,
            $workerLearning,
            $component->getCurriculumService(),
            static fn(): int => $payload["clock"]
        );
        $workerVideo->save(
            $workerStudent,
            "en-GB",
            $payload["enrollment"],
            $payload["lesson"],
            $payload["session"],
            $payload["revision"],
            1,
            10000,
            $payload["events"]
        );
        if ($monitor !== null && $monitor->enrollmentReads !== 2) {
            throw new \RuntimeException("PRO-06 snapshot-conflict case did not repeat the enrollment lock once");
        }
    }
    echo "worker passed\n";
    exit(0);
}

// LES-04: capacity remains bounded by application and hosting limits.
$capacityStorage = static fn(
    int $configuredMiB,
) => new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
    static fn() => new \Joomla\Registry\Registry(["material_max_mib" => $configuredMiB]),
);
$oneMiBLimit = $capacityStorage(1)->limit();
$zeroMiBLimit = $capacityStorage(0)->limit();
$maxMiBLimit = $capacityStorage(20)->limit();
$oversizedMiBLimit = $capacityStorage(999)->limit();
if ($oneMiBLimit <= 0 || $oneMiBLimit > 1048576) {
    throw new \RuntimeException("LES-04 configured 1 MiB ceiling is not enforced.");
}
if ($zeroMiBLimit !== $oneMiBLimit) {
    throw new \RuntimeException("LES-04 zero configuration must clamp to 1 MiB.");
}
if ($maxMiBLimit <= 0 || $maxMiBLimit > 20 * 1048576) {
    throw new \RuntimeException("LES-04 managed upload limit exceeds 20 MiB.");
}
if ($oversizedMiBLimit !== $maxMiBLimit) {
    throw new \RuntimeException("LES-04 oversized configuration bypasses the ceiling.");
}

$cloudflareManifest = simplexml_load_file(
    dirname(__DIR__) . "/plugins/jlmsvideo/cloudflarestream/cloudflarestream.xml",
);
if (!$cloudflareManifest) {
    throw new \RuntimeException("Cloudflare Stream plugin manifest is invalid.");
}
$cloudflareFields = [];
foreach ($cloudflareManifest->config->fields->fieldset->field as $field) {
    $cloudflareFields[(string) $field["name"]] = $field;
}
if (
    isset($cloudflareFields["signing_key_ref"]) ||
    isset($cloudflareFields["signing_key_id"]) ||
    isset($cloudflareFields["signing_mode"])
) {
    throw new \RuntimeException("Cloudflare Stream must expose only the implemented API signing configuration.");
}
$checks = 0;


// Managed storage is encrypted; explicit external roots must still be private.
$managedVideoRoot = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedVideoStorage(
    static fn(): \Joomla\Registry\Registry => new \Joomla\Registry\Registry(["video_storage_root" => ""]),
);
videoExpect(
    $managedVideoRoot->root() === realpath($root . "/media/com_jlms/private/videos"),
    "default managed video storage is available",
);
$publicVideoRoot = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedVideoStorage(
    static fn(): \Joomla\Registry\Registry => new \Joomla\Registry\Registry(["video_storage_root" => $root]),
);
videoDenied(fn() => $publicVideoRoot->root(), 503, "webroot local video storage is refused");
$goodVideoPath = dirname($root) . "/private-video-sec-p1";
if (!is_dir($goodVideoPath) && !mkdir($goodVideoPath, 0700)) {
    throw new \RuntimeException("SEC-P1 private-video fixture cannot create root");
}
try {
    $goodVideoRoot = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedVideoStorage(
        static fn(): \Joomla\Registry\Registry => new \Joomla\Registry\Registry([
            "video_storage_root" => $goodVideoPath,
        ]),
    );
    videoExpect(
        $goodVideoRoot->root() === realpath($goodVideoPath),
        "configured off-webroot video root remains supported",
    );
} finally {
    rmdir($goodVideoPath);
}


$learning = $component->getLearningService();
$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$actor = $app->getIdentity();
$student = new \Joomla\CMS\User\User(
    (int) $db->setQuery("SELECT id FROM #__users WHERE username='cilearner'")->loadResult(),
);
$other = new \Joomla\CMS\User\User(
    (int) $db->setQuery("SELECT id FROM #__users WHERE username='cilearnerother'")->loadResult(),
);
if (($argv[2] ?? "") === "retained") {
    $fixture = json_decode(file_get_contents(dirname($root) . "/video-fixture.json"), true, 16, JSON_THROW_ON_ERROR);
    $view = $learning->classroom($student, "en-GB", $fixture["enrollment_id"], $fixture["lesson_id"]);
    videoExpect($view["percent"] === 100 && $view["completed_at"] !== null, "video completion survives upgrade");
    echo json_encode(["video_upgrade" => "passed"]) . PHP_EOL;
    exit(0);
}
$level = (int) $db->setQuery("SELECT id FROM #__viewlevels WHERE title='CI learning access'")->loadResult();
$group = (int) $db->setQuery("SELECT id FROM #__usergroups WHERE title='CI learning entitlement'")->loadResult();
$catid = (int) $db
    ->setQuery("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND alias='ci-courses'")
    ->loadResult();
$model = $factory->createModel("Course", "Administrator", ["ignore_request" => true]);
if (
    !$model->save([
        "id" => 0,
        "revision" => 1,
        "title" => "Video fixture",
        "alias" => "video-fixture",
        "catid" => $catid,
        "language" => "*",
        "catalog_access" => 1,
        "content_access" => $level,
        "enrollment_mode" => "auto",
        "presentation_description" => "<p>Course presentation for the publication fixture.</p>",
        "summary" => "Video fixture",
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
$module = $authoring->saveModule($actor, $scope() + ["id" => 0, "title" => "Video chapter"]);
$localAlternative = $authoring->saveLesson($actor, $scope() + [
    "id" => 0, "module_id" => $module, "title" => "Local alternative text",
    "kind" => "text", "required" => "0",
    "body" => "<p>Alternative text is served only by the authorised classroom.</p>",
]);
$lesson = $authoring->saveLesson(
    $actor,
    $scope() + [
        "id" => 0,
        "module_id" => $module,
        "title" => "Video lesson",
        "kind" => "video",
        "video_alternative_lesson_id" => $localAlternative,
        "required" => "1",
        "provider_key" => "youtube",
        "source_reference" => "dQw4w9WgXcQ",
        "duration_seconds" => "10",
        "duration_confirmed" => "1",
        "body" => "<p>Video description</p>",
    ],
);
// SCR-06: explicit manual rule is allowed only after a deliberate author choice.
// A second OPTIONAL video keeps the legacy required coverage fixture unchanged.
$manualVideo = $authoring->saveLesson(
    $actor,
    $scope() + [
        "id" => 0,
        "module_id" => $module,
        "title" => "Manual video lesson",
        "kind" => "video",
        "required" => "0",
        "video_completion_rule" => "manual",
        "provider_key" => "youtube",
        "source_reference" => "dQw4w9WgXcQ",
        "duration_seconds" => "10",
        "duration_confirmed" => "1",
        "body" => "<p>Explicit manual lesson.</p>",
    ],
);
videoExpect(
    (string) $db->setQuery("SELECT completion_rule FROM #__jlms_lessons WHERE id=" .
        $manualVideo)->loadResult() === "manual",
    "SCR-06: explicit manual video rule is persisted in the draft"
);
// Keep the HTTP manual lesson untouched until the browser submits its authenticated form.
$httpManualVideo = $authoring->saveLesson(
    $actor,
    $scope() + [
        "id" => 0,
        "module_id" => $module,
        "title" => "HTTP manual video lesson",
        "kind" => "video",
        "required" => "0",
        "video_completion_rule" => "manual",
        "provider_key" => "youtube",
        "source_reference" => "dQw4w9WgXcQ",
        "duration_seconds" => "10",
        "duration_confirmed" => "1",
        "body" => "<p>Explicit manual lesson for the HTTP fixture.</p>",
    ],
);
$manualCourseSaved = $model->save([
    "id" => 0,
    "revision" => 1,
    "title" => "Required manual video fixture",
    "alias" => "required-manual-video-fixture",
    "catid" => $catid,
    "language" => "*",
    "catalog_access" => 1,
    "content_access" => $level,
    "enrollment_mode" => "auto",
    "presentation_description" => "<p>Required manual video fixture.</p>",
    "summary" => "Required manual video fixture",
]);
if (!$manualCourseSaved) {
    throw new \RuntimeException($model->getError());
}
$manualCourse = (int) $model->getState("course.id");
$manualVersion = $authoring->createDraft($actor, $manualCourse, 1);
$manualScope = static function () use ($db, $manualCourse, $manualVersion): array {
    return [
        "course_id" => $manualCourse,
        "version_id" => $manualVersion,
        "expected_version_revision" => (int) $db
            ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $manualVersion)
            ->loadResult(),
    ];
};
$manualModule = $authoring->saveModule($actor, $manualScope() + ["id" => 0, "title" => "Manual chapter"]);
$requiredManualVideo = $authoring->saveLesson(
    $actor,
    $manualScope() + [
        "id" => 0,
        "module_id" => $manualModule,
        "title" => "Required manual video lesson",
        "kind" => "video",
        "required" => "1",
        "video_completion_rule" => "manual",
        "provider_key" => "youtube",
        "source_reference" => "M7lc1UVf-VE",
        "duration_seconds" => "10",
        "duration_confirmed" => "1",
        "body" => "<p>Explicit required manual video.</p>",
    ],
);
$invalidVideoRule = false;
try {
    $authoring->saveLesson($actor, $scope() + [
        "id" => 0, "module_id" => $module, "title" => "Invalid video rule",
        "kind" => "video", "required" => "0", "video_completion_rule" => "unsafe_rule",
        "provider_key" => "youtube", "source_reference" => "dQw4w9WgXcQ",
        "duration_seconds" => "10", "duration_confirmed" => "1", "body" => "<p>Reject.</p>",
    ]);
} catch (\DomainException $error) {
    $invalidVideoRule = $error->getMessage() === "COM_JLMS_INVALID_INPUT";
}
videoExpect($invalidVideoRule, "SCR-06: unknown manual/video completion rule cannot be submitted");

$cr = (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $course)->loadResult();
$settings = \Joomla\CMS\Component\ComponentHelper::getParams("com_jlms");
$settings->set("video_external_policy", "blocked");
try {
    $publication->transition(
        $actor,
        $course,
        $version,
        $cr,
        $scope()["expected_version_revision"],
        (int) $publication->transitions($actor, $course)[0]->id,
    );
    throw new \RuntimeException("Blocked YouTube policy permitted publication");
} catch (\DomainException $error) {
    videoExpect(
        $error->getMessage() === "COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED",
        "Blocked YouTube policy returns its own actionable error",
    );
} finally {
    $settings->set("video_external_policy", "embed");
}
$publication->transition(
    $actor,
    $course,
    $version,
    $cr,
    $scope()["expected_version_revision"],
    (int) $publication->transitions($actor, $course)[0]->id,
);
$manualCourseRevision = (int) $db
    ->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $manualCourse)
    ->loadResult();
$manualVersionRevision = (int) $db
    ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $manualVersion)
    ->loadResult();
$publication->transition(
    $actor,
    $manualCourse,
    $manualVersion,
    $manualCourseRevision,
    $manualVersionRevision,
    (int) $publication->transitions($actor, $manualCourse)[0]->id,
);
$manualEnrollment = $learning->start($student, "en-GB", $manualCourse, bin2hex(random_bytes(16)));
$enrollment = $learning->start($student, "en-GB", $course, bin2hex(random_bytes(16)));
$now = (int) floor(microtime(true) * 1000);
$service = new \Jlms\Component\Jlms\Administrator\Application\VideoProgressService(
    $db,
    $learning,
    $authoring,
    static function () use (&$now): int {
        return $now;
    },
);
$manualView = $learning->classroom($student, "en-GB", $enrollment, $manualVideo);
videoExpect(
    $manualView["lesson"]->completion_rule === "manual"
    && $manualView["lesson"]->kind === "video",
    "SCR-06: authorised classroom receives only the frozen editorial manual rule"
);
videoDenied(
    fn() => $service->playback($student, "en-GB", $enrollment, $manualVideo, false),
    403,
    "SCR-06: manual video rule does not bypass provider consent"
);
$manualGrant = $service->playback($student, "en-GB", $enrollment, $manualVideo, true);
videoExpect(
    $manualGrant["tracking"] === false && $manualGrant["session_id"] === null,
    "SCR-06: explicit manual video never receives a coverage-tracking session"
);
videoDenied(
    fn() => $learning->complete($other, "en-GB", $enrollment, $manualVideo, bin2hex(random_bytes(16))),
    404,
    "SCR-06: foreign enrollment cannot manually complete a video"
);
$learning->complete($student, "en-GB", $enrollment, $manualVideo, bin2hex(random_bytes(16)));
videoExpect(
    (string) $db->setQuery("SELECT state FROM #__jlms_lesson_progress WHERE enrollment_id=" .
        $enrollment . " AND lesson_id=" . $manualVideo)->loadResult() === "completed",
    "SCR-06: authorised manual video confirmation updates only the lesson ledger"
);
videoExpect(
    (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" .
        $enrollment)->loadResult() === 0,
    "SCR-06: optional manual lesson cannot earn credit for the required coverage video"
);
videoFixtureUpdate(
    "jlms_lessons",
    (object) [
        "id" => $lesson,
        "publish_up" => gmdate("Y-m-d H:i:s", time() + 3600),
        "publish_down" => gmdate("Y-m-d H:i:s", time() + 7200),
    ],
);
videoDenied(
    fn() => $learning->videoContext($student, "en-GB", $enrollment, $lesson),
    403,
    "scheduled video source is protected before release",
);
videoDenied(
    fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
    403,
    "scheduled video player is protected before release",
);
videoFixtureUpdate("jlms_lessons", (object) ["id" => $lesson, "publish_up" => null, "publish_down" => null], true);
videoDenied(fn() => $service->playback($student, "en-GB", $enrollment, $lesson, false), 403, "no consent");
videoDenied(fn() => $service->playback($other, "en-GB", $enrollment, $lesson, true), 404, "foreign enrollment");
videoDenied(fn() => $service->playback(new \Joomla\CMS\User\User(), "en-GB", $enrollment, $lesson, true), 401, "guest");
videoDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lesson, bin2hex(random_bytes(16))),
    403,
    "manual completion cannot bypass video",
);
$view = $learning->classroom($student, "en-GB", $enrollment, $lesson);
videoExpect(
    $view["lesson"]->kind === "video" && !isset($view["lesson"]->source_json),
    "classroom never exposes reference",
);
videoExpect(
    ($view["video_alternative"]["id"] ?? 0) === $localAlternative
    && ($view["video_alternative"]["title"] ?? "") === "Local alternative text",
    "SCR-08: explicit internal alternative is visible only in an authorised course classroom"
);
videoFixtureUpdate("jlms_lessons", (object) [
    "id" => $localAlternative,
    "publish_up" => gmdate("Y-m-d H:i:s", time() + 3600),
]);
$scheduledAlternative = $learning->classroom($student, "en-GB", $enrollment, $lesson);
videoExpect(
    $scheduledAlternative["video_alternative"] === null,
    "SCR-08: scheduled alternative title and link are not disclosed before availability"
);
videoFixtureUpdate("jlms_lessons", (object) ["id" => $localAlternative, "publish_up" => null], true);
$noDisclosure = $learning->classroom($student, "en-GB", $enrollment, $lesson);
videoExpect(
    ($noDisclosure["video_alternative"]["id"] ?? 0) === $localAlternative,
    "SCR-08: a now-available alternative becomes visible without relaxing video policy"
);

// LCM-01: withdrawal, archive and trash stop existing video access without
// deleting progress. A promotional end date alone is not a teaching deadline.
foreach ([0, 2, -2] as $blockedState) {
    videoFixtureUpdate(
        "jlms_courses",
        (object) ["id" => $course, "state" => $blockedState, "publish_down" => "2000-01-01 00:00:00"],
    );
    videoDenied(
        fn() => $learning->videoContext($student, "en-GB", $enrollment, $lesson),
        404,
        "inactive course rejects direct video context",
    );
    videoDenied(
        fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
        404,
        "inactive course rejects video playback",
    );
    videoDenied(
        fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
        404,
        "inactive course rejects a new learner",
    );
}
videoFixtureUpdate("jlms_courses", (object) ["id" => $course, "state" => 1, "publish_down" => "2000-01-01 00:00:00"]);
[, , , $availableVideo] = $learning->videoContext($student, "en-GB", $enrollment, $lesson);
videoExpect($availableVideo->access_expires_at === null, "promotional end date alone is not a playback deadline");
// REL-04: no external adapter is a service availability problem, not an entitlement or a completion.
$withoutProvider = new \Jlms\Component\Jlms\Administrator\Application\CurriculumService(
    $db,
    static fn (string $html): string => $html,
    static fn () => new \Jlms\Contracts\Video\VideoProviderRegistry(),
);
$unavailableVideo = new \Jlms\Component\Jlms\Administrator\Application\VideoProgressService(
    $db,
    $learning,
    $withoutProvider,
    static fn (): int => $now,
);
$boundaryState = static function () use ($db, $enrollment): array {
    $id = (int) $enrollment;
    return [
        $db->setQuery("SELECT completed_at, completed_total FROM #__jlms_enrollments WHERE id=" . $id)->loadAssoc(),
        $db->setQuery("SELECT * FROM #__jlms_lesson_progress WHERE enrollment_id=" . $id . " ORDER BY lesson_id")
            ->loadAssocList(),
        $db->setQuery("SELECT id FROM #__jlms_progress_sessions WHERE enrollment_id=" . $id . " ORDER BY id")
            ->loadColumn(),
    ];
};
$beforeProviderFailure = $boundaryState();
videoDenied(
    fn () => $unavailableVideo->playback($student, "en-GB", $enrollment, $lesson, true),
    503,
    "REL-04 unavailable provider must not issue playback",
);
videoDenied(
    fn () => $unavailableVideo->playback($other, "en-GB", $enrollment, $lesson, true),
    404,
    "REL-04 provider failure cannot relax current access",
);
videoExpect(
    $boundaryState() === $beforeProviderFailure,
    "REL-04 no progress, completion or playback session on provider failure",
);
$a = $service->playback($student, "en-GB", $enrollment, $lesson, true);
$expiredSession = (object) ["id" => $a["session_id"], "expires_at" => gmdate("Y-m-d H:i:s", time() - 3600)];
$db->updateObject("#__jlms_progress_sessions", $expiredSession, "id");
// This separate enrollment needs a real progress parent for the composite FK.
$unrelatedProgress = (object) [
    "enrollment_id" => $manualEnrollment,
    "course_version_id" => $manualVersion,
    "lesson_id" => $requiredManualVideo,
    "source_revision" => 1,
    "coverage_json" => "[]",
    "last_activity_at" => $expiredSession->expires_at,
];
$db->insertObject("#__jlms_lesson_progress", $unrelatedProgress);
$unrelatedExpired = (object) [
    "id" => bin2hex(random_bytes(18)),
    "enrollment_id" => $manualEnrollment,
    "lesson_id" => $requiredManualVideo,
    "source_revision" => 1,
    "player_state_json" => "{}",
    "expires_at" => $expiredSession->expires_at,
];
$db->insertObject("#__jlms_progress_sessions", $unrelatedExpired);
$b = $service->playback($student, "en-GB", $enrollment, $lesson, true);
$expiredCount = (int) $db
    ->setQuery(
        $db
            ->createQuery()
            ->select("COUNT(*)")
            ->from("#__jlms_progress_sessions")
            ->whereIn("id", [$expiredSession->id, $unrelatedExpired->id], \Joomla\Database\ParameterType::STRING),
    )
    ->loadResult();
videoExpect($expiredCount === 0, "authorised playback purges eligible expired sessions across enrollments");
$fixtureDelete = $db->createQuery()
    ->delete($db->quoteName("#__jlms_lesson_progress"))
    ->where("enrollment_id = :enrollment")
    ->where("lesson_id = :lesson")
    ->bind(":enrollment", $manualEnrollment, \Joomla\Database\ParameterType::INTEGER)
    ->bind(":lesson", $requiredManualVideo, \Joomla\Database\ParameterType::INTEGER);
$db->setQuery($fixtureDelete)->execute();
$c = $service->playback($student, "en-GB", $enrollment, $lesson, true);
$liveCount = (int) $db
    ->setQuery(
        $db
            ->createQuery()
            ->select("COUNT(*)")
            ->from("#__jlms_progress_sessions")
            ->whereIn("id", [$b["session_id"], $c["session_id"]], \Joomla\Database\ParameterType::STRING),
    )
    ->loadResult();
videoExpect($liveCount === 2, "expiry cleanup never deletes live sessions");
videoExpect($b["options"]["reference"] === "dQw4w9WgXcQ" && !isset($b["playback_token"]), "safe descriptor");
videoFixtureUpdate("jlms_courses", (object) ["id" => $course, "state" => 1, "publish_down" => null], true);
$event = static fn(
    int $id,
    string $type,
    int $p,
    int $t,
    bool $playing = true,
    int $rate = 1000
): array => [
    "id" => $id,
    "type" => $type,
    "position_ms" => $p,
    "client_ms" => $t,
    "rate_milli" => $rate,
    "playing" => $playing,
];
$batch = json_encode([$event(1, "play", 0, 0), $event(2, "position", 5000, 5000)], JSON_THROW_ON_ERROR);
$now += 5000;
$save = static fn(array $grant, int $seq, string $events, int $duration = 10000) => $service->save(
    $student,
    "en-GB",
    $enrollment,
    $lesson,
    $grant["session_id"],
    $grant["source_revision"],
    $seq,
    $duration,
    $events,
);
$r = $save($b, 1, $batch);
videoExpect($r["covered_ms"] === 5000 && !$r["lesson_completed"], "first valid interval");
videoExpect($save($b, 1, $batch)["replay"], "identical batch replay");

// VID-08: replacing the provider resource advances its identity revision. An
// already-issued grant cannot write against the replacement, and existing
// coverage is not silently rebound to the new source.
$identitySourceBefore = $db->setQuery(
    "SELECT provider_key, source_json, source_revision FROM #__jlms_lessons WHERE id=" . (int) $lesson,
)->loadAssoc();
$identityProgressBefore = $db->setQuery(
    "SELECT source_revision, coverage_json, covered_ms, resume_ms, state, completed_at, revision " .
        "FROM #__jlms_lesson_progress WHERE enrollment_id=" . (int) $enrollment . " AND lesson_id=" . (int) $lesson,
)->loadAssoc();
$replacementSource = json_decode($identitySourceBefore["source_json"], true, 16, JSON_THROW_ON_ERROR);
$replacementSource["reference"] = "M7lc1UVf-VE";
$replacementIdentity = (object) [
    "id" => $lesson,
    "source_json" => json_encode($replacementSource, JSON_THROW_ON_ERROR),
    "source_revision" => (int) $identitySourceBefore["source_revision"] + 1,
];
$db->updateObject("#__jlms_lessons", $replacementIdentity, "id");
try {
    videoDenied(fn() => $save($b, 2, $batch), 409, "VID-08 replaced provider source rejects an old playback grant");
    videoDenied(
        fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
        409,
        "VID-08 replacement cannot silently reuse progress from the prior source revision",
    );
    $identityProgressAfter = $db->setQuery(
        "SELECT source_revision, coverage_json, covered_ms, resume_ms, state, completed_at, revision " .
            "FROM #__jlms_lesson_progress WHERE enrollment_id=" . (int) $enrollment . " AND lesson_id=" .
            (int) $lesson,
    )->loadAssoc();
    videoExpect(
        $identityProgressAfter === $identityProgressBefore,
        "VID-08 stale source attempts leave prior progress unchanged",
    );
} finally {
    $restoreIdentity = (object) [
        "id" => $lesson,
        "source_json" => $identitySourceBefore["source_json"],
        "source_revision" => (int) $identitySourceBefore["source_revision"],
    ];
    $db->updateObject("#__jlms_lessons", $restoreIdentity, "id");
}
videoExpect($save($b, 1, $batch)["replay"], "VID-08 restoring the isolated fixture preserves its original grant");

// LCM-01: a pre-existing session cannot bypass archive/withdrawal/trash using
// an idempotent replay, a fresh sequence or a fresh playback request. Test with
// deliberately stale open flags: course state must gate access independently.
$beforeLifecycleProgress = $db
    ->setQuery(
        "SELECT covered_ms, resume_ms, state, completed_at, revision FROM " .
            "#__jlms_lesson_progress WHERE enrollment_id=" .
            (int) $enrollment .
            " AND lesson_id=" .
            (int) $lesson,
    )
    ->loadAssoc();
$beforeLifecycleSession = $db
    ->setQuery(
        "SELECT sequence_no, last_batch_hash FROM #__jlms_progress_sessions WHERE id=" . $db->quote($b["session_id"]),
    )
    ->loadAssoc();
foreach ([0, 2, -2] as $inactiveCourseState) {
    videoFixtureUpdate(
        "jlms_courses",
        (object) ["id" => $course, "state" => $inactiveCourseState, "admissions_open" => 1, "delivery_enabled" => 1],
    );
    videoDenied(
        fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
        404,
        "LCM-01 inactive course denies new playback",
    );
    videoDenied(fn() => $save($b, 1, $batch), 404, "LCM-01 inactive course denies idempotent session replay");
    videoDenied(fn() => $save($b, 2, $batch), 404, "LCM-01 inactive course denies new session telemetry");
    videoDenied(
        fn() => $learning->start($other, "en-GB", $course, bin2hex(random_bytes(16))),
        404,
        "LCM-01 inactive course denies direct new enrollment",
    );
    $afterLifecycleProgress = $db
        ->setQuery(
            "SELECT covered_ms, resume_ms, state, completed_at, revision FROM " .
                "#__jlms_lesson_progress WHERE enrollment_id=" .
                (int) $enrollment .
                " AND lesson_id=" .
                (int) $lesson,
        )
        ->loadAssoc();
    $afterLifecycleSession = $db
        ->setQuery(
            "SELECT sequence_no, last_batch_hash FROM #__jlms_progress_sessions WHERE id=" .
                $db->quote($b["session_id"]),
        )
        ->loadAssoc();
    videoExpect(
        $afterLifecycleProgress === $beforeLifecycleProgress && $afterLifecycleSession === $beforeLifecycleSession,
        "LCM-01 inactive state preserves progress and session metadata without writes",
    );
}
videoFixtureUpdate(
    "jlms_courses",
    (object) ["id" => $course, "state" => 1, "admissions_open" => 1, "delivery_enabled" => 1],
);
videoExpect($save($b, 1, $batch)["replay"], "LCM-01 restored fixture retains valid session replay");

// ISC-07: revocation during an already-open player session must reject both
// fresh playback and writes, including an otherwise valid idempotent replay.
// Restore only the isolated CI enrollment; all learning history must survive.
$originalEnrollmentStatus = (string) $db
    ->setQuery("SELECT status FROM #__jlms_enrollments WHERE id=" . (int) $enrollment)
    ->loadResult();
$priorProgress = $db
    ->setQuery(
        "SELECT covered_ms, resume_ms, state, completed_at, revision FROM " .
            "#__jlms_lesson_progress WHERE enrollment_id=" .
            (int) $enrollment .
            " AND lesson_id=" .
            (int) $lesson,
    )
    ->loadAssoc();
$priorPlayerSession = $db
    ->setQuery(
        "SELECT sequence_no, last_batch_hash FROM #__jlms_progress_sessions WHERE id=" . $db->quote($b["session_id"]),
    )
    ->loadAssoc();
try {
    foreach (["suspended", "cancelled"] as $revokedStatus) {
        $revocation = (object) ["id" => $enrollment, "status" => $revokedStatus];
        $db->updateObject("#__jlms_enrollments", $revocation, "id");
        videoDenied(
            fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
            403,
            "revoked enrollment rejects fresh video playback: " . $revokedStatus,
        );
        videoDenied(
            fn() => $save($b, 1, $batch),
            403,
            "revoked enrollment rejects replay of active session: " . $revokedStatus,
        );
        videoDenied(
            fn() => $save($b, 2, $batch),
            403,
            "revoked enrollment rejects new telemetry in active session: " . $revokedStatus,
        );
        $afterProgress = $db
            ->setQuery(
                "SELECT covered_ms, resume_ms, state, completed_at, revision FROM " .
                    "#__jlms_lesson_progress WHERE enrollment_id=" .
                    (int) $enrollment .
                    " AND lesson_id=" .
                    (int) $lesson,
            )
            ->loadAssoc();
        $afterPlayerSession = $db
            ->setQuery(
                "SELECT sequence_no, last_batch_hash FROM #__jlms_progress_sessions WHERE id=" .
                    $db->quote($b["session_id"]),
            )
            ->loadAssoc();
        videoExpect(
            $afterProgress === $priorProgress && $afterPlayerSession === $priorPlayerSession,
            "revoked enrollment preserves progress and session without writing: " . $revokedStatus,
        );
    }
} finally {
    $restore = (object) ["id" => $enrollment, "status" => $originalEnrollmentStatus];
    $db->updateObject("#__jlms_enrollments", $restore, "id");
}
videoExpect($save($b, 1, $batch)["replay"], "restored enrollment retains valid idempotent player replay");

videoDenied(fn() => $save($b, 1, "[]"), 409, "different replay");
videoDenied(fn() => $save($b, 3, $batch), 409, "sequence gap");
videoDenied(fn() => $save($b, 2, $batch, 20000), 422, "duration mismatch");
$student->getAuthorisedViewLevels();
\Joomla\CMS\User\UserHelper::removeUserFromGroup((int) $student->id, $group);
videoDenied(fn() => $save($b, 1, $batch), 403, "revoked access even on replay");
\Joomla\CMS\User\UserHelper::addUserToGroup((int) $student->id, $group);
$now += 4500;
// PRO-04: an independent playback session replays 3000-5000 ms at 1.5x,
// then watches new content to 9000 ms. Only the union counts.
$otherBatch = json_encode([
    $event(1, "play", 3000, 0, true, 1500),
    $event(2, "position", 6000, 2000, true, 1500),
    $event(3, "ratechange", 6000, 2000, true, 1000),
    $event(4, "position", 8000, 4000, true, 1000),
    $event(5, "ratechange", 8000, 4000, true, 2000),
    $event(6, "pause", 9000, 4500, false, 2000),
], JSON_THROW_ON_ERROR);
$r = $save($c, 1, $otherBatch);
videoExpect(
    $r["covered_ms"] === 9000 && $r["lesson_completed"] && $r["course_completed"],
    "cross-tab interval union completes exactly with overlap and playback-rate changes",
);
videoExpect($r["resume_conflict"] && $r["resume_ms"] === 5000, "stale tab cannot overwrite resume");
$now += 1000;
$staleAgain = json_encode([$event(3, "position", 6000, 6000)], JSON_THROW_ON_ERROR);
$r = $save($b, 2, $staleAgain);
videoExpect(
    $r["resume_conflict"] && $r["resume_ms"] === 5000,
    "stale session keeps the newer resume after first conflict",
);
$replay = $save($b, 2, $staleAgain);
videoExpect(
    $replay["replay"] && $replay["resume_conflict"] && $replay["resume_ms"] === 5000,
    "idempotent replay preserves the stale resume conflict",
);
$now += 1000;
$staleThird = json_encode([$event(4, "position", 7000, 7000)], JSON_THROW_ON_ERROR);
$r = $save($b, 3, $staleThird);
videoExpect($r["resume_conflict"] && $r["resume_ms"] === 5000, "repeated stale writes cannot replace the newer resume");

videoExpect(
    (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult() === 1,
    "completion counted once",
);
$persistedResume = (int) $db
    ->setQuery(
        "SELECT resume_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" .
            $enrollment .
            " AND lesson_id=" .
            $lesson,
    )
    ->loadResult();
$completedReplay = $service->playback($student, "en-GB", $enrollment, $lesson, true);
videoExpect(
    $completedReplay["lesson_completed"] === true && $completedReplay["resume_ms"] === 0,
    "a completed lesson opens from the beginning rather than seeking to its previous end",
);
videoExpect(
    (int) $db
        ->setQuery(
            "SELECT resume_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" .
                $enrollment .
                " AND lesson_id=" .
                $lesson,
        )
        ->loadResult() === $persistedResume,
    "reopening does not erase stored resume, coverage, or historical completion",
);
videoExpect(
    (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" . $enrollment)->loadResult() === 1,
    "reopening a completed video never counts completion twice",
);
$service->close($student, "en-GB", $enrollment, $lesson, $completedReplay["session_id"]);
videoExpect($save($c, 1, $otherBatch)["replay"], "completion replay");
$service->close($student, "en-GB", $enrollment, $lesson, $b["session_id"]);
videoDenied(
    fn() => $save($b, 2, json_encode([$event(3, "position", 6000, 6000)], JSON_THROW_ON_ERROR)),
    409,
    "closed session cannot write",
);
$manualClassroom = $learning->classroom($student, "en-GB", $manualEnrollment, $requiredManualVideo);
videoExpect(
    $manualClassroom["lesson"]->completion_rule === "manual",
    "SCR-06: required manual video uses the explicitly selected rule",
);
$learning->complete($student, "en-GB", $manualEnrollment, $requiredManualVideo, bin2hex(random_bytes(16)));
videoExpect(
    (string) $db->setQuery("SELECT state FROM #__jlms_lesson_progress WHERE enrollment_id=" .
        $manualEnrollment . " AND lesson_id=" . $requiredManualVideo)->loadResult() === "completed",
    "SCR-06: explicitly required manual video completes through the authorized confirmation",
);
videoExpect(
    (int) $db->setQuery("SELECT completed_total FROM #__jlms_enrollments WHERE id=" .
        $manualEnrollment)->loadResult() === 1,
    "SCR-06: explicit manual rule contributes required completion without video threshold tracking",
);
$manualEnrollmentId = (int) $manualEnrollment;
$db->setQuery("DELETE FROM #__jlms_progress_sessions WHERE enrollment_id=" . $manualEnrollmentId)->execute();
$db->setQuery("DELETE FROM #__jlms_lesson_progress WHERE enrollment_id=" . $manualEnrollmentId)->execute();
$db->setQuery("DELETE FROM #__jlms_enrollments WHERE id=" . $manualEnrollmentId)->execute();

// PRO-06: use a separate student and course so neither the original video
// history nor the required manual-video regression changes. Both independent
// workers compete for the same enrollment through different runtime services.
videoExpect(
    $model->save([
        "id" => 0,
        "revision" => 1,
        "title" => "Mixed progress race fixture",
        "alias" => "mixed-progress-race-fixture",
        "catid" => $catid,
        "language" => "*",
        "catalog_access" => 1,
        "content_access" => $level,
        "enrollment_mode" => "auto",
        "certificate_enabled" => "enabled",
        "presentation_description" => "<p>Mixed completion race.</p>",
        "summary" => "Mixed completion race",
    ]),
    "PRO-06 mixed course saved"
);
$raceCourse = (int) $model->getState("course.id");
$raceVersion = $authoring->createDraft($actor, $raceCourse, 1);
$raceScope = static fn(): array => [
    "course_id" => $raceCourse,
    "version_id" => $raceVersion,
    "expected_version_revision" => (int) $db
        ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $raceVersion)
        ->loadResult(),
];
$raceModule = $authoring->saveModule($actor, $raceScope() + ["id" => 0, "title" => "Mixed progress"]);
$raceText = $authoring->saveLesson($actor, $raceScope() + [
    "id" => 0,
    "module_id" => $raceModule,
    "title" => "Manual confirmation",
    "kind" => "text",
    "required" => "1",
    "body" => "<p>Confirm this lesson.</p>",
]);
$raceVideo = $authoring->saveLesson($actor, $raceScope() + [
    "id" => 0,
    "module_id" => $raceModule,
    "title" => "Tracked video",
    "kind" => "video",
    "required" => "1",
    "provider_key" => "youtube",
    "source_reference" => "dQw4w9WgXcQ",
    "duration_seconds" => "10",
    "duration_confirmed" => "1",
    "body" => "<p>Tracked video.</p>",
]);
$publication->transition(
    $actor,
    $raceCourse,
    $raceVersion,
    (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $raceCourse)->loadResult(),
    $raceScope()["expected_version_revision"],
    (int) $publication->transitions($actor, $raceCourse)[0]->id
);
$raceStudent = new \Joomla\CMS\User\User();
$raceStudentData = [
    "name" => "CI Mixed Progress",
    "username" => "civideomixed",
    "email" => "civideomixed@example.invalid",
    "password" => "Ci-only-Learner-Password-2026",
    "password2" => "Ci-only-Learner-Password-2026",
    "groups" => [2, $group],
    "block" => 0,
    "activation" => "",
];
videoExpect(
    $raceStudent->bind($raceStudentData) && $raceStudent->save(),
    "PRO-06 mixed progress student saved"
);
$raceStudent = new \Joomla\CMS\User\User((int) $raceStudent->id);
$raceEnrollment = $learning->start($raceStudent, "en-GB", $raceCourse, bin2hex(random_bytes(16)));
$raceClock = (int) floor(microtime(true) * 1000) - 9000;
$raceService = new \Jlms\Component\Jlms\Administrator\Application\VideoProgressService(
    $db,
    $learning,
    $authoring,
    static function () use (&$raceClock): int {
        return $raceClock;
    }
);
$raceGrant = $raceService->playback($raceStudent, "en-GB", $raceEnrollment, $raceVideo, true);
$raceEvents = json_encode([
    $event(1, "play", 0, 0),
    $event(2, "pause", 9000, 9000, false),
], JSON_THROW_ON_ERROR);
$raceClock += 9000;
$raceKey = bin2hex(random_bytes(16));
$raceIdentity = ["user" => (int) $raceStudent->id, "enrollment" => $raceEnrollment];
$racePayloads = [
    "manual-worker" => $raceIdentity + ["lesson" => $raceText, "key" => $raceKey],
    "video-worker" => $raceIdentity + [
        "lesson" => $raceVideo,
        "session" => $raceGrant["session_id"],
        "revision" => $raceGrant["source_revision"],
        "events" => $raceEvents,
        "clock" => $raceClock,
    ],
];
// MariaDB exposes snapshot isolation on newer versions. MySQL and older
// MariaDB run the ordinary two-worker scenario without test-specific timing.
$snapshotSupported = $db->setQuery("SHOW SESSION VARIABLES LIKE 'innodb_snapshot_isolation'")->loadAssoc();
if ($snapshotSupported) {
    $snapshotGate = tempnam(sys_get_temp_dir(), "jlms-pro06-");
    if ($snapshotGate === false) {
        throw new \RuntimeException("PRO-06 snapshot fixture could not allocate a signal path");
    }
    try {
        foreach ($racePayloads as &$racePayload) {
            $racePayload["snapshot_gate"] = $snapshotGate;
        }
        unset($racePayload);
        videoRaceWorkers($root, $racePayloads);
    } finally {
        foreach ([$snapshotGate, $snapshotGate . ".read", $snapshotGate . ".commit"] as $signal) {
            if (is_file($signal)) {
                unlink($signal);
            }
        }
    }
} else {
    videoRaceWorkers($root, $racePayloads);
}
$raceSnapshot = static fn(): array => $db->setQuery(
    "SELECT d.* FROM #__jlms_certificate_documents AS d JOIN #__jlms_certificates AS c"
    . " ON c.id=d.certificate_id WHERE c.enrollment_id=" . $raceEnrollment . " ORDER BY d.id"
)->loadAssocList();
$raceDocuments = $raceSnapshot();
$raceCompletion = $db->setQuery(
    "SELECT completed_total, completed_at FROM #__jlms_enrollments WHERE id=" . $raceEnrollment
)->loadAssoc();
videoExpect(
    (int) $raceCompletion["completed_total"] === 2 && $raceCompletion["completed_at"] !== null,
    "PRO-06 concurrent manual and video endpoints complete the two required lessons once"
);
videoExpect(
    count($raceDocuments) === 1 && $raceDocuments[0]["serial"] !== "",
    "PRO-06 concurrent manual and video endpoints issue exactly one certificate document"
);
$raceMailKey = hash("sha256", "course.completed:" . $raceEnrollment);
$raceMailCount = static fn(): int => (int) $db->setQuery(
    "SELECT COUNT(*) FROM #__jlms_mail_queue WHERE event_key=" . $db->quote($raceMailKey)
)->loadResult();
videoExpect($raceMailCount() === 1, "PRO-06 concurrent completion queues one course.completed message");
$learning->complete($raceStudent, "en-GB", $raceEnrollment, $raceText, $raceKey);
$learning->complete($raceStudent, "en-GB", $raceEnrollment, $raceText, bin2hex(random_bytes(16)));
videoExpect(
    $raceService->save(
        $raceStudent,
        "en-GB",
        $raceEnrollment,
        $raceVideo,
        $raceGrant["session_id"],
        $raceGrant["source_revision"],
        1,
        10000,
        $raceEvents
    )["replay"],
    "PRO-06 video completion replay after mixed endpoint race"
);
videoExpect(
    $raceSnapshot() === $raceDocuments && $raceMailCount() === 1
        && $db->setQuery(
            "SELECT completed_total, completed_at FROM #__jlms_enrollments WHERE id=" . $raceEnrollment
        )->loadAssoc() === $raceCompletion,
    "PRO-06 cross-endpoint replays preserve completion and certificate identity"
);
$raceService->close($raceStudent, "en-GB", $raceEnrollment, $raceVideo, $raceGrant["session_id"]);
// A dedicated public course menu is a different SEF destination from its classroom.
$courseMenu = new \Joomla\CMS\Table\Menu($db);
$courseMenu->setLocation(1, 'last-child');
$courseMenu->bind([
    'title' => 'HTTP video course fixture',
    'alias' => 'ci-video-course',
    'menutype' => 'mainmenu',
    'type' => 'component',
    'link' => 'index.php?option=com_jlms&view=course&id=' . $course,
    'component_id' => (int) $db->setQuery(
        "SELECT extension_id FROM #__extensions WHERE type='component' AND element='com_jlms'"
    )->loadResult(),
    'published' => 1,
    'access' => 1,
    'language' => '*',
    'home' => 0,
    'params' => '{}',
]);
videoExpect($courseMenu->check() && $courseMenu->store(), 'Native video HTTP course menu fixture');
file_put_contents(
    dirname($root) . "/video-fixture.json",
    json_encode(
        [
            "course_id" => $course,
            "enrollment_id" => $enrollment,
            "lesson_id" => $lesson,
            "manual_lesson_id" => $httpManualVideo,
            "course_menu_id" => (int) $courseMenu->id,
            "user_id" => (int) $student->id,
        ],
        JSON_THROW_ON_ERROR,
    ),
);
echo json_encode(["video_checks" => $checks, "status" => "passed"]) . PHP_EOL;
