<?php

declare(strict_types=1);

namespace Jlms\Plugin\Jlmsvideo\Cloudflarestream\Filter;

use Jlms\Contracts\Security\EnvironmentSecretProvider;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFilterInterface;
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

        // Abort before Joomla can persist the value or cache rejected form input.
        return EnvironmentSecretProvider::filterReference($value);
    }
}
