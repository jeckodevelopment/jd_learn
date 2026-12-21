<?php

declare(strict_types=1);

/* Review workflow integration test; run only on the disposable CI Joomla site. */

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site required.');
}
$_SERVER += ['HTTP_HOST' => 'localhost','SERVER_NAME' => 'localhost','SERVER_PORT' => '80','REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/administrator/index.php?option=com_jlms','SCRIPT_NAME' => '/administrator/index.php',
    'PHP_SELF' => '/administrator/index.php','SCRIPT_FILENAME' => $root . '/administrator/index.php'];

require_once __DIR__ . '/helpers/joomla-publication-review.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-publication-review.bootstrap-defines-02.php';

use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\Workflow\Workflow;
use Joomla\Registry\Registry;
use Jlms\Component\Jlms\Administrator\Infrastructure\WorkflowInstaller;

$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$actorId = (int)$db->setQuery("SELECT id FROM #__users WHERE username='cioperator'")->loadResult();
if (!$actorId) {
    throw new RuntimeException('CI administrator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($actorId));
$app->getSession()->set('user', $app->getIdentity());
$actor = $app->getIdentity();
$component = $app->bootComponent('com_jlms');
$publication = $component->getPublicationService();
$authoring = $component->getCurriculumService();
WorkflowInstaller::install($app, $db);
$workflow = new Workflow('com_jlms.course', $app, $db);
$reviewStageCount = (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_stages WHERE "
    . "title='COM_JLMS_IN_REVIEW' AND workflow_id=(SELECT id FROM "
    . "#__workflows WHERE extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult();
$reviewTransitionCount = (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_transitions WHERE title IN "
    .
            ("('COM_JLMS_SUBMIT_REVIEW_DRAFT','COM_JLMS_SUBMIT_REVIEW_UPDATE','COM_JLMS_RETURN_" .
                "INITIAL_DRAFT','COM_JLMS_RETURN_PUBLISHED_DRAFT','COM_JLMS_APPROVE_REVIEW') AND workflow_id=" .
                "(SELECT id FROM #__workflows WHERE extension='com_jlms.course' AND title='JD Learn' LIMIT 1)")))
    ->loadResult();
$archiveCount = (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_stages WHERE title='JARCHIVED' "
    . "AND workflow_id=(SELECT id FROM #__workflows WHERE "
    . "extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult();
$archiveTransitionCount = (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_transitions WHERE title IN "
    . "('COM_JLMS_ARCHIVE_COURSE','COM_JLMS_RESTORE_COURSE') AND "
    . "workflow_id=(SELECT id FROM #__workflows WHERE "
    . "extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult();
WorkflowInstaller::install($app, $db);
if (
    $reviewStageCount !== 1 || $reviewTransitionCount !== 5
    || $archiveCount !== 1 || $archiveTransitionCount !== 2
    || $reviewStageCount !== (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_stages WHERE "
        . "title='COM_JLMS_IN_REVIEW' AND workflow_id=(SELECT id FROM "
        . "#__workflows WHERE extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult()
    || $reviewTransitionCount !== (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_transitions WHERE title IN "
        .
                    ("('COM_JLMS_SUBMIT_REVIEW_DRAFT','COM_JLMS_SUBMIT_REVIEW_UPDATE','COM_JLMS_" .
                        "RETURN_INITIAL_DRAFT','COM_JLMS_RETURN_PUBLISHED_DRAFT','COM_JLMS_APPROVE_REVIEW') " .
                        "AND workflow_id=(SELECT id FROM #__workflows WHERE extension='com_jlms.course' AND " .
                        "title='JD Learn' LIMIT 1)")))
            ->loadResult()
    || $archiveCount !== (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_stages WHERE title='JARCHIVED' "
        . "AND workflow_id=(SELECT id FROM #__workflows WHERE "
        . "extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult()
    || $archiveTransitionCount !== (int)$db->setQuery(("SELECT COUNT(*) FROM #__workflow_transitions WHERE title "
        . "IN ('COM_JLMS_ARCHIVE_COURSE','COM_JLMS_RESTORE_COURSE') AND "
        . "workflow_id=(SELECT id FROM #__workflows WHERE "
        . "extension='com_jlms.course' AND title='JD Learn' LIMIT 1)"))->loadResult()
) {
    throw new RuntimeException('Review workflow install/upgrade must be idempotent.');
}
$cat = (int)$db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
$model = $component->getMVCFactory()->createModel('Course', 'Administrator', ['ignore_request' => true]);
$alias = 'review-' . bin2hex(random_bytes(6));
$data = ['id' => 0,'title' => 'Review workflow test','alias' => $alias,'catid' => $cat,'language'
    => '*','catalog_access' => 1,'content_access' => 2,
    'enrollment_mode' => 'auto','summary' => 'Review test summary','presentation_description'
        => '<p>Review test course description.</p>','revision' => 1];
if (!$model->save($data)) {
    throw new RuntimeException('Review fixture failed: ' . $model->getError());
}
$course = (int)$model->getState('course.id');
$rev = static fn(string $table, int $id): int=>(int)$db->setQuery('SELECT revision FROM #__jlms_' . $table
    . ' WHERE id=' . (int)$id)->loadResult();
$version = $authoring->createDraft($actor, $course, $rev('courses', $course));
$scope = static fn(int $version): array=>['course_id' => $course,'version_id'
    => $version,'expected_version_revision' => $rev('course_versions', $version)];
$module = $authoring->saveModule($actor, $scope($version) + ['id' => 0,'title' => 'Review module']);
$authoring->saveLesson($actor, $scope($version) + ['id' => 0,'module_id' => $module,'title'
    => 'Review lesson','kind' => 'text','required' => '1','body' => '<p>Review lesson body.</p>']);
$checks = 0;
$expect = static function (bool $ok, string $message) use (&$checks): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
    $checks++;
};
$activeVersion = $version;
$choice = static function (string $action, int $state) use ($publication, $actor, $course, &$activeVersion): object {
    foreach ($publication->transitions($actor, $course, $activeVersion) as $transition) {
        $options = new Registry($transition->options);
        if ($options->get('jlms_action') === $action && (int)$options->get('publishing') === $state) {
            return $transition;
        }
    }
    throw new RuntimeException('Missing workflow choice ' . $action . '/' . $state);
};
$transition = static function (
    object $choice,
    int $version,
    ?string $impact = null
) use (
    $publication,
    $actor,
    $course,
    $rev
): void {
    $publication->transition(
        $actor,
        $course,
        $version,
        $rev('courses', $course),
        $rev('course_versions', $version),
        (int)$choice->id,
        $impact
    );
};
$stage = static function () use ($db, $workflow, $course): string {
    $association = $workflow->getAssociation($course);
    if (!$association) {
        return '';
    }
    return (string)$db->setQuery('SELECT title FROM #__workflow_stages WHERE id=' . (int)$association->stage_id)
        ->loadResult();
};
$review = $choice('review', 0);
$transition($review, $version);
$row = $db->setQuery('SELECT state,current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadObject();
$expect((int)$row->state === 0 && $row->current_version_id === null
    && $stage() === 'COM_JLMS_IN_REVIEW', 'new draft enters native review without becoming public');
$expect($db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $version)
    ->loadResult() === 'draft', 'review does not freeze the candidate');
try {
    $authoring->saveModule($actor, $scope($version) + ['id' => 0,'title' => 'Should be locked']);
    throw new RuntimeException('Reviewer state allowed edits');
} catch (DomainException $e) {
    $expect(
        $e->getMessage() === 'COM_JLMS_VERSION_IN_REVIEW',
        'review state locks draft edits at the service boundary'
    );
}
$return = $choice('return', 0);
$transition($return, $version);
$expect($stage() === 'COM_JLMS_DRAFT', 'reviewer can return an initial draft for changes');
$transition($choice('review', 0), $version);
$transition($choice('publish', 1), $version);
$guest = new \Joomla\CMS\User\User();
$current = (int)$db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadResult();
$expect($current === $version && $stage() === 'JPUBLISHED', 'review approval publishes the validated initial version');
$archiveChoices = $publication->transitions($actor, $course, $version);
$archive = null;
foreach ($archiveChoices as $candidate) {
    $options = new Registry($candidate->options);
    if ($options->get('jlms_action') === 'archive') {
        $archive = $candidate;
    }
}
$expect($archive !== null, 'published course offers an explicit archive transition');
$finderLifecycle = [];
$finderLifecycleWitness = static function ($event) use (&$finderLifecycle, $db, $course): void {
    if ($event->getContext() !== 'com_jlms.course' || (int)$event->getItem()->id !== (int)$course) {
        return;
    }
    $snapshot = $db->setQuery('SELECT state,admissions_open,delivery_enabled FROM #__jlms_courses WHERE id='
        . (int)$course)->loadAssoc();
    $snapshot['event_state'] = (int)$event->getItem()->state;
    $finderLifecycle[] = $snapshot;
};
$app->getDispatcher()->addListener('onFinderAfterSave', $finderLifecycleWitness);
// LIFE-03/09: test the service directly, not just the available UI choices.
$lifecycleSnapshot = static function () use ($db, $course, $version, $stage): array {
    return [
        $db->setQuery('SELECT * FROM #__jlms_courses WHERE id=' . $course)->loadAssoc(),
        $db->setQuery('SELECT * FROM #__jlms_course_versions WHERE id=' . $version)->loadAssoc(),
        $db->setQuery('SELECT a.* FROM #__assets a INNER JOIN #__jlms_courses c ON c.asset_id=a.id'
            . ' WHERE c.id=' . $course)->loadAssoc(),
        $stage(),
    ];
};
$denyLifecycle = static function (callable $attempt, string $reason) use ($expect, $lifecycleSnapshot): void {
    $before = $lifecycleSnapshot();
    $denied = false;
    try {
        $attempt();
    } catch (DomainException $error) {
        $denied = $error->getMessage() === $reason;
    }
    $expect($denied, 'LIFE-03: direct transition rejected: ' . $reason);
    $expect($lifecycleSnapshot() === $before, 'LIFE-09: denied transition preserves record, version and ACL');
};
$denyLifecycle(
    static fn () => $publication->transition(
        $guest,
        $course,
        $version,
        $rev('courses', $course),
        $rev('course_versions', $version),
        (int) $archive->id
    ),
    'JERROR_ALERTNOAUTHOR'
);
$denyLifecycle(
    static fn () => $publication->transition(
        $actor,
        $course,
        $version,
        $rev('courses', $course) + 1,
        $rev('course_versions', $version),
        (int) $archive->id
    ),
    'COM_JLMS_REVISION_CONFLICT'
);
$transition($archive, $version);
$denyLifecycle(static fn () => $transition($archive, $version), 'COM_JLMS_WORKFLOW_REJECTED');
$row = $db->setQuery(('SELECT state,current_version_id,admissions_open,delivery_enabled '
    . 'FROM #__jlms_courses WHERE id=') . $course)->loadObject();
$expect(
    (int)$row->admissions_open === 0 && (int)$row->delivery_enabled === 0,
    'archive closes both admissions and lesson delivery in one transition'
);
$expect((int)$row->state === 2 && (int)$row->current_version_id === $version
    && $stage() === 'JARCHIVED', 'archive hides discovery without changing the live version');
$expect($finderLifecycle !== [] && (int)end($finderLifecycle)['state'] === 2
    && (int)end($finderLifecycle)['event_state'] === 2 && (int)end($finderLifecycle)['admissions_open'] === 0
        &&
        (int)end($finderLifecycle)['delivery_enabled'] ===
             0, 'archive publishes committed Finder refresh with gates closed');
try {
    $component->getCatalogService()->course($guest, 'en-GB', $course);
    throw new RuntimeException('Archived course remained in the public catalog');
} catch (RuntimeException $e) {
    $expect($e->getCode() === 404, 'archived course is hidden from new catalog visits');
}
try {
    $component->getCatalogService()->enrolledCourse($guest, 'en-GB', $course);
    throw new RuntimeException('Archived course remained accessible for enrolled classroom');
} catch (RuntimeException $e) {
    $expect($e->getCode() === 404, ('archived course denies classroom lookup while retaining its '
        . 'immutable published version'));
}
$restoreChoices = $publication->transitions($actor, $course, $version);
$restore = null;
foreach ($restoreChoices as $candidate) {
    $options = new Registry($candidate->options);
    if ($options->get('jlms_action') === 'restore') {
        $restore = $candidate;
    }
}
$expect($restore !== null, 'archived course offers an explicit restore transition');
$transition($restore, $version);
$denyLifecycle(static fn () => $transition($restore, $version), 'COM_JLMS_WORKFLOW_REJECTED');
$row = $db->setQuery(('SELECT state,current_version_id,admissions_open,delivery_enabled '
    . 'FROM #__jlms_courses WHERE id=') . $course)->loadObject();
$expect(
    (int)$row->admissions_open === 0 && (int)$row->delivery_enabled === 0,
    'restore never automatically reopens admissions or delivery'
);
// LearningService::enrolledCourse denies suspended delivery with HTTP 403;
// the dedicated learning fixture exercises that user-facing contract.
$expect((int)$row->state === 1 && (int)$row->current_version_id === $version
    && $stage() === 'JPUBLISHED', 'restore republishes the same immutable version');
$expect($finderLifecycle !== [] && (int)end($finderLifecycle)['state'] === 1
    && (int)end($finderLifecycle)['event_state'] === 1 && (int)end($finderLifecycle)['admissions_open'] === 0
        &&
        (int)end($finderLifecycle)['delivery_enabled'] ===
             0, 'restore publishes committed Finder refresh while both gates remain closed');
$app->getDispatcher()->removeListener('onFinderAfterSave', $finderLifecycleWitness);
$beforeAccess = $db->setQuery(('SELECT state,current_version_id,catalog_access,content_access FROM '
    . '#__jlms_courses WHERE id=') . $course)->loadAssoc();
$publicAccess = $component->getCatalogService()->accessPreview($actor, $course, 'en-GB', [1]);
$registeredAccess = $component->getCatalogService()->accessPreview($actor, $course, 'en-GB', [1,2]);
$expect(
    $publicAccess['catalog_visible'] && !$publicAccess['content_allowed'],
    'level preview separates public catalogue access from restricted course content'
);
$expect(
    $registeredAccess['catalog_visible'] && $registeredAccess['content_allowed'],
    'combined Joomla view levels satisfy both configured access gates'
);
$expect($beforeAccess === $db->setQuery(('SELECT state,current_version_id,catalog_access,content_access FROM '
    . '#__jlms_courses WHERE id=') . $course)
            ->loadAssoc(), 'access preview does not alter course state, version, or access settings');
try {
    $component->getCatalogService()->accessPreview($guest, $course, 'en-GB', [1]);
    throw new RuntimeException('Unauthorized user received access preview');
} catch (DomainException $e) {
    $expect($e->getMessage() === 'JERROR_ALERTNOAUTHOR', 'access-level simulation requires course editor permissions');
}

$draft = $authoring->createDraft($actor, $course, $rev('courses', $course));
$activeVersion = $draft;
$draftScope = $scope($draft);
$draftModule = $authoring->saveModule($actor, $draftScope + ['id' => 0,'title' => 'Updated module']);
$authoring->saveLesson($actor, $scope($draft) + ['id' => 0,'module_id' => $draftModule,'title'
    => 'Updated lesson','kind' => 'text','required' => '1','body' => '<p>Updated content.</p>']);
$transition($choice('review', 1), $draft);
$row = $db->setQuery('SELECT state,current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadObject();
$expect((int)$row->state === 1 && (int)$row->current_version_id === $current
    && $stage() === 'COM_JLMS_IN_REVIEW', 'reviewing an update preserves the currently published course');
$guest = new \Joomla\CMS\User\User();
$expect((int)$component->getCatalogService()->course($guest, 'en-GB', $course)
    ->id === $course, 'learners retain access to the live version during editorial review');
try {
    $authoring->saveModule($actor, $draftScope + ['id' => 0,'title' => 'Should stay locked']);
    throw new RuntimeException('Update review allowed edits');
} catch (DomainException $e) {
    $expect($e->getMessage() === 'COM_JLMS_VERSION_IN_REVIEW', 'update draft remains locked while under review');
}
$transition($choice('return', 1), $draft);
$expect(
    $stage() === 'JPUBLISHED' && (int)$db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id='
        . $course)->loadResult() === $current,
    'returning an update preserves the live version and published course state'
);
$finalModule = $authoring->saveModule($actor, $scope($draft) + ['id' => 0,'title' => 'Final update module']);
$authoring->saveLesson($actor, $scope($draft) + ['id' => 0,'module_id' => $finalModule,'title'
    => 'Final update lesson','kind' => 'text','required' => '1','body' => '<p>Final update content.</p>']);
$transition($choice('review', 1), $draft);
$approval = $choice('publish', 1);
$impact = $publication->updateImpact($actor, $course, $draft, (int)$approval->id);
$expect(is_array($impact) && isset($impact['fingerprint']), 'approval of a revision requires an impact preview');
try {
    $transition($approval, $draft);
    throw new RuntimeException('Revision published without impact confirmation');
} catch (DomainException $e) {
    $expect(
        $e->getMessage() === 'COM_JLMS_PUBLICATION_REVIEW_REQUIRED',
        'stale or missing impact confirmation blocks approval'
    );
}
$transition($approval, $draft, $impact['fingerprint']);
$expect(
    (int)$db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $course)->loadResult() === $draft
    && $db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $current)->loadResult() === 'published'
    && $db->setQuery('SELECT status FROM #__jlms_course_versions WHERE id=' . $draft)->loadResult() === 'published',
    'approved update activates new version and preserves the assigned version history'
);
$changeDetector = new \Jlms\Component\Jlms\Administrator\Application\PublicationImpact($db);
$expect(
    !$changeDetector->significantVersionChange($current, $current),
    'same published teaching version never generates a material-update notice'
);
$expect(
    $changeDetector->significantVersionChange($current, $draft),
    'changed lessons in a published successor version count as a significant teaching update'
);

/* MAIL-03: significant course-version updates are queued only after a learner migration. */
$rawNoticeParams = $db->setQuery('SELECT params_json FROM #__jlms_courses WHERE id = ' . (int) $course)
    ->loadResult();
$noticeParams = json_decode((string) $rawNoticeParams, true, 32, JSON_THROW_ON_ERROR);
$noticeParams['mail_preferences']['course_update'] = 'enabled';
$db->setQuery('UPDATE #__jlms_courses SET params_json = ' . $db->quote(json_encode(
    $noticeParams,
    JSON_THROW_ON_ERROR
)) . ', delivery_enabled = 1 WHERE id = ' . (int)$course)->execute();
$noticeEventKey = static fn(int $migrationId): string => hash(
    'sha256',
    'course.version.changed:' . $migrationId
);
$noticeCount = static fn(): int => (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_mail_queue WHERE course_id = '
    . (int)$course . ' AND template_id = ' . $db->quote('com_jlms.course.updated'))->loadResult();
$updateNotice = new \Jlms\Component\Jlms\Administrator\Application\CourseVersionChangeNotice($db);
$ordinaryNoticeResult = $updateNotice->enqueueDue(10);
$expect(
    $noticeCount() === 0 && $ordinaryNoticeResult['queued'] === 0 && $ordinaryNoticeResult['failed'] === 0,
    'ordinary publication edits without a learner migration do not queue course-update notices'
);
// Publish an unchanged teaching clone through the native review workflow.
$cosmetic = $authoring->createDraft($actor, $course, $rev('courses', $course));
$activeVersion = $cosmetic;
$transition($choice('review', 1), $cosmetic);
$cosmeticApproval = $choice('publish', 1);
$cosmeticImpact = $publication->updateImpact($actor, $course, $cosmetic, (int) $cosmeticApproval->id);
$transition($cosmeticApproval, $cosmetic, $cosmeticImpact['fingerprint']);
$expect(
    !$changeDetector->significantVersionChange($draft, $cosmetic),
    'an unchanged teaching clone is not a significant learner update'
);
$now = gmdate('Y-m-d H:i:s');
$edition = static function (
    int $versionId,
    string $suffix
) use (
    $db,
    $course,
    $actorId,
    $now
): int {
    $record = (object)[
        'course_id' => $course,
        'course_version_id' => $versionId,
        'title' => 'Notice ' . $suffix,
        'code' => 'notice-' . $suffix . '-' . bin2hex(random_bytes(3)),
        'status' => 'open',
        'revision' => 1,
        'created_by' => $actorId,
        'created_at' => $now,
        'modified_by' => $actorId,
        'modified_at' => $now,
    ];
    $db->insertObject('#__jlms_editions', $record, 'id');
    return (int)$record->id;
};
$subjectKey = (string)$db->setQuery('SELECT subject_key FROM #__jlms_subjects WHERE user_id = ' . $actorId)
    ->loadResult();
if ($subjectKey === '') {
    $subjectKey = sprintf(
        '%08x-%04x-4%03x-a%03x-%012x',
        random_int(0, 0xffffffff),
        random_int(0, 0xffff),
        random_int(0, 0xfff),
        random_int(0, 0xfff),
        random_int(0, 0xffffffffffff)
    );
    $subject = (object)['subject_key' => $subjectKey,'user_id' => $actorId,'created_at' => $now];
    $db->insertObject('#__jlms_subjects', $subject);
}
$enrollment = static function (
    int $versionId,
    int $editionId,
    string $status
) use (
    $db,
    $course,
    $actorId,
    $now,
    $subjectKey
): int {
    $record = (object)[
        'user_id' => $actorId,
        'subject_key' => $subjectKey,
        'course_id' => $course,
        'course_version_id' => $versionId,
        'edition_id' => $editionId,
        'status' => $status,
        'origin' => 'manual',
        'required_total' => 1,
        'completed_total' => 0,
        'started_at' => null,
        'completed_at' => null,
        'last_activity_at' => null,
        'last_lesson_id' => null,
        'starts_at' => null,
        'ends_at' => null,
        'revision' => 1,
        'created_by' => $actorId,
        'created_at' => $now,
        'modified_by' => $actorId,
        'modified_at' => $now,
    ];
    $db->insertObject('#__jlms_enrollments', $record, 'id');
    return (int)$record->id;
};
$sourceEdition = $edition($current, 'source');
$targetEdition = $edition($draft, 'target');
$sourceEnrollment = $enrollment($current, $sourceEdition, 'migrated');
$targetEnrollment = $enrollment($draft, $targetEdition, 'active');
$job = (object)[
    'kind' => 'enrollment_migration',
    'owner_user_id' => $actorId,
    'scope_json' => '{}',
    'payload_json' => '{}',
    'status' => 'succeeded',
    'progress_done' => 1,
    'progress_total' => 1,
    'attempts' => 1,
    'available_at' => $now,
    'created_at' => $now,
    'finished_at' => $now,
];
$db->insertObject('#__jlms_jobs', $job, 'id');
// Insert a no-change migration first. It must not starve a later real event
// even when the Scheduler's discovery cap is one.
$cosmeticSource = $enrollment($draft, $edition($draft, 'cosmetic-source'), 'migrated');
$cosmeticTarget = $enrollment($cosmetic, $edition($cosmetic, 'cosmetic-target'), 'active');
$cosmeticMigration = (object) [
    'source_enrollment_id' => $cosmeticSource,
    'target_enrollment_id' => $cosmeticTarget,
    'job_id' => (int) $job->id,
    'mapping_snapshot_json' => '{}',
    'created_at' => $now,
];
$db->insertObject('#__jlms_enrollment_migrations', $cosmeticMigration, 'id');
$migration = (object)[
    'source_enrollment_id' => $sourceEnrollment,
    'target_enrollment_id' => $targetEnrollment,
    'job_id' => (int)$job->id,
    'mapping_snapshot_json' => '{}',
    'created_at' => $now,
];
$db->insertObject('#__jlms_enrollment_migrations', $migration, 'id');
$updateNotice = new \Jlms\Component\Jlms\Administrator\Application\CourseVersionChangeNotice($db);
$setNoticePreference = static function (string $preference) use ($db, $course, $noticeParams): void {
    $noticeParams['mail_preferences']['course_update'] = $preference;
    $params = json_encode($noticeParams, JSON_THROW_ON_ERROR);
    $db->setQuery('UPDATE #__jlms_courses SET params_json = ' . $db->quote($params)
        . ' WHERE id = ' . (int) $course)->execute();
};
$setNoticePreference('disabled');
$disabledResult = $updateNotice->enqueueDue(1);
$expect(
    $disabledResult['processed'] === 0 && $noticeCount() === 0,
    'disabled course-update preferences are filtered before the batch limit'
);
$setNoticePreference('enabled');
$cosmeticResult = $updateNotice->enqueueDue(1);
$expect(
    $cosmeticResult['processed'] === 1 && $cosmeticResult['queued'] === 0
        && $cosmeticResult['failed'] === 0 && $noticeCount() === 0,
    'cosmetic learner migration is evaluated without an email'
);
$comparisonKey = hash('sha256', 'course.version.comparison:v1:' . $draft . ':' . $cosmetic);
$decision = $db->setQuery($db->createQuery()->select('status')
    ->from('#__jlms_delivery_receipts')
    ->where('event_key = ' . $db->quote($comparisonKey))
    ->where('channel = ' . $db->quote('mail.course_update')))->loadResult();
$expect($decision === 'suppressed', 'immutable no-change decision is recorded without learner data');
$noticeResult = $updateNotice->enqueueDue(1);
$expect(
    $noticeResult['processed'] === 1 && $noticeResult['queued'] === 1,
    'the next bounded run advances past a suppressed migration'
);
$expectedNoticeKey = $noticeEventKey((int)$migration->id);
$notice = $db->setQuery('SELECT template_id, recipient_user_id, recipient_email, template_data FROM '
    . '#__jlms_mail_queue WHERE event_key = ' . $db->quote($expectedNoticeKey))->loadObject();
$expect(
    is_object($notice)
        && $notice->template_id === 'com_jlms.course.updated'
        && (int)$notice->recipient_user_id === $actorId
        && $notice->recipient_email === (string)$actor->email,
    'significant migrated course version queues a recipient-scoped Joomla template notice'
);
$expect($noticeResult['failed'] === 0, 'course-update notice producer reports no failures');
$noticeData = json_decode((string)$notice->template_data, true, 16, JSON_THROW_ON_ERROR);
$expect(
    (int)($noticeData['MIGRATION_ID'] ?? 0) === (int)$migration->id
        && (int)($noticeData['TARGET_ENROLLMENT_ID'] ?? 0) === $targetEnrollment,
    'course-update notice contains only the migration and target enrollment context'
);
$updateNotice->enqueueDue(10);
$expect($noticeCount() === 1, 'course-update notice is idempotent across scheduler retries');

// MAIL-03: exercise both current-recipient guards on the installed Joomla database driver.
$noticeQueue = new \Jlms\Component\Jlms\Administrator\Infrastructure\MailQueue($db);
$courseGuard = new \ReflectionMethod($noticeQueue, 'courseUpdateEligible');
$courseNotice = $db->setQuery('SELECT * FROM #__jlms_mail_queue WHERE event_key = '
    . $db->quote($expectedNoticeKey))->loadObject();
$expect($courseGuard->invoke($noticeQueue, $courseNotice), 'MAIL-03 current version notice passes the pre-SMTP guard');
$staleCourseNotice = clone $courseNotice;
$staleCourseNotice->recipient_email = 'stale-mail03-course@example.invalid';
$expect(!$courseGuard->invoke($noticeQueue, $staleCourseNotice), 'MAIL-03 stale version notice address is rejected');

$lessonId = (int)$db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id = ' . (int)$draft
    . ' ORDER BY id', 0, 1)->loadResult();
$expect($lessonId > 0, 'MAIL-03 fixture contains a lesson in the assigned version');
$db->transactionStart();
try {
    $lessonNoticeParams = $noticeParams;
    $lessonNoticeParams['mail_preferences']['lesson_release'] = 'enabled';
    $db->setQuery('UPDATE #__jlms_courses SET params_json = '
        . $db->quote(json_encode($lessonNoticeParams, JSON_THROW_ON_ERROR))
        . ' WHERE id = ' . (int)$course)->execute();
    $db->setQuery('UPDATE #__jlms_course_versions SET published_at = DATE_SUB(UTC_TIMESTAMP(), INTERVAL 2 DAY)'
        . ' WHERE id = ' . (int)$draft)->execute();
    $db->setQuery('UPDATE #__jlms_enrollments SET created_at = DATE_SUB(UTC_TIMESTAMP(), INTERVAL 2 DAY)'
        . ' WHERE id = ' . $targetEnrollment)->execute();
    $db->setQuery('UPDATE #__jlms_lessons SET publish_up = DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 HOUR),'
        . ' publish_down = NULL, release_after_days = 0 WHERE id = ' . $lessonId)->execute();
    $lessonNotice = (object) [
        'course_id' => $course,
        'recipient_user_id' => $actorId,
        'recipient_email' => $actor->email,
        'language' => 'en-GB',
        'template_data' => json_encode(
            ['ENROLLMENT_ID' => $targetEnrollment, 'LESSON_ID' => $lessonId],
            JSON_THROW_ON_ERROR
        ),
    ];
    $lessonGuard = new \ReflectionMethod($noticeQueue, 'lessonReleaseEligible');
    $expect($lessonGuard->invoke($noticeQueue, $lessonNotice), 'MAIL-03 current lesson passes the pre-SMTP guard');
    $lessonNotice->recipient_email = 'stale-mail03-lesson@example.invalid';
    $expect(!$lessonGuard->invoke($noticeQueue, $lessonNotice), 'MAIL-03 stale lesson notice address is rejected');
} finally {
    $db->transactionRollback();
}

// MAIL-04: exercise the real reminder producer, bounded discovery and pre-SMTP guard.
$expiry = new \Jlms\Component\Jlms\Administrator\Application\CourseExpiryReminderService($db);
$expiryParams = $noticeParams;
$expiryParams['mail_preferences']['expiry'] = 'enabled';
$db->setQuery('UPDATE #__jlms_courses SET params_json = '
    . $db->quote(json_encode($expiryParams, JSON_THROW_ON_ERROR)) . ' WHERE id = ' . $course)->execute();
$db->setQuery('UPDATE #__jlms_editions SET ends_at = DATE_ADD(UTC_TIMESTAMP(), INTERVAL 2 HOUR)'
    . ' WHERE id = ' . $targetEdition)->execute();
$db->setQuery('UPDATE #__jlms_enrollments SET ends_at = DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR)'
    . ' WHERE id = ' . $cosmeticTarget)->execute();
$expiryKey = static function (int $enrollmentId) use ($db): string {
    return (string) $db->setQuery(
        "SELECT SHA2(CONCAT('course.expiring:', e.id, ':', COALESCE(e.ends_at, ed.ends_at)), 256)"
        . ' FROM #__jlms_enrollments e JOIN #__jlms_editions ed ON ed.id = e.edition_id'
        . ' WHERE e.id = ' . $enrollmentId
    )->loadResult();
};
$expiryRow = static function (string $key) use ($db): ?object {
    return $db->setQuery('SELECT * FROM #__jlms_mail_queue WHERE event_key = ' . $db->quote($key))->loadObject();
};
$firstKey = $expiryKey($cosmeticTarget);
$secondKey = $expiryKey($targetEnrollment);
$firstExpiry = $expiry->enqueueDue(1);
$expect(
    $firstExpiry['queued'] === 1 && $firstExpiry['failed'] === 0 && $expiryRow($firstKey) !== null
        && $expiryRow($secondKey) === null,
    'MAIL-04 first bounded batch selects the earliest individual deadline'
);
$secondExpiry = $expiry->enqueueDue(1);
$secondRow = $expiryRow($secondKey);
$expect(
    $secondExpiry['queued'] === 1 && $secondExpiry['failed'] === 0 && $secondRow !== null,
    'MAIL-04 second bounded batch advances to the edition deadline'
);
$expect($expiry->enqueueDue(1)['queued'] === 0, 'MAIL-04 replay does not duplicate reminders');
$queue = new \Jlms\Component\Jlms\Administrator\Infrastructure\MailQueue($db);
$guard = new \ReflectionMethod($queue, 'expiryEligible');
$expect($guard->invoke($queue, $secondRow), 'MAIL-04 current reminder passes the pre-SMTP guard');
$wrongRecipient = clone $secondRow;
$wrongRecipient->recipient_user_id = 0;
$expect(!$guard->invoke($queue, $wrongRecipient), 'MAIL-04 missing recipient identity is rejected');
$db->setQuery('UPDATE #__jlms_editions SET ends_at = DATE_ADD(UTC_TIMESTAMP(), INTERVAL 3 HOUR)'
    . ' WHERE id = ' . $targetEdition)->execute();
$expect(!$guard->invoke($queue, $secondRow), 'MAIL-04 changed deadline invalidates the queued reminder');
$newKey = $expiryKey($targetEnrollment);
$expect($newKey !== $secondKey, 'MAIL-04 changed deadline has a distinct event key');
$expect(
    $expiry->enqueueDue(1)['queued'] === 1 && $expiryRow($newKey) !== null,
    'MAIL-04 a new deadline can produce one new reminder'
);
$newRow = $expiryRow($newKey);
$db->setQuery('UPDATE #__jlms_enrollments SET completed_at = UTC_TIMESTAMP() WHERE id = '
    . $targetEnrollment)->execute();
$expect(!$guard->invoke($queue, $newRow), 'MAIL-04 completed learner is rejected before SMTP');

echo json_encode(['publication_review_checks' => $checks,'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
