<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Site\Helper\DashboardPartials;
?>
<section id="jlms-preferences-view" class="jlms-dashboard jlms-preferences-view">
 <?php $currentView = 'preferences';
    require DashboardPartials::resolve('dashboard/_personal_navigation.php', __DIR__); ?>
 <header><h1><?= $this->escape($this->pageHeading) ?></h1></header>
 <?php require DashboardPartials::resolve('dashboard/_preferences.php', __DIR__); ?>
 <a href="<?= Route::_('index.php?option=com_jlms&view=mycourses') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a>
</section>
