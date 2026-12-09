<?php

declare(strict_types=1);

namespace Joomla\CMS\Language;

final class LanguageHelper
{
    public static function getLanguages(string $key): array
    {
        return ['en' => (object) ['lang_code' => 'en-GB'], 'it' => (object) ['lang_code' => 'it-IT']];
    }
}
