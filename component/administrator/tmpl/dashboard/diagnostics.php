<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Jlms\Component\Jlms\Administrator\Infrastructure\SchedulerHealth;
$safeOperationText = [
    'STORAGE' => ['COM_JLMS_SAFE_OPERATIONS_STORAGE_TITLE', 'COM_JLMS_SAFE_OPERATIONS_STORAGE_STEPS'],
    'MAIL' => ['COM_JLMS_SAFE_OPERATIONS_MAIL_TITLE', 'COM_JLMS_SAFE_OPERATIONS_MAIL_STEPS'],
    'CERTIFICATES' => ['COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_TITLE', 'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_STEPS'],
    'COURSE' => ['COM_JLMS_SAFE_OPERATIONS_COURSE_TITLE', 'COM_JLMS_SAFE_OPERATIONS_COURSE_STEPS'],
    'SCHEDULER' => ['COM_JLMS_SAFE_OPERATIONS_SCHEDULER_TITLE', 'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_STEPS'],
];
$schedulerHealthKeys = [
    'missing' => 'COM_JLMS_SCHEDULER_HEALTH_MISSING',
    'invalid_rules' => 'COM_JLMS_SCHEDULER_HEALTH_INVALID_RULES',
    'disabled' => 'COM_JLMS_SCHEDULER_HEALTH_DISABLED',
    'duplicates' => 'COM_JLMS_SCHEDULER_HEALTH_DUPLICATES',
    'failed' => 'COM_JLMS_SCHEDULER_HEALTH_FAILED',
    'overdue' => 'COM_JLMS_SCHEDULER_HEALTH_OVERDUE',
    'waiting' => 'COM_JLMS_SCHEDULER_HEALTH_WAITING',
    'operational' => 'COM_JLMS_SCHEDULER_HEALTH_OPERATIONAL',
    'unknown' => 'COM_JLMS_SCHEDULER_HEALTH_UNKNOWN',
];
?>
<section id="jlms-admin-dashboard-diagnostics">
    <?php if ($this->canViewProviders) : ?>
    <section class="card mb-3 jlms-admin-dashboard__providers">
        <h2 class="card-header h5 mb-0"><?= Text::_('COM_JLMS_DASHBOARD_PROVIDER_STATUS') ?></h2>
        <div class="card-body">
        <?php if (!$this->providers) : ?>
            <p><?= Text::_('COM_JLMS_PROVIDERS_DISABLED') ?></p>
        <?php else : ?>
            <ul>
                <?php foreach ($this->providers as $provider) :
                    $providerStateLabel = $this->escape(Text::_($provider['stateKey']));
                    $providerStateClass = $this->escape($provider['stateClass']);
                    $providerGuidance = $this->escape(Text::_(
                        \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::guidanceKey(
                            (string) $provider['stateKey']
                        )
                    ));
                    ?>
                    <li data-jlms-provider="<?= $this->escape($provider['key']) ?>">
<span><?= $this->escape(Text::_($provider['labelKey'])) ?></span> <span
 class="badge bg-<?= $providerStateClass ?>"><?= $providerStateLabel ?></span>
 <p class="small mb-1"><?= $providerGuidance ?></p></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($this->schedulerHealth) : ?>
    <section id="jlms-admin-scheduler-health" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_TITLE')) ?></h2>
        <div class="card-body">
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_NOTE')) ?></p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_TASK') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_STATE') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_LAST') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_NEXT') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_GUIDANCE') ?></th></tr></thead>
                <tbody>
                <?php foreach ($this->schedulerHealth as $task) :
                    $taskHealthLabel = $this->escape(
                        Text::_($schedulerHealthKeys[$task['state']] ?? 'COM_JLMS_SCHEDULER_HEALTH_UNKNOWN')
                    );
                    $taskGuidance = $this->escape(Text::_(
                        SchedulerHealth::guidanceKey((string) $task['state'], (bool) $task['duplicates'])
                    ));
                    ?>
                    <tr data-jlms-scheduler="<?= $this->escape($task['type']) ?>">
                        <th scope="row"><?= $this->escape(Text::_($task['label'])) ?></th>
                        <td><?= $taskHealthLabel ?><?php if ($task['duplicates'] && $task['state'] !== 'duplicates') :
                            ?> · <?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_DUPLICATES')) ?><?php
                            endif; ?></td>
                        <td><?= $this->escape((string) ($task['last_execution'] ?: Text::_('JNEVER'))) ?></td>
                        <td><?= $this->escape((string) ($task['next_execution'] ?: '—')) ?></td>
                        <td><?= $taskGuidance ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($this->configurationDiagnostics) : ?>
    <details id="jlms-admin-configuration-diagnostics" class="card mb-3">
        <summary class="card-header h5 mb-0">
            <?= $this->escape(Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_TITLE')) ?>
        </summary>
        <div class="card-body">
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_NOTE')) ?></p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr>
                    <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_CHECK')) ?></th>
                    <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_STATE')) ?></th>
                    <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CONFIG_DIAGNOSTICS_REMEDY')) ?></th>
                </tr></thead>
                <tbody>
                <?php foreach ($this->configurationDiagnostics as $check) : ?>
                    <tr data-jlms-configuration-kind="<?= $this->escape($check['kind']) ?>"
    data-jlms-configuration-severity="<?= $this->escape($check['severity']) ?>">
                        <th scope="row"><?= $this->escape(Text::_($check['labelKey'])) ?></th>
                        <td><?= $this->escape(Text::_($check['stateKey'])) ?></td>
                        <td>
                            <?= $this->escape(Text::_($check['guidanceKey'])) ?>
                            <?php
                            $showLifetime = $check['labelKey'] === 'COM_JLMS_CF_LIFETIME_LABEL'
                                && isset($check['tokenLifetimeSeconds'], $check['renewBeforeSeconds']);
                            if ($showLifetime) : ?>
                                <div class="small"><?= $this->escape(Text::sprintf(
                                    'COM_JLMS_CF_LIFETIME_CONFIGURED',
                                    (int) $check['tokenLifetimeSeconds'],
                                    (int) $check['renewBeforeSeconds']
                                )) ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>
    </details>
    <?php endif; ?>

    <?php if ($this->safeOperations) : ?>
    <section id="jlms-admin-safe-operations" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_TITLE')) ?></h2>
        <div class="card-body">
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_INTRO')) ?></p>
        <ol>
        <?php foreach ($this->safeOperations as $operation) : ?>
            <li data-jlms-safe-operation="<?= $this->escape($operation) ?>">
                <strong><?= $this->escape(Text::_($safeOperationText[$operation][0])) ?></strong>
                <p><?= $this->escape(Text::_($safeOperationText[$operation][1])) ?></p>
            </li>
        <?php endforeach; ?>
        </ol>
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_NOTE')) ?></p>
        </div>
    </section>
    <?php endif; ?>
</section>
