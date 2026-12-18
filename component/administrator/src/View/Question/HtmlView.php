<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Question;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public $form;
    public string $conflictPrompt = '';

    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $actor = $app->getIdentity();
        if (
            !$actor->id ||
            $actor->block ||
            !$actor->authorise('core.manage', 'com_jlms') ||
            !$actor->authorise('jlms.quiz.manage', 'com_jlms')
        ) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');
        $recovery = $app->getUserState('com_jlms.question.correct_recovery');
        if (
            is_array($recovery)
            && ($recovery['user'] ?? 0) === (int) $actor->id
            && ($recovery['id'] ?? -1) === (int) $this->item['id']
        ) {
            $app->setUserState('com_jlms.question.correct_recovery', null);
            if (
                ($recovery['revision'] ?? 0) === (int) $this->item['revision']
                && is_array($recovery['data'] ?? null)
            ) {
                $this->item = array_replace($this->item, $recovery['data']);
            }
        }
        // Do not overlay the recovered prompt onto the live revision or resubmit it.
        $conflict = $app->getUserState('com_jlms.question.conflict_recovery');
        if (
            is_array($conflict)
            && ($conflict['user'] ?? 0) === (int) $actor->id
            && ($conflict['id'] ?? 0) === (int) $this->item['id']
        ) {
            $app->setUserState('com_jlms.question.conflict_recovery', null);
            $this->conflictPrompt = is_string($conflict['prompt'] ?? null) ? $conflict['prompt'] : '';
        }
        $this->form->bind($this->item);
        ToolbarHelper::title(Text::_($this->item['id'] ? 'COM_JLMS_QUESTION_EDIT' : 'COM_JLMS_QUESTION_NEW'), 'help');
        ToolbarHelper::save('questionbank.save');
        ToolbarHelper::link('index.php?option=com_jlms&view=questionbank', 'JCANCEL', 'cancel');
        ToolbarHelper::help('question', true);
        parent::display($tpl);
    }
}
