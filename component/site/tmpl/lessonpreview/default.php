<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$course = $this->item['course'];
$lesson = $this->item['lesson'];
$paging = $this->item['materials'];
$materials = $paging['items'];
$base = 'index.php?option=com_jlms&view=lessonpreview&course_id=' . (int) $course->id
    . '&lesson_id=' . (int) $lesson->id;
?>
<article id="jlms-public-lesson-preview" class="jlms-course" data-course-id="<?= (int) $course->id ?>">
 <header>
  <p><a href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course->id) ?>">
   <?= $this->escape($course->title) ?></a></p>
  <p><?= Text::_('COM_JLMS_PUBLIC_PREVIEW_NOTICE') ?></p>
  <h1><?= $this->escape($lesson->title) ?></h1>
  <?php if ((int) ($lesson->duration_ms ?? 0) > 0) : ?>
  <p><?= Text::sprintf('COM_JLMS_COURSE_CARD_DURATION_MINUTES', (int) ceil($lesson->duration_ms / 60000)) ?></p>
  <?php endif; ?>
  <?php if (!empty($this->item['teachers'])) : ?>
  <p><?= Text::_('COM_JLMS_TEACHERS') ?>:
        <?php foreach ($this->item['teachers'] as $index => $teacher) : ?>
            <?= $index ? ', ' : '' ?><a href="<?= Route::_('index.php?option=com_jlms&view=teacher&id='
                . (int) $teacher['id']) ?>"><?= $this->escape($teacher['title']) ?></a>
        <?php endforeach; ?>
  </p>
  <?php endif; ?>
 </header>
 <div class="jlms-lesson__body"><?= $lesson->body /* Filtered when saved by the authoring service. */ ?></div>
 <?php if ($materials !== []) : ?>
 <section class="jlms-public-preview-materials"><h2><?= Text::_('COM_JLMS_PUBLIC_PREVIEW_MATERIALS') ?></h2>
  <ul><?php foreach ($materials as $material) :
        ?><li><a href="<?=
             Route::_('index.php?option=com_jlms&task=attachment.publiclessonpreview&format=raw&course_id='
            . (int) $course->id . '&lesson_id=' . (int) $lesson->id . '&id=' . (int) $material->id) ?>"><?= $this
            ->escape($material->title) ?></a><?php if ($material->description !== '') :
    ?> — <?= $this->escape($material->description) ?><?php
            endif; ?></li><?php
      endforeach; ?></ul>
        <?php if ($paging['total'] > $paging['limit']) : ?>
  <nav aria-label="<?= Text::_('COM_JLMS_PUBLIC_PREVIEW_MATERIALS') ?>">
            <?php if ($paging['page'] > 0) : ?>
        <a href="<?= Route::_($base . '&lesson_material_page=' . ($paging['page'] - 1)) ?>"><?= Text::_('JPREV') ?></a>
            <?php endif; ?>
            <?php if (($paging['page'] + 1) * $paging['limit'] < $paging['total']) : ?>
        <a href="<?= Route::_($base . '&lesson_material_page=' . ($paging['page'] + 1)) ?>"><?= Text::_('JNEXT') ?></a>
            <?php endif; ?>
  </nav>
        <?php endif; ?>
 </section>
 <?php endif; ?>
 <footer><a class="btn btn-primary" href="<?= Route::_('index.php?option=com_jlms&view=course&id='
     . (int) $course->id) ?>"><?= Text::_('COM_JLMS_BACK_TO_COURSE') ?></a></footer>
</article>
