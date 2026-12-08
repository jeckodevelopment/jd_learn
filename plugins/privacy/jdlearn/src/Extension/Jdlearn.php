<?php

declare(strict_types=1);

namespace Jlms\Plugin\Privacy\Jdlearn\Extension;

use Joomla\CMS\Event\Privacy\CanRemoveDataEvent;
use Joomla\CMS\Event\Privacy\CollectCapabilitiesEvent;
use Joomla\CMS\Event\Privacy\ExportRequestEvent;
use Joomla\CMS\Event\Privacy\RemoveDataEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Component\Privacy\Administrator\Plugin\PrivacyPlugin;
use Joomla\Component\Privacy\Administrator\Removal\Status;
use Joomla\Event\SubscriberInterface;

final class Jdlearn extends PrivacyPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onPrivacyCollectAdminCapabilities' => 'onPrivacyCollectAdminCapabilities',
            'onPrivacyExportRequest' => 'onPrivacyExportRequest',
            'onPrivacyCanRemoveData' => 'onPrivacyCanRemoveData',
            'onPrivacyRemoveData' => 'onPrivacyRemoveData',
        ];
    }

    public function onPrivacyCollectAdminCapabilities(CollectCapabilitiesEvent $event): void
    {
        $this->loadPrivacyLanguage();

        $event->addResult([
            Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_TITLE') => [
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_ENROLLMENTS'),
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_PROGRESS'),
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_ATTEMPTS'),
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_CERTIFICATES'),
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_LEARNING_HISTORY'),
                Text::_('PLG_PRIVACY_JDLEARN_CAPABILITY_MAIL_CONSENT'),
            ],
        ]);
    }

    public function onPrivacyExportRequest(ExportRequestEvent $event): void
    {
        $this->loadPrivacyLanguage();

        $user = $event->getUser();

        // A guest or unresolved account is not a valid data subject.
        if (!$user || (int) $user->id <= 0) {
            return;
        }

        $db = $this->getDatabase();
        $enrollmentDomain = $this->createDomain('jdlearn_enrollments', 'plg_privacy_jdlearn_domain_enrollments');
        $requestDomain = $this->createDomain('jdlearn_enrollment_requests', 'plg_privacy_jdlearn_domain_requests');
        $progressDomain = $this->createDomain('jdlearn_progress', 'plg_privacy_jdlearn_domain_progress');
        $attemptDomain = $this->createDomain('jdlearn_attempts', 'plg_privacy_jdlearn_domain_attempts');
        $answerDomain = $this->createDomain('jdlearn_answers', 'plg_privacy_jdlearn_domain_answers');
        $certificateDomain = $this->createDomain('jdlearn_certificates', 'plg_privacy_jdlearn_domain_certificates');
        $consentDomain = $this->createDomain(
            'jdlearn_course_announcement_consent',
            'plg_privacy_jdlearn_domain_course_announcement_consent'
        );

        $query = $db->createQuery()
            ->select([
                $db->quoteName('id'), $db->quoteName('course_id'), $db->quoteName('course_version_id'),
                $db->quoteName('edition_id'), $db->quoteName('status'), $db->quoteName('origin'),
                $db->quoteName('required_total'), $db->quoteName('completed_total'),
                $db->quoteName('started_at'), $db->quoteName('completed_at'), $db->quoteName('last_activity_at'),
                $db->quoteName('starts_at'), $db->quoteName('ends_at'), $db->quoteName('created_at'),
            ])
            ->from($db->quoteName('#__jlms_enrollments'))
            ->where($db->quoteName('user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        $enrollments = $db->setQuery($query)->loadObjectList();

        foreach ($enrollments as $enrollment) {
            $enrollmentDomain->addItem($this->createItemFromArray((array) $enrollment));
        }

        $requestQuery = $db->createQuery()
            ->select([
                $db->quoteName('id'), $db->quoteName('edition_id'), $db->quoteName('status'),
                $db->quoteName('reason'), $db->quoteName('decided_at'), $db->quoteName('created_at'),
            ])
            ->from($db->quoteName('#__jlms_enrollment_requests'))
            ->where($db->quoteName('user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($requestQuery)->loadObjectList() as $request) {
            $requestDomain->addItem($this->createItemFromArray((array) $request));
        }

        $progressQuery = $db->createQuery()
            ->select([
                $db->quoteName('p.course_version_id'), $db->quoteName('p.lesson_id'),
                $db->quoteName('p.source_revision'), $db->quoteName('p.covered_ms'),
                $db->quoteName('p.resume_ms'), $db->quoteName('p.state'),
                $db->quoteName('p.coverage_json'), $db->quoteName('p.completed_at'), $db
                    ->quoteName('p.last_activity_at'),
                $db->quoteName('e.course_id'), $db->quoteName('e.edition_id'),
            ])
            ->from($db->quoteName('#__jlms_lesson_progress', 'p'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON ' . $db->quoteName('e.id') . ' = '
                . $db->quoteName('p.enrollment_id'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($progressQuery)->loadObjectList() as $progress) {
            $progressDomain->addItem($this->createItemFromArray((array) $progress));
        }

        $attemptQuery = $db->createQuery()
            ->select([
                $db->quoteName('a.id'), $db->quoteName('e.course_id'), $db->quoteName('a.course_version_id'),
                $db->quoteName('a.quiz_id'), $db->quoteName('a.attempt_no'), $db->quoteName('a.status'),
                $db->quoteName('a.max_points'), $db->quoteName('a.score_points'), $db->quoteName('a.passed'),
                $db->quoteName('a.started_at'), $db->quoteName('a.submitted_at'),
            ])
            ->from($db->quoteName('#__jlms_attempts', 'a'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON ' . $db->quoteName('e.id') . ' = '
                . $db->quoteName('a.enrollment_id'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($attemptQuery)->loadObjectList() as $attempt) {
            $attemptDomain->addItem($this->createItemFromArray((array) $attempt));
        }

        $answerQuery = $db->createQuery()
            ->select([
                $db->quoteName('a.id', 'attempt_id'), $db->quoteName('a.quiz_id'),
                $db->quoteName('aq.display_order'), $db->quoteName('ans.answer_json'), $db->quoteName('ans.saved_at'),
            ])
            ->from($db->quoteName('#__jlms_attempt_answers', 'ans'))
            ->innerJoin($db->quoteName('#__jlms_attempt_questions', 'aq') . ' ON ' . $db->quoteName('aq.id')
                . ' = ' . $db->quoteName('ans.attempt_question_id'))
            ->innerJoin($db->quoteName('#__jlms_attempts', 'a') . ' ON ' . $db->quoteName('a.id') . ' = ' . $db
                ->quoteName('aq.attempt_id'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON ' . $db->quoteName('e.id') . ' = '
                . $db->quoteName('a.enrollment_id'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($answerQuery)->loadObjectList() as $answer) {
            $answerDomain->addItem($this->createItemFromArray((array) $answer));
        }

        $certificateQuery = $db->createQuery()
            ->select([
                $db->quoteName('c.id'), $db->quoteName('c.course_version_id'), $db->quoteName('c.issued_at'),
                $db->quoteName('d.serial'), $db->quoteName('d.identity_snapshot_json'), $db->quoteName('d.status'),
                $db->quoteName('d.issued_at', 'document_issued_at'), $db->quoteName('e.course_id'),
            ])
            ->from($db->quoteName('#__jlms_certificates', 'c'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON ' . $db->quoteName('e.id') . ' = '
                . $db->quoteName('c.enrollment_id'))
            ->leftJoin($db->quoteName('#__jlms_certificate_documents', 'd') . ' ON ' . $db
                ->quoteName('d.certificate_id') . ' = ' . $db->quoteName('c.id'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($certificateQuery)->loadObjectList() as $certificate) {
            $certificateDomain->addItem($this->createItemFromArray((array) $certificate));
        }

        $consentQuery = $db->createQuery()->select([
            'state',
            'origin',
            'policy_version',
            'requested_at',
            'confirmed_at',
            'revoked_at'
        ])
            ->from($db->quoteName('#__jlms_mail_consents'))->where($db->quoteName('user_id') . ' = :userId')
                ->bind(':userId', $user->id);
        foreach ($db->setQuery($consentQuery)->loadObjectList() as $consent) {
            $consentDomain->addItem($this->createItemFromArray((array) $consent));
        }

        // Export only the recipient's delivery metadata; never disclose raw template
        // variables, transport errors, tokens or other recipients' information.
        $mailDomain = $this->createDomain('jdlearn_mail_deliveries', 'plg_privacy_jdlearn_domain_mail_deliveries');
        $mailQuery = $db->createQuery()
            ->select([
                $db->quoteName('template_id'), $db->quoteName('state'),
                $db->quoteName('created_at'), $db->quoteName('sent_at'),
            ])
            ->from($db->quoteName('#__jlms_mail_queue'))
            ->where($db->quoteName('recipient_user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($mailQuery)->loadObjectList() as $delivery) {
            $mailDomain->addItem($this->createItemFromArray((array) $delivery));
        }

        $historyDomain = $this->createDomain(
            'jdlearn_learning_history',
            'plg_privacy_jdlearn_domain_learning_history'
        );
        // Explicit allowlists: include the learner's operational notes and facts,
        // not operator account IDs, claim tokens, mutation hashes or grading rules.
        $historySources = [
            ['manual_enrollments', 'enrollment_id', ['reason']],
            ['enrollment_state_changes', 'enrollment_id', ['previous_status', 'target_status', 'reason']],
            ['quiz_time_adjustments', 'enrollment_id', ['quiz_id', 'extra_seconds', 'reason']],
            ['quiz_deadline_extensions', 'attempt_id', ['previous_deadline', 'new_deadline', 'reason']],
            ['assessment_revisions', 'attempt_id', ['previous_score_points', 'result_score_points', 'reason']],
        ];
        foreach ($historySources as [$table, $relation, $fields]) {
            $historyQuery = $db->createQuery()
                ->select([
                    $db->quoteName('h.id', 'record_id'), $db->quoteName('e.id', 'enrollment_id'),
                    $db->quoteName('e.course_id'), $db->quoteName('e.course_version_id'),
                    $db->quoteName('h.created_at'),
                ])
                ->from($db->quoteName('#__jlms_' . $table, 'h'));
            foreach ($fields as $field) {
                $historyQuery->select($db->quoteName('h.' . $field));
            }
            if ($relation === 'attempt_id') {
                $historyQuery->innerJoin($db->quoteName('#__jlms_attempts', 'a') . ' ON a.id = h.attempt_id')
                    ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = a.enrollment_id');
            } else {
                $historyQuery->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = h.enrollment_id');
            }
            $historyQuery->where($db->quoteName('e.user_id') . ' = :userId')->bind(':userId', $user->id);
            foreach ($db->setQuery($historyQuery)->loadObjectList() as $history) {
                $historyDomain->addItem($this->createItemFromArray(['type' => $table] + (array) $history));
            }
        }

        $operationsDomain = $this->createDomain(
            'jdlearn_operational_metadata',
            'plg_privacy_jdlearn_domain_operational_metadata'
        );
        // Subject-scoped operational metadata. Deliberately omit credentials,
        // token hashes, payloads, recipient lists and other accounts' identifiers.
        $operationalSources = [
            ['jobs', 'owner_user_id', ['kind', 'status', 'created_at', 'finished_at', 'expires_at']],
            ['mail_unsubscribe_tokens', 'user_id', ['created_at', 'expires_at', 'consent_confirmed_at']],
            ['course_announcement_campaigns', 'requested_by', ['course_id', 'state', 'requested_at']],
            ['certificate_audit', 'actor_user_id', ['action', 'created_at']],
            ['version_equivalences', 'approved_by', ['source_lesson_id', 'target_lesson_id', 'approved_at']],
            ['course_operations', 'actor_user_id', ['course_id', 'operation', 'created_at']],
            ['manual_enrollments', 'actor_user_id', ['created_at']],
            ['enrollment_state_changes', 'actor_user_id', ['created_at']],
            ['quiz_time_adjustments', 'actor_user_id', ['created_at']],
            ['quiz_deadline_extensions', 'actor_user_id', ['created_at']],
            ['assessment_revisions', 'actor_user_id', ['created_at']],
            ['enrollment_requests', 'decided_by', ['decided_at']],
            ['attempts', 'invalidated_by', ['invalidated_at']],
            ['anomalies', 'resolved_by', ['kind', 'resolved_at']],
            ['mail_queue', 'reconciliation_by', ['reconciliation_action', 'reconciliation_at']],
            ['subjects', 'user_id', ['created_at', 'anonymised_at']],
            ['teachers', 'user_id', ['id', 'title', 'bio']],
        ];
        foreach ($operationalSources as [$table, $subjectColumn, $fields]) {
            $operationalQuery = $db->createQuery()
                ->select(array_map(static fn(string $field): string => $db->quoteName($field), $fields))
                ->from($db->quoteName('#__jlms_' . $table))
                ->where($db->quoteName($subjectColumn) . ' = :userId')
                ->bind(':userId', $user->id);
            foreach ($db->setQuery($operationalQuery)->loadObjectList() as $record) {
                $operationsDomain->addItem($this->createItemFromArray(['type' => $table] + (array) $record));
            }
        }

        $outboxQuery = $db->createQuery()
            ->select(['o.event_type', 'o.status', 'o.created_at', 'o.processed_at'])
            ->from($db->quoteName('#__jlms_outbox', 'o'))
            ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = o.aggregate_id')
            ->where($db->quoteName('o.aggregate_type') . ' = ' . $db->quote('enrollment'))
            ->where($db->quoteName('e.user_id') . ' = :userId')
            ->bind(':userId', $user->id);
        foreach ($db->setQuery($outboxQuery)->loadObjectList() as $record) {
            $operationsDomain->addItem($this->createItemFromArray(['type' => 'outbox'] + (array) $record));
        }

        // An editorial attribution is personal metadata of the author/editor;
        // never include document contents or the other editor's account.
        $editorialSources = [
            'courses', 'course_versions', 'modules', 'lessons', 'editions',
            'teachers', 'pathways', 'assets', 'attachments', 'quizzes',
            'questions', 'question_revisions', 'enrollments', 'enrollment_requests',
            'certificate_templates',
        ];
        foreach ($editorialSources as $table) {
            foreach (['created_by' => 'created_at', 'modified_by' => 'modified_at'] as $role => $date) {
                $editorialQuery = $db->createQuery()
                    ->select([$db->quoteName('id'), $db->quoteName($date)])
                    ->from($db->quoteName('#__jlms_' . $table))
                    ->where($db->quoteName($role) . ' = :userId')
                    ->bind(':userId', $user->id);
                foreach ($db->setQuery($editorialQuery)->loadObjectList() as $record) {
                    $operationsDomain->addItem($this->createItemFromArray(
                        ['type' => $table, 'role' => $role] + (array) $record
                    ));
                }
            }
        }

        // Export facts of the learner's operational records, not session IDs,
        // mutation hashes, private grading snapshots or correlation keys.
        $learnerSources = [
            ['progress_sessions', 'enrollment_id', ['lesson_id', 'source_revision', 'expires_at']],
            ['active_attempts', 'enrollment_id', ['quiz_id']],
            ['anomalies', 'enrollment_id', ['kind', 'status', 'created_at', 'resolved_at']],
            ['enrollment_migrations', 'source_enrollment_id', ['created_at']],
            ['enrollment_migrations', 'target_enrollment_id', ['created_at']],
        ];
        foreach ($learnerSources as [$table, $relation, $fields]) {
            $learnerQuery = $db->createQuery()
                ->select(array_map(static fn(string $field): string => $db->quoteName('r.' . $field), $fields))
                ->from($db->quoteName('#__jlms_' . $table, 'r'))
                ->innerJoin($db->quoteName('#__jlms_enrollments', 'e') . ' ON e.id = r.' . $relation)
                ->where($db->quoteName('e.user_id') . ' = :userId')
                ->bind(':userId', $user->id);
            foreach ($db->setQuery($learnerQuery)->loadObjectList() as $record) {
                $operationsDomain->addItem($this->createItemFromArray(
                    ['type' => $table, 'relation' => $relation] + (array) $record
                ));
            }
        }

        $event->addResult([
            $enrollmentDomain,
            $requestDomain,
            $progressDomain,
            $attemptDomain,
            $answerDomain,
            $certificateDomain,
            $consentDomain,
            $mailDomain,
            $historyDomain,
            $operationsDomain,
        ]);
    }

    public function onPrivacyCanRemoveData(CanRemoveDataEvent $event): void
    {
        $this->loadPrivacyLanguage();

        $user = $event->getUser();
        $status = new Status();

        if (!$user || (int) $user->id <= 0) {
            $event->addResult($status);
            return;
        }

        $blockers = $this->removalBlockers((int) $user->id);
        if ($blockers !== []) {
            $status->canRemove = false;
            $reasons = [];
            foreach ($blockers as $reason => $count) {
                $reasons[] = Text::sprintf($reason, $count);
            }
            $status->reason = Text::_('PLG_PRIVACY_JDLEARN_ERROR_RETENTION_BLOCK') . ' '
                . implode('; ', $reasons);
        }

        $event->addResult($status);
    }

    public function onPrivacyRemoveData(RemoveDataEvent $event): void
    {
        $user = $event->getUser();

        if (!$user || (int) $user->id <= 0) {
            return;
        }

        // Fail closed even if this event is dispatched without a prior can-remove call.
        if ($this->hasRemovalDependencies((int) $user->id)) {
            throw new \RuntimeException('JD Learn privacy removal is blocked by retained records.');
        }

        $db = $this->getDatabase();
        $userId = (int) $user->id;
        $db->transactionStart();

        try {
            // Serialize with the learner's persisted identity and enrollment
            // producers (including certificate issuance). Recheck dependencies
            // after taking the locks, before redacting any data.
            $db->setQuery('SELECT id FROM #__users WHERE id=' . $userId . ' FOR UPDATE')->loadResult();
            $db->setQuery('SELECT subject_key FROM #__jlms_subjects WHERE user_id=' . $userId
                . ' FOR UPDATE')->loadColumn();
            $db->setQuery('SELECT id FROM #__jlms_enrollments WHERE user_id=' . $userId
                . ' ORDER BY id FOR UPDATE')->loadColumn();
            if ($this->hasRemovalDependencies($userId)) {
                throw new \RuntimeException('JD Learn privacy removal is blocked by retained records.');
            }
            // Preserve non-personal delivery state while redacting terminal mail
            // rows. Active rows are rejected by the shared retention gate.
            $db->setQuery($db->createQuery()
                ->update($db->quoteName('#__jlms_mail_queue'))
                ->set($db->quoteName('recipient_user_id') . ' = NULL')
                ->set($db->quoteName('recipient_email') . " = ''")
                ->set($db->quoteName('recipient_name') . " = ''")
                ->set($db->quoteName('recipient_consent_at') . ' = NULL')
                ->set($db->quoteName('template_data') . " = '{}'")
                ->set($db->quoteName('reconciliation_note') . ' = NULL')
                ->set($db->quoteName('last_error') . ' = NULL')
                ->where($db->quoteName('recipient_user_id') . ' = ' . $userId)
                ->where($db->quoteName('state') . " NOT IN ('pending','retry','sending')"))->execute();
            // The UPDATE is a current read. If a previously terminal row
            // became deliverable in the meantime, roll back rather than
            // leave recipient data attached to a removed account.
            $remainingMail = $db->createQuery()->select('id')->from('#__jlms_mail_queue')
                ->where('recipient_user_id = ' . $userId);
            $remainingMail->setQuery((string) $remainingMail . ' FOR UPDATE');
            if ($db->setQuery($remainingMail)->loadResult()) {
                throw new \RuntimeException('JD Learn privacy removal is blocked by retained records.');
            }
            // Remove pending, expired and used unsubscribe tokens explicitly.
            // The consent FK also cascades, but this covers orphaned historical rows.
            $db->setQuery($db->createQuery()
                ->delete($db->quoteName('#__jlms_mail_unsubscribe_tokens'))
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()->delete($db->quoteName('#__jlms_mail_consents'))
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();
            $enrollments = $db->createQuery()
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__jlms_enrollments'))
                ->where($db->quoteName('user_id') . ' = ' . $userId);
            $db->setQuery(
                $db->createQuery()->delete($db->quoteName('#__jlms_progress_sessions'))
                    ->where($db->quoteName('enrollment_id') . ' IN (' . $enrollments . ')')
            )->execute();

            $answerQuery = $db->createQuery()->update($db->quoteName('#__jlms_attempt_answers', 'ans'))
                ->set($db->quoteName('ans.answer_json') . " = '{}' ")
                ->where($db->quoteName('ans.attempt_question_id') . ' IN (' .
                    $db->createQuery()->select($db->quoteName('aq.id'))
                        ->from($db->quoteName('#__jlms_attempt_questions', 'aq'))
                        ->innerJoin($db->quoteName('#__jlms_attempts', 'a') . ' ON ' . $db->quoteName('a.id')
                            . ' = ' . $db->quoteName('aq.attempt_id'))
                        ->where($db->quoteName('a.enrollment_id') . ' IN (' . $enrollments . ')') . ')');
            $db->setQuery($answerQuery)->execute();

            // A reviewer may be different from the requester. Each actor is
            // anonymised only in their own column, without erasing another user's data.
            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_enrollment_requests'))
                ->set($db->quoteName('user_id') . ' = NULL')
                ->set($db->quoteName('reason') . ' = NULL')
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();
            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_enrollment_requests'))
                ->set($db->quoteName('decided_by') . ' = NULL')
                ->where($db->quoteName('decided_by') . ' = ' . $userId))->execute();
            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_manual_enrollments'))
                ->set($db->quoteName('actor_user_id') . ' = NULL')
                ->where($db->quoteName('actor_user_id') . ' = ' . $userId))->execute();

            foreach (['#__jlms_enrollment_state_changes', '#__jlms_quiz_time_adjustments'] as $table) {
                $db->setQuery($db->createQuery()->update($db->quoteName($table))
                    ->set($db->quoteName('actor_user_id') . ' = NULL')
                    ->where($db->quoteName('actor_user_id') . ' = ' . $userId))->execute();
            }

            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_attempts'))
                ->set($db->quoteName('invalidated_by') . ' = NULL')
                ->where($db->quoteName('invalidated_by') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_anomalies'))
                ->set($db->quoteName('resolved_by') . ' = NULL')
                ->where($db->quoteName('resolved_by') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_course_operations'))
                ->set($db->quoteName('actor_user_id') . ' = NULL')
                ->where($db->quoteName('actor_user_id') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_quiz_deadline_extensions'))
                ->set($db->quoteName('actor_user_id') . ' = NULL')
                ->where($db->quoteName('actor_user_id') . ' = ' . $userId))->execute();

            // Clear optional Joomla account references on unrelated editorial
            // and operational records. Preserve the content and its stable IDs:
            // an account erasure must not delete published courses or assessments.
            foreach (
                [
                '#__jlms_courses', '#__jlms_course_versions', '#__jlms_modules',
                '#__jlms_lessons', '#__jlms_editions', '#__jlms_teachers',
                '#__jlms_pathways', '#__jlms_assets', '#__jlms_attachments',
                '#__jlms_quizzes', '#__jlms_questions', '#__jlms_question_revisions',
                '#__jlms_enrollments', '#__jlms_enrollment_requests',
                '#__jlms_certificate_templates',
                ] as $editorialTable
            ) {
                // Preserve the other account's attribution if author and editor differ.
                foreach (['created_by', 'modified_by'] as $actorColumn) {
                    $db->setQuery($db->createQuery()
                        ->update($db->quoteName($editorialTable))
                        ->set($db->quoteName($actorColumn) . ' = NULL')
                        ->where($db->quoteName($actorColumn) . ' = ' . $userId))->execute();
                }
            }

            // Release only checkouts held by the erased identity, not other editors.
            $checkoutTables = [
                '#__jlms_courses', '#__jlms_course_versions', '#__jlms_lessons',
                '#__jlms_teachers', '#__jlms_pathways', '#__jlms_questions',
            ];
            foreach ($checkoutTables as $table) {
                $db->setQuery($db->createQuery()->update($db->quoteName($table))
                    ->set($db->quoteName('checked_out') . ' = NULL')
                    ->set($db->quoteName('checked_out_time') . ' = NULL')
                    ->where($db->quoteName('checked_out') . ' = ' . $userId))->execute();
            }

            $db->setQuery($db->createQuery()
                ->update('#__jlms_teachers')
                ->set($db->quoteName('user_id') . ' = NULL')
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();
            $db->setQuery($db->createQuery()
                ->update('#__jlms_subjects')
                ->set($db->quoteName('user_id') . ' = NULL')
                ->set($db->quoteName('anonymised_at') . ' = COALESCE(anonymised_at, UTC_TIMESTAMP(6))')
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()
                ->update($db->quoteName('#__jlms_assessment_revisions'))
                ->set($db->quoteName('actor_user_id') . ' = NULL')
                ->where($db->quoteName('actor_user_id') . ' = ' . $userId))->execute();

            // This actor can have reconciled mail for another recipient. Erase
            // the actor link independently from the recipient-specific redaction.
            $db->setQuery($db->createQuery()
                ->update($db->quoteName('#__jlms_mail_queue'))
                ->set($db->quoteName('reconciliation_by') . ' = NULL')
                ->where($db->quoteName('reconciliation_by') . ' = ' . $userId))->execute();

            $db->setQuery($db->createQuery()->update($db->quoteName('#__jlms_enrollments'))
                ->set($db->quoteName('user_id') . ' = NULL')
                ->where($db->quoteName('user_id') . ' = ' . $userId))->execute();

            $db->transactionCommit();
        } catch (\Throwable $error) {
            $db->transactionRollback();
            throw $error;
        }
    }

    /** Shared retention guard: never modify learner data while dependent immutable records exist. */
    private function hasRemovalDependencies(int $userId): bool
    {
        return $this->removalBlockers($userId) !== [];
    }

    /** Read-only, subject-scoped counts shared by preflight and the removal transaction. */
    private function removalBlockers(int $userId): array
    {
        $db = $this->getDatabase();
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

    private function loadPrivacyLanguage(): void
    {
        // Text::_() resolves through Factory::getLanguage(); load into that same instance.
        $language = Factory::getLanguage();

        if (!$language) {
            return;
        }

        if (!$language->load('plg_privacy_jdlearn', JPATH_ADMINISTRATOR)) {
            $language->load('plg_privacy_jdlearn', JPATH_PLUGINS . '/privacy/jdlearn');
        }
    }
}
