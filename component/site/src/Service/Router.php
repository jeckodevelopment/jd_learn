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

    /**
     * Keep learning navigation under its existing Joomla menu, even with strict routing.
     * Classroom IDs identify enrollments, not courses, so the classroom is not a
     * child keyed by the course ID in RouterView.
     */
    public function preprocess($query)
    {
        $classroom = ($query['view'] ?? '') === 'classroom';
        $quiz = ($query['view'] ?? '') === 'quiz';
        $resume = ($query['task'] ?? '') === 'enrollment.resume';
        // Start and complete forms post their task in the body, so their bare
        // component action must retain the same menu for the subsequent redirect.
        $bare = !isset($query['view']) && !isset($query['task'])
            && !isset($query['format']) && !isset($query['id']);
        if (!$classroom && !$quiz && !$resume && !$bare) {
            return parent::preprocess($query);
        }

        $language = $query['lang'] ?? '*';
        if ($language === '*') {
            $language = $this->app->getLanguage()->getTag();
        }
        $item = isset($query['Itemid'])
            ? $this->menu->getItem((int) $query['Itemid'])
            : $this->menu->getActive();
        if ($this->isLearningMenu($item, $language)) {
            $query['Itemid'] = (int) $item->id;

            return $query;
        }

        if ($classroom || $quiz || $resume) {
            // Without a suitable originating menu, ask Joomla for the catalog
            // of the requested language instead of using the site's home menu.
            $catalog = ['option' => 'com_jlms', 'view' => 'courses', 'lang' => $language];
            $catalog = parent::preprocess($catalog);
            $item = isset($catalog['Itemid']) ? $this->menu->getItem((int) $catalog['Itemid']) : null;
            if ($this->isLearningMenu($item, $language) && $item->query['view'] === 'courses') {
                $query['Itemid'] = (int) $item->id;

                return $query;
            }
        }

        return parent::preprocess($query);
    }

    public function build(&$query)
    {
        if (($query['view'] ?? '') === 'classroom' && isset($query['Itemid'], $query['id'])) {
            $item = $this->menu->getItem((int) $query['Itemid']);
            $id = $this->segmentId($query['id']);
            if ($id && $this->isLearningMenu($item, $query['lang'] ?? '*')) {
                unset($query['view'], $query['id']);

                return ['classroom', (string) $id];
            }
        }

        return parent::build($query);
    }

    public function parse(&$segments)
    {
        $active = $this->menu->getActive();
        if (
            $this->isLearningMenu($active, $this->app->getLanguage()->getTag())
            && count($segments) === 2 && $segments[0] === 'classroom'
        ) {
            $id = $this->segmentId($segments[1]);
            if ($id) {
                $segments = [];

                return ['view' => 'classroom', 'id' => $id];
            }
        }

        return parent::parse($segments);
    }

    private function isLearningMenu($item, string $language): bool
    {
        return is_object($item)
            && $item->component === 'com_jlms'
            && in_array($item->query['view'] ?? '', ['courses', 'course', 'dashboard', 'mycourses', 'quiz'], true)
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
