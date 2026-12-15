<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\CMS\Mail\MailTemplate;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Registers editable JD Learn templates in Joomla's native Mail Templates manager.
 * Existing records are never overwritten so administrator edits survive updates.
 */
final class MailTemplateInstaller
{
    // Preserve literal defaults used by installations predating language-key registration.
    private const PREVIOUS_ITALIAN_DEFAULTS = [
        'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_SUBJECT' => 'Aggiornamento del percorso: {COURSE_TITLE}',
        'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_BODY' => 'Ciao {USER_FULLNAME},' . "\n\n"
            . 'Il tuo percorso nel corso {COURSE_TITLE} è stato aggiornato a una nuova versione didattica. '
            . 'Trovi le lezioni attualmente disponibili nella tua area personale.' . "\n\n"
            . '{DASHBOARD_URL}' . "\n\n"
            . '{SITE_NAME}',
        'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_HTMLBODY' => '<p>Ciao {USER_FULLNAME_HTML},</p>'
            . '<p>Il tuo percorso nel corso <strong>{COURSE_TITLE_HTML}</strong> è stato aggiornato '
            . 'a una nuova versione didattica.</p>'
            . '<p>Trovi le lezioni attualmente disponibili nella tua area personale.</p>'
            . '<p><a href="{DASHBOARD_URL}">Apri la tua area personale</a></p><p>{SITE_NAME_HTML}</p>',
    ];

    /** @return array<int, string> IDs created during this invocation. */
    public static function ensureRegistered(): array
    {
        $created = [];

        foreach (self::definitions() as $key => [$subject, $body, $tags, $htmlBody]) {
            if (MailTemplate::getTemplate($key, '*') !== null) {
                continue;
            }

            if (!MailTemplate::createTemplate($key, $subject, $body, $tags, $htmlBody)) {
                throw new \RuntimeException('JD Learn could not register the Joomla mail template: ' . $key);
            }

            $created[] = $key;
        }

        return $created;
    }


    /**
     * Convert only fields still byte-identical to the previous Italian defaults.
     * Localized rows and administrator-edited text, params and attachments remain untouched.
     */
    public static function localizeUntouchedDefaults(DatabaseInterface $db): void
    {
        $catalog = LanguageHelper::parseIniFile(
            JPATH_ADMINISTRATOR . '/components/com_jlms/language/it-IT/com_jlms.ini'
        );
        foreach (self::definitions() as $id => [$subject, $body, $tags, $html]) {
            $query = $db->createQuery()->select(['subject', 'body', 'htmlbody'])
                ->from('#__mail_templates')->where('template_id = :id')
                ->where("language = ''")->bind(':id', $id, ParameterType::STRING);
            $row = $db->setQuery($query)->loadObject();
            if (!$row) {
                continue;
            }
            $changes = (object) ['template_id' => $id, 'language' => ''];
            foreach (['subject' => $subject, 'body' => $body, 'htmlbody' => $html] as $field => $key) {
                if (!isset($catalog[$key])) {
                    throw new \RuntimeException('Missing JD Learn default mail language key: ' . $key);
                }
                $old = str_replace(['\\\\', '\\t', '\\n'], ["\\", "\t", "\n"], $catalog[$key]);
                if (
                    $row->{$field} === $old
                    || (isset(self::PREVIOUS_ITALIAN_DEFAULTS[$key])
                        && $row->{$field} === self::PREVIOUS_ITALIAN_DEFAULTS[$key])
                ) {
                    $changes->{$field} = $key;
                }
            }
            if (count(get_object_vars($changes)) > 2) {
                $db->updateObject('#__mail_templates', $changes, ['template_id', 'language']);
            }
        }
    }

    /** @return array<int, string> Registered JD Learn Mail Template IDs in canonical order. */
    public static function templateIds(): array
    {
        return array_keys(self::definitions());
    }

    /** @return array<int, string> Canonical placeholders registered for this template. */
    public static function tagsFor(string $templateId): array
    {
        $definitions = self::definitions();
        return isset($definitions[$templateId]) ? $definitions[$templateId][2] : [];
    }

    /**
     * Only operational events approved for the 1.0.0 scope are registered here.
     *
     * @return array<string, array{string, string, array<int, string>, string}>
     */
    private static function definitions(): array
    {
        return [

            'com_jlms.enrollment.manager_request' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_MANAGER_REQUEST_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_MANAGER_REQUEST_BODY',
                ['USER_FULLNAME', 'USER_FULLNAME_HTML', 'COURSE_TITLE', 'COURSE_TITLE_HTML',
                    'COURSE_MANAGEMENT_URL', 'SITE_NAME', 'SITE_NAME_HTML'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_MANAGER_REQUEST_HTMLBODY',
            ],

            'com_jlms.course.updated' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_BODY',
                ['USER_FULLNAME', 'USER_FULLNAME_HTML', 'COURSE_TITLE', 'COURSE_TITLE_HTML',
                    'DASHBOARD_URL', 'SITE_NAME', 'SITE_NAME_HTML'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_UPDATED_HTMLBODY',
            ],

            'com_jlms.lesson.available' => [
                'COM_JLMS_MAIL_DEFAULT_LESSON_AVAILABLE_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_LESSON_AVAILABLE_BODY',
                ['USER_FULLNAME', 'USER_FULLNAME_HTML', 'LESSON_TITLE', 'LESSON_TITLE_HTML',
                    'COURSE_TITLE', 'COURSE_TITLE_HTML', 'COURSE_DESCRIPTION', 'COURSE_DURATION',
                        'COURSE_START_DATE', 'LESSON_DESCRIPTION', 'LESSON_URL', 'CONTACT_EMAIL',
                            'DASHBOARD_URL', 'SITE_NAME', 'SITE_NAME_HTML'],
                'COM_JLMS_MAIL_DEFAULT_LESSON_AVAILABLE_HTMLBODY',
            ],

            'com_jlms.teacher.assigned' => [
                'COM_JLMS_MAIL_DEFAULT_TEACHER_ASSIGNED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_TEACHER_ASSIGNED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'TEACHER_NAME', 'COURSE_DESCRIPTION',
                    'COURSE_DURATION', 'COURSE_START_DATE', 'CONTACT_EMAIL', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_TEACHER_ASSIGNED_HTMLBODY',
            ],

            'com_jlms.enrollment.requested' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REQUESTED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REQUESTED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REQUESTED_HTMLBODY',
            ],

            'com_jlms.enrollment.approved' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_APPROVED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_APPROVED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'DASHBOARD_URL', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_APPROVED_HTMLBODY',
            ],

            'com_jlms.enrollment.rejected' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REJECTED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REJECTED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REJECTED_HTMLBODY',
            ],

            'com_jlms.enrollment.confirmed' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CONFIRMED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CONFIRMED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME', 'COURSE_URL', 'ENROLLMENT_DATE'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CONFIRMED_HTMLBODY',
            ],

            'com_jlms.course.expiring' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_EXPIRING_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_EXPIRING_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'COURSE_ENDS_AT', 'COURSE_URL', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_EXPIRING_HTMLBODY',
            ],

            'com_jlms.course.completed' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_COMPLETED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_COMPLETED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME', 'COMPLETION_DATE', 'DASHBOARD_URL'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_COMPLETED_HTMLBODY',
            ],

            'com_jlms.certificate.available' => [
                'COM_JLMS_MAIL_DEFAULT_CERTIFICATE_AVAILABLE_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_CERTIFICATE_AVAILABLE_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME', 'CERTIFICATE_URL'],
                'COM_JLMS_MAIL_DEFAULT_CERTIFICATE_AVAILABLE_HTMLBODY',
            ],

            'com_jlms.enrollment.suspended' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_SUSPENDED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_SUSPENDED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_SUSPENDED_HTMLBODY',
            ],

            'com_jlms.enrollment.reactivated' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REACTIVATED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REACTIVATED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME', 'DASHBOARD_URL'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_REACTIVATED_HTMLBODY',
            ],

            'com_jlms.enrollment.cancelled' => [
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CANCELLED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CANCELLED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_ENROLLMENT_CANCELLED_HTMLBODY',
            ],

            'com_jlms.course.message' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_MESSAGE_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_MESSAGE_BODY',
                ['USER_FULLNAME', 'USER_FULLNAME_HTML', 'COURSE_TITLE', 'COURSE_TITLE_HTML',
                    'MESSAGE_SUBJECT', 'MESSAGE_BODY_TEXT', 'MESSAGE_BODY_HTML', 'SITE_NAME', 'SITE_NAME_HTML'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_MESSAGE_HTMLBODY',
            ],

            'com_jlms.course.published' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_PUBLISHED_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_PUBLISHED_BODY',
                ['USER_FULLNAME', 'COURSE_TITLE', 'COURSE_TITLE_HTML', 'COURSE_DESCRIPTION',
                    'COURSE_DURATION', 'COURSE_START_DATE', 'CONTACT_EMAIL', 'COURSE_IMAGE_HTML',
                        'COURSE_INTRO_TEXT', 'COURSE_INTRO_HTML', 'COURSE_DETAILS_HTML', 'COURSE_LESSONS_TEXT',
                            'COURSE_LESSONS_HTML', 'COURSE_URL', 'SITE_NAME', 'SITE_NAME_HTML',
                                'UNSUBSCRIBE_URL', 'UNSUBSCRIBE_URL_HTML', 'UNSUBSCRIBE_URL_TEXT'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_PUBLISHED_HTMLBODY',
            ],

            'com_jlms.course.consent' => [
                'COM_JLMS_MAIL_DEFAULT_COURSE_CONSENT_SUBJECT',
                'COM_JLMS_MAIL_DEFAULT_COURSE_CONSENT_BODY',
                ['USER_FULLNAME', 'CONFIRM_URL', 'SITE_NAME'],
                'COM_JLMS_MAIL_DEFAULT_COURSE_CONSENT_HTMLBODY',
            ],
        ];
    }
}
