<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Field;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess;

/** Extend the native category field, retaining the real record's current category. */
final class CoursecategoryField extends \Joomla\CMS\Form\Field\CategoryField
{
    public $type = 'Coursecategory';
    protected function getOptions()
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $actor = CourseEditorAccess::fresh(Factory::getApplication()->getIdentity());
        $id = (int)$this->form->getValue('id', null, 0);
        $current = 0;
        if ($id > 0) {
            $q = $db->createQuery()->select('id,catid,created_by')->from('#__jlms_courses')->where('id=:id')
                ->bind(':id', $id, ParameterType::INTEGER);
            $course = $db->setQuery($q)->loadObject();
            if ($course && CourseEditorAccess::canEdit($actor, $course)) {
                $current = (int)$course->catid;
            }
        }
        $options = array_values(array_filter(parent::getOptions(), static fn($option): bool => (int)$option
            ->value === $current || $actor->authorise('core.create', 'com_jlms.course.category.' . (int)$option
                ->value)));
        $values = array_map(static fn($option): int => (int) $option->value, $options);
        if ($current > 0 && !in_array($current, $values, true)) {
            // Keep the bound value selected rather than silently selecting the next valid category.
            // The course table still rejects an unavailable category on save.
            array_unshift($options, HTMLHelper::_(
                'select.option',
                $current,
                Text::_('COM_JLMS_COURSE_CURRENT_CATEGORY_UNAVAILABLE')
            ));
        }
        return $options;
    }
}
