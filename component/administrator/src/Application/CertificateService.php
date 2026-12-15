<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\CMS\Log\Log;
use Jlms\Component\Jlms\Administrator\Infrastructure\CertificatePdf;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialFilePolicy;
use Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage;

/** Own-certificate listing and protected, on-demand PDF generation/delivery. */
final class CertificateService
{
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly ProtectedMaterialStorage $storage
    ) {
    }

    private function studentDocumentsQuery(User $identity): \Joomla\Database\QueryInterface
    {
        $userId = $this->assertCurrentStudent($identity);

        return $this->db->createQuery()
            ->from('#__jlms_certificates AS c')->innerJoin('#__jlms_enrollments AS e ON e.id = c.enrollment_id')
            ->innerJoin(('#__jlms_certificate_documents AS d ON d.id = c.current_document_id '
                . 'AND d.certificate_id = c.id'))
            ->where('e.user_id = :user')->where('e.completed_at IS NOT NULL')->where('d.revoked_at IS NULL')
            ->bind(':user', $userId, ParameterType::INTEGER);
    }

    public function countForStudent(User $identity): int
    {
        $query = $this->studentDocumentsQuery($identity)->select('COUNT(*)');

        return (int) $this->db->setQuery($query)->loadResult();
    }

    /** @return list<array{enrollment_id:int,title:string,serial:string,issued_at:string,status:string}> */
    public function listForStudent(
        User $identity,
        ?array $enrollmentIds = null,
        int $offset = 0,
        int $limit = 0
    ): array {
        $query = $this->studentDocumentsQuery($identity)
            ->select(('e.id AS enrollment_id, d.serial, d.issued_at, d.status, d.identity_snapshot_json'))
            ->order('d.issued_at DESC, d.id DESC');
        if ($enrollmentIds !== null) {
            if (!$enrollmentIds) {
                return [];
            }
            if (count($enrollmentIds) > 50) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
            }
            $query->whereIn('e.id', array_map('intval', $enrollmentIds));
        }
        $items = [];
        foreach ($this->db->setQuery($query, $offset, $limit)->loadObjectList() as $row) {
            $snapshot = json_decode((string) $row->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
            if (!is_array($snapshot)) {
                continue;
            }
            $items[] = ['enrollment_id' => (int) $row->enrollment_id,
                'title' => (string) ($snapshot['course_title'] ?? ''), 'serial' => (string) $row->serial,
                'issued_at' => (string) $row->issued_at, 'status' => (string) $row->status];
        }
        return $items;
    }

    /**
     * Read the current Joomla account row for every certificate read/download.
     * The session User object can predate an administrator's block action.
     */
    private function assertCurrentStudent(User $identity): int
    {
        $userId = (int) $identity->id;
        if ($userId < 1 || $identity->guest) {
            throw new \RuntimeException('COM_JLMS_LOGIN_REQUIRED', 401);
        }
        $query = $this->db->createQuery()->select('u.id, u.block')
            ->from('#__users AS u')
            ->where('u.id = :certificateStudent')
            ->bind(':certificateStudent', $userId, ParameterType::INTEGER);
        $current = $this->db->setQuery($query)->loadObject();
        if (!$current || (int) $current->block === 1) {
            throw new \RuntimeException('COM_JLMS_LEARNING_DENIED', 403);
        }
        return $userId;
    }

    /**
     * Read-only, bounded administrative diagnosis of course completions that
     * have no certificate issuance. Never creates a certificate or changes
     * the frozen publication rules associated with the enrollment.
     *
     * @return list<array{enrollment_id:int,student_name:string,course_title:string,completed_at:string,reason:string,
     *     can_recover:bool,recovery_preferences_disabled:bool}>
     */
    public function adminUnissuedCompletions(User $identity, int $limit = 25): array
    {
        $this->assertCertificateAdministrator($identity);
        $limit = max(1, min(50, $limit));
        $query = $this->db->createQuery()
            ->select('e.id AS enrollment_id, e.completed_at, u.name AS student_name, c.title AS course_title,
                c.params_json, v.rules_json, cert.id AS certificate_id, cert.current_document_id')
            ->from('#__jlms_enrollments AS e')
            ->innerJoin('#__users AS u ON u.id = e.user_id')
            ->innerJoin('#__jlms_courses AS c ON c.id = e.course_id')
            ->innerJoin('#__jlms_course_versions AS v ON v.id = e.course_version_id AND v.course_id = e.course_id')
            ->leftJoin(('#__jlms_certificates AS cert ON cert.enrollment_id = e.id AND '
                . 'cert.course_version_id = e.course_version_id'))
            ->where('e.completed_at IS NOT NULL')->where('e.required_total > 0')
            ->where('e.completed_total >= e.required_total')->where("v.status = 'published'")
            ->where('(cert.id IS NULL OR cert.current_document_id IS NULL)')
            ->order('e.completed_at DESC, e.id DESC');
        $records = $this->db->setQuery($query, 0, $limit)->loadObjectList();
        if (!$records) {
            return [];
        }
        $activeTemplate = $this->db->createQuery()->select('id')->from('#__jlms_certificate_templates')
            ->where('state = 1')->order('id ASC');
        $templateExists = (int) $this->db->setQuery($activeTemplate, 0, 1)->loadResult() > 0;
        $globalEnabled = (bool) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
            ->get('certificate_enabled', 0);
        $result = [];
        foreach ($records as $record) {
            $reason = 'eligible_missing';
            $historical = false;
            $enabled = CertificatePreferences::enabled($globalEnabled, (string) $record->params_json);
            try {
                $rules = \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode((string) $record->rules_json);
                if (
                    ($rules['mode'] ?? 'learning') !== 'learning' || ($rules['certificate_enabled'] ?? false)
                    !== true
                ) {
                    $reason = 'version_disabled';
                    $historical = $rules['mode'] === 'learning' && $rules['certificate_enabled'] === false
                        && $record->certificate_id === null;
                } elseif (!$enabled) {
                    $reason = 'preferences_disabled';
                } elseif (!$templateExists) {
                    $reason = 'template_missing';
                } elseif ($record->certificate_id !== null && $record->current_document_id === null) {
                    $reason = 'document_missing';
                }
            } catch (\Throwable) {
                $reason = 'invalid_configuration';
            }
            $result[] = [
                'enrollment_id' => (int) $record->enrollment_id,
                'student_name' => (string) $record->student_name,
                'course_title' => (string) $record->course_title,
                'completed_at' => (string) $record->completed_at,
                'reason' => $reason,
                'can_recover' => $reason === 'eligible_missing' || ($historical && $enabled),
                'recovery_preferences_disabled' => $historical && !$enabled,
            ];
        }
        return $result;
    }

    /**
     * Explicit, administrator-approved issuance for completed enrollments tied to
     * a historical published version with certificate_enabled=false.
     * Never rewrites the frozen rules; preserves the original completion date.
     */
    public function adminRecoverHistorical(User $identity, int $enrollmentId, string $reason): void
    {
        $this->assertCertificateAdministrator($identity);
        $reason = trim($reason);
        if ($enrollmentId < 1 || mb_strlen($reason) < 8 || mb_strlen($reason) > 500) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
        }
        $this->db->transactionStart();
        try {
            $query = $this->db->createQuery()
                ->select('e.id, e.course_version_id, e.completed_at, c.params_json, v.rules_json, v.status')
                ->from('#__jlms_enrollments AS e')
                ->innerJoin('#__jlms_courses AS c ON c.id = e.course_id')
                ->innerJoin('#__jlms_course_versions AS v ON v.id = e.course_version_id AND v.course_id = e.course_id')
                ->where('e.id = :enrollment')->where('e.required_total > 0')
                ->where('e.completed_total >= e.required_total')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER);
            $query->setQuery((string) $query . ' FOR UPDATE');
            $row = $this->db->setQuery($query)->loadObject();
            if (!$row || $row->completed_at === null || $row->status !== 'published') {
                throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
            }
            $rules = \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode((string) $row->rules_json);
            if ($rules['mode'] !== 'learning' || $rules['certificate_enabled'] !== false) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $globalEnabled = (bool) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
                ->get('certificate_enabled', 0);
            if (!CertificatePreferences::enabled($globalEnabled, (string) $row->params_json)) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_DIAG_PREFERENCES_DISABLED', 409);
            }
            $courseVersionId = (int) $row->course_version_id;
            $existing = $this->db->createQuery()->select('id')->from('#__jlms_certificates')
                ->where('enrollment_id = :enrollment')->where('course_version_id = :version')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':version', $courseVersionId, ParameterType::INTEGER);
            if ((int) $this->db->setQuery($existing)->loadResult() > 0) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $issued = (new CertificateIssuer($this->db))->issueForCompletedEnrollment(
                $enrollmentId,
                (int) $row->course_version_id,
                (string) $row->completed_at,
                true
            );
            if (!$issued) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $certificate = $this->db->createQuery()->select('id, current_document_id')
                ->from('#__jlms_certificates')->where('enrollment_id = :enrollment')
                ->where('course_version_id = :version')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':version', $courseVersionId, ParameterType::INTEGER);
            $result = $this->db->setQuery($certificate)->loadObject();
            if (!$result || (int) $result->current_document_id < 1) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
            }
            $this->recordCertificateAudit(
                (int) $result->id,
                (int) $result->current_document_id,
                (int) $identity->id,
                'historical_recovery',
                ['enrollment_id' => $enrollmentId, 'course_version_id' => (int) $row->course_version_id,
                'reason' => $reason,
                'historical_rules_preserved' => true]
            );
            $this->db->transactionCommit();
        } catch (\Throwable $error) {
            $this->db->transactionRollback();
            throw $error;
        }
    }

    /**
     * Explicit manual recovery for a completed enrollment whose published
     * version already requires a certificate, but no issuance was recorded.
     * Never rewrites the frozen rules; preserves the original completion date.
     */
    public function adminRecoverMissing(User $identity, int $enrollmentId, string $reason): void
    {
        $this->assertCertificateAdministrator($identity);
        $reason = trim($reason);
        if ($enrollmentId < 1 || mb_strlen($reason) < 8 || mb_strlen($reason) > 500) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
        }
        $this->db->transactionStart();
        try {
            $query = $this->db->createQuery()
                ->select('e.id, e.course_version_id, e.completed_at, c.params_json, v.rules_json, v.status')
                ->from('#__jlms_enrollments AS e')
                ->innerJoin('#__jlms_courses AS c ON c.id = e.course_id')
                ->innerJoin('#__jlms_course_versions AS v ON v.id = e.course_version_id AND v.course_id = e.course_id')
                ->where('e.id = :enrollment')->where('e.required_total > 0')
                ->where('e.completed_total >= e.required_total')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER);
            $query->setQuery((string) $query . ' FOR UPDATE');
            $row = $this->db->setQuery($query)->loadObject();
            if (!$row || $row->completed_at === null || $row->status !== 'published') {
                throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
            }
            $rules = \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode((string) $row->rules_json);
            if ($rules['mode'] !== 'learning' || $rules['certificate_enabled'] !== true) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $globalEnabled = (bool) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
                ->get('certificate_enabled', 0);
            if (!CertificatePreferences::enabled($globalEnabled, (string) $row->params_json)) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $courseVersionId = (int) $row->course_version_id;
            $existing = $this->db->createQuery()->select('id')->from('#__jlms_certificates')
                ->where('enrollment_id = :enrollment')->where('course_version_id = :version')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':version', $courseVersionId, ParameterType::INTEGER);
            if ((int) $this->db->setQuery($existing)->loadResult() > 0) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $issued = (new CertificateIssuer($this->db))->issueForCompletedEnrollment(
                $enrollmentId,
                (int) $row->course_version_id,
                (string) $row->completed_at,
                false
            );
            if (!$issued) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
            }
            $certificate = $this->db->createQuery()->select('id, current_document_id')
                ->from('#__jlms_certificates')->where('enrollment_id = :enrollment')
                ->where('course_version_id = :version')
                ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':version', $courseVersionId, ParameterType::INTEGER);
            $result = $this->db->setQuery($certificate)->loadObject();
            if (!$result || (int) $result->current_document_id < 1) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
            }
            $this->recordCertificateAudit(
                (int) $result->id,
                (int) $result->current_document_id,
                (int) $identity->id,
                'missing_issuance_recovery',
                ['enrollment_id' => $enrollmentId, 'course_version_id' => (int) $row->course_version_id,
                'reason' => $reason,
                'published_rules_respected' => true]
            );
            $this->db->transactionCommit();
        } catch (\Throwable $error) {
            $this->db->transactionRollback();
            throw $error;
        }
    }

    /** @return array{handle:resource,size:int,mime:string,name:string,etag:string} */
    public function download(User $identity, int $enrollmentId): array
    {
        $userId = $this->assertCurrentStudent($identity);
        if ($enrollmentId < 1) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        $record = $this->document($userId, $enrollmentId);
        if (!$record) {
            throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        }
        if ($record->status === 'pending_render') {
            $this->renderPending($record, $userId, $enrollmentId);
            $this->assertCurrentStudent($identity);
            $record = $this->document($userId, $enrollmentId);
        }
        if (!$record || $record->status !== 'ready' || (int) $record->asset_id < 1) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
        }
        $assetId = (int) $record->asset_id;
        $readyStatus = 'ready';
        $pdfMime = 'application/pdf';
        $query = $this->db->createQuery()->select('a.*')->from('#__jlms_assets AS a')
            ->where('a.id = :asset')->where('a.status = :ready')->where('a.mime_type = :mime')
            ->bind(':asset', $assetId, ParameterType::INTEGER)->bind(':ready', $readyStatus)->bind(':mime', $pdfMime);
        $asset = $this->db->setQuery($query)->loadObject();
        if (!$asset) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $handle = $this->storage->open($asset);
        return ['handle' => $handle, 'size' => (int) $asset->byte_size, 'mime' => 'application/pdf',
            'name' => 'certificate-' . (string) $record->serial . '.pdf', 'etag' => '"' . (string) $asset
                ->sha256 . '"'];
    }

    private function document(int $userId, int $enrollmentId): ?object
    {
        $query = $this->db->createQuery()
            ->select('d.id AS document_id, d.certificate_id, d.serial, d.status, d.revision, d.pdf_asset_id AS asset_id,
                d.identity_snapshot_json, d.template_snapshot_json, e.user_id, e.id AS enrollment_id')
            ->from('#__jlms_certificates AS c')->innerJoin('#__jlms_enrollments AS e ON e.id = c.enrollment_id')
            ->innerJoin(('#__jlms_certificate_documents AS d ON d.id = c.current_document_id '
                . 'AND d.certificate_id = c.id'))
            ->where('e.id = :enrollment')
                ->where('e.user_id = :user')
                ->where('e.completed_at IS NOT NULL')->where('d.revoked_at IS NULL')
            ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':user', $userId, ParameterType::INTEGER);
        return $this->db->setQuery($query)->loadObject() ?: null;
    }

    private function renderPending(object $record, int $userId, int $enrollmentId): void
    {
        try {
            $identity = json_decode((string) $record->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
            $template = json_decode((string) $record->template_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            $this->logRenderFailure('snapshot', $error);
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
        }
        if (!is_array($identity) || !is_array($template)) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
        }
        $identity['serial'] = (string) $record->serial;
        try {
            $logoFile = $this->logoFile($template);
        } catch (\Throwable $error) {
            $this->logRenderFailure('logo', $error);
            throw $error;
        }
        try {
            $pdf = CertificatePdf::render($identity, $template, $logoFile);
        } catch (\Throwable $error) {
            $this->logRenderFailure('pdf', $error);
            throw $error;
        }
        try {
            // Do not use sys_get_temp_dir(): some shared hosts disallow it,
            // and no unencrypted PDF should be staged under public_html.
            $staged = $this->storage->stageGeneratedPdf($pdf);
        } catch (\Throwable $error) {
            $this->logRenderFailure('storage', $error);
            throw $error;
        }

        $started = false;
        $committed = false;
        try {
            $this->db->transactionStart();
            $started = true;
            $documentId = (int) $record->document_id;
            $locked = $this->db->createQuery()->select('d.id, d.status, c.id AS certificate_id')
                ->from('#__jlms_certificate_documents AS d')->innerJoin(('#__jlms_certificates AS c ON c.id = '
                    . 'd.certificate_id AND c.current_document_id = d.id'))
                ->innerJoin('#__jlms_enrollments AS e ON e.id = c.enrollment_id')->where('d.id = :document')
                ->where('e.id = :enrollment')->where('e.user_id = :user')->where('e.completed_at IS NOT NULL')
                ->bind(':document', $documentId, ParameterType::INTEGER)
                    ->bind(':enrollment', $enrollmentId, ParameterType::INTEGER)
                ->bind(':user', $userId, ParameterType::INTEGER);
            // Keep the original bound placeholders when appending the row lock.
            // Passing a SQL string to the driver here discards the query bindings.
            $locked->setQuery((string) $locked . ' FOR UPDATE');
            $current = $this->db->setQuery($locked)->loadObject();
            if (!$current) {
                throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
            }
            if ($current->status !== 'pending_render') {
                $this->db->transactionCommit();
                $started = false;
                $this->storage->remove((object) $staged);
                $committed = true;
                return;
            }
            $now = gmdate('Y-m-d H:i:s');
            $asset = (object) ($staged + ['asset_revision' => 1, 'status' => 'ready', 'scan_json' =>
                 '{"engine":"generated","result":"trusted"}',
                'created_by' => $userId, 'modified_by' => $userId, 'created_at' => $now, 'modified_at' => $now]);
            $this->db->insertObject('#__jlms_assets', $asset, 'id');
            $update = (object) ['id' => (int) $record->document_id, 'status' => 'ready',
                 'pdf_asset_id' => (int) $asset->id,
                'revision' => (int) $record->revision + 1];
            $this->db->updateObject('#__jlms_certificate_documents', $update, 'id');
            $this->db->transactionCommit();
            $started = false;
            $committed = true;
        } catch (\Throwable $error) {
            if ($started) {
                $this->db->transactionRollback();
            }
            if (!$committed) {
                $this->storage->remove((object) $staged);
            }
            $this->logRenderFailure('database', $error);
            throw $error;
        }
    }

    /** Log only operational phase and exception type, never names, paths or PDF data. */
    private function logRenderFailure(string $phase, \Throwable $error): void
    {
        Log::add(
            'Certificate PDF generation failure phase=' . $phase
            . '; error_type=' . get_debug_type($error)
            . '; error_code=' . (int) $error->getCode(),
            Log::ERROR,
            'com_jlms'
        );
    }

    private function logoFile(array $template): ?string
    {
        return CertificateLogoSnapshot::resolve($template);
    }

    /** @return array{items:list<array<string,mixed>>,total:int,limit:int,offset:int,filters:array<string,string>} */
    public function adminList(User $identity, array $filters = []): array
    {
        $this->assertCertificateAdministrator($identity);
        $search = trim((string) ($filters['q'] ?? ''));
        $search = function_exists('mb_substr') ? mb_substr($search, 0, 120) : substr($search, 0, 120);
        $status = (string) ($filters['status'] ?? '');
        if (!in_array($status, ['', 'pending_render', 'ready', 'revoked'], true)) {
            $status = '';
        }
        $limit = max(1, min(100, (int) ($filters['limit'] ?? 50)));
        $offset = max(0, min(50000, (int) ($filters['offset'] ?? 0)));
        // Only known columns/expressions may reach ORDER BY; searchtools
        // ordering is request-controlled and must never be concatenated raw.
        $allowedOrders = [
            'd.issued_at' => 'd.issued_at',
            'd.serial' => 'd.serial',
            'certificate_state' => "CASE WHEN d.revoked_at IS NOT NULL THEN 'revoked' ELSE d.status END",
            'student_name' => "JSON_UNQUOTE(JSON_EXTRACT(d.identity_snapshot_json, '$.name'))",
            'course_title' => "JSON_UNQUOTE(JSON_EXTRACT(d.identity_snapshot_json, '$.course_title'))",
            'c.id' => 'c.id',
        ];
        $order = (string) ($filters['ordering'] ?? 'd.issued_at');
        $direction = strtoupper((string) ($filters['direction'] ?? 'DESC'));
        if (!isset($allowedOrders[$order])) {
            $order = 'd.issued_at';
        }
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            $direction = 'DESC';
        }
        $where = $this->db->createQuery()->from('#__jlms_certificates AS c')
            ->innerJoin('#__jlms_enrollments AS e ON e.id = c.enrollment_id')
            ->innerJoin(('#__jlms_certificate_documents AS d ON d.id = c.current_document_id '
                . 'AND d.certificate_id = c.id'))
            ->innerJoin('#__jlms_course_versions AS v ON v.id = c.course_version_id');
        if ($status === 'revoked') {
            $where->where('d.revoked_at IS NOT NULL');
        } elseif ($status !== '') {
            $where->where('d.revoked_at IS NULL')->where('d.status = :status')->bind(':status', $status);
        }
        if ($search !== '') {
            $needle = '%' . $search . '%';
            $where->where(("(d.serial LIKE :search OR "
                . "JSON_UNQUOTE(JSON_EXTRACT(d.identity_snapshot_json, '$.name')) "
                . "LIKE :search OR "
                . "JSON_UNQUOTE(JSON_EXTRACT(d.identity_snapshot_json, "
                . "'$.course_title')) LIKE :search)"))
                ->bind(':search', $needle);
        }
        $countQuery = clone $where;
        $countQuery->clear('select')->select('COUNT(*)');
        $total = (int) $this->db->setQuery($countQuery)->loadResult();
        $lastOffset = $total > 0 ? intdiv($total - 1, $limit) * $limit : 0;
        $offset = min($offset, $lastOffset);
        $query = clone $where;
        $query->clear('select')->select(('c.id AS certificate_id, d.id AS document_id, d.serial, d.status, '
            . 'd.issued_at, d.revoked_at, d.identity_snapshot_json'))
            ->order($allowedOrders[$order] . ' ' . $direction)
            ->order('d.id DESC');
        $rows = $this->db->setQuery($query, $offset, $limit)->loadObjectList();
        $items = [];
        foreach ($rows as $row) {
            $snapshot = json_decode((string) $row->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
            $items[] = ['id' => (int) $row->certificate_id, 'document_id' => (int) $row->document_id,
                'serial' => (string) $row->serial, 'status' => $row->revoked_at ? 'revoked' : (string) $row->status,
                'issued_at' => (string) $row->issued_at, 'student_name' => (string) ($snapshot['name'] ?? ''),
                'course_title' => (string) ($snapshot['course_title'] ?? '')];
        }
        $this->recordCertificateAudit(null, null, (int) $identity->id, 'admin_list', ['result_count' =>
             count($items), 'status' => $status]);
        return ['items' => $items, 'total' => $total, 'limit' => $limit, 'offset' => $offset,
            'filters' => ['q' => $search, 'status' => $status]];
    }

    /** @return array<string,mixed> */
    public function adminDetail(User $identity, int $certificateId): array
    {
        $this->assertCertificateAdministrator($identity);
        if ($certificateId < 1) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        $record = $this->adminDocument($certificateId);
        if (!$record) {
            throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        }
        $identitySnapshot = json_decode((string) $record->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
        $templateSnapshot = json_decode((string) $record->template_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($identitySnapshot) || !is_array($templateSnapshot)) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
        }
        $this->recordCertificateAudit((int) $record->certificate_id, (int) $record->document_id, (int) $identity
            ->id, 'admin_view');
        $certificateId = (int) $record->certificate_id;
        $auditQuery = $this->db->createQuery()->select('action, actor_user_id, created_at')
            ->from('#__jlms_certificate_audit')->where('certificate_id = :certificate')
            ->bind(':certificate', $certificateId, ParameterType::INTEGER)->order('id DESC');
        $audit = $this->db->setQuery($auditQuery, 0, 50)->loadObjectList();
        return ['id' => (int) $record->certificate_id, 'document_id' => (int) $record->document_id,
            'serial' => (string) $record->serial, 'status' => $record->revoked_at ? 'revoked' :
                 (string) $record->status,
            'issued_at' => (string) $record->issued_at, 'revoked_at' => (string) ($record->revoked_at ?? ''),
            'revocation_reason' => (string) ($record->revocation_reason ?? ''), 'student_name' =>
                 (string) ($identitySnapshot['name'] ?? ''),
            'course_title' => (string) ($identitySnapshot['course_title'] ?? ''), 'completed_at' =>
                 (string) ($identitySnapshot['completed_at'] ?? ''),
            'course_version_id' => (int) ($identitySnapshot['course_version_id'] ?? 0), 'revision' =>
                 (int) $record->revision, 'template' => $templateSnapshot,
            'audit' => $audit];
    }

    /** @return array{handle:resource,size:int,mime:string,name:string,etag:string} */
    public function adminDownload(User $identity, int $certificateId): array
    {
        $this->assertCertificateAdministrator($identity);
        $record = $this->adminDocument($certificateId);
        if (!$record) {
            throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        }
        if ($record->status === 'pending_render' && !$record->revoked_at) {
            $this->renderPending($record, (int) $record->user_id, (int) $record->enrollment_id);
            $record = $this->adminDocument($certificateId);
        }
        if (!$record || $record->revoked_at || $record->status !== 'ready' || (int) $record->asset_id < 1) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
        }
        $assetId = (int) $record->asset_id;
        $readyStatus = 'ready';
        $pdfMime = 'application/pdf';
        $query = $this->db->createQuery()->select('a.*')->from('#__jlms_assets AS a')->where('a.id = :asset')
            ->where('a.status = :ready')->where('a.mime_type = :mime')
            ->bind(':asset', $assetId, ParameterType::INTEGER)->bind(':ready', $readyStatus)->bind(':mime', $pdfMime);
        $asset = $this->db->setQuery($query)->loadObject();
        if (!$asset) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $handle = $this->storage->open($asset);
        try {
            $this->recordCertificateAudit(
                (int) $record->certificate_id,
                (int) $record->document_id,
                (int) $identity->id,
                'admin_download'
            );
        } catch (\Throwable $error) {
            fclose($handle);
            throw $error;
        }
        return ['handle' => $handle, 'size' => (int) $asset->byte_size, 'mime' => 'application/pdf',
            'name' => 'certificate-' . (string) $record->serial . '.pdf', 'etag' => '"' . (string) $asset
                ->sha256 . '"'];
    }

    /**
     * Replace only the PDF binary from the original immutable issuance snapshots.
     * The same certificate/document, code, completion date and template snapshot
     * remain authoritative; the previous asset is retained for audit/retention.
     */
    public function adminRegenerate(User $identity, int $certificateId, int $expectedRevision, string $reason): void
    {
        $this->assertCertificateAdministrator($identity);
        $this->regenerate($identity, $certificateId, $expectedRevision, $reason);
    }

    private function regenerate(
        User $identity,
        int $certificateId,
        int $expectedRevision,
        string $reason,
        int $jobId = 0,
        string $leaseToken = ''
    ): void {
        $this->assertCertificateAdministrator($identity);
        $reason = trim($reason);
        if ($certificateId < 1 || $expectedRevision < 1 || mb_strlen($reason) < 8 || mb_strlen($reason) > 500) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
        }
        $record = $this->adminDocument($certificateId);
        if (!$record) {
            throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        }
        if ($record->revoked_at !== null || $record->status !== 'ready' || (int) $record->asset_id < 1) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 409);
        }
        if ((int) $record->revision !== $expectedRevision) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
        }

        try {
            $snapshot = json_decode((string) $record->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
            $template = json_decode((string) $record->template_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
            if (!is_array($snapshot) || !is_array($template)) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
            }
            $snapshot['serial'] = (string) $record->serial;
            $pdf = CertificatePdf::render($snapshot, $template, $this->logoFile($template));
        } catch (\Throwable $error) {
            if ($jobId > 0) {
                // A fixed invalid snapshot cannot improve on retry. Do not render twice just to diagnose it.
                throw new \DomainException('COM_JLMS_CERTIFICATE_RENDER_FAILED', 422, $error);
            }
            throw $error;
        }
        // Avoid sys_get_temp_dir(): it may be outside open_basedir on shared
        // hosting, and plaintext PDFs must not be staged below public_html.
        $staged = $this->storage->stageGeneratedPdf($pdf);

        $started = false;
        $committed = false;
        try {
            $this->db->transactionStart();
            $started = true;
            $this->assertCertificateAdministrator($identity);
            if ($jobId > 0) {
                $lease = $this->db->createQuery()->select('id')->from('#__jlms_jobs')
                    ->where('id = ' . $jobId)->where("kind = 'certificate_recovery'")
                    ->where("status = 'running'")->where('owner_user_id = ' . (int) $identity->id)
                    ->where('lease_token = ' . $this->db->quote($leaseToken))
                    ->where('lease_until > UTC_TIMESTAMP(6)');
                if (!(int) $this->db->setQuery((string) $lease . ' FOR UPDATE')->loadResult()) {
                    throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
                }
            }
            $lock = $this->db->createQuery()
                ->select('c.current_document_id, d.id, d.revision, d.status, d.revoked_at, d.pdf_asset_id,
                    d.serial, d.identity_snapshot_json, d.template_snapshot_json')
                ->from('#__jlms_certificates AS c')
                ->innerJoin(('#__jlms_certificate_documents AS d ON d.id = c.current_document_id '
                    . 'AND d.certificate_id = c.id'))
                ->where('c.id = ' . (int) $certificateId);
            $current = $this->db->setQuery((string) $lock . ' FOR UPDATE')->loadObject();
            if (
                !$current || (int) $current->id !== (int) $record->document_id
                || (int) $current->revision !== $expectedRevision
                || $current->revoked_at !== null || $current->status !== 'ready'
                || (int) $current->pdf_asset_id < 1
            ) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
            }
            // A concurrent edit/revocation must never change certified inputs
            // between render and the atomic asset replacement.
            if (
                (string) $current->serial !== (string) $record->serial
                || (string) $current->identity_snapshot_json !== (string) $record->identity_snapshot_json
                || (string) $current->template_snapshot_json !== (string) $record->template_snapshot_json
            ) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
            }

            $now = gmdate('Y-m-d H:i:s');
            $asset = (object) ($staged + [
                'asset_revision' => 1, 'status' => 'ready',
                'scan_json' => '{"engine":"generated","result":"trusted"}',
                'created_by' => (int) $identity->id, 'modified_by' => (int) $identity->id,
                'created_at' => $now, 'modified_at' => $now,
            ]);
            $this->db->insertObject('#__jlms_assets', $asset, 'id');
            $newAssetId = (int) $asset->id;
            $oldAssetId = (int) $current->pdf_asset_id;
            $document = (object) ['id' => (int) $current->id, 'pdf_asset_id' => $newAssetId,
                'revision' => $expectedRevision + 1];
            $this->db->updateObject('#__jlms_certificate_documents', $document, 'id');
            // Same transaction: audit failure rolls back the new PDF pointer.
            $previousHash = $this->db->setQuery(
                $this->db->createQuery()->select('sha256')->from('#__jlms_assets')
                    ->where('id = ' . $oldAssetId)
            )->loadResult();
            $context = [
                'reason' => $reason, 'previous_asset_id' => $oldAssetId,
                'previous_sha256' => (string) $previousHash, 'new_asset_id' => $newAssetId,
                'revision' => $expectedRevision + 1, 'sha256' => (string) $staged['sha256'],
            ];
            if ($jobId > 0) {
                $context['bulk_job_id'] = $jobId;
            }
            $this->recordCertificateAudit(
                $certificateId,
                (int) $current->id,
                (int) $identity->id,
                'admin_regenerate',
                $context
            );
            $this->db->transactionCommit();
            $started = false;
            $committed = true;
        } catch (\Throwable $error) {
            if ($started) {
                $this->db->transactionRollback();
            }
            if (!$committed) {
                $this->storage->remove((object) $staged);
            }
            throw $error;
        }
    }

    /** Bounded integrity page; no persisted render, audit write, or asset mutation. */
    public function adminIntegrity(User $identity, int $offset = 0): array
    {
        $this->assertCertificateAdministrator($identity);
        $limit = 10;
        $query = $this->db->createQuery()->from('#__jlms_certificates AS c')
            ->leftJoin('#__jlms_certificate_documents AS d ON d.id = c.current_document_id'
                . ' AND d.certificate_id = c.id')
            ->leftJoin('#__jlms_assets AS a ON a.id = d.pdf_asset_id');
        $count = clone $query;
        $total = (int) $this->db->setQuery($count->select('COUNT(*)'))->loadResult();
        $offset = min(max(0, $offset), $total > 0 ? intdiv($total - 1, $limit) * $limit : 0);
        $query->select('c.id AS certificate_id, d.id AS document_id, d.status AS document_status, '
            . 'd.revoked_at, d.revision, d.serial, d.identity_snapshot_json, d.template_snapshot_json, '
            . 'a.id AS asset_id, a.status, a.storage, a.storage_key, a.mime_type, a.byte_size, a.sha256')
            ->order('c.id ASC');
        $rows = $this->db->setQuery($query, $offset, $limit)->loadObjectList();
        $items = [];
        $counts = [];
        foreach ($rows as $record) {
            $result = $this->integrityRecord($record);
            $counts[$result['state']] = ($counts[$result['state']] ?? 0) + 1;
            $items[] = [
                'id' => (int) $record->certificate_id,
                'revision' => (int) $record->revision,
                'state' => $result['state'],
                'recoverable' => $result['recoverable'],
                'snapshot_valid' => $result['snapshot_valid'],
            ];
        }
        return ['items' => $items, 'counts' => $counts, 'total' => $total, 'offset' => $offset, 'limit' => $limit];
    }

    private function integrityRecord(object $record): array
    {
        $state = match (true) {
            (int) $record->document_id < 1 => 'document_missing',
            $record->revoked_at !== null || $record->document_status === 'revoked' => 'revoked',
            $record->document_status === 'pending_render' => 'pending_render',
            $record->document_status !== 'ready' => 'asset_invalid',
            (int) $record->asset_id < 1 => 'asset_invalid',
            default => $this->storage->inspectPdf($record),
        };
        $snapshotValid = false;
        if ($record->document_id && $state !== 'revoked') {
            try {
                $snapshot = json_decode((string) $record->identity_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
                $template = json_decode((string) $record->template_snapshot_json, true, 32, JSON_THROW_ON_ERROR);
                if (is_array($snapshot) && is_array($template)) {
                    $snapshot['serial'] = (string) $record->serial;
                    // In-memory verification only; never publish or persist a PDF here.
                    CertificatePdf::render($snapshot, $template, $this->logoFile($template));
                    $snapshotValid = true;
                }
            } catch (\Throwable $error) {
                // Report only a fixed state, never raw exception text or personal data.
            }
        }
        return [
            'state' => $state,
            'snapshot_valid' => $snapshotValid,
            'recoverable' => $snapshotValid && $record->document_status === 'ready'
                && in_array($state, ['file_missing', 'checksum_mismatch', 'authentication_failed'], true),
        ];
    }

    /** Freeze only metadata in the administrative request, never read or render all PDFs. */
    public function adminBulkPreview(User $identity, string $mode, int $first = 1, int $last = 0): array
    {
        $this->assertCertificateAdministrator($identity);
        $plan = $this->bulkPlan($mode, $first, $last);
        return [
            'mode' => $mode, 'first' => $first, 'last' => $last,
            'count' => count($plan['targets']), 'hash' => $plan['hash'],
        ];
    }

    /** Persist the exact confirmed document revisions. Only one bulk job may be active per site. */
    public function adminBulkQueue(
        User $identity,
        string $mode,
        int $first,
        int $last,
        string $hash,
        string $reason,
        string $mutationId
    ): int {
        $this->assertCertificateAdministrator($identity);
        $reason = trim($reason);
        if (
            mb_strlen($reason) < 8 || mb_strlen($reason) > 500
            || preg_match('/\A[a-f0-9]{64}\z/D', $hash) !== 1
            || preg_match('/\A[a-f0-9]{32}\z/D', $mutationId) !== 1
        ) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
        }
        $this->db->transactionStart();
        try {
            // Serialize admission using the component's existing stable extension row.
            $lock = $this->db->createQuery()->select('extension_id')->from('#__extensions')
                ->where("type = 'component'")->where("element = 'com_jlms'");
            if (!(int) $this->db->setQuery((string) $lock . ' FOR UPDATE')->loadResult()) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_UNAVAILABLE', 503);
            }
            $this->assertCertificateAdministrator($identity);
            $owner = (int) $identity->id;
            $previous = $this->db->createQuery()->select('id, scope_json, payload_json')->from('#__jlms_jobs')
                ->where("kind = 'certificate_recovery'")->where('owner_user_id = ' . $owner)
                ->where("JSON_UNQUOTE(JSON_EXTRACT(scope_json, '$.mutation_id')) = " . $this->db->quote($mutationId));
            $existing = $this->db->setQuery($previous)->loadObject();
            $scope = [
                'mode' => $mode, 'first' => $first, 'last' => $last,
                'hash' => $hash, 'mutation_id' => $mutationId,
            ];
            $scopeJson = json_encode($scope, JSON_THROW_ON_ERROR);
            if ($existing) {
                $payload = json_decode((string) $existing->payload_json, true, 32, JSON_THROW_ON_ERROR);
                if ((string) $existing->scope_json !== $scopeJson || ($payload['reason'] ?? '') !== $reason) {
                    throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
                }
                $this->db->transactionCommit();
                return (int) $existing->id;
            }
            $active = $this->db->createQuery()->select('id')->from('#__jlms_jobs')
                ->where("kind = 'certificate_recovery'")->where("status IN ('queued','running')");
            if ((int) $this->db->setQuery($active, 0, 1)->loadResult()) {
                throw new \RuntimeException('COM_JLMS_CERT_BULK_ACTIVE', 409);
            }
            $plan = $this->bulkPlan($mode, $first, $last);
            if (!$plan['targets'] || !hash_equals($hash, $plan['hash'])) {
                throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
            }
            $now = gmdate('Y-m-d H:i:s');
            $job = (object) [
                'kind' => 'certificate_recovery', 'owner_user_id' => $owner,
                'scope_json' => $scopeJson,
                'payload_json' => json_encode(
                    ['reason' => $reason, 'targets' => $plan['targets']],
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                ),
                'status' => 'queued',
                'cursor_json' => json_encode(['offset' => 0, 'attempt' => 0, 'results' => []], JSON_THROW_ON_ERROR),
                'progress_done' => 0, 'progress_total' => count($plan['targets']),
                'attempts' => 0, 'available_at' => $now, 'created_at' => $now,
            ];
            $this->db->insertObject('#__jlms_jobs', $job, 'id');
            $this->db->transactionCommit();
            return (int) $job->id;
        } catch (\Throwable $error) {
            $this->db->transactionRollback();
            throw $error;
        }
    }

    /** Fixed scope, with no silent truncation. Large sites can partition explicit ID ranges. */
    private function bulkPlan(string $mode, int $first, int $last): array
    {
        if (!in_array($mode, ['selective', 'full'], true) || $first < 1 || ($last !== 0 && $last < $first)) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
        }
        $query = $this->db->createQuery()->select('c.id AS certificate_id, d.id AS document_id, d.revision')
            ->from('#__jlms_certificates AS c')->innerJoin(
                '#__jlms_certificate_documents AS d ON d.id = c.current_document_id AND d.certificate_id = c.id'
            )->where("d.status = 'ready'")->where('d.revoked_at IS NULL')->where('d.pdf_asset_id > 0')
            ->where('c.id >= ' . $first)->order('c.id ASC');
        if ($last > 0) {
            $query->where('c.id <= ' . $last);
        }
        $targets = [];
        foreach ($this->db->setQuery($query, 0, 1001)->loadObjectList() as $row) {
            $targets[] = [(int) $row->certificate_id, (int) $row->document_id, (int) $row->revision];
        }
        if (count($targets) > 1000) {
            throw new \RuntimeException('COM_JLMS_CERT_BULK_SCOPE_TOO_LARGE', 422);
        }
        return [
            'targets' => $targets,
            'hash' => hash('sha256', json_encode([$mode, $first, $last, $targets], JSON_THROW_ON_ERROR)),
        ];
    }

    /** Metadata and outcomes only, without snapshot contents, file paths or operator reasons. */
    public function adminBulkStatus(User $identity, int $jobId): array
    {
        $this->assertCertificateAdministrator($identity);
        $query = $this->db->createQuery()->select('id,status,scope_json,cursor_json,progress_done,progress_total')
            ->from('#__jlms_jobs')->where("kind = 'certificate_recovery'")->where('id = ' . $jobId);
        $job = $this->db->setQuery($query)->loadObject();
        if (!$job) {
            throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        }
        $cursor = json_decode((string) $job->cursor_json, true, 32, JSON_THROW_ON_ERROR);
        $scope = json_decode((string) $job->scope_json, true, 32, JSON_THROW_ON_ERROR);
        return [
            'id' => (int) $job->id, 'status' => (string) $job->status,
            'mode' => $scope['mode'], 'done' => (int) $job->progress_done,
            'total' => (int) $job->progress_total, 'results' => $cursor['results'],
        ];
    }

    /** Sanitized, paginated administrative history; never returns payloads or personal data. */
    public function adminBulkJobs(User $identity, int $limit = 20, int $offset = 0): array
    {
        $this->assertCertificateAdministrator($identity);
        $limit = max(1, min(100, $limit));
        $offset = max(0, min(1000000, $offset));
        $query = $this->db->createQuery()->select('id,status,scope_json,progress_done,progress_total,created_at')
            ->from('#__jlms_jobs')->where("kind = 'certificate_recovery'")->order('id DESC');
        $rows = $this->db->setQuery($query, $offset, $limit)->loadObjectList();
        $countQuery = $this->db->createQuery()->select('COUNT(*)')->from('#__jlms_jobs')
            ->where("kind = 'certificate_recovery'");
        $total = (int) $this->db->setQuery($countQuery)->loadResult();
        $jobs = [];
        foreach ($rows as $row) {
            $scope = json_decode((string) $row->scope_json, true, 32, JSON_THROW_ON_ERROR);
            $jobs[] = [
                'id' => (int) $row->id,
                'status' => (string) $row->status,
                'mode' => (string) ($scope['mode'] ?? 'unknown'),
                'done' => (int) $row->progress_done,
                'total' => (int) $row->progress_total,
                'created_at' => (string) $row->created_at,
            ];
        }
        return ['items' => $jobs, 'total' => $total, 'limit' => $limit, 'offset' => $offset];
    }

    /** Scheduler entry point: each document is fenced by both lease and original revision. */
    public function processCertificateJobs(int $limit = 5): array
    {
        $limit = max(1, min(5, $limit));
        // Soft wall-time budget: never start another PDF after the allotted time.
        // An in-flight render may finish; lease fencing still protects the checkpoint.
        $deadline = hrtime(true) + 15_000_000_000;
        $query = $this->db->createQuery()->select('*')->from('#__jlms_jobs')
            ->where("kind = 'certificate_recovery'")->where("status IN ('queued','running')")
            ->where('available_at <= UTC_TIMESTAMP(6)')
            ->where('(lease_until IS NULL OR lease_until < UTC_TIMESTAMP(6))')->order('id ASC');
        $job = $this->db->setQuery($query, 0, 1)->loadObject();
        if (!$job) {
            return ['processed' => 0, 'failed' => 0];
        }
        $id = (int) $job->id;
        $token = bin2hex(random_bytes(32));
        $claim = $this->db->createQuery()->update('#__jlms_jobs')->set("status = 'running'")
            ->set('lease_token = ' . $this->db->quote($token))
            ->set('lease_until = DATE_ADD(UTC_TIMESTAMP(6), INTERVAL 5 MINUTE)')
            ->set('attempts = attempts + 1')->where('id = ' . $id)
            ->where("status IN ('queued','running')")->where('available_at <= UTC_TIMESTAMP(6)')
            ->where('(lease_until IS NULL OR lease_until < UTC_TIMESTAMP(6))');
        $this->db->setQuery($claim)->execute();
        if ($this->db->getAffectedRows() !== 1) {
            return ['processed' => 0, 'failed' => 0];
        }
        $processed = 0;
        $failed = 0;
        try {
            // Another worker may have finished a batch between selection and claim.
            $current = $this->db->createQuery()->select('*')->from('#__jlms_jobs')
                ->where('id = ' . $id)->where('lease_token = ' . $this->db->quote($token))
                ->where('lease_until > UTC_TIMESTAMP(6)');
            $job = $this->db->setQuery($current)->loadObject();
            if (!$job) {
                return ['processed' => 0, 'failed' => 0];
            }
            $actor = new User((int) $job->owner_user_id);
            $this->assertCertificateAdministrator($actor);
            $scope = json_decode((string) $job->scope_json, true, 32, JSON_THROW_ON_ERROR);
            $payload = json_decode((string) $job->payload_json, true, 32, JSON_THROW_ON_ERROR);
            $cursor = json_decode((string) $job->cursor_json, true, 32, JSON_THROW_ON_ERROR);
            $targets = $payload['targets'] ?? [];
            if (
                !is_array($targets) || !array_is_list($targets) || !$targets || count($targets) > 1000
                || count($targets) !== (int) $job->progress_total
                || !in_array($scope['mode'] ?? '', ['selective', 'full'], true)
                || !is_string($scope['hash'] ?? null)
                || !hash_equals($scope['hash'], hash('sha256', json_encode(
                    [$scope['mode'], $scope['first'], $scope['last'], $targets],
                    JSON_THROW_ON_ERROR
                )))
                || !is_int($cursor['offset'] ?? null) || $cursor['offset'] < 0
                || $cursor['offset'] > count($targets) || !is_int($cursor['attempt'] ?? null)
                || $cursor['attempt'] < 0 || $cursor['attempt'] > 3
                || !is_array($cursor['results'] ?? null) || count($cursor['results']) !== $cursor['offset']
                || !is_string($payload['reason'] ?? null)
                || mb_strlen($payload['reason']) < 8 || mb_strlen($payload['reason']) > 500
            ) {
                throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
            }
            while (
                $processed < $limit && $cursor['offset'] < count($targets)
                && ($processed === 0 || hrtime(true) < $deadline)
            ) {
                $this->assertCertificateAdministrator($actor);
                $target = $targets[$cursor['offset']];
                if (
                    !is_array($target) || count($target) !== 3 || !array_is_list($target)
                    || count(array_filter($target, static fn($v): bool => is_int($v) && $v > 0)) !== 3
                ) {
                    throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 422);
                }
                // A crash between the committed asset swap and this checkpoint is replay-safe.
                if ($this->bulkAlreadyRegenerated($id, $target)) {
                    $outcome = 'regenerated';
                } elseif ($cursor['attempt'] >= 3) {
                    $outcome = 'failed_retry_limit';
                } else {
                    ++$cursor['attempt'];
                    $this->bulkCheckpoint($id, $token, $cursor, 'running');
                    try {
                        $outcome = $this->bulkProcessTarget($actor, $id, $token, $scope['mode'], $payload, $target);
                    } catch (\Throwable $error) {
                        if ($error->getCode() === 403) {
                            throw $error;
                        }
                        if ($error instanceof \DomainException && $error->getCode() === 422) {
                            $outcome = 'failed_snapshot';
                        } elseif ($cursor['attempt'] < 3 && $error->getCode() !== 409) {
                            $this->bulkCheckpoint($id, $token, $cursor, 'queued', true);
                            return ['processed' => $processed, 'failed' => $failed + 1];
                        } else {
                            $outcome = $error->getCode() === 409 ? 'skipped_changed' : 'failed_retry_limit';
                        }
                    }
                }
                $cursor['results'][] = ['id' => $target[0], 'state' => $outcome];
                ++$cursor['offset'];
                $cursor['attempt'] = 0;
                ++$processed;
                $failed += (int) str_starts_with($outcome, 'failed_');
                $this->bulkCheckpoint($id, $token, $cursor, 'running');
            }
            $finished = $cursor['offset'] >= count($targets);
            $this->bulkCheckpoint($id, $token, $cursor, $finished ? 'succeeded' : 'queued');
        } catch (\Throwable $error) {
            // No raw exception, recipient data or secret is recorded.
            $update = $this->db->createQuery()->update('#__jlms_jobs')->set("status = 'failed'")
                ->set("error_code = 'certificate_recovery_failed'")->set('lease_token = NULL')
                ->set('lease_until = NULL')->set('finished_at = UTC_TIMESTAMP(6)')
                ->where('id = ' . $id)->where('lease_token = ' . $this->db->quote($token))
                ->where('lease_until > UTC_TIMESTAMP(6)');
            $this->db->setQuery($update)->execute();
            ++$failed;
        }
        return ['processed' => $processed, 'failed' => $failed];
    }

    private function bulkCheckpoint(int $jobId, string $token, array $cursor, string $status, bool $retry = false): void
    {
        $update = $this->db->createQuery()->update('#__jlms_jobs')
            ->set('cursor_json = ' . $this->db->quote(json_encode($cursor, JSON_THROW_ON_ERROR)))
            ->set('progress_done = ' . (int) $cursor['offset'])->set('status = ' . $this->db->quote($status))
            ->where('id = ' . $jobId)->where("status = 'running'")
            ->where('lease_token = ' . $this->db->quote($token))->where('lease_until > UTC_TIMESTAMP(6)');
        if ($status === 'running') {
            $update->set('lease_until = DATE_ADD(UTC_TIMESTAMP(6), INTERVAL 5 MINUTE)');
        } else {
            $update->set('lease_token = NULL')->set('lease_until = NULL');
            if ($status === 'succeeded') {
                $update->set('finished_at = UTC_TIMESTAMP(6)');
            } else {
                // Retry a transient failure at most twice after the original attempt.
                $delay = $cursor['attempt'] > 1 ? 60 : 30;
                $update->set($retry ? 'available_at = DATE_ADD(UTC_TIMESTAMP(6), INTERVAL ' . $delay . ' SECOND)'
                    : 'available_at = UTC_TIMESTAMP(6)');
            }
        }
        $this->db->setQuery($update)->execute();
        if ($this->db->getAffectedRows() !== 1) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_REVISION_CONFLICT', 409);
        }
    }

    private function bulkAlreadyRegenerated(int $jobId, array $target): bool
    {
        $query = $this->db->createQuery()->select('id')->from('#__jlms_certificate_audit')
            ->where('certificate_id = ' . $target[0])->where('document_id = ' . $target[1])
            ->where("action = 'admin_regenerate'")
            ->where("JSON_UNQUOTE(JSON_EXTRACT(context_json, '$.bulk_job_id')) = "
                . $this->db->quote((string) $jobId))
            ->where("JSON_UNQUOTE(JSON_EXTRACT(context_json, '$.revision')) = "
                . $this->db->quote((string) ($target[2] + 1)));
        return (int) $this->db->setQuery($query, 0, 1)->loadResult() > 0;
    }

    private function bulkProcessTarget(
        User $actor,
        int $jobId,
        string $token,
        string $mode,
        array $payload,
        array $target
    ): string {
        $query = $this->db->createQuery()->select('c.id AS certificate_id, d.id AS document_id, '
            . 'd.status AS document_status, d.revoked_at, d.revision, d.serial, '
            . 'd.identity_snapshot_json, d.template_snapshot_json, '
            . 'a.id AS asset_id, a.status, a.storage, a.storage_key, a.mime_type, a.byte_size, a.sha256')
            ->from('#__jlms_certificates AS c')->innerJoin(
                '#__jlms_certificate_documents AS d ON d.id = c.current_document_id AND d.certificate_id = c.id'
            )->leftJoin('#__jlms_assets AS a ON a.id = d.pdf_asset_id')
            ->where('c.id = ' . $target[0]);
        $record = $this->db->setQuery($query)->loadObject();
        if (
            !$record || (int) $record->document_id !== $target[1] || (int) $record->revision !== $target[2]
            || $record->document_status !== 'ready' || $record->revoked_at !== null
        ) {
            return 'skipped_changed';
        }
        $state = (int) $record->asset_id > 0 ? $this->storage->inspectPdf($record) : 'asset_invalid';
        if ($state === 'storage_unavailable') {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        if ($mode === 'selective' && $state === 'intact') {
            return 'skipped_intact';
        }
        if (!in_array($state, ['intact', 'file_missing', 'checksum_mismatch', 'authentication_failed'], true)) {
            return 'failed_asset';
        }
        $this->regenerate($actor, $target[0], $target[2], $payload['reason'], $jobId, $token);
        return 'regenerated';
    }

    private function assertCertificateAdministrator(User $identity): void
    {
        // Administrator permissions and account state must be read again for
        // every certificate operation. The Joomla session identity can be stale
        // after a block, group change or explicit permission revocation.
        $userId = (int) $identity->id;
        if ($userId < 1 || $identity->guest) {
            throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
        }
        $actor = new User($userId);
        $actor->clearAccessRights();
        if (
            !$actor->id || $actor->block
            || !$actor->authorise('core.manage', 'com_jlms')
            || !$actor->authorise('jlms.certificates.manage', 'com_jlms')
        ) {
            throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
        }
    }

    private function adminDocument(int $certificateId): ?object
    {
        $query = $this->db->createQuery()->select(('c.id AS certificate_id, c.enrollment_id, d.id AS document_id, '
            . 'd.serial, d.status, d.issued_at, d.revoked_at, '
            . 'd.revocation_reason, d.revision, d.pdf_asset_id AS asset_id, '
            . 'd.identity_snapshot_json, d.template_snapshot_json, e.user_id'))
            ->from('#__jlms_certificates AS c')->innerJoin('#__jlms_enrollments AS e ON e.id = c.enrollment_id')
            ->innerJoin(('#__jlms_certificate_documents AS d ON d.id = c.current_document_id '
                . 'AND d.certificate_id = c.id'))
            ->where('c.id = :certificate')->bind(':certificate', $certificateId, ParameterType::INTEGER);
        return $this->db->setQuery($query)->loadObject() ?: null;
    }

    private function recordCertificateAudit(
        ?int $certificateId,
        ?int $documentId,
        int $actorId,
        string $action,
        array $context = []
    ): void {
        $row = (object) ['certificate_id' => $certificateId, 'document_id' => $documentId, 'actor_user_id' => $actorId,
            'action' => $action, 'context_json' => json_encode($context, JSON_THROW_ON_ERROR |
                JSON_UNESCAPED_UNICODE), 'created_at' => gmdate('Y-m-d H:i:s')];
        try {
            $this->db->insertObject('#__jlms_certificate_audit', $row, 'id');
        } catch (\Throwable $error) {
            throw new \RuntimeException('COM_JLMS_CERTIFICATE_AUDIT_FAILED', 503, $error);
        }
    }
}
