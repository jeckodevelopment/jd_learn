<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Teacher;

use Jlms\Component\Jlms\Site\Helper\PublicBreadcrumbHelper;

final class HtmlView extends \Joomla\CMS\MVC\View\HtmlView
{
    public object $profile;
    public array $items;
    public $pagination;
    public bool $canEditProfile = false;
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
        $this->getDocument()->setTitle($this->profile->title);
        PublicBreadcrumbHelper::addDetail('teacher', (int) $this->profile->id, (string) $this->profile->title);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        return parent::display($tpl);
    }
}
