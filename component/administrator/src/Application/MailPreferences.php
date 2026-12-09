<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/** Validated global and per-course switches for operational learner emails. */
final class MailPreferences
{
    public const EVENTS = ['enrollment', 'request', 'approval', 'rejection', 'teacher_assignment',
        'completion', 'suspension', 'reactivation', 'cancellation', 'certificate', 'communication',
            'announcement', 'expiry', 'lesson_release', 'course_update', 'manager_request'];

    public static function merge(array $input, ?string $params): ?string
    {
        $preferences = [];
        foreach (self::EVENTS as $event) {
            $field = 'mail_' . $event;
            if (array_key_exists($field, $input)) {
                $value = $input[$field];
                if (!is_string($value) || !in_array($value, ['inherit', 'enabled', 'disabled'], true)) {
                    throw new \InvalidArgumentException('COM_JLMS_MAIL_PREFERENCE_INVALID');
                }
                $preferences[$event] = $value;
            }
        }
        if (!$preferences) {
            return null;
        }

        $data = json_decode($params ?: '{}', true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            throw new \InvalidArgumentException('COM_JLMS_MAIL_PREFERENCE_INVALID');
        }
        $current = $data['mail_preferences'] ?? [];
        if (!is_array($current)) {
            throw new \InvalidArgumentException('COM_JLMS_MAIL_PREFERENCE_INVALID');
        }
        foreach ($preferences as $event => $value) {
            if ($value === 'inherit') {
                unset($current[$event]);
            } else {
                $current[$event] = $value;
            }
        }
        if ($current) {
            $data['mail_preferences'] = $current;
        } else {
            unset($data['mail_preferences']);
        }

        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Restrict notice discovery before LIMIT using the same three-state semantics
     * as enabled(). The fixed alias c is the course row in both notice producers.
     */
    public static function noticePreferenceSql(string $event, bool $globalEnabled): string
    {
        if (!in_array($event, ['lesson_release', 'course_update', 'expiry'], true)) {
            throw new \InvalidArgumentException('COM_JLMS_MAIL_PREFERENCE_INVALID');
        }
        $raw = "COALESCE(NULLIF(c.params_json, ''), '{}')";
        $json = "(CASE WHEN JSON_VALID($raw) THEN $raw ELSE '{}' END)";
        $preferences = "JSON_EXTRACT($json, '$.mail_preferences')";
        $override = "JSON_EXTRACT($json, '$.mail_preferences.$event')";
        $type = "JSON_TYPE($override)";
        $value = "CAST(JSON_UNQUOTE($override) AS BINARY)";
        $eligible = "($type = 'STRING' AND $value = 'enabled')";
        if ($globalEnabled) {
            $eligible = "($eligible OR $override IS NULL OR $type = 'NULL'"
                . " OR ($type = 'STRING' AND $value = 'inherit'))";
        }
        return "JSON_VALID($raw) AND JSON_TYPE($json) IN ('OBJECT','ARRAY')"
            . " AND ($preferences IS NULL OR JSON_TYPE($preferences) IN ('OBJECT','ARRAY','NULL'))"
            . " AND $eligible";
    }

    public static function enabled(string $event, bool $globalEnabled, ?string $courseParams): bool
    {
        if (!in_array($event, self::EVENTS, true)) {
            return false;
        }
        $data = json_decode($courseParams ?: '{}', true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            return false;
        }
        $preferences = $data['mail_preferences'] ?? [];
        if (!is_array($preferences)) {
            return false;
        }
        $value = $preferences[$event] ?? 'inherit';
        return match ($value) {
            'enabled' => true,
            'disabled' => false,
            'inherit' => $globalEnabled,
            default => false,
        };
    }
}
