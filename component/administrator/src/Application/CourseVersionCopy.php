<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Copies authoring records only, under the caller's course/version locks and transaction. */
final class CourseVersionCopy
{
    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    private function rows(string $table, string $column, int $id, int $limit): array
    {
        $query = $this->db->createQuery()->select('*')->from('#__jlms_' . $table)
            ->where($column . ' = :owner')->bind(':owner', $id, ParameterType::INTEGER)->order('ordering,id');
        if (!in_array($table, ['modules', 'lessons', 'attachments'], true)) {
            $query->clear('order')->order($table === 'quiz_questions' ? 'ordering,question_revision_id' : 'id');
        }
        $rows = $this->db->setQuery($query, 0, $limit + 1)->loadAssocList();
        if (count($rows) > $limit) {
            throw new \DomainException('COM_JLMS_OUTLINE_LIMIT');
        }
        return $rows;
    }

    private static function key(): string
    {
        $hex = bin2hex(random_bytes(16));
        return substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-4' . substr($hex, 13, 3)
            . '-a' . substr($hex, 17, 3) . '-' . substr($hex, 20);
    }

    private function insert(string $table, array $row, User $actor): int
    {
        unset($row['id']);
        $row['revision'] = 1;
        $row['created_by'] = $row['modified_by'] = (int) $actor->id;
        $row['created_at'] = $row['modified_at'] = gmdate('Y-m-d H:i:s');
        if (array_key_exists('checked_out', $row)) {
            $row['checked_out'] = null;
            $row['checked_out_time'] = null;
        }
        $record = (object) $row;
        $this->db->insertObject('#__jlms_' . $table, $record, 'id');
        return (int) $record->id;
    }

    private function capacity(string $table, int $version, int $extra, int $limit): void
    {
        $q = $this->db->createQuery()->select('COUNT(*)')->from('#__jlms_' . $table)
            ->where('course_version_id=:version')->bind(':version', $version, ParameterType::INTEGER);
        if ((int) $this->db->setQuery($q)->loadResult() + $extra > $limit) {
            throw new \DomainException('COM_JLMS_OUTLINE_LIMIT');
        }
    }

    private function nextOrder(string $table, string $field, int $owner): int
    {
        $q = $this->db->createQuery()->select('COALESCE(MAX(ordering), -1) + 1')->from('#__jlms_' . $table)
            ->where($field . '=:owner')->bind(':owner', $owner, ParameterType::INTEGER);
        return (int) $this->db->setQuery($q)->loadResult();
    }

    /** Copy one module subtree or one lesson within the authorized draft. */
    public function item(
        User $actor,
        string $kind,
        object $source,
        int $version,
        string $title,
        int $destinationModule = 0
    ): int {
        $modules = $kind === 'module' ? [(array) $source] : [];
        $lessons = $kind === 'module' ? $this->rows('lessons', 'module_id', (int) $source
            ->id, 5000) : [(array) $source];
        return $this->nodes($actor, $version, $version, $modules, $lessons, true, false, $title, $destinationModule);
    }

    /** Read-only preflight for the same-course working-copy action. Copy still enforces its own checks. */
    public function canCopyCourseContent(User $actor, int $courseId, int $versionId): bool
    {
        $asset = 'com_jlms.course.' . $courseId;
        if (!$actor->authorise('jlms.materials.manage', $asset)) {
            $hasMedia = $this->hasVersionRows(
                'lessons',
                $versionId,
                'media_asset_id IS NOT NULL AND media_asset_id <> 0'
            );
            if ($hasMedia || $this->hasVersionRows('attachments', $versionId)) {
                return false;
            }
        }
        if (!$actor->authorise('jlms.quiz.manage', $asset) && $this->hasVersionRows('quizzes', $versionId)) {
            return false;
        }
        $query = $this->db->createQuery()->select('DISTINCT f.id, f.access')->from('#__fields AS f')
            ->innerJoin('#__fields_values AS v ON v.field_id = f.id')
            // Compare exact textual IDs as bytes: DB connection and field-column collations can differ.
            ->innerJoin('#__jlms_lessons AS l ON CAST(v.item_id AS BINARY) = CAST(CAST(l.id AS CHAR) AS BINARY)')
            ->where("f.context = 'com_jlms.lesson'")->where('f.state = 1')
            ->where('l.course_version_id = :version')->bind(':version', $versionId, ParameterType::INTEGER);
        $levels = array_map('intval', $actor->getAuthorisedViewLevels());
        foreach ($this->db->setQuery($query)->loadObjectList() as $field) {
            if (!self::canCopyField($actor, $levels, $field)) {
                return false;
            }
        }
        return true;
    }

    private function hasVersionRows(string $table, int $versionId, ?string $condition = null): bool
    {
        $query = $this->db->createQuery()->select('1')->from('#__jlms_' . $table)
            ->where('course_version_id = :version')->bind(':version', $versionId, ParameterType::INTEGER);
        if ($condition !== null) {
            $query->where($condition);
        }
        return (int) $this->db->setQuery($query, 0, 1)->loadResult() === 1;
    }

    /** @param list<int> $levels */
    private static function canCopyField(User $actor, array $levels, object $field): bool
    {
        return in_array((int) $field->access, $levels, true)
            && $actor->authorise('core.edit.value', 'com_jlms.field.' . (int) $field->id);
    }

    public function copy(
        User $actor,
        object $source,
        int $number,
        bool $newIdentity = false,
        ?int $sourceVersion = null
    ): int {
        $original = $sourceVersion ?? (int) $source->id;
        $version = (array) $source;
        $version['version_no'] = $number;
        $version['status'] = 'draft';
        $version['structure_hash'] = $version['published_at'] = null;
        $target = $this->insert('course_versions', $version, $actor);
        $this->nodes(
            $actor,
            $original,
            $target,
            $this->rows('modules', 'course_version_id', $original, 1000),
            $this->rows('lessons', 'course_version_id', $original, 5000),
            $newIdentity,
            true
        );
        return $target;
    }

    private function nodes(
        User $actor,
        int $sourceVersion,
        int $target,
        array $moduleRows,
        array $lessonRows,
        bool $freshKeys,
        bool $whole,
        ?string $title = null,
        int $destinationModule = 0
    ): int {
        $this->capacity('modules', $target, count($moduleRows), 1000);
        $this->capacity('lessons', $target, count($lessonRows), 5000);
        $sourceCourse = $this->course($sourceVersion);
        $targetCourse = $this->course($target);
        $materialsAllowed = $actor->authorise('jlms.materials.manage', 'com_jlms.course.' . $sourceCourse)
            && $actor->authorise('jlms.materials.manage', 'com_jlms.course.' . $targetCourse);
        $quizAllowed = $actor->authorise('jlms.quiz.manage', 'com_jlms.course.' . $sourceCourse) && $actor
            ->authorise('jlms.quiz.manage', 'com_jlms.course.' . $targetCourse);
        $modules = [];
        $lessons = [];
        $first = 0;
        foreach ($moduleRows as $module) {
            $old = (int) $module['id'];
            $module['course_version_id'] = $target;
            if ($freshKeys) {
                $module['logical_key'] = self::key();
            }
            if (!$whole) {
                $module['title'] = $title;
                $module['ordering'] = $this->nextOrder('modules', 'course_version_id', $target);
            }
            $modules[$old] = $this->insert('modules', $module, $actor);
            $first = $first ?: $modules[$old];
        }
        foreach ($lessonRows as $lesson) {
            $old = (int) $lesson['id'];
            $module = $modules[$lesson['module_id']] ?? (!$whole && !$moduleRows ? $destinationModule : 0);
            if (!$module || (int) $lesson['course_version_id'] !== $sourceVersion) {
                throw new \DomainException('COM_JLMS_INVALID_INPUT');
            }
            $lesson['course_version_id'] = $target;
            $lesson['module_id'] = $module;
            // Keep the source baseline for publication impact review. Saving draft
            // field values refreshes it, and publication rebuilds the frozen snapshot.
            if ($freshKeys) {
                $lesson['logical_key'] = self::key();
            }
            if (!$whole && !$moduleRows) {
                $lesson['title'] = $title;
                $lesson['ordering'] = $this->nextOrder('lessons', 'module_id', $module);
            }
            $lessons[$old] = $this->insert('lessons', $lesson, $actor);
            $this->copyLessonFields($actor, $old, $lessons[$old]);
            $first = $first ?: $lessons[$old];
        }
        // Remap explicitly selected local alternatives when copying a subtree.
        // A single-lesson copy can still link to an existing same-version lesson.
        foreach ($lessonRows as $lesson) {
            $oldId = (int) $lesson['id'];
            if (!isset($lessons[$oldId]) || $lesson['kind'] !== 'video') {
                continue;
            }
            $params = json_decode((string) $lesson['params_json'], true, 16, JSON_THROW_ON_ERROR);
            $alternative = is_array($params) ? ($params['video_alternative_lesson_id'] ?? 0) : 0;
            if (!is_int($alternative) || $alternative <= 0) {
                continue;
            }
            $replacement = $lessons[$alternative] ?? ($target === $sourceVersion ? $alternative : 0);
            if ($replacement) {
                $params['video_alternative_lesson_id'] = $replacement;
            } else {
                unset($params['video_alternative_lesson_id']);
            }
            $record = (object) ['id' => $lessons[$oldId],
                'params_json' => json_encode($params, JSON_THROW_ON_ERROR)];
            $this->db->updateObject('#__jlms_lessons', $record, 'id');
        }
        $attachments = array_filter(
            $this->rows('attachments', 'course_version_id', $sourceVersion, 1000),
            static fn(array $attachment): bool => $attachment['lesson_id'] === null ? $whole : isset($lessons[
                $attachment['lesson_id']])
        );
        $this->capacity('attachments', $target, count($attachments), 1000);
        foreach ($attachments as $attachment) {
            if (!$materialsAllowed) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            $attachment['course_version_id'] = $target;
            $attachment['lesson_id'] = $attachment['lesson_id'] === null ? null : $lessons[$attachment['lesson_id']];
            $this->insert('attachments', $attachment, $actor);
        }
        foreach ($lessonRows as $lesson) {
            if ($lesson['media_asset_id'] && !$materialsAllowed) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
        }
        foreach ($this->rows('quizzes', 'course_version_id', $sourceVersion, 5000) as $quiz) {
            if (!isset($lessons[$quiz['lesson_id']])) {
                continue;
            }
            if (!$quizAllowed) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            $old = (int) $quiz['id'];
            $quiz['course_version_id'] = $target;
            $quiz['lesson_id'] = $lessons[$quiz['lesson_id']];
            $selection = json_decode($quiz['selection_json'], true, 32, JSON_THROW_ON_ERROR);
            unset($selection['published_pool_hash']);
            $quiz['selection_json'] = json_encode($selection, JSON_THROW_ON_ERROR);
            $new = $this->insert('quizzes', $quiz, $actor);
            $questions = $this->rows('quiz_questions', 'quiz_id', $old, 200);
            foreach ($questions as $question) {
                $question['quiz_id'] = $new;
                $record = (object) $question;
                $this->db->insertObject('#__jlms_quiz_questions', $record);
            }
        }
        foreach ($this->rows('prerequisites', 'course_version_id', $sourceVersion, 10000) as $edge) {
            if (!isset($lessons[$edge['lesson_id']])) {
                continue;
            }
            $required = $lessons[$edge['required_lesson_id']]
                ?? ($target === $sourceVersion ? (int) $edge['required_lesson_id'] : 0);
            if (!$required) {
                throw new \DomainException('COM_JLMS_INVALID_INPUT');
            }
            $record = (object) ['course_version_id' => $target,
                'lesson_id' => $lessons[$edge['lesson_id']], 'required_lesson_id' => $required];
            $this->db->insertObject('#__jlms_prerequisites', $record);
        }
        return $first;
    }

    /** The extra fetched row detects truncation before any field value is written. */
    private static function requireCompleteFieldCopy(int $count): void
    {
        if ($count > 1000) {
            throw new \DomainException('COM_JLMS_OUTLINE_LIMIT');
        }
    }

    /** Copy native field values only when the operator can edit those values in both items. */
    private function copyLessonFields(User $actor, int $sourceId, int $targetId): void
    {
        $context = 'com_jlms.lesson';
        $item = (string) $sourceId;
        $q = $this->db->createQuery()->select('f.id, f.access, v.value')->from('#__fields AS f')
            ->innerJoin('#__fields_values AS v ON v.field_id = f.id')->where('f.context = :context')
            ->where('v.item_id = :item')->where('f.state = 1')
            ->bind(':context', $context)->bind(':item', $item)->order('f.id');
        // Never silently truncate a native field-value collection during a copy.
        // Callers own a database transaction; throwing leaves no partial lesson copy.
        $rows = $this->db->setQuery($q, 0, 1001)->loadObjectList();
        self::requireCompleteFieldCopy(count($rows));
        $values = [];
        $levels = array_map('intval', $actor->getAuthorisedViewLevels());
        foreach ($rows as $row) {
            $fieldId = (int) $row->id;
            if (!self::canCopyField($actor, $levels, $row)) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            $values[$fieldId][] = (string) $row->value;
        }
        if (!$values) {
            return;
        }
        $model = \Joomla\CMS\Factory::getApplication()->bootComponent('com_fields')->getMVCFactory()
            ->createModel('Field', 'Administrator', ['ignore_request' => true]);
        foreach ($values as $fieldId => $fieldValues) {
            if (!$model->setFieldValue((int) $fieldId, $targetId, $fieldValues)) {
                throw new \RuntimeException('COM_JLMS_VERSION_COPY_NOT_AVAILABLE');
            }
        }
    }

    private function course(int $version): int
    {
        $q = $this->db->createQuery()->select('course_id')->from('#__jlms_course_versions')
            ->where('id=:version')->bind(':version', $version, ParameterType::INTEGER);
        return (int) $this->db->setQuery($q)->loadResult();
    }
}
