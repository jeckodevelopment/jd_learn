<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Shared draft-only graph writer. Call only within an authorized, locked version transaction. */
final class PrerequisiteEdges
{
    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /** Replace the prerequisite edges for one lesson and reject references outside this draft or cycles. */
    public function replace(int $versionId, int $lessonId, array $requiredLessons): void
    {
        if (in_array($lessonId, $requiredLessons, true)) {
            throw new \DomainException('COM_JLMS_PREREQUISITE_CYCLE');
        }
        $query = $this->db->createQuery()->select('id')->from('#__jlms_lessons')
            ->where('course_version_id = :version')->bind(':version', $versionId, ParameterType::INTEGER);
        $ids = array_map('intval', $this->db->setQuery($query, 0, 5001)->loadColumn());
        if (count($ids) > 5000 || !in_array($lessonId, $ids, true)) {
            throw new \DomainException('COM_JLMS_OUTLINE_LIMIT');
        }
        foreach ($requiredLessons as $requiredId) {
            if (!in_array($requiredId, $ids, true)) {
                throw new \DomainException('COM_JLMS_RESOURCE_NOT_FOUND');
            }
        }
        $edges = [];
        $q = $this->db->createQuery()->select('lesson_id, required_lesson_id')->from('#__jlms_prerequisites')
            ->where('course_version_id = :version')->bind(':version', $versionId, ParameterType::INTEGER);
        $existingEdges = $this->db->setQuery($q, 0, 25001)->loadObjectList();
        if (count($existingEdges) > 25000) {
            throw new \DomainException('COM_JLMS_OUTLINE_LIMIT');
        }
        foreach ($existingEdges as $edge) {
            if ((int) $edge->lesson_id !== $lessonId) {
                $edges[(int) $edge->lesson_id][] = (int) $edge->required_lesson_id;
            }
        }
        $edges[$lessonId] = $requiredLessons;
        $state = [];
        $visit = function (int $node) use (&$visit, &$state, $edges): void {
            if (($state[$node] ?? 0) === 1) {
                throw new \DomainException('COM_JLMS_PREREQUISITE_CYCLE');
            }
            if (($state[$node] ?? 0) === 2) {
                return;
            }
            $state[$node] = 1;
            foreach ($edges[$node] ?? [] as $parent) {
                $visit((int) $parent);
            }
            $state[$node] = 2;
        };
        foreach ($ids as $node) {
            $visit($node);
        }
        $delete = $this->db->createQuery()->delete('#__jlms_prerequisites')->where('lesson_id = :lesson')
            ->where('course_version_id = :version')
                ->bind(':lesson', $lessonId, ParameterType::INTEGER)
                ->bind(':version', $versionId, ParameterType::INTEGER);
        $this->db->setQuery($delete)->execute();
        foreach ($requiredLessons as $requiredId) {
            $edge = (object) ['course_version_id' => $versionId,
                'lesson_id' => $lessonId, 'required_lesson_id' => $requiredId];
            $this->db->insertObject('#__jlms_prerequisites', $edge);
        }
    }
}
