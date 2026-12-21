<?php

declare(strict_types=1);

namespace Jlms\Plugin\System\Jlmsmenu\Extension;

use Jlms\Plugin\System\Jlmsmenu\Service\TaggedItemsFactory;
use Joomla\CMS\Event\AfterExtensionBootEvent;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Event\Application\AfterRouteEvent;
use Joomla\CMS\Event\Menu\PreprocessMenuItemsEvent;
use Joomla\CMS\Event\PageCache\SetCachingEvent;
use Joomla\CMS\Event\Model\BeforeDeleteEvent as ModelBeforeDeleteEvent;
use Joomla\CMS\Event\Table\BeforeDeleteEvent as TableBeforeDeleteEvent;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Category;
use Jlms\Component\Jlms\Administrator\Application\CategoryReassignmentService;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Event\SubscriberInterface;

final class Jlmsmenu extends CMSPlugin implements SubscriberInterface
{
    use DatabaseAwareTrait;

    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterExtensionBoot' => 'extendNativeTaggedItems',
            'onPreprocessMenuItems' => 'filterAdministratorMenu',
            'onAfterRoute' => 'prepareNativeAdministratorRoute',
            'onPageCacheSetCaching' => 'excludeJdLearnPageCache',
            'onContentBeforeDelete' => 'guardCategoryModelDeletion',
            'onTableBeforeDelete' => 'guardCategoryTableDeletion',
        ];
    }

    public function extendNativeTaggedItems(AfterExtensionBootEvent $event): void
    {
        if (
            $event->getExtensionType() !== ComponentInterface::class || $event->getExtensionName() !== 'tags'
            || !$this->getApplication()->isClient('site')
        ) {
            return;
        }

        $event->getContainer()->registerServiceProvider(new TaggedItemsFactory('Joomla\\Component\\Tags'));
    }

    /** Disable native full-page cache before it can read or store a JD Learn response. */
    public function excludeJdLearnPageCache(SetCachingEvent $event): void
    {
        $app = $this->getApplication();
        $input = $app->getInput();
        $coursePage = $input->getCmd('option') === 'com_jlms';
        $taggedItems = $input->getCmd('option') === 'com_tags' && $input->getCmd('view') === 'tag';
        if ($app->isClient('site') && ($coursePage || $taggedItems)) {
            $event->addResult(false);
        }
    }

    /** Veto the native model before it can delete associations or the ACL tree. */
    public function guardCategoryModelDeletion(ModelBeforeDeleteEvent $event): void
    {
        $table = $event->getItem();
        if (
            $event->getContext() !== 'com_categories.category' || !$table instanceof Category
            || !$this->categoryDeletionBlocked((int) $table->id)
        ) {
            return;
        }

        $message = $this->categoryDeletionMessage();
        $table->setError($message);
        $this->getApplication()->enqueueMessage($message, 'error');
        $event->addResult(false);
    }

    /** Native Nested::delete removes the asset first; the table event must throw, not merely return false. */
    public function guardCategoryTableDeletion(TableBeforeDeleteEvent $event): void
    {
        $table = $event->getArgument('subject');
        if (
            $table instanceof Category
            && $this->categoryDeletionBlocked((int) $event->getArgument('pk'))
        ) {
            throw new \RuntimeException($this->categoryDeletionMessage(), 409);
        }
    }

    private function categoryDeletionBlocked(int $id): bool
    {
        if ($id < 2) {
            return false;
        }
        // The persisted category, rather than request input or the table object's
        // possibly stale extension property, determines whether the guard applies.
        return (new CategoryReassignmentService($this->getDatabase()))->blocksNativeDeletion($id);
    }

    private function categoryDeletionMessage(): string
    {
        $this->loadLanguage();
        return Text::_('PLG_SYSTEM_JLMSMENU_CATEGORY_DELETE_HAS_DEPENDENCIES');
    }

    public function prepareNativeAdministratorRoute(AfterRouteEvent $event): void
    {
        $app = $event->getApplication();
        $input = $app->getInput();
        if (
            $app->isClient('administrator') && $input->getCmd('option') === 'com_workflow'
            && $input->getCmd('extension') === 'com_jlms.course'
        ) {
            // Native workflow views translate the stored stage/transition keys in the active backend language.
            $app->getLanguage()->load('com_jlms', JPATH_ADMINISTRATOR)
                || $app->getLanguage()->load('com_jlms', JPATH_ADMINISTRATOR . '/components/com_jlms');
        }

        if (
            !$app->isClient('administrator') || $input->getMethod() !== 'POST'
            || $input->getCmd('option') !== 'com_fields' || $input->getCmd('view') !== 'fields'
            || $input->getCmd('task', '') !== '' || $input->getCmd('layout', 'default') !== 'default'
        ) {
            return;
        }

        $current = $input->get->getCmd('context');
        $selected = $input->post->getCmd('context');
        if (
            $current === $selected || !str_starts_with($current ?? '', 'com_jlms.')
            || !str_starts_with($selected ?? '', 'com_jlms.')
        ) {
            return;
        }
        $contexts = $app->bootComponent('com_jlms')->getContexts();
        if (!isset($contexts[$current], $contexts[$selected])) {
            return;
        }

        // Joomla's search form posts to the previous context in the URL.
        $app->redirect(Route::_('index.php?option=com_fields&view=fields&context=' . $selected, false), 303);
    }

    public function filterAdministratorMenu(PreprocessMenuItemsEvent $event): void
    {
        if ($event->getContext() !== 'com_menus.administrator.module') {
            return;
        }

        $user = $this->getApplication()->getIdentity();
        $items = $event->getItems();
        $filtered = [];

        $exclude = static function (object $item): void {
            if ($item instanceof \Joomla\CMS\Tree\NodeInterface) {
                $parent = $item->getParent();
                if ($parent instanceof \Joomla\CMS\Tree\NodeInterface) {
                    $parent->removeChild($item);
                }
            }
        };

        foreach ($items as $item) {
            $link = (string) ($item->link ?? '');
            $query = [];
            parse_str((string) parse_url(html_entity_decode($link, ENT_QUOTES | ENT_HTML5), PHP_URL_QUERY), $query);

            if (($query['option'] ?? '') !== 'com_jlms') {
                if (!$this->canManageNativeDestination($user, $query)) {
                    $exclude($item);
                    continue;
                }
                $filtered[] = $item;
                continue;
            }

            $view = (string) ($query['view'] ?? '');
            $allowed = match ($view) {
                'questionbank' => $user->authorise('jlms.quiz.manage', 'com_jlms'),
                'pathways' => $user->authorise('core.manage', 'com_jlms')
                    && $user->authorise('jlms.pathways.manage', 'com_jlms'),
                default => $user->authorise('core.manage', 'com_jlms'),
            };

            if ($allowed) {
                $filtered[] = $item;
            } else {
                $exclude($item);
            }
        }

        $event->updateItems($filtered);
    }

    private function canManageNativeDestination(object $user, array $query): bool
    {
        return match ($query['option'] ?? '') {
            'com_categories' => !str_starts_with((string) ($query['extension'] ?? ''), 'com_jlms.')
                || ($user->authorise('core.manage', 'com_categories')
                    && $user->authorise('core.manage', (string) $query['extension'])),
            'com_fields' => !str_starts_with((string) ($query['context'] ?? ''), 'com_jlms.')
                || ($user->authorise('core.manage', 'com_fields')
                    && $user->authorise('core.manage', (string) strtok((string) $query['context'], '.'))),
            'com_plugins' => (($query['filter']['folder'] ?? '') !== 'jlmsvideo'
                || $user->authorise('core.manage', 'com_plugins')),
            default => true,
        };
    }
}
