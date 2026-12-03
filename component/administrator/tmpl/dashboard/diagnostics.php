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

    <?php if ($this->canInspectCertificates) : ?>
    <section id="jlms-certificate-integrity" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= Text::_('COM_JLMS_CERT_INTEGRITY_TITLE') ?></h2>
        <div class="card-body">
            <p><?= Text::_('COM_JLMS_CERT_INTEGRITY_HELP') ?></p>
            <?php $scanUrl = 'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_integrity=1'; ?>
            <a class="btn btn-outline-primary" href="<?= \Joomla\CMS\Router\Route::_($scanUrl) ?>">
                <?= Text::_('COM_JLMS_CERT_INTEGRITY_SCAN') ?>
            </a>
            <?php if ($this->certificateIntegrity !== null) :
                $integrity = $this->certificateIntegrity;
                $stateKeys = [
                    'intact' => 'COM_JLMS_CERT_INTEGRITY_INTACT',
                    'pending_render' => 'COM_JLMS_CERT_INTEGRITY_PENDING',
                    'revoked' => 'COM_JLMS_CERT_INTEGRITY_REVOKED',
                    'file_missing' => 'COM_JLMS_CERT_INTEGRITY_MISSING',
                    'checksum_mismatch' => 'COM_JLMS_CERT_INTEGRITY_CHECKSUM',
                    'authentication_failed' => 'COM_JLMS_CERT_INTEGRITY_AUTH',
                    'storage_unavailable' => 'COM_JLMS_CERT_INTEGRITY_STORAGE',
                    'asset_invalid' => 'COM_JLMS_CERT_INTEGRITY_ASSET',
                    'document_missing' => 'COM_JLMS_CERT_INTEGRITY_DOCUMENT',
                ];
                ?>
                <p class="mt-3"><?= $this->escape(Text::sprintf(
                    'COM_JLMS_CERT_INTEGRITY_PAGE',
                    count($integrity['items']),
                    $integrity['total']
                )) ?></p>
                <ul>
                    <?php foreach ($integrity['counts'] as $state => $count) : ?>
                        <li><?= $this->escape(Text::_($stateKeys[$state])) ?>: <?= (int) $count ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr>
                            <th scope="col"><?= Text::_('JGRID_HEADING_ID') ?></th>
                            <th scope="col"><?= Text::_('JSTATUS') ?></th>
                            <th scope="col"><?= Text::_('COM_JLMS_CERT_INTEGRITY_SNAPSHOT') ?></th>
                            <th scope="col"><?= Text::_('COM_JLMS_CERT_INTEGRITY_ACTION') ?></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($integrity['items'] as $item) : ?>
                            <tr>
                                <th scope="row"><?= (int) $item['id'] ?></th>
                                <td><?= $this->escape(Text::_($stateKeys[$item['state']])) ?></td>
                                <td><?= Text::_($item['state'] === 'revoked' ? 'COM_JLMS_CERT_INTEGRITY_NOT_CHECKED'
                                    : ($item['snapshot_valid'] ? 'COM_JLMS_CERT_INTEGRITY_VERIFIED'
                                        : 'COM_JLMS_CERT_INTEGRITY_SNAPSHOT_INVALID')) ?></td>
                                <td>
                                    <?php if ($item['recoverable']) : ?>
                                        <?php
                                        $recoveryUrl = \Joomla\CMS\Router\Route::_(
                                            'index.php?option=com_jlms&view=certificate&id=' . (int) $item['id'],
                                            false
                                        );
                                        ?>
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="<?= $this->escape($recoveryUrl) ?>">
                                            <?= Text::_('COM_JLMS_CERT_INTEGRITY_RECOVER') ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($integrity['offset'] > 0) : ?>
                    <?php
                    $pageUrl = \Joomla\CMS\Router\Route::_(
                        $scanUrl . '&cert_offset=' . max(0, $integrity['offset'] - $integrity['limit']),
                        false
                    );
                    ?>
                    <a class="btn btn-outline-secondary" href="<?= $this->escape($pageUrl) ?>">
                        <?= Text::_('JPREV') ?>
                    </a>
                <?php endif; ?>
                <?php if ($integrity['offset'] + $integrity['limit'] < $integrity['total']) : ?>
                    <?php
                    $pageUrl = \Joomla\CMS\Router\Route::_(
                        $scanUrl . '&cert_offset=' . ($integrity['offset'] + $integrity['limit']),
                        false
                    );
                    ?>
                    <a class="btn btn-outline-secondary" href="<?= $this->escape($pageUrl) ?>">
                        <?= Text::_('JNEXT') ?>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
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
