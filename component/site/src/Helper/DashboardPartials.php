<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Factory;

/** Resolve shared dashboard partials without requiring copies of sibling layouts. */
final class DashboardPartials
{
    private const FILES = [
        'dashboard/_personal_navigation.php',
        'dashboard/_courses.php',
        'dashboard/_certificates.php',
        'dashboard/_preferences.php',
    ];

    public static function resolve(string $relative, string $layoutDirectory): string
    {
        if (!\in_array($relative, self::FILES, true)) {
            throw new \InvalidArgumentException('Unknown dashboard partial');
        }

        $default = JPATH_SITE . '/components/com_jlms/tmpl/' . $relative;
        // A selected alternate layout can carry its own sibling override.
        $local = $layoutDirectory . '/../' . $relative;
        if (is_file($local) && realpath($local) !== realpath($default)) {
            return $local;
        }

        // Permit an independent partial override in the active template or its parent.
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
