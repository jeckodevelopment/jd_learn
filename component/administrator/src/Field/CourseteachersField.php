<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Field;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;

final class CourseteachersField extends \Joomla\CMS\Form\Field\ListField
{
    protected $type = 'Courseteachers';

    protected function getInput(): string
    {
        $input = parent::getInput();
        if (!$this->multiple || $this->disabled || $this->readonly) {
            return $input;
        }

        // An empty multiple select is not submitted by the browser.
        return $this->form->renderField('teacher_ids_present') . $input;
    }

    protected function getOptions()
    {
        $actor = new \Joomla\CMS\User\User((int) Factory::getApplication()->getIdentity()->id);
        $actor->clearAccessRights();
        $options = [HTMLHelper::_('select.option', '', Text::_('JNONE'))];
        $visible = [];
        foreach (
            TeacherProfiles::available(
                Factory::getContainer()->get(DatabaseInterface::class),
                $actor,
                (string) $this->form->getValue('language', null, '*')
            ) as $row
        ) {
            $id = (int) $row->id;
            $visible[$id] = HTMLHelper::_('select.option', $id, $row->title . ' (#' . $id . ')');
        }
        // Native multiple selects submit in option order. Retain the saved
        // order even when only some of the existing profiles are unavailable.
        foreach ((array) $this->value as $selected) {
            $id = (int) $selected;
            if ($id < 1) {
                continue;
            }
            $options[] = $visible[$id] ?? HTMLHelper::_(
                'select.option',
                $id,
                \Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_UNAVAILABLE') . ' (#' . $id . ')'
            );
            unset($visible[$id]);
        }
        return array_merge(parent::getOptions(), $options, array_values($visible));
    }
}
