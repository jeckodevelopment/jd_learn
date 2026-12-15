<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;

/**
 * FE-05: reuse the ACL-aware enrollment projection and status filters.
 * No independent enrollment SQL or authorization logic.
 */
final class MycoursesModel extends DashboardModel
{
    public function getPendingAdmissions(): array
    {
        if ($this->getState('filter.progress', 'all') !== 'all') {
            return [];
        }
        $app = Factory::getApplication();
        return $app->bootComponent('com_jlms')->getDashboardService()->pendingAdmissions(
            $app->getIdentity(),
            $app->getLanguage()->getTag()
        );
    }
}
