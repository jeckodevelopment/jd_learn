<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\PathwayArtwork;
?>
<section id="jlms-pathways" class="jlms-catalog jlms-pathways-catalog">
 <header id="jlms-pathways-header"><h1><?= $this->escape($this->pageHeading) ?></h1></header>
 <div id="jlms-pathway-grid" class="jlms-course-grid">
 <?php foreach ($this->items as $item) :
        $cover = PathwayArtwork::fromParams((string) ($item->params_json ?? '{}'));
        ?>
  <article id="jlms-pathway-<?= (int) $item->id ?>" class="jlms-card jlms-course-card jlms-pathway-card">
   <div class="jlms-pathway-card__cover">
        <?php if ($cover['image'] !== '') : ?>
    <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $cover['image']))))
    ?>" alt="<?=
       $this->escape($cover['alt']) ?>" loading="lazy" width="640" height="360" decoding="async">
        <?php else : ?>
    <span class="jlms-course-card__cover-placeholder" aria-hidden="true"></span>
        <?php endif; ?>
   </div>
   <div class="jlms-pathway-card__content">
    <p class="jlms-pathway-card__category"><?= $this->escape($item->category_title) ?></p>
    <h2 class="jlms-pathway-card__title"><a href="<?= Route::_('index.php?option=com_jlms&view=pathway&id='
        . (int) $item->id) ?>"><?= $this->escape($item->title) ?></a></h2>
        <?php if (trim(strip_tags((string) $item->description)) !== '') : ?>
     <p class="jlms-pathway-card__summary"><?=
        $this->escape(\Joomla\String\StringHelper::substr(trim(strip_tags((string) $item->description)), 0, 300)) ?></p>
        <?php endif; ?>
    <p class="jlms-pathway-card__meta"><?=
        Text::sprintf('COM_JLMS_PATHWAY_VISIBLE_COURSE_COUNT', $this->courseCounts[(int) $item->id] ?? 0)
    ?></p>
    <a class="jlms-pathway-card__action" href="<?= Route::_('index.php?option=com_jlms&view=pathway&id='
        . (int) $item->id) ?>"><?= Text::_('COM_JLMS_CATALOG_VIEW_PATHWAY') ?></a>
   </div>
  </article>
 <?php endforeach; ?>
 <?php if (!$this->items) :
        ?><p id="jlms-pathways-empty"><?= Text::_('COM_JLMS_PATHWAYS_EMPTY') ?></p><?php
 endif; ?>
 </div>
 <nav id="jlms-pathways-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
     ->getPagesLinks() ?></nav>
</section>
