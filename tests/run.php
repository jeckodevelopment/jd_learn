<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/run.functions.php';


require __DIR__ . '/bootstrap.php';

use Jlms\Component\Jlms\Administrator\Domain\Coverage;
use Jlms\Component\Jlms\Administrator\Domain\QuizScorer;
use Jlms\Component\Jlms\Administrator\Domain\AccessPolicy;
use Jlms\Component\Jlms\Administrator\Domain\LessonTranscript;
use Jlms\Component\Jlms\Administrator\Domain\DecimalId;
use Jlms\Component\Jlms\Administrator\Domain\MaterialAvailability;
use Jlms\Component\Jlms\Administrator\Domain\LessonAvailability;
use Jlms\Contracts\Video\SourceInput;
use Jlms\Contracts\Video\SourceNormalizer;
use Jlms\Contracts\Video\VideoProviderRegistry;
use Jlms\Contracts\Video\ProviderDescriptor;
use Jlms\Contracts\Video\AbstractFoundationProvider;

$passed = 0;

$classroomStub = new class () {
    public static function _(string $value): string
    {
        return $value;
    }
};
class_alias($classroomStub::class, \Joomla\CMS\Router\Route::class);
class_alias($classroomStub::class, \Joomla\CMS\Language\Text::class);
$renderLessonFields = static function (array $fields): string {
    $view = new class ($fields) {
        public array $item;
        public array $materials;


        public function __construct(array $fields)
        {
            $this->item = [
                'lesson' => (object) [
                    'id' => 1,
                    'kind' => 'text',
                    'title' => 'Fixture lesson',
                    'body' => '<p>Fixture lesson body.</p>',
                    'custom_fields' => $fields,
                ],
                'title' => 'Fixture course',
                'course_id' => 1,
                'enrollment_id' => 2,
                'outline' => [],
                'progress_applicable' => false,
            ];
            $emptyMaterials = ['items' => [], 'page' => 0, 'total' => 0];
            $this->materials = ['course' => $emptyMaterials, 'lesson' => $emptyMaterials];
        }

        public function escape(string $value): string
        {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }

        public function render(): string
        {
            ob_start();
            require __DIR__ . '/../component/site/tmpl/classroom/default.php';
            return (string) ob_get_clean();
        }
    };
    return $view->render();
};
$blankLessonField = ['label' => 'Blank classroom field', 'type' => 'text', 'values' => ['', '  ', "\t"]];
$blankLessonMarkup = $renderLessonFields([$blankLessonField]);
expect(
    str_contains($blankLessonMarkup, 'Fixture lesson body.')
    && !str_contains($blankLessonMarkup, 'jlms-lesson-custom-fields')
    && !str_contains($blankLessonMarkup, 'Blank classroom field'),
    'all-empty classroom fields omit the description list, without suppressing the lesson'
);
$presentLessonFields = $renderLessonFields([
    $blankLessonField,
    ['label' => 'Numbers & text', 'type' => 'text', 'values' => ['', '0', ' ', 'Alpha & beta']],
    ['label' => 'Prepared editor', 'type' => 'editor', 'values' => ['', '<p><strong>Prepared</strong></p>', ' ']],
]);
expect(
    !str_contains($presentLessonFields, 'Blank classroom field')
    && substr_count($presentLessonFields, '<dt>') === 2
    && str_contains($presentLessonFields, '<dt>Numbers &amp; text</dt>')
    && str_contains($presentLessonFields, '<dd>0, Alpha &amp; beta</dd>')
    && str_contains($presentLessonFields, '<dd><p><strong>Prepared</strong></p></dd>'),
    'classroom display preserves zero, escaped multivalues and prepared editor markup, but omits blank values'
);


$links = \Jlms\Component\Jlms\Administrator\Application\EditorialLinkSafety::secure(
    '<p><a href="https://example.invalid/public" rel="opener">Public</a>'
    . '<a href="https://example.invalid/private?accessToken=TEST_CREDENTIAL">Secret</a>'
    . '<a href="https://example.invalid/private#clientSecret=TEST_CREDENTIAL">Fragment</a>'
    . '<a href="https://user:password@example.invalid/private">Userinfo</a></p>'
);
expect(
    str_contains($links, 'href="https://example.invalid/public"')
    && substr_count($links, 'href=') === 1
    && substr_count($links, 'rel="noreferrer noopener"') === 4,
    'LES-02 preserves safe lesson links, strips credential destinations and forbids opener'
);
expect(
    !str_contains($links, 'TEST_CREDENTIAL') && !str_contains($links, 'user:password@'),
    'LES-02 credentials are not emitted as HTML attributes'
);

// A content plugin may send attributes without quotes. The shared sanitiser
// must not trust this variant or retain an old rel=opener override.
$unquoted = \Jlms\Component\Jlms\Administrator\Application\EditorialLinkSafety::secure(
    '<a href=https://example.invalid/public rel=opener>Public</a>'
    . '<a href=https://example.invalid/private?apiKey=TEST_CREDENTIAL rel=opener>Secret</a>'
    . '<a href=javascript:alert(1)>Script</a>'
    . '<a href=https://user:pass@example.invalid/private>Userinfo</a>'
);
expect(
    substr_count($unquoted, 'href=') === 1
    && str_contains($unquoted, 'href=https://example.invalid/public')
    && substr_count($unquoted, 'rel="noreferrer noopener"') === 4
    && !str_contains($unquoted, 'rel=opener'),
    'LES-02 unquoted link attributes cannot bypass credential and referrer policy'
);
expect(
    !str_contains($unquoted, 'TEST_CREDENTIAL')
    && !str_contains($unquoted, 'javascript:')
    && !str_contains($unquoted, 'user:pass@'),
    'LES-02 unsafe unquoted outgoing URLs are stripped without losing anchor text'
);

$longQuery = str_repeat('ordinary=1&', 1100) . 'nested%5BaccessToken%5D=TEST_CREDENTIAL';
expect(
    \Jlms\Component\Jlms\Administrator\Application\EditorialLinkSafety::containsSensitiveParameters(
        'https://example.invalid/?' . $longQuery
    ),
    'LES-02 credential detection is independent of PHP max_input_vars and nested keys'
);
$quotedLinks = \Jlms\Component\Jlms\Administrator\Application\EditorialLinkSafety::secure(
    '<a title="a > b" href="https://example.invalid/?auth=TEST_CREDENTIAL">Secret</a>'
    . '<a href="/safe" href="https://example.invalid/#token=TEST_CREDENTIAL">Duplicate</a>'
    . '<a href="https://example.invalid/?safe=1;api_key=TEST_CREDENTIAL">Separator</a>'
    . '<a title="href=literal" href="/safe">Public</a>'
);
expect(
    !str_contains($quotedLinks, 'TEST_CREDENTIAL') && substr_count($quotedLinks, 'href="/safe"') === 2
    && str_contains($quotedLinks, 'title="href=literal"'),
    'LES-02 quoted attribute delimiters, duplicates and alternate query separators are checked'
);

$storagePathCheck = new \ReflectionMethod(
    \Jlms\Component\Jlms\Administrator\Infrastructure\ProtectedMaterialStorage::class,
    'isAbsolutePath'
);
expect($storagePathCheck->invoke(null, '/srv/jlms-private') === true, 'LES-03 accepts Unix private storage root');
expect($storagePathCheck->invoke(null, 'C:/jlms-private') === true, 'LES-03 accepts Windows slash drive root');
expect(
    $storagePathCheck->invoke(null, 'C:' . chr(92) . 'jlms-private') === true,
    'LES-03 accepts Windows backslash drive root'
);
expect($storagePathCheck->invoke(null, 'C:jlms-private') === false, 'LES-03 rejects Windows drive-relative root');
expect($storagePathCheck->invoke(null, '../public') === false, 'LES-03 rejects relative storage root');

$transcript = '<p>Audio <strong>transcript</strong></p>';
expect(
    LessonTranscript::sanitizeInput($transcript, static fn(string $html): string
        => strip_tags($html, '<p><strong>')) === $transcript,
    'lesson transcript uses the configured HTML sanitizer'
);
expect(
    LessonTranscript::decode('audio', LessonTranscript::encode($transcript, 'audio')) === $transcript,
    'audio transcript round-trips through versioned lesson parameters'
);
$videoTranscript = '<p>Video <em>transcript</em></p>';
expect(
    LessonTranscript::decode('video', LessonTranscript::encode($videoTranscript, 'video')) === $videoTranscript,
    'video transcript round-trips through versioned lesson parameters'
);
expect(
    LessonTranscript::decode('audio', LessonTranscript::encode($videoTranscript, 'video')) === '',
    'video transcript is not exposed for audio lessons'
);
expect(
    LessonTranscript::decode('text', LessonTranscript::encode($transcript, 'audio')) === '',
    'transcript is never exposed for a non-media lesson'
);
rejects(
    static fn() => LessonTranscript::sanitizeInput(
        str_repeat('x', LessonTranscript::MAX_BYTES + 1),
        static fn(string $html): string => $html
    ),
    'lesson transcript payload is bounded'
);
// ACC-01: captions are distinct from transcripts and cannot carry active markup.
$captions = \Jlms\Component\Jlms\Administrator\Domain\LocalVideoCaptions::class;
$vtt = "WEBVTT\n\n1\n00:01.000 --> 00:03.000\nVoice & sound\n\n00:04.000 --> 00:05.000\nSecond cue";
$track = $captions::parse($vtt, 'en-GB', 5000);
expect(
    $track['language'] === 'en-GB' && $track['cues'][0] === [
        'start_ms' => 1000, 'end_ms' => 3000, 'text' => 'Voice & sound',
    ] && count($track['cues']) === 2,
    'ACC-01 parses bounded native caption cues'
);
expect($captions::parse('', '') === null, 'ACC-01 empty caption track is optional');
$invalidCaptions = [
    ["WEBVTT\n\n00:02.000 --> 00:01.000\nReverse", 'en'],
    ["WEBVTT\n\n00:01.000 --> 00:03.000\n<img src=x>", 'en'],
    ["WEBVTT\n\n00:01.000 --> 00:03.000\nText", '../../en'],
    ["WEBVTT\n\n00:01.000 --> 00:06.000\nToo long", 'en'],
    [str_repeat('x', $captions::MAX_BYTES + 1), 'en'],
];
foreach ($invalidCaptions as [$invalidVtt, $invalidLanguage]) {
    rejects(static fn () => $captions::parse($invalidVtt, $invalidLanguage, 5000), 'ACC-01 rejects invalid captions');
}
$captionLesson = (object) [
    'provider_key' => 'html5', 'duration_ms' => 5000,
    'params_json' => json_encode([
        'video_captions_vtt' => $vtt, 'video_captions_language' => 'en-GB',
    ], JSON_THROW_ON_ERROR),
];
expect(
    json_decode($captions::options($captionLesson, [])['local_captions'], true, 16, JSON_THROW_ON_ERROR) === $track,
    'ACC-01 local captions are delivered in scalar descriptor data'
);
$captionLesson->provider_key = 'youtube';
expect($captions::options($captionLesson, []) === [], 'ACC-01 never forwards local captions to remote providers');
$captionLesson->provider_key = 'html5';
$captionLesson->duration_ms = 2000;
expect($captions::track($captionLesson) === null, 'ACC-01 out-of-range captions are not delivered');
$captionLesson->duration_ms = 5000;
$captionParams = json_decode($captionLesson->params_json, true, 16, JSON_THROW_ON_ERROR);
$captionParams['video_captions_needs_review'] = true;
$captionLesson->params_json = json_encode($captionParams, JSON_THROW_ON_ERROR);
expect($captions::track($captionLesson) === null, 'ACC-01 unreviewed replacement captions are not delivered');

$mailCatalog = \Jlms\Component\Jlms\Administrator\Infrastructure\MailTemplateVariableCatalog::class;
$escaped = $mailCatalog::tagsRequiringHtmlEscape('com_jlms.enrollment.manager_request');
expect(
    in_array('USER_FULLNAME', $escaped, true) && in_array('COURSE_TITLE', $escaped, true)
    && in_array('COURSE_MANAGEMENT_URL', $escaped, true),
    'raw display text and unescaped links require Joomla escaping inside HTML'
);
expect(
    !in_array('USER_FULLNAME_HTML', $escaped, true) && !in_array('COURSE_TITLE_HTML', $escaped, true),
    'pre-escaped HTML token values must not be encoded twice'
);
$communicationUnsafe = $mailCatalog::tagsRequiringHtmlEscape('com_jlms.course.message');
expect(
    in_array('MESSAGE_BODY_TEXT', $communicationUnsafe, true)
        && !in_array('MESSAGE_BODY_HTML', $communicationUnsafe, true)
    && !in_array('SITE_NAME_HTML', $communicationUnsafe, true),
    'plain message strings escape in HTML but sanitized fragments and escaped fields remain intact'
);
$announcementUnsafe = $mailCatalog::tagsRequiringHtmlEscape('com_jlms.course.published');
expect(
    in_array('COURSE_TITLE', $announcementUnsafe, true)
    && !in_array('COURSE_IMAGE_HTML', $announcementUnsafe, true)
    && !in_array('COURSE_LESSONS_HTML', $announcementUnsafe, true)
    && !in_array('UNSUBSCRIBE_URL_HTML', $announcementUnsafe, true),
    'course announcement only escapes untrusted raw text, not prepared HTML or escaped links'
);
// CFG-03: exact safe key/status pairs, never arbitrary exception text or unknown translation keys.
$errorPolicy = \Jlms\Component\Jlms\Administrator\Application\PublicLearningError::class;
$publicErrors = [
    ['COM_JLMS_INVALID_INPUT', 400],
    ['COM_JLMS_RESOURCE_NOT_FOUND', 404],
    ['COM_JLMS_PREREQUISITES_INCOMPLETE', 403],
    ['COM_JLMS_LEARNING_DENIED', 403],
    ['JINVALID_TOKEN', 403],
    ['COM_JLMS_LOGIN_REQUIRED', 401],
    ['COM_JLMS_QUIZ_CONFLICT', 409],
    ['COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE', 503],
    ['COM_JLMS_RANGE_INVALID', 416],
];
foreach ($publicErrors as [$key, $code]) {
    expect(
        $errorPolicy::classify(new \RuntimeException($key, $code)) === [$key, $code],
        'CFG-03: distinct public error classification'
    );
}
expect(
    $errorPolicy::classify(new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404))
        === ['COM_JLMS_RESOURCE_NOT_FOUND', 404],
    'CFG-03: hidden and absent resources share the same public error'
);
$privateErrors = [
    new \RuntimeException('SQL connection: secret-token and correct-answer', 503),
    new \RuntimeException('COM_JLMS_PRIVATE_RECORD_PRESENT', 404),
    new \RuntimeException('COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE', 400),
    new \LogicException('unexpected failure'),
];
foreach ($privateErrors as $privateError) {
    expect(
        $errorPolicy::classify($privateError) === ['COM_JLMS_SAVE_FAILED', 500],
        'CFG-03: unknown errors and mismatched statuses are redacted'
    );
}
expect(
    $errorPolicy::classify(new \InvalidArgumentException('private input'), true)
        === ['COM_JLMS_INVALID_INPUT', 400],
    'CFG-03: validation errors never return raw input'
);
$mailPrefsClass = \Jlms\Component\Jlms\Administrator\Application\MailPreferences::class;
$mailParams = $mailPrefsClass::merge(['mail_enrollment' => 'disabled'], '{"unrelated_setting":"retain-me"}');
expect(
    !$mailPrefsClass::enabled('enrollment', true, $mailParams),
    'course can disable a globally enabled enrollment email'
);
expect(
    $mailPrefsClass::enabled('completion', true, $mailParams),
    'unset course preference inherits the global completion email setting'
);
expect(
    !$mailPrefsClass::enabled('completion', false, $mailParams),
    'inherited course setting follows the disabled global default'
);
$courseOverride = $mailPrefsClass::merge(['mail_completion' => 'enabled'], $mailParams);
expect(
    $mailPrefsClass::enabled('completion', false, $courseOverride),
    'explicit course preference overrides the global default'
);
$mailParams = $mailPrefsClass::merge(['mail_suspension' => 'disabled', 'mail_reactivation' => 'enabled'], $mailParams);
expect(!$mailPrefsClass::enabled('suspension', true, $mailParams)
    && $mailPrefsClass::enabled(
        'reactivation',
        false,
        $mailParams
    ), 'suspension and reactivation preferences support independent course overrides');
$mailParams = $mailPrefsClass::merge(['mail_certificate' => 'disabled'], $mailParams);
expect(
    !$mailPrefsClass::enabled('certificate', true, $mailParams),
    'course can suppress certificate availability email'
);
$mailParams = $mailPrefsClass::merge(['mail_certificate' => 'inherit'], $mailParams);
expect($mailPrefsClass::enabled('certificate', true, $mailParams)
    && !$mailPrefsClass::enabled(
        'certificate',
        false,
        $mailParams
    ), 'certificate email preference inherits the global setting');
$mailParams = $mailPrefsClass::merge(['mail_communication' => 'disabled'], $mailParams);
expect(
    !$mailPrefsClass::enabled('communication', true, $mailParams),
    'course communication obeys an explicit course-level disable'
);
$mailParams = $mailPrefsClass::merge(['mail_communication' => 'inherit'], $mailParams);
expect($mailPrefsClass::enabled('communication', true, $mailParams)
    && !$mailPrefsClass::enabled(
        'communication',
        false,
        $mailParams
    ), 'course communication inherits the global switch');
$mailParams = $mailPrefsClass::merge(['mail_expiry' => 'disabled'], $mailParams);
expect(!$mailPrefsClass::enabled('expiry', true, $mailParams), 'course can suppress an enabled course-expiry reminder');
$mailParams = $mailPrefsClass::merge(['mail_expiry' => 'inherit'], $mailParams);
expect(
    $mailPrefsClass::enabled('expiry', true, $mailParams) && !$mailPrefsClass::enabled('expiry', false, $mailParams),
    'course-expiry reminder preference inherits the global setting'
);
$mailParams = $mailPrefsClass::merge(['mail_lesson_release' => 'disabled'], $mailParams);
expect(!$mailPrefsClass::enabled('lesson_release', true, $mailParams), 'course can disable new lesson notifications');
$mailParams = $mailPrefsClass::merge(['mail_lesson_release' => 'enabled'], $mailParams);
expect(
    $mailPrefsClass::enabled('lesson_release', false, $mailParams),
    'course override can opt in while global lesson release notices are disabled'
);
$mailParams = $mailPrefsClass::merge(['mail_lesson_release' => 'inherit'], $mailParams);
expect(!$mailPrefsClass::enabled('lesson_release', false, $mailParams), 'lesson release notices default to off');
$mailParams = $mailPrefsClass::merge(['mail_enrollment' => 'inherit'], $mailParams);
expect($mailPrefsClass::enabled('enrollment', true, $mailParams)
    && json_decode($mailParams, true)['unrelated_setting'] === 'retain-me', ('inherit removes only the course '
        . 'override and retains unrelated course parameters'));
rejects(static fn () => $mailPrefsClass::merge(['mail_completion'
    => 'yes'], '{}'), 'mail preference values are restricted to inherit, enabled or disabled');
$lessonReleaseNow = new \DateTimeImmutable('2026-11-15 12:00:00', new \DateTimeZone('UTC'));
$lessonStart = LessonAvailability::effectiveStart('2026-11-15 09:00:00', 2, '2026-11-14 08:00:00');
expect(
    $lessonStart?->format('Y-m-d H:i:s') === '2026-11-16 08:00:00',
    'relative lesson release must supersede an earlier absolute window'
);
expect(
    LessonAvailability::state('2026-11-15 09:00:00', null, 2, '2026-11-14 08:00:00', $lessonReleaseNow) === 'upcoming',
    'lesson still locked until relative release'
);
expect(
    LessonAvailability::state('2026-11-15 09:00:00', null, 2, '2026-11-13 08:00:00', $lessonReleaseNow) === 'available',
    'lesson available after effective release'
);
expect(
    LessonAvailability::state('2026-11-15 09:00:00', null, 2, null, $lessonReleaseNow) === 'awaiting_start',
    'no premature relative release before course start'
);
$mailParams = $mailPrefsClass::merge(['mail_course_update' => 'disabled'], $mailParams);
expect(!$mailPrefsClass::enabled('course_update', true, $mailParams), 'course prevents significant update emails');
$mailParams = $mailPrefsClass::merge(['mail_course_update' => 'enabled'], $mailParams);
expect(
    $mailPrefsClass::enabled('course_update', false, $mailParams),
    'course can explicitly enable significant update notice'
);
$mailParams = $mailPrefsClass::merge(['mail_course_update' => 'inherit'], $mailParams);
expect(!$mailPrefsClass::enabled('course_update', false, $mailParams), 'significant update is disabled by default');
$mailParams = $mailPrefsClass::merge(['mail_manager_request' => 'disabled'], $mailParams);
expect(
    !$mailPrefsClass::enabled('manager_request', true, $mailParams),
    'course disables pending request notifications to managers'
);
$mailParams = $mailPrefsClass::merge(['mail_manager_request' => 'enabled'], $mailParams);
expect(
    $mailPrefsClass::enabled('manager_request', false, $mailParams),
    'course explicitly enables manager request notices'
);
$mailParams = $mailPrefsClass::merge(['mail_manager_request' => 'inherit'], $mailParams);
expect(!$mailPrefsClass::enabled('manager_request', false, $mailParams), 'new request notices default to disabled');
$readinessCourse = static fn (string $description, string $summary = '', string $image = ''): object => (object) [
    'summary' => $summary,
    'params_json' => json_encode(['presentation' => ['_schema' => 1, 'description' => $description, 'image'
        => $image]], JSON_THROW_ON_ERROR),
];
$certificatePrefs = \Jlms\Component\Jlms\Administrator\Application\CertificatePreferences::class;
$certificateParams = $certificatePrefs::merge(['certificate_enabled' => 'disabled'], '{"preserve_me":true}');
expect(!$certificatePrefs::enabled(true, $certificateParams), 'course can disable globally enabled certificates');
expect(
    $certificatePrefs::enabled(true, '{}') && !$certificatePrefs::enabled(false, '{}'),
    'certificate preference inherits the site setting'
);
$certificateParams = $certificatePrefs::merge(['certificate_enabled' => 'enabled'], $certificateParams);
expect($certificatePrefs::enabled(false, $certificateParams)
    && json_decode(
        $certificateParams,
        true
    )['preserve_me'] === true, 'course can enable certificates and unrelated params are retained');
$certificateParams = $certificatePrefs::merge(['certificate_enabled' => 'inherit'], $certificateParams);
expect(
    !array_key_exists('certificate_enabled', json_decode($certificateParams, true)),
    'inherit removes only the course certificate override'
);
rejects(static fn () => $certificatePrefs::merge(['certificate_enabled'
    => 'yes'], '{}'), 'certificate preference is restricted to inherit, enabled or disabled');
$previewClass = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::class;
$previewLessons = [
    (object) ['id' => 3, 'module_id' => 1, 'title' => 'Preview A', 'kind' => 'text', 'required' => 1, 'preview' => 1],
    (object) ['id' => 4, 'module_id' => 1, 'title' => 'Preview B', 'kind' => 'text', 'required' => 0, 'preview' => 1],
];
$previewCourse = $readinessCourse('Description');
$previewModules = [(object) ['id' => 1]];
$blocked = $previewClass::inspect(
    $previewCourse,
    $previewModules,
    $previewLessons,
    [],
    false,
    ['public_previews' => false],
);
expect(
    $blocked['blockers'] === ['COM_JLMS_PUBLIC_PREVIEW_RULE_REQUIRED']
        && $blocked['previewRuleLessons'] === ['Preview A', 'Preview B'],
    'preflight names each flagged lesson when its course preview rule is disabled'
);
$allowed = $previewClass::inspect(
    $previewCourse,
    $previewModules,
    $previewLessons,
    [],
    false,
    ['public_previews' => true],
);
expect($allowed['blockers'] === [] && $allowed['previewRuleLessons'] === [], 'enabled preview rule clears the blocker');
$consultationOutline = [
    (object) ['id' => 11, 'module_id' => 3, 'required' => 0, 'kind' => 'text'],
    (object) ['id' => 12, 'module_id' => 3, 'required' => 0, 'kind' => 'text'],
];
$consultationRules = ['mode' => 'consultation', 'completion_policy' => 'none'];
foreach ([true, false] as $hasPrerequisites) {
    $consultationReadiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
        [(object) ['id' => 3]],
        $consultationOutline,
        rules: $consultationRules,
        prerequisites: [12 => $hasPrerequisites ? [11] : []],
    );
    expect(
        in_array(
            'COM_JLMS_CONSULTATION_PREREQUISITES_UNSUPPORTED',
            $consultationReadiness['blockers'],
            true
        ) === $hasPrerequisites,
        'consultation publication preflight blocks actual prerequisite edges only'
    );
}
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect($readinessCourse('  '), [], []);
expect(in_array('COM_JLMS_COURSE_DESCRIPTION_REQUIRED', $readiness['blockers'], true)
    && in_array('COM_JLMS_READINESS_MODULES_REQUIRED', $readiness['blockers'], true)
    && in_array(
        'COM_JLMS_READINESS_REQUIRED_LESSON',
        $readiness['blockers'],
        true
    ), 'pre-publication checklist reports description and empty programme blockers');
expect(in_array('COM_JLMS_READINESS_SUMMARY_MISSING', $readiness['warnings'], true)
    && in_array(
        'COM_JLMS_READINESS_IMAGE_MISSING',
        $readiness['warnings'],
        true
    ), 'optional course presentation gaps are warnings');
$basis = \Jlms\Component\Jlms\Administrator\Application\PathwayProgress::hasCompleteBasis([
    ['progress_basis' => true, 'access' => 'available', 'percent' => 60],
    ['progress_basis' => true, 'access' => 'unavailable', 'percent' => 0],
]);
expect($basis === true, 'unavailable but enrolled course with defined rules retains a valid aggregation basis');
expect(
    !\Jlms\Component\Jlms\Administrator\Application\PathwayProgress::hasCompleteBasis([]),
    'empty pathway has no learner progress basis'
);
expect(!\Jlms\Component\Jlms\Administrator\Application\PathwayProgress::hasCompleteBasis([
    ['progress_basis' => true], ['progress_basis' => false],
]), 'missing enrollment or completion rules hides aggregate progress');
expect(!\Jlms\Component\Jlms\Administrator\Application\PathwayProgress::hasCompleteBasis([
    ['access' => 'available', 'percent' => 100],
]), 'a percent alone cannot prove a valid enrollment and rules basis');

$pathwayProgress = \Jlms\Component\Jlms\Administrator\Application\PathwayProgress::summarize([
    ['access' => 'available', 'percent' => 50],
    ['access' => 'available', 'percent' => null],
]);
expect($pathwayProgress === ['percent' => 25, 'unavailable' => false, 'required'
    => 2], 'unenrolled course contributes zero to equally weighted pathway progress');
$pathwayProgress = \Jlms\Component\Jlms\Administrator\Application\PathwayProgress::summarize([['access'
    => 'available', 'percent' => null, 'progress_applicable' => false]]);
expect($pathwayProgress === ['percent' => null, 'unavailable' => false, 'required'
    => 0], 'consultation-only pathway has no progress percentage');
$pathwayProgress = \Jlms\Component\Jlms\Administrator\Application\PathwayProgress::summarize([
    ['access' => 'available', 'percent' => 80],
    ['access' => 'unavailable', 'percent' => 100],
    ['access' => 'restricted', 'percent' => 70],
]);
expect($pathwayProgress === ['percent' => 26, 'unavailable' => true, 'required'
    => 3], 'unavailable courses count as zero without leaking their stored progress');
expect(\Jlms\Component\Jlms\Administrator\Application\PathwayProgress::summarize([])
    === ['percent' => null, 'unavailable' => false, 'required' => 0], 'empty pathway has no completion percentage');
$pathwayProgress = \Jlms\Component\Jlms\Administrator\Application\PathwayProgress::summarize([
    ['access' => 'available', 'percent' => 150],
    ['access' => 'available', 'percent' => -5],
]);
expect($pathwayProgress['percent'] === 50, 'pathway progress is bounded to each course range');
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 0, 'kind' => 'text']],
);
expect(in_array('COM_JLMS_READINESS_REQUIRED_LESSON', $readiness['blockers'], true)
    && !in_array(
        'COM_JLMS_READINESS_MODULE_EMPTY',
        $readiness['blockers'],
        true
    ), 'pre-publication checklist distinguishes optional lesson from empty module');
$consultationRules = ['mode' => 'consultation', 'completion_policy' => 'none', 'sequence_mode' => 'free'];
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 0, 'kind' => 'text']],
    [],
    false,
    $consultationRules,
);
expect(
    !in_array('COM_JLMS_READINESS_REQUIRED_LESSON', $readiness['blockers'], true),
    'consultation courses may contain only optional lessons'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 0, 'kind' => 'video', 'duration_ms' => null, 'params_json' => '{}']],
    [],
    false,
    $consultationRules,
);
expect(
    !in_array('COM_JLMS_VIDEO_EDITOR_DURATION_REQUIRED', $readiness['blockers'], true),
    'consultation videos do not require tracked duration metadata'
);
expect(
    in_array('COM_JLMS_READINESS_VIDEO_DURATION_UNCONFIRMED', $readiness['warnings'], true),
    'consultation videos warn when duration is not confirmed'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [],
    false,
    $consultationRules,
);
expect(
    in_array('COM_JLMS_CONSULTATION_COURSE_HAS_REQUIRED_LESSONS', $readiness['blockers'], true),
    'consultation courses reject required lessons'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 0, 'kind' => 'quiz']],
    [],
    false,
    $consultationRules,
);
expect(
    in_array('COM_JLMS_CONSULTATION_QUIZ_UNSUPPORTED', $readiness['blockers'], true),
    'consultation courses reject quiz lessons'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
);
expect(
    $readiness === ['blockers' => [], 'warnings' => [], 'previewRuleLessons' => []],
    'complete basic structure passes preliminary checks without notices'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'duration_ms' => null, 'params_json' => '{}']],
);
expect(
    in_array('COM_JLMS_VIDEO_EDITOR_DURATION_REQUIRED', $readiness['blockers'], true),
    'pre-publication checklist blocks a video without confirmed bounded duration'
);
expect(
    !in_array('COM_JLMS_READINESS_VIDEO_DURATION_UNCONFIRMED', $readiness['warnings'], true),
    'learning-mode duration remains a blocker without a duplicate warning'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['id' => 9, 'module_id' => 3, 'required' => 1, 'kind' => 'document']],
);
expect(
    in_array('COM_JLMS_DOCUMENT_MATERIAL_REQUIRED', $readiness['blockers'], true),
    'pre-publication checklist requires a ready attachment for a document lesson'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['id' => 9, 'module_id' => 3, 'required' => 1, 'kind' => 'document']],
    [(object) ['lesson_id' => 9, 'status' => 'ready', 'state' => 1, 'preview' => 0, 'publish_up'
        => null, 'publish_down' => null, 'scan_json' => '{}']],
);
expect(
    !in_array('COM_JLMS_DOCUMENT_MATERIAL_REQUIRED', $readiness['blockers'], true),
    'pre-publication checklist accepts a ready lesson attachment'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'duration_ms' => '60000', 'params_json'
        => '{"video_duration_confirmed":true}']],
);
expect(!in_array('COM_JLMS_VIDEO_EDITOR_DURATION_REQUIRED', $readiness['blockers'], true), ('pre-publication '
    . 'checklist accepts confirmed video duration in the publication range'));

$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'duration_ms' => 60000,
        'params_json' => '{"video_duration_confirmed":true,"video_transcript":"<p>&nbsp; </p>"}']],
);
expect(
    in_array('COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING', $readiness['warnings'], true),
    'empty/HTML-only video transcript is a non-blocking editorial accessibility warning'
);
expect(
    !in_array('COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING', $readiness['blockers'], true),
    'missing optional transcript must not block video publication'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'duration_ms' => 60000,
        'params_json' => '{"video_duration_confirmed":true,"video_transcript":"<p>Spoken dialogue</p>"}']],
);
expect(
    !in_array('COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING', $readiness['warnings'], true),
    'video editorial transcript removes warning without inferring captions'
);

// AUT-03: provider caption availability and editorial transcript are independent.
foreach (['youtube', 'vimeo', 'cloudflarestream'] as $remoteKey) {
    $ready = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
        [(object) ['id' => 3]],
        [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'provider_key' => $remoteKey,
            'duration_ms' => 60000,
            'params_json' => '{"video_duration_confirmed":true,"video_transcript":"<p>Available transcript</p>"}']]
    );
    expect(
        in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $ready['warnings'], true),
        'remote caption tracks are explicitly unverified for ' . $remoteKey
    );
    expect(
        !in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $ready['blockers'], true),
        'unverified provider caption tracks are advisory, not a publication blocker'
    );
    expect(
        !in_array('COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING', $ready['warnings'], true),
        'local transcript is independently verified for ' . $remoteKey
    );
}
$localReady = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'video', 'provider_key' => 'html5',
        'duration_ms' => 60000, 'params_json' => '{"video_duration_confirmed":true}']]
);
expect(
    !in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $localReady['warnings'], true),
    'local MP4 does not receive a remote-provider caption warning'
);

// AUT-03: the editor must report the same local provider tracking gate as
// authoritative publication, without confusing captions with tracking.
$trackedLesson = [(object) ['id' => 317, 'module_id' => 3, 'required' => 1,
    'kind' => 'video', 'provider_key' => 'vimeo', 'duration_ms' => 60000,
    'completion_rule' => 'video_coverage',
    'params_json' => '{"video_duration_confirmed":true,"video_transcript":"Dialogue"}']];
$trackedCourse = $readinessCourse('<p>Course description</p>', 'Summary', 'images/course.png');
$trackedModules = [(object) ['id' => 3]];
$capabilityCheck = static fn(array $checks, array $rules = []): array =>
    \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $trackedCourse,
        $trackedModules,
        $trackedLesson,
        [],
        false,
        $rules,
        [317 => $checks]
    );
foreach (['blocked' => true, 'legacy' => true, 'site_consent' => false, 'embed' => false] as $policy => $blocked) {
    $policyCheck = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $trackedCourse,
        $trackedModules,
        $trackedLesson,
        providerChecks: [317 => ['configured' => true, 'trackable' => true]],
        externalVideoPolicy: $policy,
    );
    expect(
        in_array('COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED', $policyCheck['blockers'], true) === $blocked,
        'preflight policy matches the authoritative external video policy: ' . $policy
    );
}
$localPolicyCheck = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $trackedCourse,
    $trackedModules,
    [(object) array_replace((array) $trackedLesson[0], ['provider_key' => 'html5'])],
    externalVideoPolicy: 'blocked',
);
expect(
    !in_array('COM_JLMS_VIDEO_EDITOR_POLICY_BLOCKED', $localPolicyCheck['blockers'], true),
    'blocked external video policy does not block local MP4'
);
$unconfigured = $capabilityCheck(['configured' => false, 'trackable' => false]);
expect(
    in_array('COM_JLMS_VIDEO_EDITOR_CONFIG_REQUIRED', $unconfigured['blockers'], true),
    'draft preflight flags an unconfigured video provider'
);
$untrackable = $capabilityCheck(['configured' => true, 'trackable' => false]);
expect(
    in_array('COM_JLMS_PUBLICATION_UNSUPPORTED', $untrackable['blockers'], true),
    'learning preflight blocks providers without position/duration/seek'
);
expect(
    in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $untrackable['warnings'], true),
    'provider captions remain independent from tracking capability'
);
$manualLesson = clone $trackedLesson[0];
$manualLesson->completion_rule = 'manual';
$manualWithChecks = static fn(array $checks): array =>
    \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
        $trackedCourse,
        $trackedModules,
        [$manualLesson],
        [],
        false,
        [],
        [317 => $checks]
    );
$manual = $manualWithChecks(['configured' => true, 'trackable' => false]);
expect(
    !in_array('COM_JLMS_PUBLICATION_UNSUPPORTED', $manual['blockers'], true),
    'manual learning completion does not require tracking capabilities'
);
$manualUnconfigured = $manualWithChecks(['configured' => false, 'trackable' => false]);
expect(
    in_array('COM_JLMS_VIDEO_EDITOR_CONFIG_REQUIRED', $manualUnconfigured['blockers'], true),
    'manual completion still requires a configured provider'
);
$trackable = $capabilityCheck(['configured' => true, 'trackable' => true]);
expect(
    !in_array('COM_JLMS_PUBLICATION_UNSUPPORTED', $trackable['blockers'], true),
    'capable provider has no tracking gate in preflight'
);
$consultationVideo = $capabilityCheck(
    ['configured' => true, 'trackable' => false],
    ['mode' => 'consultation', 'completion_policy' => 'none']
);
expect(
    !in_array('COM_JLMS_PUBLICATION_UNSUPPORTED', $consultationVideo['blockers'], true),
    'consultation does not require tracked-video capabilities'
);
expect(
    in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $consultationVideo['warnings'], true),
    'consultation still discloses remote caption uncertainty'
);

// AUT-03: require the same independent, provider-aware warning and capability
// policy for all built-in remote adapters in both teaching modes. The local
// MP4 adapter must never inherit an external caption warning.
foreach (['youtube', 'vimeo', 'cloudflarestream', 'html5'] as $providerKey) {
    foreach (['learning', 'consultation'] as $mode) {
        $lessonId = 531;
        $rules = $mode === 'consultation'
            ? ['mode' => 'consultation', 'completion_policy' => 'none']
            : ['mode' => 'learning'];
        $check = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
            $readinessCourse('<p>Course description</p>', 'Summary', 'images/course.png'),
            [(object) ['id' => 3]],
            [(object) ['id' => $lessonId, 'module_id' => 3,
                'required' => $mode === 'consultation' ? 0 : 1,
                'kind' => 'video', 'provider_key' => $providerKey,
                'completion_rule' => 'video_coverage',
                'duration_ms' => 60000,
                'params_json' => '{"video_duration_confirmed":true,"video_transcript":"<p>Transcript</p>"}']],
            [],
            false,
            $rules,
            [$lessonId => ['configured' => true, 'trackable' => false]]
        );
        expect(
            in_array('COM_JLMS_READINESS_REMOTE_CAPTIONS_UNVERIFIED', $check['warnings'], true)
            === ($providerKey !== 'html5'),
            'caption availability warning applies only to remote provider ' . $providerKey . '/' . $mode
        );
        expect(
            in_array('COM_JLMS_PUBLICATION_UNSUPPORTED', $check['blockers'], true)
            === ($mode === 'learning'),
            'nontrackable provider blocks learning but not consultation: ' . $providerKey . '/' . $mode
        );
        expect(
            !in_array('COM_JLMS_READINESS_VIDEO_TRANSCRIPT_MISSING', $check['warnings'], true),
            'transcript is independently recognized for ' . $providerKey . '/' . $mode
        );
    }
}
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'audio', 'params_json' => '{}']],
);
expect(
    in_array('COM_JLMS_READINESS_AUDIO_TRANSCRIPT_MISSING', $readiness['warnings'], true),
    'optional audio transcript absence generates one editor warning'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'audio',
        'params_json' => '{"audio_transcript":"<p>Audio lesson text</p>"}']],
);
expect(
    !in_array('COM_JLMS_READINESS_AUDIO_TRANSCRIPT_MISSING', $readiness['warnings'], true),
    'audio editorial transcript removes warning'
);

$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [(object) ['status' => 'quarantine', 'preview' => 0, 'publish_up' => null, 'publish_down'
        => null, 'scan_json' => '{}']],
);
expect(
    in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true),
    'pre-publication checklist blocks a material that is still quarantined'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [(object) ['status' => 'ready', 'preview' => 0, 'publish_up' => null, 'publish_down' => null, 'scan_json'
        => '{"engine":"clamd","result":"clean"}']],
    true,
);
expect(
    !in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true),
    'pre-publication checklist accepts a ready material with required clean scan'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [(object) ['status' => 'ready', 'preview' => 1, 'publish_up' => null, 'publish_down' => null, 'scan_json' => '{}']],
);
expect(!in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true), ('pre-publication checklist accepts '
    . 'a ready course-level public preview attachment'));
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['id' => 12, 'module_id' => 3, 'required' => 1, 'kind' => 'document', 'preview' => 1]],
    [
        (object) ['lesson_id' => 12, 'status' => 'ready', 'state' => 1, 'preview' => 0,
            'publish_up' => null, 'publish_down' => null, 'scan_json' => '{}'],
        (object) ['lesson_id' => 12, 'status' => 'ready', 'state' => 1, 'preview' => 1,
            'publish_up' => null, 'publish_down' => null, 'scan_json' => '{}'],
    ],
    false,
    ['public_previews' => true],
);
expect(
    !in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true),
    'pre-publication checklist accepts preview material for a selected document lesson'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [(object) ['lesson_id' => 12, 'status' => 'ready', 'preview' => 1, 'publish_up' => null, 'publish_down'
        => null, 'scan_json' => '{}']],
);
expect(
    in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true),
    'pre-publication checklist rejects public preview on lesson attachments'
);
$scheduled = MaterialAvailability::normalize('2026-02-02T10:30:00', '2026-02-02T12:00:00', 'Europe/Rome');
expect($scheduled === ['publish_up' => '2026-02-02 09:30:00', 'publish_down'
    => '2026-02-02 11:00:00'], 'material window is stored as UTC using the course time zone');
expect(
    MaterialAvailability::editor($scheduled['publish_up'], 'Europe/Rome') === '2026-02-02T10:30:00',
    'stored material window is shown in the course time zone'
);
expect(
    MaterialAvailability::validStored($scheduled['publish_up'], $scheduled['publish_down']),
    'stored material schedule is publishable'
);
expect(MaterialAvailability::validStored($scheduled['publish_up'] . '.000000', $scheduled['publish_down']
    . '.000000'), 'MySQL zero-microsecond DATETIME(6) values preserve valid material schedules');
rejects(
    static fn () => MaterialAvailability::normalize('2026-02-02T12:00:00', '2026-02-02T10:00:00', 'UTC'),
    'material end must be later than its start'
);
$storedMaterial = (object) [
    'publish_up' => '2026-02-02 09:30:00.000000',
    'publish_down' => '2026-02-02 11:00:00.000000',
];
expect(
    MaterialAvailability::merge(['publish_up' => ''], $storedMaterial, 'Europe/Rome')
        === ['publish_up' => null, 'publish_down' => '2026-02-02 11:00:00'],
    'MAT-08: explicit empty date clears the bound and preserves omitted UTC end'
);
expect(
    MaterialAvailability::merge(['publish_down' => '2026-02-02T13:00:00'], $storedMaterial, 'Europe/Rome')
        === ['publish_up' => '2026-02-02 09:30:00', 'publish_down' => '2026-02-02 12:00:00'],
    'MAT-08: partial edit converts only the supplied wall time'
);
rejects(
    static fn () => MaterialAvailability::merge(
        ['publish_up' => '2026-02-02T13:00:00'],
        $storedMaterial,
        'Europe/Rome'
    ),
    'MAT-08: partial edits must validate the combined window'
);
$lessonWindow = LessonAvailability::normalize('2026-02-02T10:30:00', '2026-02-02T12:00:00', 'Europe/Rome');
expect(
    $lessonWindow['publish_up'] === '2026-02-02 09:30:00' && $lessonWindow['publish_down'] === '2026-02-02 11:00:00',
    'lesson availability is stored as UTC from the course time zone'
);
expect(
    LessonAvailability::editor($lessonWindow['publish_up'], 'Europe/Rome') === '2026-02-02T10:30:00',
    'lesson schedule editor restores the course-local time'
);
expect(
    LessonAvailability::state(
        '2099-01-01 00:00:00',
        null,
        null,
        null,
        new DateTimeImmutable('2026-01-01 00:00:00', new DateTimeZone('UTC'))
    ) === 'upcoming',
    'future lesson start is marked upcoming'
);
expect(
    LessonAvailability::state(
        null,
        '2025-01-01 00:00:00',
        null,
        null,
        new DateTimeImmutable('2026-01-01 00:00:00', new DateTimeZone('UTC'))
    ) === 'closed',
    'elapsed lesson end is marked closed'
);
expect(
    LessonAvailability::state(
        null,
        null,
        3,
        null,
        new DateTimeImmutable('2026-01-01 00:00:00', new DateTimeZone('UTC'))
    ) === 'awaiting_start',
    'relative lesson is held until enrollment learning starts'
);
expect(
    LessonAvailability::state(
        null,
        null,
        3,
        '2026-01-01 00:00:00',
        new DateTimeImmutable('2026-01-03 23:59:59', new DateTimeZone('UTC'))
    ) === 'upcoming',
    'relative lesson waits for the configured number of full days'
);
expect(
    LessonAvailability::state(
        null,
        null,
        3,
        '2026-01-01 00:00:00',
        new DateTimeImmutable('2026-01-04 00:00:00', new DateTimeZone('UTC'))
    ) === 'available',
    'relative lesson opens at the exact release boundary'
);
expect(LessonAvailability::normalizeReleaseDays('3650') === 3650
    && LessonAvailability::normalizeReleaseDays('') === null, 'relative release is bounded and blank means no delay');
rejects(
    static fn () => LessonAvailability::normalizeReleaseDays('3651'),
    'relative release beyond ten years is rejected'
);
expect(LessonAvailability::reachable('2026-01-02 00:00:00', null, ['publish_down'
    => '2026-01-03 00:00:00']), 'required lesson can open within the course window');
expect(!LessonAvailability::reachable('2026-01-04 00:00:00', null, ['publish_down'
    => '2026-01-03 00:00:00']), 'required lesson outside course window is unreachable');
$fixedEnrollment = new DateTimeImmutable('2026-01-01 10:00:00', new DateTimeZone('UTC'));
expect(
    !LessonAvailability::reachableForNewEnrollment(null, '2026-01-02 10:00:00', 1, [], $fixedEnrollment),
    'required relative release exactly at the exclusive ending is unreachable'
);
expect(
    LessonAvailability::reachableForNewEnrollment(null, '2026-01-02 10:00:01', 1, [], $fixedEnrollment),
    'required relative release before the exclusive ending is reachable'
);
expect(
    !LessonAvailability::reachableForNewEnrollment(
        null,
        null,
        2,
        ['ends_at' => '2026-01-03 10:00:00'],
        $fixedEnrollment
    ),
    'course end limits new-enrollment reachability even without a lesson end'
);
rejects(
    static fn () => LessonAvailability::normalize('2026-02-02T12:00:00', '2026-02-02T10:00:00', 'UTC'),
    'lesson end must be later than its start'
);
$readiness = \Jlms\Component\Jlms\Administrator\Domain\PublicationReadiness::inspect(
    $readinessCourse('<p>Course description</p>', 'Short summary', 'images/course.png'),
    [(object) ['id' => 3]],
    [(object) ['module_id' => 3, 'required' => 1, 'kind' => 'text']],
    [(object) ['status' => 'ready', 'preview' => 0, 'publish_up' => $scheduled['publish_up'], 'publish_down'
        => $scheduled['publish_down'], 'scan_json' => '{}']],
);
expect(!in_array('COM_JLMS_MATERIAL_NOT_READY', $readiness['blockers'], true)
    && in_array(
        'COM_JLMS_READINESS_MATERIAL_SCHEDULED',
        $readiness['warnings'],
        true
    ), 'valid scheduled material warns without blocking publication');
expect(
    Coverage::merge([[0, 20000], [50000, 60000]], [[10000, 40000], [40000, 50000]], 100000) === [[0, 60000]],
    'union across duplicates/adjacent intervals'
);
$replayed = Coverage::merge([[0, 60000]], [[10000, 40000]], 100000);
expect(Coverage::coveredMs($replayed) === 60000, 'replay does not double count');
expect(!Coverage::isComplete(89999, 100000), '90 percent threshold is exact');
expect(Coverage::isComplete(90000, 100000), '90 percent complete');
rejects(fn () => Coverage::merge([], [[0, 100001]], 100000), 'cannot count beyond duration');
rejects(fn () => Coverage::merge([], [[5000, 1000]], 100000), 'negative interval rejected');
rejects(fn () => Coverage::merge([], [[0, 1.5]], 100000), 'floats rejected');
expect(QuizScorer::score(['b', 'a'], ['a', 'b'], 3) === 3, 'multiple choice exact set ignores order');
expect(QuizScorer::score(['a'], ['a', 'b'], 3) === 0, 'no partial points');
expect(QuizScorer::score([], ['a'], 3) === 0, 'unanswered is zero');
expect(QuizScorer::score(['a','c'], ['a', 'b'], 3) === 0, 'wrong extra option is zero');
rejects(fn () => QuizScorer::score(['a','a'], ['a'], 1), 'duplicate options rejected');
expect(QuizScorer::passes(7, 10) && !QuizScorer::passes(69, 100), '70 percent threshold exact');
rejects(fn () => QuizScorer::passes(0, 0), 'zero denominator rejected');
$policy = new AccessPolicy();
$policy->assertCanLearn(42, true, [1,2], 2, 42, 'active', true, true, true);
expect(true, 'current access and ownership accepted');
rejects(
    fn () => $policy->assertCanLearn(42, true, [1], 2, 42, 'active', true, true, true),
    'revocation after an earlier allowed request denies immediately'
);
rejects(
    fn () => $policy->assertCanLearn(43, true, [2], 2, 42, 'active', true, true, true),
    'another student cannot access'
);
rejects(
    fn () => $policy->assertCanLearn(42, false, [2], 2, 42, 'active', true, true, true),
    'blocked core account cannot access'
);
rejects(
    fn () => $policy->assertCanLearn(42, true, [2], 2, 42, 'suspended', true, true, true),
    'suspended enrolment cannot access'
);
rejects(
    fn () => $policy->assertCanLearn(42, true, [2], 2, 42, 'active', true, false, true),
    'expired access window cannot access'
);
rejects(
    fn () => $policy->assertCanLearn(42, true, [2], 2, 42, 'active', true, true, false),
    'missing prerequisite cannot access'
);
expect(DecimalId::parse((string) PHP_INT_MAX) === PHP_INT_MAX, 'maximum safe PHP integer accepted from string');
foreach (['0', '-1', '1e2', '01', '9223372036854775808', '18446744073709551615'] as $bad) {
    rejects(fn () => DecimalId::parse($bad), 'unsafe ID rejected: ' . $bad);
}
expect(SourceNormalizer::normalise('youtube', new SourceInput('https://youtu.be/dQw4w9WgXcQ?t=9'))
    ->reference === 'dQw4w9WgXcQ', 'YouTube recognised URL canonicalised');

// LES-02: even discarded URL query arguments must never carry credentials.
foreach (
    [
    ['youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&access_token=ci-secret'],
    ['youtube', 'https://youtu.be/dQw4w9WgXcQ?api-key=ci-secret'],
    ['vimeo', 'https://player.vimeo.com/video/12345?h=abc123&client_secret=ci-secret'],
    ['cloudflarestream', 'https://videodelivery.net/0123456789abcdef0123456789abcdef?jwt=ci-secret'],
    ['youtube', 'https://youtu.be/dQw4w9WgXcQ?accessToken=ci-secret'],
    ['youtube', 'https://youtu.be/dQw4w9WgXcQ#access_token=ci-secret'],
    ['vimeo', 'https://player.vimeo.com/video/12345#clientSecret=ci-secret'],
    ['cloudflarestream', 'https://videodelivery.net/0123456789abcdef0123456789abcdef#apiKey=ci-secret'],
    ] as [$provider, $source]
) {
    rejects(
        fn () => SourceNormalizer::normalise($provider, new SourceInput($source)),
        'Credential-bearing video URL rejected: ' . $provider
    );
}
expect(SourceNormalizer::normalise('youtube', new SourceInput('https://youtu.be/dQw4w9WgXcQ?t=9&feature=share'))
    ->reference === 'dQw4w9WgXcQ', 'Non-secret YouTube URL options remain supported');
expect(SourceNormalizer::normalise('youtube', new SourceInput('https://youtu.be/dQw4w9WgXcQ#t=30'))
    ->reference === 'dQw4w9WgXcQ', 'Harmless shared-link fragment remains valid');

expect(SourceNormalizer::normalise('vimeo', new SourceInput('https://vimeo.com/12345/abc123'))
    ->options === ['privacy_hash' => 'abc123'], 'Vimeo private hash preserved');
expect(SourceNormalizer::normalise('vimeo', new SourceInput('https://player.vimeo.com/video/12345?h=abc123'))
    ->options === ['privacy_hash' => 'abc123'], 'Vimeo player URL hash preserved');
foreach (
    ['https://youtube.com.evil.test/watch?v=dQw4w9WgXcQ', 'https://127.0.0.1/video'
    , 'https://user:pass@youtube.com/watch?v=dQw4w9WgXcQ', 'https://youtube.com/playlist?list=123'
    , 'https://youtube.com:443/watch?v=dQw4w9WgXcQ'] as $bad
) {
    rejects(
        fn () => SourceNormalizer::normalise('youtube', new SourceInput($bad)),
        'unsafe/unsupported YouTube URL rejected'
    );
}
rejects(
    fn () => SourceNormalizer::normalise('html5', new SourceInput('../../private.mp4')),
    'HTML5 physical paths are rejected'
);
rejects(
    fn () => SourceNormalizer::normalise('html5', new SourceInput('https://example.com/video.mp4')),
    'HTML5 remote URL is rejected'
);
$readOnlyProviders = \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::inspectLocal([
    'youtube' => (object) ['enabled' => 1, 'params' => '{"playback_enabled":1}', 'name' => 'PLG_JLMSVIDEO_YOUTUBE'],
    'vimeo' => (object) ['enabled' => 1, 'params' => '{"playback_enabled":0}', 'name' => 'PLG_JLMSVIDEO_VIMEO'],
    'html5' => (object) ['enabled' => 1, 'params' => '{"playback_enabled":1}', 'name' => 'PLG_JLMSVIDEO_HTML5'],
    'cloudflarestream' => (object) [
        'enabled' => 1, 'params' => '{"playback_enabled":1,"api_token_ref":"env:JLMS_SECRET_NEVER_PRINT_VALUE"}',
        'name' => 'PLG_JLMSVIDEO_CLOUDFLARESTREAM',
    ],
    'externalvideo' => (object) ['enabled' => 1, 'params' => '{"password":"NO_LEAK_SENTINEL"}',
        'name' => 'PLG_JLMSVIDEO_EXTERNAL'],
    'badplugin' => (object) ['enabled' => 1, 'params' => '{malformed',
        'name' => '<script>secret</script>'],
], ['video_storage_root' => '/private/video', 'video_delivery_mode' => 'php_bounded']);
$localStates = array_column($readOnlyProviders, 'stateKey', 'key');
expect($localStates['youtube'] === 'COM_JLMS_READY', 'local enabled YouTube setup');
expect($localStates['vimeo'] === 'COM_JLMS_NOT_CONFIGURED', 'local disabled Vimeo playback');
expect($localStates['html5'] === 'COM_JLMS_READY', 'local HTML5 bounded setup');
expect(
    $localStates['cloudflarestream'] === 'COM_JLMS_NOT_CONFIGURED',
    'Cloudflare missing account and host fields must not appear configured'
);
expect(
    $localStates['externalvideo'] === 'COM_JLMS_PROVIDER_UNVERIFIED',
    'arbitrary external plugins are not executed'
);
expect(
    $localStates['badplugin'] === 'COM_JLMS_PROVIDER_UNVERIFIED',
    'untrusted malformed plugin config never executes code'
);
$localProjection = json_encode($readOnlyProviders, JSON_THROW_ON_ERROR);
expect(
    !str_contains($localProjection, 'NO_LEAK_SENTINEL')
    && !str_contains($localProjection, 'JLMS_SECRET_NEVER_PRINT_VALUE')
    && !str_contains($localProjection, 'script'),
    'SCR-16 provider config, secret references and untrusted markup must remain private'
);
$localNoStorage = \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::inspectLocal([
    'html5' => (object) ['enabled' => 1, 'params' => '{"playback_enabled":1}'],
], ['video_storage_root' => '', 'video_delivery_mode' => 'disabled']);
expect(
    (array_column($localNoStorage, 'stateKey', 'key')['html5'] ?? '') === 'COM_JLMS_NOT_CONFIGURED',
    'local HTML5 readiness requires supported delivery mode'
);
$registry = new VideoProviderRegistry();
$providerStatuses = \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::summarize([
    'youtube' => (object) ['enabled' => 1, 'name' => 'YouTube'],
    'vimeo' => (object) ['enabled' => 0, 'name' => 'Vimeo'],
    'cloudflarestream' => (object) ['enabled' => 1, 'name' => 'Cloudflare Stream'],
], [
    new ProviderDescriptor('youtube', 'PLUGIN_YOUTUBE', 1, true),
    new ProviderDescriptor('cloudflarestream', 'PLUGIN_CF', 1, false),
]);
// Untrusted extension descriptors must not leak raw fields via dashboard markup.
$unsafeProviders = \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::summarize([
    'customvideo' => (object) ['enabled' => 1, 'name' => 'raw-secret-token'],
    'token?raw-secret' => (object) ['enabled' => 1, 'name' => 'secret'],
], [
    new ProviderDescriptor('customvideo', 'private-token-value', 1, true),
]);
$unsafeKeys = array_column($unsafeProviders, 'labelKey', 'key');
expect(!array_key_exists('token?raw-secret', $unsafeKeys), 'unsafe video provider identifiers must be ignored');
expect(
    ($unsafeKeys['customvideo'] ?? null) === 'COM_JLMS_CONFIG_DIAGNOSTICS_UNKNOWN_LABEL',
    'untrusted video provider labels are masked'
);
$localizedProviders = \Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::summarize([
    'customvideo' => (object) ['enabled' => 1, 'name' => 'PLG_JLMSVIDEO_CUSTOM_TITLE'],
], []);
expect(
    (array_column($localizedProviders, 'labelKey', 'key')['customvideo'] ?? null) === 'PLG_JLMSVIDEO_CUSTOM_TITLE',
    'localized plugin labels stay available'
);
$providerStates = array_column($providerStatuses, 'stateKey', 'key');
expect($providerStates['youtube'] === 'COM_JLMS_READY', 'dashboard reports configured provider as ready');
expect($providerStates['vimeo'] === 'COM_JLMS_PROVIDER_DISABLED', 'dashboard reports installed disabled provider');
expect($providerStates['cloudflarestream'] === 'COM_JLMS_NOT_CONFIGURED', 'dashboard reports provider setup status');
expect($providerStates['html5'] === 'COM_JLMS_PROVIDER_NOT_INSTALLED', 'dashboard reports missing bundled provider');
foreach (
    [
    'COM_JLMS_PROVIDER_NOT_INSTALLED' => 'NOT_INSTALLED',
    'COM_JLMS_PROVIDER_DISABLED' => 'DISABLED',
    'COM_JLMS_PROVIDER_UNAVAILABLE' => 'UNAVAILABLE',
    'COM_JLMS_NOT_CONFIGURED' => 'NOT_CONFIGURED',
    'COM_JLMS_READY' => 'READY',
    ] as $state => $suffix
) {
    expect(\Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::guidanceKey($state)
        === 'COM_JLMS_PROVIDER_GUIDANCE_' . $suffix, 'video provider actionable guidance ' . $suffix);
}
expect(\Jlms\Component\Jlms\Administrator\Application\DashboardProviderStatus::guidanceKey('unexpected')
    === 'COM_JLMS_PROVIDER_GUIDANCE_UNKNOWN', 'unknown provider state requires neutral guidance');

$descriptor = new ProviderDescriptor('example', 'EXAMPLE', 1, false);
$created = 0;
$registry->register($descriptor, static function () use (&$created) {
    $created++;
    return new class () extends AbstractFoundationProvider {
        protected function key(): string
        {
            return 'example';
        }
    };
});
expect($created === 0, 'registration is lazy');
expect($registry->get('example') === $registry->get('example') && $created === 1, 'one adapter per request');
rejects(fn () => $registry->register($descriptor, fn () => null), 'duplicate provider rejected');
rejects(fn () => $registry->register(new ProviderDescriptor('newprovider', 'NEW', 2, true), fn ()
    => null), 'contract major mismatch rejected');
rejects(fn () => $registry->get('missing'), 'missing provider never falls back to public source');

// Joomla's shared provider event must continue after a registration fault.
// The direct public registry remains strict by default.
$isolated = new VideoProviderRegistry(isolateRegistrationErrors: true);
$isolated->register(new ProviderDescriptor('incompatible', 'NEW', 2, true), fn () => null);
$isolated->register($descriptor, fn () => $registry->get('example'));
$isolated->register($descriptor, fn () => null);
$isolated->register($descriptor, fn () => $registry->get('example'));
$isolated->register(new ProviderDescriptor('unrelated', 'OTHER', 1, true), static function () {
    return new class () extends AbstractFoundationProvider {
        protected function key(): string
        {
            return 'unrelated';
        }
    };
});
expect($isolated->registrationErrors() === [
    'incompatible' => 'PROVIDER_CONTRACT_MISMATCH',
    'example' => 'DUPLICATE_PROVIDER_KEY',
], 'faulty providers reported by stable safe reason');
expect(array_column($isolated->descriptors(), 'key') === ['unrelated'], 'only the unrelated provider remains');
expect($isolated->get('unrelated')->getDescriptor()->key === 'unrelated', 'later providers initialise normally');
rejects(fn () => $isolated->get('incompatible'), 'incompatible provider stays unavailable');
rejects(fn () => $isolated->get('example'), 'duplicate id cannot fall back to the first adapter');

$state = ['issued_ms' => 100000, 'spent_wall_ms' => 0, 'last_event_id' => 0, 'playing' => false];
$event = static fn (int $id, string $type, int $position, int $time, bool $playing = true, int $rate = 1000): array =>
    ['id' => $id, 'type' => $type, 'position_ms' => $position, 'client_ms' => $time, 'playing'
        => $playing, 'rate_milli' => $rate];
$consume = static fn (array $events, int $now = 110000): array
    => \Jlms\Component\Jlms\Administrator\Domain\VideoTelemetry::consume($state, $events, 10000, $now);
expect(
    $consume([$event(1, 'play', 0, 0), $event(2, 'position', 9000, 9000)])['intervals'] === [[0,9000]],
    'continuous 90 percent coverage'
);
expect($consume([$event(1, 'ended', 10000, 0, false)])['intervals'] === [], 'ended alone awards no coverage');
expect(
    $consume([$event(1, 'play', 0, 0), $event(2, 'position', 9000, 1000)])['intervals'] === [],
    'seek jump does not count'
);
expect(
    $consume([$event(1, 'play', 0, 0), $event(2, 'seeked', 9000, 9000)])['intervals'] === [],
    'explicit seek discards interval'
);
expect(
    $consume([$event(1, 'play', 0, 0), $event(2, 'position', 9000, 9000)], 100000)['intervals'] === [],
    'server time prevents instantaneous fabricated coverage'
);
expect(
    $consume(
        [$event(1, 'play', 0, 0, true, 2000), $event(2, 'position', 10000, 5000, true, 2000)],
        105000
    )['intervals'] === [[0,10000]],
    'two times speed costs actual wall time'
);
rejects(fn () => $consume([$event(1, 'play', 0, 0),$event(1, 'position', 1000, 1000)]), 'duplicate event id rejected');
rejects(fn () => $consume([$event(1, 'position', 10001, 0)]), 'out of duration sample rejected');
rejects(fn () => $consume([$event(1, 'play', 0, 0, true, 3000)]), 'unsupported playback rate rejected');
rejects(fn () => $consume(array_fill(0, 101, $event(1, 'play', 0, 0))), 'bounded event count');
require_once __DIR__ . '/../plugins/jlmsvideo/youtube/src/Provider/Provider.php';
require_once __DIR__ . '/../plugins/jlmsvideo/vimeo/src/Provider/Provider.php';
require_once __DIR__ . '/../plugins/jlmsvideo/html5/src/Provider/Provider.php';
require_once __DIR__ . '/../plugins/jlmsvideo/cloudflarestream/src/Provider/Provider.php';
$enabled = new \Jlms\Plugin\Jlmsvideo\Youtube\Provider\Provider(true);
$source = $enabled->normaliseSource(new SourceInput('https://youtu.be/dQw4w9WgXcQ'));
$caps = $enabled->getCapabilities($source);
expect($enabled->getDescriptor()->configured && $caps->position && $caps->duration && $caps
    ->seek, 'enabled YouTube declares tracked-learning capabilities');
expect($caps->speed && $caps->captions && !$caps->transcript && !$caps->expiringPlayback && !$caps
    ->download, 'YouTube reports adapter-supported optional capabilities only');
$vimeo = new \Jlms\Plugin\Jlmsvideo\Vimeo\Provider\Provider(true);
$vimeoSource = $vimeo->normaliseSource(new SourceInput('https://vimeo.com/123456789'));
$vimeoCaps = $vimeo->getCapabilities($vimeoSource);
expect($vimeoCaps->position && $vimeoCaps->duration && $vimeoCaps->seek && $vimeoCaps->speed && $vimeoCaps
    ->captions, 'Vimeo reports core, conditional speed and caption support');
$html5 = new \Jlms\Plugin\Jlmsvideo\Html5\Provider\Provider(true);
$html5Caps = $html5->getCapabilities(new \Jlms\Contracts\Video\VideoSource('html5', 'media.mp4', 1));
expect($html5Caps->position && $html5Caps->duration && $html5Caps->seek && $html5Caps->speed && $html5Caps
    ->captions, 'HTML5 reports native playback, speed and caption support');
$stream = new \Jlms\Plugin\Jlmsvideo\Cloudflarestream\Provider\Provider(
    ['playback_enabled' => 1, 'account_id' => str_repeat('a', 32), 'playback_domain'
        => 'customer-example.cloudflarestream.com',
        'site_host' => 'learn.example.com', 'api_token_ref' => 'stream-token', 'token_ttl_seconds'
            => 900, 'renew_before_seconds' => 120],
    static fn(string $reference): string => 'secret',
    static fn(): array => []
);
$streamSource = new \Jlms\Contracts\Video\VideoSource('cloudflarestream', str_repeat('b', 32), 1);
$streamCaps = $stream->getCapabilities($streamSource);
expect(
    $stream->getDescriptor()->configured && $streamCaps->position && $streamCaps->duration && $streamCaps->seek
    && !$streamCaps->speed && $streamCaps->captions && !$streamCaps->transcript && $streamCaps
        ->expiringPlayback && !$streamCaps->download,
    'Cloudflare Stream reports its configured API and playback capabilities'
);
$wrongProvider = $enabled->getCapabilities(new \Jlms\Contracts\Video\VideoSource('vimeo', '123456789', 1));
expect(
    !$wrongProvider->position && !$wrongProvider->duration && !$wrongProvider->seek && !$wrongProvider->speed
    && !$wrongProvider->captions && !$wrongProvider->expiringPlayback && !$wrongProvider->download,
    'provider does not claim capabilities for another provider source'
);
expect(
    !(new \Jlms\Plugin\Jlmsvideo\Youtube\Provider\Provider())->getCapabilities($source)->position,
    'disabled embed reports no active capabilities'
);
expect(
    !(new \Jlms\Plugin\Jlmsvideo\Html5\Provider\Provider())->getCapabilities(new \Jlms\Contracts\Video\VideoSource(
        'html5',
        'media.mp4',
        1
    ))->position,
    'disabled HTML5 reports no active capabilities'
);
$supportsTrackedLearning = static fn (\Jlms\Contracts\Video\VideoCapabilities $capabilities): bool =>
    $capabilities->position && $capabilities->duration && $capabilities->seek;
$optional = new \Jlms\Contracts\Video\VideoCapabilities(true, true, true, false, false, false, false, false);
expect($supportsTrackedLearning($optional), 'speed, captions and transcripts remain optional');
expect(
    !$supportsTrackedLearning(new \Jlms\Contracts\Video\VideoCapabilities(
        true,
        false,
        true,
        true,
        true,
        true,
        false,
        false
    )),
    'provider without duration cannot support tracked learning'
);
expect(
    !$supportsTrackedLearning(new \Jlms\Contracts\Video\VideoCapabilities(
        true,
        true,
        false,
        true,
        true,
        true,
        false,
        false
    )),
    'provider without seek cannot support tracked learning'
);
$playback = $enabled->createPlaybackDescriptor(
    $source,
    new \Jlms\Contracts\Video\PlaybackContext(1, 2, 3, 'it-IT', 0, 'grant', new \DateTimeImmutable())
);
expect($playback->playerOptions['reference'] === 'dQw4w9WgXcQ' && $playback
    ->playerOptions['autoplay'] === false, 'canonical whitelisted playback options');
expect(!(new \Jlms\Plugin\Jlmsvideo\Youtube\Provider\Provider())->getDescriptor()
    ->configured, 'embed disabled by default');
// PVD-04: both embed adapters expose the same explicit, non-secret options.
foreach ([[$enabled, $source], [$vimeo, $vimeoSource]] as [$adapter, $videoSource]) {
    $context = new \Jlms\Contracts\Video\PlaybackContext(1, 2, 3, 'it-IT', 0, 'grant', new \DateTimeImmutable());
    $options = $adapter->createPlaybackDescriptor($videoSource, $context)->playerOptions;
    $keys = array_keys($options);
    sort($keys);
    expect(
        $keys === ['autoplay', 'controls', 'locale', 'privacy_enhanced', 'reference'],
        'PVD-04 exact embed playback option keys'
    );
    rejects(fn () => $adapter->createPlaybackDescriptor(
        $videoSource,
        new \Jlms\Contracts\Video\PlaybackContext(1, 2, 3, 'it-IT', 0, '', new \DateTimeImmutable())
    ), 'PVD-04 embed refuses a missing authorisation grant');
}
require __DIR__ . '/local-video-managed.php';

echo json_encode(['unit_assertions' => $passed, 'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
