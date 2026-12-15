<?php

declare(strict_types=1);

namespace Jlms\Plugin\Jlmsvideo\Cloudflarestream\Filter;

use Jlms\Contracts\Security\EnvironmentSecretProvider;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFilterInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\Registry\Registry;

final class SecretreferenceFilter implements FormFilterInterface
{
    public function filter(
        \SimpleXMLElement $element,
        #[\SensitiveParameter] $value,
        $group = null,
        ?Registry $input = null,
        ?Form $form = null
    ): string {
        require_once JPATH_LIBRARIES . '/jlms/bootstrap.php';

        try {
            return EnvironmentSecretProvider::filterReference($value);
        } catch (\RuntimeException $error) {
            // A native form-rule failure would cache the original submission in the
            // session. Abort this save before returning control to Joomla's controller.
            if ($form?->getName() === 'com_plugins.plugin' && (string) $element['name'] === 'api_token_ref') {
                $app = Factory::getApplication();
                $request = $app->getInput();
                $id = $request->getInt('extension_id');

                if (
                    $app->isClient('administrator') && $request->getMethod() === 'POST'
                    && $request->getCmd('option') === 'com_plugins' && $id > 0
                    && in_array($request->post->getCmd('task'), ['plugin.apply', 'plugin.save'], true)
                ) {
                    $app->enqueueMessage(Text::_('PLG_JLMSVIDEO_TOKEN_REF_INVALID'), 'error');
                    $layout = $request->getCmd('layout') === 'modal' ? 'modal' : 'edit';
                    $url = 'index.php?option=com_plugins&view=plugin&layout=' . $layout . '&extension_id=' . $id;

                    $app->redirect(Route::_($url, false), 303);
                }
            }

            // Fail closed on non-editor invocations or if the redirect cannot finish.
            throw $error;
        }
    }
}
