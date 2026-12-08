<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Domain;

/** One bounded, plain-text WebVTT track, stored with the immutable lesson version. */
final class LocalVideoCaptions
{
    public const MAX_BYTES = 131072;
    private const MAX_CUES = 2000;
    private const MAX_TIME_MS = 28800000;

    public static function parse(mixed $vtt, mixed $language, ?int $durationMs = null): ?array
    {
        if (!is_string($vtt) || strlen($vtt) > self::MAX_BYTES || !preg_match('//u', $vtt)) {
            throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
        }
        $vtt = str_replace(["\r\n", "\r"], "\n", $vtt);
        if (str_starts_with($vtt, "\xEF\xBB\xBF")) {
            $vtt = substr($vtt, 3);
        }
        $vtt = trim($vtt);
        if ($vtt === '') {
            return null;
        }
        if (
            !is_string($language) || !preg_match('/\A[a-z]{2,3}(?:-[A-Za-z0-9]{2,8}){0,3}\z/D', $language)
            || !str_starts_with($vtt, "WEBVTT\n\n") || preg_match('/[\x00-\x08\x0B-\x1F\x7F]/', $vtt)
        ) {
            throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
        }
        $blocks = preg_split('/\n[ \t]*\n+/', substr($vtt, 8), self::MAX_CUES + 1);
        if ($blocks === false || count($blocks) > self::MAX_CUES) {
            throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
        }
        $cues = [];
        $previousStart = 0;
        $maximum = $durationMs === null ? self::MAX_TIME_MS : min($durationMs, self::MAX_TIME_MS);
        foreach ($blocks as $block) {
            $lines = explode("\n", $block);
            $timing = array_shift($lines);
            // Cue identifiers are optional; styles, regions and positioning are deliberately unsupported.
            if (!str_contains($timing, '-->') && $lines && preg_match('/\A[\w.-]{1,64}\z/D', $timing)) {
                $timing = array_shift($lines);
            }
            if (!preg_match('/\A(\S+) --> (\S+)\z/D', $timing, $matches)) {
                throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
            }
            $start = self::milliseconds($matches[1]);
            $end = self::milliseconds($matches[2]);
            $text = trim(implode("\n", $lines));
            if (
                $start < $previousStart || $end <= $start || $end > $maximum || $text === ''
                || str_contains($text, '<') || str_contains($text, '>') || strlen($text) > 2048
            ) {
                throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
            }
            $previousStart = $start;
            $cues[] = ['start_ms' => $start, 'end_ms' => $end, 'text' => $text];
        }
        return ['language' => $language, 'cues' => $cues];
    }

    private static function milliseconds(string $time): int
    {
        if (!preg_match('/\A(?:(\d{2}):)?([0-5]\d):([0-5]\d)\.(\d{3})\z/D', $time, $parts)) {
            throw new \InvalidArgumentException('COM_JLMS_VIDEO_CAPTIONS_INVALID');
        }
        return ((int) $parts[1] * 3600 + (int) $parts[2] * 60 + (int) $parts[3]) * 1000 + (int) $parts[4];
    }

    public static function submitted(array $fields, array $input): array
    {
        if ($fields['kind'] !== 'video' || $fields['provider_key'] !== 'html5') {
            return $fields;
        }
        if (!array_key_exists('video_captions_vtt', $input) && !array_key_exists('video_captions_language', $input)) {
            return $fields;
        }
        $vtt = $input['video_captions_vtt'] ?? '';
        $language = $input['video_captions_language'] ?? '';
        $track = self::parse($vtt, $language, isset($fields['duration_ms']) ? (int) $fields['duration_ms'] : null);
        $params = json_decode((string) $fields['params_json'], true, 16, JSON_THROW_ON_ERROR);
        unset(
            $params['video_captions_vtt'],
            $params['video_captions_language'],
            $params['video_captions_needs_review']
        );
        if ($track !== null) {
            $params['video_captions_vtt'] = $vtt;
            $params['video_captions_language'] = $language;
        }
        $fields['params_json'] = json_encode($params, JSON_THROW_ON_ERROR);
        return $fields;
    }

    /** Only an already authorised local-video descriptor may carry this data. */
    public static function track(object $lesson): ?array
    {
        if (($lesson->provider_key ?? '') !== 'html5' || (int) ($lesson->duration_ms ?? 0) <= 0) {
            return null;
        }
        $params = json_decode((string) ($lesson->params_json ?? '{}'), true);
        if (!empty($params['video_captions_needs_review'])) {
            return null;
        }
        try {
            return self::parse(
                $params['video_captions_vtt'] ?? '',
                $params['video_captions_language'] ?? '',
                (int) $lesson->duration_ms
            );
        } catch (\InvalidArgumentException) {
            // A replacement may shorten the video; do not emit stale/out-of-range cues.
            return null;
        }
    }

    public static function options(object $lesson, array $options): array
    {
        if (($lesson->provider_key ?? '') === 'html5') {
            $track = self::track($lesson);
            if ($track !== null) {
                // The provider contract permits only scalar client options.
                $options['local_captions'] = json_encode($track, JSON_THROW_ON_ERROR);
            }
        }
        return $options;
    }
}
