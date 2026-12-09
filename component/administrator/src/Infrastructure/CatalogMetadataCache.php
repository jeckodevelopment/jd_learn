<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\CMS\Cache\Cache;

/** Only a version's non-personal outline rows, never rendered output, ACL or learner state. */
final class CatalogMetadataCache
{
    public const GROUP = 'com_jlms_outline_v1';
    private const MAX_BYTES = 2_097_152;

    public function __construct(private readonly Cache $cache)
    {
    }

    /** The caller must fetch the permitted, current published version from the database first. */
    public function outline(int $version, string $structureHash, string $language, callable $load): array
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/D', $structureHash)) {
            return $load();
        }
        $key = hash('sha256', $version . ':' . $structureHash . ':' . $language);
        try {
            $raw = $this->cache->get($key, self::GROUP);
            if (is_string($raw) && strlen($raw) <= self::MAX_BYTES) {
                $cached = json_decode($raw, false, 16, JSON_THROW_ON_ERROR);
                if (is_array($cached) && count($cached) === 2 && is_object($cached[0]) && is_array($cached[1])) {
                    return [(array) $cached[0], $cached[1]];
                }
            }
        } catch (\Exception) {
            // Cache unavailability and malformed cache data fall through to authoritative reads.
        }
        $rows = $load();
        try {
            $raw = json_encode([(object) $rows[0], $rows[1]], JSON_THROW_ON_ERROR);
            if (strlen($raw) <= self::MAX_BYTES) {
                $this->cache->store($raw, $key, self::GROUP);
            }
        } catch (\Exception) {
            // The cache is optional; failed writes cannot break the catalog.
        }
        return $rows;
    }
}
