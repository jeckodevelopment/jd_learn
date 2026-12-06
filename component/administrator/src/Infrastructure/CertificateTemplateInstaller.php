<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Language\LanguageHelper;

/** Installs a safe starter template without overwriting an administrator's templates. */
final class CertificateTemplateInstaller
{
    public static function ensureDefault(DatabaseInterface $db): void
    {
        $query = $db->createQuery()->select('COUNT(*)')->from('#__jlms_certificate_templates')->where('state = 1');
        if ((int) $db->setQuery($query)->loadResult() > 0) {
            return;
        }

        $catalog = LanguageHelper::parseIniFile(
            JPATH_ADMINISTRATOR . '/components/com_jlms/language/it-IT/com_jlms.ini'
        );
        $definition = ['schema' => 1, 'title' => $catalog['COM_JLMS_CERT_PDF_DEFAULT_HEADING'],
            'subtitle' => $catalog['COM_JLMS_CERT_PDF_DEFAULT_SUBHEADING'], 'locale' => 'it-IT'];
        $json = json_encode($definition, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $now = gmdate('Y-m-d H:i:s');
        $record = (object) ['title' => $catalog['COM_JLMS_CERT_PDF_STANDARD_TEMPLATE'], 'version_no' => 1,
            'template_json' => $json, 'background_asset_id' => null, 'hash' => hash('sha256', $json),
            'state' => 1, 'created_by' => null, 'created_at' => $now, 'modified_by' => null, 'modified_at' => $now];
        $db->insertObject('#__jlms_certificate_templates', $record, 'id');
    }
}
