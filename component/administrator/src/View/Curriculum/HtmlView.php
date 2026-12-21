<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Curriculum;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Administrator\Application\CourseSchedule;
use Jlms\Component\Jlms\Administrator\Application\CourseVersionCopy;
use Jlms\Component\Jlms\Administrator\Application\VideoPoster;
use Jlms\Component\Jlms\Administrator\Domain\LessonAvailability;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Jlms\Component\Jlms\Administrator\Domain\TeachingRules;

final class HtmlView extends BaseHtmlView
{
    public array $outline;
    public $moduleForm;
    public $lessonForm;
    public $rulesForm;
    public ?array $teachingRules = null;
    public array $lessonsByModule = [];
    public bool $editable = false;
    public bool $canDuplicateCourse = false;
    public bool $canRestoreProgramme = false;
    public bool $canOpenWorkingCopy = false;
    public bool $workingCopyPermissionRequired = false;
    public bool $canDelete = false;
    public array $transitions = [];
    public string $publicationNotice = '';
    public bool $inReview = false;
    public array $publicationReadiness = ['blockers' => [], 'warnings' => []];
    public array $videoProviders = [];
    public bool $canConfigureVideo = false;
    public bool $canManagePlugins = false;
    public bool $canManageFields = false;
    public bool $canMaterials = false;
    public bool $canUploadLocalVideo = false;
    public array $localVideoUploadMessages = [];
    public bool $canQuiz = false;
    public bool $canManagePublishedQuizAttempts = false;
    public string $editorMode = '';
    public bool $hasRecoveredEditorInput = false;
    public string $itemAction = '';
    public ?object $selectedItem = null;
    public int $selectedModule = 0;


    public function display($tpl = null)
    {
        $this->outline = $this->get('Outline');
        $version = $this->outline['version'];
        $course = $this->outline['course'];
        foreach ($this->outline['lessons'] as $lesson) {
            $this->lessonsByModule[(int) $lesson->module_id][] = $lesson;
        }
        $app = Factory::getApplication();
        $actor = \Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess::fresh($app->getIdentity());
        $this->canDuplicateCourse = $version
        && \Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess::canCreate(Factory::getContainer()
        ->get(\Joomla\Database\DatabaseInterface::class), $actor, (int) $course->catid);
        $publication = $app->bootComponent('com_jlms')->getPublicationService();
        $this->inReview = $publication->isInReview((int) $course->id);
        $locked = ($course->checked_out && (int) $course->checked_out !== (int) $actor->id);
        $locked = $locked || ($version && $version->checked_out && (int) $version->checked_out !== (int) $actor->id);
        $this->editable = $version && $version->status === 'draft' && !$locked && !$this->inReview;
        if (
            $version && $version->status === 'published' && (int) $course->current_version_id === (int) $version->id
            && !$locked && !$this->inReview
        ) {
            $hasDraft = in_array('draft', array_column($this->outline['versions'], 'status'), true);
            $db = Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
            // Returning an existing draft copies nothing. Only a new copy needs content-specific permissions.
            $this->canOpenWorkingCopy = $hasDraft || (new CourseVersionCopy($db))->canCopyCourseContent(
                $actor,
                (int) $course->id,
                (int) $version->id
            );
            $this->workingCopyPermissionRequired = !$this->canOpenWorkingCopy;
        }
        $this->canRestoreProgramme = $version && !$locked && $course->current_version_id !== null
            && (int)$course->current_version_id !== (int)$version->id
                && in_array($version->status, ['published','retired'], true);
        if ($version) {
            try {
                $this->teachingRules = $app->bootComponent('com_jlms')->getCurriculumService()
                    ->teachingRules($actor, (int)$course->id, (int)$version->id);
            } catch (\DomainException $error) {
                if ($error->getMessage() !== 'COM_JLMS_PUBLICATION_UNSUPPORTED') {
                    throw $error;
                }
            }
            if ($version->status === 'draft') {
                $providerChecks = [];
                $curriculum = $app->bootComponent('com_jlms')->getCurriculumService();
                foreach ($this->outline['lessons'] as $lesson) {
                    if (($lesson->kind ?? '') !== 'video') {
                        continue;
                    }
                    $id = (int) $lesson->id;
                    // Only local provider contracts are queried; no remote
                    // metadata request, player startup or caption assumption.
                    $providerChecks[$id] = ['configured' => false, 'trackable' => false];
                    try {
                        $provider = $curriculum->videoProvider((string) ($lesson->provider_key ?? ''));
                        $descriptor = $provider->getDescriptor();
                        $providerChecks[$id]['configured'] = $descriptor->configured;
                        if (!$descriptor->configured) {
                            continue;
                        }
                        $source = json_decode((string) ($lesson->source_json ?? ''), true, 16, JSON_THROW_ON_ERROR);
                        if (!is_array($source) || !is_string($source['reference'] ?? null)) {
                            continue;
                        }
                        $normal = $provider->normaliseSource(new \Jlms\Contracts\Video\SourceInput(
                            $source['reference'],
                            is_array($source['options'] ?? null) ? $source['options'] : []
                        ));
                        $capabilities = $provider->getCapabilities($normal);
                        $providerChecks[$id]['trackable'] = $capabilities->position
                            && $capabilities->duration && $capabilities->seek;
                    } catch (\Throwable) {
                        // Keep incomplete drafts visible. Publication performs
                        // its own authoritative validation and remains fail-closed.
                    }
                }
                $this->publicationReadiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
                    $course,
                    $this->outline['modules'],
                    $this->outline['lessons'],
                    $this->outline['attachments'],
                    (bool)
                    \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')->get('material_scan_required', false),
                    $this->teachingRules ?? [],
                    $providerChecks,
                    $this->outline['prerequisites'],
                    (string) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')->get(
                        'video_external_policy',
                        'blocked'
                    ),
                );
            }
        }
        $this->canMaterials = $actor->authorise('jlms.materials.manage', 'com_jlms.course.' . (int) $course->id);
        $this->canUploadLocalVideo = $this->canMaterials;
        $courseAsset = 'com_jlms.course.' . (int) $course->id;
        $this->canQuiz = $actor->authorise('jlms.quiz.manage', $courseAsset);
        $this->canManagePublishedQuizAttempts = $version && $version->status === 'published'
            && $actor->authorise('core.manage', 'com_jlms')
            && $actor->authorise('jlms.enrollments.manage', $courseAsset)
            && $actor->authorise('jlms.assessment.correct', $courseAsset);
        // Mirror the native component-context gate used by the lesson field list.
        $this->canManageFields = $actor->authorise('core.manage', 'com_jlms');
        $this->getDocument()->getWebAssetManager()->getRegistry()->addExtensionRegistryFile('com_jlms');
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.curriculum');
        if ($this->editable) {
            $this->getDocument()->getWebAssetManager()->useScript('com_jlms.curriculum');
        }
        $this->canDelete = $app->getIdentity()->authorise('core.delete', 'com_jlms.course.' . (int) $course->id);
        if (!$version) {
            $this->publicationNotice = 'COM_JLMS_PUBLICATION_NEEDS_VERSION';
        } elseif (!$app->getIdentity()->authorise('core.edit.state', 'com_jlms.course.' . (int) $course->id)) {
            $this->publicationNotice = 'COM_JLMS_PUBLICATION_PERMISSION_REQUIRED';
        } elseif (!\Joomla\CMS\Plugin\PluginHelper::isEnabled('workflow', 'publishing')) {
            $this->publicationNotice = 'COM_JLMS_PUBLICATION_PLUGIN_REQUIRED';
        } else {
            $this->transitions = $publication->transitions($app->getIdentity(), (int) $course->id, (int) $version->id);
            if (!$this->transitions) {
                $this->publicationNotice = 'COM_JLMS_PUBLICATION_NO_TRANSITIONS';
            }
        }
        if ($this->editable) {
            $actor = $app->getIdentity();
            $this->canConfigureVideo = $actor->authorise('core.options', 'com_jlms') || $actor
            ->authorise('core.admin', 'com_jlms');
            $this->canManagePlugins = $actor->authorise('core.manage', 'com_plugins');
            $policy = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')->get(
                'video_external_policy',
                'blocked'
            );
            $providers = [];
            $curriculum = $app->bootComponent('com_jlms')->getCurriculumService();
            foreach ($curriculum->providers() as $provider) {
                $providers[$provider->key] = $provider;
            }
            $coreProviders = ['youtube' => 'YouTube', 'vimeo' => 'Vimeo',
                'cloudflarestream' => 'Cloudflare Stream', 'html5' => 'MP4'];
            $rows = $coreProviders;
            $registrationErrors = $curriculum->providerRegistrationErrors();
            foreach ($registrationErrors as $key => $_reason) {
                if (!isset($rows[$key])) {
                    $rows[$key] = $key !== '' ? $key : Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_UNKNOWN_LABEL');
                }
            }
            foreach ($providers as $key => $provider) {
                if (!isset($coreProviders[$key])) {
                    $rows[$key] = \Joomla\CMS\Language\Text::_($provider->labelKey);
                }
            }
            foreach ($rows as $key => $fallbackLabel) {
                $provider = $providers[$key] ?? null;
                $label = $provider && !isset($coreProviders[$key])
                    ? \Joomla\CMS\Language\Text::_($provider->labelKey) : $fallbackLabel;
                if (isset($registrationErrors[$key])) {
                    $status = $registrationErrors[$key] === 'DUPLICATE_PROVIDER_KEY'
                        ? 'COM_JLMS_VIDEO_EDITOR_PLUGIN_DUPLICATE'
                        : 'COM_JLMS_VIDEO_EDITOR_PLUGIN_INCOMPATIBLE';
                } elseif (!$provider) {
                    $status = 'COM_JLMS_VIDEO_EDITOR_PLUGIN_MISSING';
                } elseif (!$provider->configured) {
                    $status = 'COM_JLMS_VIDEO_EDITOR_CONFIG_REQUIRED';
                } elseif ($key !== 'html5' && !in_array($policy, ['embed', 'site_consent'], true)) {
                    $status = 'COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED';
                } else {
                    $status = 'COM_JLMS_VIDEO_EDITOR_CONFIGURED';
                }
                $this->videoProviders[$label] = $status;
            }
            $this->moduleForm = $this->get('Form');
            $lessonLanguage = (string) $course->language === '*'
                ? $app->getLanguage()->getTag() : (string) $course->language;
            $this->lessonForm = $this->getModel()->getLessonForm($lessonLanguage);
            $common = ['course_id' => $course->id, 'version_id' => $version->id,
                'expected_version_revision' => $version->revision, 'id' => 0, 'revision' => 1];
            $moduleData = $common;
            $requestedKind = $app->getInput()->getCmd('lesson_kind');
            $lessonData = $common + ['kind' => in_array($requestedKind, ['video', 'document', 'audio'], true) ?
                     $requestedKind : 'text', 'required' => 1, 'required_lesson_ids' => [], 'publish_up' => '',
                     'publish_down' => '', 'release_after_days' => '', 'audio_transcript' => '',
                     'video_transcript' => '', 'video_completion_rule' => 'video_coverage'];
            $this->selectedModule = $app->getInput()->getInt('module_id', 0);
            $this->editorMode = $app->getInput()->getBool('new_module') || !$this->outline['modules'] ? 'module' : '';
            if ($this->outline['modules'] && $app->getInput()->getBool('new_lesson')) {
                $this->editorMode = 'lesson';
            }
            if ($app->getInput()->getBool('edit_rules')) {
                $this->editorMode = 'rules';
            }
            $editModule = $app->getInput()->getInt('edit_module');
            $editLesson = $app->getInput()->getInt('edit_lesson');
            if ($editModule) {
                $this->editorMode = 'module';
            }
            if ($editLesson) {
                $this->editorMode = 'lesson';
            }
            $action = $app->getInput()->getCmd('item_action', '');
            if (
                $action !== '' && !in_array($action, ['copy_module','copy_lesson','delete_module'
                ,'delete_lesson','move_lesson','order_module','order_lesson'], true)
            ) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
            $this->itemAction = $action;
            if ($action !== '') {
                $this->editorMode = 'action';
            }
            $actionId = $app->getInput()->getInt('item_id');
            $foundModule = !$editModule;
            $foundLesson = !$editLesson;
            $field = new \SimpleXMLElement('<field name="module_id" type="list" label="COM_JLMS_MODULE" ' .
                'required="true" />');
            foreach ($this->outline['modules'] as $module) {
                $field->addChild('option', htmlspecialchars($module->title, ENT_XML1))->addAttribute(
                    'value',
                    (string) $module->id
                );
                if (!$this->selectedModule) {
                    $this->selectedModule = (int) $module->id;
                }
                if ($actionId === (int) $module->id && str_ends_with($action, '_module')) {
                    $this->selectedItem = $module;
                }
                if ((int) $module->id === $editModule) {
                    $moduleData = array_replace($common, ['id' => $module->id, 'revision' => $module->revision
                        , 'title' => $module->title]);
                    $this->selectedItem = $module;
                    $foundModule = true;
                }
            }
            if (
                $this->selectedModule && !in_array($this->selectedModule, array_map(static fn($m): int
                => (int) $m->id, $this->outline['modules']), true)
            ) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
            $lessonData['module_id'] = $this->selectedModule;
            $proposals = [];
            if (
                $this->editorMode === 'lesson' && !$editLesson
                && ($this->teachingRules['sequence_mode'] ?? '') === 'sequential'
            ) {
                $proposals = TeachingRules::prerequisiteProposals(
                    $this->outline['modules'],
                    $this->outline['lessons']
                );
                $previous = $proposals[$this->selectedModule] ?? 0;
                $lessonData['required_lesson_ids'] = $previous ? [$previous] : [];
            }
            $prerequisiteField = new \SimpleXMLElement(('<field name="required_lesson_ids" type="list" '
                . 'label="COM_JLMS_LESSON_PREREQUISITES" multiple="true" size="6" />'));
            foreach ($this->outline['lessons'] as $candidate) {
                if ((int) $candidate->id === $editLesson) {
                    continue;
                }
                $option = $prerequisiteField->addChild('option', htmlspecialchars($candidate->title, ENT_XML1));
                $option->addAttribute('value', (string) $candidate->id);
            }
            // An alternative is an explicitly selected on-site lesson, never a remote URL.
            $alternativeField = new \SimpleXMLElement('<field name="video_alternative_lesson_id" '
                . 'type="list" label="COM_JLMS_VIDEO_ALTERNATIVE_LABEL" '
                . 'description="COM_JLMS_VIDEO_ALTERNATIVE_DESC" showon="kind:video" filter="integer" />');
            $none = $alternativeField->addChild('option', 'COM_JLMS_VIDEO_ALTERNATIVE_NONE');
            $none->addAttribute('value', '0');
            foreach ($this->outline['lessons'] as $candidate) {
                if (
                    (int) $candidate->id === $editLesson
                    || !in_array($candidate->kind, ['text', 'document', 'audio'], true)
                ) {
                    continue;
                }
                $option = $alternativeField->addChild('option', htmlspecialchars($candidate->title, ENT_XML1));
                $option->addAttribute('value', (string) $candidate->id);
            }
            $this->lessonForm->setField($alternativeField);
            $this->lessonForm->setField($prerequisiteField);
            $this->lessonForm->setField($field);
            foreach ($this->outline['lessons'] as $lesson) {
                if ($actionId === (int) $lesson->id && str_ends_with($action, '_lesson')) {
                    $this->selectedItem = $lesson;
                }
                if ((int) $lesson->id === $editLesson) {
                    $lesson = $app->bootComponent('com_jlms')->getCurriculumService()->lessonForEdit(
                        $app->getIdentity(),
                        (int) $course->id,
                        (int) $version->id,
                        $editLesson,
                    );
                    $this->selectedItem = $lesson;
                    $this->selectedModule = (int) $lesson->module_id;
                    $customFields = [];
                    // Bind the stored input, not the plugin's prepared display HTML.
                    foreach (FieldsHelper::getFields('com_jlms.lesson', $lesson, false) as $customField) {
                        $customFields[$customField->name] = $customField->value;
                    }
                    $source = $lesson->source_json ? json_decode(
                        $lesson->source_json,
                        true,
                        32,
                        JSON_THROW_ON_ERROR
                    ) : [];
                    $lessonParams = json_decode((string)$lesson->params_json, true, 16, JSON_THROW_ON_ERROR);
                    $lessonThreshold = is_array($lessonParams)
                    && is_int($lessonParams['video_threshold_basis_points'] ?? null)
                        ? TeachingRules::percent($lessonParams['video_threshold_basis_points']) : '';
                    $audioTranscript = is_array($lessonParams) && is_string($lessonParams['audio_transcript'] ?? null)
                        ? $lessonParams['audio_transcript'] : '';
                    $videoTranscript = is_array($lessonParams) && is_string($lessonParams['video_transcript'] ?? null)
                        ? $lessonParams['video_transcript'] : '';
                    // The form defaults to automatic for new/unmeasured sources.
                    // On edit, do not silently replace a confirmed manual duration.
                    $durationConfirmed = ($lessonParams['video_duration_confirmed'] ?? false) === true;
                    $durationMode = $lesson->kind === 'video' && $lesson->provider_key !== 'html5'
                        && (int) $lesson->duration_ms > 0 && $durationConfirmed
                        && ($lessonParams['video_duration_origin'] ?? '') === 'declared' ? 'manual' : 'auto';
                    $lessonData = array_replace($common, ['id' => $lesson->id, 'revision' => $lesson->revision,
                        'title' => $lesson->title, 'module_id' => $lesson->module_id, 'body' => $lesson->body,
                        'audio_transcript' => $audioTranscript, 'video_transcript' => $videoTranscript,
                        'video_captions_language' => (string) ($lessonParams['video_captions_language'] ?? ''),
                        'video_captions_vtt' => (string) ($lessonParams['video_captions_vtt'] ?? ''),
                        'video_poster_asset_id' => VideoPoster::selected($lessonParams),
                        'public_preview' => (int) $lesson->preview,
                        'kind' => $lesson->kind, 'required' => $lesson->required,
                        'video_alternative_lesson_id' => is_int($lessonParams['video_alternative_lesson_id'] ?? null)
                            ? $lessonParams['video_alternative_lesson_id'] : 0,
                        'video_completion_rule' => $lesson->kind === 'video' ? $lesson->completion_rule
                            : 'video_coverage', 'provider_key' => $lesson
                        ->provider_key,
                        'source_reference' => $lesson->provider_key === 'html5' ? '' :
                             ($source['reference'] ?? ''), 'privacy_hash' => $source['options']['privacy_hash'] ?? '',
                        'video_threshold_percent' => $lessonThreshold, 'duration_mode' => $durationMode,
                        'duration_seconds' => $lesson->duration_ms ? (string) ($lesson->duration_ms / 1000) : '',
                        'duration_confirmed' => $durationConfirmed ? '1' : '0',
                        'required_lesson_ids' => $this->outline['prerequisites'][(int) $lesson->id] ?? [],
                        'publish_up' => LessonAvailability::editor(
                            $lesson->publish_up,
                            CourseSchedule::read($course)['timezone']
                        ),
                        'publish_down' => LessonAvailability::editor(
                            $lesson->publish_down,
                            CourseSchedule::read($course)['timezone']
                        ),
                        'release_after_days' => $lesson->release_after_days === null ? '' : (string) $lesson
                        ->release_after_days,
                        'com_fields' => $customFields]);
                    $foundLesson = true;
                }
            }
            if (!$foundModule || !$foundLesson) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
            if ($action && !$this->selectedItem) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
            if (str_starts_with($action, 'delete_') && !$this->canDelete) {
                throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
            }
            // A new lesson has no stored field values yet. Resolve its
            // authorized native field definitions so rejected first saves
            // can restore edits using the same whitelist as existing lessons.
            if ($this->editorMode === 'lesson' && !is_array($lessonData['com_fields'] ?? null)) {
                $lessonData['com_fields'] = [];
                $fieldSubject = (object) ['id' => 0, 'catid' => (int) $course->catid, 'language'
                => (string) $course->language];
                foreach (
                    \Joomla\Component\Fields\Administrator\Helper\FieldsHelper::getFields(
                        'com_jlms.lesson',
                        $fieldSubject,
                        false
                    ) as $field
                ) {
                    $lessonData['com_fields'][$field->name] = $field->value;
                }
            }
            $stateKey = 'com_jlms.curriculum.' . (int) $course->id . '.' . (int) $version->id . '.' . $this->editorMode;
            if (in_array($this->editorMode, ['module','lesson'], true)) {
                $saved = $app->getUserState($stateKey, []);
                $app->setUserState($stateKey, null);
                $expectedId = $this->editorMode === 'module' ? (int) ($moduleData['id'] ?? 0)
                : (int) ($lessonData['id'] ?? 0);
                if (is_array($saved) && (int) ($saved['id'] ?? -1) === $expectedId) {
                    $this->hasRecoveredEditorInput = true;
                    // Preserve native Joomla field edits after a failed lesson
                    // submission. Only fields already resolved for this lesson
                    // are accepted; unknown/oversized user-state payloads are
                    // never rebound into the editor.
                    if (
                        $this->editorMode === 'lesson' && is_array($saved['com_fields'] ?? null)
                        && count($saved['com_fields']) <= 100 && is_array($lessonData['com_fields'] ?? null)
                    ) {
                        foreach ($saved['com_fields'] as $fieldName => $fieldValue) {
                            if (!is_string($fieldName) || !array_key_exists($fieldName, $lessonData['com_fields'])) {
                                continue;
                            }
                            if (
                                (is_string($fieldValue) || is_int($fieldValue))
                                && strlen((string) $fieldValue) <= 65536
                            ) {
                                $lessonData['com_fields'][$fieldName] = $fieldValue;
                            } elseif (
                                is_array($fieldValue) && array_is_list($fieldValue) && count($fieldValue) <= 100
                                && array_reduce($fieldValue, static fn(bool $valid, mixed $value): bool =>
                                    $valid && (is_string($value) || is_int($value))
                                    && strlen((string) $value) <= 65536, true)
                            ) {
                                $lessonData['com_fields'][$fieldName] = $fieldValue;
                            }
                        }
                    }
                    $saved = array_filter($saved, static fn($value): bool => is_string($value) || is_int($value)
                        || (is_array($value) && array_is_list($value) && count($value) <= 5000
                            && array_reduce($value, static fn(bool $valid, mixed $item): bool =>
                             $valid && (is_string($item) || is_int($item)), true)));
                    $safe = array_intersect_key($saved, array_flip(['title','body','provider_key'
                        ,'source_reference','privacy_hash','duration_mode','duration_seconds'
                        , 'video_alternative_lesson_id'
                        ,'duration_confirmed','video_threshold_percent','video_completion_rule'
                        ,'audio_transcript','video_transcript','video_poster_asset_id'
                        ,'video_captions_language','video_captions_vtt'
                        ,'required','kind','required_lesson_ids','publish_up','publish_down'
                        ,'release_after_days','public_preview']));
                    if ($this->editorMode === 'module') {
                        $moduleData = array_replace($moduleData, array_intersect_key($safe, ['title' => true]));
                    } else {
                        $lessonData = array_replace($lessonData, $safe);
                        // Never reapply a proposal after the author submits an empty selection.
                        $lessonData['required_lesson_ids'] = $safe['required_lesson_ids'] ?? [];
                        $proposals = [];
                    }
                }
            }
            if ($this->editorMode === 'rules' && $this->teachingRules !== null) {
                $this->rulesForm = $this->get('RulesForm');
                $data = $common + ['mode' => $this->teachingRules['mode'], 'sequence_mode' => $this->
                    teachingRules['sequence_mode'], 'video_threshold' =>
                     \Jlms\Component\Jlms\Administrator\Domain\TeachingRules::percent($this->
                    teachingRules['video_threshold_basis_points']), 'public_previews' => $this->
                    teachingRules['public_previews'] ? 1 : 0];
                $key = 'com_jlms.curriculum.' . (int)$course->id . '.' . (int)$version->id . '.rules';
                $saved = $app->getUserState($key, []);
                $app->setUserState($key, null);
                if (is_array($saved)) {
                    $this->hasRecoveredEditorInput = $saved !== [];
                    if (is_string($saved['video_threshold'] ?? null) || is_int($saved['video_threshold'] ?? null)) {
                        $data['video_threshold'] = $saved['video_threshold'];
                    }
                    if (in_array($saved['sequence_mode'] ?? null, ['free', 'sequential'], true)) {
                        $data['sequence_mode'] = $saved['sequence_mode'];
                    }
                    if (in_array($saved['mode'] ?? null, ['learning', 'consultation'], true)) {
                        $data['mode'] = $saved['mode'];
                    }
                    if (in_array((string) ($saved['public_previews'] ?? ''), ['0', '1'], true)) {
                        $data['public_previews'] = (int) $saved['public_previews'];
                    }
                }
                $this->rulesForm->bind($data);
            }
            if ($this->editorMode === 'lesson') {
                if ($proposals) {
                    $this->getDocument()->addScriptOptions('com_jlms.prerequisiteProposals', $proposals);
                }
                $this->getDocument()->getWebAssetManager()->useScript('com_jlms.videoMetadata')
                    ->useScript('com_jlms.authoringAccessibility');
                $this->getDocument()->addScriptOptions('com_jlms.videoMetadata', [
                    'url' => \Joomla\CMS\Router\Route::link('administrator', ('index.php?option=' .
                        'com_jlms&task=lesson.metadata&format=json'), false),
                    'policy' => \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
                    ->get('video_external_policy', 'blocked'),
                    'labels' => array_map(static fn($key): string=>Text::_($key), [
                        'detected' => 'COM_JLMS_VIDEO_DURATION_DETECTED','loading' =>
                             'COM_JLMS_VIDEO_DURATION_LOADING','play' => 'COM_JLMS_VIDEO_DURATION_PLAY',
                        'failed' => 'COM_JLMS_VIDEO_METADATA_FAILED','consent' =>
                             'COM_JLMS_VIDEO_DURATION_CONSENT','manual' => 'COM_JLMS_VIDEO_DURATION_MANUAL_HELP',
                        'metadata_unavailable' => 'COM_JLMS_VIDEO_METADATA_DURATION_UNAVAILABLE',
                        'local' => 'COM_JLMS_VIDEO_DURATION_LOCAL','source' => 'COM_JLMS_VIDEO_DURATION_SOURCE',
                        'youtube_csp' => 'COM_JLMS_VIDEO_YOUTUBE_CSP','youtube_sdk' => 'COM_JLMS_VIDEO_YOUTUBE_SDK',
                        'youtube_referrer' => 'COM_JLMS_VIDEO_YOUTUBE_REFERRER','youtube_embed'
                        => 'COM_JLMS_VIDEO_YOUTUBE_EMBED',
                        'youtube_timeout' => 'COM_JLMS_VIDEO_YOUTUBE_TIMEOUT',
                        'server_unavailable' => 'COM_JLMS_VIDEO_METADATA_SERVER_UNAVAILABLE',
                        'network_error' => 'COM_JLMS_VIDEO_METADATA_NETWORK_ERROR',
                        'response_error' => 'COM_JLMS_VIDEO_METADATA_RESPONSE_ERROR',
                        'adapter_error' => 'COM_JLMS_VIDEO_METADATA_ADAPTER_ERROR',
                        'player_error' => 'COM_JLMS_VIDEO_METADATA_PLAYER_ERROR'])]);
            }
            $posterField = new \SimpleXMLElement('<field name="video_poster_asset_id" type="list" '
                . 'label="COM_JLMS_VIDEO_POSTER" description="COM_JLMS_VIDEO_POSTER_HELP" '
                . 'showon="kind:video" filter="integer" default="0" />');
            $posterField->addChild('option', 'COM_JLMS_VIDEO_POSTER_NONE')->addAttribute('value', '0');
            $posterAssets = [];
            $posterChoices = VideoPoster::choices(
                Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class),
                (int) $version->id,
                (int) $editLesson
            );
            foreach ($posterChoices as $poster) {
                $assetId = (int) $poster->asset_id;
                if (isset($posterAssets[$assetId])) {
                    continue;
                }
                $posterAssets[$assetId] = true;
                $option = $posterField->addChild('option', htmlspecialchars($poster->title, ENT_XML1));
                $option->addAttribute('value', (string) $assetId);
            }
            $selectedPoster = (int) ($lessonData['video_poster_asset_id'] ?? 0);
            if ($selectedPoster > 0 && !isset($posterAssets[$selectedPoster])) {
                $posterField->addChild('option', 'COM_JLMS_VIDEO_POSTER_INVALID')
                    ->addAttribute('value', (string) $selectedPoster);
            }
            $this->lessonForm->setField($posterField);
            $this->moduleForm->bind($moduleData);
            if ($editLesson && $this->selectedItem?->kind === 'video') {
                $this->getModel()->configureVideoProviderField(
                    $this->lessonForm,
                    (string) $this->selectedItem->provider_key
                );
            }
            $this->lessonForm->bind($lessonData);
            if ($this->teachingRules !== null) {
                $this->lessonForm->setFieldAttribute(
                    'video_threshold_percent',
                    'description',
                    Text::sprintf(
                        'COM_JLMS_CFG_LESSON_THRESHOLD_EFFECTIVE',
                        TeachingRules::percent($this->teachingRules['video_threshold_basis_points'])
                    )
                );
            }
            if ($editLesson) {
                $this->lessonForm->setFieldAttribute('module_id', 'readonly', 'true');
            }
            // Two Joomla forms on one page must not emit duplicate jform_* element IDs.
            $this->moduleForm->setFieldAttribute('title', 'id', 'jlms_module_title');
            foreach (['id','revision','course_id','version_id','expected_version_revision'] as $name) {
                $this->moduleForm->setFieldAttribute($name, 'id', 'jlms_module_' . $name);
            }
        }
        if (!$this->editable && $version && $app->getInput()->getInt('edit_lesson')) {
            foreach ($this->outline['lessons'] as $lesson) {
                if ((int) $lesson->id === $app->getInput()->getInt('edit_lesson')) {
                    $this->selectedItem = $lesson;
                }
            }
            if (!$this->selectedItem) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
        }
        ToolbarHelper::title(Text::_('COM_JLMS_CURRICULUM'), 'graduation-cap');
        // #408: navigation belongs first in the native Joomla toolbar, not the page body.
        $this->getDocument()->getToolbar()
            ->linkButton('back-to-course', 'COM_JLMS_PROGRAMME_BACK_COURSE')
            ->icon('icon-arrow-left')
            ->url(Route::link('administrator', 'index.php?option=com_jlms&task=course.edit&id=' . (int) $course->id));
        if ($this->editable) {
            ToolbarHelper::link(Route::link('administrator', 'index.php?option=com_jlms&view=curriculum&id=' .
                     (int) $course->id . '&version_id=' . (int) $version->id .
                     '&new_module=1#jlms-module-form'), 'COM_JLMS_PROGRAMME_ADD_MODULE', 'plus');
        }
        if ($this->canManageFields) {
            ToolbarHelper::link(Route::link('administrator', ('index.php?option=com_fields&view=' .
                'fields&context=com_jlms.lesson')), 'COM_JLMS_LESSON_FIELDS_MANAGE', 'list');
        }
        if ($version) {
            $this->getDocument()->getToolbar()
                ->linkButton('teaching-rules', 'COM_JLMS_TEACHING_RULES')
                ->icon('icon-sliders-h')
                ->url(Route::link('administrator', 'index.php?option=com_jlms&view=curriculum&id=' .
                    (int) $course->id . '&version_id=' . (int) $version->id .
                    '&edit_rules=1#jlms-teaching-rules'));
            ToolbarHelper::link(
                Route::link('administrator', ('index.php?option=com_jlms&view=' .
                'coursepreview&id=') . (int) $course->id . '&version_id=' . (int) $version->id),
                'COM_JLMS_COURSE_PREVIEW',
                'eye'
            );
        }
        ToolbarHelper::help('curriculum', true);
        if (
            $this->editable && $this->canUploadLocalVideo && ($this->selectedItem->kind ?? '') === 'video'
            && $this->selectedItem->provider_key === 'html5'
        ) {
            $this->localVideoUploadMessages = $app->bootComponent('com_jlms')
                ->getLocalVideoService()->uploadSetupMessages();
        }
        parent::display($tpl);
    }
}
