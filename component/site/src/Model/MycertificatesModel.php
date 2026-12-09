<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Pagination\Pagination;

/** FE-05: use the existing owner-scoped certificate projection. */
final class MycertificatesModel extends BaseDatabaseModel
{
    private ?Pagination $pagination = null;

    public function getPagination(): Pagination
    {
        $app = Factory::getApplication();
        $service = $app->bootComponent('com_jlms')->getCertificateService();

        return $this->pagination ??= new Pagination(
            $service->countForStudent($app->getIdentity()),
            $app->getInput()->getInt('limitstart', 0),
            20
        );
    }

    public function getItems(): array
    {
        $app = Factory::getApplication();
        $pagination = $this->getPagination();
        $service = $app->bootComponent('com_jlms')->getCertificateService();

        return $service->listForStudent($app->getIdentity(), null, $pagination->limitstart, 20);
    }
}
