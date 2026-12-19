<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Mycourses;

use Jlms\Component\Jlms\Site\Helper\ClassroomLogout;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public $pagination;
    public $progressForm;
    public string $progressFilter = 'all';
    public array $readyCertificates = [];
    public array $pendingAdmissions = [];

    public string $pageHeading = '';

    public function display($tpl = null)
    {
        $this->items = $this->get('Items');
        $this->pendingAdmissions = $this->get('PendingAdmissions');
        $this->pagination = $this->get('Pagination');
        $this->progressForm = $this->getModel()->getProgressForm();
        $this->progressFilter = (string) $this->getModel()->getState('filter.progress', 'all');
        $this->pagination->setAdditionalUrlParam('filter', ['progress' => $this->progressFilter]);
        $app = Factory::getApplication();
        $ids = array_column($this->items, 'id');
        $certificates = $app->bootComponent('com_jlms')->getCertificateService()
            ->listForStudent($app->getIdentity(), $ids);
        foreach ($certificates as $certificate) {
            if ($certificate['status'] === 'ready') {
                $this->readyCertificates[$certificate['enrollment_id']] = true;
            }
        }
        if ($this->get('Errors')) {
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
        ClassroomLogout::register($app);
        $menu = $app->getMenu()->getActive();
        $this->pageHeading = Text::_('COM_JLMS_MY_COURSES');
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'mycourses'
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
