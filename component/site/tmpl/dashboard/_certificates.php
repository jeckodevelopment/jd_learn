<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<div class="jlms-my-course-grid">
 <?php foreach ($certificates as $certificate) : ?>
 <article class="jlms-card jlms-my-course">
  <svg aria-hidden="true" focusable="false" viewBox="0 0 160 100" width="160" height="100"
    fill="none" stroke="currentColor" stroke-width="2">
   <rect x="14" y="12" width="132" height="76" rx="5"/>
   <path d="M37 33h86M37 45h56M37 57h42"/>
   <circle cx="112" cy="65" r="13"/><path d="m105 76-4 12 11-5 11 5-4-12"/>
  </svg>
  <h3><?= $this->escape($certificate['title']) ?></h3>
  <p><?= Text::_('COM_JLMS_CERTIFICATE_ISSUED') ?>: <?= $this->escape($certificate['issued_at']) ?></p>
  <p><?= Text::_('COM_JLMS_CERTIFICATE_CODE') ?>: <?= $this->escape($certificate['serial']) ?></p>
        <?php $status = match ($certificate['status']) {
            'ready' => 'COM_JLMS_CERTIFICATE_STATE_READY',
            'pending_render' => 'COM_JLMS_CERTIFICATE_STATE_PENDING',
            default => 'COM_JLMS_CERTIFICATE_STATE_UNAVAILABLE',
        }; ?>
  <p data-jlms-state-display="<?= $certificate['status'] === 'ready' ? 'success' : 'warning' ?>">
   <span class="jlms-state-icon" aria-hidden="true"></span><?= Text::_($status) ?></p>
        <?php if ($certificate['status'] === 'ready' || $certificate['status'] === 'pending_render') : ?>
   <a class="jlms-my-course__action" href="<?=
        Route::_('index.php?option=com_jlms&task=certificate.download&enrollment_id='
       . (int) $certificate['enrollment_id']) ?>"><?= Text::_($certificate['status'] === 'ready'
           ? 'COM_JLMS_CERTIFICATE_DOWNLOAD' : 'COM_JLMS_CERTIFICATE_GENERATE') ?></a>
        <?php endif; ?>
 </article>
 <?php endforeach; ?>
</div>
