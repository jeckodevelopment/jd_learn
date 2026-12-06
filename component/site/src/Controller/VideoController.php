<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Response\JsonResponse;

/** Session authenticated endpoints. JSON responses never redirect to a login HTML page. */
final class VideoController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower($task), ['playback', 'save', 'renew', 'close'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    private function integer(string $name): int
    {
        try {
            return \Jlms\Component\Jlms\Administrator\Application\CurriculumService::id($this->input->post
                ->get($name, null, 'RAW'));
        } catch (\InvalidArgumentException $error) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
    }

    private function respond(string $operation): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $request = bin2hex(random_bytes(8));
        try {
            if (strtoupper($this->input->getMethod()) !== 'POST') {
                throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
            }
            if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 75000) {
                throw new \RuntimeException('COM_JLMS_VIDEO_EVENTS_INVALID', 413);
            }
            if (!$this->checkToken('post', false)) {
                throw new \RuntimeException('JINVALID_TOKEN', 403);
            }
            $service = $this->app->bootComponent('com_jlms')->getVideoProgressService();
            $args = [$this->app->getIdentity(), $this->app->getLanguage()->getTag(),
                $this->integer('enrollment_id'), $this->integer('lesson_id')];
            $events = $this->input->post->get('events_json', '', 'RAW');
            if (!is_string($events)) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            $data = match ($operation) {
                'playback' => $service->playback(...[...$args, $this->input->post->getString('consent', '') === '1']),
                'renew' => $service->renew(...[...$args, $this->input->post->getString('session_id', ''),
                    $this->integer('source_revision'), $this->input->post->getString('consent', '') === '1']),
                'save' => $service->save(...[...$args, $this->input->post->getString('session_id', ''),
                    $this->integer('source_revision'), $this->integer('sequence'),
                    $this->integer('duration_ms'), $events]),
                'close' => $this->closeSession($service, $args),
            };
            $response = new JsonResponse($data, null, false, true);
        } catch (\Throwable $error) {
            [$key, $code] = \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::respond(
                $error,
                $request,
                'Video operation failed'
            );
            $this->app->setHeader('status', (string) $code, true);
            http_response_code($code);
            $response = new JsonResponse(['code' => $key, 'request_id' => $request], Text::_($key), true, true);
        }
        // Raw JSON task handlers bypass Joomla's normal document render path.
        // Flush the queued private/no-store and JSON headers before body output.
        $this->app->sendHeaders();
        echo $response;
        $this->app->close();
    }

    private function closeSession(object $service, array $args): array
    {
        $service->close(...[...$args, $this->input->post->getString('session_id', '')]);
        return ['closed' => true];
    }

    public function playback(): void
    {
        $this->respond('playback');
    }
    public function renew(): void
    {
        $this->respond('renew');
    }
    public function save(): void
    {
        $this->respond('save');
    }
    public function close(): void
    {
        $this->respond('close');
    }
}
