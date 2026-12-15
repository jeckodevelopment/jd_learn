<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Factory;
use Joomla\String\StringHelper;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;

final class TeacherDisplay
{
    public static function enabled(string $key): bool
    {
        $app = Factory::getApplication();
        $view = $app->getInput()->getCmd('view');
        $menu = $app->getMenu()->getActive();
        if (
            $menu && ($menu->query['option'] ?? '') === 'com_jlms'
            && ($menu->query['view'] ?? '') === $view
            && ($view === 'teachers' || ($view === 'teacher'
                && (int) ($menu->query['id'] ?? 0) === $app->getInput()->getInt('id')))
        ) {
            return (string) $menu->getParams()->get($key, '1') !== '0';
        }
        return true;
    }

    public static function search(): string
    {
        if (!self::enabled('teacher_show_search')) {
            return '';
        }
        $filter = Factory::getApplication()->getInput()->get('filter', [], 'array');
        $search = $filter['search'] ?? '';
        return is_string($search) ? trim(mb_substr($search, 0, 100)) : '';
    }

    /** @return array{image:string,initials:string,alt:string} */
    public static function portrait(object $profile): array
    {
        $image = '';
        $contactImage = (string) ($profile->contact_image ?? '');
        if ($contactImage !== '') {
            // The authorized contact image has already passed local-file validation.
            $image = $contactImage;
        } else {
            try {
                $image = CourseArtwork::path((string) ($profile->image ?? ''));
                CourseArtwork::validateLocal($image);
            } catch (\InvalidArgumentException $error) {
                $image = '';
            }
        }
        $params = json_decode((string) ($profile->params_json ?? '{}'), true);
        $parts = preg_split('/\s+/u', trim((string) $profile->title), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= StringHelper::strtoupper(StringHelper::substr($part, 0, 1));
        }
        return [
            'image' => $image,
            'initials' => $initials,
            'alt' => $contactImage !== '' || !empty($params['image_decorative'])
                ? ''
                : (string) ($params['image_alt'] ?? ''),
        ];
    }
}
