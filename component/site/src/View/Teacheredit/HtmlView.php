<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Teacheredit;

final class HtmlView extends \Joomla\CMS\MVC\View\HtmlView
{
    public object $item;
    public $form;
    public function display($tpl = null)
    {
        $actor = new \Joomla\CMS\User\User((int) \Joomla\CMS\Factory::getApplication()->getIdentity()->id);
        $actor->clearAccessRights();
        $this->item = $this->get('Item');
        if (
            !$this->item ||
            !\Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $this->item)
        ) {
            throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
        }
        // A bookmark or a previously opened tab must not render a form for another editor's lock.
        if ((int) $this->item->checked_out > 0 && (int) $this->item->checked_out !== (int) $actor->id) {
            $app = \Joomla\CMS\Factory::getApplication();
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_PROFILE_CHECKOUT_FAILED'), 'warning');
            $app->redirect(\Joomla\CMS\Router\Route::_(
                'index.php?option=com_jlms&view=teacher&id=' . (int) $this->item->id,
                false
            ));

            return;
        }
        $this->form = $this->get('Form');
        \Joomla\CMS\Factory::getApplication()->setHeader('Cache-Control', 'private, no-store', true);
        \Joomla\CMS\Factory::getApplication()->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
        return parent::display($tpl);
    }
}
