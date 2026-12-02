<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;
use Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess;

final class TeachersModel extends PaginatedListModel
{
    private const FILTERS = ['search', 'published', 'category_id', 'access', 'language', 'created_by'];
    private const ORDERS = [
        'a.id', 'a.title', 'a.state', 'a.created_by', 'a.language', 'a.modified_at', 'course_count',
        'category_title', 'access_title',
    ];

    public function __construct($config = [], $factory = null)
    {
        $config['filter_fields'] = array_merge(self::FILTERS, self::ORDERS);
        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.title', $direction = 'ASC')
    {
        $input = Factory::getApplication()->getInput();
        if ($input->get('filter', null, 'array') !== null) {
            $filters = array_intersect_key($input->get('filter', [], 'array'), array_flip(self::FILTERS));
            foreach ($filters as &$value) {
                if (!is_scalar($value)) {
                    $value = '_invalid_';
                }
            }
            unset($value);
            $input->set('filter', $filters);
        }
        if ($input->get('list', null, 'array') !== null) {
            $list = array_intersect_key($input->get('list', [], 'array'), array_flip(['fullordering', 'ordering',
            'direction', 'limit']));
            foreach ($list as $key => &$value) {
                if (!is_scalar($value)) {
                    $value = $key === 'limit' ? 20 : '';
                }
            }
            unset($value);
            $input->set('list', $list);
        }
        foreach (self::FILTERS as $name) {
            $this->getUserStateFromRequest($this->context . '.filter.' . $name, 'filter_' . $name, '', 'string');
        }
        parent::populateState($ordering, $direction);
        $limit = (int) $this->state->get('list.limit', 20);
        $this->setState('list.limit', $limit === 0 ? 100 : max(1, min(100, $limit)));
        $this->setState('list.start', max(0, (int) $this->state->get('list.start', 0)));
    }

    protected function getStoreId($id = '')
    {
        $filters = array_map(fn (string $name): mixed => $this->getState('filter.' . $name), self::FILTERS);

        return parent::getStoreId($id . ':' . (int) $this->getCurrentUser()->id . ':'
            . hash('sha256', serialize($filters)));
    }

    protected function getListQuery()
    {
        $fresh = new \Joomla\CMS\User\User((int) $this->getCurrentUser()->id);
        $fresh->clearAccessRights();
        $this->setCurrentUser($fresh);
        if (!$fresh->id || $fresh->block || !$fresh->authorise('core.manage', 'com_jlms')) {
            throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
        }
        $db = $this->getDatabase();
        $courseIds = array_map('intval', CourseEditorAccess::editableIds($db, $fresh));
        $courseCounts = $db->createQuery()->select('teacher_id, COUNT(DISTINCT course_id) AS course_count')
            ->from('#__jlms_course_teachers');
        if ($courseIds) {
            $courseCounts->where('course_id IN (' . implode(',', $courseIds) . ')');
        } else {
            $courseCounts->where('1=0');
        }
        $courseCounts->group('teacher_id');
        $query = $db->createQuery()->select(('a.id, a.title, a.state, a.revision, a.created_by, a.modified_at, '
            . 'a.language, a.catid, a.access, cat.title AS category_title, vl.title AS access_title, '
            . 'author.name AS author_name, lang.title AS '
            . 'language_title, COALESCE(teacher_courses.course_count, 0) AS course_count'))
            ->from($db->quoteName('#__jlms_teachers', 'a'))
            ->leftJoin("#__categories AS cat ON cat.id = a.catid AND cat.extension = 'com_jlms.teacher'")
            ->leftJoin('#__viewlevels AS vl ON vl.id = a.access')
            ->leftJoin($db->quoteName('#__users', 'author') . ' ON author.id = a.created_by')
            ->leftJoin($db->quoteName('#__languages', 'lang') . ' ON lang.lang_code = a.language')
            ->leftJoin('(' . (string) $courseCounts . ') AS teacher_courses ON teacher_courses.teacher_id = a.id');
        if (!$fresh->authorise('jlms.teachers.manage', 'com_jlms')) {
            $actorId = (int) $fresh->id;
            $query->where('(a.created_by = :actor OR a.user_id = :linked)')
                ->bind(':actor', $actorId, ParameterType::INTEGER)->bind(':linked', $actorId, ParameterType::INTEGER);
        }
        foreach (self::FILTERS as $name) {
            $raw = $this->getState('filter.' . $name, '');
            if ($raw !== null && !is_scalar($raw)) {
                $query->where('1=0');
                continue;
            }
            $value = trim((string) $raw);
            if ($value === '') {
                if ($name === 'published') {
                    $query->where('a.state <> -2');
                }
                continue;
            }
            if ($name === 'search') {
                if (preg_match('//u', $value) !== 1 || mb_strlen($value) > 200) {
                    $query->where('1=0');
                    continue;
                }
                if (preg_match('/^id:([1-9][0-9]{0,9})$/iD', $value, $match)) {
                    $searchId = (int) $match[1];
                    $query->where('a.id = :search_id')->bind(':search_id', $searchId, ParameterType::INTEGER);
                } else {
                    $search = '%' . strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
                    $query->where("(a.title LIKE :title ESCAPE '!' OR a.alias LIKE :alias ESCAPE '!')")
                        ->bind(':title', $search)->bind(':alias', $search);
                }
            } elseif ($name === 'category_id') {
                if (!preg_match('/^[1-9][0-9]{0,9}$/D', $value)) {
                    $query->where('1=0');
                    continue;
                }
                $categoryId = (int) $value;
                $query->innerJoin(
                    "#__categories AS selected_category ON selected_category.id = :category_id"
                    . " AND selected_category.extension = 'com_jlms.teacher'"
                )->where('cat.lft >= selected_category.lft AND cat.rgt <= selected_category.rgt')
                    ->bind(':category_id', $categoryId, ParameterType::INTEGER);
            } elseif ($name === 'access') {
                if (!preg_match('/^[1-9][0-9]{0,9}$/D', $value)) {
                    $query->where('1=0');
                    continue;
                }
                $accessId = (int) $value;
                $query->where('a.access = :access_id')->bind(':access_id', $accessId, ParameterType::INTEGER);
            } elseif ($name === 'created_by') {
                if (!preg_match('/^[1-9][0-9]{0,9}$/D', $value)) {
                    $query->where('1=0');
                    continue;
                }
                $authorId = (int) $value;
                $query->where('a.created_by = :created_by')->bind(':created_by', $authorId, ParameterType::INTEGER);
            } elseif ($name === 'published') {
                if (!in_array($value, ['-2', '0', '1'], true)) {
                    $query->where('1=0');
                    continue;
                }
                $state = (int) $value;
                $query->where('a.state = :state')->bind(':state', $state, ParameterType::INTEGER);
            } else {
                if ($value !== '*' && !preg_match('/^[a-zA-Z]{2,3}(?:-[a-zA-Z0-9]{2,8}){1,2}$/D', $value)) {
                    $query->where('1=0');
                    continue;
                }
                $language = $value;
                $query->where('a.language = :language')->bind(':language', $language);
            }
        }
        $order = $this->getState('list.ordering', 'a.title');
        $direction = strtoupper((string) $this->getState('list.direction', 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
        if (!in_array($order, self::ORDERS, true)) {
            $order = 'a.title';
        }
        return $query->order($db->quoteName($order) . ' ' . $direction . ', a.id ASC');
    }
}
