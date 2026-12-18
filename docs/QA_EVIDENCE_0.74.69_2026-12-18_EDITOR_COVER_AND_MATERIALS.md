# Collaudi Joomla: editor, copertina, profilo docente e materiali

Prove ordinarie su Joomla 6.2.2, Atum/Cassiopeia, Chromium, dati sintetici e invio email Joomla disattivato. Runtime `e14f437`, candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Nessuna modifica applicativa.

## Copertina pubblica dopo salvataggio

Ricollaudo [#1940](https://github.com/jeckodevelopment/jd_learn/issues/1940#issuecomment-7836515902). Due PNG locali sintetici 96×54, caricati tramite Media Manager; impostati con percorso locale e alt distinti. Salvando A e poi B sul corso già pubblicato, senza ripubblicare la versione, ospite vede subito l'immagine corretta sia nella scheda sia nella griglia (larghezza naturale 96; caricamento lazy nella griglia). Rimossi percorso e alt, ripristinando l'assenza di copertina e mantenendo il corso visibile. In questa prova la selezione modale non trasferiva il percorso: nessun esito attribuito al picker.

## Campo URL nel profilo docente

Ricollaudo [#1895](https://github.com/jeckodevelopment/jd_learn/issues/1895#issuecomment-7836587750). Docente pubblico sintetico e campo URL Joomla nativo nel contesto Teachers, schemi HTTPS e MAILTO, relativo disattivato. Da ospite nel profilo completo, destinazione HTTPS esatta e poi href mailto sintetico esatto, senza aprire il client di posta. Restringendo il campo a Registered, l'ospite vede ancora la bio ma non il campo; il discente Registered vede lo stesso href. Campo ritirato e utenza di prova di nuovo bloccata. Non provati elenco docenti, altri tipi di campo o invio.

## Titolo lezione non valido e recupero

Ricollaudo [#1893](https://github.com/jeckodevelopment/jd_learn/issues/1893#issuecomment-7836620432). In bozza V5, nuovo testo, titolo di soli spazi e **Days after enrollment starts = 2**. Salvataggio rifiutato, nessuna lezione creata; messaggio specifico **Enter a lesson title of 1 to 255 characters on one line.** e valore 2 preservato. Correggendo solo il titolo, salva; alla riapertura il 2 è persistito. Pubblicato invariato.

## Etichette delle lezioni omonime

Ricollaudo [#1881](https://github.com/jeckodevelopment/jd_learn/issues/1881#issuecomment-7836664971). Due lezioni con titolo uguale in moduli diversi nella V5 non pubblicata. **Add Quiz → Lesson prerequisites**, **Attach to course or lesson** e **Filter materials by scope** distinguono entrambe tramite titolo, modulo e ID. Nessuna modifica ai prerequisiti o pubblicazione.

## Collegamento duplicato di un materiale

Ricollaudo [#1927](https://github.com/jeckodevelopment/jd_learn/issues/1927#issuecomment-7836943467), bozza sintetica. Da **Extra materials** il TXT di corso di 51 B è collegato a una lezione: originale e collegamento hanno ID propri. Da filtro **Course materials**, ripetendo lo stesso collegamento, compare **This file is already linked to the selected scope.** nella stessa bozza e sul materiale d'origine, con filtro conservato. Resta un solo collegamento nella lezione. **Remove link from draft** sulla sola riga creata riporta l'elenco ai due materiali iniziali, mantenendo TXT di corso e altro allegato. Nessuna pubblicazione.

Questi cinque ricollaudi sono riscontri puntuali e non costituiscono promozioni integrali.

## Accettazione AUT-01 nel perimetro 1.0.0

Nel clone, corso sintetico 2, V5 Draft, lezioni testuali A (ID 16) e B (ID 17): **Save & Close** con titolo di soli spazi indica l'errore specifico nell'editor e non cambia il titolo persistito. Con un suffisso temporaneo digitato, il cambio A→B da tastiera apre la conferma; **Annulla** conserva input e lezione. Anche **Actions → Move down** da tastiera apre la conferma: annullando non cambia l'ordine A/B e l'input rimane. **Save & Close** esplicito, ricarica e riapertura confermano esattamente il titolo salvato in V5. Ripristinato il titolo originale; lettura separata delle V4 e V1 pubblicate conferma titoli e ordine originali. Nessuna pubblicazione. Il riscontro integra il [primo retest #1976](QA_EVIDENCE_0.74.69_2026-12-18_VIMEO_AND_CONSULTATION.md#cambio-lezione-e-riordino-con-modifiche-non-salvate), che comprende anche l'abbandono confermato.

| Criterio AUT-01 | Evidenza cumulativa nel core |
|---|---|
| `course_editor` | [AC-119/126: modifica pubblicato, elenco e salvataggio contestuale delegato](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#ac-126-lista-dellautore-e-salvataggio-contestuale), riapertura e ripristino senza intaccare lo storico. |
| `curriculum` | [AC-120/127: bozza, nuova pubblicazione per nuovi iscritti e versioni precedenti immutate](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#evidenze-per-le-sei-voci-aut-01); confermata oggi la separazione fra V5 e due versioni pubblicate. |
| `reordering` | [AC-127: mouse, tastiera, procedura senza script e conferma obsoleta respinta](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#ac-127-una-conferma-di-riordino-obsoleta-non-sovrascrive); annullamento senza perdita oggi verificato sia su cambio lezione, sia su riordino. |
| `duplication` | [AC-96: copie isolate con nuovi identificativi e senza ereditarietà di iscrizioni, tentativi e attestati](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#evidenze-per-le-sei-voci-aut-01). |
| `native_workflows` | [AC-119/121/126/130: form, toolbar, ACL e filtri nativi; salvataggio contestuale e ruoli delegati](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#evidenze-per-le-sei-voci-aut-01). |
| `corner_cases` | [AC-80/127: conflitto e validazione senza scritture parziali](QA_EVIDENCE_0.74.69_2026-12-17_AUT01_CORE_ACCEPTANCE.md#ac-80127-validazione-e-recupero-dei-valori); titolo invalidato, recupero, conferma e persistenza rieseguiti sulla candidata attuale. |

Esito cumulativo: **AUT-01 Superata** per l'authoring core non quiz della 1.0.0. L'esito negativo storico di [#1896](https://github.com/jeckodevelopment/jd_learn/issues/1896) è conservato come tale e superato dai retest sulla build corretta; non si promuovono SCR-13 o i requisiti dei ricollaudi puntuali sopra. Fuori perimetro restano funzioni avanzate e integrazioni di terzi.
