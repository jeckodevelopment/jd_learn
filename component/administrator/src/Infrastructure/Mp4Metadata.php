<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** Bounded ISO BMFF metadata reader. No subprocess or media decoding. */
final class Mp4Metadata
{
    private const MAX_BOXES = 20000;

    public static function read(string $path): array
    {
        $file = @fopen($path, 'rb');
        if (!$file) {
            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
        }
        try {
            $size = fstat($file)['size'] ?? 0;
            $count = 0;
            $read = static function (int $offset, int $length) use ($file): string {
                if ($length < 0 || fseek($file, $offset) !== 0) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
                $data = fread($file, $length);
                if ($data === false || strlen($data) !== $length) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
                return $data;
            };
            $boxes = static function (int $start, int $end) use ($read, &$count): array {
                $out = [];
                while ($start < $end) {
                    if (++$count > self::MAX_BOXES || $end - $start < 8) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $head = $read($start, 8);
                    $length = unpack('N', substr($head, 0, 4))[1];
                    $type = substr($head, 4, 4);
                    $header = 8;
                    if ($length === 1) {
                        if ($end - $start < 16) {
                            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                        }
                        $parts = unpack('Nhi/Nlo', $read($start + 8, 8));
                        if ($parts['hi'] > 0) {
                            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                        }
                        $length = $parts['lo'];
                        $header = 16;
                    } elseif ($length === 0) {
                        $length = $end - $start;
                    }
                    if ($length < $header || $length > $end - $start) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $out[] = [$type, $start + $header, $start + $length];
                    $start += $length;
                }
                return $out;
            };
            $find = static function (array $items, string $type): array {
                $matches = array_values(array_filter($items, static fn($box) => $box[0] === $type));
                if (count($matches) !== 1) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
                return $matches[0];
            };
            $top = $boxes(0, $size);
            $find($top, 'ftyp');
            $find($top, 'mdat');
            [, $a, $b] = $find($top, 'moov');
            $movie = $boxes($a, $b);
            [, $a, $b] = $find($movie, 'mvhd');
            $version = ord($read($a, 1));
            if ($version === 0 && $b - $a >= 20) {
                $values = unpack('Nscale/Nduration', $read($a + 12, 8));
                $scale = $values['scale'];
                $duration = $values['duration'];
            } elseif ($version === 1 && $b - $a >= 32) {
                $values = unpack('Nscale/Nhi/Nlo', $read($a + 20, 12));
                $scale = $values['scale'];
                $duration = $values['hi'] * 4294967296 + $values['lo'];
            } else {
                throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
            }
            if (!$scale || $duration / $scale < 1 || $duration / $scale > 28800) {
                throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
            }
            $video = 0;
            $audio = 0;
            foreach ($movie as [$type, $a, $b]) {
                if ($type !== 'trak') {
                    continue;
                }
                [, $a, $b] = $find($boxes($a, $b), 'mdia');
                $media = $boxes($a, $b);
                [, $a, $b] = $find($media, 'hdlr');
                if ($b - $a < 12) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
                $handler = $read($a + 8, 4);
                [, $a, $b] = $find($media, 'minf');
                [, $a, $b] = $find($boxes($a, $b), 'stbl');
                [, $a, $b] = $find($boxes($a, $b), 'stsd');
                if ($b - $a < 16 || unpack('N', $read($a + 4, 4))[1] !== 1) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
                [$entry] = $boxes($a + 8, $b);
                if ($handler === 'vide' && $entry[0] === 'avc1' && $entry[2] - $entry[1] >= 78) {
                    $dimensions = unpack('nwidth/nheight', $read($entry[1] + 24, 4));
                    if (min($dimensions) < 16 || max($dimensions) > 8192) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $video++;
                } elseif ($handler === 'soun' && $entry[0] === 'mp4a' && $entry[2] - $entry[1] >= 28) {
                    [, $es, $end] = $find($boxes($entry[1] + 28, $entry[2]), 'esds');
                    if ($end - $es < 8 || $end - $es > 65536) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $data = $read($es + 4, $end - $es - 4);
                    // MPEG-4 ES descriptors use a variable-length size field.
                    $descriptor = static function (string $bytes, int &$pos, int $tag): string {
                        if ($pos >= strlen($bytes) || ord($bytes[$pos++]) !== $tag) {
                            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                        }
                        $length = 0;
                        for ($i = 0; $i < 4; $i++) {
                            if ($pos >= strlen($bytes)) {
                                throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                            }
                            $n = ord($bytes[$pos++]);
                            $length = ($length << 7) | ($n & 127);
                            if (($n & 128) === 0) {
                                if ($length > strlen($bytes) - $pos) {
                                    break;
                                }
                                $value = substr($bytes, $pos, $length);
                                $pos += $length;
                                return $value;
                            }
                        }
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    };
                    $pos = 0;
                    $es = $descriptor($data, $pos, 3);
                    if (strlen($es) < 3 || (ord($es[2]) & 224) !== 0) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $pos = 3;
                    $decoder = $descriptor($es, $pos, 4);
                    if (strlen($decoder) < 13 || ord($decoder[0]) !== 0x40) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $pos = 13;
                    $specific = $descriptor($decoder, $pos, 5);
                    $objectType = $specific === '' ? 0 : ord($specific[0]) >> 3;
                    if (!in_array($objectType, [2, 5, 29], true)) {
                        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                    }
                    $audio++;
                } else {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
            }
            if ($video !== 1 || $audio > 1) {
                throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
            }
            return ['duration_ms' => (int) round($duration / $scale * 1000),
                'video_codec' => 'h264', 'audio_codec' => $audio ? 'aac' : null];
        } finally {
            fclose($file);
        }
    }
}
