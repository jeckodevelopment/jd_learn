<?php

declare(strict_types=1);

namespace Jlms\Contracts\Event;

use Joomla\Event\Event;

/** Notification of a committed course workflow transition; never an authorization hook. */
final class CourseTransitionEvent extends Event
{
    public const NAME = 'onJlmsCourseTransition';
    public const CONTEXT = 'com_jlms.course';
    public const CONTRACT_MAJOR = 1;

    public function __construct(
        int $actorId,
        int $courseId,
        int $versionId,
        int $transitionId,
        string $action
    ) {
        parent::__construct(self::NAME, [
            'actorId' => $actorId,
            'courseId' => $courseId,
            'versionId' => $versionId,
            'transitionId' => $transitionId,
            'action' => $action,
        ]);
    }
}
