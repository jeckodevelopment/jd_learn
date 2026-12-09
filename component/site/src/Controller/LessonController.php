<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Response\JsonResponse;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;

final class LessonController extends EnrollmentController
{
    public function complete(): void
    {
        $this->mutate(true);
    }

    /** Record the start of viewing a lesson without crediting completion. */
    public function begin(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $request = bin2hex(random_bytes(8));
        try {
            if (strtoupper($this->input->getMethod()) !== 'POST') {
                throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
            }
            if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 4096) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 413);
            }
            if (!$this->checkToken('post', false)) {
                throw new \RuntimeException('JINVALID_TOKEN', 403);
            }
            $enrollmentId = CurriculumService::id($this->input->post->get('enrollment_id', null, 'RAW'));
            $lessonId = CurriculumService::id($this->input->post->get('lesson_id', null, 'RAW'));
            $key = $this->input->post->get('idempotency_key', null, 'RAW');
            if (!is_string($key)) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            $state = $this->app->bootComponent('com_jlms')->getLearningService()->beginLesson(
                $this->app->getIdentity(),
                $this->app->getLanguage()->getTag(),
                $enrollmentId,
                $lessonId,
                $key
            );
            $response = new JsonResponse(['state' => $state], null, false, true);
        } catch (\Throwable $error) {
            [$key, $code] = \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::respond(
                $error,
                $request,
                'Lesson start failed',
                true
            );
            $this->app->setHeader('status', (string) $code, true);
            http_response_code($code);
            $response = new JsonResponse(['code' => $key, 'request_id' => $request], Text::_($key), true, true);
        }
        // This JSON task bypasses the normal Joomla document response.
        $this->app->sendHeaders();
        echo $response;
        $this->app->close();
    }
}
