<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
use Jlms\Component\Jlms\Administrator\Domain\VideoDuration;
use Jlms\Component\Jlms\Administrator\Domain\Coverage;
use Jlms\Component\Jlms\Administrator\Domain\VideoTelemetry;
$checks = 0;
foreach (
    [[10000,12000,true],[10000,12001,false],[10000,8000,true],[10000,7999,false],[600000,605000,true]
    ,[600000,605001,false],[28800000,28800001,false],[10000,0,false],[10000,-1,false]] as [$reference,$actual
    ,$expected]
) {
    if (VideoDuration::compatible($reference, $actual) !== $expected) {
        throw new RuntimeException('Duration tolerance boundary');
    }
    $checks++;
}
foreach ([null,'10000',INF,NAN,1.1,[],true] as $bad) {
    if (VideoDuration::valid($bad)) {
        throw new RuntimeException('Untrusted duration type');
    }
    $checks++;
}
if (Coverage::isComplete(7199, 8000, 9000) || !Coverage::isComplete(7200, 8000, 9000)) {
    throw new RuntimeException('Observed duration threshold');
}
$checks++;

// Replay a realistically sized uninterrupted video in 20-second save batches.
// The server credits observed intervals, not a notification that playback ended.
$duration = 499000;
$events = [];
for ($second = 0; $second <= 499; $second++) {
    $events[] = [
        'id' => $second + 1,
        'type' => $second === 0 ? 'play' : ($second === 499 ? 'ended' : 'position'),
        'position_ms' => $second * 1000,
        'client_ms' => $second * 1000,
        'rate_milli' => 1000,
        'playing' => $second < 499,
    ];
}
$state = ['issued_ms' => 0];
$intervals = [];
foreach (array_chunk($events, 20) as $batch) {
    $end = $batch[count($batch) - 1]['client_ms'];
    $accepted = VideoTelemetry::consume($state, $batch, $duration, $end + 150);
    $state = $accepted['state'];
    $intervals = Coverage::merge($intervals, $accepted['intervals'], $duration);
    $covered = Coverage::coveredMs($intervals);
    if ($covered !== $end || Coverage::isComplete($covered, $duration, 9000) !== ($end >= 450000)) {
        throw new RuntimeException('Contiguous video coverage must survive periodic batches');
    }
    $checks++;
}

echo json_encode(['video_duration_domain_checks' => $checks,'status' => 'passed']) . PHP_EOL;
