<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Log\Log;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialDownload;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialUploadLimitExceeded;

final class MaterialController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower($task), ['upload', 'reuse', 'save', 'delete', 'scan', 'download', 'preview'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    private function perform(string $operation): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        $postLimit = (string) ini_get('post_max_size');
        $factor = match (strtolower(substr($postLimit, -1))) {
            'g' => 1073741824, 'm' => 1048576, 'k' => 1024, default => 1
        };
        $postBytes = (int) ((float) $postLimit * $factor);
        if ($postBytes > 0 && $this->input->server->getInt('CONTENT_LENGTH', 0) > $postBytes) {
            throw new \RuntimeException(Text::_('COM_JLMS_FILE_SIZE'), 413);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        try {
            $data = $this->input->post->get('jform', [], 'array');
            $courseId = CurriculumService::id($data['course_id'] ?? null);
            $versionId = CurriculumService::id($data['version_id'] ?? null);
            $revision = CurriculumService::id($data['expected_version_revision'] ?? null);
            $service = $this->app->bootComponent('com_jlms')->getMaterialService();
            if ($operation === 'reuse') {
                $sourceId = CurriculumService::id($data['id'] ?? null);
                $service->reuse(
                    $this->app->getIdentity(),
                    $courseId,
                    $versionId,
                    $revision,
                    $sourceId,
                    CurriculumService::id($data['target_lesson_id'] ?? 0, true)
                );
            } elseif ($operation === 'upload') {
                if (!is_string($data['title'] ?? null) || !is_string($data['description'] ?? '')) {
                    throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
                }
                $lessonId = CurriculumService::id($data['lesson_id'] ?? 0, true);
                $replaceId = CurriculumService::id($data['replace_id'] ?? 0, true);
                $files = $this->input->files->get('jform', [], 'array');
                $service->upload(
                    $this->app->getIdentity(),
                    $courseId,
                    $versionId,
                    $lessonId,
                    $revision,
                    $data['title'],
                    $data['description'] ?? '',
                    $files['upload'] ?? [],
                    $replaceId,
                    $data['publish_up'] ?? null,
                    $data['publish_down'] ?? null,
                    $data['preview'] ?? 0
                );
            } else {
                $attachmentId = CurriculumService::id($data['id'] ?? null);
                $service->mutate(
                    $this->app->getIdentity(),
                    $courseId,
                    $versionId,
                    $attachmentId,
                    $revision,
                    $operation,
                    $data
                );
            }
            $this->setRedirect(Route::link('administrator', 'index.php?option=com_jlms&view=materials&id='
                . $courseId . '&version_id=' . $versionId, false));
        } catch (\Throwable $error) {
            $windowErrors = ['COM_JLMS_CALENDAR_INVALID', 'COM_JLMS_CALENDAR_RANGE', 'COM_JLMS_CALENDAR_DST'];
            if (
                $operation === 'upload'
                && ($error instanceof MaterialUploadLimitExceeded
                    || ($error instanceof \RuntimeException && $error->getCode() === 422
                        && in_array($error->getMessage(), [
                            'COM_JLMS_FILE_INVALID',
                            'COM_JLMS_PREVIEW_LESSON_SCOPE_REQUIRED',
                        ], true))
                    || ($error instanceof \InvalidArgumentException
                        && in_array($error->getMessage(), $windowErrors, true)))
            ) {
                // Restore only metadata after a draft upload validation failure.
                $this->recoverUploadForm($error, $data, $courseId, $versionId, $revision, $lessonId, $replaceId);
                return;
            }
            if (
                $operation === 'reuse' && isset($sourceId) && $error instanceof \RuntimeException
                && $error->getCode() === 409 && $error->getMessage() === 'COM_JLMS_MATERIAL_ALREADY_LINKED'
            ) {
                $this->setMessage(Text::_($error->getMessage()), 'warning');
                $this->setRedirect(Route::link(
                    'administrator',
                    $this->editorUrl($courseId, $versionId),
                    false
                ) . '#jlms-admin-material-' . $sourceId);
                return;
            }
            if (
                $operation === 'save' && isset($attachmentId) && is_string($data['description'] ?? null)
                && $error instanceof \RuntimeException && $error->getCode() === 409
                && $error->getMessage() === 'COM_JLMS_REVISION_CONFLICT'
            ) {
                $this->app->setUserState("com_jlms.material.save.$courseId.$versionId", [
                    'id' => $attachmentId, 'description' => mb_strcut($data['description'], 0, 4096),
                ]);
                $url = $this->editorUrl($courseId, $versionId);
                $this->setMessage(Text::_('COM_JLMS_MATERIAL_SAVE_CONFLICT'), 'warning');
                $this->setRedirect(Route::link('administrator', $url, false) . '#jlms-material-save-recovery');
                return;
            }
            $this->failure($error);
        }
    }

    private function editorUrl(int $courseId, int $versionId): string
    {
        return 'index.php?option=com_jlms&view=materials&id=' . $courseId . '&version_id=' . $versionId
            . '&material_scope=' . max(-1, $this->input->post->getInt('material_scope', 0))
            . '&page=' . max(0, $this->input->post->getInt('page', 0));
    }

    private function recoverUploadForm(
        \Throwable $error,
        array $data,
        int $courseId,
        int $versionId,
        int $revision,
        int $lessonId,
        int $replaceId
    ): void {
        $preview = $data['preview'] ?? 0;
        $editorValues = [
            'expected_version_revision' => $revision,
            'lesson_id' => $lessonId,
            'title' => mb_substr($data['title'], 0, 255),
            'description' => mb_strcut($data['description'] ?? '', 0, 4096),
            'preview' => in_array($preview, [1, '1'], true) ? 1 : 0,
        ];
        foreach (['publish_up', 'publish_down'] as $field) {
            $editorValues[$field] = is_string($data[$field] ?? null) ? substr($data[$field], 0, 32) : '';
        }
        // Scope the one-use draft input to this course, version and upload or replacement form.
        $this->app->setUserState("com_jlms.material.upload.$courseId.$versionId.$replaceId", $editorValues);
        $url = $this->editorUrl($courseId, $versionId)
            . ($replaceId > 0 ? '&replace_id=' . $replaceId : '');
        $this->setRedirect(Route::link('administrator', $url, false) . '#jlms-material-upload');
        $this->app->enqueueMessage(Text::_($error->getMessage()) . ' '
            . Text::_('COM_JLMS_MATERIAL_UPLOAD_RESELECT'), 'warning');
    }

    private function failure(\Throwable $error): never
    {
        if ($error instanceof \InvalidArgumentException && $error->getMessage() === 'COM_JLMS_INVALID_INPUT') {
            throw new \RuntimeException(Text::_('COM_JLMS_INVALID_INPUT'), 400);
        }
        $known = ['COM_JLMS_FILE_INVALID', 'COM_JLMS_FILE_SIZE', 'COM_JLMS_STORAGE_UNAVAILABLE',
        'COM_JLMS_DELIVERY_DISABLED',
            'COM_JLMS_RESOURCE_NOT_FOUND', 'COM_JLMS_LEARNING_DENIED', 'COM_JLMS_LOGIN_REQUIRED',
            'COM_JLMS_INVALID_INPUT',
            'COM_JLMS_MATERIAL_NOT_READY', 'COM_JLMS_MATERIAL_ALREADY_LINKED', 'COM_JLMS_VERSION_IMMUTABLE',
            'COM_JLMS_REVISION_CONFLICT', 'COM_JLMS_OUTLINE_LIMIT',
            'COM_JLMS_PREVIEW_LESSON_SCOPE_REQUIRED',
            'COM_JLMS_RANGE_INVALID', 'COM_JLMS_METHOD_NOT_ALLOWED', 'COM_JLMS_CALENDAR_INVALID',
            'COM_JLMS_CALENDAR_RANGE', 'COM_JLMS_CALENDAR_DST'];
        if (in_array($error->getMessage(), $known, true)) {
            $code = in_array($error->getCode(), [400, 401, 403, 404, 409, 413, 416, 422, 503], true) ? $error
                ->getCode() : 400;
            throw new \RuntimeException(Text::_($error->getMessage()), $code);
        }
        Log::add('Material mutation failed; correlation=' . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
        throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
    }

    public function upload(): void
    {
        $this->perform('upload');
    }
    public function reuse(): void
    {
        $this->perform('reuse');
    }
    public function save(): void
    {
        $this->perform('save');
    }
    public function delete(): void
    {
        $this->perform('delete');
    }
    public function scan(): void
    {
        $this->perform('scan');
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
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        try {
            $file = $this->app->bootComponent('com_jlms')->getMaterialService()->adminDownload(
                $this->app->getIdentity(),
                $this->strictId('course_id'),
                $this->strictId('version_id'),
                $this->strictId('id')
            );
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            $this->failure($error);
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
            $this->failure($error);
        }
    }
}
