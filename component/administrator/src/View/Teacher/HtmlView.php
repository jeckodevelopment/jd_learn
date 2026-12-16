<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Teacher;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;

final class HtmlView extends \Joomla\CMS\MVC\View\HtmlView
{
    public $item;
    public $form;
    public bool $readOnly = false;
    public function display($tpl = null)
    {
        $actor = new \Joomla\CMS\User\User((int) Factory::getApplication()->getIdentity()->id);
        $actor->clearAccessRights();
        if (!$actor->id || $actor->block || !$actor->authorise('core.manage', 'com_jlms')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
        $this->item = $this->get('Item');
        $id = (int) $this->item->id;
        $scope = $id ? 'com_jlms.teacher.' . $id : 'com_jlms';
        if (
            $id
                ? !\Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $this->item)
                : (!$actor->authorise('jlms.teachers.manage', 'com_jlms') || !$actor->authorise('core.create', $scope))
        ) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
        $checkedOut = (int) ($this->item->checked_out ?? 0);
        $this->readOnly = $id > 0 && $checkedOut > 0 && $checkedOut !== (int) $actor->id;
        ToolbarHelper::title(Text::_('COM_JLMS_TEACHER'), 'user');
        if ($this->readOnly) {
            ToolbarHelper::back('JTOOLBAR_CLOSE', 'index.php?option=com_jlms&view=teachers');
            ToolbarHelper::help('teacher', true);
            parent::display($tpl);
            return;
        }
        $this->form = $this->get('Form');
        if (!$this->form) {
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
        if (!$actor->authorise('core.edit.state', $scope)) {
            $this->form->setFieldAttribute('state', 'disabled', 'true');
        }
        if (!$actor->authorise('jlms.teachers.manage', 'com_jlms')) {
            foreach (['user_id', 'state', 'access', 'language'] as $field) {
                $this->form->setFieldAttribute($field, 'disabled', 'true');
            }
        }
        if ($id) {
            ToolbarHelper::versions('com_jlms.teacher', $id);
        }
        ToolbarHelper::apply('teacher.apply');
        ToolbarHelper::save('teacher.save');
        ToolbarHelper::cancel('teacher.cancel');
        ToolbarHelper::help('teacher', true);
        parent::display($tpl);
    }
}
