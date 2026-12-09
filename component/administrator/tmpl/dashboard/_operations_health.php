<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Jlms\Component\Jlms\Administrator\Infrastructure\OperationsHealth;

$streams = [
    'mail' => ['COM_JLMS_MAIL_QUEUE', 'JLMS-MAIL', 'jlms.mail.dispatch', 'COM_JLMS_OPERATIONS_MAIL_ATTENTION'],
    'certificates' => [
        'COM_JLMS_CERTIFICATES', 'JLMS-PDF', 'jlms.certificates.recovery', 'COM_JLMS_OPERATIONS_PDF_ATTENTION',
    ],
];
$storageChecks = [
    'materials' => ['COM_JLMS_CONFIG_STORAGE_LABEL', 'JLMS-STORAGE-ASSETS', 'jlms.materials.cleanup'],
    'certificates' => ['COM_JLMS_CERTIFICATES', 'JLMS-STORAGE-PDF', 'jlms.certificates.recovery'],
];
$storageStates = [
    'ready' => 'COM_JLMS_OPERATIONS_STORAGE_READY',
    'not_initialized' => 'COM_JLMS_OPERATIONS_STORAGE_UNINITIALIZED',
    'unavailable' => 'COM_JLMS_OPERATIONS_UNAVAILABLE',
];
?>
<details id="jlms-admin-operations-health" class="card mb-3">
    <summary class="card-header h5 mb-0 jlms-diagnostics-summary">
        <span class="icon-chevron-right jlms-diagnostics-chevron" aria-hidden="true"></span>
        <?= $this->escape(Text::_('COM_JLMS_OPERATIONS_TITLE')) ?>
    </summary>
    <div class="card-body">
        <p><?= $this->escape(Text::sprintf('COM_JLMS_OPERATIONS_NOTE', OperationsHealth::CEILING)) ?></p>
        <?php foreach ($streams as $key => [$name, $reference, $routine, $attention]) :
            if (!array_key_exists($key, $this->operationsQueues)) {
                continue;
            }
            $counts = $this->operationsQueues[$key];
            $labels = [
                'ready' => 'COM_JLMS_OPERATIONS_READY',
                'deferred' => 'COM_JLMS_OPERATIONS_DEFERRED',
                'active' => 'COM_JLMS_OPERATIONS_ACTIVE',
                'attention' => $attention,
                'failed' => 'COM_JLMS_OPERATIONS_FAILED',
            ];
            ?>
            <section data-jlms-operations-queue="<?= $this->escape($key) ?>" class="mb-3">
                <h3 class="h6">
                    <?= $this->escape(Text::_($name)) ?> · <code><?= $this->escape($reference) ?></code>
                </h3>
                <a href="#jlms-admin-scheduler-health"><code><?= $this->escape($routine) ?></code></a>
                <?php if ($counts === null) : ?>
                    <p><?= $this->escape(Text::_('COM_JLMS_OPERATIONS_UNAVAILABLE')) ?></p>
                <?php else : ?>
                    <dl class="row mb-0">
                    <?php foreach ($labels as $metric => $label) :
                        $count = (int) $counts[$metric];
                        ?>
                        <dt class="col-sm-8"><?= $this->escape(Text::_($label)) ?></dt>
                        <dd class="col-sm-4" data-jlms-operations-metric="<?= $this->escape($metric) ?>">
                            <?= $count > OperationsHealth::CEILING ? OperationsHealth::CEILING . '+' : $count ?>
                        </dd>
                    <?php endforeach; ?>
                    </dl>
                    <?php if ($counts['attention'] > 0) : ?>
                        <p class="mb-0"><?= $this->escape(Text::_(
                            $key === 'mail' ? 'COM_JLMS_OPERATIONS_MAIL_GUIDANCE'
                                : 'COM_JLMS_OPERATIONS_PDF_GUIDANCE'
                        )) ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
        <h3 class="h6"><?= $this->escape(Text::_('COM_JLMS_OPERATIONS_STORAGE_TITLE')) ?></h3>
        <ul class="mb-1">
        <?php foreach ($storageChecks as $key => [$name, $reference, $routine]) :
            if (!isset($this->operationsStorage[$key])) {
                continue;
            }
            $state = $this->operationsStorage[$key];
            ?>
            <li data-jlms-operations-storage="<?= $this->escape($key) ?>">
                <?= $this->escape(Text::_($name)) ?> · <code><?= $this->escape($reference) ?></code> ·
                <?= $this->escape(Text::_($storageStates[$state] ?? 'COM_JLMS_OPERATIONS_UNAVAILABLE')) ?>
                (<a href="#jlms-admin-scheduler-health"><code><?= $this->escape($routine) ?></code></a>)
            </li>
        <?php endforeach; ?>
        </ul>
        <a href="#jlms-admin-configuration-diagnostics"><?= $this->escape(
            Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_TITLE')
        ) ?></a>
    </div>
</details>
