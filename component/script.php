<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Version;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Table\Asset;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Infrastructure\SchemaInstaller;

// Joomla 6 can load the installer as a returned interface implementation.
return new class () implements InstallerScriptInterface
{
    // Keep the five native category contexts and their asset subtree intact.
    // Joomla's uninstall removes com_jlms and com_jlms.* before removing the extension,
    // but our retained educational tables deliberately require their category IDs.
    private const CATEGORY_CONTEXTS = ['com_jlms', 'com_jlms.course', 'com_jlms.pathway',
        'com_jlms.question', 'com_jlms.teacher'];
    private const ASSET_ROOT = 'com_jlms';
    private const UNINSTALL_HOLD = 'com_jlms_uninstall_hold';
    private bool $nativeStateParked = false;

    public function preflight($type, $parent): bool
    {
        if ($type === 'uninstall') {
            $this->keepRuntimeMedia($parent->getManifest());
            $this->moveNativeState(true);
            $this->nativeStateParked = true;
            return true;
        }
        if (
            PHP_VERSION_ID < 80300 || PHP_INT_SIZE < 8 || version_compare(JVERSION, '6.0.0', '<')
            || version_compare(JVERSION, '7.0.0', '>=')
        ) {
            throw new \RuntimeException('JD Learn requires Joomla 6 and 64-bit PHP 8.3+.');
        }
        if (!is_file(JPATH_LIBRARIES . '/jlms/bootstrap.php')) {
            throw new \RuntimeException('Install the complete JD Learn package: contracts library is required.');
        }
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        if ($db->getServerType() !== 'mysql' || strlen($db->getPrefix()) > 25) {
            throw new \RuntimeException('JD Learn requires MySQL/MariaDB and a table prefix of at most 25 characters.');
        }
        $version = $db->getVersion();
        $maria = stripos($version, 'mariadb') !== false || $db->isMariaDb();
        preg_match($maria ? '/(?:5\.5\.5-)?(\d+\.\d+\.\d+)/' : '/(\d+\.\d+\.\d+)/', $version, $match);
        if (!isset($match[1]) || version_compare($match[1], $maria ? '10.6.0' : '8.0.13', '<')) {
            throw new \RuntimeException('Unsupported database version for JD Learn.');
        }
        return true;
    }

    public function install($parent): bool
    {
        return $this->applySchema();
    }

    public function update($parent): bool
    {
        return $this->applySchema();
    }

    private function applySchema(): bool
    {
        $base = JPATH_ADMINISTRATOR . '/components/com_jlms';
        require_once $base . '/src/Infrastructure/SchemaInstaller.php';
        $sql = file_get_contents($base . '/sql/install.mysql.utf8mb4.sql');
        if ($sql === false) {
            throw new \RuntimeException('JD Learn schema is unavailable.');
        }
        (new SchemaInstaller(Factory::getContainer()->get(DatabaseInterface::class)))->apply($sql);
        return true;
    }

    public function postflight($type, $parent): bool
    {
        if ($type === 'uninstall') {
            if ($this->nativeStateParked) {
                $this->moveNativeState(false);
                $this->nativeStateParked = false;
            }
            return true;
        }
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $component = new Asset($db);
        if (!$component->loadByName('com_jlms')) {
            throw new \RuntimeException('JD Learn component ACL root is unavailable.');
        }
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/AdminMenuInstaller.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\AdminMenuInstaller::ensureDashboardRootLink($db);
        // Section roots make native categories inherit from the component instead of Joomla ROOT.
        foreach (['course', 'question', 'teacher', 'pathway'] as $section) {
            $asset = new Asset($db);
            if (!$asset->loadByName('com_jlms.' . $section)) {
                $asset->setLocation((int) $component->id, 'last-child');
                $asset->name = 'com_jlms.' . $section;
                $asset->title = 'JD Learn ' . $section;
                $asset->rules = '{}';
                if (!$asset->check() || !$asset->store()) {
                    throw new \RuntimeException('JD Learn category ACL setup failed.');
                }
            }
        }
        $query = $db->createQuery()->select('COUNT(*)')->from('#__action_logs_extensions')
            ->where("extension = 'com_jlms'");
        if (!(int)$db->setQuery($query)->loadResult()) {
            $entry = (object)['extension' => 'com_jlms'];
            $db->insertObject('#__action_logs_extensions', $entry);
        }
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/WorkflowInstaller.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\WorkflowInstaller::install(Factory::getApplication(), $db);
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/EditorialInstaller.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\EditorialInstaller::install($db);
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/MailTemplateInstaller.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateInstaller::ensureRegistered();
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/MailTemplateTagUpdater.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateTagUpdater::synchronize($db);
        \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateInstaller::localizeUntouchedDefaults($db);
        require_once JPATH_ADMINISTRATOR . '/components/com_jlms/src/Infrastructure/CertificateTemplateInstaller.php';
        \Jlms\Component\Jlms\Administrator\Infrastructure\CertificateTemplateInstaller::ensureDefault($db);
        return true;
    }

    /**
     * Joomla removes the whole media destination, not just manifest entries.
     * Make native uninstall remove the three shipped assets relative to media/
     * instead. Never move or rewrite guarded private storage or historical logos.
     */
    private function keepRuntimeMedia(\SimpleXMLElement $manifest): void
    {
        $media = $manifest->media;
        if ((string) $media['destination'] !== 'com_jlms') {
            throw new \RuntimeException('JD Learn uninstall cannot verify the managed media destination.');
        }
        $shipped = ['css' => 'folder', 'js' => 'folder', 'joomla.asset.json' => 'filename'];
        foreach ($media->children() as $file) {
            if (($shipped[(string) $file] ?? null) !== $file->getName()) {
                throw new \RuntimeException('JD Learn uninstall cannot verify a shipped media entry.');
            }
        }
        unset($media['destination']);
        foreach ($media->children() as $file) {
            $file[0] = 'com_jlms/' . (string) $file;
        }
    }

    /**
     * Shield precisely our own native contexts from Joomla's component cleanup.
     *
     * Move names, not records: parents, IDs, ACL rules and category foreign keys
     * remain intact and Joomla can complete normal extension/file cleanup.
     */
    private function moveNativeState(bool $parking): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $assetFrom = $parking ? self::ASSET_ROOT : self::UNINSTALL_HOLD;
        $assetTo = $parking ? self::UNINSTALL_HOLD : self::ASSET_ROOT;
        $db->transactionStart();
        try {
            $query = $db->createQuery()->select('COUNT(*)')->from('#__assets')
                ->where('name = ' . $db->quote($assetTo));
            if ((int) $db->setQuery($query)->loadResult() !== 0) {
                throw new \RuntimeException('JD Learn retained ACL state conflicts; restore a coherent backup.');
            }
            foreach (self::CATEGORY_CONTEXTS as $context) {
                $hold = self::UNINSTALL_HOLD . substr($context, strlen(self::ASSET_ROOT));
                $from = $parking ? $context : $hold;
                $to = $parking ? $hold : $context;
                // Do not mix an interrupted uninstall or unrelated records with this operation.
                $query = $db->createQuery()->select('COUNT(*)')->from('#__categories')
                    ->where('extension = ' . $db->quote($to));
                if ((int) $db->setQuery($query)->loadResult() !== 0) {
                    throw new \RuntimeException(
                        'JD Learn retained category state conflicts; restore a coherent backup.'
                    );
                }
                $query = $db->createQuery()->update('#__categories')->set('extension = ' . $db->quote($to))
                    ->where('extension = ' . $db->quote($from));
                $db->setQuery($query)->execute();
            }
            $query = $db->createQuery()->update('#__assets')->set('name = ' . $db->quote($assetTo))
                ->where('name = ' . $db->quote($assetFrom));
            $db->setQuery($query)->execute();
            $db->transactionCommit();
        } catch (\Throwable $e) {
            $db->transactionRollback();
            throw new \RuntimeException('JD Learn category and ACL retention failed: ' . $e->getMessage(), 0, $e);
        }
    }

    public function uninstall($parent): bool
    {
        // Deliberately retain learning data and blobs. No destructive uninstall SQL.
        return true;
    }
};
