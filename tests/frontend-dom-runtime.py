#!/usr/bin/env python3
"""UI-07: actual rendered Joomla DOM contract checks, not source-only assertions.

Checks that JD Learn IDs do not collide with modules/other component output and
that the two independent public CSS customization selectors are effective in
the rendered ancestor/descendant structure.
"""
from collections import Counter
from html.parser import HTMLParser
import json
from pathlib import Path

VOID = {"area", "base", "br", "col", "embed", "hr", "img", "input", "link", "meta", "param", "source", "track", "wbr"}

class Document(HTMLParser):
    def __init__(self, markup):
        super().__init__(convert_charrefs=True)
        self.ids = []
        self.elements = []
        self.stack = []
        self.feed(markup)

    def handle_starttag(self, tag, attrs):
        attr = dict(attrs)
        ancestor_ids = tuple(a["id"] for a in self.stack if a["id"])
        element = {
            "tag": tag,
            "attrs": attr,
            "id": attr.get("id", ""),
            "classes": set(attr.get("class", "").split()),
            "ancestors": ancestor_ids,
        }
        self.elements.append(element)
        if element["id"]:
            self.ids.append(element["id"])
        if tag not in VOID:
            self.stack.append(element)

    def handle_startendtag(self, tag, attrs):
        self.handle_starttag(tag, attrs)
        if tag not in VOID:
            self.handle_endtag(tag)

    def handle_endtag(self, tag):
        for position in range(len(self.stack) - 1, -1, -1):
            if self.stack[position]["tag"] == tag:
                del self.stack[position:]
                return

def verify(markup, *, root, scoped_class=None, strict_document=False):
    page = Document(markup)
    ids = Counter(page.ids)
    duplicates = sorted(key for key, count in ids.items()
                        if count > 1 and (strict_document or key.startswith("jlms-")))
    assert not duplicates, ("Duplicate JD Learn IDs on the rendered page", duplicates)
    assert ids[root] == 1, ("Expected exactly one JD Learn root", root, ids[root])
    # Resolve ID references against the full rendered document, not a subtree.
    for element in page.elements:
        attrs = element["attrs"]
        for attribute in ("for", "aria-labelledby", "aria-describedby", "aria-controls",
                          "aria-owns", "aria-activedescendant"):
            for target in attrs.get(attribute, "").split():
                if target.startswith("jlms-") or (attribute == "for"
                        and element["tag"] == "label" and root in element["ancestors"]):
                    assert ids[target] == 1, ("Unresolved JD Learn ID reference", attribute, target)
                    if attribute == "for" and element["tag"] == "label":
                        match = next(item for item in page.elements if item["id"] == target)
                        assert match["tag"] in {"button", "input", "meter", "output", "progress",
                                                "select", "textarea"}, ("Non-labelable target", target)
                        assert not (match["tag"] == "input" and match["attrs"].get("type") == "hidden")
    if scoped_class:
        matches = [element for element in page.elements
                   if scoped_class in element["classes"] and root in element["ancestors"]]
        assert matches, ("CSS customization selector missing from real DOM", root, scoped_class)
    return len(page.ids)

def verify_rendered(markup):
    """Check all native frontend views encountered by the disposable HTTP suites."""
    if "<" not in markup or "jlms-" not in markup:
        return 0
    registry = json.loads((Path(__file__).resolve().parents[1]
                           / "docs/FRONTEND_DOM_CONTRACTS_1.0.0.json").read_text())
    roots = {item["root"] for item in registry["views"].values()}
    rendered = roots.intersection(Document(markup).ids)
    if not rendered:
        return 0
    assert len(rendered) == 1, ("Multiple component view roots", sorted(rendered))
    return verify(markup, root=next(iter(rendered)), strict_document=True)


if __name__ == "__main__":
    samples = [
        ('<div id="jlms-courses"><article class="jlms-course-card"></article></div>',
         "jlms-courses", "jlms-course-card"),
        ('<section id="jlms-dashboard"><div class="jlms-my-course"></div></section>',
         "jlms-dashboard", "jlms-my-course"),
    ]
    for html, root, css_class in samples:
        verify(html, root=root, scoped_class=css_class)
        for invalid in (html.replace(f'id="{root}"', f'id="{root}"><aside id="{root}"></aside><div id="another-root"'),
                        html + f'<aside id="{root}"></aside>'):
            try:
                verify(invalid, root=root, scoped_class=css_class)
            except AssertionError:
                continue
            raise AssertionError("Fixture with duplicate ID was accepted")
    try:
        verify('<div id="jlms-courses"></div><article class="jlms-course-card"></article>',
               root="jlms-courses", scoped_class="jlms-course-card")
    except AssertionError:
        pass
    else:
        raise AssertionError("Unscoped custom styling was accepted")
    # Simulate an independently installed Joomla module on the same rendered
    # page: a module must not reuse a component/partial ID, even if the
    # duplicate sits outside the component root.
    main = '<main id="jlms-dashboard"><nav id="jlms-personal-navigation"></nav></main>'
    safe_module = '<aside id="third-party-module"><div class="jlms-my-course"></div></aside>'
    verify(main + safe_module, root="jlms-dashboard")
    for collision in ('jlms-dashboard', 'jlms-personal-navigation'):
        try:
            verify(main + f'<aside id="{collision}"></aside>', root="jlms-dashboard")
        except AssertionError:
            pass
        else:
            raise AssertionError("Module/partial duplicate ID was accepted: " + collision)
    # Reusing a shared partial inside one page must not pass the DOM guard.
    try:
        verify(main + '<nav id="jlms-personal-navigation"></nav>', root="jlms-dashboard")
    except AssertionError:
        pass
    else:
        raise AssertionError("Duplicate shared partial ID was accepted")
    valid = ('<main id="jlms-root"><label for="jlms-progress">Progress</label>'
             '<progress id="jlms-progress"></progress>'
             '<button aria-controls="jlms-panel">Toggle</button>'
             '<div id="jlms-panel"></div></main>')
    verify(valid, root="jlms-root", strict_document=True)
    for invalid in (
        valid.replace('id="jlms-progress"', 'id="other-progress"'),
        valid.replace('id="jlms-panel"', 'id="other-panel"'),
        valid.replace('<progress id="jlms-progress"></progress>', '<div id="jlms-progress"></div>'),
        valid + '<aside id="host-module"></aside><aside id="host-module"></aside>',
    ):
        try:
            verify(invalid, root="jlms-root", strict_document=True)
        except AssertionError:
            continue
        raise AssertionError("Invalid UI-02 DOM fixture was accepted")
    print("UI-07 rendered DOM: duplicate-ID, module/partial collisions and two independent CSS customization fixtures passed")
