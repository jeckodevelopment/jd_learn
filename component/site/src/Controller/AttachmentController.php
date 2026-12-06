<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialDownload;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;

final class AttachmentController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (
            !in_array(strtolower($task), ['download', 'audio', 'preview', 'inline', 'publicpreview'
            , 'publiclessonpreview'], true)
        ) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    /** Serve one explicitly published course-level sample after rechecking public catalog visibility. */
    public function publicpreview(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            try {
                $courseId = CurriculumService::id($this->input->get('course_id', null, 'RAW'));
            } catch (\InvalidArgumentException $error) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            try {
                $attachmentId = CurriculumService::id($this->input->get('id', null, 'RAW'));
            } catch (\InvalidArgumentException $error) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            $component = $this->app->bootComponent('com_jlms');
            $course = $component->getCatalogService()->course($this->app->getIdentity(), $this->app
                ->getLanguage()->getTag(), $courseId);
            $file = $component->getMaterialService()->publicPreviewDownload($courseId, (int) $course
                ->current_version_id, $attachmentId);
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Public preview material delivery failed',
                $this->app
            );
        }
    }

    /** Serve an explicitly selected attachment from a public text lesson preview. */
    public function publiclessonpreview(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $ids = [];
            foreach (['course_id', 'lesson_id', 'id'] as $key) {
                try {
                    $ids[] = CurriculumService::id($this->input->get($key, null, 'RAW'));
                } catch (\InvalidArgumentException $error) {
                    throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
                }
            }
            $component = $this->app->bootComponent('com_jlms');
            $identity = $this->app->getIdentity();
            $language = $this->app->getLanguage()->getTag();
            $course = $component->getCatalogService()->course($identity, $language, $ids[0]);
            $component->getCatalogService()->publicLessonPreview($identity, $language, $ids[0], $ids[1]);
            $file = $component->getMaterialService()->publicLessonPreviewDownload($ids[0], (int) $course
                ->current_version_id, $ids[1], $ids[2]);
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Public lesson preview material delivery failed',
                $this->app
            );
        }
    }

    public function preview(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $ids = [];
            foreach (['course_id', 'version_id', 'lesson_id', 'id'] as $key) {
                try {
                    $ids[] = CurriculumService::id($this->input->get($key, null, 'RAW'));
                } catch (\InvalidArgumentException $error) {
                    throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
                }
            }
            $file = $this->app->bootComponent('com_jlms')->getMaterialService()->previewDownload($this->app
                ->getIdentity(), ...$ids);
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Editorial preview material delivery failed',
                $this->app
            );
        }
    }

    public function audio(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $file = $this->app->bootComponent('com_jlms')->getMaterialService()->audioDownload(
                $this->app->getIdentity(),
                $this->app->getLanguage()->getTag(),
                $this->strictId('enrollment_id'),
                $this->strictId('lesson_id'),
                $this->strictId('id')
            );
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Audio delivery failed',
                $this->app
            );
        }
    }

    /** Reject malformed identifiers rather than coercing them to another object ID. */
    private function strictId(string $key): int
    {
        try {
            return CurriculumService::id($this->input->get($key, null, 'RAW'));
        } catch (\InvalidArgumentException $error) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
    }

    public function download(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $file = $this->app->bootComponent('com_jlms')->getMaterialService()->download(
                $this->app->getIdentity(),
                $this->app->getLanguage()->getTag(),
                $this->strictId('enrollment_id'),
                $this->strictId('id')
            );
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Material download failed',
                $this->app
            );
        }
    }

    public function inline(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $file = $this->app->bootComponent('com_jlms')->getMaterialService()->inlinePreview(
                $this->app->getIdentity(),
                $this->app->getLanguage()->getTag(),
                $this->strictId('enrollment_id'),
                $this->strictId('id')
            );
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Inline material delivery failed',
                $this->app
            );
        }
    }
}
