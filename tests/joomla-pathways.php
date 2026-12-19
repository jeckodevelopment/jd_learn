<?php

declare(strict_types=1);

/* Native pathway authoring, visibility and aggregate-progress integration test. */

$root = realpath($argv[1] ?? '');
$retained = ($argv[2] ?? '') === 'retained';
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site required.');
}
$_SERVER += ['HTTP_HOST' => 'localhost','SERVER_NAME' => 'localhost','SERVER_PORT' => '80','REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/administrator/index.php?option=com_jlms','SCRIPT_NAME' => '/administrator/index.php',
    'PHP_SELF' => '/administrator/index.php','SCRIPT_FILENAME' => $root . '/administrator/index.php'];

require_once __DIR__ . '/helpers/joomla-pathways.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-pathways.bootstrap-defines-02.php';

use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;

$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
// Native field plugins require an application language in a CLI fixture.
$app->loadLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)
    ->createLanguage('en-GB', false));
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$operatorId = (int)$db->setQuery("SELECT id FROM #__users WHERE username='cioperator'")->loadResult();
if (!$operatorId) {
    throw new RuntimeException('CI operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($operatorId));
$app->getSession()->set('user', $app->getIdentity());
$component = $app->bootComponent('com_jlms');
$service = $component->getPathwayService();
$fixture = dirname($root) . '/pathways-fixture.json';
$check = static function (bool $ok, string $message): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
};

// CORE-13: real Joomla router segment decoding is identical across the
// registered editorial views, even for historical aliases and invalid IDs.
$routerClass = new ReflectionClass(\Jlms\Component\Jlms\Site\Service\Router::class);
$router = $routerClass->newInstanceWithoutConstructor();
$routeMethods = [
    'getCourseId', 'getCategoryId', 'getPathwayId', 'getTeacherId',
    'getTeachereditId', 'getClassroomId', 'getQuizId',
];
$validRoutes = ['24', '00024', '24:published-course', '24-old-alias'];
$invalidRoutes = ['', '0', '000', '-24', '24:', '24-', '24/other', '24?extra=1',
    '24#fragment', '999999999999999999999999999999999'];
foreach ($routeMethods as $routeMethod) {
    foreach ($validRoutes as $routeSegment) {
        $check($router->$routeMethod($routeSegment, []) === 24, 'CORE-13: valid editorial route');
    }
    foreach ($invalidRoutes as $routeSegment) {
        $check($router->$routeMethod($routeSegment, []) === 0, 'CORE-13: malformed editorial route rejected');
    }
}

$lifecycleSnapshotFile = dirname($root) . '/pathway-lifecycle-snapshot.json';
$readLifecycleSnapshot = static function (int $pathId, int $courseId) use ($db): array {
    return [
        'pathway' => $db->setQuery(('SELECT id,title,description,state,access,language,catid FROM '
            . '#__jlms_pathways WHERE id=') . (int)$pathId)->loadAssoc(),
        'course_links' => $db->setQuery('SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id=' .
                    (int)$pathId . ' ORDER BY ordering')
            ->loadAssocList(),
    ];
};


if (($argv[2] ?? '') === 'acl-state') {
    $acl = json_decode((string)file_get_contents(dirname($root)
        . '/pathway-acl-fixture.json'), true, 16, JSON_THROW_ON_ERROR);
    $states = [];
    foreach (['allowed','denied'] as $key) {
        $states[$key] = (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . (int)$acl[$key])
            ->loadResult();
    }
    echo json_encode($states, JSON_THROW_ON_ERROR) . PHP_EOL;
    return;
}
if (($argv[2] ?? '') === 'history-http-state') {
    $data = json_decode((string) file_get_contents($fixture), true, 16, JSON_THROW_ON_ERROR);
    $historyField = (int) $data['history_field'];
    $historyPathway = (int) $data['history_pathway'];
    $historyItem = (string) $historyPathway;
    $fieldsQuery = $db->createQuery()->select('value')->from('#__fields_values')
        ->where('field_id = :field')->where('item_id = :item')->order('value')
        ->bind(':field', $historyField, \Joomla\Database\ParameterType::INTEGER)->bind(':item', $historyItem);
    $programmeQuery = $db->createQuery()->select('course_id, ordering')->from('#__jlms_pathway_courses')
        ->where('pathway_id = :pathway')->order('ordering, course_id')
        ->bind(':pathway', $historyPathway, \Joomla\Database\ParameterType::INTEGER);
    echo json_encode([
        'field' => $db->setQuery($fieldsQuery)->loadColumn(),
        'programme' => array_map(
            static fn (array $row): array => [(int) $row['course_id'], (int) $row['ordering']],
            $db->setQuery($programmeQuery)->loadAssocList()
        ),
    ], JSON_THROW_ON_ERROR) . PHP_EOL;
    return;
}
if ($retained) {
    $data = json_decode((string)file_get_contents($fixture), true, 16, JSON_THROW_ON_ERROR);
    $path = $db->setQuery('SELECT id FROM #__jlms_pathways WHERE id=' . (int)$data['pathway'])->loadResult();
    $check((int)$path === (int)$data['pathway'], 'pathway record retained through package update');

    $snapshot = json_decode((string)file_get_contents($lifecycleSnapshotFile), true, 16, JSON_THROW_ON_ERROR);
    $check(
        $readLifecycleSnapshot((int)$data['pathway'], (int)$data['course']) === $snapshot,
        'LCM-05 persisted pathway state, access metadata and ordered associations survive package upgrade'
    );

    $rows = $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . (int)$path
        . ' ORDER BY ordering')->loadColumn();
    $check(
        array_map('intval', $rows) === [(int)$data['course'],(int)$data['hidden_course']],
        'ordered course associations retained through package update'
    );
    $student = new Joomla\CMS\User\User((int)$data['student']);
    $detail = $service->detail($student, 'en-GB', (int)$path);
    $check(
        count($detail['courses']) === 2 && $detail['courses'][0]['id'] === (int)$data['course']
        && $detail['courses'][1]['id'] === null && $detail['courses'][1]['title'] === '',
        'public pathway service preserves visible course and anonymous hidden placeholder after update'
    );
    echo json_encode(['pathway_retention_checks' => 4,'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
    return;
}

$categoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
$categoryModel->setState('category.extension', 'com_jlms.pathway');
$categoryModel->setState('category.component', 'com_jlms');
$categoryModel->setState('category.section', 'pathway');
$check($categoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.pathway',
    'title' => 'CI pathway parent branch', 'alias' => 'ci-pathway-parent-branch',
    'published' => 1, 'language' => '*', 'access' => 1,
]), 'CORE-01: pathway parent category fixture');
$pathwayParentCategory = (int) $categoryModel->getState('category.id');
$category = ['id' => 0,'parent_id' => $pathwayParentCategory,'extension' => 'com_jlms.pathway','title'
    => 'CI pathway category','alias' => 'ci-pathway-category',
    'published' => 1,'language' => '*','access' => 1,'description' => ''];
if (!$categoryModel->save($category)) {
    throw new RuntimeException('Native pathway category creation failed: ' . $categoryModel->getError());
}
$categoryId = (int)$categoryModel->getState('category.id');
$courseId = (int)$db->setQuery("SELECT id FROM #__jlms_courses WHERE alias='publication-test'")->loadResult();
if (!$courseId) {
    throw new RuntimeException('Published catalog course fixture missing.');
}
$pathModel = $component->getMVCFactory()->createModel('Pathway', 'Administrator', ['ignore_request' => true]);
$pathTable = $pathModel->getTable('Pathway');
$pathForm = $pathModel->getForm([], false);
$check(
    $pathTable instanceof \Joomla\CMS\Tag\TaggableTableInterface
    && $pathTable->getTypeAlias() === 'com_jlms.pathway',
    'CORE-09: pathway uses Joomla native taggable table'
);
$check($pathForm && $pathForm->getField('tags') !== false, 'CORE-09: pathway form exposes Joomla tag selector');
$pathTypeMapping = json_decode((string) $db->setQuery(
    "SELECT field_mappings FROM #__content_types WHERE type_alias='com_jlms.pathway'"
)->loadResult(), true, 32, JSON_THROW_ON_ERROR);
$check(
    ($pathTypeMapping['common']['core_content_item_id'] ?? '') === 'id'
    && ($pathTypeMapping['common']['core_body'] ?? '') === 'description'
    && ($pathTypeMapping['common']['core_access'] ?? '') === 'access',
    'CORE-09: installer registers pathway UCM mappings for native tag persistence'
);
$pathTagModel = $app->bootComponent('com_tags')->getMVCFactory()
    ->createModel('Tag', 'Administrator', ['ignore_request' => true]);
$check($pathTagModel->save([
    'id' => 0, 'parent_id' => 1, 'title' => 'CI pathway tag', 'alias' => 'ci-pathway-tag',
    'published' => 1, 'access' => 1, 'language' => '*', 'description' => '',
]), 'CORE-09: create pathway native Joomla tag');
$pathTagId = (int) $pathTagModel->getState('tag.id');
$check($pathTagId > 1, 'CORE-09: pathway native tag has an identity');
// SECDEV-03: hostile editorial HTML and protected table columns must not escape
// the native pathway editor's HTML filtering and explicit write allowlist.
$payload = ['id' => 0,'revision' => 1,'title' => 'CI learning pathway','alias' => 'ci-learning-pathway',
    'description' => ('<p>Pathway summary</p><script>alert(1)</script><iframe '
        . 'src="https://example.invalid"></iframe><a '
        . 'href="javascript:alert(2)" onclick="alert(3)">read</a>'),
    'catid' => $categoryId,'access' => 1,'language' => '*','state' => 1,
    'courses' => [['course_id' => $courseId,'ordering' => 10]], 'tags' => [$pathTagId],
    'params_json' => '{"injected":true}','created_by' => 999999,'checked_out' => 999999];
// CORE-01/04: a published child of a trashed ancestor must not allow
// new pathway creation or allocation of native ACL assets.
$check($categoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.pathway',
    'title' => 'CI pathway trashed parent', 'alias' => 'ci-pathway-trashed-parent',
    'published' => 1, 'language' => '*', 'access' => 1, 'description' => '',
]), 'CORE-01: pathway nested parent fixture created');
$trashedPathwayParent = (int)$categoryModel->getState('category.id');
$check($categoryModel->save([
    'id' => 0, 'parent_id' => $trashedPathwayParent, 'extension' => 'com_jlms.pathway',
    'title' => 'CI pathway nested child', 'alias' => 'ci-pathway-nested-child',
    'published' => 1, 'language' => '*', 'access' => 1, 'description' => '',
]), 'CORE-01: pathway nested child fixture created');
$trashedPathwayChild = (int)$categoryModel->getState('category.id');
$db->setQuery('UPDATE #__categories SET published=-2 WHERE id=' . $trashedPathwayParent)->execute();
$check(!$pathModel->save(array_replace($payload, [
    'catid' => $trashedPathwayChild,
    'alias' => 'ci-invalid-ancestor-pathway',
])), 'CORE-01/04: reject pathway with trashed ancestor before asset reservation');
$check(
    (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_pathways WHERE alias='ci-invalid-ancestor-pathway'")
        ->loadResult() === 0,
    'CORE-01/04: rejected pathway leaves no partial record'
);
$check((bool)$pathModel->save($payload), 'native pathway model saves pathway and course order: ' . $pathModel
    ->getError());
$pathwayId = (int)$db->setQuery("SELECT id FROM #__jlms_pathways WHERE alias='ci-learning-pathway'")->loadResult();
$pathwayDetail = $service->detail($app->getIdentity(), 'en-GB', $pathwayId);
$preparedPathwayEvents = [];
$app->getDispatcher()->addListener(
    'onContentPrepare',
    static function (\Joomla\CMS\Event\Content\ContentPrepareEvent $event) use (&$preparedPathwayEvents): void {
        if ($event->getContext() !== 'com_jlms.pathway') {
            return;
        }
        $item = $event->getItem();
        if (!str_contains((string) $item->text, 'CI_PATHWAY_PLUGIN_MARKER')) {
            return;
        }
        $preparedPathwayEvents[] = [
            (int) $item->id,
            $event->getContext(),
            $event->getParams() instanceof \Joomla\Registry\Registry,
            (int) ($item->catid ?? 0),
            (string) ($item->language ?? ''),
        ];
        $item->text = str_replace(
            'CI_PATHWAY_PLUGIN_MARKER',
            '<strong>PREPARED_PATHWAY_MARKER</strong><script>CI_PATHWAY_SCRIPT</script>'
                . '<iframe src="https://example.invalid"></iframe>',
            $item->text
        );
    }
);
$preparedPathwayDescription = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::html(
    'com_jlms.pathway',
    $pathwayId,
    '<p>CI_PATHWAY_PLUGIN_MARKER</p>',
    $pathwayDetail['pathway']
);
$check(
    $preparedPathwayEvents === [[
        $pathwayId,
        'com_jlms.pathway',
        true,
        $categoryId,
        '*',
    ]]
    && str_contains($preparedPathwayDescription, '<strong>PREPARED_PATHWAY_MARKER</strong>')
    && !preg_match('~<(?:script|iframe)\\b|\\bonclick\\s*=|javascript:~i', $preparedPathwayDescription),
    'CORE-11: public pathway descriptions pass through Joomla content plugins and HTML filtering'
);
// CORE-16: pathway custom fields participate in native Content History.
\Joomla\CMS\Plugin\PluginHelper::importPlugin('system', 'fields');
$pathwayHistoryFieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
$pathwayHistoryFieldName = 'pathway-history-reference';
$check($pathwayHistoryFieldModel->save([
    'id' => 0, 'context' => 'com_jlms.pathway', 'title' => 'Pathway history reference',
    'name' => $pathwayHistoryFieldName, 'type' => 'text', 'state' => 1, 'access' => 1,
    'language' => '*', 'group_id' => 0, 'default_value' => '', 'description' => '',
    'params' => [], 'fieldparams' => ['filter' => 'string'],
]), 'CORE-16: native pathway custom-field fixture is created');
$pathwayHistoryFieldId = (int) $pathwayHistoryFieldModel->getState('field.id');
$pathwayRepeatableFieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
$pathwayRepeatableFieldName = 'pathway-history-options';
$check($pathwayRepeatableFieldModel->save([
    'id' => 0, 'context' => 'com_jlms.pathway', 'title' => 'Pathway history options',
    'name' => $pathwayRepeatableFieldName, 'type' => 'list', 'state' => 1, 'access' => 1,
    'language' => '*', 'group_id' => 0, 'required' => 0, 'default_value' => '',
    'description' => '', 'note' => '', 'ordering' => 0, 'params' => [],
    'fieldparams' => [
        'multiple' => '1',
        'options' => [
            ['name' => 'First option', 'value' => 'PATHWAY_OPTION_A'],
            ['name' => 'Second option', 'value' => 'PATHWAY_OPTION_B'],
            ['name' => 'Changed option', 'value' => 'PATHWAY_OPTION_CHANGED'],
        ],
    ],
]), 'CORE-10: Joomla creates a repeatable field in the pathway context');
$pathwayRepeatableFieldId = (int) $pathwayRepeatableFieldModel->getState('field.id');
$readPathwayRepeatableValues = static fn (): array => $db->setQuery($db->createQuery()->select('value')
    ->from('#__fields_values')->where('field_id = ' . $pathwayRepeatableFieldId)
    ->where('item_id = ' . $db->quote((string) $pathwayId))->order('value'))->loadColumn();
$readPathwayHistoryField = static fn(): string => (string) $db->setQuery(
    'SELECT value FROM #__fields_values WHERE field_id=' . $pathwayHistoryFieldId
        . ' AND item_id=' . $db->quote((string) $pathwayId)
)->loadResult();
$pathwayRevision = (int) $db->setQuery(
    'SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId
)->loadResult();
$validatedFields = \Jlms\Component\Jlms\Administrator\Application\EditorialFieldValidation::submitted(
    'com_jlms.pathway',
    (object) ['id' => $pathwayId, 'catid' => $categoryId, 'language' => '*'],
    $app->getIdentity(),
    [
        $pathwayHistoryFieldName => 'PATHWAY_FIELD_ORIGINAL',
        $pathwayRepeatableFieldName => ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B'],
    ],
    true
);
$check(
    ($validatedFields[$pathwayHistoryFieldName] ?? null) === 'PATHWAY_FIELD_ORIGINAL'
    && ($validatedFields[$pathwayRepeatableFieldName] ?? null) === ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B'],
    'DAT-01: native validation preserves valid scalar and multiple pathway values'
);
$savedPathwayHistory = $pathModel->save([
    'id' => $pathwayId, 'revision' => $pathwayRevision, 'com_fields' => [
        $pathwayHistoryFieldName => 'PATHWAY_FIELD_ORIGINAL',
        $pathwayRepeatableFieldName => ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B'],
    ],
]);
$check(
    (bool) $savedPathwayHistory,
    'CORE-16: pathway custom-field value is saved into the editorial history: ' . $pathModel->getError()
);
$historyId = (int) $db->setQuery(
    $db->createQuery()->select('version_id')->from('#__history')
        ->where('item_id=' . $db->quote('com_jlms.pathway.' . $pathwayId))
        ->order('version_id DESC')
)->loadResult();
$check($historyId > 0, 'CORE-16: pathway save records native Joomla content history');
$historyData = json_decode(
    (string) $db->setQuery(
        $db->createQuery()->select('version_data')->from('#__history')
            ->where('version_id=' . $historyId)
    )->loadResult(),
    true,
    64,
    JSON_THROW_ON_ERROR
);
$check(
    isset($historyData['courses'][0]['course_id']) && isset($historyData['tags'])
        && ($historyData['com_fields']['pathway-history-reference'] ?? null) === 'PATHWAY_FIELD_ORIGINAL',
    'CORE-16: native history snapshot includes ordered relations and tags'
);
$check(
    ($historyData['com_fields'][$pathwayRepeatableFieldName] ?? null)
        === ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B'],
    'CORE-10: pathway Content History preserves all values of a repeatable field'
);
$check(
    (bool) $pathModel->save([
        'id' => $pathwayId,
        'revision' => (int) $db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult(),
        'title' => 'CI learning pathway changed',
        'description' => '<p>Changed description</p>',
        'catid' => $categoryId,
        'access' => 1,
        'language' => '*',
        'state' => 1,
        'courses' => [],
        'tags' => [],
        'com_fields' => [
            'pathway-history-reference' => 'PATHWAY_FIELD_CHANGED',
            $pathwayRepeatableFieldName => ['PATHWAY_OPTION_CHANGED'],
        ],
    ]),
    'CORE-16: pathway edit creates a later history revision'
);
$check(
    $readPathwayHistoryField() === 'PATHWAY_FIELD_CHANGED',
    'CORE-16: pathway edit persists the changed custom-field value before restore'
);
$pathwayCourseStateBeforeHistoryRestore = $db->setQuery(
    'SELECT state,current_version_id FROM #__jlms_courses WHERE id=' . $courseId
)->loadAssoc();
$check(
    (bool) $pathModel->loadHistory($historyId),
    'CORE-16: pathway history can be restored'
);
$restored = $db->setQuery(
    'SELECT title,description FROM #__jlms_pathways WHERE id=' . $pathwayId
)->loadObject();
$restoredCourses = $db->setQuery(
    'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
        . $pathwayId . ' ORDER BY ordering,course_id'
)->loadAssocList();
$check(
    $pathwayCourseStateBeforeHistoryRestore === $db->setQuery(
        'SELECT state,current_version_id FROM #__jlms_courses WHERE id=' . $courseId
    )->loadAssoc(),
    'CORE-16: pathway restore leaves the linked course state and assigned version unchanged'
);
$check(
    $restored && $restored->title === 'CI learning pathway'
        && str_contains($restored->description, 'Pathway summary')
        && count($restoredCourses) === 1 && (int) $restoredCourses[0]['course_id'] === $courseId,
    'CORE-16: restore reinstates pathway fields and ordered course relations'
);
$restoredTags = $db->setQuery(
    $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias=' . $db->quote('com_jlms.pathway'))
        ->where('content_item_id=' . $pathwayId)
)->loadColumn();
$check(
    $readPathwayHistoryField() === 'PATHWAY_FIELD_ORIGINAL',
    'CORE-16: restore reinstates pathway custom-field values'
);
$check(
    $readPathwayRepeatableValues() === ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B'],
    'CORE-10: pathway Content History restores the complete repeatable field value set'
);
$check(
    in_array((string) $pathTagId, $restoredTags, true)
        || in_array((int) $pathTagId, $restoredTags, true),
    'CORE-16: restore reinstates native pathway tags'
);
$historyCheckoutUserId = (int) $db->setQuery(
    'SELECT id FROM #__users WHERE id <> ' . (int) $app->getIdentity()->id . ' ORDER BY id LIMIT 1'
)->loadResult();
$historyBeforeDeniedCheckout = $db->setQuery(
    'SELECT title,description,state,revision,checked_out FROM #__jlms_pathways WHERE id=' . $pathwayId
)->loadAssoc();
$historyCoursesBeforeDeniedCheckout = $db->setQuery(
    'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
        . $pathwayId . ' ORDER BY ordering,course_id'
)->loadAssocList();
$historyTagsBeforeDeniedCheckout = $db->setQuery(
    $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias=' . $db->quote('com_jlms.pathway'))
        ->where('content_item_id=' . $pathwayId)->order('tag_id')
)->loadColumn();
$db->setQuery(
    'UPDATE #__jlms_pathways SET checked_out=' . $historyCheckoutUserId . ' WHERE id=' . $pathwayId
)->execute();
try {
    $deniedHistoryRestore = $pathModel->loadHistory($historyId);
} finally {
    $db->setQuery('UPDATE #__jlms_pathways SET checked_out=NULL WHERE id=' . $pathwayId)->execute();
}
$historyAfterDeniedCheckout = $db->setQuery(
    'SELECT title,description,state,revision,checked_out FROM #__jlms_pathways WHERE id=' . $pathwayId
)->loadAssoc();
$check(
    $historyCheckoutUserId > 0 && !$deniedHistoryRestore
        && $historyBeforeDeniedCheckout === $historyAfterDeniedCheckout
        && $historyCoursesBeforeDeniedCheckout === $db->setQuery(
            'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
                . $pathwayId . ' ORDER BY ordering,course_id'
        )->loadAssocList()
        && $historyTagsBeforeDeniedCheckout === $db->setQuery(
            $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
                ->where('type_alias=' . $db->quote('com_jlms.pathway'))
                ->where('content_item_id=' . $pathwayId)->order('tag_id')
        )->loadColumn(),
    'CORE-16: pathway history restore is denied during another editor checkout without changing snapshot data'
);
// Keep the legacy lifecycle fixture's original revision baseline after the
// isolated history round-trip above.
$db->setQuery('UPDATE #__jlms_pathways SET revision=1 WHERE id=' . $pathwayId)->execute();

$securityRow = $db->setQuery(('SELECT description,params_json,created_by,checked_out FROM '
    . '#__jlms_pathways WHERE id=') . (int)$pathwayId)->loadObject();
$check(
    $securityRow && str_contains((string)$securityRow->description, '<p>Pathway summary</p>')
    && !preg_match('~<(?:script|iframe)\\b|\\bonclick\\s*=|javascript:~i', (string)$securityRow->description),
    'SECDEV-03: pathway description filters executable markup and URL handlers'
);
$check(
    !str_contains((string)$securityRow->params_json, 'injected')
    && (int)$securityRow->created_by === (int)$app->getIdentity()->id
    && (int)$securityRow->checked_out !== 999999,
    'SECDEV-03: pathway ignores raw params, author identity and checkout fields'
);
// SECDEV-03: malformed types must fail without changing persisted authoring
// fields, checkout, revision or the existing course association.
$beforeInvalid = $db->setQuery('SELECT revision,params_json,description FROM #__jlms_pathways WHERE id='
    . (int)$pathwayId)->loadAssoc();
foreach (
    [
    ['cover_image' => ['images/cover.png']],
    ['cover_alt' => ['hostile']],
    ['cover_alt' => new \stdClass()],
    ['cover_alt' => "\xC3\x28"],
    ] as $invalidArtwork
) {
    $check(
        !$pathModel->save(['id' => $pathwayId,'revision' => 1] + $invalidArtwork),
        'SECDEV-03: pathway refuses malformed artwork input'
    );
    $check(
        $db->setQuery('SELECT revision,params_json,description FROM #__jlms_pathways WHERE id='
            . (int)$pathwayId)->loadAssoc() === $beforeInvalid,
        'SECDEV-03: invalid artwork leaves persisted pathway metadata and revision unchanged'
    );
}
$stored = $db->setQuery('SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
    . (int)$pathwayId)->loadObject();
$check($pathwayId > 0 && (int)$stored->course_id === $courseId && (int)$stored
    ->ordering === 0, 'native authoring normalizes and persists ordering');
$pathTagIds = static function () use ($db, $pathwayId): array {
    $q = $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias = ' . $db->quote('com_jlms.pathway'))
        ->where('content_item_id = ' . $pathwayId);
    return array_map('intval', $db->setQuery($q)->loadColumn());
};
$check($pathTagIds() === [$pathTagId], 'CORE-09: Joomla persists pathway tag association');
$loadedPathway = $pathModel->getItem($pathwayId);
$check(
    $loadedPathway->tags instanceof \Joomla\CMS\Helper\TagsHelper,
    'CORE-09: pathway editor rehydrates native tag field'
);
// SECDEV-03: submitted association IDs are literal integer identifiers,
// never SQL syntax; rejected updates may not modify the existing links.
$beforeAssociationInjection = $db->setQuery(
    'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id=' . (int)$pathwayId . ' ORDER BY ordering'
)->loadAssocList();
foreach (["1 OR 1=1 --", "1; DROP TABLE courses; --", "1 UNION SELECT 1"] as $sqlLikeCourseId) {
    $check(!$pathModel->save([
        'id' => $pathwayId, 'revision' => 1,
        'courses' => [['course_id' => $sqlLikeCourseId,'ordering' => 0]],
    ]), 'SECDEV-03: reject SQL-like course association identifier');
    $check(
        $db->setQuery(
            'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id=' . (int)$pathwayId
                . ' ORDER BY ordering'
        )->loadAssocList() === $beforeAssociationInjection,
        'SECDEV-03: rejected association input preserves persisted links'
    );
}

$operator = $app->getIdentity();
$student = $component->getLearningService()->start($operator, 'en-GB', $courseId, str_repeat('p', 40));
$detail = $service->detail($operator, 'en-GB', $pathwayId);
$check(
    $detail['progress'] === 0 && $detail['required_courses'] === 1,
    'enrolled course with defined rules permits a zero percent pathway aggregate'
);
$hiddenCourseId = (int)$db->setQuery("SELECT id FROM #__jlms_courses WHERE alias='test-course'")->loadResult();
if (!$hiddenCourseId) {
    throw new RuntimeException('Draft course fixture missing.');
}
$check((bool)$pathModel->save(['id' => $pathwayId,'revision' => 1,'title' => 'CI learning pathway','alias'
    => 'ci-learning-pathway',
    'description' => '<p>Pathway summary</p>','catid' => $categoryId,'access' => 1,'language' => '*','state' => 1,
    'courses' => [['course_id' => $courseId,'ordering' => 10],['course_id' => $hiddenCourseId,'ordering'
        => 20]]]), 'second course association saves');

$pathwayListItems = static function (array $filters) use ($component, $operator): array {
    $list = $component->getMVCFactory()->createModel('Pathways', 'Administrator', ['ignore_request' => true]);
    $list->setCurrentUser($operator);
    $list->setState('filter.pathway_state', $filters['pathway_state'] ?? 'active');
    foreach ($filters as $name => $value) {
        $list->setState('filter.' . $name, $value);
    }
    return $list->getItems();
};
$filteredPathways = array_map(
    static fn($item): int => (int) $item->id,
    $pathwayListItems(['search' => 'CI learning pathway'])
);
$check(in_array($pathwayId, $filteredPathways, true), 'CORE-20: pathway list searches titles');
$stalePathwayList = $component->getMVCFactory()->createModel('Pathways', 'Administrator', ['ignore_request' => true]);
$stalePathwayList->setCurrentUser($operator);
$stalePathwayList->setState('filter.pathway_state', 'active');
$stalePathwayList->setState('filter.search', 'CI learning pathway');
$stalePathwayList->setState('list.limit', 1);
$stalePathwayList->setState('list.start', 100);
$stalePathwayItems = $stalePathwayList->getItems();
$check(
    is_array($stalePathwayItems) && count($stalePathwayItems) === 1
    && (int)$stalePathwayItems[0]->id === $pathwayId
    && (int)$stalePathwayList->getState('list.start') === 0,
    'CORE-20: out-of-range pathway pagination returns the last available row'
);
$stalePathwayList->getPagination();
$check((int)$stalePathwayList->getState('list.start') === 0, 'CORE-20: pathway pagination state matches its items');
$filteredPathways = array_map(
    static fn($item): int => (int) $item->id,
    $pathwayListItems(['search' => (string) $pathwayId])
);
$check(in_array($pathwayId, $filteredPathways, true), 'CORE-20: pathway list searches exact IDs');
$check(
    $pathwayListItems(['search' => 'no pathway with this title']) === [],
    'CORE-20: unmatched pathway search stays empty'
);
$filteredPathways = array_map(
    static fn($item): int => (int) $item->id,
    $pathwayListItems(['category_id' => (string) $categoryId])
);
$check(in_array($pathwayId, $filteredPathways, true), 'CORE-20: pathway list filters by category');
$parentPathways = array_map(
    static fn ($item): int => (int) $item->id,
    $pathwayListItems(['category_id' => (string) $pathwayParentCategory, 'access' => '1'])
);
$check(in_array($pathwayId, $parentPathways, true), 'CORE-01: pathway parent includes descendant pathways');
$check($pathwayListItems(['category_id' => '1']) === [], 'CORE-01: global root cannot match pathways');
$foreignCourseCategory = (int) $db->setQuery(
    'SELECT catid FROM #__jlms_courses WHERE id=' . $courseId
)->loadResult();
$check(
    $pathwayListItems(['category_id' => (string) $foreignCourseCategory]) === [],
    'CORE-01: course category cannot select pathways'
);
$check($pathwayListItems(['category_id' => ['1', '2']]) === [], 'CORE-01: array category is rejected');
$check($categoryId !== 1, 'CORE-20: fixture separates category ID from viewing level');
$combinedPathways = array_map(
    static fn($item): int => (int) $item->id,
    $pathwayListItems(['category_id' => (string) $categoryId, 'access' => '1'])
);
$check(in_array($pathwayId, $combinedPathways, true), 'CORE-20: combined filters bind independent values');
$check(
    $pathwayListItems(['category_id' => '99999999', 'access' => '1', 'search' => (string) $pathwayId]) === [],
    'CORE-20: access filter cannot overwrite a mismatched category filter'
);
$check($pathwayListItems(['search' => 'CI%learning pathway']) === [], 'CORE-20: pathway wildcard is literal');
$check($pathwayListItems(['search' => 'CI_learning pathway']) === [], 'CORE-20: pathway underscore is literal');
$check($pathwayListItems(['search' => str_repeat('a', 201)]) === [], 'CORE-20: overlong search is rejected');
$detail = $service->detail($operator, 'en-GB', $pathwayId);
$check(
    count($detail['courses']) === 2 && $detail['courses'][0]['id'] === $courseId,
    'visible course is first in its authored order'
);
$check(
    $detail['courses'][1]['id'] === null && $detail['courses'][1]['title'] === '',
    'draft course becomes an unidentified placeholder'
);

// LCM-05: a published course with disabled delivery remains catalog-visible but
// must not be presented as a usable classroom inside a learning pathway.
$initialDelivery = (int)$db->setQuery('SELECT delivery_enabled FROM #__jlms_courses WHERE id=' . (int)$courseId)
    ->loadResult();
$initialEnrollments = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id='
    . (int)$courseId)->loadResult();
try {
    $db->setQuery('UPDATE #__jlms_courses SET delivery_enabled=0 WHERE id=' . (int)$courseId)->execute();
    $suspendedPathway = $service->detail($operator, 'en-GB', $pathwayId);
    $check(
        (int)$suspendedPathway['courses'][0]['id'] === $courseId
        && $suspendedPathway['courses'][0]['access'] === 'unavailable'
        && $suspendedPathway['courses'][0]['delivery_suspended'] === true
        && $suspendedPathway['courses'][0]['learning_state'] !== 'unavailable',
        'published but delivery-suspended course retains catalog and learning status without promising access'
    );
    $check(
        (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . (int)$courseId)
            ->loadResult() === $initialEnrollments,
        'delivery suspension is read-only for pathway enrollment history'
    );
} finally {
    $db->setQuery('UPDATE #__jlms_courses SET delivery_enabled=' . (int)$initialDelivery . ' WHERE id='
        . (int)$courseId)->execute();
}
$deliveryRestored = $service->detail($operator, 'en-GB', $pathwayId);
$check(
    $deliveryRestored['courses'][0]['access'] === 'available',
    'restored delivery returns pathway course to its previous availability'
);
$check(
    $deliveryRestored['courses'][0]['delivery_suspended'] === false,
    're-enabled delivery clears suspension display state'
);
$check(
    empty($service->detail(new Joomla\CMS\User\User(), 'en-GB', $pathwayId)['courses'][0]['delivery_suspended']),
    'guest without content rights cannot inspect course delivery suspension'
);

$check(
    $detail['progress'] === null && $detail['required_courses'] === 2,
    'unavailable course without evidence suppresses ungrounded aggregate'
);
$guest = new Joomla\CMS\User\User();
$guestDetail = $service->detail($guest, 'en-GB', $pathwayId);
$check(
    count($guestDetail['courses']) === 2 && $guestDetail['courses'][0]['access'] === 'restricted',
    'catalog-visible but content-restricted course is labeled restricted'
);
$check(
    $guestDetail['courses'][1]['id'] === null && $guestDetail['courses'][1]['title'] === '',
    'guest cannot identify the draft course'
);
$check(
    $guestDetail['progress'] === null && $guestDetail['has_unavailable_courses'] === true,
    'guest has no personal percentage while unavailable course contributes zero internally'
);
$before = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE user_id=' . (int)$operator->id
    . ' AND course_id=' . (int)$courseId)->loadResult();
$again = $service->detail($guest, 'en-GB', $pathwayId);
$after = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE user_id=' . (int)$operator->id
    . ' AND course_id=' . (int)$courseId)->loadResult();
$check($before === $after, 'reading a pathway never changes enrollment or access');
// ISC-08: a publicly visible pathway is not an entitlement to its courses.
$pathwayEnrollmentRows = static fn(): array => $db->setQuery(
    'SELECT * FROM #__jlms_enrollments WHERE course_id IN (' . (int) $courseId
        . ',' . (int) $hiddenCourseId . ') ORDER BY id'
)->loadAssocList();
$pathwayBefore = $pathwayEnrollmentRows();
$guestAccess = $service->detail($guest, 'en-GB', $pathwayId);
$pathwayDenied = false;
try {
    $component->getLearningService()->start($guest, 'en-GB', $courseId, bin2hex(random_bytes(16)));
} catch (RuntimeException $error) {
    $pathwayDenied = in_array($error->getCode(), [401, 403, 404], true);
}
$check(
    $guestAccess['courses'][0]['access'] === 'restricted'
    && $pathwayDenied && $pathwayEnrollmentRows() === $pathwayBefore,
    'ISC-08 public pathway never grants enrollment or protected course access'
);
$rejected = ['id' => 0,'revision' => 1,'title' => 'Rejected pathway','alias'
    => 'rejected-ci-pathway','description' => '','catid' => $categoryId,
    'access' => 1,'language' => '*','state' => 1,'courses' => [['course_id' => $courseId,'ordering'
        => 0],['course_id' => $courseId,'ordering' => 1]]];
$check(
    !$pathModel->save($rejected)
        && str_contains((string) $pathModel->getError(), \Joomla\CMS\Language\Text::_(
            'COM_JLMS_PATHWAY_DUPLICATE_COURSE'
        )),
    'duplicate course association is rejected with a specific message'
);
$check(
    !(int)$db->setQuery("SELECT COUNT(*) FROM #__assets WHERE name LIKE 'com_jlms.pathway.tmp.%'")->loadResult(),
    'failed pathway save removes its prepared Joomla asset'
);
$emptyPayload = ['id' => 0,'revision' => 1,'title' => 'Empty CI pathway','alias'
    => 'empty-ci-pathway','description' => '','catid' => $categoryId,
    'access' => 1,'language' => '*','state' => 1,'courses' => ''];
$check((bool)$pathModel->save($emptyPayload), 'empty Joomla subform can create a pathway: ' . $pathModel->getError());
$emptyId = (int)$db->setQuery("SELECT id FROM #__jlms_pathways WHERE alias='empty-ci-pathway'")->loadResult();
// LCM-03: one course may belong to multiple independent pathways. Changes to
// the first pathway must not alter the second pathway or their shared course.
$siblingPayload = ['id' => 0,'revision' => 1,'title' => 'Shared-course CI pathway',
    'alias' => 'shared-course-ci-pathway','description' => '','catid' => $categoryId,
    'access' => 1,'language' => '*','state' => 1,
    'courses' => [['course_id' => $courseId,'ordering' => 0]]];
$check(
    (bool)$pathModel->save($siblingPayload),
    'a second pathway can reference an existing course without transferring ownership'
);
$siblingId = (int)$db->setQuery("SELECT id FROM #__jlms_pathways WHERE alias='shared-course-ci-pathway'")->loadResult();
$check(
    $siblingId > 0 && $siblingId !== $pathwayId && $siblingId !== $emptyId,
    'independent shared-course pathway has its own record'
);
$assertSiblingUnchanged = static function (string $phase) use ($db, $check, $siblingId, $courseId): void {
    $row = $db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . (int)$siblingId)->loadResult();
    $links = $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . (int)$siblingId)
        ->loadColumn();
    $check(
        (int)$row === 1 && array_map('intval', $links) === [$courseId],
        'LCM-03 shared-course pathway stays published and linked after ' . $phase
    );
};
// LCM-05: granular native ACL applies to each selected pathway, not just
// component-level management. Reuse the real delegated Joomla editor group.
// Dedicated pathway survives the other lifecycle fixtures and remains available
// for the later HTTP test (which runs after this CLI integration fixture).
$check($pathModel->save(array_replace($emptyPayload, [
    'title' => 'ACL allowed CI pathway','alias' => 'acl-allowed-ci-pathway'
])), 'LCM-05 dedicated ACL pathway created');
$aclAllowedId = (int)$db->setQuery("SELECT id FROM #__jlms_pathways WHERE alias='acl-allowed-ci-pathway'")
    ->loadResult();
$check($aclAllowedId > 0, 'dedicated ACL pathway persisted');

$delegateGroupModel = $app->bootComponent('com_users')->getMVCFactory()
    ->createModel('Group', 'Administrator', ['ignore_request' => true]);
$check(
    $delegateGroupModel->save(['id' => 0,'parent_id' => 2,'title' => 'CI pathway lifecycle delegate']),
    'dedicated pathway ACL group created'
);
$delegateGroup = (int)$delegateGroupModel->getState('group.id');
$backendGroup = $delegateGroup;
$aclAsset = new \Joomla\CMS\Table\Asset($db);
$grantAsset = static function (string $name, array $actions, int $group, bool $allowed) use ($aclAsset, $check): void {
    $check($aclAsset->loadByName($name), 'LCM-05 Joomla asset exists: ' . $name);
    $rules = json_decode((string)$aclAsset->rules, true) ?: [];
    foreach ($actions as $action) {
        $rules[$action][(string)$group] = $allowed;
    }
    $aclAsset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
    $check($aclAsset->store(), 'LCM-05 ACL fixture rule saved for ' . $name);
};
$grantAsset('root.1', ['core.login.admin'], $backendGroup, true);
$grantAsset('com_jlms', ['core.manage','jlms.pathways.manage'], $backendGroup, true);
$grantAsset('com_jlms.pathway.category.' . $categoryId, ['core.edit','core.edit.state'], $delegateGroup, true);
$grantAsset('com_jlms.pathway.' . $siblingId, ['core.edit.state'], $delegateGroup, false);
$delegateUser = new \Joomla\CMS\User\User();
$delegateData = [
    'name' => 'CI pathway manager', 'username' => 'cipathwaymanager',
    'email' => 'cipathwaymanager@example.invalid',
    'password' => 'CI-Pathway-Only-Password-2026','password2' => 'CI-Pathway-Only-Password-2026',
    'groups' => [2,$delegateGroup],'block' => 0,'activation' => '',
];
$check($delegateUser->bind($delegateData) && $delegateUser->save(), 'dedicated pathway delegate created');
$delegate = new \Joomla\CMS\User\User((int)$delegateUser->id);
$delegate->clearAccessRights();
$check(
    $delegate->authorise('core.edit.state', 'com_jlms.pathway.' . $aclAllowedId)
    && !$delegate->authorise('core.edit.state', 'com_jlms.pathway.' . $siblingId),
    'delegated Joomla ACL grants first pathway and explicitly denies second'
);
$pathModel->setCurrentUser($delegate);
$check(
    !$pathModel->changeStates([$aclAllowedId,$siblingId], 2),
    'delegated mixed selection is rejected atomically on record-level ACL deny'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . (int)$aclAllowedId)->loadResult() === 1,
    'record-specific ACL denial rolls back a prior permitted pathway'
);
$check(
    $pathModel->changeStates([$aclAllowedId], 2),
    'same delegate can archive the individually authorized pathway'
);
$check(
    $pathModel->changeStates([$aclAllowedId], 0) && $pathModel->changeStates([$aclAllowedId], 1),
    'delegate restores and explicitly republishes only the permitted pathway'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . (int)$siblingId)->loadResult() === 1,
    'record-level denial preserves sibling state'
);
$pathModel->setCurrentUser($operator);
file_put_contents(dirname($root) . '/pathway-acl-fixture.json', json_encode([
    'allowed' => $aclAllowedId,'denied' => $siblingId,'user' => (int)$delegate->id,'username' => 'cipathwaymanager',
], JSON_THROW_ON_ERROR));
$assertSiblingUnchanged('authoring');

$emptyDetail = $service->detail($operator, 'en-GB', $emptyId);
$check(
    $emptyDetail['progress'] === null && $emptyDetail['required_courses'] === 0,
    'empty pathway has no completion percentage'
);
// LCM-03: archive hides the public pathway without mutating its course links,
// student enrollments or historical progress; restoring requires explicit publication.
$pathwayCourses = [['course_id' => $courseId,'ordering' => 10],['course_id' => $hiddenCourseId,'ordering' => 20]];
$pathwayBase = ['id' => $pathwayId,'title' => 'CI learning pathway','alias' => 'ci-learning-pathway',
    'description' => '<p>Pathway summary</p>','catid' => $categoryId,'access' => 1,'language' => '*',
    'courses' => $pathwayCourses];
$beforeRelations = $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
    . ' ORDER BY ordering')->loadColumn();
$enrollmentsBeforeArchive = (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id='
    . $courseId)->loadResult();
// LCM-05: a pathway lifecycle change must not mutate its constituent courses.
$courseStatesBefore = $db->setQuery('SELECT id,state FROM #__jlms_courses WHERE id IN (' . $courseId . ','
    . $hiddenCourseId . ') ORDER BY id')->loadAssocList();
$unsafePathway = array_replace($pathwayBase, [
    'description' => ('<p>Safe <strong>pathway</strong> <script>alert(1)</script><iframe '
        . 'src="https://example.invalid"></iframe><a '
        . 'href="javascript:alert(2)" onclick="alert(3)">read</a></p>'),
    'revision' => 2, 'state' => 2,
]);
$check(
    (bool)$pathModel->save($unsafePathway),
    'archiving a published pathway succeeds: ' . $pathModel->getError()
);
$savedPathwayHtml = (string)$db->setQuery('SELECT description FROM #__jlms_pathways WHERE id=' . $pathwayId)
    ->loadResult();
$check(
    str_contains($savedPathwayHtml, '<strong>pathway</strong>')
    && !preg_match('~<(?:script|iframe)\\b|\\bonclick\\s*=|javascript:~i', $savedPathwayHtml),
    'public pathway HTML retains safe formatting and removes scripts, embeds and active URLs'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === 2,
    'archived pathway state is stored'
);
$archiveDenied = false;
try {
    $service->detail($operator, 'en-GB', $pathwayId);
} catch (\RuntimeException $error) {
    $archiveDenied = $error->getCode() === 404;
}
$check($archiveDenied, 'archived pathway cannot be read through the public detail endpoint');
$assertSiblingUnchanged('archive');
$archiveGuestDenied = false;
try {
    $service->detail($guest, 'en-GB', $pathwayId);
} catch (\RuntimeException $error) {
    $archiveGuestDenied = $error->getCode() === 404;
}
$check($archiveGuestDenied, 'archived pathway direct detail also denies anonymous visitors');
$check(
    $db->setQuery('SELECT id,state FROM #__jlms_courses WHERE id IN (' . $courseId . ',' . $hiddenCourseId
        . ') ORDER BY id')->loadAssocList() === $courseStatesBefore,
    'archiving a pathway never changes the states of its constituent courses'
);
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $beforeRelations,
    'archiving preserves pathway course associations'
);
$check(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $courseId)
        ->loadResult() === $enrollmentsBeforeArchive,
    'archiving a pathway does not change course enrollments'
);
$check(
    (bool)$pathModel->save($pathwayBase + ['revision' => 3,'state' => 0]),
    'restoring archived pathway to unpublished succeeds: ' . $pathModel->getError()
);
$draftDenied = false;
try {
    $service->detail($operator, 'en-GB', $pathwayId);
} catch (\RuntimeException $error) {
    $draftDenied = $error->getCode() === 404;
}
$check($draftDenied, 'restoration does not automatically republish a pathway');
$check(
    (bool)$pathModel->save($pathwayBase + ['revision' => 4,'state' => 1]),
    'explicit republication of restored pathway succeeds: ' . $pathModel->getError()
);
$restored = $service->detail($operator, 'en-GB', $pathwayId);
$check(
    count($restored['courses']) === 2 && $restored['courses'][0]['id'] === $courseId,
    'explicit republication restores the same public pathway course ordering'
);
// LCM-03: reversible trash is isolated from course enrolments and the public catalogue.
$check(
    (bool)$pathModel->save($pathwayBase + ['revision' => 5,'state' => -2]),
    'moving a pathway to trash succeeds: ' . $pathModel->getError()
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === -2,
    'trash is represented by the native state'
);
$trashDenied = false;
try {
    $service->detail($operator, 'en-GB', $pathwayId);
} catch (\RuntimeException $error) {
    $trashDenied = $error->getCode() === 404;
}
$check($trashDenied, 'trashed pathway is inaccessible via direct public URL');
$assertSiblingUnchanged('trash');
$trashGuestDenied = false;
try {
    $service->detail($guest, 'en-GB', $pathwayId);
} catch (\RuntimeException $error) {
    $trashGuestDenied = $error->getCode() === 404;
}
$check($trashGuestDenied, 'trashed pathway direct detail also denies anonymous visitors');
$check(
    $db->setQuery('SELECT id,state FROM #__jlms_courses WHERE id IN (' . $courseId . ',' . $hiddenCourseId
        . ') ORDER BY id')->loadAssocList() === $courseStatesBefore,
    'trashing a pathway never changes the states of its constituent courses'
);
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $beforeRelations,
    'trash retains every course association in order'
);
$check(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $courseId)
        ->loadResult() === $enrollmentsBeforeArchive,
    'trash does not alter course enrolments'
);
$check(
    !$pathModel->save($pathwayBase + ['revision' => 6,'state' => 1]),
    'trashed pathway cannot be published directly without draft restoration'
);
$restoreErrorKey = 'COM_JLMS_PATHWAY_RESTORE_UNPUBLISHED_FIRST';
// The disposable Joomla fixture appends the internal error key to the translated model error.
$check(
    str_ends_with((string) $pathModel->getError(), ': ' . $restoreErrorKey . ']'),
    'the editor selects the unpublished-restoration message: ' . $pathModel->getError()
);
$restoreLanguageFile = JPATH_ADMINISTRATOR . '/components/com_jlms/language/en-GB/com_jlms.ini';
$restoreStrings = parse_ini_file($restoreLanguageFile, false, INI_SCANNER_RAW);
$check(
    ($restoreStrings[$restoreErrorKey] ?? '') === 'To restore this pathway from Trash, first set its status to '
        . 'Unpublished and save. You can then change its status separately.',
    'the installed English message explains how to restore a trashed pathway'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === -2,
    'rejected direct publishing leaves trashed record intact'
);
$check(
    (bool)$pathModel->save($pathwayBase + ['revision' => 6,'state' => 0]),
    'restoring from trash to unpublished succeeds'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === 0,
    'restoration does not automatically publish'
);
$check(
    (bool)$pathModel->save($pathwayBase + ['revision' => 7,'state' => 1]),
    'explicit republication after trash restoration succeeds'
);
$check(
    count($service->detail($operator, 'en-GB', $pathwayId)['courses']) === 2,
    'republished pathway preserves all associations'
);
// LCM-03: multi-row operations must commit together and preserve relationships.
$beforeBulkCourses = $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id='
    . $pathwayId . ' ORDER BY ordering')->loadColumn();
$beforeBulkEnrollments = (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id='
    . $courseId)->loadResult();
$check($pathModel->changeStates([$pathwayId, $emptyId], -2), 'bulk trash of two pathways succeeds: '
    . $pathModel->getError());
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id IN (' . $pathwayId . ',' . $emptyId
        . ') AND state=-2')->loadResult() === 2,
    'both selected pathways are trashed'
);
$check(
    !$pathModel->changeStates([$pathwayId, 999999999], 0),
    'bulk restore including missing record must roll back every transition'
);
$check(
    (int) $db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === -2,
    'failed bulk selection did not restore first pathway'
);
// CORE-15: malformed pathway transitions cannot change a previously
// trashed record or its ordered relations, including oversized bulk inputs.
$beforeInvalidBulk = $db->setQuery(
    'SELECT id,state,revision FROM #__jlms_pathways WHERE id IN ('
    . $pathwayId . ',' . $emptyId . ') ORDER BY id'
)->loadAssocList();
$beforeInvalidLinks = $db->setQuery(
    'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
    . $pathwayId . ' ORDER BY ordering'
)->loadAssocList();
$invalidLifecycleBatches = [
    [[], 0],
    [[$pathwayId, $pathwayId], 0],
    [[(string) $pathwayId], 0],
    [[0], 0],
    [range(1000000, 1000100), 0],
    [[$pathwayId], 3],
];
foreach ($invalidLifecycleBatches as [$selection, $targetState]) {
    $check(!$pathModel->changeStates($selection, $targetState), 'CORE-15: invalid transition rejected');
    $currentState = $db->setQuery(
        'SELECT id,state,revision FROM #__jlms_pathways WHERE id IN ('
        . $pathwayId . ',' . $emptyId . ') ORDER BY id'
    )->loadAssocList();
    $currentLinks = $db->setQuery(
        'SELECT course_id,ordering FROM #__jlms_pathway_courses WHERE pathway_id='
        . $pathwayId . ' ORDER BY ordering'
    )->loadAssocList();
    $check(
        $currentState === $beforeInvalidBulk && $currentLinks === $beforeInvalidLinks,
        'CORE-15: rejected transition preserves states, revisions and course links'
    );
}
$check(!$pathModel->changeStates([$pathwayId, $pathwayId], 0), 'duplicate identifiers denied');
$check(!$pathModel->changeStates([$pathwayId], 1), 'bulk action cannot publish directly from trash');
// LCM-03: native checkout of one record must roll back the complete bulk action.
$otherEditor = (int)$db->setQuery('SELECT id FROM #__users WHERE id <> ' . (int)$operator->id
    . ' ORDER BY id LIMIT 1')->loadResult();
$check($otherEditor > 0, 'a second Joomla identity exists for checkout isolation');
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=' . $otherEditor . ' WHERE id=' . $emptyId)->execute();
$lockedRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check(
    !$pathModel->changeStates([$pathwayId, $emptyId], 0),
    'bulk restore rejects a pathway checked out by another editor'
);
$check(
    (int)$db->setQuery('SELECT state FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult() === -2
    && (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)
        ->loadResult() === $lockedRevision,
    'checkout-denied bulk transition rolls back previous rows and revisions'
);
$check(!$pathModel->purgeEmpty($emptyId), 'purge rejects a checked-out empty pathway');
$check(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id=' . $emptyId)->loadResult() === 1,
    'checkout-denied purge preserves its pathway'
);
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=' . (int)$operator->id . ' WHERE id=' . $emptyId)->execute();
$check(
    $pathModel->changeStates([$pathwayId, $emptyId], 0),
    'current checkout owner can restore both pathways'
);
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=NULL WHERE id=' . $emptyId)->execute();
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id IN (' . $pathwayId . ',' . $emptyId
        . ') AND state=0')->loadResult() === 2,
    'restoration leaves both pathways unpublished'
);
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $beforeBulkCourses,
    'bulk actions preserve pathway course links'
);
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $courseId)
        ->loadResult() === $beforeBulkEnrollments,
    'bulk actions preserve historical enrollments'
);
$check($pathModel->changeStates([$pathwayId, $emptyId], 1), 'explicit mass publication after restore succeeds');
// Single-record protected permanent delete: populated pathways always denied.
$check($pathModel->changeStates([$pathwayId, $emptyId], -2), 'prepare both pathways for protected purge');
$check(!$pathModel->purgeEmpty($pathwayId), 'pathway with associated courses cannot be deleted');
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId)
        ->loadResult() === 2,
    'blocked permanent deletion leaves pathway courses intact'
);
// LCM-05: direct model mutations must enforce server-side permissions even
// when a caller bypasses the administration toolbar and submits valid IDs.
$pathModel->setCurrentUser(new Joomla\CMS\User\User());
$check(
    !$pathModel->changeStates([$pathwayId, $emptyId], 0),
    'anonymous actor cannot restore trashed pathways through the model'
);
$check(
    !$pathModel->purgeEmpty($emptyId),
    'anonymous actor cannot permanently delete a trashed empty pathway'
);
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id IN (' . $pathwayId . ',' . $emptyId
        . ') AND state=-2')->loadResult() === 2,
    'denied mutation leaves both trashed pathway records unchanged'
);
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $beforeBulkCourses,
    'unauthorised lifecycle requests preserve course associations'
);
$pathModel->setCurrentUser($operator);
$check(!$pathModel->purgeEmpty(0), 'invalid permanent deletion identifier rejected');
$check(!$pathModel->purgeEmpty(999999999), 'nonexistent pathway deletion rejected');
// A native Joomla multilingual association is not protected by a component FK.
$association = (object)[
    'id' => $emptyId, 'context' => 'com_jlms.pathway',
    'key' => md5('jd-learn-ci-pathway-' . $emptyId),
];
$db->insertObject('#__associations', $association);
$check(!$pathModel->purgeEmpty($emptyId), 'multilingual pathway reference blocks permanent deletion');
$check(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id=' . $emptyId)->loadResult() === 1,
    'blocked pathway purge preserves the referenced record'
);
$db->setQuery("DELETE FROM #__associations WHERE context='com_jlms.pathway' AND id=" . $emptyId)->execute();
// LCM-03: a third-party table with ON DELETE CASCADE must not lose its
// history when an empty pathway is permanently removed.
$externalTable = '#__jlms_ci_pathway_fk_guard';
$db->setQuery('CREATE TABLE ' . $db->quoteName($externalTable)
    . ' (pathway_id BIGINT UNSIGNED NOT NULL, note VARCHAR(40) NOT NULL,'
    . ' CONSTRAINT jlms_ci_pathway_fk FOREIGN KEY (pathway_id) REFERENCES '
    . $db->quoteName('#__jlms_pathways') . ' (id) ON DELETE CASCADE) ENGINE=InnoDB')->execute();
try {
    $db->setQuery('INSERT INTO ' . $db->quoteName($externalTable)
        . ' (pathway_id,note) VALUES (' . (int)$emptyId . ", 'must-survive')")->execute();
    $check(
        !$pathModel->purgeEmpty($emptyId),
        'FK-backed external historical reference blocks purge even with ON DELETE CASCADE'
    );
    $check(
        (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id=' . (int)$emptyId)->loadResult() === 1,
        'external-reference denial retains pathway'
    );
    $check(
        (int)$db->setQuery('SELECT COUNT(*) FROM ' . $db->quoteName($externalTable))->loadResult() === 1,
        'external-reference denial retains third-party historical row'
    );
} finally {
    $db->setQuery('DROP TABLE IF EXISTS ' . $db->quoteName($externalTable))->execute();
}
$check($pathModel->purgeEmpty($emptyId), 'only an empty trashed pathway can be deleted');
$assertSiblingUnchanged('empty-pathway purge');
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_pathways WHERE id=' . $emptyId)->loadResult() === 0,
    'empty trashed pathway is removed'
);
$check(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_enrollments WHERE course_id=' . $courseId)
        ->loadResult() === $beforeBulkEnrollments,
    'protected purge leaves course enrollments untouched'
);
$check(
    $db->setQuery('SELECT id,state FROM #__jlms_courses WHERE id IN (' . $courseId . ',' . $hiddenCourseId
        . ') ORDER BY id')->loadAssocList() === $courseStatesBefore,
    'permanent deletion of an empty pathway leaves constituent course states untouched'
);
$check(
    $pathModel->changeStates([$pathwayId], 0) && $pathModel->changeStates([$pathwayId], 1),
    'the populated pathway is restored for retention testing'
);
// LCM-03: direct editorial saves must respect native Joomla checkout, not just bulk lifecycle tasks.
$editorBefore = $db->setQuery('SELECT title,state,revision,checked_out FROM #__jlms_pathways WHERE id='
    . $pathwayId)->loadAssoc();
$editorCoursesBefore = $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id='
    . $pathwayId . ' ORDER BY ordering')->loadColumn();
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=' . $otherEditor . ' WHERE id=' . $pathwayId)->execute();
$lockedEditorial = array_replace($pathwayBase, [
    'revision' => (int)$editorBefore['revision'], 'state' => 1,
    'title' => 'Unauthorized editorial rewrite', 'courses' => [],
]);
$check(!$pathModel->save($lockedEditorial), 'direct pathway save rejects checkout held by another editor');
$editorAfterDenied = $db->setQuery('SELECT title,state,revision,checked_out FROM #__jlms_pathways WHERE id='
    . $pathwayId)->loadAssoc();
$check(
    $editorAfterDenied['title'] === $editorBefore['title']
    && $editorAfterDenied['state'] === $editorBefore['state']
    && $editorAfterDenied['revision'] === $editorBefore['revision']
    && (int)$editorAfterDenied['checked_out'] === $otherEditor,
    'denied editorial save leaves pathway fields, revision and checkout owner unchanged'
);
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $editorCoursesBefore,
    'denied editorial save preserves ordered course associations'
);
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=' . (int)$operator->id . ' WHERE id=' . $pathwayId)->execute();
$check(
    $pathModel->save(array_replace($pathwayBase, [
    'revision' => (int)$editorBefore['revision'], 'state' => 1,
    ])),
    'pathway checkout owner can save with valid ACL and current revision'
);
$db->setQuery('UPDATE #__jlms_pathways SET checked_out=NULL WHERE id=' . $pathwayId)->execute();
$check(
    $db->setQuery('SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering')->loadColumn() === $editorCoursesBefore,
    'authorized editor save preserves pathway course order'
);
// LCM-03: an editorial patch without the courses key must not clear the
// programme. Supplying courses=[] explicitly must still clear it.
$currentRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$partial = $pathwayBase + ['revision' => $currentRevision,'state' => 1];
unset($partial['courses']);
$check($pathModel->save($partial), 'partial editorial save without courses succeeds: ' . $pathModel->getError());
$readLinks = static fn (): array => array_map('intval', $db->setQuery(
    'SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId . ' ORDER BY ordering'
)->loadColumn());
$check(
    $readLinks() === array_map('intval', $beforeBulkCourses),
    'partial editorial save preserves all existing pathway course links'
);
$currentRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check(
    $pathModel->save(array_replace($pathwayBase, ['revision' => $currentRevision,'state' => 1,'courses' => []])),
    'explicitly empty courses list clears pathway programme'
);
$check($readLinks() === [], 'explicit empty courses list removes course links');
$currentRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check(
    $pathModel->save($pathwayBase + ['revision' => $currentRevision,'state' => 1]),
    'restore original programme for retention testing'
);
$check(
    $readLinks() === array_map('intval', $beforeBulkCourses),
    'restored links retain original course order'
);
$currentRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check(
    $pathModel->save(['id' => $pathwayId, 'revision' => $currentRevision, 'tags' => []]),
    'CORE-09: replacing pathway tags with an empty selection succeeds'
);
$check($pathTagIds() === [], 'CORE-09: removing pathway tags clears only its native tag associations');
$currentRevision = (int)$db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check(
    $pathModel->save(['id' => $pathwayId, 'revision' => $currentRevision, 'tags' => [$pathTagId]]),
    'CORE-09: pathway tags can be reassigned after removal'
);
$check($pathTagIds() === [$pathTagId], 'CORE-09: pathway tag reassignment persists');

$historyRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$historySourceTitle = 'CI learning pathway';
$check($pathModel->save(array_replace($pathwayBase, [
    'revision' => $historyRevision, 'state' => 1, 'title' => $historySourceTitle,
    'courses' => $pathwayCourses, 'tags' => [$pathTagId],
])), 'CORE-16: pathway history source with ordered courses and native tags saves');
$pathwayHistoryId = (int) $db->setQuery(
    $db->createQuery()->select('version_id')->from('#__history')
        ->where('item_id=' . $db->quote('com_jlms.pathway.' . $pathwayId))
        ->order('version_id DESC')
)->loadResult();
$pathwayHistory = json_decode((string) $db->setQuery(
    $db->createQuery()->select('version_data')->from('#__history')
        ->where('version_id=' . $pathwayHistoryId)
)->loadResult(), true, 64, JSON_THROW_ON_ERROR);
$historySourceLinks = array_map(
    static fn (array $link): array => ['course_id' => (int) $link['course_id'], 'ordering' => (int) $link['ordering']],
    $db->setQuery('SELECT course_id, ordering FROM #__jlms_pathway_courses WHERE pathway_id=' . $pathwayId
        . ' ORDER BY ordering, course_id')->loadAssocList()
);
$historyCourseLinks = array_map(
    static fn (array $link): array => ['course_id' => (int) $link['course_id'], 'ordering' => (int) $link['ordering']],
    is_array($pathwayHistory['courses'] ?? null) ? $pathwayHistory['courses'] : []
);
$historyCourseIds = array_map(
    'intval',
    array_column(is_array($pathwayHistory['courses'] ?? null) ? $pathwayHistory['courses'] : [], 'course_id')
);
$check(
    $pathwayHistoryId > 0
    && $historyCourseLinks === $historySourceLinks
    && $historyCourseIds === array_map('intval', $beforeBulkCourses)
    && ($pathwayHistory['tags'] ?? null) === [$pathTagId],
    'CORE-16: pathway history snapshots ordered course links and native tags'
);
$courseStatesBeforeHistory = $db->setQuery(
    'SELECT id,state FROM #__jlms_courses WHERE id IN (' . implode(',', array_map('intval', $beforeBulkCourses))
    . ') ORDER BY id'
)->loadAssocList();
$historyRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayId)->loadResult();
$check($pathModel->save(array_replace($pathwayBase, [
    'revision' => $historyRevision, 'state' => 1, 'title' => 'CORE-16 pathway history changed',
    'courses' => [], 'tags' => [],
])), 'CORE-16: pathway links and tags can be changed after the history snapshot');
$check($readLinks() === [] && $pathTagIds() === [], 'CORE-16: changed pathway has no historical links or tags');
$check((bool) $pathModel->loadHistory($pathwayHistoryId), 'CORE-16: pathway Content History restore succeeds');
$restoredPathwayTitle = (string) $db->setQuery(
    'SELECT title FROM #__jlms_pathways WHERE id=' . $pathwayId
)->loadResult();
$courseStatesAfterHistory = $db->setQuery(
    'SELECT id,state FROM #__jlms_courses WHERE id IN (' . implode(',', array_map('intval', $beforeBulkCourses))
    . ') ORDER BY id'
)->loadAssocList();
$check(
    $restoredPathwayTitle === $historySourceTitle
    && $readLinks() === array_map('intval', $beforeBulkCourses)
    && $pathTagIds() === [$pathTagId]
    && $courseStatesAfterHistory === $courseStatesBeforeHistory,
    'CORE-16: pathway history restores ordered course links and native tags without changing course states'
);
// Issue #1151: a pathway category is editable, including its native ACL parent.
$check($categoryModel->save(array_replace($category, [
    'title' => 'CI pathway move destination', 'alias' => 'ci-pathway-move-destination',
])), '1151: create a second valid pathway category');
$moveCategoryId = (int) $categoryModel->getState('category.id');
$readCategoryAsset = static function (int $id) use ($db): array {
    return $db->setQuery(
        'SELECT p.catid, p.revision, a.id, a.parent_id, a.rules, a.lft, a.rgt, a.level'
        . ' FROM #__jlms_pathways AS p INNER JOIN #__assets AS a ON a.id=p.asset_id WHERE p.id=' . $id
    )->loadAssoc();
};
$originalCategoryAsset = $readCategoryAsset($pathwayId);
$check(
    $pathModel->save(['id' => $pathwayId, 'revision' => (int) $originalCategoryAsset['revision'],
        'catid' => $categoryId]),
    '1151: save existing pathway with unchanged category: ' . $pathModel->getError()
);
$beforeMove = $readCategoryAsset($pathwayId);
$movePayload = ['id' => $pathwayId, 'revision' => (int) $beforeMove['revision'], 'catid' => $moveCategoryId];
$pathModel->setCurrentUser($delegate);
$check(!$pathModel->save($movePayload), '1151: delegate without target create permission cannot move pathway');
$pathModel->setCurrentUser($operator);
$check($readCategoryAsset($pathwayId) === $beforeMove, '1151: denied move preserves record and ACL asset');
foreach ([0, $trashedPathwayChild, 999999999] as $invalidCategory) {
    $check(
        !$pathModel->save(array_replace($movePayload, ['catid' => $invalidCategory])),
        '1151: invalid or trashed destination rejected'
    );
    $check($readCategoryAsset($pathwayId) === $beforeMove, '1151: invalid move preserves record and ACL asset');
}
$check($pathModel->save($movePayload), '1151: save pathway with a different category: ' . $pathModel->getError());
$moved = $readCategoryAsset($pathwayId);
$target = $db->setQuery(
    'SELECT a.id, a.lft, a.rgt, a.level FROM #__assets AS a'
    . ' INNER JOIN #__categories AS c ON c.asset_id=a.id WHERE c.id=' . $moveCategoryId
)->loadAssoc();
$check(
    (int) $moved['catid'] === $moveCategoryId
    && (int) $moved['parent_id'] === (int) $target['id']
    && (int) $moved['lft'] > (int) $target['lft'] && (int) $moved['rgt'] < (int) $target['rgt']
    && (int) $moved['level'] === (int) $target['level'] + 1
    && $moved['id'] === $beforeMove['id'] && $moved['rules'] === $beforeMove['rules'],
    '1151: category move preserves the native ACL asset identity and rules under the new parent'
);
$check(
    $readLinks() === array_map('intval', $beforeBulkCourses) && $pathTagIds() === [$pathTagId],
    '1151: category move retains course order and tags'
);
$check(
    $pathModel->save(['id' => $pathwayId, 'revision' => (int) $moved['revision'], 'catid' => $categoryId]),
    '1151: move pathway back to its original category: ' . $pathModel->getError()
);
$returned = $readCategoryAsset($pathwayId);
$check(
    (int) $returned['catid'] === $categoryId
    && $returned['parent_id'] === $originalCategoryAsset['parent_id']
    && $returned['id'] === $originalCategoryAsset['id']
    && $returned['rules'] === $originalCategoryAsset['rules'],
    '1151: moving in both directions preserves native ACL identity and restores category'
);
// Check global nested-set invariants after both directions of the move.
$assetTree = $db->setQuery('SELECT id, parent_id, lft, rgt, level FROM #__assets ORDER BY lft')->loadAssocList('id');
$coordinates = [];
foreach ($assetTree as $node) {
    $coordinates[] = (int) $node['lft'];
    $coordinates[] = (int) $node['rgt'];
    $check((int) $node['lft'] < (int) $node['rgt'], '1151: every asset has an ordered interval');
    if ((int) $node['parent_id'] > 0) {
        $parent = $assetTree[(int) $node['parent_id']] ?? null;
        $check(
            $parent && (int) $parent['lft'] < (int) $node['lft'] && (int) $parent['rgt'] > (int) $node['rgt']
            && (int) $parent['level'] + 1 === (int) $node['level'],
            '1151: every asset remains inside its parent interval at the correct depth'
        );
    }
}
$check(count($coordinates) === count(array_unique($coordinates)), '1151: asset tree coordinates remain unique');

// EDGE-04: eligibility for a percentage is separate from zero contribution.
$basisCourseCategory = (int) $db->setQuery(
    "SELECT id FROM #__categories WHERE extension='com_jlms.course' AND alias='ci-courses'"
)->loadResult();
$basisAuthoring = $component->getCurriculumService();
$basisPublication = $component->getPublicationService();
$basisLearning = $component->getLearningService();
$basisCourses = [];
$basisLessons = [];
foreach (['first', 'second'] as $suffix) {
    $basisCourseModel = $component->getMVCFactory()
        ->createModel('Course', 'Administrator', ['ignore_request' => true]);
    $savedCourse = $basisCourseModel->save([
        'id' => 0,
        'revision' => 1,
        'title' => 'Aggregate fixture ' . $suffix,
        'alias' => 'aggregate-basis-' . $suffix,
        'catid' => $basisCourseCategory,
        'language' => '*',
        'catalog_access' => 1,
        'content_access' => 1,
        'enrollment_mode' => 'auto',
        'presentation_description' => '<p>Course for pathway aggregate checks.</p>',
    ]);
    $check($savedCourse, 'EDGE-04: save fixture course');
    $basisCourse = (int) $basisCourseModel->getState('course.id');
    $basisVersion = $basisAuthoring->createDraft($operator, $basisCourse, 1);
    $basisScope = static fn(): array => [
        'course_id' => $basisCourse,
        'version_id' => $basisVersion,
        'expected_version_revision' => (int) $db
            ->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $basisVersion)->loadResult(),
    ];
    $basisModule = $basisAuthoring->saveModule($operator, $basisScope() + ['id' => 0, 'title' => 'Aggregate unit']);
    $basisLessons[] = $basisAuthoring->saveLesson($operator, $basisScope() + [
        'id' => 0,
        'module_id' => $basisModule,
        'title' => 'Aggregate lesson',
        'kind' => 'text',
        'required' => '1',
        'body' => '<p>Aggregate lesson content.</p>',
    ]);
    $basisPublication->transition(
        $operator,
        $basisCourse,
        $basisVersion,
        (int) $db->setQuery('SELECT revision FROM #__jlms_courses WHERE id=' . $basisCourse)->loadResult(),
        $basisScope()['expected_version_revision'],
        (int) $basisPublication->transitions($operator, $basisCourse)[0]->id
    );
    $basisCourses[] = $basisCourse;
}
[$basisFirst, $basisSecond] = $basisCourses;
$basisPathModel = $component->getMVCFactory()->createModel('Pathway', 'Administrator', ['ignore_request' => true]);
$basisPathSaved = $basisPathModel->save([
    'id' => 0,
    'revision' => 1,
    'title' => 'CI pathway aggregate basis',
    'alias' => 'ci-pathway-aggregate-basis',
    'description' => '<p>Pathway aggregate checks.</p>',
    'catid' => $categoryId,
    'access' => 1,
    'language' => '*',
    'state' => 1,
    'courses' => [
        ['course_id' => $basisFirst, 'ordering' => 10],
        ['course_id' => $basisSecond, 'ordering' => 20],
    ],
]);
$check($basisPathSaved, 'EDGE-04: save a pathway with two published courses');
$basisPath = (int) $basisPathModel->getState('pathway.id');
$basisDetail = static fn(): array => $service->detail($operator, 'en-GB', $basisPath);
$basisEnrollment = $basisLearning->start($operator, 'en-GB', $basisFirst, bin2hex(random_bytes(16)));
$basisLearning->complete($operator, 'en-GB', $basisEnrollment, $basisLessons[0], bin2hex(random_bytes(16)));
$notEnrolled = $basisDetail();
$check(
    $notEnrolled['progress'] === null && $notEnrolled['courses'][0]['percent'] === 100
    && $notEnrolled['courses'][1]['learning_state'] === 'not_enrolled',
    'EDGE-04: a visible course without enrollment prevents a displayed aggregate'
);
$basisLearning->start($operator, 'en-GB', $basisSecond, bin2hex(random_bytes(16)));
$completeBasis = $basisDetail();
$check(
    $completeBasis['progress'] === 50 && $completeBasis['courses'][1]['percent'] === 0,
    'EDGE-04: completed and enrolled-not-started courses average to fifty percent'
);
try {
    $db->setQuery('UPDATE #__jlms_courses SET delivery_enabled=0 WHERE id=' . $basisSecond)->execute();
    $unavailableDelivery = $basisDetail();
    $check(
        $unavailableDelivery['progress'] === 50 && $unavailableDelivery['has_unavailable_courses']
        && $unavailableDelivery['courses'][1]['delivery_suspended'] === true,
        'EDGE-04: a still-visible enrolled course with valid basis contributes zero when delivery is suspended'
    );
    $db->setQuery('UPDATE #__jlms_courses SET state=0 WHERE id=' . $basisSecond)->execute();
    $invisible = $basisDetail();
    $check(
        $invisible['progress'] === null && $invisible['courses'][1]['id'] === null
        && $invisible['courses'][1]['title'] === '',
        'EDGE-04: loss of catalogue visibility prevents aggregation and does not identify a hidden course'
    );
    $basisRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $basisPath)->loadResult();
    $linksBeforeOmission = $db->setQuery(
        'SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $basisPath . ' ORDER BY ordering, course_id'
    )->loadColumn();
    $check(
        $basisPathModel->save(['id' => $basisPath, 'revision' => $basisRevision]),
        'EDGE-04: an omitted courses field can save without changing membership'
    );
    $linksAfterOmission = $db->setQuery(
        'SELECT course_id FROM #__jlms_pathway_courses WHERE pathway_id=' . $basisPath . ' ORDER BY ordering, course_id'
    )->loadColumn();
    $check(
        count($linksBeforeOmission) === 2 && $linksBeforeOmission === $linksAfterOmission,
        'EDGE-04: an omitted field preserves existing courses'
    );
    $basisRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_pathways WHERE id=' . $basisPath)->loadResult();
    $savedEmpty = $basisPathModel->save(['id' => $basisPath, 'revision' => $basisRevision, 'courses' => '']);
    $emptyDetail = $basisDetail();
    $check(
        $savedEmpty && $emptyDetail['courses'] === [] && $emptyDetail['progress'] === null,
        'EDGE-04: saving an empty pathway leaves the percentage absent'
    );
} finally {
    $db->setQuery('UPDATE #__jlms_pathways SET state=-2 WHERE id=' . $basisPath)->execute();
    $db->setQuery(
        'UPDATE #__jlms_courses SET state=-2, delivery_enabled=0 WHERE id IN (' . $basisFirst . ',' . $basisSecond . ')'
    )->execute();
}

/* Provide an independent draft and restore point for the native administrator HTTP test. */
$pathwayHistoryHttp = array_replace($pathwayBase, [
    'id' => 0, 'state' => 0, 'title' => 'HTTP pathway version A', 'alias' => 'http-pathway-versions',
    'description' => '<p>HTTP pathway description A</p>',
]);
$check($pathModel->save($pathwayHistoryHttp), '1591: save native HTTP history version A');
$pathwayHistoryHttpId = (int) $pathModel->getState('pathway.id');
$pathwayHistoryHttpVersion = (int) $db->setQuery(
    $db->createQuery()->select('version_id')->from('#__history')
        ->where('item_id=' . $db->quote('com_jlms.pathway.' . $pathwayHistoryHttpId))
        ->order('version_id DESC')
)->loadResult();
$pathwayHistoryHttpRevision = (int) $db->setQuery(
    'SELECT revision FROM #__jlms_pathways WHERE id=' . $pathwayHistoryHttpId
)->loadResult();
$check($pathwayHistoryHttpVersion > 0 && $pathModel->save(array_replace($pathwayHistoryHttp, [
    'id' => $pathwayHistoryHttpId, 'revision' => $pathwayHistoryHttpRevision,
    'title' => 'HTTP pathway version B', 'description' => '<p>HTTP pathway description B</p>',
    'courses' => [$pathwayCourses[0]],
    'com_fields' => [$pathwayRepeatableFieldName => ['PATHWAY_OPTION_A', 'PATHWAY_OPTION_B']],
])), '1591: save native HTTP history version B with one course and two optional selections');

file_put_contents(
    $lifecycleSnapshotFile,
    json_encode($readLifecycleSnapshot($pathwayId, $courseId), JSON_THROW_ON_ERROR)
);
file_put_contents($fixture, json_encode(['pathway' => $pathwayId,'course' => $courseId,'hidden_course'
    => $hiddenCourseId,'student' => (int)$operator->id, 'category' => $categoryId,
    'history_pathway' => $pathwayHistoryHttpId, 'history_version' => $pathwayHistoryHttpVersion,
    'history_field' => $pathwayRepeatableFieldId,
], JSON_THROW_ON_ERROR));
echo json_encode(['pathway_checks' => 26,'status' => 'passed','pathway_id' => $pathwayId,'student_enrollment'
    => $student], JSON_THROW_ON_ERROR) . PHP_EOL;
