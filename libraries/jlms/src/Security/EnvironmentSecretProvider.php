<?php

declare(strict_types=1);

namespace Jlms\Contracts\Security;

/** Server deployment injects values; extension configuration contains only names. */
final class EnvironmentSecretProvider
{
    /** Accept an empty configuration or a strictly scoped server reference, never a literal value. */
    public static function filterReference(#[\SensitiveParameter] mixed $reference): string
    {
        if ($reference === '' || $reference === null) {
            return '';
        }
        if (!is_string($reference) || !preg_match('/\Aenv:(JLMS_SECRET_[A-Z0-9_]{1,80})\z/D', $reference)) {
            throw new \RuntimeException('COM_JLMS_VIDEO_CONFIGURATION', 400);
        }
        return $reference;
    }

    public function resolve(#[\SensitiveParameter] string $reference): string
    {
        if (!preg_match('/\Aenv:(JLMS_SECRET_[A-Z0-9_]{1,80})\z/D', $reference, $match)) {
            throw new \RuntimeException('COM_JLMS_VIDEO_CONFIGURATION', 503);
        }
        $secret = getenv($match[1]);
        if (
            !is_string($secret) ||
            strlen($secret) < 10 ||
            strlen($secret) > 4096 ||
            preg_match('/[^\x21-\x7e]/', $secret)
        ) {
            throw new \RuntimeException('COM_JLMS_VIDEO_CONFIGURATION', 503);
        }
        return $secret;
    }
}
