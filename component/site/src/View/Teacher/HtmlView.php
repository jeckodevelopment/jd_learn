<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Teacher;

use Jlms\Component\Jlms\Site\Helper\PublicBreadcrumbHelper;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;
use Jlms\Component\Jlms\Site\Helper\CatalogPagination;

final class HtmlView extends \Joomla\CMS\MVC\View\HtmlView
{
    public object $profile;
    public array $items;
    public $pagination;
    public bool $canEditProfile = false;
    public bool $showPhoto = true;
    public bool $showCounts = true;
    public bool $showSearch = true;
    public bool $showCover = true;
    public bool $showSummary = true;
    public string $search = '';
    public string $pageHeading = '';
    public int $courseCount = 0;
    public array $cardTeachers = [];
    public array $cardEnrollmentStates = [];
    public array $cardPendingApprovals = [];
    public function display($tpl = null)
    {
        $this->profile = $this->get('Profile');
        $this->profile->bio = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::html(
            'com_jlms.teacher',
            (int) $this->profile->id,
            (string) $this->profile->bio,
            $this->profile
        );
        // FieldsHelper has already applied each field's access and language rules.
        // Prepare only rich editor fields, and keep the public HTML allowlist after plugins.
        foreach ($this->profile->fields as $field) {
            if (($field->type ?? '') !== 'editor' || !is_string($field->value ?? null)) {
                continue;
            }
            $field->value = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::html(
                'com_jlms.teacher',
                (int) $this->profile->id,
                $field->value,
                $this->profile
            );
        }
        $app = \Joomla\CMS\Factory::getApplication();
        if ($app->getIdentity()->id) {
            $item = $app->bootComponent('com_jlms')->getMVCFactory()
                ->createModel('Teacher', 'Administrator', ['ignore_request' => true])->getItem((int) $this
                    ->profile->id);
            $this->canEditProfile = \Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($app
                ->getIdentity(), $item);
        }
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        $this->showPhoto = TeacherDisplay::enabled('teacher_show_photo');
        $this->showCounts = TeacherDisplay::enabled('teacher_show_counts');
        $this->showSearch = TeacherDisplay::enabled('teacher_show_search');
        $this->showCover = TeacherDisplay::enabled('teacher_show_cover');
        $this->showSummary = TeacherDisplay::enabled('teacher_show_course_summary');
        $this->search = TeacherDisplay::search();
        CatalogPagination::apply($this->pagination, ['search' => $this->search], $this->showSearch);
        $this->pagination->setAdditionalUrlParam('id', (int) $this->profile->id);
        if ($this->getLayout() === 'courses') {
            $this->pagination->setAdditionalUrlParam('layout', 'courses');
        }
        $component = $app->bootComponent('com_jlms');
        if ($this->showCounts) {
            $counts = $component->getCatalogService()->visibleTeacherCourseCounts(
                $app->getIdentity(),
                $app->getLanguage()->getTag(),
                [$this->profile]
            );
            $this->courseCount = $counts[(int) $this->profile->id] ?? 0;
        }
        $catalog = $component->getMVCFactory()->createModel('Courses', 'Site', ['ignore_request' => true]);
        $this->cardTeachers = $catalog->getCardTeachers($this->items);
        foreach ($this->cardTeachers as &$teachers) {
            $teachers = array_values(array_filter(
                $teachers,
                fn (array $teacher): bool => (int) $teacher['id'] !== (int) $this->profile->id
            ));
        }
        unset($teachers);
        $this->cardEnrollmentStates = $catalog->getCardEnrollmentStates($this->items);
        $this->cardPendingApprovals = $catalog->getCardPendingApprovals($this->items, $this->cardEnrollmentStates);
        $app->setHeader('Cache-Control', 'private, no-store', true);
        $title = (string) $this->profile->title;
        $menu = $app->getMenu()->getActive();
        if (
            $this->getLayout() === 'courses' && $menu
            && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'teacher'
            && ($menu->query['layout'] ?? '') === 'courses'
            && (int) ($menu->query['id'] ?? 0) === (int) $this->profile->id
        ) {
            $params = $menu->getParams();
            $browserTitle = trim((string) $params->get('page_title', ''));
            $title = $browserTitle !== '' ? $browserTitle : $title;
            if ($params->get('show_page_heading', $app->getParams()->get('show_page_heading', 0))) {
                $heading = trim((string) $params->get('page_heading', ''));
                $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
            }
        }
        $this->getDocument()->setTitle($title);
        PublicBreadcrumbHelper::addDetail('teacher', (int) $this->profile->id, (string) $this->profile->title);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        return parent::display($tpl);
    }
}
