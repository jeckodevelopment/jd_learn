<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Controller;

final class TeacherController extends \Joomla\CMS\MVC\Controller\FormController
{
    protected $view_item = 'teacheredit';
    protected $view_list = 'teacher';
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower($task), ['edit', 'save', 'apply', 'cancel'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        if (in_array(strtolower($task), ['save', 'apply', 'cancel'], true)) {
            $this->requireFormPost();
        }
        return parent::execute($task);
    }

    protected function attemptCheckout(
        \Joomla\CMS\MVC\Model\BaseDatabaseModel $model,
        $recordId,
        $urlVar
    ): bool {
        if ($model->checkout($recordId) !== false) {
            return true;
        }

        $this->setMessage(\Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_PROFILE_CHECKOUT_FAILED'), 'warning');
        $this->setRedirect(\Joomla\CMS\Router\Route::_(
            'index.php?option=com_jlms&view=teacher&id=' . (int) $recordId,
            false
        ));

        return false;
    }

    protected function postSaveHook(\Joomla\CMS\MVC\Model\BaseDatabaseModel $model, $validData = [])
    {
        $this->setMessage(\Joomla\CMS\Language\Text::_('COM_JLMS_TEACHER_PROFILE_SAVED'));
    }

    private function requireFormPost(): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException('JINVALID_TOKEN', 403);
        }
    }

    public function getModel($name = 'Teacheredit', $prefix = 'Site', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
    protected function allowAdd($data = [])
    {
        return false;
    }
    protected function allowEdit($data = [], $key = 'id')
    {
        $actor = new \Joomla\CMS\User\User((int) $this->app->getIdentity()->id);
        $actor->clearAccessRights();
        $item = $this->getModel()->getItem((int) ($data[$key] ?? 0));
        return $item && \Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $item);
    }
    protected function getRedirectToListAppend()
    {
        $data = $this->input->post->get('jform', [], 'array');
        return parent::getRedirectToListAppend() . '&id=' . (int) ($data['id'] ?? $this->input->getInt('id'));
    }
}
