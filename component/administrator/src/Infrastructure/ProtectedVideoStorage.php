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

    public function root(): string
    {
        $root = $this->files->root();
        if (!$this->managed()) {
            return $root;
        }
        $path = $root . DIRECTORY_SEPARATOR . 'videos';
        if (
            is_link($path) || (!is_dir($path) && !@mkdir($path, 0700) && !is_dir($path))
            || realpath($path) !== $path || !is_writable($path)
        ) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return $path;
    }

    public function uploadSetupMessages(): array
    {
        try {
            $this->root();
            return [];
        } catch (\RuntimeException) {
            return ['COM_JLMS_VIDEO_PRIVATE_DIRECTORY_REQUIRED'];
        }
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
        $meta = VideoFilePolicy::inspect($source, $name, $this->limit(), (string) $this->config()
            ->get('video_ffprobe_path', ''));
        $key = bin2hex(random_bytes(32)) . ($this->managed() ? '.php' : '.blob');
        $path = $root . DIRECTORY_SEPARATOR . $key;
        $input = @fopen($source, 'rb');
        $output = @fopen($path, 'xb');
        if (!$input || !$output) {
            if (is_resource($input)) {
                fclose($input);
            }
            if (is_resource($output)) {
                fclose($output);
                unlink($path);
            }
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        try {
            if (!chmod($path, 0600)) {
                throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
            }
            if ($this->managed()) {
                $digest = ManagedVideoStream::encrypt($input, $output, $meta['byte_size']);
            } else {
                if (stream_copy_to_stream($input, $output, $meta['byte_size'] + 1) !== $meta['byte_size']) {
                    throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
                }
                $digest = hash_file('sha256', $path);
            }
            if (!is_string($digest) || !hash_equals($meta['sha256'], $digest)) {
                throw new \RuntimeException('COM_JLMS_VIDEO_FILE_INVALID', 422);
            }
        } catch (\Throwable $error) {
            fclose($input);
            fclose($output);
            unlink($path);
            throw $error;
        }
        fclose($input);
        fclose($output);
        return $meta + ['storage' => 'local_video', 'storage_key' => $key];
    }

    private function path(object $asset): string
    {
        if (
            $asset->storage !== 'local_video'
            || !preg_match('/\A[a-f0-9]{64}\.(?:blob|php)\z/D', $asset->storage_key)
        ) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $path = $this->root() . DIRECTORY_SEPARATOR . $asset->storage_key;
        if (is_link($path) || !is_file($path)) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return $path;
    }

    public function open(object $asset)
    {
        $path = $this->path($asset);
        if (str_ends_with($asset->storage_key, '.php')) {
            return ManagedVideoStream::open($path, (int) $asset->byte_size);
        }
        // Plain files are supported only in explicitly configured external storage.
        if ($this->managed()) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        $handle = @fopen($path, 'rb');
        $stat = $handle ? fstat($handle) : false;
        if (!$stat || $stat['size'] !== (int) $asset->byte_size || ($stat['mode'] & 0170000) !== 0100000) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return $handle;
    }

    public function scan(object $asset): array
    {
        return $this->files->scan($asset, fn () => $this->open($asset));
    }

    public function inspect(object $asset): string
    {
        return $this->path($asset);
    }

    public function delivery(object $asset): array
    {
        $this->path($asset);
        $mode = $this->config()->get('video_delivery_mode', 'disabled');
        if ($mode === 'php_bounded' || $mode === 'x_accel') {
            return ['mode' => 'php_bounded'];
        }
        throw new \RuntimeException('COM_JLMS_DELIVERY_DISABLED', 503);
    }
}
