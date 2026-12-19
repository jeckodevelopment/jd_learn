<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$course = $this->preview['course'];
$version = $this->preview['version'];
$lesson = $this->preview['selected'];
$scope = '&id=' . (int) $course->id . '&version_id=' . (int) $version->id;
$base = 'index.php?option=com_jlms&view=coursepreview' . $scope;
$lessonsByModule = [];
foreach ($this->preview['lessons'] as $entry) {
    $lessonsByModule[(int) $entry->module_id][] = $entry;
}
?>
<section id="jlms-course-preview">
    <h1><?= $this->escape($course->title) ?></h1>
    <p><?= Text::_('COM_JLMS_VERSION') ?> <?= (int) $version->version_no ?> · <?=
         Text::_('COM_JLMS_REVISION') ?> <?= (int) $version->revision ?></p>
    <p class="alert alert-info"><?= Text::_('COM_JLMS_COURSE_PREVIEW_NOTICE') ?></p>
    <?php $access = $this->preview['access_preview']; ?>
    <section id="jlms-course-access-preview" aria-labelledby="jlms-course-access-preview-title">
        <h2 id="jlms-course-access-preview-title"><?= Text::_('COM_JLMS_ACCESS_PREVIEW_TITLE') ?></h2>
        <p><?= Text::_('COM_JLMS_ACCESS_PREVIEW_NOTICE') ?></p>
        <form method="get" action="<?= Route::_('index.php') ?>">
            <input type="hidden" name="option" value="com_jlms"><input type="hidden" name="view" value="coursepreview">
            <input type="hidden"
    name="id"
    value="<?= (int) $course->id ?>"><input type="hidden"
    name="version_id"
    value="<?= (int) $version->id ?>">
            <?php if ($lesson) :
                ?><input type="hidden" name="lesson_id" value="<?= (int) $lesson->id ?>"><?php
            endif; ?>
            <fieldset><legend><?= Text::_('COM_JLMS_ACCESS_PREVIEW_LEVELS') ?></legend>
            <?php foreach ($access['levels'] as $level) :
                $levelId = (int) $level->id; ?>
                <label class="form-check form-check-inline"><input class="form-check-input"
                type="checkbox" name="access_levels[]"
                value="<?= $levelId ?>"<?= in_array($levelId, $access['selected'], true) ? ' checked'
                    : '' ?>> <span class="form-check-label"><?= $this->escape($level->title) ?></span></label>
            <?php endforeach; ?>
            </fieldset>
            <button class="btn btn-secondary mt-2"
    type="submit"><?= Text::_('COM_JLMS_ACCESS_PREVIEW_CHECK') ?></button>
        </form>
        <ul class="mt-3">
            <li><?= Text::_('COM_JLMS_ACCESS_PREVIEW_CATALOG') ?>: <strong><?= Text::_($access['catalog_visible']
                ? 'JYES' : 'JNO') ?></strong></li>
            <li><?= Text::_('COM_JLMS_ACCESS_PREVIEW_CONTENT') ?>: <strong><?= Text::_($access['content_allowed']
                ? 'JYES' : 'JNO') ?></strong></li>
            <li><?= Text::_('COM_JLMS_ACCESS_PREVIEW_REQUIREMENTS') ?>: <strong><?=
                 Text::_($access['access_requirements_met'] ? 'JYES' : 'JNO') ?></strong></li>
        </ul>
    </section>
    <p><a href="<?= Route::_('index.php?option=com_jlms&view=curriculum' . $scope) ?>"><?=
         Text::_('COM_JLMS_CURRICULUM') ?></a></p>
    <?php if (!$this->preview['lesson_preview_available']) : ?>
    <p class="alert alert-info"><?= Text::_('COM_JLMS_COURSE_PREVIEW_LESSON_PERMISSION') ?></p>
    <?php endif; ?>
    <nav aria-label="<?= Text::_('COM_JLMS_CURRICULUM') ?>">
    <?php foreach ($this->preview['modules'] as $module) : ?>
        <h2><?= $this->escape($module->title) ?></h2>
        <ol>
        <?php foreach ($lessonsByModule[(int) $module->id] ?? [] as $entry) : ?>
            <li>
            <?php if ($this->preview['lesson_preview_available']) : ?>
                <a href="<?= Route::_($base . '&lesson_id=' . (int) $entry->id) ?>"<?= $lesson && $lesson->id
                === (int) $entry->id ? ' aria-current="page"' : '' ?>><?= $this->escape($entry->title) ?></a>
            <?php else : ?>
                <?= $this->escape($entry->title) ?>
            <?php endif; ?>
                · <?= Text::_($entry->required ? 'COM_JLMS_REQUIRED' : 'COM_JLMS_OPTIONAL') ?></li>
        <?php endforeach; ?>
        </ol>
    <?php endforeach; ?>
    </nav>
    <?php if ($lesson) : ?>
        <article id="jlms-course-preview-lesson">
            <h2><?= $this->escape($lesson->title) ?></h2>
            <?= $lesson->body /* Filtered with a strict tag allowlist and no attributes. */ ?>
            <?php $materials = $lesson->preview_materials ?? ['course' => ['items' => []], 'lesson' => ['items'
                => []]];
            $pagingUrl = static function (string $group, int $page) use ($base, $lesson, $materials, $access): string {
                $query = [
                    'lesson_id' => (int) $lesson->id,
                    'course_material_page' => (int) ($materials['course']['page'] ?? 0),
                    'lesson_material_page' => (int) ($materials['lesson']['page'] ?? 0),
                    'access_levels' => $access['selected'],
                ];
                $query[$group . '_material_page'] = $page;
                return Route::_($base . '&' . http_build_query($query, '', '&', PHP_QUERY_RFC3986));
            };
            $renderPaging = static function (string $group, string $label) use ($materials, $pagingUrl): void {
                $paging = $materials[$group];
                if (($paging['total'] ?? 0) <= ($paging['limit'] ?? 20)) {
                    return;
                }
                ?>
                <nav aria-label="<?= Text::_($label) ?>">
                    <?php if ($paging['page'] > 0) : ?>
                        <a href="<?= $pagingUrl($group, $paging['page'] - 1) ?>"><?= Text::_('JPREV') ?></a>
                    <?php endif; ?>
                    <?php if (($paging['page'] + 1) * $paging['limit'] < $paging['total']) : ?>
                        <a href="<?= $pagingUrl($group, $paging['page'] + 1) ?>"><?= Text::_('JNEXT') ?></a>
                    <?php endif; ?>
                </nav>
                <?php
            }; ?>
            <?php if (!empty($materials['course']['items'])) : ?>
                <section id="jlms-preview-course-materials" class="jlms-material-list">
                    <h3><?= Text::_('COM_JLMS_COURSE_MATERIALS') ?></h3>
                    <?php foreach ($materials['course']['items'] as $file) : ?>
                        <?php $url = 'index.php?option=com_jlms&task=material.preview&format=raw&course_id='
                            . (int) $course->id . '&version_id=' . (int) $version->id . '&lesson_id='
                            . (int) $lesson->id . '&id=' . (int) $file->id; ?>
                        <article class="jlms-material"><h4><?= $this->escape($file->title) ?></h4>
                            <?php if ($file->description !== '') :
                                ?><p><?= $this->escape($file->description) ?></p><?php
                            endif; ?>
                            <p><?= $this->escape($file->mime_type) ?> · <?= (int) $file->byte_size ?> B</p>
                            <a
                            href="<?= $this->escape(\Joomla\CMS\Router\Route::link(
                                'administrator',
                                $url,
                                false
                            )) ?>"<?= in_array($file->mime_type, ['application/pdf', 'image/jpeg'
                            , 'image/png', 'image/webp', 'text/plain', 'text/csv'], true)
                                ? ' target="_blank" rel="noopener"' : '' ?>><?= Text::_('COM_JLMS_DOWNLOAD') ?></a>
                        </article>
                    <?php endforeach; ?>
                    <?php $renderPaging('course', 'COM_JLMS_COURSE_MATERIALS'); ?>
                </section>
            <?php endif; ?>
            <?php if ($lesson->kind === 'video') : ?>
                <section id="jlms-video-region" aria-labelledby="jlms-preview-lesson-title">
                    <h3 id="jlms-preview-lesson-title"><?= $this->escape($lesson->title) ?></h3>
                    <p id="jlms-player-status" role="status" aria-live="polite"></p>
                    <div id="jlms-player" class="jlms-player" data-title="<?= $this->escape($lesson->title) ?>"></div>
                    <div id="jlms-video-speed-control" hidden>
                        <label for="jlms-video-speed"><?= Text::_('COM_JLMS_VIDEO_SPEED') ?></label>
                        <select id="jlms-video-speed"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_SPEED')) ?>">
                            <?php foreach ([0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] as $speed) : ?>
                                <option
                            value="<?= $speed ?>"<?= $speed === 1 ? ' selected' : '' ?>><?= $speed ?>×</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="jlms-video-language-control" hidden>
                        <label for="jlms-video-language"><?= Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE') ?></label>
                        <select id="jlms-video-language"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE')) ?>"></select>
                    </div>
                </section>
            <?php elseif (in_array($lesson->kind, ['document', 'audio'], true)) : ?>
                <p class="alert alert-info" role="status"><?= Text::_('COM_JLMS_COURSE_PREVIEW_MEDIA_READY') ?></p>
                <?php if ($lesson->kind === 'audio') : ?>
                    <?php $audioFiles = $materials['audio'] ?? [];
                    $audioIds = array_map(static fn ($file): int => (int) $file->id, $audioFiles); ?>
                    <section id="jlms-preview-audio-region" aria-label="<?= $this->escape($lesson->title) ?>">
                        <?php if ($audioFiles) :
                            ?><audio id="jlms-preview-audio" controls preload="metadata"
    aria-label="<?= $this->escape($lesson->title) ?>">
                            <?php foreach ($audioFiles as $file) : ?>
                                <?php $src = 'index.php?option=com_jlms&task=attachment.preview&format=raw&course_id='
                                    . (int) $course->id . '&version_id=' . (int) $version->id
                                    . '&lesson_id=' . (int) $lesson->id . '&id=' . (int) $file->id; ?>
                                <source src="<?= $this->escape(\Joomla\CMS\Router\Route::link('site', $src, false)) ?>"
    type="<?= $this->escape($file->mime_type) ?>">
                            <?php endforeach; ?>
                        </audio>
                        <?php else :
                            ?><p><?= Text::_('COM_JLMS_NO_MATERIALS') ?></p><?php
                        endif; ?>
                    </section>
                <?php endif; ?>
                <?php $lessonFiles = $materials['lesson']['items'] ?? []; ?>
                <?php if ($lessonFiles) :
                    ?><section id="jlms-preview-lesson-materials" class="jlms-material-list">
                    <h3><?= Text::_('COM_JLMS_LESSON_MATERIALS') ?></h3>
                    <?php foreach ($lessonFiles as $file) :
                        if (
                            $lesson->kind === 'audio' && in_array((int) $file->id, $audioIds, true)
                        ) {
                            continue;
                        } ?>
                        <?php $url = 'index.php?option=com_jlms&task=material.preview&format=raw&course_id='
                            . (int) $course->id . '&version_id=' . (int) $version->id . '&lesson_id='
                            . (int) $lesson->id . '&id=' . (int) $file->id; ?>
                        <article class="jlms-material"><h4><?= $this->escape($file->title) ?></h4>
                            <?php if ($file->description !== '') :
                                ?><p><?= $this->escape($file->description) ?></p><?php
                            endif; ?>
                            <p><?= $this->escape($file->mime_type) ?> · <?= (int) $file->byte_size ?> B</p>
                            <a
                            href="<?= $this->escape(\Joomla\CMS\Router\Route::link(
                                'administrator',
                                $url,
                                false
                            )) ?>"<?= in_array($file->mime_type, ['application/pdf', 'image/jpeg'
                            , 'image/png', 'image/webp', 'text/plain', 'text/csv'], true)
                                ? ' target="_blank" rel="noopener"' : '' ?>><?= Text::_('COM_JLMS_DOWNLOAD') ?></a>
                        </article>
                    <?php endforeach; ?>
                    <?php $renderPaging('lesson', 'COM_JLMS_LESSON_MATERIALS'); ?>
                </section>
                <?php endif; ?>
            <?php elseif ($lesson->kind !== 'text') : ?>
                <p><?= Text::_('COM_JLMS_COURSE_PREVIEW_ACTIVITY') ?></p>
            <?php endif; ?>
        </article>
    <?php elseif ($this->preview['lesson_preview_available']) : ?>
        <p><?= Text::_($this->preview['lessons'] ? 'COM_JLMS_COURSE_PREVIEW_SELECT'
            : 'COM_JLMS_COURSE_PREVIEW_EMPTY') ?></p>
    <?php endif; ?>
</section>
