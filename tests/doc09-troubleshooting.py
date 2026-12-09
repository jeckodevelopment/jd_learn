from pathlib import Path
import re


ROOT = Path(__file__).resolve().parents[1]
guides = {
    "it": ROOT / "docs/TROUBLESHOOTING.md",
    "en": ROOT / "docs/TROUBLESHOOTING.en.md",
}
required_topics = {
    "smtp": ("SMTP", "Scheduler"),
    "video": ("provider", "player"),
    "storage": ("storage", "material"),
    "acl": ("ACL", "access"),
    "ci": ("CI", "job"),
}

for language, guide in guides.items():
    text = guide.read_text(encoding="utf-8")
    assert "## FAQ" in text, f"{language}: missing FAQ"
    assert "## Scenari e stato di verifica" in text or "## Scenarios and verification status" in text
    questions = re.findall(r"^### .+\?\s*$", text, re.MULTILINE)
    assert len(questions) >= 5, f"{language}: add concrete FAQ questions"
    for topic, terms in required_topics.items():
        assert all(term.lower() in text.lower() for term in terms), (language, topic)
    for target in re.findall(r"\]\(([^)#]+\.md)(?:#[^)]+)?\)", text):
        assert (guide.parent / target).is_file(), f"{language}: broken guide link {target}"
    for unsafe in ("disattivare ACL", "non disable", "signed URLs", "signed URLs"):
        if language == "it" and unsafe in ("disattivare ACL",):
            assert unsafe.lower() in text.lower()
    assert "credentials" not in text.lower() or "Do not attach" in text

testbook = (ROOT / "docs/QA_TESTBOOK.md").read_text(encoding="utf-8")
assert "## DOC-09 — troubleshooting e FAQ" in testbook
for criterion in ("criterion_01", "criterion_02", "criterion_03", "criterion_04"):
    assert criterion in testbook, f"Missing DOC-09 scenario mapping: {criterion}"
assert "In attesa" in testbook

print("DOC-09 IT/EN troubleshooting, FAQ, links and testbook mapping: OK")
