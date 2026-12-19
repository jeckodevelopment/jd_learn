<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\MVC\Controller\BaseController;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialDownload;

final class CertificateController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $allowed = ['download', 'regenerate', 'recoverhistorical', 'recovermissing', 'previewbulk', 'queuebulk'];
        if (!in_array(strtolower($task), $allowed, true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    /** Explicit historical recovery, protected by POST token, ACL and typed inputs. */
    public function recoverHistorical(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        try {
            if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 4096) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 413);
            }
            $enrollmentId = CurriculumService::id($this->input->post->get('enrollment_id', null, 'RAW'));
            if ($this->input->post->getString('confirmation', '') !== '1') {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            $reason = $this->input->post->getString('reason', '');
            $this->app->bootComponent('com_jlms')->getCertificateService()->adminRecoverHistorical(
                $this->app->getIdentity(),
                $enrollmentId,
                $reason
            );
            $this->setMessage(Text::_('COM_JLMS_CERTIFICATE_HISTORICAL_RECOVERED'));
            $this->setRedirect(\Joomla\CMS\Router\Route::link(
                'administrator',
                'index.php?option=com_jlms&view=certificates',
                false
            ));
        } catch (\Throwable $error) {
            if (
                $error->getCode() === 409
                && $error->getMessage() === 'COM_JLMS_CERTIFICATE_DIAG_PREFERENCES_DISABLED'
            ) {
                $this->setMessage(Text::_($error->getMessage()), 'warning');
                $this->setRedirect(\Joomla\CMS\Router\Route::link(
                    'administrator',
                    'index.php?option=com_jlms&view=certificates',
                    false
                ));

                return;
            }
            $known = ['JERROR_ALERTNOAUTHOR', 'COM_JLMS_INVALID_INPUT', 'COM_JLMS_RESOURCE_NOT_FOUND',
                'COM_JLMS_CERTIFICATE_UNAVAILABLE', 'COM_JLMS_CERTIFICATE_AUDIT_FAILED'];
            if (in_array($error->getMessage(), $known, true)) {
                throw new \RuntimeException(Text::_($error->getMessage()), (int) $error->getCode());
            }
            Log::add('Certificate historical recovery failed; correlation='
                . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
    }

    /** Explicit recovery for eligible completion without issuance, protected by POST token, ACL and typed inputs. */
    public function recoverMissing(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        try {
            if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 4096) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 413);
            }
            $enrollmentId = CurriculumService::id($this->input->post->get('enrollment_id', null, 'RAW'));
            if ($this->input->post->getString('confirmation', '') !== '1') {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            $reason = $this->input->post->getString('reason', '');
            $this->app->bootComponent('com_jlms')->getCertificateService()->adminRecoverMissing(
                $this->app->getIdentity(),
                $enrollmentId,
                $reason
            );
            $this->setMessage(Text::_('COM_JLMS_CERTIFICATE_MISSING_RECOVERED'));
            $this->setRedirect(\Joomla\CMS\Router\Route::link(
                'administrator',
                'index.php?option=com_jlms&view=certificates',
                false
            ));
        } catch (\Throwable $error) {
            $known = ['JERROR_ALERTNOAUTHOR', 'COM_JLMS_INVALID_INPUT', 'COM_JLMS_RESOURCE_NOT_FOUND',
                'COM_JLMS_CERTIFICATE_UNAVAILABLE', 'COM_JLMS_CERTIFICATE_AUDIT_FAILED'];
            if (in_array($error->getMessage(), $known, true)) {
                throw new \RuntimeException(Text::_($error->getMessage()), (int) $error->getCode());
            }
            Log::add('Certificate missing issuance recovery failed; correlation='
                . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
    }

    /** Explicit administrative mutation; never regenerate by GET or download. */
    public function regenerate(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        try {
            if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 4096) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 413);
            }
            $id = CurriculumService::id($this->input->post->get('id', null, 'RAW'));
            $revision = CurriculumService::id($this->input->post->get('revision', null, 'RAW'));
            if ($this->input->post->getString('confirmation', '') !== '1') {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            $reason = $this->input->post->getString('reason', '');
            $this->app->bootComponent('com_jlms')->getCertificateService()->adminRegenerate(
                $this->app->getIdentity(),
                $id,
                $revision,
                $reason
            );
            $this->setMessage(Text::_('COM_JLMS_CERTIFICATE_REGENERATED'));
            $this->setRedirect(\Joomla\CMS\Router\Route::link(
                'administrator',
                'index.php?option=com_jlms&view=certificate&id=' . $id,
                false
            ));
        } catch (\Throwable $error) {
            $known = ['JERROR_ALERTNOAUTHOR', 'COM_JLMS_INVALID_INPUT', 'COM_JLMS_RESOURCE_NOT_FOUND',
                'COM_JLMS_CERTIFICATE_UNAVAILABLE', 'COM_JLMS_CERTIFICATE_AUDIT_FAILED',
                'COM_JLMS_CERTIFICATE_RENDER_FAILED', 'COM_JLMS_STORAGE_UNAVAILABLE',
                'COM_JLMS_CERTIFICATE_REVISION_CONFLICT'];
            if (in_array($error->getMessage(), $known, true)) {
                throw new \RuntimeException(Text::_($error->getMessage()), (int) $error->getCode());
            }
            Log::add('Certificate administrator regeneration failed; correlation='
                . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
    }

    /** Freeze an exact bulk scope; the short-lived preview remains server-side. */
    public function previewBulk(): void
    {
        $this->requireBulkPost();
        try {
            $mode = $this->input->post->getCmd('mode', '');
            $first = $this->input->post->getUInt('first', 1);
            $last = $this->input->post->getUInt('last', 0);
            $service = $this->app->bootComponent('com_jlms')->getCertificateService();
            $preview = $service->adminBulkPreview($this->app->getIdentity(), $mode, $first, $last);
            $token = bin2hex(random_bytes(16));
            $this->app->getSession()->set('jlms.cert.bulk.' . $token, [
                'mode' => $mode, 'first' => $first, 'last' => $last,
                'hash' => $preview['hash'], 'count' => $preview['count'], 'created' => time(),
                'reason' => $this->input->post->getString('reason', ''),
                'mutation_id' => bin2hex(random_bytes(16)),
            ]);
            $this->setRedirect(\Joomla\CMS\Router\Route::link(
                'administrator',
                'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_bulk_preview=' . $token,
                false
            ));
        } catch (\Throwable $error) {
            $this->setMessage($this->bulkErrorMessage($error), 'error');
            $this->redirectToDiagnostics();
        }
    }

    /** Confirm only the exact, unexpired preview stored in this Joomla session. */
    public function queueBulk(): void
    {
        $this->requireBulkPost();
        try {
            if ($this->input->post->getString('confirmation', '') !== '1') {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            $token = $this->input->post->getString('preview_token', '');
            if (preg_match('/\\A[a-f0-9]{32}\\z/D', $token) !== 1) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            $key = 'jlms.cert.bulk.' . $token;
            $preview = $this->app->getSession()->get($key);
            if (!is_array($preview) || (int) ($preview['created'] ?? 0) < time() - 900) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
            }
            if ((int) ($preview['count'] ?? 0) === 0) {
                $this->setMessage(Text::_('COM_JLMS_CERT_BULK_EMPTY'), 'warning');
                $this->redirectToDiagnostics();

                return;
            }
            $service = $this->app->bootComponent('com_jlms')->getCertificateService();
            $jobId = $service->adminBulkQueue(
                $this->app->getIdentity(),
                (string) $preview['mode'],
                (int) $preview['first'],
                (int) $preview['last'],
                (string) $preview['hash'],
                (string) $preview['reason'],
                (string) $preview['mutation_id']
            );
            // Keep the short-lived mutation key so a browser/network replay returns the same job.
            $this->setMessage(Text::_('COM_JLMS_CERT_BULK_QUEUED'));
            $this->setRedirect(\Joomla\CMS\Router\Route::link(
                'administrator',
                'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_job_id=' . $jobId,
                false
            ));
        } catch (\Throwable $error) {
            $this->setMessage(Text::_($error->getMessage()), 'error');
            $this->redirectToDiagnostics();
        }
    }

    private function requireBulkPost(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        if ((int) $this->input->server->get('CONTENT_LENGTH', 0, 'UINT') > 4096) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 413);
        }
    }

    private function bulkErrorMessage(\Throwable $error): string
    {
        $known = [
            'JERROR_ALERTNOAUTHOR', 'JINVALID_TOKEN_NOTICE', 'COM_JLMS_METHOD_NOT_ALLOWED',
            'COM_JLMS_INVALID_INPUT', 'COM_JLMS_CERTIFICATE_REVISION_CONFLICT',
            'COM_JLMS_CERT_BULK_ACTIVE', 'COM_JLMS_CERT_BULK_SCOPE_TOO_LARGE',
            'COM_JLMS_CERTIFICATE_UNAVAILABLE', 'COM_JLMS_CERTIFICATE_AUDIT_FAILED',
        ];
        $message = $error->getMessage();
        if (!in_array($message, $known, true)) {
            Log::add('Certificate bulk recovery request failed; correlation='
                . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            $message = 'COM_JLMS_SAVE_FAILED';
        }
        return Text::_($message);
    }

    private function redirectToDiagnostics(): void
    {
        $this->setRedirect(\Joomla\CMS\Router\Route::link(
            'administrator',
            'index.php?option=com_jlms&view=dashboard&layout=diagnostics',
            false
        ));
    }

    public function download(): void
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('Allow', 'GET, HEAD', true);
        if (!in_array(strtoupper($this->input->getMethod()), ['GET', 'HEAD'], true)) {
            $this->sendDownloadError(405, 'COM_JLMS_METHOD_NOT_ALLOWED');
            return;
        }
        try {
            try {
                $id = CurriculumService::id($this->input->get('id', null, 'RAW'));
            } catch (\InvalidArgumentException $error) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            $file = $this->app->bootComponent('com_jlms')->getCertificateService()->adminDownload($this->app
                ->getIdentity(), $id);
            MaterialDownload::send($this->app, $file);
        } catch (\Throwable $error) {
            $known = ['JERROR_ALERTNOAUTHOR', 'COM_JLMS_INVALID_INPUT', 'COM_JLMS_RESOURCE_NOT_FOUND',
                'COM_JLMS_CERTIFICATE_UNAVAILABLE', 'COM_JLMS_CERTIFICATE_AUDIT_FAILED', 'COM_JLMS_STORAGE_UNAVAILABLE',
                'COM_JLMS_CERTIFICATE_RENDER_FAILED', 'COM_JLMS_METHOD_NOT_ALLOWED', 'COM_JLMS_RANGE_INVALID'];
            if (in_array($error->getMessage(), $known, true)) {
                $status = (int) $error->getCode();
                $this->sendDownloadError($status > 0 ? $status : 500, $error->getMessage());
            }
            Log::add('Certificate administrator download failed; correlation='
                . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            $this->sendDownloadError(500, 'COM_JLMS_SAVE_FAILED');
        }
    }

    private function sendDownloadError(int $status, string $message): void
    {
        $phrases = [
            400 => 'Bad Request',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            409 => 'Conflict',
            416 => 'Range Not Satisfiable',
            422 => 'Unprocessable Content',
            500 => 'Internal Server Error',
            503 => 'Service Unavailable',
        ];
        $body = Text::_($message);
        $this->app->setHeader('status', $status . ' ' . ($phrases[$status] ?? 'Error'), true);
        $this->app->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
        $this->app->setHeader('Content-Length', (string) strlen($body), true);
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        $this->app->setHeader('X-Content-Type-Options', 'nosniff', true);
        if ($status === 405) {
            $this->app->setHeader('Allow', 'GET, HEAD', true);
        }
        $this->app->sendHeaders();
        if (strtoupper($this->input->getMethod()) !== 'HEAD') {
            echo $body;
        }
        $this->app->close();
    }
}
