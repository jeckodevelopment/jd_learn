<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Site\Helper\DashboardPartials;
?>
<section id="jlms-dashboard" class="jlms-dashboard jlms-learner-overview">
 <?php $currentView = 'dashboard';
    require DashboardPartials::resolve('dashboard/_personal_navigation.php', __DIR__); ?>
 <header id="jlms-dashboard-header">
  <h1><?= $this->escape($this->pageHeading) ?></h1>
 </header>
 <div id="jlms-dashboard-summary" class="jlms-my-course-grid">
  <section class="jlms-card jlms-my-course" aria-labelledby="jlms-summary-courses-title">
   <h2 id="jlms-summary-courses-title"><?= Text::_('COM_JLMS_MY_COURSES') ?></h2>
   <dl class="jlms-summary-stats">
        <?php foreach (['in_progress', 'not_started', 'completed'] as $state) : ?>
    <div><dt><a href="<?= Route::_('index.php?option=com_jlms&view=mycourses&filter[progress]='
        . $state . '&limitstart=0') ?>"><?=
        Text::_(implode('_', ['COM', 'JLMS', 'DASHBOARD', strtoupper($state)])) ?></a></dt>
        <dd><?= (int) $this->summary[$state] ?></dd></div>
        <?php endforeach; ?>
   </dl>
  </section>
  <section class="jlms-card jlms-my-course" aria-labelledby="jlms-summary-certificates-title">
   <h2 id="jlms-summary-certificates-title"><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h2>
   <p data-jlms-summary-count><?= (int) $this->certificateCount ?></p>
   <a id="jlms-dashboard-my-certificates-link" href="<?=
        Route::_('index.php?option=com_jlms&view=mycertificates') ?>"><?=
        Text::_('COM_JLMS_MY_CERTIFICATES') ?></a>
  </section>
 </div>
   <a id="jlms-dashboard-my-courses-link"
    href="<?= Route::_('index.php?option=com_jlms&view=mycourses') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a>
 <?php if ($this->summary['latest'] !== null) : ?>
        <?php $recent = $this->summary['latest']; ?>
  <section id="jlms-dashboard-latest" class="jlms-dashboard-group" aria-labelledby="jlms-dashboard-latest-title">
   <h2 id="jlms-dashboard-latest-title"><?= Text::_('COM_JLMS_MY_TRAINING_CONTINUE') ?></h2>
   <div class="jlms-card jlms-my-course" data-jlms-resume-card>
        <?php if (!empty($recent['cover'])) : ?>
    <img src="<?= $this->escape(Uri::root()
        . implode('/', array_map('rawurlencode', explode('/', $recent['cover'])))) ?>"
      alt="<?= $this->escape($recent['cover_alt']) ?>" loading="lazy" width="640" height="360" decoding="async">
        <?php else : ?>
    <span data-jlms-cover-placeholder aria-hidden="true"></span>
        <?php endif; ?>
    <div>
   <h3><?= $this->escape($recent['title'] !== '' ? $recent['title']
       : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE')) ?></h3>
        <?php if (!empty($recent['teachers'])) : ?>
   <p><?= Text::_('COM_JLMS_TEACHERS') ?>:
            <?php foreach ($recent['teachers'] as $index => $teacher) : ?>
                <?= $index ? ', ' : '' ?><a href="<?= Route::_('index.php?option=com_jlms&view=teacher&id='
                . (int) $teacher['id']) ?>"><?= $this->escape($teacher['title']) ?></a>
            <?php endforeach; ?>
   </p>
        <?php endif; ?>
        <?php if (!empty($recent['lesson_title'])) : ?>
   <p><?= $this->escape($recent['lesson_title']) ?></p>
        <?php endif; ?>
        <?php if ($recent['percent'] !== null) : ?>
    <p><?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>: <?= (int) $recent['percent'] ?>%</p>
    <progress max="100" value="<?= (int) $recent['percent'] ?>"
      aria-label="<?= $this->escape(Text::_('COM_JLMS_LEARNING_PROGRESS')) ?>">
            <?= (int) $recent['percent'] ?>%</progress>
        <?php endif; ?>
   </div>
   <a id="jlms-dashboard-resume" class="jlms-my-course__action" href="<?=
        Route::_('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $recent['id']) ?>"><?=
        Text::_('COM_JLMS_DASHBOARD_RESUME') ?></a>
   </div>
  </section>
 <?php endif; ?>
 <?php if (!empty($this->summary['upcoming'])) : ?>
  <section class="jlms-dashboard-group" data-jlms-upcoming>
   <h2><?= Text::_('COM_JLMS_DASHBOARD_NOT_STARTED') ?></h2>
   <ul>
        <?php foreach ($this->summary['upcoming'] as $upcoming) : ?>
    <li><?= $this->escape($upcoming['title'] !== '' ? $upcoming['title']
        : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE')) ?>
            <?php if ($upcoming['access'] === 'available') : ?>
      <a href="<?= Route::_('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $upcoming['id']) ?>"
        class="btn btn-primary"><?= Text::_('COM_JLMS_DASHBOARD_START') ?></a>
            <?php endif; ?>
    </li>
        <?php endforeach; ?>
   </ul>
   <a href="<?= Route::_('index.php?option=com_jlms&view=mycourses&filter[progress]=not_started&limitstart=0') ?>"><?=
        Text::_('COM_JLMS_MY_COURSES') ?></a>
  </section>
 <?php endif; ?>
 <?php if ($this->recentCertificates) : ?>
  <section class="jlms-dashboard-group" data-jlms-recent-certificates>
   <h2><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h2>
   <ul>
        <?php foreach ($this->recentCertificates as $certificate) : ?>
    <li><?= $this->escape($certificate['title']) ?>
      <a href="<?= Route::_('index.php?option=com_jlms&task=certificate.download&enrollment_id='
          . (int) $certificate['enrollment_id']) ?>"><?= Text::_('COM_JLMS_CERTIFICATE_DOWNLOAD') ?></a>
    </li>
        <?php endforeach; ?>
   </ul>
   <a href="<?= Route::_('index.php?option=com_jlms&view=mycertificates') ?>">
        <?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></a>
  </section>
 <?php endif; ?>
 <?php if (
    (int) $this->summary['not_started'] + (int) $this->summary['in_progress'] + (int) $this
     ->summary['completed'] === 0
) : ?>
  <p id="jlms-dashboard-empty"><?= Text::_('COM_JLMS_MY_TRAINING_EMPTY') ?></p>
 <?php endif; ?>
  <section class="jlms-dashboard-group" aria-labelledby="jlms-summary-preferences-title">
   <h2 id="jlms-summary-preferences-title"><?= Text::_('COM_JLMS_PREFERENCES') ?></h2>
   <a id="jlms-dashboard-preferences-link"
    href="<?= Route::_('index.php?option=com_jlms&view=preferences') ?>"><?= Text::_('COM_JLMS_PREFERENCES') ?></a>
  </section>
 <a id="jlms-dashboard-catalog"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a>
</section>
