<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Event\Module\AfterRenderModuleEvent;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\User\User;

final class ClassroomLogout
{
    /** Register only for a successfully opened classroom, quiz or personal learner page, not for direct guest requests. */
    public static function register(SiteApplication $app, ?int $courseId = null): void
    {
        $currentReturn = base64_encode(Uri::getInstance()->toString());
        $returnInput = '~(<input\b(?=[^>]*\sname="return")(?=[^>]*\stype="hidden")[^>]*\svalue=")'
            . preg_quote($currentReturn, '~') . '(")~i';
        $destination = null;
        $app->getDispatcher()->addListener(
            'onAfterRenderModule',
            static function (AfterRenderModuleEvent $event) use ($app, $courseId, $returnInput, &$destination): void {
                $module = $event->getModule();
                if (
                    ($module->module ?? '') !== 'mod_login'
                    || !is_string($module->content ?? null)
                    || preg_match($returnInput, $module->content) !== 1
                ) {
                    return;
                }

                // Native mod_login returns an explicit menu link for a configured logout destination.
                // Only replace the default value, i.e. the exact current protected page URL.
                $destination ??= self::destination($app, $courseId);
                $module->content = preg_replace_callback(
                    $returnInput,
                    static fn(array $match): string => $match[1] . base64_encode($destination) . $match[2],
                    $module->content
                ) ?? $module->content;
            }
        );
    }

    private static function destination(SiteApplication $app, ?int $courseId): string
    {
        if ($courseId === null) {
            // com_users routes and validates the return after logout. Pass an un-routed relative
            // component target so the protected page's current menu never becomes the destination.
            return 'index.php?option=com_jlms&view=courses';
        }

        $catalog = $app->bootComponent('com_jlms')->getCatalogService();
        try {
            $catalog->course(new User(), $app->getLanguage()->getTag(), $courseId);
        } catch (\RuntimeException $exception) {
            // A restricted or unavailable promotional page must not be used as the logout target.
            return Uri::root();
        }
        return Route::_('index.php?option=com_jlms&view=course&id=' . $courseId, false, Route::TLS_IGNORE, true);
    }
}
