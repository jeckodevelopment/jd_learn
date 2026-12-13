#!/usr/bin/env python3
"""SEC-P1: reviewed packaged plugin/task and private-delivery entrypoint inventory.

This fails on surface drift or removal of selected guards. It is not a substitute
for HTTP negative tests, threat review of service data flow, or a penetration test.
"""
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
PLUGINS = ROOT / "plugins"
EXPECTED = {
    "actionlog/jdlearn": ("Jdlearn", ("onJlmsCourseTransition",)),
    "finder/jlms": ("Jlms", ("onFinderAfterSave", "onFinderAfterDelete", "onFinderChangeState", "onFinderCategoryChangeState")),
    "jlmsvideo/cloudflarestream": ("Cloudflarestream", ("RegisterVideoProvidersEvent::NAME",)),
    "jlmsvideo/html5": ("Html5", ("RegisterVideoProvidersEvent::NAME",)),
    "jlmsvideo/vimeo": ("Vimeo", ("RegisterVideoProvidersEvent::NAME",)),
    "jlmsvideo/youtube": ("Youtube", ("RegisterVideoProvidersEvent::NAME",)),
    "privacy/jdlearn": ("Jdlearn", ("onPrivacyCollectAdminCapabilities", "onPrivacyExportRequest",
                                       "onPrivacyCanRemoveData", "onPrivacyRemoveData")),
    "system/jlmsmenu": ("Jlmsmenu", ("onAfterExtensionBoot", "onPreprocessMenuItems", "onAfterRoute", "onContentBeforeDelete",
                                      "onTableBeforeDelete", "onPageCacheSetCaching")),
    "task/jlms": ("Jlms", ("onTaskOptionsList", "onExecuteTask", "onContentPrepareForm")),
    "user/jdlearnconsent": ("Jdlearnconsent", ("onContentPrepareForm", "onUserAfterSave")),
}
actual = {
    str(p.relative_to(PLUGINS).parts[0] + "/" + p.relative_to(PLUGINS).parts[1])
    for p in PLUGINS.glob("*/*/src/Extension/*.php")
}
assert actual == set(EXPECTED), ("Review new/removed shipped plugin class", sorted(actual ^ set(EXPECTED)))
for relative, (class_name, events) in EXPECTED.items():
    filename = PLUGINS / relative / "src/Extension" / (class_name + ".php")
    text = filename.read_text(encoding="utf-8")
    assert re.search(r"final class " + class_name + r"\b", text), relative
    assert "SubscriberInterface" in text and "getSubscribedEvents()" in text, relative
    for event in events:
        assert event in text.split("getSubscribedEvents()", 1)[1], (relative, event)
    # SECDEV-04: packaged events and scheduled workers must never replace
    # the current identity or grant Joomla groups in order to perform work.
    privilege_mutation = re.compile(
        r"\b(?:loadIdentity|setIdentity|addUserToGroup|removeUserFromGroup|"
        r"setUserGroups|setAuthorisedGroups)\s*\(",
        re.I,
    )
    assert not privilege_mutation.search(text), (
        relative, "plugin identity/group mutation requires explicit security review"
    )
    # New public actions must receive an explicit reviewer decision.
    public = set(re.findall(r"public (?:static )?function ([A-Za-z0-9_]+)\(", text))
    expected = {
        "actionlog/jdlearn": {"getSubscribedEvents", "onJlmsCourseTransition"},
        "finder/jlms": {"getSubscribedEvents", "onFinderAfterSave", "onFinderAfterDelete", "onFinderChangeState", "onFinderCategoryChangeState"},
        "jlmsvideo/cloudflarestream": {"getSubscribedEvents", "registerProviders"},
        "jlmsvideo/html5": {"getSubscribedEvents", "registerProviders"},
        "jlmsvideo/vimeo": {"getSubscribedEvents", "registerProviders"},
        "jlmsvideo/youtube": {"getSubscribedEvents", "registerProviders"},
        "privacy/jdlearn": {"getSubscribedEvents", "onPrivacyCollectAdminCapabilities",
                             "onPrivacyExportRequest", "onPrivacyCanRemoveData", "onPrivacyRemoveData"},
        "system/jlmsmenu": {"getSubscribedEvents", "extendNativeTaggedItems", "prepareNativeAdministratorRoute", "filterAdministratorMenu",
                            "guardCategoryModelDeletion", "guardCategoryTableDeletion", "excludeJdLearnPageCache"},
        "task/jlms": {"getSubscribedEvents"},
        "user/jdlearnconsent": {"getSubscribedEvents", "onContentPrepareForm", "onUserAfterSave"},
    }[relative]
    assert public == expected, (relative, "unexpected public methods", sorted(public ^ expected))

# A typed pre-read cache veto must not open a new controller action or enable caching for other components.
page_cache = (PLUGINS / "system/jlmsmenu/src/Extension/Jlmsmenu.php").read_text(encoding="utf-8")
assert "'onPageCacheSetCaching' => 'excludeJdLearnPageCache'" in page_cache
hook = page_cache.split("function excludeJdLearnPageCache(SetCachingEvent $event): void", 1)[1].split(
    "\n    }", 1
)[0]
assert "$app->isClient('site')" in hook and "getCmd('option') === 'com_jlms'" in hook
assert "$event->addResult(false);" in hook and "$event->addResult(true);" not in hook

task = (PLUGINS / "task/jlms/src/Extension/Jlms.php").read_text(encoding="utf-8")
for kind, handler in {
    "jlms.quiz.expire": "expireQuizzes",
    "jlms.materials.cleanup": "cleanupMaterials",
    "jlms.mail.dispatch": "dispatchMail",
    "jlms.certificates.recovery": "recoverCertificates",
}.items():
    assert re.search(r"'" + re.escape(kind) + r"'\s*=>\s*\[[^\]]*'method'\s*=>\s*'" + handler + r"'", task), (kind, handler)
    assert re.search(r"protected\s+function\s+" + re.escape(handler) + r"\(\s*ExecuteTaskEvent\s+\$event\s*\)\s*:\s*int\b", task), handler
assert task.count("logTask(") == 5, "Task logging requires review for PII/secrets"
assert "$this->logTask('JLMS-TASK-ERROR; routine=' . $routine, 'error');" in task
assert task.count("catch (\\Throwable)") == 4 and "getMessage()" not in task
assert set(re.findall(r"recordRoutineFailure\('([^']+)'\)", task)) == {
    "jlms.quiz.expire", "jlms.materials.cleanup", "jlms.mail.dispatch", "jlms.certificates.recovery"
}

# Verify callback-limited SMTP dispatch, quiz expiry and protected orphan cleanup.
for path, fragment in [
    ("component/administrator/src/Application/QuizAttemptService.php", "max(1,min(100,$limit))"),
    ("component/administrator/src/Application/MaterialService.php", "max(1, min(100, $limit))"),
    ("component/administrator/src/Application/CourseCommunicationService.php", "max(1, min(100, $limit))"),
    ("component/administrator/src/Infrastructure/MailQueue.php", "max(1, min(100, $limit))"),
]:
    assert re.search(r"max\(\s*1\s*,\s*min\(\s*100\s*,\s*\$limit\s*\)\s*\)",
                     (ROOT / path).read_text(encoding="utf-8")), path

cloudflare = (PLUGINS / "jlmsvideo/cloudflarestream/src/Extension/Cloudflarestream.php").read_text(encoding="utf-8")
assert "EnvironmentSecretProvider" in cloudflare, "Cloudflare credentials must be environment references"
assert "'follow_location' => false" in cloudflare, "Remote video transport must not follow redirects"
assert "max(1, min(10, (int)" in cloudflare, "Remote transport timeout must be bounded"
stream_provider = (PLUGINS / "jlmsvideo/cloudflarestream/src/Provider/Provider.php").read_text(encoding="utf-8")
# ACL-DET-02: keep resolved credentials out of provider errors and application logs.
assert "Never include provider response bodies, credentials or token URLs in exceptions/logs" in stream_provider
assert "catch (\\Throwable $error)" in stream_provider and "COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE" in stream_provider
assert "static $" not in stream_provider, "Provider instances must not cache resolved credentials statically"
public_error = (ROOT / "component/administrator/src/Application/PublicLearningError.php").read_text(encoding="utf-8")
log_failure = public_error.split("public static function logFailure(", 1)[1].split("\n    }", 1)[0]
assert "$error->getMessage()" not in log_failure and "$error->getTrace" not in log_failure
assert "correlation=' . $request" in log_failure and "code=' . $key" in log_failure
privacy = (PLUGINS / "privacy/jdlearn/src/Extension/Jdlearn.php").read_text(encoding="utf-8")
assert "onPrivacyCanRemoveData" in privacy and "onPrivacyRemoveData" in privacy
assert "transactionStart()" in privacy and "transactionRollback()" in privacy
assert "#__jlms_certificate_documents" in privacy and "#__jlms_mail_consents" in privacy

media = (ROOT / "component/site/src/Controller/MediaController.php").read_text(encoding="utf-8")
assert "['GET', 'HEAD']" in media and "Cache-Control" in media
assert "getLocalVideoService()->delivery(" in media and "getLocalVideoService()->previewDelivery(" in media
assert "CurriculumService::id(" in media and "MaterialDownload::send(" in media
print("SEC-P1 plugin/task/media review gate: 10 plugin classes, 4 Scheduler tasks, bounded workers, controlled streaming entrypoint")

# CORE-14: category-triggered Finder refresh must remain bounded and complete.
# The semantic Joomla integration is exercised separately in the CI matrices.
finder = (PLUGINS / "finder/jlms/src/Extension/Jlms.php").read_text(encoding="utf-8")
refresh = finder.split("private function reindexAllCourses(): void", 1)[1].split(
    "protected function index(", 1
)[0]
assert "do {" in refresh and "while (count($ids) === 500)" in refresh
assert "->setQuery($query, 0, 500)->loadColumn()" in refresh
assert "$after = (int) $id;" in refresh and "$this->refreshCourse($after);" in refresh
assert "->where($db->quoteName('a.id') . ' > :after')" in refresh
assert "->order($db->quoteName('a.id') . ' ASC')" in refresh
associations = (ROOT / "component/administrator/src/Helper/AssociationsHelper.php").read_text(encoding="utf-8")
edit = associations.split("public function allowEdit(", 1)[1].split("public function getType(", 1)[0]
assert "$actor->authorise('core.manage', 'com_jlms')" in edit
assert "$actor->block" in edit
