<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;

/** Keeps core administrator list items and pagination aligned for stale offsets. */
abstract class PaginatedListModel extends ListModel
{
    public function getItems()
    {
        $this->clampListStart();
        return parent::getItems();
    }

    public function getPagination()
    {
        $this->clampListStart();
        return parent::getPagination();
    }

    private function clampListStart(): void
    {
        $start = max(0, (int) $this->getState('list.start', 0));
        $limit = max(1, (int) $this->getState('list.limit', 20));
        $total = max(0, (int) $this->getTotal());
        $lastStart = $total > 0 ? intdiv($total - 1, $limit) * $limit : 0;

        if ($start > $lastStart) {
            $this->setState('list.start', $lastStart);
        }
    }
}
