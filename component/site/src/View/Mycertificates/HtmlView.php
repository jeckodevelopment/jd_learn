<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Mycertificates;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];

    public ?Pagination $pagination = null;

    public string $pageHeading = '';

    public function display($tpl = null)
    {
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
        $menu = Factory::getApplication()->getMenu()->getActive();
        $this->pageHeading = Text::_('COM_JLMS_MY_CERTIFICATES');
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'mycertificates'
        ) {
            $heading = trim((string) $menu->getParams()->get('page_heading', ''));
            $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
        }
        $this->getDocument()->setTitle($this->pageHeading);
        $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
