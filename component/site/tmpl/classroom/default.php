<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
$item = $this->item;
$selected = $item['lesson'];
// Keep the mutation on the classroom route, even under a dedicated course menu.
$completeAction = Route::_('index.php?option=com_jlms&view=classroom&id=' . (int) $item['enrollment_id']
    . '&lesson_id=' . (int) $selected->id);
$materialRegions = [
    'course' => 'jlms-classroom-course-materials',
    'lesson' => 'jlms-lesson-resources',
];
$inlineMimeTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
$orderedLessons = array_values($item['outline']);
$availableLessons = [];
$learningWindowOpen = ($item['learning_window_open'] ?? false) === true;
$canMarkComplete = $item['progress_applicable'] && $learningWindowOpen;
$consultationMode = $item['consultation_mode'];
$selectedCompleted = false;
foreach ($orderedLessons as $outlineEntry) {
    if ((int) $outlineEntry->id === (int) $selected->id) {
        $selectedCompleted = $outlineEntry->state === 'completed';
    }
    if ($outlineEntry->schedule_state === 'available' && empty($outlineEntry->prerequisite_blocked)) {
        $availableLessons[(int) $outlineEntry->id] = $outlineEntry;
    }
}
$prerequisiteLink = static function (object $blocked) use ($availableLessons, $item): string {
    $required = $availableLessons[(int) ($blocked->blocked_by_id ?? 0)] ?? null;
    if ($required === null) {
        return '';
    }
    $url = Route::_('index.php?option=com_jlms&view=classroom&id=' . (int) $item['enrollment_id']
        . '&lesson_id=' . (int) $required->id);
    $label = Text::sprintf('COM_JLMS_OPEN_PREREQUISITE', (string) $required->title);

    return '<a data-jlms-prerequisite-link href="' . $url . '">'
        . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>';
};
$previousLesson = null;
$nextLesson = null;
// Navigation is strictly editorial and does not mutate learning progress.
// Adjacent locked lessons remain visible but are not linked.
foreach ($orderedLessons as $position => $outlineLesson) {
    if ((int) $outlineLesson->id !== (int) $selected->id) {
        continue;
    }
    $previousLesson = $orderedLessons[$position - 1] ?? null;
    $nextLesson = $orderedLessons[$position + 1] ?? null;
    break;
}
$currentModule = 0;
$selectedModule = 0;
foreach ($item['outline'] as $entry) {
    if ((int) $entry->id === (int) $selected->id) {
        $selectedModule = (int) $entry->module_id;
        break;
    }
}
?>
<section id="jlms-classroom" class="jlms-classroom" data-enrollment-id="<?= (int) $item['enrollment_id'] ?>">
 <header id="jlms-classroom-header">
   <div class="jlms-classroom-header__heading">
   <h1><?= $this->escape($item['title']) ?></h1>
 <?php if (!empty($item['teachers'])) :
        ?><p id="jlms-classroom-teachers" class="jlms-classroom-teachers">
        <?= Text::_('COM_JLMS_TEACHERS') ?>:
        <?php foreach ($item['teachers'] as $index => $teacher) :
            ?><?= $index ? ', ' : '' ?><a href="<?=
                 Route::_('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>"><?=
                 $this->escape($teacher['title']) ?></a><?php
        endforeach; ?>
 </p>
 <?php endif; ?></div><a id="jlms-classroom-dashboard"
   href="<?= Route::_('index.php?option=com_jlms&view=dashboard') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a></header>
 <?php if ($item['progress_applicable']) : ?>
 <section id="jlms-learning-progress" aria-label="<?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>">
  <label for="jlms-progress-meter"><?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>:
    <span data-jlms-course-progress-percent><?= (int) $item['percent'] ?>%</span></label>
  <progress id="jlms-progress-meter"
    max="100"
    value="<?= (int) $item['percent'] ?>"><?= (int) $item['percent'] ?>%</progress>
        <?php if ($item['completed_at']) :
            ?><p id="jlms-course-completed" role="status" data-jlms-state-display="success">
       <span class="jlms-state-icon" aria-hidden="true"></span>
            <?= Text::_('COM_JLMS_LEARNING_COMPLETED') ?></p><?php
        endif; ?>
 </section>
 <?php else :
        ?><p id="jlms-consultation-mode" role="status"><?= Text::_('COM_JLMS_CONSULTATION_MODE_NOTICE') ?></p><?php
 endif; ?>
 <?php if (
     $item['progress_applicable'] && !$learningWindowOpen && !$selectedCompleted
     && in_array($selected->kind, ['text', 'document', 'audio'], true)
) : ?>
 <p id="jlms-lesson-read-only" role="status"><?= Text::_('COM_JLMS_LESSON_READ_ONLY_WINDOW') ?></p>
 <?php endif; ?>
 <div id="jlms-classroom-layout" class="jlms-classroom-layout">
 <button id="jlms-classroom-outline-toggle"
   class="jlms-classroom-outline-toggle"
   type="button"
   aria-controls="jlms-classroom-outline"
   aria-expanded="true"
   data-show-label="<?= $this->escape(Text::_('COM_JLMS_SHOW_CURRICULUM')) ?>"
   data-hide-label="<?= $this->escape(Text::_('COM_JLMS_HIDE_CURRICULUM')) ?>" hidden><?=
        Text::_('COM_JLMS_SHOW_CURRICULUM') ?></button>
 <nav id="jlms-classroom-outline" aria-label="<?= Text::_('COM_JLMS_CURRICULUM') ?>">
 <?php foreach ($item['outline'] as $entry) :
        $entryVisited = in_array($entry->state, ['started', 'completed'], true);
        $entryProgressKey = $consultationMode
            ? ($entryVisited ? 'COM_JLMS_LESSON_VISITED' : 'COM_JLMS_LESSON_NOT_VISITED')
            : match ($entry->state) {
                'completed' => 'COM_JLMS_LESSON_COMPLETED',
                'started' => 'COM_JLMS_LESSON_IN_PROGRESS',
                default => 'COM_JLMS_LESSON_NOT_STARTED',
            };
        $entryDisplayState = match (true) {
            $entry->schedule_state === 'upcoming',
            $entry->schedule_state === 'awaiting_start',
            $entry->schedule_state === 'closed',
            !empty($entry->prerequisite_blocked) => 'warning',
            $consultationMode && $entryVisited => 'active',
            $entry->state === 'completed' => 'success',
            $entry->state === 'started' => 'active',
            default => 'neutral',
        };
    ?>
        <?php if ((int) $entry->module_id !== $currentModule) : ?>
            <?php if ($currentModule) :
                ?></ol></details><?php
            endif;
            $currentModule = (int) $entry->module_id; ?>
   <details id="jlms-classroom-module-<?= $currentModule ?>"
     class="jlms-classroom-module"<?= $selectedModule === $currentModule ? ' open' : '' ?>>
       <summary class="jlms-classroom-module__summary"><span class="jlms-classroom-module__title"><?=
            $this->escape($entry->module_title) ?></span>
       </summary><ol>
        <?php endif; ?>
  <li id="jlms-classroom-lesson-<?= (int) $entry->id ?>" class="jlms-classroom-lesson">
        <?php if ($entry->schedule_state === 'available' && empty($entry->prerequisite_blocked)) : ?>
   <a href="<?= Route::_('index.php?option=com_jlms&view=classroom&id=' . (int) $item['enrollment_id'] .
    '&lesson_id=' . (int) $entry->id) ?>"<?=
        (int) $selected->id === (int) $entry->id ? ' aria-current="page"' : '' ?>><?=
        $this->escape($entry->title) ?></a>
        <?php else : ?>
   <span<?= (int) $selected->id === (int) $entry->id ? ' aria-current="page"' : '' ?>><?=
        $this->escape($entry->title) ?></span>
        <?php endif; ?>
   <span data-jlms-state-display="<?= $entryDisplayState ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
       <span data-jlms-lesson-state="<?= (int) $entry->id ?>">
        <?php if ($entry->schedule_state === 'upcoming') : ?>
            <?= Text::sprintf('COM_JLMS_LESSON_UPCOMING', $this->escape($entry->schedule_available_at)) ?>
        <?php elseif ($entry->schedule_state === 'awaiting_start') : ?>
            <?= Text::sprintf('COM_JLMS_LESSON_AWAITING_START', (int) $entry->schedule_after_days) ?>
        <?php elseif ($entry->schedule_state === 'closed') : ?>
            <?= Text::_('COM_JLMS_LESSON_CLOSED') ?>
        <?php elseif (!empty($entry->prerequisite_blocked)) : ?>
            <?= Text::_('COM_JLMS_PREREQUISITES_INCOMPLETE') ?> <?= $prerequisiteLink($entry) ?>
        <?php else : ?>
            <?= Text::_($entryProgressKey) ?>
        <?php endif; ?>
   </span></span>
   <small><?= Text::_($entry->required ? 'COM_JLMS_REQUIRED' : 'COM_JLMS_OPTIONAL') ?></small>
  </li>
 <?php endforeach; ?>
 <?php if ($currentModule) :
        ?></ol></details><?php
 endif; ?>
 </nav>
 <article id="jlms-lesson-content"
    class="jlms-lesson-content"><h2 id="jlms-lesson-title"><?= $this->escape($selected->title) ?></h2>
  <p id="jlms-lesson-progress-status" role="status" aria-live="polite"></p>
  <?php if (!empty($selected->schedule_blocked)) : ?>
  <div id="jlms-lesson-schedule-notice" class="alert alert-info" role="status">
        <?php if ($selected->schedule_state === 'upcoming') :
            ?><p><?=
    Text::sprintf('COM_JLMS_LESSON_UPCOMING', $this->escape($selected->schedule_available_at)) ?></p><?php
        elseif ($selected->schedule_state === 'awaiting_start') :
            ?><p><?= Text::sprintf('COM_JLMS_LESSON_AWAITING_START', (int) $selected->schedule_after_days) ?></p><?php
        else :
            ?><p><?= Text::_('COM_JLMS_LESSON_CLOSED') ?></p><?php
        endif; ?>
  </div>
  <?php elseif (!empty($selected->prerequisite_blocked)) : ?>
  <div id="jlms-lesson-prerequisite-notice" class="alert alert-info" role="status">
   <p><?= Text::_('COM_JLMS_PREREQUISITES_INCOMPLETE') ?></p>
      <?= $prerequisiteLink($selected) ?>
  </div>
  <?php else : ?>
  <div id="jlms-lesson-body"><?= $selected->body /* HTML cleaned by the server-side core InputFilter. */ ?></div>
      <?php
        $visibleFields = [];
        foreach ($selected->custom_fields ?? [] as $field) {
            $field['values'] = array_filter(
                $field['values'],
                static fn(string $value): bool => trim($value) !== ''
            );
            if ($field['values'] !== []) {
                $visibleFields[] = $field;
            }
        }
        ?>
      <?php if ($visibleFields !== []) : ?>
  <dl id="jlms-lesson-custom-fields" class="jlms-custom-fields">
            <?php foreach ($visibleFields as $field) : ?>
   <dt><?= $this->escape($field['label']) ?></dt>
   <dd><?= ($field['type'] ?? '') === 'editor'
       ? implode('', $field['values'])
       : $this->escape(implode(', ', $field['values'])) ?></dd>
            <?php endforeach; ?>
  </dl>
      <?php endif; ?>
      <?php if ($selected->kind === 'video') : ?>
  <section id="jlms-video-region" aria-labelledby="jlms-lesson-title">
            <?php if (!empty($item['video_alternative'])) : ?>
   <aside id="jlms-video-alternative" class="alert alert-info">
    <p><?= Text::_('COM_JLMS_VIDEO_ALTERNATIVE_AVAILABLE') ?></p>
    <a class="btn btn-outline-primary" href="<?= Route::_('index.php?option=com_jlms&view=classroom&id=' .
        (int) $item['enrollment_id'] . '&lesson_id=' . (int) $item['video_alternative']['id']) ?>"><?=
        $this->escape($item['video_alternative']['title']) ?></a>
    <p class="small"><?= Text::_('COM_JLMS_VIDEO_ALTERNATIVE_NO_CREDIT') ?></p>
   </aside>
            <?php endif; ?>
   <p id="jlms-player-status" role="status" aria-live="polite"></p>
            <?php if ($selected->provider_key !== 'html5') :
                $providerNameKey = match ($selected->provider_key) {
                    'youtube' => 'COM_JLMS_VIDEO_SERVICE_YOUTUBE',
                    'vimeo' => 'COM_JLMS_VIDEO_SERVICE_VIMEO',
                    'cloudflarestream' => 'COM_JLMS_VIDEO_SERVICE_CLOUDFLARE',
                    default => 'COM_JLMS_VIDEO_SERVICE_EXTERNAL',
                }; ?>
   <div id="jlms-video-external-help" hidden>
    <p><?= $this->escape(Text::sprintf('COM_JLMS_VIDEO_EXTERNAL_SERVICE_NAME', Text::_($providerNameKey))) ?></p>
    <button id="jlms-video-consent-preferences" class="btn btn-outline-primary" type="button" hidden>
                <?= Text::_('COM_JLMS_VIDEO_CONSENT_PREFERENCES') ?>
    </button>
    <button id="jlms-video-startup-retry" class="btn btn-outline-primary" type="button" hidden>
                <?= Text::_('COM_JLMS_VIDEO_STARTUP_RETRY') ?>
    </button>
    <p id="jlms-video-external-assistance" hidden><?= Text::_('COM_JLMS_VIDEO_EXTERNAL_ASSISTANCE') ?></p>
   </div>
            <?php endif; ?>
            <?php if ($this->materialDeliveryEnabled && !empty($selected->video_poster_attachment_id)) : ?>
   <img id="jlms-video-poster" class="img-fluid" alt=""
      width="640" height="360" decoding="async"
      src="<?= Route::_('index.php?option=com_jlms&task=attachment.inline&format=raw&id=' .
        (int) $selected->video_poster_attachment_id . '&enrollment_id=' . (int) $item['enrollment_id']) ?>">
            <?php endif; ?>
   <div id="jlms-player" class="jlms-player" data-title="<?= $this->escape($selected->title) ?>"></div>
            <?php if ($selected->provider_key === 'youtube' && $selected->completion_rule === 'video_coverage') : ?>
                <?php $nextVideoLessonAvailable = $nextLesson !== null
                    && $nextLesson->schedule_state === 'available'
                    && empty($nextLesson->prerequisite_blocked); ?>
    <div id="jlms-youtube-finish" class="jlms-youtube-finish" role="status" aria-live="polite" hidden>
     <p class="jlms-youtube-finish__message"><?= Text::_('COM_JLMS_VIDEO_COMPLETED') ?></p>
                <?php if ($nextVideoLessonAvailable) : ?>
      <a class="btn btn-primary jlms-youtube-finish__next"
        href="<?= Route::_('index.php?option=com_jlms&view=classroom&id=' .
        (int) $item['enrollment_id'] . '&lesson_id=' . (int) $nextLesson->id) ?>"><?=
             Text::_('COM_JLMS_NEXT_LESSON') ?>: <?=
             $this->escape($nextLesson->title) ?></a>
                <?php endif; ?>
    </div>
            <?php endif; ?>
            <?php if (!empty($selected->video_transcript)) :
                ?><details id="jlms-video-transcript">
                  <summary><?= Text::_('COM_JLMS_LESSON_TRANSCRIPT') ?></summary>
                  <div class="jlms-lesson-transcript__content"><?= $selected->video_transcript ?></div>
                  </details><?php
            endif; ?>
            <?php $manualVideo = $selected->completion_rule === 'manual'; ?>
            <?php if ($item['progress_applicable'] && $selectedCompleted && $manualVideo) : ?>
   <p class="jlms-lesson-already-completed" role="status" data-jlms-state-display="success"><?=
       Text::_('COM_JLMS_LESSON_COMPLETED') ?></p>
            <?php elseif ($canMarkComplete && $selected->completion_rule === 'manual') : ?>
   <form id="jlms-complete-form" method="post" action="<?= $completeAction ?>">
    <input type="hidden" name="task" value="lesson.complete">
    <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
    <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
    <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?>
    <button class="btn btn-primary" type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
   </form>
            <?php endif; ?>
   <div id="jlms-video-speed-control" hidden>
    <label for="jlms-video-speed"><?= Text::_('COM_JLMS_VIDEO_SPEED') ?></label>
    <select id="jlms-video-speed" aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_SPEED')) ?>">
            <?php foreach ([0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] as $speed) : ?>
      <option value="<?= $speed ?>"<?= $speed === 1 ? ' selected' : '' ?>><?= $speed ?>×</option>
            <?php endforeach; ?>
    </select>
   </div>
   <div id="jlms-video-language-control" hidden>
    <label for="jlms-video-language"><?= Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE') ?></label>
    <select id="jlms-video-language"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE')) ?>"></select>
   </div>
  </section>
      <?php elseif ($selected->kind === 'audio') : ?>
  <section id="jlms-audio-region" aria-labelledby="jlms-lesson-title">
          <?php if (!empty($selected->audio_attachment)) : ?>
   <audio id="jlms-audio-player" controls preload="metadata"
    data-resume-ms="<?= (int) ($selected->resume_ms ?? 0) ?>"
    aria-label="<?= $this->escape($selected->title) ?>">
    <source src="<?= Route::_('index.php?option=com_jlms&task=attachment.audio&format=raw&id=' .
    (int) $selected->audio_attachment['id'] . '&lesson_id=' . (int) $selected->id . '&enrollment_id=' .
    (int) $item['enrollment_id']) ?>"
      type="<?= $this->escape($selected->audio_attachment['mime']) ?>">
   </audio>
   <p id="jlms-audio-progress-status" role="status" aria-live="polite"></p>
          <?php endif; ?>
   <p id="jlms-audio-unavailable" class="alert alert-warning" role="status"<?=
     !empty($selected->audio_attachment) ? ' hidden' : '' ?>><?= Text::_('COM_JLMS_AUDIO_UNAVAILABLE') ?></p>
          <?php if (!empty($selected->audio_transcript)) :
                ?><details id="jlms-audio-transcript">
                  <summary><?= Text::_('COM_JLMS_AUDIO_TRANSCRIPT') ?></summary>
                  <div class="jlms-audio-transcript__content"><?= $selected->audio_transcript ?></div>
                  </details><?php
          endif; ?>
          <?php if ($item['progress_applicable'] && $selectedCompleted) : ?>
   <p class="jlms-lesson-already-completed" role="status" data-jlms-state-display="success"><?=
       Text::_('COM_JLMS_LESSON_COMPLETED') ?></p>
          <?php elseif ($canMarkComplete) :
                ?><form id="jlms-complete-form" method="post" action="<?= $completeAction ?>">
    <input type="hidden" name="task" value="lesson.complete">
    <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
    <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
    <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?><button class="btn btn-primary"
                  type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
   </form>
          <?php endif; ?>
  </section>
      <?php elseif ($selected->kind === 'quiz') : ?>
  <a id="jlms-lesson-quiz" class="btn btn-primary"
    href="<?= Route::_('index.php?option=com_jlms&view=quiz&id=' . (int)$item['enrollment_id'] .
    '&lesson_id=' . (int)$selected->id) ?>"><?=
         Text::_(!empty($item['quiz_results_only']) ? 'COM_JLMS_QUIZ_VIEW_RESULTS' : 'COM_JLMS_QUIZ_OPEN') ?></a>
      <?php else : ?>
          <?php if ($item['progress_applicable'] && $selectedCompleted) : ?>
   <p class="jlms-lesson-already-completed" role="status" data-jlms-state-display="success"><?=
       Text::_('COM_JLMS_LESSON_COMPLETED') ?></p>
          <?php elseif ($canMarkComplete) :
                ?><form id="jlms-complete-form" method="post" action="<?= $completeAction ?>">
   <input type="hidden" name="task" value="lesson.complete">
   <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
   <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?><button class="btn btn-primary"
                  type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
  </form>
          <?php endif; ?>
      <?php endif; ?>
 <div id="jlms-material-groups">
      <?php foreach ($materialRegions as $scope => $region) :
            $files = $this->materials[$scope]; ?>
 <section id="<?= $region ?>"
   class="jlms-material-list">
            <?php if ($scope === 'course') : ?>
   <details<?= $files['page'] > 0 ? ' open' : '' ?>>
     <summary><?= Text::_('COM_JLMS_COURSE_MATERIALS') ?></summary>
            <?php else : ?>
     <h3><?= Text::_('COM_JLMS_LESSON_MATERIALS') ?></h3>
            <?php endif; ?>
            <?php if ($files['items'] && !$this->materialDeliveryEnabled) : ?>
  <p class="jlms-material-delivery-disabled"><?= Text::_('COM_JLMS_CLASSROOM_MATERIAL_DELIVERY_DISABLED') ?></p>
            <?php endif; ?>
            <?php foreach ($files['items'] as $file) : ?>
  <article id="jlms-material-<?= (int) $file->id ?>" class="jlms-material">
   <h4 class="jlms-material__title"><?= $this->escape($file->title) ?></h4>
     <p><?= $this->escape($file->description ?? '') ?></p>
   <p class="jlms-material__meta"><?= $this->escape($file->mime_type) ?> · <?= (int) $file->byte_size ?> B</p>
                <?php if ($this->materialDeliveryEnabled && in_array($file->mime_type, $inlineMimeTypes, true)) : ?>
                    <?php $inlineUrl = 'index.php?option=com_jlms&task=attachment.inline&format=raw&id='
                        . (int) $file->id . '&enrollment_id=' . (int) $item['enrollment_id']; ?>
    <a class="jlms-material__preview"
    target="_blank"
    rel="noopener"
    href="<?= Route::_($inlineUrl) ?>"><?= Text::_('COM_JLMS_VIEW_INLINE') ?></a>
                <?php endif; ?>
                <?php if ($this->materialDeliveryEnabled) : ?>
   <a class="jlms-material__action"
     href="<?= Route::_('index.php?option=com_jlms&task=attachment.download&format=raw&id=' .
        (int) $file->id . '&enrollment_id=' . (int) $item['enrollment_id']) ?>"><?=
          Text::_('COM_JLMS_DOWNLOAD') ?></a>
                <?php endif; ?>
  </article>
            <?php endforeach; ?>
            <?php if (!$files['items']) :
                ?><p><?= Text::_('COM_JLMS_NO_MATERIALS') ?></p><?php
            endif; ?>
            <?php $otherScope = $scope === 'course' ? 'lesson' : 'course';
            $materialsBase = 'index.php?option=com_jlms&view=classroom&id='
                . (int) $item['enrollment_id'] . '&lesson_id=' . (int) $selected->id
                . '&' . $otherScope . '_material_page=' . (int) $this->materials[$otherScope]['page']
                . '&' . $scope . '_material_page='; ?>
 <nav aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>">
            <?php if ($files['page'] > 0) :
                ?><a href="<?= Route::_($materialsBase . ($files['page'] - 1)) ?>"><?= Text::_('JPREV') ?></a><?php
            endif; ?>
            <?php if (($files['page'] + 1) * 20 < $files['total']) :
                ?><a href="<?= Route::_($materialsBase . ($files['page'] + 1)) ?>"><?= Text::_('JNEXT') ?></a><?php
            endif; ?>
 </nav>
            <?php if ($scope === 'course') : ?>
   </details>
            <?php endif; ?>
 </section>
      <?php endforeach; ?></div>
  <?php endif; ?>
  <nav id="jlms-lesson-navigation"
    class="jlms-lesson-navigation"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_LESSON_NAVIGATION')) ?>">
   <?php foreach (['previous' => $previousLesson, 'next' => $nextLesson] as $direction => $adjacent) : ?>
    <div class="jlms-lesson-navigation__item jlms-lesson-navigation__item--<?= $direction ?>">
        <?php if ($adjacent !== null) :
            $label = Text::_($direction === 'previous' ? 'COM_JLMS_PREVIOUS_LESSON' : 'COM_JLMS_NEXT_LESSON');
            $available = $adjacent->schedule_state === 'available' && empty($adjacent->prerequisite_blocked);
            $adjacentReasonKey = match ($adjacent->schedule_state) {
                'available' => 'COM_JLMS_PREREQUISITES_INCOMPLETE',
                'closed' => 'COM_JLMS_LESSON_CLOSED',
                default => 'COM_JLMS_LESSON_NOT_YET_AVAILABLE',
            };
    ?>
            <?php if ($available) : ?>
       <a class="jlms-lesson-navigation__link"
         rel="<?= $direction === 'previous' ? 'prev' : 'next' ?>"
         href="<?= Route::_('index.php?option=com_jlms&view=classroom&id=' .
            (int) $item['enrollment_id'] . '&lesson_id=' . (int) $adjacent->id) ?>">
        <span class="jlms-lesson-navigation__label"><?= $this->escape($label) ?></span>
        <span class="jlms-lesson-navigation__title"><?= $this->escape($adjacent->title) ?></span>
       </a>
            <?php else : ?>
       <span class="jlms-lesson-navigation__unavailable">
        <span class="jlms-lesson-navigation__label"><?= $this->escape($label) ?></span>
        <span class="jlms-lesson-navigation__title"><?= $this->escape($adjacent->title) ?></span>
        <span class="jlms-lesson-navigation__reason"><?=
             Text::_($adjacentReasonKey) ?></span>
       </span>
                <?= $adjacent->schedule_state === 'available' ? $prerequisiteLink($adjacent) : '' ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
   <?php endforeach; ?>
  </nav>
 </article></div>
 <?php if ($item['presentation_available']) : ?>
 <a id="jlms-classroom-back"
   href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $item['course_id']) ?>"><?=
        Text::_('COM_JLMS_COURSE_PRESENTATION') ?></a>
 <?php endif; ?>
</section>
