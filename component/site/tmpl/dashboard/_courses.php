<?php

/** Shared FE-05 learner course cards; $this holds the active Joomla HtmlView. */

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
?>
 <div id="jlms-my-courses">
 <?php foreach (['not_started', 'in_progress', 'completed'] as $state) : ?>
        <?php $cards = array_filter($this->items, static fn ($item): bool => $item['learning_state'] === $state);
        if (!$cards) {
            continue;
        }
        $groupDisplayState = match ($state) {
            'completed' => 'success',
            'in_progress' => 'active',
            default => 'neutral',
        };
    ?>
  <section id="jlms-dashboard-<?= str_replace('_', '-', $state) ?>"
    class="jlms-dashboard-group"><h2 data-jlms-state-display="<?= $groupDisplayState ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
        <?= Text::_(implode('_', ['COM', 'JLMS', 'DASHBOARD', strtoupper($state)])) ?></h2>
   <div class="jlms-my-course-grid"><?php foreach ($cards as $item) :
        $editionId = $currentView === 'mycourses' ? (int) ($item['edition_id'] ?? 0) : 0;
        $consultation = array_key_exists('progress_applicable', $item) && !$item['progress_applicable'];
        ?>
    <article id="jlms-my-course-<?= (int) $item['id'] ?>"
    class="jlms-card jlms-my-course"
    data-enrollment-id="<?= (int) $item['id'] ?>">
        <?php if (!empty($item['cover'])) : ?>
     <img data-jlms-course-thumbnail src="<?=
        $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $item['cover'])))) ?>"
        alt="<?= $this->escape($item['cover_alt']) ?>" loading="lazy" width="640" height="360" decoding="async">
        <?php else : ?>
     <span data-jlms-cover-placeholder aria-hidden="true"></span>
        <?php endif; ?>
     <div data-jlms-course-details>
     <h3 class="jlms-my-course__title"><?=
        $this->escape($item['title'] !== '' ? $item['title'] : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE')) ?></h3>
        <?php if ($editionId > 0) : ?>
     <p><?= Text::sprintf('COM_JLMS_DASHBOARD_EDITION_NUMBER', $editionId) ?></p>
        <?php endif; ?>
        <?php if (!empty($item['teachers'])) : ?>
     <p><?= Text::_('COM_JLMS_TEACHERS') ?>:
            <?php foreach ($item['teachers'] as $index => $teacher) : ?>
                <?= $index ? ', ' : '' ?><a href="<?= Route::_('index.php?option=com_jlms&view=teacher&id='
                . (int) $teacher['id']) ?>"><?= $this->escape($teacher['title']) ?></a>
            <?php endforeach; ?>
     </p>
        <?php endif; ?>
     <p><?= Text::_($consultation && $item['learning_state'] === 'in_progress'
        ? 'COM_JLMS_DASHBOARD_CONSULTATION_STARTED'
        : implode('_', ['COM', 'JLMS', 'DASHBOARD', strtoupper($item['learning_state'])])) ?></p>
     <p class="jlms-my-course__access"
        data-jlms-state-display="<?= $item['access'] === 'available' ? 'success' : 'warning' ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
        <?=
        Text::_(implode('_', ['COM', 'JLMS', 'DASHBOARD', 'ACCESS', strtoupper($item['access'])])) ?></p>
        <?php if ($item['access'] !== 'available' && !empty($item['next_action'])) : ?>
      <p class="jlms-my-course__next-action"><?= Text::_($item['next_action']) ?></p>
        <?php endif; ?>
        <?php if ($item['percent'] !== null) : ?>
      <label for="jlms-my-course-progress-<?=
         (int) $item['id'] ?>"><?=
         Text::_('COM_JLMS_LEARNING_PROGRESS') ?>: <?=
         (int) $item['percent'] ?>%</label>
      <progress id="jlms-my-course-progress-<?= (int) $item['id'] ?>"
    class="jlms-my-course__progress"
    max="100"
    value="<?= (int) $item['percent'] ?>"><?= (int) $item['percent'] ?>%</progress>
        <?php else :
            ?><p><?= Text::_(!empty($item['progress_applicable']) ? 'COM_JLMS_DASHBOARD_PROGRESS_UNKNOWN'
                : 'COM_JLMS_DASHBOARD_PROGRESS_NOT_APPLICABLE') ?></p><?php
        endif; ?>
        <?php if (!empty($item['completed_at'])) : ?>
      <p><?= $this->escape($item['completed_at']) ?></p>
        <?php endif; ?>
     </div>
     <div data-jlms-course-actions>
        <?php if ($item['access'] === 'available') :
            $action = $item['completed'] ? 'COM_JLMS_DASHBOARD_REVIEW' : ($item['learning_state'] === 'not_started'
                ? 'COM_JLMS_DASHBOARD_START' : 'COM_JLMS_DASHBOARD_RESUME');
            ?><a id="jlms-my-course-resume-<?=
               (int) $item['id'] ?>" class="jlms-my-course__action" href="<?=
               Route::_('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $item['id']) ?>"<?=
               $editionId > 0 ? ' aria-label="' . $this->escape(Text::sprintf(
                   'COM_JLMS_DASHBOARD_EDITION_ACTION',
                   Text::_($action),
                   $item['title'] !== '' ? $item['title'] : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE'),
                   $editionId
               )) . '"' : '' ?>><?= Text::_($action) ?></a><?php
        endif; ?>
        <?php if (!empty($this->readyCertificates[$item['id']])) : ?>
      <a class="btn btn-secondary" href="<?=
        Route::_('index.php?option=com_jlms&task=certificate.download&enrollment_id='
          . (int) $item['id']) ?>"><?= Text::_('COM_JLMS_CERTIFICATE_DOWNLOAD') ?></a>
        <?php endif; ?>
     </div>
    </article>
                                    <?php endforeach; ?></div>
  </section>
 <?php endforeach; ?>
 <?php if (!$this->items) :
        ?><p id="jlms-dashboard-empty"><?= Text::_('COM_JLMS_DASHBOARD_EMPTY') ?> <a id="jlms-dashboard-empty-catalog"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a></p><?php
 endif; ?>
 </div>
