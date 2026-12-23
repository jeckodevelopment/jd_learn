# VID-02 — collaudo editoriale e versionamento video su tst

**Data:** 23/12/2026, pomeriggio. Joomla 6.2.2, JD Learn 0.74.82-dev, [ZIP CI esatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51322880918/artifacts/17659535176) installato nel [verbale hosting .82](QA_EVIDENCE_2026-12-23_TST_082_HOSTED_UPDATE.md). Solo istanza tst.jeckodevelopment.com, dati sintetici.

## Prove manuali reali (AC-27/93)

| Caso | Operazione osservata nel browser Joomla | Esito |
|---|---|---|
| 1 | Curriculum corso QA #10, V1 #14, lezione YouTube #20: provider, riferimento e regola immutati; automatica 597 s. Inserita trascrizione sintetica nel campo Video lesson transcript, Save & Close confermato; riapertura del form restituisce il testo in HTML. | Superato |
| 2 | Lezione Vimeo #21: riferimento 76979871, ripiego manuale 62 s. Trascrizione distinta; Save & Close confermato e campo persistito. | Superato |
| 3 | Dopo entrambe le trascrizioni scompare l'avviso di trascrizione editoriale assente; rimane l'avviso distinto di tracce sottotitoli non verificabili. | Superato |
| 4 | Descrizione completa inserita, entrambi i livelli accesso Super Users, modalità Explicit enrolment; Course saved. La prima pubblicazione tramite workflow nativo riesce, V1 #14 Published, curriculum non modificabile. | Superato |
| 5 | Edit curriculum genera V2 #15 Draft, modulo #18, lezioni #22 e #23. Riapertura di entrambe: testo HTML persistito identico alla rispettiva V1, riferimento YouTube e modalità automatica, riferimento Vimeo e ripiego 62 s invariati; nessun avviso di trascrizione mancante. V2 lasciata bozza; V1 resta riservata ai super utenti, nessuna iscrizione creata. | Superato |
| 6 | Anteprima editoriale reale YouTube #20: player e controlli visibili, durata 9:57, sottotitoli indicati dal provider, ma dopo selezione Play resta 0:00. Nessuna riproduzione positiva attribuita. | Parziale |

L'istanza ospitata è nuovamente accessibile: login nativo amministrativo riuscito, dashboard Joomla e JD Learn operative. Component diagnostics indica storage materiali/PDF controllato localmente, delivery HTML5 bounded abilitata, scanner disabilitato, token Stream presente ma non riesposto; TTL configurato 900 s, lead 120 s. Ricerca estensioni installate per "backup": nessun risultato. Non costituisce backup né ripristino del target. Nessuna impostazione globale modificata.

## Limiti

Prova del salvataggio e del versionamento separato della trascrizione, non della disponibilità dei sottotitoli effettivi né della riproduzione positiva YouTube/Vimeo. La precedente [prova browser](QA_EVIDENCE_2026-12-23_TST_BROWSER_VIDEO.md) documenta anche Stream/HTML5 positivi e il problema di riproduzione direttamente sul provider nel medesimo browser. VID-02 resta Parziale; nessun avanzamento imputato a VID-01/03/04/06/07, STU-05, EDGE-12, CORE-22 o ai gate indipendenti. Nessuna nuova accettazione integrale, nessuna modifica runtime/CI, nessun invio.
