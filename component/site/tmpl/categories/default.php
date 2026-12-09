<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CategoryArtwork;
?>
<section id="jlms-categories" class="jlms-categories">
 <header id="jlms-categories-header"><h1><?= $this->escape($this->pageHeading) ?><?php if ($this->parent) :
        ?>: <?= $this->escape($this->parent->title) ?><?php
                                         endif; ?></h1></header>
 <div id="jlms-categories-description"><p><?= Text::_('COM_JLMS_CATEGORIES_INTRO') ?></p></div>
 <div id="jlms-categories-list" class="jlms-category-grid">
 <?php foreach ($this->items as $item) :
        $artwork = CategoryArtwork::fromParams((string) ($item->params ?? ''));
        ?>
  <article id="jlms-category-card-<?= (int) $item
      ->id ?>" class="jlms-card jlms-category-card" data-category-id="<?= (int) $item->id ?>">
        <?php if ($artwork['image'] !== '') : ?>
    <div class="jlms-category-card__cover"><img src="<?=
        $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $artwork['image'])))) ?>"
        alt="<?= $this->escape($artwork['alt']) ?>" loading="lazy" width="640" height="360" decoding="async"></div>
        <?php else : ?>
    <span class="jlms-category-card__icon" aria-hidden="true"></span>
        <?php endif; ?>
   <h2 class="jlms-category-card__title"><a href="<?= Route::_('index.php?option=com_jlms&view=category&id='
       . (int) $item->id) ?>"><?= $this->escape($item->title) ?></a></h2>
        <?php if (trim(strip_tags((string) $item->description)) !== '') : ?>
   <p class="jlms-category-card__description"><?= $this
       ->escape(\Joomla\String\StringHelper::substr(strip_tags((string) $item->description), 0, 300)) ?></p>
        <?php endif; ?>
   <p class="jlms-category-card__meta"><?=
        Text::sprintf('COM_JLMS_CATEGORY_VISIBLE_COURSE_COUNT', $this->courseCounts[(int) $item->id] ?? 0)
    ?></p>
  </article>
 <?php endforeach; ?>
 <?php if (!$this->items) :
        ?><p id="jlms-categories-empty"><?= Text::_('COM_JLMS_NO_VISIBLE_CATEGORIES') ?></p><?php
 endif; ?>
 </div>
 <nav id="jlms-categories-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
     ->getPagesLinks() ?></nav>
 <?php if ($this->parent) :
        ?><a id="jlms-categories-parent" href="<?= Route::_('index.php?option=com_jlms&view=category&id='
            . (int) $this->parent->id) ?>"><?= $this->escape($this->parent->title) ?></a><?php
 endif; ?>
 <a id="jlms-categories-catalog"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a>
</section>
