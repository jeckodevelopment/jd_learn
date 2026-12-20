<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-cloudflare.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? "");
if (!$root || getenv("JLMS_TEST_DISPOSABLE") !== "1") {
    throw new \RuntimeException("Disposable Joomla site required.");
}
// Set fixture plugin state before Joomla caches its enabled-plugin list.
// The retained-data mode must not alter state, so it can detect upgrade regressions.
if (($argv[2] ?? "") !== "retained") {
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
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.video_external_policy','embed') " .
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

require_once __DIR__ . '/helpers/joomla-cloudflare.bootstrap-defines-01.php';
require $root . "/administrator/includes/defines.php";
require $root . "/administrator/includes/framework.php";

require_once __DIR__ . '/helpers/joomla-cloudflare.bootstrap-defines-02.php';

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

require __DIR__ . "/cloudflare-fixture.php";
use Jlms\Plugin\Jlmsvideo\Cloudflarestream\Provider\Provider;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Administrator\Application\VideoProgressService;
$checks = 0;


[$config, $secrets, $transport, $remote] = cloudflareFixture();
$provider = new Provider($config, $secrets, $transport);
$registry = new \Jlms\Contracts\Video\VideoProviderRegistry();
$registry->register($provider->getDescriptor(), static fn() => $provider);
$authoring = new CurriculumService(
    $db,
    static fn(string $body): string => \Joomla\CMS\Component\ComponentHelper::filterText($body),
    static fn() => $registry,
);
$component->setCurriculumService($authoring);
$learning = $component->getLearningService();
$publication = $component->getPublicationService();
$actor = $app->getIdentity();
$student = new \Joomla\CMS\User\User(
    (int) $db->setQuery("SELECT id FROM #__users WHERE username='cilearner'")->loadResult(),
);
$other = new \Joomla\CMS\User\User(
    (int) $db->setQuery("SELECT id FROM #__users WHERE username='cilearnerother'")->loadResult(),
);
$group = (int) $db->setQuery("SELECT id FROM #__usergroups WHERE title='CI learning entitlement'")->loadResult();
$level = (int) $db->setQuery("SELECT id FROM #__viewlevels WHERE title='CI learning access'")->loadResult();
$catid = (int) $db
    ->setQuery("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND alias='ci-courses'")
    ->loadResult();
$model = $factory->createModel("Course", "Administrator", ["ignore_request" => true]);
if (
    !$model->save([
        "id" => 0,
        "revision" => 1,
        "title" => "Stream fixture",
        "alias" => "stream-fixture",
        "catid" => $catid,
        "language" => "*",
        "catalog_access" => 1,
        "content_access" => $level,
        "enrollment_mode" => "auto",
        "presentation_description" => "<p>Course presentation for the publication fixture.</p>",
        "summary" => "Stream fixture",
    ])
) {
    throw new \RuntimeException($model->getError());
}
$course = (int) $model->getState("course.id");
$version = $authoring->createDraft($actor, $course, 1);
$scope = static fn(): array => [
    "course_id" => $course,
    "version_id" => $version,
    "expected_version_revision" => (int) $db
        ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $version)
        ->loadResult(),
];
$module = $authoring->saveModule($actor, $scope() + ["id" => 0, "title" => "Stream chapter"]);
$lesson = $authoring->saveLesson(
    $actor,
    $scope() + [
        "id" => 0,
        "module_id" => $module,
        "title" => "Protected Stream lesson",
        "kind" => "video",
        "required" => "1",
        "body" => "",
        "provider_key" => "cloudflarestream",
        "source_reference" => str_repeat("b", 32),
        "duration_seconds" => "10",
        "duration_confirmed" => "1",
    ],
);
$transition = (int) $publication->transitions($actor, $course)[0]->id;
$publish = static fn() => $publication->transition(
    $actor,
    $course,
    $version,
    (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $course)->loadResult(),
    $scope()["expected_version_revision"],
    $transition,
);
$remote->protected = false;
streamDenied($publish, "COM_JLMS_VIDEO_REMOTE_UNPROTECTED");
streamExpect(
    $db->setQuery("SELECT status FROM #__jlms_course_versions WHERE id=" . $version)->loadResult() === "draft",
    "unsafe remote video leaves draft untouched",
);
$remote->protected = true;
// Verify that provider HTTP work does not hold course/enrollment row locks: another connection can lock them.
$remote->callback = static function (string $method) use ($course): void {
    $pdo = new \PDO(getenv("JLMS_TEST_DSN"), getenv("JLMS_TEST_USER"), getenv("JLMS_TEST_PASSWORD"), [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec("SET innodb_lock_wait_timeout=1");
    $pdo->beginTransaction();
    $pdo->query("SELECT id FROM joomla_jlms_courses WHERE id=" . $course . " FOR UPDATE");
    $pdo->query("SELECT id FROM joomla_jlms_enrollments WHERE course_id=" . $course . " FOR UPDATE");
    $pdo->rollBack();
};
$publish();
streamExpect(
    $db->setQuery("SELECT status FROM #__jlms_course_versions WHERE id=" . $version)->loadResult() === "published",
    "verified provider permits publication",
);
$enrollment = $learning->start($student, "en-GB", $course, bin2hex(random_bytes(16)));
$now = (int) floor(microtime(true) * 1000);
$service = new VideoProgressService($db, $learning, $authoring, static function () use (&$now): int {
    return $now;
});
$count = count($remote->calls);
streamDenied(fn() => $service->playback($other, "en-GB", $enrollment, $lesson, true), "COM_JLMS_RESOURCE_NOT_FOUND");
streamExpect(count($remote->calls) === $count, "foreign enrollment makes no provider call");
$remote->origins = ["school.example", "*.school.example"];
$beforeUnsafe = count($remote->calls);
streamDenied(
    fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
    "COM_JLMS_VIDEO_ORIGIN_REJECTED",
);
streamExpect(
    array_column(array_slice($remote->calls, $beforeUnsafe), "method") === ["GET"],
    "EDGE-12: wildcard origin blocks initial token before signing",
);
streamExpect(
    (int) $db->setQuery(
        "SELECT COUNT(*) FROM #__jlms_progress_sessions WHERE enrollment_id=" . $enrollment
            . " AND lesson_id=" . $lesson,
    )->loadResult() === 0,
    "EDGE-12: blocked initial playback creates no tracking session",
);
$remote->origins = ["school.example"];
$grant = $service->playback($student, "en-GB", $enrollment, $lesson, true);
streamExpect(
    $grant["provider"] === "cloudflarestream" &&
        isset($grant["options"]["token"]) &&
        !isset($grant["options"]["reference"]),
    "only temporary token reaches player",
);
$session = $grant["session_id"];
$revision = $grant["source_revision"];
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_CONFLICT",
);
$event = static fn(int $id, string $type, int $p, int $t): array => [
    "id" => $id,
    "type" => $type,
    "position_ms" => $p,
    "client_ms" => $t,
    "rate_milli" => 1000,
    "playing" => true,
];
$batch = json_encode([$event(1, "play", 0, 0), $event(2, "position", 4000, 4000)], JSON_THROW_ON_ERROR);
$now += 4000;
$count = count($remote->calls);
$progress = $service->save($student, "en-GB", $enrollment, $lesson, $session, $revision, 1, 10000, $batch);
streamExpect(
    $progress["covered_ms"] === 4000 && count($remote->calls) === $count,
    "progress saves without provider HTTP",
);
$now += 37000;
// A remote privacy change must block renewal even though a previous token was issued.
$remote->protected = false;
$beforePrivacy = count($remote->calls);
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_REMOTE_UNPROTECTED",
);
streamExpect(
    array_column(array_slice($remote->calls, $beforePrivacy), "method") === ["GET"],
    "EDGE-12: remote privacy change denies renewal without signing or fallback",
);
$remote->protected = true;
$sessionBeforeUnsafe = $db->setQuery(
    "SELECT player_state_json FROM #__jlms_progress_sessions WHERE id=" . $db->quote($session),
)->loadResult();
$remote->origins = ["school.example", "*.school.example"];
$beforeUnsafe = count($remote->calls);
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_ORIGIN_REJECTED",
);
streamExpect(
    array_column(array_slice($remote->calls, $beforeUnsafe), "method") === ["GET"],
    "EDGE-12: wildcard origin blocks renewal before signing",
);
$remote->origins = ["school.example"];
$disabledRegistry = new VideoProviderRegistry();
$disabledAuthoring = new CurriculumService(
    $db,
    static fn(string $body): string => \Joomla\CMS\Component\ComponentHelper::filterText($body),
    static fn() => $disabledRegistry,
);
$disabledVideo = new VideoProgressService($db, $learning, $disabledAuthoring, static fn(): int => $now);
$disabledBefore = $db->setQuery(
    "SELECT * FROM #__jlms_lessons WHERE id=" . $lesson,
)->loadAssoc();
$disabledProgress = $db->setQuery(
    "SELECT * FROM #__jlms_lesson_progress WHERE enrollment_id=" . $enrollment . " AND lesson_id=" . $lesson,
)->loadAssoc();
$beforeDisabled = count($remote->calls);
streamDenied(
    fn() => $disabledVideo->playback($student, "en-GB", $enrollment, $lesson, true),
    "COM_JLMS_VIDEO_UNAVAILABLE",
);
streamDenied(
    fn() => $disabledVideo->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_UNAVAILABLE",
);
streamDenied(
    fn() => $disabledVideo->save($student, "en-GB", $enrollment, $lesson, $session, $revision, 1, 10000, $batch),
    "COM_JLMS_VIDEO_UNAVAILABLE",
);
streamDenied(
    fn() => $learning->complete($student, "en-GB", $enrollment, $lesson, bin2hex(random_bytes(16))),
    "COM_JLMS_LEARNING_DENIED",
);
streamExpect(
    count($remote->calls) === $beforeDisabled
    && $disabledBefore === $db->setQuery("SELECT * FROM #__jlms_lessons WHERE id=" . $lesson)->loadAssoc()
    && $disabledProgress === $db->setQuery(
        "SELECT * FROM #__jlms_lesson_progress WHERE enrollment_id=" . $enrollment . " AND lesson_id=" . $lesson,
    )->loadAssoc(),
    "EDGE-14: disabled provider preserves lesson and progress without remote calls or implicit completion",
);
$remote->hls = "https://other.example/" . str_repeat("b", 32) . "/manifest/video.m3u8";
$beforeUnsafe = count($remote->calls);
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_CONFIGURATION",
);
streamExpect(
    array_column(array_slice($remote->calls, $beforeUnsafe), "method") === ["GET"],
    "EDGE-12: mismatched playback host blocks renewal before signing",
);
$remote->hls = null;
streamExpect(
    $db->setQuery(
        "SELECT player_state_json FROM #__jlms_progress_sessions WHERE id=" . $db->quote($session),
    )->loadResult() === $sessionBeforeUnsafe,
    "EDGE-12: rejected renewal preserves session state",
);
$remote->status = 503;
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE",
);
$remote->status = 200;
streamExpect(
    (int) $db
        ->setQuery(
            "SELECT covered_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" .
                $enrollment .
                " AND lesson_id=" .
                $lesson,
        )
        ->loadResult() === 4000,
    "provider failure preserves progress",
);
$renewed = $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true);
streamExpect(
    $renewed["expires_at"] > $grant["expires_at"] && $renewed["source_revision"] === $revision,
    "renewal keeps session/source and extends temporary access",
);
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_VIDEO_CONFLICT",
);
$now += 41000;
// Verify normal server-side renewal denial after a native Joomla entitlement is removed.
$remoteCallsBeforeRevocationCheck = count($remote->calls);
\Joomla\CMS\User\UserHelper::removeUserFromGroup((int) $student->id, $group);
try {
    $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true);
    throw new \LogicException("Expected access denial following native Joomla group removal");
} catch (\RuntimeException $denied) {
    streamExpect(
        $denied->getCode() === 403 && $denied->getMessage() === "COM_JLMS_LEARNING_DENIED",
        "ISC-07: denied by native entitlement after revocation",
    );
}
streamExpect(
    count($remote->calls) === $remoteCallsBeforeRevocationCheck,
    "ISC-07: no provider request or new grant after revocation",
);
\Joomla\CMS\User\UserHelper::addUserToGroup((int) $student->id, $group);
$restoredCoverage = (int) $db->setQuery(
    "SELECT covered_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" . $enrollment . " AND lesson_id=" . $lesson,
)->loadResult();
streamExpect($restoredCoverage === 4000, "ISC-07: progress retained after native Joomla group restore");
echo json_encode(["ISC-07" => "renewal denied 403 before remote, checkpoint preserved 4000 ms"]) . PHP_EOL;
$remote->callback = static function (string $method) use ($student, $group): void {
    if ($method === "POST") {
        \Joomla\CMS\User\UserHelper::removeUserFromGroup((int) $student->id, $group);
    }
};
streamDenied(
    fn() => $service->renew($student, "en-GB", $enrollment, $lesson, $session, $revision, true),
    "COM_JLMS_LEARNING_DENIED",
);
\Joomla\CMS\User\UserHelper::addUserToGroup((int) $student->id, $group);
$remote->callback = null;
// Access revoked while the remote API was running must not deliver an initial token either.
$remote->callback = static function (string $method) use ($student, $group): void {
    if ($method === "POST") {
        \Joomla\CMS\User\UserHelper::removeUserFromGroup((int) $student->id, $group);
    }
};
streamDenied(fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true), "COM_JLMS_LEARNING_DENIED");
\Joomla\CMS\User\UserHelper::addUserToGroup((int) $student->id, $group);
$remote->callback = null;
$now += 61000;
streamDenied(
    fn() => $service->save(
        $student,
        "en-GB",
        $enrollment,
        $lesson,
        $session,
        $revision,
        2,
        10000,
        json_encode([$event(3, "play", 4000, 82000), $event(4, "position", 9000, 87000)], JSON_THROW_ON_ERROR),
    ),
    "COM_JLMS_VIDEO_CONFLICT",
);
streamDenied(
    fn() => $service->save($student, "en-GB", $enrollment, $lesson, $session, $revision, 1, 10000, $batch),
    "COM_JLMS_VIDEO_CONFLICT",
);
streamExpect(
    (int) $db
        ->setQuery(
            "SELECT covered_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" .
                $enrollment .
                " AND lesson_id=" .
                $lesson,
        )
        ->loadResult() === 4000,
    "expired playback replay cannot mutate prior progress",
);
streamExpect(
    (int) $db
        ->setQuery(
            "SELECT covered_ms FROM #__jlms_lesson_progress WHERE enrollment_id=" .
                $enrollment .
                " AND lesson_id=" .
                $lesson,
        )
        ->loadResult() === 4000,
    "expired media cannot award new coverage",
);
$enrollmentRow = (object) ["id" => $enrollment, "ends_at" => gmdate("Y-m-d H:i:s", intdiv($now, 1000) + 25)];
$db->updateObject("#__jlms_enrollments", $enrollmentRow, "id");
$grant = $service->playback($student, "en-GB", $enrollment, $lesson, true);
streamExpect($grant["expires_at"] === intdiv($now, 1000) + 25, "enrollment end bounds issued token");
$enrollmentRow->ends_at = null;
$db->updateObject("#__jlms_enrollments", $enrollmentRow, "id", true);

// EDGE-12: the earliest teaching deadline bounds both issuance and renewal.
// The disposable fixture changes stored windows directly, never a production course.
$editionId = (int) $db->setQuery(
    "SELECT edition_id FROM #__jlms_enrollments WHERE id=" . $enrollment,
)->loadResult();
$editionRow = (object) ["id" => $editionId, "ends_at" => null];
$lessonRow = (object) ["id" => $lesson, "publish_down" => null];
$referenceTime = intdiv($now, 1000);
try {
    foreach ([[30, 45, 50], [45, 30, 50], [45, 50, 30]] as [$lessonEnd, $editionEnd, $enrollmentEnd]) {
        $lessonRow->publish_down = gmdate("Y-m-d H:i:s", $referenceTime + $lessonEnd);
        $editionRow->ends_at = gmdate("Y-m-d H:i:s", $referenceTime + $editionEnd);
        $enrollmentRow->ends_at = gmdate("Y-m-d H:i:s", $referenceTime + $enrollmentEnd);
        $db->updateObject("#__jlms_lessons", $lessonRow, "id");
        $db->updateObject("#__jlms_editions", $editionRow, "id");
        $db->updateObject("#__jlms_enrollments", $enrollmentRow, "id");
        $bounded = $service->playback($student, "en-GB", $enrollment, $lesson, true);
        $request = json_decode($remote->calls[array_key_last($remote->calls)]["body"], true, 16, JSON_THROW_ON_ERROR);
        streamExpect(
            $bounded["expires_at"] === $referenceTime + 30 && $request["exp"] === $referenceTime + 30,
            "EDGE-12: earliest lesson, edition or enrollment deadline bounds provider request and grant",
        );
    }

    $lessonRow->publish_down = gmdate("Y-m-d H:i:s", $referenceTime + 30);
    $editionRow->ends_at = gmdate("Y-m-d H:i:s", $referenceTime + 45);
    $enrollmentRow->ends_at = gmdate("Y-m-d H:i:s", $referenceTime + 50);
    $db->updateObject("#__jlms_lessons", $lessonRow, "id");
    $db->updateObject("#__jlms_editions", $editionRow, "id");
    $db->updateObject("#__jlms_enrollments", $enrollmentRow, "id");
    $bounded = $service->playback($student, "en-GB", $enrollment, $lesson, true);
    $now += 16000;
    $renewBounded = $service->renew(
        $student,
        "en-GB",
        $enrollment,
        $lesson,
        $bounded["session_id"],
        $bounded["source_revision"],
        true,
    );
    streamExpect(
        $renewBounded["expires_at"] === $referenceTime + 30,
        "EDGE-12: renewal cannot extend beyond the lesson deadline",
    );

    $lessonRow->publish_down = "2000-01-01 00:00:00";
    $db->updateObject("#__jlms_lessons", $lessonRow, "id");
    $callsBeforeClosed = count($remote->calls);
    streamDenied(
        fn() => $service->playback($student, "en-GB", $enrollment, $lesson, true),
        "COM_JLMS_LESSON_CLOSED",
    );
    streamDenied(
        fn() => $service->renew(
            $student,
            "en-GB",
            $enrollment,
            $lesson,
            $bounded["session_id"],
            $bounded["source_revision"],
            true,
        ),
        "COM_JLMS_LESSON_CLOSED",
    );
    streamExpect(count($remote->calls) === $callsBeforeClosed, "EDGE-12: closed lesson makes no provider request");
} finally {
    $lessonRow->publish_down = null;
    $editionRow->ends_at = null;
    $enrollmentRow->ends_at = null;
    $db->updateObject("#__jlms_lessons", $lessonRow, "id", true);
    $db->updateObject("#__jlms_editions", $editionRow, "id", true);
    $db->updateObject("#__jlms_enrollments", $enrollmentRow, "id", true);
}
$unbounded = $service->playback($student, "en-GB", $enrollment, $lesson, true);
streamExpect($unbounded["expires_at"] === intdiv($now, 1000) + 60, "EDGE-12: open windows preserve configured TTL");

echo json_encode(
    [
        "stream_integration_checks" => $checks,
        "status" => "passed",
        "remote_transport" => "fixture; no live Cloudflare call",
    ],
    JSON_THROW_ON_ERROR,
) . PHP_EOL;

// Keep the isolated native Form fixture after the course lifecycle assertions.
// SECDEV-06: exercise the installed native plugin manifest through Joomla Form::process.
$secretForm = new \Joomla\CMS\Form\Form('com_plugins.plugin.secdev06');
$secretManifest = $root . '/plugins/jlmsvideo/cloudflarestream/cloudflarestream.xml';
if (!$secretForm->loadFile($secretManifest, false, '//config')) {
    throw new \RuntimeException('SECDEV-06 installed configuration form missing');
}
$filtered = $secretForm->process(['params' => ['api_token_ref' => 'env:JLMS_SECRET_CI_FIXTURE']]);
if (($filtered['params']['api_token_ref'] ?? null) !== 'env:JLMS_SECRET_CI_FIXTURE') {
    throw new \RuntimeException('SECDEV-06 valid reference not preserved');
}
foreach (['ci-disposable-literal-value', 'env:PATH', ['env:PATH']] as $invalid) {
    try {
        $secretForm->process(['params' => ['api_token_ref' => $invalid]]);
        throw new \LogicException('SECDEV-06 invalid reference reached native persistence');
    } catch (\RuntimeException $error) {
        if ($error->getMessage() !== 'COM_JLMS_VIDEO_CONFIGURATION') {
            throw new \RuntimeException('SECDEV-06 unsafe configuration rejection');
        }
    }
}
echo "SECDEV-06 native Joomla configuration form rejects literal secrets before persistence\n";

$account = $config['account_id'];
// This fixture verifies the installed library/database, not the live Cloudflare service.
$siteSecret = (string) Factory::getConfig()->get('secret', '');
$credentialStore = new \Jlms\Contracts\Security\CloudflareCredentialStore($db, $siteSecret);
$first = 'ci-disposable-stream-synthetic-first';
$second = 'ci-disposable-stream-synthetic-second';
streamExpect($credentialStore->available(), 'Stream backend uses standard OpenSSL without custom PHP settings');
try {
    $credentialStore->replace($account, $first);
    $payload = $db->setQuery('SELECT payload FROM #__jlms_cloudflare_credential WHERE id = 1')->loadResult();
    streamExpect(
        is_string($payload) && !str_contains($payload, $first) && $credentialStore->has($account),
        'Stored credential is not plaintext and can be detected without resolving'
    );
    streamExpect($credentialStore->resolve($account) === $first, 'Installed store resolves without getenv');
    streamDenied(fn () => $credentialStore->resolve(str_repeat('f', 32)), 'COM_JLMS_VIDEO_CONFIGURATION');
    $migrated = new \Jlms\Contracts\Security\CloudflareCredentialStore($db, str_repeat('z', 32));
    streamDenied(fn () => $migrated->resolve($account), 'COM_JLMS_VIDEO_CONFIGURATION');
    $credentialStore->replace($account, $second);
    streamExpect($credentialStore->resolve($account) === $second, 'Rotation replaces the installed credential');
    try {
        $credentialStore->replace($account, 'bad token');
        throw new \LogicException('Invalid token reached persistence');
    } catch (\InvalidArgumentException $error) {
        streamExpect($error->getMessage() === 'COM_JLMS_CF_CREDENTIAL_INVALID', 'Invalid token rejected');
    }
    streamExpect($credentialStore->resolve($account) === $second, 'Invalid replacement preserves old token');
} finally {
    $credentialStore->remove();
}
streamExpect(!$credentialStore->has($account), 'Removal clears local credential');
streamDenied(fn () => $credentialStore->resolve($account), 'COM_JLMS_VIDEO_CONFIGURATION');
echo "Stream backend credential storage and rotation passed on installed Joomla\n";
