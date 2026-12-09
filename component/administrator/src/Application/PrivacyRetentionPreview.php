<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

/** Read-only retention review; age is not permission to erase academic or audit history. */
final class PrivacyRetentionPreview
{
    private const SOURCES = [
        'progress' => ['lesson_progress', 'last_activity_at'],
        'attempts' => ['attempts', 'started_at'],
        'certificates' => ['certificate_documents', 'issued_at'],
        'audit' => ['certificate_audit', 'created_at'],
        'notifications' => ['mail_queue', 'created_at'],
    ];

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    public function preview(User $identity, Registry $settings, ?\DateTimeImmutable $now = null): array
    {
        $this->assertAdministrator($identity);

        $now = ($now ?? new \DateTimeImmutable('now'))->setTimezone(new \DateTimeZone('UTC'));
        $rows = [];
        foreach (self::SOURCES as $kind => [$table, $date]) {
            $value = $settings->get('privacy_retention_' . $kind . '_days', 0);
            $days = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 36500]]);
            if ($days === false || $days === 0) {
                $rows[$kind] = ['days' => 0, 'review' => null, 'protected' => null];
                continue;
            }

            $cutoff = $now->modify('-' . $days . ' days')->format('Y-m-d H:i:s');
            $query = $this->db->createQuery()
                ->select('COUNT(*)')
                ->from($this->db->quoteName('#__jlms_' . $table))
                ->where($this->db->quoteName($date) . ' < :cutoff')
                ->bind(':cutoff', $cutoff);
            $review = (int) $this->db->setQuery($query)->loadResult();

            // Published learning facts and immutable certificates/audit are never
            // purged by age. Terminal notifications have a distinct erasure path.
            $protected = $review;
            if ($kind === 'notifications') {
                $query->where($this->db->quoteName('state') . " IN ('pending','retry','sending')");
                $protected = (int) $this->db->setQuery($query)->loadResult();
            }
            $rows[$kind] = ['days' => $days, 'review' => $review, 'protected' => min($review, $protected)];
        }

        return $rows;
    }

    public function subject(User $identity, int $userId): array
    {
        $this->assertAdministrator($identity);
        if ($userId < 1) {
            throw new \InvalidArgumentException('COM_JLMS_INVALID_INPUT');
        }
        $plan = new PrivacyRemovalPlan($this->db);

        return ['effects' => $plan->effects($userId), 'blockers' => $plan->blockers($userId)];
    }

    private function assertAdministrator(User $identity): void
    {
        $actor = CourseEditorAccess::fresh($identity);
        if (
            !$actor->authorise('core.manage', 'com_jlms')
            || !$actor->authorise('core.admin', 'com_jlms')
            || !$actor->authorise('jlms.audit.view', 'com_jlms')
        ) {
            throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
        }
    }
}
