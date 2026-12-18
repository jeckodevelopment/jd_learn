<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\Factory;
use Joomla\CMS\User\User;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Public profile projection. Linked native accounts never confer rights or expose email. */
final class TeacherProfiles
{
    /** Return a public HTTP(S) URL, or null when the editor must reject it. */
    public static function website(string $website): ?string
    {
        $website = trim($website);
        if ($website === '') {
            return '';
        }
        if (
            strlen($website) > 2048 || filter_var($website, FILTER_VALIDATE_URL) === false
            || !in_array(strtolower((string) parse_url($website, PHP_URL_SCHEME)), ['http', 'https'], true)
            || parse_url($website, PHP_URL_USER) !== null || parse_url($website, PHP_URL_PASS) !== null
            || EditorialLinkSafety::containsSensitiveParameters($website)
            || preg_match('/[\x00-\x20\x7f]/', $website)
        ) {
            return null;
        }
        return $website;
    }

    public static function canEdit(User $actor, object $profile): bool
    {
        // A Joomla session identity can outlive account blocking or group changes.
        // This shared authorization helper must never trust that cached snapshot.
        if (!$actor->id) {
            return false;
        }
        $actor = new User((int) $actor->id);
        $actor->clearAccessRights();
        if (!$actor->id || $actor->block) {
            return false;
        }
        $scope = "com_jlms.teacher." . (int) $profile->id;
        if ($actor->authorise("jlms.teachers.manage", "com_jlms") && $actor->authorise("core.edit", $scope)) {
            return true;
        }
        $own =
            (int) ($profile->user_id ?? 0) === (int) $actor->id ||
            ((int) ($profile->created_by ?? 0) === (int) $actor->id && $actor->authorise("core.manage", "com_jlms"));
        return $own && $actor->authorise("core.edit.own", $scope);
    }

    public static function available(
        DatabaseInterface $db,
        User $actor,
        string $language = "*",
        ?array $only = null,
        bool $details = false,
        bool $includeContactImage = false,
    ): array {
        if ($only === []) {
            return [];
        }
        if ($actor->id) {
            $actor = new User((int) $actor->id);
            $actor->clearAccessRights();
            if (!$actor->id || $actor->block) {
                return [];
            }
        }
        $levels = array_map("intval", $actor->getAuthorisedViewLevels());
        if (!$levels) {
            return [];
        }
        $q = $db
            ->createQuery()
            ->select(
                $details
                    ? "t.id,t.title,t.bio,t.image,t.params_json,t.access,t.language,t.catid"
                    : "t.id,t.title,t.access,t.language,t.catid",
            )
            ->from("#__jlms_teachers AS t")
            ->innerJoin("#__categories AS cat ON cat.id=t.catid")
            ->where("t.state=1")
            ->where("cat.published=1")
            ->where("cat.extension='com_jlms.teacher'")
            ->where("t.access IN (" . implode(",", $levels) . ")")
            ->where(
                "NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE " .
                    "ancestor.lft<=cat.lft AND ancestor.rgt>=cat.rgt AND " .
                    "ancestor.level>0 AND (ancestor.published<>1 OR ancestor.access NOT IN (" .
                    implode(",", $levels) .
                    "))) ",
            )
            ->order("t.title,t.id");
        if ($language !== "*") {
            $q->where("(t.language='*' OR t.language=:language)")->bind(":language", $language);
            $q->where(
                "NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE " .
                    "ancestor.lft<=cat.lft AND ancestor.rgt>=cat.rgt AND " .
                    "ancestor.level>0 AND ancestor.language<>'*' AND " .
                    "ancestor.language<>:categoryLanguage)",
            )->bind(":categoryLanguage", $language);
        }
        if ($only !== null) {
            $q->where("t.id IN (" . implode(",", array_map("intval", $only)) . ")");
        }
        $rows = $db->setQuery($q, 0, 2001)->loadObjectList("id");
        if (count($rows) > 2000) {
            throw new \RuntimeException("COM_JLMS_TEACHER_SELECTION_LIMIT");
        }
        if ($includeContactImage) {
            $images = self::publicContactImages($db, $actor, $language, array_keys($rows));
            foreach ($rows as $id => $row) {
                $row->contact_image = $images[$id] ?? "";
            }
        }
        return $rows;
    }

    /**
     * The editor may retain the exact persisted IDs for an unchanged course
     * language. Callers must supply the ordered relation read under its lock.
     */
    public static function assignment(
        DatabaseInterface $db,
        User $actor,
        string $language,
        mixed $input,
        ?array $unchanged = null,
    ): array {
        if (!is_array($input) || count($input) > 50) {
            throw new \InvalidArgumentException("COM_JLMS_TEACHER_INVALID");
        }
        $ids = [];
        foreach ($input as $value) {
            if ($value === "") {
                continue;
            } // Native multiple-select empty marker.
            if ((!is_string($value) && !is_int($value)) || !preg_match('/^[1-9][0-9]{0,17}$/D', (string) $value)) {
                throw new \InvalidArgumentException("COM_JLMS_TEACHER_INVALID");
            }
            $id = (int) $value;
            if (isset($ids[$id])) {
                throw new \InvalidArgumentException("COM_JLMS_TEACHER_INVALID");
            }
            $ids[$id] = $id;
        }
        $ids = array_values($ids);
        if ($ids === $unchanged) {
            return $ids;
        }
        $available = self::available($db, $actor, $language, $ids);
        foreach ($ids as $id) {
            if (!isset($available[$id])) {
                throw new \InvalidArgumentException("COM_JLMS_TEACHER_INVALID");
            }
        }
        return $ids;
    }

    public static function selected(DatabaseInterface $db, int $course): array
    {
        $q = $db
            ->createQuery()
            ->select("teacher_id")
            ->from("#__jlms_course_teachers")
            ->where("course_id=:course")
            ->bind(":course", $course, ParameterType::INTEGER)
            ->order("ordering,teacher_id");
        return array_map("intval", $db->setQuery($q, 0, 51)->loadColumn());
    }

    public static function current(DatabaseInterface $db, User $actor, string $language, int $course): array
    {
        $ids = self::selected($db, $course);
        $rows = self::available($db, $actor, $language, $ids, true, true);
        $profiles = [];
        foreach ($ids as $id) {
            if (!isset($rows[$id])) {
                continue;
            }
            $row = $rows[$id];
            $params = json_decode($row->params_json, true, 16, JSON_THROW_ON_ERROR);
            $profiles[] = [
                "id" => $id,
                "title" => $row->title,
                "bio" => $row->bio,
                "contact_image" => $row->contact_image,
                "image" => $row->image,
                "image_alt" => $params["image_alt"] ?? "",
                "image_decorative" => (bool) ($params["image_decorative"] ?? false),
                "website" => $params["website"] ?? "",
            ];
        }
        return $profiles;
    }

    public static function freeze(DatabaseInterface $db, User $actor, object $course, string $presentation): string
    {
        $ids = self::selected($db, (int) $course->id);
        if (!$ids) {
            return $presentation;
        }
        $ids = self::assignment($db, $actor, (string) $course->language, $ids);
        $available = self::available($db, $actor, (string) $course->language, $ids, true);
        $profiles = [];
        foreach ($ids as $id) {
            $row = $available[$id];
            $params = json_decode($row->params_json, true, 16, JSON_THROW_ON_ERROR);
            CourseArtwork::validateLocal((string) $row->image);
            $q = $db
                ->createQuery()
                ->select("ancestor.access,ancestor.language")
                ->from("#__categories AS ancestor")
                ->innerJoin("#__categories AS cat ON cat.id=:category")
                ->where("ancestor.lft<=cat.lft AND ancestor.rgt>=cat.rgt AND ancestor.level>0")
                ->bind(":category", $row->catid, ParameterType::INTEGER);
            $categories = $db->setQuery($q)->loadAssocList();
            $profiles[] = [
                "id" => $id,
                "title" => (string) $row->title,
                "bio" => (string) $row->bio,
                "image" => (string) $row->image,
                "image_alt" => (string) ($params["image_alt"] ?? ""),
                "image_decorative" => (bool) ($params["image_decorative"] ?? false),
                "website" => (string) ($params["website"] ?? ""),
                "access" => (int) $row->access,
                "language" => (string) $row->language,
                "category_access" => array_map("intval", array_column($categories, "access")),
                "category_language" => array_column($categories, "language"),
            ];
        }
        $data = json_decode($presentation, true, 32, JSON_THROW_ON_ERROR);
        $data["teachers"] = $profiles;
        return json_encode($data, JSON_THROW_ON_ERROR);
    }

    public static function visible(DatabaseInterface $db, User $actor, string $language, string $presentation): array
    {
        $data = json_decode($presentation, true, 32, JSON_THROW_ON_ERROR);
        $snapshots = $data["teachers"] ?? [];
        if (!$snapshots) {
            return [];
        }
        if (!is_array($snapshots) || count($snapshots) > 50) {
            throw new \RuntimeException("COM_JLMS_TEACHER_INVALID");
        }
        if ($actor->id) {
            $actor = new User((int) $actor->id);
            $actor->clearAccessRights();
            if (!$actor->id || $actor->block) {
                return [];
            }
        }
        $current = self::available(
            $db,
            $actor,
            $language,
            array_map(static fn(array $profile): int => (int) $profile["id"], $snapshots),
        );
        $result = self::visibleSnapshots(
            $snapshots,
            $current,
            array_map("intval", $actor->getAuthorisedViewLevels()),
            $language,
        );
        // Resolve a linked Joomla contact portrait only after teacher visibility is confirmed.
        $contactImages = self::publicContactImages(
            $db,
            $actor,
            $language,
            array_map(static fn(array $profile): int => (int) $profile["id"], $result),
        );
        foreach ($result as &$profile) {
            $profile["contact_image"] = $contactImages[(int) $profile["id"]] ?? "";
        }
        unset($profile);

        return $result;
    }

    /**
     * Resolve only teacher labels for a page of course snapshots in one language.
     * Live Joomla ACL applies to the union; historical ACL and order still apply per version.
     *
     * @param array<int, string> $presentations
     * @return array<int, array<int, array{id:int,title:string}>>
     */
    public static function visibleNamesByVersion(
        DatabaseInterface $db,
        User $actor,
        string $language,
        array $presentations,
    ): array {
        if (count($presentations) > 50) {
            throw new \InvalidArgumentException("COM_JLMS_TEACHER_INVALID");
        }
        $groups = [];
        $ids = [];
        foreach ($presentations as $version => $json) {
            try {
                $data = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
                $snapshots = $data["teachers"] ?? [];
                if (!is_array($snapshots) || count($snapshots) > 50) {
                    continue;
                }
                foreach ($snapshots as $profile) {
                    if (
                        !is_array($profile) || !is_int($profile["id"] ?? null) || $profile["id"] < 1
                        || !is_string($profile["title"] ?? null) || !is_int($profile["access"] ?? null)
                        || !is_string($profile["language"] ?? null) || !is_array($profile["category_access"] ?? null)
                        || !is_array($profile["category_language"] ?? null)
                    ) {
                        continue 2;
                    }
                }
            } catch (\JsonException) {
                continue;
            }

            $groups[$version] = $snapshots;
            foreach ($snapshots as $profile) {
                $ids[$profile["id"]] = $profile["id"];
            }
        }
        if (!$ids) {
            return [];
        }
        if ($actor->id) {
            $actor = new User((int) $actor->id);
            $actor->clearAccessRights();
            if (!$actor->id || $actor->block) {
                return [];
            }
        }
        $levels = array_map("intval", $actor->getAuthorisedViewLevels());
        $current = [];
        // Bounded queries even with 50 versions and 50 distinct teachers per version.
        foreach (array_chunk($ids, 500) as $chunk) {
            $current += self::available($db, $actor, $language, $chunk);
        }
        $result = [];
        foreach ($groups as $version => $snapshots) {
            $result[$version] = array_map(
                static fn (array $profile): array => ["id" => $profile["id"], "title" => $profile["title"]],
                self::visibleSnapshots($snapshots, $current, $levels, $language),
            );
        }
        return $result;
    }

    private static function visibleSnapshots(
        array $snapshots,
        array $current,
        array $levels,
        string $language,
    ): array {
        $result = [];
        foreach ($snapshots as $profile) {
            if (
                !isset($current[$profile["id"]]) ||
                !in_array($profile["access"], $levels, true) ||
                array_diff($profile["category_access"], $levels) ||
                array_diff($profile["category_language"], ["*", $language]) ||
                !in_array($profile["language"], ["*", $language], true)
            ) {
                continue;
            }
            // Live availability gates historical text; profile edits never rewrite the snapshot.
            $result[] = $profile;
        }
        return $result;
    }

    /**
     * Resolve public Joomla contact images linked through a teacher's optional Joomla account.
     * Contact account IDs and other contact details are not included in the public projection.
     *
     * @param array<int> $teacherIds
     * @return array<int, string>
     */
    private static function publicContactImages(
        DatabaseInterface $db,
        User $actor,
        string $language,
        array $teacherIds,
    ): array {
        $teacherIds = array_values(array_unique(array_filter(
            array_map("intval", $teacherIds),
            static fn(int $id): bool => $id > 0,
        )));
        if (!$teacherIds) {
            return [];
        }
        if (count($teacherIds) > 50) {
            throw new \RuntimeException("COM_JLMS_TEACHER_INVALID");
        }

        $levels = array_map("intval", $actor->getAuthorisedViewLevels());
        if (!$levels) {
            return [];
        }
        $levelList = implode(",", $levels);
        $contactStartsBefore = Factory::getDate()->toSql();
        $contactEndsAfter = $contactStartsBefore;
        $query = $db
            ->createQuery()
            ->select("t.id AS teacher_id,c.image")
            ->from("#__jlms_teachers AS t")
            ->innerJoin("#__contact_details AS c ON c.user_id=t.user_id")
            ->innerJoin("#__categories AS cat ON cat.id=c.catid")
            ->whereIn("t.id", $teacherIds)
            ->where("t.user_id>0")
            ->where("t.state=1")
            ->where("c.published=1")
            ->where("(c.publish_up IS NULL OR c.publish_up<=:contactStartsBefore)")
            ->bind(":contactStartsBefore", $contactStartsBefore)
            ->where("(c.publish_down IS NULL OR c.publish_down>=:contactEndsAfter)")
            ->bind(":contactEndsAfter", $contactEndsAfter)
            ->where("c.access IN (" . $levelList . ")")
            ->where("cat.published=1")
            ->where("cat.extension='com_contact'")
            ->where(
                "NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE " .
                    "ancestor.lft<=cat.lft AND ancestor.rgt>=cat.rgt AND ancestor.level>0 AND " .
                    "(ancestor.published<>1 OR ancestor.access NOT IN (" . $levelList . ")))",
            )
            ->where("(c.language='*' OR c.language=:contactLanguage)")
            ->bind(":contactLanguage", $language)
            ->where(
                "NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE " .
                    "ancestor.lft<=cat.lft AND ancestor.rgt>=cat.rgt AND ancestor.level>0 AND " .
                    "ancestor.language<>'*' AND ancestor.language<>:contactCategoryLanguage)",
            )
            ->bind(":contactCategoryLanguage", $language)
            ->order("t.id,c.id");

        $images = [];
        foreach ($db->setQuery($query, 0, 500)->loadObjectList() as $contact) {
            $teacherId = (int) $contact->teacher_id;
            if (isset($images[$teacherId]) || trim((string) $contact->image) === "") {
                continue;
            }
            try {
                $image = CourseArtwork::path((string) $contact->image);
                CourseArtwork::validateLocal($image);
                $images[$teacherId] = $image;
            } catch (\InvalidArgumentException $error) {
                // Ignore invalid or remote images and retain the JD Learn profile image fallback.
            }
        }

        return $images;
    }
}
