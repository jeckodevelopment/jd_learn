<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Factory;

/** Resolve the same course card for catalogues, with an independent template override. */
final class CatalogCard
{
    public static function resolve(string $layoutDirectory): string
    {
        $relative = 'courses/_catalog_card.php';
        $default = JPATH_SITE . '/components/com_jlms/tmpl/' . $relative;
        $local = $layoutDirectory . '/../' . $relative;
        if (is_file($local) && realpath($local) !== realpath($default)) {
            return $local;
        }
        $template = Factory::getApplication()->getTemplate(true);
        foreach ([$template->template ?? '', $template->parent ?? ''] as $name) {
            if (!\is_string($name) || !preg_match('/\A[a-zA-Z0-9_-]+\z/', $name)) {
                continue;
            }
            $candidate = JPATH_SITE . '/templates/' . $name . '/html/com_jlms/' . $relative;
            if (is_file($candidate)) {
                return $candidate;
            }
        }
        return $default;
    }
}
