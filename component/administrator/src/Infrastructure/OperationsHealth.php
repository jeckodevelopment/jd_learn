<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\Database\DatabaseInterface;

/** Fixed, read-only projections: never load recipients, payloads, errors, or lease tokens. */
final class OperationsHealth
{
    public const CEILING = 200;

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /** @return array<string, int>|null Unavailable is distinct from an empty queue. */
    public function mail(): ?array
    {
        $now = 'UTC_TIMESTAMP(6)';
        $stale = 'DATE_SUB(' . $now . ', INTERVAL ' . MailQueue::STALE_CLAIM_MINUTES . ' MINUTE)';

        return $this->counts('#__jlms_mail_queue', [
            'ready' => "state IN ('pending','retry') AND available_at <= " . $now,
            'deferred' => "state IN ('pending','retry') AND available_at > " . $now,
            'active' => "state = 'sending' AND claimed_at > " . $stale,
            'attention' => "state = 'sending' AND (claimed_at IS NULL OR claimed_at <= " . $stale . ')',
            'failed' => "state = 'failed' AND available_at >= DATE_SUB(" . $now . ', INTERVAL 1 DAY)',
        ]);
    }

    /** @return array<string, int>|null An expired job lease is recoverable, not an SMTP retry. */
    public function certificates(): ?array
    {
        $now = 'UTC_TIMESTAMP(6)';
        $live = "kind = 'certificate_recovery' AND status IN ('queued','running')";
        $free = '(lease_until IS NULL OR lease_until < ' . $now . ')';
        $runnable = $live . " AND (status = 'queued' OR lease_until IS NULL)";
        $running = $live . " AND status = 'running'";

        return $this->counts('#__jlms_jobs', [
            'ready' => $runnable . ' AND available_at <= ' . $now . ' AND ' . $free,
            'deferred' => $runnable . ' AND available_at > ' . $now . ' AND ' . $free,
            'active' => $running . ' AND lease_until >= ' . $now,
            'attention' => $running . ' AND lease_until < ' . $now,
            'failed' => "kind = 'certificate_recovery' AND status = 'failed' AND finished_at >= DATE_SUB("
                . $now . ', INTERVAL 1 DAY)',
        ]);
    }

    /** Count a fixed sample per bucket; CEILING+1 denotes "more", not the exact total. */
    private function counts(string $table, array $buckets): ?array
    {
        try {
            $result = [];
            foreach ($buckets as $key => $condition) {
                $query = $this->db->createQuery()
                    ->select('1')->from($this->db->quoteName($table))->where($condition);
                $result[$key] = count($this->db->setQuery($query, 0, self::CEILING + 1)->loadColumn());
            }

            return $result;
        } catch (\RuntimeException) {
            // DB/driver details may contain query fragments or private infrastructure.
            return null;
        }
    }
}
