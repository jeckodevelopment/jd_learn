<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Course;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Jlms\Component\Jlms\Site\Helper\PublicMetadataHelper;
use Jlms\Component\Jlms\Site\Helper\PublicBreadcrumbHelper;
use Jlms\Component\Jlms\Site\Helper\PublicContentPreparation;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public bool $hasContentAccess = false;
    public bool $isGuest = true;
    public bool $canStartWindow = false;
    public ?array $enrollmentState = null;
    public bool $pendingApproval = false;
    public bool $canMessageLearners = false;
    public ?string $approvalStatus = null;
    public string $mutationKey;
    public string $pageHeading = '';

    /** Build the component URL independently of the visitor's navigation menu. */
    private function canonicalCourseLink(int $id): string
    {
        $url = 'index.php?option=com_jlms&view=course&id=' . $id;
        if (\Joomla\CMS\Language\Multilanguage::isEnabled()) {
            $language = Factory::getApplication()->getLanguage()->getTag();
            $languages = \Joomla\CMS\Language\LanguageHelper::getLanguages('lang_code');
            if (isset($languages[$language]->sef)) {
                $url .= '&lang=' . rawurlencode($languages[$language]->sef);
            }
        }
        return $url;
    }

    public function display($tpl = null)
    {
        $this->item = $this->get('Item');
        if (!empty($this->item['presentation']['description'])) {
            $this->item['presentation']['description'] = PublicContentPreparation::html(
                'com_jlms.course',
                (int) $this->item['course']->id,
                (string) $this->item['presentation']['description'],
                $this->item['course']
            );
        }
        // Native editor fields are already filtered by CourseFields::prepare().
        // Run content plugins only for rich editor values, then reapply the same
        // allowlist used for the public description.
        foreach ($this->item['fields'] as &$positionFields) {
            foreach ($positionFields as &$field) {
                if (($field->type ?? '') !== 'editor' || !is_string($field->value ?? null)) {
                    continue;
                }
                $field->value = PublicContentPreparation::html(
                    'com_jlms.course',
                    (int) $this->item['course']->id,
                    $field->value,
                    $this->item['course']
                );
            }
            unset($field);
        }
        unset($positionFields);
        $this->canStartWindow = (bool) ($this->item['start_window_open'] ?? false);
        $actor = Factory::getApplication()->getIdentity();
        $this->isGuest = !(int) $actor->id;
        $this->mutationKey = bin2hex(random_bytes(16));
        if (!$this->isGuest) {
            try {
                $actor = Factory::getApplication()->bootComponent('com_jlms')->getLearningService()->freshActor($actor);
            } catch (\RuntimeException $error) {
                $actor = new \Joomla\CMS\User\User();
            }
        }
        $this->hasContentAccess = (bool) $actor->id && !$actor->block && in_array((int) $this->item['course']
            ->content_access, array_map('intval', $actor->getAuthorisedViewLevels()), true);
        if ($this->hasContentAccess) {
            $courseId = (int) $this->item['course']->id;
            $states = Factory::getApplication()->bootComponent('com_jlms')->getDashboardService()
                ->catalogStates($actor, Factory::getApplication()->getLanguage()->getTag(), [$courseId]);
            $this->enrollmentState = $states[$courseId] ?? null;
            if ($this->enrollmentState === null) {
                $approvalStatus = $this->getModel()->approvalStatus($courseId, (int) $actor->id);
                // Admission policy changes do not decide an existing pending request.
                $this->pendingApproval = $approvalStatus === 'pending';
                $this->approvalStatus = $this->pendingApproval || $this->item['course']->enrollment_mode === 'approval'
                    ? $approvalStatus : null;
            }
        }
        if (
            $actor->id
            && !$actor->authorise('core.manage', 'com_jlms')
            && $actor->authorise('jlms.enrollments.manage', 'com_jlms.course.' . (int) $this->item['course']->id)
        ) {
            try {
                \Jlms\Component\Jlms\Site\Helper\TeacherCommunicationAccess::assert(
                    Factory::getApplication(),
                    (int) $this->item['course']->id
                );
                $this->canMessageLearners = true;
            } catch (\RuntimeException $error) {
                if (!in_array($error->getCode(), [401, 403, 404], true)) {
                    throw $error;
                }
            }
        }
        $presentation = $this->item['presentation'] ?? [];
        $title = ($presentation['seo_title'] ?? '') ?: $this->item['course']->title;
        $menu = Factory::getApplication()->getMenu()->getActive();
        $browserTitle = '';
        $courseId = (int) $this->item['course']->id;
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === 'course'
            && (int) ($menu->query['id'] ?? 0) === $courseId
        ) {
            $params = $menu->getParams();
            $browserTitle = trim((string) $params->get('page_title', ''));
            if ($params->get('show_page_heading', 0)) {
                $heading = trim((string) $params->get('page_heading', ''));
                $this->pageHeading = $heading !== '' ? $heading : (string) $menu->title;
            }
        }
        $guest = Factory::getUser(0);
        $guestLevels = array_map('intval', $guest->getAuthorisedViewLevels());
        $discoverable = in_array((int) $this->item['course']->catalog_access, $guestLevels, true)
            && in_array((int) $this->item['course']->content_access, $guestLevels, true);
        if ($discoverable) {
            PublicMetadataHelper::apply(
                $this->getDocument(),
                (string) $title,
                (string) ($presentation['seo_description'] ?? ''),
                $this->canonicalCourseLink((int) $this->item['course']->id),
                (string) ($presentation['image'] ?? ''),
                route: false
            );
        } else {
            $this->getDocument()->setTitle((string) $title);
            if (($presentation['seo_description'] ?? '') !== '') {
                $this->getDocument()->setDescription((string) $presentation['seo_description']);
            }
            $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
            Factory::getApplication()->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        }
        // A menu-specific browser title does not replace the course's sharing metadata.
        if ($browserTitle !== '') {
            $this->getDocument()->setTitle($browserTitle);
        }
        PublicBreadcrumbHelper::addDetail('course', (int) $this->item['course']->id, (string) $this
            ->item['course']->title);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
