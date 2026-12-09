<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Site\Helper\TeacherDisplay;

HTMLHelper::_('behavior.formvalidator');
$portrait = TeacherDisplay::portrait($this->item);
?>
<form id="jlms-teacher-profile-form"
    class="form-validate"
    action="<?= Route::_('index.php?option=com_jlms&task=teacher.save&id=' . (int) $this->item->id) ?>"
    method="post">
 <a class="jlms-button jlms-button--text" href="<?= Route::_('index.php?option=com_jlms&view=teacher&id='
     . (int) $this->item->id) ?>"><?= Text::_('COM_JLMS_TEACHER_PROFILE_ACTION') ?></a>
 <h1><?= Text::_('COM_JLMS_TEACHER_EDIT_PROFILE') ?></h1>
 <div class="jlms-teacher-edit__preview">
  <p><?= Text::_('COM_JLMS_TEACHER_PHOTO_PREVIEW') ?></p>
 <?php if ($portrait['image'] !== '') : ?>
  <img class="jlms-teacher-avatar" src="<?= $this->escape(Uri::root()
      . implode('/', array_map('rawurlencode', explode('/', $portrait['image'])))) ?>"
      alt="<?= $this->escape($portrait['alt']) ?>" width="112" height="112" decoding="async">
 <?php else : ?>
  <span class="jlms-teacher-avatar jlms-teacher-avatar--fallback" aria-hidden="true"><?=
      $this->escape($portrait['initials']) ?></span>
 <?php endif; ?>
 </div>
 <?= $this->form->renderFieldset('details') ?>
 <?php foreach ($this->form->getFieldsets('com_fields') as $fieldset) : ?>
  <fieldset><legend><?= $this->escape(Text::_($fieldset->label)) ?></legend><?= $this->form
      ->renderFieldset($fieldset->name) ?></fieldset>
 <?php endforeach; ?>
 <input type="hidden" name="task" value="teacher.save">
 <?= HTMLHelper::_('form.token') ?>
 <div class="jlms-teacher-edit__actions">
  <button class="btn btn-primary validate" type="submit"><?= Text::_('JSAVE') ?></button>
  <button class="btn btn-secondary" type="submit" name="task" value="teacher.cancel" formnovalidate><?=
      Text::_('JCANCEL') ?></button>
 </div>
</form>
