<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Administrator\Controller\CoursemessageController as AdminCoursemessageController;
use Jlms\Component\Jlms\Site\Helper\TeacherCommunicationAccess;

/** Use the same POST, CSRF, validation, preview and queue flow as the administrator editor. */
final class CoursemessageController extends AdminCoursemessageController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower((string) $task), ['preview', 'test', 'queue'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        $this->app->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        $this->app->getLanguage()->load('com_jlms', JPATH_ADMINISTRATOR);
        return parent::execute($task);
    }

    protected function assertRouteAccess(int $course): void
    {
        TeacherCommunicationAccess::assert($this->app, $course);
    }

    protected function redirectTo(int $course): void
    {
        $this->setRedirect(Route::_('index.php?option=com_jlms&view=coursemessage&id=' . $course, false));
    }
}
