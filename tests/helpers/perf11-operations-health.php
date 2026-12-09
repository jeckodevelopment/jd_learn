<?php

declare(strict_types=1);

use Jlms\Component\Jlms\Administrator\Infrastructure\OperationsHealth;
use Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

function perf11OperationsHealth(DatabaseInterface $db): void
{
    $health = new OperationsHealth($db);
    $baseline = [$health->mail(), $health->certificates()];
    if (in_array(null, $baseline, true)) {
        throw new RuntimeException('PERF-11: queue snapshots unavailable on a supported database');
    }

    $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
    $dt = static fn (string $offset): string => $now->modify($offset)->format('Y-m-d H:i:s');
    $secret = 'PERF-11 fixture private marker';
    $db->transactionStart();
    try {
        $mail = [
            ['pending', '-30 seconds', null],
            ['retry', '+10 minutes', null],
            ['sending', '-30 seconds', $dt('-1 minute')],
            ['sending', '-2 hours', $dt('-19 minutes')],
            ['failed', '-4 hours', null],
            ['failed', '-2 days', null],
        ];
        foreach ($mail as $index => [$state, $available, $claimed]) {
            $row = (object) [
                'event_key' => hash('sha256', 'perf11-mail-' . $index),
                'template_id' => 'com_jlms.course.message',
                'recipient_email' => 'fixture@example.invalid',
                'recipient_name' => $secret,
                'template_data' => json_encode(['marker' => $secret], JSON_THROW_ON_ERROR),
                'last_error' => $secret,
                'state' => $state,
                'available_at' => $dt($available),
                'claimed_at' => $claimed,
                'created_at' => $dt('-2 days'),
            ];
            $db->insertObject('#__jlms_mail_queue', $row);
        }
        $jobs = [
            ['queued', '-30 seconds', null, null],
            ['queued', '+10 minutes', null, null],
            ['running', '-30 seconds', $dt('+2 minutes'), null],
            ['running', '-30 seconds', $dt('-1 minute'), null],
            ['failed', '-6 hours', null, $dt('-4 hours')],
            ['failed', '-2 days', null, $dt('-2 days')],
        ];
        foreach ([...$jobs, $jobs[0]] as $index => [$status, $available, $lease, $finished]) {
            $row = (object) [
                'kind' => $index < count($jobs) ? 'certificate_recovery' : 'different_job',
                'scope_json' => '{}',
                'payload_json' => json_encode(['marker' => $secret], JSON_THROW_ON_ERROR),
                'status' => $status,
                'error_code' => $secret,
                'available_at' => $dt($available),
                'lease_until' => $lease,
                'finished_at' => $finished,
                'created_at' => $dt('-2 days'),
            ];
            $db->insertObject('#__jlms_jobs', $row);
        }
        $before = [$health->mail(), $health->certificates()];
        foreach ($before as $position => $projection) {
            $expected = array_map(
                static fn (int $n): int => min(OperationsHealth::CEILING + 1, $n + 1),
                $baseline[$position]
            );
            if ($projection !== $expected) {
                throw new RuntimeException('PERF-11: wrong active, expired, deferred or recent-failure projection');
            }
        }
        if ($before !== [$health->mail(), $health->certificates()]) {
            throw new RuntimeException('PERF-11: inspection must be repeatable without changing data');
        }
        if (str_contains(json_encode($before, JSON_THROW_ON_ERROR), $secret)) {
            throw new RuntimeException('PERF-11: private queue data reached the diagnostic projection');
        }
        $query = $db->createQuery()->insert($db->quoteName('#__jlms_mail_queue'))
            ->columns($db->quoteName([
                'event_key', 'template_id', 'recipient_email', 'template_data', 'state', 'available_at', 'created_at',
            ]));
        for ($i = 0; $i <= OperationsHealth::CEILING; ++$i) {
            $query->values(implode(',', array_map([$db, 'quote'], [
                hash('sha256', 'perf11-ceiling-' . $i), 'com_jlms.course.message', 'fixture@example.invalid',
                '{}', 'pending', $dt('-30 seconds'), $dt('-1 minute'),
            ])));
        }
        $db->setQuery($query)->execute();
        if (($health->mail()['ready'] ?? null) !== OperationsHealth::CEILING + 1) {
            throw new RuntimeException('PERF-11: bounded projection must mark, not count, overflow');
        }
    } finally {
        $db->transactionRollback();
    }

    $root = sys_get_temp_dir() . '/jlms-perf11-' . bin2hex(random_bytes(6));
    if (!mkdir($root, 0700)) {
        throw new RuntimeException('PERF-11: could not create isolated filesystem fixture');
    }
    try {
        $storage = new ProtectedMaterialStorage(static fn () => new Registry(['material_storage_root' => $root]));
        if (
            $storage->diagnosticState() !== 'ready'
            || $storage->diagnosticState(true) !== 'not_initialized'
            || file_exists($root . '/certificates')
        ) {
            throw new RuntimeException('PERF-11: storage inspection must not create the PDF namespace');
        }
        $unsafe = new ProtectedMaterialStorage(static fn () => new Registry(['material_storage_root' => JPATH_ROOT]));
        if ($unsafe->diagnosticState() !== 'unavailable') {
            throw new RuntimeException('PERF-11: public paths must not be reported as ready');
        }
    } finally {
        rmdir($root);
    }
    echo json_encode(['perf11_operations_health' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
}
