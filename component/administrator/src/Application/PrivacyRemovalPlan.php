<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Internal read-only policy: one blocker implementation for preview and Joomla Privacy erasure. */
final class PrivacyRemovalPlan
{
    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /** Read-only, subject-scoped counts shared by preflight and the removal transaction. */
    public function blockers(int $userId): array
    {
        $db = $this->db;
        $query = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_certificate_documents', 'd'))
            ->innerJoin($db->quoteName('#__jlms_certificates', 'c') . ' ON ' . $db->quoteName('c.id') . ' = '
                . $db->quoteName('d.certificate_id'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON ' . $db->quoteName('e.id') . ' = '
                . $db->quoteName('c.enrollment_id'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $userId);
        $documents = (int) $db->setQuery($query)->loadResult();

        $jobsQuery = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_jobs'))
            ->where($db->quoteName('owner_user_id') . ' = :userId')
            ->bind(':userId', $userId);
        $jobs = (int) $db->setQuery($jobsQuery)->loadResult();

        $outboxQuery = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_outbox', 'o'))
            ->where($db->quoteName('o.aggregate_type') . ' = ' . $db->quote('enrollment'))
            ->where($db->quoteName('o.aggregate_id') . ' IN (' . $db->createQuery()
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__jlms_enrollments'))
                ->where($db->quoteName('user_id') . ' = ' . (int) $userId) . ')');
        $outbox = (int) $db->setQuery($outboxQuery)->loadResult();

        // Never orphan deliverable mail or retain recipient PII in an in-flight queue.
        // Terminal records are sanitized in the same removal transaction below.
        $pendingMailQuery = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_mail_queue'))
            ->where($db->quoteName('recipient_user_id') . ' = :userId')
            ->where($db->quoteName('state') . " IN ('pending','retry','sending')")
            ->bind(':userId', $userId);
        $pendingMail = (int) $db->setQuery($pendingMailQuery)->loadResult();

        // Audit tables with NOT NULL account references cannot be safely
        // anonymized in place without altering legally relevant provenance.
        // Reject removal until the site controller documents disposition.
        $blockers = [
            'PLG_PRIVACY_JDLEARN_BLOCK_DOCUMENTS' => $documents,
            'PLG_PRIVACY_JDLEARN_BLOCK_JOBS' => $jobs,
            'PLG_PRIVACY_JDLEARN_BLOCK_OUTBOX' => $outbox,
            'PLG_PRIVACY_JDLEARN_BLOCK_ACTIVE_MAIL' => $pendingMail,
        ];
        foreach (
            [
            ['#__jlms_certificate_audit', 'actor_user_id', 'PLG_PRIVACY_JDLEARN_BLOCK_CERTIFICATE_AUDIT'],
            ['#__jlms_version_equivalences', 'approved_by', 'PLG_PRIVACY_JDLEARN_BLOCK_EQUIVALENCES'],
            ['#__jlms_course_announcement_campaigns', 'requested_by', 'PLG_PRIVACY_JDLEARN_BLOCK_CAMPAIGNS'],
            ] as [$auditTable, $auditColumn, $reason]
        ) {
            $auditQuery = $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName($auditTable))
                ->where($db->quoteName($auditColumn) . ' = :userId')
                ->bind(':userId', $userId);

            $blockers[$reason] = (int) $db->setQuery($auditQuery)->loadResult();
        }

        return array_filter($blockers, static fn(int $count): bool => $count > 0);
    }

    /** Primary affected record counts; related editorial attributions are also detached on erasure. */
    public function effects(int $userId): array
    {
        if ($userId < 1) {
            throw new \InvalidArgumentException('COM_JLMS_INVALID_INPUT');
        }

        $db = $this->db;
        $result = [];
        foreach (
            [
                'enrollments' => ['enrollments', 'user_id'],
                'requests' => ['enrollment_requests', 'user_id'],
                'subjects' => ['subjects', 'user_id'],
                'consents' => ['mail_consents', 'user_id'],
                'tokens' => ['mail_unsubscribe_tokens', 'user_id'],
            ] as $key => [$table, $column]
        ) {
            $query = $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__jlms_' . $table))
                ->where($db->quoteName($column) . ' = :userId')
                ->bind(':userId', $userId, ParameterType::INTEGER);
            $result[$key] = (int) $db->setQuery($query)->loadResult();
        }

        $sessions = $db->createQuery()->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_progress_sessions', 's'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = s.enrollment_id')
            ->where('e.user_id = :userId')->bind(':userId', $userId, ParameterType::INTEGER);
        $result['sessions'] = (int) $db->setQuery($sessions)->loadResult();
        $answers = $db->createQuery()->select('COUNT(*)')
            ->from($db->quoteName('#__jlms_attempt_answers', 'ans'))
            ->innerJoin($db->quoteName('#__jlms_attempt_questions', 'q') . ' ON q.id = ans.attempt_question_id')
            ->innerJoin($db->quoteName('#__jlms_attempts', 'a') . ' ON a.id = q.attempt_id')
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = a.enrollment_id')
            ->where('e.user_id = :userId')->bind(':userId', $userId, ParameterType::INTEGER);
        $result['answers'] = (int) $db->setQuery($answers)->loadResult();
        $mail = $db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__jlms_mail_queue'))
            ->where('recipient_user_id = :userId')->bind(':userId', $userId, ParameterType::INTEGER)
            ->where("state NOT IN ('pending','retry','sending')");
        $result['mail'] = (int) $db->setQuery($mail)->loadResult();

        return $result;
    }
}
