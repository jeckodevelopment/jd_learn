<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** Independently authenticated chunks permit bounded random-access playback. */
final class ManagedVideoCipher
{
    private const HEADER = "<?php http_response_code(404); exit; __halt_compiler(); ?>\n";
    private const CHUNK = 65536;
    private const OVERHEAD = 28; // 12-byte nonce and 16-byte GCM tag

    private static function key(string $salt): string
    {
        $secret = (string) \Joomla\CMS\Factory::getConfig()->get('secret', '');
        if ($secret === '' || !function_exists('openssl_encrypt')) {
            throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
        }
        return hash_hkdf('sha256', $secret, 32, 'JD Learn managed video v1', $salt);
    }

    private static function fail(): never
    {
        throw new \RuntimeException('COM_JLMS_STORAGE_UNAVAILABLE', 503);
    }

    private static function write($file, string $data): void
    {
        while ($data !== '') {
            $written = @fwrite($file, $data);
            if (!$written) {
                self::fail();
            }
            $data = substr($data, $written);
        }
    }

    public static function encrypt($input, $output, int $size): void
    {
        $salt = random_bytes(16);
        $key = self::key($salt);
        self::write($output, self::HEADER . $salt);
        for ($offset = 0, $index = 0; $offset < $size; $index++) {
            $plain = fread($input, min(self::CHUNK, $size - $offset));
            if ($plain === false || strlen($plain) !== min(self::CHUNK, $size - $offset)) {
                self::fail();
            }
            $nonce = random_bytes(12);
            $tag = '';
            $cipher = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag, pack('N', $index));
            if (!is_string($cipher) || strlen($tag) !== 16) {
                self::fail();
            }
            self::write($output, $nonce . $tag . $cipher);
            $offset += strlen($plain);
        }
    }

    public static function verifyHeader($file, int $size): void
    {
        $stat = fstat($file);
        $expected = strlen(self::HEADER) + 16 + $size + (int) ceil($size / self::CHUNK) * self::OVERHEAD;
        if (!$stat || $stat['size'] !== $expected || fseek($file, 0) !== 0
            || fread($file, strlen(self::HEADER)) !== self::HEADER) {
            self::fail();
        }
    }

    public static function readAt($file, int $size, int $offset, int $length): string
    {
        if ($offset < 0 || $length < 0 || $offset + $length > $size) {
            self::fail();
        }
        if (fseek($file, strlen(self::HEADER)) !== 0) {
            self::fail();
        }
        $salt = fread($file, 16);
        if (!is_string($salt) || strlen($salt) !== 16) {
            self::fail();
        }
        $key = self::key($salt);
        $result = '';
        while ($length > 0) {
            $index = intdiv($offset, self::CHUNK);
            $within = $offset % self::CHUNK;
            $chunkSize = min(self::CHUNK, $size - $index * self::CHUNK);
            $position = strlen(self::HEADER) + 16 + $index * (self::CHUNK + self::OVERHEAD);
            if (fseek($file, $position) !== 0) {
                self::fail();
            }
            $record = fread($file, self::OVERHEAD + $chunkSize);
            if (!is_string($record) || strlen($record) !== self::OVERHEAD + $chunkSize) {
                self::fail();
            }
            $plain = openssl_decrypt(substr($record, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA,
                substr($record, 0, 12), substr($record, 12, 16), pack('N', $index));
            if (!is_string($plain)) {
                self::fail();
            }
            $take = min($length, $chunkSize - $within);
            $result .= substr($plain, $within, $take);
            $offset += $take;
            $length -= $take;
        }
        return $result;
    }

    /** Scanner input is a bounded temporary stream, never a public plaintext file. */
    public static function openPlain(string $path, int $size)
    {
        $input = @fopen($path, 'rb');
        $output = fopen('php://temp/maxmemory:1048576', 'w+b');
        if (!$input || !$output) {
            if (is_resource($input)) {
                fclose($input);
            }
            if (is_resource($output)) {
                fclose($output);
            }
            self::fail();
        }
        try {
            self::verifyHeader($input, $size);
            for ($offset = 0; $offset < $size; $offset += self::CHUNK) {
                self::write($output, self::readAt($input, $size, $offset, min(self::CHUNK, $size - $offset)));
            }
            rewind($output);
            return $output;
        } catch (\Throwable $error) {
            fclose($output);
            throw $error;
        } finally {
            fclose($input);
        }
    }
}
