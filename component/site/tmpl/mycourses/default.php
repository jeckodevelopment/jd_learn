<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Site\Helper\DashboardPartials;

$filterAction = Route::_('index.php?option=com_jlms&view=mycourses');
// A browser submitting a GET form replaces the action query string.
// Carry the router-selected context (not arbitrary request parameters).
parse_str((string) parse_url(html_entity_decode($filterAction, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY), $filterRoute);
?>
<section id="jlms-dashboard" class="jlms-dashboard jlms-my-courses-view">
 <?php $currentView = 'mycourses';
    require DashboardPartials::resolve('dashboard/_personal_navigation.php', __DIR__); ?>
 <header id="jlms-dashboard-header">
  <h1><?= $this->escape($this->pageHeading) ?></h1>
 </header>
 <nav data-jlms-progress-tabs aria-label="<?= $this->escape(Text::_('COM_JLMS_DASHBOARD_PROGRESS_FILTER')) ?>">
  <?php foreach (['all', 'not_started', 'in_progress', 'completed'] as $state) : ?>
   <a href="<?= Route::_('index.php?option=com_jlms&view=mycourses&filter[progress]=' . $state . '&limitstart=0') ?>"<?=
        $this->progressFilter === $state ? ' aria-current="page"' : '' ?>><?=
        Text::_(implode('_', ['COM', 'JLMS', 'DASHBOARD', strtoupper($state)])) ?></a>
  <?php endforeach; ?>
 </nav>
 <form id="jlms-dashboard-filters" method="get" action="<?= $filterAction ?>">
  <?= $this->progressForm->renderField('progress') ?>
  <input type="hidden" name="limitstart" value="0">
  <input type="hidden" name="option" value="com_jlms"><input type="hidden" name="view" value="mycourses">
  <?php if (!empty($filterRoute['Itemid'])) : ?>
   <input type="hidden" name="Itemid" value="<?= (int) $filterRoute['Itemid'] ?>">
  <?php endif; ?>
  <?php if (isset($filterRoute['lang']) && is_string($filterRoute['lang'])) : ?>
   <input type="hidden" name="lang" value="<?= $this->escape($filterRoute['lang']) ?>">
  <?php endif; ?>
  <button type="submit" class="btn btn-secondary"><?= Text::_('COM_JLMS_DASHBOARD_FILTER') ?></button>
 </form>
 <?php if ($this->pendingAdmissions) : ?>
  <section data-jlms-pending-admissions aria-label="<?= Text::_('COM_JLMS_DASHBOARD_PENDING_REQUESTS') ?>">
   <h2><?= Text::_('COM_JLMS_DASHBOARD_PENDING_REQUESTS') ?></h2>
   <p><?= Text::_('COM_JLMS_DASHBOARD_NEXT_PENDING') ?></p>
   <ul>
        <?php foreach ($this->pendingAdmissions as $pending) : ?>
    <li><a href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $pending['course_id']) ?>"><?=
          $this->escape($pending['title']) ?></a></li>
        <?php endforeach; ?>
   </ul>
  </section>
 <?php endif; ?>
 <?php require DashboardPartials::resolve('dashboard/_courses.php', __DIR__); ?>
 <nav id="jlms-dashboard-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
     ->getPagesLinks() ?></nav>
 <?php if ($this->items) :
        ?><a id="jlms-dashboard-catalog"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a><?php
 endif; ?>
</section>
