<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** The poster references an immutable asset, resolved through the current lesson's private material links. */
final class VideoPoster
{
    public static function selected(mixed $params): int
    {
        $asset = is_array($params) ? ($params['video_poster_asset_id'] ?? 0) : 0;
        return is_int($asset) && $asset > 0 ? $asset : 0;
    }

    /** @return list<object> */
    public static function choices(
        DatabaseInterface $db,
        int $version,
        int $lesson,
        int $asset = 0,
        bool $available = false
    ): array {
        if ($version <= 0 || $lesson <= 0 || $asset < 0) {
            return [];
        }
        $query = $db->createQuery()->select('a.id, a.asset_id, a.title')
            ->from('#__jlms_attachments AS a')->innerJoin('#__jlms_assets AS f ON f.id = a.asset_id')
            ->where('a.course_version_id = :version')->where('a.lesson_id = :lesson')
            ->where("a.state = 1 AND a.preview = 0 AND f.status = 'ready' AND f.storage = 'local'")
            ->where("f.mime_type IN ('image/jpeg', 'image/png', 'image/webp')")
            ->bind(':version', $version, ParameterType::INTEGER)->bind(':lesson', $lesson, ParameterType::INTEGER);
        if ($asset > 0) {
            $query->where('a.asset_id = :asset')->bind(':asset', $asset, ParameterType::INTEGER);
        }
        if ($available) {
            $now = gmdate('Y-m-d H:i:s');
            $query->where('(a.publish_up IS NULL OR a.publish_up <= :posterUp)')
                ->where('(a.publish_down IS NULL OR a.publish_down > :posterDown)')
                ->bind(':posterUp', $now)->bind(':posterDown', $now);
        }
        $query->order('a.ordering, a.id');
        return $db->setQuery($query, 0, $asset > 0 ? 1 : 1000)->loadObjectList();
    }

    public static function attachment(
        DatabaseInterface $db,
        int $version,
        int $lesson,
        int $asset,
        bool $available = false
    ): int {
        if ($asset <= 0) {
            return 0;
        }
        $matches = self::choices($db, $version, $lesson, $asset, $available);
        return $matches ? (int) $matches[0]->id : 0;
    }
}
