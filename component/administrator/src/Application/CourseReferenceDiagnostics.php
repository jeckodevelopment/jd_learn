<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\Database\DatabaseInterface;

/** Read-only existence probe; no course IDs or titles leave this boundary. */
final class CourseReferenceDiagnostics
{
    public static function hasInvalid(DatabaseInterface $db): bool
    {
        $query = $db->createQuery()->select('1')->from('#__jlms_courses AS c')
            ->leftJoin('#__categories AS cat ON cat.id = c.catid')
            ->leftJoin('#__viewlevels AS catalog_level ON catalog_level.id = c.catalog_access')
            ->leftJoin('#__viewlevels AS content_level ON content_level.id = c.content_access')
            ->leftJoin('#__viewlevels AS category_level ON category_level.id = cat.access')
            ->where('c.state <> -2')
            ->where('(cat.id IS NULL OR cat.extension <> ' . $db->quote('com_jlms.course')
                . ' OR catalog_level.id IS NULL OR content_level.id IS NULL OR category_level.id IS NULL'
                . ' OR EXISTS (SELECT 1 FROM #__categories AS ancestor'
                . ' LEFT JOIN #__viewlevels AS ancestor_level ON ancestor_level.id = ancestor.access'
                . ' WHERE ancestor.id <> 1 AND ancestor.lft <= cat.lft AND ancestor.rgt >= cat.rgt'
                . ' AND ancestor_level.id IS NULL))');
        return (int) $db->setQuery($query, 0, 1)->loadResult() === 1;
    }
}
