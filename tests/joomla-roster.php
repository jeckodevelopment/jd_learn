<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-roster.functions.php';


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

require_once __DIR__ . '/helpers/joomla-roster.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-roster.bootstrap-defines-02.php';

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
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();

$actor = $app->getIdentity();
$service = $component->getEnrollmentRosterService();
$checks = 0;

if (($argv[2] ?? '') === 'mail-reconcile-worker') {
    // Independent Joomla process + independent DB connection. Main process
    // releases the row-level lock after both workers reach this barrier.
    echo "ready\n";
    fflush(STDOUT);
    if (trim((string) fgets(STDIN)) !== 'go') {
        exit(2);
    }
    $workerId = (int) ($argv[3] ?? 0);
    $workerAction = (string) ($argv[4] ?? '');
    $audit = new \Jlms\Component\Jlms\Administrator\Application\MailQueueAuditService($db);
    try {
        $audit->reconcile($actor, $workerId, $workerAction, 'CI parallel SMTP claim', true);
        echo "OK\n";
    } catch (\RuntimeException $error) {
        if ($error->getCode() !== 409) {
            throw $error;
        }
        echo "CONFLICT:409\n";
    }
    exit(0);
}



$f = json_decode(file_get_contents(dirname($root) . '/dashboard-fixture.json'), true, 16, JSON_THROW_ON_ERROR);
$course = (int)$f['course'];
$otherCourse = (int)$db->setQuery('SELECT course_id FROM #__jlms_enrollments WHERE id=' . (int)$f['italian'])
    ->loadResult();
$version = (int)$db->setQuery('SELECT course_version_id FROM #__jlms_enrollments WHERE id=' . (int)$f['active'])
    ->loadResult();
$read = static fn(
    $who,
    array $filters = []
)=>$db->setQuery(
    $service->query($who, $course, $filters),
    0,
    50
)->loadObjectList();
// SEC-P1: the original session identity must lose roster read access as soon
// as an administrator blocks the Joomla account in another session.
$originalBlock = (int) $db->setQuery('SELECT block FROM #__users WHERE id=' . $userId)->loadResult();
$enrollmentCountBeforeBlock = (int) $db->
    setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $course)->loadResult();
try {
    $db->setQuery('UPDATE #__users SET block=1 WHERE id=' . $userId)->execute();
    rosterDenied(fn() => $service->query($actor, $course), 403, 'stale actor cannot query roster after account block');
    rosterDenied(
        fn() => $service->filterOptions($actor, $course),
        403,
        'stale actor cannot list roster filters after account block'
    );
} finally {
    $db->setQuery('UPDATE #__users SET block=' . $originalBlock . ' WHERE id=' . $userId)->execute();
}
rosterExpect(count($read($actor)) > 0, 'roster read restored after account unblock');
rosterExpect((int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $course)
    ->loadResult() === $enrollmentCountBeforeBlock, 'blocking actor does not alter enrollments');
$path = dirname($root) . '/roster-fixture.json';
if (($argv[2] ?? '') === 'retained') {
    $saved = json_decode(file_get_contents($path), true, 16, JSON_THROW_ON_ERROR);
    rosterExpect(count($read($actor)) === $saved['total'], 'roster history retained');
    rosterExpect(
        count($read($actor, ['user' => $f['owner'],'progress' => 'completed'])) === 1,
        'completion retained separately'
    );
    rosterDenied(
        fn()=>$service->query(new \Joomla\CMS\User\User($saved['manager']), $otherCourse),
        403,
        'course scope retained'
    );
    echo json_encode(['roster_retention_checks' => $checks,'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit;
}
$before = $db->setQuery(('SELECT id,revision,completed_total,completed_at,last_activity_at '
    . 'FROM #__jlms_enrollments ORDER BY id'))->loadAssocList();
$rows = $read($actor);
$allIds = array_map(static fn($e)=>(int)$e->id, $rows);
rosterExpect(count($rows) >= 26, 'course roster includes more than one student');
rosterExpect(
    in_array($f['active'], $allIds, true) && in_array($f['other_enrollment'], $allIds, true),
    'authorized operator sees all course owners'
);
rosterExpect(!in_array($f['italian'], $allIds, true), 'another course is excluded');
rosterExpect(count($read($actor, ['user' => $f['owner']])) === 26, 'exact native user ID filter');
$ownerUsername = (string)$db->setQuery('SELECT username FROM #__users WHERE id=' . (int)$f['owner'])->loadResult();
$usernameMatches = $read($actor, ['user' => $f['owner'],'search' => substr($ownerUsername, 0, 6)]);
rosterExpect(count($usernameMatches) === 26, 'search finds learner by username');
$ownerName = (string)$db->setQuery('SELECT name FROM #__users WHERE id=' . (int)$f['owner'])->loadResult();
$searchFixtureName = 'Unique Roster Search Name';
$ownerId = (int)$f['owner'];
$rename = $db->createQuery()->update('#__users')->set('name = :name')->where('id = :id')->bind(
    ':name',
    $searchFixtureName
)->bind(
    ':id',
    $ownerId,
    \Joomla\Database\ParameterType::INTEGER
);
$db->setQuery($rename)->execute();
try {
    rosterExpect(
        count($read($actor, ['user' => $f['owner'],'search' => 'Roster Search Name'])) === 26,
        'search finds learner by display name'
    );
} finally {
    $restore = $db->createQuery()->update('#__users')->set('name = :name')->where('id = :id')->bind(
        ':name',
        $ownerName
    )->bind(
        ':id',
        $ownerId,
        \Joomla\Database\ParameterType::INTEGER
    );
    $db->setQuery($restore)->execute();
}
rosterExpect(count($read($actor, ['search' => '%'])) === 0, 'search treats LIKE wildcards literally');
rosterDenied(
    fn()=>$service->query($actor, $course, ['search' => str_repeat('x', 101)]),
    400,
    'overlong learner search rejected'
);
rosterDenied(
    fn()=>$service->query($actor, $course, ['search' => ['cidash']]),
    400,
    'non-string learner search rejected'
);
rosterExpect(count($read($actor, ['user' => $f['owner'],'status' => 'suspended'])) === 1, 'status filter');
rosterExpect(
    count($read($actor, ['user' => $f['owner'],'progress' => 'completed'])) === 1,
    'completion filter independent of expiration'
);
rosterExpect(count($read($actor, ['user' => $f['owner'],'progress' => 'in_progress'])) === 1, 'activity filter');
rosterExpect(count($read($actor, ['user' => $f['owner'],'progress' => 'not_started'])) === 24, 'not started filter');
rosterExpect(count($read($actor, ['user' => $f['empty']])) === 0, 'empty filter has no writes');
rosterExpect(count($read($actor, ['version' => $version])) === count($rows), 'version filter');
$foreignVersion = (int)$db->setQuery('SELECT course_version_id FROM #__jlms_enrollments WHERE id=' .
     (int)$f['italian'])->loadResult();
rosterDenied(
    fn()=>$service->query($actor, $course, ['version' => $foreignVersion]),
    404,
    'version cannot cross course'
);
foreach (
    [['status' => "active' OR 1=1 --"],['progress' => ['completed']],['user' => '1 OR 1=1'],['version'
    => -1],['user' => 1.5]] as $filters
) {
    rosterDenied(fn()=>$service->query($actor, $course, $filters), 400, 'invalid filters fail closed');
}
$payload = json_encode($rows, JSON_THROW_ON_ERROR);
foreach (['rules_json','subject_key','email','password','LEARNING_PRIVATE_BODY','grading_json'] as $secret) {
    rosterExpect(!str_contains($payload, $secret), 'no private field ' . $secret);
}
rosterDenied(fn()=>$service->query(new \Joomla\CMS\User\User(), $course), 401, 'anonymous roster denied');
rosterDenied(fn()=>$service->query(new \Joomla\CMS\User\User($f['owner']), $course), 403, 'learner roster denied');
$g = $app->bootComponent('com_users')->getMVCFactory()->createModel(
    'Group',
    'Administrator',
    ['ignore_request' => true]
);
if (!$g->save(['id' => 0,'parent_id' => 2,'title' => 'CI scoped enrollment reader'])) {
    throw new \RuntimeException($g->getError());
}
$group = (int)$g->getState('group.id');
// Keep backend entry separate from the course permission so revoking the latter exercises our model, not Joomla's login
// wall.
if (!$g->save(['id' => 0,'parent_id' => 2,'title' => 'CI roster backend entry'])) {
    throw new \RuntimeException($g->getError());
}
$backendGroup = (int)$g->getState('group.id');
$asset = new \Joomla\CMS\Table\Asset($db);
$asset->loadByName('root.1');
$permissions = json_decode($asset->rules, true);
$permissions['core.login.admin'][(string)$backendGroup] = true;
$asset->rules = json_encode($permissions, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName('com_jlms');
$permissions = json_decode($asset->rules, true);
$permissions['core.manage'][(string)$backendGroup] = true;
$asset->rules = json_encode($permissions, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName('com_jlms.course.' . $course);
$oldRules = $asset->rules;
$permissions = json_decode($oldRules, true);
$permissions['jlms.enrollments.manage'][(string)$group] = true;
$asset->rules = json_encode($permissions, JSON_THROW_ON_ERROR);
$asset->store();
$user = new \Joomla\CMS\User\User();
$data = ['name' => 'CI Roster Reader','username' => 'cirosterreader','email' => 'cirosterreader@example.invalid'
    ,'password' => 'Ci-only-Roster-Password-2026','password2' => 'Ci-only-Roster-Password-2026','groups' => [2
    ,$group,$backendGroup],'block' => 0,'sendEmail' => 0];
if (!$user->bind($data) || !$user->save()) {
    throw new \RuntimeException($user->getError());
}
$user = new \Joomla\CMS\User\User((int)$user->id);
rosterExpect(count($read($user)) === count($rows), 'dedicated course ACL grants roster without author permission');

 // SEC-P1: a delegated component manager is NOT a global mail-queue auditor.
 // The queue contains recipients and operational notes for unrelated courses.
$mailAudit = new \Jlms\Component\Jlms\Administrator\Application\MailQueueAuditService($db);
$mailQueueCount = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_mail_queue')->loadResult();
$courseManager = $user;
rosterDenied(fn()=>$mailAudit->page($courseManager), 403, 'delegated course manager denied global mail outbox');
rosterDenied(
    fn()=>$mailAudit->reconcile($courseManager, 999999999, 'sent', 'Confirmed no delivery', true),
    403,
    'delegated course manager cannot reconcile global mail outbox'
);
rosterDenied(fn()=>$mailAudit->page(new \Joomla\CMS\User\User()), 403, 'guest denied global mail outbox');
$componentAsset = new \Joomla\CMS\Table\Asset($db);
$componentAsset->loadByName('com_jlms');
$mailAuditOriginalRules = $componentAsset->rules;
try {
    $auditPermissions = json_decode((string)$mailAuditOriginalRules, true, 32, JSON_THROW_ON_ERROR);
    $auditPermissions['jlms.audit.view'][(string)$backendGroup] = true;
    $componentAsset->rules = json_encode($auditPermissions, JSON_THROW_ON_ERROR);
    $componentAsset->store();
    $mailPage = $mailAudit->page($courseManager, [], 0, 10);
    rosterExpect(
        is_array($mailPage['rows']) && is_int($mailPage['total']),
        'explicit component-level audit grant allows global outbox listing'
    );
    foreach (\Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateInstaller::templateIds() as $template) {
        $filtered = $mailAudit->page($courseManager, ['template' => $template], 0, 10);
        rosterExpect($filtered['filters']['template'] === $template, 'MAIL-10 accepts every canonical template filter');
    }
    foreach ($mailPage['rows'] as $outboxRow) {
        foreach (['recipient_email','recipient_name','template_data','last_error','language'] as $sensitiveField) {
            rosterExpect(
                !property_exists($outboxRow, $sensitiveField),
                'global outbox projection omits sensitive field ' . $sensitiveField
            );
        }
    }
    rosterDenied(
        fn()=>$mailAudit->reconcile($courseManager, 999999999, 'sent', 'Confirmed no delivery', true),
        409,
        'authorized auditor receives safe conflict for nonexistent reconciliation ID'
    );

    // Two operator requests may race on the same stale claim. The second must
    // fail closed; free-form notes must not be duplicated in last_error.
    $mailTestIds = [];
    $newStaleMail = static function (string $suffix) use ($db, $course, &$mailTestIds): int {
        $testMail = (object)[
            'event_key' => hash('sha256', 'sec-p1-reconciliation-' . $suffix . '-' . bin2hex(random_bytes(12))),
            'template_id' => 'com_jlms.enrollment.confirmed',
            'course_id' => $course,'language' => 'en-GB',
            'recipient_email' => 'reconcile@example.invalid','recipient_name' => 'CI Reconcile',
            'template_data' => '{"USER_FULLNAME":"Example Student"}',
            'state' => 'sending','attempts' => 1,'available_at' => gmdate('Y-m-d H:i:s'),
            'claimed_at' => gmdate('Y-m-d H:i:s', time() - 1200),
            'created_at' => gmdate('Y-m-d H:i:s'),
        ];
        $db->insertObject('#__jlms_mail_queue', $testMail, 'id');
        $mailTestIds[] = (int)$testMail->id;
        return (int)$testMail->id;
    };
    try {
        $sensitiveNote = 'Verified SMTP externally; internal reference NOTE-SEC-P1';
        $staleSent = $newStaleMail('sent');
        $auditFilters = ['state' => 'sending', 'template' => 'com_jlms.enrollment.confirmed'];
        $firstAuditPage = $mailAudit->page($courseManager, $auditFilters, 0, 10);
        rosterExpect($firstAuditPage['total'] > 0, 'combined audit filters include the stale fixture');
        $lastAuditStart = intdiv($firstAuditPage['total'] - 1, 10) * 10;
        $lastAuditPage = $mailAudit->page($courseManager, $auditFilters, $lastAuditStart, 10);
        $staleAuditPage = $mailAudit->page($courseManager, $auditFilters, 999999, 10);
        rosterExpect(
            $staleAuditPage['start'] === $lastAuditStart
            && $staleAuditPage['total'] === $firstAuditPage['total']
            && array_column($staleAuditPage['rows'], 'id') === array_column($lastAuditPage['rows'], 'id')
            && count($staleAuditPage['rows']) === $firstAuditPage['total'] - $lastAuditStart,
            'out-of-range filtered mail audit offset returns the last valid page'
        );
        foreach ($staleAuditPage['rows'] as $filteredRow) {
            rosterExpect(
                $filteredRow->state === 'sending' && $filteredRow->template_id === $auditFilters['template'],
                'combined mail filters remain independent'
            );
        }
        $mailAudit->reconcile($courseManager, $staleSent, 'sent', $sensitiveNote, true);
        $sentRow = $db->setQuery(('SELECT state,reconciliation_note,last_error,recipient_email,' .
            'recipient_name,template_data FROM #__jlms_mail_queue WHERE id=') . $staleSent)->loadObject();
        rosterExpect(
            $sentRow->state === 'sent' && $sentRow->reconciliation_note === $sensitiveNote
            && $sentRow->last_error === 'Manual reconciliation recorded.'
            && $sentRow->recipient_email === '' && $sentRow->recipient_name === '' && $sentRow->template_data === '{}',
            'sent reconciliation retains only dedicated audit note and clears recipient payload'
        );
        rosterDenied(
            fn()=>$mailAudit->reconcile($courseManager, $staleSent, 'retry', $sensitiveNote, true),
            409,
            'second operator cannot retry a reconciled sending claim'
        );
        $sentState = $db->setQuery('SELECT state,reconciliation_note,last_error FROM #__jlms_mail_queue WHERE ' .
            'id=' . $staleSent)->loadAssoc();
        rosterExpect(
            $sentState['state'] === 'sent' && $sentState['reconciliation_note'] === $sensitiveNote
            && $sentState['last_error'] === 'Manual reconciliation recorded.',
            'repeated reconciliation does not overwrite accepted audit state'
        );


        // SEC-P1: simultaneous POST-like server operations on independent
        // Joomla processes and independent InnoDB connections. A parent-held
        // row lock makes both race for the same claim after a shared barrier.
        $parallelId = $newStaleMail('parallel');
        $workers = [];
        try {
            for ($workerIndex = 0; $workerIndex < 2; ++$workerIndex) {
                $pipes = [];
                $child = proc_open(
                    [PHP_BINARY, __FILE__, $root, 'mail-reconcile-worker', (string) $parallelId, 'sent'],
                    [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']],
                    $pipes
                );
                if (!is_resource($child)) {
                    throw new \RuntimeException('Parallel mail worker could not start');
                }
                $workers[] = [$child, $pipes];
            }
            foreach ($workers as [$child, $pipes]) {
                stream_set_timeout($pipes[1], 30);
                $ready = trim((string) fgets($pipes[1]));
                if ($ready !== 'ready') {
                    throw new \RuntimeException('Mail worker barrier failed: ' . $ready);
                }
            }
            $db->transactionStart();
            try {
                $db->setQuery('SELECT id FROM #__jlms_mail_queue WHERE id=' . (int)$parallelId . ' FOR UPDATE')
                    ->loadResult();
                foreach ($workers as [$child, $pipes]) {
                    fwrite($pipes[0], "go\n");
                    fclose($pipes[0]);
                }
                usleep(300000);
            } finally {
                $db->transactionCommit();
            }
            $results = [];
            foreach ($workers as [$child, $pipes]) {
                $output = trim((string) stream_get_contents($pipes[1]));
                $errors = (string) stream_get_contents($pipes[2]);
                fclose($pipes[1]);
                fclose($pipes[2]);
                $exitStatus = proc_close($child);
                if ($exitStatus !== 0) {
                    throw new \RuntimeException('Mail worker failed: ' . $errors . ' ' . $output);
                }
                $results[] = $output;
            }
            $workers = [];
            sort($results);
            rosterExpect(
                $results === ['CONFLICT:409', 'OK'],
                'two independent mail reconcilers yield one winner and one 409 conflict'
            );
            $parallelRow = $db->setQuery('SELECT state,attempts,reconciliation_note,last_error,recipient_email FROM ' .
                '#__jlms_mail_queue WHERE id=' . (int)$parallelId)->loadObject();
            rosterExpect(
                $parallelRow->state === 'sent' && (int)$parallelRow->attempts === 1
                && $parallelRow->reconciliation_note === 'CI parallel SMTP claim'
                && $parallelRow->last_error === 'Manual reconciliation recorded.'
                && $parallelRow->recipient_email === '',
                'simultaneous reconciliation retains one state and sanitized audit'
            );
        } finally {
            foreach ($workers as [$child, $pipes]) {
                if (is_resource($child)) {
                    proc_terminate($child);
                }
                foreach ($pipes as $pipe) {
                    if (is_resource($pipe)) {
                        fclose($pipe);
                    }
                }
                if (is_resource($child)) {
                    proc_close($child);
                }
            }
        }

        $staleRetry = $newStaleMail('retry');
        $mailAudit->reconcile($courseManager, $staleRetry, 'retry', $sensitiveNote, true);
        $retryRow = $db->setQuery(('SELECT state,reconciliation_note,last_error,recipient_email FROM '
            . '#__jlms_mail_queue WHERE id=') . $staleRetry)->loadObject();
        rosterExpect(
            $retryRow->state === 'retry' && $retryRow->reconciliation_note === $sensitiveNote
            && $retryRow->last_error === 'Manual reconciliation recorded.'
            && $retryRow->recipient_email === 'reconcile@example.invalid',
            'retry transition keeps delivery address but does not duplicate note in last_error'
        );
        rosterDenied(
            fn()=>$mailAudit->reconcile($courseManager, $staleRetry, 'retry', $sensitiveNote, true),
            409,
            'second retry of already released mail claim denied'
        );
    } finally {
        foreach ($mailTestIds as $mailTestId) {
            $db->setQuery('DELETE FROM #__jlms_mail_queue WHERE id=' . (int)$mailTestId)->execute();
        }
    }
} finally {
    $componentAsset->rules = $mailAuditOriginalRules;
    $componentAsset->store();
}
rosterDenied(
    fn()=>$mailAudit->page($courseManager),
    403,
    'audit permission revocation applies immediately to old session identity'
);
rosterExpect(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_mail_queue')->loadResult() === $mailQueueCount,
    'audit ACL tests do not mutate mail queue rows'
);


 // SEC-P1: roster scope must also bind communication recipient discovery and
 // message preview/queue, so a forged course or enrollment cannot leak names
 // or enqueue emails outside the authenticated manager's course.
$communication = $component->getCourseCommunicationService();
$outboxBefore = (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_mail_queue")->loadResult();
$jobsBefore = (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_jobs WHERE kind='course_communication'")->loadResult();
$recipientScope = $communication->editor($user, $course);
$recipientIds = array_map(static fn($row): int=>(int)$row->enrollment_id, $recipientScope['recipients']);
rosterExpect(
    in_array((int)$f['active'], $recipientIds, true),
    'authorized course communication lists active enrollment'
);
rosterExpect(!in_array((int)$f['italian'], $recipientIds, true), 'communication list excludes foreign enrollment ID');
foreach ($recipientScope['recipients'] as $recipient) {
    rosterExpect(!property_exists($recipient, 'email'), 'MAIL-07 communication editor omits recipient address');
}
// MAIL-07: test the teacher-only ACL branch without the component management grant.
$teacherUserId = (int) $user->id;
$teacherRecord = (object) [
    'user_id' => $teacherUserId,
    'catid' => (int) $db->setQuery('SELECT catid FROM #__jlms_courses WHERE id=' . $course)->loadResult(),
    'title' => 'CI assigned communication teacher',
    'alias' => 'ci-assigned-communication-teacher-' . bin2hex(random_bytes(4)),
    'access' => 1,
    'state' => 1,
    'params_json' => '{}',
    'created_at' => gmdate('Y-m-d H:i:s'),
    'modified_at' => gmdate('Y-m-d H:i:s'),
];
$db->insertObject('#__jlms_teachers', $teacherRecord, 'id');
$teacherProfileId = (int) $teacherRecord->id;
try {
    \Joomla\CMS\User\UserHelper::removeUserFromGroup($teacherUserId, $backendGroup);
    rosterDenied(fn() => $communication->editor($user, $course), 403, 'MAIL-07 unassigned teacher is denied');
    $assignment = (object) ['course_id' => $course, 'teacher_id' => $teacherProfileId, 'ordering' => 1];
    $db->insertObject('#__jlms_course_teachers', $assignment);
    $teacherScope = $communication->editor($user, $course);
    rosterExpect(
        array_column($teacherScope['recipients'], 'enrollment_id')
            === array_column($recipientScope['recipients'], 'enrollment_id'),
        'MAIL-07 assigned teacher sees only the authorized course recipients'
    );
    rosterDenied(fn() => $communication->editor($user, $otherCourse), 403, 'MAIL-07 teacher denied foreign course');
    $db->setQuery('UPDATE #__jlms_teachers SET state=0 WHERE id=' . $teacherProfileId)->execute();
    rosterDenied(fn() => $communication->editor($user, $course), 403, 'MAIL-07 unpublished teacher is denied');
} finally {
    $db->setQuery('DELETE FROM #__jlms_course_teachers WHERE teacher_id=' . $teacherProfileId)->execute();
    $db->setQuery('DELETE FROM #__jlms_teachers WHERE id=' . $teacherProfileId)->execute();
    \Joomla\CMS\User\UserHelper::addUserToGroup($teacherUserId, $backendGroup);
}
rosterDenied(
    fn()=>$communication->editor($user, $otherCourse),
    403,
    'communication editor denies unauthorized course ID'
);
rosterDenied(
    fn()=>$communication->preview($user, $otherCourse, 'SEC-P1 preview', 'Safe message', [(int)$f['italian']]),
    403,
    'communication preview denies unauthorized course ID'
);
rosterDenied(
    fn()=>$communication->preview($user, $course, 'SEC-P1 preview', 'Safe message', [(int)$f['italian']]),
    409,
    'communication preview cannot import recipients from a foreign course'
);
rosterDenied(fn()=>$communication->queue(
    $user,
    $course,
    'SEC-P1 preview',
    'Safe message',
    [(int)$f['italian']],
    str_repeat('0', 64),
    'd7e332c4-7f32-4a32-bd66-1f5ac8409d13'
), 409, 'invalid cross-course message cannot queue');
rosterDenied(
    fn()=>$communication->editor(new \Joomla\CMS\User\User(), $course),
    401,
    'anonymous cannot inspect course message recipients'
);
rosterDenied(
    fn()=>$communication->editor(new \Joomla\CMS\User\User((int)$f['owner']), $course),
    403,
    'student cannot inspect administrative message recipients'
);
rosterExpect(
    (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_mail_queue")->loadResult() === $outboxBefore,
    'denied course messages do not enqueue mail'
);
rosterExpect(
    (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_jobs WHERE kind='course_communication'")->
        loadResult() === $jobsBefore,
    'denied course messages do not enqueue jobs'
);

// SEC-P1/MAIL-REPLAY: reuse is safe only for the identical immutable payload.
// A mutated subject, body or recipient selection with the same mutation UUID
// must never return the earlier queued job as if it represented the new intent.
$replayKey = '6c07ad74-0a0e-46aa-8f47-69c3a94824f7';
$replayIds = [(int)$f['active']];
$replayPlan = $communication->preview($user, $course, 'SEC-P1 original message', 'Original safe body', $replayIds);
$alteredPlan = $communication->preview($user, $course, 'SEC-P1 altered message', 'Original safe body', $replayIds);
$replayJob = 0;
try {
    $replayJob = $communication->queue(
        $user,
        $course,
        $replayPlan['subject'],
        $replayPlan['body'],
        $replayIds,
        $replayPlan['hash'],
        $replayKey
    );
    rosterExpect($replayJob > 0, 'message job was queued with one immutable payload');
    $savedPayload = (string)$db->setQuery('SELECT payload_json FROM #__jlms_jobs WHERE id=' . $replayJob)->loadResult();
    rosterExpect($communication->queue(
        $user,
        $course,
        $replayPlan['subject'],
        $replayPlan['body'],
        $replayIds,
        $replayPlan['hash'],
        $replayKey
    ) === $replayJob, 'identical message retry retains the same job ID');
    rosterDenied(fn()=>$communication->queue(
        $user,
        $course,
        $alteredPlan['subject'],
        $alteredPlan['body'],
        $replayIds,
        $alteredPlan['hash'],
        $replayKey
    ), 409, 'changed message with reused mutation ID must conflict');
    rosterExpect(
        (string)$db->setQuery('SELECT payload_json FROM #__jlms_jobs WHERE id=' . $replayJob)->
            loadResult() === $savedPayload,
        'conflicting replay does not replace immutable message payload'
    );
    rosterExpect(
        (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_jobs WHERE kind='course_communication'")->
            loadResult() === $jobsBefore + 1,
        'duplicate and conflicting replays never create additional jobs'
    );
} finally {
    if ($replayJob > 0) {
        $db->setQuery(("DELETE FROM #__action_logs WHERE "
            . "extension='com_jlms.coursecommunication' AND item_id=") . $replayJob)->execute();
        $db->setQuery('DELETE FROM #__jlms_jobs WHERE id=' . $replayJob . " AND kind='course_communication'")
            ->execute();
    }
}
rosterExpect(
    (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_jobs WHERE kind='course_communication'")->
        loadResult() === $jobsBefore,
    'SEC-P1 replay fixture leaves no queued communication job'
);


rosterDenied(fn()=>$service->query($user, $otherCourse), 403, 'direct course ID cannot bypass scope');
$asset->loadByName('com_jlms.course.' . $course);
$grantedRules = $asset->rules;
$permissions = json_decode($grantedRules, true);
$permissions['jlms.enrollments.manage'][(string)$group] = false;
$asset->rules = json_encode($permissions, JSON_THROW_ON_ERROR);
$asset->store();
try {
    rosterDenied(fn()=>$read($user), 403, 'explicit course deny refreshes stale identity');
} finally {
    $asset->rules = $grantedRules;
    $asset->store();
}
\Joomla\CMS\User\UserHelper::removeUserFromGroup((int)$user->id, $group);
try {
    rosterDenied(fn()=>$read($user), 403, 'group revocation refreshes stale identity');
} finally {
    \Joomla\CMS\User\UserHelper::addUserToGroup((int)$user->id, $group);
}
$app->loadIdentity($user);
$m = $factory->createModel('Enrollments', 'Administrator', ['ignore_request' => true]);
$m->setState('filter.course', $course);
$m->setState('filter.roster', ['user' => $f['owner']]);
$m->setState('list.start', 20);
$m->setState('list.limit', 20);
rosterExpect($m->getTotal() === 26 && count($m->getItems()) === 6, 'native list total and pagination');
rosterExpect(
    $m->getRosterForm()->getField('version') !== false && $m->getRosterForm()->getField('search') !== false,
    'native filter form includes learner search'
);
$app->loadIdentity(new \Joomla\CMS\User\User($f['owner']));
rosterDenied(fn()=>$m->getItems(), 403, 'cached native list rechecks authorization');
rosterDenied(fn()=>$m->getTotal(), 403, 'cached total rechecks authorization');
$app->loadIdentity($actor);
// Escape hostile native account labels in the actual HTTP view, then restore via fixture helper.
$originalName = $db->setQuery('SELECT name FROM #__users WHERE id=' . (int)$f['owner'])->loadResult();
$name = '<img src=x onerror=ROSTER_XSS>';
$id = (int)$f['owner'];
$q = $db->createQuery()->update('#__users')->set('name = :name')->where('id = :id')->bind(
    ':name',
    $name
)->bind(
    ':id',
    $id,
    \Joomla\Database\ParameterType::INTEGER
);
$db->setQuery($q)->execute();
rosterExpect($before === $db->setQuery(('SELECT id,revision,completed_total,completed_at,last_activity_at '
    . 'FROM #__jlms_enrollments ORDER BY id'))->loadAssocList(), 'roster reads do not mutate learning history');
file_put_contents($path, json_encode(['manager' => (int)$user->id,'group' => $group,'course' => $course,
    'other_course' => $otherCourse,'version' => $version,'total' => count($rows),'owner' => $f['owner'],
    'original_name' => $originalName,'completed' => $f['completed'],'suspended' => $f['suspended'],
    'active' => $f['active'],'foreign_enrollment' => $f['italian']], JSON_THROW_ON_ERROR));
echo json_encode(['roster_checks' => $checks,'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
