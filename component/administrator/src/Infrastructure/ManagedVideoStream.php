<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** Authenticated, independently seekable 64 KiB records for managed video files. */
final class ManagedVideoStream
{
    private const PREFIX = "<?php http_response_code(404); exit; __halt_compiler();\nJDLV1";
    private const CHUNK = 65536;
    private const OVERHEAD = 28;
    private static array $pending = [];
    public $context;
    private $file;
    private string $key;
    private string $header;
    private int $size = 0;
    private int $position = 0;
    private int $cachedIndex = -1;
    private string $cached = '';

    private static function unavailable(): never
    {
        throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
    }

    private static function key(): string
    {
        $secret = (string) \Joomla\CMS\Factory::getConfig()->get('secret', '');
        if ($secret === '' || !function_exists('openssl_encrypt') || !function_exists('openssl_decrypt')) {
            self::unavailable();
        }
        return hash_hkdf('sha256', $secret, 32, 'JD Learn managed video v1');
    }

    private static function write($file, string $data): void
    {
        while ($data !== '') {
            $n = fwrite($file, $data);
            if (!$n) {
                self::unavailable();
            }
            $data = substr($data, $n);
        }
    }

    /** Destination must be exclusively created by the caller. */
    public static function encrypt($input, $output, int $size): string
    {
        $key = self::key();
        $header = self::PREFIX . random_bytes(16) . pack('J', $size);
        self::write($output, $header);
        $hash = hash_init('sha256');
        $remaining = $size;
        $index = 0;
        while ($remaining > 0) {
            $length = min(self::CHUNK, $remaining);
            $plain = '';
            while (strlen($plain) < $length) {
                $part = fread($input, $length - strlen($plain));
                if ($part === false || $part === '') {
                    self::unavailable();
                }
                $plain .= $part;
            }
            hash_update($hash, $plain);
            $nonce = random_bytes(12);
            $tag = '';
            $cipher = openssl_encrypt(
                $plain,
                'aes-256-gcm',
                $key,
                OPENSSL_RAW_DATA,
                $nonce,
                $tag,
                $header . pack('N', $index++),
                16
            );
            if ($cipher === false || strlen($tag) !== 16) {
                self::unavailable();
            }
            self::write($output, $nonce . $tag . $cipher);
            $remaining -= $length;
        }
        if (fread($input, 1) !== '') {
            self::unavailable();
        }
        return hash_final($hash);
    }

    /** Open only a server-selected file. Tokens exist only during fopen in this process. */
    public static function open(string $path, int $size)
    {
        if (
            !in_array('jdlearnvideo', stream_get_wrappers(), true)
            && !stream_wrapper_register('jdlearnvideo', self::class)
        ) {
            self::unavailable();
        }
        $token = bin2hex(random_bytes(24));
        self::$pending[$token] = [$path, $size, self::key()];
        try {
            $stream = @fopen('jdlearnvideo://' . $token, 'rb');
            if (!$stream) {
                self::unavailable();
            }
            return $stream;
        } finally {
            unset(self::$pending[$token]);
        }
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_open(string $path, string $mode, int $options, ?string &$opened_path): bool
    {
        $token = substr($path, strlen('jdlearnvideo://'));
        if ($mode !== 'rb' || !isset(self::$pending[$token])) {
            return false;
        }
        [$local, $this->size, $this->key] = self::$pending[$token];
        if (is_link($local) || !($this->file = @fopen($local, 'rb'))) {
            return false;
        }
        $length = strlen(self::PREFIX) + 24;
        $this->header = (string) fread($this->file, $length);
        $stat = fstat($this->file);
        $expected = $length + $this->size + (int) ceil($this->size / self::CHUNK) * self::OVERHEAD;
        if (
            $this->size < 1 || strlen($this->header) !== $length
            || !str_starts_with($this->header, self::PREFIX)
            || substr($this->header, -8) !== pack('J', $this->size)
            || !$stat || ($stat['mode'] & 0170000) !== 0100000 || $stat['size'] !== $expected
        ) {
            fclose($this->file);
            return false;
        }
        return true;
    }

    private function chunk(int $index): string
    {
        if ($index === $this->cachedIndex) {
            return $this->cached;
        }
        $offset = $index * self::CHUNK;
        $length = min(self::CHUNK, $this->size - $offset);
        $physical = strlen($this->header) + $index * (self::CHUNK + self::OVERHEAD);
        if ($length <= 0 || fseek($this->file, $physical) !== 0) {
            self::unavailable();
        }
        $record = '';
        while (strlen($record) < $length + self::OVERHEAD) {
            $part = fread($this->file, $length + self::OVERHEAD - strlen($record));
            if ($part === false || $part === '') {
                self::unavailable();
            }
            $record .= $part;
        }
        $plain = openssl_decrypt(
            substr($record, 28),
            'aes-256-gcm',
            $this->key,
            OPENSSL_RAW_DATA,
            substr($record, 0, 12),
            substr($record, 12, 16),
            $this->header . pack('N', $index)
        );
        if ($plain === false || strlen($plain) !== $length) {
            self::unavailable();
        }
        $this->cachedIndex = $index;
        return $this->cached = $plain;
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_read(int $count): string
    {
        $result = '';
        $count = min($count, $this->size - $this->position);
        while (strlen($result) < $count) {
            $index = intdiv($this->position, self::CHUNK);
            $offset = $this->position % self::CHUNK;
            $part = substr($this->chunk($index), $offset, $count - strlen($result));
            $result .= $part;
            $this->position += strlen($part);
        }
        return $result;
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_eof(): bool
    {
        return $this->position >= $this->size;
    }
    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_tell(): int
    {
        return $this->position;
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_seek(int $offset, int $whence = SEEK_SET): bool
    {
        $position = match ($whence) {
            SEEK_SET => $offset, SEEK_CUR => $this->position + $offset,
            SEEK_END => $this->size + $offset, default => -1
        };
        if ($position < 0 || $position > $this->size) {
            return false;
        }
        $this->position = $position;
        return true;
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_stat(): array
    {
        return ['size' => $this->size, 7 => $this->size];
    }
    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- PHP stream wrapper API.
    public function stream_close(): void
    {
        if (is_resource($this->file)) {
            fclose($this->file);
        }
    }
}
