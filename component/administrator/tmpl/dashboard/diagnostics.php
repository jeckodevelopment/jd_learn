<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Administrator\Infrastructure\SchedulerHealth;

$replaceStreamCredentialUrl = Route::_('index.php?option=com_jlms&task=cloudflarecredential.replace');
$retentionBlockKeys = [
    'PLG_PRIVACY_JDLEARN_BLOCK_DOCUMENTS' => 'COM_JLMS_RETENTION_BLOCK_DOCUMENTS',
    'PLG_PRIVACY_JDLEARN_BLOCK_JOBS' => 'COM_JLMS_RETENTION_BLOCK_JOBS',
    'PLG_PRIVACY_JDLEARN_BLOCK_OUTBOX' => 'COM_JLMS_RETENTION_BLOCK_OUTBOX',
    'PLG_PRIVACY_JDLEARN_BLOCK_ACTIVE_MAIL' => 'COM_JLMS_RETENTION_BLOCK_ACTIVE_MAIL',
    'PLG_PRIVACY_JDLEARN_BLOCK_CERTIFICATE_AUDIT' => 'COM_JLMS_RETENTION_BLOCK_CERTIFICATE_AUDIT',
    'PLG_PRIVACY_JDLEARN_BLOCK_EQUIVALENCES' => 'COM_JLMS_RETENTION_BLOCK_EQUIVALENCES',
    'PLG_PRIVACY_JDLEARN_BLOCK_CAMPAIGNS' => 'COM_JLMS_RETENTION_BLOCK_CAMPAIGNS',
];
$retentionEffectKeys = [
    'enrollments' => 'COM_JLMS_RETENTION_EFFECT_ENROLLMENTS',
    'requests' => 'COM_JLMS_RETENTION_EFFECT_REQUESTS',
    'subjects' => 'COM_JLMS_RETENTION_EFFECT_SUBJECTS',
    'consents' => 'COM_JLMS_RETENTION_EFFECT_CONSENTS',
    'tokens' => 'COM_JLMS_RETENTION_EFFECT_TOKENS',
    'sessions' => 'COM_JLMS_RETENTION_EFFECT_SESSIONS',
    'answers' => 'COM_JLMS_RETENTION_EFFECT_ANSWERS',
    'mail' => 'COM_JLMS_RETENTION_EFFECT_MAIL',
];
$retentionKindKeys = [
    'progress' => 'COM_JLMS_RETENTION_PROGRESS',
    'attempts' => 'COM_JLMS_RETENTION_ATTEMPTS',
    'certificates' => 'COM_JLMS_RETENTION_CERTIFICATES',
    'audit' => 'COM_JLMS_RETENTION_AUDIT',
    'notifications' => 'COM_JLMS_RETENTION_NOTIFICATIONS',
];
$safeOperationText = [
    'STORAGE' => [
        'COM_JLMS_SAFE_OPERATIONS_STORAGE_TITLE',
        [
            'COM_JLMS_SAFE_OPERATIONS_STORAGE_STEP_1',
            'COM_JLMS_SAFE_OPERATIONS_STORAGE_STEP_2',
            'COM_JLMS_SAFE_OPERATIONS_STORAGE_STEP_3',
        ],
        'COM_JLMS_SAFE_OPERATIONS_STORAGE_CAUTION',
    ],
    'MAIL' => [
        'COM_JLMS_SAFE_OPERATIONS_MAIL_TITLE',
        [
            'COM_JLMS_SAFE_OPERATIONS_MAIL_STEP_1',
            'COM_JLMS_SAFE_OPERATIONS_MAIL_STEP_2',
            'COM_JLMS_SAFE_OPERATIONS_MAIL_STEP_3',
        ],
        'COM_JLMS_SAFE_OPERATIONS_MAIL_CAUTION',
    ],
    'CERTIFICATES' => [
        'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_TITLE',
        [
            'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_STEP_1',
            'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_STEP_2',
            'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_STEP_3',
        ],
        'COM_JLMS_SAFE_OPERATIONS_CERTIFICATES_CAUTION',
    ],
    'COURSE' => [
        'COM_JLMS_SAFE_OPERATIONS_COURSE_TITLE',
        [
            'COM_JLMS_SAFE_OPERATIONS_COURSE_STEP_1',
            'COM_JLMS_SAFE_OPERATIONS_COURSE_STEP_2',
            'COM_JLMS_SAFE_OPERATIONS_COURSE_STEP_3',
        ],
        'COM_JLMS_SAFE_OPERATIONS_COURSE_CAUTION',
    ],
    'SCHEDULER' => [
        'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_TITLE',
        [
            'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_STEP_1',
            'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_STEP_2',
            'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_STEP_3',
        ],
        'COM_JLMS_SAFE_OPERATIONS_SCHEDULER_CAUTION',
    ],
];
$diagnosticSeverity = [
    'ok' => ['bg-success text-white', 'COM_JLMS_CONFIG_DIAGNOSTICS_OK'],
    'warning' => ['bg-warning text-dark', 'COM_JLMS_CONFIG_DIAGNOSTICS_WARNING'],
    'error' => ['bg-danger text-white', 'COM_JLMS_CONFIG_DIAGNOSTICS_ERROR'],
];
$schedulerHealthKeys = [
    'missing' => 'COM_JLMS_SCHEDULER_HEALTH_MISSING',
    'invalid_rules' => 'COM_JLMS_SCHEDULER_HEALTH_INVALID_RULES',
    'disabled' => 'COM_JLMS_SCHEDULER_HEALTH_DISABLED',
    'duplicates' => 'COM_JLMS_SCHEDULER_HEALTH_DUPLICATES',
    'failed' => 'COM_JLMS_SCHEDULER_HEALTH_FAILED',
    'overdue' => 'COM_JLMS_SCHEDULER_HEALTH_OVERDUE',
    'manual' => 'COM_JLMS_SCHEDULER_HEALTH_MANUAL',
    'waiting' => 'COM_JLMS_SCHEDULER_HEALTH_WAITING',
    'operational' => 'COM_JLMS_SCHEDULER_HEALTH_OPERATIONAL',
    'unknown' => 'COM_JLMS_SCHEDULER_HEALTH_UNKNOWN',
];
$certificateBulkStatusKeys = [
    'queued' => 'COM_JLMS_CERT_BULK_STATUS_QUEUED',
    'running' => 'COM_JLMS_CERT_BULK_STATUS_RUNNING',
    'succeeded' => 'COM_JLMS_CERT_BULK_STATUS_SUCCEEDED',
    'failed' => 'COM_JLMS_CERT_BULK_STATUS_FAILED',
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

    <?php if ($this->canManageCloudflareCredential) : ?>
    <section class="card mb-3" aria-labelledby="jlms-cf-credentials">
        <h2 class="card-header h5 mb-0" id="jlms-cf-credentials">
            <?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_TITLE')) ?>
        </h2>
        <div class="card-body">
            <p><?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_HELP')) ?></p>
            <?php if ($this->cloudflareCredentialUsesEnvironment) : ?>
                <p><?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_ENV_ACTIVE')) ?></p>
            <?php endif; ?>
            <?php if (!$this->cloudflareCredentialAvailable) : ?>
                <p><?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_UNAVAILABLE')) ?></p>
            <?php elseif (!$this->cloudflareCredentialHasAccount) : ?>
                <p><?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_ACCOUNT_REQUIRED')) ?></p>
            <?php else : ?>
                <?php if ($this->cloudflareCredentialStored) : ?>
                    <p><?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_STORED_UNVERIFIED')) ?></p>
                <?php endif; ?>
                <form method="post" class="mb-3" action="<?= $replaceStreamCredentialUrl ?>">
                    <label class="form-label" for="jlms-cf-api-token">
                        <?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_TOKEN')) ?>
                    </label>
                    <input class="form-control mb-2" id="jlms-cf-api-token" name="cloudflare_api_token"
                        type="password" autocomplete="new-password" spellcheck="false" maxlength="4096" required>
                    <button class="btn btn-primary" type="submit">
                        <?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_SAVE')) ?>
                    </button>
                    <?= HTMLHelper::_('form.token') ?>
                </form>
            <?php endif; ?>
            <form method="post" action="<?= Route::_('index.php?option=com_jlms&task=cloudflarecredential.remove') ?>">
                <button class="btn btn-outline-danger" type="submit">
                    <?= $this->escape(Text::_('COM_JLMS_CF_CREDENTIAL_REMOVE')) ?>
                </button>
                <?= HTMLHelper::_('form.token') ?>
            </form>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($this->schedulerHealth) : ?>
    <section id="jlms-admin-scheduler-health" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_TITLE')) ?></h2>
        <div class="card-body">
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_NOTE')) ?></p>
        <h3 id="jlms-admin-scheduler-setup" class="h6">
            <?= $this->escape(Text::_('COM_JLMS_SCHEDULER_SETUP_TITLE')) ?>
        </h3>
        <ol aria-labelledby="jlms-admin-scheduler-setup">
            <li><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_SETUP_PLUGIN')) ?></li>
            <li><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_SETUP_INSTANCES')) ?></li>
            <li><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_SETUP_VERIFY')) ?></li>
        </ol>
        <p class="small"><?= $this->escape(Text::_('COM_JLMS_SCHEDULER_SETUP_SUGGESTIONS')) ?></p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_TASK') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_STATE') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_LAST') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_NEXT') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_OPERATIONS_TASK_RESULT') ?></th>
                    <th scope="col"><?= Text::_('COM_JLMS_SCHEDULER_HEALTH_GUIDANCE') ?></th></tr></thead>
                <tbody>
                <?php
                $recommendationKeys = [
                    'jlms.quiz.expire' => 'COM_JLMS_SCHEDULER_SETUP_QUIZ',
                    'jlms.materials.cleanup' => 'COM_JLMS_SCHEDULER_SETUP_MATERIALS',
                    'jlms.mail.dispatch' => 'COM_JLMS_SCHEDULER_SETUP_MAIL',
                    'jlms.certificates.recovery' => 'COM_JLMS_SCHEDULER_SETUP_CERTIFICATES',
                ];
                foreach ($this->schedulerHealth as $task) :
                    $taskHealthLabel = $this->escape(
                        Text::_($schedulerHealthKeys[$task['state']] ?? 'COM_JLMS_SCHEDULER_HEALTH_UNKNOWN')
                    );
                    $taskGuidance = $this->escape(Text::_(
                        SchedulerHealth::guidanceKey(
                            (string) $task['state'],
                            (bool) $task['duplicates'],
                            (string) $task['type']
                        )
                    ));
                    ?>
                    <tr data-jlms-scheduler="<?= $this->escape($task['type']) ?>">
                        <th scope="row">
                            <?= $this->escape(Text::_($task['label'])) ?>
                            <div class="small fw-normal">
                                <code><?= $this->escape($task['type']) ?></code>
                                <?php if (isset($recommendationKeys[$task['type']])) : ?>
                                    <div><?= $this->escape(Text::_($recommendationKeys[$task['type']])) ?></div>
                                <?php endif; ?>
                            </div>
                        </th>
                        <td><?= $taskHealthLabel ?><?php if ($task['duplicates'] && $task['state'] !== 'duplicates') :
                            ?> · <?= $this->escape(Text::_('COM_JLMS_SCHEDULER_HEALTH_DUPLICATES')) ?><?php
                            endif; ?></td>
                        <td><?= $this->escape((string) ($task['last_execution'] ?: Text::_('JNEVER'))) ?></td>
                        <td><?= $this->escape((string) ($task['next_execution'] ?: '—')) ?></td>
                        <td>
                            <?php if ($task['id'] !== null) : ?>
                                <code>JLMS-TASK-<?= (int) $task['id'] ?></code>
                                <?php if ($task['last_exit_code'] !== null) : ?>
                                    <div><?= $this->escape(Text::sprintf(
                                        'COM_JLMS_OPERATIONS_TASK_EXIT',
                                        (int) $task['last_exit_code']
                                    )) ?></div>
                                <?php endif; ?>
                                <div><?= $this->escape(Text::sprintf(
                                    'COM_JLMS_OPERATIONS_TASK_FAILURES',
                                    (int) $task['times_failed']
                                )) ?></div>
                            <?php else : ?>
                                <?= $this->escape(Text::_('COM_JLMS_OPERATIONS_UNAVAILABLE')) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $taskGuidance ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($this->operationsStorage || $this->operationsQueues) : ?>
        <?php require __DIR__ . '/_operations_health.php'; ?>
    <?php endif; ?>

    <?php if ($this->configurationDiagnostics) : ?>
    <details id="jlms-admin-configuration-diagnostics" class="card mb-3">
        <summary class="card-header h5 mb-0 jlms-diagnostics-summary">
            <span class="icon-chevron-right jlms-diagnostics-chevron" aria-hidden="true"></span>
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
                <?php foreach ($this->configurationDiagnostics as $check) :
                    [$badgeClass, $badgeLabel] = $diagnosticSeverity[$check['severity']]
                        ?? $diagnosticSeverity['warning'];
                    ?>
                    <tr data-jlms-configuration-kind="<?= $this->escape($check['kind']) ?>"
    data-jlms-configuration-severity="<?= $this->escape($check['severity']) ?>">
                        <th scope="row"><?= $this->escape(Text::_($check['labelKey'])) ?></th>
                        <td>
                            <span class="badge <?= $this->escape($badgeClass) ?>">
                                <?= $this->escape(Text::_($badgeLabel)) ?>
                            </span>
                            <div class="mt-1"><?= $this->escape(Text::_($check['stateKey'])) ?></div>
                        </td>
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

    <?php if ($this->canReviewRetention) : ?>
    <section id="jlms-privacy-retention" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= $this->escape(Text::_('COM_JLMS_RETENTION_TITLE')) ?></h2>
        <div class="card-body">
            <p><?= $this->escape(Text::_('COM_JLMS_RETENTION_PREVIEW_HELP')) ?></p>
            <?php
            $retentionUrl = \Joomla\CMS\Router\Route::_(
                'index.php?option=com_jlms&view=dashboard&layout=diagnostics&privacy_review=1',
                false
            );
            ?>
            <a class="btn btn-outline-primary" href="<?= $this->escape($retentionUrl) ?>">
                <?= $this->escape(Text::_('COM_JLMS_RETENTION_PREVIEW')) ?>
            </a>
            <form method="get" class="mt-3" action="index.php">
                <input type="hidden" name="option" value="com_jlms">
                <input type="hidden" name="view" value="dashboard">
                <input type="hidden" name="layout" value="diagnostics">
                <input type="hidden" name="privacy_review" value="1">
                <label for="jlms-privacy-subject"><?= Text::_('COM_JLMS_RETENTION_SUBJECT') ?></label>
                <div class="input-group">
                    <input type="number" min="1" required name="privacy_subject" id="jlms-privacy-subject"
                           class="form-control" value="<?= $this->privacySubjectId ?: '' ?>">
                    <button class="btn btn-outline-primary" type="submit">
                        <?= Text::_('COM_JLMS_RETENTION_SUBJECT_PREVIEW') ?>
                    </button>
                </div>
            </form>
            <?php if ($this->privacySubjectPreview !== null) : ?>
                <h3 class="h6 mt-3"><?= Text::_('COM_JLMS_RETENTION_SUBJECT_PREVIEW') ?></h3>
                <p><?= Text::_('COM_JLMS_RETENTION_SUBJECT_HELP') ?></p>
                <?php if ($this->privacySubjectPreview['blockers']) : ?>
                    <p class="fw-semibold"><?= Text::_('COM_JLMS_RETENTION_SUBJECT_BLOCKED') ?></p>
                    <ul>
                    <?php foreach ($this->privacySubjectPreview['blockers'] as $key => $count) : ?>
                        <li><?= $this->escape(Text::sprintf($retentionBlockKeys[$key], $count)) ?></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <ul>
                <?php foreach ($this->privacySubjectPreview['effects'] as $key => $count) : ?>
                    <li><?= $this->escape(Text::sprintf($retentionEffectKeys[$key], $count)) ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if ($this->privacyRetentionPreview !== null) : ?>
                <div class="table-responsive mt-3">
                    <table class="table">
                        <thead><tr>
                            <th scope="col"><?= Text::_('COM_JLMS_RETENTION_TITLE') ?></th>
                            <th scope="col"><?= Text::_('COM_JLMS_RETENTION_DAYS') ?></th>
                            <th scope="col"><?= Text::_('COM_JLMS_RETENTION_REVIEW') ?></th>
                            <th scope="col"><?= Text::_('COM_JLMS_RETENTION_PROTECTED') ?></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($this->privacyRetentionPreview as $kind => $row) :
                            $retentionLabel = $this->escape(Text::_($retentionKindKeys[$kind]));
                            $retentionDays = $row['days'] === 0
                                ? Text::_('COM_JLMS_RETENTION_UNSET') : (int) $row['days'];
                            ?>
                            <tr>
                                <th scope="row"><?= $retentionLabel ?></th>
                                <td><?= $retentionDays ?></td>
                                <td><?= $row['review'] === null ? '—' : (int) $row['review'] ?></td>
                                <td><?= $row['protected'] === null ? '—' : (int) $row['protected'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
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

    <?php if ($this->canInspectCertificates) : ?>
        <?php
        $bulkExpanded = $this->certificateBulkPreview !== null || $this->certificateBulkStatus !== null
            || $this->certificateBulkHistoryRequested;
        ?>
    <details id="jlms-certificate-bulk-recovery" class="card mb-3"<?= $bulkExpanded ? ' open' : '' ?>>
        <summary class="card-header h5 mb-0 jlms-diagnostics-summary">
            <span class="icon-chevron-right jlms-diagnostics-chevron" aria-hidden="true"></span>
            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_TITLE')) ?>
        </summary>
        <div class="card-body">
            <p><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_NOTE')) ?></p>
            <?php if ($this->certificateBulkPreview) : ?>
                <?php $preview = $this->certificateBulkPreview; ?>
                <div class="alert alert-warning" role="alert">
                    <?= $this->escape(Text::sprintf('COM_JLMS_CERT_BULK_PREVIEW_COUNT', (int) $preview['count'])) ?>
                    <strong><?= $this->escape(Text::_($preview['mode'] === 'full'
                        ? 'COM_JLMS_CERT_BULK_MODE_FULL' : 'COM_JLMS_CERT_BULK_MODE_SELECTIVE')) ?></strong>
                </div>
                <p><?= $this->escape(Text::sprintf(
                    'COM_JLMS_CERT_BULK_PREVIEW_RANGE',
                    (int) $preview['first'],
                    (int) $preview['last']
                )) ?></p>
                <p><strong><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_REASON')) ?>:</strong>
                    <?= $this->escape((string) $preview['reason']) ?></p>
                <?php if ((int) $preview['count'] === 0) : ?>
                    <p class="alert alert-info"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_EMPTY')) ?></p>
                <?php else : ?>
                    <?php
                    $queueUrl = \Joomla\CMS\Router\Route::_(
                        'index.php?option=com_jlms&task=certificate.queuebulk',
                        false
                    );
                    ?>
                    <form method="post" action="<?= $this->escape($queueUrl) ?>">
                        <input type="hidden" name="preview_token" value="<?= $this->escape($preview['token']) ?>">
                        <input type="hidden" name="confirmation" value="1">
                        <button type="submit" class="btn btn-danger">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_CONFIRM')) ?>
                        </button>
                        <?= \Joomla\CMS\HTML\HTMLHelper::_('form.token') ?>
                    </form>
                <?php endif; ?>
            <?php else : ?>
                <?php
                $previewUrl = \Joomla\CMS\Router\Route::_(
                    'index.php?option=com_jlms&task=certificate.previewbulk',
                    false
                );
                ?>
                <form method="post" action="<?= $this->escape($previewUrl) ?>" class="row g-3">
                    <div class="col-12 col-md-4 d-flex flex-column">
                        <label class="form-label" for="jlms-cert-bulk-mode">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_MODE')) ?>
                        </label>
                        <select class="form-select mt-auto" name="mode" id="jlms-cert-bulk-mode" required>
                            <option value="selective">
                                <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_MODE_SELECTIVE')) ?>
                            </option>
                            <option value="full"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_MODE_FULL')) ?></option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-column">
                        <label class="form-label" for="jlms-cert-bulk-first">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_FIRST_ID')) ?>
                        </label>
                        <input class="form-control mt-auto" type="number" min="1" max="2147483647"
                               value="1" name="first" id="jlms-cert-bulk-first" required>
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-column">
                        <label class="form-label" for="jlms-cert-bulk-last">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_LAST_ID')) ?>
                        </label>
                        <input class="form-control mt-auto" type="number" min="0" max="2147483647"
                               value="0" name="last" id="jlms-cert-bulk-last">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="jlms-cert-bulk-reason">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_REASON')) ?>
                        </label>
                        <input class="form-control" type="text" minlength="8" maxlength="500"
                               name="reason" id="jlms-cert-bulk-reason" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-outline-primary">
                            <?= $this->escape(Text::_('COM_JLMS_CERT_BULK_PREVIEW')) ?>
                        </button>
                    </div>
                    <?= \Joomla\CMS\HTML\HTMLHelper::_('form.token') ?>
                </form>
            <?php endif; ?>

            <?php if ($this->certificateBulkStatus) : ?>
                <?php $job = $this->certificateBulkStatus; ?>
                <div class="alert alert-info mt-3" role="status">
                    <?= $this->escape(Text::sprintf(
                        'COM_JLMS_CERT_BULK_STATUS_LINE',
                        (int) $job['id'],
                        Text::_(
                            $certificateBulkStatusKeys[$job['status']] ?? 'COM_JLMS_CERT_BULK_STATUS_FAILED'
                        ),
                        (int) $job['done'],
                        (int) $job['total']
                    )) ?>
                </div>
            <?php endif; ?>

            <h3 class="h6 mt-4"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_HISTORY')) ?></h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead><tr>
                        <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_JOB')) ?></th>
                        <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_MODE')) ?></th>
                        <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_STATUS')) ?></th>
                        <th scope="col"><?= $this->escape(Text::_('COM_JLMS_CERT_BULK_PROGRESS')) ?></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($this->certificateBulkJobs['items'] ?? [] as $job) : ?>
                        <tr>
                            <?php
                            $jobUrl = \Joomla\CMS\Router\Route::_(
                                'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_job_id='
                                . (int) $job['id'],
                                false
                            );
                            ?>
                            <td><a href="<?= $this->escape($jobUrl) ?>"><?= (int) $job['id'] ?></a></td>
                            <?php
                            $modeKey = $job['mode'] === 'full'
                                ? 'COM_JLMS_CERT_BULK_MODE_FULL'
                                : 'COM_JLMS_CERT_BULK_MODE_SELECTIVE';
                            $statusKey = $certificateBulkStatusKeys[$job['status']]
                                ?? 'COM_JLMS_CERT_BULK_STATUS_FAILED';
                            ?>
                            <td><?= $this->escape(Text::_($modeKey)) ?></td>
                            <td><?= $this->escape(Text::_($statusKey)) ?></td>
                            <td><?= (int) $job['done'] ?> / <?= (int) $job['total'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php
            $bulkOffset = (int) ($this->certificateBulkJobs['offset'] ?? 0);
            $bulkLimit = (int) ($this->certificateBulkJobs['limit'] ?? 20);
            $bulkTotal = (int) ($this->certificateBulkJobs['total'] ?? 0);
            ?>
            <?php if ($bulkOffset > 0) : ?>
                <?php
                $previousUrl = \Joomla\CMS\Router\Route::_(
                    'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_job_offset='
                    . max(0, $bulkOffset - $bulkLimit),
                    false
                );
                ?>
                <a class="btn btn-outline-secondary" href="<?= $this->escape($previousUrl) ?>">
                    <?= $this->escape(Text::_('JPREV')) ?>
                </a>
            <?php endif; ?>
            <?php if ($bulkOffset + $bulkLimit < $bulkTotal) : ?>
                <?php
                $nextUrl = \Joomla\CMS\Router\Route::_(
                    'index.php?option=com_jlms&view=dashboard&layout=diagnostics&cert_job_offset='
                    . ($bulkOffset + $bulkLimit),
                    false
                );
                ?>
                <a class="btn btn-outline-secondary" href="<?= $this->escape($nextUrl) ?>">
                    <?= $this->escape(Text::_('JNEXT')) ?>
                </a>
            <?php endif; ?>
        </div>
    </details>
    <?php endif; ?>

    <?php if ($this->safeOperations) : ?>
    <section id="jlms-admin-safe-operations" class="card mb-3">
        <h2 class="card-header h5 mb-0"><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_TITLE')) ?></h2>
        <div class="card-body">
            <p><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_INTRO')) ?></p>
            <div class="row g-3">
            <?php foreach ($this->safeOperations as $operation) : ?>
                <?php [$titleKey, $stepKeys, $cautionKey] = $safeOperationText[$operation]; ?>
                <section class="col-12 col-xl-6" data-jlms-safe-operation="<?= $this->escape($operation) ?>">
                    <div class="border rounded p-3 h-100">
                        <h3 class="h6"><?= $this->escape(Text::_($titleKey)) ?></h3>
                        <ol class="mb-2">
                        <?php foreach ($stepKeys as $stepKey) : ?>
                            <li><?= $this->escape(Text::_($stepKey)) ?></li>
                        <?php endforeach; ?>
                        </ol>
                        <p class="mb-0">
                            <strong><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_CAUTION')) ?></strong>
                            <?= $this->escape(Text::_($cautionKey)) ?>
                        </p>
                    </div>
                </section>
            <?php endforeach; ?>
            </div>
            <p class="small mt-3 mb-0"><?= $this->escape(Text::_('COM_JLMS_SAFE_OPERATIONS_NOTE')) ?></p>
        </div>
    </section>
    <?php endif; ?>
</section>
