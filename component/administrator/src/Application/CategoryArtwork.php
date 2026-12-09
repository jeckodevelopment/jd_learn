<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/** Read native Joomla category images only from validated public local media. */
final class CategoryArtwork
{
    /** @return array{image:string,alt:string} */
    public static function fromParams(?string $json): array
    {
        try {
            $params = json_decode($json ?: '{}', true, 16, JSON_THROW_ON_ERROR);
            $image = CourseArtwork::path((string) ($params['image'] ?? ''));
            CourseArtwork::validateLocal($image);
            $alt = (string) ($params['image_alt'] ?? '');
            if (mb_strlen($alt) > 500 || preg_match('/[\\x00-\\x1f\\x7f]/', $alt)) {
                $alt = '';
            }
            return ['image' => $image, 'alt' => $alt];
        } catch (\Throwable) {
            return ['image' => '', 'alt' => ''];
        }
    }
}
