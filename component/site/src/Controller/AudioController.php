<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;

/** Session-authenticated, non-credit audio resume endpoint. */
final class AudioController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (strtolower($task) !== 'save') {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    public function save(): void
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
            $enrollment = CurriculumService::id($this->input->post->get('enrollment_id', null, 'RAW'));
            $lesson = CurriculumService::id($this->input->post->get('lesson_id', null, 'RAW'));
            $position = CurriculumService::id($this->input->post->get('position_ms', null, 'RAW'), true);
            $saved = $this->app->bootComponent('com_jlms')->getLearningService()->saveAudioResume(
                $this->app->getIdentity(),
                $this->app->getLanguage()->getTag(),
                $enrollment,
                $lesson,
                $position
            );
            $response = new JsonResponse(['resume_ms' => $saved], null, false, true);
        } catch (\Throwable $error) {
            [$key, $code] = \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::respond(
                $error,
                $request,
                'Audio progress save failed',
                true
            );
            $this->app->setHeader('status', (string) $code, true);
            http_response_code($code);
            $response = new JsonResponse(['code' => $key, 'request_id' => $request], Text::_($key), true, true);
        }
        // Raw JSON bypasses normal Joomla rendering: send queued private/no-store
        // and JSON headers before either the success or error response body.
        $this->app->sendHeaders();
        echo $response;
        $this->app->close();
    }
}
