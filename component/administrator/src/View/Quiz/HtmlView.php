<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Quiz;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Jlms\Component\Jlms\Administrator\Domain\TeachingRules;
use Jlms\Component\Jlms\Administrator\Domain\LessonOptionLabels;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public $form;
    public bool $canManageQuizTime = false;
    public function display($tpl = null)
    {
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');
        $data = $this->item['data'];
        $assets = $this->getDocument()->getWebAssetManager();
        $assets->getRegistry()->addExtensionRegistryFile('com_jlms');
        $assets->useScript('com_jlms.repeatableHelp');
        $actor = \Joomla\CMS\Factory::getApplication()->getIdentity();
        $asset = 'com_jlms.course.' . (int) $data['course_id'];
        $this->canManageQuizTime = $this->item['version']->status !== 'draft'
            && (int) $data['lesson_id'] > 0
            && $actor->authorise('jlms.enrollments.manage', $asset)
            && $actor->authorise('jlms.assessment.correct', $asset);
        $field = new \SimpleXMLElement('<field name="module_id" type="list" label="COM_JLMS_MODULE" ' .
            'required="true" />');
        foreach ($this->item['modules'] as $module) {
            $field->addChild('option', htmlspecialchars($module->title, ENT_XML1))
                ->addAttribute('value', (string)$module->id);
        }
        if (empty($this->item['data']['lesson_id'])) {
            $selected = \Joomla\CMS\Factory::getApplication()->getInput()->getInt('module_id');
            if ($selected) {
                if (!in_array($selected, array_map(static fn($m): int => (int)$m->id, $this->item['modules']), true)) {
                    throw new \RuntimeException('COM_JLMS_RESOURCE_NOT_FOUND', 404);
                }
                $this->item['data']['module_id'] = $selected;
            }
        }
        $prerequisites = new \SimpleXMLElement('<field name="required_lesson_ids" type="list" '
            . 'label="COM_JLMS_LESSON_PREREQUISITES" multiple="true" size="6" filter="array" />');
        $moduleTitles = array_column($this->item['modules'], 'title', 'id');
        $lessonLabels = LessonOptionLabels::forProgramme($this->item['lessons'], $moduleTitles);
        foreach ($this->item['lessons'] as $candidate) {
            if ((int) $candidate->id === (int) $this->item['data']['lesson_id']) {
                continue;
            }
            $prerequisites->addChild('option', htmlspecialchars($lessonLabels[(int) $candidate->id], ENT_XML1))
                ->addAttribute('value', (string) $candidate->id);
        }
        if (empty($this->item['data']['lesson_id'])) {
            $moduleId = (int) ($this->item['data']['module_id'] ?? ($this->item['modules'][0]->id ?? 0));
            $this->item['data']['module_id'] = $moduleId;
            if ($this->item['sequence_mode'] === 'sequential') {
                $proposals = TeachingRules::prerequisiteProposals(
                    $this->item['modules'],
                    $this->item['lessons']
                );
                $previous = $proposals[$moduleId] ?? 0;
                $this->item['data']['required_lesson_ids'] = $previous ? [$previous] : [];
                $this->getDocument()->addScriptOptions('com_jlms.prerequisiteProposals', $proposals);
                $assets->useScript('com_jlms.curriculum');
            }
        }
        $this->form->setField($prerequisites);
        $this->form->setField($field);
        // getItem() has already rechecked the current editor access.
        $app = \Joomla\CMS\Factory::getApplication();
        $recovery = $app->getUserState('com_jlms.quiz.draw_recovery');
        if (
            is_array($recovery) && (int) ($recovery['user'] ?? 0) === (int) $actor->id
            && is_array($recovery['data'] ?? null)
        ) {
            $restored = $recovery['data'];
            if (
                (int) ($restored['course_id'] ?? 0) === (int) $data['course_id']
                && (int) ($restored['version_id'] ?? 0) === (int) $data['version_id']
                && (int) ($restored['lesson_id'] ?? 0) === (int) $data['lesson_id']
            ) {
                $app->setUserState('com_jlms.quiz.draw_recovery', null);
                if (
                    $this->item['version']->status === 'draft'
                    && (int) ($restored['expected_version_revision'] ?? 0) === (int) $data['expected_version_revision']
                    && (int) ($restored['revision'] ?? 0) === (int) $data['revision']
                ) {
                    $canonical = ['course_id', 'version_id', 'lesson_id', 'revision', 'expected_version_revision'];
                    foreach ($canonical as $key) {
                        unset($restored[$key]);
                    }
                    $this->item['data'] = array_replace($this->item['data'], $restored);
                }
            }
        }
        $this->form->bind($this->item['data']);
        \Joomla\CMS\Toolbar\ToolbarHelper::title(\Joomla\CMS\Language\Text::_('COM_JLMS_QUIZ_EDITOR'), 'list');
        ToolbarHelper::help('quiz', true);
        parent::display($tpl);
    }
}
