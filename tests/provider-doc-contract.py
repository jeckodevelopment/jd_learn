#!/usr/bin/env python3
"""PBASE-02: provider-local README coverage tied to distributed Joomla manifest fields."""
from pathlib import Path
from re import findall
from tempfile import TemporaryDirectory
from shutil import copy2
import sys
import xml.etree.ElementTree as ET
ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT / "tools"))
from provider_doc_gate import validate_provider_guides
validate_provider_guides(ROOT)
for name in ("youtube", "vimeo", "cloudflarestream", "html5"):
    base = ROOT / "plugins" / "jlmsvideo" / name
    manifest = ET.parse(base / f"{name}.xml").getroot()
    fields = [field.attrib["name"] for field in manifest.findall(".//field")]
    guide = (base / "docs" / "README.md").read_text(encoding="utf-8")
    assert f"plg_jlmsvideo_{name}" in guide, name
    for heading in ("## Configurazione e sorgente", "## Capacità e limiti", "## Errori, manutenzione e collaudo"):
        assert heading in guide, (name, heading)
    for field in fields:
        assert f"`{field}`" in guide, (name, field)
    assert "collaudo" in guide.lower()
# PBASE-03: the operational index links every role guide, provider guide,
# approved contract, example and relevant automated checks to real files.
index = ROOT / "docs/VIDEO_PROVIDER_ROLES_1.0.0.md"
guide_index = index.read_text(encoding="utf-8")
for section in ("## Amministratore", "## Autore", "## Sviluppatore",
                "## Indice delle guide e dei contratti PBASE-03",
                "### Gate obbligatorio per le modifiche ai provider"):
    assert section in guide_index, section
links = set(findall(r"\]\(([^)]+)\)", guide_index))
required = {
    "specifications/Sviluppo_sicuro_e_specifiche_plugin_video_1.0.md",
    "specifications/Servizi_endpoint_LMS_Joomla_1.0.md",
    "specifications/Matrice_collaudo_plugin_video_1.0.csv",
    "VIDEO.md", "CLOUDFLARE_STREAM.md", "HTML5_VIDEO.md",
    "../libraries/jlms/src/Video/VideoProviderInterface.php",
    "examples/video-provider-contract/plugin/src/Extension/Exampleprovider.php",
    "../tests/provider-contract-example.php", "../tests/video-http.py",
    "../tests/video-player.mjs", "../tests/cloudflare.php",
    "../tests/joomla-cloudflare.php", "../tests/html5-http.py",
}
for provider in ("youtube", "vimeo", "cloudflarestream", "html5"):
    required.add(f"../plugins/jlmsvideo/{provider}/docs/README.md")
    manifest = ET.parse(ROOT / "plugins" / "jlmsvideo" / provider / (provider + ".xml"))
    assert any(folder.text == "docs" for folder in manifest.findall("./files/folder")), provider
assert required <= links, sorted(required - links)
for target in required:
    assert (index.parent / target).is_file(), target
for locale in ("it-IT", "en-GB"):
    target = ROOT / "component/administrator/help" / locale / "manual.html"
    assert target.is_file() and 'id="operations-video"' in target.read_text(encoding="utf-8"), locale
print("PBASE-03: role guides, contract index, four shipped guides and test references verified")

# Negative fixture: remove a complete lifecycle chapter from one distributed
# README. The package validator must fail instead of approving a thin stub.
with TemporaryDirectory(prefix="jlms-provider-spec-") as temporary:
    isolated = Path(temporary)
    for name in ("youtube", "vimeo", "cloudflarestream", "html5"):
        target = isolated / "plugins" / "jlmsvideo" / name
        (target / "docs").mkdir(parents=True)
        source = ROOT / "plugins" / "jlmsvideo" / name
        copy2(source / f"{name}.xml", target / f"{name}.xml")
        copy2(source / "docs" / "README.md", target / "docs" / "README.md")
    target = isolated / "plugins" / "jlmsvideo" / "youtube" / "docs" / "README.md"
    target.write_text(target.read_text(encoding="utf-8").replace(
        "## Prestazioni, errori e matrice di accettazione",
        "## Capitolo eliminato", 1), encoding="utf-8")
    try:
        validate_provider_guides(isolated)
    except ValueError as error:
        assert "youtube" in str(error), "incorrect rejected provider"
    else:
        raise AssertionError("PBASE-02 package gate accepted missing lifecycle specifications")
print("PBASE-02: four provider guides and negative lifecycle fixture passed")
