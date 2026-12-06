<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\Log\Log;

/** Allowlisted learner-facing errors; never expose exception text, values or answer keys. */
final class PublicLearningError
{
    private const ERRORS = [
        'COM_JLMS_INVALID_INPUT' => [400, 413],
        'COM_JLMS_METHOD_NOT_ALLOWED' => [405],
        'JINVALID_TOKEN' => [403],
        'COM_JLMS_LOGIN_REQUIRED' => [401],
        'COM_JLMS_LEARNING_DENIED' => [403],
        'COM_JLMS_LEARNING_WINDOW' => [403],
        'COM_JLMS_COURSE_DELIVERY_SUSPENDED' => [403],
        'COM_JLMS_LESSON_NOT_YET_AVAILABLE' => [403],
        'COM_JLMS_LESSON_CLOSED' => [403],
        'COM_JLMS_PREREQUISITES_INCOMPLETE' => [403],
        'COM_JLMS_RESOURCE_NOT_FOUND' => [404],
        'JERROR_LAYOUT_PAGE_NOT_FOUND' => [404],
        'COM_JLMS_IDEMPOTENCY_CONFLICT' => [409],
        'COM_JLMS_LESSON_SCHEDULE_INVALID' => [409],
        'COM_JLMS_LESSON_UNREACHABLE' => [409],
        'COM_JLMS_CONSULTATION_COMPLETION_UNAVAILABLE' => [409],
        'COM_JLMS_ENROLLMENT_MODE_PENDING' => [409],
        'COM_JLMS_ENROLLMENT_REQUEST_ALREADY_DECIDED' => [409],
        'COM_JLMS_COURSE_ADMISSIONS_CLOSED' => [409],
        'COM_JLMS_COURSE_APPROVAL_PENDING' => [409],
        'COM_JLMS_EDITION_FULL' => [409],
        'COM_JLMS_REVISION_CONFLICT' => [409],
        'COM_JLMS_VERSION_IMMUTABLE' => [409],
        'COM_JLMS_QUIZ_INVALID' => [422],
        'COM_JLMS_QUIZ_CONFLICT' => [409],
        'COM_JLMS_QUIZ_LIMIT' => [409, 429],
        'COM_JLMS_QUIZ_ANSWERS_INVALID' => [413, 422],
        'COM_JLMS_QUIZ_CANCELLED' => [409],
        'COM_JLMS_QUIZ_CLOSED' => [409],
        'COM_JLMS_VIDEO_CONSENT_REQUIRED' => [403],
        'COM_JLMS_VIDEO_CONFLICT' => [409],
        'COM_JLMS_VIDEO_SESSION_LIMIT' => [429],
        'COM_JLMS_VIDEO_EVENTS_INVALID' => [400, 413, 422],
        'COM_JLMS_VIDEO_DURATION_MISMATCH' => [422],
        'COM_JLMS_PUBLICATION_UNSUPPORTED' => [422],
        'COM_JLMS_VIDEO_UNAVAILABLE' => [503],
        'COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE' => [503],
        'COM_JLMS_VIDEO_FILE_INVALID' => [422],
        'COM_JLMS_FILE_SIZE' => [413],
        'COM_JLMS_MATERIAL_NOT_READY' => [503],
        'COM_JLMS_STORAGE_UNAVAILABLE' => [503],
    ];

    /** @return array{0: string, 1: int} */
    public static function classify(\Throwable $error, bool $invalidInput = false): array
    {
        if ($invalidInput && $error instanceof \InvalidArgumentException) {
            return ['COM_JLMS_INVALID_INPUT', 400];
        }
        $key = $error->getMessage();
        $code = (int) $error->getCode();
        if (!isset(self::ERRORS[$key]) || !in_array($code, self::ERRORS[$key], true)) {
            return ['COM_JLMS_SAVE_FAILED', 500];
        }
        if ($code === 404) {
            return ['COM_JLMS_RESOURCE_NOT_FOUND', 404];
        }
        return [$key, $code];
    }

    /** @return array{0: string, 1: int} */
    public static function respond(
        \Throwable $error,
        string $request,
        string $operation,
        bool $invalidInput = false
    ): array {
        [$key, $code] = self::classify($error, $invalidInput);
        if ($code >= 500) {
            self::logFailure($error, $request, $operation, $key);
        }
        return [$key, $code];
    }

    public static function logFailure(
        \Throwable $error,
        string $request,
        string $operation,
        string $key = 'COM_JLMS_SAVE_FAILED'
    ): void {
        // Only callers' fixed operation labels, generated correlation IDs and code metadata.
        // No exception messages, stack arguments, SQL, tokens, student data or answer values.
        try {
            Log::add(
                $operation . '; correlation=' . $request . '; code=' . $key
                    . '; type=' . $error::class . '; line=' . $error->getLine(),
                Log::ERROR,
                'com_jlms'
            );
        } catch (\Throwable) {
            // Diagnostics must not replace the safe response.
        }
    }
}
