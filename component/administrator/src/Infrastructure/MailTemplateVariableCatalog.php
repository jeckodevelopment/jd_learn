<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/**
 * Read-only canonical mail placeholder catalog.
 *
 * This describes tags actually registered by JD Learn; approved future tags
 * must not appear here until their event producer supplies them.
 */
final class MailTemplateVariableCatalog
{
    private const DEFINITIONS = [

        'USER_FULLNAME' => ['text', 'COM_JLMS_MAIL_TOKEN_USER_FULLNAME_DESC'],

        'USER_FULLNAME_HTML' => ['html-escaped', 'COM_JLMS_MAIL_TOKEN_USER_FULLNAME_HTML_DESC'],

        'LESSON_TITLE' => ['text', 'COM_JLMS_MAIL_TOKEN_LESSON_TITLE_DESC'],

        'LESSON_TITLE_HTML' => ['html-escaped', 'COM_JLMS_MAIL_TOKEN_LESSON_TITLE_HTML_DESC'],

        'COURSE_TITLE' => ['text', 'COM_JLMS_MAIL_TOKEN_COURSE_TITLE_DESC'],

        'COURSE_TITLE_HTML' => ['html-escaped', 'COM_JLMS_MAIL_TOKEN_COURSE_TITLE_HTML_DESC'],

        'COURSE_DESCRIPTION' => ['text', 'COM_JLMS_MAIL_TOKEN_COURSE_DESCRIPTION_DESC'],

        'COURSE_DURATION' => ['text', 'COM_JLMS_MAIL_TOKEN_COURSE_DURATION_DESC'],

        'COURSE_START_DATE' => ['date', 'COM_JLMS_MAIL_TOKEN_COURSE_START_DATE_DESC'],

        'LESSON_DESCRIPTION' => ['text', 'COM_JLMS_MAIL_TOKEN_LESSON_DESCRIPTION_DESC'],

        'LESSON_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_LESSON_URL_DESC'],

        'TEACHER_NAME' => ['text', 'COM_JLMS_MAIL_TOKEN_TEACHER_NAME_DESC'],

        'CONTACT_EMAIL' => ['text', 'COM_JLMS_MAIL_TOKEN_CONTACT_EMAIL_DESC'],

        'SITE_NAME' => ['text', 'COM_JLMS_MAIL_TOKEN_SITE_NAME_DESC'],

        'SITE_NAME_HTML' => ['html-escaped', 'COM_JLMS_MAIL_TOKEN_SITE_NAME_HTML_DESC'],

        'COURSE_MANAGEMENT_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_COURSE_MANAGEMENT_URL_DESC'],

        'DASHBOARD_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_DASHBOARD_URL_DESC'],

        'COURSE_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_COURSE_URL_DESC'],

        'ENROLLMENT_DATE' => ['date', 'COM_JLMS_MAIL_TOKEN_ENROLLMENT_DATE_DESC'],

        'COMPLETION_DATE' => ['date', 'COM_JLMS_MAIL_TOKEN_COMPLETION_DATE_DESC'],

        'COURSE_ENDS_AT' => ['date', 'COM_JLMS_MAIL_TOKEN_COURSE_ENDS_AT_DESC'],

        'CERTIFICATE_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_CERTIFICATE_URL_DESC'],

        'MESSAGE_SUBJECT' => ['text', 'COM_JLMS_MAIL_TOKEN_MESSAGE_SUBJECT_DESC'],

        'MESSAGE_BODY_TEXT' => ['text', 'COM_JLMS_MAIL_TOKEN_MESSAGE_BODY_TEXT_DESC'],

        'MESSAGE_BODY_HTML' => ['html-fragment', 'COM_JLMS_MAIL_TOKEN_MESSAGE_BODY_HTML_DESC'],

        'COURSE_IMAGE_HTML' => ['html-fragment', 'COM_JLMS_MAIL_TOKEN_COURSE_IMAGE_HTML_DESC'],

        'COURSE_INTRO_TEXT' => ['text', 'COM_JLMS_MAIL_TOKEN_COURSE_INTRO_TEXT_DESC'],

        'COURSE_INTRO_HTML' => ['html-fragment', 'COM_JLMS_MAIL_TOKEN_COURSE_INTRO_HTML_DESC'],

        'COURSE_DETAILS_HTML' => ['html-fragment', 'COM_JLMS_MAIL_TOKEN_COURSE_DETAILS_HTML_DESC'],

        'COURSE_LESSONS_TEXT' => ['text', 'COM_JLMS_MAIL_TOKEN_COURSE_LESSONS_TEXT_DESC'],

        'COURSE_LESSONS_HTML' => ['html-fragment', 'COM_JLMS_MAIL_TOKEN_COURSE_LESSONS_HTML_DESC'],

        'UNSUBSCRIBE_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_UNSUBSCRIBE_URL_DESC'],

        'UNSUBSCRIBE_URL_HTML' => ['html-escaped-url', 'COM_JLMS_MAIL_TOKEN_UNSUBSCRIBE_URL_HTML_DESC'],

        'UNSUBSCRIBE_URL_TEXT' => ['url', 'COM_JLMS_MAIL_TOKEN_UNSUBSCRIBE_URL_TEXT_DESC'],

        'CONFIRM_URL' => ['url', 'COM_JLMS_MAIL_TOKEN_CONFIRM_URL_DESC'],
    ];

    /**
     * Joomla MailTemplate::addUnsafeTags() marks raw values to be escaped
     * during HTML rendering. Never mark already HTML-escaped values or
     * sanitized HTML fragments, otherwise Joomla would double-escape them.
     *
     * @return list<string>
     */
    public static function tagsRequiringHtmlEscape(string $templateId): array
    {
        $result = [];
        foreach (self::forTemplate($templateId) as $name => $entry) {
            if (in_array($entry['type'], ['text', 'date', 'url'], true)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /** @return array<string, array{type: string, description: string}> */
    public static function forTemplate(string $templateId): array
    {
        $result = [];
        foreach (MailTemplateInstaller::tagsFor($templateId) as $tag) {
            if (!isset(self::DEFINITIONS[$tag])) {
                throw new \LogicException('Undocumented JD Learn mail token: ' . $tag);
            }
            [$type, $descriptionKey] = self::DEFINITIONS[$tag];
            $result[$tag] = ['type' => $type, 'description' => $descriptionKey];
        }
        return $result;
    }
}
