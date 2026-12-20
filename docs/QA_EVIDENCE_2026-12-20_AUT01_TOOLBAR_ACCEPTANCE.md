# AUT-01 — ricollaudo della navigazione dalla toolbar di Joomla

## Esito integrale AUT-01

20 dicembre 2026, 00:55–01:04 UTC. Solo clone Joomla 6.2.2, Atum in italiano e Chromium; corso sintetico 4, revisione didattica 1 in bozza (ID versione 5). Prima build locale 1.0.4 **solo di prova** per la toolbar, con il runtime di base della [#2151](https://github.com/jeckodevelopment/jd_learn/pull/2151); pacchetto SHA-256 `a3bf2bb2fe2afed0efa4ab79555ea7706382001d1779553ab1b1167497af9196`, metadata delle 12 estensioni verificati. Non pubblicata. Il ricollaudo successivo usa la 1.0.5 di prova, con la correzione del recupero.

### Ricollaudo AC-127 / #2105

- Modificato **solo il titolo** di una lezione testuale, senza salvare: clic su **Regole didattiche** mostra il dialogo di conferma; Annulla lascia l'editor aperto e conserva esattamente il titolo digitato. Stesso esito con **Torna al corso**, **Aggiungi modulo** e **Anteprima editoriale**.
- Ripristinato il titolo originale lasciando modificato **solo il corpo TinyMCE**. Attivato **Regole didattiche** con Invio: compare la conferma, Annulla conserva il corpo e l'URL dell'editor. Ripetuto con Invio e confermato: si apre la scheda Regole didattiche; riaprendo la lezione compaiono il titolo e il corpo originali, non le modifiche scartate.
- Riaperto l'editor pulito: il clic su **Regole didattiche** apre subito la scheda senza dialogo. Nessuna modifica persistita durante le prove di navigazione, nessuna pubblicazione didattica, nessuna modifica al core di Joomla.

### Salvataggio respinto e ripristino dell’input

Sulla 1.0.4 un salvataggio esplicito valido non chiedeva conferma, e la prova con titolo di soli spazi restituiva l’errore localizzato e il corpo compilato, ma dopo il rifiuto la toolbar lasciava uscire senza dialogo. Il recupero server doveva restare distinguibile da un editor pulito.

Installata in-place la 1.0.5 **solo di prova**, runtime `d84959ebb8046d7fbe50f9c18638daec39a391a6`, SHA-256 `090705669ced0d62950926ee277178d648b452b6a7de08d390aea0bc64dfac20`. Con lo stesso titolo invalido il corpo è riproposto nell'editor. Senza modificarlo di nuovo, Regole didattiche chiede conferma sia al clic sia con Invio; Annulla conserva il corpo recuperato. Correggendo titolo e corpo, **Salva & Chiudi** non mostra conferme, persiste entrambi e rimuove il marcatore di recupero. Alla riapertura, Regole didattiche si apre senza dialogo. Nessun salvataggio parziale della versione invalida.

### Chiusura cumulativa

La [precedente accettazione di AUT-01](QA_EVIDENCE_0.74.69_2026-12-18_EDITOR_COVER_AND_MATERIALS.md#accettazione-aut-01-nel-perimetro-100) e il [verbale di copertura](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#evidenze-per-le-sei-voci-aut-01) forniscono le prove per editor e salvataggio, programma contestuale, riordino, copie, flussi nativi e recupero dopo errori. Il [verbale di regressione](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_PDF_DUPLICATE_AND_ASSETS.md) resta storico. Il controllo odierno copre il residuo puntuale della toolbar di [#2105](https://github.com/jeckodevelopment/jd_learn/issues/2105), per titoli, TinyMCE, mouse, tastiera, annullamento, conferma e stato pulito. Si riporta **AUT-01 Superata per il perimetro core 1.0.0**, senza promuovere CORE-20 o SCR-13.
