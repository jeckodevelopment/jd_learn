<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Dashboard;

use Jlms\Component\Jlms\Site\Helper\ClassroomLogout;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public array $summary = [];
    public int $certificateCount = 0;
    public array $recentCertificates = [];

    public string $pageHeading = '';

    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $component = $app->bootComponent('com_jlms');

        // Existing ACL-aware history projection and ownership checks.
        try {
            $this->summary = $component->getDashboardService()
                ->summary($app->getIdentity(), $app->getLanguage()->getTag());
            $certificates = $component->getCertificateService()->listForStudent($app->getIdentity());
        } catch (\RuntimeException $error) {
            if ($error->getCode() === 401 && $error->getMessage() === 'COM_JLMS_LOGIN_REQUIRED') {
                throw new \RuntimeException(Text::_('COM_JLMS_LOGIN_REQUIRED'), $error->getCode());
            }

            throw $error;
        }
        ClassroomLogout::register($app);
        $this->certificateCount = count($certificates);
        $this->recentCertificates = array_slice(array_values(array_filter(
            $certificates,
            static fn (array $certificate): bool => $certificate['status'] === 'ready'
        )), 0, 2);

        $menu = Factory::getApplication()->getMenu()->getActive();
        $this->pageHeading = Text::_('COM_JLMS_MY_TRAINING');
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'dashboard'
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
