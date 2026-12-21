<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;

return new class () implements InstallerScriptInterface {
    private const CATEGORY_TABLES = [
        '#__jlms_courses',
        '#__jlms_pathways',
        '#__jlms_teachers',
        '#__jlms_questions',
    ];

    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        if (!in_array($type, ['install', 'update'], true)) {
            return true;
        }

        // The package hook runs before the library or component installer. Check
        // retained tables too, even if a previous uninstall removed their manifests.
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $tables = $db->getTableList();

        foreach (self::CATEGORY_TABLES as $table) {
            if (!in_array($db->replacePrefix($table), $tables, true)) {
                continue;
            }

            $query = $db->createQuery()
                ->select('1')
                ->from($db->quoteName($table, 'item'))
                ->leftJoin(
                    $db->quoteName('#__categories', 'category'),
                    $db->quoteName('category.id') . ' = ' . $db->quoteName('item.catid')
                )
                ->where($db->quoteName('category.id') . ' IS NULL')
                ->setLimit(1);

            if ((int) $db->setQuery($query)->loadResult() === 1) {
                throw new RuntimeException(
                    'JD Learn cannot install or update while existing content references a missing Joomla category. '
                    . 'Restore a verified backup and repair the category assignments before retrying.'
                );
            }
        }

        return true;
    }

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        return true;
    }
};
