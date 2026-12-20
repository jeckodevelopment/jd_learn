<?php

declare(strict_types=1);

namespace Jlms\Contracts\Security;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** One write-only backend credential. Only the server-side provider resolves its plaintext. */
final class CloudflareCredentialStore
{
    private const TABLE = '#__jlms_cloudflare_credential';
    private const CIPHER = 'aes-256-gcm';

    public function __construct(
        private readonly DatabaseInterface $db,
        #[\SensitiveParameter] private readonly string $siteSecret
    ) {
    }

    private static function configError(): \RuntimeException
    {
        return new \RuntimeException('COM_JLMS_VIDEO_CONFIGURATION', 503);
    }

    public static function validAccount(string $account): bool
    {
        return preg_match('/\A[a-f0-9]{32}\z/D', $account) === 1;
    }

    private static function validToken(#[\SensitiveParameter] mixed $token): bool
    {
        return is_string($token) && preg_match('/\A[\x21-\x7e]{10,4096}\z/D', $token) === 1;
    }

    public function available(): bool
    {
        return strlen($this->siteSecret) >= 16
            && function_exists('openssl_get_cipher_methods')
            && in_array(self::CIPHER, openssl_get_cipher_methods(), true);
    }

    private function key(): string
    {
        if (!$this->available()) {
            throw self::configError();
        }
        return hash_hkdf('sha256', $this->siteSecret, 32, 'JD Learn: Cloudflare Stream API credential v1');
    }

    public function has(string $account): bool
    {
        if (!self::validAccount($account)) {
            return false;
        }
        $q = $this->db->getQuery(true)->select('1')->from($this->db->quoteName(self::TABLE))
            ->where('id = 1')->where('account_id = :account')->bind(':account', $account, ParameterType::STRING);
        return (int) $this->db->setQuery($q)->loadResult() === 1;
    }

    public function replace(string $account, #[\SensitiveParameter] mixed $token): void
    {
        if (!self::validAccount($account) || !self::validToken($token)) {
            throw new \InvalidArgumentException('COM_JLMS_CF_CREDENTIAL_INVALID', 400);
        }
        $nonce = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt($token, self::CIPHER, $this->key(), OPENSSL_RAW_DATA, $nonce, $tag, $account, 16);
        if (!is_string($ciphertext) || strlen($tag) !== 16) {
            throw self::configError();
        }
        $payload = base64_encode($nonce . $tag . $ciphertext);
        $q = $this->db->getQuery(true)->update($this->db->quoteName(self::TABLE))
            ->set('account_id = :account')->set('payload = :payload')->where('id = 1')
            ->bind(':account', $account, ParameterType::STRING)->bind(':payload', $payload, ParameterType::STRING);
        $this->db->setQuery($q)->execute();
        if ($this->db->getAffectedRows() === 0) {
            $row = (object) ['id' => 1, 'account_id' => $account, 'payload' => $payload];
            $this->db->insertObject(self::TABLE, $row);
        }
    }

    public function remove(): void
    {
        $q = $this->db->getQuery(true)->delete($this->db->quoteName(self::TABLE))->where('id = 1');
        $this->db->setQuery($q)->execute();
    }

    public function resolve(string $account): string
    {
        if (!self::validAccount($account)) {
            throw self::configError();
        }
        try {
            $q = $this->db->getQuery(true)->select('payload')->from($this->db->quoteName(self::TABLE))
                ->where('id = 1')->where('account_id = :account')->bind(':account', $account, ParameterType::STRING);
            $payload = $this->db->setQuery($q)->loadResult();
            $raw = is_string($payload) && strlen($payload) <= 5500 ? base64_decode($payload, true) : false;
            if ($raw === false || strlen($raw) < 38) {
                throw self::configError();
            }
            $token = openssl_decrypt(
                substr($raw, 28),
                self::CIPHER,
                $this->key(),
                OPENSSL_RAW_DATA,
                substr($raw, 0, 12),
                substr($raw, 12, 16),
                $account
            );
            if (!self::validToken($token)) {
                throw self::configError();
            }
            return $token;
        } catch (\Throwable) {
            throw self::configError();
        }
    }
}
