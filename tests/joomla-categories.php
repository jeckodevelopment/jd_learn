<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/joomla-categories.functions.php';


/* Run after Joomla's CLI installer and extension:install in an isolated CI site. */

$root = realpath($argv[1] ?? "");
if (!$root || getenv("JLMS_TEST_DISPOSABLE") !== "1") {
    throw new \RuntimeException("Disposable Joomla site required.");
}
// Only the parent configures the fixture; workers must not mutate shared plugin settings.
if (($argv[2] ?? "") !== "worker") {
    $fixtureDb = new \PDO(getenv("JLMS_TEST_DSN"), getenv("JLMS_TEST_USER"), getenv("JLMS_TEST_PASSWORD"), [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
    ]);
    $plugin = $fixtureDb
        ->query(
            "SELECT enabled, params FROM joomla_extensions WHERE type='plugin' " .
                "AND folder='system' AND element='languagefilter'",
        )
        ->fetch(\PDO::FETCH_ASSOC);
    $fixtureDb->exec(
        "UPDATE joomla_extensions SET enabled=1, " .
            "params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.item_associations',1" .
                ") WHERE type='plugin' AND folder='system' AND element='languagefilter'",
    );
    register_shutdown_function(static function () use ($fixtureDb, $plugin): void {
        $statement = $fixtureDb->prepare(
            "UPDATE joomla_extensions SET enabled=?, params=? WHERE " .
                "type='plugin' AND folder='system' AND element='languagefilter'",
        );
        $statement->execute([$plugin["enabled"], $plugin["params"]]);
    });
}

// Simulate the web request context required by AdministratorApplication in a CLI smoke test.
$_SERVER["HTTP_HOST"] = "localhost";
$_SERVER["SERVER_NAME"] = "localhost";
$_SERVER["SERVER_PORT"] = "80";
$_SERVER["REQUEST_METHOD"] = "GET";
$_SERVER["REQUEST_URI"] = "/administrator/index.php?option=com_jlms";
$_SERVER["SCRIPT_NAME"] = "/administrator/index.php";
$_SERVER["PHP_SELF"] = "/administrator/index.php";
$_SERVER["SCRIPT_FILENAME"] = $root . "/administrator/index.php";

require_once __DIR__ . '/helpers/joomla-categories.bootstrap-defines-01.php';
require $root . "/administrator/includes/defines.php";
require $root . "/administrator/includes/framework.php";

require_once __DIR__ . '/helpers/joomla-categories.bootstrap-defines-02.php';

use Joomla\CMS\Access\Access;
use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Jlms\Contracts\Event\RegisterVideoProvidersEvent;
use Jlms\Contracts\Video\VideoProviderRegistry;

$container = Factory::getContainer();
$container
    ->alias("session.web", "session.web.administrator")
    ->alias("session", "session.web.administrator")
    ->alias(Session::class, "session.web.administrator")
    ->alias(SessionInterface::class, "session.web.administrator");
$app = $container->get(AdministratorApplication::class);
Factory::$application = $app;
$app->loadLanguage(
    $container->get(\Joomla\CMS\Language\LanguageFactoryInterface::class)->createLanguage("en-GB", false),
);
$app->createExtensionNamespaceMap();
$db = $container->get(DatabaseInterface::class);
$userId = (int) $db->setQuery("SELECT id FROM #__users WHERE username = 'cioperator'")->loadResult();
if (!$userId) {
    throw new \RuntimeException("Test Joomla operator missing.");
}
$app->loadIdentity($container->get(UserFactoryInterface::class)->loadUserById($userId));
$component = $app->bootComponent("com_jlms");
$factory = $component->getMVCFactory();

$checks = 0;

// Joomla com_categories selects category.<extension suffix> for split taxonomies.
$categoryAccessXml = JPATH_ADMINISTRATOR . '/components/com_jlms/access.xml';
$categoryActions = static function (string $section) use ($categoryAccessXml): array {
    $actions = Access::getActionsFromFile($categoryAccessXml, "/access/section[@name='" . $section . "']/");

    return array_map(static fn (object $action): array => [$action->name, $action->title], $actions ?: []);
};
$genericCategoryActions = $categoryActions('category');
catExpect(in_array(['core.edit', 'JACTION_EDIT'], $genericCategoryActions, true), 'generic category actions retained');
foreach (['course', 'pathway', 'question', 'teacher'] as $suffix) {
    catExpect(
        $categoryActions('category.' . $suffix) === $genericCategoryActions,
        "native category rules expose the existing actions for com_jlms." . $suffix,
    );
}



// Real Joomla class loading, negative dispatch without constructor side effects:
// unrelated tasks must 404 *before* BaseController can route inherited methods.
$controllerClass = \Jlms\Component\Jlms\Administrator\Controller\CategoryreassignmentController::class;
$guardedController = (new \ReflectionClass($controllerClass))->newInstanceWithoutConstructor();
// Dispatch now sets the same private cache policy as a real MVC request.
(new \ReflectionProperty($controllerClass, 'app'))->setValue($guardedController, $app);
foreach (["display", "save", "delete", "purge", "getModel", "__construct", "reassignother"] as $badTask) {
    $denied = false;
    try {
        $guardedController->execute($badTask);
    } catch (\RuntimeException $error) {
        $denied = $error->getCode() === 404;
    }
    catExpect($denied, "category reassignment exposed unauthorized controller task: " . $badTask);
}

$catalog = $component->getCatalogService();
$guest = new \Joomla\CMS\User\User();
$actor = $app->getIdentity();
$helper = $component->getAssociationsExtension();
$fixturePath = dirname($root) . "/categories-fixture.json";
if (($argv[2] ?? "") === "retained") {
    $f = json_decode(file_get_contents($fixturePath), true, 16, JSON_THROW_ON_ERROR);
    catExpect(
        (int) $helper->getAssociations("course.category", $f["en"])["it-IT"]->id === $f["it"],
        "native category translation retained",
    );
    catExpect(
        (int) $catalog->category($guest, "en-GB", $f["child"])->parent_id === $f["en"],
        "native hierarchy retained",
    );
    catExpect((int) $catalog->course($guest, "en-GB", $f["course"])->catid === $f["child"], "course taxonomy retained");
    echo json_encode(["category_retention_checks" => $checks, "status" => "passed"], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit();
}
$app->getInput()->set("extension", "com_jlms.course");
$saveCategory = static function (array $data) use ($app): int {
    $model = $app
        ->bootComponent("com_categories")
        ->getMVCFactory()
        ->createModel("Category", "Administrator", ["ignore_request" => true]);
    $model->setState("category.extension", $data["extension"] ?? "com_jlms.course");
    $model->setState("category.component", "com_jlms");
    $model->setState("category.section", "course");
    if (
        !$model->save(
            $data + [
                "id" => 0,
                "parent_id" => 1,
                "extension" => "com_jlms.course",
                "published" => 1,
                "language" => "*",
                "access" => 1,
                "description" => "",
            ],
        )
    ) {
        throw new \RuntimeException("Native category save failed: " . $model->getError());
    }
    return (int) $model->getState("category.id");
};
$en = $saveCategory([
    "title" => "Taxonomy English",
    "alias" => "taxonomy-en",
    "language" => "en-GB",
    "description" => "<p>Category presentation</p><script>UNSAFE_CATEGORY_SCRIPT</script>",
]);
$it = $saveCategory([
    "title" => "Tassonomia italiana",
    "alias" => "taxonomy-it",
    "language" => "it-IT",
    "associations" => ["en-GB" => $en],
]);
$child = $saveCategory([
    "title" => "Visible taxonomy child",
    "alias" => "taxonomy-child",
    "parent_id" => $en,
    "language" => "en-GB",
]);
$hidden = $saveCategory([
    "title" => "HIDDEN_TAXONOMY_CHILD",
    "alias" => "taxonomy-hidden",
    "parent_id" => $en,
    "access" => 2,
]);
$unpublished = $saveCategory([
    "title" => "UNPUBLISHED_TAXONOMY_CHILD",
    "alias" => "taxonomy-unpublished",
    "parent_id" => $en,
    "published" => 0,
]);
$wrongLanguage = $saveCategory([
    "title" => "WRONG_LANGUAGE_TAXONOMY_CHILD",
    "alias" => "taxonomy-language",
    "parent_id" => $en,
    "language" => "it-IT",
]);

// CORE-11: category descriptions use the same native content-plugin pipeline
// only after the public category projection has applied visibility and language.
$preparedCategoryEvents = [];
$app->getDispatcher()->addListener(
    'onContentPrepare',
    static function (\Joomla\CMS\Event\Content\ContentPrepareEvent $event) use (&$preparedCategoryEvents, $en): void {
        if ($event->getContext() !== 'com_jlms.category') {
            return;
        }
        $item = $event->getItem();
        $preparedCategoryEvents[] = [(int) $item->id, $event->getContext()];
        $item->text = str_replace(
            'CI_PUBLIC_CATEGORY_PLUGIN_MARKER',
            '<strong>PREPARED_CATEGORY_MARKER</strong><script>CI_PUBLIC_CATEGORY_SCRIPT</script>',
            $item->text
        );
    }
);
$publicCategory = $catalog->category($guest, "en-GB", $en);
$preparedCategory = \Jlms\Component\Jlms\Site\Helper\PublicContentPreparation::html(
    'com_jlms.category',
    $en,
    '<p>CI_PUBLIC_CATEGORY_PLUGIN_MARKER</p><script>CI_CATEGORY_INPUT_SCRIPT</script>',
    $publicCategory
);
catExpect(
    $preparedCategoryEvents === [[$en, 'com_jlms.category']]
        && str_contains($preparedCategory, '<strong>PREPARED_CATEGORY_MARKER</strong>')
        && !str_contains($preparedCategory, '<script>'),
    'CORE-11: visible category descriptions dispatch Joomla content plugins and reapply the HTML allowlist'
);
$grandchild = $saveCategory([
    "title" => "HIDDEN_TAXONOMY_GRANDCHILD",
    "alias" => "taxonomy-grandchild",
    "parent_id" => $hidden,
]);
$visibleDeep = $saveCategory([
    "title" => "Visible nested taxonomy grandchild",
    "alias" => "taxonomy-visible-grandchild",
    "parent_id" => $child,
    "language" => "en-GB",
]);
$otherSection = $saveCategory([
    "title" => "PRIVATE_QUESTION_CATEGORY",
    "alias" => "taxonomy-question",
    "extension" => "com_jlms.question",
]);
catExpect(
    $helper->getTypeTables("course.category")["a"] === "#__categories",
    "native manager category type registered",
);
catExpect(
    (int) $helper->getAssociations("course.category", $en)["it-IT"]->id === $it,
    "section-scoped core category association",
);
catExpect(
    $helper->getItem("course.category", $otherSection) === null &&
        $helper->getAssociations("course.category", $otherSection) === [],
    "question taxonomy excluded from course association helper",
);
catExpect(
    catHidden(1) &&
        catHidden($hidden) &&
        catHidden($unpublished) &&
        catHidden($wrongLanguage) &&
        catHidden($grandchild) &&
        catHidden($otherSection),
    "root, section, language and ancestor access denied",
);
$app->loadIdentity($guest);
// CORE-07: both the Joomla ListModel result cache and the catalog's
// category-choice memoization must follow the active identity.
$catalogModel = $factory->createModel("Courses", "Site", ["ignore_request" => true]);
$catalogStoreId = new \ReflectionMethod($catalogModel, "getStoreId");
$guestCatalogKey = $catalogStoreId->invoke($catalogModel, "course-list");
$catalogModel->getCategories();
$categoryCacheKey = new \ReflectionProperty($catalogModel, "visibleCatalogCategoriesKey");
$guestCategoriesKey = $categoryCacheKey->getValue($catalogModel);
$app->loadIdentity($actor);
$editorCatalogKey = $catalogStoreId->invoke($catalogModel, "course-list");
$catalogModel->getCategories();
$editorCategoriesKey = $categoryCacheKey->getValue($catalogModel);
catExpect(
    $guestCatalogKey !== $editorCatalogKey,
    "CORE-07: catalog ListModel cache is isolated by Joomla identity"
);
catExpect(
    $guestCategoriesKey !== $editorCategoriesKey,
    "CORE-07: catalog category choices invalidate on Joomla identity change"
);
$app->loadIdentity($guest);
catExpect(
    $catalogStoreId->invoke($catalogModel, "course-list") === $guestCatalogKey,
    "CORE-07: catalog ListModel cache key is stable after returning to guest"
);
$catalogModel->getCategories();
catExpect(
    $categoryCacheKey->getValue($catalogModel) === $guestCategoriesKey,
    "CORE-07: category-choice cache context is restored for guest"
);
$model = $factory->createModel("Categories", "Site", ["ignore_request" => true]);
$model->setState("filter.parent_id", $en);
$model->setState("list.limit", 20);
$model->setState("list.start", 0);
// CORE-03: Joomla ListModel must never share an ACL-filtered query result
// between identities using the same category state in one request lifecycle.
$storeId = new \ReflectionMethod($model, "getStoreId");
$guestCacheKey = $storeId->invoke($model, "category-list");
$app->loadIdentity($actor);
$editorCacheKey = $storeId->invoke($model, "category-list");
catExpect(
    $guestCacheKey !== $editorCacheKey,
    "CORE-03: category ListModel cache keys isolate guest and editorial identities"
);
$app->loadIdentity($guest);
catExpect(
    $storeId->invoke($model, "category-list") === $guestCacheKey,
    "CORE-03: category ListModel cache key remains stable for the same identity"
);
$ids = array_map(static fn($c) => (int) $c->id, $model->getItems());
catExpect($ids === [$child] && (int) $model->getTotal() === 1, "hidden children do not affect list or count");
catExpect(count($catalog->categoryPath($guest, "en-GB", $child)) === 2, "visible native ancestor path");
catExpect(
    array_map(static fn (object $entry): int => (int) $entry->id, $catalog
        ->categoryPath($guest, "en-GB", $visibleDeep)) === [$en, $child, $visibleDeep],
    "CORE-01: full three-level native ancestor order and IDs preserved"
);
$update = static function (int $id, array $fields) use ($db): void {
    $record = (object) (["id" => $id] + $fields);
    $db->updateObject("#__categories", $record, "id", true);
};
foreach ([["access", 2], ["published", 0], ["language", "it-IT"]] as [$field, $value]) {
    $update($en, [$field => $value]);
    catExpect(catHidden($child), "ancestor " . $field . " hides direct child URL");
    catExpect(catHidden($visibleDeep), "CORE-01: ancestor " . $field . " hides nested descendant");
    $update($en, [
        $field => match ($field) {
            "access", "published" => 1,
            default => "en-GB",
        },
    ]);
}
catExpect(!catHidden($child), "restored access current without shared category cache");
catExpect(!catHidden($visibleDeep), "CORE-01: restoring ancestors reopens nested direct category URL");
$app->loadIdentity($actor);
// A native move under a restricted ancestor must hide an otherwise public child.
$move = new \Joomla\CMS\Table\Category($db);
$move->load($child);
$move->setLocation($hidden, "last-child");
if (!$move->store()) {
    throw new \RuntimeException("Native move failed");
}
catExpect(catHidden($child), "native category move changes current inherited visibility");
catExpect(catHidden($visibleDeep), "CORE-01: native subtree move rechecks descendant ACL");
$move->load($child);
$move->setLocation($en, "last-child");
if (!$move->store()) {
    throw new \RuntimeException("Native move restore failed");
}
catExpect(!catHidden($child), "native move restore reflected");
catExpect(
    array_map(static fn (object $entry): int => (int) $entry->id, $catalog
        ->categoryPath($guest, "en-GB", $visibleDeep)) === [$en, $child, $visibleDeep],
    "CORE-01: moving native subtree back restores original ancestor ordering"
);
$createCourse = static function (int $catid, string $tag, string $alias) use ($factory, $component, $actor, $db): int {
    $model = $factory->createModel("Course", "Administrator", ["ignore_request" => true]);
    if (
        !$model->save([
            "id" => 0,
            "title" => $alias,
            "alias" => $alias,
            "catid" => $catid,
            "language" => $tag,
            "catalog_access" => 1,
            "content_access" => 2,
            "enrollment_mode" => "auto",
            "presentation_description" => "<p>Course presentation for the publication fixture.</p>",
            "summary" => "Category course summary",
            "revision" => 1,
        ])
    ) {
        throw new \RuntimeException($model->getError());
    }
    $course = (int) $model->getState("course.id");
    $authoring = $component->getCurriculumService();
    $version = $authoring->createDraft($actor, $course, 1);
    $scope = static fn() => [
        "course_id" => $course,
        "version_id" => $version,
        "expected_version_revision" => (int) $db
            ->setQuery("SELECT revision FROM #__jlms_course_versions WHERE id=" . $version)
            ->loadResult(),
    ];
    $module = $authoring->saveModule($actor, $scope() + ["id" => 0, "title" => "Category chapter"]);
    $authoring->saveLesson(
        $actor,
        $scope() + [
            "id" => 0,
            "module_id" => $module,
            "title" => "Category lesson",
            "kind" => "text",
            "required" => "1",
            "body" => "<p>PRIVATE_CATEGORY_LESSON</p>",
        ],
    );
    $publication = $component->getPublicationService();
    $choices = $publication->transitions($actor, $course);
    $publication->transition(
        $actor,
        $course,
        $version,
        (int) $db->setQuery("SELECT revision FROM #__jlms_courses WHERE id=" . $course)->loadResult(),
        $scope()["expected_version_revision"],
        (int) $choices[0]->id,
    );
    return $course;
};
$course = $createCourse($child, "en-GB", "taxonomy-visible-course");
$italianCourse = $createCourse($it, "it-IT", "taxonomy-corso-italiano");
$hiddenCourse = $createCourse($hidden, "en-GB", "HIDDEN_TAXONOMY_COURSE");

 // SCR-01: the same SQL visibility policy must remove restricted, unpublished
 // and foreign-language courses from ALL guest catalogue result variants,
 // including a forged search for the exact hidden promotional title.
$guestCatalog = $catalog->query($guest, 'en-GB')->clear('select')->select('c.id');
$catalogIds = array_map('intval', $db->setQuery($guestCatalog, 0, 50)->loadColumn());
catExpect(
    !in_array($hiddenCourse, $catalogIds, true)
    && !in_array($italianCourse, $catalogIds, true),
    'SCR-01: guest catalogue excludes hidden category and wrong-language promotional results'
);
$privateTitleSearch = '%HIDDEN_TAXONOMY_COURSE%';
$guestSearch = $catalog->query($guest, 'en-GB')->clear('select')->select('c.id')
    ->where('c.title LIKE :scrPrivateSearch')->bind(':scrPrivateSearch', $privateTitleSearch);
catExpect(
    $db->setQuery($guestSearch, 0, 50)->loadColumn() === [],
    'SCR-01: a forged search for a hidden course title does not expose its promotional record'
);

/*
 * CORE-14/01/07: test the real Finder adapter's SQL eligibility against
 * ACL, state and language changes, including an otherwise valid child below
 * an inaccessible parent. This checks candidates without mutating Joomla's
 * shared Finder index or pretending a full reindex was run.
 */
$finderPlugin = new \ReflectionClass(\Jlms\Plugin\Finder\Jlms\Extension\Jlms::class);
$finder = $finderPlugin->newInstanceWithoutConstructor();
$finder->setDatabase($db);
$finderSelect = new \ReflectionMethod($finder, 'getListQuery');
$finderEligible = static function () use ($db, $finder, $finderSelect, $course): bool {
    $query = $finderSelect->invoke($finder)->where('a.id = ' . (int) $course);
    return (bool) $db->setQuery($query, 0, 1)->loadResult();
};
$db->setQuery('UPDATE #__jlms_courses SET content_access=1 WHERE id=' . $course)->execute();
// The publication service records publish_up on the newly published fixture.
// Once that opening has been reached and no close is configured, Finder can index the course.
catExpect($finderEligible(), 'CORE-14: first publication is eligible in Finder after opening');
$db->setQuery('UPDATE #__jlms_courses SET publish_up=NULL WHERE id=' . $course)->execute();
// CORE-03: revoke ancestor visibility and verify all public projections in
// the same Joomla application: direct course, enrolled delivery, category
// browsing and catalog filter options. No stale privilege from prior reads.
$directCategoryCourse = static function (bool $enrolled) use ($catalog, $guest, $course): bool {
    try {
        if ($enrolled) {
            $catalog->enrolledCourse($guest, "en-GB", $course);
        } else {
            $catalog->course($guest, "en-GB", $course);
        }
        return true;
    } catch (\RuntimeException $error) {
        if ($error->getCode() !== 404) {
            throw $error;
        }
        return false;
    }
};
$categoryChoiceAvailable = static function () use ($catalog, $guest, $child): bool {
    return isset($catalog->publicCourseCategories($guest, "en-GB")[$child]);
};
catExpect(
    $directCategoryCourse(false) && $directCategoryCourse(true) && $categoryChoiceAvailable(),
    "CORE-03: initial catalog, enrolled projection and category choices visible"
);
$ancestorRevocations = [
    ["access", 2, 1],
    ["published", 0, 1],
    ["language", "it-IT", "en-GB"],
];
foreach ($ancestorRevocations as [$name, $deny, $allow]) {
    $update($en, [$name => $deny]);
    catExpect(
        !$directCategoryCourse(false) && !$directCategoryCourse(true)
        && !$categoryChoiceAvailable() && catHidden($visibleDeep),
        "CORE-01/03: " . $name . " withdrawal propagates across all live public projections"
    );
    $update($en, [$name => $allow]);
    catExpect(
        $directCategoryCourse(false) && $directCategoryCourse(true)
        && $categoryChoiceAvailable() && !catHidden($visibleDeep),
        "CORE-03: restoring " . $name . " propagates without stale category caches"
    );
}

// EDGE-14: a physically missing reference must fail closed even for an
// already published course, including the direct enrolled projection.
$referenceDiagnostics = \Jlms\Component\Jlms\Administrator\Application\CourseReferenceDiagnostics::class;
$initialReferenceDiagnostic = $referenceDiagnostics::hasInvalid($db);
foreach (['catid' => $child, 'catalog_access' => 1, 'content_access' => 1] as $field => $original) {
    // Simulate an orphan from a damaged installation on this disposable connection.
    // Normal writes are protected by the course/category foreign key.
    $db->setQuery('SET FOREIGN_KEY_CHECKS=0')->execute();
    try {
        $db->setQuery('UPDATE #__jlms_courses SET ' . $field . '=2147483647 WHERE id=' . $course)->execute();
    } finally {
        $db->setQuery('SET FOREIGN_KEY_CHECKS=1')->execute();
    }
    try {
        catExpect(
            !$directCategoryCourse(false) && !$directCategoryCourse(true) && !$categoryChoiceAvailable(),
            'EDGE-14: missing ' . $field . ' hides catalogue, enrolled delivery and category choices'
        );
        catExpect(
            $referenceDiagnostics::hasInvalid($db),
            'EDGE-14: diagnostics detects the missing ' . $field . ' reference'
        );
    } finally {
        $db->setQuery('UPDATE #__jlms_courses SET ' . $field . '=' . (int) $original
            . ' WHERE id=' . $course)->execute();
    }
    catExpect(
        $directCategoryCourse(false) && $directCategoryCourse(true) && $categoryChoiceAvailable(),
        'EDGE-14: restoring ' . $field . ' restores the original published course'
    );
}
$update($child, ['access' => 2147483647]);
try {
    catExpect(
        !$directCategoryCourse(false) && !$directCategoryCourse(true) && !$categoryChoiceAvailable()
        && $referenceDiagnostics::hasInvalid($db),
        'EDGE-14: a missing native category access level hides the course and is diagnosed'
    );
} finally {
    $update($child, ['access' => 1]);
}
catExpect($directCategoryCourse(false) && $directCategoryCourse(true), 'EDGE-14: restored category level works');
catExpect(
    $referenceDiagnostics::hasInvalid($db) === $initialReferenceDiagnostic,
    'EDGE-14: restoring references returns diagnostics to the original state'
);

$finderFixture = $db->setQuery(
    'SELECT c.id, c.state, c.catalog_access, c.content_access, c.publish_up, c.publish_down,'
    . ' c.language, c.current_version_id, v.status AS version_status,'
    . ' cat.id AS category_id, cat.published AS category_published,'
    . ' cat.access AS category_access, cat.language AS category_language'
    . ' FROM #__jlms_courses c LEFT JOIN #__jlms_course_versions v'
    . ' ON v.id=c.current_version_id'
    . ' LEFT JOIN #__categories cat ON cat.id=c.catid WHERE c.id=' . $course
)->loadAssoc();
catExpect(
    $finderEligible(),
    'CORE-14: published public course with visible native category is Finder-eligible; fixture='
    . json_encode($finderFixture, JSON_THROW_ON_ERROR)
);
// CORE-14: prove the real Joomla Finder index is mutated, not only that the
// adapter's candidate SELECT returns the expected rows. Use the installed
// plugin, its native Indexer and the disposable site's #__finder_links table.
$finderLive = $app->bootPlugin('jlms', 'finder');
$finderRefresh = new \ReflectionMethod($finderLive, 'refreshCourse');
$finderUrl = (new \ReflectionMethod($finderLive, 'getUrl'))
    ->invoke($finderLive, $course, 'com_jlms', 'course');
$finderLink = static function () use ($db, $finderUrl): array {
    $q = $db->createQuery()->select('link_id, state, access, language')
        ->from($db->quoteName('#__finder_links'))
        ->where($db->quoteName('url') . ' = ' . $db->quote($finderUrl));
    return $db->setQuery($q)->loadAssoc() ?: [];
};
$finderRefresh->invoke($finderLive, $course);
catExpect(
    $finderLink() !== [],
    'CORE-14: real Joomla Finder index contains the published unrestricted course'
);
// A native Finder category-state event must update persisted links by going
// through Joomla's dispatcher. Unlike the SQL-only and explicit refresh tests,
// none of these transitions calls refreshCourse directly.
catExpect(
    isset($finderLive::getSubscribedEvents()['onFinderCategoryChangeState']),
    'CORE-14: Finder adapter subscribes to the native category-state event'
);
$app->getDispatcher()->addSubscriber($finderLive);
$finderCategoryEvent = static function (string $extension, int $category, int $value) use ($app): void {
    $app->getDispatcher()->dispatch(
        'onFinderCategoryChangeState',
        new \Joomla\CMS\Event\Finder\AfterCategoryChangeStateEvent(
            'onFinderCategoryChangeState',
            ['context' => $extension, 'subject' => [$category], 'value' => $value]
        )
    );
};
$update($en, ['published' => 0]);
$finderCategoryEvent('com_jlms.course', $en, 0);
catExpect($finderLink() === [], 'CORE-14: native category event removes descendant Finder entry');
$update($en, ['published' => 1]);
$finderCategoryEvent('com_jlms.course', $en, 1);
catExpect($finderLink() !== [], 'CORE-14: native category event reindexes descendant Finder entry');
$update($en, ['published' => 0]);
$finderCategoryEvent('com_content', $en, 0);
catExpect($finderLink() !== [], 'CORE-14: unrelated category event cannot mutate JD Learn Finder links');
$finderCategoryEvent('com_jlms.course', $en, 0);
catExpect($finderLink() === [], 'CORE-14: relevant category event removes entry after unrelated event');
$update($en, ['published' => 1]);
$finderCategoryEvent('com_jlms.course', $en, 1);
catExpect($finderLink() !== [], 'CORE-14: native category event restores course after ACL change');
$finderSaveEvent = static function (string $context, object $subject) use ($app): void {
    $app->getDispatcher()->dispatch(
        'onFinderAfterSave',
        new \Joomla\CMS\Event\Finder\AfterSaveEvent(
            'onFinderAfterSave',
            ['context' => $context, 'subject' => $subject, 'isNew' => false]
        )
    );
};
$finderStateEvent = static function (string $context, int $id, int $value) use ($app): void {
    $app->getDispatcher()->dispatch(
        'onFinderChangeState',
        new \Joomla\CMS\Event\Finder\AfterChangeStateEvent(
            'onFinderChangeState',
            ['context' => $context, 'subject' => [$id], 'value' => $value]
        )
    );
};
$finderDeleteEvent = static function (string $context, object $subject) use ($app): void {
    $app->getDispatcher()->dispatch(
        'onFinderAfterDelete',
        new \Joomla\CMS\Event\Finder\AfterDeleteEvent(
            'onFinderAfterDelete',
            ['context' => $context, 'subject' => $subject]
        )
    );
};
// Exercise the installed Finder subscriber through Joomla's real event types.
// These transitions verify persisted links instead of invoking refreshCourse.
$courseFinderRecord = (object) ['id' => $course];
$db->setQuery('UPDATE #__jlms_courses SET content_access=2 WHERE id=' . $course)->execute();
$finderSaveEvent('com_jlms.course', $courseFinderRecord);
catExpect($finderLink() === [], 'CORE-14: course save event removes an index link after access is restricted');
$db->setQuery('UPDATE #__jlms_courses SET content_access=1 WHERE id=' . $course)->execute();
$finderSaveEvent('com_jlms.course', $courseFinderRecord);
catExpect($finderLink() !== [], 'CORE-14: course save event restores the public Finder link');
$db->setQuery("UPDATE #__jlms_courses SET language='it-IT' WHERE id=" . $course)->execute();
$finderSaveEvent('com_jlms.course', $courseFinderRecord);
catExpect($finderLink() === [], 'CORE-14: course save event removes a stale language link');
$db->setQuery("UPDATE #__jlms_courses SET language='en-GB' WHERE id=" . $course)->execute();
$finderSaveEvent('com_jlms.course', $courseFinderRecord);
catExpect($finderLink() !== [], 'CORE-14: course save event restores the matching language link');
$db->setQuery('UPDATE #__jlms_courses SET state=0 WHERE id=' . $course)->execute();
$finderStateEvent('com_jlms.course', $course, 0);
catExpect($finderLink() === [], 'CORE-14: native course state event removes an unpublished Finder link');
$db->setQuery('UPDATE #__jlms_courses SET state=1 WHERE id=' . $course)->execute();
$finderStateEvent('com_jlms.course', $course, 1);
catExpect($finderLink() !== [], 'CORE-14: native course state event restores the published Finder link');
$db->setQuery('UPDATE #__categories SET access=2 WHERE id=' . $child)->execute();
$finderSaveEvent('com_categories.category', (object) ['id' => $child, 'extension' => 'com_jlms.course']);
catExpect($finderLink() === [], 'CORE-14: native category save event removes a descendant index link');
$db->setQuery('UPDATE #__categories SET access=1 WHERE id=' . $child)->execute();
$finderSaveEvent('com_categories.category', (object) ['id' => $child, 'extension' => 'com_jlms.course']);
catExpect($finderLink() !== [], 'CORE-14: native category save event restores a descendant index link');
$finderDeleteEvent('com_jlms.course', $courseFinderRecord);
catExpect($finderLink() === [], 'CORE-14: native course delete event removes its persisted Finder link');
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() !== [], 'CORE-14: reindexing a retained course restores its Finder link');
$update($en, ["access" => 2]);
$finderRefresh->invoke($finderLive, $course);
catExpect(
    $finderLink() === [],
    'CORE-14: parent ACL revocation removes the persisted Finder link'
);
catExpect(!$finderEligible(), 'CORE-14: parent category ACL change hides inherited child Finder result');
$update($en, ["access" => 1]);
$finderRefresh->invoke($finderLive, $course);
catExpect(
    $finderLink() !== [],
    'CORE-14: restoring ancestor ACL rebuilds the persisted Finder link'
);
catExpect($finderEligible(), 'CORE-14: restoring ancestor ACL restores Finder eligibility');
// Verify reindex/removal on the leaf, a non-ACL ancestor change, and the
// course itself. Each transition is exercised against the persisted index.
$update($child, ["published" => 0]);
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() === [], 'CORE-14: leaf unpublish removes persisted Finder link');
$update($child, ["published" => 1]);
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() !== [], 'CORE-14: leaf republish restores persisted Finder link');
$update($en, ["language" => "it-IT"]);
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() === [], 'CORE-07/14: ancestor language change removes Finder link');
$update($en, ["language" => "en-GB"]);
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() !== [], 'CORE-07/14: ancestor language restore reindexes Finder link');
$db->setQuery('UPDATE #__jlms_courses SET content_access=2 WHERE id=' . $course)->execute();
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() === [], 'CORE-03/14: course access revocation removes Finder link');
$db->setQuery('UPDATE #__jlms_courses SET content_access=1 WHERE id=' . $course)->execute();
$finderRefresh->invoke($finderLive, $course);
catExpect($finderLink() !== [], 'CORE-03/14: course access restore reindexes Finder link');
$update($en, ["language" => "it-IT"]);
catExpect(!$finderEligible(), 'CORE-14: incompatible ancestor language hides English course in Finder');
$update($en, ["language" => "en-GB"]);
$update($en, ["published" => 0]);
catExpect(!$finderEligible(), 'CORE-14: unpublishing ancestor removes public Finder eligibility');
$update($en, ["published" => 1]);
catExpect($finderEligible(), 'CORE-14: restoring ancestor publication restores Finder eligibility');
// CORE-01/03/07/14: exercise the leaf category and course independently.
// Each restrictive edit must immediately remove the candidate, and reverting
// the edit must restore it without changing any other visibility dimension.
$update($child, ["access" => 2]);
catExpect(!$finderEligible(), 'CORE-14: restricted leaf category must not yield a public Finder result');
$update($child, ["access" => 1]);
catExpect($finderEligible(), 'CORE-14: restoring leaf category access restores Finder eligibility');
$update($child, ["language" => "it-IT"]);
catExpect(!$finderEligible(), 'CORE-07/14: leaf category language mismatch excludes English Finder result');
$update($child, ["language" => "en-GB"]);
catExpect($finderEligible(), 'CORE-07/14: restoring leaf language restores English Finder result');
$update($child, ["published" => 0]);
catExpect(!$finderEligible(), 'CORE-14: unpublished leaf category removes public Finder result');
$update($child, ["published" => 1]);
catExpect($finderEligible(), 'CORE-14: restoring leaf publication restores Finder eligibility');
$db->setQuery('UPDATE #__jlms_courses SET catalog_access=2 WHERE id=' . $course)->execute();
catExpect(!$finderEligible(), 'CORE-03/14: restricted course catalogue access blocks Finder');
$db->setQuery('UPDATE #__jlms_courses SET catalog_access=1 WHERE id=' . $course)->execute();
catExpect($finderEligible(), 'CORE-03/14: restoring course catalogue access restores Finder eligibility');
$db->setQuery('UPDATE #__jlms_courses SET language=' . $db->quote('it-IT')
    . ' WHERE id=' . $course)->execute();
catExpect(!$finderEligible(), 'CORE-07/14: mismatched course language does not leak into category Finder');
$db->setQuery('UPDATE #__jlms_courses SET language=' . $db->quote('en-GB')
    . ' WHERE id=' . $course)->execute();
catExpect($finderEligible(), 'CORE-07/14: restoring course language restores Finder eligibility');
$db->setQuery('UPDATE #__jlms_courses SET publish_down=' . $db->quote('2035-01-01 00:00:00')
    . ' WHERE id=' . $course)->execute();
catExpect(!$finderEligible(), 'CORE-14: time-bounded publication remains outside the static index');
$db->setQuery('UPDATE #__jlms_courses SET publish_down=NULL WHERE id=' . $course)->execute();
catExpect($finderEligible(), 'CORE-14: removing publication schedule restores Finder eligibility');
$db->setQuery('UPDATE #__jlms_courses SET state=0 WHERE id=' . $course)->execute();
catExpect(!$finderEligible(), 'CORE-14: unpublished course must not be a public Finder hit');
$db->setQuery('UPDATE #__jlms_courses SET state=1, content_access=2 WHERE id=' . $course)->execute();
catExpect(!$finderEligible(), 'CORE-14: content-restricted course must not enter public Finder index');

$deleteRejected = false;
try {
    $db->setQuery("DELETE FROM #__categories WHERE id=" . (int) $child)->execute();
} catch (\Throwable) {
    $deleteRejected = true;
}
catExpect(
    $deleteRejected &&
        (int) $db->setQuery("SELECT COUNT(*) FROM #__categories WHERE id=" . (int) $child)->loadResult() === 1,
    "permanent category deletion is restricted while a course references it",
);
$update($en, ["published" => -2]);
catExpect(
    catHidden($child) &&
        (int) $db->setQuery("SELECT COUNT(*) FROM #__jlms_courses WHERE id=" . (int) $course)->loadResult() === 1,
    "trashing a category hides its course without deleting teaching history",
);
$update($en, ["published" => 1]);
catExpect(
    !catHidden($child) &&
        (int) $db->setQuery("SELECT COUNT(*) FROM #__jlms_courses WHERE id=" . (int) $course)->loadResult() === 1,
    "restoring a category restores visibility and retains the course",
);
$app->getInput()->set("id", $en);
$app->loadIdentity($guest);
$categoryModel = $factory->createModel("Category", "Site", ["ignore_request" => true]);
$categoryModel->setState("filter.category_id", $en);
$categoryModel->setState("list.limit", 20);
$categoryModel->setState("list.start", 0);
catExpect(
    array_map(static fn($c) => (int) $c->id, $categoryModel->getItems()) === [$course],
    "category course list includes visible descendants only",
);
catExpect((int) $categoryModel->getTotal() === 1, "course pagination excludes hidden descendants");
$app->loadIdentity($guest);
catExpect(
    str_contains($helper->getAssociationsForItem($en, "category")["it-IT"] ?? "", "view=category&id=" . $it),
    "category language switch targets associated visible category",
);
$update($it, ["access" => 2]);
catExpect($helper->getAssociationsForItem($en, "category") === [], "target category access checked live");
$update($it, ["access" => 1]);
$update($it, ["published" => 0]);
catExpect($helper->getAssociationsForItem($en, "category") === [], "unpublished category translation omitted");
$update($it, ["published" => 1]);
$app->loadIdentity($actor);
\Joomla\CMS\Form\Form::addFormPath(JPATH_ADMINISTRATOR . "/components/com_categories/forms");
// Native category form must own the association fields; no replacement editor.
$native = $app
    ->bootComponent("com_categories")
    ->getMVCFactory()
    ->createModel("Category", "Administrator", ["ignore_request" => true]);
$native->setState("category.id", $en);
$native->setState("category.extension", "com_jlms.course");
$native->setState("category.component", "com_jlms");
$native->setState("category.section", "course");
catExpect((bool) $native->getForm()->getField("it-IT", "associations"), "native category language form available");
// More than one page of visible children, with no hidden-child count disclosure.
for ($i = 0; $i < 21; $i++) {
    $saveCategory([
        "title" => "Taxonomy page child " . $i,
        "alias" => "taxonomy-page-" . $i,
        "parent_id" => $en,
        "language" => "en-GB",
    ]);
}
$app->loadIdentity($guest);
$listed = $factory->createModel("Categories", "Site", ["ignore_request" => true]);
$listed->setState("filter.parent_id", $en);
$listed->setState("list.start", 20);
$listed->setState("list.limit", 20);
catExpect(
    count($listed->getItems()) === 2 && (int) $listed->getTotal() === 22,
    "bounded second page counts visible children only",
);
$description = static fn($id) => (string) $db
    ->setQuery("SELECT description FROM #__categories WHERE id=" . (int) $id)
    ->loadResult();
$app->loadIdentity($actor);
$componentId = (int) $db
    ->setQuery("SELECT extension_id FROM #__extensions WHERE type='component' AND " . "element='com_jlms'")
    ->loadResult();
$menus = [];
foreach (["en-GB" => $en, "it-IT" => $it] as $tag => $categoryId) {
    foreach (["categories", "category"] as $view) {
        $alias = "taxonomy-menu-" . $view . "-" . substr($tag, 0, 2);
        $table = new \Joomla\CMS\Table\Menu($db);
        $table->setLocation(1, "last-child");
        $table->bind([
            "title" => $alias,
            "alias" => $alias,
            "menutype" => "mainmenu",
            "type" => "component",
            "link" => "index.php?option=com_jlms&view=" . $view . ($view === "category" ? "&id=" . $categoryId : ""),
            "component_id" => $componentId,
            "published" => 1,
            "access" => 1,
            "language" => $tag,
            "home" => 0,
            "params" => "{}",
            "browserNav" => 0,
        ]);
        if (!$table->check() || !$table->store()) {
            throw new \RuntimeException("Native category menu failed: " . $table->getError());
        }
        $menus[$alias] = (int) $table->id;
    }
}
catExpect(count($menus) === 4, "native category and category-index menus in both languages");
foreach (['one' => 6, 'two' => 9] as $variant => $pageSize) {
    $alias = 'taxonomy-menu-catalog-' . $variant;
    $table = new \Joomla\CMS\Table\Menu($db);
    $table->setLocation(1, 'last-child');
    $table->bind([
        'title' => 'Taxonomy catalogue ' . $variant,
        'alias' => $alias,
        'menutype' => 'mainmenu',
        'type' => 'component',
        'link' => 'index.php?option=com_jlms&view=courses',
        'component_id' => $componentId,
        'published' => 1,
        'access' => 1,
        'language' => 'en-GB',
        'home' => 0,
        'params' => json_encode(
            ['catalog_page_size' => $pageSize, 'page_heading' => 'Taxonomy catalogue heading ' . $variant],
            JSON_THROW_ON_ERROR
        ),
        'browserNav' => 0,
    ]);
    if (!$table->check() || !$table->store()) {
        throw new \RuntimeException('Native secondary catalogue menu failed: ' . $table->getError());
    }
    $menus[$alias] = (int) $table->id;
}

// CORE-07: menu routing metadata must remain language-scoped, published,
// accessible and pinned to the correct translated category in both clients.
foreach (["en-GB" => $en, "it-IT" => $it] as $locale => $categoryId) {
    foreach (["categories", "category"] as $viewName) {
        $alias = "taxonomy-menu-" . $viewName . "-" . substr($locale, 0, 2);
        $menu = $db->setQuery("SELECT link,language,access,published FROM #__menu WHERE id="
            . (int) $menus[$alias])->loadAssoc();
        catExpect(
            $menu !== null && $menu["language"] === $locale
            && (int) $menu["access"] === 1 && (int) $menu["published"] === 1
            && $menu["link"] === "index.php?option=com_jlms&view=" . $viewName
                . ($viewName === "category" ? "&id=" . $categoryId : ""),
            "CORE-07: native " . $locale . " menu resolves the correct view and category"
        );
    }
}

// Explicit dependency review and atomic recategorisation preserve the teaching version.
$moveSource = $saveCategory([
    "title" => "Reassignment source",
    "alias" => "reassignment-source",
    "language" => "en-GB",
]);
$moveTarget = $saveCategory([
    "title" => "Reassignment destination",
    "alias" => "reassignment-destination",
    "language" => "en-GB",
]);
$moveChild = $saveCategory([
    "title" => "Reassignment child",
    "alias" => "reassignment-child",
    "parent_id" => $moveSource,
    "language" => "en-GB",
]);
$update($moveSource, ["published" => -2]);
$db->setQuery("UPDATE #__jlms_courses SET catid=" . (int) $moveSource . " WHERE id=" . (int) $course)->execute();
$versionBefore = (int) $db
    ->setQuery("SELECT current_version_id FROM #__jlms_courses WHERE id=" . (int) $course)
    ->loadResult();
$reassignment = $component->getCategoryReassignmentService();
// SCR-02: a source can have its own referenced courses and other courses
// inside nested categories. They must appear as separate counts; only the
// source's own direct records are eligible for explicit reassignment.
$db->setQuery('UPDATE #__jlms_courses SET catid=' . (int) $moveChild
    . ' WHERE id=' . (int) $hiddenCourse)->execute();
// LIFE-02: Joomla's native category model and direct table API must refuse
// deletion before Nested::delete can remove the category's ACL asset.
PluginHelper::importPlugin('system', 'jlmsmenu', true, $app->getDispatcher());
$nativeCategoryModel = $app->bootComponent('com_categories')->getMVCFactory()
    ->createModel('Category', 'Administrator', ['ignore_request' => true]);
$nativeCategoryModel->setCurrentUser($actor);
$nativeCategoryModel->setState('category.extension', 'com_jlms.course');
$nativeCategoryModel->setState('category.component', 'com_jlms');
$nativeCategoryModel->setState('category.section', 'course');
$nativeDeletionSnapshot = static function () use ($db): array {
    return [
        $db->setQuery('SELECT id, parent_id, lft, rgt, asset_id FROM #__categories ORDER BY id')->loadAssocList(),
        $db->setQuery('SELECT id, name, parent_id, lft, rgt, rules FROM #__assets ORDER BY id')->loadAssocList(),
        $db->setQuery('SELECT id, catid, asset_id FROM #__jlms_courses ORDER BY id')->loadAssocList(),
    ];
};
$assertNativeDeletionDenied = static function (int $categoryId) use (
    $nativeCategoryModel,
    $nativeDeletionSnapshot
): void {
    $before = $nativeDeletionSnapshot();
    $pks = [$categoryId];
    catExpect(!$nativeCategoryModel->delete($pks), 'LIFE-02: native category model refuses referenced category');
    catExpect(
        $nativeDeletionSnapshot() === $before,
        'LIFE-09: native model denial leaves categories, ACL tree and course links intact'
    );
    $table = $nativeCategoryModel->getTable();
    catExpect($table->load($categoryId), 'LIFE-02: referenced category remains loadable');
    $denied = false;
    try {
        $table->delete($categoryId);
    } catch (\RuntimeException $error) {
        $denied = $error->getCode() === 409;
    }
    catExpect($denied, 'LIFE-02: native table guard refuses direct deletion before ACL writes');
    catExpect(
        $nativeDeletionSnapshot() === $before,
        'LIFE-09: direct table denial leaves categories, ACL tree and course links intact'
    );
};
$assertNativeDeletionDenied($moveSource);
$inspection = $reassignment->inspect($actor, $moveSource);
catExpect(
    $inspection["references"]["courses"] === 1 && $inspection["targets"]["courses"] !== [],
    "category dependency review includes trashed sources, counts courses and offers permitted sibling destinations",
);
catExpect(
    !in_array($moveChild, array_map(static fn($target) => (int) $target->id, $inspection["targets"]["courses"]), true),
    "descendant categories are excluded as relocation targets",
);
catExpect(
    $inspection["descendant_categories"] === 1
    && $inspection["descendant_references"]["courses"] === 1
    && $inspection["references"]["courses"] === 1,
    "SCR-02: inspection separates directly movable courses from nested dependency counts",
);
catExpect(
    $inspection["descendant_references"]["pathways"] === 0
    && $inspection["descendant_references"]["teachers"] === 0
    && $inspection["descendant_references"]["questions"] === 0,
    "SCR-02: unrelated entity sections do not leak into category dependency totals",
);

// SEC-P1: the operator session may remain in memory after the user is blocked.
// Authorization must load current Joomla account state before either read or mutation.
$db->setQuery("UPDATE #__users SET block=1 WHERE id=" . (int) $actor->id)->execute();
try {
    $blockedInspect = false;
    try {
        $reassignment->inspect($actor, $moveSource);
    } catch (\RuntimeException $error) {
        $blockedInspect = $error->getCode() === 403;
    }
    catExpect($blockedInspect, "blocked current account cannot inspect categories with stale session identity");
    $blockedReassign = false;
    try {
        $reassignment->reassign($actor, $moveSource, ["courses" => $moveTarget], $inspection["review_token"]);
    } catch (\RuntimeException $error) {
        $blockedReassign = $error->getCode() === 403;
    }
    catExpect($blockedReassign, "blocked current account cannot reassign categories with stale session identity");
    catExpect(
        (int) $db->setQuery("SELECT catid FROM #__jlms_courses WHERE id=" . (int) $course)->loadResult() ===
            $moveSource,
        "denied reassignment leaves the course category unchanged",
    );
} finally {
    $db->setQuery("UPDATE #__users SET block=0 WHERE id=" . (int) $actor->id)->execute();
}
// CORE-04: locking a single record must veto the entire bulk relocation.
$otherEditorId = (int) $db->setQuery('SELECT id FROM #__users WHERE id <> ' . (int) $actor->id
    . ' ORDER BY id LIMIT 1')->loadResult();
catExpect($otherEditorId > 0, 'independent Joomla editor exists for category checkout regression');
$db->setQuery('UPDATE #__jlms_courses SET checked_out=' . $otherEditorId . ' WHERE id=' . (int) $course)
    ->execute();
try {
    $recordLocked = false;
    try {
        $reassignment->reassign($actor, $moveSource, ["courses" => $moveTarget], $inspection["review_token"]);
    } catch (\RuntimeException $error) {
        $recordLocked = $error->getCode() === 403;
    }
    catExpect($recordLocked, 'checked-out course vetoes whole category reassignment');
    catExpect(
        (int) $db->setQuery('SELECT catid FROM #__jlms_courses WHERE id=' . (int) $course)
            ->loadResult() === $moveSource,
        'denied record-level category move leaves source unchanged',
    );
} finally {
    $db->setQuery('UPDATE #__jlms_courses SET checked_out=NULL WHERE id=' . (int) $course)->execute();
}
// CORE-01: published category nested inside an unrelated trashed parent is
// not a valid destination. It must be absent from choices and rejected server-side.
$orphanParent = $saveCategory([
    "title" => "Trashed ancestor destination",
    "alias" => "reassignment-trashed-ancestor",
    "language" => "en-GB",
]);
$orphanChild = $saveCategory([
    "title" => "Published child of trashed destination",
    "alias" => "reassignment-trashed-child",
    "parent_id" => $orphanParent,
    "language" => "en-GB",
]);
$update($orphanParent, ["published" => -2]);
$withTrashedAncestor = $reassignment->inspect($actor, $moveSource);
catExpect(
    !in_array(
        $orphanChild,
        array_map(static fn ($target): int => (int) $target->id, $withTrashedAncestor["targets"]["courses"]),
        true,
    ),
    'relocation options omit a published child below a trashed ancestor',
);
$orphanRejected = false;
try {
    $reassignment->reassign($actor, $moveSource, ["courses" => $orphanChild], $withTrashedAncestor["review_token"]);
} catch (\RuntimeException) {
    $orphanRejected = true;
}
catExpect($orphanRejected, 'directly supplied child of trashed ancestor is rejected');
$descendantRejected = false;
try {
    $reassignment->reassign($actor, $moveSource, ["courses" => $moveChild], $withTrashedAncestor["review_token"]);
} catch (\InvalidArgumentException) {
    $descendantRejected = true;
}
catExpect($descendantRejected, "server rejects a manually submitted descendant destination");
// SCR-02: even an identical count is stale when the reviewed membership changes.
$reviewedToken = $withTrashedAncestor["review_token"];
$db->setQuery('UPDATE #__jlms_courses SET catid=' . $moveChild . ' WHERE id=' . $course)->execute();
$db->setQuery('UPDATE #__jlms_courses SET catid=' . $moveSource . ' WHERE id=' . $hiddenCourse)->execute();
try {
    $changedReview = $reassignment->inspect($actor, $moveSource);
    catExpect(
        $changedReview["references"] === $withTrashedAncestor["references"]
        && $changedReview["descendant_references"] === $withTrashedAncestor["descendant_references"]
        && $changedReview["review_token"] !== $reviewedToken,
        'SCR-02: a same-count replacement invalidates the dependency review'
    );
    foreach ([$reviewedToken, '', str_repeat('0', 64)] as $invalidReview) {
        $staleReview = false;
        try {
            $reassignment->reassign($actor, $moveSource, ["courses" => $moveTarget], $invalidReview);
        } catch (\RuntimeException $error) {
            $staleReview = $error->getCode() === 409
                && $error->getMessage() === 'COM_JLMS_CATEGORY_REASSIGN_STALE';
        }
        catExpect($staleReview, 'SCR-02: stale, missing and forged review tokens are rejected');
        catExpect(
            (int) $db->setQuery('SELECT catid FROM #__jlms_courses WHERE id=' . $hiddenCourse)
                ->loadResult() === $moveSource,
            'SCR-02: a stale review never moves a newly included course'
        );
    }
} finally {
    $db->setQuery('UPDATE #__jlms_courses SET catid=' . $moveSource . ' WHERE id=' . $course)->execute();
    $db->setQuery('UPDATE #__jlms_courses SET catid=' . $moveChild . ' WHERE id=' . $hiddenCourse)->execute();
}
// LIFE-02/09: a collision at the destination must roll back even the
// native ACL nested-set update, not merely the record's category ID.
$courseRecord = static fn (): array => $db->setQuery(
    'SELECT catid, alias, language, revision, asset_id FROM #__jlms_courses WHERE id=' . $course
)->loadAssoc();
$assetTree = static fn (): array => $db->setQuery(
    'SELECT id, parent_id, lft, rgt, level, rules FROM #__assets ORDER BY id'
)->loadAssocList();
$courseBefore = $courseRecord();
$treeBefore = $assetTree();
$foreignBefore = $db->setQuery('SELECT catid, alias, language FROM #__jlms_courses WHERE id=' . $italianCourse)
    ->loadAssoc();
$conflict = (object) [
    'id' => $italianCourse, 'catid' => $moveTarget,
    'alias' => $courseBefore['alias'], 'language' => $courseBefore['language'],
];
$db->updateObject('#__jlms_courses', $conflict, 'id');
try {
    $inspection = $reassignment->inspect($actor, $moveSource);
    $collisionRejected = false;
    try {
        $reassignment->reassign($actor, $moveSource, ['courses' => $moveTarget], $inspection['review_token']);
    } catch (\RuntimeException $error) {
        $collisionRejected = $error->getCode() === 409
            && $error->getMessage() === 'COM_JLMS_CATEGORY_REASSIGN_ALIAS_CONFLICT';
    }
    catExpect($collisionRejected, 'LIFE-02: duplicate destination alias rejects relocation with a localized error key');
    catExpect(
        $courseRecord() === $courseBefore && $assetTree() === $treeBefore,
        'LIFE-09: failed category relocation rolls back the complete ACL tree and record'
    );
} finally {
    $restoreForeign = (object) (['id' => $italianCourse] + $foreignBefore);
    $db->updateObject('#__jlms_courses', $restoreForeign, 'id');
}
$inspection = $reassignment->inspect($actor, $moveSource);
$reassignment->reassign($actor, $moveSource, ["courses" => $moveTarget], $inspection["review_token"]);
$targetAsset = $db->setQuery('SELECT asset_id FROM #__categories WHERE id=' . $moveTarget)->loadResult();
$assetAfter = $db->setQuery(
    'SELECT a.id, a.parent_id, a.lft, a.rgt, a.level, a.rules, p.lft AS parent_lft,'
    . ' p.rgt AS parent_rgt, p.level AS parent_level FROM #__assets a'
    . ' INNER JOIN #__assets p ON p.id=a.parent_id WHERE a.id=' . (int) $courseBefore['asset_id']
)->loadAssoc();
$assetBefore = array_column($treeBefore, null, 'id')[(int) $courseBefore['asset_id']];
catExpect(
    (int) $assetAfter['id'] === (int) $courseBefore['asset_id']
    && (int) $assetAfter['parent_id'] === (int) $targetAsset
    && (int) $assetAfter['lft'] > (int) $assetAfter['parent_lft']
    && (int) $assetAfter['rgt'] < (int) $assetAfter['parent_rgt']
    && (int) $assetAfter['level'] === (int) $assetAfter['parent_level'] + 1
    && $assetAfter['rules'] === $assetBefore['rules'],
    'LIFE-02: relocated course retains its native ACL identity and inherits the destination category'
);
catExpect(
    (int) $courseRecord()['revision'] === (int) $courseBefore['revision'] + 1,
    'LIFE-09: category relocation invalidates stale editorial revisions'
);
catExpect(
    (int) $db->setQuery("SELECT catid FROM #__jlms_courses WHERE id=" . (int) $course)->loadResult() === $moveTarget,
    "explicit reassignment changes the course category",
);
catExpect(
    (int) $db->setQuery("SELECT current_version_id FROM #__jlms_courses WHERE id=" . (int) $course)->loadResult() ===
        $versionBefore,
    "category reassignment keeps the active teaching version",
);
catExpect(
    (int) $db->setQuery('SELECT catid FROM #__jlms_courses WHERE id=' . (int) $hiddenCourse)
        ->loadResult() === $moveChild,
    "SCR-02: direct reassignment never silently relocates courses from nested categories",
);
$assertNoDirectReassignment = static function (int $categoryId, int $nestedCount) use ($reassignment, $actor): void {
    $review = $reassignment->inspect($actor, $categoryId);
    catExpect(
        array_sum($review['references']) === 0
        && array_sum($review['descendant_references']) === $nestedCount,
        '#1838: inspection distinguishes empty and descendant-only categories'
    );
    try {
        $reassignment->reassign($actor, $categoryId, [], $review['review_token']);
        $rejected = false;
    } catch (\RuntimeException $exception) {
        $rejected = $exception->getCode() === 409
            && $exception->getMessage() === 'COM_JLMS_CATEGORY_REASSIGN_NO_DIRECT';
    }
    catExpect($rejected, '#1838: no direct references cannot result in a successful reassignment');
};
$assertNoDirectReassignment($moveSource, 1);
// Even when direct references have moved, nested references protect the source.
$assertNativeDeletionDenied($moveSource);
$db->setQuery('UPDATE #__jlms_courses SET catid=' . (int) $hidden
    . ' WHERE id=' . (int) $hiddenCourse)->execute();

// Restore the shared course fixture through the real relocation service so
// the following HTTP suite receives both the original category and ACL ancestry.
$restoreReview = $reassignment->inspect($actor, $moveTarget);
$reassignment->reassign($actor, $moveTarget, ['courses' => $child], $restoreReview['review_token']);
$assertNoDirectReassignment($moveTarget, 0);
$update($moveTarget, ['published' => -2]);
$emptyCategoryAsset = (int) $db->setQuery(
    'SELECT asset_id FROM #__categories WHERE id=' . $moveTarget
)->loadResult();
$emptyPks = [$moveTarget];
catExpect($nativeCategoryModel->delete($emptyPks), 'LIFE-02: native deletion succeeds after explicit relocation');
catExpect(
    !(int) $db->setQuery('SELECT COUNT(*) FROM #__categories WHERE id=' . $moveTarget)->loadResult()
    && !(int) $db->setQuery('SELECT COUNT(*) FROM #__assets WHERE id=' . $emptyCategoryAsset)->loadResult(),
    'LIFE-02: empty category and its own ACL asset are removed together'
);
file_put_contents(
    $fixturePath,
    json_encode(
        compact(
            "en",
            "it",
            "child",
            "hidden",
            "unpublished",
            "wrongLanguage",
            "grandchild",
            "otherSection",
            "course",
            "italianCourse",
            "hiddenCourse",
            "menus",
        ) + ["description" => $description($en)],
        JSON_THROW_ON_ERROR,
    ),
);
echo json_encode(["native_category_checks" => $checks, "status" => "passed"], JSON_THROW_ON_ERROR) . PHP_EOL;
