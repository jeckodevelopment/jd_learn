<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CourseSchedule;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Domain\TeachingRules;
use Jlms\Component\Jlms\Site\Helper\MaterialSize;
$course = $this->item['course'];
$presentation = $this->item['presentation'] ?? [];
$fieldOutput = [];
$presentationSections = [
    'objectives' => 'COM_JLMS_COURSE_OBJECTIVES',
    'audience' => 'COM_JLMS_COURSE_AUDIENCE',
    'prerequisite_text' => 'COM_JLMS_COURSE_PREREQUISITE_TEXT',
];
$difficultyLabels = [
    'beginner' => 'COM_JLMS_COURSE_BEGINNER',
    'intermediate' => 'COM_JLMS_COURSE_INTERMEDIATE',
    'advanced' => 'COM_JLMS_COURSE_ADVANCED',
];
$calendarLabels = [
    'publish_up' => 'COM_JLMS_CALENDAR_PUBLISH_UP',
    'publish_down' => 'COM_JLMS_CALENDAR_PUBLISH_DOWN',
    'starts_at' => 'COM_JLMS_CALENDAR_START',
    'ends_at' => 'COM_JLMS_CALENDAR_END',
];
$accessLabel = $this->hasContentAccess
    ? 'COM_JLMS_CONTENT_ACCESS_ALLOWED'
    : 'COM_JLMS_CONTENT_ACCESS_REQUIRED';
// This sheet describes the current catalogue calendar, not older assigned editions.
$editorialReviewClosed = !empty($this->enrollmentState['completed'])
    && !CourseSchedule::within(null, $this->item['calendar']['ends_at'] ?? null);
$isEnrollmentSuspended = ($this->enrollmentState['access'] ?? null) === 'suspended';
$isEnrollmentCancelled = ($this->enrollmentState['enrollment_status'] ?? null) === 'cancelled';
$unavailableEnrollmentLabel = match (true) {
    $isEnrollmentCancelled => 'COM_JLMS_COURSE_ENROLLMENT_CANCELLED',
    $isEnrollmentSuspended => 'COM_JLMS_COURSE_ENROLLMENT_SUSPENDED',
    default => 'COM_JLMS_COURSE_EXISTING_UNAVAILABLE',
};
$hasResumeAccess = $this->enrollmentState !== null
    && $this->enrollmentState['access'] === 'available'
    && (int) $course->delivery_enabled === 1;
$canResume = $hasResumeAccess && !$editorialReviewClosed;
$canAdmit = (int) $course->admissions_open === 1;
$autoStartEligible = $this->hasContentAccess && $this->canStartWindow && $canAdmit
    && $course->enrollment_mode === 'auto';
$deliveryEnabled = (int) $course->delivery_enabled === 1;
$canAutoStart = $autoStartEligible && $deliveryEnabled;
$autoStartPaused = $autoStartEligible && !$deliveryEnabled;
$canRequestApproval = $this->hasContentAccess && $this->canStartWindow && $canAdmit
    && $course->enrollment_mode === 'approval' && $this->approvalStatus === null;
$isWindowClosed = $this->hasContentAccess && !$this->canStartWindow;
$pendingLabel = Text::_('COM_JLMS_ENROLLMENT_MODE_PENDING');
$accessText = Text::_($accessLabel);
$showAccessText = !$isEnrollmentSuspended && !$isEnrollmentCancelled
    && !$this->pendingApproval && $this->approvalStatus !== 'rejected';
$previewActionLabel = Text::_('COM_JLMS_OPEN_PUBLIC_PREVIEW');
$materialActionLabel = Text::_('COM_JLMS_MATERIAL_PREVIEW_DOWNLOAD');
$materialPaging = $this->item['public_materials'] ?? [];
$hasPreviousMaterialPage = !empty($materialPaging['page']);
$hasNextMaterialPage = isset(
    $materialPaging['page'],
    $materialPaging['limit'],
    $materialPaging['total']
) && ($materialPaging['page'] + 1) * $materialPaging['limit'] < $materialPaging['total'];
$coverImageSrc = '';
if (!empty($presentation['image'])) {
    $coverImageSrc = $this->escape(Uri::root() . implode(
        '/',
        array_map('rawurlencode', explode('/', $presentation['image']))
    ));
}
$resumeUrl = '';
$resumeLabel = '';
if ($canResume) {
    $resumeUrl = Route::_(
        'index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $this->enrollmentState['id']
    );
    $resumeLabel = $this->enrollmentState['completed']
        ? 'COM_JLMS_DASHBOARD_REVIEW'
        : ($this->enrollmentState['learning_state'] === 'not_started'
            ? 'COM_JLMS_COURSE_BEGIN'
            : 'COM_JLMS_DASHBOARD_RESUME');
}
$publicLessonCount = array_sum(array_map('count', $this->item['lessons']));
$completionDetails = $this->item['completion'] ?? null;
$sequenceLabel = !empty($completionDetails) && $completionDetails['sequence_mode'] === 'sequential'
    ? 'COM_JLMS_COURSE_COMPLETION_SEQUENTIAL'
    : 'COM_JLMS_COURSE_COMPLETION_FREE';
$certificateLabel = !empty($completionDetails) && $completionDetails['certificate_planned']
    ? 'COM_JLMS_COURSE_CERTIFICATE_PLANNED'
    : 'COM_JLMS_COURSE_CERTIFICATE_NOT_PLANNED';
$completionThresholds = $completionDetails['required_video_thresholds'] ?? [];
$completionVideoLabel = match (count($completionThresholds)) {
    0 => '',
    1 => Text::sprintf(
        'COM_JLMS_COURSE_COMPLETION_VIDEO_THRESHOLD',
        TeachingRules::percent((int) $completionThresholds[0])
    ),
    default => Text::_('COM_JLMS_COURSE_COMPLETION_VIDEO_THRESHOLDS_VARY'),
};
foreach ([1, 2, 3] as $position) {
    $fieldOutput[$position] =
        \Joomla\Component\Fields\Administrator\Helper\FieldsHelper::render('com_jlms.course', 'fields.render', [
        'item' => $course, 'context' => 'com_jlms.course', 'fields' => $this->item['fields'][$position] ?? [],
    ]);
}
?>
<article id="jlms-course" class="jlms-course" data-course-id="<?= (int) $course->id ?>">
 <header id="jlms-course-header">
  <?php if ($this->pageHeading !== '' && $this->pageHeading !== (string) $course->title) : ?>
  <h1 class="page-header"><?= $this->escape($this->pageHeading) ?></h1>
  <h2 id="jlms-course-title"><?= $this->escape($course->title) ?></h2>
  <?php else : ?>
  <h1 id="jlms-course-title"><?= $this->escape($course->title) ?></h1>
  <?php endif; ?>
  <a id="jlms-course-category" href="<?=
      Route::_('index.php?option=com_jlms&view=category&id=' . (int) $course->catid) ?>"><?=
      $this->escape($course->category_title) ?></a>
 </header>
 <?php if (!empty($this->item['teachers'])) :
        ?><section id="jlms-course-teachers"><h2><?= Text::_('COM_JLMS_TEACHERS') ?></h2>
        <?php foreach ($this->item['teachers'] as $teacher) :
            ?><article id="jlms-course-teacher-<?=
                (int) $teacher['id'] ?>" class="jlms-course-teacher">
            <h3><a class="jlms-course-teacher__identity" href="<?=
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
                <img class="jlms-teacher-avatar" src="<?= $this->escape(Uri::root() .
                    implode('/', array_map('rawurlencode', explode('/', $teacherImage)))) ?>"
    alt="" loading="lazy" width="40" height="40" decoding="async">
<?php else : ?>
                <span class="jlms-teacher-avatar jlms-teacher-avatar--fallback" aria-hidden="true"><?=
                $this->escape(\Joomla\String\StringHelper::substr((string) $teacher['title'], 0, 1)) ?></span>
<?php endif; ?>
                <span><?= $this->escape($teacher['title']) ?></span></a></h3></article><?php
        endforeach; ?></section><?php
 endif; ?>
 <?php if (trim($fieldOutput[1]) !== '') :
        ?><div id="jlms-course-fields-after-title" class="jlms-course-fields"><?=
            $fieldOutput[1] /* Prepared and rendered by native com_fields layouts. */ ?></div><?php
 endif; ?>
 <div id="jlms-course-layout" class="jlms-course-layout">

 <div id="jlms-course-main" class="jlms-course-main">
 <?php if (!empty($presentation['image'])) : ?>
 <div id="jlms-course-cover" class="jlms-course-cover"><img src="<?= $coverImageSrc ?>"
    alt="<?= $this->escape($presentation['image_alt']) ?>" width="640" height="360" decoding="async"></div>
 <?php endif; ?>
 <?php if (trim($fieldOutput[2]) !== '') :
        ?><div id="jlms-course-fields-before-content" class="jlms-course-fields"><?= $fieldOutput[2] ?></div><?php
 endif; ?>
 <?php if (trim((string) $course->summary) !== "") : ?>
 <section id="jlms-course-summary"><h2><?=
     Text::_('COM_JLMS_COURSE_PRESENTATION') ?></h2><p><?=
     nl2br($this->escape((string) $course->summary)) ?></p></section>
 <?php endif; ?>
 <?php if (!empty($presentation['description'])) : ?>
 <section id="jlms-course-description" class="jlms-course-description"><h2><?=
     Text::_('COM_JLMS_COURSE_DESCRIPTION') ?></h2><div><?=
     $presentation['description'] /* Strictly allowlisted by CoursePresentation::fromSnapshot. */ ?></div></section>
 <?php endif; ?>
 <?php foreach ($presentationSections as $field => $label) : ?>
        <?php if (!empty($presentation[$field])) : ?>
 <section id="jlms-course-<?=
     str_replace('_', '-', $field) ?>" class="jlms-course-presentation-section"><h2><?=
     Text::_($label) ?></h2><p><?=
     nl2br($this->escape($presentation[$field])) ?></p></section>
        <?php endif; ?>
 <?php endforeach; ?>
 <?php if (trim($fieldOutput[3]) !== '') :
        ?><div id="jlms-course-fields-after-content" class="jlms-course-fields"><?= $fieldOutput[3] ?></div><?php
 endif; ?>
 </div>
 <div id="jlms-course-sidebar" class="jlms-course-sidebar"><div class="jlms-course-sidebar__inner">
 <?php if ($this->canMessageLearners) : ?>
  <p><a id="jlms-course-message-learners" class="btn btn-outline-primary" href="<?=
        Route::_('index.php?option=com_jlms&view=coursemessage&id=' . (int) $course->id)
    ?>"><?= Text::_('COM_JLMS_TEACHER_MESSAGE_LEARNERS') ?></a></p>
 <?php endif; ?>
 <aside id="jlms-course-access" class="jlms-course-access">
 <?php if ($showAccessText) : ?>
 <p><?= $accessText ?></p>
 <?php endif; ?>
                                                              <?php if ($this->isGuest) : ?>
  <a id="jlms-course-login" class="btn btn-primary" href="<?= Route::_('index.php?option=com_users&view=login&return=' .
    base64_encode('index.php?option=com_jlms&view=course&id=' .
    (int) $course->id)) ?>"><?= Text::_('COM_JLMS_LOGIN_TO_LEARN') ?></a>
                                                              <?php elseif ($this->enrollmentState !== null) : ?>
                                                                  <?php if ($canResume) : ?>
   <a id="jlms-course-resume" class="btn btn-primary" href="<?= $resumeUrl ?>"><?= Text::_($resumeLabel) ?></a>
                                                                  <?php elseif ($hasResumeAccess) : ?>
<p id="jlms-course-window-closed"><?= Text::_('COM_JLMS_CALENDAR_CLOSED') ?></p>
                                                                  <?php else :
                                                                        ?>
<p id="jlms-course-existing-unavailable"><?= Text::_($unavailableEnrollmentLabel) ?></p><?php
                                                                  endif; ?>
                                                              <?php elseif ($this->pendingApproval) : ?>
  <p id="jlms-course-approval-pending"><?= Text::_('COM_JLMS_COURSE_APPROVAL_PENDING') ?></p>
                                                              <?php elseif ($this->approvalStatus === 'rejected') : ?>
  <p data-jlms-approval-state="rejected"><?= Text::_('COM_JLMS_COURSE_APPROVAL_REJECTED') ?></p>
                                                              <?php elseif ($this->approvalStatus === 'approved') : ?>
  <p><?= Text::_('COM_JLMS_ENROLLMENT_REQUEST_ALREADY_DECIDED') ?></p>
                                                              <?php elseif ($canAutoStart) : ?>
  <form id="jlms-start-form" method="post" action="<?= Route::_('index.php?option=com_jlms') ?>">
   <input type="hidden" name="task" value="enrollment.start">
   <input type="hidden" name="jform[course_id]" value="<?= (int) $course->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
   <label class="jlms-course-consent"><input type="checkbox"
    name="jform[course_announcement_consent]"
    value="1"> <?= Text::_('COM_JLMS_MAIL_CONSENT_ENROLLMENT_CHECKBOX') ?></label>
                                                                  <?php // Distinct enrollment action. ?>
                                                                  <?= HTMLHelper::_('form.token') ?>
   <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_COURSE_ENROLL_START') ?></button>
  </form>
                                                              <?php elseif ($canRequestApproval) : ?>
  <form id="jlms-enrollment-request-form" method="post" action="<?= Route::_('index.php?option=com_jlms') ?>">
   <input type="hidden" name="task" value="enrollment.request">
   <input type="hidden" name="jform[course_id]" value="<?= (int) $course->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                                                                  <?= HTMLHelper::_('form.token') ?>
   <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_ENROLLMENT_REQUEST_SUBMIT') ?></button>
  </form>
  <p><?= Text::_('COM_JLMS_ENROLLMENT_REQUEST_EXPLANATION') ?></p>
                                                              <?php elseif ($autoStartPaused) : ?>
  <p><?= Text::_('COM_JLMS_COURSE_DELIVERY_SUSPENDED') ?></p>
                                                              <?php elseif ($this->hasContentAccess && !$canAdmit) : ?>
  <p id="jlms-course-admissions-closed"><?= Text::_('COM_JLMS_COURSE_ADMISSIONS_CLOSED') ?></p>
                                                              <?php elseif ($isWindowClosed) :
                                                                    ?><p id="jlms-course-window-closed"><?=
                                                                        Text::_('COM_JLMS_CALENDAR_CLOSED') ?></p>
                                                              <?php elseif ($this->hasContentAccess) :
                                                                    ?><p><?= $pendingLabel ?></p><?php
                                                              endif; ?></aside>
 <section id="jlms-course-facts"><h2><?= Text::_('COM_JLMS_COURSE_FACTS') ?></h2><dl>
        <?php if (!empty($presentation['difficulty'])) :
            ?><dt><?= Text::_('COM_JLMS_COURSE_DIFFICULTY') ?></dt>
            <dd id="jlms-course-difficulty"><?= Text::_($difficultyLabels[$presentation['difficulty']]) ?></dd><?php
        endif; ?>
        <?php if (!empty($presentation['estimated_minutes'])) :
            ?><dt><?=
                Text::_('COM_JLMS_COURSE_ESTIMATED_MINUTES') ?></dt><dd id="jlms-course-estimated-duration"><?=
                Text::sprintf('COM_JLMS_COURSE_DURATION_VALUE', (int) $presentation['estimated_minutes']) ?></dd><?php
        endif; ?>
  <dt><?= Text::_('COM_JLMS_CURRICULUM') ?></dt>
  <dd><?= Text::plural('COM_JLMS_COURSE_MODULE_COUNT', count($this->item['modules'])) ?>
    · <?= Text::sprintf($publicLessonCount === 1 ? 'COM_JLMS_COURSE_LESSONS_1'
        : 'COM_JLMS_COURSE_LESSONS_MORE', $publicLessonCount) ?></dd>
 </dl></section>

 <?php if (!empty($this->item['completion'])) :
        $completion = $this->item['completion']; ?>
 <section id="jlms-course-completion" aria-labelledby="jlms-course-completion-title">
  <h2 id="jlms-course-completion-title"><?= Text::_('COM_JLMS_COURSE_COMPLETION_TITLE') ?></h2>
        <?php if ($completion['mode'] === 'consultation') : ?>
   <p id="jlms-course-completion-policy"><?= Text::_('COM_JLMS_CONSULTATION_COMPLETION_UNAVAILABLE') ?></p>
        <?php else : ?>
   <p id="jlms-course-completion-policy"><?= Text::_('COM_JLMS_COURSE_COMPLETION_ALL_REQUIRED') ?></p>
   <p id="jlms-course-completion-sequence"><?= Text::_($sequenceLabel) ?></p>
            <?php if ($completionVideoLabel !== '') : ?>
   <p id="jlms-course-completion-video"><?= $completionVideoLabel ?></p>
            <?php endif; ?>
   <p id="jlms-course-completion-certificate"><?= Text::_($certificateLabel) ?></p>
            <?php if ($completion['certificate_planned']) :
                ?>
<p class="small" id="jlms-course-certificate-caveat"><?= Text::_('COM_JLMS_COURSE_CERTIFICATE_CONDITIONAL') ?></p><?php
            endif; ?>
        <?php endif; ?>
 </section>
 <?php endif; ?>
 </div></div>
 <div id="jlms-course-supplemental" class="jlms-course-supplemental">
 <?php if (!empty($this->item['calendar'])) :
        $calendar = $this->item['calendar']; ?>
 <section id="jlms-course-calendar"><h2><?=
     Text::_('COM_JLMS_CALENDAR') ?></h2><p><?=
     Text::_('COM_JLMS_CALENDAR_ZONE') ?>: <?=
     $this->escape($calendar['timezone']) ?></p><dl>
        <?php foreach ($calendarLabels as $key => $label) :
            if ($calendar[$key] === null) {
                continue;
            }
            $calendarDisplay = $this->escape(CourseSchedule::display(
                $calendar[$key],
                $calendar['timezone'],
                true
            )); ?>
 <dt><?= Text::_($label) ?></dt><dd><?= $calendarDisplay ?></dd><?php
        endforeach; ?></dl>
 <p><?= Text::_('COM_JLMS_CALENDAR_POLICY') ?></p></section><?php
 endif; ?>
 <section id="jlms-course-outline"><h2><?= Text::_('COM_JLMS_CURRICULUM') ?></h2>
 <?php $moduleIndex = 0; foreach ($this->item['modules'] as $module) : ?>
  <details id="jlms-module-<?=
      (int) $module->id ?>" class="jlms-module"<?=
      $moduleIndex++ === 0 ? ' open' : '' ?>><summary class="jlms-module__summary"><h3 class="jlms-module__title"><?=
      $this->escape($module->title) ?></h3></summary>
   <ol class="jlms-module__lessons"><?php foreach ($this->item['lessons'][(int) $module->id] ?? [] as $lesson) :
        $lessonRequirementLabel = Text::_($lesson->required ? 'COM_JLMS_REQUIRED' : 'COM_JLMS_OPTIONAL');
        $canPreviewLesson = !empty($this->item['public_previews'])
            && in_array((string) $lesson->kind, ['text', 'document'], true)
            && (int) $lesson->preview === 1;
        $lessonPreviewUrl = Route::_(
            'index.php?option=com_jlms&view=lessonpreview&course_id=' . (int) $course->id
                . '&lesson_id=' . (int) $lesson->id
        );
        ?>
    <li id="jlms-lesson-<?= (int) $lesson->id ?>" class="jlms-lesson">
    <span class="jlms-lesson__title"><?= $this->escape($lesson->title) ?></span>
    <span class="jlms-lesson__requirement"><?= $lessonRequirementLabel ?></span><?php if ($canPreviewLesson) :
        ?> <a class="jlms-lesson__public-preview" href="<?= $lessonPreviewUrl ?>"><?= $previewActionLabel ?></a><?php
                                           endif; ?></li>
                                    <?php endforeach; ?></ol>
  </details>
 <?php endforeach; ?></section>
<?php if (!empty($this->item['public_materials']['items'])) :
    ?><section id="jlms-course-materials"><h2><?= Text::_('COM_JLMS_COURSE_MATERIALS') ?></h2>
 <ul class="jlms-material-list"><?php foreach ($this->item['public_materials']['items'] as $material) :
        $materialPreviewUrl = Route::_(
            'index.php?option=com_jlms&task=attachment.publicpreview&format=raw&course_id='
            . (int) $course->id . '&id=' . (int) $material->id
        );
        ?><li id="jlms-material-<?= (int) $material->id ?>" class="jlms-material">
  <span class="jlms-material__title"><?= $this->escape($material->title) ?></span>
        <?php if (trim((string) $material->description) !== '') :
            ?><p class="jlms-material__meta"><?= nl2br($this->escape($material->description)) ?></p><?php
        endif; ?>
  <span class="jlms-material__meta"><?=
      $this->escape($material->original_name) ?> · <?=
      $this->escape($material->mime_type) ?> · <?=
      $this->escape(MaterialSize::format((int) $material->byte_size)) ?></span>
  <a class="jlms-material__action" href="<?= $materialPreviewUrl ?>"><?= $materialActionLabel ?></a>
 </li>
                                <?php endforeach; ?></ul>
    <?php if ($hasPreviousMaterialPage || $hasNextMaterialPage) :
        ?><nav aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>">
        <?php if ($hasPreviousMaterialPage) :
            ?><a href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course->id .
    '&course_material_page=' . ($this->item['public_materials']['page'] - 1)) ?>"><?= Text::_('JPREV') ?></a><?php
        endif; ?>
        <?php if ($hasNextMaterialPage) :
            ?><a href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course->id .
    '&course_material_page=' . ($this->item['public_materials']['page'] + 1)) ?>"><?= Text::_('JNEXT') ?></a><?php
        endif; ?>
 </nav>
    <?php endif; ?></section><?php
endif; ?>
 </div>

 </div>
 <a id="jlms-course-back"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a>
</article>
