<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\Registry\Registry;

final class ProtectedVideoStorage
{
    private ProtectedMaterialStorage $files;

    public function __construct(private readonly \Closure $configuration)
    {
        $this->files = new ProtectedMaterialStorage(function (): Registry {
            $config = clone $this->config();
            $config->set('material_storage_root', $config->get('video_storage_root', ''));
            return $config;
        });
    }

    public function config(): Registry
    {
        return ($this->configuration)();
    }
    private function managed(): bool
    {
        return trim((string) $this->config()->get('video_storage_root', '')) === '';
    }

    public function root(bool $create = true): string
    {
        if (!$this->managed()) {
            return $this->files->root($create);
        }
        // Reuse the material storage guards even when materials use an external root.
        $managed = new ProtectedMaterialStorage(function (): Registry {
            $config = clone $this->config();
            $config->set('material_storage_root', '');
            return $config;
        });
        $base = $managed->root($create);
        $path = $base . DIRECTORY_SEPARATOR . 'videos';
        if (is_link($path) || ($create && !is_dir($path) && !@mkdir($path, 0700) && !is_dir($path))
            || !is_dir($path) || realpath($path) !== $path || !is_writable($path)) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return $path;
    }

    public function uploadSetupMessages(): array
    {
        try {
            $this->root(false);
        } catch (\RuntimeException) {
            // A managed directory may not exist until the first upload.
            if (!$this->managed()) {
                return ['COM_JLMS_VIDEO_PRIVATE_DIRECTORY_REQUIRED'];
            }
            try {
                (new ProtectedMaterialStorage(function (): Registry {
                    $config = clone $this->config();
                    $config->set('material_storage_root', '');
                    return $config;
                }))->root(false);
            } catch (\RuntimeException) {
                // Initialization is checked on upload.
            }
            if ((string) \Joomla\CMS\Factory::getConfig()->get('secret', '') === ''
                || !function_exists('openssl_encrypt')) {
                return ['COM_JLMS_STORAGE_UNAVAILABLE'];
            }
        }
        return [];
    }

    public function limit(): int
    {
        $limits = [VideoFilePolicy::MAX_BYTES, max(1, min(250, (int) $this->config()
            ->get('video_max_mib', 250))) * 1048576];
        foreach (['upload_max_filesize', 'post_max_size'] as $key) {
            $value = trim((string) ini_get($key));
            $factor = match (strtolower(substr($value, -1))) {
                'g' => 1073741824, 'm' => 1048576, 'k' => 1024, default => 1
            };
            $bytes = (int) ((float) $value * $factor);
            if ($bytes > 0) {
                $limits[] = $key === 'post_max_size' ? max(1, $bytes - 65536) : $bytes;
            }
        }
        return min($limits);
    }

    public function stage(string $source, string $name): array
    {
        if (is_link($source) || !is_file($source)) {
            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
        }
        $root = $this->root();
        $meta = VideoFilePolicy::inspect($source, $name, $this->limit());
        $managed = $this->managed();
        $key = bin2hex(random_bytes(32)) . ($managed ? '.php' : '.blob');
        $path = $root . DIRECTORY_SEPARATOR . $key;
        $input = @fopen($source, 'rb');
        $output = @fopen($path, 'xb');
        if (!$input || !$output) {
            if (is_resource($input)) {
                fclose($input);
            }
            if (is_resource($output)) {
                fclose($output);
                @unlink($path);
            }
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        try {
            if (!@chmod($path, 0600)) {
                throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
            }
            if ($managed) {
                ManagedVideoCipher::encrypt($input, $output, $meta['byte_size']);
            } elseif (stream_copy_to_stream($input, $output, $meta['byte_size'] + 1) !== $meta['byte_size']) {
                throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
            }
        } catch (\Throwable $error) {
            fclose($input);
            fclose($output);
            @unlink($path);
            throw $error;
        }
        fclose($input);
        fclose($output);
        if (!$managed && !hash_equals($meta['sha256'], (string) hash_file('sha256', $path))) {
            @unlink($path);
            throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
        }
        if ($managed) {
            $file = @fopen($path, 'rb');
            if (!$file) {
                @unlink($path);
                throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
            }
            try {
                ManagedVideoCipher::verifyHeader($file, $meta['byte_size']);
                $hash = hash_init('sha256');
                for ($offset = 0; $offset < $meta['byte_size']; $offset += 65536) {
                    hash_update($hash, ManagedVideoCipher::readAt($file, $meta['byte_size'], $offset,
                        min(65536, $meta['byte_size'] - $offset)));
                }
                if (!hash_equals($meta['sha256'], hash_final($hash))) {
                    throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
                }
            } catch (\Throwable $error) {
                @unlink($path);
                throw $error;
            } finally {
                fclose($file);
            }
        }
        return $meta + ['storage' => 'local_video', 'storage_key' => $key];
    }

    public function scan(object $asset): array
    {
        $path = $this->inspect($asset);
        if (str_ends_with($asset->storage_key, '.php')) {
            return $this->files->scan($asset, static fn() =>
                ManagedVideoCipher::openPlain($path, (int) $asset->byte_size));
        }
        $copy = clone $asset;
        $copy->storage = 'local';
        return $this->files->scan($copy);
    }

    public function inspect(object $asset): string
    {
        $key = (string) ($asset->storage_key ?? '');
        if (($asset->storage ?? '') !== 'local_video'
            || !preg_match('/\A[a-f0-9]{64}\.(?:blob|php)\z/D', $key)
            || str_ends_with($key, '.php') !== $this->managed()) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $path = $this->root(false) . DIRECTORY_SEPARATOR . $key;
        $stat = is_link($path) ? false : @stat($path);
        if (!$stat || ($stat['mode'] & 0170000) !== 0100000) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        if ($this->managed()) {
            $file = @fopen($path, 'rb');
            if (!$file) {
                throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
            }
            try {
                ManagedVideoCipher::verifyHeader($file, (int) $asset->byte_size);
            } finally {
                fclose($file);
            }
        } elseif ($stat['size'] !== (int) $asset->byte_size) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return $path;
    }

    public function openDelivery(object $asset): array
    {
        $delivery = $this->delivery($asset);
        $handle = @fopen($delivery['path'], 'rb');
        if (!$handle) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $result = ['handle' => $handle];
        if (str_ends_with($asset->storage_key, '.php')) {
            $size = (int) $asset->byte_size;
            $result['read_at'] = static fn(int $offset, int $length): string =>
                ManagedVideoCipher::readAt($handle, $size, $offset, $length);
        }
        return $result;
    }

    public function delivery(object $asset): array
    {
        $path = $this->inspect($asset);
        $mode = $this->config()->get('video_delivery_mode', 'disabled');
        if ($mode === 'php_bounded' || $mode === 'x_accel') {
            // Upgrade existing sites from the former offload setting to the
            // standard PHP streamer; never emit web-server-specific headers.
            return ['mode' => 'php_bounded', 'path' => $path];
        }
        throw new \RuntimeException('COM_JLMS_DELIVERY_DISABLED', 503);
    }
}
