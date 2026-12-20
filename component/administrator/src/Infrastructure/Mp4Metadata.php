<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** Read bounded ISO BMFF metadata without decoding or loading the media payload. */
final class Mp4Metadata
{
    private static function invalid(): never
    {
        throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
    }

    private static function read($file, int $offset, int $length): string
    {
        if ($length < 0 || fseek($file, $offset) !== 0) {
            self::invalid();
        }
        $bytes = $length === 0 ? '' : fread($file, $length);
        if (!is_string($bytes) || strlen($bytes) !== $length) {
            self::invalid();
        }
        return $bytes;
    }

    private static function u32(string $s): int
    {
        return unpack('N', $s)[1];
    }

    private static function u64(string $s): int
    {
        $parts = unpack('Nhi/Nlo', $s);
        if ($parts['hi'] > 0x7fffffff) {
            self::invalid();
        }
        return $parts['hi'] * 4294967296 + $parts['lo'];
    }

    /** Yield type, payload offset and end. Skip large media boxes by seeking. */
    private static function boxes($file, int $start, int $end, int &$budget): iterable
    {
        while ($start < $end) {
            if (--$budget < 0 || $end - $start < 8) {
                self::invalid();
            }
            $header = self::read($file, $start, 8);
            $size = self::u32(substr($header, 0, 4));
            $type = substr($header, 4, 4);
            $head = 8;
            if ($size === 1) {
                if ($end - $start < 16) {
                    self::invalid();
                }
                $size = self::u64(self::read($file, $start + 8, 8));
                $head = 16;
            } elseif ($size === 0) {
                $size = $end - $start;
            }
            if ($size < $head || $size > $end - $start) {
                self::invalid();
            }
            yield [$type, $start + $head, $start + $size];
            $start += $size;
        }
    }

    public static function inspect(string $path): array
    {
        $file = @fopen($path, 'rb');
        if (!$file) {
            self::invalid();
        }
        try {
            $stat = fstat($file);
            $budget = 4096;
            $duration = null;
            $video = 0;
            $audio = 0;
            $moov = 0;
            $mdat = 0;
            foreach (self::boxes($file, 0, (int) $stat['size'], $budget) as [$type, $start, $end]) {
                if ($type === 'moof') {
                    self::invalid();
                }
                if ($type === 'mdat' && $end > $start) {
                    $mdat++;
                }
                if ($type !== 'moov') {
                    continue;
                }
                $moov++;
                foreach (self::boxes($file, $start, $end, $budget) as [$child, $a, $b]) {
                    if ($child === 'mvex') {
                        self::invalid();
                    }
                    if ($child === 'mvhd') {
                        $version = ord(self::read($file, $a, 1));
                        $offset = $version === 0 ? 12 : ($version === 1 ? 20 : -1);
                        $length = $version === 0 ? 8 : 12;
                        if ($offset < 0 || $b - $a < $offset + $length || $duration !== null) {
                            self::invalid();
                        }
                        $data = self::read($file, $a + $offset, $length);
                        $scale = self::u32(substr($data, 0, 4));
                        $ticks = $version === 0 ? self::u32(substr($data, 4, 4)) : self::u64(substr($data, 4, 8));
                        if ($scale === 0 || $ticks > $scale * 28800) {
                            self::invalid();
                        }
                        $duration = (int) round($ticks / $scale * 1000);
                    }
                    if ($child !== 'trak') {
                        continue;
                    }
                    $handler = null;
                    $entries = [];
                    foreach (self::boxes($file, $a, $b, $budget) as [$t, $c, $d]) {
                        if ($t !== 'mdia') {
                            continue;
                        }
                        foreach (self::boxes($file, $c, $d, $budget) as [$m, $e, $f]) {
                            if ($m === 'hdlr') {
                                if ($f - $e < 12 || $handler !== null) {
                                    self::invalid();
                                }
                                $handler = self::read($file, $e + 8, 4);
                            }
                            if ($m !== 'minf') {
                                continue;
                            }
                            foreach (self::boxes($file, $e, $f, $budget) as [$n, $g, $h]) {
                                if ($n !== 'stbl') {
                                    continue;
                                }
                                foreach (self::boxes($file, $g, $h, $budget) as [$o, $i, $j]) {
                                    if ($o !== 'stsd') {
                                        continue;
                                    }
                                    if ($j - $i < 8) {
                                        self::invalid();
                                    }
                                    $count = self::u32(self::read($file, $i + 4, 4));
                                    $found = 0;
                                    foreach (self::boxes($file, $i + 8, $j, $budget) as [$codec, $k, $l]) {
                                        if (in_array($codec, ['avc1', 'avc3'], true)) {
                                            if ($l - $k < 78) {
                                                self::invalid();
                                            }
                                            $dimensions = unpack('nwidth/nheight', self::read($file, $k + 24, 4));
                                            if (min($dimensions) < 16 || max($dimensions) > 8192) {
                                                self::invalid();
                                            }
                                            $config = false;
                                            foreach (self::boxes($file, $k + 78, $l, $budget) as [$box, $p, $q]) {
                                                if (
                                                    $box === 'avcC' && $q - $p >= 7
                                                    && ord(self::read($file, $p, 1)) === 1
                                                ) {
                                                    $config = true;
                                                }
                                            }
                                            if (!$config) {
                                                self::invalid();
                                            }
                                        }
                                        $entries[] = $codec;
                                        $found++;
                                    }
                                    if ($count !== $found || $found !== 1) {
                                        self::invalid();
                                    }
                                }
                            }
                        }
                    }
                    if ($handler === 'vide' && count($entries) === 1 && in_array($entries[0], ['avc1', 'avc3'], true)) {
                        $video++;
                    } elseif ($handler === 'soun' && $entries === ['mp4a']) {
                        $audio++;
                    } else {
                        self::invalid();
                    }
                }
            }
            if ($moov !== 1 || !$mdat || $video !== 1 || $audio > 1 || $duration === null || $duration < 1000) {
                self::invalid();
            }
            return ['duration_ms' => $duration, 'video_codec' => 'h264', 'audio_codec' => $audio ? 'mp4a' : null];
        } finally {
            fclose($file);
        }
    }
}
