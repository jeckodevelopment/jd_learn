<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\View\Dashboard;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus;
use Jlms\Component\Jlms\Administrator\Application\CourseEditorAccess;
use Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics;
use Jlms\Component\Jlms\Administrator\Application\CourseReferenceDiagnostics;
use Joomla\Database\DatabaseInterface;
use Jlms\Contracts\Security\CloudflareCredentialStore;
use Jlms\Component\Jlms\Administrator\Infrastructure\OperationsHealth;
use Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage;

final class HtmlView extends BaseHtmlView
{
    public array $providers = [];
    public bool $canViewProviders = false;
    public bool $canManageCloudflareCredential = false;
    public bool $cloudflareCredentialAvailable = false;
    public bool $cloudflareCredentialUsesEnvironment = false;
    public bool $cloudflareCredentialHasAccount = false;
    public bool $cloudflareCredentialStored = false;
    public array $mailScheduler = [];
    public array $schedulerHealth = [];
    /** Permission-scoped aggregate counts only, never raw queue rows. */
    public array $operationsQueues = [];
    public array $operationsStorage = [];
    public bool $canManageScheduler = false;
    public array $shortcutGroups = [];
    /** Read-only guidance, never actions. Items are shown only with the matching ACL. */
    public array $safeOperations = [];
    /** Non-mutating, local-only configuration checks visible to component managers. */
    public array $configurationDiagnostics = [];
    public bool $canInspectCertificates = false;
    public bool $canReviewRetention = false;
    public ?array $privacyRetentionPreview = null;
    public ?array $privacySubjectPreview = null;
    public int $privacySubjectId = 0;
    public ?array $certificateIntegrity = null;
    public array $certificateBulkJobs = [];
    public ?array $certificateBulkPreview = null;
    public ?array $certificateBulkStatus = null;
    public bool $certificateBulkHistoryRequested = false;

    public function display($tpl = null)
    {
        $actor = CourseEditorAccess::fresh(Factory::getApplication()->getIdentity());
        $isDiagnostics = $this->getLayout() === 'diagnostics';
        ToolbarHelper::title(
            $isDiagnostics ? Text::_('COM_JLMS_DASHBOARD_DIAGNOSTICS') : 'JD Learn',
            $isDiagnostics ? 'stethoscope' : 'graduation-cap'
        );
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.admin-dashboard');
        // Each section is rendered only when the current actor can access a shortcut.
        $this->shortcutGroups = [];
        $addShortcut = function (string $group, string $key, string $icon, string $url): void {
            $this->shortcutGroups[$group][] = [
                'key' => $key,
                'icon' => $icon,
                'url' => \Joomla\CMS\Router\Route::_($url),
            ];
        };
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_DIDACTICS',
                'COM_JLMS_COURSES',
                'icon-book',
                'index.php?option=com_jlms&view=courses'
            );
            if ($actor->authorise('jlms.pathways.manage', 'com_jlms')) {
                $addShortcut(
                    'COM_JLMS_DASHBOARD_GROUP_DIDACTICS',
                    'COM_JLMS_PATHWAYS',
                    'icon-map-signs',
                    'index.php?option=com_jlms&view=pathways'
                );
            }
        }
        if (
            $actor->authorise('core.manage', 'com_categories')
            && $actor->authorise('core.manage', 'com_jlms.course')
        ) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_DIDACTICS',
                'COM_JLMS_COURSE_CATEGORIES',
                'icon-folder',
                'index.php?option=com_categories&view=categories&extension=com_jlms.course'
            );
        }
        if (
            $actor->authorise('jlms.pathways.manage', 'com_jlms')
            && $actor->authorise('core.manage', 'com_categories')
            && $actor->authorise('core.manage', 'com_jlms.pathway')
        ) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_DIDACTICS',
                'COM_JLMS_PATHWAY_CATEGORIES',
                'icon-folder',
                'index.php?option=com_categories&view=categories&extension=com_jlms.pathway'
            );
        }
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_PEOPLE',
                'COM_JLMS_TEACHERS',
                'icon-users',
                'index.php?option=com_jlms&view=teachers'
            );
            if ($actor->authorise('jlms.quiz.manage', 'com_jlms')) {
                $addShortcut(
                    'COM_JLMS_DASHBOARD_GROUP_PEOPLE',
                    'COM_JLMS_QUESTION_BANK',
                    'icon-question-circle',
                    'index.php?option=com_jlms&view=questionbank'
                );
            }
            if ($actor->authorise('jlms.certificates.manage', 'com_jlms')) {
                $addShortcut(
                    'COM_JLMS_DASHBOARD_GROUP_PEOPLE',
                    'COM_JLMS_CERTIFICATES',
                    'fas fa-certificate',
                    'index.php?option=com_jlms&view=certificates'
                );
            }
            if ($actor->authorise('jlms.audit.view', 'com_jlms')) {
                $addShortcut(
                    'COM_JLMS_DASHBOARD_GROUP_COMMUNICATION',
                    'COM_JLMS_MAIL_QUEUE',
                    'icon-envelope',
                    'index.php?option=com_jlms&view=mailqueue'
                );
            }
        }
        if ($actor->authorise('core.manage', 'com_mails') && $actor->authorise('core.edit', 'com_mails')) {
            // Use com_mails' native extension filter; it remains editable in Joomla.
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_COMMUNICATION',
                'COM_JLMS_MAIL_TEMPLATES',
                'fas fa-envelope',
                ('index.php?option=com_mails&view=templates&filter[extension]=com_jlms&' .
                    'filter[search]=&filter[language]=&limitstart=0')
            );
        }
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_COMMUNICATION',
                'COM_JLMS_DASHBOARD_MAIL_VARIABLES',
                'icon-info-circle',
                'index.php?option=com_jlms&view=mailvariables'
            );
        }
        // com_fields authorises access against the component from the native field context.
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_CONFIGURATION',
                'COM_JLMS_CUSTOM_FIELDS',
                'icon-list',
                'index.php?option=com_fields&view=fields&context=com_jlms.course'
            );
        }
        if ($actor->authorise('core.manage', 'com_plugins')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_CONFIGURATION',
                'COM_JLMS_VIDEO_PLUGINS',
                'icon-plug',
                'index.php?option=com_plugins&view=plugins&filter[folder]=jlmsvideo'
                    . '&filter[search]=&filter[enabled]=&filter[access]=&filter[element]=&limitstart=0'
            );
        }
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_CONFIGURATION',
                'COM_JLMS_DASHBOARD_CATEGORY_DEPENDENCIES',
                'icon-folder',
                'index.php?option=com_jlms&view=categoryreassignment'
            );
        }
        if (
            !$isDiagnostics && ($actor->authorise('core.options', 'com_jlms')
                || $actor->authorise('core.admin', 'com_jlms'))
        ) {
            ToolbarHelper::preferences('com_jlms');
        }
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        // A non-manager must not inspect plugin readiness or invoke provider
        // registration hooks simply by opening the administrative dashboard.
        $this->canViewProviders = $actor->authorise('core.manage', 'com_jlms');
        if ($this->canViewProviders) {
        // Diagnostic reads local metadata only: arbitrary video plugin hooks
        // must never run merely to inspect configuration.
            $extensions = $db->getQuery(true)
            ->select($db->quoteName(['element', 'name', 'enabled', 'params']))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
            ->where($db->quoteName('folder') . ' = ' . $db->quote('jlmsvideo'))
            ->where($db->quoteName('client_id') . ' = 0');
            $extensionMap = $db->setQuery($extensions)->loadObjectList('element');
            if (isset($extensionMap['cloudflarestream'])) {
                $rawStreamParams = $extensionMap['cloudflarestream']->params ?? '{}';
                $streamParams = is_string($rawStreamParams) ? json_decode($rawStreamParams, true, 32) : null;
                $streamParams = is_array($streamParams) && ($streamParams === [] || !array_is_list($streamParams))
                    ? $streamParams : [];
                $account = is_string($streamParams['account_id'] ?? null) ? $streamParams['account_id'] : '';
                $store = new CloudflareCredentialStore($db, (string) Factory::getConfig()->get('secret', ''));
                $this->canManageCloudflareCredential = $isDiagnostics && $actor->authorise('core.admin');
                $this->cloudflareCredentialAvailable = $store->available();
                $this->cloudflareCredentialHasAccount = CloudflareCredentialStore::validAccount($account);
                $this->cloudflareCredentialUsesEnvironment = ($streamParams['api_token_ref'] ?? '') !== '';
                try {
                    $this->cloudflareCredentialStored = $store->has($account);
                } catch (\Throwable) {
                    $this->cloudflareCredentialAvailable = false;
                }
            }
            $componentVideoParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
            $this->providers = DashboardProviderStatus::inspectLocal($extensionMap, [
            'video_storage_root' => $componentVideoParams->get('video_storage_root', ''),
            'video_delivery_mode' => $componentVideoParams->get('video_delivery_mode', 'disabled'),
            ], $this->cloudflareCredentialAvailable && $this->cloudflareCredentialStored);
        }
        $this->canManageScheduler = $actor->authorise('core.manage', 'com_scheduler');
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $this->mailScheduler = \Jlms\Component\Jlms\Administrator\Infrastructure\MailSchedulerSetup::status($db);
            $this->schedulerHealth = \Jlms\Component\Jlms\Administrator\Infrastructure\SchedulerHealth::inspect($db);
        }
        // A local-only diagnostic view: no external probes and no credentials in output.
        $this->configurationDiagnostics = $actor->authorise('core.manage', 'com_jlms')
            ? \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::summarize($this
                ->schedulerHealth, $this->providers)
            : [];
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $this->configurationDiagnostics[] = ConfigurationDiagnostics::courseReferences(
                CourseReferenceDiagnostics::hasInvalid($db)
            );
            $storageRoot = (string) \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
                ->get('material_storage_root', '');
            $this->configurationDiagnostics[] =
            \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::storage(
                $storageRoot,
                JPATH_ROOT,
                defined('JPATH_PUBLIC') ? JPATH_PUBLIC : JPATH_ROOT,
                is_string($_SERVER['DOCUMENT_ROOT'] ?? null) ? $_SERVER['DOCUMENT_ROOT'] : ''
            );
            // Report only fixed diagnostic keys and severity, never raw config values.
            $componentParams = \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms');
            $settingNames = [
                'material_scan_required', 'material_clamd_socket', 'video_delivery_mode',
                'certificate_enabled', 'catalog_page_size', 'catalog_default_order',
                'catalog_show_filters', 'catalog_show_order', 'catalog_show_category',
                'catalog_show_cover', 'catalog_show_summary',
                'mail_manager_request_enabled', 'mail_course_update_enabled', 'mail_lesson_release_enabled',
                'mail_teacher_assignment_enabled', 'mail_approval_enabled', 'mail_rejection_enabled',
                'mail_request_enabled', 'mail_enrollment_enabled', 'mail_completion_enabled',
                'mail_suspension_enabled', 'mail_cancellation_enabled', 'mail_reactivation_enabled',
                'mail_certificate_enabled', 'mail_communication_enabled', 'mail_expiry_enabled',
            ];
            $settings = [];
            foreach ($settingNames as $name) {
                $settings[$name] = $componentParams->get($name);
            }
            array_push(
                $this->configurationDiagnostics,
                ...ConfigurationDiagnostics::operationalSettings($settings)
            );
            $siteLanguage = \Joomla\CMS\Component\ComponentHelper::getParams('com_languages')->get(
                'site',
                \Joomla\CMS\Factory::getConfig()->get('language', 'en-GB')
            );
            $languageAvailable = \Joomla\CMS\Language\LanguageHelper::isValidTag($siteLanguage)
                && \Joomla\CMS\Language\LanguageHelper::exists($siteLanguage, JPATH_SITE);
            array_push(
                $this->configurationDiagnostics,
                ...ConfigurationDiagnostics::siteSettings(
                    $languageAvailable,
                    (string) \Joomla\CMS\Factory::getConfig()->get('mailfrom', '')
                )
            );
            if (isset($extensionMap['cloudflarestream'])) {
                array_push(
                    $this->configurationDiagnostics,
                    ...ConfigurationDiagnostics::cloudflareStream(
                        $streamParams,
                        (int) ($extensionMap['cloudflarestream']->enabled ?? 0) === 1,
                        $this->cloudflareCredentialAvailable && $this->cloudflareCredentialStored
                    )
                );
            }
            array_push(
                $this->configurationDiagnostics,
                ...\Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::localVideoPrerequisites(
                    (string) $componentParams->get('video_delivery_mode', 'disabled'),
                    (string) $componentParams->get('video_storage_root', ''),
                    (string) $componentParams->get('video_ffprobe_path', ''),
                    JPATH_ROOT,
                    defined('JPATH_PUBLIC') ? JPATH_PUBLIC : JPATH_ROOT,
                    is_string($_SERVER['DOCUMENT_ROOT'] ?? null) ? $_SERVER['DOCUMENT_ROOT'] : ''
                )
            );
        }
        if ($actor->authorise('core.manage', 'com_jlms')) {
            // Query only keys needed to establish canonical default-template readiness.
            // Never read or render subjects, message bodies, params or recipients.
            $requiredTemplates = \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateInstaller::templateIds();
            $mailTemplateQuery = $db->getQuery(true)
                ->select($db->quoteName(['template_id', 'language']))
                ->from($db->quoteName('#__mail_templates'))
                ->whereIn($db->quoteName('template_id'), $requiredTemplates, \Joomla\Database\ParameterType::STRING);
            $installedTemplates = array_map(
                static fn (object $row): array => ['template_id' => (string) $row->template_id, 'language'
                    => (string) $row->language],
                $db->setQuery($mailTemplateQuery)->loadObjectList()
            );
            $this->configurationDiagnostics[] =
            \Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::mailTemplates(
                $requiredTemplates,
                $installedTemplates
            );
        }
        if ($actor->authorise('core.manage', 'com_jlms')) {
            // Bounded metadata-only reads: no learner records, names, email
            // addresses or raw settings are ever rendered or logged.
            $courseOptionsQuery = $db->getQuery(true)
                ->select($db->quoteName('params_json'))
                ->from($db->quoteName('#__jlms_courses'))
                ->order($db->quoteName('id') . ' ASC');
            $courseOptions = $db->setQuery($courseOptionsQuery, 0, 501)->loadColumn();

            $menuOptionsQuery = $db->getQuery(true)
                ->select($db->quoteName(['link', 'params']))
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('client_id') . ' = 0')
                // Only catalogue/category entries are consumed by inheritance().
                // Other component menus must not exhaust the bounded diagnostic scan.
                ->where('(' . $db->quoteName('link') . ' = ' . $db->quote('index.php?option=com_jlms&view=courses')
                    . ' OR ' . $db->quoteName('link') . ' LIKE ' . $db
                        ->quote('index.php?option=com_jlms&view=courses&%')
                    . ' OR ' . $db->quoteName('link') . ' = ' . $db->quote('index.php?option=com_jlms&view=category')
                    . ' OR ' . $db->quoteName('link') . ' LIKE ' . $db
                        ->quote('index.php?option=com_jlms&view=category&%') . ')')
                ->order($db->quoteName('id') . ' ASC');
            $menuOptions = array_map(
                static fn (object $item): array => ['link' => (string) $item->link, 'params' => (string) $item->params],
                $db->setQuery($menuOptionsQuery, 0, 501)->loadObjectList()
            );
            $coursesComplete = count($courseOptions) <= 500;
            $menusComplete = count($menuOptions) <= 500;
            array_push(
                $this->configurationDiagnostics,
                ...\Jlms\Component\Jlms\Administrator\Application\ConfigurationDiagnostics::inheritance(
                    array_slice($courseOptions, 0, 500),
                    array_slice($menuOptions, 0, 500),
                    $coursesComplete,
                    $menusComplete
                )
            );
        }
        // Visibility is based on current ACL rather than the presence of a dashboard shortcut.
        // No diagnostic here triggers sending, deleting, regenerating or mutating data.
        $this->safeOperations = [];
        if ($actor->authorise('core.manage', 'com_jlms')) {
            $this->safeOperations[] = 'STORAGE';
            if ($actor->authorise('jlms.audit.view', 'com_jlms')) {
                $this->safeOperations[] = 'MAIL';
            }
            if ($actor->authorise('jlms.certificates.manage', 'com_jlms')) {
                $this->safeOperations[] = 'CERTIFICATES';
            }
            $this->safeOperations[] = 'COURSE';
        }
        if ($actor->authorise('core.manage', 'com_scheduler')) {
            $this->safeOperations[] = 'SCHEDULER';
        }
        // Keep the approved navigation layout; diagnostics remain available on a separate read-only page.
        if ($this->canViewProviders || $this->canManageScheduler) {
            $addShortcut(
                'COM_JLMS_DASHBOARD_GROUP_CONFIGURATION',
                'COM_JLMS_DASHBOARD_DIAGNOSTICS',
                'fas fa-stethoscope',
                'index.php?option=com_jlms&view=dashboard&layout=diagnostics'
            );
        }
        if ($isDiagnostics) {
            $this->canReviewRetention = $actor->authorise('core.manage', 'com_jlms')
                && $actor->authorise('core.admin', 'com_jlms')
                && $actor->authorise('jlms.audit.view', 'com_jlms');
            if ($this->canReviewRetention && Factory::getApplication()->getInput()->getInt('privacy_review') === 1) {
                Factory::getApplication()->setHeader('Cache-Control', 'private, no-store', true);
                $privacyPreview = new \Jlms\Component\Jlms\Administrator\Application\PrivacyRetentionPreview($db);
                $this->privacyRetentionPreview = $privacyPreview->preview(
                    $actor,
                    \Joomla\CMS\Component\ComponentHelper::getParams('com_jlms')
                );
                $this->privacySubjectId = Factory::getApplication()->getInput()->getUInt('privacy_subject', 0);
                if ($this->privacySubjectId > 0) {
                    $this->privacySubjectPreview = $privacyPreview->subject($actor, $this->privacySubjectId);
                }
            }
            $this->canInspectCertificates = $actor->authorise('core.manage', 'com_jlms')
                && $actor->authorise('jlms.certificates.manage', 'com_jlms');
            $operationHealth = new OperationsHealth($db);
            $storage = new ProtectedMaterialStorage(static fn () => ComponentHelper::getParams('com_jlms'));
            $this->operationsStorage['materials'] = $storage->diagnosticState();
            if ($actor->authorise('jlms.audit.view', 'com_jlms')) {
                $this->operationsQueues['mail'] = $operationHealth->mail();
            }
            if ($this->canInspectCertificates) {
                $this->operationsQueues['certificates'] = $operationHealth->certificates();
                $this->operationsStorage['certificates'] = $storage->diagnosticState(true);
            }
            if (
                $this->canInspectCertificates
                && Factory::getApplication()->getInput()->getInt('cert_integrity') === 1
            ) {
                Factory::getApplication()->setHeader('Cache-Control', 'private, no-store', true);
                $this->certificateIntegrity = Factory::getApplication()->bootComponent('com_jlms')
                    ->getCertificateService()->adminIntegrity(
                        $actor,
                        Factory::getApplication()->getInput()->getUInt('cert_offset', 0)
                    );
            }
            if ($this->canInspectCertificates) {
                $certificateService = Factory::getApplication()->bootComponent('com_jlms')->getCertificateService();
                $this->certificateBulkHistoryRequested = Factory::getApplication()->getInput()
                    ->exists('cert_job_offset');
                $this->certificateBulkJobs = $certificateService->adminBulkJobs(
                    $actor,
                    20,
                    Factory::getApplication()->getInput()->getUInt('cert_job_offset', 0)
                );
                $previewToken = Factory::getApplication()->getInput()->getString('cert_bulk_preview', '');
                if (preg_match('/\\A[a-f0-9]{32}\\z/D', $previewToken) === 1) {
                    $preview = Factory::getApplication()->getSession()->get('jlms.cert.bulk.' . $previewToken);
                    if (is_array($preview) && (int) ($preview['created'] ?? 0) >= time() - 900) {
                        $this->certificateBulkPreview = $preview + ['token' => $previewToken];
                    }
                }
                $jobId = Factory::getApplication()->getInput()->getUInt('cert_job_id', 0);
                if ($jobId > 0) {
                    $this->certificateBulkStatus = $certificateService->adminBulkStatus($actor, $jobId);
                }
            }
            if (!$this->canViewProviders && !$this->canManageScheduler && !$this->canInspectCertificates) {
                throw new \RuntimeException('JERROR_ALERTNOAUTHOR', 403);
            }
            $this->getDocument()->getToolbar()
                ->linkButton('back-to-dashboard', 'COM_JLMS_DASHBOARD_BACK')
                ->icon('icon-arrow-left')
                ->url(Route::link('administrator', 'index.php?option=com_jlms&view=dashboard'));
            if ($this->canManageScheduler && $this->schedulerHealth) {
                ToolbarHelper::link(
                    'index.php?option=com_scheduler&view=tasks',
                    'COM_JLMS_MAIL_SCHEDULER_CONFIGURE',
                    'clock'
                );
            }
        }

        $create = [
            'COM_JLMS_COURSES' => [
                $actor->authorise('core.manage', 'com_jlms')
                    && CourseEditorAccess::canCreate($db, $actor),
                'index.php?option=com_jlms&task=course.add'
            ],
            'COM_JLMS_PATHWAYS' => [
                $actor->authorise('core.create', 'com_jlms'), 'index.php?option=com_jlms&task=pathway.add'
            ],
            'COM_JLMS_COURSE_CATEGORIES' => [
                $actor->authorise('core.create', 'com_jlms.course'),
                'index.php?option=com_categories&task=category.add&extension=com_jlms.course'
            ],
            'COM_JLMS_PATHWAY_CATEGORIES' => [
                $actor->authorise('core.create', 'com_jlms.pathway'),
                'index.php?option=com_categories&task=category.add&extension=com_jlms.pathway'
            ],
            'COM_JLMS_TEACHERS' => [
                $actor->authorise('core.create', 'com_jlms')
                    && $actor->authorise('jlms.teachers.manage', 'com_jlms'),
                'index.php?option=com_jlms&task=teacher.add'
            ],
            'COM_JLMS_QUESTION_BANK' => [
                $actor->authorise('jlms.quiz.manage', 'com_jlms'),
                'index.php?option=com_jlms&view=question'
            ],
            'COM_JLMS_CUSTOM_FIELDS' => [
                $actor->authorise('core.create', 'com_jlms'),
                'index.php?option=com_fields&task=field.add&context=com_jlms.course'
            ],
        ];
        $providerStates = [];
        foreach ($this->providers as $provider) {
            // Disabled or absent optional providers are not failures.
            $providerStates[] = match ($provider['stateKey']) {
                'COM_JLMS_READY' => 'success',
                'COM_JLMS_PROVIDER_UNAVAILABLE' => 'danger',
                'COM_JLMS_NOT_CONFIGURED', 'COM_JLMS_PROVIDER_UNVERIFIED' => 'warning',
                default => '',
            };
        }
        $schedulerStates = [];
        foreach ($this->schedulerHealth as $task) {
            $schedulerStates[] = self::schedulerStatus($task);
        }
        $configurationStates = [];
        foreach ($this->configurationDiagnostics as $check) {
            $configurationStates[] = match ($check['severity']) {
                'error' => 'danger',
                'warning' => 'warning',
                'ok' => 'success',
                default => 'warning',
            };
        }
        $states = [
            'COM_JLMS_VIDEO_PLUGINS' => self::worstStatus($providerStates),
            'COM_JLMS_MAIL_QUEUE' => $this->mailScheduler ? self::schedulerStatus($this->mailScheduler) : '',
            'COM_JLMS_DASHBOARD_DIAGNOSTICS' => self::worstStatus([
                ...$providerStates, ...$schedulerStates, ...$configurationStates,
            ]),
        ];
        foreach ($this->shortcutGroups as &$shortcuts) {
            foreach ($shortcuts as &$shortcut) {
                $key = $shortcut['key'];
                if (isset($create[$key]) && $create[$key][0]) {
                    $shortcut['linkadd'] = Route::_($create[$key][1]);
                }
                $shortcut['status'] = $states[$key] ?? '';
            }
            unset($shortcut);
        }
        unset($shortcuts);

        ToolbarHelper::help('dashboard', true);
        parent::display($tpl);
    }

    private static function schedulerStatus(array $task): string
    {
        if (!empty($task['duplicates'])) {
            return 'danger';
        }

        return match ($task['state'] ?? 'unknown') {
            'missing', 'invalid_rules', 'duplicates', 'failed' => 'danger',
            'operational' => 'success',
            default => 'warning',
        };
    }

    private static function worstStatus(array $states): string
    {
        foreach (['danger', 'warning', 'success'] as $status) {
            if (in_array($status, $states, true)) {
                return $status;
            }
        }

        return '';
    }
}
