<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Language;
use Joomla\CMS\Language\LanguageFactoryInterface;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Mail\MailTemplate;
use Joomla\Database\DatabaseInterface;

/**
 * Load Joomla's component catalog for each recipient language, including when
 * a Scheduler batch alternates languages. Joomla still selects and sends its
 * native editable Mail Templates.
 */
final class MailTemplateLanguageFactory implements LanguageFactoryInterface
{
    public function __construct(private readonly LanguageFactoryInterface $native)
    {
    }

    public static function locale(string $language): string
    {
        if (LanguageHelper::isValidTag($language)) {
            return $language;
        }
        // A Scheduler or administrator locale is not the site's configured fallback.
        $fallback = ComponentHelper::getParams('com_languages')->get(
            'site',
            Factory::getConfig()->get('language', 'en-GB')
        );
        return LanguageHelper::isValidTag($fallback) && LanguageHelper::exists($fallback, JPATH_SITE)
            ? $fallback : 'en-GB';
    }

    private static function loadCatalog(Language $language): void
    {
        $tag = $language->getTag();
        if (
            !$language->load('com_jlms', JPATH_ADMINISTRATOR, $tag, true)
            && !$language->load('com_jlms', JPATH_ADMINISTRATOR . '/components/com_jlms', $tag, true)
        ) {
            // The native language loader loads the default English catalog as a fallback.
            $language->load('com_jlms', JPATH_ADMINISTRATOR, 'en-GB');
        }
    }

    public function createLanguage($lang, $debug = false): Language
    {
        $tag = LanguageHelper::isValidTag($lang) ? $lang : 'en-GB';
        if (LanguageHelper::getMetadata($tag) !== null) {
            $language = $this->native->createLanguage($tag, $debug);
        } else {
            // JD Learn can ship a component catalog without a Joomla language pack.
            // Joomla's mail helper also calls getTag(), which assumes pack metadata.
            $language = new class ($tag, $debug) extends Language {
                public function getTag(): string
                {
                    return $this->metadata['tag'] ?? $this->lang;
                }
            };
        }
        self::loadCatalog($language);
        return $language;
    }

    private static function factory(): self
    {
        return new self(Factory::getContainer()->get(LanguageFactoryInterface::class));
    }

    public static function text(string $value, string $locale): string
    {
        return self::factory()->createLanguage(self::locale($locale), false)->_($value);
    }

    /** @return array{subject:string,body:string,htmlbody:string} */
    public static function parts(object $template, string $locale): array
    {
        $language = self::factory()->createLanguage(self::locale($locale), false);
        $parts = [];
        foreach (['subject', 'body', 'htmlbody'] as $field) {
            $value = (string) $template->{$field};
            if (str_starts_with($value, 'COM_JLMS_MAIL_DEFAULT_') && !$language->hasKey($value)) {
                throw new \RuntimeException('COM_JLMS_COMMUNICATION_TEMPLATE_INVALID');
            }
            $parts[$field] = $language->_($value);
        }
        return $parts;
    }

    public static function mail(string $templateId, string $locale): MailTemplate
    {
        $locale = self::locale($locale);
        $current = Factory::getApplication()->getLanguage();
        if ($current->getTag() === $locale) {
            self::loadCatalog($current);
        }
        return new MailTemplate(
            $templateId,
            $locale,
            Factory::getMailer(),
            self::factory(),
            Factory::getContainer()->get(DatabaseInterface::class)
        );
    }
}
