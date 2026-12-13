<?php

declare(strict_types=1);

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
require_once __DIR__ . '/helpers/joomla-teaching-rules.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';
require_once __DIR__ . '/helpers/joomla-teaching-rules.bootstrap-defines-02.php';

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



$actor = $app->getIdentity();
$authoring = $component->getCurriculumService();
$publication = $component->getPublicationService();
$learning = $component->getLearningService();
require __DIR__ . '/fixtures/joomla-teaching-rules-functions.php';
$checks = 0;




$fixture = dirname($root) . '/teaching-rules-fixture.json';
$mode = $argv[2] ?? '';

if ($mode === 'restore-storage-config') {
    $f = json_decode(file_get_contents($fixture), true, 32, JSON_THROW_ON_ERROR);
    $extension = $db->setQuery(
        "SELECT extension_id, params FROM #__extensions WHERE "
            . "type='component' AND element='com_jlms'"
    )->loadObject();
    if (!$extension || !array_key_exists('previous_material_root', $f)) {
        throw new \RuntimeException('Teaching rules storage fixture cannot restore component configuration.');
    }
    $params = json_decode((string) $extension->params, true, 32, JSON_THROW_ON_ERROR);
    $params['material_storage_root'] = $f['previous_material_root'];
    $extension->params = json_encode($params, JSON_THROW_ON_ERROR);
    $db->updateObject('#__extensions', $extension, 'extension_id');
    echo "storage configuration restored\\n";
    exit(0);
}

if ($mode === 'certificate-replay-worker') {
    $params = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
    $params->set('certificate_enabled', 1);
    $component->getCertificateService()->adminRecoverMissing(
        $actor,
        (int) ($argv[3] ?? 0),
        'Administrative recovery of missed eligible issuance'
    );
    echo "certificate-worker-ok\n";
    exit(0);
}

if (in_array($mode, ['asset-checkpoint','asset-retained'], true)) {
 // File backup is independent from the SQL-only snapshots. A ready PDF must
 // survive the loss and restoration of its guarded encrypted storage blob.
    $fixtureData = json_decode(file_get_contents($fixture), true, 32, JSON_THROW_ON_ERROR);
    $backupCertificateId = (int) $fixtureData['certificate_id'];
    $pdf = $db->setQuery("SELECT c.id AS certificate_id,c.enrollment_id,c.course_version_id," .
     "c.issued_at AS certificate_issued_at," .
     "d.id AS document_id,d.serial,d.issued_at AS document_issued_at,d.status AS document_status," .
     "d.identity_snapshot_json,d.template_snapshot_json,d.pdf_asset_id,a.* FROM #__jlms_certificate_documents d " .
     "JOIN #__jlms_certificates c ON c.id=d.certificate_id " .
     "JOIN #__jlms_assets a ON a.id=d.pdf_asset_id " .
     "WHERE d.status='ready' AND a.mime_type='application/pdf' AND a.storage='local' " .
     "AND a.storage_key LIKE '%.php' " .
     "AND c.id=" . $backupCertificateId . " AND d.id=c.current_document_id LIMIT 1")->loadObject();
    ruleExpect($pdf !== null, 'At least one real rendered certificate PDF exists');
    $certificateParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
    $certificateParams->set('material_storage_root', '');
    $storage = new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(
        static fn()=>$certificateParams
    );
    $path = $storage->root() . DIRECTORY_SEPARATOR . $pdf->storage_key;
    ruleExpect(preg_match('~\Acertificates/[a-f0-9]{64}\.php\z~D', (string)$pdf->storage_key) === 1
     && is_file($path) && !is_link($path), 'PDF is a managed opaque regular file');
    $logoSnapshot = json_decode((string) $pdf->template_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
    $logoPath = \Jlms\Component\Jlms\Administrator\Application\CertificateLogoSnapshot::resolve($logoSnapshot);
    ruleExpect(
        is_string($logoPath) && is_file($logoPath)
        && preg_match(
            '~\Amedia/com_jlms/certificate-resources/logos/[a-f0-9]{64}\.png\z~D',
            $logoSnapshot['logo_path']
        ) === 1
        && hash_file('sha256', $logoPath) === $logoSnapshot['logo_sha256'],
        'CERT-I: backup target includes the verified historical PNG'
    );
    $manifest = dirname($root) . '/aut04-pdf-file-manifest.json';
    $certificateId = (int) $pdf->certificate_id;
    $auditQuery = $db->createQuery()
        ->select('id, certificate_id, document_id, actor_user_id, action, context_json, created_at')
        ->from('#__jlms_certificate_audit')
        ->where('certificate_id = :certificate')
        ->bind(':certificate', $certificateId, \Joomla\Database\ParameterType::INTEGER)
        ->order('id ASC');
    $auditRows = $db->setQuery($auditQuery)->loadAssocList();
    ruleExpect(
        is_array($auditRows) && count($auditRows) > 0,
        'Certificate audit history exists before backup'
    );
    $certificateState = [
        'certificate_id' => (int) $pdf->certificate_id,
        'enrollment_id' => (int) $pdf->enrollment_id,
        'course_version_id' => (int) $pdf->course_version_id,
        'certificate_issued_at' => (string) $pdf->certificate_issued_at,
        'document_id' => (int) $pdf->document_id,
        'serial' => (string) $pdf->serial,
        'document_issued_at' => (string) $pdf->document_issued_at,
        'document_status' => (string) $pdf->document_status,
        'identity_snapshot_json' => (string) $pdf->identity_snapshot_json,
        'template_snapshot_json' => (string) $pdf->template_snapshot_json,
        'asset_id' => (int) $pdf->pdf_asset_id,
        'audit' => $auditRows,
    ];
    if ($mode === 'asset-checkpoint') {
        $handle = $storage->open($pdf);
        try {
            $payload = stream_get_contents($handle);
        } finally {
            fclose($handle);
        }
        ruleExpect(
            is_string($payload) && str_starts_with($payload, '%PDF-'),
            'Encrypted asset can be opened as PDF before backup'
        );
        $data = ['key' => $pdf->storage_key,'on_disk_sha256' => hash_file('sha256', $path),
          'plaintext_sha256' => hash('sha256', $payload),'asset_id' => (int)$pdf->id,
          'document_id' => (int)$pdf->document_id,'enrollment_id' => (int)$pdf->enrollment_id,
          'certificate_state' => $certificateState, 'logo_path' => $logoSnapshot['logo_path'],
          'logo_sha256' => hash_file('sha256', $logoPath)];
        file_put_contents($manifest, json_encode($data, JSON_THROW_ON_ERROR));
    } else {
        $saved = json_decode(file_get_contents($manifest), true, 32, JSON_THROW_ON_ERROR);
        ruleExpect(
            $saved['logo_path'] === $logoSnapshot['logo_path']
            && hash_equals($saved['logo_sha256'], hash_file('sha256', $logoPath)),
            'CERT-I: restored historical logo matches the backed-up resource'
        );
        ruleExpect(
            hash_equals($saved['key'], (string)$pdf->storage_key) &&
            $saved['asset_id'] === (int)$pdf->id && $saved['document_id'] === (int)$pdf->document_id,
            'Restored SQL references the identical historical document and asset'
        );
        ruleExpect(
            hash_equals($saved['on_disk_sha256'], hash_file('sha256', $path)),
            'Restored protected PDF file bytes match the original backup'
        );
        ruleExpect(
            hash_equals(
                hash('sha256', json_encode($saved['certificate_state'], JSON_THROW_ON_ERROR)),
                hash('sha256', json_encode($certificateState, JSON_THROW_ON_ERROR))
            ),
            'Restored certificate identity, serial, snapshots, document and audit log match the backup'
        );
        $handle = $storage->open($pdf);
        try {
            $payload = stream_get_contents($handle);
        } finally {
            fclose($handle);
        }
        ruleExpect(
            is_string($payload) && str_starts_with($payload, '%PDF-')
            && hash_equals($saved['plaintext_sha256'], hash('sha256', $payload)),
            'Restored encrypted PDF decrypts to the original certificate'
        );
        $download = $component->getCertificateService()->download($actor, (int)$pdf->enrollment_id);
        try {
            $downloaded = stream_get_contents($download['handle']);
        } finally {
            fclose($download['handle']);
        }
        ruleExpect(
            is_string($downloaded) && hash_equals($saved['plaintext_sha256'], hash('sha256', $downloaded)),
            'Historical certificate remains downloadable after SQL and file recovery'
        );
    }
    echo json_encode(['aut04_certificate_file_checks' => $checks,'status' => 'passed']) . PHP_EOL;
    return;
}

if (in_array($mode, ['state','checkpoint','retained'], true)) {
    $f = json_decode(file_get_contents($fixture), true, 32, JSON_THROW_ON_ERROR);
    $state = ['course' => (array)ruleRow('courses', $f['course']),'version'
        => (array)ruleRow('course_versions', $f['version']),'original'
            => (array)ruleRow('course_versions', $f['original']),'learning' => ruleLearning($f['course'])];
    if ($mode === 'checkpoint') {
        file_put_contents($fixture . '.snapshot', json_encode($state, JSON_THROW_ON_ERROR));
        return;
    }
    if ($mode === 'retained') {
        ruleExpect(
            json_decode(file_get_contents($fixture . '.snapshot'), true, 64, JSON_THROW_ON_ERROR) === $state,
            'Teaching rules and assigned history survive upgrade'
        );
        echo json_encode(['teaching_rules_retained_checks' => $checks,'status' => 'passed']) . PHP_EOL;
        return;
    }
    echo json_encode($state, JSON_THROW_ON_ERROR);
    return;
}
\Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')->set('video_external_policy', 'embed');
$source = (int)$db->setQuery("SELECT id FROM #__jlms_courses WHERE alias='video-fixture'")->loadResult();
$sourceCourse = ruleRow('courses', $source);
$sourceVersion = ruleRow('course_versions', (int)$sourceCourse->current_version_id);
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$course = $model->duplicate(['course_id' => $source,'version_id' => $sourceVersion->id,'revision'
    => $sourceCourse->revision,'expected_version_revision' => $sourceVersion->revision,'title'
        => 'Teaching rules fixture']);
$item = $model->getItem($course);
ruleExpect($model->save(['id' => $course,'revision' => $item->revision,'catalog_access' => 1,'content_access'
    => 1,'enrollment_mode' => 'auto']), 'Independent rules fixture has explicit learner access');
$version = (int)$authoring->outline($actor, $course)['version']->id;
$publish = static function (int $id) use ($publication, $actor, $course): void {
    $transition = (int)$publication->transitions($actor, $course, $id)[0]->id;
    $impact = $publication->updateImpact($actor, $course, $id, $transition);
    $publication->transition($actor, $course, $id, (int)ruleRow('courses', $course)
        ->revision, (int)ruleRow('course_versions', $id)->revision, $transition, $impact['fingerprint'] ?? null);
};
$previewScope = [
    'course_id' => $course,
    'version_id' => $version,
    'expected_version_revision' => (int) ruleRow('course_versions', $version)->revision,
];
$previewLesson = $authoring->saveLesson($actor, $previewScope + [
    'module_id' => (int) $db->setQuery('SELECT MIN(id) FROM #__jlms_modules WHERE course_version_id=' . $version)
        ->loadResult(),
    'title' => 'Standalone preview',
    'kind' => 'text',
    'body' => '<p>Preview</p>',
    'required' => '0',
    'public_preview' => '1',
]);
ruleDenied(fn() => $publish($version), 'COM_JLMS_PUBLIC_PREVIEW_RULE_REQUIRED');
$authoring->deleteItem($actor, 'lesson', [
    'course_id' => $course,
    'version_id' => $version,
    'expected_version_revision' => (int) ruleRow('course_versions', $version)->revision,
    'id' => $previewLesson,
    'revision' => (int) ruleRow('lessons', $previewLesson)->revision,
    'confirmation' => '1',
]);
ruleExpect(
    $authoring->teachingRules($actor, $course, $version)['video_threshold_basis_points'] === 9000,
    'Default is90 percent'
);
$publish($version);
$original = $version;
$oldLesson = (int)$db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id=' . $original
    . " AND kind='video' ORDER BY id")->loadResult();
$oldEnrollment = $learning->start($actor, 'en-GB', $course, bin2hex(random_bytes(20)));
$old = ruleRow('course_versions', $original);
// Explicit consultation mode permits an optional-only programme without inventing completion credit.
$consultationCourse = $model->duplicate(['course_id' => $source,'version_id' => $sourceVersion->id,'revision'
    => $sourceCourse->revision,'expected_version_revision' => $sourceVersion->revision,'title'
        => 'Consultation rules fixture']);
$consultationItem = $model->getItem($consultationCourse);
ruleExpect($model->save(['id' => $consultationCourse,'revision' => $consultationItem->revision,'catalog_access'
    => 1,'content_access' => 1,'enrollment_mode' => 'auto']), 'Consultation fixture has valid learner access');
$consultationVersion = (int)$authoring->outline($actor, $consultationCourse)['version']->id;
$db->setQuery('UPDATE #__jlms_lessons SET required=0 WHERE course_version_id=' . (int)$consultationVersion)->execute();
$db->setQuery("UPDATE #__jlms_lessons SET duration_ms=NULL, params_json='{}' WHERE course_version_id="
    . (int)$consultationVersion . " AND kind='video'")->execute();
$authoring->saveTeachingRules($actor, ['course_id' => $consultationCourse,'version_id'
    => $consultationVersion,'expected_version_revision' => ruleRow('course_versions', $consultationVersion)
        ->revision,'mode' => 'consultation','sequence_mode' => 'free','video_threshold' => '90']);
$consultationOutline = $authoring->outline($actor, $consultationCourse, $consultationVersion);
$consultationReadiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    ruleRow('courses', $consultationCourse),
    $consultationOutline['modules'],
    $consultationOutline['lessons'],
    [],
    false,
    $authoring->teachingRules($actor, $consultationCourse, $consultationVersion)
);
ruleExpect(
    !in_array('COM_JLMS_VIDEO_EDITOR_DURATION_REQUIRED', $consultationReadiness['blockers'], true),
    'Consultation video can be published without tracking-only duration metadata'
);
$consultationTransition = (int)$publication->transitions($actor, $consultationCourse, $consultationVersion)[0]->id;
$publication->transition(
    $actor,
    $consultationCourse,
    $consultationVersion,
    (int)ruleRow('courses', $consultationCourse)->revision,
    (int)ruleRow('course_versions', $consultationVersion)->revision,
    $consultationTransition
);
$consultationEnrollment = $learning->start($actor, 'en-GB', $consultationCourse, bin2hex(random_bytes(20)));
$consultationLesson = (int)$db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id='
    . (int)$consultationVersion . ' ORDER BY ordering,id')->loadResult();
$consultationClassroom = $learning->classroom($actor, 'en-GB', $consultationEnrollment, $consultationLesson);
ruleExpect($consultationClassroom['progress_applicable'] === false
    && $consultationClassroom['percent'] === null && $consultationClassroom['completed_at'] ===
         null, 'Consultation enrollment exposes no progress or course completion');
try {
    $learning->complete($actor, 'en-GB', $consultationEnrollment, $consultationLesson, bin2hex(random_bytes(20)));
    throw new RuntimeException('Consultation must not grant lesson completion');
} catch (RuntimeException $error) {
    ruleExpect(
        $error->getMessage() === 'COM_JLMS_CONSULTATION_COMPLETION_UNAVAILABLE',
        'Consultation lesson completion is explicitly denied'
    );
}
ruleExpect((int)ruleRow('enrollments', $consultationEnrollment)->required_total === 0
    && (int)ruleRow(
        'enrollments',
        $consultationEnrollment
    )->completed_total === 0, 'Consultation enrollment stores zero completion requirements and credit');
$version = $authoring->createDraft($actor, $course, (int)ruleRow('courses', $course)->revision);
$courseBefore = ruleRow('courses', $course);
$before = ruleLearning();
$input = ['course_id' => $course,'version_id' => $version,'expected_version_revision'
    => ruleRow('course_versions', $version)->revision,'video_threshold' => '50.25'];
ruleDenied(fn()=>$authoring->saveTeachingRules(new \Joomla\CMS\User\User(0), $input), 'JERROR_ALERTNOAUTHOR');
ruleDenied(fn()=>$authoring->saveTeachingRules($actor, array_replace($input, ['version_id' => $sourceVersion
    ->id,'expected_version_revision' => $sourceVersion->revision])), 'COM_JLMS_RESOURCE_NOT_FOUND');
ruleDenied(fn()=>$authoring->saveTeachingRules($actor, array_replace($input, ['version_id'
    => $original,'expected_version_revision' => $old->revision])), 'COM_JLMS_VERSION_IMMUTABLE');
ruleDenied(fn()=>$authoring->saveTeachingRules($actor, array_replace($input, ['video_threshold'
    => '0'])), 'COM_JLMS_TEACHING_THRESHOLD_INVALID');
$other = (int)$db->setQuery("SELECT id FROM #__users WHERE username='cilearner'")->loadResult();
foreach ([['courses',$course],['course_versions',$version]] as [$table,$id]) {
    $oldCheckout = ruleRow($table, $id)->checked_out;
    $locked = (object)['id' => $id,'checked_out' => $other];
    $db->updateObject('#__jlms_' . $table, $locked, 'id', true);
    try {
        ruleDenied(fn()=>$authoring->saveTeachingRules($actor, $input), 'JERROR_ALERTNOAUTHOR');
    } finally {
        $locked->checked_out = $oldCheckout;
        $db->updateObject('#__jlms_' . $table, $locked, 'id', true);
    }
}
$authoring->saveTeachingRules($actor, $input + ['mode' => 'consultation','certificate_enabled'
    => true,'rules_json' => '{}']);
$rules = $authoring->teachingRules($actor, $course, $version);
ruleExpect($rules['video_threshold_basis_points'] === 5025 && $rules['mode'] === 'consultation'
    && $rules['certificate_enabled'] ===
         false, 'Supported mode and threshold fields change; unsupported fields are ignored');
ruleExpect(
    (int)ruleRow('course_versions', $version)->revision === (int)$input['expected_version_revision'] + 1,
    'Rule save increments version CAS'
);
ruleExpect(ruleRow('courses', $course) == $courseBefore && ruleRow('course_versions', $original) == $old
    && ruleLearning() === $before, 'Draft rule change preserves metadata, frozen source and all learning');
ruleDenied(fn()=>$authoring->saveTeachingRules($actor, $input), 'COM_JLMS_REVISION_CONFLICT');
$t = (int)$publication->transitions($actor, $course, $version)[0]->id;
$review = $publication->updateImpact($actor, $course, $version, $t);
ruleExpect($review['rules_changed'], 'Publication review recognises teaching rule changes');
ruleExpect($review['video_threshold_change'] === ['before' => 9000,'after'
    => 5025], 'Review exposes exact before/after threshold');
$authoring->saveTeachingRules($actor, array_replace($input, ['expected_version_revision'
    => ruleRow('course_versions', $version)->revision,'mode' => 'learning','video_threshold' => '50.26']));
ruleDenied(fn()=>$publication->transition($actor, $course, $version, (int)ruleRow('courses', $course)
    ->revision, (int)ruleRow(
        'course_versions',
        $version
    )->revision, $t, $review['fingerprint']), 'COM_JLMS_PUBLICATION_REVIEW_STALE');
$authoring->saveTeachingRules($actor, array_replace($input, ['expected_version_revision'
    => ruleRow('course_versions', $version)->revision]));
$valid = ruleRow('course_versions', $version);
$invalid = (object)['id' => $version,'rules_json' => json_encode(
    array_replace($rules, ['video_threshold_basis_points' => 10001]),
    JSON_THROW_ON_ERROR
)];
$db->updateObject('#__jlms_course_versions', $invalid, 'id');
ruleDenied(fn()=>$publish($version), 'COM_JLMS_PUBLICATION_UNSUPPORTED');
ruleExpect((int)ruleRow('courses', $course)->current_version_id === $original
    && ruleLearning() === $before, 'Invalid frozen threshold cannot be published');
$invalid->rules_json = $valid->rules_json;
$db->updateObject('#__jlms_course_versions', $invalid, 'id');
$publish($version);
$newEnrollment = $learning->start($actor, 'en-GB', $course, bin2hex(random_bytes(20)));
$newLesson = (int)$db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id=' . $version
    . " AND kind='video' ORDER BY id")->loadResult();
ruleExpect((int)ruleRow('enrollments', $oldEnrollment)->course_version_id === $original
    && (int)ruleRow(
        'enrollments',
        $newEnrollment
    )->course_version_id === $version, 'New admissions use updated rules while historical assignments remain');
$now = (int)floor(microtime(true) * 1000);
$video = new \Jlms\Component\Jlms\Administrator\Application\VideoProgressService(
    $db,
    $learning,
    $authoring,
    static function () use (&$now): int {
        return $now;
    }
);
$event = static fn(int $id, int $p, int $time, string $type = 'position'): array=>['id' => $id,'type'
    => $type,'position_ms' => $p,'client_ms' => $time,'rate_milli' => 1000,'playing' => true];
$oldGrant = $video->playback($actor, 'en-GB', $oldEnrollment, $oldLesson, true);
$newGrant = $video->playback($actor, 'en-GB', $newEnrollment, $newLesson, true);
$now += 5000;
$batch = json_encode([$event(1, 0, 0, 'play'),$event(2, 5000, 5000)], JSON_THROW_ON_ERROR);
$oldResult = $video->save(
    $actor,
    'en-GB',
    $oldEnrollment,
    $oldLesson,
    $oldGrant['session_id'],
    $oldGrant['source_revision'],
    1,
    10000,
    $batch
);
$newResult = $video->save(
    $actor,
    'en-GB',
    $newEnrollment,
    $newLesson,
    $newGrant['session_id'],
    $newGrant['source_revision'],
    1,
    10000,
    $batch
);
ruleExpect(
    !$oldResult['lesson_completed'] && !$newResult['lesson_completed'],
    '5000ms cannot round up to50.25 percent'
);
$now += 25;
$batch = json_encode([$event(3, 5025, 5025)], JSON_THROW_ON_ERROR);
$newResult = $video->save(
    $actor,
    'en-GB',
    $newEnrollment,
    $newLesson,
    $newGrant['session_id'],
    $newGrant['source_revision'],
    2,
    10000,
    $batch
);
$oldResult = $video->save(
    $actor,
    'en-GB',
    $oldEnrollment,
    $oldLesson,
    $oldGrant['session_id'],
    $oldGrant['source_revision'],
    2,
    10000,
    $batch
);
ruleExpect($newResult['lesson_completed'] && $newResult['course_completed']
    && !$oldResult['lesson_completed'], 'Exact configured threshold applies only to its assigned version');
$now += 3975;
$oldResult = $video->save(
    $actor,
    'en-GB',
    $oldEnrollment,
    $oldLesson,
    $oldGrant['session_id'],
    $oldGrant['source_revision'],
    3,
    10000,
    json_encode([$event(4, 9000, 9000)], JSON_THROW_ON_ERROR)
);
ruleExpect(
    $oldResult['lesson_completed'] && $oldResult['course_completed'],
    'Existing student still completes at original90percent'
);

$certificateParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
$previousCertificateSetting = $certificateParams->get('certificate_enabled', 0);
$certificateParams->set('certificate_enabled', 1);
$previousMaterialRoot = $certificateParams->get('material_storage_root', '');
$certificateParams->set('material_storage_root', '');
$extension = $db->setQuery("SELECT extension_id, params FROM #__extensions WHERE "
    . "type='component' AND element='com_jlms'")->loadObject();
if (!$extension) {
    throw new \RuntimeException('JD Learn component configuration is unavailable.');
}
$extensionParams = json_decode((string) $extension->params, true, 32, JSON_THROW_ON_ERROR);
$extensionParams['material_storage_root'] = '';
$extension->params = json_encode($extensionParams, JSON_THROW_ON_ERROR);
$db->updateObject('#__extensions', $extension, 'extension_id');

$certificateService = $component->getCertificateService();
$historicRules = ruleRow('course_versions', $original)->rules_json;
ruleExpect(
    \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode($historicRules)['certificate_enabled'] === false,
    'Historical published fixture originally excluded certificates'
);
// Explicitly exercise SQL DATETIME(6) from real completion history, which must
// remain renderable without overwriting the immutable certificate snapshot.
$completedSql = (string)ruleRow('enrollments', $oldEnrollment)->completed_at;
$microsecondDate = substr($completedSql, 0, 19) . '.123456';
$db->setQuery('UPDATE #__jlms_enrollments SET completed_at=' . $db->quote($microsecondDate) . ' WHERE id='
    . (int)$oldEnrollment)->execute();
// CERT-F: capture the configured logo before emission, not on first download.
$previousLogo = $certificateParams->get('certificate_logo', '');
$logoRelative = 'images/jlms-cert-f-' . bin2hex(random_bytes(8)) . '.png';
$logoSource = JPATH_ROOT . '/' . $logoRelative;
$image = imagecreatetruecolor(32, 16);
ruleExpect($image instanceof \GdImage, 'CERT-F: GD logo fixture available');
imagefilledrectangle($image, 0, 0, 31, 15, imagecolorallocate($image, 30, 50, 90));
ruleExpect(imagepng($image, $logoSource), 'CERT-F: write original source logo');
imagedestroy($image);
$logoHash = hash_file('sha256', $logoSource);
$certificateParams->set('certificate_logo', $logoRelative);
$certificateService->adminRecoverHistorical(
    $actor,
    $oldEnrollment,
    'Administrator approved historical certificate recovery'
);
$recovered = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id='
    . (int)$oldEnrollment)->loadResult();
ruleExpect($recovered === 1, 'Completed historical enrollment receives exactly one certificate');
$recoveryAudit = (int)$db->setQuery(("SELECT COUNT(*) FROM #__jlms_certificate_audit WHERE "
    . "action='historical_recovery' AND certificate_id IN (SELECT id FROM "
    . "#__jlms_certificates WHERE enrollment_id=") . (int)$oldEnrollment . ')')->loadResult();
ruleExpect($recoveryAudit === 1, 'Historical recovery records a durable audit entry');

$historicalDocument = $db->setQuery(('SELECT d.id, d.status FROM #__jlms_certificate_documents AS d JOIN '
    . '#__jlms_certificates AS c ON c.current_document_id=d.id WHERE c.enrollment_id=') .
         (int)$oldEnrollment)->loadObject();
ruleExpect(
    $historicalDocument->status === 'pending_render',
    'Recovered historical certificate is queued for on-demand PDF rendering'
);
$logoSnapshot = json_decode(
    (string) ruleRow('certificate_documents', (int) $historicalDocument->id)->template_snapshot_json,
    true,
    32,
    JSON_THROW_ON_ERROR
);
$logoClass = \Jlms\Component\Jlms\Administrator\Application\CertificateLogoSnapshot::class;
$historicalLogo = $logoClass::resolve($logoSnapshot);
ruleExpect(
    $logoSnapshot['logo_sha256'] === $logoHash
    && $logoSnapshot['logo_path'] === 'media/com_jlms/certificate-resources/logos/' . $logoHash . '.png'
    && hash_file('sha256', $historicalLogo) === $logoHash,
    'CERT-F: issuance persists a clear immutable resource and checksum'
);
$againLogo = $logoClass::capture($logoRelative);
ruleExpect(
    $againLogo['logo_path'] === $logoSnapshot['logo_path'] && $againLogo['logo_sha256'] === $logoHash,
    'CERT-F: identical logo deduplicates to the same content address'
);
$image = imagecreatetruecolor(32, 16);
imagefilledrectangle($image, 0, 0, 31, 15, imagecolorallocate($image, 140, 50, 10));
ruleExpect(imagepng($image, $logoSource), 'CERT-F: replace current artwork');
imagedestroy($image);
$changedLogo = $logoClass::capture($logoRelative);
ruleExpect(
    $changedLogo['logo_sha256'] !== $logoHash && $changedLogo['logo_path'] !== $logoSnapshot['logo_path'],
    'CERT-F: changed artwork creates a distinct immutable resource'
);
unlink($logoSource);
$certificateParams->set('certificate_logo', $previousLogo);
ruleExpect(
    hash_file('sha256', $logoClass::resolve($logoSnapshot)) === $logoHash,
    'CERT-F: historical logo survives replacement and removal of configured source'
);
$badLogo = $logoSnapshot;
$badLogo['logo_sha256'] = str_repeat('0', 64);
try {
    $logoClass::resolve($badLogo);
    throw new \LogicException('Unverified logo accepted');
} catch (\RuntimeException $error) {
    ruleExpect($error->getCode() === 503, 'CERT-F: checksum reference mismatch fails closed');
}
try {
    $logoClass::resolve(['logo_path' => $logoRelative]);
    throw new \LogicException('Mutable legacy logo accepted');
} catch (\RuntimeException $error) {
    ruleExpect($error->getCode() === 503, 'CERT-F: legacy logo without checksum fails closed');
}
ruleExpect(
    $logoClass::resolve($logoClass::capture('')) === null,
    'CERT-F: explicit no-logo snapshot renders without an image'
);
// Failure must not transition pending_render or substitute current artwork.
$logoHold = $historicalLogo . '.ci-hold';
ruleExpect(rename($historicalLogo, $logoHold), 'CERT-F: simulate missing historical logo');
try {
    try {
        $unexpectedPdf = $certificateService->download($actor, $oldEnrollment);
        fclose($unexpectedPdf['handle']);
        throw new \LogicException('Missing logo was silently substituted');
    } catch (\RuntimeException $error) {
        ruleExpect($error->getCode() === 503, 'CERT-F: missing historical resource fails closed');
    }
    file_put_contents($historicalLogo, 'corrupted historical logo');
    try {
        $unexpectedPdf = $certificateService->download($actor, $oldEnrollment);
        fclose($unexpectedPdf['handle']);
        throw new \LogicException('Tampered logo was accepted');
    } catch (\RuntimeException $error) {
        ruleExpect($error->getCode() === 503, 'CERT-F: corrupt historical resource fails closed');
    }
    ruleExpect(
        ruleRow('certificate_documents', (int) $historicalDocument->id)->status === 'pending_render',
        'CERT-F: failed rendering preserves pending document'
    );
} finally {
    if (is_file($historicalLogo)) {
        unlink($historicalLogo);
    }
    rename($logoHold, $historicalLogo);
}
$certificateDownload = $certificateService->download($actor, $oldEnrollment);
try {
    ruleExpect(
        $certificateDownload['mime'] === 'application/pdf' && $certificateDownload['size'] > 100
        && str_starts_with((string)fread($certificateDownload['handle'], 8), '%PDF-')
        && str_contains((string) stream_get_contents($certificateDownload['handle']), '/DCTDecode'),
        'Historical certificate PDF renders and downloads from SQL DATETIME(6)'
    );
} finally {
    fclose($certificateDownload['handle']);
}
$renderedDocument = ruleRow('certificate_documents', (int)$historicalDocument->id);
ruleExpect(
    $renderedDocument->status === 'ready' && (int)$renderedDocument->pdf_asset_id > 0,
    'Recovered historical certificate is persisted ready after first download'
);

$storedAsset = ruleRow('assets', (int)$renderedDocument->pdf_asset_id);
ruleExpect(
    preg_match('~\\Acertificates/[a-f0-9]{64}\\.php\\z~D', (string)$storedAsset->storage_key) === 1,
    'Shared-hosting storage uses an opaque guarded PHP filename by default'
);
$storageRoot = (new \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(static fn()
    =>$certificateParams))->root();
$rawAsset = file_get_contents($storageRoot . DIRECTORY_SEPARATOR . $storedAsset->storage_key);
ruleExpect(
    is_string($rawAsset) && str_starts_with($rawAsset, '<?php http_response_code(404); exit; __halt_compiler(); ?>')
    && !str_contains($rawAsset, '%PDF-'),
    'Managed asset is guarded and encrypted, never a publicly readable PDF'
);
ruleExpect(
    is_file($storageRoot . '/.htaccess') && is_file($storageRoot . '/index.php'),
    'Managed private storage provisions native server access guards'
);
$again = $certificateService->download($actor, $oldEnrollment);
try {
    ruleExpect(
        $again['mime'] === 'application/pdf' && $again['size'] === $certificateDownload['size'],
        'Historical certificate is repeatably downloadable without re-render'
    );
} finally {
    fclose($again['handle']);
}
ruleExpect(
    (int)ruleRow('certificate_documents', (int)$historicalDocument->id)->pdf_asset_id === (int)$renderedDocument
        ->pdf_asset_id,
    'Repeated download preserves the original private PDF asset'
);

// CERT-03: protected PDF errors must fail closed without modifying issuance.
$certificateRootId = (int) $renderedDocument->certificate_id;
$assetPath = $storageRoot . DIRECTORY_SEPARATOR . $storedAsset->storage_key;
$assertUnavailable = static function (callable $download, string $message): void {
    try {
        $file = $download();
        fclose($file['handle']);
    } catch (\RuntimeException $error) {
        ruleExpect(
            $error->getMessage() === 'COM_JLMS_STORAGE_UNAVAILABLE' && $error->getCode() === 503,
            $message
        );
        return;
    }
    throw new \RuntimeException($message . ': unexpectedly served a PDF');
};
$downloads = [
    static fn(): array => $certificateService->download($actor, $oldEnrollment),
    static fn(): array => $certificateService->adminDownload($actor, $certificateRootId),
];
$db->transactionStart();
try {
    $db->setQuery("UPDATE #__jlms_assets SET status='quarantine' WHERE id=" . (int) $storedAsset->id)->execute();
    foreach ($downloads as $download) {
        $assertUnavailable($download, 'CERT-03: non-ready PDF assets are never served');
    }
    $db->setQuery(
        "UPDATE #__jlms_assets SET status='ready', mime_type='application/octet-stream' WHERE id="
        . (int) $storedAsset->id
    )->execute();
    foreach ($downloads as $download) {
        $assertUnavailable($download, 'CERT-03: mismatched MIME types are never served');
    }
} finally {
    $db->transactionRollback();
}
$integrityStorage = new
    \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(static fn() => $certificateParams);
ruleExpect(
    $integrityStorage->inspectPdf($storedAsset) === 'intact',
    'CERT-G: intact PDF is recognized without changing storage'
);
$integrityPage = $certificateService->adminIntegrity($actor);
ruleExpect(
    count($integrityPage['items']) <= 10
    && array_sum($integrityPage['counts']) === count($integrityPage['items']),
    'CERT-G: integrity results are bounded and count only the scanned page'
);
$integrityOffset = (int) $db->setQuery(
    'SELECT COUNT(*) FROM #__jlms_certificates WHERE id < ' . (int) $certificateRootId
)->loadResult();
$integrityOffset = intdiv($integrityOffset, 10) * 10;
$integrityRow = static function () use ($certificateService, $actor, $integrityOffset, $certificateRootId): array {
    $items = $certificateService->adminIntegrity($actor, $integrityOffset)['items'];
    foreach ($items as $item) {
        if ($item['id'] === $certificateRootId) {
            return $item;
        }
    }
    throw new \LogicException('Missing diagnostic certificate');
};
ruleExpect(
    $integrityRow()['state'] === 'intact' && $integrityRow()['snapshot_valid'],
    'CERT-G: service reports intact PDF and verified historical snapshot independently'
);
$guardPath = $storageRoot . '/certificates/index.php';
$guardHold = $guardPath . '.ci-hold';
ruleExpect(rename($guardPath, $guardHold), 'CERT-G: simulate storage guard unavailable');
try {
    ruleExpect(
        $integrityStorage->inspectPdf($storedAsset) === 'storage_unavailable' && !file_exists($guardPath),
        'CERT-G: read-only diagnosis never recreates missing storage guards'
    );
    ruleExpect(
        $integrityRow()['state'] === 'storage_unavailable' && !$integrityRow()['recoverable'],
        'CERT-G: storage-wide failure does not offer individual recovery'
    );
} finally {
    rename($guardHold, $guardPath);
}
$wrongDigest = clone $storedAsset;
$wrongDigest->sha256 = str_repeat('0', 64);
ruleExpect(
    $integrityStorage->inspectPdf($wrongDigest) === 'checksum_mismatch',
    'CERT-G: plaintext checksum mismatch is distinct from authentication failure'
);
$temporaryAsset = $assetPath . '.ci-hold';
ruleExpect(rename($assetPath, $temporaryAsset), 'Disposable fixture can simulate missing file');
try {
    ruleExpect(
        $integrityRow()['state'] === 'file_missing' && $integrityRow()['recoverable'],
        'CERT-G: missing PDF with valid snapshot is eligible for explicit recovery'
    );
    foreach ($downloads as $download) {
        $assertUnavailable($download, 'CERT-03: missing PDF is not served');
        ruleExpect($integrityStorage->inspectPdf($storedAsset) === 'file_missing', 'CERT-G: missing PDF detected');
    }
    file_put_contents($assetPath, substr($rawAsset, 0, -1) . chr(ord(substr($rawAsset, -1)) ^ 1));
    foreach ($downloads as $download) {
        $assertUnavailable($download, 'CERT-03: tampered encrypted PDF fails authentication');
        ruleExpect(
            $integrityStorage->inspectPdf($storedAsset) === 'authentication_failed',
            'CERT-G: encrypted tampering is classified without assuming key rotation'
        );
    }
} finally {
    if (is_file($assetPath)) {
        unlink($assetPath);
    }
    rename($temporaryAsset, $assetPath);
}
ruleExpect(
    (array) ruleRow('certificate_documents', (int) $renderedDocument->id) === (array) $renderedDocument,
    'CERT-03: download failures preserve the issued document and asset reference'
);
foreach ($downloads as $download) {
    $file = $download();
    try {
        ruleExpect(
            hash('sha256', stream_get_contents($file['handle'])) === (string) $storedAsset->sha256,
            'CERT-03: restored file downloads with unchanged checksum'
        );
    } finally {
        fclose($file['handle']);
    }
}

// CERT-E: generated PDFs occupy a dedicated namespace in both storage modes.
$certificateStorage = new
    \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(static fn()=>$certificateParams);
$readPdf = $certificateStorage->open($storedAsset);
try {
    $certificateBytes = stream_get_contents($readPdf);
} finally {
    fclose($readPdf);
}
ruleExpect(
    is_string($certificateBytes) && hash('sha256', $certificateBytes) === (string) $storedAsset->sha256,
    'CERT-E: managed certificate key resolves to original PDF bytes'
);
$forged = clone $storedAsset;
$forged->storage_key = 'certificates/../' . basename($storedAsset->storage_key);
try {
    $opened = $certificateStorage->open($forged);
    fclose($opened);
    throw new \LogicException('Traversal key accepted');
} catch (\RuntimeException $error) {
    ruleExpect($error->getCode() === 503, 'CERT-E: traversal rejected');
}
ruleExpect(!$certificateStorage->remove($forged), 'CERT-E: traversal removal rejected');
$externalRoot = dirname(JPATH_ROOT) . '/jlms-cert-e-' . bin2hex(random_bytes(8));
ruleExpect(mkdir($externalRoot, 0700), 'CERT-E: disposable external root available');
$externalParams = clone $certificateParams;
$externalParams->set('material_storage_root', $externalRoot);
$externalStorage = new
    \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(static fn()=>$externalParams);
try {
    ruleExpect(symlink($externalRoot, $externalRoot . '/certificates'), 'CERT-E: create symlink probe');
    try {
        $externalStorage->stageGeneratedPdf($certificateBytes);
        throw new \LogicException('Symlink directory accepted');
    } catch (\RuntimeException $error) {
        ruleExpect($error->getCode() === 503, 'CERT-E: symlink certificate directory rejected');
    } finally {
        unlink($externalRoot . '/certificates');
    }
    $externalPdf = (object) $externalStorage->stageGeneratedPdf($certificateBytes);
    ruleExpect(
        preg_match('~\Acertificates/[a-f0-9]{64}\.blob\z~D', $externalPdf->storage_key) === 1
        && is_file($externalRoot . '/' . $externalPdf->storage_key),
        'CERT-E: external certificate uses dedicated subdirectory'
    );
    $material = (object) $externalStorage->stage($externalRoot . '/' . $externalPdf->storage_key, 'sample.pdf');
    ruleExpect(
        preg_match('~\A[a-f0-9]{64}\.blob\z~D', $material->storage_key) === 1
        && is_file($externalRoot . '/' . $material->storage_key),
        'CERT-E: ordinary material storage layout is unchanged'
    );
    $opened = $externalStorage->open($externalPdf);
    try {
        ruleExpect(
            stream_get_contents($opened) === $certificateBytes,
            'CERT-E: external PDF opens with original bytes'
        );
    } finally {
        fclose($opened);
    }
    ruleExpect(
        $externalStorage->remove($externalPdf) && is_file($externalRoot . '/' . $material->storage_key),
        'CERT-E: removing generated PDF does not remove ordinary material'
    );
    ruleExpect($externalStorage->remove($material), 'CERT-E: ordinary material removal remains functional');
} finally {
    foreach (glob($externalRoot . '/certificates/*') ?: [] as $testFile) {
        unlink($testFile);
    }
    if (is_dir($externalRoot . '/certificates')) {
        rmdir($externalRoot . '/certificates');
    }
    foreach (glob($externalRoot . '/*') ?: [] as $testFile) {
        unlink($testFile);
    }
    rmdir($externalRoot);
}

// Regeneration uses the same archived logo even after its source is removed.
$originalDocument = ruleRow('certificate_documents', (int) $historicalDocument->id);
$recoveryHold = $assetPath . '.recovery-hold';
ruleExpect(rename($assetPath, $recoveryHold), 'CERT-G: isolate missing PDF for explicit recovery');
try {
    $certificateService->adminRegenerate(
        $actor,
        $certificateRootId,
        (int) $originalDocument->revision,
        'CERT-G recover missing PDF with historical logo'
    );
} finally {
    rename($recoveryHold, $assetPath);
}
ruleExpect(
    $integrityRow()['state'] === 'intact' && !$integrityRow()['recoverable'],
    'CERT-G: explicit regeneration restores integrity without reissuing the certificate'
);
$renderedDocument = ruleRow('certificate_documents', (int) $historicalDocument->id);
ruleExpect(
    $renderedDocument->serial === $originalDocument->serial
    && $renderedDocument->template_snapshot_json === $originalDocument->template_snapshot_json
    && $renderedDocument->identity_snapshot_json === $originalDocument->identity_snapshot_json
    && (int) $renderedDocument->revision === (int) $originalDocument->revision + 1
    && (int) $renderedDocument->pdf_asset_id !== (int) $originalDocument->pdf_asset_id,
    'CERT-F: regeneration replaces only the asset while preserving the original logo reference'
);
$storedAsset = ruleRow('assets', (int) $renderedDocument->pdf_asset_id);
$regenerated = $certificateService->download($actor, $oldEnrollment);
try {
    ruleExpect(
        str_contains((string) stream_get_contents($regenerated['handle']), '/DCTDecode'),
        'CERT-F: regenerated PDF embeds the preserved historical raster'
    );
} finally {
    fclose($regenerated['handle']);
}

// CORE-19: exercise the installed native task, not only the recovery service.
$app->bootComponent('com_scheduler');
$taskOptions = \Joomla\Component\Scheduler\Administrator\Helper\SchedulerHelper::getTaskOptions();
$recoveryOption = $taskOptions->findOption('jlms.certificates.recovery');
ruleExpect($recoveryOption !== null, 'CORE-19: Joomla exposes the certificate recovery routine');
$runRecovery = static function () use ($app, $recoveryOption): int {
    $record = (object) [
        'id' => 0,
        'type' => 'jlms.certificates.recovery',
        'params' => '{"limit":1}',
        'taskOption' => $recoveryOption,
    ];
    $task = new \Joomla\Component\Scheduler\Administrator\Task\Task($record);
    $event = new \Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent(
        'onExecuteTask',
        ['subject' => $task, 'params' => (object) ['limit' => 1]]
    );
    $app->getDispatcher()->dispatch('onExecuteTask', $event);
    return (int) ($event->getResultSnapshot()['status'] ?? -1);
};
// CERT-H: fixed confirmed scope, selective versus full, lease and crash replay.
$bulkReason = 'Disposable CERT-H recovery fixture';
$bulkNonce = bin2hex(random_bytes(16));
$bulkPreview = $certificateService->adminBulkPreview($actor, 'selective', $certificateRootId, $certificateRootId);
ruleExpect($bulkPreview['count'] === 1, 'CERT-H: preview freezes one ready certificate');
$bulkJob = $certificateService->adminBulkQueue(
    $actor,
    'selective',
    $certificateRootId,
    $certificateRootId,
    $bulkPreview['hash'],
    $bulkReason,
    $bulkNonce
);
ruleExpect(
    $certificateService->adminBulkQueue(
        $actor,
        'selective',
        $certificateRootId,
        $certificateRootId,
        $bulkPreview['hash'],
        $bulkReason,
        $bulkNonce
    ) === $bulkJob,
    'CERT-H: retry of the confirmed request returns the original job'
);
try {
    $certificateService->adminBulkQueue(
        $actor,
        'selective',
        $certificateRootId,
        $certificateRootId,
        $bulkPreview['hash'],
        $bulkReason,
        bin2hex(random_bytes(16))
    );
    throw new \LogicException('Concurrent job accepted');
} catch (\RuntimeException $error) {
    ruleExpect($error->getCode() === 409, 'CERT-H: concurrent bulk admission is rejected');
}
$db->setQuery(
    'UPDATE #__jlms_jobs SET lease_until=DATE_ADD(UTC_TIMESTAMP(6), INTERVAL 5 MINUTE)'
    . ', lease_token=' . $db->quote(str_repeat('a', 64)) . ' WHERE id=' . $bulkJob
)->execute();
ruleExpect(
    $certificateService->processCertificateJobs(1)['processed'] === 0,
    'CERT-H: worker cannot take a live lease'
);
$db->setQuery(
    'UPDATE #__jlms_jobs SET lease_until=DATE_SUB(UTC_TIMESTAMP(6), INTERVAL 1 SECOND) WHERE id=' . $bulkJob
)->execute();
ruleExpect(
    $runRecovery() === \Joomla\Component\Scheduler\Administrator\Task\Status::OK,
    'CORE-19: native recovery executes after the expired lease'
);
$bulkStatus = $certificateService->adminBulkStatus($actor, $bulkJob);
ruleExpect(
    $bulkStatus['status'] === 'succeeded' && $bulkStatus['done'] === 1
    && $bulkStatus['results'][0]['state'] === 'skipped_intact',
    'CERT-H: selective mode leaves an intact PDF untouched'
);
ruleExpect(
    (int) ruleRow('certificate_documents', (int) $historicalDocument->id)->revision
    === (int) $renderedDocument->revision,
    'CERT-H: selective skip does not advance document revision'
);
ruleExpect(
    $runRecovery() === \Joomla\Component\Scheduler\Administrator\Task\Status::OK
    && $certificateService->adminBulkStatus($actor, $bulkJob) === $bulkStatus
    && (int) ruleRow('certificate_documents', (int) $historicalDocument->id)->revision
        === (int) $renderedDocument->revision,
    'CORE-19: repeated native recovery does not alter a finished job or document'
);


$bulkPreview = $certificateService->adminBulkPreview($actor, 'selective', $certificateRootId, $certificateRootId);
$bulkJob = $certificateService->adminBulkQueue(
    $actor,
    'selective',
    $certificateRootId,
    $certificateRootId,
    $bulkPreview['hash'],
    $bulkReason,
    bin2hex(random_bytes(16))
);
$currentPath = $storageRoot . '/' . $storedAsset->storage_key;
$bulkHold = $currentPath . '.bulk-hold';
ruleExpect(rename($currentPath, $bulkHold), 'CERT-H: simulate loss of current ready PDF');
try {
    $certificateService->processCertificateJobs(1);
} finally {
    rename($bulkHold, $currentPath);
}
$bulkStatus = $certificateService->adminBulkStatus($actor, $bulkJob);
ruleExpect(
    $bulkStatus['done'] === 1 && $bulkStatus['results'][0]['state'] === 'regenerated',
    'CERT-H: selective job recovers a missing PDF'
);
$afterBulk = ruleRow('certificate_documents', (int) $historicalDocument->id);
ruleExpect(
    (int) $afterBulk->revision === (int) $renderedDocument->revision + 1
    && $afterBulk->serial === $renderedDocument->serial
    && $afterBulk->template_snapshot_json === $renderedDocument->template_snapshot_json,
    'CERT-H: bulk recovery preserves immutable certificate inputs'
);
// Simulate process death after the asset and audit committed but before the cursor checkpoint.
$restart = $db->quote(json_encode(['offset' => 0, 'attempt' => 1, 'results' => []], JSON_THROW_ON_ERROR));
$db->setQuery(
    "UPDATE #__jlms_jobs SET status='running', cursor_json=" . $restart
    . ', progress_done=0, lease_token=' . $db->quote(str_repeat('a', 64))
    . ', lease_until=DATE_SUB(UTC_TIMESTAMP(6), INTERVAL 1 SECOND), finished_at=NULL WHERE id=' . $bulkJob
)->execute();
$certificateService->processCertificateJobs(1);
ruleExpect(
    $certificateService->adminBulkStatus($actor, $bulkJob)['results'][0]['state'] === 'regenerated'
    && (int) ruleRow('certificate_documents', (int) $historicalDocument->id)->revision
        === (int) $afterBulk->revision,
    'CERT-H: replay uses durable audit and never swaps the asset twice'
);
$bulkPreview = $certificateService->adminBulkPreview($actor, 'full', $certificateRootId, $certificateRootId);
$bulkJob = $certificateService->adminBulkQueue(
    $actor,
    'full',
    $certificateRootId,
    $certificateRootId,
    $bulkPreview['hash'],
    $bulkReason,
    bin2hex(random_bytes(16))
);
$certificateService->processCertificateJobs(1);
$renderedDocument = ruleRow('certificate_documents', (int) $historicalDocument->id);
$storedAsset = ruleRow('assets', (int) $renderedDocument->pdf_asset_id);
ruleExpect(
    $certificateService->adminBulkStatus($actor, $bulkJob)['results'][0]['state'] === 'regenerated'
    && (int) $renderedDocument->revision === (int) $afterBulk->revision + 1,
    'CERT-H: explicitly selected full mode regenerates an intact ready document'
);
try {
    $certificateService->adminBulkQueue(
        $actor,
        'full',
        $certificateRootId,
        $certificateRootId,
        $bulkPreview['hash'],
        $bulkReason,
        bin2hex(random_bytes(16))
    );
    throw new \LogicException('Stale preview accepted');
} catch (\RuntimeException $error) {
    ruleExpect($error->getCode() === 409, 'CERT-H: changed document revision invalidates the preview');
}

// PERF-08: an unavailable private store delays the same persisted job with bounded backoff.
$retryPreview = $certificateService->adminBulkPreview($actor, 'full', $certificateRootId, $certificateRootId);
$retryJob = $certificateService->adminBulkQueue(
    $actor,
    'full',
    $certificateRootId,
    $certificateRootId,
    $retryPreview['hash'],
    $bulkReason,
    bin2hex(random_bytes(16))
);
$permitRetryNow = static function () use ($db, $retryJob): void {
    $db->setQuery('UPDATE #__jlms_jobs SET available_at=UTC_TIMESTAMP(6) WHERE id=' . $retryJob)->execute();
};
ruleExpect(rename($guardPath, $guardHold), 'PERF-08: isolate the storage guard for the retry fixture');
try {
    foreach ([1 => 30, 2 => 60] as $attempt => $delay) {
        ruleExpect(
            $certificateService->processCertificateJobs(1) === ['processed' => 0, 'failed' => 1],
            'PERF-08: temporary storage failure keeps the target for retry'
        );
        $row = ruleRow('jobs', $retryJob);
        $cursor = json_decode((string) $row->cursor_json, true, 32, JSON_THROW_ON_ERROR);
        $seconds = (int) $db->setQuery(
            'SELECT TIMESTAMPDIFF(SECOND,UTC_TIMESTAMP(6),available_at) FROM #__jlms_jobs WHERE id=' . $retryJob
        )->loadResult();
        ruleExpect(
            $row->status === 'queued' && (int) $row->progress_done === 0 && $row->lease_token === null
            && $cursor['attempt'] === $attempt && $seconds >= $delay - 5 && $seconds <= $delay,
            'PERF-08: persisted retry deadline increases without advancing progress'
        );
        ruleExpect(
            $certificateService->processCertificateJobs(1) === ['processed' => 0, 'failed' => 0],
            'PERF-08: another Scheduler tick respects the retry deadline'
        );
        $permitRetryNow();
    }
} finally {
    rename($guardHold, $guardPath);
}
$priorRetryRevision = (int) $renderedDocument->revision;
$certificateService->processCertificateJobs(1);
$renderedDocument = ruleRow('certificate_documents', (int) $historicalDocument->id);
$storedAsset = ruleRow('assets', (int) $renderedDocument->pdf_asset_id);
$retryStatus = $certificateService->adminBulkStatus($actor, $retryJob);
ruleExpect(
    $retryStatus['status'] === 'succeeded' && $retryStatus['done'] === 1
    && $retryStatus['results'][0]['state'] === 'regenerated'
    && (int) $renderedDocument->revision === $priorRetryRevision + 1,
    'PERF-08: restored storage completes once with the same job and document'
);

// CERT-I: exercise a real key change in the disposable process, not ciphertext tampering.
$siteConfig = Factory::getConfig();
$originalSecret = (string) $siteConfig->get('secret');
ruleExpect($originalSecret !== '', 'CERT-I: disposable site has an encryption secret');
$beforeKeyChange = $renderedDocument;
$oldKeyAsset = $storedAsset;
$oldKeyPath = $storageRoot . '/' . $oldKeyAsset->storage_key;
$oldKeyBytes = file_get_contents($oldKeyPath);
$beforeCertificate = ruleRow('certificates', $certificateRootId);
try {
    $siteConfig->set('secret', bin2hex(random_bytes(32)));
    ruleExpect(
        $integrityStorage->inspectPdf($oldKeyAsset) === 'authentication_failed'
        && $integrityRow()['recoverable'],
        'CERT-I: changed secret makes old ciphertext unreadable but snapshot recoverable'
    );
    foreach ($downloads as $download) {
        $assertUnavailable($download, 'CERT-I: old ciphertext cannot be downloaded with the new key');
    }
    $keyPreview = $certificateService->adminBulkPreview(
        $actor,
        'selective',
        $certificateRootId,
        $certificateRootId
    );
    $keyJob = $certificateService->adminBulkQueue(
        $actor,
        'selective',
        $certificateRootId,
        $certificateRootId,
        $keyPreview['hash'],
        'Disposable key change recovery',
        bin2hex(random_bytes(16))
    );
    $certificateService->processCertificateJobs(1);
    $keyStatus = $certificateService->adminBulkStatus($actor, $keyJob);
    $newKeyDocument = ruleRow('certificate_documents', (int) $beforeKeyChange->id);
    $newKeyAsset = ruleRow('assets', (int) $newKeyDocument->pdf_asset_id);
    ruleExpect(
        $keyStatus['status'] === 'succeeded' && $keyStatus['results'][0]['state'] === 'regenerated'
        && $integrityStorage->inspectPdf($newKeyAsset) === 'intact'
        && $integrityStorage->inspectPdf($oldKeyAsset) === 'authentication_failed',
        'CERT-I: selective recovery writes a verified PDF using the current key'
    );
    ruleExpect(
        $newKeyDocument->serial === $beforeKeyChange->serial
        && $newKeyDocument->identity_snapshot_json === $beforeKeyChange->identity_snapshot_json
        && $newKeyDocument->template_snapshot_json === $beforeKeyChange->template_snapshot_json
        && (int) $newKeyDocument->revision === (int) $beforeKeyChange->revision + 1
        && (int) $newKeyDocument->pdf_asset_id !== (int) $beforeKeyChange->pdf_asset_id
        && (array) ruleRow('certificates', $certificateRootId) === (array) $beforeCertificate
        && file_get_contents($oldKeyPath) === $oldKeyBytes,
        'CERT-I: recovery preserves issuance, snapshots and previous ciphertext'
    );
    foreach ($downloads as $download) {
        $file = $download();
        try {
            $bytes = stream_get_contents($file['handle']);
            ruleExpect(
                hash('sha256', $bytes) === (string) $newKeyAsset->sha256
                && str_contains($bytes, '/DCTDecode'),
                'CERT-I: recovered PDF downloads with verified historical logo'
            );
        } finally {
            fclose($file['handle']);
        }
    }
} finally {
    $siteConfig->set('secret', $originalSecret);
}
// Restore the fixture to the original site configuration for subsequent backup tests.
$renderedDocument = ruleRow('certificate_documents', (int) $beforeKeyChange->id);
$certificateService->adminRegenerate(
    $actor,
    $certificateRootId,
    (int) $renderedDocument->revision,
    'Disposable fixture restore original key'
);
$renderedDocument = ruleRow('certificate_documents', (int) $beforeKeyChange->id);
$storedAsset = ruleRow('assets', (int) $renderedDocument->pdf_asset_id);
ruleExpect(
    $integrityStorage->inspectPdf($storedAsset) === 'intact',
    'CERT-I: fixture restored to the original secret for backup verification'
);

// CERT-I: a missing historical logo must prevent recovery, not substitute artwork.
$beforeMissingLogo = $renderedDocument;
$missingLogoPdf = $storageRoot . '/' . $storedAsset->storage_key;
$missingLogoPdfHold = $missingLogoPdf . '.cert-i-hold';
$missingLogoHold = $historicalLogo . '.cert-i-hold';
$missingLogoPreview = $certificateService->adminBulkPreview(
    $actor,
    'selective',
    $certificateRootId,
    $certificateRootId
);
$missingLogoJob = $certificateService->adminBulkQueue(
    $actor,
    'selective',
    $certificateRootId,
    $certificateRootId,
    $missingLogoPreview['hash'],
    'Disposable historical resource recovery',
    bin2hex(random_bytes(16))
);
ruleExpect(rename($historicalLogo, $missingLogoHold), 'CERT-I: isolate historical logo');
try {
    ruleExpect(rename($missingLogoPdf, $missingLogoPdfHold), 'CERT-I: isolate PDF');
    try {
        $diagnosis = $integrityRow();
        ruleExpect(
            $diagnosis['state'] === 'file_missing' && !$diagnosis['snapshot_valid'] && !$diagnosis['recoverable'],
            'CERT-I: missing historical resource prevents reconstruction'
        );
        try {
            $certificateService->adminRegenerate(
                $actor,
                $certificateRootId,
                (int) $beforeMissingLogo->revision,
                'Disposable missing historical logo'
            );
            throw new \LogicException('Regeneration accepted a missing historical logo');
        } catch (\RuntimeException $error) {
            ruleExpect($error->getCode() === 503, 'CERT-I: individual regeneration fails closed');
        }
        $certificateService->processCertificateJobs(1);
        $missingLogoStatus = $certificateService->adminBulkStatus($actor, $missingLogoJob);
        ruleExpect(
            $missingLogoStatus['done'] === 1 && $missingLogoStatus['results'][0]['state'] === 'failed_snapshot'
            && (array) ruleRow('certificate_documents', (int) $beforeMissingLogo->id) === (array) $beforeMissingLogo
            && !file_exists($missingLogoPdf) && !file_exists($historicalLogo),
            'CERT-I: bulk recovery reports failure without changing document or recreating resources'
        );
    } finally {
        rename($missingLogoPdfHold, $missingLogoPdf);
    }
} finally {
    rename($missingLogoHold, $historicalLogo);
}
ruleExpect(
    $integrityRow()['state'] === 'intact' && $integrityRow()['snapshot_valid'],
    'CERT-I: restored original resources make the historical document usable again'
);

$serviceSource = file_get_contents(JPATH_ADMINISTRATOR . '/components/com_jlms/src/Application/CertificateService.php');
$sourceTokens = token_get_all((string) $serviceSource);
$temporaryCalls = array_filter($sourceTokens, static fn($token): bool => is_array($token)
    && $token[0] === T_STRING && in_array(strtolower($token[1]), ['tempnam', 'sys_get_temp_dir'], true));
ruleExpect(
    is_string($serviceSource) && $temporaryCalls === [],
    'Certificate creation and regeneration do not depend on global PHP temporary paths'
);
$storageForCertificates = new
    \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage(static fn()=>$certificateParams);
try {
    $storageForCertificates->stageGeneratedPdf('invalid PDF');
    throw new \RuntimeException('Invalid generated PDF accepted');
} catch (\RuntimeException $error) {
    ruleExpect(
        $error->getMessage() === 'COM_JLMS_CERTIFICATE_RENDER_FAILED',
        'Generated PDF content is strictly validated before storage'
    );
}


ruleExpect(
    ruleRow('course_versions', $original)->rules_json === $historicRules,
    'Historical recovery never mutates the published rules'
);
try {
    $certificateService->adminRecoverHistorical($actor, $oldEnrollment, 'Duplicate historical certificate recovery');
    throw new \RuntimeException('Duplicate certificate was issued');
} catch (\RuntimeException $error) {
    ruleExpect($error->getMessage() === 'COM_JLMS_CERTIFICATE_UNAVAILABLE' && $error
        ->getCode() === 409, 'Duplicate historical issuance is rejected with HTTP 409');
}
// Disposable integration fixture: simulate a completed enrollment whose published
// snapshot requires a certificate but whose issuance event was missed.
// All rules are restored after exercising recovery; no production backfill occurs.
$eligibleRulesOriginal = (string)ruleRow('course_versions', $version)->rules_json;
$eligibleRules = \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode($eligibleRulesOriginal);
$eligibleRules['mode'] = 'learning';
$eligibleRules['certificate_enabled'] = true;
$eligibleRulesJson = json_encode($eligibleRules, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
$db->setQuery('UPDATE #__jlms_course_versions SET rules_json=' . $db->quote($eligibleRulesJson) . ' WHERE id='
    . (int)$version)->execute();
try {
    ruleExpect(
        ruleRow('enrollments', $newEnrollment)->completed_at !== null,
        'Eligible issuance recovery fixture has a persisted completion'
    );
    ruleExpect(
        (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id='
            . (int)$newEnrollment)->loadResult() === 0,
        'Eligible completion has no existing certificate before recovery'
    );
    // CERT-02: even an internal producer or historical recovery may not issue
    // solely on the presence of a timestamp when the persisted progress is incomplete.
    $db->transactionStart();
    try {
        $completion = (string) ruleRow('enrollments', $newEnrollment)->completed_at;
        $issuer = new \Jlms\Component\Jlms\Administrator\Application\CertificateIssuer($db);
        $db->setQuery('UPDATE #__jlms_enrollments SET completed_total=0 WHERE id='
            . (int) $newEnrollment)->execute();
        ruleExpect(
            !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion)
            && !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion, true),
            'CERT-02: timestamp alone cannot authorize ordinary or historical issuance'
        );
        $diagnosed = array_column($certificateService->adminUnissuedCompletions($actor, 50), 'enrollment_id');
        ruleExpect(
            !in_array($newEnrollment, $diagnosed, true),
            'CERT-02: incomplete progress is excluded from recovery diagnosis'
        );
        $db->setQuery('UPDATE #__jlms_enrollments SET required_total=0 WHERE id='
            . (int) $newEnrollment)->execute();
        ruleExpect(
            !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion),
            'CERT-02: zero required lessons cannot authorize issuance'
        );
        ruleExpect(
            (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id='
                . (int) $newEnrollment)->loadResult() === 0,
            'Rejected issuance creates no certificate'
        );
    } finally {
        $db->transactionRollback();
    }
    $db->transactionStart();
    try {
        $completion = (string) ruleRow('enrollments', $newEnrollment)->completed_at;
        $issuer = new \Jlms\Component\Jlms\Administrator\Application\CertificateIssuer($db);
        $db->setQuery("UPDATE #__jlms_course_versions SET status='draft' WHERE id="
            . (int) $version)->execute();
        ruleExpect(
            !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion),
            'CERT-02: a draft version cannot authorize issuance'
        );
        ruleExpect(
            (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id='
                . (int) $newEnrollment)->loadResult() === 0,
            'Draft version denial creates no certificate'
        );
    } finally {
        $db->transactionRollback();
    }
    // CERT-04: a producer with an earlier consistent read view must see an
    // issuance committed by another Joomla process, not collide on the unique key.
    $db->transactionStart();
    try {
        $countQuery = 'SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id=' . (int) $newEnrollment;
        ruleExpect((int) $db->setQuery($countQuery)->loadResult() === 0, 'Initial read sees no certificate');
        $completion = (string) ruleRow('enrollments', $newEnrollment)->completed_at;
        $pipes = [];
        $process = proc_open(
            [PHP_BINARY, __FILE__, $root, 'certificate-replay-worker', (string) $newEnrollment],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes
        );
        if (!is_resource($process)) {
            throw new \RuntimeException('Cannot start certificate recovery worker');
        }
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($process);
        ruleExpect(
            $exit === 0 && str_contains((string) $output, 'certificate-worker-ok'),
            'Independent administrator recovery committed: ' . $errors
        );
        $issuer = new \Jlms\Component\Jlms\Administrator\Application\CertificateIssuer($db);
        ruleExpect(
            !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion),
            'CERT-04: concurrent committed issuance is an idempotent no-op even with a stale read view'
        );
        $db->transactionCommit();
    } catch (\Throwable $error) {
        $db->transactionRollback();
        throw $error;
    }
    $eligibleCertificate = $db->setQuery(('SELECT c.id, c.current_document_id, c.issued_at FROM '
        . '#__jlms_certificates AS c WHERE c.enrollment_id=') . (int)$newEnrollment)->loadObject();
    ruleExpect(
        $eligibleCertificate && (int)$eligibleCertificate->current_document_id > 0
        && (string)$eligibleCertificate->issued_at === (string)ruleRow('enrollments', $newEnrollment)->completed_at,
        'Eligible recovery preserves completion timestamp and issues exactly one certificate'
    );
    ruleExpect(
        (int)$db->setQuery(("SELECT COUNT(*) FROM #__jlms_certificate_audit WHERE "
            . "action='missing_issuance_recovery' AND certificate_id=") . (int)$eligibleCertificate->id)->
                loadResult() === 1,
        'Eligible recovery creates one durable audit entry'
    );
    try {
        $certificateService->adminRecoverMissing($actor, $newEnrollment, 'Attempt duplicate eligible issuance');
        throw new \RuntimeException('Duplicate eligible issuance accepted');
    } catch (\RuntimeException $error) {
        ruleExpect(
            $error->getMessage() === 'COM_JLMS_CERTIFICATE_UNAVAILABLE' && $error->getCode() === 409,
            'Duplicate eligible issuance rejected without new documents'
        );
    }
    ruleExpect(
        (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_certificates WHERE enrollment_id='
            . (int)$newEnrollment)->loadResult() === 1,
        'Eligible recovery is idempotent for existing issuance'
    );
    $documentId = (int) $eligibleCertificate->current_document_id;
    $before = ruleRow('certificate_documents', $documentId);
    $db->transactionStart();
    try {
        $issuer = new \Jlms\Component\Jlms\Administrator\Application\CertificateIssuer($db);
        ruleExpect(
            !$issuer->issueForCompletedEnrollment($newEnrollment, $version, $completion),
            'CERT-04: repeated issuance of the persisted completion is a no-op'
        );
        $db->transactionCommit();
    } catch (\Throwable $error) {
        $db->transactionRollback();
        throw $error;
    }
    $after = ruleRow('certificate_documents', $documentId);
    ruleExpect(
        $before->serial === $after->serial && $before->identity_snapshot_json === $after->identity_snapshot_json
        && $before->template_snapshot_json === $after->template_snapshot_json
        && (int) $before->revision === (int) $after->revision,
        'CERT-04: replay keeps the original serial, identity, template and document revision'
    );
    ruleExpect(
        (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_certificate_documents WHERE certificate_id='
            . (int) $eligibleCertificate->id)->loadResult() === 1,
        'CERT-04: recovery and replay never create a second document'
    );
} finally {
    $db->setQuery('UPDATE #__jlms_course_versions SET rules_json=' . $db->quote($eligibleRulesOriginal)
        . ' WHERE id=' . (int)$version)->execute();
}

$certificateParams->set('material_storage_root', $previousMaterialRoot);
$certificateParams->set('certificate_enabled', $previousCertificateSetting);

$consultationVideo = (int)$db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id='
    . (int)$consultationVersion . " AND kind='video' ORDER BY id")->loadResult();
$progressBeforeConsultationPlayback = (int)$db->
    setQuery('SELECT COUNT(*) FROM #__jlms_lesson_progress WHERE lesson_id=' . (int)$consultationVideo)->loadResult();
$sessionsBeforeConsultationPlayback = (int)$db->
    setQuery('SELECT COUNT(*) FROM #__jlms_progress_sessions WHERE lesson_id=' . (int)$consultationVideo)->loadResult();
$consultationGrant = $video->playback($actor, 'en-GB', $consultationEnrollment, $consultationVideo, true);
ruleExpect($consultationGrant['tracking'] === false && $consultationGrant['session_id'] === null
    && $consultationGrant['duration_ms'] === null, ('Consultation video receives a playback descriptor without '
        . 'telemetry requirements'));
ruleExpect((int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_lesson_progress WHERE lesson_id='
    . (int)$consultationVideo)->loadResult() === $progressBeforeConsultationPlayback
    && (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_progress_sessions WHERE lesson_id='
        . (int)$consultationVideo)->loadResult() ===
             $sessionsBeforeConsultationPlayback, 'Consultation video playback creates no progress rows or ' .
                 'telemetry sessions');
// Independent native publication with certificates explicitly enabled for a video course.
$certCourse = $model->duplicate([
    'course_id' => $source, 'version_id' => $sourceVersion->id, 'revision' => $sourceCourse->revision,
    'expected_version_revision' => $sourceVersion->revision, 'title' => 'Video certificate fixture',
]);
$certItem = $model->getItem($certCourse);
ruleExpect($model->save([
    'id' => $certCourse, 'revision' => $certItem->revision, 'catalog_access' => 1,
    'content_access' => 1, 'enrollment_mode' => 'auto', 'certificate_enabled' => 'enabled',
]), 'Video certificate fixture has explicit certificate preference');
$certVersion = (int) $authoring->outline($actor, $certCourse)['version']->id;
$certTransition = (int) $publication->transitions($actor, $certCourse, $certVersion)[0]->id;
$publication->transition(
    $actor,
    $certCourse,
    $certVersion,
    (int) ruleRow('courses', $certCourse)->revision,
    (int) ruleRow('course_versions', $certVersion)->revision,
    $certTransition
);
$certEnrollment = $learning->start($actor, 'en-GB', $certCourse, bin2hex(random_bytes(20)));
$certLesson = (int) $db->setQuery('SELECT id FROM #__jlms_lessons WHERE course_version_id='
    . $certVersion . " AND kind='video' ORDER BY id")->loadResult();
$certRows = static fn(): array => $db->setQuery(
    'SELECT d.* FROM #__jlms_certificate_documents AS d JOIN #__jlms_certificates AS c'
    . ' ON c.id=d.certificate_id WHERE c.enrollment_id=' . $certEnrollment . ' ORDER BY d.id'
)->loadAssocList();
ruleExpect($certRows() === [], 'CERT-02: publication and admission do not issue certificates');
$certGrant = $video->playback($actor, 'en-GB', $certEnrollment, $certLesson, true);
$now += 5000;
$certBatch = json_encode([$event(1, 0, 0, 'play'), $event(2, 5000, 5000)], JSON_THROW_ON_ERROR);
$partial = $video->save(
    $actor,
    'en-GB',
    $certEnrollment,
    $certLesson,
    $certGrant['session_id'],
    $certGrant['source_revision'],
    1,
    10000,
    $certBatch
);
ruleExpect(!$partial['course_completed'] && $certRows() === [], 'CERT-02: partial video issues no certificate');
$now += 4000;
$certBatch = json_encode([$event(3, 9000, 9000)], JSON_THROW_ON_ERROR);
$finished = $video->save(
    $actor,
    'en-GB',
    $certEnrollment,
    $certLesson,
    $certGrant['session_id'],
    $certGrant['source_revision'],
    2,
    10000,
    $certBatch
);
$certSnapshot = $certRows();
ruleExpect(
    $finished['course_completed'] && count($certSnapshot) === 1
    && $certSnapshot[0]['status'] === 'pending_render' && $certSnapshot[0]['serial'] !== '',
    'CERT-02: video completion issues exactly one certificate'
);
$identitySnapshot = json_decode($certSnapshot[0]['identity_snapshot_json'], true, 32, JSON_THROW_ON_ERROR);
ruleExpect(
    (int) $identitySnapshot['course_version_id'] === $certVersion
    && $identitySnapshot['completed_at'] === (string) ruleRow('enrollments', $certEnrollment)->completed_at,
    'CERT-04: video certificate preserves assigned version and persisted completion'
);
$replayed = $video->save(
    $actor,
    'en-GB',
    $certEnrollment,
    $certLesson,
    $certGrant['session_id'],
    $certGrant['source_revision'],
    2,
    10000,
    $certBatch
);
ruleExpect(
    $replayed['replay'] && $certRows() === $certSnapshot,
    'CERT-04: repeated completion telemetry leaves the certificate unchanged'
);
$now += 1000;
$video->save(
    $actor,
    'en-GB',
    $certEnrollment,
    $certLesson,
    $certGrant['session_id'],
    $certGrant['source_revision'],
    3,
    10000,
    json_encode([$event(4, 10000, 10000)], JSON_THROW_ON_ERROR)
);
ruleExpect($certRows() === $certSnapshot, 'CERT-04: further video progress does not reissue the document');

$version = $authoring->createDraft($actor, $course, (int)ruleRow('courses', $course)->revision);
file_put_contents(
    $fixture,
    json_encode(
        [
            'course' => $course,
            'version' => $version,
            'original' => $original,
            'certificate_id' => $certificateRootId,
            'certificate_enrollment_id' => $oldEnrollment,
            'pending_certificate_enrollment_id' => $newEnrollment,
            'certificate_sha256' => (string) $storedAsset->sha256,
            'previous_material_root' => $previousMaterialRoot,
        ],
        JSON_THROW_ON_ERROR
    )
);
echo json_encode(['teaching_rules_native_checks' => $checks,'status' => 'passed']) . PHP_EOL;
