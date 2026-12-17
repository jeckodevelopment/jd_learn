<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Application\CMSApplication;

final class TeacherCommunicationAccess
{
    /** Site entry point for delegated teachers; the native administrator flow is unchanged. */
    public static function assert(CMSApplication $app, int $courseId): void
    {
        $component = $app->bootComponent('com_jlms');
        $actor = $component->getLearningService()->freshActor($app->getIdentity());
        if ($actor->authorise('core.manage', 'com_jlms')) {
            throw new \RuntimeException('COM_JLMS_LEARNING_DENIED', 403);
        }
        // For a non-manager this service requires both the course permission
        // and a published linked teacher assigned to that course.
        try {
            $component->getEnrollmentRosterService()->course($actor, $courseId);
        } catch (\RuntimeException $error) {
            if (in_array($error->getCode(), [403, 404], true)) {
                throw new \RuntimeException('COM_JLMS_LEARNING_DENIED', 403);
            }
            throw $error;
        }
    }
}
