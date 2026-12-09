<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CategoryArtwork;
use Jlms\Component\Jlms\Site\Helper\CatalogCard;
$artwork = CategoryArtwork::fromParams((string) ($this->category->params ?? ''));
$gridListClass = $this->layout === 'list' ? ' jlms-course-grid--list' : '';
$anyTeacherLabel = Text::_('COM_JLMS_CATALOG_ANY_TEACHER');
$anyPathwayLabel = Text::_('COM_JLMS_CATALOG_ANY_PATHWAY');
$hasActiveCategoryFilters = $this->search !== ''
    || $this->tagId > 0
    || $this->difficulty !== ''
    || $this->duration !== ''
    || $this->available === '1'
    || $this->teacherId > 0
    || $this->pathwayId > 0;
$hasChildren = $this->showSubcategories && (int) $this->childrenPagination->total > 0;
$hasCourses = $this->showCourses && ((int) $this->pagination->total > 0
    || ($this->showFilters && $hasActiveCategoryFilters));
?>
<section id="jlms-category" class="jlms-category" data-category-id="<?= (int) $this->category->id ?>">
 <header id="jlms-category-header">
   <h1 id="jlms-category-title"><?= $this->escape($this->category->title) ?></h1></header>
 <?php if ((int) $this->category->parent_id > 1) : ?>
 <a href="<?= Route::_('index.php?option=com_jlms&view=category&id=' . (int) $this->category->parent_id) ?>"><?=
     Text::_('COM_JLMS_CATEGORIES') ?></a>
 <?php endif; ?>
 <?php if ($artwork['image'] !== '') : ?>
 <div class="jlms-category-cover"><img src="<?=
     $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $artwork['image'])))) ?>"
     alt="<?= $this->escape($artwork['alt']) ?>" width="640" height="360" decoding="async"></div>
 <?php endif; ?>
 <?php if (trim(strip_tags((string) ($this->category->description ?? ''))) !== '') : ?>
 <div id="jlms-category-description"><?= (string) ($this->category->description ?? '') ?></div>
 <?php else : ?>
 <div id="jlms-category-description" hidden></div>
 <?php endif; ?>
 <?php if ($this->showSubcategories) : ?>
 <section id="jlms-subcategories"<?= $hasChildren ? '' : ' hidden' ?>><h2><?= Text::_('COM_JLMS_SUBCATEGORIES') ?></h2>
  <ul id="jlms-subcategories-list" class="jlms-category-grid"><?php foreach ($this->children as $child) : ?>
   <li id="jlms-subcategory-<?=
       (int) $child->id ?>" class="jlms-card jlms-category-card jlms-subcategory"><span class="jlms-category-card__icon"
        aria-hidden="true"></span><a href="<?=
        Route::_('index.php?option=com_jlms&view=category&id=' . (int) $child->id) ?>"><?=
       $this->escape($child->title) ?></a></li>
                                                              <?php endforeach; ?></ul>
        <?php if (!$this->children) :
            ?><p id="jlms-subcategories-empty"><?= Text::_('COM_JLMS_NO_VISIBLE_CATEGORIES') ?></p><?php
        endif; ?>
  <nav id="jlms-subcategories-pagination" aria-label="<?=
      Text::_('COM_JLMS_SUBCATEGORIES') ?>"><?=
      $this->childrenPagination->getPagesLinks() ?></nav>
 </section>
 <?php endif; ?>
 <?php if ($this->showCourses) : ?>
 <section id="jlms-category-courses"<?= $hasCourses ? '' : ' hidden' ?>><h2><?= Text::_('COM_JLMS_COURSES') ?></h2>
   <p><?= Text::_('COM_JLMS_CATEGORY_DESCENDANT_COURSES') ?></p>
   <p><?= Text::sprintf('COM_JLMS_CATEGORY_VISIBLE_COURSE_COUNT', (int) $this->pagination->total) ?></p>
        <?php if ($this->showFilters) : ?>
            <?php
            $filterAction = Route::_('index.php?option=com_jlms&view=category&id=' . (int) $this->category->id);
            // GET form submission replaces the action query; retain the routed context.
            parse_str(
                (string) parse_url(html_entity_decode($filterAction, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY),
                $filterRoute
            );
            ?>
  <details class="jlms-catalog-disclosure"<?= $hasActiveCategoryFilters ? ' open' : '' ?>>
   <summary><?= Text::_('COM_JLMS_CATALOG_FILTERS_HEADING') ?></summary>
  <form id="jlms-category-catalog-filters" method="get" action="<?= $filterAction ?>">
   <input type="hidden" name="option"
value="com_jlms"><input type="hidden"
name="view"
value="category"><input type="hidden"
name="id"
value="<?= (int) $this->category->id ?>">
            <?php if (!empty($filterRoute['Itemid'])) : ?>
   <input type="hidden" name="Itemid" value="<?= (int) $filterRoute['Itemid'] ?>">
            <?php endif; ?>
            <?php if (isset($filterRoute['lang']) && is_string($filterRoute['lang'])) : ?>
   <input type="hidden" name="lang" value="<?= $this->escape($filterRoute['lang']) ?>">
            <?php endif; ?>
   <label for="jlms-category-catalog-search"><?= Text::_('COM_JLMS_CATALOG_SEARCH') ?></label>
   <input id="jlms-category-catalog-search" type="search" name="filter[search]" value="<?=
       $this->escape($this->search) ?>" maxlength="100">
            <?php if ($this->showOrder) : ?>
   <label for="jlms-category-catalog-order"><?= Text::_('COM_JLMS_CATALOG_ORDER') ?></label>
   <select id="jlms-category-catalog-order" name="filter[order]"><option value="editorial"<?=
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
   <label for="jlms-category-catalog-tag"><?= Text::_('COM_JLMS_CATALOG_TAG') ?></label>
   <select id="jlms-category-catalog-tag" name="filter[tag_id]">
   <option value="0"><?= Text::_('COM_JLMS_CATALOG_ALL_TAGS') ?></option><?php foreach ($this->tags as $tag) :
        $selectedTag = $this->tagId === (int) $tag->id ? ' selected' : '';
        ?><option value="<?= (int) $tag->id ?>"<?= $selectedTag ?>><?= $this->escape($tag->title) ?></option><?php
                     endforeach; ?></select>
<label for="jlms-category-catalog-difficulty"><?= Text::_('COM_JLMS_CATALOG_DIFFICULTY') ?></label>
   <select id="jlms-category-catalog-difficulty" name="filter[difficulty]"><option value=""><?=
       Text::_('COM_JLMS_CATALOG_ANY_DIFFICULTY') ?></option><option value="beginner"<?=
       $this->difficulty === 'beginner' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_BEGINNER') ?></option><option value="intermediate"<?=
       $this->difficulty === 'intermediate' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_INTERMEDIATE') ?></option><option value="advanced"<?=
       $this->difficulty === 'advanced' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_ADVANCED') ?></option></select>
   <label for="jlms-category-catalog-duration"><?= Text::_('COM_JLMS_CATALOG_DURATION') ?></label>
   <select id="jlms-category-catalog-duration" name="filter[duration]"><option value=""><?=
       Text::_('COM_JLMS_CATALOG_ANY_DURATION') ?></option><option value="under-30"<?=
       $this->duration === 'under-30' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_UNDER_30') ?></option><option value="30-60"<?=
       $this->duration === '30-60' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_30_60') ?></option><option value="61-120"<?=
       $this->duration === '61-120' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_61_120') ?></option><option value="over-120"<?=
       $this->duration === 'over-120' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_OVER_120') ?></option></select>
   <label for="jlms-category-catalog-available"><?= Text::_('COM_JLMS_CATALOG_AVAILABLE_ONLY') ?></label>
   <input id="jlms-category-catalog-available" type="checkbox" name="filter[available]" value="1"<?=
       $this->available === '1' ? ' checked' : '' ?>>
   <label for="jlms-category-catalog-layout"><?= Text::_('COM_JLMS_CATALOG_LAYOUT') ?></label>
   <select id="jlms-category-catalog-layout" name="filter[layout]"><option value="grid"<?=
       $this->layout === 'grid' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_LAYOUT_GRID') ?></option><option value="list"<?=
       $this->layout === 'list' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_LAYOUT_LIST') ?></option></select>
   <label for="jlms-category-catalog-teacher"><?= Text::_('COM_JLMS_CATALOG_TEACHER') ?></label>
   <select id="jlms-category-catalog-teacher" name="filter[teacher_id]">
   <option value="0"><?= $anyTeacherLabel ?></option><?php foreach ($this->teachers as $teacher) :
        $selectedTeacher = $this->teacherId === (int) $teacher->id ? ' selected' : '';
        $teacherTitle = $this->escape($teacher->title);
        ?><option value="<?= (int) $teacher->id ?>"<?= $selectedTeacher ?>><?= $teacherTitle ?></option><?php
                     endforeach; ?></select>
   <label for="jlms-category-catalog-pathway"><?= Text::_('COM_JLMS_CATALOG_PATHWAY') ?></label>
   <select id="jlms-category-catalog-pathway" name="filter[pathway_id]">
   <option value="0"><?= $anyPathwayLabel ?></option><?php foreach ($this->pathways as $pathway) :
        $selectedPathway = $this->pathwayId === (int) $pathway->id ? ' selected' : '';
        $pathwayTitle = $this->escape($pathway->title);
        ?><option value="<?= (int) $pathway->id ?>"<?= $selectedPathway ?>><?= $pathwayTitle ?></option><?php
                     endforeach; ?></select>
   <button type="submit"><?= Text::_('COM_JLMS_CATALOG_APPLY') ?></button>
  </form>
  </details>
        <?php endif; ?>
  <div id="jlms-category-course-grid" class="jlms-course-grid<?= $gridListClass ?>"
   data-layout="<?= $this->escape($this->layout) ?>"><?php foreach ($this->items as $item) : ?>
   <article id="jlms-course-card-<?=
       (int) $item->id ?>" class="jlms-card jlms-course-card" data-course-id="<?=
       (int) $item->id ?>">
        <?php
        $cardHeading = 'h3';
        require CatalogCard::resolve(__DIR__); // courses/_catalog_card.php
        ?>
   </article>
                <?php endforeach; ?></div>
        <?php if (!$this->items) :
            ?><p id="jlms-category-courses-empty"><?= Text::_('COM_JLMS_NO_PUBLISHED_COURSES') ?></p>
            <?php if ($this->showFilters && $hasActiveCategoryFilters) : ?>
    <p id="jlms-category-clear-filters"><a href="<?=
        Route::_('index.php?option=com_jlms&view=category&id=' . (int) $this->category->id) ?>"><?=
        Text::_('COM_JLMS_CATALOG_CLEAR_FILTERS') ?></a></p>
            <?php endif; ?>
        <?php endif; ?>
  <nav id="jlms-category-courses-pagination" aria-label="<?=
      Text::_('COM_JLMS_PAGINATION') ?>"><?=
      $this->pagination->getPagesLinks() ?></nav>
 </section>
 <?php endif; ?>
 <?php if (!$hasChildren && !$hasCourses) : ?>
 <p id="jlms-category-empty"><?= Text::_('COM_JLMS_CATEGORY_EMPTY') ?></p>
 <?php endif; ?>
 <a id="jlms-category-back" href="<?=
     Route::_('index.php?option=com_jlms&view=categories') ?>"><?=
     Text::_('COM_JLMS_CATEGORIES') ?></a>
</section>
