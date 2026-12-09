<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModel;

final class ClassroomModel extends ItemModel
{
    public function getItem($pk = null)
    {
        $app = Factory::getApplication();
        try {
            return $app->bootComponent('com_jlms')->getLearningService()->classroom(
                $app->getIdentity(),
                $app->getLanguage()->getTag(),
                (int) ($pk ?? $app->getInput()->getInt('id', 0)),
                $app->getInput()->getInt('lesson_id', 0)
            );
        } catch (\Throwable $error) {
            throw \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::asException(
                $error,
                'Classroom view failed',
                $app
            );
        }
    }
}
