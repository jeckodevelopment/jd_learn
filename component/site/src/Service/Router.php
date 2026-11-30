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

    // Views without their own menu type use the context of their functional section.
    private const CONTEXT_KEYS = ['classroom' => 'id', 'quiz' => 'id', 'lessonpreview' => 'course_id'];
    private const PERSONAL_VIEWS = ['dashboard', 'mycourses', 'mycertificates', 'preferences'];

    /**
     * Preserve the native menu for learning detail views and personal navigation.
     * Classroom and quiz IDs identify enrollments, not course menu record IDs.
     */
    public function preprocess($query)
    {
        $view = $query['view'] ?? '';
        $detail = isset(self::CONTEXT_KEYS[$view]);
        $personal = in_array($view, self::PERSONAL_VIEWS, true);
        $resume = ($query['task'] ?? '') === 'enrollment.resume';
        // Start and complete forms post their task in the body.
        $bare = !isset($query['view']) && !isset($query['task'])
            && !isset($query['format']) && !isset($query['id']);
        if (!$detail && !$personal && !$resume && !$bare) {
            return parent::preprocess($query);
        }

        $language = $this->menuLanguage($query['lang'] ?? '*');
        $item = isset($query['Itemid'])
            ? $this->menu->getItem((int) $query['Itemid'])
            : $this->menu->getActive();

        if ($personal) {
            // Keep Joomla's dedicated menu selection when one exists. Only use
            // another personal menu when the target has no matching menu.
            $nativeQuery = $query;
            if (!isset($query['Itemid'])) {
                $nativeQuery['lang'] = $language;
            }
            $native = parent::preprocess($nativeQuery);
            $nativeItem = isset($native['Itemid']) ? $this->menu->getItem((int) $native['Itemid']) : null;
            if (
                $this->isContextMenu($nativeItem, $language, $view)
                && ($nativeItem->query['view'] ?? '') === $view
            ) {
                $query['Itemid'] = (int) $nativeItem->id;

                return $query;
            }
            if ($this->isContextMenu($item, $language, $view)) {
                $query['Itemid'] = (int) $item->id;

                return $query;
            }

            return parent::preprocess($query);
        }

        if ($this->isContextMenu($item, $language, $view)) {
            $query['Itemid'] = (int) $item->id;

            return $query;
        }

        if ($detail || $resume) {
            // Without a compatible origin, prefer the existing catalog menu
            // in the requested language rather than the site's home menu.
            $catalog = parent::preprocess(['option' => 'com_jlms', 'view' => 'courses', 'lang' => $language]);
            $item = isset($catalog['Itemid']) ? $this->menu->getItem((int) $catalog['Itemid']) : null;
            if ($this->isContextMenu($item, $language, $view) && $item->query['view'] === 'courses') {
                $query['Itemid'] = (int) $item->id;

                return $query;
            }
        }

        return parent::preprocess($query);
    }

    public function build(&$query)
    {
        $view = $query['view'] ?? '';
        $item = isset($query['Itemid']) ? $this->menu->getItem((int) $query['Itemid']) : null;
        if ($this->isContextMenu($item, $this->menuLanguage($query['lang'] ?? '*'), $view)) {
            $key = self::CONTEXT_KEYS[$view] ?? null;
            if ($key !== null && isset($query[$key])) {
                $id = $this->segmentId($query[$key]);
                if ($id) {
                    unset($query['view'], $query[$key]);

                    return [$view, (string) $id];
                }
            }
            if (in_array($view, self::PERSONAL_VIEWS, true) && $item->query['view'] !== $view) {
                unset($query['view']);

                return [$view];
            }
        }

        return parent::build($query);
    }

    public function parse(&$segments)
    {
        $active = $this->menu->getActive();
        $view = $segments[0] ?? '';
        if ($this->isContextMenu($active, $this->app->getLanguage()->getTag(), $view)) {
            $key = self::CONTEXT_KEYS[$view] ?? null;
            if ($key !== null && count($segments) === 2) {
                $id = $this->segmentId($segments[1]);
                if ($id) {
                    $segments = [];

                    return ['view' => $view, $key => $id];
                }
            }
            if (count($segments) === 1 && in_array($view, self::PERSONAL_VIEWS, true)) {
                $segments = [];

                return ['view' => $view];
            }
        }

        return parent::parse($segments);
    }

    private function menuLanguage(string $language): string
    {
        if ($language === '*') {
            return $this->app->getLanguage()->getTag();
        }
        // Joomla may supply a language tag or its short SEF code.
        $languages = \Joomla\CMS\Language\LanguageHelper::getLanguages('sef');

        return $languages[$language]->lang_code ?? $language;
    }

    private function isContextMenu($item, string $language, string $view): bool
    {
        $catalogViews = ['courses', 'course', 'categories', 'category'];
        $allowed = match (true) {
            $view === 'lessonpreview' => $catalogViews,
            in_array($view, self::PERSONAL_VIEWS, true) => self::PERSONAL_VIEWS,
            default => array_merge($catalogViews, self::PERSONAL_VIEWS, ['quiz']),
        };

        return is_object($item)
            && $item->component === 'com_jlms'
            && in_array($item->query['view'] ?? '', $allowed, true)
            && in_array((int) $item->access, $this->app->getIdentity()->getAuthorisedViewLevels(), true)
            && ($language === '*' || $item->language === '*' || $item->language === $language
                || !\Joomla\CMS\Language\Multilanguage::isEnabled());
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
