<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Domain;

final class LessonOptionLabels
{
    /**
     * Keep options keyed by the existing ID, even where module names also coincide.
     *
     * @param list<object> $lessons
     * @param array<int, ?string> $moduleTitles
     * @return array<int, string>
     */
    public static function forProgramme(array $lessons, array $moduleTitles): array
    {
        $titles = [];
        foreach ($lessons as $lesson) {
            $title = trim((string) $lesson->title);
            $titles[$title] = ($titles[$title] ?? 0) + 1;
        }

        $labels = [];
        foreach ($lessons as $lesson) {
            $id = (int) $lesson->id;
            $title = trim((string) $lesson->title);
            $module = trim((string) ($moduleTitles[(int) $lesson->module_id] ?? ''));
            $labels[$id] = $titles[$title] > 1
                ? $title . ($module !== '' ? ' · ' . $module : '') . ' · #' . $id
                : $title;
        }

        return $labels;
    }
}
