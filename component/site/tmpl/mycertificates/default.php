<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Site\Helper\DashboardPartials;
?>
<section id="jlms-my-certificates-view" class="jlms-dashboard jlms-my-certificates-view">
 <?php $currentView = 'mycertificates';
    require DashboardPartials::resolve('dashboard/_personal_navigation.php', __DIR__); ?>
 <header><h1><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h1></header>
 <?php if ($this->items) : ?>
        <?php $certificates = $this->items;
        require DashboardPartials::resolve('dashboard/_certificates.php', __DIR__); ?>
 <?php else : ?>
  <p><?= Text::_('COM_JLMS_MY_CERTIFICATES_EMPTY') ?></p>
 <?php endif; ?>
 <a href="<?= Route::_('index.php?option=com_jlms&view=mycourses') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a>
</section>
