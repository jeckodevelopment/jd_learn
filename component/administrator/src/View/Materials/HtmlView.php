<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Materials;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Jlms\Component\Jlms\Administrator\Domain\LessonOptionLabels;

final class HtmlView extends BaseHtmlView
{
    public array $item;
    public $form;
    public array $lessonLabels = [];
    public int $replacement = 0;
    public int $replacementLesson = 0;
    public int $selectedScope = 0;
    public string $scheduleTimezone = 'UTC';
    public array $dateValues = ['publish_up' => '', 'publish_down' => ''];

    public function display($tpl = null)
    {
        $this->item = $this->get('Item');
        $app = Factory::getApplication();
        $this->form = $this->get('Form');
        $field = new \SimpleXMLElement(('<field name="lesson_id" type="list" '
            . 'label="COM_JLMS_MATERIAL_SCOPE" filter="integer" />'));
        $field->addChild('option', Text::_('COM_JLMS_COURSE_MATERIALS'))->addAttribute('value', '0');
        $this->lessonLabels = LessonOptionLabels::forProgramme(
            $this->item['lessons'],
            array_column($this->item['lessons'], 'module_title', 'module_id')
        );
        foreach ($this->item['lessons'] as $lesson) {
            $field->addChild('option', htmlspecialchars($this->lessonLabels[(int) $lesson->id], ENT_XML1))
                ->addAttribute('value', (string) $lesson->id);
        }
        $this->form->setField($field);
        $data = ['course_id' => $this->item['course']->id, 'version_id' => $this->item['version']->id,
            'expected_version_revision' => $this->item['version']->revision, 'replace_id' => 0, 'preview' => 0];
        $data['publish_up'] = '';
        $data['publish_down'] = '';
        $this->selectedScope = (int) $this->item['scope'];
        $selectedLesson = $app->getInput()->getInt('lesson_id');
        if ($selectedLesson) {
            if (
                !in_array($selectedLesson, array_map(static fn($lesson): int => (int) $lesson->id, $this
                ->item['lessons']), true)
            ) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
            $data['lesson_id'] = $selectedLesson;
        }
        $replaceId = $app->getInput()->getInt('replace_id', 0);
        if ($replaceId) {
            foreach ($this->item['files']['items'] as $file) {
                if ((int) $file->id === $replaceId && $this->item['version']->status === 'draft') {
                    $data = array_replace($data, ['title' => $file->title, 'description' => $file->description
                        , 'lesson_id' => (int) $file->lesson_id, 'preview' => (int) $file->preview,
                        'publish_up' =>
                             \Jlms\Component\Jlms\Administrator\Domain\MaterialAvailability::editor($file->
                            publish_up, $this->item['schedule_timezone']),
                        'publish_down' =>
                             \Jlms\Component\Jlms\Administrator\Domain\MaterialAvailability::editor($file->
                            publish_down, $this->item['schedule_timezone'])]);
                    $data['replace_id'] = $replaceId;
                    $this->replacement = $replaceId;
                    $this->replacementLesson = (int) $file->lesson_id;
                    $this->form->setFieldAttribute('lesson_id', 'disabled', 'true');
                }
            }
            if (!$this->replacement) {
                throw new \RuntimeException(Text::_('COM_JLMS_RESOURCE_NOT_FOUND'), 404);
            }
        }
        $stateKey = 'com_jlms.material.upload.' . (int) $data['course_id'] . '.' . (int) $data['version_id']
            . '.' . $replaceId;
        $recovered = $app->getUserState($stateKey);
        $app->setUserState($stateKey, null);
        if (
            $this->item['version']->status === 'draft' && is_array($recovered)
            && $recovered['expected_version_revision'] === (int) $data['expected_version_revision']
        ) {
            $lessons = array_map(static fn ($lesson): int => (int) $lesson->id, $this->item['lessons']);
            if ($replaceId > 0 || !in_array($recovered['lesson_id'], [0, ...$lessons], true)) {
                unset($recovered['lesson_id']);
            }
            unset($recovered['expected_version_revision']);
            $data = array_replace($data, $recovered);
        }
        foreach ($this->item['files']['items'] as $file) {
            $file->publish_up_editor = \Jlms\Component\Jlms\Administrator\Domain\MaterialAvailability::editor(
                $file->publish_up,
                $this->item['schedule_timezone']
            );
            $file->publish_down_editor = \Jlms\Component\Jlms\Administrator\Domain\MaterialAvailability::editor(
                $file->publish_down,
                $this->item['schedule_timezone']
            );
        }
        $this->scheduleTimezone = $this->item['schedule_timezone'];
        $this->dateValues = ['publish_up' => $data['publish_up'], 'publish_down' => $data['publish_down']];
        $this->form->bind($data);
        if ($this->item['version']->status === 'draft') {
            $assets = $this->getDocument()->getWebAssetManager();
            $assets->getRegistry()->addExtensionRegistryFile('com_jlms');
            $assets->useScript('com_jlms.authoringAccessibility');
        }
        ToolbarHelper::title(Text::_('COM_JLMS_MATERIALS'), 'file');
        ToolbarHelper::help('materials', true);
        parent::display($tpl);
    }
}
