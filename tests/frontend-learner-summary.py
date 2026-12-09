#!/usr/bin/env python3
"""FE-05: private learner overview; full history remains on My Courses."""
from pathlib import Path

root = Path(__file__).resolve().parents[1]
read = lambda name: (root / name).read_text(encoding="utf-8")
service = read("component/administrator/src/Application/DashboardService.php")
view = read("component/site/src/View/Dashboard/HtmlView.php")
page = read("component/site/tmpl/dashboard/default.php")
courses = read("component/site/tmpl/mycourses/default.php")
http = read("tests/dashboard-http.py")
css = read("component/media/css/site.css")
assert "public function summary(User $identity, string $uiLanguage): array" in service
summary = service.split("public function summary(", 1)[1]
counters = summary.split("$summary = $this->db->setQuery($counts)->loadObject();", 1)[0]
assert "$this->learning->freshActor($identity)->id" in counters
assert "from('#__jlms_enrollments AS e')->where('e.user_id = :summaryOwner')" in counters
assert "bind(':summaryOwner', $owner, ParameterType::INTEGER)" in counters
assert "Join(" not in counters and "$this->query(" not in counters
assert "COUNT(*) AS history_total" in service and "completed_total" in service and "active_total" in service
assert "cards($identity, $uiLanguage, $recent)" in service and "['access'] === 'available'" in service
assert "setQuery($recentQuery, $offset, 50)" in service
assert "$offset += count($recent)" in service
assert "while ($latest === null && count($recent) === 50)" in service
assert "getDashboardService()" in view and "->summary($app->getIdentity()" in view
assert "getCertificateService()->listForStudent($app->getIdentity())" in view
assert "COM_JLMS_MY_TRAINING" in view and "noindex, nofollow" in view
assert "jlms-dashboard-summary" in page and "jlms-dashboard-latest" in page
for target in ("view=mycourses", "view=mycertificates", "view=preferences", "view=courses"):
    assert target in page, target
assert "task=enrollment.resume&id=" in page
assert "jlms-dashboard-filters" not in page
assert "require __DIR__ . '/_courses.php'" not in page
assert "require __DIR__ . '/_certificates.php'" not in page
assert "require __DIR__ . '/_preferences.php'" not in page
assert "getPagesLinks()" not in page
assert "require DashboardPartials::resolve('dashboard/_courses.php', __DIR__)" in courses
assert "overview='/index.php?option=com_jlms&view=dashboard&lang=en'" in http
assert "dashboard='/index.php?option=com_jlms&view=mycourses&lang=en'" in http
assert "jlms-dashboard-summary" in http
assert ":where(#jlms-dashboard) .jlms-summary-stats" in css
for lang in ("it-IT", "en-GB"):
    ini = read(f"component/site/language/{lang}/com_jlms.ini")
    sys = read(f"component/site/language/{lang}/com_jlms.sys.ini")
    for key in ("COM_JLMS_MY_TRAINING", "COM_JLMS_MY_TRAINING_INTRO",
                "COM_JLMS_MY_TRAINING_CONTINUE", "COM_JLMS_MY_TRAINING_EMPTY",
                "COM_JLMS_MY_CERTIFICATES_COUNT"):
        assert ini.count(key + "=") == 1, (lang, key)
    assert sys.count("COM_JLMS_MENU_DASHBOARD_TITLE=") == 1
print("FE-05 private learner overview, summary and dedicated views: OK")

# Visual-04: compact, bounded owner projections and real menu heading.
assert "upcomingRows" in service and "0, 3" in service
assert "->resumeTarget($identity, $uiLanguage, $card['id'], true)" in service
assert "lesson_title" in page and "recentCertificates" in view
assert "array_slice(" in view and "page_heading" in view
assert "data-jlms-resume-card" in page and "data-jlms-summary-count" in page
assert "data-jlms-upcoming" in page and "data-jlms-recent-certificates" in page
