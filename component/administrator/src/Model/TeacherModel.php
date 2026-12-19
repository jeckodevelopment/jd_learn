<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\User\User;
use Joomla\Database\ParameterType;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;

class TeacherModel extends AdminModel implements \Joomla\CMS\Versioning\VersionableModelInterface
{
    use \Joomla\CMS\Versioning\VersionableModelTrait {
        saveHistory as private persistHistory;
    }

    public function saveHistory(array $data, string $context)
    {
        // Save one authoritative snapshot after Joomla has persisted native tags.
        return true;
    }

    protected function versionHistoryEnabled(string $context): bool
    {
        return (bool) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')->get('save_history', 1);
    }

    public $typeAlias = 'com_jlms.teacher';
    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            'com_jlms.teacher',
            JPATH_ADMINISTRATOR . '/components/com_jlms/forms/teacher.xml',
            ['control' => 'jform', 'load_data' => $loadData]
        );
        if ($form && !$this->getCurrentUser()->authorise('jlms.teachers.manage', 'com_jlms')) {
            foreach (['user_id', 'state', 'access', 'language', 'tags'] as $field) {
                $form->setFieldAttribute($field, 'disabled', 'true');
                $form->setFieldAttribute($field, 'required', 'false');
                $form->setFieldAttribute($field, 'filter', 'unset');
            }
        }
        return $form;
    }
    protected function loadFormData()
    {
        return Factory::getApplication()->getUserState('com_jlms.edit.teacher.data', []) ?: $this->getItem();
    }
    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item && !empty($item->id)) {
            // Populate the native Joomla tag selector for saved teachers.
            $item->tags = new \Joomla\CMS\Helper\TagsHelper();
            $item->tags->getTagIds((int) $item->id, $this->typeAlias);
            foreach (json_decode($item->params_json, true, 16, JSON_THROW_ON_ERROR) as $key => $value) {
                if (in_array($key, ['image_alt', 'image_decorative', 'website'], true)) {
                    $item->$key = $value;
                }
            }
        }
        return $item;
    }
    public function save($input)
    {
        // Joomla's tag persistence runs via the native behaviour subscriber.
        // Load it before AdminModel creates the Table, also in non-web tasks.
        \Joomla\CMS\Plugin\PluginHelper::importPlugin('behaviour', 'taggable');
        $db = $this->getDatabase();
        $db->transactionStart();
        try {
            $db->setQuery("SELECT id FROM #__assets WHERE name='com_jlms' FOR UPDATE")->loadResult() ?
                : throw new \DomainException('JERROR_ALERTNOAUTHOR');
            $actor = new User((int) $this->getCurrentUser()->id);
            $actor->clearAccessRights();
            $this->setCurrentUser($actor);
            if ($actor->guest || $actor->block) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            $allowed = [
                'id',
                'revision',
                'title',
                'alias',
                'catid',
                'bio',
                'image',
                'image_alt',
                'image_decorative',
                'website',
                'language',
                'access',
                'state',
                'user_id',
                'com_fields',
                'tags',
                'version_note'
            ];
            $data = array_intersect_key($input, array_flip($allowed));
            foreach (['id','revision','catid','access','state'] as $key) {
                if (
                    array_key_exists($key, $data) && ((!is_int($data[$key]) && !is_string($data[$key]))
                    || !preg_match(
                        $key === 'state' ? '/^(?:-2|[0-9]{1,10})$/D' : '/^[0-9]{1,10}$/D',
                        (string) $data[$key]
                    ))
                ) {
                    throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
                }
            }
            if (isset($data['state']) && !in_array((string) $data['state'], ['-2','0','1'], true)) {
                throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
            }
            $id = (int) ($data['id'] ?? 0);
            $record = null;
            if ($id) {
                $q = $db->createQuery()
                    ->select('*')
                    ->from('#__jlms_teachers')
                    ->where('id=:id')
                    ->bind(':id', $id, ParameterType::INTEGER);
                $q->setQuery((string) $q . ' FOR UPDATE');
                $record = $db->setQuery($q)->loadObject();
                if (!$record) {
                    throw new \DomainException('JERROR_LAYOUT_PAGE_NOT_FOUND');
                }
                $scope = 'com_jlms.teacher.' . $id;
                if (
                    !\Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $record)
                    || ($record->checked_out && (int) $record->checked_out !== (int) $actor->id)
                ) {
                    throw new \DomainException('JERROR_ALERTNOAUTHOR');
                }
                if ((int) ($data['revision'] ?? 0) !== (int) $record->revision) {
                    throw new \DomainException('COM_JLMS_TEACHER_REVISION_CONFLICT');
                }
            } else {
                if (!$actor->authorise('jlms.teachers.manage', 'com_jlms')) {
                    throw new \DomainException('JERROR_ALERTNOAUTHOR');
                }
                $query = $db->createQuery()
                    ->select('id')
                    ->from('#__categories')
                    ->where("extension='com_jlms.teacher' AND alias='jd-learn-teachers'");
                // The editor omits the technical category. Preserve the native
                // default for ordinary creation and validate legacy internal callers.
                if (!isset($data['catid']) || $data['catid'] === '' || (string) $data['catid'] === '0') {
                    $data['catid'] = (int) $db->setQuery($query)->loadResult();
                }
                $scope = 'com_jlms';
            }
            if (!$actor->authorise('jlms.teachers.manage', 'com_jlms')) {
                foreach (['user_id', 'catid', 'state', 'access', 'language', 'tags'] as $protected) {
                    unset($data[$protected]);
                }
            }
            $catid = (int) ($data['catid'] ?? $record->catid ?? 0);
            if (
                (!$id || $catid !== (int) $record->catid) && !$actor->authorise(
                    'core.create',
                    'com_jlms.teacher.category.' . $catid
                )
            ) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            if ($record && (int) $record->state === -2 && isset($data['state']) && (int) $data['state'] === 1) {
                throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
            }
            if (
                array_key_exists('state', $data) && (int) $data['state'] !== (int) ($record->state ?? 0)
                && !$actor->authorise('core.edit.state', $scope)
            ) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            foreach (['title', 'alias', 'bio', 'image', 'image_alt', 'website', 'language'] as $key) {
                if (isset($data[$key]) && (!is_string($data[$key]) || preg_match('//u', $data[$key]) !== 1)) {
                    throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
                }
            }
            $params = $record ? json_decode($record->params_json, true, 16, JSON_THROW_ON_ERROR) : [];
            foreach (['image_alt', 'image_decorative', 'website'] as $key) {
                if (array_key_exists($key, $data)) {
                    $params[$key] = $data[$key];
                    unset($data[$key]);
                }
            }
            $decorative = $params['image_decorative'] ?? '0';
            if (!in_array($decorative, ['0', '1', 0, 1, true, false], true)) {
                throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
            }
            $params['image_decorative'] = in_array($decorative, ['1', 1, true], true);
            $params['image_alt'] = trim($params['image_alt'] ?? '');
            if (mb_strlen($params['image_alt']) > 500) {
                throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
            }
            $image = CourseArtwork::path($data['image'] ?? (string) ($record->image ?? ''));
            CourseArtwork::validateLocal($image);
            $data['image'] = $image;
            if ($image !== '' && !$params['image_decorative'] && $params['image_alt'] === '') {
                throw new \InvalidArgumentException('COM_JLMS_COURSE_IMAGE_ALT_REQUIRED');
            }
            if ($params['image_decorative']) {
                $params['image_alt'] = '';
            }
            $website = TeacherProfiles::website($params['website'] ?? '');
            if ($website === null) {
                throw new \InvalidArgumentException('COM_JLMS_TEACHER_WEBSITE_INVALID');
            }
            $params['website'] = $website;
            $data['params_json'] = json_encode($params, JSON_THROW_ON_ERROR);
            if (array_key_exists('user_id', $data)) {
                if (
                    $data['user_id'] === '' || $data['user_id'] === null || $data['user_id'] === '0'
                    || $data['user_id'] === 0
                ) {
                    $data['user_id'] = null;
                } else {
                    if (
                        (!is_int($data['user_id']) && !is_string($data['user_id']))
                        || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $data['user_id'])
                    ) {
                        throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
                    }
                    $user = new User((int) $data['user_id']);
                    if (!$user->id) {
                        throw new \InvalidArgumentException('COM_JLMS_TEACHER_INVALID');
                    }
                    $data['user_id'] = (int) $user->id;
                }
            }
            if (array_key_exists('bio', $data)) {
                $data['bio'] = \Jlms\Component\Jlms\Administrator\Application\CoursePresentation::html(
                    \Joomla\CMS\Component\ComponentHelper::filterText($data['bio'])
                );
            }
            if (array_key_exists('com_fields', $data)) {
                $subject = (object) [
                    'id' => $id,
                    'catid' => (int) ($data['catid'] ?? $record->catid ?? 0),
                    'language' => (string) ($data['language'] ?? $record->language ?? '*'),
                ];
                $data['com_fields'] =
                    \Jlms\Component\Jlms\Administrator\Application\EditorialFieldValidation::submitted(
                        $this->typeAlias,
                        $subject,
                        $actor,
                        $data['com_fields']
                    );
            }
            // Joomla's tag subscriber expects the complete association list on save.
            // If this form did not submit tags, carry forward only the stored IDs.
            if ($record && !array_key_exists('tags', $data)) {
                $tags = new \Joomla\CMS\Helper\TagsHelper();
                $current = (string) $tags->getTagIds($id, $this->typeAlias);
                $data['tags'] = $current === '' ? [] : array_map('intval', explode(',', $current));
            }
            unset($data['revision']);
            if (!parent::save($data)) {
                throw new \RuntimeException('COM_JLMS_SAVE_FAILED');
            }
            $teacherId = (int) $this->getState('teacher.id');
            if ($teacherId < 1) {
                throw new \RuntimeException('COM_JLMS_SAVE_FAILED');
            }
            $history = $data;
            $history['id'] = $teacherId;
            $history['com_fields'] =
                \Jlms\Component\Jlms\Administrator\Application\EditorialFieldHistory::snapshot(
                    $db,
                    $this->typeAlias,
                    $teacherId,
                    $actor
                );
            $history['tags'] = array_map(
                'intval',
                $db->setQuery($db->createQuery()->select('tag_id')->from('#__contentitem_tag_map')
                    ->where('type_alias = ' . $db->quote($this->typeAlias))
                    ->where('content_item_id = ' . $teacherId)->order('tag_id'))->loadColumn()
            );
            $history['version_note'] = is_string($inputNote = $input['version_note'] ?? '')
                ? strip_tags($inputNote) : '';
            $this->setState('teacher.id', $teacherId);
            $this->persistHistory($history, $this->typeAlias);
            $db->transactionCommit();
            return true;
        } catch (\Throwable $error) {
            $db->transactionRollback();
            $known = [
                'JERROR_ALERTNOAUTHOR',
                'JERROR_LAYOUT_PAGE_NOT_FOUND',
                'COM_JLMS_TEACHER_REVISION_CONFLICT',
                'COM_JLMS_TEACHER_INVALID',
                'COM_JLMS_TEACHER_WEBSITE_INVALID',
                'COM_JLMS_COURSE_IMAGE_INVALID',
                'COM_JLMS_COURSE_IMAGE_ALT_REQUIRED',
                'COM_JLMS_INVALID_INPUT'
            ];
            $this->setError(Text::_(in_array($error->getMessage(), $known, true) ? $error->getMessage() :
                 'COM_JLMS_SAVE_FAILED'));
            return false;
        }
    }
    /** Resolve only history entries for this exact teacher and content type. */
    public function getItemIdFromHistory($historyId)
    {
        $history = $this->getHistoryTable($historyId);
        if (!$history) {
            return false;
        }
        $data = json_decode($history->version_data, true, 64);
        $id = (int) ($data['id'] ?? 0);
        return $id > 0 && $history->item_id === $this->typeAlias . '.' . $id ? $id : false;
    }

    public function loadHistory(int $historyId)
    {
        $history = $this->getHistoryTable($historyId);
        if (!$history) {
            return false;
        }
        $data = json_decode($history->version_data, true, 64, JSON_THROW_ON_ERROR);
        $id = (int) ($data['id'] ?? 0);
        if (!$id || $history->item_id !== $this->typeAlias . '.' . $id) {
            return false;
        }
        $current = $this->getItem($id);
        if (!$current) {
            return false;
        }
        $data['revision'] = (int) $current->revision;
        $data = array_replace($data, array_intersect_key(json_decode($data['params_json'] ?? '{}', true), array_flip([
            'website',
            'image_alt',
            'image_decorative'
        ])));
        return $this->save($data);
    }

    /** Atomic and authorization-checked bulk teacher lifecycle transitions. */
    public function changeStates(array $ids, int $target): bool
    {
        if (
            !in_array($target, [-2, 0, 1], true) || count($ids) < 1 || count($ids) > 100
            || count(array_unique($ids)) !== count($ids)
            || count(array_filter($ids, static fn ($id): bool => !is_int($id) || $id < 1))
        ) {
            $this->setError(Text::_('COM_JLMS_TEACHER_INVALID'));
            return false;
        }
        $actor = new User((int) $this->getCurrentUser()->id);
        $actor->clearAccessRights();
        if (
            !$actor->id || $actor->block || !$actor->authorise('core.manage', 'com_jlms')
            || !$actor->authorise('jlms.teachers.manage', 'com_jlms')
        ) {
            $this->setError(Text::_('JERROR_ALERTNOAUTHOR'));
            return false;
        }
        $db = $this->getDatabase();
        $started = false;
        try {
            sort($ids, SORT_NUMERIC);
            $db->transactionStart();
            $started = true;
            foreach ($ids as $id) {
                $query = $db->createQuery()
                    ->select('id, state, revision, checked_out, created_by, user_id')
                    ->from('#__jlms_teachers')
                    ->where('id = :id')->bind(':id', $id, ParameterType::INTEGER);
                $query->setQuery((string) $query . ' FOR UPDATE');
                $record = $db->setQuery($query)->loadObject()
                    ?: throw new \DomainException('JERROR_LAYOUT_PAGE_NOT_FOUND');
                if (
                    !\Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $record)
                    || !$actor->authorise('core.edit.state', 'com_jlms.teacher.' . $id)
                    || ((int) $record->checked_out > 0 && (int) $record->checked_out !== (int) $actor->id)
                ) {
                    throw new \DomainException('JERROR_ALERTNOAUTHOR');
                }
                if ((int) $record->state === -2 && $target === 1) {
                    throw new \DomainException('COM_JLMS_TEACHER_INVALID');
                }
                if ((int) $record->state === $target) {
                    continue;
                }
                $update = (object)[
                    'id' => $id, 'state' => $target,
                    'revision' => (int) $record->revision + 1,
                    'modified_at' => Factory::getDate()->toSql(),
                    'modified_by' => (int) $actor->id,
                ];
                $db->updateObject('#__jlms_teachers', $update, 'id');
            }
            $db->transactionCommit();
            return true;
        } catch (\Throwable $error) {
            if ($started) {
                $db->transactionRollback();
            }
            $known = ['JERROR_ALERTNOAUTHOR', 'JERROR_LAYOUT_PAGE_NOT_FOUND', 'COM_JLMS_TEACHER_INVALID'];
            $this->setError(Text::_(in_array($error->getMessage(), $known, true)
                ? $error->getMessage() : 'COM_JLMS_SAVE_FAILED'));
            return false;
        }
    }

    /**
     * Permanently delete only an unreferenced, already trashed teacher profile.
     * Never touch the linked native Joomla account or course/version records.
     */
    public function purgeUnreferenced(int $id): bool
    {
        if ($id < 1) {
            $this->setError(Text::_('COM_JLMS_TEACHER_INVALID'));
            return false;
        }
        $actor = new User((int) $this->getCurrentUser()->id);
        $actor->clearAccessRights();
        if (
            !$actor->id || $actor->block
            || !$actor->authorise('core.manage', 'com_jlms')
            || !$actor->authorise('jlms.teachers.manage', 'com_jlms')
            || !$actor->authorise('core.delete', 'com_jlms.teacher.' . $id)
        ) {
            $this->setError(Text::_('JERROR_ALERTNOAUTHOR'));
            return false;
        }
        $db = $this->getDatabase();
        $started = false;
        try {
            $db->transactionStart();
            $started = true;
            $query = $db->createQuery()->select('id, state, checked_out, user_id')->from('#__jlms_teachers')
                ->where('id = :id')->bind(':id', $id, ParameterType::INTEGER);
            $query->setQuery((string) $query . ' FOR UPDATE');
            $record = $db->setQuery($query)->loadObject()
                ?: throw new \DomainException('JERROR_LAYOUT_PAGE_NOT_FOUND');
            if ((int) $record->state !== -2) {
                throw new \DomainException('COM_JLMS_TEACHER_INVALID');
            }
            if ((int) $record->checked_out > 0 && (int) $record->checked_out !== (int) $actor->id) {
                throw new \DomainException('JERROR_ALERTNOAUTHOR');
            }
            // An associated Joomla identity is a live ownership/reference edge,
            // including disabled accounts. Unlink explicitly before purging a profile.
            // This operation never changes or deletes the native account.
            if ((int) $record->user_id > 0) {
                throw new \DomainException('COM_JLMS_TEACHER_LINKED_ACCOUNT');
            }
            $related = $db->createQuery()->select('COUNT(*)')->from('#__jlms_course_teachers')
                ->where('teacher_id = :teacher')->bind(':teacher', $id, ParameterType::INTEGER);
            if ((int) $db->setQuery($related)->loadResult() > 0) {
                throw new \DomainException('COM_JLMS_TEACHER_DEPENDENCIES');
            }
            // Frozen course presentation versions retain the original teacher
            // object independently of today's course-to-teacher assignments.
            // JSON_CONTAINS finds the teacher ID inside the snapshot teacher array
            // (rather than matching an unrelated numeric ID elsewhere in the JSON).
            $needle = json_encode(['id' => $id], JSON_THROW_ON_ERROR);
            $versions = $db->createQuery()->select('COUNT(*)')->from('#__jlms_course_versions')
                ->where("JSON_CONTAINS(presentation_json, :needle, '$.teachers') = 1")
                ->bind(':needle', $needle);
            if ((int) $db->setQuery($versions)->loadResult() > 0) {
                throw new \DomainException('COM_JLMS_TEACHER_DEPENDENCIES');
            }
            // Joomla multilingual links are external to the component's FK graph.
            $context = $this->typeAlias;
            $associations = $db->createQuery()->select('COUNT(*)')->from('#__associations')
                ->where('id = :id')->where('context = :context')
                ->bind(':id', $id, ParameterType::INTEGER)->bind(':context', $context);
            if ((int) $db->setQuery($associations)->loadResult() > 0) {
                throw new \DomainException('COM_JLMS_TEACHER_DEPENDENCIES');
            }
            // Protect declared foreign-key references, even ON DELETE CASCADE.
            // Unknown SQL metadata errors fail closed through the transaction.
            $physicalTeacherTable = $db->getPrefix() . 'jlms_teachers';
            $referencedColumn = 'id';
            $foreignKeys = $db->createQuery()
                ->select([$db->quoteName('TABLE_NAME'), $db->quoteName('COLUMN_NAME')])
                ->from('information_schema.KEY_COLUMN_USAGE')
                ->where('REFERENCED_TABLE_SCHEMA = DATABASE()')
                ->where('REFERENCED_TABLE_NAME = :teacherTable')
                ->where('REFERENCED_COLUMN_NAME = :teacherColumn')
                ->bind(':teacherTable', $physicalTeacherTable)
                ->bind(':teacherColumn', $referencedColumn);
            foreach ($db->setQuery($foreignKeys)->loadAssocList() as $reference) {
                $tableName = (string) $reference['TABLE_NAME'];
                $columnName = (string) $reference['COLUMN_NAME'];
                if (
                    !preg_match('/^[A-Za-z0-9_]+$/D', $tableName)
                    || !preg_match('/^[A-Za-z0-9_]+$/D', $columnName)
                ) {
                    throw new \DomainException('COM_JLMS_TEACHER_DEPENDENCIES');
                }
                $query = $db->createQuery()->select('COUNT(*)')
                    ->from($db->quoteName($tableName))
                    ->where($db->quoteName($columnName) . ' = :teacherId')
                    ->bind(':teacherId', $id, ParameterType::INTEGER);
                if ((int) $db->setQuery($query)->loadResult() > 0) {
                    throw new \DomainException('COM_JLMS_TEACHER_DEPENDENCIES');
                }
            }
            $table = $this->getTable('Teacher');
            if (!$table->load($id) || !$table->delete($id)) {
                throw new \RuntimeException('COM_JLMS_SAVE_FAILED');
            }
            $db->transactionCommit();
            return true;
        } catch (\Throwable $error) {
            if ($started) {
                $db->transactionRollback();
            }
            $known = ['JERROR_ALERTNOAUTHOR', 'JERROR_LAYOUT_PAGE_NOT_FOUND',
                'COM_JLMS_TEACHER_INVALID', 'COM_JLMS_TEACHER_DEPENDENCIES', 'COM_JLMS_TEACHER_LINKED_ACCOUNT'];
            $this->setError(Text::_(in_array($error->getMessage(), $known, true)
                ? $error->getMessage() : 'COM_JLMS_SAVE_FAILED'));
            return false;
        }
    }

    public function delete(&$pks)
    {
        $this->setError(Text::_('COM_JLMS_DELETE_NOT_AVAILABLE'));
        return false;
    }
    public function publish(&$pks, $value = 1)
    {
        $this->setError(Text::_('COM_JLMS_DELETE_NOT_AVAILABLE'));
        return false;
    }
}
