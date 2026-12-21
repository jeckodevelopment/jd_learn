<?php

declare(strict_types=1);

use Jlms\Plugin\System\Jlmsmenu\Extension\Jlmsmenu;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Event\Menu\PreprocessMenuItemsEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Menu\AdministratorMenuItem;
use Joomla\CMS\Session\Session;
use Joomla\CMS\User\User;
use Joomla\Session\SessionInterface;

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site required.');
}

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/administrator/index.php?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = '/administrator/index.php';
$_SERVER['PHP_SELF'] = '/administrator/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/administrator/index.php';

require_once __DIR__ . '/helpers/joomla-courses-ui.bootstrap-defines-01.php';
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';
require_once __DIR__ . '/helpers/joomla-courses-ui.bootstrap-defines-02.php';

$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')
    ->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')
    ->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->createExtensionNamespaceMap();
$plugin = new Jlmsmenu([]);
$plugin->setApplication($app);

$links = [
    'dashboard' => 'index.php?option=com_jlms&view=dashboard',
    'courses' => 'index.php?option=com_jlms&view=courses',
    'pathways' => 'index.php?option=com_jlms&amp;view=pathways',
    'teachers' => 'index.php?option=com_jlms&view=teachers',
    'questionbank' => 'index.php?option=com_jlms&view=questionbank',
    'articles' => 'index.php?option=com_content&view=articles',
];

$checks = 0;
foreach ([false, true] as $canManageSpecialty) {
    $actor = new class ($canManageSpecialty) extends User {
        public function __construct(private readonly bool $specialty)
        {
            parent::__construct();
        }

        public function authorise($action, $assetname = null)
        {
            return $assetname === 'com_jlms' && (
                $action === 'core.manage'
                || ($this->specialty && in_array($action, ['jlms.quiz.manage', 'jlms.pathways.manage'], true))
            );
        }
    };
    $app->loadIdentity($actor);
    $parent = new AdministratorMenuItem([]);
    foreach ($links as $key => $link) {
        $parent->addChild(new AdministratorMenuItem(['title' => $key, 'link' => $link]));
    }

    $event = new PreprocessMenuItemsEvent('onPreprocessMenuItems', [
        'context' => 'com_menus.administrator.module',
        'subject' => $parent->getChildren(),
    ]);
    $plugin->filterAdministratorMenu($event);

    $expected = $canManageSpecialty
        ? array_keys($links)
        : ['dashboard', 'courses', 'teachers', 'articles'];
    foreach ([$event->getItems(), $parent->getChildren()] as $level) {
        $actual = array_values(array_map(static fn (AdministratorMenuItem $item) => $item->title, $level));
        if ($actual !== $expected) {
            throw new RuntimeException('JD Learn menu differs from existing decisions: ' . json_encode($actual));
        }
        ++$checks;
    }
}

echo json_encode(['admin_menu_tree_checks' => $checks, 'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
