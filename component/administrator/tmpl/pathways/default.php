<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

$this->getDocument()->getWebAssetManager()->useScript('com_jlms.searchFilterLabels');
$this->getDocument()->getWebAssetManager()->addInlineStyle(<<<'CSS'
#jlms-admin-pathways tbody td:nth-child(2) {
    overflow-wrap: anywhere;
}

@media (max-width: 767.98px) {
    body.com_jlms.view-pathways #header .header-title,
    body.com_jlms.view-pathways #header .container-title {
        min-inline-size: 0;
    }

    body.com_jlms.view-pathways #header .page-title {
        white-space: normal;
        overflow-wrap: anywhere;
    }
}
CSS);

$order = $this->escape($this->state->get('list.ordering', 'p.title'));
$direction = $this->escape($this->state->get('list.direction', 'ASC'));
?>
<form action="<?= Route::_('index.php?option=com_jlms&view=pathways') ?>" method="post" id="adminForm" name="adminForm">
 <section id="jlms-admin-pathways"
    data-jlms-remove-filter="<?= $this->escape(Text::_('COM_JLMS_FILTER_REMOVE_ITEM')) ?>">
  <?= LayoutHelper::render('joomla.searchtools.default', ['view' => $this]) ?>
  <table class="table">
   <caption class="visually-hidden"><?= Text::_('COM_JLMS_PATHWAYS') ?></caption>
   <thead>
    <tr>
     <th scope="col" class="w-1 text-center"><?= HTMLHelper::_('grid.checkall') ?></th>
     <th scope="col"><?= HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'p.title', $direction, $order) ?></th>
     <th scope="col" class="d-none d-md-table-cell"><?=
        HTMLHelper::_('searchtools.sort', 'JCATEGORY', 'category_title', $direction, $order) ?></th>
     <th scope="col" class="w-10"><?=
        HTMLHelper::_('searchtools.sort', 'JSTATUS', 'p.state', $direction, $order) ?></th>
     <th scope="col" class="d-none d-md-table-cell"><?=
        HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ACCESS', 'access_title', $direction, $order) ?></th>
     <th scope="col" class="d-none d-md-table-cell"><?=
        HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_LANGUAGE', 'p.language', $direction, $order) ?></th>
     <th scope="col" class="d-none d-md-table-cell"><?=
        HTMLHelper::_('searchtools.sort', 'COM_JLMS_REVISION', 'p.revision', $direction, $order) ?></th>
    </tr>
   </thead>
   <tbody>
   <?php foreach ($this->items as $i => $item) : ?>
    <tr>
     <td class="text-center">
        <?php if ($this->stateFilter === 'trashed' || isset($this->stateSelectableIds[(int) $item->id])) : ?>
            <?= HTMLHelper::_('grid.id', $i, (int) $item->id) ?>
        <?php else : ?>
        <span class="icon-lock" aria-hidden="true"
          title="<?= $this->escape(Text::_('COM_JLMS_PATHWAY_STATE_UNAVAILABLE')) ?>"></span>
        <span class="visually-hidden"><?= Text::_('COM_JLMS_PATHWAY_STATE_UNAVAILABLE') ?></span>
        <?php endif; ?>
     </td>
     <td>
      <a href="<?= Route::_('index.php?option=com_jlms&task=pathway.edit&id=' . (int) $item->id) ?>"><?=
        $this->escape($item->title) ?></a>
      <div class="small text-muted">#<?= (int) $item->id ?></div>
     </td>
     <td class="d-none d-md-table-cell"><?= $this->escape((string) ($item->category_title ?? '')) ?></td>
     <td>
        <?= Text::_(match ((int) $item->state) {
            1 => 'JPUBLISHED',
            2 => 'JARCHIVED',
            -2 => 'JTRASHED',
            default => 'JUNPUBLISHED',
        }) ?>
     </td>
     <td class="d-none d-md-table-cell"><?= $this->escape((string) ($item->access_title ?? '')) ?></td>
     <td class="d-none d-md-table-cell"><?= $this->escape((string) $item->language) ?></td>
     <td class="d-none d-md-table-cell"><?= (int) $item->revision ?></td>
    </tr>
   <?php endforeach; ?>
   </tbody>
  </table>
  <?= $this->pagination->getListFooter() ?>
 </section>
 <input type="hidden" name="task" value="">
 <input type="hidden" name="boxchecked" value="0"><?= HTMLHelper::_('form.token') ?>
</form>
