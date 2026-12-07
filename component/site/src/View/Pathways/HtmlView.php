<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Pathways;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public $pagination;
    public string $pageHeading = '';
    public array $courseCounts = [];

    public function display($tpl = null)
    {
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('JERROR_AN_ERROR_HAS_OCCURRED'), 500);
        }
        $app = Factory::getApplication();
        $this->pageHeading = Text::_('COM_JLMS_PATHWAYS');
        $menu = $app->getMenu()->getActive();
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'pathways'
        ) {
            $heading = trim((string) $menu->getParams()->get('page_heading', ''));
            $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
        }
        $this->courseCounts = $app->bootComponent('com_jlms')->getPathwayService()->visibleCourseCounts(
            $app->getIdentity(),
            $app->getLanguage()->getTag(),
            $this->items
        );
        $this->getDocument()->setTitle($this->pageHeading);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
