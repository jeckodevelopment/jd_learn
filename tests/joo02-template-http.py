#!/usr/bin/env python3
"""JOO-02: native Joomla template and override regression on the disposable site."""

from html import escape
import json
import os
from pathlib import Path
import re
import runpy
import shutil
import subprocess
import tempfile
from urllib.parse import urlencode, urljoin
from zipfile import ZipFile


TEMPLATE = "joo02fixture"
VIEWS = {
    "courses": "jlms-courses",
    "categories": "jlms-categories",
    "pathways": "jlms-pathways",
    "teachers": "jlms-teachers",
}
STYLE_PHP = r"""
$db = new PDO(getenv('JLMS_TEST_DSN'), getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
if ($argv[1] === 'read') {
    echo json_encode($db->query("SELECT id, home FROM joomla_template_styles WHERE client_id=0")
        ->fetchAll(PDO::FETCH_ASSOC), JSON_THROW_ON_ERROR);
} elseif ($argv[1] === 'select') {
    $id = $db->query("SELECT id FROM joomla_template_styles WHERE client_id=0
        AND template='joo02fixture'")->fetchColumn();
    if (!$id) { throw new RuntimeException('Fixture template not installed'); }
    $db->exec("UPDATE joomla_template_styles SET home='0' WHERE client_id=0 AND home='1'");
    $db->prepare("UPDATE joomla_template_styles SET home='1' WHERE id=?")->execute([$id]);
} elseif ($argv[1] === 'restore') {
    $db->exec("UPDATE joomla_template_styles SET home='0' WHERE client_id=0 AND template='joo02fixture'");
    $update = $db->prepare("UPDATE joomla_template_styles SET home=? WHERE id=? AND client_id=0");
    foreach (json_decode($argv[2], true, 32, JSON_THROW_ON_ERROR) as $row) {
        $update->execute([$row['home'], $row['id']]);
    }
}
"""


def style(operation, *args):
    return subprocess.check_output(["php", "-r", STYLE_PHP, operation, *args], text=True)


def install_template(root, directory):
    manifest = """<?xml version="1.0" encoding="utf-8"?>
<extension type="template" client="site" method="upgrade">
  <name>joo02fixture</name><version>1.0.0</version>
  <files><filename>index.php</filename><filename>templateDetails.xml</filename></files>
</extension>"""
    index = """<?php defined('_JEXEC') or die; ?>
<!doctype html><html lang="en"><head><meta name="viewport" content="width=device-width, initial-scale=1">
<jdoc:include type="metas" /><jdoc:include type="styles" /><jdoc:include type="scripts" />
<style>body{margin:0;font:16px sans-serif}#joo02-host{display:grid;grid-template-columns:minmax(0,1fr) 12rem;gap:1rem;padding:1rem}#joo02-main{min-width:0}#jlms-courses .jlms-course-card{padding:7px}#jlms-courses{--jlms-color-text:#123456;--jlms-color-surface:#eaf1f8;--jlms-radius:1rem;--jlms-font-family:serif;--jlms-font-size:15px;--jlms-grid-gap:13px;--jlms-border-width:2px;--jlms-shadow:0 2px 6px #0002;--jlms-content-max-width:65rem}@media(max-width:650px){#joo02-host{grid-template-columns:minmax(0,1fr)}}</style>
</head><body><header id="joo02-template">Alternative template</header><div id="joo02-host"><main id="joo02-main"><jdoc:include type="message" /><jdoc:include type="component" /></main><aside id="joo02-sidebar">Sidebar</aside></div></body></html>"""
    package = directory / "template.zip"
    with ZipFile(package, "w") as archive:
        archive.writestr("templateDetails.xml", manifest)
        archive.writestr("index.php", index)
    subprocess.run(
        ["php", str(root / "cli/joomla.php"), "extension:install", "--path=" + str(package), "--no-interaction"],
        check=True,
    )


def verify(html, root_id, alternate=False):
    if html.count('id="' + root_id + '"') != 1:
        raise RuntimeError("Missing or repeated root: " + root_id)
    if "SECRET_LESSON_BODY" in html:
        raise RuntimeError("Protected lesson body leaked through a template")
    if alternate != ('id="joo02-template"' in html):
        raise RuntimeError("Unexpected active Joomla template")
    if not re.search(r"/media/com_jlms/css/site(?:[.]min)?[.]css", html):
        raise RuntimeError("Missing native WAM stylesheet")
    dom = runpy.run_path(str(Path(__file__).with_name("frontend-dom-runtime.py")))
    dom["verify"](html, root=root_id, strict_document=True)


BROWSER_PROBE = r"""
<script>
window.addEventListener('load', () => {
    const view = document.getElementById('jlms-courses');
    const card = view.querySelector('.jlms-course-card');
    const style = getComputedStyle(view);
    const cardStyle = getComputedStyle(card);
    const gridStyle = getComputedStyle(view.querySelector('.jlms-course-grid'));
    const action = card.querySelector('.jlms-course-card__action');
    const sample = document.createElement('span');
    sample.style.color = 'var(--jlms-color-on-primary, #fff)';
    sample.style.backgroundColor = 'var(--jlms-color-primary)';
    view.append(sample);
    const expectedColor = getComputedStyle(sample).color;
    const expectedBackground = getComputedStyle(sample).backgroundColor;
    sample.remove();
    const actionStyle = action && getComputedStyle(action);
    const luminance = color => {
        const channels = color.match(/\d+(?:\.\d+)?/g).slice(0, 3).map(channel => {
            const value = Number(channel) / 255;
            return value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4;
        });
        return 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
    };
    const primaryContrast = actionStyle && [luminance(actionStyle.color),
        luminance(actionStyle.backgroundColor)].sort((a, b) => a - b);
    const primitiveOk = !!actionStyle
        && (primaryContrast[1] + 0.05) / (primaryContrast[0] + 0.05) >= 4.5
        && actionStyle.color === expectedColor
        && actionStyle.backgroundColor === expectedBackground
        && parseFloat(actionStyle.minBlockSize) >= 40;
    const fallback = document.createElement('span');
    fallback.className = 'jlms-teacher-avatar jlms-teacher-avatar--fallback';
    fallback.textContent = 'AB';
    view.append(fallback);
    const avatarStyle = getComputedStyle(fallback);
    const avatarOk = avatarStyle.borderRadius === '50%'
        && avatarStyle.width === avatarStyle.height
        && avatarStyle.display === 'inline-grid';
    fallback.remove();
    const disclosure = view.querySelector('.jlms-catalog-disclosure');
    const activeDisclosure = disclosure && disclosure.open;
    const cover = card.querySelector('.jlms-course-card__cover');
    const coverRect = cover && cover.getBoundingClientRect();
    const coverOk = !!coverRect && Math.abs(coverRect.width / coverRect.height - 16 / 9) < 0.03;
    const filter = view.querySelector('#jlms-catalog-search');
    filter.focus({preventScroll: true});
    const query = new URLSearchParams(location.search).get('filter[search]');
    const formOk = !!query && document.activeElement === filter && filter.matches(':focus-visible')
        && getComputedStyle(filter).outlineStyle === 'solid'
        && parseFloat(getComputedStyle(filter).outlineWidth) >= 3
        && Array.from(filter.labels).some(label => label.textContent.trim())
        && new FormData(filter.form).get('filter[search]') === query;
    filter.blur();
    const details = document.createElement('details');
    details.innerHTML = '<summary>More information</summary><label>Progress '
        + '<progress max="100" value="60">60%</progress></label>';
    view.append(details);
    const summary = details.querySelector('summary');
    const progress = details.querySelector('progress');
    const initiallyHidden = !details.open && !progress.checkVisibility();
    summary.click();
    const disclosureOk = initiallyHidden && details.open
        && summary.textContent.trim() && progress.labels.length === 1
        && progress.position === 0.6 && progress.getBoundingClientRect().height > 0;
    summary.click();
    const nativeOk = disclosureOk && !details.open;
    details.remove();
    const hostControl = document.createElement('button');
    hostControl.className = 'jlms-button';
    document.body.append(hostControl);
    const hostOk = getComputedStyle(hostControl).backgroundColor !== expectedBackground;
    hostControl.remove();
    const host = document.getElementById('joo02-sidebar');
    const alternate = !!document.getElementById('joo02-template');
    const ok = activeDisclosure && coverOk && primitiveOk && avatarOk && formOk && nativeOk && hostOk && view.scrollWidth <= view.clientWidth + 2
        && card.getBoundingClientRect().width <= view.clientWidth + 2
        && (!alternate || (style.color === 'rgb(18, 52, 86)'
            && cardStyle.backgroundColor === 'rgb(234, 241, 248)'
            && cardStyle.borderTopLeftRadius === '16px'
            && style.fontFamily === 'serif'
            && style.fontSize === '15px'
            && style.maxWidth === '1040px'
            && gridStyle.rowGap === '13px'
            && cardStyle.borderTopWidth === '2px'
            && cardStyle.paddingTop === '7px'
            && cardStyle.boxShadow !== 'none'
            && host && getComputedStyle(host).fontSize === '16px'));
    document.documentElement.setAttribute('data-joo02-browser', ok ? 'pass' : 'fail');
    document.documentElement.setAttribute('data-joo02-width', String(window.innerWidth));
});
</script>
"""


COURSE_BROWSER_PROBE = r"""
<script>
window.addEventListener('load', () => {
    const view = document.getElementById('jlms-course');
    const main = document.getElementById('jlms-course-main');
    const sidebar = document.getElementById('jlms-course-sidebar');
    const supplement = document.getElementById('jlms-course-supplemental');
    const inner = sidebar.querySelector('.jlms-course-sidebar__inner');
    const m = main.getBoundingClientRect();
    const s = sidebar.getBoundingClientRect();
    const o = supplement.getBoundingClientRect();
    const wide = view.clientWidth > 55 * parseFloat(getComputedStyle(document.documentElement).fontSize);
    const layoutOk = wide
        ? s.left >= m.right - 2 && m.width / (m.width + s.width) > 0.6
            && getComputedStyle(inner).position === 'sticky'
        : s.top >= m.bottom - 2 && o.top >= s.bottom - 2
            && getComputedStyle(inner).position === 'static';
    const cover = main.querySelector('#jlms-course-cover img');
    const coverOk = !cover || getComputedStyle(cover).objectFit === 'contain';
    const order = document.getElementById('jlms-course-access').compareDocumentPosition(
        document.getElementById('jlms-course-outline')
    ) & Node.DOCUMENT_POSITION_FOLLOWING;
    const ok = layoutOk && coverOk && order && view.scrollWidth <= view.clientWidth + 2;
    document.documentElement.dataset.joo02Browser = ok ? 'pass' : 'fail';
    document.documentElement.dataset.joo02Width = String(window.innerWidth);
});
</script>
"""


def browser_probe(root, url):
    browser = shutil.which("chromium")
    if not browser:
        raise RuntimeError("JOO-02 browser requested but Chromium unavailable")
    for width in (360, 768, 1280):
        with tempfile.TemporaryDirectory() as profile:
            # Chromium can clamp top-level window sizes. An explicit same-origin
            # browsing context has the exact viewport required by the test.
            with tempfile.NamedTemporaryFile(
                dir=root, suffix=".html", prefix="joo02-", mode="w", encoding="utf-8"
            ) as frame:
                frame.write(
                    '<!doctype html><meta charset="utf-8"><iframe style="border:0" '
                    'width="' + str(width) + '" height="850" src="' + escape(url, quote=True) +
                    '" onload="const d=this.contentDocument.documentElement;'
                    "document.documentElement.dataset.joo02Browser=d.dataset.joo02Browser||'missing';"
                    'document.documentElement.dataset.joo02Width=d.dataset.joo02Width||0"></iframe>'
                )
                frame.flush()
                wrapper_url = urljoin(url, "/" + Path(frame.name).name)
                result = subprocess.run(
                    [browser, "--headless", "--no-sandbox", "--disable-dev-shm-usage",
                     "--disable-background-networking", "--no-first-run",
                     "--user-data-dir=" + profile, "--window-size=1440,1000",
                     "--virtual-time-budget=3000", "--dump-dom", wrapper_url],
                    check=True, capture_output=True, text=True, timeout=40,
                )
        if 'data-joo02-browser="pass"' not in result.stdout:
            raise RuntimeError("JOO-02 responsive/custom style probe failed at " + str(width))
        if f'data-joo02-width="{width}"' not in result.stdout:
            raise RuntimeError("JOO-02 browser viewport does not match " + str(width))
        print(json.dumps({"joo02_browser_viewport": width, "status": "passed"}))



def browser_route_matrix(root, url, root_id, template):
    """Measure the installed layout in actual browsing contexts at three widths."""
    browser = shutil.which("chromium")
    if not browser:
        raise RuntimeError("JOO-02 browser requested but Chromium unavailable")
    frames = "".join(
        '<iframe style="border:0" width="' + str(width) + '" height="850" '
        'data-width="' + str(width) + '" data-root="' + escape(root_id, quote=True) +
        '" onload="check(this)" src="' + escape(url, quote=True) + '"></iframe>'
        for width in (320, 768, 1280)
    )
    script = """<script>
    function check(frame) {
        try {
            const doc = frame.contentDocument;
            const view = doc.getElementById(frame.dataset.root);
            const width = Number(frame.dataset.width);
            const ok = frame.contentWindow.innerWidth === width && view
                && view.getBoundingClientRect().width > 0
                && view.scrollWidth <= view.clientWidth + 2
                && doc.documentElement.scrollWidth <= doc.documentElement.clientWidth + 2;
            frame.dataset.result = ok ? 'pass' : 'fail';
        } catch (error) {
            frame.dataset.result = 'error';
        }
    }
    </script>"""
    with tempfile.TemporaryDirectory() as profile:
        with tempfile.NamedTemporaryFile(
            dir=root, suffix=".html", prefix="joo02-matrix-", mode="w", encoding="utf-8"
        ) as wrapper:
            wrapper.write('<!doctype html><meta charset="utf-8">' + script + frames)
            wrapper.flush()
            wrapper_url = urljoin(url, "/" + Path(wrapper.name).name)
            result = subprocess.run(
                [browser, "--headless", "--no-sandbox", "--disable-dev-shm-usage",
                 "--disable-background-networking", "--no-first-run",
                 "--user-data-dir=" + profile, "--virtual-time-budget=6000",
                 "--dump-dom", wrapper_url],
                check=True, capture_output=True, text=True, timeout=60,
            )
    passed = result.stdout.count('data-result="pass"')
    if passed != 3:
        raise RuntimeError(f"JOO-02 {template}/{root_id}: {passed}/3 responsive viewports passed")
    print(json.dumps({"joo02_template": template, "view": root_id,
                      "viewports": [320, 768, 1280], "status": "passed"}))


def run(root, get, course_url):
    if os.environ.get("JLMS_TEST_DISPOSABLE") != "1":
        raise RuntimeError("Disposable Joomla site required")
    root = Path(root).resolve()
    routes = [(f"/index.php?option=com_jlms&view={view}", root_id) for view, root_id in VIEWS.items()]
    routes.append((course_url, "jlms-course"))
    previous = style("read")
    if not (root / "templates/cassiopeia/index.php").is_file():
        raise RuntimeError("Cassiopeia missing")
    checks = 0
    with tempfile.TemporaryDirectory() as temp:
        install_template(root, Path(temp))
        try:
            for alternate in (False, True):
                if alternate:
                    style("select")
                for path, root_id in routes:
                    page_url, html = get(path)
                    verify(html, root_id, alternate)
                    if os.environ.get("JLMS_JOO02_BROWSER") == "1":
                        browser_route_matrix(root, page_url, root_id,
                                             TEMPLATE if alternate else "cassiopeia")
                    checks += 1
                template = TEMPLATE if alternate else "cassiopeia"
                if os.environ.get("JLMS_JOO02_BROWSER") == "1":
                    course_override = root / "templates" / template / "html/com_jlms/course/default.php"
                    if course_override.exists():
                        raise RuntimeError("Refusing to overwrite an existing course layout override")
                    course_override.parent.mkdir(parents=True, exist_ok=True)
                    shutil.copyfile(root / "components/com_jlms/tmpl/course/default.php", course_override)
                    try:
                        with course_override.open("a", encoding="utf-8") as stream:
                            stream.write(COURSE_BROWSER_PROBE)
                        course_page, _ = get(course_url)
                        browser_probe(root, course_page)
                    finally:
                        course_override.unlink()
                override = root / "templates" / template / "html/com_jlms/courses/default.php"
                if override.exists():
                    raise RuntimeError("Refusing to overwrite an existing layout override")
                override.parent.mkdir(parents=True, exist_ok=True)
                source = root / "components/com_jlms/tmpl/courses/default.php"
                shutil.copyfile(source, override)
                try:
                    # Keep the override immutable while PHP's HTTP server is running.
                    # Use a separate URL for the essential-style request, so cached
                    # HTML or cached PHP bytecode cannot reuse the previous mode.
                    with override.open("a", encoding="utf-8") as stream:
                        stream.write(
                            '\n<span id="joo02-layout-proof" hidden></span>\n'
                            + "<?php if (\\Joomla\\CMS\\Factory::getApplication()->getInput()"
                            "->getInt('joo02_essential', 0) === 1) { "
                            "$this->getDocument()->getWebAssetManager()->disableStyle('com_jlms.site'); "
                            "echo '<span id=\"joo02-essential-proof\" hidden></span>'; } ?>\n"
                            + BROWSER_PROBE
                        )
                    _, initial = get(routes[0][0])
                    if not re.search(r'<details class="jlms-catalog-disclosure">', initial):
                        raise RuntimeError("Visual-02: default catalogue filters must be collapsed")
                    query = urlencode({"filter[search]": "Publication fixture"})
                    path = routes[0][0] + "&" + query
                    page_url, html = get(path)
                    verify(html, "jlms-courses", alternate)
                    if not re.search(r'<details class="jlms-catalog-disclosure" open>', html):
                        raise RuntimeError("Visual-02: active search must open catalogue filters")
                    if 'id="jlms-catalog-clear-filters"' not in html:
                        raise RuntimeError("Visual-02: active catalogue filters must be resettable")
                    if 'id="joo02-layout-proof"' not in html or "Publication fixture" not in html:
                        raise RuntimeError("Native override or catalog filter failed")
                    _, html = get(routes[0][0] + "&" + urlencode({"filter[search]": "SECRET_LESSON_BODY"}))
                    if "Publication fixture" in html:
                        raise RuntimeError("Override changed protected search semantics")
                    if os.environ.get("JLMS_JOO02_BROWSER") == "1":
                        browser_probe(root, page_url)
                    # Native WAM opt-out: preserve public content and filtering without product CSS.
                    _, essential = get(path + "&joo02_essential=1")
                    assertions = {
                        "correct_template": alternate == ('id="joo02-template"' in essential),
                        "override_executed": 'id="joo02-essential-proof"' in essential,
                        "style_disabled": not re.search(r"/media/com_jlms/css/site(?:[.]min)?[.]css", essential),
                        "essential_retained": bool(re.search(r"/media/com_jlms/css/essential(?:[.]min)?[.]css", essential)),
                        "catalog_root": 'id="jlms-courses"' in essential,
                        "filter_form": 'id="jlms-catalog-filters"' in essential,
                        "published_course": 'Publication fixture' in essential,
                        "protected_content_excluded": 'SECRET_LESSON_BODY' not in essential,
                    }
                    failures = [name for name, passed in assertions.items() if not passed]
                    if failures:
                        raise RuntimeError(
                            "JOO-02 essential mode (" + template + "): " + ", ".join(failures)
                        )
                    _, normal = get(path)
                    verify(normal, "jlms-courses", alternate)
                    if 'id="joo02-essential-proof"' in normal:
                        raise RuntimeError("Essential mode leaked into the normal catalogue request")
                    checks += 4
                finally:
                    override.unlink()
        finally:
            style("restore", previous)
    print(json.dumps({"joo02_native_template_http_checks": checks, "status": "passed",
                      "scope": "Cassiopeia and installed independent template, public routes and catalog override"}))
