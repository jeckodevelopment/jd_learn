<?php

declare(strict_types=1);

use Jlms\Component\Jlms\Administrator\Infrastructure\Mp4Metadata;

// Synthetic container metadata only. Real playback is covered separately by HTTP/browser tests.
$box = static fn(string $type, string $payload): string => pack('N', strlen($payload) + 8) . $type . $payload;
$visual = str_repeat("\0", 24) . pack('nn', 160, 90) . str_repeat("\0", 50);
$track = $box('trak', $box('mdia',
    $box('hdlr', str_repeat("\0", 8) . 'vide')
    . $box('minf', $box('stbl', $box('stsd', pack('NN', 0, 1) . $box('avc1', $visual))))));
$movie = $box('ftyp', 'isom' . pack('N', 0) . 'isom')
    . $box('moov', $box('mvhd', str_repeat("\0", 12) . pack('NN', 1000, 10000)) . $track)
    . $box('mdat', 'fixture');
$temp = tempnam(sys_get_temp_dir(), 'jlms-mp4-');
if ($temp === false) {
    throw new RuntimeException('Cannot create metadata fixture');
}
try {
    file_put_contents($temp, $movie);
    $meta = Mp4Metadata::read($temp);
    expect($meta['duration_ms'] === 10000 && $meta['video_codec'] === 'h264'
        && $meta['audio_codec'] === null, 'MP4 duration and video track are read without a subprocess');
    foreach ([substr($movie, 0, -2), str_replace('avc1', 'hvc1', $movie),
        str_replace(pack('N', 10000), pack('N', 0), $movie)] as $invalid) {
        file_put_contents($temp, $invalid);
        rejects(static fn() => Mp4Metadata::read($temp), 'Malformed or unsupported MP4 metadata is rejected');
    }
} finally {
    unlink($temp);
}
