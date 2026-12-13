<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

final class TeachereditModel extends \Jlms\Component\Jlms\Administrator\Model\TeacherModel
{
    protected $name = 'teacher';

    private const PUBLIC_FIELDS = [
        'id', 'revision', 'title', 'bio', 'image', 'image_alt', 'image_decorative', 'website', 'com_fields',
    ];

    public function getForm($data = [], $loadData = true)
    {
        $form = parent::getForm($data, $loadData);
        if ($form) {
            // Legacy biographies can contain allowed HTML. Show their text in the plain textarea.
            $bio = $form->getValue('bio');
            if (is_string($bio)) {
                $form->setValue('bio', null, self::plainBiography($bio));
            }
            foreach (['alias', 'tags', 'user_id', 'state', 'access', 'language'] as $field) {
                $form->removeField($field);
            }
        }
        return $form;
    }

    public function save($input)
    {
        $data = array_intersect_key($input, array_flip(self::PUBLIC_FIELDS));
        if (isset($data['bio']) && is_string($data['bio'])) {
            // Keep line breaks while storing only plain text content in the shared HTML field.
            $text = self::plainBiography($data['bio']);
            $data['bio'] = nl2br(htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), false);
        }
        return parent::save($data);
    }

    private static function plainBiography(string $value): string
    {
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        // A stored HTML line break followed by a source newline is still a single line break.
        $value = preg_replace('~<(?:br\s*/?\s*|/(?:p|li|blockquote|h[2-4]))>[ \t]*\n?~i', "\n", $value) ?? $value;
        return trim(strip_tags(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    public function getTable($name = '', $prefix = '', $options = [])
    {
        return parent::getTable('Teacher', 'Administrator', $options);
    }
}
