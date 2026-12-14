# CORE-07 · associazioni, menu multilingua e selettore autorizzato

14 dicembre 2026 · Joomla 6.2.2, candidata 0.74.52-dev. Solo contenuti e utenti di prova.

- Dal [collaudo menu](QA_EVIDENCE_0.74.52_2026-12-14_MENU_MATRIX.md): menu nativi separati per corso, categoria e catalogo IT/EN. Passaggio bidirezionale con SEF attivo e disattivo, filtro di catalogo per lingua e fallback alla home della lingua di destinazione per corso ritirato o categoria non pubblica. Nessun accesso attribuito al visitatore.
- Dal [collaudo del selettore in browser](QA_EVIDENCE_0.74.52_2026-12-14_PRIVACY_RETENTION_AND_ASSOCIATIONS.md#core-07--filtro-delle-associazioni-dei-corsi-parziale): 21 bozze nella lingua di destinazione, ricerca per titolo/ID, nessun risultato tranne lo scollegamento, campi indipendenti e associazione/scollegamento reciproci. Il [verbale su Save Target](QA_EVIDENCE_0.74.52_2026-12-14_ASSOCIATIONS.md) copre anche il salvataggio tramite la vista nativa delle associazioni.
- Sul clone Joomla isolato, nuovo corso EN e tre destinazioni IT. Con un utente sintetico delegato si apre il form nativo. Il target modificabile compare, quello senza permesso e quello aperto dal primo operatore non compaiono. Salvataggio ordinario del target offerto; riaprendo la traduzione, questa punta al corso EN. Dopo il check-in del primo operatore, il target sbloccato ricompare; quello non autorizzato resta assente. Le configurazioni temporanee del filtro lingua e dei ruoli globali sono ripristinate.

**Esito:** Superata per entrambi i criteri del perimetro 1.0.0 (associazioni/routing e matrice menu/lingue). Nessun cambiamento runtime.
