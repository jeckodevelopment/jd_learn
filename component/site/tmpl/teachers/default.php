<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;
?>
<section id="jlms-teachers" class="jlms-catalog jlms-teachers-catalog">
 <header id="jlms-teachers-header"><h1><?= $this->escape($this->pageHeading) ?></h1></header>
 <?php if ($this->showSearch) :
        $filterAction = Route::_('index.php?option=com_jlms&view=teachers');
        parse_str((string) parse_url(html_entity_decode($filterAction, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY), $route);
        ?>
  <form id="jlms-teachers-filters" class="jlms-teacher-search" action="<?= $filterAction ?>" method="get">
   <input type="hidden" name="option" value="com_jlms">
   <input type="hidden" name="view" value="teachers">
        <?php if (!empty($route['Itemid'])) : ?>
   <input type="hidden" name="Itemid" value="<?= (int) $route['Itemid'] ?>">
        <?php endif; ?>
        <?php if (isset($route['lang']) && is_string($route['lang'])) : ?>
   <input type="hidden" name="lang" value="<?= $this->escape($route['lang']) ?>">
        <?php endif; ?>
   <label for="jlms-teachers-search"><?= Text::_('COM_JLMS_TEACHERS_SEARCH') ?></label>
   <input id="jlms-teachers-search" type="search" name="filter[search]" value="<?= $this->escape($this->search) ?>">
   <button class="jlms-button jlms-button--secondary" type="submit"><?= Text::_('JSEARCH_FILTER_SUBMIT') ?></button>
   <a href="<?= $filterAction ?>"><?= Text::_('JSEARCH_FILTER_CLEAR') ?></a>
  </form>
 <?php endif; ?>
 <div id="jlms-teacher-grid" class="jlms-course-grid">
 <?php foreach ($this->items as $teacher) :
        $portrait = TeacherDisplay::portrait($teacher);
        $summary = trim(strip_tags((string) ($teacher->bio ?? '')));
        $profileUrl = Route::_('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher->id);
        ?>
  <article class="jlms-card jlms-course-card jlms-teacher-card">
        <?php if ($this->showPhoto) : ?>
   <div class="jlms-teacher-card__cover">
            <?php if ($portrait['image'] !== '') : ?>
    <img class="jlms-teacher-avatar" src="<?= $this->escape(Uri::root()
        . implode('/', array_map('rawurlencode', explode('/', $portrait['image'])))) ?>"
        alt="<?= $this->escape($portrait['alt']) ?>" loading="lazy" width="112" height="112" decoding="async">
            <?php else : ?>
    <span class="jlms-teacher-avatar jlms-teacher-avatar--fallback" aria-hidden="true"><?=
        $this->escape($portrait['initials']) ?></span>
            <?php endif; ?>
   </div>
        <?php endif; ?>
   <div class="jlms-teacher-card__content">
    <h2 class="jlms-teacher-card__title"><a href="<?= $profileUrl ?>"><?= $this->escape($teacher->title) ?></a></h2>
        <?php if ($this->showSummary && $summary !== '') : ?>
    <p class="jlms-teacher-card__summary"><?=
        $this->escape(\Joomla\String\StringHelper::substr($summary, 0, 300)) ?></p>
        <?php endif; ?>
        <?php if ($this->showCounts) : ?>
    <p class="jlms-teacher-card__meta"><?=
        Text::sprintf('COM_JLMS_TEACHER_VISIBLE_COURSES', $this->courseCounts[(int) $teacher->id] ?? 0) ?></p>
        <?php endif; ?>
    <a class="jlms-button jlms-button--secondary" href="<?= $profileUrl ?>"><?=
        Text::_('COM_JLMS_TEACHER_PROFILE_ACTION') ?></a>
   </div>
  </article>
 <?php endforeach; ?>
 <?php if (!$this->items) : ?>
  <p id="jlms-teachers-empty"><?= Text::_('COM_JLMS_TEACHERS_EMPTY') ?></p>
 <?php endif; ?>
 </div>
 <nav id="jlms-teachers-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
     ->getPagesLinks() ?></nav>
</section>
