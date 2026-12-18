<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Pathways;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\User\User;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public $pagination;
    public $state;
    public $filterForm;
    public $activeFilters;
    public string $stateFilter = 'active';
    public array $stateSelectableIds = [];

    public function display($tpl = null)
    {
        $actor = new User((int) Factory::getApplication()->getIdentity()->id);
        $actor->clearAccessRights();
        if (
            !$actor->id
            || $actor->block
            || !$actor->authorise('core.manage', 'com_jlms')
            || !$actor->authorise('jlms.pathways.manage', 'com_jlms')
        ) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        $model = $this->getModel();
        $this->state = $model->getState();
        $this->stateFilter = (string) ($this->state->get('filter.pathway_state') ?: 'active');
        $this->filterForm = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');

        ToolbarHelper::title(Text::_('COM_JLMS_PATHWAYS'), 'map-signs');
        if ($actor->authorise('core.create', 'com_jlms')) {
            ToolbarHelper::addNew('pathway.add');
        }
        if ($actor->authorise('core.edit.state', 'com_jlms')) {
            if ($this->stateFilter === 'trashed') {
                ToolbarHelper::custom('pathway.restore', 'refresh', 'refresh', 'COM_JLMS_RESTORE', true);
                if ($actor->authorise('core.delete', 'com_jlms')) {
                    ToolbarHelper::deleteList('COM_JLMS_PATHWAY_PURGE_CONFIRM', 'pathway.purge');
                }
            } else {
                foreach ($this->items as $item) {
                    $id = (int) $item->id;
                    $asset = 'com_jlms.pathway.' . $id;
                    $checkout = (int) $item->checked_out;
                    if (
                        $actor->authorise('core.edit', $asset) && $actor->authorise('core.edit.state', $asset)
                        && ($checkout === 0 || $checkout === (int) $actor->id)
                    ) {
                        $this->stateSelectableIds[$id] = true;
                    }
                }
                ToolbarHelper::publish('pathway.publish', 'JTOOLBAR_PUBLISH', true);
                ToolbarHelper::unpublish('pathway.unpublish', 'JTOOLBAR_UNPUBLISH', true);
                ToolbarHelper::archiveList('pathway.archive');
                ToolbarHelper::trash('pathway.trash');
            }
        }
        ToolbarHelper::help('pathways', true);

        parent::display($tpl);
    }
}
