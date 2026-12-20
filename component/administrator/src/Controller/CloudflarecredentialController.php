<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess;
use Jlms\Contracts\Security\CloudflareCredentialStore;

final class CloudflarecredentialController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower((string) $task), ['replace', 'remove'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }

    public function replace(): void
    {
        $this->change(false);
    }

    public function remove(): void
    {
        $this->change(true);
    }

    private function change(bool $remove): void
    {
        if (!CourseEditorAccess::fresh($this->app->getIdentity())->authorise('core.admin')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }

        // Never put this data in application user state, logs, or a redirect.
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $store = new CloudflareCredentialStore($db, (string) $this->app->get('secret', ''));
        try {
            if ($remove) {
                $store->remove();
            } else {
                $query = $db->getQuery(true)->select($db->quoteName('params'))->from($db->quoteName('#__extensions'))
                    ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
                    ->where($db->quoteName('folder') . ' = ' . $db->quote('jlmsvideo'))
                    ->where($db->quoteName('element') . ' = ' . $db->quote('cloudflarestream'))
                    ->where($db->quoteName('client_id') . ' = 0');
                $params = json_decode((string) $db->setQuery($query)->loadResult(), true, 32);
                $account = $params['account_id'] ?? '';
                if (!is_string($account) || !CloudflareCredentialStore::validAccount($account)) {
                    throw new \InvalidArgumentException('COM_JLMS_CF_CREDENTIAL_INVALID', 400);
                }
                $token = $this->input->post->get('cloudflare_api_token', null, 'raw');
                $store->replace($account, $token);
            }
            $this->app->enqueueMessage(Text::_(
                $remove ? 'COM_JLMS_CF_CREDENTIAL_REMOVED' : 'COM_JLMS_CF_CREDENTIAL_SAVED'
            ));
        } catch (\InvalidArgumentException) {
            $this->app->enqueueMessage(Text::_('COM_JLMS_CF_CREDENTIAL_INVALID'), 'warning');
        } catch (\Throwable) {
            $this->app->enqueueMessage(Text::_('COM_JLMS_CF_CREDENTIAL_FAILED'), 'error');
        }
        $this->setRedirect(Route::_('index.php?option=com_jlms&view=dashboard&layout=diagnostics', false));
    }
}
