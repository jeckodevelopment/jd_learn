<?php
declare(strict_types=1);
$root = realpath($argv[1] ?? '');
if (!$root || PHP_OS_FAMILY !== 'Windows' || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('An isolated native Windows Joomla fixture is required.');
}
$_SERVER = array_replace($_SERVER, [
    'HTTP_HOST' => '127.0.0.1:18092', 'SERVER_NAME' => '127.0.0.1', 'SERVER_PORT' => '18092',
    'REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/administrator/index.php?option=com_jlms',
    'SCRIPT_NAME' => '/administrator/index.php', 'PHP_SELF' => '/administrator/index.php',
    'SCRIPT_FILENAME' => $root . '/administrator/index.php',
]);
define('_JEXEC', 1);
define('JPATH_BASE', $root . DIRECTORY_SEPARATOR . 'administrator');
require $root . '/administrator/includes/defines.php';
require $root . '/administrator/includes/framework.php';
use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\CMS\User\User;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;
$container = Factory::getContainer();
$container->alias('session.web', 'session.web.administrator')->alias('session', 'session.web.administrator')
    ->alias(Session::class, 'session.web.administrator')->alias(SessionInterface::class, 'session.web.administrator');
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->loadLanguage($container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage('en-GB', false));
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
if ($db->getPrefix() !== 'joomla_') {
    throw new RuntimeException('Incorrect fixture prefix');
}
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username='cioperator'")->loadResult();
$actor = $container->get(UserFactoryInterface::class)->loadUserById($userId);
$app->loadIdentity($actor);
$app->getSession()->set('user', $actor);
$category = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
$category->setState('category.extension', 'com_jlms.course');
if (!$category->save(['id' => 0, 'parent_id' => 1, 'extension' => 'com_jlms.course',
    'title' => 'Windows LES-03 QA', 'alias' => 'windows-les03-qa', 'published' => 1, 'language' => '*', 'access' => 1])) {
    throw new RuntimeException('Cannot create native category: ' . $category->getError());
}
$catId = (int) $category->getState('category.id');
$component = $app->bootComponent('com_jlms');
$model = $component->getMVCFactory()->createModel('Course', 'Administrator', ['ignore_request' => true]);
if (!$model->save(['id' => 0, 'revision' => 1, 'title' => 'Windows storage QA', 'alias' => 'windows-storage-qa',
    'catid' => $catId, 'language' => '*', 'catalog_access' => 1, 'content_access' => 2,
    'enrollment_mode' => 'auto', 'summary' => 'Synthetic course', 'presentation_description' => '<p>Windows storage proof.</p>'])) {
    throw new RuntimeException('Cannot create native course: ' . $model->getError());
}
$c = (int) $model->getState('course.id');
$curriculum = $component->getCurriculumService();
$v = $curriculum->createDraft($actor, $c, 1);
$m = $curriculum->saveModule($actor, ['course_id' => $c, 'version_id' => $v, 'expected_version_revision' => 1,
    'id' => 0, 'title' => 'Windows storage course chapter']);
$l = $curriculum->saveLesson($actor, ['course_id' => $c, 'version_id' => $v, 'expected_version_revision' => 2,
    'id' => 0, 'module_id' => $m, 'title' => 'Windows storage course lesson', 'kind' => 'text',
    'required' => '1', 'body' => '<p>Plain synthetic lesson.</p>']);
foreach (['qa-win-learner', 'qa-win-other'] as $name) {
    $user = new User();
    $pw = 'Ephemeral-Win-QA-2026-Only!';
    $userData = ['name' => $name, 'username' => $name, 'email' => $name . '@example.invalid',
        'password' => $pw, 'password2' => $pw, 'block' => 0, 'groups' => [2], 'sendEmail' => 0];
    if (!$user->bind($userData) || !$user->save()) {
        throw new RuntimeException('Cannot create synthetic learner: ' . $user->getError());
    }
}
file_put_contents(dirname($root) . '/materials-fixture.json', json_encode([
    'course_id' => $c, 'version_id' => $v, 'lesson_id' => (int) $l, 'foreign_version_id' => 0,
], JSON_THROW_ON_ERROR));
echo 'Native Joomla category, course draft and 2 synthetic users prepared', PHP_EOL;
