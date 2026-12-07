<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;
use Jlms\Component\Jlms\Site\Helper\CatalogSearch;

/** Public directory: never select linked Joomla account details. */
final class TeachersModel extends ListModel
{
    protected function populateState($ordering = 't.title', $direction = 'ASC')
    {
        parent::populateState($ordering, $direction);
        $this->setState('list.limit', max(1, min(50, (int) $this->state->get('list.limit', 20))));
        $this->setState('list.start', max(0, Factory::getApplication()->getInput()->getInt('limitstart', 0)));
        $this->setState('filter.search', TeacherDisplay::search());
    }

    protected function getStoreId($id = '')
    {
        $app = Factory::getApplication();
        return parent::getStoreId($id . ':' . (int) $app->getIdentity()->id . ':' . $app->getLanguage()->getTag()
            . ':' . (string) $this->getState('filter.search'));
    }

    protected function getListQuery()
    {
        $app = Factory::getApplication();
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        // Reuse the live Joomla category, language and ACL projection used by profile pages.
        $allowed = TeacherProfiles::available($db, $app->getIdentity(), $app->getLanguage()->getTag());
        $query = $db->createQuery()->select('t.id,t.title,t.bio,t.image,t.params_json')
            ->from('#__jlms_teachers AS t')
            ->innerJoin('#__categories AS cat ON cat.id=t.catid')
            ->where('t.state=1')->where('cat.published=1')
            ->where("cat.extension='com_jlms.teacher'")
            ->order('t.title ASC,t.id ASC');
        if (!$allowed) {
            return $query->where('1=0');
        }
        $query->where('t.id IN (' . implode(',', array_map('intval', array_keys($allowed))) . ')');
        $search = (string) $this->getState('filter.search');
        if ($search !== '') {
            $pattern = CatalogSearch::pattern($search);
            $query->where("t.title LIKE :teacherSearch ESCAPE '!'")->bind(':teacherSearch', $pattern);
        }
        return $query;
    }
}
