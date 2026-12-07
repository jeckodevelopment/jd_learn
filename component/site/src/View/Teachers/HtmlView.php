<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Teachers;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;
use Jlms\Component\Jlms\Site\Helper\CatalogPagination;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public $pagination;
    public string $pageHeading = '';
    public string $search = '';
    public bool $showPhoto = true;
    public bool $showSummary = true;
    public bool $showCounts = true;
    public bool $showSearch = true;
    public array $courseCounts = [];

    public function display($tpl = null)
    {
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('JERROR_AN_ERROR_HAS_OCCURRED'), 500);
        }
        $app = Factory::getApplication();
        $this->pageHeading = Text::_('COM_JLMS_TEACHERS');
        $menu = $app->getMenu()->getActive();
        if ($menu && ($menu->query['option'] ?? '') === 'com_jlms' && ($menu->query['view'] ?? '') === 'teachers') {
            $heading = trim((string) $menu->getParams()->get('page_heading', ''));
            $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
        }
        $this->showPhoto = TeacherDisplay::enabled('teacher_show_photo');
        $this->showSummary = TeacherDisplay::enabled('teacher_show_summary');
        $this->showCounts = TeacherDisplay::enabled('teacher_show_counts');
        $this->showSearch = TeacherDisplay::enabled('teacher_show_search');
        $this->search = TeacherDisplay::search();
        CatalogPagination::apply($this->pagination, ['search' => $this->search], $this->showSearch);
        if ($this->showCounts) {
            $this->courseCounts = $app->bootComponent('com_jlms')->getCatalogService()->visibleTeacherCourseCounts(
                $app->getIdentity(),
                $app->getLanguage()->getTag(),
                $this->items
            );
        }
        $this->getDocument()->setTitle($this->pageHeading);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        return parent::display($tpl);
    }
}
