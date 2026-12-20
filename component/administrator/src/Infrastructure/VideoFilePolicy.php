<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** Check the container without requiring external binaries. */
final class VideoFilePolicy
{
    public const MAX_BYTES = 262144000;

    public static function inspect(string $path, string $name, int $limit, string $unusedBinary = ''): array
    {
        MaterialFilePolicy::name($name);
        $size = filesize($path);
        if (!$size || $size > min($limit, self::MAX_BYTES)) {
            throw new \RuntimeException('COM_JLMS_FILE_SIZE', 413);
        }
        $head = file_get_contents($path, false, null, 0, 12);
        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'mp4'
            || substr((string) $head, 4, 4) !== 'ftyp'
            || (new \finfo(FILEINFO_MIME_TYPE))->file($path) !== 'video/mp4') {
            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
        }
        return ['original_name' => $name, 'mime_type' => 'video/mp4', 'byte_size' => $size,
            'sha256' => hash_file('sha256', $path)] + Mp4Metadata::read($path);
    }
}
