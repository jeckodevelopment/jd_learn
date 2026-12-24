<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Administrator\Application\PublicLearningError;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialDownload;

final class CoursepreviewController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower($task), ['playback', 'stream'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    public function stream(): void
    {
        try {
            if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
                throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
            }
            $ids = [];
            foreach (['course_id', 'version_id', 'lesson_id', 'source_revision'] as $key) {
                try {
                    $ids[] = CurriculumService::id($this->input->get($key, null, 'RAW'));
                } catch (\InvalidArgumentException $error) {
                    throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
                }
            }
            $file = $this->app->bootComponent('com_jlms')->getLocalVideoService()->previewDelivery(
                $this->app->getIdentity(),
                ...$ids
            );
            if ($file['mode'] !== 'php_bounded') {
                throw new \RuntimeException('COM_JLMS_DELIVERY_DISABLED', 503);
            }
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            if ((int) $error->getCode() === 403 && $error->getMessage() === 'JERROR_ALERTNOAUTHOR') {
                $error = new \RuntimeException('COM_JLMS_LEARNING_DENIED', 403);
            }
            throw PublicLearningError::asException($error, 'Local video editorial preview failed', $this->app);
        }
    }

    public function playback(): void
    {
        $code = 200;
        $data = null;
        $message = '';
        $request = bin2hex(random_bytes(8));
        try {
            if (strtoupper($this->input->getMethod()) !== 'POST') {
                throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
            }
            if (!$this->checkToken('post', false)) {
                throw new \RuntimeException('JINVALID_TOKEN', 403);
            }
            $data = $this->app->bootComponent('com_jlms')->getMVCFactory()
                ->createModel('Coursepreview', 'Administrator', ['ignore_request' => true])->getPlaybackDescriptor();
        } catch (\Throwable $error) {
            $key = $error->getMessage();
            $code = match (true) {
                $key === 'JINVALID_TOKEN' || $key === 'JERROR_ALERTNOAUTHOR', (int) $error->getCode() === 403 => 403,
                $key === 'COM_JLMS_RESOURCE_NOT_FOUND', (int) $error->getCode() === 404 => 404,
                $key === 'COM_JLMS_METHOD_NOT_ALLOWED' => 405,
                (int) $error->getCode() === 409 => 409,
                $key === 'COM_JLMS_VIDEO_FILE_MISSING' && (int) $error->getCode() === 422 => 422,
                default => 503,
            };
            $safeKey = match ($code) {
                403 => $key === 'JINVALID_TOKEN' ? 'JINVALID_TOKEN' : 'JERROR_ALERTNOAUTHOR',
                404 => 'COM_JLMS_RESOURCE_NOT_FOUND',
                405 => 'COM_JLMS_METHOD_NOT_ALLOWED',
                409 => 'COM_JLMS_REVISION_CONFLICT',
                422 => 'COM_JLMS_VIDEO_FILE_MISSING',
                default => 'COM_JLMS_VIDEO_UNAVAILABLE',
            };
            if ($code === 503) {
                Log::add('Course preview failed; correlation=' . $request, Log::ERROR, 'com_jlms');
            }
            $data = ['code' => $safeKey, 'request_id' => $request];
            $message = Text::_($safeKey);
        }
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $this->app->setHeader('status', (string) $code, true);
        http_response_code($code);
        $this->app->sendHeaders();
        echo new JsonResponse($data, $message, $code !== 200, true);
        $this->app->close();
    }
}
