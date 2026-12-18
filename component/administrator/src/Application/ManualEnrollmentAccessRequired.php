<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/** The selected learner lacks the course's Joomla viewing level, not the operator. */
final class ManualEnrollmentAccessRequired extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('COM_JLMS_LEARNING_DENIED', 403);
    }
}
