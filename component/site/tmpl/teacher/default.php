<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Site\Helper\CatalogCard;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;

$portrait = TeacherDisplay::portrait($this->profile);
$compact = $this->getLayout() === 'courses';
$profileUrl = Route::_('index.php?option=com_jlms&view=teacher&id=' . (int) $this->profile->id);
?>
<section id="jlms-teacher-profile"
    class="<?= $compact ? 'jlms-teacher-profile--compact' : 'jlms-teacher-profile--full' ?>">
 <a class="jlms-button jlms-button--text" href="<?= $compact ? $profileUrl
     : Route::_('index.php?option=com_jlms&view=teachers') ?>"><?=
     Text::_($compact ? 'COM_JLMS_TEACHER_PROFILE_ACTION' : 'COM_JLMS_TEACHERS') ?></a>
 <header class="jlms-teacher-profile__header">
 <?php if ($this->showPhoto) : ?>
  <div class="jlms-teacher-profile__portrait">
        <?php if ($portrait['image'] !== '') : ?>
   <img class="jlms-teacher-avatar" src="<?= $this->escape(Uri::root()
       . implode('/', array_map('rawurlencode', explode('/', $portrait['image'])))) ?>"
       alt="<?= $this->escape($portrait['alt']) ?>" width="112" height="112" decoding="async">
        <?php else : ?>
   <span class="jlms-teacher-avatar jlms-teacher-avatar--fallback" aria-hidden="true"><?=
       $this->escape($portrait['initials']) ?></span>
        <?php endif; ?>
  </div>
 <?php endif; ?>
  <div class="jlms-teacher-profile__heading">
 <?php if ($this->pageHeading !== '' && $this->pageHeading !== (string) $this->profile->title) : ?>
   <h1><?= $this->escape($this->pageHeading) ?></h1>
   <p><?= $this->escape($this->profile->title) ?></p>
 <?php else : ?>
   <h1><?= $this->escape($this->profile->title) ?></h1>
 <?php endif; ?>
 <?php if ($this->showCounts) : ?>
   <p><?= Text::plural('COM_JLMS_TEACHER_VISIBLE_COURSES', $this->courseCount) ?></p>
 <?php endif; ?>
 <?php if ($this->canEditProfile) : ?>
   <a class="jlms-button jlms-button--secondary" href="<?= Route::_('index.php?option=com_jlms&task=teacher.edit&id='
       . (int) $this->profile->id) ?>"><?= Text::_('COM_JLMS_TEACHER_EDIT_PROFILE') ?></a>
 <?php endif; ?>
  </div>
 </header>
 <?php if (!$compact) : ?>
  <div id="jlms-teacher-presentation"><?=
      $this->profile->bio /* Filtered before and after native content preparation. */ ?></div>
        <?php if ($this->profile->website !== '') : ?>
  <p id="jlms-teacher-website"><a href="<?= $this->escape($this->profile->website) ?>" rel="noreferrer"><?=
        Text::_('COM_JLMS_TEACHER_WEBSITE') ?></a></p>
        <?php endif; ?>
  <div id="jlms-teacher-fields">
        <?php foreach ($this->profile->fields as $field) : ?>
            <?php if ((string) $field->value === '') {
                continue;
            } ?>
            <?php if (TeacherDisplay::fieldShowsLabel($field)) : ?>
   <dl>
    <dt><?= $this->escape($field->label) ?></dt><dd><?= TeacherDisplay::fieldHtml($field) ?></dd>
   </dl>
            <?php else : ?>
   <div><?= TeacherDisplay::fieldHtml($field) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
  </div>
 <?php endif; ?>
 <h2><?= Text::_('COM_JLMS_TEACHER_COURSES') ?></h2>
 <?php if ($this->showSearch) :
        $filterAction = Route::_('index.php?option=com_jlms&view=teacher&id='
            . (int) $this->profile->id . ($compact ? '&layout=courses' : ''));
        parse_str((string) parse_url(html_entity_decode($filterAction, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY), $route);
        ?>
  <form id="jlms-teacher-courses-filters" class="jlms-teacher-search" action="<?= $filterAction ?>" method="get">
   <input type="hidden" name="option" value="com_jlms">
   <input type="hidden" name="view" value="teacher">
   <input type="hidden" name="id" value="<?= (int) $this->profile->id ?>">
        <?php if ($compact) : ?>
   <input type="hidden" name="layout" value="courses">
        <?php endif; ?>
        <?php if (!empty($route['Itemid'])) : ?>
   <input type="hidden" name="Itemid" value="<?= (int) $route['Itemid'] ?>">
        <?php endif; ?>
        <?php if (isset($route['lang']) && is_string($route['lang'])) : ?>
   <input type="hidden" name="lang" value="<?= $this->escape($route['lang']) ?>">
        <?php endif; ?>
   <label for="jlms-teacher-courses-search"><?= Text::_('COM_JLMS_CATALOG_SEARCH') ?></label>
   <input id="jlms-teacher-courses-search" type="search" name="filter[search]"
       value="<?= $this->escape($this->search) ?>">
   <button class="jlms-button jlms-button--secondary" type="submit"><?= Text::_('JSEARCH_FILTER_SUBMIT') ?></button>
   <a href="<?= $filterAction ?>"><?= Text::_('JSEARCH_FILTER_CLEAR') ?></a>
  </form>
 <?php endif; ?>
 <div id="jlms-teacher-courses" class="jlms-course-grid">
 <?php foreach ($this->items as $item) : ?>
  <article id="jlms-course-card-<?= (int) $item->id ?>" class="jlms-card jlms-course-card"
      data-course-id="<?= (int) $item->id ?>">
        <?php
        $cardHeading = 'h3';
        require CatalogCard::resolve(__DIR__); // courses/_catalog_card.php
        ?>
  </article>
 <?php endforeach; ?>
 <?php if (!$this->items) : ?>
  <p id="jlms-teacher-courses-empty"><?=
      Text::_($this->search !== '' ? 'COM_JLMS_TEACHER_NO_MATCHING_COURSES' : 'COM_JLMS_TEACHER_NO_COURSES') ?></p>
 <?php endif; ?>
 </div>
 <nav id="jlms-teacher-courses-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?=
     $this->pagination->getPagesLinks() ?></nav>
</section>
