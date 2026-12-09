<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Read side for public learning pathways. Pathways organize courses; they
 * never create enrollments, change view levels, or unlock course content.
 */
final class PathwayService
{
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly LearningService $learning,
        private readonly CatalogService $catalog,
    ) {
    }

    public function query(User $identity, string $language)
    {
        $actor = $this->actor($identity);
        $levels = array_map('intval', $actor->getAuthorisedViewLevels());
        $levels = $levels ?: [0];
        $all = '*';
        $extension = 'com_jlms.pathway';
        $query = $this->db->createQuery()
            ->select(('p.id, p.title, p.alias, p.description, p.params_json, p.language, '
                . 'p.access, p.catid, cat.title AS category_title'))
            ->from($this->db->quoteName('#__jlms_pathways', 'p'))
            ->innerJoin($this->db->quoteName('#__categories', 'cat') . ' ON cat.id = p.catid')
            ->where('p.state = 1')
            ->where('cat.extension = :pathwayExtension')
            ->where('cat.published = 1')
            ->whereIn('p.access', $levels)
            ->whereIn('cat.access', $levels)
            ->where('(p.language = :pathwayAll OR p.language = :pathwayLanguage)')
            ->where('(cat.language = :categoryAll OR cat.language = :categoryLanguage)')
            ->bind(':pathwayExtension', $extension)
            ->bind(':pathwayAll', $all)
            ->bind(':pathwayLanguage', $language)
            ->bind(':categoryAll', $all)
            ->bind(':categoryLanguage', $language);

        $ancestor = $this->db->createQuery()->select('1')->from($this->db->quoteName('#__categories', 'ancestor'))
            ->where('ancestor.lft <= cat.lft AND ancestor.rgt >= cat.rgt AND ancestor.id <> 1')
            ->where('(ancestor.extension <> :pathwayAncestorExtension OR ancestor.published <> 1'
                . ' OR ancestor.access NOT IN (' . implode(',', $levels) . ')'
                . ' OR (ancestor.language <> :pathwayAncestorAll AND ancestor.language <> :pathwayAncestorLanguage))');

        return $query->where('NOT EXISTS (' . $ancestor . ')')
            ->bind(':pathwayAncestorExtension', $extension)
            ->bind(':pathwayAncestorAll', $all)
            ->bind(':pathwayAncestorLanguage', $language)
            ->order('cat.lft, p.title, p.id');
    }

    /** Count only catalogue-visible courses for the already authorised, paginated pathways. */
    public function visibleCourseCounts(User $identity, string $language, array $pathways): array
    {
        if (!$pathways) {
            return [];
        }
        $ids = array_map(static fn (object $item): int => (int) $item->id, $pathways);
        $actor = $this->actor($identity);
        $query = $this->catalog->query($actor, $language)
            ->clear('select')
            ->select('pc.pathway_id, COUNT(DISTINCT c.id) AS visible_count')
            ->innerJoin('#__jlms_pathway_courses AS pc ON pc.course_id = c.id')
            ->whereIn('pc.pathway_id', $ids)
            ->group('pc.pathway_id');
        $counts = [];
        foreach ($this->db->setQuery($query)->loadObjectList() as $row) {
            $counts[(int) $row->pathway_id] = (int) $row->visible_count;
        }
        return $counts;
    }

    public function detail(User $identity, string $uiLanguage, int $pathwayId): array
    {
        $actor = $this->actor($identity);
        $pathwayQuery = $this->query($actor, $uiLanguage)
            ->where('p.id = :pathwayId')
            ->bind(':pathwayId', $pathwayId, ParameterType::INTEGER);
        $pathway = $this->db->setQuery($pathwayQuery)->loadObject()
            ?: throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);

        $courseQuery = $this->db->createQuery()
            ->select('pc.course_id, pc.ordering')
            ->from($this->db->quoteName('#__jlms_pathway_courses', 'pc'))
            ->where('pc.pathway_id = :pathwayId')
            ->bind(':pathwayId', $pathwayId, ParameterType::INTEGER)
            ->order('pc.ordering, pc.course_id');
        $relations = $this->db->setQuery($courseQuery, 0, 101)->loadObjectList();

        if (count($relations) > 100) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }

        $courseIds = array_values(array_unique(array_map(static fn (object $row): int => (int) $row
            ->course_id, $relations)));
        $visibleCourses = [];
        $enrollments = [];
        $levels = array_map('intval', $actor->getAuthorisedViewLevels());

        if ($courseIds !== []) {
            $catalogQuery = $this->catalog->query($actor, (string) $pathway
                ->language === '*' ? $uiLanguage : (string) $pathway->language)
                ->select('v.presentation_json AS catalog_presentation_json')
                ->whereIn('c.id', $courseIds);
            $visibleCourses = $this->db->setQuery($catalogQuery, 0, 100)->loadObjectList('id');

            $pathwayOwnerId = (int) $actor->id;
            $enrollmentQuery = $this->db->createQuery()
                ->select(('e.id, e.course_id, e.status, e.required_total, e.completed_total, '
                    . 'e.completed_at, e.started_at, e.last_activity_at, e.starts_at, '
                    . 'e.ends_at, v.status AS version_status, v.rules_json, ed.status AS '
                    . 'edition_status, ed.starts_at AS edition_starts_at, ed.ends_at AS '
                    . 'edition_ends_at'))
                ->from($this->db->quoteName('#__jlms_enrollments', 'e'))
                ->leftJoin($this->db->quoteName('#__jlms_course_versions', 'v')
                    . ' ON v.id = e.course_version_id AND v.course_id = e.course_id')
                ->leftJoin($this->db->quoteName('#__jlms_editions', 'ed')
                    . (' ON ed.id = e.edition_id AND ed.course_id = e.course_id AND '
                        . 'ed.course_version_id = e.course_version_id'))
                ->where('e.user_id = :pathwayOwner')
                ->whereIn('e.course_id', $courseIds)
                ->order('e.last_activity_at DESC, e.id DESC')
                ->bind(':pathwayOwner', $pathwayOwnerId, ParameterType::INTEGER);

            foreach ($this->db->setQuery($enrollmentQuery, 0, 1000)->loadObjectList() as $enrollment) {
                $courseId = (int) $enrollment->course_id;
                $enrollments[$courseId] ??= $enrollment;
            }
        }

        $courses = [];
        foreach ($relations as $relation) {
            $courseId = (int) $relation->course_id;

            if (!isset($visibleCourses[$courseId])) {
                $courses[] = [
                    'id' => null,
                    'title' => '',
                    'access' => 'unavailable',
                    'learning_state' => 'unavailable',
                    'percent' => 0,
                    'progress_basis' => false,
                ];
                continue;
            }

            $course = $visibleCourses[$courseId];
            $enrollment = $enrollments[$courseId] ?? null;
            $state = 'not_enrolled';
            $access = in_array((int) $course->content_access, $levels, true) ? 'available' : 'restricted';
            // LCM-05: catalog visibility does not imply classroom availability.
            // Keep restricted content hidden; expose a suspended course only as unavailable.
            if ($access === 'available' && (int) $course->delivery_enabled !== 1) {
                $access = 'unavailable';
            }
            $deliverySuspended = $access === 'unavailable' && (int) $course->delivery_enabled !== 1;
            $percent = 0;
            $progressApplicable = true;
            $rules = null;

            if ($enrollment) {
                $done = (int) $enrollment->completed_total;
                $required = (int) $enrollment->required_total;
                try {
                    $rules = \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::decode((string) $enrollment
                    ->rules_json);
                } catch (\DomainException) {
                    $rules = null;
                }
                $state = $enrollment->completed_at !== null
                    ? 'completed'
                    : (($enrollment->started_at !== null || $enrollment->last_activity_at !== null
                        || $done > 0) ? 'in_progress' : 'not_started');

                $now = gmdate('Y-m-d H:i:s');
                if (
                    ($enrollment->starts_at !== null && $enrollment->starts_at > $now)
                    || ($enrollment->edition_starts_at !== null && $enrollment->edition_starts_at > $now)
                ) {
                    $access = 'not_open';
                } elseif (
                    ($enrollment->ends_at !== null && $enrollment->ends_at <= $now)
                    || ($enrollment->edition_ends_at !== null && $enrollment->edition_ends_at <= $now)
                ) {
                    $access = 'expired';
                } elseif (
                    !in_array((string) $enrollment->status, ['active', 'completed'], true)
                    || $access !== 'available'
                ) {
                    $access = in_array((string) $enrollment->status, ['suspended', 'expired', 'cancelled'], true)
                        ? (string) $enrollment->status
                        : 'unavailable';
                } elseif (
                    $enrollment->version_status !== 'published' || $enrollment->edition_status !== 'open'
                    || $rules === null
                ) {
                    $access = 'unavailable';
                } elseif ($rules['mode'] === 'consultation') {
                    $progressApplicable = false;
                    $percent = null;
                } elseif ($required > 0 && $done <= $required) {
                    $percent = $enrollment->completed_at !== null ? 100 : min(99, (int) floor(100 * $done / $required));
                }
            }

            $presentation = [];
            $teachers = [];
            try {
                $snapshot = (string) ($course->catalog_presentation_json ?? '');
                $presentation = CoursePresentation::fromSnapshot($snapshot);
                $teachers = TeacherProfiles::visible($this->db, $actor, $uiLanguage, $snapshot);
            } catch (\InvalidArgumentException | \JsonException | \RuntimeException | \TypeError $error) {
                // Older malformed public metadata must not break the pathway.
            }
            $courses[] = [
                'id' => $courseId,
                'image' => (string) ($presentation['image'] ?? ''),
                'image_alt' => (string) ($presentation['image_alt'] ?? ''),
                'estimated_minutes' => (int) ($presentation['estimated_minutes'] ?? 0),
                'lesson_count' => (int) ($course->lesson_count ?? 0),
                'enrollment_id' => $access === 'available' && $enrollment !== null
                    && (int) $actor->id > 0 ? (int) $enrollment->id : null,
                'teachers' => $teachers,
                'title' => (string) $course->title,
                'summary' => (string) $course->summary,
                'category_title' => (string) $course->category_title,
                'delivery_suspended' => $deliverySuspended,
                'access' => $access,
                'learning_state' => $state,
                'percent' => $access === 'available' ? $percent : 0,
                'progress_applicable' => $progressApplicable,
                // A consultation course is exempt from numeric progress, but
                // still requires valid historical rules and an enrollment.
                'progress_basis' => $enrollment !== null && $rules !== null
                    && ($rules['mode'] === 'consultation' || (int) $enrollment->required_total > 0),
            ];
        }

        $aggregate = PathwayProgress::summarize($courses);
        // Guests may browse pathways and public course cards, but they have no
        // personal learning record to summarize.
        $hasPersonalProgress = (int) $identity->id > 0 && !$identity->guest
            && PathwayProgress::hasCompleteBasis($courses);

        return [
            'pathway' => $pathway,
            'courses' => $courses,
            'progress' => $hasPersonalProgress ? $aggregate['percent'] : null,
            'has_unavailable_courses' => $aggregate['unavailable'],
            'required_courses' => $aggregate['required'],
        ];
    }

    private function actor(User $identity): User
    {
        if (!(int) $identity->id || $identity->guest) {
            $guest = new User();
            $guest->clearAccessRights();
            return $guest;
        }

        return $this->learning->freshActor($identity);
    }
}
