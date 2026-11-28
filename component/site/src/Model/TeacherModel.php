<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;

final class TeacherModel extends ListModel
{
    protected function populateState($ordering = 'c.title', $direction = 'ASC')
    {
        parent::populateState($ordering, $direction);
        $this->setState('list.limit', max(1, min(100, (int) $this->state->get('list.limit', 20))));
    }

    /** Keep course-list caches separate for each teacher, identity and language. */
    protected function getStoreId($id = '')
    {
        $app = Factory::getApplication();
        $teacherId = $app->getInput()->getInt('id', 0);
        return parent::getStoreId($id . ':teacher:' . $teacherId
            . ':actor:' . (int) $app->getIdentity()->id
            . ':locale:' . $app->getLanguage()->getTag());
    }

    public function getProfile(): object
    {
        $app = Factory::getApplication();
        $id = $app->getInput()->getInt('id');
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $rows = TeacherProfiles::available($db, $app->getIdentity(), $app->getLanguage()->getTag(), [$id], true);
        if (!isset($rows[$id])) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        $profile = $rows[$id];
        // Keep both native viewing-level access and the profile's effective
        // language explicit after Joomla prepares the public field values.
        $activeLanguage = (string) $app->getLanguage()->getTag();
        $itemLanguage = (string) $profile->language !== '*' ? (string) $profile->language : $activeLanguage;
        $viewLevels = array_map('intval', $app->getIdentity()->getAuthorisedViewLevels());
        $profile->fields = self::filterPublicFields(
            FieldsHelper::getFields('com_jlms.teacher', $profile, true),
            $itemLanguage,
            $viewLevels
        );
        return $profile;
    }

    /** @param array<int, object> $fields
     * @return list<object>
     */
    /** @param array<int, object> $fields
     * @param list<int> $viewLevels
     * @return list<object>
     */
    public static function filterPublicFields(array $fields, string $itemLanguage, array $viewLevels = []): array
    {
        $viewLevels = array_map('intval', $viewLevels);
        return array_values(array_filter(
            $fields,
            static fn (object $field): bool => in_array(
                (string) ($field->language ?? '*'),
                ['*', $itemLanguage],
                true
            ) && in_array((int) ($field->access ?? 1), $viewLevels, true)
        ));
    }

    protected function getListQuery()
    {
        $profile = $this->getProfile();
        $app = Factory::getApplication();
        $query = $app->bootComponent('com_jlms')->getCatalogService()->query($app->getIdentity(), $app
            ->getLanguage()->getTag());
        $id = (int) $profile->id;
        return $query->innerJoin('#__jlms_course_teachers AS teaching ON teaching.course_id=c.id')
            ->where('teaching.teacher_id=:teacher')->bind(':teacher', $id, ParameterType::INTEGER)
                ->order('c.title,c.id');
    }
}
