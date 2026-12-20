<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Quiz;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Site\Helper\ClassroomLogout;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public function display($tpl = null)
    {
        $this->item = $this->get('Item');
        ClassroomLogout::register(Factory::getApplication(), $this->item['course_id']);
        $doc = $this->getDocument();
        $doc->setTitle($this->item['title']);
        $doc->setMetaData('robots', 'noindex, nofollow');
        $urls = [];
        foreach (['start','save','submit','state'] as $task) {
            $urls[$task] = Route::_('index.php?option=com_jlms&task=quiz.' . $task . '&format=json', false);
        }
        $labels = [];
        foreach (['saved','saving','error','conflict','expired','confirm','answered','access'] as $key) {
            $labels[$key] = Text::_(implode('_', ['COM','JLMS','QUIZ',strtoupper($key)]));
        }
        foreach (['five_minutes','one_minute'] as $key) {
            $labels[$key] = Text::_(implode('_', ['COM','JLMS','QUIZ','WARNING',strtoupper($key)]));
        }
        $labels['answer_summary'] = Text::_('COM_JLMS_QUIZ_ANSWER_SUMMARY');
        $labels['unanswered_summary'] = Text::_('COM_JLMS_QUIZ_UNANSWERED_SUMMARY');
        $labels['dirty'] = Text::_('COM_JLMS_QUIZ_DIRTY');
        $labels['unchanged'] = Text::_('COM_JLMS_QUIZ_UNCHANGED');
        $labels['exit_unsaved'] = Text::_('COM_JLMS_QUIZ_EXIT_UNSAVED');
        $labels['has_answer'] = Text::_('COM_JLMS_QUIZ_HAS_ANSWER');
        $labels['no_answer'] = Text::_('COM_JLMS_QUIZ_NO_ANSWER');
        $labels['extended'] = Text::_('COM_JLMS_QUIZ_EXTEND_UPDATED');
        $labels['deadline'] = Text::_('COM_JLMS_QUIZ_EXTEND_DEADLINE');
        $labels['window_closed'] = Text::_('COM_JLMS_QUIZ_ATTEMPT_WINDOW_NOTICE');
        $labels['window'] = Text::_('COM_JLMS_LEARNING_WINDOW');
        $labels['unavailable'] = Text::_('COM_JLMS_RESOURCE_NOT_FOUND');
        $labels['lesson_closed'] = Text::_('COM_JLMS_LESSON_CLOSED');
        $labels['lesson_not_yet'] = Text::_('COM_JLMS_LESSON_NOT_YET_AVAILABLE');
        $labels['delivery_suspended'] = Text::_('COM_JLMS_COURSE_DELIVERY_SUSPENDED');
        $doc->addScriptOptions('com_jlms.quiz', ['enrollment' => $this->item['enrollment_id'],
            'lesson' => $this->item['lesson_id'],
            'attempt' => $this->item['attempt'],'server_now' => $this->item['server_now'],
                'answers_saved_at' => $this->item['answers_saved_at'],
                'token' => \Joomla\CMS\Session\Session::getFormToken(),'urls' => $urls,'labels' => $labels]);
        $doc->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site')
            ->useScript('com_jlms.quiz');
        parent::display($tpl);
    }
}
