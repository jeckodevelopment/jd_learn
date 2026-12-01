<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Questionbank;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Database\DatabaseInterface;
use PDO;

final class HtmlView extends BaseHtmlView
{
    public array $bank;
    public $filterForm;
    public $state;
    public array $activeFilters = [];
    public array $questionCategories = [];
    public array $contentLanguages = [];

    public function display($tpl = null)
    {
        $actor = Factory::getApplication()->getIdentity();
        if (
            !$actor->id || $actor->block || !$actor->authorise('core.manage', 'com_jlms') || !$actor
            ->authorise('jlms.quiz.manage', 'com_jlms')
        ) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
        $this->bank = $this->get('Bank');
        $this->filterForm = $this->get('FilterForm');
        $this->state = $this->get('State');
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $this->questionCategories = $db->setQuery($db->createQuery()->select('id,title')->from('#__categories')
            ->where('extension=' . $db->quote('com_jlms.question'))->where('published=1')->order('lft ASC'))
            ->loadObjectList();
        $this->contentLanguages = $db->setQuery($db->createQuery()
            ->select('lang_code,title,title_native')->from('#__languages')->where('published=1')
            ->order('ordering ASC, title ASC'))->loadObjectList();
        foreach (['search','published','catid','language'] as $key) {
            $value = $this->state->get('filter.' . $key);
            if ($value !== null && $value !== '') {
                $this->activeFilters[$key] = $value;
            }
        }
        ToolbarHelper::title(Text::_('COM_JLMS_QUESTION_BANK'), 'list');
        ToolbarHelper::link('index.php?option=com_jlms&view=question', 'JTOOLBAR_NEW', 'new');
        ToolbarHelper::link(('index.php?option=com_categories&view=categories&extension=com_' .
            'jlms.question'), 'JCATEGORIES', 'folder');
        ToolbarHelper::help('questionbank', true);
        parent::display($tpl);
    }
}
