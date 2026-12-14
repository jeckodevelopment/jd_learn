<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-associations.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required.');
}
// Only the parent configures the fixture; workers must not mutate shared plugin settings.
if (($argv[2] ?? '') !== 'worker') {
    $fixtureDb = new \PDO(
        getenv('JLMS_TEST_DSN'),
        getenv('JLMS_TEST_USER'),
        getenv('JLMS_TEST_PASSWORD'),
        [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
    );
    $plugin = $fixtureDb->query(("SELECT enabled, params FROM joomla_extensions WHERE type='plugin' "
        . "AND folder='system' AND element='languagefilter'"))->fetch(\PDO::FETCH_ASSOC);
    $fixtureDb->exec(("UPDATE joomla_extensions SET enabled=1, "
        . "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.item_associations',1)"
        . " WHERE type='plugin' AND folder='system' AND element='languagefilter'"));
    register_shutdown_function(static function () use ($fixtureDb, $plugin): void {
        $statement = $fixtureDb->prepare(("UPDATE joomla_extensions SET enabled=?, params=? WHERE "
            . "type='plugin' AND folder='system' AND element='languagefilter'"));
        $statement->execute([$plugin['enabled'], $plugin['params']]);
    });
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

require_once __DIR__ . '/helpers/joomla-associations.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/joomla-associations.bootstrap-defines-02.php';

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

// CORE-06: installed native language objects resolve every default mail field
// for both locales, including alternating recipients within the same process.
$mailDefaults = \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateInstaller::class;
$mailLanguage = \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateLanguageFactory::class;
// DAT-08: explicit recipient/course locales remain unchanged; unspecified
// locales use the native site default instead of the current application locale.
$languageParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_languages');
$originalSiteLanguage = $languageParams->get('site');
$originalApplicationLanguage = $app->getLanguage();
$siteFallbackFactory = new $mailLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class));
try {
    $app->loadLanguage($siteFallbackFactory->createLanguage('it-IT'));
    $languageParams->set('site', 'en-GB');
    if (
        $mailLanguage::locale('*') !== 'en-GB'
        || $mailLanguage::locale('') !== 'en-GB'
        || $mailLanguage::locale('it-IT') !== 'it-IT'
    ) {
        throw new \RuntimeException('DAT-08: native site fallback or explicit locale changed.');
    }
    $languageParams->set('site', 'not-a-language');
    if ($mailLanguage::locale('*') !== 'en-GB') {
        throw new \RuntimeException('DAT-08: invalid site fallback must resolve to English.');
    }
} finally {
    $languageParams->set('site', $originalSiteLanguage);
    $app->loadLanguage($originalApplicationLanguage);
}
$definitions = (new \ReflectionMethod($mailDefaults, 'definitions'))->invoke(null);
foreach (['it-IT', 'en-GB', 'it-IT'] as $locale) {
    foreach ($definitions as $id => [$subject, $body, $tags, $html]) {
        $template = (object) ['subject' => $subject, 'body' => $body, 'htmlbody' => $html];
        $parts = $mailLanguage::parts($template, $locale);
        foreach ($parts as $field => $part) {
            if ($part === '' || $part === $template->{$field}) {
                throw new \RuntimeException('CORE-06 missing installed mail translation: ' . $locale . '/' . $id);
            }
            preg_match_all('/\{([A-Z][A-Z0-9_]*)\}/', $part, $matches);
            if (array_diff($matches[1], $tags)) {
                throw new \RuntimeException('CORE-06 invalid installed localized mail token: ' . $id);
            }
        }
    }
}
$probe = 'COM_JLMS_MAIL_DEFAULT_COURSE_COMPLETED_SUBJECT';
$mailFactory = new $mailLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class));
$withoutLanguagePack = $mailFactory->createLanguage('zz-ZZ');
if (
    $withoutLanguagePack->getTag() !== 'zz-ZZ'
    || $withoutLanguagePack->_($probe) !== 'Course completed: {COURSE_TITLE}'
) {
    throw new \RuntimeException('CORE-06 missing Joomla language pack must retain the tag and English fallback.');
}
if (
    $mailLanguage::text($probe, 'it-IT') === $mailLanguage::text($probe, 'en-GB')
    || $mailLanguage::text($probe, 'it-IT') !== 'Corso completato: {COURSE_TITLE}'
    || $mailLanguage::text($probe, 'en-GB') !== 'Course completed: {COURSE_TITLE}'
) {
    throw new \RuntimeException('CORE-06 alternating recipient mail locales were not isolated.');
}

\Joomla\CMS\Log\Log::addLogger(['logger' => 'callback','callback' => static function ($entry): void {
    fwrite(STDERR, 'Model diagnostic: ' . $entry->message . PHP_EOL);
}], \Joomla\CMS\Log\Log::ALL, ['com_jlms']);

$checks = 0;




if (($argv[2] ?? '') === 'worker') {
    $command = json_decode($argv[3], true, 16, JSON_THROW_ON_ERROR);
    // A native CMS model may start its session lazily; do it before barrier output.
    $app->getSession()->start();
    echo "ready\n";
    flush();
    if (trim((string) fgets(STDIN)) !== 'go') {
        throw new \RuntimeException('Association worker barrier missing');
    }
    echo json_encode(
        ['saved' => assocSave(assocData($command['source']) + ['associations' => ['it-IT' => $command['target']]])],
        JSON_THROW_ON_ERROR
    );
    exit;
}
$actor = $app->getIdentity();
$helper = $component->getAssociationsExtension();
// CORE-07: the native association manager must not disclose edit privileges
// to an anonymous account, even when a content language is public.
$app->loadIdentity(new \Joomla\CMS\User\User());
assocExpect(
    !$helper->allowEdit('course', 1) && !$helper->allowEdit('teacher', 1)
        && !$helper->allowEdit('course.category', 1),
    'anonymous account cannot edit native multilingual associations'
);
$app->loadIdentity($actor);
assocExpect(
    $component instanceof \Joomla\CMS\Association\AssociationServiceInterface && $helper->hasAssociationsSupport(),
    'native association service registered'
);
assocExpect(
    $helper->getItemTypes() === ['course', 'teacher', 'course.category']
        && !$helper->getTypeSupport('course')['save2copy'],
    'only implemented native association types advertised'
);
$fixturePath = dirname($root) . '/associations-fixture.json';
if (($argv[2] ?? '') === 'retained') {
    $fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    assocExpect(assocRows() === $fixture['rows'], 'native course association graph survives package update');
    $teacherRows = json_encode(
        $db->setQuery("SELECT * FROM #__associations WHERE context='com_jlms.teacher' ORDER BY id")->loadObjectList(),
        JSON_THROW_ON_ERROR
    );
    assocExpect($teacherRows === $fixture['teacher_rows'], 'native teacher associations survive package update');
    assocExpect(
        (int) $helper->getAssociations('course', $fixture['en'])['it-IT']->id === $fixture['it'],
        'native API still resolves retained course translation'
    );
    assocExpect(
        (int) $helper->getAssociations('teacher', $fixture['teacher_en'])['it-IT']->id === $fixture['teacher_it'],
        'native API still resolves retained teacher translation'
    );
    assocExpect(
        (int) $db->setQuery('SELECT current_version_id FROM #__jlms_courses WHERE id=' . $fixture['en'])
            ->loadResult() === $fixture['version'],
        'published teaching pointer retained'
    );
    echo json_encode(['association_retention_checks' => $checks, 'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit;
}
$language = new \Joomla\CMS\Table\Language($db);
if (!$language->load(['lang_code' => 'it-IT'])) {
    $language->bind(['lang_code' => 'it-IT', 'title' => 'Italiano', 'title_native' => 'Italiano', 'sef' => 'it'
        , 'image' => 'it_it', 'description' => '', 'published' => 1, 'access' => 1, 'ordering' => 2]);
    if (!$language->check() || !$language->store()) {
        throw new \RuntimeException('Content language fixture failed');
    }
}
$language->published = 1;
$language->access = 1;
if (!$language->store()) {
    throw new \RuntimeException('Content language publication failed');
}
$catid = (int) $db->setQuery(("SELECT id FROM #__categories WHERE extension='com_jlms.course' AND "
    . "alias='ci-courses'"))->loadResult();
$create = static function (string $name, string $tag) use ($catid, $factory): int {
    $model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
    if (
        !$model->save(['id' => 0, 'title' => $name, 'alias' => $name, 'catid' => $catid, 'language' => $tag,
        'catalog_access' => 1, 'content_access' => 2, 'enrollment_mode' => 'auto',
             'presentation_description' => '<p>Course presentation for the publication fixture.</p>',
             'summary' => 'Translation fixture', 'revision' => 1])
    ) {
        throw new \RuntimeException('Association draft fixture: ' . $model->getError());
    }
    return (int) $model->getState('course.id');
};
$en = $create('association-en', 'en-GB');
$it = $create('association-it', 'it-IT');
$otherEn = $create('association-other-en', 'en-GB');
$otherIt = $create('association-other-it', 'it-IT');
$all = $create('association-all', '*');
$asideEn = $create('native-aside-en', 'en-GB');
$asideIt = $create('native-aside-it', 'it-IT');

$teacherCategoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
if (
    !$teacherCategoryModel->save([
        'id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.teacher',
        'title' => 'CI Association Teachers', 'alias' => 'ci-association-teachers',
        'published' => 1, 'language' => '*', 'access' => 1,
    ])
) {
    throw new \RuntimeException('Teacher association category fixture failed: ' . $teacherCategoryModel->getError());
}
$teacherCategory = (int) $teacherCategoryModel->getState('category.id');
$createTeacher = static function (
    string $title,
    string $alias,
    string $tag
) use (
    $factory,
    $teacherCategory,
    $actor
): int {
    $model = $factory->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
    if (
        !$model->save([
            'id' => 0, 'revision' => 1, 'title' => $title, 'alias' => $alias,
            'catid' => $teacherCategory, 'bio' => '<p>' . $title . ' biography</p>',
            'image' => '', 'image_alt' => '', 'image_decorative' => '0',
            'website' => '', 'language' => $tag, 'access' => 1, 'state' => 1,
            'user_id' => (int) $actor->id,
        ])
    ) {
        throw new \RuntimeException('Teacher association profile fixture failed: ' . $model->getError());
    }
    return (int) $model->getState('teacher.id');
};
$teacherEn = $createTeacher('Association teacher EN', 'association-teacher-en', 'en-GB');
$teacherIt = $createTeacher('Docente associazione IT', 'docente-associazione-it', 'it-IT');
$teacherKey = md5('jd-learn-ci-association-teacher-' . $teacherEn);
foreach ([$teacherEn, $teacherIt] as $teacherId) {
    $teacherAssociation = (object) [
        'id' => $teacherId, 'context' => 'com_jlms.teacher', 'key' => $teacherKey,
    ];
    $db->insertObject('#__associations', $teacherAssociation);
}
assocExpect(
    assocSave(assocData($en) + ['associations' => ['it-IT' => $it]]),
    'translation saved through native AdminModel'
);
assocExpect((int) $helper->getAssociations('course', $en)['it-IT']->id === $it, ('native Associations API reads '
    . 'course translation without wrong category-extension join'));
assocExpect(
    (int) $helper->getAssociations('teacher', $teacherEn)['it-IT']->id === $teacherIt,
    'CORE-13: native Associations API reads teacher translation'
);
$item = $factory->createModel('Course', 'Administrator', ['ignore_request' => true])->getItem($en);
assocExpect((int) $item->associations['it-IT'] === $it, 'native editor loads current associations');
$model = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$model->setState('course.id', $en);
$form = $model->getForm();
assocExpect((bool) $form->getField('it-IT', 'associations'), 'native language-specific association form field loaded');
assocExpect(
    str_contains($form->getInput('it-IT', 'associations'), 'association-it'),
    'native field renders editable language-filtered course title'
);

$baseline = assocRows();
$titleChange = assocData($en);
$titleChange['title'] = 'Changed with graph';
assocExpect(
    !assocSave($titleChange + ['associations' => ['it-IT' => $otherIt]]) && assocRows() === $baseline &&
         assocData($en)['title'] !== 'Changed with graph',
    'metadata and translation changes must not enter native implicit asset commit'
);
foreach (
    [['it-IT' => $otherEn], ['en-GB' => $otherEn], ['not-a-language' => $it], ['it-IT'
    => -1], ['it-IT' => '1 OR 1=1'], ['it-IT' => 999999999], ['it-IT' => $en]] as $invalid
) {
    assocExpect(
        !assocSave(assocData($en) + ['associations' => $invalid]) && assocRows() === $baseline,
        'invalid target/language rejected atomically'
    );
}
assocExpect(
    !assocSave(assocData($all) + ['associations' => ['it-IT' => $it]]) && assocRows() === $baseline,
    'all-languages course cannot join a translation group'
);
$changed = assocData($en);
$changed['language'] = 'it-IT';
assocExpect(
    !assocSave($changed) && assocRows() === $baseline,
    'associated source language cannot change behind native graph'
);
assocExpect(
    assocSave(assocData($otherEn) + ['associations' => ['it-IT' => $otherIt]]),
    'second independent group created'
);
$baseline = assocRows();
assocExpect(
    !assocSave(assocData($en) + ['associations' => ['it-IT' => $otherIt]]) && assocRows() === $baseline,
    'member cannot be stolen from another group'
);
$update = static function (int $id, array $fields) use ($db): void {
    $record = (object) (['id' => $id] + $fields);
    $db->updateObject('#__jlms_courses', $record, 'id', true);
};
$update($it, ['checked_out' => 999999]);
assocExpect(
    !assocSave(assocData($en) + ['associations' => ['it-IT' => 0]]) && assocRows() === $baseline,
    'removing another editor checkout denied'
);
$update($it, ['checked_out' => null]);
// A former super-user object must not retain permissions after a current account block.
$blocked = (object) ['id' => (int)$actor->id, 'block' => 1];
$db->updateObject('#__users', $blocked, 'id');
try {
    assocExpect(
        !assocSave(assocData($en) + ['associations' => ['it-IT' => 0]]) && assocRows() === $baseline,
        'fresh blocked actor denied before graph mutation'
    );
} finally {
    $blocked->block = 0;
    $db->updateObject('#__users', $blocked, 'id');
}
// Deny the target asset even when the actor can edit the source course.
$restricted = new \Joomla\CMS\User\User();
$userData = ['name' => 'Association editor', 'username' => 'association-editor', 'email' =>
     'association-editor@example.invalid',
    'password' => 'Ci-only-Association-Password-2026','password2' => 'Ci-only-Association-Password-2026'
        ,'groups' => [2,6],'block' => 0,'activation' => ''];
if (!$restricted->bind($userData) || !$restricted->save()) {
    throw new \RuntimeException('Editor fixture failed');
}
$assetId = (int) $db->setQuery('SELECT asset_id FROM #__jlms_courses WHERE id=' . $it)->loadResult();
$oldRules = $db->setQuery('SELECT rules FROM #__assets WHERE id=' . $assetId)->loadResult();
$asset = (object) ['id' => $assetId, 'rules' => '{"core.edit":{"6":false},"core.edit.own":{"6":false}}'];
$db->updateObject('#__assets', $asset, 'id');
$app->loadIdentity(new \Joomla\CMS\User\User((int)$restricted->id));
try {
    assocExpect(
        !assocSave(assocData($en) + ['associations' => ['it-IT' => 0]]) && assocRows() === $baseline,
        'removing a linked target requires target ACL too'
    );
} finally {
    $asset->rules = $oldRules;
    $db->updateObject('#__assets', $asset, 'id');
    $app->loadIdentity($actor);
}
assocExpect(
    assocSave(assocData($otherEn) + ['associations' => ['it-IT' => 0]]),
    'native zero selection clears whole old group'
);
assocExpect(
    !$db->setQuery(
        "SELECT COUNT(*) FROM #__associations WHERE context='com_jlms.item' AND id IN ($otherEn,$otherIt)"
    )->loadResult(),
    'no dangling old group after clear'
);
// Two independent native model requests compete for the same unassociated target.
$raceEn1 = $create('association-race-en1', 'en-GB');
$raceEn2 = $create('association-race-en2', 'en-GB');
$raceIt = $create('association-race-it', 'it-IT');
$workers = [];
foreach ([$raceEn1,$raceEn2] as $source) {
    $pipes = [];
    $process = proc_open(
        [PHP_BINARY,__FILE__,$root,'worker',json_encode(
            ['source' => $source,'target' => $raceIt],
            JSON_THROW_ON_ERROR
        )],
        [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']],
        $pipes
    );
    if (!is_resource($process)) {
        throw new \RuntimeException('Association worker failed to start');
    }
    $workers[] = [$process,$pipes];
}
foreach ($workers as [$process,$pipes]) {
    stream_set_timeout($pipes[1], 30);
    $ready = trim((string) fgets($pipes[1]));
    if ($ready !== 'ready') {
        throw new \RuntimeException('Association worker bootstrap: ' . $ready . ' ' . stream_get_contents($pipes[2]));
    }
}
$db->transactionStart();
$db->setQuery("SELECT id FROM #__assets WHERE name='com_jlms' FOR UPDATE")->loadResult();
foreach ($workers as [$process,$pipes]) {
    fwrite($pipes[0], "go\n");
    fclose($pipes[0]);
}
usleep(150000);
$db->transactionCommit();
$outcomes = [];
$workerDetails = [];
foreach ($workers as [$process,$pipes]) {
    $out = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    if (proc_close($process) !== 0) {
        throw new \RuntimeException('Association worker failed: ' . $err . $out);
    }
    $workerDetails[] = ['out' => $out,'err' => $err];
    $outcomes[] = json_decode($out, true, 16, JSON_THROW_ON_ERROR)['saved'];
}
assocExpect(
    count(array_filter($outcomes)) === 1,
    'concurrent groups cannot both claim one target: ' . json_encode($workerDetails, JSON_THROW_ON_ERROR)
);
$raceMembers = $db->setQuery(
    "SELECT b.id FROM #__associations a JOIN #__associations b ON b.`key`=a.`key`"
        . " AND b.context=a.context WHERE a.id=$raceIt AND a.context='com_jlms.item'"
)->loadColumn();
assocExpect(
    count($raceMembers) === 2 && count(array_intersect([$raceEn1,$raceEn2], array_map('intval', $raceMembers))) === 1,
    'race leaves exactly one coherent native translation pair'
);
// Attach the public teachers before publication freezes catalogue snapshots.
foreach ([[$en, $teacherEn], [$it, $teacherIt]] as $pair) {
    $teaching = (object) ['course_id' => $pair[0], 'teacher_id' => $pair[1], 'ordering' => 1];
    $db->insertObject('#__jlms_course_teachers', $teaching);
}
// Native Tagged Items must distinguish the public catalogue from reserved delivery.
$tagModel = $app->bootComponent('com_tags')->getMVCFactory()
    ->createModel('Tag', 'Administrator', ['ignore_request' => true]);
assocExpect(
    $tagModel->save(['id' => 0, 'title' => 'CI tagged offerings', 'alias' => 'ci-tagged-offerings',
        'description' => '', 'published' => 1, 'access' => 1, 'language' => '*', 'parent_id' => 1]),
    'native tag created: ' . $tagModel->getError()
);
$tagId = (int) $tagModel->getState('tag.id');
$categoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
$fixtureCategory = static function (string $title, int $parent, int $access) use ($categoryModel): int {
    assocExpect(
        $categoryModel->save(['id' => 0, 'parent_id' => $parent, 'extension' => 'com_jlms.course',
            'title' => $title, 'alias' => strtolower(str_replace(' ', '-', $title)),
            'published' => 1, 'language' => '*', 'access' => $access]),
        'native course category created'
    );
    return (int) $categoryModel->getState('category.id');
};
$hiddenTagParent = $fixtureCategory('CI hidden tag parent', 1, 2);
$hiddenTagChild = $fixtureCategory('CI visible tag child', $hiddenTagParent, 1);
$hiddenTaggedCourse = $create('association-tag-hidden', '*');
foreach ([$en, $otherEn, $hiddenTaggedCourse] as $taggedCourse) {
    $data = assocData($taggedCourse) + ['tags' => [$tagId]];
    if ($taggedCourse === $hiddenTaggedCourse) {
        $data['catid'] = $hiddenTagChild;
    }
    assocExpect(assocSave($data), 'native tags saved before publishing a course');
}
$articleCategory = (int) $db->setQuery(
    "SELECT id FROM #__categories WHERE extension='com_content' AND published=1 AND access=1 ORDER BY id"
)->loadResult();
$articleModel = $app->bootComponent('com_content')->getMVCFactory()
    ->createModel('Article', 'Administrator', ['ignore_request' => true]);
assocExpect(
    $articleModel->save(['id' => 0, 'catid' => $articleCategory, 'title' => 'CI tagged native article',
        'alias' => 'ci-tagged-native-article', 'articletext' => '<p>Native tagged article fixture.</p>',
        'state' => 1, 'access' => 1, 'language' => '*', 'tags' => [$tagId]]),
    'native tagged article control created'
);
// Freeze and publish the translation, fallback and category-visibility fixtures.
$versions = [];
foreach ([$en, $it, $all, $hiddenTaggedCourse, $asideEn, $asideIt] as $course) {
    $revision = (int) assocData($course)['revision'];
    $authoring = $component->getCurriculumService();
    $version = $authoring->createDraft($actor, $course, $revision);
    $scope = static function () use ($db, $version, $course): array {
        return ['course_id' => $course,'version_id' => $version,'expected_version_revision' => (int)$db
            ->setQuery('SELECT revision FROM #__jlms_course_versions WHERE id=' . $version)->loadResult()];
    };
    $module = $authoring->saveModule($actor, $scope() + ['id' => 0,'title' => 'Translated chapter']);
    $authoring->saveLesson($actor, $scope() + ['id' => 0,'module_id' => $module,'title' => 'Translated lesson'
        ,'kind' => 'text','required' => '1','body' => '<p>PRIVATE_TRANSLATION_BODY</p>']);
    $publication = $component->getPublicationService();
    $choice = $publication->transitions($actor, $course);
    $publication->transition(
        $actor,
        $course,
        $version,
        (int)assocData($course)['revision'],
        $scope()['expected_version_revision'],
        (int)$choice[0]->id
    );
    $versions[$course] = $version;
}
// Include published, unpublished and wrong-language courses in the teacher route fixture.
foreach ([[$otherEn, $teacherEn], [$it, $teacherEn]] as $pair) {
    $teaching = (object) ['course_id' => $pair[0], 'teacher_id' => $pair[1], 'ordering' => 1];
    $db->insertObject('#__jlms_course_teachers', $teaching);
}
$typeId = (int) $db->setQuery("SELECT type_id FROM #__content_types WHERE type_alias='com_jlms.course'")
    ->loadResult();
$publishedTags = (new \Joomla\CMS\Helper\TagsHelper())->getTagIds($en, 'com_jlms.course');
assocExpect(
    in_array($tagId, array_map('intval', explode(',', (string) $publishedTags)), true),
    'the course keeps its native tag after workflow publication'
);

$app->loadIdentity(new \Joomla\CMS\User\User());
$links = $helper->getAssociationsForItem($en, 'course');
assocExpect(
    ($links['it-IT'] ?? '') === 'index.php?option=com_jlms&view=course&id=' . $it . '&lang=it-IT',
    'native language switch resolves published course sheet'
);
$teacherLinks = $helper->getAssociationsForItem($teacherEn, 'teacher');
assocExpect(
    ($teacherLinks['it-IT'] ?? '') === 'index.php?option=com_jlms&view=teacher&id=' . $teacherIt . '&lang=it-IT',
    'CORE-13: public language switch resolves the associated teacher profile route'
);
$app->getInput()->set('layout', 'courses');
$teacherCoursesLinks = $helper->getAssociationsForItem($teacherEn, 'teacher');
assocExpect(
    ($teacherCoursesLinks['it-IT'] ?? '') === 'index.php?option=com_jlms&view=teacher&id='
        . $teacherIt . '&layout=courses&lang=it-IT',
    'CORE-13: teacher association preserves courses-only layout'
);
$app->getInput()->set('layout', 'default');
$teacherState = (object) ['id' => $teacherIt, 'state' => 0];
$db->updateObject('#__jlms_teachers', $teacherState, 'id');
assocExpect(
    $helper->getAssociationsForItem($teacherEn, 'teacher') === [],
    'CORE-13: unpublished associated teacher is omitted from language switch'
);
$teacherState->state = 1;
$db->updateObject('#__jlms_teachers', $teacherState, 'id');
assocExpect(
    isset($helper->getAssociationsForItem($teacherEn, 'teacher')['it-IT']),
    'CORE-13: restored teacher translation reappears immediately'
);
$app->loadIdentity($actor);
assocExpect(
    $helper->allowEdit('course', $en) && $helper->allowEdit('course', $it),
    'native association manager permits published editorial course references and targets'
);
$selectorModel = $factory->createModel('Course', 'Administrator', ['ignore_request' => true]);
$selectorItem = $selectorModel->getItem($otherEn);
$selectorForm = $selectorModel->getForm((array) $selectorItem, false);
$publishedTargetInput = $selectorForm->getInput('it-IT', 'associations');
assocExpect(
    str_contains($publishedTargetInput, 'value="' . $it . '"'),
    'published course is offered as an editable translation target'
);
$app->loadIdentity(new \Joomla\CMS\User\User());
// Joomla treats language access=0 as unrestricted; access=2 must still hide it from guests.
$language->access = 2;
$language->store();
assocExpect($helper->getAssociationsForItem($en, 'course') === [], 'restricted content language omitted for guest');
$language->access = 0;
$language->store();
assocExpect(
    isset($helper->getAssociationsForItem($en, 'course')['it-IT']),
    'native unrestricted language access honored'
);
$language->access = 1;
$language->store();
assocExpect(
    $helper->getAssociationsForItem($en, 'classroom') === [] && $helper->getAssociationsForItem($en, 'quiz') === [],
    'no attempt/enrollment or learning progress translation'
);
$update($it, ['catalog_access' => 2]);
assocExpect(
    $helper->getAssociationsForItem($en, 'course') === [],
    'target visibility rechecked without stale association cache'
);
$update($it, ['catalog_access' => 1,'state' => 0]);
assocExpect($helper->getAssociationsForItem($en, 'course') === [], 'unpublished target omitted');
$update($it, ['state' => 1,'publish_up' => '2099-01-01 00:00:00']);
assocExpect($helper->getAssociationsForItem($en, 'course') === [], 'future target omitted');
$update($it, ['publish_up' => null]);
$category = (object) ['id' => $catid,'published' => 0];
$db->updateObject('#__categories', $category, 'id');
assocExpect($helper->getAssociationsForItem($en, 'course') === [], 'hidden source category cannot expose association');
$category->published = 1;
$db->updateObject('#__categories', $category, 'id');
assocExpect(
    isset($helper->getAssociationsForItem($en, 'course')['it-IT']),
    'restored category visibility reflected immediately'
);
$app->loadIdentity($actor);
$baseline = assocRows();
$livePointers = json_encode($db->
    setQuery("SELECT id,current_version_id FROM #__jlms_courses WHERE id IN ($en,$it) ORDER BY id")->
    loadObjectList(), JSON_THROW_ON_ERROR);
$versionCount = (int) $db
    ->setQuery("SELECT COUNT(*) FROM #__jlms_course_versions WHERE course_id IN ($en,$it)")->loadResult();
assocExpect(
    assocSave(assocData($en) + ['associations' => ['it-IT' => 0]]),
    'authorized editor can detach a published translation group'
);
assocExpect(
    !(int) $db->setQuery(
        "SELECT COUNT(*) FROM #__associations WHERE context='com_jlms.item' AND id IN ($en,$it)"
    )->loadResult(),
    'detaching a published group removes only its native association rows'
);
assocExpect(
    json_encode(
        $db->setQuery("SELECT id,current_version_id FROM #__jlms_courses WHERE id IN ($en,$it) ORDER BY id")
            ->loadObjectList(),
        JSON_THROW_ON_ERROR
    ) === $livePointers
    && (int) $db->setQuery("SELECT COUNT(*) FROM #__jlms_course_versions WHERE course_id IN ($en,$it)")
        ->loadResult() === $versionCount,
    'published translation graph edits preserve the live teaching pointers and versions'
);
assocExpect(
    assocSave(assocData($en) + ['associations' => ['it-IT' => $it]]),
    'authorized editor can relink published translations'
);
assocExpect(
    (int) $helper->getAssociations('course', $en)['it-IT']->id === $it,
    'native association API resolves the restored published translation'
);
assocExpect(
    (int) $db->setQuery(
        "SELECT COUNT(*) FROM #__associations WHERE context='com_jlms.item' AND id IN ($en,$it)"
    )->loadResult() === 2,
    'native association graph remains valid after published relink'
);
file_put_contents($fixturePath, json_encode([
    'workflow' => (int) $db->setQuery(
        "SELECT id FROM #__workflows WHERE extension = 'com_jlms.course' AND title = 'JD Learn'"
    )->loadResult(),
    'native_tag' => $tagId, 'native_tag_type' => $typeId,
    'en' => $en, 'it' => $it, 'other_en' => $otherEn, 'other_it' => $otherIt, 'all' => $all,
    'teacher_en' => $teacherEn, 'teacher_it' => $teacherIt,
    'version' => $versions[$en], 'catid' => $catid, 'rows' => $baseline,
    'aside_en' => $asideEn, 'aside_it' => $asideIt, 'aside_it_version' => $versions[$asideIt],
    'teacher_rows' => json_encode(
        $db->setQuery("SELECT * FROM #__associations WHERE context='com_jlms.teacher' ORDER BY id")
            ->loadObjectList(),
        JSON_THROW_ON_ERROR
    ),
], JSON_THROW_ON_ERROR));
fwrite(STDERR, "CORE-06 native default mail language resolution verified in IT/EN\n");
echo json_encode(['native_association_checks' => $checks,'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
