<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;

final class TeacherController extends FormController
{
    protected $view_list = 'teachers';

    protected $text_prefix = 'COM_JLMS_TEACHER';

    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (
            !in_array(strtolower($task), ['add', 'edit', 'apply', 'save', 'cancel', 'loadhistory', 'trash'
            , 'restore', 'publish', 'unpublish', 'purge'], true)
        ) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        if (in_array(strtolower($task), ['save', 'apply', 'cancel'], true)) {
            $this->requireFormPost();
        }
        if (in_array(strtolower($task), ['save', 'apply'], true)) {
            $this->discardTechnicalCategory();
        }
        return parent::execute($task);
    }

    /** Restore the selected Joomla Content History revision through the teacher model. */
    public function loadhistory(): bool
    {
        if (strtoupper($this->input->getMethod()) !== 'GET') {
            throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
        }
        if (!$this->checkToken('get', false)) {
            throw new \RuntimeException('JINVALID_TOKEN', 403);
        }
        $model = $this->getModel();
        $revision = $this->input->get->getInt('version_id', 0);
        $id = $revision > 0 ? (int) $model->getItemIdFromHistory($revision) : 0;
        if ($id < 1 || !$this->allowEdit(['id' => $id])) {
            $this->setMessage(\Joomla\CMS\Language\Text::_('JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED'), 'error');
            $this->setRedirect($this->getRedirectUrlToList());
            return false;
        }
        if (!$model->loadHistory($revision)) {
            $error = (string) $model->getError();
            $this->setMessage($error ?: \Joomla\CMS\Language\Text::_('COM_JLMS_SAVE_FAILED'), 'error');
            $this->setRedirect($this->getRedirectUrlToItem($id, 'id'));
            return false;
        }
        $this->app->setUserState('com_jlms.edit.teacher.data', null);
        $this->setRedirect($this->getRedirectUrlToItem($id, 'id'));
        return true;
    }

    private function discardTechnicalCategory(): void
    {
        // Legacy technical categories are not editable through teacher forms.
        $data = $this->input->post->get('jform', [], 'array');
        unset($data['catid']);
        $this->input->post->set('jform', $data);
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



    /** Server-side POST, CSRF and per-record ACL checks for bulk operations. */
    private function transition(int $target, ?int $listStatus = null): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException('JINVALID_TOKEN', 403);
        }
        $raw = $this->input->post->get('cid', [], 'array');
        if ($raw === [] || count($raw) > 100) {
            throw new \RuntimeException('COM_JLMS_TEACHER_INVALID', 422);
        }
        $ids = [];
        foreach ($raw as $value) {
            if (
                (!is_string($value) && !is_int($value))
                || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $value)
            ) {
                throw new \RuntimeException('COM_JLMS_TEACHER_INVALID', 422);
            }
            $ids[] = (int) $value;
        }
        $model = $this->app->bootComponent('com_jlms')->getMVCFactory()
            ->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
        if (!$model->changeStates($ids, $target)) {
            throw new \RuntimeException((string) $model->getError(), 403);
        }
        $listUrl = 'index.php?option=com_jlms&view=teachers';
        if ($listStatus !== null) {
            // Joomla replaces the list filter group when the redirect supplies a status.
            // Carry forward the other scalar Search Tools fields from the submitted list.
            $posted = $this->input->post->get('filter', [], 'array');
            $filters = ['published' => $listStatus];
            foreach (['search', 'access', 'language', 'created_by'] as $name) {
                $value = $posted[$name] ?? null;
                if (is_string($value) || is_int($value)) {
                    $filters[$name] = $value;
                }
            }
            $listUrl .= '&' . http_build_query(['filter' => $filters], '', '&', PHP_QUERY_RFC3986);
        }
        $this->setRedirect(\Joomla\CMS\Router\Route::link('administrator', $listUrl, false));
    }

    public function trash(): void
    {
        $this->transition(-2);
    }
    public function restore(): void
    {
        $this->transition(0, -2);
    }
    public function publish(): void
    {
        $this->transition(1);
    }
    public function unpublish(): void
    {
        $this->transition(0, 0);
    }

    /** Exactly one teacher, explicitly confirmed in the trash view. */
    public function purge(): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException('COM_JLMS_METHOD_NOT_ALLOWED', 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException('JINVALID_TOKEN', 403);
        }
        $raw = $this->input->post->get('cid', [], 'array');
        if (
            count($raw) !== 1 || (!is_int($raw[0]) && !is_string($raw[0]))
            || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $raw[0])
        ) {
            throw new \RuntimeException('COM_JLMS_TEACHER_INVALID', 422);
        }
        $model = $this->app->bootComponent('com_jlms')->getMVCFactory()
            ->createModel('Teacher', 'Administrator', ['ignore_request' => true]);
        if (!$model->purgeUnreferenced((int) $raw[0])) {
            throw new \RuntimeException((string) $model->getError(), 403);
        }
        $this->setRedirect(\Joomla\CMS\Router\Route::link(
            'administrator',
            'index.php?option=com_jlms&view=teachers&filter[published]=-2',
            false
        ));
    }

    protected function allowAdd($data = [])
    {
        $actor = new \Joomla\CMS\User\User((int) $this->app->getIdentity()->id);
        $actor->clearAccessRights();
        return $actor->id && !$actor->block && $actor->authorise('jlms.teachers.manage', 'com_jlms') && $actor
            ->authorise('core.create', 'com_jlms');
    }

    protected function allowEdit($data = [], $key = 'id')
    {
        $id = (int) ($data[$key] ?? 0);
        $item = $this->getModel()->getItem($id);
        $actor = new \Joomla\CMS\User\User((int) $this->app->getIdentity()->id);
        $actor->clearAccessRights();
        return $actor->authorise('core.manage', 'com_jlms') && $id > 0 && $item
            && \Jlms\Component\Jlms\Administrator\Application\TeacherProfiles::canEdit($actor, $item);
    }
}
