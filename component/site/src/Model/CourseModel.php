<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModel;

final class CourseModel extends ItemModel
{
    /** Read-only approval state for the current learner and default edition, never the course roster. */
    public function approvalStatus(int $courseId, int $userId): ?string
    {
        if ($courseId < 1 || $userId < 1) {
            return null;
        }
        $query = $this->getDatabase()->createQuery()
            ->select('request.status')->from('#__jlms_enrollment_requests AS request')
            ->innerJoin('#__jlms_editions AS edition ON edition.id = request.edition_id')
            ->innerJoin('#__jlms_subjects AS subject ON subject.subject_key = request.subject_key ' .
                'AND subject.user_id = request.user_id')
            ->innerJoin('#__jlms_courses AS course ON course.id = edition.course_id')
            ->innerJoin('#__jlms_course_versions AS version ON version.id = edition.course_version_id')
            ->where('edition.course_id = :pendingCourse')
            ->where('request.user_id = :pendingOwner')
            ->where('edition.course_version_id = course.current_version_id')
            ->where("edition.code = CONCAT('default-v', version.version_no)")
            ->bind(':pendingCourse', $courseId, \Joomla\Database\ParameterType::INTEGER)
            ->bind(':pendingOwner', $userId, \Joomla\Database\ParameterType::INTEGER);
        $status = $this->getDatabase()->setQuery($query, 0, 1)->loadResult();
        return in_array($status, ['pending', 'approved', 'rejected'], true) ? $status : null;
    }

    public function hasPendingApproval(int $courseId, int $userId): bool
    {
        return $this->approvalStatus($courseId, $userId) === 'pending';
    }

    public function getItem($pk = null)
    {
        $app = Factory::getApplication();
        // Native com_fields reads the application identity, so refresh its access
        // together with the catalog check rather than using session-cached grants.
        $actor = new \Joomla\CMS\User\User((int) $app->getIdentity()->id);
        $actor->clearAccessRights();
        $app->loadIdentity($actor);
        $id = (int) ($pk ?? $app->getInput()->getInt('id', 0));
        $item = $app->bootComponent('com_jlms')->getCatalogService()->outline($actor, $app->getLanguage()
            ->getTag(), $id);
        $item['fields'] = \Jlms\Component\Jlms\Site\Helper\CourseFields::prepare($item['course'], $app
            ->getLanguage()->getTag());
        $item['public_materials'] = $app->bootComponent('com_jlms')->getMaterialService()->publicPreviewList(
            $id,
            (int) $item['course']->current_version_id,
            $app->getInput()->getInt('course_material_page', 0)
        );
        return $item;
    }
}
