<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Factory;
use Joomla\String\StringHelper;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;
use Joomla\Registry\Registry;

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

    public static function fieldShowsLabel(object $field): bool
    {
        $params = $field->params ?? null;

        return !($params instanceof Registry) || (int) $params->get('showlabel', 1) === 1;
    }

    /** Preserve a typed public contact link without changing the general editorial URL policy. */
    public static function fieldHtml(object $field): string
    {
        $params = $field->fieldparams ?? null;
        $value = $field->rawvalue ?? null;
        if (
            ($field->type ?? '') === 'url'
            && $params instanceof Registry
            && in_array('mailto', (array) $params->get('schemes', []), true)
            && is_string($value)
            && strncasecmp($value, 'mailto:', 7) === 0
        ) {
            $address = substr($value, 7);
            if (
                preg_match('/\A[a-z0-9._+\-]+@[a-z0-9.\-]+\z/iD', $address)
                && filter_var($address, FILTER_VALIDATE_EMAIL)
            ) {
                $label = htmlspecialchars($address, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                return '<a href="mailto:' . $label . '">' . $label . '</a>';
            }
        }

        return CoursePresentation::html((string) ($field->value ?? ''));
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
