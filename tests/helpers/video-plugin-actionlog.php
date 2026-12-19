<?php

declare(strict_types=1);

use Joomla\CMS\Event\Model\AfterSaveEvent;
use Joomla\CMS\Factory;
use Joomla\Component\Actionlogs\Administrator\Helper\ActionlogsHelper;

// Included by the native Joomla smoke test after its disposable-instance and identity checks.
if (!defined('_JEXEC') || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new RuntimeException('Disposable Joomla site required.');
}
// The native Joomla Plugins save logger copies the installed extension name directly into its audit title.
$videoPluginNames = $db->setQuery(
    $db->createQuery()
        ->select($db->quoteName(['element', 'name']))
        ->from($db->quoteName('#__extensions'))
        ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
        ->where($db->quoteName('folder') . ' = ' . $db->quote('jlmsvideo'))
)->loadAssocList('element', 'name');
$videoProviderLabels = [
    'cloudflarestream' => 'Cloudflare Stream',
    'html5' => 'HTML5',
    'vimeo' => 'Vimeo',
    'youtube' => 'YouTube',
];
foreach ($videoProviderLabels as $element => $label) {
    if (($videoPluginNames[$element] ?? '') !== 'JD Learn - ' . $label) {
        throw new RuntimeException('The installed video plugin audit title is not readable: ' . $element);
    }
}
// Exercise the genuine Joomla audit listener and formatter with an installed extension record.
if ((int) $db->setQuery('SELECT COUNT(*) FROM #__action_logs_users WHERE notify = 1')->loadResult() !== 0) {
    throw new RuntimeException('Plugin audit smoke test needs a disposable Joomla with no log subscribers.');
}
$auditPlugin = $db->setQuery($db->createQuery()
    ->select($db->quoteName(['extension_id', 'name']))
    ->from($db->quoteName('#__extensions'))
    ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
    ->where($db->quoteName('folder') . ' = ' . $db->quote('jlmsvideo'))
    ->where($db->quoteName('element') . ' = ' . $db->quote('vimeo')))->loadObject();
$auditContext = 'com_plugins.plugin';
$auditItemId = (int) $auditPlugin->extension_id;
$auditScope = $db->quoteName('extension') . ' = ' . $db->quote($auditContext)
    . ' AND ' . $db->quoteName('item_id') . ' = ' . $auditItemId;
$originalFactoryLanguage = Factory::$language;
$db->transactionStart();
try {
    $previousAuditId = (int) $db->setQuery('SELECT MAX(id) FROM #__action_logs WHERE ' . $auditScope)->loadResult();
    $app->bootPlugin('joomla', 'actionlog')->onExtensionAfterSave(new AfterSaveEvent('onExtensionAfterSave', [
        'context' => $auditContext,
        'subject' => $auditPlugin,
        'isNew' => false,
        'data' => [],
    ]));
    $logs = $db->setQuery('SELECT * FROM #__action_logs WHERE ' . $auditScope
        . ' AND id > ' . $previousAuditId)->loadObjectList();
    if (count($logs) !== 1) {
        throw new RuntimeException('Joomla must log one provider update for the same installed extension ID.');
    }
    $log = $logs[0];
    $payload = json_decode($log->message, true, 16, JSON_THROW_ON_ERROR);
    $link = (string) ($payload['itemlink'] ?? '');
    parse_str((string) parse_url($link, PHP_URL_QUERY), $linkQuery);
    if (
        (int) $log->user_id !== $userId
        || ($payload['action'] ?? '') !== 'update'
        || ($payload['title'] ?? '') !== 'JD Learn - Vimeo'
        || ($linkQuery['option'] ?? '') !== 'com_plugins'
        || (int) ($linkQuery['extension_id'] ?? 0) !== $auditItemId
        || isset($payload['params'])
    ) {
        throw new RuntimeException('Joomla plugin update audit must retain the actor and link without configuration.');
    }
    $language = $app->getLanguage();
    $language->load('plg_system_actionlogs', JPATH_ADMINISTRATOR, 'en-GB');
    Factory::$language = $language;
    $rendered = ActionlogsHelper::getHumanReadableLogMessage($log, false);
    if (!str_contains($rendered, 'JD Learn - Vimeo') || str_contains($rendered, 'PLG_JLMSVIDEO_VIMEO')) {
        throw new RuntimeException('Native action log formatter must display the installed Vimeo name.');
    }
} finally {
    Factory::$language = $originalFactoryLanguage;
    $db->transactionRollback();
}
