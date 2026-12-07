<?php

declare(strict_types=1);

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Document\FactoryInterface as DocumentFactoryInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\LanguageFactoryInterface;
use Joomla\CMS\Session\Session;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\Session\SessionInterface;

/* Run only after installation of the package on an isolated CI site. */
$root = realpath($argv[1] ?? '');
$client = $argv[2] ?? '';
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1' || !in_array($client, ['site', 'administrator'], true)) {
    throw new \RuntimeException('Disposable Joomla site and explicit client required.');
}

$base = $client === 'administrator' ? $root . '/administrator' : $root;
$entry = $client === 'administrator' ? '/administrator/index.php' : '/index.php';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = $entry . '?option=com_jlms';
$_SERVER['SCRIPT_NAME'] = $entry;
$_SERVER['PHP_SELF'] = $entry;
$_SERVER['SCRIPT_FILENAME'] = $root . $entry;

require __DIR__ . '/helpers/core05-native-override.bootstrap-defines-01.php';
require $base . '/includes/defines.php';
require $base . '/includes/framework.php';
require __DIR__ . '/helpers/core05-native-override.bootstrap-defines-02.php';

$container = Factory::getContainer();
$session = 'session.web.' . $client;
$container->alias('session.web', $session)
    ->alias('session', $session)
    ->alias(Session::class, $session)
    ->alias(SessionInterface::class, $session);
$app = $container->get($client === 'administrator' ? AdministratorApplication::class : SiteApplication::class);
Factory::$application = $app;
$app->loadLanguage($container->get(LanguageFactoryInterface::class)->createLanguage('en-GB', false));
$app->createExtensionNamespaceMap();
$document = $container->get(DocumentFactoryInterface::class)->createDocument('html');
$app->loadDocument($document);
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException('Disposable operator missing.');
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));

$manifest = json_decode(
    file_get_contents(__DIR__ . '/../docs/SECDEV_02_CORE05_LAYOUT_INVENTORY_1.0.0.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);
$template = $app->getTemplate(true);
$directory = JPATH_THEMES . '/' . $template->template . '/html/com_jlms';
$created = [];
$verified = 0;
try {
    foreach ($manifest[$client] as $relative) {
        [$name, $filename] = explode('/', $relative, 2);
        $layout = pathinfo($filename, PATHINFO_FILENAME);
        $distributed = JPATH_COMPONENT . '/tmpl/' . $relative;
        $override = $directory . '/' . $relative;
        if (!is_file($distributed) || file_exists($override)) {
            throw new \RuntimeException('Missing distributed layout or pre-existing override: ' . $relative);
        }
        if (!is_dir(dirname($override)) && !mkdir(dirname($override), 0775, true)) {
            throw new \RuntimeException('Cannot create disposable template directory.');
        }
        $marker = 'CORE05_NATIVE_OVERRIDE:' . $client . '/' . $relative;
        $file = fopen($override, 'x');
        if (!$file) {
            throw new \RuntimeException('Cannot create isolated template override.');
        }
        $created[] = $override;
        fwrite($file, '<?php echo ' . var_export($marker, true) . ';');
        fclose($file);
        $class = 'Jlms\\Component\\Jlms\\' . ucfirst($client) . '\\View\\' . ucfirst($name) . '\\HtmlView';
        $view = new $class([
            'name' => $name,
            'option' => 'com_jlms',
            'base_path' => JPATH_COMPONENT,
            'layout' => $layout,
        ]);
        $view->setDocument($document);
        if ($view->loadTemplate() !== $marker) {
            throw new \RuntimeException('Native Joomla layout override not selected: ' . $relative);
        }
        if ($client === 'site' && str_starts_with($filename, '_')) {
            if ($relative === 'courses/_catalog_card.php') {
                // Both native consumers must select the same independent override.
                foreach (['courses', 'category', 'teacher'] as $consumer) {
                    $partial = \Jlms\Component\Jlms\Site\Helper\CatalogCard::resolve(
                        JPATH_COMPONENT . '/tmpl/' . $consumer
                    );
                    if ($partial !== $override) {
                        throw new \RuntimeException('Shared catalog card bypassed override: ' . $consumer);
                    }
                }
            } else {
                $partial = \Jlms\Component\Jlms\Site\Helper\DashboardPartials::resolve(
                    $relative,
                    dirname($distributed)
                );
                if ($partial !== $override) {
                    throw new \RuntimeException('Shared dashboard partial bypassed override: ' . $relative);
                }
            }
        }
        ++$verified;
    }
} finally {
    foreach (array_reverse($created) as $path) {
        unlink($path);
    }
}
if ($verified !== count($manifest[$client]) || $verified === 0) {
    throw new \RuntimeException('CORE-05 native override inventory incomplete.');
}
echo "CORE-05 native Joomla layout override verified: {$client}, {$verified}\n";
