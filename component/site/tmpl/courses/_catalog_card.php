<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;

$cardHeading = $cardHeading === 'h3' ? 'h3' : 'h2';
$presentation = [];
try {
    $presentation = CoursePresentation::fromSnapshot((string) ($item->catalog_presentation_json ?? ''));
} catch (\InvalidArgumentException | \JsonException $exception) {
    // An invalid historical snapshot cannot break the whole catalogue.
}
$artwork = property_exists($item, 'catalog_artwork_json')
    ? CourseArtwork::fromCatalog($item->catalog_artwork_json)
    : ['image' => (string) ($presentation['image'] ?? ''), 'alt' => (string) ($presentation['image_alt'] ?? '')];
$cover = $artwork['image'];
$duration = (int) ($presentation['estimated_minutes'] ?? 0);
$difficulty = (string) ($presentation['difficulty'] ?? '');
$difficultyKey = [
    'beginner' => 'COM_JLMS_COURSE_BEGINNER',
    'intermediate' => 'COM_JLMS_COURSE_INTERMEDIATE',
    'advanced' => 'COM_JLMS_COURSE_ADVANCED',
][$difficulty] ?? '';
?>

            <?php if ($this->showCover) : ?>
    <div class="jlms-course-card__cover">
                <?php if ($cover !== '') : ?>
      <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $cover)))) ?>"
    alt="<?= $this->escape($artwork['alt']) ?>"
    loading="lazy"
    width="640" height="360" decoding="async">
                <?php else :
                    ?><span class="jlms-course-card__cover-placeholder" aria-hidden="true"></span><?php
                endif; ?>
    </div>
            <?php endif; ?>
   <div class="jlms-course-card__content">
    <a class="jlms-course-card__category" href="<?=
        Route::_('index.php?option=com_jlms&view=category&id=' . (int) $item->catid) ?>"><?=
        $this->escape($item->category_title) ?></a>
    <<?= $cardHeading ?> class="jlms-course-card__title"><a href="<?=
        Route::_('index.php?option=com_jlms&view=course&id=' . (int) $item->id) ?>"><?=
        $this->escape($item->title) ?></a></<?= $cardHeading ?>>
            <?php if ($this->showSummary && trim((string) $item->summary) !== '') : ?>
     <p class="jlms-course-card__summary"><?=
         $this->escape(\Joomla\String\StringHelper::substr((string) $item->summary, 0, 300)) ?></p>
            <?php endif; ?>
            <?php if (!empty($this->cardTeachers[(int) $item->id])) : ?>
     <p class="jlms-course-card__teachers"><span><?= Text::_('COM_JLMS_TEACHERS') ?>:</span>
                <?php foreach ($this->cardTeachers[(int) $item->id] as $teacher) : ?>
       <a class="jlms-course-card__teacher" href="<?=
           Route::_('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>"><?php
        $teacherImage = (string) ($teacher['contact_image'] ?? '');
if ($teacherImage === '' && (string) ($teacher['image'] ?? '') !== '') {
    try {
        $teacherImage = CourseArtwork::path((string) $teacher['image']);
    } catch (\InvalidArgumentException $error) {
        $teacherImage = '';
    }
}
if ($teacherImage !== '') : ?>
        <img class="jlms-teacher-avatar" src="<?= $this->escape(Uri::root()
            . implode('/', array_map('rawurlencode', explode('/', $teacherImage)))) ?>"
            alt="" loading="lazy" width="40" height="40" decoding="async">
<?php else : ?>
        <span class="jlms-teacher-avatar jlms-teacher-avatar--fallback" aria-hidden="true"><?=
        $this->escape(\Joomla\String\StringHelper::substr((string) $teacher['title'], 0, 1)) ?></span>
<?php endif; ?>
        <span><?= $this->escape((string) $teacher['title']) ?></span></a>
                <?php endforeach; ?>
     </p>
            <?php endif; ?>
            <?php $enrollment = $this->cardEnrollmentStates[(int) $item->id] ?? null; ?>
            <?php if ($enrollment !== null) :
                $learningLabel = [
                'not_started' => 'COM_JLMS_DASHBOARD_NOT_STARTED',
                'in_progress' => 'COM_JLMS_DASHBOARD_IN_PROGRESS',
                'completed' => 'COM_JLMS_DASHBOARD_COMPLETED',
                ][$enrollment['learning_state']] ?? 'COM_JLMS_DASHBOARD_NOT_STARTED';
                $accessLabel = [
                'language' => 'COM_JLMS_DASHBOARD_ACCESS_LANGUAGE',
                'unavailable' => 'COM_JLMS_DASHBOARD_ACCESS_UNAVAILABLE',
                'access' => 'COM_JLMS_DASHBOARD_ACCESS_ACCESS',
                'suspended' => 'COM_JLMS_DASHBOARD_ACCESS_SUSPENDED',
                'expired' => 'COM_JLMS_DASHBOARD_ACCESS_EXPIRED',
                'cancelled' => 'COM_JLMS_DASHBOARD_ACCESS_CANCELLED',
                'pending' => 'COM_JLMS_DASHBOARD_ACCESS_PENDING',
                'migrated' => 'COM_JLMS_DASHBOARD_ACCESS_PENDING',
                'not_open' => 'COM_JLMS_DASHBOARD_ACCESS_NOT_OPEN',
                ][$enrollment['access']] ?? 'COM_JLMS_DASHBOARD_ACCESS_UNAVAILABLE';
                $learningDisplayState = match ($enrollment['learning_state']) {
                    'completed' => 'success',
                    'in_progress' => 'active',
                    default => 'neutral',
                };
    ?>
     <p class="jlms-course-card__learning-state"
        data-jlms-state-display="<?= $learningDisplayState ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
                <?= Text::_($learningLabel) ?>
                <?php if ($enrollment['access'] !== 'available') : ?>
              · <?= Text::_($accessLabel) ?>
                <?php endif; ?>
     </p>
            <?php endif; ?>
            <?php if ($enrollment === null && !empty($this->cardPendingApprovals[(int) $item->id])) : ?>
     <p class="jlms-course-card__pending" role="status" data-jlms-state-display="warning">
       <span class="jlms-state-icon" aria-hidden="true"></span>
                <?= Text::_('COM_JLMS_COURSE_APPROVAL_PENDING') ?></p>
            <?php endif; ?>
            <?php $canEnroll = $enrollment === null
                && empty($this->cardPendingApprovals[(int) $item->id])
                && (int) $item->admissions_open === 1
                && (int) $item->delivery_enabled === 1
                && in_array((string) $item->enrollment_mode, ['auto', 'approval'], true); ?>
            <?php if ($canEnroll) : ?>
     <p class="jlms-course-card__admission"><?= Text::_($item->enrollment_mode === 'approval'
         ? 'COM_JLMS_CATALOG_APPROVAL_REQUIRED' : 'COM_JLMS_CATALOG_AUTO_ENROLLMENT') ?></p>
            <?php endif; ?>
            <?php if ($duration > 0 || $difficultyKey !== '') : ?>
     <p class="jlms-course-card__meta">
                <?php if ($duration > 0) :
                    ?><?= Text::sprintf('COM_JLMS_COURSE_DURATION_VALUE', $duration) ?><?php
                endif; ?>
                <?php if ($duration > 0 && $difficultyKey !== '') :
                    ?> · <?php
                endif; ?>
                <?php if ($difficultyKey !== '') :
                    ?><?= Text::_($difficultyKey) ?><?php
                endif; ?>
     </p>
            <?php endif; ?>
            <?php if (
            $enrollment !== null && $enrollment['access'] === 'available' && (int) $item
                ->delivery_enabled === 1
) : ?>
     <a class="jlms-course-card__action jlms-course-card__resume" href="<?=
         Route::_('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $enrollment['id']) ?>"><?=
         Text::_($enrollment['completed'] ? 'COM_JLMS_DASHBOARD_REVIEW' : 'COM_JLMS_DASHBOARD_RESUME') ?></a>
            <?php else : ?>
    <a class="jlms-course-card__action" href="<?=
        Route::_('index.php?option=com_jlms&view=course&id=' . (int) $item->id) ?>"><?=
        Text::_('COM_JLMS_CATALOG_VIEW_COURSE') ?></a>
            <?php endif; ?>
   </div>
