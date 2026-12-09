#!/usr/bin/env python3
"""CORE-06: resolve literal Joomla translation keys across component sources.

Language-file parity alone cannot detect a source reference missing from *both*
translations. This gate checks static COM_JLMS_ calls in every component PHP
file against both locale catalogs for the corresponding Joomla client.
Computed keys and Mail Templates configured on a real site remain separate.
Administrator XML forms and config, plus site menu item XML loaded by Joomla's
administrator, are checked against the administrator language catalogs.
"""
from __future__ import annotations

import argparse
from pathlib import Path
import re
import sys
import tempfile

ROOT = Path(__file__).resolve().parents[1]
CLIENTS = ("site", "administrator")
LOCALES = ("it-IT", "en-GB")
WORKFLOW_RUNTIME_KEYS = {
    "COM_JLMS_IN_REVIEW",
    "COM_JLMS_SUBMIT_REVIEW_DRAFT",
    "COM_JLMS_SUBMIT_REVIEW_UPDATE",
    "COM_JLMS_RETURN_INITIAL_DRAFT",
    "COM_JLMS_RETURN_PUBLISHED_DRAFT",
}
TEXT_CALL = re.compile(
    r"""(?:\\?Joomla\\CMS\\Language\\)?Text\s*::\s*"""
    r"""(?:_|sprintf|plural|script)\s*\(\s*(['"])((?:COM_JLMS|PLG)_[A-Z0-9_]+)\1""",
)
LITERAL = re.compile(r"^([A-Z][A-Z0-9_]+)\s*=")
# Literal error codes, prebuilt message-key maps and dynamic Text::_('...') lookups
# must also have translations; the existing Text::_ regex misses these cases.
KEY_LITERALS = re.compile(r"""(['"])(COM_JLMS_[A-Z0-9_]+)\1""")


def translated_keys(root: Path, client: str, locale: str, *, runtime: bool = False) -> set[str]:
    directory = root / "component" / client / "language" / locale
    keys: set[str] = set()
    for file in (("com_jlms.ini",) if runtime else ("com_jlms.ini", "com_jlms.sys.ini")):
        for line in (directory / file).read_text(encoding="utf-8-sig").splitlines():
            match = LITERAL.match(line)
            if match:
                keys.add(match.group(1))
    return keys


def source_keys(source: str) -> set[str]:
    return {match.group(2) for match in TEXT_CALL.finditer(source)}



# Only literal PHP concatenations can be statically proven. Variables and
# interpolation remain subject to runtime coverage.
STATIC_JOINED_TEXT = re.compile(
    r"""(?:\\?Joomla\\CMS\\Language\\)?Text\s*::\s*"""
    r"""(?:_|sprintf|plural|script)\s*\(\s*"""
    r"""((?:(?:'[^'\r\n]*'|"[^"\r\n]*")\s*\.\s*)+"""
    r"""(?:'[^'\r\n]*'|"[^"\r\n]*"))\s*(?:,|\))""",
)
QUOTED_FRAGMENT = re.compile(r"""(['"])([^'"\r\n]*)\1""")


def static_joined_keys(source: str) -> set[str]:
    """Resolve quoted-only expressions, never computed variables."""
    keys: set[str] = set()
    for match in STATIC_JOINED_TEXT.finditer(source):
        fragments = QUOTED_FRAGMENT.findall(match.group(1))
        key = "".join(value for _, value in fragments)
        if re.fullmatch(r"COM_JLMS_[A-Z0-9_]+", key):
            keys.add(key)
    return keys


def translatable_literal_pool(source: str) -> set[str]:
    """Static error/status values and key maps, not the default-mail namespace guard."""
    # The guard recognizes a namespace, not a key. Complete default keys in the
    # installer and all of their localized values still go through their gates.
    source = re.sub(
        r"""str_starts_with\(\$value,\s*(['"])COM_JLMS_MAIL_DEFAULT_\1\)""", "", source
    )
    return {match.group(2) for match in KEY_LITERALS.finditer(source)}


def extract_xml_keys(source: str) -> set[str]:
    """XML option element text is not necessarily quoted like an attribute."""
    return set(re.findall(r"\bCOM_JLMS_[A-Z0-9_]+\b", source))


def inspect(root: Path) -> tuple[list[str], dict]:
    failures: list[str] = []
    report: dict[str, dict] = {}
    for client in CLIENTS:
        basedir = root / "component" / client
        sources = list(basedir.rglob("*.php"))
        xml_sources = list(basedir.rglob("*.xml")) if client == "administrator" else []
        if client == "site":
            xml_sources = [path for path in (basedir / "tmpl").rglob("*.xml")]
        if not sources:
            failures.append(f"{client}: no PHP source files to inspect")
        discovered: dict[str, list[str]] = {}
        for filename in sources:
            source = filename.read_text(encoding="utf-8")
            for key in source_keys(source) | translatable_literal_pool(source) | static_joined_keys(source):
                discovered.setdefault(key, []).append(str(filename.relative_to(root)))
        locales = {loc: translated_keys(root, client, loc) for loc in LOCALES}
        runtime_discovered = {
            key
            for filename in sources
            for key in source_keys(filename.read_text(encoding="utf-8"))
            | static_joined_keys(filename.read_text(encoding="utf-8"))
        }
        if client == "administrator":
            runtime_discovered.update(
                key
                for filename in sources
                for key in translatable_literal_pool(filename.read_text(encoding="utf-8"))
                if key in WORKFLOW_RUNTIME_KEYS
            )
        for locale in LOCALES:
            runtime_keys = translated_keys(root, client, locale, runtime=True)
            for key in sorted(runtime_discovered & locales[locale] - runtime_keys):
                failures.append(
                    f"{client}/{locale}: runtime UI key {key} exists only in system catalog"
                )
        for key, paths in sorted(discovered.items()):
            for locale in LOCALES:
                if key not in locales[locale]:
                    failures.append(
                        f"{client}/{locale}: missing literal UI key {key}"
                        f" referenced by {paths[0]}"
                    )
        xml_discovered: dict[str, list[str]] = {}
        for filename in xml_sources:
            source = filename.read_text(encoding="utf-8")
            for key in extract_xml_keys(source):
                xml_discovered.setdefault(key, []).append(str(filename.relative_to(root)))
        # Site menu item XML is rendered in the administrator's menu editor.
        xml_client = "administrator" if client == "site" else client
        xml_locales = {loc: translated_keys(root, xml_client, loc) for loc in LOCALES}
        for key, paths in sorted(xml_discovered.items()):
            for locale in LOCALES:
                if key not in xml_locales[locale]:
                    failures.append(
                        f"{xml_client}/{locale}: missing literal XML key {key}"
                        f" referenced by {paths[0]}"
                    )
        # Computed keys require a separate runtime/catalog exercise, not
        # silent inclusion in this static claim of coverage.
        dynamic_count = sum(
            len(re.findall(r"\bText\s*::\s*_\s*\(\s*(?!['\"])", p.read_text(encoding="utf-8")))
            for p in sources
        )
        report[client] = {
            "php_files": len(sources),
            "xml_files": len(xml_sources),
            "literal_keys": len(discovered) + len(xml_discovered),
            "references": sum(map(len, discovered.values())) + sum(map(len, xml_discovered.values())),
            "computed_text_sites": dynamic_count,
        }
    plugins_dir = root / "plugins"
    if plugins_dir.is_dir():
        plugin_roots = sorted({p.parents[2] for p in plugins_dir.rglob("*.ini")})
        plg_php_count = 0
        plg_xml_count = 0
        plg_key_count = 0
        plg_ref_count = 0
        for plugin_root in plugin_roots:
            plugin_rel = plugin_root.relative_to(root).as_posix()
            plg_php = list(plugin_root.rglob("*.php"))
            plg_xml = [p for p in plugin_root.rglob("*.xml") if "language" not in p.parts]
            plg_php_count += len(plg_php)
            plg_xml_count += len(plg_xml)
            plg_locales: dict[str, tuple[set[str], set[str]]] = {}
            for locale in LOCALES:
                lang_dir = plugin_root / "language" / locale
                runtime_set: set[str] = set()
                all_set: set[str] = set()
                if lang_dir.is_dir():
                    for ini_path in sorted(lang_dir.glob("*.ini")):
                        keys = {
                            m.group(1)
                            for line in ini_path.read_text(encoding="utf-8-sig").splitlines()
                            if (m := LITERAL.match(line))
                        }
                        all_set |= keys
                        if not ini_path.name.endswith(".sys.ini"):
                            runtime_set |= keys
                plg_locales[locale] = (runtime_set, all_set)
            php_keys: dict[str, list[str]] = {}
            for php_file in plg_php:
                for key in source_keys(php_file.read_text(encoding="utf-8")):
                    php_keys.setdefault(key, []).append(str(php_file.relative_to(root)))
            xml_keys: dict[str, list[str]] = {}
            for xml_file in plg_xml:
                for m in re.finditer(r"""(?:PLG|COM_JLMS)_[A-Z0-9_]+""", xml_file.read_text(encoding="utf-8")):
                    xml_keys.setdefault(m.group(0), []).append(str(xml_file.relative_to(root)))
            plg_key_count += len(php_keys) + len(xml_keys)
            plg_ref_count += sum(map(len, php_keys.values())) + sum(map(len, xml_keys.values()))
            for key, paths in sorted(php_keys.items()):
                for locale in LOCALES:
                    runtime_set, all_set = plg_locales[locale]
                    if key not in runtime_set:
                        if key in all_set:
                            failures.append(
                                f"{plugin_rel}/{locale}: runtime plugin key {key} exists only in .sys.ini"
                            )
                        else:
                            failures.append(
                                f"{plugin_rel}/{locale}: missing literal plugin key {key} referenced by {paths[0]}"
                            )
            for key, paths in sorted(xml_keys.items()):
                for locale in LOCALES:
                    _, all_set = plg_locales[locale]
                    if key not in all_set:
                        failures.append(
                            f"{plugin_rel}/{locale}: missing literal plugin XML key {key} referenced by {paths[0]}"
                        )
        report["plugins"] = {
            "plugins": len(plugin_roots),
            "php_files": plg_php_count,
            "xml_files": plg_xml_count,
            "literal_keys": plg_key_count,
            "references": plg_ref_count,
        }
    return failures, report


def self_test() -> None:
    assert source_keys("Text::_('COM_JLMS_HELLO')") == {"COM_JLMS_HELLO"}
    assert source_keys('Text::sprintf("COM_JLMS_WORLD", $value)') == {"COM_JLMS_WORLD"}
    assert source_keys(r"\Joomla\CMS\Language\Text::_('COM_JLMS_A')") == {"COM_JLMS_A"}
    assert not source_keys("Text::_(implode('_', ['COM', 'JLMS', 'HELLO']))")
    assert static_joined_keys("Text::_('COM_JLMS_' . 'HELLO')") == {"COM_JLMS_HELLO"}
    assert static_joined_keys('Text::sprintf("COM_JLMS_" . "WORLD", $n)') == {"COM_JLMS_WORLD"}
    assert not static_joined_keys("Text::_('COM_JLMS_' . $suffix)")
    assert not static_joined_keys("Text::_('OTHER_' . 'KEY')")
    assert translatable_literal_pool("$error = 'COM_JLMS_BAD_REQUEST';") == {"COM_JLMS_BAD_REQUEST"}
    guard = "str_starts_with($value, 'COM_JLMS_MAIL_DEFAULT_')"
    assert not translatable_literal_pool(guard)
    assert translatable_literal_pool(guard + "; Text::_('COM_JLMS_MAIL_DEFAULT_');") == {
        "COM_JLMS_MAIL_DEFAULT_"
    }

    assert translatable_literal_pool("['bad' => 'COM_JLMS_ERROR']") == {"COM_JLMS_ERROR"}
    assert not translatable_literal_pool("['bad' => 'OTHER_PREFIX_ERROR']")
    assert extract_xml_keys('<option value="0">COM_JLMS_OPTION</option>') == {'COM_JLMS_OPTION'}
    with tempfile.TemporaryDirectory() as d:
        root = Path(d)
        for client in CLIENTS:
            php = root / "component" / client / "tmpl" / "view.php"
            php.parent.mkdir(parents=True)
            php.write_text("<?php Text::_('COM_JLMS_HELLO');", encoding="utf-8")
            for locale in LOCALES:
                folder = root / "component" / client / "language" / locale
                folder.mkdir(parents=True)
                (folder / "com_jlms.ini").write_text(
                    'COM_JLMS_HELLO="Hello"\n', encoding="utf-8"
                )
                (folder / "com_jlms.sys.ini").write_text("", encoding="utf-8")
        errors, report = inspect(root)
        assert not errors and all(r["literal_keys"] == 1 for r in report.values())
        administrator_xml = root / "component/administrator/config.xml"
        administrator_xml.write_text(
            '<config><field label="COM_JLMS_XML_OPTION"><option value="0">COM_JLMS_BARE_OPTION</option></field></config>', encoding="utf-8"
        )
        errors, _ = inspect(root)
        assert any("COM_JLMS_XML_OPTION" in error and "administrator/it-IT" in error for error in errors)
        assert any("COM_JLMS_BARE_OPTION" in error and "administrator/en-GB" in error for error in errors)
        administrator_xml.unlink()
        missing = root / "component/site/language/it-IT/com_jlms.ini"
        missing.write_text('COM_JLMS_DIFFERENT="No"\n', encoding="utf-8")
        errors, _ = inspect(root)
        assert len(errors) == 1 and "site/it-IT" in errors[0]
        missing.write_text('COM_JLMS_HELLO="Hello"\n', encoding="utf-8")
        sys_catalog = root / "component/site/language/it-IT/com_jlms.sys.ini"
        missing.write_text("", encoding="utf-8")
        sys_catalog.write_text('COM_JLMS_HELLO="Hello"\n', encoding="utf-8")
        errors, _ = inspect(root)
        assert len(errors) == 1 and "only in system catalog" in errors[0]
        missing.write_text('COM_JLMS_HELLO="Hello"\n', encoding="utf-8")
        sys_catalog.write_text("", encoding="utf-8")
        site_php = root / "component/site/tmpl/view.php"
        site_php.write_text("<?php Text::_('COM_JLMS_' . 'MISSING');", encoding="utf-8")
        errors, _ = inspect(root)
        assert any("COM_JLMS_MISSING" in error for error in errors)
        site_php.write_text("<?php Text::_('COM_JLMS_HELLO');", encoding="utf-8")
        plg_php = root / "plugins/task/jlms/src/Extension/Jlms.php"
        plg_php.parent.mkdir(parents=True)
        plg_php.write_text("<?php Text::_('PLG_TASK_JLMS_RUN');", encoding="utf-8")
        for locale in LOCALES:
            plg_lang = root / "plugins/task/jlms/language" / locale
            plg_lang.mkdir(parents=True)
            (plg_lang / "plg_task_jlms.ini").write_text('PLG_TASK_JLMS_RUN="Run"\n', encoding="utf-8")
        assert not inspect(root)[0]
        (root / "plugins/task/jlms/language/en-GB/plg_task_jlms.ini").write_text("", encoding="utf-8")
        errors, _ = inspect(root)
        assert any("missing literal plugin key PLG_TASK_JLMS_RUN" in error for error in errors)



def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--self-test", action="store_true")
    opts = parser.parse_args()
    if opts.self_test:
        self_test()
        print("CORE-06 source key negative fixtures: OK")
        return 0
    failures, report = inspect(ROOT)
    for msg in failures[:100]:
        print("CORE-06: " + msg, file=sys.stderr)
    print(f"CORE-06 distributed PHP/XML literal key coverage: {report}; failures={len(failures)}")
    return 1 if failures else 0


if __name__ == "__main__":
    raise SystemExit(main())
