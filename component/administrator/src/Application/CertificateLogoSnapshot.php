<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/** Immutable raster resources, addressed by the SHA-256 of their original bytes. */
final class CertificateLogoSnapshot
{
    private const PREFIX = 'media/com_jlms/certificate-resources/logos/';
    private const MAX_BYTES = 10485760;
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
    ];

    public static function capture(string $value): array
    {
        if ($value === '') {
            return ['logo_path' => '', 'logo_sha256' => null];
        }
        try {
            $source = CourseArtwork::path($value);
            CourseArtwork::validateLocal($source);
            $absolute = self::checkedSource($source);
            $bytes = @file_get_contents($absolute, false, null, 0, self::MAX_BYTES + 1);
            if (!is_string($bytes)) {
                throw self::failure();
            }
            $extension = self::extension($bytes);
            $hash = hash('sha256', $bytes);
            $name = $hash . '.' . $extension;
            $directory = self::directory(true);
            $target = $directory . DIRECTORY_SEPARATOR . $name;
            if (is_link($target)) {
                throw self::failure();
            }
            if (!is_file($target)) {
                // Publish atomically without overwriting an existing resource.
                $temporary = $directory . DIRECTORY_SEPARATOR . '.logo-' . bin2hex(random_bytes(16)) . '.tmp';
                $handle = @fopen($temporary, 'xb');
                if ($handle === false) {
                    throw self::failure();
                }
                try {
                    if (!@chmod($temporary, 0600) || fwrite($handle, $bytes) !== strlen($bytes)) {
                        throw self::failure();
                    }
                    if (!fflush($handle)) {
                        throw self::failure();
                    }
                    fclose($handle);
                    $handle = null;
                    if (!@link($temporary, $target) && !is_file($target)) {
                        throw self::failure();
                    }
                } finally {
                    if (is_resource($handle)) {
                        fclose($handle);
                    }
                    @unlink($temporary);
                }
            }
            $snapshot = ['logo_path' => self::PREFIX . $name, 'logo_sha256' => $hash];
            self::resolve($snapshot);
            return $snapshot;
        } catch (\Throwable $error) {
            throw self::failure();
        }
    }

    /** Never substitute mutable current artwork for an unverifiable historical reference. */
    public static function resolve(array $snapshot): ?string
    {
        $path = $snapshot['logo_path'] ?? '';
        $hash = $snapshot['logo_sha256'] ?? null;
        if ($path === '' && $hash === null) {
            return null;
        }
        if (
            !is_string($path) || !is_string($hash)
            || preg_match('/\A[a-f0-9]{64}\z/D', $hash) !== 1
            || !str_starts_with($path, self::PREFIX)
        ) {
            throw self::failure();
        }
        $name = substr($path, strlen(self::PREFIX));
        if (preg_match('/\A' . $hash . '\.(?:jpg|png|gif|webp|avif)\z/D', $name) !== 1) {
            throw self::failure();
        }
        $absolute = self::directory(false) . DIRECTORY_SEPARATOR . $name;
        if (is_link($absolute) || !is_file($absolute) || realpath($absolute) !== $absolute) {
            throw self::failure();
        }
        $bytes = @file_get_contents($absolute, false, null, 0, self::MAX_BYTES + 1);
        if (
            !is_string($bytes) || !hash_equals($hash, hash('sha256', $bytes))
            || self::extension($bytes) !== pathinfo($name, PATHINFO_EXTENSION)
        ) {
            throw self::failure();
        }
        return $absolute;
    }

    private static function checkedSource(string $relative): string
    {
        $root = realpath(JPATH_ROOT);
        if ($root === false) {
            throw self::failure();
        }
        $path = $root;
        foreach (explode('/', $relative) as $part) {
            $path .= DIRECTORY_SEPARATOR . $part;
            if (is_link($path) || realpath($path) !== $path) {
                throw self::failure();
            }
        }
        return $path;
    }

    private static function directory(bool $create): string
    {
        $path = realpath(JPATH_ROOT);
        if ($path === false) {
            throw self::failure();
        }
        foreach (['media', 'com_jlms', 'certificate-resources', 'logos'] as $part) {
            $path .= DIRECTORY_SEPARATOR . $part;
            if (is_link($path)) {
                throw self::failure();
            }
            if ($create && !is_dir($path) && !@mkdir($path, 0755) && !is_dir($path)) {
                throw self::failure();
            }
            if (!is_dir($path) || realpath($path) !== $path) {
                throw self::failure();
            }
        }
        return $path;
    }

    private static function extension(string $bytes): string
    {
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) {
            throw self::failure();
        }
        $info = @getimagesizefromstring($bytes);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        if (
            !$info || !isset(self::MIME_EXTENSIONS[$mime]) || ($info['mime'] ?? '') !== $mime
            || $info[0] < 1 || $info[1] < 1 || $info[0] > 4000 || $info[1] > 4000
        ) {
            throw self::failure();
        }
        return self::MIME_EXTENSIONS[$mime];
    }

    private static function failure(): \RuntimeException
    {
        return new \RuntimeException('COM_JLMS_CERTIFICATE_RENDER_FAILED', 503);
    }
}
