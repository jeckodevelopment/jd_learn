# Collaudo supplementare AUT-01: editor e programma nel perimetro 1.0.0

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici, posta disattivata. Riesame cumulativo delle sei voci AUT-01 di [FUNCTIONAL_CRITERIA_1.0.0.json](FUNCTIONAL_CRITERIA_1.0.0.json) e ai casi core della matrice; nessuna promozione di altri requisiti.

## AC-126: lista dell’autore e salvataggio contestuale

Al gruppo di prova figlio di Manager, **Access Administration Interface: Allowed** temporaneo; sulle quattro copie #2–5, **Rules → Edit: Denied** esplicito, senza cambiare la regola del corso #1. Azzerando i filtri in **Courses** l’operatore vede solo #1; la ricerca esatta della copia #5 dà **No Matching Results**. Sul corso visibile aggiorna **Short description**, poi **Save and open curriculum**: **Course saved**, V6 Draft, tre moduli e cinque lezioni, corso ancora Published. Riaprendo l’editor, il valore è persistito. Ripristinata la descrizione originale con **Save & Close**; regole Edit delle quattro copie riportate su **Inherited**, con **Allowed (Inherited)**, e accesso al componente a **Inherited**. V5 continua Published con video, tre moduli e cinque lezioni.

## AC-127: una conferma di riordino obsoleta non sovrascrive

In due schede ordinarie dello stesso amministratore: A apre la conferma nativa **Change order** per spostare Text da Text/Quiz/Video; B usa **Actions → Move down** sul Quiz e salva Text/Video/Quiz. La conferma obsoleta di A è respinta con **The course was changed elsewhere. Reload before saving.** L’ordine Text/Video/Quiz resta integro. **Move up** sul Quiz ripristina Text/Quiz/Video nella sola V6 bozza. Pubblicazione e versioni già assegnate non cambiano. Questo campione è distinto dalla precedente concorrenza sul salvataggio del titolo.

## AC-80/127: validazione e recupero dei valori

Da **Add lesson** in V6, inviato un titolo di tre spazi con valore riconoscibile in un campo nativo e **Days after enrollment starts = 2**. Il server respinge il salvataggio; il programma resta a tre moduli e cinque lezioni e i due valori inseriti restano nel form. Correggendo solo il titolo, aggiunta una lezione (3/6), con entrambi i valori confermati alla riapertura. Rimossa solamente la lezione di prova, riportando V6 a 3/5. Il messaggio generico **Check the title, alias and enrolment mode.** è tracciato in [#1893](https://github.com/jeckodevelopment/jd_learn/issues/1893): non impedisce il recupero del form e il ticket resta aperto.

## Elenchi Docenti e Percorsi senza cambio di stato

Con deleghe temporanee **Access Administration Interface**, **Manage teachers** e **Manage pathways**, ma **Edit State: Denied**, da operatore le selezioni nelle due liste non mostrano comandi di pubblicazione o cestino. Il form Docenti **New** salva una riga propria non pubblicata, con **Status** disabilitato. Il filtro nativo **Author** mostra i due autori effettivi dei record di prova; l’autore delegato ha una sola riga e combinando **Published** non emergono risultati. Verificati anche i due collegamenti ai corsi assegnati: uno con cinque risultati e uno con zero. Sul percorso pubblicato, lo stesso ruolo salva e ripristina il titolo lasciando Stato disabilitato, Published e il collegamento al corso immutati. Ripristinati tutti e quattro i permessi temporanei. Evidenza supplementare, non promozione di CORE-04 o SCR-13.

## Evidenze per le sei voci AUT-01

| Chiave | Evidenza cumulativa nel perimetro core |
|---|---|
| `course_editor` | AC-119/126: modifica e ripristino di dati editoriali di corsi pubblicati preservando versioni e storico ([riassetto e upgrade](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_EDITORIAL_UPGRADE.md), [recupero dopo errore](QA_EVIDENCE_0.74.69_2026-12-17_EDITORIAL_RECOVERY_AND_VIDEO.md)); elenco e salvataggio contestuale delegato qui sopra. |
| `curriculum` | AC-120/127: bozza separata, form contestuali e nuova pubblicazione per nuovi iscritti; edizioni e valori storici stabili ([campi e cache](QA_EVIDENCE_0.74.69_2026-12-17_NATIVE_FIELDS_AND_PAGE_CACHE.md), [pubblicazione, risorse e copie](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md)). |
| `reordering` | AC-127: trascinamento reale, tastiera, invio nativo senza script e conferma obsoleta respinta con ordine persistito ([mouse](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md), [tastiera](QA_EVIDENCE_0.74.69_2026-12-17_BILINGUAL_FIELDS_AND_CURRICULUM.md), [senza script](QA_EVIDENCE_0.74.69_2026-12-17_ADMISSION_RESPONSIVE_AND_REORDER.md), prova qui sopra). |
| `duplication` | AC-96: copia isolata di corso e copie di modulo/lezione con nuovi ID; nessuna eredità di iscrizioni, tentativi e attestati, verificati anche dopo iscrizione manuale separata; nessun gruppo assegnato dalla copia. Vedere i verbali [copie e attestato](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md) e [ID moduli/bozza](QA_EVIDENCE_0.74.67_2026-12-15_PM_MODULE_IDS_AND_DRAFT.md). |
| `native_workflows` | AC-119/121/126/130: storico, toolbar, form e liste nativi, salvataggio contestuale, ordinamento, filtri, paginazione, associazione del docente ai corsi, assenza della categoria docente e azioni coerenti con ACL. Vedere [docenti e pagine native](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md) e le due deleghe qui sopra. |
| `corner_cases` | AC-80/127: descrizione e nota preservate nella scheda con revisione obsoleta, finestra invertita recuperabile e nuovi dati nativi della lezione conservati al rifiuto (qui sopra e nei verbali [recupero](QA_EVIDENCE_0.74.69_2026-12-17_EDITORIAL_RECOVERY_AND_VIDEO.md), [moduli e bozza](QA_EVIDENCE_0.74.67_2026-12-15_PM_MODULE_IDS_AND_DRAFT.md)). Nessuna scrittura parziale nei campioni. |

## Modifiche non salvate perse nella navigazione e nel riordino

**AC-127 e SCR-13 `criterion_02`: esito negativo, [#1896](https://github.com/jeckodevelopment/jd_learn/issues/1896).** Dopo aver digitato realmente un suffisso non salvato nel titolo della lezione Text, il normale collegamento alla lezione Video apre l'altro editor senza conferma (due ripetizioni). Il normale **Actions → Move down** apre inoltre **Change order** senza conferma e perde subito l'input. **Cancel** conserva l'ordine Text/Quiz/Video; riaprendo Text compare soltanto il titolo originale. Il dato persistito rimane intatto, ma il dato non ancora inviato è perso. Distinto sia dal rifiuto della conferma di riordino campionata sopra sia dal recupero degli input dopo salvataggio non valido.

Esito: **AUT-01 resta Parziale**, come SCR-13. Totale invariato: 120/234. Funzioni avanzate rinviate, campi di plugin terzi, certificazioni di accessibilità, integrazioni hosting e altri requisiti trasversali non sono oggetto di questa accettazione.
