<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Domain;

/** Quick structural checks for the editor; publication remains authoritative. */
final class PublicationReadiness
{
    public static function validTextLesson(object $lesson): bool
    {
        return $lesson->completion_rule === 'manual'
            && $lesson->source_json === null
            && $lesson->provider_key === null
            && trim(html_entity_decode(strip_tags((string) $lesson->body), ENT_QUOTES | ENT_HTML5, 'UTF-8')) !== '';
    }

    /**
     * @param list<object> $modules
     * @param list<object> $lessons
     * @param list<object> $attachments
     * @param array<int,array{configured:bool,trackable:bool}> $providerChecks
     *     Local provider capability results keyed by lesson ID.
     * @return array{blockers:list<string>,warnings:list<string>,previewRuleLessons:list<string>}
     */
    public static function inspect(
        object $course,
        array $modules,
        array $lessons,
        array $attachments = [],
        bool $scanRequired = false,
        array $rules = [],
        array $providerChecks = [],
        array $prerequisites = [],
        ?string $externalVideoPolicy = null,
    ): array {
        $blockers = [];
        $warnings = [];
        $previewRuleLessons = [];

        $params = json_decode((string) ($course->params_json ?? "{}"), true);
        $presentation = is_array($params) && is_array($params["presentation"] ?? null) ? $params["presentation"] : [];
        $description = html_entity_decode(
            strip_tags((string) ($presentation["description"] ?? "")),
            ENT_QUOTES | ENT_HTML5,
            "UTF-8",
        );
        if (preg_replace("/[\s\p{Z}\p{Cf}]/u", "", $description) === "") {
            $blockers[] = "COM_JLMS_COURSE_DESCRIPTION_REQUIRED";
        }

        if (!$modules) {
            $blockers[] = "COM_JLMS_READINESS_MODULES_REQUIRED";
        }

        $moduleCounts = [];
        foreach ($modules as $module) {
            $moduleCounts[(int) $module->id] = 0;
        }

        $required = 0;
        $initialRequired = 0;
        $firstRequired = null;
        $moduleOrdering = [];
        foreach ($modules as $module) {
            $moduleOrdering[(int) $module->id] = (int) ($module->ordering ?? 0);
        }
        $courseWindow = \Jlms\Component\Jlms\Administrator\Application\CourseSchedule::read($course);
        $earliestStart = LessonAvailability::earliestEnrollmentStart($courseWindow);
        $publicPreviewLessonIds = [];
        $consultation =
            ($rules["mode"] ?? "learning") === "consultation" && ($rules["completion_policy"] ?? "") === "none";
        foreach ($lessons as $lesson) {
            $moduleId = (int) $lesson->module_id;
            if (!array_key_exists($moduleId, $moduleCounts)) {
                continue;
            }
            $moduleCounts[$moduleId]++;
            $publicPreviewLessonIds[(int) ($lesson->id ?? 0)] =
                !empty($rules["public_previews"]) &&
                (int) ($lesson->preview ?? 0) === 1 &&
                in_array($lesson->kind ?? "", ["text", "document"], true);
            if (self::requiresPublicPreviewRule($lesson, $rules)) {
                $blockers[] = 'COM_JLMS_PUBLIC_PREVIEW_RULE_REQUIRED';
                $previewRuleLessons[] = (string) ($lesson->title ?? '');
            }
            $required += (int) $lesson->required;
            if ((int) $lesson->required === 1) {
                if ((int) ($lesson->release_after_days ?? 0) === 0) {
                    $initialRequired++;
                }
                $order = [$moduleOrdering[$moduleId], $moduleId, (int) ($lesson->ordering ?? 0)
                    , (int) ($lesson->id ?? 0)];
                if ($firstRequired === null || $order < $firstRequired[0]) {
                    $firstRequired = [$order, (int) ($lesson->release_after_days ?? 0)];
                }
            }

            if (
                !LessonAvailability::validStored($lesson->publish_up ?? null, $lesson->publish_down ?? null) ||
                !LessonAvailability::validReleaseDays($lesson->release_after_days ?? null)
            ) {
                $blockers[] = "COM_JLMS_LESSON_SCHEDULE_INVALID";
            } elseif (($lesson->publish_up ?? null) !== null || ($lesson->publish_down ?? null) !== null) {
                $warnings[] = "COM_JLMS_READINESS_LESSON_SCHEDULED";
            }
            if ((int) ($lesson->release_after_days ?? 0) > 0) {
                $warnings[] = "COM_JLMS_READINESS_LESSON_DRIP";
            }
            if (
                (int) ($lesson->required ?? 0) === 1 &&
                LessonAvailability::validStored($lesson->publish_up ?? null, $lesson->publish_down ?? null) &&
                LessonAvailability::validReleaseDays($lesson->release_after_days ?? null)
            ) {
                if (
                    !LessonAvailability::reachableForNewEnrollment(
                        $lesson->publish_up ?? null,
                        $lesson->publish_down ?? null,
                        $lesson->release_after_days ?? null,
                        $courseWindow,
                        $earliestStart
                    )
                ) {
                    $blockers[] = "COM_JLMS_LESSON_UNREACHABLE";
                }
            }

            // Editorial transcripts are optional accessibility aids. This check
            // does not establish whether remote providers offer captions or tracks.
            if (in_array($lesson->kind ?? "", ["audio", "video"], true)) {
                $mediaParams = json_decode((string) ($lesson->params_json ?? "{}"), true);
                $key = $lesson->kind === "video" ? "video_transcript" : "audio_transcript";
                $transcript =
                    is_array($mediaParams) && is_string($mediaParams[$key] ?? null)
                        ? html_entity_decode(strip_tags($mediaParams[$key]), ENT_QUOTES | ENT_HTML5, "UTF-8")
                        : "";
                if (preg_replace("/[\\s\\p{Z}\\p{Cf}]/u", "", $transcript) === "") {
                    $warnings[] =
                        $lesson->kind === "video"
                            ? "COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING"
                            : "COM_JLMS_READINESS_AUDIO_TRANSCRIPT_MISSING";
                }
                // A locally authored transcript is not evidence that a remote
                // media item supplies selectable caption tracks. Provider SDKs
                // cannot reliably enumerate them during editorial readiness.
                // Surface the independent check without blocking publication.
                if (
                    $lesson->kind === "video" &&
                    in_array((string) ($lesson->provider_key ?? ""), ["youtube", "vimeo", "cloudflarestream"], true)
                ) {
                    $warnings[] = "COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED";
                }
                if (
                    $lesson->kind === "video" && ($lesson->provider_key ?? "") === "html5"
                    && LocalVideoCaptions::track($lesson) === null
                ) {
                    $warnings[] = "COM_JLMS_READINESS_LOCAL_CAPTIONS_MISSING";
                }
            }

            if (($lesson->kind ?? '') === 'text' && ($lesson->publication_text_valid ?? null) === false) {
                $blockers[] = 'COM_JLMS_PUBLICATION_TEXT_INVALID';
            }

            if (($lesson->kind ?? "") === "document") {
                $linked = false;
                foreach ($attachments as $attachment) {
                    if (
                        (int) ($attachment->lesson_id ?? 0) === (int) $lesson->id &&
                        ($attachment->status ?? "") === "ready" &&
                        (int) ($attachment->state ?? 0) === 1 &&
                        (int) ($attachment->preview ?? 0) === 0
                    ) {
                        $linked = true;
                        break;
                    }
                }
                if (!$linked) {
                    $blockers[] = "COM_JLMS_DOCUMENT_MATERIAL_REQUIRED";
                }
            } elseif (($lesson->kind ?? "") === "audio") {
                $linked = false;
                foreach ($attachments as $attachment) {
                    if (
                        (int) ($attachment->lesson_id ?? 0) === (int) $lesson->id &&
                        ($attachment->status ?? "") === "ready" &&
                        in_array($attachment->mime_type ?? "", ["audio/mpeg", "audio/ogg"], true) &&
                        (int) ($attachment->state ?? 0) === 1 &&
                        (int) ($attachment->preview ?? 0) === 0
                    ) {
                        $linked = true;
                        break;
                    }
                }
                if (!$linked) {
                    $blockers[] = "COM_JLMS_AUDIO_MATERIAL_REQUIRED";
                }
            } elseif (($lesson->kind ?? "") === "video") {
                if (
                    $externalVideoPolicy !== null && ($lesson->provider_key ?? '') !== 'html5'
                    && !in_array($externalVideoPolicy, ['embed', 'site_consent'], true)
                ) {
                    $blockers[] = 'COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED';
                }
                // The administrator preflight uses the same local capability
                // contract as publication. Missing provider details are not
                // guessed: authoritative publication still validates the source.
                $providerCheck = $providerChecks[(int) ($lesson->id ?? 0)] ?? null;
                if (is_array($providerCheck)) {
                    if (($providerCheck["configured"] ?? false) !== true) {
                        $blockers[] = "COM_JLMS_VIDEO_EDITOR_CONFIG_REQUIRED";
                    } elseif (
                        !$consultation && ($lesson->completion_rule ?? "") === "video_coverage"
                        && ($providerCheck["trackable"] ?? false) !== true
                    ) {
                        $blockers[] = "COM_JLMS_PUBLICATION_UNSUPPORTED";
                    }
                }
                $lessonParams = json_decode((string) ($lesson->params_json ?? "{}"), true);
                $posterId = (int) ($lessonParams["video_poster_asset_id"] ?? 0);
                if ($posterId > 0) {
                    $validPoster = false;
                    foreach ($attachments as $attachment) {
                        if (
                            (int) ($attachment->lesson_id ?? 0) === (int) $lesson->id &&
                            (int) ($attachment->asset_id ?? 0) === $posterId &&
                            ($attachment->status ?? "") === "ready" &&
                            ($attachment->storage ?? "") === "local" &&
                            (int) ($attachment->state ?? 0) === 1 &&
                            (int) ($attachment->preview ?? 0) === 0 &&
                            in_array($attachment->mime_type ?? "", ["image/jpeg", "image/png", "image/webp"], true)
                        ) {
                            $validPoster = true;
                            break;
                        }
                    }
                    if (!$validPoster) {
                        $blockers[] = "COM_JLMS_VIDEO_POSTER_INVALID";
                    }
                }
                $duration = (int) ($lesson->duration_ms ?? 0);
                $durationReady =
                    $duration >= 1000 &&
                    $duration <= 28800000 &&
                    is_array($lessonParams) &&
                    ($lessonParams["video_duration_confirmed"] ?? false) === true;
                if (!$durationReady && $consultation) {
                    $warnings[] = "COM_JLMS_READINESS_VIDEO_DURATION_UNCONFIRMED";
                } elseif (!$durationReady) {
                    $blockers[] = "COM_JLMS_VIDEO_EDITOR_DURATION_REQUIRED";
                }
            }
        }

        if (($rules['sequence_mode'] ?? 'free') === 'sequential' && ($firstRequired[1] ?? 0) > 0) {
            $blockers[] = 'COM_JLMS_SEQUENTIAL_INITIAL_LESSON_REQUIRED';
        } elseif ($required > 0 && $initialRequired === 0) {
            $blockers[] = "COM_JLMS_REQUIRED_INITIAL_LESSON_REQUIRED";
        }

        foreach ($attachments as $attachment) {
            $scan = json_decode((string) ($attachment->scan_json ?? "{}"), true);
            $preview = (int) ($attachment->preview ?? 0);
            $lessonId = $attachment->lesson_id ?? null;
            if (
                ($scanRequired &&
                    (!is_array($scan) || ($scan["engine"] ?? "") !== "clamd" || ($scan["result"] ?? "") !== "clean")) ||
                ($attachment->status ?? "") !== "ready" ||
                !in_array($preview, [0, 1], true) ||
                ($preview === 1 &&
                    $lessonId !== null &&
                    !($publicPreviewLessonIds[(int) $lessonId] ?? false)) ||
                !MaterialAvailability::validStored($attachment->publish_up ?? null, $attachment->publish_down ?? null)
            ) {
                $blockers[] = "COM_JLMS_MATERIAL_NOT_READY";
            }
            if (($attachment->publish_up ?? null) !== null || ($attachment->publish_down ?? null) !== null) {
                $warnings[] = "COM_JLMS_READINESS_MATERIAL_SCHEDULED";
            }
        }

        $warnings = array_values(array_unique($warnings));

        foreach ($moduleCounts as $count) {
            if ($count === 0) {
                $blockers[] = "COM_JLMS_READINESS_MODULE_EMPTY";
                break;
            }
        }
        if ($consultation && $required > 0) {
            $blockers[] = "COM_JLMS_CONSULTATION_COURSE_HAS_REQUIRED_LESSONS";
        } elseif (!$consultation && $required === 0) {
            $blockers[] = "COM_JLMS_READINESS_REQUIRED_LESSON";
        }
        if ($consultation && array_filter($prerequisites)) {
            $blockers[] = "COM_JLMS_CONSULTATION_PREREQUISITES_UNSUPPORTED";
        }
        if ($consultation) {
            foreach ($lessons as $lesson) {
                if (($lesson->kind ?? "") === "quiz") {
                    $blockers[] = "COM_JLMS_CONSULTATION_QUIZ_UNSUPPORTED";
                    break;
                }
            }
        }

        if (trim((string) ($course->summary ?? "")) === "") {
            $warnings[] = "COM_JLMS_READINESS_SUMMARY_MISSING";
        }
        if (trim((string) ($presentation["image"] ?? "")) === "") {
            $warnings[] = "COM_JLMS_READINESS_IMAGE_MISSING";
        }

        return ['blockers' => array_values(array_unique($blockers)), 'warnings' => $warnings,
            'previewRuleLessons' => $previewRuleLessons];
    }
    public static function requiresPublicPreviewRule(object $lesson, array $rules): bool
    {
        return (int) ($lesson->preview ?? 0) !== 0
            && in_array($lesson->kind ?? '', ['text', 'document'], true)
            && empty($rules['public_previews']);
    }
}
