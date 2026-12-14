<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Preferences;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public string $announcementConsent = 'none';

    public string $pageHeading = '';

    public function display($tpl = null)
    {
        $this->announcementConsent = $this->get('AnnouncementConsent');
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
        $menu = Factory::getApplication()->getMenu()->getActive();
        $this->pageHeading = Text::_('COM_JLMS_PREFERENCES');
        $browserTitle = '';
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'preferences'
        ) {
            $params = $menu->getParams();
            $heading = trim((string) $params->get('page_heading', ''));
            $browserTitle = trim((string) $params->get('page_title', ''));
            $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
        }
        $this->getDocument()->setTitle($browserTitle !== '' ? $browserTitle : $this->pageHeading);
        $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
