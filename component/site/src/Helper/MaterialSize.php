<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Site\Helper;

use Joomla\CMS\Language\Text;

final class MaterialSize
{
    public static function format(int $bytes): string
    {
        if ($bytes < 1024) {
            return max(0, $bytes) . ' B';
        }
        // Choose the unit before rounding; 1 MiB is exactly 1024 KiB.
        $mib = $bytes >= 1048576;
        return number_format($bytes / ($mib ? 1048576 : 1024), 2, Text::_('COM_JLMS_SIZE_DECIMAL'), '')
            . ($mib ? ' MiB' : ' KiB');
    }
}
