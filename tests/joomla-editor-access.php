<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-editor-access.functions.php';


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

require_once __DIR__ . '/helpers/joomla-editor-access.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-editor-access.bootstrap-defines-02.php';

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


use Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess as EditorAccess;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;
$checks = 0;

$fixture = dirname($root) . '/editor-access-fixture.json';
if (($argv[2] ?? '') === 'retained') {
    $f = json_decode(file_get_contents($fixture), true, 32, JSON_THROW_ON_ERROR);
    $user = new \Joomla\CMS\User\User((int)$f['user']);
    $list = $factory->createModel('Courses', 'Administrator', ['ignore_request' => true]);
    $list->setCurrentUser($user);
    $list->setState('list.limit', 100);
    $list->setState('list.start', 0);
    $ids = array_map(static fn($r)=>(int)$r->id, $list->getItems());
    editorExpect(
        in_array($f['allowed'], $ids, true) && !in_array($f['denied'], $ids, true),
        'Category grants and record denies survive reinstall'
    );
    editorExpect((int)$db->setQuery('SELECT checked_out FROM #__jlms_courses WHERE id=' . (int)$f['locked'])
        ->loadResult() === $f['user'], 'Other-operator checkout preserved');
    echo json_encode(['editor_access_retention_checks' => $checks,'status' => 'passed']) . PHP_EOL;
    exit;
}
$groupModel = $app->bootComponent('com_users')->getMVCFactory()->createModel(
    'Group',
    'Administrator',
    ['ignore_request' => true]
);
if (!$groupModel->save(['id' => 0,'parent_id' => 2,'title' => 'CI category course editor'])) {
    throw new RuntimeException($groupModel->getError());
}
$group = (int)$groupModel->getState('group.id');
if (!$groupModel->save(['id' => 0,'parent_id' => 2,'title' => 'CI editor backend entry'])) {
    throw new RuntimeException($groupModel->getError());
}
$backend = (int)$groupModel->getState('group.id');
$asset = new \Joomla\CMS\Table\Asset($db);
$asset->loadByName('root.1');
$rules = json_decode($asset->rules, true);
$rules['core.login.admin'][(string)$backend] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName('com_jlms');
$rules = json_decode($asset->rules, true);
$rules['core.manage'][(string)$backend] = true;
$rulesBeforeDirectoryTest = json_encode($rules, JSON_THROW_ON_ERROR);
$rules['jlms.teachers.manage'][(string)$backend] = false;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$user = new \Joomla\CMS\User\User();
$userData = ['name' => 'CI category editor','username' => 'cieditor','email' => 'cieditor@example.invalid'
    ,'password' => 'Ci-only-Editor-Password-2026','password2' => 'Ci-only-Editor-Password-2026','groups' => [2
    ,$group,$backend],'block' => 0,'activation' => ''];
if (!$user->bind($userData) || !$user->save()) {
    throw new RuntimeException('Editor user failed');
}
$user = new \Joomla\CMS\User\User((int)$user->id);
$categoryModel = $app->bootComponent('com_categories')->getMVCFactory()->createModel(
    'Category',
    'Administrator',
    ['ignore_request' => true]
);
$categories = [];
foreach (['allowed','other','owned','trash'] as $name) {
    if (
        !$categoryModel->save(['id' => 0,'parent_id' => 1,'extension' => 'com_jlms.course','title' => 'Editor '
        . $name,'alias' => 'editor-' . $name,'published' => $name === 'trash' ? -2 : 1,'language' => '*'
        ,'access' => 1])
    ) {
        throw new RuntimeException($categoryModel->getError());
    }
    $categories[$name] = (int)$categoryModel->getState('category.id');
}
foreach (['allowed' => ['core.create','core.edit'],'owned' => ['core.edit.own']] as $name => $actions) {
    $asset->loadByName('com_jlms.course.category.' . $categories[$name]);
    $rules = json_decode($asset->rules, true);
    foreach ($actions as $action) {
        $rules[$action][(string)$group] = true;
    }
    $asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
    $asset->store();
}
$user = EditorAccess::fresh($user);
// CORE-20: Joomla bind() retains references. Searching by teacher ID must
// never replace the restricted editor's identity in the ownership predicate.
editorExpect(
    $user->authorise('core.manage', 'com_jlms') && !$user->authorise('jlms.teachers.manage', 'com_jlms'),
    'Restricted directory fixture has backend access but no global teacher management'
);
$teacherFixture = $db->setQuery(
    'SELECT id, created_by FROM #__jlms_teachers WHERE alias = ' . $db->quote('private-teacher')
)->loadObject();
editorExpect(
    $teacherFixture !== null && (int) $teacherFixture->id !== (int) $user->id,
    'Teacher and editor identifiers are distinct'
);
$ownedTeacher = (object) ['id' => (int) $teacherFixture->id, 'created_by' => (int) $user->id];
try {
    $db->updateObject('#__jlms_teachers', $ownedTeacher, 'id');
    $directory = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
    $directory->setCurrentUser($user);
    $directory->setState('filter.search', 'id:' . $ownedTeacher->id);
    $teacherItems = $directory->getItems();
    editorExpect(
        is_array($teacherItems) && array_map(static fn($row): int => (int) $row->id, $teacherItems)
            === [$ownedTeacher->id],
        'Owned teacher remains visible when filtering by its exact ID'
    );
} finally {
    $ownedTeacher->created_by = (int) $teacherFixture->created_by;
    $db->updateObject('#__jlms_teachers', $ownedTeacher, 'id');
}
$directory = $factory->createModel('Teachers', 'Administrator', ['ignore_request' => true]);
$directory->setCurrentUser($user);
$directory->setState('filter.search', 'id:' . $ownedTeacher->id);
editorExpect($directory->getItems() === [], 'Foreign teacher is excluded from exact-ID search');
$asset->loadByName('com_jlms');
$asset->rules = $rulesBeforeDirectoryTest;
$asset->store();
$user = EditorAccess::fresh($user);
editorExpect(
    !$user->authorise('core.create', 'com_jlms') && EditorAccess::canCreate($db, $user),
    'Category-only create grant reaches the editor'
);
editorExpect(EditorAccess::canCreate(
    $db,
    $user,
    $categories['allowed']
) && !EditorAccess::canCreate(
    $db,
    $user,
    $categories['other']
), 'Create scope remains category specific');
$asset->loadByName('com_jlms.course.category.' . $categories['trash']);
$trashRules = json_decode($asset->rules, true);
$trashRules['core.create'][(string)$group] = true;
$asset->rules = json_encode($trashRules, JSON_THROW_ON_ERROR);
$asset->store();
$user = EditorAccess::fresh($user);
editorExpect(
    !$user->authorise('core.create', 'com_jlms')
    && $user->authorise('core.create', 'com_jlms.course.category.' . $categories['trash'])
    && !EditorAccess::canCreate($db, $user, $categories['trash']),
    'native category ACL alone cannot enable creating in a trashed category'
);

$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$base = ['id' => 0,'revision' => 1,'title' => '','alias' => '','catid' => 0,'language' => '*',
    'catalog_access' => 1,'content_access' => 2,'enrollment_mode' => 'auto','presentation_description' =>
     '<p>Course presentation for the publication fixture.</p>', 'summary' => 'Editor access fixture'];
$courses = [];
foreach (
    ['allowed1' => 'allowed','allowed2' => 'allowed','denied' => 'allowed','foreign' => 'other','own'
    => 'owned','other_owner' => 'owned','locked' => 'other'] as $name => $category
) {
    editorExpect($model->save(array_replace(
        $base,
        ['title' => 'Editor ' . $name,'alias' => 'editor-' . $name,'catid' => $categories[$category]]
    )), 'Fixture course saved');
    $courses[$name] = (int)$model->getState('course.id');
}
$change = (object)['id' => $courses['own'],'created_by' => (int)$user->id];
$db->updateObject('#__jlms_courses', $change, 'id');
$asset->loadByName('com_jlms.course.' . $courses['denied']);
$rules = json_decode($asset->rules, true);
$rules['core.edit'][(string)$group] = false;
$rules['core.edit.own'][(string)$group] = false;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$change = (object)['id' => $courses['locked'],'checked_out' => (int)$user->id,'checked_out_time' =>
     gmdate('Y-m-d H:i:s')];
$db->updateObject('#__jlms_courses', $change, 'id');
$list = $factory->createModel('Courses', 'Administrator', ['ignore_request' => true]);
$list->setCurrentUser($user);
$list->setState('list.limit', 2);
$list->setState('list.start', 0);
$expected = [$courses['allowed1'],$courses['allowed2'],$courses['own']];
sort($expected);
$first = $list->getItems();
editorExpect(count($first) === 2 && (int)$list->getTotal() === 3, 'Pagination total contains only editable records');
$list->setState('list.start', 2);
$second = $list->getItems();
$actual = array_map(static fn($r)=>(int)$r->id, array_merge($first, $second));
sort($actual);
editorExpect($actual === $expected, 'All pages honour category grant, edit-own and explicit record deny');

// CORE-04: source and destination category grants do not override a direct
// record deny during bulk reassignment. This is a real Joomla ACL matrix.
$sourceCategoryAsset = 'com_jlms.course.category.' . $categories['allowed'];
$destinationCategoryAsset = 'com_jlms.course.category.' . $categories['other'];
$asset->loadByName($sourceCategoryAsset);
$sourceRulesBefore = $asset->rules;
$sourceRules = json_decode($sourceRulesBefore, true);
$sourceRules['core.delete'][(string) $group] = true;
$asset->rules = json_encode($sourceRules, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName($destinationCategoryAsset);
$destinationRulesBefore = $asset->rules;
$destinationRules = json_decode($destinationRulesBefore, true);
$destinationRules['core.edit'][(string) $group] = true;
$destinationRules['core.create'][(string) $group] = true;
$asset->rules = json_encode($destinationRules, JSON_THROW_ON_ERROR);
$asset->store();
try {
    $recordDenied = false;
    try {
        $service = $component->getCategoryReassignmentService();
        $review = $service->inspect($user, $categories['allowed']);
        $service->reassign(
            $user,
            $categories['allowed'],
            ['courses' => $categories['other']],
            $review['review_token']
        );
    } catch (\RuntimeException $error) {
        $recordDenied = $error->getCode() === 403;
    }
    editorExpect($recordDenied, 'record-level deny blocks batch despite source/destination category grants');
    $courseIds = implode(',', array_map('intval', [
        $courses['allowed1'], $courses['allowed2'], $courses['denied']
    ]));
    editorExpect(
        (int) $db->setQuery('SELECT COUNT(*) FROM #__jlms_courses WHERE id IN (' . $courseIds
            . ') AND catid=' . (int) $categories['allowed'])->loadResult() === 3,
        'record-level deny rolls back all categories, not just the denied course'
    );
} finally {
    $asset->loadByName($destinationCategoryAsset);
    $asset->rules = $destinationRulesBefore;
    $asset->store();
    $asset->loadByName($sourceCategoryAsset);
    $asset->rules = $sourceRulesBefore;
    $asset->store();
}

// CORE-03/04: bulk lifecycle actions must be all-or-nothing when a
// selection contains a record explicitly denied by Joomla ACL. The first
// course is editable; the later record has a direct core.edit deny.
$asset->loadByName($sourceCategoryAsset);
$stateRulesBefore = $asset->rules;
$stateRules = json_decode($stateRulesBefore, true, 32, JSON_THROW_ON_ERROR);
$stateRules['core.edit.state'][(string) $group] = true;
$asset->rules = json_encode($stateRules, JSON_THROW_ON_ERROR);
$asset->store();
$bulkModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$bulkModel->setCurrentUser($user);
$bulkActor = EditorAccess::fresh($user);
editorExpect(
    $bulkActor->authorise('core.edit', 'com_jlms.course.' . $courses['allowed1'])
    && $bulkActor->authorise('core.edit.state', 'com_jlms.course.' . $courses['allowed1']),
    'CORE-04: first course in mixed batch is genuinely authorized before record denial'
);
$bulkIds = [$courses['allowed1'], $courses['denied']];
$bulkBefore = $db->setQuery(
    'SELECT id,state,revision,admissions_open,delivery_enabled FROM #__jlms_courses WHERE id IN ('
    . implode(',', array_map('intval', $bulkIds)) . ') ORDER BY id'
)->loadAssocList();
try {
    editorExpect(
        !$bulkModel->changeStates($bulkIds, -2),
        'CORE-04: mixed record-level allow and explicit deny rejects whole course lifecycle batch'
    );
    editorExpect(
        $db->setQuery('SELECT id,state,revision,admissions_open,delivery_enabled'
            . ' FROM #__jlms_courses WHERE id IN (' . implode(',', $bulkIds) . ') ORDER BY id')
            ->loadAssocList() === $bulkBefore,
        'CORE-04: denied course does not leave an earlier allowed record changed or incremented'
    );
    // An already acquired editor view must not permit a new batch after the
    // category's state-edit grant is withdrawn in that same Joomla session.
    $asset->rules = $stateRulesBefore;
    $asset->store();
    editorExpect(
        !$bulkModel->changeStates([$courses['allowed1']], -2),
        'CORE-03/04: same-session state permission revocation denies previously editable course'
    );
    editorExpect(
        $db->setQuery('SELECT id,state,revision,admissions_open,delivery_enabled'
            . ' FROM #__jlms_courses WHERE id IN (' . implode(',', $bulkIds) . ') ORDER BY id')
            ->loadAssocList() === $bulkBefore,
        'CORE-03/04: revocation preserves the whole course lifecycle snapshot'
    );
} finally {
    $asset->loadByName($sourceCategoryAsset);
    $asset->rules = $stateRulesBefore;
    $asset->store();
}

// CORE-04: the teacher lifecycle batch must apply the same edit-own rule as
// the single-record editor while remaining atomic when a later record is denied.
$teacherCategoryModel = $app->bootComponent('com_categories')->getMVCFactory()->createModel(
    'Category',
    'Administrator',
    ['ignore_request' => true]
);
editorExpect($teacherCategoryModel->save([
    'id' => 0,
    'parent_id' => 1,
    'extension' => 'com_jlms.teacher',
    'title' => 'Editor teachers',
    'alias' => 'editor-teachers',
    'published' => 1,
    'language' => '*',
    'access' => 1,
]), 'CORE-04: delegated teacher category fixture saved');
$teacherCategory = (int) $teacherCategoryModel->getState('category.id');
$asset->loadByName('com_jlms');
$teacherComponentRulesBefore = $asset->rules;
$teacherComponentRules = json_decode($teacherComponentRulesBefore, true, 32, JSON_THROW_ON_ERROR);
$teacherComponentRules['jlms.teachers.manage'][(string) $group] = true;
$asset->rules = json_encode($teacherComponentRules, JSON_THROW_ON_ERROR);
$asset->store();
$asset->loadByName('com_jlms.teacher.category.' . $teacherCategory);
$teacherCategoryRules = json_decode($asset->rules, true, 32, JSON_THROW_ON_ERROR);
$teacherCategoryRules['core.create'][(string) $group] = true;
$asset->rules = json_encode($teacherCategoryRules, JSON_THROW_ON_ERROR);
$asset->store();
$teacherModel = $factory->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
$teacherBase = [
    'id' => 0,
    'revision' => 1,
    'title' => 'Delegated teacher',
    'alias' => 'delegated-teacher',
    'catid' => $teacherCategory,
    'bio' => '',
    'language' => '*',
    'access' => 1,
    'state' => 1,
];
editorExpect($teacherModel->save($teacherBase), 'CORE-04: first teacher record saved');
$ownTeacher = (int) $teacherModel->getState('teacher.id');
$teacherBase['title'] = 'Denied teacher';
$teacherBase['alias'] = 'denied-teacher';
editorExpect($teacherModel->save($teacherBase), 'CORE-04: second teacher record saved');
$deniedTeacher = (int) $teacherModel->getState('teacher.id');
$ownTeacherUpdate = (object) ['id' => $ownTeacher, 'created_by' => (int) $user->id, 'user_id' => (int) $user->id];
$db->updateObject('#__jlms_teachers', $ownTeacherUpdate, 'id');
$deniedTeacherUpdate = (object) ['id' => $deniedTeacher, 'created_by' => (int) $operator->id, 'user_id' => 0];
$db->updateObject('#__jlms_teachers', $deniedTeacherUpdate, 'id');
foreach ([$ownTeacher => true, $deniedTeacher => false] as $teacherId => $isOwn) {
    $asset->loadByName('com_jlms.teacher.' . $teacherId);
    $rules = json_decode($asset->rules, true, 32, JSON_THROW_ON_ERROR);
    $rules['core.edit'][(string) $group] = false;
    $rules['core.edit.own'][(string) $group] = $isOwn;
    $rules['core.edit.state'][(string) $group] = true;
    $asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
    $asset->store();
}
$teacherModel->setCurrentUser($user);
$ownTeacherActor = EditorAccess::fresh($user);
$ownTeacherRecord = (object) ['id' => $ownTeacher, 'created_by' => (int) $user->id, 'user_id' => (int) $user->id];
editorExpect(
    !$ownTeacherActor->authorise('core.edit', 'com_jlms.teacher.' . $ownTeacher)
    && $ownTeacherActor->authorise('core.edit.own', 'com_jlms.teacher.' . $ownTeacher)
    && TeacherProfiles::canEdit($ownTeacherActor, $ownTeacherRecord),
    'CORE-04: delegated teacher has edit-own but not general record edit'
);
editorExpect(
    $teacherModel->changeStates([$ownTeacher], 0),
    'CORE-04: edit-own permission authorizes its teacher lifecycle transition'
);
$teacherBatchBefore = $db->setQuery('SELECT id,state,revision FROM #__jlms_teachers WHERE id IN ('
    . $ownTeacher . ',' . $deniedTeacher . ') ORDER BY id')->loadAssocList();
editorExpect(
    !$teacherModel->changeStates([$ownTeacher, $deniedTeacher], -2),
    'CORE-04: mixed teacher batch denies a later record without edit-own'
);
editorExpect(
    $db->setQuery('SELECT id,state,revision FROM #__jlms_teachers WHERE id IN ('
        . $ownTeacher . ',' . $deniedTeacher . ') ORDER BY id')->loadAssocList() === $teacherBatchBefore,
    'CORE-04: denied mixed teacher batch rolls back the authorized earlier record'
);
// Exercise the single-record TeacherModel::save() path, not only the shared
// authorization helper and the bulk lifecycle endpoint. A delegated editor may
// change their own profile but cannot smuggle administrator-only fields.
$teacherComponentRules = json_decode($teacherComponentRulesBefore, true, 32, JSON_THROW_ON_ERROR);
$teacherComponentRules['jlms.teachers.manage'][(string) $group] = false;
$asset->loadByName('com_jlms');
$asset->rules = json_encode($teacherComponentRules, JSON_THROW_ON_ERROR);
$asset->store();
$ownTeacherBefore = $db->setQuery(
    'SELECT id,title,alias,revision,catid,user_id,state,access,language FROM #__jlms_teachers WHERE id='
    . $ownTeacher
)->loadAssoc();
editorExpect(
    $teacherModel->save([
        'id' => $ownTeacher,
        'revision' => (int) $ownTeacherBefore['revision'],
        'title' => 'Delegated self edit',
        'alias' => 'delegated-self-edit',
        'catid' => $teacherCategory,
        'state' => 0,
        'access' => 2,
        'language' => 'it-IT',
        'user_id' => (int) $operator->id,
        'tags' => [],
    ]),
    'CORE-04: edit-own authorizes editing the delegated editor’s own teacher profile'
);
$ownTeacherAfter = $db->setQuery(
    'SELECT id,title,alias,revision,catid,user_id,state,access,language FROM #__jlms_teachers WHERE id='
    . $ownTeacher
)->loadAssoc();
editorExpect(
    $ownTeacherAfter['title'] === 'Delegated self edit'
    && $ownTeacherAfter['alias'] === 'delegated-self-edit'
    && (int) $ownTeacherAfter['revision'] > (int) $ownTeacherBefore['revision']
    && (int) $ownTeacherAfter['catid'] === (int) $ownTeacherBefore['catid']
    && (int) $ownTeacherAfter['user_id'] === (int) $user->id
    && (int) $ownTeacherAfter['state'] === (int) $ownTeacherBefore['state']
    && (int) $ownTeacherAfter['access'] === (int) $ownTeacherBefore['access']
    && $ownTeacherAfter['language'] === $ownTeacherBefore['language'],
    'CORE-04: self edit preserves category, owner, publication, access and language fields'
);
$deniedTeacherBefore = $db->setQuery(
    'SELECT id,title,alias,revision,catid,user_id,state,access,language FROM #__jlms_teachers WHERE id='
    . $deniedTeacher
)->loadAssoc();
editorExpect(
    !$teacherModel->save([
        'id' => $deniedTeacher,
        'revision' => (int) $deniedTeacherBefore['revision'],
        'title' => 'Forged other profile edit',
        'alias' => 'forged-other-profile-edit',
        'catid' => $teacherCategory,
    ]),
    'CORE-04: edit-own cannot modify another owner’s teacher profile'
);
editorExpect(
    $db->setQuery(
        'SELECT id,title,alias,revision,catid,user_id,state,access,language FROM #__jlms_teachers WHERE id='
        . $deniedTeacher
    )->loadAssoc() === $deniedTeacherBefore,
    'CORE-04: denied other-profile edit preserves all persisted teacher fields'
);
$asset->loadByName('com_jlms');
$asset->rules = $teacherComponentRulesBefore;
$asset->store();
$teacherModel->setCurrentUser($operator);

// Do not leak this delegated management grant into later integration fixtures.
$asset->loadByName('com_jlms');
$asset->rules = $teacherComponentRulesBefore;
$asset->store();
$teacherModel->setCurrentUser($operator);

// The same model and user objects must not retain cached records after ACL revocation.
$asset->loadByName('com_jlms.course.category.' . $categories['allowed']);
$savedRules = $asset->rules;
$rules = json_decode($savedRules, true);
$rules['core.edit'][(string)$group] = false;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$list->setState('list.start', 0);
editorExpect(
    (int)$list->getTotal() === 1 && count($list->getItems()) === 1,
    'Same-session category revoke invalidates native list cache scope'
);
$asset->rules = $savedRules;
$asset->store();
editorExpect((int)$list->getTotal() === 3, 'Native grant restoration refreshes list total');
$before = $db->setQuery('SELECT revision,title FROM #__jlms_courses WHERE id=' . $courses['locked'])->loadAssoc();
editorExpect(!$model->save(array_replace(
    $base,
    ['id' => $courses['locked'],'revision' => 1,'title' => 'Forbidden lock overwrite','catid' => $categories['other']]
)), 'Other-operator checkout cannot be bypassed even by direct model save');
editorExpect($model->getError() === \Joomla\CMS\Language\Text::_('COM_JLMS_COURSE_CHECKED_OUT') && $db->
    setQuery('SELECT revision,title FROM #__jlms_courses WHERE id=' . $courses['locked'])->
    loadAssoc() === $before, 'Checkout refusal is specific and preserves course');
$model->setCurrentUser($user);
editorExpect($model->save(array_replace($base, ['title' => 'Editor delegated save','alias' =>
     'editor-delegated-save','catid' => $categories['allowed'],'presentation_description' =>
     ''])), 'Native save accepts category delegate without global create');
$delegated = (int)$model->getState('course.id');
editorExpect(!$model->save(array_replace(
    $base,
    ['title' => 'Wrong category','alias' => 'wrong-category','catid' => $categories['other']]
)), 'Forged create outside category scope denied');
$model->setCurrentUser($actor);
editorExpect(!$model->save(array_replace(
    $base,
    ['title' => 'Trash category','alias' => 'trash-category','catid' => $categories['trash']]
)), 'Trashed category cannot accept course creation');
$imageEdit = array_replace($base, ['id' => $courses['allowed1'],'revision' => 1,'title' =>
     'Editor allowed1','alias' => 'editor-allowed1','catid' => $categories['allowed'],
    'presentation_image' => 'https://example.invalid/image.png','presentation_image_alt' => 'Cover']);
editorExpect(
    !$model->save($imageEdit) && $model->getError() === \Joomla\CMS\Language\Text::_('COM_JLMS_COURSE_IMAGE_INVALID'),
    'Image validation retains actionable error'
);
$validation = array_replace($base, [
    'title' => 'Editorial validation fixture',
    'alias' => 'editorial-validation-fixture',
    'catid' => $categories['allowed'],
    'presentation_description' => '<p>Course presentation for the publication fixture.</p>', 'summary' => str_repeat(
        'è',
        500
    ),
]);
editorExpect($model->save($validation), '500 Unicode characters accepted without truncation');
$validationId = (int) $model->getState('course.id');
$validation['id'] = $validationId;
editorExpect($model->getItem($validationId)->summary === $validation['summary'], 'Unicode summary stored verbatim');
$tooLong = array_replace($validation, ['presentation_description' =>
     '<p>Course presentation for the publication fixture.</p>', 'summary' => $validation['summary'] . 'è']);
editorExpect(
    !$model->save($tooLong) && $model->getError() === \Joomla\CMS\Language\Text::_('COM_JLMS_COURSE_SUMMARY_TOO_LONG'),
    '501 characters rejected with actionable message'
);
editorExpect((int) $model->getItem($validationId)->revision === 1, 'Invalid summary does not increment revision');
$duplicate = array_replace($validation, ['id' => 0, 'alias' => 'Editorial Validation Fixture']);
editorExpect(
    !$model->save($duplicate) && $model->getError() === \Joomla\CMS\Language\Text::_('COM_JLMS_COURSE_ALIAS_DUPLICATE'),
    'Duplicate normalized alias rejected in the same category and language'
);
editorExpect(
    $model->save(array_replace($duplicate, ['catid' => $categories['other']])),
    'Alias can be reused in another category'
);
$legacy = str_repeat('è', 501) . "\nLegacy";
$legacyRecord = (object) ['id' => $validationId, 'presentation_description' =>
     '<p>Course presentation for the publication fixture.</p>', 'summary' => $legacy];
$db->updateObject('#__jlms_courses', $legacyRecord, 'id');
$validation['summary'] = str_replace("\n", "\r\n", $legacy);
editorExpect(
    $model->save($validation) && $model->getItem($validationId)->summary === $legacy,
    'An unchanged legacy summary survives a normal browser round-trip'
);
$validation['revision'] = 2;
$validation['summary'] = 'Shortened description';
editorExpect(
    $model->save($validation) && $model->getItem($validationId)->summary === $validation['summary'],
    'Legacy summary can be shortened'
);
// DAT-01: boundary and invalid reference checks at the server write boundary.
$validation['revision'] = (int) $model->getItem($validationId)->revision;
$validation['title'] = str_repeat('è', 255);
editorExpect($model->save($validation), 'DAT-01: title of 255 Unicode characters accepted');
$stored = $model->getItem($validationId);
editorExpect($stored->title === $validation['title'], 'DAT-01: maximum title stored without truncation');
$validation['revision'] = (int) $stored->revision;
$invalidEditorialCases = [
    ['title' => ''],
    ['title' => '   '],
    ['title' => str_repeat('è', 256)],
    ['language' => 'zz-ZZ'],
    ['catalog_access' => 2147483647],
    ['content_access' => 2147483647],
    ['catid' => 2147483647],
];
foreach ($invalidEditorialCases as $invalidEditorial) {
    editorExpect(
        !$model->save(array_replace($validation, $invalidEditorial)),
        'DAT-01: invalid editorial value rejected: ' . array_key_first($invalidEditorial)
    );
    $unchanged = $model->getItem($validationId);
    editorExpect(
        $unchanged->title === $stored->title && (int) $unchanged->revision === (int) $stored->revision,
        'DAT-01: invalid editorial input does not mutate the course or its revision'
    );
}
// #2114: the normal editor must not preselect a replacement for a stored trashed category.
editorExpect($categoryModel->save([
    'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.course',
    'title' => 'Category recovery fixture', 'alias' => 'category-recovery-fixture',
    'published' => 1, 'language' => '*', 'access' => 1,
]), 'Recovery category initially available');
$recoveryCategory = (int) $categoryModel->getState('category.id');
$recoveryData = array_replace($base, [
    'title' => 'Course needing category recovery', 'alias' => 'course-category-recovery', 'catid' => $recoveryCategory,
]);
$model->setCurrentUser($actor);
editorExpect($model->save($recoveryData), 'Course saved before its category was trashed');
$recoveryData['id'] = (int) $model->getState('course.id');
$categorySelection = [$recoveryCategory];
$categoryInput = $app->getInput();
$previousExtension = $categoryInput->get('extension');
$categoryInput->set('extension', 'com_jlms.course');
try {
    editorExpect(
        $categoryModel->publish($categorySelection, -2),
        'Native category trash succeeds for referenced fixture'
    );
} finally {
    $categoryInput->set('extension', $previousExtension);
}
$recoveryRow = $model->getItem($recoveryData['id']);
$recoveryForm = $model->getForm([], false);
$recoveryForm->bind((array) $recoveryRow);
$categoryDom = new \DOMDocument();
$categoryDom->loadHTML($recoveryForm->getInput('catid'), LIBXML_NOERROR | LIBXML_NOWARNING);
$categoryXPath = new \DOMXPath($categoryDom);
$selected = $categoryXPath->query('//select[@name="jform[catid]"]/option[@selected]');
$replacement = $categoryXPath->query('//select[@name="jform[catid]"]/option[@value="'
    . (int) $categories['other'] . '"]');
editorExpect(
    $selected->length === 1
    && (int) $selected->item(0)->getAttribute('value') === $recoveryCategory
    && trim($selected->item(0)->textContent) === \Joomla\CMS\Language\Text::_(
        'COM_JLMS_COURSE_CURRENT_CATEGORY_UNAVAILABLE'
    )
    && $replacement->length === 1,
    'Unavailable category stays selected and named; a valid replacement is available but not preselected'
);
$recoveryData['summary'] = 'Unrelated editorial edit';
editorExpect(!$model->save($recoveryData), 'Unrelated edit with invalid category is rejected');
$persistedRecovery = $model->getItem($recoveryData['id']);
editorExpect(
    (int) $persistedRecovery->catid === $recoveryCategory
    && (int) $persistedRecovery->revision === (int) $recoveryRow->revision,
    'Rejected edit leaves category and revision unchanged'
);
$recoveryData['catid'] = (int) $categories['other'];
editorExpect(
    $model->save($recoveryData)
    && (int) $model->getItem($recoveryData['id'])->catid === (int) $categories['other'],
    'An explicit valid replacement still saves'
);
// Keep this regression's draft out of the shared HTTP fixtures.
$recoveryId = (int) $recoveryData['id'];
editorExpect($model->changeStates([$recoveryId], -2), 'Recovery fixture can be trashed after the regression');
$trashedRecovery = $model->getItem($recoveryId);
editorExpect(
    $model->purgeEmpty($recoveryId, (int) $trashedRecovery->revision),
    'Recovery fixture leaves no extra course in the shared HTTP suite'
);

// Preserve one record grant after the category is no longer a creation destination.
$asset->loadByName('com_jlms.course.' . $courses['own']);
$rules = json_decode($asset->rules, true);
$rules['core.edit'][(string)$group] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
// Build a first-publication fixture whose editor has only category-level state rights.
$asset->loadByName('com_jlms.course.category.' . $categories['allowed']);
$rules = json_decode($asset->rules, true);
$rules['core.edit.state'][(string) $group] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$versionId = $authoring->createDraft($actor, $delegated, 1);
$scope = ['course_id' => $delegated, 'version_id' => $versionId, 'expected_version_revision' => 1];
$moduleId = $authoring->saveModule($actor, $scope + ['id' => 0, 'title' => 'Delegated chapter']);
$scope['expected_version_revision']++;
$authoring->saveLesson($actor, $scope + [
    'id' => 0, 'module_id' => $moduleId, 'title' => 'Delegated lesson',
    'kind' => 'text', 'required' => '1', 'body' => '<p>Lesson content</p>',
]);
$transitionId = (int) $publication->transitions($actor, $delegated)[0]->id;
$asset->loadByName('com_jlms.transition.' . $transitionId);
$rules = json_decode($asset->rules, true);
$rules['core.execute.transition'][(string) $group] = true;
$asset->rules = json_encode($rules, JSON_THROW_ON_ERROR);
$asset->store();
$user = EditorAccess::fresh($user);
editorExpect(
    !$user->authorise('core.edit.state', 'com_jlms')
    && $user->authorise('core.edit.state', 'com_jlms.course.' . $delegated)
    && $user->authorise('core.execute.transition', 'com_jlms.transition.' . $transitionId),
    'Publisher fixture has scoped rights only'
);
$list->setCurrentUser(new \Joomla\CMS\User\User());
try {
    $items = $list->getItems();
    editorExpect($items === false, 'Anonymous administration does not return course metadata');
} catch (RuntimeException $error) {
    editorExpect($error->getCode() === 403, 'Anonymous administration denied');
}
file_put_contents($fixture, json_encode(['user' => (int)$user->id,'group' => $group,'backend' =>
     $backend,'allowed' => $courses['allowed1'],'denied' => $courses['denied'],'owned' =>
     $courses['own'],'locked' => $courses['locked'],'allowed_category' => $categories['allowed'],
    'other_category' => $categories['other'],'delegated' => $delegated], JSON_THROW_ON_ERROR));
echo json_encode(['editor_access_checks' => $checks,'status' => 'passed']) . PHP_EOL;
