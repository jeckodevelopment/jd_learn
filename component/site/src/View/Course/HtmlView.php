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
    public ?string $approvalStatus = null;
    public string $mutationKey;

    /**
     * Pick a stable public menu for metadata only. Links and breadcrumbs retain their real origin.
     *
     * @return array{0: string, 1: bool}
     */
    private function canonicalCourseLink(int $id, array $guestLevels): array
    {
        $app = Factory::getApplication();
        $language = $app->getLanguage()->getTag();
        $multilingual = \Joomla\CMS\Language\Multilanguage::isEnabled();
        $url = 'index.php?option=com_jlms&view=course&id=' . $id;
        if ($multilingual) {
            $languages = \Joomla\CMS\Language\LanguageHelper::getLanguages('lang_code');
            if (isset($languages[$language]->sef)) {
                $url .= '&lang=' . rawurlencode($languages[$language]->sef);
            }
        }
        $anchors = [];
        foreach ((array) $app->getMenu()->getItems('component', 'com_jlms') as $menuItem) {
            $view = $menuItem->query['view'] ?? '';
            if (
                !in_array((int) $menuItem->access, $guestLevels, true)
                || ($multilingual && $menuItem->language !== '*' && $menuItem->language !== $language)
                || ($view !== 'courses' && ($view !== 'course' || (int) ($menuItem->query['id'] ?? 0) !== $id))
            ) {
                continue;
            }
            $anchors[] = [$view === 'course' ? 0 : 1, $menuItem->language === $language ? 0 : 1, (int) $menuItem->id];
        }
        sort($anchors);
        if ($anchors !== []) {
            return [$url . '&Itemid=' . $anchors[0][2], true];
        }

        // Without a public course or catalogue menu, keep a stable Joomla component URL.
        return [$url, false];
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
            if ($this->enrollmentState === null && $this->item['course']->enrollment_mode === 'approval') {
                $this->approvalStatus = $this->getModel()->approvalStatus($courseId, (int) $actor->id);
                $this->pendingApproval = $this->approvalStatus === 'pending';
            }
        }
        $presentation = $this->item['presentation'] ?? [];
        $title = ($presentation['seo_title'] ?? '') ?: $this->item['course']->title;
        $guest = Factory::getUser(0);
        $guestLevels = array_map('intval', $guest->getAuthorisedViewLevels());
        $discoverable = in_array((int) $this->item['course']->catalog_access, $guestLevels, true)
            && in_array((int) $this->item['course']->content_access, $guestLevels, true);
        if ($discoverable) {
            [$canonicalUrl, $routeCanonical] = $this->canonicalCourseLink(
                (int) $this->item['course']->id,
                $guestLevels
            );
            PublicMetadataHelper::apply(
                $this->getDocument(),
                (string) $title,
                (string) ($presentation['seo_description'] ?? ''),
                $canonicalUrl,
                (string) ($presentation['image'] ?? ''),
                $routeCanonical
            );
        } else {
            $this->getDocument()->setTitle((string) $title);
            if (($presentation['seo_description'] ?? '') !== '') {
                $this->getDocument()->setDescription((string) $presentation['seo_description']);
            }
            $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
            Factory::getApplication()->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        }
        PublicBreadcrumbHelper::addDetail('course', (int) $this->item['course']->id, (string) $this
            ->item['course']->title);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        parent::display($tpl);
    }
}
