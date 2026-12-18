<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Service;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Menu\AbstractMenu;
use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\RouterViewConfiguration;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Component\Router\Rules\StandardRules;
use Joomla\CMS\Component\Router\Rules\NomenuRules;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

final class Router extends RouterView
{
    /** @var array<string, string> */
    private static array $aliasCache = [];

    public function __construct(SiteApplication $app, AbstractMenu $menu)
    {
        $courses = new RouterViewConfiguration('courses');
        $this->registerView($courses);
        $this->registerView(new RouterViewConfiguration('dashboard'));
        $this->registerView(new RouterViewConfiguration('mycourses'));
        $this->registerView(new RouterViewConfiguration('mycertificates'));
        $this->registerView(new RouterViewConfiguration('preferences'));
        $this->registerView(new RouterViewConfiguration('lessonpreview'));
        $categories = new RouterViewConfiguration('categories');
        $this->registerView($categories);
        $category = new RouterViewConfiguration('category');
        $category->setKey('id')->setParent($categories);
        $this->registerView($category);
        $course = new RouterViewConfiguration('course');
        $course->setKey('id')->setParent($courses);
        $this->registerView($course);
        $classroom = new RouterViewConfiguration('classroom');
        $classroom->setKey('id');
        $this->registerView($classroom);
        $teachers = new RouterViewConfiguration('teachers');
        $this->registerView($teachers);
        $teacher = new RouterViewConfiguration('teacher');
        $teacher->setKey('id');
        $this->registerView($teacher);
        $teacheredit = new RouterViewConfiguration('teacheredit');
        $teacheredit->setKey('id');
        $this->registerView($teacheredit);
        $coursemessage = new RouterViewConfiguration('coursemessage');
        $coursemessage->setKey('id');
        $this->registerView($coursemessage);
        $pathways = new RouterViewConfiguration('pathways');
        $this->registerView($pathways);
        $pathway = new RouterViewConfiguration('pathway');
        $pathway->setKey('id')->setParent($pathways);
        $this->registerView($pathway);
        $quiz = new RouterViewConfiguration('quiz');
        $quiz->setKey('id');
        $this->registerView($quiz);
        parent::__construct($app, $menu);
        $this->attachRule(new MenuRules($this));
        $this->attachRule(new StandardRules($this));
        $this->attachRule(new NomenuRules($this));
    }

    private const CATALOG_MENUS = ['courses', 'course', 'categories', 'category', 'pathways', 'pathway'];
    private const LEARNING_MENUS = [
        ...self::CATALOG_MENUS, 'dashboard', 'mycourses', 'quiz', 'classroom',
    ];
    private const PERSONAL_MENUS = ['dashboard', 'mycourses', 'mycertificates', 'preferences'];
    private const TEACHER_MENUS = ['teachers', 'teacher', 'teacheredit', 'courses', 'course'];
    private const CONTEXT_KEYS = [
        'classroom' => 'id',
        'quiz' => 'id',
        'lessonpreview' => null,
        'dashboard' => null,
        'mycourses' => null,
        'mycertificates' => null,
        'preferences' => null,
        'teacher' => 'id',
        'teacheredit' => 'id',
        'coursemessage' => 'id',
    ];

    /** Keep secondary views in the appropriate Joomla menu without treating enrollment IDs as course IDs. */
    public function preprocess($query)
    {
        $view = $query['view'] ?? '';
        $task = $query['task'] ?? '';
        $taskView = match ($task) {
            'enrollment.resume' => 'classroom',
            'teacher.edit', 'teacher.save', 'teacher.apply', 'teacher.cancel' => 'teacheredit',
            'mailconsent.request', 'mailconsent.revoke' => 'preferences',
            default => '',
        };
        // Some forms post the task in their body rather than in the action URL.
        $bare = !isset($query['view']) && !isset($query['task'])
            && !isset($query['format']) && !isset($query['id']);
        $courseContextMenu = $view === 'course' && $this->isCourseContextQuery($query);
        $courseMenuItem = isset($query['Itemid'])
            ? $this->menu->getItem((int) $query['Itemid'])
            : $this->menu->getActive();
        $courseMenuMismatch = $view === 'course'
            && is_object($courseMenuItem)
            && ($courseMenuItem->query['view'] ?? '') === 'course'
            && !$this->matchesMenuView($courseMenuItem, $query);
        if (
            $taskView === '' && !$bare && !array_key_exists($view, self::CONTEXT_KEYS)
            && !$courseContextMenu && !$courseMenuMismatch
        ) {
            return parent::preprocess($query);
        }

        $language = $this->menuLanguage($query['lang'] ?? '*');
        $target = $taskView !== '' ? $taskView : $view;
        $contextQuery = $query;
        if ($taskView !== '') {
            $contextQuery['view'] = $taskView;
        }
        $item = isset($query['Itemid'])
            ? $this->menu->getItem((int) $query['Itemid'])
            : null;

        // Start with a compatible explicit menu, or the current page as a fallback.
        if (!$this->isContextMenuForQuery($item, $language, $target, $contextQuery)) {
            unset($query['Itemid']);
            $item = $this->menu->getActive();
        }
        $origin = $this->isContextMenuForQuery($item, $language, $target, $contextQuery) ? $item : null;
        // Profile links prefer the matching teacher menu. My courses links from
        // certificates and preferences also prefer their dedicated view, without
        // changing how dashboard links retain their originating menu.
        $preferDedicatedMenu = ($target === 'teacher'
            || ($target === 'mycourses'
                && in_array($origin->query['view'] ?? '', ['mycertificates', 'preferences'], true)))
            && !$this->matchesMenuView($origin, $contextQuery);
        if ($origin !== null && !$preferDedicatedMenu) {
            $query['Itemid'] = (int) $origin->id;

            return $query;
        }

        // Teacher profiles have two native menu layouts with the same resource ID.
        // Match the dedicated view before falling back to the originating menu.
        if ($preferDedicatedMenu && $taskView === '') {
            $items = $this->menu->getItems(['component', 'language'], ['com_jlms', null]);
            foreach ([$language, '*'] as $candidateLanguage) {
                foreach ($items as $item) {
                    if (
                        $item->language === $candidateLanguage
                        && $this->isContextMenuForQuery($item, $language, $target, $contextQuery)
                        && $this->matchesMenuView($item, $contextQuery)
                    ) {
                        $query['Itemid'] = (int) $item->id;

                        return $query;
                    }
                }
            }
        }

        if ($origin !== null) {
            $query['Itemid'] = (int) $origin->id;

            return $query;
        }

        // Without an origin, prefer a dedicated menu matching the target,
        // including its resource ID where the view is keyed.
        if ($taskView === '' && !$bare) {
            $nativeQuery = $query;
            unset($nativeQuery['Itemid']);
            $nativeQuery['lang'] = $language;
            $native = parent::preprocess($nativeQuery);
            $nativeItem = isset($native['Itemid']) ? $this->menu->getItem((int) $native['Itemid']) : null;
            if (
                $this->isContextMenuForQuery($nativeItem, $language, $target, $contextQuery)
            ) {
                $query['Itemid'] = (int) $nativeItem->id;

                return $query;
            }
        }

        if (!$bare) {
            $catalogFallbacks = ['courses', 'categories', 'pathways', 'course', 'category', 'pathway'];
            $fallbacks = in_array($target, self::PERSONAL_MENUS, true)
                ? [...self::PERSONAL_MENUS, ...$catalogFallbacks, 'teachers', 'teacher']
                : (in_array($target, ['teacher', 'teacheredit'], true)
                    ? ['teachers', ...$catalogFallbacks, ...self::PERSONAL_MENUS, 'teacher']
                    : [...$catalogFallbacks, ...self::PERSONAL_MENUS, 'teachers', 'teacher']);
            // Joomla's native lookup is preferred. It can return no suitable
            // item when the site only has a single-course or taxonomy menu.
            $items = $this->menu->getItems(['component', 'language'], ['com_jlms', null]);
            foreach ($fallbacks as $fallback) {
                $candidate = parent::preprocess(['option' => 'com_jlms', 'view' => $fallback, 'lang' => $language]);
                $item = isset($candidate['Itemid']) ? $this->menu->getItem((int) $candidate['Itemid']) : null;
                if (
                    $this->isContextMenuForQuery($item, $language, $target, $contextQuery)
                    && $item->query['view'] === $fallback
                ) {
                    $query['Itemid'] = (int) $item->id;

                    return $query;
                }
                foreach ($items as $item) {
                    if (
                        $this->isContextMenuForQuery($item, $language, $target, $contextQuery)
                        && $item->query['view'] === $fallback
                    ) {
                        $query['Itemid'] = (int) $item->id;

                        return $query;
                    }
                }
            }
        }

        // MenuRules can select the default homepage in non-strict mode.
        // With no eligible JD Learn anchor, keep native menu-less routing
        // rather than explicitly assigning a foreign or inaccessible menu.
        $native = parent::preprocess($query);
        $nativeItem = isset($native['Itemid']) ? $this->menu->getItem((int) $native['Itemid']) : null;
        if (!$this->isContextMenuForQuery($nativeItem, $language, $target, $contextQuery)) {
            unset($native['Itemid']);
        }

        return $native;
    }

    public function build(&$query)
    {
        $view = $query['view'] ?? '';
        if ($view === 'course' && isset($query['Itemid'])) {
            $item = $this->menu->getItem((int) $query['Itemid']);
            $id = $this->segmentId($query['id'] ?? null);
            if (
                $id && $this->isCourseContextMenu($item, $this->menuLanguage($query['lang'] ?? '*'))
            ) {
                unset($query['view'], $query['id']);

                return ['course', (string) $id];
            }
        }
        if (array_key_exists($view, self::CONTEXT_KEYS) && isset($query['Itemid'])) {
            $item = $this->menu->getItem((int) $query['Itemid']);
            $key = self::CONTEXT_KEYS[$view];
            $id = $key === null ? null : $this->segmentId($query[$key] ?? null);
            if (
                ($key === null || $id)
                && $this->isContextMenu($item, $this->menuLanguage($query['lang'] ?? '*'), $view)
                && !$this->matchesMenuView($item, $query)
            ) {
                unset($query['view']);
                if ($key !== null) {
                    unset($query[$key]);

                    return [$view, (string) $id];
                }

                return [$view];
            }
        }

        return parent::build($query);
    }

    public function parse(&$segments)
    {
        $view = $segments[0] ?? '';
        $active = $this->menu->getActive();
        if (
            $view === 'course' && count($segments) === 2
            && $this->isCourseContextMenu($active, $this->menuLanguage('*'))
        ) {
            $id = $this->segmentId($segments[1]);
            if ($id) {
                $segments = [];

                return ['view' => 'course', 'id' => $id];
            }
        }
        if (
            array_key_exists($view, self::CONTEXT_KEYS)
            && $this->isContextMenu($active, $this->menuLanguage('*'), $view)
        ) {
            $key = self::CONTEXT_KEYS[$view];
            if ($key === null && count($segments) === 1) {
                $segments = [];

                return ['view' => $view];
            }
            if ($key !== null && count($segments) === 2) {
                $id = $this->segmentId($segments[1]);
                if ($id) {
                    $segments = [];

                    return ['view' => $view, $key => $id];
                }
            }
        }

        return parent::parse($segments);
    }

    /** Joomla can pass either a language tag or its short SEF code. */
    private function menuLanguage(string $language): string
    {
        if ($language === '*') {
            // Site routing is also used from CLI and administration when building emails.
            return $this->app->getLanguage()?->getTag() ?? '*';
        }
        if (str_contains($language, '-')) {
            return $language;
        }
        $languages = \Joomla\CMS\Language\LanguageHelper::getLanguages('sef');

        return $languages[$language]->lang_code ?? $language;
    }

    private function isCourseContextMenu($item, string $language): bool
    {
        return is_object($item)
            && in_array($item->query['view'] ?? '', ['categories', 'category', 'pathways', 'pathway',
                'teachers', 'teacher'], true)
            && $this->isContextMenu($item, $language, 'course');
    }

    private function isCourseContextQuery(array $query): bool
    {
        $item = isset($query['Itemid'])
            ? $this->menu->getItem((int) $query['Itemid'])
            : $this->menu->getActive();

        return $this->isCourseContextMenu($item, $this->menuLanguage($query['lang'] ?? '*'));
    }

    private function isContextMenuForQuery($item, string $language, string $view, array $query): bool
    {
        if (!$this->isContextMenu($item, $language, $view)) {
            return false;
        }
        if (($item->query['view'] ?? '') !== $view) {
            return true;
        }

        $query['view'] = $view;

        return $this->matchesMenuView($item, $query);
    }

    private function matchesMenuView($item, array $query): bool
    {
        $view = $query['view'] ?? '';
        if (!is_object($item) || ($item->query['view'] ?? '') !== $view) {
            return false;
        }
        if ($view === 'teacher' && ($item->query['layout'] ?? 'default') !== ($query['layout'] ?? 'default')) {
            return false;
        }
        $key = $view === 'course' ? 'id' : (self::CONTEXT_KEYS[$view] ?? null);

        return $key === null || (int) ($item->query[$key] ?? 0) === $this->segmentId($query[$key] ?? null);
    }

    private function isContextMenu($item, string $language, string $view): bool
    {
        // Secondary views may be reached from any registered JD Learn menu.
        // These are routing anchors, never authorization to access the target.
        $allowed = $view === 'course'
            ? array_merge(self::LEARNING_MENUS, ['teachers', 'teacher'])
            : array_merge(self::LEARNING_MENUS, self::PERSONAL_MENUS, self::TEACHER_MENUS);

        return is_object($item)
            && $item->component === 'com_jlms'
            && in_array($item->query['view'] ?? '', $allowed, true)
            && in_array((int) $item->access, $this->app->getIdentity()->getAuthorisedViewLevels(), true)
            && ($language === '*' || $item->language === '*' || $item->language === $language
                || !\Joomla\CMS\Language\Multilanguage::isEnabled());
    }

    public function getCoursemessageSegment($id, $query): array
    {
        return [(int) $id => (string) (int) $id];
    }

    public function getCoursemessageId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getTeachereditSegment($id, $query): array
    {
        return [(int) $id => (string) (int) $id];
    }
    public function getTeachereditId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getTeacherSegment($id, $query): array
    {
        return [(int) $id => (string) (int) $id];
    }
    public function getTeacherId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getCategorySegment($id, $query): array
    {
        return [(int) $id => $this->itemSegment('#__categories', (int) $id, true)];
    }
    public function getCategoryId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getPathwaySegment($id, $query): array
    {
        return [(int) $id => $this->itemSegment('#__jlms_pathways', (int) $id)];
    }
    public function getPathwayId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getQuizSegment($id, $query): array
    {
        return [(int)$id => (string)(int)$id];
    }
    public function getQuizId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getClassroomSegment($id, $query): array
    {
        return [(int) $id => (string) (int) $id];
    }

    public function getClassroomId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    public function getCourseSegment($id, $query): array
    {
        return [(int) $id => $this->itemSegment('#__jlms_courses', (int) $id)];
    }

    public function getCourseId($segment, $query): int
    {
        return $this->segmentId($segment);
    }

    private function itemSegment(string $table, int $id, bool $courseCategory = false): string
    {
        if ($id < 1) {
            return (string) $id;
        }
        $cacheKey = $table . ':' . $id;
        if (!array_key_exists($cacheKey, self::$aliasCache)) {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $query = $db->createQuery()->select($db->quoteName('alias'))->from($db->quoteName($table))
                ->where($db->quoteName('id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
            if ($courseCategory) {
                $extension = 'com_jlms.course';
                $query->where($db->quoteName('extension') . ' = :extension')->bind(':extension', $extension);
            }
            self::$aliasCache[$cacheKey] = (string) ($db->setQuery($query)->loadResult() ?: '');
        }

        $alias = self::$aliasCache[$cacheKey];
        return $alias === '' ? (string) $id : $id . ':' . $alias;
    }

    /**
     * Decode Joomla ID, ID:alias and legacy ID-alias segments without
     * overflow, empty aliases, repeated separators or injected path/query suffixes.
     */
    private function segmentId($segment): int
    {
        if (!is_string($segment) && !is_int($segment)) {
            return 0;
        }
        // Leading-zero legacy IDs are normalized; zero and values larger
        // than PHP_INT_MAX must never resolve to another resource.
        if (preg_match('/\A([0-9]+)(?:(?::|-)([^\x00-\x1F\x7F\/\?#:]+))?\z/uD', (string) $segment, $matches) !== 1) {
            return 0;
        }
        $digits = ltrim($matches[1], '0');
        if ($digits === '') {
            return 0;
        }
        $id = filter_var($digits, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? 0 : $id;
    }
}
