<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Categories;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Jlms\Component\Jlms\Site\Helper\CategoryNavigationHelper;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public $pagination;
    public ?object $parent = null;
    public string $pageHeading = '';
    public array $courseCounts = [];

    public function display($tpl = null)
    {
        $this->parent = $this->getModel()->getParent();
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('JERROR_AN_ERROR_HAS_OCCURRED'), 500);
        }
        if ($this->parent) {
            CategoryNavigationHelper::addPath((int) $this->parent->id);
        }
        $this->pageHeading = Text::_('COM_JLMS_CATEGORIES');
        $app = Factory::getApplication();
        $this->courseCounts = $app->bootComponent('com_jlms')->getCatalogService()->visibleCategoryCourseCounts(
            $app->getIdentity(),
            $app->getLanguage()->getTag(),
            $this->items
        );
        $menu = $app->getMenu()->getActive();
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'categories'
            && (int) ($menu->query['parent_id'] ?? 0) === (int) ($this->parent->id ?? 0)
        ) {
            $heading = trim((string) $menu->getParams()->get('page_heading', ''));
            $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
        }
        $this->getDocument()->setTitle($this->parent ? $this->parent->title : $this->pageHeading);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
