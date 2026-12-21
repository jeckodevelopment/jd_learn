<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Course-scoped administrative history. No write operation or access grant. */
final class EnrollmentRosterService
{
    public function __construct(private readonly DatabaseInterface $db, private readonly LearningService $learning)
    {
    }

    public function course(User $identity, int $courseId): object
    {
        $actor = $this->learning->freshActor($identity);
        if ($courseId < 1) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        $q = $this->db->createQuery()->select('id, title, admissions_open, enrollment_mode')->from('#__jlms_courses')
            ->where('id = :course')->bind(':course', $courseId, ParameterType::INTEGER);
        $course =
            $this->db->setQuery($q)->loadObject() ?: throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
        $courseAccess = $actor->authorise('jlms.enrollments.manage', 'com_jlms.course.' . $courseId);
        $administrator = $actor->authorise('core.manage', 'com_jlms');
        $teacher = false;
        if (!$administrator && $courseAccess) {
            $actorId = (int) $actor->id;
            $assignment = $this->db->createQuery()->select('COUNT(*)')
                ->from('#__jlms_course_teachers AS ct')->innerJoin('#__jlms_teachers AS t ON t.id=ct.teacher_id')
                ->where('ct.course_id=:course')->where('t.user_id=:user')->where('t.state=1')
                ->bind(':course', $courseId, ParameterType::INTEGER)
                ->bind(':user', $actorId, ParameterType::INTEGER);
            $teacher = (int) $this->db->setQuery($assignment)->loadResult() > 0;
        }
        if (!$courseAccess || (!$administrator && !$teacher)) {
            throw new \RuntimeException('COM_JLMS_LEARNING_DENIED', 403);
        }
        return $course;
    }

    /** Versions and an explicitly selected learner are scoped to this authorized course. */
    public function filterOptions(User $identity, int $courseId, mixed $selectedLearner = 0): array
    {
        $this->course($identity, $courseId);
        $versions = $this->db->setQuery($this->db->createQuery()
            ->select('id, version_no, title_snapshot, status')
            ->from('#__jlms_course_versions')->where('course_id = :course')
            ->bind(':course', $courseId, ParameterType::INTEGER)->order('version_no DESC, id DESC'))
            ->loadObjectList();
        $learnerId = $this->optionalId($selectedLearner);
        $users = [];
        if ($learnerId > 0) {
            $learner = $this->db->setQuery($this->db->createQuery()
                ->select('u.id, u.name, u.username')->from('#__users AS u')
                ->where('u.id = :learner')->bind(':learner', $learnerId, ParameterType::INTEGER)
                ->where('EXISTS (SELECT 1 FROM #__jlms_enrollments AS e '
                    . 'WHERE e.course_id = :selectedCourse AND e.user_id = u.id)')
                ->bind(':selectedCourse', $courseId, ParameterType::INTEGER))->loadObject();
            if ($learner) {
                $users[] = $learner;
            }
        }
        return ['versions' => $versions, 'users' => $users];
    }

    private function optionalId(mixed $value): int
    {
        if ($value === 0 || $value === '0' || $value === '') {
            return 0;
        }
        try {
            return CurriculumService::id($value);
        } catch (\InvalidArgumentException) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
    }

    public function query(User $identity, int $courseId, array $filters = [])
    {
        $this->course($identity, $courseId);
        $version = $this->optionalId($filters['version'] ?? '0');
        $userId = $this->optionalId($filters['user'] ?? '0');
        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';
        $progress = $filters['progress'] ?? '';
        if (!is_string($search)) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        $search = trim($search);
        $searchLength = preg_match_all('/./us', $search);
        if (
            strlen($search) > 400 ||
            $searchLength === false ||
            $searchLength > 100 ||
            preg_match('/[\\x00-\\x1f\\x7f]/', $search)
        ) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        if (
            !is_string($status) || !in_array($status, ['', 'requested', 'active', 'completed',
                 'suspended', 'migrated', 'expired', 'cancelled', 'rejected'], true)
            || !is_string($progress) || !in_array($progress, ['', 'not_started', 'in_progress', 'completed'], true)
        ) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        if ($version) {
            $q = $this->db->createQuery()->select('id')->from('#__jlms_course_versions')
                ->where('course_id = :course')
                    ->where('id = :version')
                    ->bind(':course', $courseId, ParameterType::INTEGER)
                    ->bind(':version', $version, ParameterType::INTEGER);
            if (!$this->db->setQuery($q)->loadResult()) {
                throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
            }
        }
        $q = $this->db->createQuery()->select(('e.id, e.course_version_id, e.edition_id, e.status, '
            . 'e.required_total, e.completed_total, e.started_at, e.completed_at, '
            . 'e.last_activity_at, e.starts_at, e.ends_at, u.id AS learner_id, u.name AS '
            . 'learner_name, u.username, u.block AS account_blocked, '
            . 'v.version_no, v.title_snapshot, c.current_version_id'))
            ->from('#__jlms_enrollments AS e')
            ->leftJoin('#__users AS u ON u.id = e.user_id')
            ->innerJoin('#__jlms_courses AS c ON c.id = e.course_id')
            ->leftJoin('#__jlms_course_versions AS v ON v.id = e.course_version_id AND v.course_id = e.course_id')
            ->where('e.course_id = :rosterCourse')->bind(':rosterCourse', $courseId, ParameterType::INTEGER);
        if ($version) {
            $q->where('e.course_version_id = :rosterVersion')->bind(':rosterVersion', $version, ParameterType::INTEGER);
        }
        if ($userId) {
            $q->where('e.user_id = :rosterUser')->bind(':rosterUser', $userId, ParameterType::INTEGER);
        }
        if ($search !== '') {
            // Escape LIKE metacharacters independently of SQL quoting; the value remains bound.
            $pattern = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $q->where(('(u.name LIKE :rosterSearchName ESCAPE \'!\' OR u.username LIKE '
                . ':rosterSearchUsername ESCAPE \'!\')'))
                ->bind(':rosterSearchName', $pattern)->bind(':rosterSearchUsername', $pattern);
        }
        if ($status !== '') {
            $q->where('e.status = :rosterStatus')->bind(':rosterStatus', $status);
        }
        if ($progress === 'completed') {
            $q->where('e.completed_at IS NOT NULL');
        } elseif ($progress === 'not_started') {
            $q->where(('e.completed_at IS NULL AND e.started_at IS NULL AND '
                . 'e.last_activity_at IS NULL AND e.completed_total = 0'));
        } elseif ($progress === 'in_progress') {
            $q->where(('e.completed_at IS NULL AND (e.started_at IS NOT NULL OR '
                . 'e.last_activity_at IS NOT NULL OR e.completed_total > 0)'));
        }
        $ordering = $filters['ordering'] ?? 'id';
        $direction = $filters['direction'] ?? 'DESC';
        $orders = [
            'id' => 'e.id',
            'learner' => 'u.name',
            'version' => 'v.version_no',
            'status' => 'e.status',
            'progress' => "CASE WHEN e.completed_at IS NOT NULL THEN 2 "
                . "WHEN e.started_at IS NOT NULL OR e.last_activity_at IS NOT NULL OR e.completed_total > 0 THEN 1 "
                . 'ELSE 0 END',
            'activity' => 'COALESCE(e.last_activity_at, e.completed_at, e.started_at)',
        ];
        if (!is_string($ordering) || !isset($orders[$ordering]) || !is_string($direction)) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }
        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new \RuntimeException('COM_JLMS_INVALID_INPUT', 400);
        }

        return $q->order($orders[$ordering] . ' ' . $direction . ', e.id DESC');
    }
}
