<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Site\Helper\CatalogCard;
$catalogBase = 'index.php?option=com_jlms&view=courses'
    . ($this->catalogMenuId > 0 ? '&Itemid=' . $this->catalogMenuId : '');
$filterAction = Route::_($catalogBase . ($this->categoryId ? '&catid=' . (int) $this->categoryId : ''));
$tagUnavailable = $this->showFilters && $this->tagId > 0
    && !in_array($this->tagId, array_map(static fn ($tag): int => (int) $tag->id, $this->tags), true);
?>
<section id="jlms-courses" class="jlms-catalog">
 <header id="jlms-catalog-header">
  <h1><?= $this->escape($this->pageHeading) ?></h1>
    <?php if ($this->showCategoriesLink) : ?>
  <a id="jlms-catalog-categories" href="<?= Route::_('index.php?option=com_jlms&view=categories') ?>"><?=
     Text::_('COM_JLMS_CATEGORIES') ?></a>
    <?php endif; ?>
    <?php if ($this->showPathwaysLink) : ?>
  <a id="jlms-catalog-pathways" href="<?= Route::_('index.php?option=com_jlms&view=pathways') ?>"><?=
     Text::_('COM_JLMS_PATHWAYS') ?></a>
    <?php endif; ?>
 </header>
    <?php if ($this->catalogIntro !== '') : ?>
  <div class="jlms-catalog-intro"><?= $this->catalogIntro ?></div>
    <?php endif; ?>
 <?php if ($this->loadFailed) : ?>
 <div id="jlms-catalog-load-error" class="alert alert-warning" role="alert">
  <p><?= Text::_('COM_JLMS_CATALOG_LOAD_ERROR') ?></p>
  <a id="jlms-catalog-retry" href="<?=
      $this->escape(Uri::getInstance()->toString(['path', 'query'])) ?>"><?=
      Text::_('COM_JLMS_CATALOG_RETRY') ?></a>
 </div>
 <?php else : ?>
     <?php if ($this->showFilters) : ?>
            <?php
            // GET submission replaces the action query. SEF may encode the menu
            // in the path instead of Itemid; also retain the verified active ID.
            parse_str(
                (string) parse_url(html_entity_decode($filterAction, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY),
                $filterRoute
            );
            ?>
 <details class="jlms-catalog-disclosure"<?= $this->filtersActive ? ' open' : '' ?>>
  <summary><?= Text::_('COM_JLMS_CATALOG_FILTERS_HEADING') ?></summary>
 <form id="jlms-catalog-filters" method="get" action="<?= $filterAction ?>">
  <input type="hidden" name="option" value="com_jlms"><input type="hidden" name="view" value="courses">
            <?php $filterMenuId = $this->catalogMenuId ?: (int) ($filterRoute['Itemid'] ?? 0); ?>
            <?php if ($filterMenuId > 0) : ?>
   <input type="hidden" name="Itemid" value="<?= $filterMenuId ?>">
            <?php endif; ?>
            <?php if (isset($filterRoute['lang']) && is_string($filterRoute['lang'])) : ?>
   <input type="hidden" name="lang" value="<?= $this->escape($filterRoute['lang']) ?>">
            <?php endif; ?>
            <?php if ($this->categoryId) :
                ?><input type="hidden" name="catid" value="<?= $this->categoryId ?>"><?php
            endif; ?>
            <?php if ($this->showCategory) : ?>
  <label for="jlms-catalog-category"><?= Text::_('COM_JLMS_CATALOG_CATEGORY') ?></label>
  <select id="jlms-catalog-category" name="filter[category_id]">
   <option value="0"><?= Text::_('COM_JLMS_CATALOG_ALL_CATEGORIES') ?></option>
                <?php foreach ($this->categories as $category) : ?>
   <option value="<?=
       (int) $category->id ?>"<?=
       $this->categoryChoice === (int) $category->id ? ' selected' : '' ?>><?=
       $this->escape($category->title) ?></option>
                <?php endforeach; ?>
  </select>
            <?php endif; ?>
  <label for="jlms-catalog-search"><?= Text::_('COM_JLMS_CATALOG_SEARCH') ?></label>
  <input id="jlms-catalog-search"
    type="search"
    name="filter[search]"
    value="<?= $this->escape($this->search) ?>"
    maxlength="100">
            <?php if ($this->showOrder) : ?>
  <label for="jlms-catalog-order"><?= Text::_('COM_JLMS_CATALOG_ORDER') ?></label>
  <select id="jlms-catalog-order" name="filter[order]"><option value="editorial"<?=
      $this->order === 'editorial' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_ORDER_EDITORIAL') ?></option><option value="recent"<?=
      $this->order === 'recent' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_ORDER_RECENT') ?></option><option value="title"<?=
      $this->order === 'title' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_ORDER_TITLE') ?></option><option value="duration"<?=
      $this->order === 'duration' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_ORDER_DURATION') ?></option><option value="published"<?=
      $this->order === 'published' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_ORDER_PUBLISHED') ?></option></select>
            <?php endif; ?>
  <label for="jlms-catalog-tag"><?= Text::_('COM_JLMS_CATALOG_TAG') ?></label>
  <select id="jlms-catalog-tag" name="filter[tag_id]"><option value="0"><?=
       Text::_('COM_JLMS_CATALOG_ALL_TAGS') ?></option><?php if ($tagUnavailable) :
        ?><option value="" selected disabled><?= Text::_('COM_JLMS_CATALOG_TAG_UNAVAILABLE') ?></option><?php
       endif; ?><?php foreach ($this->tags as $tag) :
    ?><option value="<?= (int) $tag->id ?>"<?= $this->tagId === (int) $tag->id ? ' selected' : '' ?>><?= $this
            ->escape($tag->title) ?></option><?php
       endforeach; ?></select>
<label for="jlms-catalog-difficulty"><?= Text::_('COM_JLMS_CATALOG_DIFFICULTY') ?></label>
  <select id="jlms-catalog-difficulty" name="filter[difficulty]"><option value=""><?=
      Text::_('COM_JLMS_CATALOG_ANY_DIFFICULTY') ?></option><option value="beginner"<?=
      $this->difficulty === 'beginner' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DIFFICULTY_BEGINNER') ?></option><option value="intermediate"<?=
      $this->difficulty === 'intermediate' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DIFFICULTY_INTERMEDIATE') ?></option><option value="advanced"<?=
      $this->difficulty === 'advanced' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DIFFICULTY_ADVANCED') ?></option></select>
  <label for="jlms-catalog-duration"><?= Text::_('COM_JLMS_CATALOG_DURATION') ?></label>
  <select id="jlms-catalog-duration" name="filter[duration]"><option value=""><?=
      Text::_('COM_JLMS_CATALOG_ANY_DURATION') ?></option><option value="under-30"<?=
      $this->duration === 'under-30' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DURATION_UNDER_30') ?></option><option value="30-60"<?=
      $this->duration === '30-60' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DURATION_30_60') ?></option><option value="61-120"<?=
      $this->duration === '61-120' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DURATION_61_120') ?></option><option value="over-120"<?=
      $this->duration === 'over-120' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_DURATION_OVER_120') ?></option></select>
  <label for="jlms-catalog-available"><?= Text::_('COM_JLMS_CATALOG_AVAILABLE_ONLY') ?></label>
  <input id="jlms-catalog-available"
    type="checkbox"
    name="filter[available]"
    value="1"<?= $this->available === '1' ? ' checked' : '' ?>>
  <label for="jlms-catalog-layout"><?= Text::_('COM_JLMS_CATALOG_LAYOUT') ?></label>
  <select id="jlms-catalog-layout" name="filter[layout]"><option value="grid"<?=
      $this->layout === 'grid' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_LAYOUT_GRID') ?></option><option value="list"<?=
      $this->layout === 'list' ? ' selected' : '' ?>><?=
      Text::_('COM_JLMS_CATALOG_LAYOUT_LIST') ?></option></select>
  <label for="jlms-catalog-teacher"><?= Text::_('COM_JLMS_CATALOG_TEACHER') ?></label>
  <select id="jlms-catalog-teacher" name="filter[teacher_id]"><option value="0"><?=
       Text::_('COM_JLMS_CATALOG_ANY_TEACHER') ?></option><?php foreach ($this->teachers as $teacher) :
    ?><option value="<?= (int) $teacher->id ?>"<?= $this->teacherId === (int) $teacher->id ? ' selected'
            : '' ?>><?= $this->escape($teacher->title) ?></option><?php
       endforeach; ?></select>
  <label for="jlms-catalog-pathway"><?= Text::_('COM_JLMS_CATALOG_PATHWAY') ?></label>
  <select id="jlms-catalog-pathway" name="filter[pathway_id]"><option value="0"><?=
       Text::_('COM_JLMS_CATALOG_ANY_PATHWAY') ?></option><?php foreach ($this->pathways as $pathway) :
    ?><option value="<?= (int) $pathway->id ?>"<?= $this->pathwayId === (int) $pathway->id ? ' selected'
            : '' ?>><?= $this->escape($pathway->title) ?></option><?php
       endforeach; ?></select>
  <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_CATALOG_APPLY') ?></button>
 </form>
            <?php if ($this->filtersActive) : ?>
  <p id="jlms-catalog-clear-filters"><a
    href="<?= $filterAction ?>"><?= Text::_('COM_JLMS_CATALOG_CLEAR_FILTERS') ?></a></p>
            <?php endif; ?>
 </details>
     <?php endif; ?>
     <?php if ($this->categoryId) :
            ?><p id="jlms-category-filter"><?= Text::_('COM_JLMS_CATEGORY_FILTER_ACTIVE') ?> <a href="<?=
                 Route::_($catalogBase) ?>"><?=
                 Text::_('COM_JLMS_ALL_COURSES') ?></a></p><?php
     endif; ?>
 <div id="jlms-course-grid"
    class="jlms-course-grid<?= $this->layout === 'list' ? ' jlms-course-grid--list' : '' ?>"
    data-layout="<?= $this->escape($this->layout) ?>">
     <?php foreach ($this->items as $item) : ?>
  <article id="jlms-course-card-<?= (int) $item->id ?>"
    class="jlms-card jlms-course-card"
    data-course-id="<?= (int) $item->id ?>">
            <?php
            $cardHeading = 'h2';
            require CatalogCard::resolve(__DIR__); // courses/_catalog_card.php
            ?>
  </article>
     <?php endforeach; ?>
     <?php if (!$this->items) : ?>
  <p id="jlms-catalog-empty"><?= Text::_($tagUnavailable ? 'COM_JLMS_CATALOG_TAG_UNAVAILABLE' : 'COM_JLMS_NO_PUBLISHED_COURSES') ?></p>
     <?php endif; ?>
 </div>
 <nav id="jlms-catalog-pagination"
    aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination->getPagesLinks() ?></nav>
 <?php endif; ?>
</section>
