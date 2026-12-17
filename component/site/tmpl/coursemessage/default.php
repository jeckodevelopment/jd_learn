<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

?>
<div id="jlms-coursemessage">
    <h1><?= Text::_('COM_JLMS_COMMUNICATION_TITLE') ?>: <?= $this->escape($this->item['course']->title) ?></h1>
    <?php require JPATH_ADMINISTRATOR . '/components/com_jlms/tmpl/coursemessage/default.php'; ?>
</div>
