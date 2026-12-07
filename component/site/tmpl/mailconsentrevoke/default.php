<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<main id="jlms-mail-consent-revoke" class="jlms-mail-consent-revoke">
 <section class="jlms-card jlms-mail-consent-revoke__panel" aria-labelledby="jlms-mail-consent-revoke-title">
  <h1 id="jlms-mail-consent-revoke-title"><?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_TITLE') ?></h1>
  <?php if ($this->completed) : ?>
   <p id="jlms-mail-consent-link-completed" data-jlms-state-display="success">
    <span class="jlms-state-icon" aria-hidden="true"></span>
        <?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_REVOKED') ?>
   </p>
  <?php elseif ($this->canSubmit) : ?>
   <p><?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_EXPLANATION') ?></p>
   <p><?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_SCOPE') ?></p>
   <form id="jlms-mail-consent-revoke-form"
     method="post"
     action="<?= Route::_('index.php?option=com_jlms&task=mailconsent.revokeLink', false) ?>">
    <input type="hidden" name="token" value="<?= $this->escape($this->token) ?>">
      <?= HTMLHelper::_('form.token') ?>
    <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_CONFIRM') ?></button>
   </form>
  <?php else : ?>
   <p id="jlms-mail-consent-link-invalid" data-jlms-state-display="warning">
    <span class="jlms-state-icon" aria-hidden="true"></span>
      <?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_INVALID') ?>
   </p>
   <p><?= Text::_('COM_JLMS_MAIL_CONSENT_LINK_ALTERNATIVE') ?></p>
   <a class="jlms-button jlms-button--secondary" href="<?= Route::_('index.php?option=com_jlms&view=preferences') ?>">
      <?= Text::_('COM_JLMS_MENU_PREFERENCES_TITLE') ?>
   </a>
  <?php endif; ?>
  <div class="jlms-mail-consent-revoke__navigation">
   <a class="jlms-button jlms-button--text" href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>">
    <?= Text::_('COM_JLMS_BACK_TO_COURSES') ?>
   </a>
  </div>
 </section>
</main>
