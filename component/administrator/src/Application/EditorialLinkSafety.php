<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/**
 * Secure outgoing links in HTML already filtered by Joomla.
 * Never use this helper as a replacement for the HTML allowlist.
 */
final class EditorialLinkSafety
{
    /** Flag credential-bearing query or fragment keys in any public URL. */
    public static function containsSensitiveParameters(string $url): bool
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return true;
        }
        foreach (['query', 'fragment'] as $field) {
            // Do not use parse_str(): max_input_vars and PHP array-key coercion
            // can hide credential keys from the policy.
            $parameters = preg_split('/[&;]/', ltrim((string) ($parts[$field] ?? ''), '#?')) ?: [];
            foreach ($parameters as $parameter) {
                $key = urldecode(explode('=', $parameter, 2)[0]);
                $normal = strtolower((string) preg_replace(
                    '/[^A-Za-z0-9]+/',
                    '_',
                    preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', (string) $key)
                ));
                if (
                    preg_match(('/(?:^|_)(?:token|secret|password|passwd|credential|authorization|' .
                    'auth|api_key|apikey|client_secret|access_key|private_key|signature|signed|jwt)(?:$|_)/D'), $normal)
                ) {
                    return true;
                }
            }
        }
        return false;
    }

    public static function secure(string $filteredHtml): string
    {
        $value = '(?:"[^"]*"|\'[^\']*\'|[^\s>]+)';
        $pattern = '/<a\b(?:[^"\'<>]|"[^"]*"|\'[^\']*\')*>/i';
        return preg_replace_callback($pattern, static function (array $match) use ($value): string {
            // Consume complete attributes rather than treating text inside a
            // quoted title as an href or rel. Inspect every href, even duplicates.
            $tag = preg_replace_callback(
                '/\s+([^\s=\/>]+)(?:\s*=\s*(' . $value . '))?/is',
                static function (array $attribute): string {
                    $name = strtolower($attribute[1]);
                    if ($name === 'rel') {
                        return '';
                    }
                    if ($name !== 'href') {
                        return $attribute[0];
                    }
                    $url = trim(html_entity_decode(
                        trim($attribute[2] ?? '', "\"'"),
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8'
                    ));
                    $parts = parse_url($url);
                    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
                    $sensitive = $parts === false || isset($parts['user']) || isset($parts['pass'])
                        || preg_match('/[\x00-\x1f\x7f]/', $url) || str_contains($url, chr(92))
                        || ($scheme !== '' && !in_array($scheme, ['http', 'https'], true))
                        || self::containsSensitiveParameters($url);
                    return $sensitive ? '' : $attribute[0];
                },
                $match[0]
            ) ?? '<a>';
            return preg_replace('/^<a(?=[\s>])/i', '<a rel="noreferrer noopener"', $tag) ?? '<a>';
        }, $filteredHtml) ?? '';
    }
}
