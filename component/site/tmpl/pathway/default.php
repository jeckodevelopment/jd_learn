<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\PathwayArtwork;

$pathway = $this->item['pathway'];
$cover = PathwayArtwork::fromParams((string) ($pathway->params_json ?? '{}'));
?>
<article id="jlms-pathway" class="jlms-course-page jlms-pathway-page">
 <header id="jlms-pathway-header">
  <a id="jlms-pathway-catalog" href="<?= Route::_('index.php?option=com_jlms&view=pathways') ?>"><?=
      Text::_('COM_JLMS_PATHWAYS') ?></a>
  <h1><?= $this->escape($pathway->title) ?></h1>
  <p><?= $this->escape($pathway->category_title) ?></p>
  <?php if ($cover['image'] !== '') : ?>
   <div id="jlms-pathway-cover" class="jlms-pathway-cover"><img src="<?=
        $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $cover['image'])))) ?>" alt="<?=
        $this->escape($cover['alt']) ?>" width="640" height="360" decoding="async"></div>
  <?php endif; ?>
  <?php if (trim(strip_tags((string) $pathway->description)) !== '') : ?>
   <div class="jlms-pathway-description content"><?= $pathway->description ?></div>
  <?php endif; ?>
  <p id="jlms-pathway-course-count"><?=
       Text::sprintf('COM_JLMS_PATHWAY_COURSE_COUNT', (int) $this->item['required_courses']) ?></p>
  <?php if (!$this->isGuest && $this->item['progress'] !== null) : ?>
   <label for="jlms-pathway-progress"><?=
        Text::_('COM_JLMS_PATHWAY_PROGRESS') ?>: <?=
        (int) $this->item['progress'] ?>%</label>
   <progress id="jlms-pathway-progress"
    max="100"
    value="<?= (int) $this->item['progress'] ?>"><?= (int) $this->item['progress'] ?>%</progress>
        <?php if ($this->item['has_unavailable_courses']) :
            ?><p id="jlms-pathway-unavailable"><?= Text::_('COM_JLMS_PATHWAY_HAS_UNAVAILABLE') ?></p><?php
        endif; ?>
  <?php endif; ?>
 </header>
 <section id="jlms-pathway-sequence" aria-labelledby="jlms-pathway-sequence-title">
  <h2 id="jlms-pathway-sequence-title"><?= Text::_('COM_JLMS_PATHWAY_COURSES') ?></h2>
  <p class="jlms-pathway-sequence__intro"><?= Text::_('COM_JLMS_PATHWAY_SEQUENCE_INFO') ?></p>
  <?php $timelineStart = $this->pagination?->limitstart ?? 0; ?>
  <ol id="jlms-pathway-courses" class="jlms-pathway-timeline" start="<?= (int) $timelineStart + 1 ?>">
  <?php foreach (array_slice($this->item['courses'], $timelineStart, 20, true) as $index => $course) : ?>
   <li class="jlms-pathway-timeline__item"
        <?php if ($course['id'] !== null) : ?>
        id="jlms-pathway-course-<?= (int) $course['id'] ?>"
        <?php endif; ?>
   >
    <div class="jlms-card jlms-pathway-timeline__card">
     <p class="jlms-pathway-timeline__step"><?= Text::sprintf('COM_JLMS_PATHWAY_STEP', (int) $index + 1) ?></p>
        <?php if ($course['id'] !== null) : ?>
            <?php if (!empty($course['image'])) : ?>
       <img class="jlms-pathway-timeline__image" src="<?=
           $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $course['image'])))) ?>"
           alt="<?= $this->escape($course['image_alt']) ?>" loading="lazy" width="640" height="360" decoding="async">
            <?php endif; ?>
      <h3 class="jlms-pathway-timeline__title"><a href="<?=
           Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course['id']) ?>"><?=
           $this->escape($course['title']) ?></a></h3>
            <?php if (trim((string) ($course['summary'] ?? '')) !== '') :
                ?><p class="jlms-pathway-timeline__summary"><?=
                     $this->escape(\Joomla\String\StringHelper::substr((string) $course['summary'], 0, 300)) ?></p><?php
            endif; ?>
            <?php if (!empty($course['teachers'])) : ?>
             <p class="jlms-pathway-timeline__teachers">
                <?php foreach ($course['teachers'] as $teacher) : ?>
                 <a href="<?= Route::_('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>"><?=
                     $this->escape($teacher['title']) ?></a>
                <?php endforeach; ?>
             </p>
            <?php endif; ?>
            <?php if (!empty($course['estimated_minutes'])) : ?>
             <p><?= Text::sprintf('COM_JLMS_COURSE_DURATION_VALUE', (int) $course['estimated_minutes']) ?></p>
            <?php endif; ?>
            <?php if (!empty($course['lesson_count'])) : ?>
             <p><?= Text::sprintf('COM_JLMS_PATHWAY_LESSON_COUNT', (int) $course['lesson_count']) ?></p>
            <?php endif; ?>
            <?php if (!$this->isGuest && !empty($course['enrollment_id']) && $course['access'] === 'available') : ?>
             <a class="jlms-pathway-timeline__action" href="<?=
                 Route::_('index.php?option=com_jlms&task=enrollment.resume&id='
                     . (int) $course['enrollment_id']) ?>"><?=
                 Text::_($course['learning_state'] === 'completed'
                     ? 'COM_JLMS_DASHBOARD_REVIEW' : 'COM_JLMS_DASHBOARD_RESUME') ?></a>
            <?php else : ?>
             <a class="jlms-pathway-timeline__action" href="<?=
                 Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course['id']) ?>"><?=
                 Text::_('COM_JLMS_CATALOG_VIEW_COURSE') ?></a>
            <?php endif; ?>
            <?php if (!$this->isGuest) :
                $stateKey = match ($course['learning_state']) {
                    'completed' => 'COM_JLMS_PATHWAY_COURSE_STATE_COMPLETED',
                    'in_progress' => 'COM_JLMS_PATHWAY_COURSE_STATE_IN_PROGRESS',
                    'not_started' => 'COM_JLMS_PATHWAY_COURSE_STATE_NOT_STARTED',
                    default => 'COM_JLMS_PATHWAY_COURSE_STATE_NOT_ENROLLED',
                };
                $courseDisplayState = match ($course['learning_state']) {
                    'completed' => 'success',
                    'in_progress' => 'active',
                    default => 'neutral',
                };
    ?>
       <p class="jlms-pathway-timeline__state"
          data-jlms-state-display="<?= $courseDisplayState ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
                <?= Text::_($stateKey) ?></p>
                <?php if (
                $course['access'] === 'available' && $course['learning_state'] !== 'not_enrolled'
                    && $course['percent'] !== null
) : ?>
        <label for="jlms-pathway-course-progress-<?=
             (int) $course['id'] ?>"><?=
             Text::_('COM_JLMS_LEARNING_PROGRESS') ?>: <?=
             (int) $course['percent'] ?>%</label>
        <progress id="jlms-pathway-course-progress-<?= (int) $course['id'] ?>"
    max="100"
    value="<?= (int) $course['percent'] ?>"><?= (int) $course['percent'] ?>%</progress>
                <?php elseif ($course['access'] === 'unavailable' && !empty($course['delivery_suspended'])) : ?>
        <p data-jlms-state-display="warning">
       <span class="jlms-state-icon" aria-hidden="true"></span>
                    <?= Text::_('COM_JLMS_COURSE_DELIVERY_SUSPENDED') ?></p>
                <?php elseif ($course['access'] !== 'available') : ?>
        <p data-jlms-state-display="warning">
       <span class="jlms-state-icon" aria-hidden="true"></span>
                    <?= Text::_('COM_JLMS_PATHWAY_COURSE_RESTRICTED') ?></p>
                <?php endif; ?>
            <?php endif; ?>
        <?php else :
            ?><p><?= Text::_('COM_JLMS_PATHWAY_COURSE_UNAVAILABLE') ?></p><?php
        endif; ?>
    </div>
   </li>
  <?php endforeach; ?>
  </ol>
  <?php if ($this->pagination !== null && $this->pagination->pagesTotal > 1) : ?>
   <nav class="jlms-pathway-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
       ->getPagesLinks() ?></nav>
  <?php endif; ?>
  <?php if ($this->item['required_courses'] === 0) :
        ?><p id="jlms-pathway-empty"><?= Text::_('COM_JLMS_PATHWAY_NO_COURSES') ?></p><?php
  endif; ?>
 </section>
</article>
