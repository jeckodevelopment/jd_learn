<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-teachers.functions.php';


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

require_once __DIR__ . '/helpers/joomla-teachers.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-teachers.bootstrap-defines-02.php';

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
$container->set('AdministratorPathway', new \Joomla\CMS\Pathway\Pathway());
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

// The CLI bootstrap does not set a website locale automatically.
$app->loadLanguage(
    $container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage('en-GB', false)
);
// CORE-10: reuse of a Joomla ListModel must not carry a course list across
// teacher profiles or a user switch, even when paging parameters match.
$publicTeacherModel = $factory->createModel('Teacher', 'Site', ['ignore_request' => true]);
$teacherCacheMethod = new \ReflectionMethod($publicTeacherModel, 'getStoreId');
$app->getInput()->set('id', 1);
$teacherOneKey = $teacherCacheMethod->invoke($publicTeacherModel, 'teacher-course-list');
$app->getInput()->set('id', 2);
$teacherTwoKey = $teacherCacheMethod->invoke($publicTeacherModel, 'teacher-course-list');
teacherExpect($teacherOneKey !== $teacherTwoKey, 'CORE-10: public teacher lists isolate teacher IDs');
$app->getInput()->set('id', 1);
$app->loadIdentity(new \Joomla\CMS\User\User());
$guestTeacherKey = $teacherCacheMethod->invoke($publicTeacherModel, 'teacher-course-list');
teacherExpect($guestTeacherKey !== $teacherOneKey, 'CORE-10: public teacher lists isolate identity');
$app->loadIdentity($operator);
teacherExpect(
    $teacherCacheMethod->invoke($publicTeacherModel, 'teacher-course-list') === $teacherOneKey,
    'CORE-10: public teacher list identity scope is stable'
);
$app->getInput()->set('id', 0);

$teacherListTemplate = file_get_contents(dirname(__DIR__) . '/component/administrator/tmpl/teachers/default.php');
teacherExpect($teacherListTemplate !== false && str_contains(
    $teacherListTemplate,
    "HTMLHelper::_('jgrid.published'"
) && str_contains(
    $teacherListTemplate,
    "'teachers.'"
), 'Teacher state uses Joomla status icons without enabling inline state ' .
    'changes');
teacherExpect($teacherListTemplate !== false && str_contains($teacherListTemplate, "'btn-success'")
    && str_contains(
        $teacherListTemplate,
        "'btn-secondary'"
    ) && !str_contains(
        $teacherListTemplate,
        'badge bg-info text-dark'
    ), 'Teacher course count follows Joomla category count button contrast');
$fixture = dirname($root) . '/teachers-fixture.json';
if (($argv[2] ?? '') === 'retained') {
    $f = json_decode(file_get_contents($fixture), true, 32, JSON_THROW_ON_ERROR);
    teacherExpect($db->setQuery(('SELECT presentation_json,structure_hash,published_at FROM '
        . '#__jlms_course_versions WHERE id=') . (int)$f['version'])->loadAssoc() ===
             $f['snapshot'], 'Frozen teacher projection survives upgrade');
    $outline = $catalog->outline(new \Joomla\CMS\User\User(), 'en-GB', (int)$f['course']);
    teacherExpect(count($outline['teachers']) === 2 && $outline['teachers'][0]['title'] ===
         'Updated public teacher', 'Current teacher projection survives upgrade while the frozen projection ' .
        'is unchanged');
    teacherExpect(
        TeacherProfiles::selected($db, (int)$f['course']) === $f['ids'],
        'Assigned teacher relations survive upgrade'
    );
    echo json_encode(['teacher_retention_checks' => $checks,'status' => 'passed']) . PHP_EOL;
    exit;
}
$categoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
teacherExpect($categoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.teacher',
    'title' => 'CI teacher parent branch', 'alias' => 'ci-teacher-parent-branch',
    'published' => 1, 'language' => '*', 'access' => 1,
]), 'CORE-01: teacher parent category fixture');
$teacherParentCategory = (int) $categoryModel->getState('category.id');
teacherExpect($categoryModel->save([
    'id' => 0, 'parent_id' => $teacherParentCategory, 'extension' => 'com_jlms.teacher',
    'title' => 'CI Teachers', 'alias' => 'ci-teachers', 'published' => 1,
    'language' => '*', 'access' => 1,
]), 'Native teacher category created');
$teacherCategory = (int)$categoryModel->getState('category.id');
$teacherModel = $factory->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
$teacherBase = ['id' => 0,'revision' => 1,'title' => 'Original public teacher','alias'
    => 'original-public-teacher','catid' => $teacherCategory,'bio'
        => ('<p>Public <strong>biography</strong> '
            . '<script>alert(1)</script><iframe '
            . 'src="https://example.invalid"></iframe><a '
            . 'href="javascript:alert(2)" onclick="alert(3)">read</a></p>'),'image' => '','image_alt' =>
                 '','image_decorative' => '0','website' => 'https://example.invalid/teacher','language' =>
                 '*','access' => 1,'state' => 1,'user_id' => (int)$actor->id];
$groups = $db->setQuery('SELECT user_id,group_id FROM #__user_usergroup_map ORDER BY user_id,group_id')
    ->loadAssocList();
teacherExpect($teacherModel->save($teacherBase + ['params_json' => '{"injected":true}','created_by'
    => 999999]), 'Teacher saved through native model');
$public = (int)$teacherModel->getState('teacher.id');
$teacherPathway = $app->getPathway();
$pathwayCountBefore = count($teacherPathway->getPathway());
\Jlms\Component\Jlms\Site\Helper\PublicBreadcrumbHelper::addDetail(
    'teacher',
    $public,
    'Original public teacher'
);
$pathwayAfterDirect = $teacherPathway->getPathway();
\Jlms\Component\Jlms\Site\Helper\PublicBreadcrumbHelper::addDetail(
    'teacher',
    $public,
    'Original public teacher'
);
$pathwayAfterRepeat = $teacherPathway->getPathway();
teacherExpect(
    count($pathwayAfterDirect) === $pathwayCountBefore + 1
    && count($pathwayAfterRepeat) === $pathwayCountBefore + 1
    && (string) end($pathwayAfterRepeat)->name === 'Original public teacher',
    'CORE-13: direct teacher profile adds one breadcrumb and repeated rendering does not duplicate it'
);
$teacher = $teacherModel->getItem($public);
teacherExpect(
    $teacherModel->getTable('Teacher') instanceof \Joomla\CMS\Tag\TaggableTableInterface,
    'CORE-09: teacher uses Joomla native taggable table'
);
$nativeForm = $teacherModel->getForm([], false);
teacherExpect(
    $nativeForm !== false && $nativeForm->getField('catid') === false
    && $nativeForm->getField('tags') !== false,
    'CORE-01/09/20: technical teacher category hidden and native tags available'
);
teacherExpect(
    $teacher->tags instanceof \Joomla\CMS\Helper\TagsHelper,
    'CORE-09: saved teacher populates native Joomla tag editor'
);
// A valid leaf beneath a trashed ancestor must never pass the teacher
// model or native table guard, even when the editor has core.create.
teacherExpect($categoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.teacher',
    'title' => 'CI teacher trashed parent', 'alias' => 'ci-teacher-trashed-parent',
    'published' => 1, 'language' => '*', 'access' => 1,
]), 'CORE-01: teacher nested parent fixture created');
$trashedTeacherParent = (int)$categoryModel->getState('category.id');
teacherExpect($categoryModel->save([
    'id' => 0, 'parent_id' => $trashedTeacherParent, 'extension' => 'com_jlms.teacher',
    'title' => 'CI teacher nested child', 'alias' => 'ci-teacher-nested-child',
    'published' => 1, 'language' => '*', 'access' => 1,
]), 'CORE-01: teacher nested child fixture created');
$trashedTeacherChild = (int)$categoryModel->getState('category.id');
$db->setQuery('UPDATE #__categories SET published=-2 WHERE id=' . $trashedTeacherParent)->execute();
teacherExpect(
    !$teacherModel->save(array_replace($teacherBase, [
        'catid' => $trashedTeacherChild, 'alias' => 'ci-invalid-ancestor-teacher',
    ])),
    'CORE-01/04: creating a teacher under a trashed ancestor must fail'
);
teacherExpect(
    (int)$db->setQuery("SELECT COUNT(*) FROM #__jlms_teachers WHERE alias='ci-invalid-ancestor-teacher'")
        ->loadResult() === 0,
    'CORE-01/04: denied teacher creation leaves no partial record'
);
$storedTeacherBio = (string)$db->setQuery('SELECT bio FROM #__jlms_teachers WHERE id=' . $public)->loadResult();
teacherExpect(
    str_contains($storedTeacherBio, '<strong>biography</strong>')
    && !preg_match('~<(?:script|iframe)\\b|\\bonclick\\s*=|javascript:~i', $storedTeacherBio),
    'public teacher biography retains safe formatting but strips scripts, arbitrary embeds and active URLs'
);
// CORE-10: teacher field language must match the effective teacher language,
// even when the profile itself is neutral and the viewer switches locales.
// The Joomla CLI fixture has no web language by default. Native com_fields
// needs an application language to resolve the field type/plugin labels.
$app->loadLanguage(
    $container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage('en-GB', false)
);
$teacherFieldModel = $app->bootComponent('com_fields')->getMVCFactory()
    ->createModel('Field', 'Administrator', ['ignore_request' => true]);
$fixtureFields[] = (object) [
    'name' => 'teacher-field-manual', 'language' => '*', 'access' => 1,
    'params' => new \Joomla\Registry\Registry(['display' => 0]),
];
foreach (['en-GB' => 'teacher-field-en', 'it-IT' => 'teacher-field-it'] as $tag => $name) {
    teacherExpect($teacherFieldModel->save([
        'id' => 0, 'context' => 'com_jlms.teacher', 'title' => $name, 'name' => $name,
        'type' => 'text', 'state' => 1, 'access' => 1, 'language' => $tag,
        'group_id' => 0, 'default_value' => 'Visible ' . $name, 'description' => '',
        'params' => [], 'fieldparams' => ['filter' => 'string'],
    ]), 'Native Joomla teacher custom-field language fixture saved');
}
$hiddenLabelFieldName = 'teacher-field-hidden-label';
teacherExpect($teacherFieldModel->save([
    'id' => 0, 'context' => 'com_jlms.teacher', 'title' => 'Hidden teacher label', 'name' => $hiddenLabelFieldName,
    'type' => 'text', 'state' => 1, 'access' => 1, 'language' => '*',
    'group_id' => 0, 'default_value' => 'Public teacher value', 'description' => '',
    'params' => ['display' => 2, 'showlabel' => 0], 'fieldparams' => ['filter' => 'string'],
]), 'Native Joomla teacher custom field saved with the label hidden');
$registeredFieldName = 'teacher-field-registered';
teacherExpect($teacherFieldModel->save([
    'id' => 0, 'context' => 'com_jlms.teacher', 'title' => $registeredFieldName,
    'name' => $registeredFieldName, 'type' => 'text', 'state' => 1, 'access' => 2,
    'language' => '*', 'group_id' => 0, 'default_value' => 'Registered only',
    'description' => '', 'params' => [], 'fieldparams' => ['filter' => 'string'],
]), 'Registered-only native teacher field fixture saved');
$app->getInput()->set('id', $public);
$teacherSiteModel = $factory->createModel('Teacher', 'Site', ['ignore_request' => true]);
$translatedProfile = $teacherSiteModel->getProfile();
$fieldNames = array_map(static fn (object $field): string => (string) $field->name, $translatedProfile->fields);
teacherExpect(
    in_array('teacher-field-en', $fieldNames, true)
    && !in_array('teacher-field-it', $fieldNames, true),
    'Native Joomla teacher model hides Italian-only fields in English'
);
teacherExpect(
    in_array($registeredFieldName, $fieldNames, true),
    'Registered teacher can see fields assigned to the registered viewing level'
);
$guest = new \Joomla\CMS\User\User();
$app->loadIdentity($guest);
$app->getSession()->set('user', $guest);
$guestProfile = $teacherSiteModel->getProfile();
$guestFieldNames = array_map(static fn (object $field): string => (string) $field->name, $guestProfile->fields);
teacherExpect(
    in_array('teacher-field-en', $guestFieldNames, true)
    && !in_array($registeredFieldName, $guestFieldNames, true),
    'Guest teacher profile omits fields above its authorised viewing levels'
);
$guestFieldsByName = array_column($guestProfile->fields, null, 'name');
teacherExpect(
    isset($guestFieldsByName[$hiddenLabelFieldName], $guestFieldsByName['teacher-field-en'])
    && !\Jlms\Component\Jlms\Site\Helper\TeacherDisplay::fieldShowsLabel($guestFieldsByName[$hiddenLabelFieldName])
    && \Jlms\Component\Jlms\Site\Helper\TeacherDisplay::fieldShowsLabel($guestFieldsByName['teacher-field-en'])
    && str_contains(
        \Jlms\Component\Jlms\Site\Helper\TeacherDisplay::fieldHtml($guestFieldsByName[$hiddenLabelFieldName]),
        'Public teacher value'
    ),
    'Guest profile keeps the native field value when Hide suppresses its label, and default labels still show'
);
$app->loadIdentity($operator);
$app->getSession()->set('user', $operator);
$translatedProfile = $teacherSiteModel->getProfile();
$fieldNames = array_map(static fn (object $field): string => (string) $field->name, $translatedProfile->fields);
// The disposable Joomla installation has no Italian language files. Prove
// both branches of the exact production filter without replacing the site's
// Language instance with an unavailable locale (getTag() would be null).
$fixtureFields = [
    (object) ['name' => 'teacher-field-en', 'language' => 'en-GB', 'access' => 1],
    (object) ['name' => 'teacher-field-it', 'language' => 'it-IT', 'access' => 1],
    (object) ['name' => 'teacher-field-neutral', 'language' => '*', 'access' => 1],
    (object) ['name' => 'teacher-field-registered', 'language' => '*', 'access' => 2],
];
foreach (['en-GB' => 'teacher-field-en', 'it-IT' => 'teacher-field-it'] as $tag => $expected) {
    $filtered = \Jlms\Component\Jlms\Site\Model\TeacherModel::filterPublicFields(
        $fixtureFields,
        $tag,
        [1, 2]
    );
    $names = array_map(static fn (object $field): string => (string) $field->name, $filtered);
    teacherExpect(
        in_array($expected, $names, true)
        && in_array('teacher-field-neutral', $names, true)
        && in_array('teacher-field-registered', $names, true)
        && !in_array($tag === 'en-GB' ? 'teacher-field-it' : 'teacher-field-en', $names, true),
        'Public teacher custom fields are constrained to the effective locale and viewer level'
    );
}
$guestFields = \Jlms\Component\Jlms\Site\Model\TeacherModel::filterPublicFields(
    $fixtureFields,
    'en-GB',
    [1]
);
$guestNames = array_map(static fn (object $field): string => (string) $field->name, $guestFields);
teacherExpect(
    in_array('teacher-field-en', $guestNames, true)
    && !in_array('teacher-field-registered', $guestNames, true)
    && !in_array('teacher-field-manual', $guestNames, true),
    'Teacher field policy removes registered-only values from public output'
);
$app->getInput()->set('id', 0);
// CORE-11: a trusted content plugin may modify a public teacher biography
// but may not bypass the final allowlist.
$teacherEvents = [];
$app->getDispatcher()->addListener(
    'onContentPrepare',
    static function (\Joomla\CMS\Event\Content\ContentPrepareEvent $event) use (&$teacherEvents, $public): void {
        if ($event->getContext() !== 'com_jlms.teacher') {
            return;
        }
        $item = $event->getItem();
        $teacherEvents[] = [(int) $item->id, $event->getContext()];
        $item->text .= '<em>PUBLIC_TEACHER_PREPARED</em><iframe src="https://example.invalid"></iframe>';
    }
);
$preparedBio = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::html(
    'com_jlms.teacher',
    $public,
    $storedTeacherBio
);
teacherExpect(
    $teacherEvents === [[$public, 'com_jlms.teacher']]
    && str_contains($preparedBio, '<strong>biography</strong>')
    && str_contains($preparedBio, '<em>PUBLIC_TEACHER_PREPARED</em>')
    && !str_contains($preparedBio, '<iframe'),
    'Native teacher content preparation preserves safe rich text and strips injected embeds'
);

// CORE-11: exercise the public biography event through the native teacher view.
$teacherViewEvents = [];
$teacherViewListener = static function (ContentPrepareEvent $event) use (&$teacherViewEvents, $public): void {
    $item = $event->getItem();
    if ($event->getContext() !== 'com_jlms.teacher' || (int) ($item->id ?? 0) !== $public) {
        return;
    }
    $teacherViewEvents[] = [$event->getContext(), (int) $item->id];
    $item->text .= '<strong>PUBLIC_TEACHER_VIEW_PLUGIN</strong>'
        . '<iframe src="https://example.invalid/unsafe"></iframe>';
};
$app->getDispatcher()->addListener('onContentPrepare', $teacherViewListener);
$previousTeacherViewId = $app->getInput()->getInt('id', 0);
try {
    $app->getInput()->set('id', $public);
    $teacherView = $factory->createView('Teacher', 'Site', 'Html');
    $teacherView->addTemplatePath(dirname(__DIR__) . '/component/site/tmpl/teacher');
    $teacherDocument = $container->get(FactoryInterface::class)->createDocument('html');
    $teacherDocument->getWebAssetManager()->getRegistry()->addExtensionRegistryFile('com_jlms');
    $teacherView->setDocument($teacherDocument);
    $app->loadDocument($teacherDocument);
    $teacherView->setModel($teacherSiteModel, true);
    ob_start();
    try {
        $teacherView->display();
        $teacherHtml = (string) ob_get_contents();
    } finally {
        ob_end_clean();
    }
    teacherExpect(
        str_contains($teacherHtml, 'id="jlms-teacher-website"')
        && str_contains($teacherHtml, 'href="https://example.invalid/teacher"'),
        '#1925: Website is rendered as a link on the public profile'
    );
    teacherExpect(
        $teacherViewEvents === [['com_jlms.teacher', $public]]
        && str_contains($teacherView->profile->bio, '<strong>PUBLIC_TEACHER_VIEW_PLUGIN</strong>')
        && !preg_match('/<script\\b|<iframe\\b/i', $teacherView->profile->bio),
        'CORE-11 public teacher view dispatches content plugins and reapplies the HTML allowlist'
    );
} finally {
    $app->getDispatcher()->removeListener('onContentPrepare', $teacherViewListener);
    $app->getInput()->set('id', $previousTeacherViewId);
}
// SEC-P1: the session identity loaded before a block must never authorize
// a teacher edit, including links and forms that call the shared helper.
teacherExpect(TeacherProfiles::canEdit($actor, $teacher), 'teacher profile author may edit before account block');
$db->setQuery('UPDATE #__users SET block=1 WHERE id=' . (int)$actor->id)->execute();
try {
    teacherExpect(
        !TeacherProfiles::canEdit($actor, $teacher),
        'blocked Joomla account cannot edit teacher through a stale session identity'
    );
} finally {
    $db->setQuery('UPDATE #__users SET block=0 WHERE id=' . (int)$actor->id)->execute();
}
teacherExpect(
    TeacherProfiles::canEdit($actor, $teacher),
    'teacher profile edit authorization restores after account unblocked'
);
teacherExpect((int)$teacher->revision === 1 && (int)$teacher->created_by === (int)$actor->id
    && !str_contains($teacher->params_json, 'injected'), 'Revision ownership and allowlisted params persisted');
teacherExpect(
    ($teacher->website ?? null) === 'https://example.invalid/teacher',
    'SECDEV-03: harmless public teacher website remains available'
);
$asset = new \Joomla\CMS\Table\Asset($db);
$asset->loadByName('com_jlms.teacher.' . $public);
$parent = (int)$db->setQuery('SELECT asset_id FROM #__categories WHERE id=' . $teacherCategory)->loadResult();
teacherExpect((int)$asset->parent_id === $parent, 'Teacher asset inherits native teacher category');
teacherExpect($groups === $db->setQuery('SELECT user_id,group_id FROM #__user_usergroup_map ORDER BY ' .
    'user_id,group_id')->loadAssocList(), 'Account link grants no groups');
teacherExpect($teacherModel->save(array_replace($teacherBase, ['title' => 'PRIVATE_TEACHER_NAME','alias'
    => 'private-teacher','access' => 2,'bio' => 'PRIVATE_TEACHER_BIO','user_id'
        => ''])), 'Restricted teacher saved without native account');
$private = (int)$teacherModel->getState('teacher.id');
$courseModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$courseBase = ['id' => 0,'revision' => 1,'title' => 'Teacher course fixture','alias'
    => 'teacher-course-fixture','catid' => $catid,'language' => '*','catalog_access' => 1,'content_access'
        => 2,'enrollment_mode' => 'auto','presentation_description'
            => '<p>Course presentation for the publication fixture.</p>', 'summary' => 'Teacher course'];
teacherExpect(!$courseModel->save($courseBase + ['teacher_ids'
    => [$public]]), 'Course must be saved before atomic assignment');
teacherExpect($courseModel->save($courseBase), 'Draft course saved');
$course = (int)$courseModel->getState('course.id');
$courseData = array_replace($courseBase, ['id' => $course,'teacher_ids' => [$public,$private]]);
teacherExpect($courseModel->save($courseData), 'Ordered teachers assigned to saved draft');
teacherExpect(
    TeacherProfiles::selected($db, $course) === [$public,$private],
    'Teacher order persisted in relation table'
);

$teacherNoticeCount = static function () use ($db, $course): int {
    return (int) $db->setQuery("SELECT COUNT(*) FROM #__jlms_mail_queue WHERE course_id=" . $course
        . " AND template_id='com_jlms.teacher.assigned'")->loadResult();
};
teacherExpect($teacherNoticeCount() === 1, ('A newly assigned linked Joomla account receives exactly one '
    . 'teacher notice; unlinked profile receives none'));
$teacherNotice = $db->setQuery(("SELECT course_id,recipient_user_id,recipient_email,template_data FROM "
    . "#__jlms_mail_queue WHERE course_id=")
    . $course . " AND template_id='com_jlms.teacher.assigned'")->loadObject();
$teacherMailData = json_decode((string) $teacherNotice->template_data, true);
$teacherPreflight = new \ReflectionMethod(
    \Jlms\Component\Jlms\Administrator\Infrastructure\MailQueue::class,
    'teacherAssignmentEligible'
);
teacherExpect($teacherPreflight->invoke(
    new \Jlms\Component\Jlms\Administrator\Infrastructure\MailQueue($db),
    $teacherNotice
) === true, 'CORE-18: assigned teacher remains eligible when preparing the queued mail');

teacherExpect(
    (int) $teacherNotice->recipient_user_id === (int) $actor->id
    && (string) $teacherNotice->recipient_email === (string) $actor->email
    && ($teacherMailData['TEACHER_NAME'] ?? '') === 'Original public teacher'
    && ($teacherMailData['COURSE_DESCRIPTION'] ?? '') === 'Course presentation for the publication fixture.'
    && !str_contains((string) $teacherNotice->template_data, 'PRIVATE_TEACHER_BIO'),
    ('Teacher notification supplies scoped course/profile context to the '
        . 'linked Joomla identity without disclosing unrelated details')
);

$directory = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$directory->setCurrentUser($actor);
 $teacherRows = $directory->getItems();
if (!is_array($teacherRows)) {
    throw new RuntimeException('Teacher directory listing failed: ' . (string) $directory->getError());
}
$publicRow = array_values(array_filter($teacherRows, static fn($row): bool=>(int)$row->id === $public));
teacherExpect(count($publicRow) === 1 && (int)$publicRow[0]->course_count === 1, ('Teacher list reports the number '
    . 'of assigned courses in the current editable course scope'));
$teacherMetadataList = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$teacherMetadataList->setCurrentUser($actor);
$teacherMetadataList->setState('list.limit', 100);
$teacherMetadataRows = $teacherMetadataList->getItems();
teacherExpect(is_array($teacherMetadataRows), 'CORE-20: teacher metadata list query succeeds');
$teacherMetadataById = [];
foreach ($teacherMetadataRows as $row) {
    $teacherMetadataById[(int) $row->id] = $row;
}
$accessNames = $db->setQuery('SELECT id, title FROM #__viewlevels WHERE id IN (1, 2)')->loadAssocList('id');
teacherExpect(
    isset($teacherMetadataById[$public], $teacherMetadataById[$private])
    && !property_exists($teacherMetadataById[$public], 'category_title')
    && !property_exists($teacherMetadataById[$private], 'category_title')
    && $teacherMetadataById[$public]->access_title === $accessNames[1]['title']
    && $teacherMetadataById[$private]->access_title === $accessNames[2]['title'],
    'CORE-01/20: technical category absent and access retains native Joomla title'
);
$teacherMetadataIds = static function () use ($teacherMetadataList, $public, $private): array {
    $items = $teacherMetadataList->getItems();
    teacherExpect(is_array($items), 'CORE-20: teacher metadata sort succeeds');
    return array_values(array_intersect(
        array_map(static fn ($row): int => (int) $row->id, $items),
        [$public, $private]
    ));
};
foreach (['ASC', 'DESC'] as $direction) {
    $teacherMetadataList->setState('list.direction', $direction);
    $teacherMetadataList->setState('list.ordering', 'access_title');
    $expectedAccessIds = array_map('intval', $db->setQuery(
        'SELECT a.id FROM #__jlms_teachers AS a JOIN #__viewlevels AS v ON v.id = a.access'
        . ' WHERE a.id IN (' . $public . ', ' . $private . ') ORDER BY v.title ' . $direction . ', a.id ASC'
    )->loadColumn());
    teacherExpect($teacherMetadataIds() === $expectedAccessIds, 'CORE-20: teacher access sorts by native title');
}
$teacherMetadataList->setState('list.ordering', 'access_title; DROP TABLE');
teacherExpect(count($teacherMetadataIds()) === 2, 'CORE-20: invalid metadata ordering falls back safely');

$teacherFilterList = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$teacherFilterList->setCurrentUser($actor);
$teacherFilterList->setState('list.limit', 100);
$filteredTeacherIds = static function () use ($teacherFilterList, $public, $private): array {
    $items = $teacherFilterList->getItems();
    teacherExpect(is_array($items), 'CORE-20: teacher filter query succeeds');
    $ids = array_values(array_intersect(
        array_map(static fn ($row): int => (int) $row->id, $items),
        [$public, $private]
    ));
    sort($ids);
    return $ids;
};
$expectedTeacherIds = [$public, $private];
sort($expectedTeacherIds);
$teacherFilterList->setState('filter.category_id', '1');
teacherExpect($filteredTeacherIds() === $expectedTeacherIds, 'CORE-01: stale category filter is ignored');
$teacherFilterList->setState('filter.access', '1');
teacherExpect($filteredTeacherIds() === [$public], 'CORE-20: native access filter remains available');
$teacherFilterList->setState('filter.access', '2');
teacherExpect($filteredTeacherIds() === [$private], 'CORE-20: changed access filter cannot reuse old results');
$teacherFilterList->setState('filter.language', '*');
$teacherFilterList->setState('filter.created_by', (string) $actor->id);
teacherExpect($filteredTeacherIds() === [$private], 'CORE-20: language and author bindings stay independent');
$teacherFilterList->setState('filter.category_id', '1 OR 1=1');
teacherExpect($filteredTeacherIds() === [$private], 'CORE-01: obsolete category input does not affect ACL filters');
$teacherFilterList->setState('filter.access', '1 OR 1=1');
teacherExpect($teacherFilterList->getItems() === [], 'CORE-20: malformed access filter fails closed');
$teacherFilterList->setState('filter.access', ['1', '2']);
teacherExpect($teacherFilterList->getItems() === [], 'CORE-20: non-scalar access filter fails closed');
foreach (['access', 'language', 'created_by'] as $name) {
    $teacherFilterList->setState('filter.' . $name, '');
}
teacherExpect($filteredTeacherIds() === $expectedTeacherIds, 'CORE-20: reset restores the unfiltered teacher list');

$literalTeacherList = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$literalTeacherList->setCurrentUser($actor);
$literalTeacherList->setState('filter.search', 'Original%public teacher');
teacherExpect($literalTeacherList->getItems() === [], 'CORE-20: teacher wildcard search is literal');
$literalTeacherList->setState('filter.search', 'Original_public teacher');
teacherExpect($literalTeacherList->getItems() === [], 'CORE-20: teacher underscore search is literal');
$courseList = $factory->createModel('Courses', 'Administrator', ['ignore_request' => true]);
$courseList->setCurrentUser($actor);
$courseList->setState('list.limit', 100);
$courseList->setState('filter.teacher_id', (string)$public);
teacherExpect(array_map(static fn($row): int=>(int)$row->id, $courseList
    ->getItems()) === [$course], 'Native course list filters by assigned teacher');
$courseList->setState('filter.teacher_id', '1 OR 1=1');
teacherExpect($courseList->getItems() === [], 'Malformed teacher filter cannot broaden the course list');
$courseData['revision'] = 2;
unset($courseData['teacher_ids']);
teacherExpect($courseModel->save($courseData), 'Legacy client can save without teacher field');
teacherExpect(
    TeacherProfiles::selected($db, $course) === [$public,$private],
    'Omitted teacher field preserves assignment'
);
foreach ([[999999],[$public,$public],['1 OR 1=1'],[['bad']]] as $bad) {
    teacherExpect(!$courseModel->save(array_replace($courseData, ['revision' => 3,'teacher_ids'
        => $bad])), 'Invalid teacher assignment denied');
    teacherExpect(TeacherProfiles::selected($db, $course) === [$public,$private] && (int)$courseModel
        ->getItem($course)->revision === 3, 'Denied assignment preserves course and relations');
}
$edit = array_replace($teacherBase, ['id' => $public]);
foreach (
    [['website' => 'javascript:alert(1)'],['website' => 'https://user:pass@example.invalid/'],
    ['website' => 'https://example.invalid/?accessToken=TEST_CREDENTIAL'],
    ['website' => 'https://example.invalid/path#clientSecret=TEST_CREDENTIAL'],
    ['website' => 'https://example.invalid/?api_key=TEST_CREDENTIAL'],
    ['website' => ['https://example.invalid/']],['state' => '-1'],['image_alt' => ['array']],['access'
        => ['array']],['user_id' => 99999999],['bio' => str_repeat('a', 65536)]] as $bad
) {
    teacherExpect(!$teacherModel->save(array_replace($edit, $bad)), 'Invalid teacher profile rejected');
    teacherExpect((int)$teacherModel->getItem($public)->revision === 1, 'Invalid profile retains revision');
}
$teacherModel->setCurrentUser(new \Joomla\CMS\User\User());
teacherExpect(!$teacherModel->save($edit), 'Guest cannot manage teachers');
$teacherModel->setCurrentUser($actor);
$version = $authoring->createDraft($actor, $course, 3);
$rev = static fn(): int=>(int)$db->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $version)
    ->loadResult();
$module = $authoring->saveModule($actor, ['course_id' => $course,'version_id'
    => $version,'expected_version_revision' => $rev(),'title' => 'Teacher chapter']);
$authoring->saveLesson($actor, ['course_id' => $course,'version_id' => $version,'expected_version_revision'
    => $rev(),'module_id' => $module,'title' => 'Teacher lesson','kind' => 'text','required' => '1','body'
        => '<p>TEACHER_PRIVATE_LESSON</p>']);
$withdrawn = (object)['id' => $public,'state' => 0];
$db->updateObject('#__jlms_teachers', $withdrawn, 'id');
try {
    $publication->transition($actor, $course, $version, (int)$courseModel->getItem($course)
        ->revision, $rev(), (int)$publication->transitions($actor, $course)[0]->id);
    throw new RuntimeException('Withdrawn teacher accepted for publication');
} catch (InvalidArgumentException) {
    $checks++;
}
$withdrawn->state = 1;
$db->updateObject('#__jlms_teachers', $withdrawn, 'id');
$publication->transition($actor, $course, $version, (int)$courseModel->getItem($course)
    ->revision, $rev(), (int)$publication->transitions($actor, $course)[0]->id);
$snapshot = $db->setQuery(('SELECT presentation_json,structure_hash,published_at FROM '
    . '#__jlms_course_versions WHERE id=') . $version)->loadAssoc();
$guest = new \Joomla\CMS\User\User();
$outline = $catalog->outline($guest, 'en-GB', $course);
teacherExpect(
    count($outline['teachers']) === 1 && $outline['teachers'][0]['id'] === $public,
    'Guest only sees authorised public teacher'
);
teacherExpect(!str_contains(json_encode($outline), 'PRIVATE_TEACHER_BIO')
    && !str_contains(json_encode($outline), 'PRIVATE_TEACHER_NAME')
        && !str_contains(
            json_encode($outline),
            'user_id'
        ) && !str_contains(
            json_encode($outline),
            'ci@example.invalid'
        ), 'Public projection excludes restricted profile and linked account data');
teacherExpect(
    count($catalog->outline($actor, 'en-GB', $course)['teachers']) === 2,
    'Authorised account can see both frozen teachers'
);
$contactCategoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
teacherExpect($contactCategoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_contact', 'title' => 'CI portrait contacts',
    'alias' => 'ci-portrait-contacts', 'published' => 1, 'access' => 1, 'language' => '*',
]), 'Create native Joomla contacts category for the teacher portrait');
$contact = $app->bootComponent('com_contact')->getMVCFactory()->createTable('Contact', 'Administrator');
$contactImage = 'images/joomla_black.png';
teacherExpect($contact->save([
    'name' => 'CI linked portrait', 'catid' => (int) $contactCategoryModel->getState('category.id'),
    'published' => 1, 'access' => 1, 'language' => '*', 'user_id' => (int) $actor->id,
    'image' => $contactImage . '#joomlaImage://local-images/joomla_black.png?width=225&height=50',
    'email_to' => 'ci-private-portrait@example.invalid',
]), 'Store a native contact with Media Manager adapter metadata');
$app->getInput()->set('id', $public);
$app->loadIdentity($guest);
$app->getSession()->set('user', $guest);
$contactProfile = $teacherSiteModel->getProfile();
$portrait = \Jlms\Component\Jlms\Site\Helper\TeacherDisplay::portrait($contactProfile);
teacherExpect(
    $portrait['image'] === $contactImage && $portrait['alt'] === ''
    && !isset($contactProfile->user_id) && !isset($contactProfile->email_to),
    'Guest profile renders only the authorized contact portrait, without contact details'
);
teacherExpect(
    $catalog->outline($guest, 'en-GB', $course)['teachers'][0]['contact_image'] === $contactImage,
    'Guest course outline resolves the same Joomla contact photograph'
);
$withdrawnContact = (object) ['id' => (int) $contact->id, 'published' => 0];
teacherExpect($db->updateObject('#__contact_details', $withdrawnContact, 'id'), 'Withdraw the native contact fixture');
teacherExpect(
    \Jlms\Component\Jlms\Site\Helper\TeacherDisplay::portrait($teacherSiteModel->getProfile())['image'] === ''
    && $catalog->outline($guest, 'en-GB', $course)['teachers'][0]['contact_image'] === '',
    'Withdrawing a contact restores the normal portrait fallback without withdrawing the teacher'
);
$app->getInput()->set('id', 0);
$app->loadIdentity($operator);
$app->getSession()->set('user', $operator);
$edit['title'] = 'Updated public teacher';
$edit['bio'] = 'Updated public biography';
teacherExpect($teacherModel->save($edit), 'Public profile can be updated independently');
teacherExpect(
    $catalog->outline($guest, 'en-GB', $course)['teachers'][0]['title'] === 'Updated public teacher',
    'Public profile reflects the current teacher presentation'
);
teacherExpect(!$teacherModel->save($edit), 'Stale teacher revision rejected');
$edit['revision'] = 2;
$edit['state'] = 0;
teacherExpect($teacherModel->save($edit), 'Teacher can be withdrawn with state permission');
teacherExpect(
    $catalog->outline($guest, 'en-GB', $course)['teachers'] === [],
    'Withdrawal hides historical profile without changing snapshot'
);
$edit['revision'] = 3;
$edit['state'] = 1;
$edit['access'] = 2;
teacherExpect($teacherModel->save($edit), 'Teacher republished with stricter level');
teacherExpect(
    $catalog->outline($guest, 'en-GB', $course)['teachers'] === [],
    'Current teacher level rechecked for historical data'
);
$edit['revision'] = 4;
$edit['access'] = 1;
teacherExpect($teacherModel->save($edit), 'Teacher public availability restored');
$privateEdit = array_replace($teacherBase, ['id' => $private,'title' => 'PRIVATE_TEACHER_NAME','alias'
    => 'private-teacher','access' => 1,'bio' => 'PRIVATE_TEACHER_BIO','user_id' => '']);
teacherExpect($teacherModel->save($privateEdit), 'Restricted profile can become public for future versions');
teacherExpect(count($catalog->outline($guest, 'en-GB', $course)['teachers']) === 2, ('An explicit change to public '
    . 'profile visibility affects the current public listing'));
$learner = new \Joomla\CMS\User\User();
$learnerData = ['name' => 'CI teacher viewer','username' => 'citeacherviewer','email'
    => 'citeacherviewer@example.invalid','password' => 'Ci-only-Teacher-Viewer-2026','password2'
        => 'Ci-only-Teacher-Viewer-2026','groups' => [1,2],'block' => 0,'activation' => ''];
if (!$learner->bind($learnerData) || !$learner->save()) {
    throw new RuntimeException('Viewer fixture failed');
}
$learner = new \Joomla\CMS\User\User((int)$learner->id);
$learner->getAuthorisedViewLevels();
teacherExpect(
    count($catalog->outline($learner, 'en-GB', $course)['teachers']) === 2,
    'Registered viewer sees originally registered snapshot'
);
$directory = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$directory->setCurrentUser($actor);
$directory->setState('filter.search', 'Updated public');
$directory->setState('filter.published', '1');
$filtered = $directory->getItems();
teacherExpect(is_array($filtered) && count($filtered) === 1 && (int)$filtered[0]
    ->id === $public, 'Teacher administration list searches title and filters published profiles');
$teacherPaged = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$teacherPaged->setCurrentUser($actor);
$teacherPaged->setState('filter.search', 'Updated public');
$teacherPaged->setState('filter.published', '1');
$teacherPaged->setState('list.limit', 1);
$teacherPaged->setState('list.start', 100);
$teacherPageItems = $teacherPaged->getItems();
teacherExpect(
    is_array($teacherPageItems) && count($teacherPageItems) === 1 && (int)$teacherPageItems[0]->id === $public
    && (int)$teacherPaged->getState('list.start') === 0,
    'CORE-20: out-of-range teacher pagination returns the last available row'
);
$teacherPaged->getPagination();
teacherExpect((int)$teacherPaged->getState('list.start') === 0, 'CORE-20: teacher pagination state matches its items');
$directory = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$directory->setCurrentUser($learner);
try {
    $items = $directory->getItems();
    teacherExpect(
        $items === false && $directory->getError() !== null,
        'Native list model rejects unauthorised directory reads'
    );
} catch (RuntimeException $denied) {
    teacherExpect($denied->getCode() === 403, 'Authenticated viewer cannot read administrative teacher directory');
}
$teacherModel->setCurrentUser($learner);
teacherExpect(!$teacherModel->save(array_replace($edit, ['revision'
    => 5])), 'Authenticated viewer lacks teacher management permission');
$teacherModel->setCurrentUser($actor);
\Joomla\CMS\User\UserHelper::removeUserFromGroup((int)$learner->id, 2);
teacherExpect((int)$db->setQuery('SELECT COUNT(*) FROM #__user_usergroup_map WHERE user_id=' . (int)$learner
    ->id . ' AND group_id=2')->loadResult() ===
         0, 'Native group revocation actually persisted before checking cached identity');
teacherExpect(
    count($catalog->outline($learner, 'en-GB', $course)['teachers']) === 2,
    'The current public profiles remain visible without registered access'
);
$categoryLanguage = (object)['id' => $teacherCategory,'language' => 'en-GB'];
$db->updateObject('#__categories', $categoryLanguage, 'id');
teacherExpect(
    TeacherProfiles::visible($db, $guest, 'it-IT', $snapshot['presentation_json']) === [],
    'Current ancestor category language gates historical profile'
);
$categoryLanguage->language = '*';
$db->updateObject('#__categories', $categoryLanguage, 'id');
$update = (object)['id' => $teacherCategory,'published' => 0];
$db->updateObject('#__categories', $update, 'id');
teacherExpect(
    $catalog->outline($guest, 'en-GB', $course)['teachers'] === [],
    'Native category withdrawal gates teacher history'
);
$update->published = 1;
$db->updateObject('#__categories', $update, 'id');
teacherExpect($courseModel->save(array_replace($courseData, ['revision' => (int)$courseModel->getItem($course)
    ->revision,'teacher_ids' => [$public,$private]])), ('Teachers can be updated on a published course while '
        . 'preserving the teaching snapshot'));
teacherExpect($snapshot === $db->setQuery(('SELECT presentation_json,structure_hash,published_at FROM '
    . '#__jlms_course_versions WHERE id=') . $version)->
        loadAssoc(), 'All profile changes preserve course snapshot hash and timestamp');
// LCM-04: reversible teacher trash preserves Joomla users, course links and frozen snapshots.
$beforeCourseTeachers = TeacherProfiles::selected($db, $course);
$beforeUsers = $db->setQuery('SELECT id, block FROM #__users WHERE id=' . (int) $actor->id)->loadAssoc();
$beforeSnapshot = $db->setQuery(('SELECT presentation_json,structure_hash,published_at FROM '
    . '#__jlms_course_versions WHERE id=') . $version)->loadAssoc();
teacherExpect(
    $teacherModel->changeStates([$public, $private], -2),
    'bulk teacher trash succeeds without modifying associations'
);
teacherExpect(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id IN (' . $public . ',' . $private
        . ') AND state=-2')->loadResult() === 2,
    'both teachers are trashed'
);
teacherExpect(
    TeacherProfiles::available($db, $guest, 'en-GB', [$public, $private]) === [],
    'trashed teacher profiles are excluded from public visibility'
);
// CORE-04: one foreign checkout must reject a mixed batch atomically, even
// when its first record was otherwise editable by the current administrator.
$teacherIds = [$public, $private];
$teacherSnapshot = static function () use ($db, $teacherIds): array {
    return $db->setQuery('SELECT id,state,revision FROM #__jlms_teachers WHERE id IN ('
        . implode(',', array_map('intval', $teacherIds)) . ') ORDER BY id')->loadAssocList();
};
$beforeTeacherBulk = $teacherSnapshot();
$foreignCheckout = (object) [
    'id' => $private, 'checked_out' => (int) $learner->id,
];
$db->updateObject('#__jlms_teachers', $foreignCheckout, 'id');
try {
    teacherExpect(
        !$teacherModel->changeStates([$public, $private], 0),
        'CORE-04: foreign checkout in mixed teacher batch rejects entire restoration'
    );
    teacherExpect(
        $teacherSnapshot() === $beforeTeacherBulk,
        'CORE-04: teacher checkout conflict rolls back states and revisions of prior records'
    );
} finally {
    $releaseCheckout = (object) [
        'id' => $private, 'checked_out' => 0,
    ];
    $db->updateObject('#__jlms_teachers', $releaseCheckout, 'id');
}
// CORE-04: reject malformed lifecycle selections before any write. In
// particular, a duplicate ID or a 101-record batch must not be silently
// deduplicated/truncated into an apparently successful partial operation.
$invalidTeacherBatches = [
    [[], 0, 'empty selection'],
    [[$public, $public], 0, 'duplicate ID'],
    [[(string) $public], 0, 'string ID'],
    [[0], 0, 'zero ID'],
    [range(1000000, 1000100), 0, 'oversized batch'],
    [[$public], 2, 'unsupported transition'],
];
foreach ($invalidTeacherBatches as [$invalidIds, $invalidTarget, $reason]) {
    teacherExpect(
        !$teacherModel->changeStates($invalidIds, $invalidTarget),
        'CORE-04: teacher bulk rejects ' . $reason
    );
    teacherExpect(
        $teacherSnapshot() === $beforeTeacherBulk,
        'CORE-04: rejected ' . $reason . ' retains all teacher states and revisions'
    );
}
// Forging the same bulk operation with a viewer must not reuse a privileged
// prior session or change either teacher, even with the model instance reused.
$teacherModel->setCurrentUser($learner);
teacherExpect(
    !$teacherModel->changeStates([$public, $private], 0),
    'CORE-03/04: unauthorised logged-in viewer cannot bulk restore teacher profiles'
);
$teacherModel->setCurrentUser($actor);
teacherExpect(
    $teacherSnapshot() === $beforeTeacherBulk,
    'CORE-03/04: denied viewer batch leaves teacher state and revision unchanged'
);
teacherExpect(
    !$teacherModel->changeStates([$public, 999999999], 0),
    'mixed selection with absent teacher is rolled back atomically'
);
teacherExpect(
    (int) $db->setQuery('SELECT state FROM #__jlms_teachers WHERE id=' . $public)->loadResult() === -2,
    'rollback leaves originally trashed teacher unchanged'
);
teacherExpect(
    !$teacherModel->changeStates([$public], 1),
    'direct republication from trash is rejected'
);
teacherExpect(
    $teacherModel->changeStates([$public, $private], 0),
    'bulk teacher restoration succeeds to unpublished only'
);
teacherExpect(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id IN (' . $public . ',' . $private
        . ') AND state=0')->loadResult() === 2,
    'restoration does not republish teacher profiles'
);
teacherExpect(
    TeacherProfiles::selected($db, $course) === $beforeCourseTeachers,
    'trashed and restored teachers retain all course associations'
);
teacherExpect(
    $db->setQuery('SELECT id, block FROM #__users WHERE id=' . (int) $actor->id)->loadAssoc() === $beforeUsers,
    'teacher lifecycle never changes linked Joomla user status'
);
teacherExpect(
    $db->setQuery('SELECT presentation_json,structure_hash,published_at FROM #__jlms_course_versions WHERE id='
        . $version)->loadAssoc() === $beforeSnapshot,
    'teacher lifecycle preserves immutable course snapshot'
);
teacherExpect(
    $teacherModel->changeStates([$public, $private], 1),
    'teachers are explicitly republished after restoration'
);
$teacherSelectionBefore = TeacherProfiles::selected($db, $course);
$noticesBeforeMetadataSave = $teacherNoticeCount();
teacherExpect($teacherModel->changeStates([$public], 0), 'AUT-01: unpublish an already assigned teacher');
$courseEditor = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$liveCourse = $courseEditor->getItem($course);
$editorForm = $courseEditor->getForm((array) $liveCourse, false);
$editorForm->bind((array) $liveCourse);
$teacherInput = $editorForm->getInput('teacher_ids');
teacherExpect(
    preg_match_all('/<option value="([0-9]+)"[^>]*selected/', $teacherInput, $selectedInputs) === 2
        && array_map('intval', $selectedInputs[1]) === $teacherSelectionBefore,
    'AUT-01: native edit form submits selected teachers in persisted relation order'
);
$unchangedTeachers = [
    'id' => $course, 'revision' => (int) $liveCourse->revision, 'teacher_ids_present' => '1',
    'teacher_ids' => array_map('strval', $teacherSelectionBefore),
];
teacherExpect(
    $courseEditor->save($unchangedTeachers + ['presentation_difficulty' => 'beginner']),
    'AUT-01: native course model saves unrelated metadata with unchanged unavailable teacher'
);
$editedCourse = $courseEditor->getItem($course);
teacherExpect(
    ($editedCourse->presentation_difficulty ?? null) === 'beginner'
        && TeacherProfiles::selected($db, $course) === $teacherSelectionBefore
        && $teacherNoticeCount() === $noticesBeforeMetadataSave,
    'AUT-01: metadata persists without replacing relations or queuing another assignment notice'
);
teacherExpect(
    !$courseEditor->save(array_replace($unchangedTeachers, [
        'revision' => (int) $editedCourse->revision, 'teacher_ids' => array_reverse($teacherSelectionBefore),
    ])),
    'AUT-01: changed selection cannot use unavailable teacher even when previously assigned'
);
teacherExpect(
    $db->setQuery('SELECT presentation_json,structure_hash,published_at FROM #__jlms_course_versions WHERE id='
        . $version)->loadAssoc() === $beforeSnapshot,
    'AUT-01: immutable published teaching snapshot is unchanged'
);
teacherExpect($teacherModel->changeStates([$public], 1), 'AUT-01: restore teacher fixture before next scenarios');
// LCM-04: permanent removal is a deliberate, single-record action with a
// conservative dependency gate. Native users and course history are immutable.
$linkedBefore = $db->setQuery('SELECT id, block FROM #__users WHERE id=' . (int) $actor->id)->loadAssoc();
$versionBefore = $db->setQuery(('SELECT presentation_json,structure_hash,published_at FROM '
    . '#__jlms_course_versions WHERE id=') . $version)->loadAssoc();
teacherExpect(
    !$teacherModel->purgeUnreferenced($public),
    'published teacher profile cannot be deleted permanently'
);
teacherExpect($teacherModel->changeStates([$public], -2), 'assigned teacher can be trashed');
teacherExpect(
    !$teacherModel->purgeUnreferenced($public),
    'teacher with associated courses cannot be deleted permanently'
);
teacherExpect(
    (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id=' . $public)->loadResult() === 1,
    'blocked deletion retains teacher profile'
);
teacherExpect(!$teacherModel->purgeUnreferenced(0), 'invalid teacher purge ID denied');
// Even after an association is removed, the immutable published version
// must prevent removing a previously published teacher identity.
$db->setQuery('DELETE FROM #__jlms_course_teachers WHERE course_id=' . $course . ' AND teacher_id=' . $public)
    ->execute();
teacherExpect(
    !$teacherModel->purgeUnreferenced($public),
    'frozen teacher snapshot independently blocks destructive deletion'
);
$db->setQuery('INSERT INTO #__jlms_course_teachers (course_id,teacher_id,ordering) VALUES ('
    . $course . ',' . $public . ',0)')->execute();
teacherExpect($teacherModel->changeStates([$public], 0)
    && $teacherModel->changeStates([$public], 1), 'published teacher fixture restored');
teacherExpect(
    TeacherProfiles::selected($db, $course) === $beforeCourseTeachers,
    'protected deletion does not disturb teacher ordering'
);
teacherExpect(
    $db->setQuery('SELECT id, block FROM #__users WHERE id=' . (int) $actor->id)->loadAssoc() === $linkedBefore,
    'deletion attempt never removes or blocks linked Joomla account'
);
teacherExpect(
    $db->setQuery('SELECT presentation_json,structure_hash,published_at FROM #__jlms_course_versions WHERE id='
        . $version)->loadAssoc() === $versionBefore,
    'frozen presentation remains byte-for-byte identical'
);

$linkedUserId = (int)$db->setQuery('SELECT id FROM #__users WHERE id <> ' . (int)$actor->id
    . ' ORDER BY id LIMIT 1')->loadResult();
teacherExpect($linkedUserId > 0, 'second Joomla user exists to test independent teacher account dependency');
$linkedUserBlock = (int)$db->setQuery('SELECT block FROM #__users WHERE id=' . $linkedUserId)->loadResult();
$emptyTeacher = array_replace($teacherBase, [
    'id' => 0, 'revision' => 1, 'title' => 'Disposable CI empty teacher',
    'alias' => 'disposable-ci-empty-teacher', 'user_id' => $linkedUserId, 'state' => 0,
]);
teacherExpect(
    $teacherModel->save($emptyTeacher),
    'new teacher linked to an independent Joomla account can be authored'
);
$emptyTeacherId = (int)$teacherModel->getState('teacher.id');
teacherExpect($emptyTeacherId > 0, 'empty teacher fixture created');
teacherExpect($teacherModel->changeStates([$emptyTeacherId], -2), 'empty teacher placed in trash');
$teacherLanguage = Factory::getLanguage();
$teacherLanguage->load('com_jlms', JPATH_ADMINISTRATOR, 'en-GB', true)
    || $teacherLanguage->load('com_jlms', JPATH_COMPONENT_ADMINISTRATOR, 'en-GB', true);
// LCM-04: linking a native Joomla account forbids destructive purge even
// when there are no course assignments or frozen presentation references.
teacherExpect(
    !$teacherModel->purgeUnreferenced($emptyTeacherId),
    'unassigned trashed teacher linked to a Joomla account cannot be purged'
);
$linkedAccountMessage = \Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_LINKED_ACCOUNT');
teacherExpect(
    $linkedAccountMessage !== 'COM_JLMS_TEACHER_LINKED_ACCOUNT'
    && $teacherModel->getError() === $linkedAccountMessage,
    'linked Joomla account is reported with its own translated instruction; expected ' . $linkedAccountMessage
        . '; got ' . (string) $teacherModel->getError()
);
teacherExpect(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id=' . $emptyTeacherId)->loadResult() === 1,
    'linked teacher profile survives denied purge'
);
$db->setQuery('UPDATE #__users SET block=1 WHERE id=' . $linkedUserId)->execute();
try {
    teacherExpect(
        !$teacherModel->purgeUnreferenced($emptyTeacherId),
        'blocked native Joomla account must not make linked teacher purgable'
    );
} finally {
    $db->setQuery('UPDATE #__users SET block=' . $linkedUserBlock . ' WHERE id=' . $linkedUserId)->execute();
}
teacherExpect(
    (int)$db->setQuery('SELECT user_id FROM #__jlms_teachers WHERE id=' . $emptyTeacherId)
        ->loadResult() === $linkedUserId,
    'denied purges retain teacher-to-Joomla-account reference'
);
// Explicitly unlink only the disposable teacher fixture to allow purging.
$db->setQuery('UPDATE #__jlms_teachers SET user_id=NULL WHERE id=' . $emptyTeacherId)->execute();

// Joomla multilingual associations survive outside the teacher FK graph.
$association = (object)[
    'id' => $emptyTeacherId, 'context' => 'com_jlms.teacher',
    'key' => md5('jd-learn-ci-teacher-' . $emptyTeacherId),
];
$db->insertObject('#__associations', $association);
teacherExpect(
    !$teacherModel->purgeUnreferenced($emptyTeacherId),
    'multilingual association blocks permanent teacher deletion'
);
teacherExpect(
    $teacherModel->getError() === \Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_DEPENDENCIES'),
    'other dependencies retain their existing message'
);
teacherExpect(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id=' . $emptyTeacherId)->loadResult() === 1,
    'blocked teacher purge preserves profile'
);
$db->setQuery("DELETE FROM #__associations WHERE context='com_jlms.teacher' AND id=" . $emptyTeacherId)->execute();
// LCM-04: declared third-party FK must block deletion even with CASCADE.
$externalTable = '#__jlms_ci_teacher_fk_guard';
$db->setQuery('CREATE TABLE ' . $db->quoteName($externalTable)
    . ' (teacher_id BIGINT UNSIGNED NOT NULL, note VARCHAR(40) NOT NULL,'
    . ' CONSTRAINT jlms_ci_teacher_fk FOREIGN KEY (teacher_id) REFERENCES '
    . $db->quoteName('#__jlms_teachers') . ' (id) ON DELETE CASCADE) ENGINE=InnoDB')->execute();
try {
    $db->setQuery('INSERT INTO ' . $db->quoteName($externalTable)
        . ' (teacher_id,note) VALUES (' . (int)$emptyTeacherId . ", 'must-survive')")->execute();
    teacherExpect(
        !$teacherModel->purgeUnreferenced($emptyTeacherId),
        'external FK blocks teacher purge even with ON DELETE CASCADE'
    );
    teacherExpect(
        (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id=' . (int)$emptyTeacherId)
            ->loadResult() === 1,
        'external reference denial preserves teacher'
    );
    teacherExpect(
        (int)$db->setQuery('SELECT COUNT(*) FROM ' . $db->quoteName($externalTable))->loadResult() === 1,
        'external reference denial preserves integration history'
    );
} finally {
    $db->setQuery('DROP TABLE IF EXISTS ' . $db->quoteName($externalTable))->execute();
}
teacherExpect(
    $teacherModel->purgeUnreferenced($emptyTeacherId),
    'empty unreferenced trashed teacher may be permanently deleted: ' . $teacherModel->getError()
);
teacherExpect(
    (int)$db->setQuery('SELECT COUNT(*) FROM #__jlms_teachers WHERE id=' . $emptyTeacherId)->loadResult() === 0,
    'empty teacher profile record removed'
);
teacherExpect(
    $db->setQuery('SELECT id, block FROM #__users WHERE id=' . (int) $actor->id)->loadAssoc() === $linkedBefore,
    'empty profile deletion never touches Joomla accounts'
);
// CORE-09: verify actual Joomla tag association persistence, replacement,
// rehydration and removal, not merely that the form exposes a tag field.
$teacherTypeMapping = json_decode((string) $db->setQuery(
    "SELECT field_mappings FROM #__content_types WHERE type_alias='com_jlms.teacher'"
)->loadResult(), true, 32, JSON_THROW_ON_ERROR);
teacherExpect(
    ($teacherTypeMapping['common']['core_content_item_id'] ?? '') === 'id'
    && ($teacherTypeMapping['common']['core_body'] ?? '') === 'bio'
    && ($teacherTypeMapping['common']['core_access'] ?? '') === 'access',
    'CORE-09: installer registers native teacher UCM mappings required by Joomla tag persistence'
);
$tagModel = $app->bootComponent('com_tags')->getMVCFactory()
    ->createModel('Tag', 'Administrator', ['ignore_request' => true]);
teacherExpect($tagModel->save([
    'id' => 0, 'parent_id' => 1, 'title' => 'CI teacher tag',
    'alias' => 'ci-teacher-tag', 'published' => 1, 'access' => 1,
    'language' => '*', 'description' => '',
]), 'CORE-09: create published native Joomla tag');
$tagId = (int) $tagModel->getState('tag.id');
teacherExpect($tagId > 1, 'CORE-09: native tag has a persisted identity');
$taggedTeacher = array_replace($teacherBase, [
    'id' => 0, 'revision' => 1, 'title' => 'CI tagged teacher',
    'alias' => 'ci-tagged-teacher', 'state' => 0, 'user_id' => '',
    'tags' => [$tagId],
]);
teacherExpect($teacherModel->save($taggedTeacher), 'CORE-09: teacher with native tag saved');
$taggedId = (int) $teacherModel->getState('teacher.id');
$tagAssociations = static function () use ($db, $taggedId): array {
    $q = $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias = ' . $db->quote('com_jlms.teacher'))
        ->where('content_item_id = ' . $taggedId);
    return array_map('intval', $db->setQuery($q)->loadColumn());
};
teacherExpect($tagAssociations() === [$tagId], 'CORE-09: Joomla persists tag association by teacher item ID');
// Forged tag assignments from an authenticated learner may not change the
// tag set, teacher revision or editorial authorization boundary.
$taggedBefore = (int) $db->setQuery('SELECT revision FROM #__jlms_teachers WHERE id=' . $taggedId)
    ->loadResult();
$teacherModel->setCurrentUser($learner);
teacherExpect(
    !$teacherModel->save(array_replace($taggedTeacher, [
        'id' => $taggedId, 'revision' => $taggedBefore, 'tags' => [],
    ])),
    'CORE-04/09: learner cannot forge a native Joomla teacher tag edit'
);
// CORE-04: a forged edit cannot smuggle administrative-only fields through
// a profile update. Check durable state as well as the return value, so an
// eventual post-save tag hook cannot silently mutate Joomla associations.
$protectedTeacherBefore = $db->setQuery(
    'SELECT revision,user_id,catid,state,access,language,params_json FROM #__jlms_teachers WHERE id='
    . $taggedId
)->loadAssoc();
$forgedTeacherFields = [
    ['user_id' => (int) $learner->id],
    ['catid' => $teacherCategory],
    ['state' => 1],
    ['access' => 2],
    ['language' => 'it-IT'],
    ['tags' => []],
];
foreach ($forgedTeacherFields as $forgedFields) {
    teacherExpect(
        !$teacherModel->save(array_replace($taggedTeacher, [
            'id' => $taggedId, 'revision' => $taggedBefore,
        ], $forgedFields)),
        'CORE-04: learner cannot forge teacher administrative fields'
    );
    teacherExpect(
        $db->setQuery(
            'SELECT revision,user_id,catid,state,access,language,params_json FROM #__jlms_teachers WHERE id='
            . $taggedId
        )->loadAssoc() === $protectedTeacherBefore && $tagAssociations() === [$tagId],
        'CORE-04: rejected teacher field edit preserves profile and native tag associations'
    );
}
$teacherModel->setCurrentUser($actor);
teacherExpect(
    $tagAssociations() === [$tagId]
    && (int) $db->setQuery('SELECT revision FROM #__jlms_teachers WHERE id=' . $taggedId)->loadResult()
        === $taggedBefore,
    'CORE-04/09: denied tag edit leaves associations and revision unchanged'
);
$taggedRecord = $teacherModel->getItem($taggedId);
teacherExpect(
    $taggedRecord->tags instanceof \Joomla\CMS\Helper\TagsHelper
    && $taggedRecord->tags->getTagIds($taggedId, 'com_jlms.teacher') === (string) $tagId,
    'CORE-09: editing teacher reloads the saved Joomla tag'
);
$ordinaryEdit = $taggedTeacher;
unset($ordinaryEdit['tags']);
teacherExpect($teacherModel->save(array_replace($ordinaryEdit, [
    'id' => $taggedId, 'revision' => $taggedBefore, 'bio' => 'Non-tag edit',
])), 'CORE-09: teacher save without a tags field succeeds');
teacherExpect($tagAssociations() === [$tagId], 'CORE-09: omitted tags preserve native associations');
teacherExpect($teacherModel->save(array_replace($taggedTeacher, [
    'id' => $taggedId, 'revision' => $taggedBefore + 1, 'tags' => [],
])), 'CORE-09: native teacher tag can be removed');
teacherExpect($tagAssociations() === [], 'CORE-09: removed tag association leaves no stale Joomla mapping');

// CORE-16: teacher content history snapshots the persisted Joomla tag set and
// restores it alongside editorial fields without touching assigned course versions.
$publicRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_teachers WHERE id=' . $public)->loadResult();
teacherExpect($teacherModel->save(array_replace($teacherBase, [
    'id' => $public,
    'revision' => $publicRevision,
    'title' => 'Original public teacher',
    'bio' => '<p>Earlier teacher biography</p>',
    'tags' => [$tagId],
])), 'CORE-16: assigned teacher snapshot captures native tags');
$teacherHistoryId = (int) $db->setQuery(
    $db->createQuery()->select('version_id')->from('#__history')
        ->where('item_id=' . $db->quote('com_jlms.teacher.' . $public))
        ->order('version_id DESC')
)->loadResult();
$teacherHistoryData = json_decode((string) $db->setQuery(
    $db->createQuery()->select('version_data')->from('#__history')->where('version_id=' . $teacherHistoryId)
)->loadResult(), true, 64, JSON_THROW_ON_ERROR);
teacherExpect(
    $teacherHistoryId > 0 && ($teacherHistoryData['tags'] ?? null) === [$tagId],
    'CORE-16: teacher history stores the actual persisted native tag IDs'
);
$publicRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_teachers WHERE id=' . $public)->loadResult();
teacherExpect($teacherModel->save(array_replace($teacherBase, [
    'id' => $public,
    'revision' => $publicRevision,
    'title' => 'Changed public teacher',
    'bio' => '<p>Newer teacher biography</p>',
    'tags' => [],
])), 'CORE-16: teacher edit records removal of native tags');
$latestTeacherHistory = json_decode((string) $db->setQuery(
    $db->createQuery()->select('version_data')->from('#__history')
        ->where('item_id=' . $db->quote('com_jlms.teacher.' . $public))
        ->order('version_id DESC')
)->loadResult(), true, 64, JSON_THROW_ON_ERROR);
teacherExpect(
    ($latestTeacherHistory['tags'] ?? null) === [],
    'CORE-16: teacher history distinguishes an empty tag set from missing data'
);
// Joomla Content History builds a native tokenised GET for teacher.loadhistory.
$teacherHistoryInput = $app->getInput();
$teacherHistoryInput->get->set('version_id', $teacherHistoryId);
$teacherHistoryInput->get->set(Session::getFormToken(), '1');
$teacherHistoryController = $component->getMVCFactory()->createController(
    'Teacher',
    'Administrator',
    ['option' => 'com_jlms'],
    $app,
    $teacherHistoryInput
);
$teacherHistoryRedirect = new \ReflectionProperty($teacherHistoryController, 'redirect');
$teacherHistoryInput->server->set('REQUEST_METHOD', 'POST');
$teacherHistoryPostDenied = false;
try {
    $teacherHistoryController->execute('loadhistory');
} catch (\RuntimeException $error) {
    $teacherHistoryPostDenied = $error->getCode() === 405
        && $error->getMessage() === 'COM_JLMS_METHOD_NOT_ALLOWED';
} finally {
    $teacherHistoryInput->server->set('REQUEST_METHOD', 'GET');
}
teacherExpect($teacherHistoryPostDenied, 'CORE-16: the native restore action refuses POST');
teacherExpect(
    $teacherHistoryController->execute('loadhistory') === true,
    'CORE-16: native teacher history restore action succeeds'
);
$teacherRedirectUrl = $teacherHistoryRedirect->getValue($teacherHistoryController);
parse_str((string) parse_url($teacherRedirectUrl, PHP_URL_QUERY), $teacherRedirect);
teacherExpect(
    ($teacherRedirect['view'] ?? null) === 'teacher' && ($teacherRedirect['layout'] ?? null) === 'edit'
        && (int) ($teacherRedirect['id'] ?? 0) === $public,
    'CORE-16: restore returns to the same teacher edit layout'
);
$teacherHistoryInput->get->set('version_id', 0);
teacherExpect(
    $teacherHistoryController->execute('loadhistory') === false
        && str_contains($teacherHistoryRedirect->getValue($teacherHistoryController), 'view=teachers'),
    'CORE-16: a missing history revision redirects to the teacher list'
);
$restoredTeacher = $db->setQuery('SELECT title,bio FROM #__jlms_teachers WHERE id=' . $public)->loadObject();
$restoredTeacherTags = array_map('intval', $db->setQuery(
    $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias=' . $db->quote('com_jlms.teacher'))->where('content_item_id=' . $public)
)->loadColumn());
teacherExpect(
    $restoredTeacher && $restoredTeacher->title === 'Original public teacher'
        && str_contains($restoredTeacher->bio, 'Earlier teacher biography')
        && $restoredTeacherTags === [$tagId],
    'CORE-16: restore reinstates teacher fields and native Joomla tags'
);
teacherExpect(
    $db->setQuery('SELECT presentation_json,structure_hash,published_at FROM #__jlms_course_versions WHERE id='
        . $version)->loadAssoc() === $beforeSnapshot,
    'CORE-16: teacher history restore leaves the assigned course version immutable'
);
$teacherHistoryCheckoutUserId = (int) $db->setQuery(
    'SELECT id FROM #__users WHERE id <> ' . (int) $app->getIdentity()->id . ' ORDER BY id LIMIT 1'
)->loadResult();
$teacherBeforeDeniedHistoryRestore = $db->setQuery(
    'SELECT title,bio,state,revision,checked_out,user_id FROM #__jlms_teachers WHERE id=' . $public
)->loadAssoc();
$teacherTagsBeforeDeniedHistoryRestore = array_map('intval', $db->setQuery(
    $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
        ->where('type_alias=' . $db->quote('com_jlms.teacher'))->where('content_item_id=' . $public)->order('tag_id')
)->loadColumn());
$teacherHistoryCountBeforeDeniedRestore = (int) $db->setQuery(
    "SELECT COUNT(*) FROM #__history WHERE item_id='com_jlms.teacher." . $public . "'"
)->loadResult();
$db->setQuery(
    'UPDATE #__jlms_teachers SET checked_out=' . $teacherHistoryCheckoutUserId . ' WHERE id=' . $public
)->execute();
try {
    $deniedTeacherHistoryRestore = $teacherModel->loadHistory($teacherHistoryId);
} finally {
    $db->setQuery('UPDATE #__jlms_teachers SET checked_out=NULL WHERE id=' . $public)->execute();
}
teacherExpect(
    $teacherHistoryCheckoutUserId > 0 && !$deniedTeacherHistoryRestore
        && $teacherBeforeDeniedHistoryRestore === $db->setQuery(
            'SELECT title,bio,state,revision,checked_out,user_id FROM #__jlms_teachers WHERE id=' . $public
        )->loadAssoc()
        && $teacherTagsBeforeDeniedHistoryRestore === array_map('intval', $db->setQuery(
            $db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
                ->where('type_alias=' . $db->quote('com_jlms.teacher'))->where('content_item_id=' . $public)
                ->order('tag_id')
        )->loadColumn())
        && $teacherHistoryCountBeforeDeniedRestore === (int) $db->setQuery(
            "SELECT COUNT(*) FROM #__history WHERE item_id='com_jlms.teacher." . $public . "'"
        )->loadResult()
        && $db->setQuery('SELECT presentation_json,structure_hash,published_at FROM #__jlms_course_versions WHERE id='
            . $version)->loadAssoc() === $beforeSnapshot,
    'CORE-16: teacher restore denied during another editor checkout preserves fields, tags, history and version'
);
$publicRevision = (int) $db->setQuery('SELECT revision FROM #__jlms_teachers WHERE id=' . $public)->loadResult();
teacherExpect($teacherModel->save(array_replace($teacherBase, [
    'id' => $public, 'revision' => $publicRevision, 'title' => 'Updated public teacher', 'tags' => [],
])), 'CORE-16: fixture teacher tags can be removed after history restore');

$contactField = (object) [
    'type' => 'url', 'rawvalue' => 'mailto:teacher+test@example.invalid',
    'value' => '<a href="mailto:teacher+test@example.invalid">teacher+test@example.invalid</a>',
    'fieldparams' => new \Joomla\Registry\Registry(['schemes' => ['https', 'mailto']]),
];
teacherExpect(
    str_contains(
        \Jlms\Component\Jlms\Site\Helper\TeacherDisplay::fieldHtml($contactField),
        'href="mailto:teacher+test@example.invalid"'
    ),
    'A Joomla teacher URL field explicitly allowing mailto produces a usable contact link'
);
$contactField->fieldparams = new \Joomla\Registry\Registry(['schemes' => ['https']]);
teacherExpect(
    !str_contains(\Jlms\Component\Jlms\Site\Helper\TeacherDisplay::fieldHtml($contactField), 'href="mailto:'),
    'Teacher field link policy still respects the field configuration'
);

file_put_contents($fixture, json_encode(['course' => $course,'version' => $version,'ids'
    => [$public,$private],'public' => $public,'private' => $private,'teacher_category'
        => $teacherCategory,'snapshot' => $snapshot], JSON_THROW_ON_ERROR));
echo json_encode(['teacher_checks' => $checks,'status' => 'passed']) . PHP_EOL;
