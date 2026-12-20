<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Mycertificates;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
use Jlms\Component\Jlms\Administrator\Application\PublicLearningError;
use Jlms\Component\Jlms\Site\Helper\ClassroomLogout;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];

    public ?Pagination $pagination = null;

    public string $pageHeading = '';

    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        try {
            $this->items = $this->get('Items');
            $this->pagination = $this->get('Pagination');
        } catch (\Throwable $error) {
            throw PublicLearningError::asException($error, 'My certificates view failed', $app);
        }
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
        ClassroomLogout::register($app);
        $menu = $app->getMenu()->getActive();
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
