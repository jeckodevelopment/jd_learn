<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Classroom;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Jlms\Component\Jlms\Site\Helper\ClassroomLogout;
use Jlms\Component\Jlms\Site\Helper\PublicContentPreparation;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public string $mutationKey;
    public array $materials;
    public bool $materialDeliveryEnabled = false;

    public function display($tpl = null)
    {
        $this->item = $this->get('Item');
        $lesson = $this->item['lesson'];
        if (
            empty($lesson->prerequisite_blocked)
            && empty($lesson->schedule_blocked)
            && is_string($lesson->body ?? null)
        ) {
            // ClassroomModel resolves current enrollment, course and lesson access
            // before this view runs. Never dispatch content plugins for locked lessons.
            $lesson->body = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::classroomLessonBody(
                (int) $lesson->id,
                $lesson->body,
                $lesson
            );
            $transcriptField = match ((string) ($lesson->kind ?? '')) {
                'video' => 'video_transcript',
                'audio' => 'audio_transcript',
                default => null,
            };
            if (
                $transcriptField !== null
                && is_string($lesson->{$transcriptField} ?? null)
                && $lesson->{$transcriptField} !== ''
            ) {
                $lesson->{$transcriptField} = PublicContentPreparation::classroomLessonTranscript(
                    (int) $lesson->id,
                    $lesson->{$transcriptField},
                    $lesson
                );
            }
            // Lesson Editor fields are frozen and filtered by ACL/language in
            // LearningService::classroom(). Prepare them only after lesson access.
            foreach ($lesson->custom_fields ?? [] as $fieldIndex => $field) {
                if (($field['type'] ?? '') !== 'editor') {
                    continue;
                }
                foreach ($field['values'] ?? [] as $valueIndex => $value) {
                    if (!is_string($value)) {
                        continue;
                    }
                    $lesson->custom_fields[$fieldIndex]['values'][$valueIndex] =
                        PublicContentPreparation::classroomLessonField(
                            (int) $lesson->id,
                            $value,
                            $lesson
                        );
                }
            }
        }
        $app = \Joomla\CMS\Factory::getApplication();
        $materialService = $app->bootComponent('com_jlms')->getMaterialService();
        $this->materialDeliveryEnabled = $materialService->isPhpDeliveryEnabled();
        $this->materials = (!empty($this->item['lesson']->prerequisite_blocked) || !empty($this->item['lesson']
            ->schedule_blocked))
            ? ['course' => ['items' => [], 'page' => 0, 'total' => 0], 'lesson' => ['items' => [], 'page' => 0
                , 'total' => 0]]
            : $materialService->learnerLists(
                $app->getIdentity(),
                $app->getLanguage()->getTag(),
                $this->item['enrollment_id'],
                (int) $this->item['lesson']->id,
                $app->getInput()->getInt('course_material_page', 0),
                $app->getInput()->getInt('lesson_material_page', 0)
            );
        ClassroomLogout::register($app, (int) $this->item['course_id']);
        $this->mutationKey = bin2hex(random_bytes(16));
        $this->getDocument()->setTitle($this->item['title']);
        $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        $this->getDocument()->getWebAssetManager()->useScript('com_jlms.classroomOutline');
        if (
            $this->item['learning_window_open']
            && empty($this->item['lesson']->prerequisite_blocked) && empty($this->item['lesson']->schedule_blocked)
            && in_array($this->item['lesson']->kind, ['text', 'document', 'audio', 'video'], true)
        ) {
            $consultationMode = $this->item['consultation_mode'];
            $completionRecorded = false;
            foreach ($this->item['outline'] as $entry) {
                if ((int) $entry->id === (int) $lesson->id) {
                    $completionRecorded = $entry->state === 'completed';
                    break;
                }
            }
            $this->getDocument()->addScriptOptions('com_jlms.lessonProgress', [
                'completionRecorded' => $completionRecorded,
                'enrollment' => (int) $this->item['enrollment_id'],
                'lesson' => (int) $this->item['lesson']->id,
                'idempotencyKey' => bin2hex(random_bytes(16)),
                'token' => \Joomla\CMS\Session\Session::getFormToken(),
                'url' => \Joomla\CMS\Router\Route::_('index.php?option=com_jlms&task=lesson.begin&format=json', false),
                'labels' => ['pending' => \Joomla\CMS\Language\Text::_('COM_JLMS_LESSON_START_PENDING'),
                    'error' => \Joomla\CMS\Language\Text::_('COM_JLMS_LESSON_START_ERROR'),
                    'completionRecorded' => \Joomla\CMS\Language\Text::_('COM_JLMS_LESSON_COMPLETION_RECORDED'),
                    'completionNotRecorded' => \Joomla\CMS\Language\Text::_('COM_JLMS_LESSON_COMPLETION_NOT_RECORDED'),
                    'inProgress' => \Joomla\CMS\Language\Text::_(
                        $consultationMode ? 'COM_JLMS_LESSON_VISITED' : 'COM_JLMS_LESSON_IN_PROGRESS'
                    ),
                    'completed' => \Joomla\CMS\Language\Text::_(
                        $consultationMode ? 'COM_JLMS_LESSON_VISITED' : 'COM_JLMS_LESSON_COMPLETED'
                    )],
            ]);
            $this->getDocument()->getWebAssetManager()->useScript('com_jlms.lessonProgress');
        }
        if (
            $this->item['learning_window_open']
            && empty($this->item['lesson']->prerequisite_blocked) && empty($this->item['lesson']->schedule_blocked)
            && $this->item['lesson']->kind === 'audio'
        ) {
            $this->getDocument()->addScriptOptions('com_jlms.audio', [
                'enrollment' => (int) $this->item['enrollment_id'],
                'lesson' => (int) $this->item['lesson']->id,
                'resumeMs' => (int) ($this->item['lesson']->resume_ms ?? 0),
                'token' => \Joomla\CMS\Session\Session::getFormToken(),
                'url' => \Joomla\CMS\Router\Route::_('index.php?option=com_jlms&task=audio.save&format=json', false),
                'labels' => ['saving' => \Joomla\CMS\Language\Text::_('COM_JLMS_AUDIO_RESUME_SAVING'),
                    'saved' => \Joomla\CMS\Language\Text::_('COM_JLMS_AUDIO_RESUME_SAVED'),
                    'error' => \Joomla\CMS\Language\Text::_('COM_JLMS_AUDIO_RESUME_ERROR')],
            ]);
            $this->getDocument()->getWebAssetManager()->useScript('com_jlms.audio');
        }
        if (
            empty($this->item['lesson']->prerequisite_blocked) && empty($this->item['lesson']
            ->schedule_blocked) && $this->item['lesson']->kind === 'video'
        ) {
            $labels = [];
            foreach (
                ['consent', 'ready', 'error', 'offline', 'denied', 'conflict', 'completed', 'duration'
                , 'renewed', 'policy', 'loading', 'startup_request', 'startup_module', 'startup_provider'
                , 'saving', 'saved', 'youtube_csp', 'youtube_sdk', 'youtube_referrer', 'youtube_embed'
                , 'youtube_invalid', 'youtube_playback', 'youtube_missing', 'youtube_timeout'
                , 'youtube_stalled', 'youtube_retry'
                , 'vimeo_sdk', 'vimeo_timeout', 'vimeo_restricted', 'vimeo_password', 'vimeo_playback'
                , 'cloudflare_sdk', 'cloudflare_timeout', 'cloudflare_playback'] as $key
            ) {
                $labels[$key] = \Joomla\CMS\Language\Text::_(implode(
                    '_',
                    ['COM', 'JLMS', 'VIDEO', strtoupper($key === 'consent' ? 'consent_required' : $key)]
                ));
            }
            $labels['policy'] = \Joomla\CMS\Language\Text::_('COM_JLMS_VIDEO_EXTERNAL_PLAYBACK_BLOCKED');
            $labels['lesson_completed'] = \Joomla\CMS\Language\Text::_('COM_JLMS_LESSON_COMPLETED');
            $labels['rate_unavailable'] = \Joomla\CMS\Language\Text::_('COM_JLMS_VIDEO_SPEED_UNAVAILABLE');
            $labels['captions_off'] = \Joomla\CMS\Language\Text::_('COM_JLMS_VIDEO_CAPTIONS_OFF');
            $labels['captions_unavailable'] = \Joomla\CMS\Language\Text::_('COM_JLMS_VIDEO_CAPTIONS_UNAVAILABLE');
            $urls = [];
            foreach (['playback', 'save', 'renew', 'close'] as $task) {
                $urls[$task] = \Joomla\CMS\Router\Route::_(
                    'index.php?option=com_jlms&task=video.' . $task . '&format=json',
                    false
                );
            }
            $params = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
            $interval = (int) $params->get('video_save_interval_seconds', 20);
            $this->getDocument()->addScriptOptions('com_jlms.video', ['enrollment' => $this->item['enrollment_id'],
                'lesson' => (int) $this->item['lesson']->id, 'provider' => $this->item['lesson']->provider_key,
                'policy' => $params->get('video_external_policy', 'blocked'),
                'saveIntervalSeconds' => $interval >= 15 && $interval <= 30 ? $interval : 20,
                'token' => \Joomla\CMS\Session\Session::getFormToken(), 'urls' => $urls, 'labels' => $labels]);
            $this->getDocument()->getWebAssetManager()->useScript('com_jlms.video');
        }
        parent::display($tpl);
    }
}
