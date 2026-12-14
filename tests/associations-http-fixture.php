<?php

declare(strict_types=1);

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required');
}
$pdo = new \PDO(
    getenv('JLMS_TEST_DSN'),
    getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'),
    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
);
$state = dirname($root) . '/association-http-plugin.json';
if (($argv[2] ?? '') === 'verify-target') {
    $fixturePath = dirname($root) . '/associations-fixture.json';
    $f = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    $target = $pdo->prepare(
        'SELECT c.state, c.current_version_id, c.summary, a.`key` AS group_key '
        . 'FROM joomla_jlms_courses AS c JOIN joomla_associations AS a ON a.id=c.id AND a.context=? '
        . 'JOIN joomla_associations AS b ON b.`key`=a.`key` AND b.context=a.context AND b.id=? WHERE c.id=?'
    );
    $target->execute(['com_jlms.item', $f['aside_en'], $f['aside_it']]);
    $stored = $target->fetch(\PDO::FETCH_ASSOC);
    if (
        !$stored || (int) $stored['state'] !== 1 || (int) $stored['current_version_id'] !== $f['aside_it_version']
        || $stored['summary'] !== ($argv[3] ?? null)
    ) {
        throw new \RuntimeException('Save Target did not retain the published pair and version');
    }
    exit;
}
if (in_array(($argv[2] ?? ''), ['disable','verify'], true)) {
    if ($argv[2] === 'verify') {
        $fixturePath = dirname($root) . '/associations-fixture.json';
        $f = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
        $q = $pdo->prepare(("SELECT b.id FROM joomla_associations AS a JOIN joomla_associations "
            . "AS b ON b.`key`=a.`key` AND b.context=a.context WHERE a.id=? AND "
            . "b.id=? AND a.context='com_jlms.item'"));
        $q->execute([$f['other_en'],$f['other_it']]);
        if (!$q->fetchColumn()) {
            throw new \RuntimeException('Native HTTP translation save did not persist');
        }
        $f['rows'] = json_encode($pdo
            ->query("SELECT * FROM joomla_associations WHERE context='com_jlms.item' ORDER BY id")
            ->fetchAll(\PDO::FETCH_OBJ), JSON_THROW_ON_ERROR);
        file_put_contents($fixturePath, json_encode($f, JSON_THROW_ON_ERROR));
        exit;
    }
    $saved = json_decode(file_get_contents($state), true, 16, JSON_THROW_ON_ERROR);
    $query = $pdo->prepare(("UPDATE joomla_extensions SET enabled=?,params=? WHERE "
        . "type='plugin' AND folder='system' AND element='languagefilter'"));
    $query->execute([$saved['enabled'],$saved['params']]);
    exit;
}
file_put_contents($state, json_encode($pdo->query(("SELECT enabled,params FROM joomla_extensions WHERE "
    . "type='plugin' AND folder='system' AND element='languagefilter'"))
        ->fetch(\PDO::FETCH_ASSOC), JSON_THROW_ON_ERROR));
$pdo->exec(("UPDATE joomla_extensions SET "
    . "enabled=1,params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.item_assoc" .
        "iations',1,'$.detect_browser',0,'$.remove_default_prefix',0) WHERE type=" .
        "'plugin' AND folder='system' AND element='languagefilter'"));
// Simulate the web request context required by AdministratorApplication in a CLI smoke test.
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/administrator/index.php?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = '/administrator/index.php';
$_SERVER['PHP_SELF'] = '/administrator/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/administrator/index.php';

require_once __DIR__ . '/helpers/associations-http-fixture.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';

require_once __DIR__ . '/helpers/associations-http-fixture.bootstrap-defines-02.php';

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
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent('com_jlms');
$factory = $component->getMVCFactory();

$componentId = (int)$db->setQuery(("SELECT extension_id FROM #__extensions WHERE type='component' AND "
    . "element='com_jlms'"))->loadResult();
foreach (['en-GB' => 'association-home-en','it-IT' => 'association-home-it'] as $tag => $alias) {
    $menu = new \Joomla\CMS\Table\Menu($db);
    $menu->setLocation(1, 'last-child');
    $menu->bind(['title' => $alias,'alias' => $alias,'menutype' => 'mainmenu','type' => 'component','link'
        => 'index.php?option=com_jlms&view=courses',
        'component_id' => $componentId,'published' => 1,'access' => 1,'language' => $tag,'home' => 1,'params'
            => '{}','browserNav' => 0]);
    if (!$menu->check() || !$menu->store()) {
        throw new \RuntimeException('Native language menu fixture failed: ' . $menu->getError());
    }
}
$fixturePath = dirname($root) . '/associations-fixture.json';
$fixture = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
$fixture['course_menus'] = [];
foreach (['en-GB' => 'en', 'it-IT' => 'it'] as $tag => $code) {
    $alias = 'association-direct-course-' . $code;
    $menu = new \Joomla\CMS\Table\Menu($db);
    $menu->setLocation(1, 'last-child');
    $menu->bind([
        'title' => $alias, 'alias' => $alias, 'menutype' => 'mainmenu', 'type' => 'component',
        'link' => 'index.php?option=com_jlms&view=course&id=' . (int) $fixture[$code],
        'component_id' => $componentId, 'published' => 1, 'access' => 1, 'language' => $tag,
        'home' => 0, 'params' => '{}', 'browserNav' => 0,
    ]);
    if (!$menu->check() || !$menu->store()) {
        throw new \RuntimeException('Course menu fixture failed: ' . $menu->getError());
    }
    $fixture['course_menus'][$code] = (int) $menu->id;
}
$fixture['teacher_menus'] = [];
foreach (['en-GB' => 'en', 'it-IT' => 'it'] as $tag => $code) {
    foreach (['default', 'courses'] as $layout) {
        $alias = 'association-teacher-' . $layout . '-' . $code;
        $menu = new \Joomla\CMS\Table\Menu($db);
        $menu->setLocation(1, 'last-child');
        $menu->bind([
            'title' => $alias, 'alias' => $alias, 'menutype' => 'mainmenu', 'type' => 'component',
            'link' => 'index.php?option=com_jlms&view=teacher&layout=' . $layout
                . '&id=' . (int) $fixture['teacher_' . $code],
            'component_id' => $componentId, 'published' => 1, 'access' => 1, 'language' => $tag,
            'home' => 0, 'params' => '{}', 'browserNav' => 0,
        ]);
        if (!$menu->check() || !$menu->store()) {
            throw new \RuntimeException('Teacher menu fixture failed: ' . $menu->getError());
        }
        $fixture['teacher_menus'][$code][$layout] = (int) $menu->id;
    }
}
$tagComponentId = (int) $db->setQuery(
    "SELECT extension_id FROM #__extensions WHERE type='component' AND element='com_tags'"
)->loadResult();
$fixture['tag_menus'] = [];
foreach ([false, true] as $courseOnly) {
    $alias = $courseOnly ? 'jd-native-tag-courses' : 'jd-native-tag-all';
    $request = ['option' => 'com_tags', 'view' => 'tag', 'id' => [(int) $fixture['native_tag']]];
    if ($courseOnly) {
        $request['types'] = [(int) $fixture['native_tag_type']];
    }
    $menu = new \Joomla\CMS\Table\Menu($db);
    $menu->setLocation(1, 'last-child');
    $menu->bind([
        'title' => $alias, 'alias' => $alias, 'menutype' => 'mainmenu', 'type' => 'component',
        'link' => 'index.php?' . http_build_query($request), 'component_id' => $tagComponentId,
        'published' => 1, 'access' => 1, 'language' => 'en-GB', 'home' => 0, 'params' => '{}', 'browserNav' => 0,
    ]);
    if (!$menu->check() || !$menu->store()) {
        throw new \RuntimeException('Native tag menu fixture failed: ' . $menu->getError());
    }
    $fixture['tag_menus'][$courseOnly ? 'courses' : 'all'] = (int) $menu->id;
}
file_put_contents($fixturePath, json_encode($fixture, JSON_THROW_ON_ERROR));
$module = new \Joomla\CMS\Table\Module($db);
$module->bind(['title' => 'Association language switcher','module' => 'mod_languages','position'
    => 'sidebar-right','published' => 1,'access' => 1,'language' => '*',
    'client_id' => 0,'showtitle' => 1,'params' => '{"dropdown":0,"image":0,"full_name":1,"active":1}','content'
        => '','ordering' => 1]);
if (!$module->check() || !$module->store()) {
    throw new \RuntimeException('Native language switcher fixture failed');
}
$record = (object)['moduleid' => (int)$module->id,'menuid' => 0];
$db->insertObject('#__modules_menu', $record);
echo json_encode(['native_language_module' => (int)$module->id], JSON_THROW_ON_ERROR) . PHP_EOL;
