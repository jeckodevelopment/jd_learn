<?php

/** PBASE-04: run only at the end of the disposable full-package CI fixture. */

declare(strict_types=1);

$root = realpath($argv[1] ?? '');
$zip = realpath($argv[2] ?? '');
if (!$root || !$zip || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site and candidate ZIP required.');
}

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/administrator/index.php?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = '/administrator/index.php';
$_SERVER['PHP_SELF'] = '/administrator/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/administrator/index.php';

require_once __DIR__ . '/helpers/install-package.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';
require_once __DIR__ . '/helpers/install-package.bootstrap-defines-02.php';

use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\Installer\Installer;
use Joomla\CMS\Installer\InstallerHelper;
use Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus;
use Jlms\Contracts\Security\EnvironmentSecretProvider;

$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')
    ->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')
    ->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$operator = (int) $db->setQuery("SELECT id FROM #__users WHERE username='cioperator'")->loadResult();
if (!$operator) {
    throw new RuntimeException('Disposable operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($operator));
require_once $root . '/libraries/jlms/bootstrap.php';
require_once $root . '/administrator/components/com_jlms/src/Application/DashboardProviderStatus.php';
require_once $root . '/administrator/components/com_jlms/src/Application/ConfigurationDiagnostics.php';

$checks = 0;
$expect = static function (bool $ok, string $label) use (&$checks): void {
    if (!$ok) {
        throw new RuntimeException('PBASE-04: ' . $label);
    }
    $checks++;
};
$providers = ['cloudflarestream', 'html5', 'vimeo', 'youtube'];
$rows = static fn (): array => $db->setQuery(
    "SELECT extension_id, element, enabled, params FROM #__extensions "
    . "WHERE type='plugin' AND folder='jlmsvideo' ORDER BY element"
)->loadObjectList('element');
$state = static function (array $extensions, array $settings = []): array {
    $result = DashboardProviderStatus::inspectLocal($extensions, $settings);
    return array_column($result, 'stateKey', 'key');
};
$snapshot = static function () use ($db): array {
    return [
        'lessons' => $db->setQuery(
            "SELECT id, course_version_id, provider_key, source_revision, source_json, media_asset_id "
            . "FROM #__jlms_lessons WHERE kind='video' ORDER BY id"
        )->loadAssocList(),
        'progress' => $db->setQuery(
            "SELECT p.* FROM #__jlms_lesson_progress p INNER JOIN #__jlms_lessons l "
            . "ON l.id=p.lesson_id WHERE l.kind='video' ORDER BY p.enrollment_id,p.lesson_id"
        )->loadAssocList(),
    ];
};

$installed = $rows();
$expect(array_keys($installed) === $providers, 'all four extensions installed');
foreach ($providers as $key) {
    $expect(is_file($root . '/plugins/jlmsvideo/' . $key . '/docs/README.md'), 'installed guide: ' . $key);
    $manifest = simplexml_load_file($root . '/plugins/jlmsvideo/' . $key . '/' . $key . '.xml');
    $expect($manifest !== false && (string) $manifest['group'] === 'jlmsvideo', 'installed manifest: ' . $key);
    $expect(!isset($manifest->scriptfile) && !isset($manifest->uninstall), 'provider has no removal hook: ' . $key);
}
$history = $snapshot();
$keys = array_unique(array_column($history['lessons'], 'provider_key'));
$expect(count(array_intersect($providers, $keys)) === 4, 'fixtures contain all four provider references');
$expect(count($history['progress']) > 0, 'nonempty retained video progress');

$settings = [
    'youtube' => [0, ['playback_enabled' => 1, 'metadata_cache_ttl' => 765]],
    'vimeo' => [1, ['playback_enabled' => 0, 'metadata_cache_ttl' => 654]],
    'html5' => [1, ['playback_enabled' => 1]],
    'cloudflarestream' => [1, [
        'playback_enabled' => 1, 'api_token_ref' => 'env:JLMS_SECRET_PBASE04_TEST',
        'account_id' => str_repeat('c', 32), 'playback_domain' => 'customer-example.cloudflarestream.com',
        'site_host' => 'learning.example.org',
    ]],
];
foreach ($settings as $key => [$enabled, $params]) {
    $row = (object) [
        'extension_id' => $installed[$key]->extension_id,
        'enabled' => $enabled,
        'params' => json_encode($params, JSON_THROW_ON_ERROR),
    ];
    $db->updateObject('#__extensions', $row, 'extension_id');
}
$before = $rows();
$states = $state($before, ['video_storage_root' => '/fixture-private', 'video_delivery_mode' => 'php_bounded']);
$expect($states['youtube'] === 'COM_JLMS_PROVIDER_DISABLED', 'installed but disabled');
$expect($states['vimeo'] === 'COM_JLMS_NOT_CONFIGURED', 'enabled but not configured');
$expect($states['html5'] === 'COM_JLMS_READY', 'local provider ready with delivery configured');
$expect($states['cloudflarestream'] === 'COM_JLMS_READY', 'local Stream configuration without remote verification');
$streamDiagnostics = \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::cloudflareStream(
    $settings['cloudflarestream'][1]
);
$expect($streamDiagnostics[5]['stateKey'] === 'COM_JLMS_CF_REMOTE_UNVERIFIED', 'remote verification still separate');
$missing = $before;
unset($missing['youtube']);
$expect($state($missing)['youtube'] === 'COM_JLMS_PROVIDER_NOT_INSTALLED', 'missing differs from disabled');

$override = $root . '/templates/cassiopeia/html/com_jlms/classroom/pbase04.php';
if (file_exists($override)) {
    throw new RuntimeException('Refusing to overwrite an existing template override.');
}
if (!is_dir(dirname($override))) {
    mkdir(dirname($override), 0755, true);
}
file_put_contents($override, '<?php defined("_JEXEC") or die; /* disposable PBASE-04 */');
$overrideDigest = hash_file('sha256', $override);
$secretName = 'JLMS_SECRET_PBASE04_TEST';
$secret = bin2hex(random_bytes(24));
putenv($secretName . '=' . $secret);
$resolver = new EnvironmentSecretProvider();
$reference = 'env:' . $secretName;
$expect($resolver->resolve($reference) === $secret, 'external secret resolves before upgrade');

// EDGE-14: the same native package upgrade must preserve custom mail, ACLs and issued documents.
$mailKey = 'com_jlms.course.completed';
$mail = (object) [
    'template_id' => $mailKey,
    'language' => '',
    'subject' => 'CI custom subject {COURSE_TITLE}',
    'body' => 'CI custom plain body {COURSE_TITLE}',
    'htmlbody' => '<p>CI custom HTML {COURSE_TITLE}</p>',
];
$db->updateObject('#__mail_templates', $mail, ['template_id', 'language']);
$protectedState = static function () use ($db, $mailKey): array {
    return [
        'mail' => $db->setQuery(
            "SELECT * FROM #__mail_templates WHERE template_id=" . $db->quote($mailKey)
            . " AND language=''"
        )->loadAssoc(),
        'acl' => $db->setQuery(
            "SELECT id,name,rules FROM #__assets WHERE name='com_jlms' OR name LIKE 'com_jlms.%' ORDER BY id"
        )->loadAssocList(),
        'certificates' => $db->setQuery('SELECT * FROM #__jlms_certificates ORDER BY id')->loadAssocList(),
        'documents' => $db->setQuery('SELECT * FROM #__jlms_certificate_documents ORDER BY id')->loadAssocList(),
    ];
};
$protectedBefore = $protectedState();
$expect($protectedBefore['mail']['subject'] === $mail->subject, 'custom native mail fixture exists');
$expect(count($protectedBefore['acl']) > 0, 'native ACL fixture exists');
$expect(count($protectedBefore['documents']) > 0, 'issued certificate document fixture exists');

try {
    $package = InstallerHelper::unpack($zip, true);
    try {
        $installer = new Installer();
        $installer->setDatabase($db);
        $expect($installer->install($package['extractdir']), 'native mixed-state package upgrade');
    } finally {
        InstallerHelper::cleanupInstall('', $package['extractdir']);
    }
    $after = $rows();
    foreach ($providers as $key) {
        $expect((int) $after[$key]->enabled === (int) $before[$key]->enabled, 'enabled retained: ' . $key);
        $expect(
            json_decode($after[$key]->params, true, 32, JSON_THROW_ON_ERROR)
            === json_decode($before[$key]->params, true, 32, JSON_THROW_ON_ERROR),
            'parameters retained: ' . $key
        );
    }
    $expect($snapshot() === $history, 'video source references and progress retained');
    $expect(hash_file('sha256', $override) === $overrideDigest, 'template override retained');
    $expect($resolver->resolve($reference) === $secret, 'external secret retained');
    $expect(
        $protectedState() === $protectedBefore,
        'EDGE-14: upgrade retains custom mail content, ACL rules and issued document identifiers/snapshots'
    );

    // End-of-suite destructive check: uninstall only the disposable package.
    // No real provider credentials are configured; manifests have no provider
    // uninstall callbacks, and the extension removal must preserve learning data.
    $packageId = (int) $db->setQuery(
        "SELECT extension_id FROM #__extensions WHERE type='package' AND element='pkg_jlms'"
    )->loadResult();
    $expect($packageId > 0, 'native package extension exists');
    $packageChildren = static fn (int $id): array => $db->setQuery(
        'SELECT type,element,folder,client_id FROM #__extensions WHERE package_id=' . $id
        . ' ORDER BY type,element,folder,client_id'
    )->loadAssocList();
    $childrenBefore = $packageChildren($packageId);
    $manifestPath = JPATH_MANIFESTS . '/packages/pkg_jlms.xml';
    $packageManifest = simplexml_load_file($manifestPath);
    $expect(
        $packageManifest !== false && count($childrenBefore) === count($packageManifest->files->children())
        && count($childrenBefore) === 12,
        'all native package children registered'
    );
    $nativeCourseState = static fn (): array => $db->setQuery(
        "SELECT c.id,c.title,c.catid,c.asset_id,c.current_version_id, cat.extension,cat.parent_id,cat.access,"
        . "cat.language,ca.name AS category_asset,ca.rules AS category_rules,"
        . "a.name AS course_asset,a.rules AS course_rules FROM #__jlms_courses c"
        . " INNER JOIN #__categories cat ON cat.id=c.catid INNER JOIN #__assets ca ON ca.id=cat.asset_id"
        . " LEFT JOIN #__assets a ON a.id=c.asset_id WHERE cat.extension='com_jlms.course' ORDER BY c.id"
    )->loadAssocList();
    $nativeCourses = $nativeCourseState();
    $expect($nativeCourses !== [], 'JOO-03: course with native category and category ACL exists');
    $schemaVersion = static fn (): string => (string) $db->setQuery(
        "SELECT s.version_id FROM #__schemas s INNER JOIN #__extensions e ON e.extension_id=s.extension_id"
        . " WHERE e.type='component' AND e.element='com_jlms'"
    )->loadResult();
    $schemaBefore = $schemaVersion();
    $expect($schemaBefore !== '', 'JOO-03: native schema marker exists');
    $remover = new Installer();
    $remover->setDatabase($db);
    $educationalState = static function () use ($db): array {
        return [
            'courses' => $db->setQuery('SELECT * FROM #__jlms_courses ORDER BY id')->loadAssocList(),
            'versions' => $db->setQuery('SELECT * FROM #__jlms_course_versions ORDER BY id')->loadAssocList(),
            'enrollments' => $db->setQuery('SELECT * FROM #__jlms_enrollments ORDER BY id')->loadAssocList(),
            'progress' => $db->setQuery(
                'SELECT * FROM #__jlms_lesson_progress ORDER BY enrollment_id,lesson_id'
            )->loadAssocList(),
            'attempts' => $db->setQuery('SELECT * FROM #__jlms_attempts ORDER BY id')->loadAssocList(),
            'answers' => $db->setQuery(
                'SELECT * FROM #__jlms_attempt_answers ORDER BY attempt_question_id'
            )->loadAssocList(),
            'certificates' => $db->setQuery('SELECT * FROM #__jlms_certificates ORDER BY id')->loadAssocList(),
            'documents' => $db->setQuery('SELECT * FROM #__jlms_certificate_documents ORDER BY id')->loadAssocList(),
        ];
    };
    $learningBeforeRemoval = $educationalState();
    $fileManifest = json_decode(
        file_get_contents(dirname($root) . '/aut04-pdf-file-manifest.json'),
        true,
        32,
        JSON_THROW_ON_ERROR
    );
    $key = $fileManifest['key'];
    $logo = $fileManifest['logo_path'];
    $expect(
        preg_match('~\Acertificates/[a-f0-9]{64}\.php\z~D', $key) === 1
        && preg_match('~\Amedia/com_jlms/certificate-resources/logos/[a-f0-9]{64}\.png\z~D', $logo) === 1,
        'JOO-03: managed runtime paths from a real ready certificate'
    );
    $private = $root . '/media/com_jlms/private';
    $runtimePaths = [
        $private . '/' . $key,
        $private . '/.htaccess',
        $private . '/index.php',
        $private . '/certificates/index.php',
        $root . '/' . $logo,
    ];
    $mediaState = static function () use ($runtimePaths, $expect): array {
        clearstatcache();
        $result = [];
        foreach ($runtimePaths as $path) {
            $expect(is_file($path) && !is_link($path), 'JOO-03: guarded runtime file retained');
            $result[] = [hash_file('sha256', $path), fileperms($path) & 0777];
        }
        return $result;
    };
    $mediaBefore = $mediaState();
    $expect(
        $mediaBefore[0][0] === $fileManifest['on_disk_sha256']
        && $mediaBefore[4][0] === $fileManifest['logo_sha256'],
        'JOO-03: real PDF and historical PNG checksums match current certificate'
    );
    $expect(count($learningBeforeRemoval['enrollments']) > 0, 'JOO-03: enrollment fixture exists');
    $expect(count($learningBeforeRemoval['attempts']) > 0, 'JOO-03: quiz fixture exists');
    $app->getMessageQueue(true);
    $removed = $remover->uninstall('package', $packageId);
    // Joomla's native adapter can return integer success rather than bool.
    $uninstallMessages = $app->getMessageQueue(true);
    $expect(
        $removed === true || $removed === 1,
        'native package uninstall: ' . json_encode($uninstallMessages, JSON_THROW_ON_ERROR)
    );
    foreach ($uninstallMessages as $message) {
        $expect(
            !in_array($message['type'], ['warning', 'error'], true),
            'clean native removal: ' . $message['message']
        );
    }
    $remainingPackage = (int) $db->setQuery(
        "SELECT COUNT(*) FROM #__extensions WHERE type='package' AND element='pkg_jlms'"
    )->loadResult();
    $expect($remainingPackage === 0, 'package extension removed');
    foreach ($childrenBefore as $child) {
        $remaining = (int) $db->setQuery(
            "SELECT COUNT(*) FROM #__extensions WHERE type=" . $db->quote($child['type'])
            . " AND element=" . $db->quote($child['element']) . " AND folder=" . $db->quote($child['folder'])
            . " AND client_id=" . (int) $child['client_id']
        )->loadResult();
        $expect($remaining === 0, 'native child removed: ' . $child['element']);
    }
    clearstatcache();
    $expect(!is_file($manifestPath), 'package manifest removed');
    $expect(
        !is_dir(JPATH_ADMINISTRATOR . '/components/com_jlms') && !is_dir(JPATH_SITE . '/components/com_jlms'),
        'both component directories removed'
    );
    $expect($schemaVersion() === '', 'JOO-03: old native schema marker removed');
    $expect(
        !is_dir($root . '/media/com_jlms/css') && !is_dir($root . '/media/com_jlms/js')
        && !is_file($root . '/media/com_jlms/joomla.asset.json'),
        'JOO-03: only shipped component media removed'
    );
    $expect($mediaState() === $mediaBefore, 'JOO-03: uninstall preserves guarded PDF, PNG and guard bytes/modes');
    $expect($nativeCourseState() === $nativeCourses, 'JOO-03: native course/category IDs and ACL retained');
    $expect($protectedState()['acl'] === $protectedBefore['acl'], 'JOO-03: native ACL subtree retained');
    $expect($rows() === [], 'four providers removed with package');
    $expect($snapshot() === $history, 'uninstall retains video references and progress');
    $expect($educationalState() === $learningBeforeRemoval, 'JOO-03: uninstall retains educational records');
    $expect(hash_file('sha256', $override) === $overrideDigest, 'uninstall retains template override');
    $expect($resolver->resolve($reference) === $secret, 'uninstall retains external environment secret');

    $package = InstallerHelper::unpack($zip, true);
    try {
        $reinstaller = new Installer();
        $reinstaller->setDatabase($db);
        $reinstalled = $reinstaller->install($package['extractdir']);
        $expect(
            $reinstalled,
            'native reinstall of the same ZIP: ' . json_encode($app->getMessageQueue(true), JSON_THROW_ON_ERROR)
        );
    } finally {
        InstallerHelper::cleanupInstall('', $package['extractdir']);
    }
    $newPackageId = (int) $db->setQuery(
        "SELECT extension_id FROM #__extensions WHERE type='package' AND element='pkg_jlms'"
    )->loadResult();
    $expect(
        $newPackageId > 0 && $packageChildren($newPackageId) === $childrenBefore,
        'all native children reinstalled'
    );
    $expect(
        is_file($manifestPath) && is_file(JPATH_ADMINISTRATOR . '/components/com_jlms/jlms.xml'),
        'package and component manifests restored'
    );
    $expect($mediaState() === $mediaBefore, 'JOO-03: reinstall preserves guarded PDF, PNG and guard bytes/modes');
    $expect($schemaVersion() === $schemaBefore, 'JOO-03: same native schema version registered after reinstall');
    $expect($nativeCourseState() === $nativeCourses, 'JOO-03: original course/category/ACL relationship remains');
    $expect($protectedState()['acl'] === $protectedBefore['acl'], 'JOO-03: native ACL subtree unchanged by reinstall');
    $expect($snapshot() === $history, 'JOO-03: reinstall retains video references and progress');
    $expect($educationalState() === $learningBeforeRemoval, 'JOO-03: reinstall retains educational records');
} finally {
    putenv($secretName);
    if (is_file($override)) {
        unlink($override);
    }
}
echo json_encode([
    'pbase04_lifecycle_checks' => $checks,
    'status' => 'passed',
    'scope' => 'disposable Joomla, native package lifecycle, external secret fixture; no live provider acceptance',
], JSON_THROW_ON_ERROR) . PHP_EOL;
