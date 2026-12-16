<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

/** PHP accepted the upload body, but the file exceeds the component storage policy. */
final class MaterialUploadLimitExceeded extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('COM_JLMS_FILE_SIZE', 413);
    }
}
