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
            foreach (['alias', 'tags', 'user_id', 'state', 'access', 'language'] as $field) {
                $form->removeField($field);
            }
        }
        return $form;
    }

    public function save($input)
    {
        return parent::save(array_intersect_key($input, array_flip(self::PUBLIC_FIELDS)));
    }

    public function getTable($name = '', $prefix = '', $options = [])
    {
        return parent::getTable('Teacher', 'Administrator', $options);
    }
}
