<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\User\User;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;
use Jlms\Component\Jlms\Site\Helper\PublicContentPreparation;

final class LessonpreviewModel extends ItemModel
{
    public function getItem($pk = null): array
    {
        $app = Factory::getApplication();
        $actor = new User((int) $app->getIdentity()->id);
        $actor->clearAccessRights();
        $app->loadIdentity($actor);
        try {
            $courseId = CurriculumService::id($app->getInput()->get('course_id', null, 'RAW'));
            $lessonId = CurriculumService::id($app->getInput()->get('lesson_id', null, 'RAW'));
        } catch (\InvalidArgumentException $error) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        $service = $app->bootComponent('com_jlms')->getCatalogService();
        $course = $service->course($actor, $app->getLanguage()->getTag(), $courseId);
        $lesson = $service->publicLessonPreview($actor, $app->getLanguage()->getTag(), $courseId, $lessonId);
        // This service returns only a currently public, explicitly previewable text or document lesson.
        $lesson->body = PublicContentPreparation::publicLessonPreview(
            (int) $lesson->id,
            (string) $lesson->body,
            $lesson
        );
        $materials = $app->bootComponent('com_jlms')->getMaterialService()
            ->publicLessonPreviewList(
                $courseId,
                (int) $course->current_version_id,
                $lessonId,
                $app->getInput()->getInt('lesson_material_page', 0)
            );
        $teachers = TeacherProfiles::current($this->getDatabase(), $actor, $app->getLanguage()->getTag(), $courseId);
        return ['course' => $course, 'lesson' => $lesson, 'materials' => $materials, 'teachers' => $teachers];
    }
}
