<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
$i = $this->item;
$attempt = $i['attempt'];
$open = $attempt && $attempt['state'] === 'open';
$windowBlocked = $attempt && $attempt['state'] === 'window_closed';
$feedback = !$open && $i['feedback_available'];
$answered = 0;
foreach ($i['questions'] as $question) {
    if ($question['selected'] !== []) {
        $answered++;
    }
}
$questionTotal = count($i['questions']);
$quizPage = Uri::getInstance()->toString(['path', 'query']);
$answerSummary = Text::sprintf('COM_JLMS_QUIZ_ANSWER_SUMMARY', $answered, $questionTotal);
$unansweredSummary = Text::sprintf('COM_JLMS_QUIZ_UNANSWERED_SUMMARY', $questionTotal - $answered);
$assessmentLabel = Text::_($i['assessment'] === 'practice' ? 'COM_JLMS_QUIZ_PRACTICE' : 'COM_JLMS_QUIZ_GRADED');
$rulesLabel = Text::_('COM_JLMS_QUIZ_RULES') . ': ' . (int) $i['question_count']
    . ' · ' . Text::_('COM_JLMS_QUIZ_THRESHOLD') . ' '
    . $this->escape((string) ($i['threshold'] / 100)) . '% · '
    . Text::_('COM_JLMS_QUIZ_RUNTIME_TIME');
$attemptQuota = $i['remaining_attempts'] === null
    ? Text::_('COM_JLMS_QUIZ_UNLIMITED')
    : (int) ($i['used_attempts'] + $i['remaining_attempts']);
$attemptSummary = Text::_('COM_JLMS_QUIZ_ATTEMPTS') . ': '
    . (int) $i['used_attempts'] . ' / ' . $attemptQuota;
$feedbackLabel = Text::_(match ($i['feedback_policy']) {
    'never' => 'COM_JLMS_QUIZ_FEEDBACK_NEVER',
    'after_submit' => 'COM_JLMS_QUIZ_FEEDBACK_PRACTICE',
    default => 'COM_JLMS_QUIZ_FEEDBACK_DEFAULT',
});
$availabilitySummary = Text::_('COM_JLMS_QUIZ_NEXT') . ': '
    . $this->escape(gmdate('Y-m-d H:i:s', $i['next_attempt_at'])) . ' UTC · '
    . Text::_('COM_JLMS_QUIZ_FEEDBACK') . ': ' . $feedbackLabel;
$timeAllowanceSummary = Text::_('COM_JLMS_QUIZ_TIME_EXTRA') . ': '
    . (int) $i['extra_time_seconds'] . ' s · '
    . Text::_('COM_JLMS_QUIZ_TIME_NEXT') . ': '
    . (int) $i['next_time_seconds'] . ' s';
$deadlineSummary = $attempt && $attempt['deadline'] !== null
    ? Text::_('COM_JLMS_QUIZ_EXTEND_DEADLINE') . ': '
        . $this->escape(gmdate('Y-m-d H:i:s', (int)$attempt['deadline'])) . ' UTC'
    : '';
$attemptWindowSummary = $attempt && ($attempt['window_close_at'] ?? null) !== null
    ? Text::_('COM_JLMS_QUIZ_SAVED_WINDOW_END') . ': '
        . $this->escape(gmdate('Y-m-d H:i:s', (int) $attempt['window_close_at'])) . ' UTC'
    : '';
$windowEndSummary = '';
if (!$open && $i['start_window_close_at'] !== null) {
    $windowEndSummary = Text::_('COM_JLMS_QUIZ_WINDOW_END') . ': '
        . $this->escape(gmdate('Y-m-d H:i:s', (int) $i['start_window_close_at'])) . ' UTC';
}
$attemptResultSummary = '';
if ($attempt && !$open && !$windowBlocked) {
    $attemptResultKey = $attempt['state'] === 'invalidated'
        ? 'COM_JLMS_QUIZ_CANCELLED'
        : ($attempt['passed'] ? 'COM_JLMS_QUIZ_PASSED' : 'COM_JLMS_QUIZ_FAILED');
    $attemptResultSummary = Text::_($attemptResultKey) . ': '
        . ($attempt['score_points'] === null ? '—' : (int) $attempt['score_points'])
        . '/' . (int) $attempt['max_points'];
}
$insufficientWindowSummary = !empty($i['start_window_insufficient'])
    ? Text::sprintf(
        'COM_JLMS_QUIZ_WINDOW_INSUFFICIENT',
        (int) $i['next_time_seconds'],
        (int) $i['remaining_window_seconds']
    )
    : '';
$bestScoreSummary = $i['best']
    ? Text::_('COM_JLMS_QUIZ_BEST') . ': '
        . (int) $i['best']['score_points'] . '/' . (int) $i['best']['max_points']
    : '';
?>
<section id="jlms-quiz" class="jlms-quiz" data-enrollment-id="<?= (int)$i['enrollment_id'] ?>">
 <header id="jlms-quiz-header">
  <h1><?= $this->escape($i['title']) ?></h1>
  <p><?= $this->escape($assessmentLabel) ?><?php if ($attempt) : ?>
   · <?= Text::_('COM_JLMS_QUIZ_ATTEMPT') ?> <?= (int) $attempt['number'] ?>
     <?php endif; ?></p>
 </header>
 <section id="jlms-quiz-rules" class="jlms-card jlms-quiz-rules">
  <h2><?= Text::_('COM_JLMS_QUIZ_CONDITIONS') ?></h2>
  <p><?= $rulesLabel ?> <span id="jlms-quiz-duration"><?= (int)$i['time_seconds'] ?></span> s</p>
  <p><?= $attemptSummary ?></p>
  <p><?= Text::_('COM_JLMS_QUIZ_SAVE_NOTICE') ?></p>
 </section>
 <p id="jlms-quiz-availability"><?= $availabilitySummary ?></p>
 <p id="jlms-quiz-time-allowance"><?= $timeAllowanceSummary ?></p>
 <p id="jlms-quiz-extension"
    role="status"
    aria-live="polite"><?= Text::_('COM_JLMS_QUIZ_EXTEND_NOTICE') ?>: <?= (int)$i['extension_seconds'] ?></p>
 <?php if (!$open && $i['start_window_close_at'] !== null) :
        ?><p id="jlms-quiz-window-end"><?= $windowEndSummary ?></p><?php
 endif; ?>
 <p id="jlms-quiz-warning" role="alert" aria-live="assertive"></p>
 <p id="jlms-quiz-status" role="status" aria-live="polite"></p>
 <p id="jlms-quiz-timer" role="timer" aria-live="off"><?= $deadlineSummary ?></p>
 <?php if ($attemptWindowSummary !== '') :
        ?><p><?= $attemptWindowSummary ?></p><?php
 endif; ?>
 <noscript><p><?= Text::_('COM_JLMS_QUIZ_JS_REQUIRED') ?></p></noscript>
 <?php if ($attempt && !$open && !$windowBlocked) : ?>
 <section id="jlms-quiz-result" class="jlms-card jlms-quiz-result"><h2><?= Text::_('COM_JLMS_QUIZ_RESULT') ?></h2>
<p data-jlms-state-display="<?= $attempt['state'] === 'invalidated'
    ? 'warning' : ($attempt['passed'] ? 'success' : 'error') ?>">
       <span class="jlms-state-icon" aria-hidden="true"></span>
        <?= $attemptResultSummary ?></p>
        <?php if ($attempt['state'] === 'expired') : ?>
            <p><?= Text::_('COM_JLMS_QUIZ_EXPIRED') ?></p>
        <?php endif; ?>
        <?php if ($attempt['state'] === 'invalidated') :
            ?><p id="jlms-quiz-invalidated"><?= Text::_('COM_JLMS_QUIZ_CANCELLED_NOTICE') ?></p><?php
        endif; ?>
        <?php if (!$i['feedback_available']) :
            ?><p><?= Text::_('COM_JLMS_QUIZ_FEEDBACK_LOCKED') ?></p><?php
        endif; ?></section>
 <?php endif; ?>
 <form id="jlms-quiz-form">
 <?php if ($open && $questionTotal > 0) : ?>
 <nav id="jlms-quiz-navigation" class="jlms-quiz-navigation"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_QUIZ_NAVIGATION')) ?>">
  <p id="jlms-quiz-answered" role="status" aria-live="polite"><?= $this->escape($answerSummary) ?></p>
  <ol>
        <?php foreach ($i['questions'] as $index => $question) :
            $jumpUrl = $quizPage . '#jlms-quiz-question-' . (int) $question['id'];
            $hasAnswer = $question['selected'] !== [];
            $answerKey = $hasAnswer ? 'COM_JLMS_QUIZ_HAS_ANSWER' : 'COM_JLMS_QUIZ_NO_ANSWER';
            ?>
    <li><a href="<?= $this->escape($jumpUrl) ?>"
      data-jlms-quiz-jump="<?= (int) $question['id'] ?>">
            <?= Text::_('COM_JLMS_QUIZ_QUESTION') ?> <?= (int) ($index + 1) ?>
      <span data-jlms-quiz-jump-state><?= Text::_($answerKey) ?></span></a></li>
        <?php endforeach; ?>
  </ol>
 </nav>
 <?php endif; ?>
 <div id="jlms-quiz-questions">
 <?php foreach ($i['questions'] as $index => $q) : ?>
 <fieldset id="jlms-quiz-question-<?= (int)$q['id'] ?>"
    class="jlms-quiz-question"
    data-question-id="<?= (int)$q['id'] ?>" tabindex="-1"<?= $open ? '' : ' disabled' ?>>
  <legend><?= Text::_('COM_JLMS_QUIZ_QUESTION') ?> <?= (int)($index + 1) ?> (<?= (int)$q['max_points'] ?>)</legend>
  <div class="jlms-quiz-question__prompt"><?= $q['prompt'] /* Sanitised core HTML at attempt creation. */ ?></div>
        <?php foreach ($q['options'] as $o) :
            $control = 'jlms-quiz-option-' . (int)$q['id'] . '-' . $o['id'];
            $selected = in_array($o['id'], $q['selected'], true);
            $reviewState = '';
            $reviewKey = '';
            if ($feedback) {
                $correct = in_array($o['id'], $q['correct'], true);
                if ($correct && $selected) {
                    $reviewState = 'success';
                    $reviewKey = 'COM_JLMS_QUIZ_OPTION_CORRECT';
                } elseif ($selected) {
                    $reviewState = 'error';
                    $reviewKey = 'COM_JLMS_QUIZ_OPTION_INCORRECT';
                } elseif ($correct) {
                    $reviewState = 'warning';
                    $reviewKey = 'COM_JLMS_QUIZ_OPTION_MISSED';
                }
            }
            ?>
  <div class="jlms-quiz-question__option"><input id="<?= $this->escape($control) ?>"
  type="<?= $q['kind'] === 'multiple' ? 'checkbox' : 'radio' ?>" name="answer_<?= (int)$q['id'] ?>[]"
  value="<?= $this->escape($o['id']) ?>"<?= $selected ? ' checked' : '' ?>><label
  for="<?= $this->escape($control) ?>"><?= $this->escape($o['label']) ?>
            <?php if ($reviewKey !== '') : ?>
    <span class="jlms-quiz-option-review" data-jlms-state-display="<?= $reviewState ?>">
     <span class="jlms-state-icon" aria-hidden="true"></span>
                <?= Text::_($reviewKey) ?>
    </span>
            <?php endif; ?>
  </label></div>
        <?php endforeach; ?>
        <?php if ($open) :
            ?><button type="button"
    class="btn btn-link jlms-quiz-clear" data-jlms-quiz-clear><?= Text::_('COM_JLMS_QUIZ_CLEAR') ?></button><?php
        endif; ?>
        <?php if ($feedback) :
            ?><div class="jlms-quiz-question__feedback">
<p><?= Text::_('COM_JLMS_QUIZ_POINTS_AWARDED') ?>: <?= (int) $q['awarded_points'] ?>/<?= (int) $q['max_points'] ?></p>
<p><?= Text::_('COM_JLMS_QUIZ_CORRECT') ?>: <?php $correctLabels = [];
foreach ($q['options'] as $o) {
    if (in_array($o['id'], $q['correct'], true)) {
        $correctLabels[] = $o['label'];
    }
}
echo $this->escape(implode(', ', $correctLabels)); ?></p><?= $q['explanation'] /* Sanitised core HTML. */ ?></div><?php
        endif; ?>
 </fieldset>
 <?php endforeach; ?>
 </div>
 <?php if ($open) : ?>
 <section id="jlms-quiz-summary" class="jlms-card">
  <h2><?= Text::_('COM_JLMS_QUIZ_SUBMISSION_SUMMARY') ?></h2>
  <p id="jlms-quiz-unanswered"><?= $this->escape($unansweredSummary) ?></p>
 </section>
 <?php endif; ?>
 <div id="jlms-quiz-actions">
 <?php if ($open) :
        ?><button id="jlms-quiz-save"
    class="btn btn-secondary"
    type="button"><?= Text::_('COM_JLMS_QUIZ_SAVE') ?></button><button id="jlms-quiz-submit"
    class="btn btn-primary"
    type="submit"><?= Text::_('COM_JLMS_QUIZ_SUBMIT') ?></button>
 <?php elseif ($i['can_start']) :
        ?><button id="jlms-quiz-start"
    class="btn btn-primary"
    type="button"><?= Text::_('COM_JLMS_QUIZ_START') ?></button>
 <?php elseif ($windowBlocked) : ?>
 <p role="status"><?= Text::_('COM_JLMS_QUIZ_ATTEMPT_WINDOW_NOTICE') ?></p>
 <?php elseif (!empty($i['start_window_insufficient'])) : ?>
 <p id="jlms-quiz-window-insufficient"
 role="status"><?= $insufficientWindowSummary ?></p>
 <?php elseif (!empty($i['start_window_closed'])) :
        ?><p><?= Text::_(!empty($i['start_lesson_closed'])
            ? 'COM_JLMS_LESSON_CLOSED' : 'COM_JLMS_LEARNING_WINDOW') ?></p><?php
 else :
        ?><p><?= Text::_('COM_JLMS_QUIZ_UNAVAILABLE') ?></p><?php
 endif; ?>
 <?php if ($i['active_attempt_id'] && (!$attempt || $i['active_attempt_id'] !== $attempt['id'])) :
        ?><a href="<?= Route::_('index.php?option=com_jlms&view=quiz&id=' . (int)$i['enrollment_id'] .
    '&lesson_id=' . (int)$i['lesson_id'] . '&attempt_id=' .
    (int)$i['active_attempt_id']) ?>"><?= Text::_('COM_JLMS_QUIZ_RESUME') ?></a><?php
 endif; ?>
 </div></form>
 <section id="jlms-quiz-history" class="jlms-card jlms-quiz-history"><h2><?= Text::_('COM_JLMS_QUIZ_HISTORY') ?></h2>
 <?php if ($i['best']) :
        ?><p><?= $bestScoreSummary ?></p><?php
 endif; ?>
 <ol><?php foreach ($i['history'] as $entry) :
        $historyAttemptLabel = Text::_('COM_JLMS_QUIZ_ATTEMPT');
        $entryIsInvalidated = $entry['status'] === 'invalidated';
        $entryStatusKey = match ($entry['status']) {
            'open' => 'COM_JLMS_QUIZ_STATUS_OPEN',
            'expired' => 'COM_JLMS_QUIZ_STATUS_EXPIRED',
            'window_closed' => 'COM_JLMS_QUIZ_STATUS_WINDOW_CLOSED',
            'invalidated' => 'COM_JLMS_QUIZ_CANCELLED',
            default => 'COM_JLMS_QUIZ_STATUS_SUBMITTED',
        };
        $historyEntryLabel = $historyAttemptLabel . ' ' . (int) $entry['attempt_no'];
        $historyEntryUrl = Route::_(
            'index.php?option=com_jlms&view=quiz&id=' . (int)$i['enrollment_id']
                . '&lesson_id=' . (int)$i['lesson_id'] . '&attempt_id=' . (int)$entry['id']
        );
        ?><li><a href="<?= $historyEntryUrl ?>"><?= $historyEntryLabel ?></a>
    · <?= Text::_($entryStatusKey) ?>
        <?php if (!$entryIsInvalidated && $entry['score_points'] !== null) : ?>
    · <?= (int) $entry['score_points'] ?>/<?= (int) $entry['max_points'] ?>
        <?php endif; ?></li><?php
     endforeach; ?></ol></section>
 <a id="jlms-quiz-back" class="jlms-button jlms-button--secondary"
 href="<?= Route::_('index.php?option=com_jlms&view=classroom&id=' . (int)$i['enrollment_id'] .
    '&lesson_id=' . (int)$i['lesson_id']) ?>"><?= Text::_('COM_JLMS_QUIZ_CLASSROOM') ?></a>
</section>
