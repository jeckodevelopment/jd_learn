<?php

declare(strict_types=1);

use Jlms\Component\Jlms\Administrator\Infrastructure\ManagedVideoStream;
use Jlms\Component\Jlms\Administrator\Infrastructure\Mp4Metadata;

require_once __DIR__ . '/../component/administrator/src/Infrastructure/Mp4Metadata.php';
require_once __DIR__ . '/../component/administrator/src/Infrastructure/ManagedVideoStream.php';

// The unit suite runs without Joomla. Never use a production secret in fixtures.
if (!class_exists(\Joomla\CMS\Factory::class, false)) {
    $fixtureFactory = new class () {
        public static function getConfig(): object
        {
            return new class () {
                public function get(string $key, string $default = ''): string
                {
                    return 'fixture-only-secret';
                }
            };
        }
    };
    class_alias($fixtureFactory::class, \Joomla\CMS\Factory::class);
}

$box = static fn (string $type, string $data): string => pack('N', strlen($data) + 8) . $type . $data;
$avc = $box('avc1', substr_replace(str_repeat("\0", 78), pack('nn', 1920, 1080), 24, 4)
    . $box('avcC', "\x01" . str_repeat("\0", 6)));
$stsd = $box('stsd', pack('NN', 0, 1) . $avc);
$track = $box('trak', $box('mdia', $box('hdlr', pack('NN', 0, 0) . 'vide')
    . $box('minf', $box('stbl', $stsd))));
$movie = $box('ftyp', 'isom' . pack('N', 0) . 'isom')
    . $box('moov', $box('mvhd', pack('NNNNN', 0, 0, 0, 1000, 12345)) . $track)
    . $box('mdat', str_repeat('x', 32));
$tmp = tempnam(sys_get_temp_dir(), 'jlms-video-');
$cipher = tempnam(sys_get_temp_dir(), 'jlms-video-');
try {
    file_put_contents($tmp, $movie);
    $meta = Mp4Metadata::inspect($tmp);
    expect($meta['duration_ms'] === 12345 && $meta['video_codec'] === 'h264', 'bounded MP4 metadata');
    file_put_contents($tmp, substr($movie, 0, -5));
    try {
        Mp4Metadata::inspect($tmp);
        throw new RuntimeException('truncated MP4 accepted');
    } catch (RuntimeException $error) {
        expect($error->getMessage() === 'COM_JLMS_VIDEO_FILE_INVALID', 'reject truncated MP4');
    }
    $plain = random_bytes(150000);
    file_put_contents($tmp, $plain);
    $input = fopen($tmp, 'rb');
    $output = fopen($cipher, 'wb');
    $digest = ManagedVideoStream::encrypt($input, $output, strlen($plain));
    fclose($input);
    fclose($output);
    expect($digest === hash('sha256', $plain), 'encrypted video digest');
    expect(!str_contains(file_get_contents($cipher), substr($plain, 70000, 64)), 'no plaintext in managed video');
    $stream = ManagedVideoStream::open($cipher, strlen($plain));
    expect(
        fseek($stream, 65530) === 0 && fread($stream, 100) === substr($plain, 65530, 100),
        'encrypted range crossing a chunk boundary'
    );
    expect(
        fseek($stream, -23, SEEK_END) === 0 && stream_get_contents($stream) === substr($plain, -23),
        'encrypted suffix range'
    );
    fclose($stream);
    $bytes = file_get_contents($cipher);
    $bytes[strlen($bytes) - 1] = chr(ord($bytes[strlen($bytes) - 1]) ^ 1);
    file_put_contents($cipher, $bytes);
    $stream = ManagedVideoStream::open($cipher, strlen($plain));
    $rejected = false;
    try {
        fseek($stream, -23, SEEK_END);
        fread($stream, 23);
    } catch (RuntimeException) {
        $rejected = true;
    } finally {
        fclose($stream);
    }
    expect($rejected, 'reject tampered encrypted video chunk');
} finally {
    @unlink($tmp);
    @unlink($cipher);
}
