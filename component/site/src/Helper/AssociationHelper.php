<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Associations;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Live, access-filtered links consumed by Joomla Language Filter and mod_languages. */
final class AssociationHelper
{
    public static function getAssociations(int $id = 0, ?string $view = null): array
    {
        $app = Factory::getApplication();
        $view ??= $app->getInput()->getCmd('view', '');
        $id = $id ?: $app->getInput()->getInt($view === 'categories' ? 'parent_id' : 'id', 0);
        $categoryView = in_array($view, ['category', 'categories'], true);
        $teacherView = $view === 'teacher';
        if (($view !== 'course' && !$categoryView && !$teacherView) || $id < 1 || !Associations::isEnabled()) {
            return [];
        }
        $actor = $app->getIdentity();
        if ((int) $actor->id) {
            $actor = new \Joomla\CMS\User\User((int) $actor->id);
        }
        $actor->clearAccessRights();
        $levels = $actor->block ? [0] : array_map('intval', $actor->getAuthorisedViewLevels());
        $catalog = $app->bootComponent('com_jlms')->getCatalogService();
        $language = $app->getLanguage()->getTag();
        if ($teacherView) {
            $source = \Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::available(
                Factory::getContainer()->get(DatabaseInterface::class),
                $actor,
                $language,
                [$id]
            )[$id] ?? null;
            if (!$source) {
                return [];
            }
        } else {
            try {
                $source = $categoryView
                    ? $catalog->category($actor, $language, $id)
                    : $catalog->course($actor, $language, $id);
            } catch (\RuntimeException $error) {
                if ($error->getCode() !== 404) {
                    throw $error;
                }
                return [];
            }
        }
        if ($source->language === '*') {
            return [];
        }
        // Do not use the core static association cache here: changes/revocations must be current.
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $context = $categoryView ? 'com_categories.item' : ($teacherView ? 'com_jlms.teacher' : 'com_jlms.item');
        $table = $categoryView ? '#__categories' : ($teacherView ? '#__jlms_teachers' : '#__jlms_courses');
        $query = $db->createQuery()->select('c.id, c.language')->from('#__associations AS a')
            ->innerJoin('#__associations AS b ON b.' . $db->quoteName('key') . ' = a.' . $db->quoteName('key')
                . ' AND b.context = a.context')
            ->innerJoin($table . ' AS c ON c.id = b.id')
            ->where('a.context = :context')->where('a.id = :id')->where('c.id <> :source')
            ->bind(':context', $context)->bind(':id', $id, ParameterType::INTEGER)
                ->bind(':source', $id, ParameterType::INTEGER);
        if ($categoryView) {
            $extension = 'com_jlms.course';
            $query->where('c.extension = :associationExtension')->bind(':associationExtension', $extension);
        }
        $items = $db->setQuery($query)->loadObjectList();
        $languageQuery = $db->createQuery()->select('lang_code, sef')->from('#__languages')
            ->where('published = 1')->whereIn('access', array_values(array_unique(array_merge([0], $levels))));
        $languages = $db->setQuery($languageQuery)->loadObjectList('lang_code');
        if (!isset($languages[$source->language])) {
            return [];
        }
        $links = [];
        foreach ($items as $item) {
            $tag = (string) $item->language;
            if ($tag === '*' || $tag === $source->language || !isset($languages[$tag])) {
                continue;
            }
            if ($teacherView) {
                $visible = \Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::available(
                    $db,
                    $actor,
                    $tag,
                    [(int) $item->id]
                );
                if (!isset($visible[$item->id])) {
                    continue;
                }
            } else {
                try {
                    if ($categoryView) {
                        $catalog->category($actor, $tag, (int) $item->id);
                    } else {
                        $catalog->course($actor, $tag, (int) $item->id);
                    }
                } catch (\RuntimeException $error) {
                    if ($error->getCode() !== 404) {
                        throw $error;
                    }
                    continue;
                }
            }
            // Preserve only the supported courses-only teacher layout across languages.
            $layout = $teacherView && $app->getInput()->getCmd('layout', 'default') === 'courses'
                ? '&layout=courses' : '';
            // Never carry a source Itemid, enrollment, lesson or attempt into another language.
            $links[$tag] = 'index.php?option=com_jlms&view=' . $view
                . ($view === 'categories' ? '&parent_id=' : '&id=') . (int) $item->id
                . $layout . '&lang=' . rawurlencode($tag);
        }
        return $links;
    }
}
