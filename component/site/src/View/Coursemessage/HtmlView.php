<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\View\Coursemessage;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;
use Jlms\Component\Jlms\Site\Helper\TeacherCommunicationAccess;

final class HtmlView extends BaseHtmlView
{
    public array $item;

    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $app->setHeader('Cache-Control', 'private, no-store', true);
        $app->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        $app->getLanguage()->load('com_jlms', JPATH_ADMINISTRATOR);
        try {
            $course = CurriculumService::id($app->getInput()->get('id', 0, 'raw'));
            TeacherCommunicationAccess::assert($app, $course);
        } catch (\InvalidArgumentException $error) {
            throw new \RuntimeException(Text::_('COM_JLMS_INVALID_INPUT'), 400);
        } catch (\RuntimeException $error) {
            if (in_array($error->getCode(), [401, 403, 404], true)) {
                throw new \RuntimeException(Text::_($error->getMessage()), $error->getCode());
            }
            throw $error;
        }

        $model = $app->bootComponent('com_jlms')->getMVCFactory()
            ->createModel('Coursemessage', 'Administrator', ['ignore_request' => true]);
        $this->item = $model->getItem();
        $this->setLayout('default');
        $this->getDocument()->setTitle(Text::_('COM_JLMS_COMMUNICATION_TITLE'));
        $this->getDocument()->setMetaData('robots', 'noindex, nofollow');
        $this->getDocument()->getWebAssetManager()->useStyle('com_jlms.essential')->useStyle('com_jlms.site');
        return parent::display($tpl);
    }
}
