<?php

declare(strict_types=1);

namespace Joomla\CMS\Component\Router {
    // Minimal parent router fixture: native behavior remains a separate fallback.
    class RouterView
    {
        public $app;
        public $menu;
        public ?int $nativeItemid = null;

        public function preprocess($query)
        {
            if ($this->nativeItemid !== null && !isset($query['Itemid'])) {
                $query['Itemid'] = $this->nativeItemid;
            }

            return $query;
        }

        public function build(&$query)
        {
            return ['native-build'];
        }

        public function parse(&$segments)
        {
            return ['native-parse'];
        }
    }
}

namespace {
    require_once __DIR__ . '/helpers/core13-router-multilanguage.php';
    require_once __DIR__ . '/helpers/core13-router-language-helper.php';
    require_once dirname(__DIR__) . '/component/site/src/Service/Router.php';

    use Jlms\Component\Jlms\Site\Service\Router;

    $router = (new \ReflectionClass(Router::class))->newInstanceWithoutConstructor();
    $decoders = [
        'getCourseId', 'getCategoryId', 'getPathwayId',
        'getTeacherId', 'getTeachereditId', 'getClassroomId', 'getQuizId',
    ];
    $cases = [
        '42' => 42,
        '00042' => 42,
        '42:lezione-di-prova' => 42,
        '42:opera-à-italiana' => 42,
        '42-old-alias' => 42,
        (string) PHP_INT_MAX => PHP_INT_MAX,
        '0' => 0,
        '000' => 0,
        '-1' => 0,
        '+42' => 0,
        '42:' => 0,
        '42-' => 0,
        '42:alias:extra' => 0,
        '42:alias::extra' => 0,
        '42-alias:extra' => 0,
        '42:alias-altro' => 42,
        '42:alias/altro' => 0,
        '42:alias?foo=bar' => 0,
        '42:alias#fragment' => 0,
        '42:alias' . "\n" => 0,
        '42:alias' . "\0" => 0,
        '12.3' => 0,
        '12e3' => 0,
        (string) PHP_INT_MAX . '9' => 0,
        str_repeat('9', 100) => 0,
        '123abc' => 0,
    ];
    foreach ($decoders as $method) {
        foreach ($cases as $segment => $expected) {
            $actual = $router->{$method}($segment, []);
            if ($actual !== $expected) {
                throw new \RuntimeException($method . ': invalid segment '
                    . json_encode($segment) . ': expected ' . $expected . ', got ' . $actual);
            }
        }
        foreach ([null, [], new \stdClass()] as $segment) {
            if ($router->{$method}($segment, []) !== 0) {
                throw new \RuntimeException($method . ': non-scalar route segment accepted');
            }
        }
    }
    // Build the three simple numeric child routes: names and IDs round-trip.
    foreach (
        [
            'getTeacherSegment', 'getTeachereditSegment',
            'getClassroomSegment', 'getQuizSegment',
        ] as $method
    ) {
        $segment = $router->{$method}(42, []);
        if ($segment !== [42 => '42']) {
            throw new \RuntimeException($method . ': native numeric segment changed');
        }
    }
    $router->app = new class () {
        public bool $hasLanguage = true;

        public function getLanguage(): ?object
        {
            if (!$this->hasLanguage) {
                return null;
            }

            return new class () {
                public function getTag(): string
                {
                    return 'en-GB';
                }
            };
        }

        public function getIdentity(): object
        {
            return new class () {
                public function getAuthorisedViewLevels(): array
                {
                    return [1, 2];
                }
            };
        }
    };
    $router->menu = new class () {
        public $active;
        public array $available = [];

        public function getActive()
        {
            return $this->active;
        }

        public function getItem($id)
        {
            if ($id === $this->active->id) {
                return $this->active;
            }

            return $this->available[$id] ?? null;
        }

        public function getItems($attributes, $values): array
        {
            return array_values($this->available);
        }
    };
    $routes = [
        ['course', 'quiz', 42],
        ['courses', 'classroom', 42],
        ['categories', 'classroom', 42],
        ['category', 'classroom', 42],
        ['pathways', 'classroom', 42],
        ['pathway', 'classroom', 42],
        ['teacher', 'course', 42],
        ['teachers', 'course', 42],
        ['categories', 'course', 42],
        ['category', 'course', 42],
        ['pathways', 'course', 42],
        ['pathway', 'course', 42],
        ['course', 'lessonpreview', null],
        ['dashboard', 'mycourses', null],
        ['dashboard', 'mycertificates', null],
        ['courses', 'mycertificates', null],
        ['category', 'mycertificates', null],
        ['pathway', 'mycertificates', null],
        ['dashboard', 'preferences', null],
        ['mycertificates', 'quiz', 42],
        ['preferences', 'classroom', 42],
        ['teachers', 'quiz', 42],
        ['teacher', 'mycertificates', null],
        ['mycertificates', 'mycourses', null],
        ['pathway', 'teacher', 42],
        ['teachers', 'teacher', 42],
        ['teacher', 'teacheredit', 42],
    ];
    foreach ($routes as [$origin, $view, $id]) {
        $router->menu->active = (object) [
            'id' => 17, 'component' => 'com_jlms', 'access' => 2,
            'language' => 'en-GB', 'query' => ['view' => $origin, 'id' => 7],
        ];
        $query = ['option' => 'com_jlms', 'view' => $view, 'lesson_id' => 13, 'lang' => 'en'];
        if ($id !== null) {
            $query['id'] = $id;
        }
        $routed = $router->preprocess($query);
        if (($routed['Itemid'] ?? null) !== 17) {
            throw new \RuntimeException('Origin menu lost for ' . $view);
        }
        $segments = $router->build($routed);
        $expectedSegments = $id === null ? [$view] : [$view, (string) $id];
        $expectedQuery = $id === null ? ['view' => $view] : ['view' => $view, 'id' => $id];
        if ($segments !== $expectedSegments || ($routed['lesson_id'] ?? null) !== 13) {
            throw new \RuntimeException('Secondary route build failed for ' . $view);
        }
        if ($router->parse($segments) !== $expectedQuery || $segments !== []) {
            throw new \RuntimeException('Secondary route parse failed for ' . $view);
        }
        $router->menu->active->access = 9;
        if (isset($router->preprocess($query)['Itemid'])) {
            throw new \RuntimeException('Unauthorised menu inherited for ' . $view);
        }
        $router->menu->active->access = 2;
        $router->menu->active->language = 'it-IT';
        if (isset($router->preprocess($query)['Itemid'])) {
            throw new \RuntimeException('Wrong-language menu inherited for ' . $view);
        }
        $router->menu->active->language = 'en-GB';
        $bad = [$view, '42', 'extra'];
        if ($router->parse($bad) !== ['native-parse']) {
            throw new \RuntimeException('Malformed secondary route accepted for ' . $view);
        }
    }
    // A keyed menu is valid only for the same resource ID. Never reuse
    // a dedicated menu for another teacher, quiz, classroom, or editor route.
    foreach (['course', 'teacher', 'teacheredit', 'classroom', 'quiz'] as $view) {
        $source = (object) [
            'id' => 17,
            'component' => 'com_jlms',
            'access' => 2,
            'language' => 'en-GB',
            'query' => ['view' => $view, 'id' => 7],
        ];
        $target = (object) [
            'id' => 18,
            'component' => 'com_jlms',
            'access' => 2,
            'language' => 'en-GB',
            'query' => ['view' => $view, 'id' => 42],
        ];
        $router->menu->active = $source;
        $router->menu->available = [18 => $target];
        $router->nativeItemid = 18;
        $query = ['option' => 'com_jlms', 'view' => $view, 'id' => 42, 'lang' => 'en'];
        $routed = $router->preprocess($query + ['Itemid' => 17]);
        if (($routed['Itemid'] ?? null) !== 18) {
            throw new RuntimeException('Mismatched keyed menu was not replaced for ' . $view);
        }

        $router->menu->available = [17 => $source];
        $router->nativeItemid = 17;
        if (isset($router->preprocess($query)['Itemid'])) {
            throw new RuntimeException('Mismatched keyed menu was inherited for ' . $view);
        }
    }

    $router->menu->active->query = ['view' => 'teacher', 'id' => 42];
    $dedicated = ['view' => 'teacher', 'id' => 42, 'Itemid' => 17];
    if ($router->build($dedicated) !== ['native-build']) {
        throw new \RuntimeException('Dedicated matching teacher menu no longer uses native routing');
    }
    // Same teacher ID, distinct native menu layouts.
    $profileMenu = (object) [
        'id' => 31, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
        'query' => ['view' => 'teacher', 'id' => 42],
    ];
    $coursesMenu = (object) [
        'id' => 32, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
        'query' => ['view' => 'teacher', 'id' => 42, 'layout' => 'courses'],
    ];
    $router->menu->active = $coursesMenu;
    $router->menu->available = [31 => $profileMenu, 32 => $coursesMenu];
    $router->nativeItemid = 32;
    $query = ['option' => 'com_jlms', 'view' => 'teacher', 'id' => 42, 'lang' => 'en'];
    if (($router->preprocess($query)['Itemid'] ?? null) !== 31) {
        throw new RuntimeException('Courses-only menu displaced the full teacher profile');
    }
    $router->menu->active = $profileMenu;
    $router->nativeItemid = 31;
    $query['layout'] = 'courses';
    $routed = $router->preprocess($query + ['Itemid' => 31]);
    if (($routed['Itemid'] ?? null) !== 32 || $router->build($routed) !== ['native-build']) {
        throw new RuntimeException('Wrong layout menu displaced the courses-only teacher menu');
    }
    $coursesMenu->access = 9;
    if (isset($router->preprocess($query)['Itemid'])) {
        throw new RuntimeException('Restricted teacher courses menu was inherited');
    }
    $coursesMenu->access = 2;
    $coursesMenu->language = 'it-IT';
    if (isset($router->preprocess($query)['Itemid'])) {
        throw new RuntimeException('Wrong-language teacher courses menu was inherited');
    }
    // #1378: a card in the teachers directory prefers the exact, accessible profile menu.
    $directory = (object) [
        'id' => 33, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
        'query' => ['view' => 'teachers'],
    ];
    $coursesMenu->language = 'en-GB';
    $router->menu->active = $directory;
    $router->menu->available = [32 => $coursesMenu, 31 => $profileMenu];
    $router->nativeItemid = 33;
    $directoryQuery = ['option' => 'com_jlms', 'view' => 'teacher', 'id' => 42, 'lang' => 'en'];
    foreach ([$directoryQuery, $directoryQuery + ['Itemid' => 33]] as $candidate) {
        $routed = $router->preprocess($candidate);
        if (($routed['Itemid'] ?? null) !== 31 || $router->build($routed) !== ['native-build']) {
            throw new \RuntimeException('Teacher directory did not use the dedicated profile menu');
        }
    }
    // Links from all native screens must prefer the same profile menu, even when
    // the layout carries the originating Itemid explicitly.
    $origins = [
        'courses', 'course', 'category', 'categories', 'pathways', 'pathway',
        'classroom', 'dashboard', 'mycourses', 'quiz', 'teacheredit',
    ];
    foreach ($origins as $originView) {
        $origin = (object) [
            'id' => 34, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
            'query' => ['view' => $originView, 'id' => 42],
        ];
        $router->menu->active = $origin;
        $router->menu->available = [34 => $origin, 32 => $coursesMenu, 31 => $profileMenu];
        $router->nativeItemid = 34;
        foreach ([$directoryQuery, $directoryQuery + ['Itemid' => 34]] as $candidate) {
            $routed = $router->preprocess($candidate);
            if (($routed['Itemid'] ?? null) !== 31 || $router->build($routed) !== ['native-build']) {
                throw new \RuntimeException('Teacher link did not select its profile from ' . $originView);
            }
        }
        $profileMenu->access = 9;
        if (($router->preprocess($directoryQuery)['Itemid'] ?? null) !== 34) {
            throw new \RuntimeException('Inaccessible profile displaced original context ' . $originView);
        }
        $profileMenu->access = 2;
    }
    $router->menu->active = $directory;
    $router->menu->available = [32 => $coursesMenu, 31 => $profileMenu];
    $router->nativeItemid = 33;
    $profileMenu->access = 9;
    if (($router->preprocess($directoryQuery)['Itemid'] ?? null) !== 33) {
        throw new \RuntimeException('Inaccessible profile displaced the directory fallback');
    }
    $profileMenu->access = 2;
    $profileMenu->language = 'it-IT';
    if (($router->preprocess($directoryQuery)['Itemid'] ?? null) !== 33) {
        throw new \RuntimeException('Wrong-language profile displaced the directory fallback');
    }
    $profileMenu->language = 'en-GB';
    $directoryQuery['id'] = 7;
    if (($router->preprocess($directoryQuery)['Itemid'] ?? null) !== 33) {
        throw new \RuntimeException('A dedicated menu displaced an unrelated teacher route');
    }

    // #1937: personal-area cross-links prefer the dedicated My courses menu.
    $myCoursesAll = (object) [
        'id' => 35, 'component' => 'com_jlms', 'access' => 2, 'language' => '*',
        'query' => ['view' => 'mycourses'],
    ];
    $myCoursesEnglish = (object) [
        'id' => 36, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
        'query' => ['view' => 'mycourses'],
    ];
    $myCoursesQuery = ['option' => 'com_jlms', 'view' => 'mycourses', 'lang' => 'en'];
    foreach (['mycertificates', 'preferences', 'dashboard'] as $originView) {
        $origin = (object) [
            'id' => 37, 'component' => 'com_jlms', 'access' => 2, 'language' => 'en-GB',
            'query' => ['view' => $originView],
        ];
        $router->menu->active = $origin;
        $router->menu->available = [35 => $myCoursesAll, 36 => $myCoursesEnglish, 37 => $origin];
        $router->nativeItemid = 37;
        if ($originView === 'dashboard') {
            if (($router->preprocess($myCoursesQuery)['Itemid'] ?? null) !== 37) {
                throw new \RuntimeException('Dashboard must keep the original menu context');
            }
            continue;
        }
        foreach ([$myCoursesQuery, $myCoursesQuery + ['Itemid' => 37]] as $input) {
            $routed = $router->preprocess($input);
            if (($routed['Itemid'] ?? null) !== 36 || $router->build($routed) !== ['native-build']) {
                throw new \RuntimeException('Missing dedicated My courses route from ' . $originView);
            }
        }
        if (($router->preprocess($myCoursesQuery + ['Itemid' => 35])['Itemid'] ?? null) !== 35) {
            throw new \RuntimeException('Explicit My courses menu must be respected');
        }
        $myCoursesEnglish->access = 9;
        if (($router->preprocess($myCoursesQuery)['Itemid'] ?? null) !== 35) {
            throw new \RuntimeException('Missing accessible all-language fallback from ' . $originView);
        }
        $myCoursesEnglish->access = 2;
        $myCoursesEnglish->language = 'it-IT';
        unset($router->menu->available[35]);
        $routed = $router->preprocess($myCoursesQuery);
        if (($routed['Itemid'] ?? null) !== 37 || $router->build($routed) !== ['mycourses']) {
            throw new \RuntimeException('Missing origin fallback from ' . $originView);
        }
        $myCoursesEnglish->language = 'en-GB';
    }

    // A homepage or external menu must not win when an eligible JD Learn menu exists.
    $router->menu->active = (object) [
        'id' => 1, 'component' => 'com_content', 'access' => 1,
        'language' => '*', 'query' => ['view' => 'featured'],
    ];
    $router->menu->available = [
        20 => (object) [
            'id' => 20, 'component' => 'com_jlms', 'access' => 9,
            'language' => 'en-GB', 'query' => ['view' => 'mycertificates'],
        ],
        21 => (object) [
            'id' => 21, 'component' => 'com_jlms', 'access' => 2,
            'language' => 'it-IT', 'query' => ['view' => 'dashboard'],
        ],
        22 => (object) [
            'id' => 22, 'component' => 'com_jlms', 'access' => 2,
            'language' => 'en-GB', 'query' => ['view' => 'course', 'id' => 7],
        ],
    ];
    $query = ['option' => 'com_jlms', 'view' => 'mycertificates', 'lang' => 'en'];
    foreach ([$query, $query + ['Itemid' => 1]] as $input) {
        $routed = $router->preprocess($input);
        if (($routed['Itemid'] ?? null) !== 22 || $router->build($routed) !== ['mycertificates']) {
            throw new \RuntimeException('Certificate link lost its eligible single-course context');
        }
    }
    // A native dedicated menu must not replace the valid originating menu.
    $router->menu->active = $router->menu->available[22];
    $router->menu->available[23] = (object) [
        'id' => 23, 'component' => 'com_jlms', 'access' => 2,
        'language' => 'en-GB', 'query' => ['view' => 'mycertificates'],
    ];
    $router->nativeItemid = 23;
    foreach ([$query, $query + ['Itemid' => 20], $query + ['Itemid' => 21]] as $input) {
        $routed = $router->preprocess($input);
        if (($routed['Itemid'] ?? null) !== 22 || $router->build($routed) !== ['mycertificates']) {
            throw new \RuntimeException('Valid origin was replaced by native lookup or invalid explicit menu');
        }
    }
    $routed = $router->preprocess($query + ['Itemid' => 23]);
    if (($routed['Itemid'] ?? null) !== 23 || $router->build($routed) !== ['native-build']) {
        throw new \RuntimeException('Explicit valid dedicated menu no longer wins');
    }
    $router->menu->active = (object) [
        'id' => 1, 'component' => 'com_content', 'access' => 1,
        'language' => '*', 'query' => ['view' => 'featured'],
    ];
    if (($router->preprocess($query)['Itemid'] ?? null) !== 23) {
        throw new \RuntimeException('Dedicated menu not selected when origin is foreign');
    }
    $router->menu->available = [];
    $router->nativeItemid = 1;
    if (isset($router->preprocess($query + ['Itemid' => 1])['Itemid'])) {
        throw new \RuntimeException('Foreign homepage restored by non-strict native MenuRules');
    }
    $router->nativeItemid = null;
    $router->app->hasLanguage = false;
    $query = ['option' => 'com_jlms', 'view' => 'mycertificates'];
    if ($router->build($query) !== ['native-build']) {
        throw new \RuntimeException('Menu-less CLI URL no longer uses the native router');
    }
    echo 'SECDEV-02 CORE-13: ' . count($decoders)
        . ' route decoders, positive/negative fixtures and numeric round-trips: OK' . PHP_EOL;
}
