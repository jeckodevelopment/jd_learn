# Verbale Joomla supplementare: materiali, revisione e anteprima destinatari

17 dicembre 2026. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici. Riscontri parziali; nessuna nuova accettazione.

## Collegamento e sostituzione indipendente

Nella V5 del corso sintetico A, creata dal curriculum la lezione facoltativa Documento #15. Il PDF privato #5 già esistente è stato collegato alla lezione come #7 senza effettuare un nuovo upload. Rimosso il collegamento temporaneo #6, rimanevano #5 e #7. Selezionando nuovamente lo stesso documento, nessuna riga aggiunta, ma l’editor lasciava posto a una pagina di errore separata 409 ([#1927](https://github.com/jeckodevelopment/jd_learn/issues/1927)); ticket non corretto né chiuso.

Sostituito il file sorgente del corso #5 con un TXT senza cambiare l’ID. Il collegamento #7 ha mantenuto il PDF precedente nello stato Ready. Pubblicata V5 con conferma esplicita e un’iscrizione esistente per ciascuna V1–V4, senza migrare quelle iscrizioni. Il nuovo discente #256, iscrizione #6 V5, è rimasto allo 0% anche dopo il download da browser dei due file privati:

- Materiale del corso #5, TXT 56 B, SHA-256 `706087d87cdb64708bfe83d5d1cd73384bedd0e7455bfc546e3f87cb3b425436`.
- Materiale della lezione #7, PDF 1.388 B, SHA-256 `f10b433d7aa2000b2a7fc303e910fd62ea4db5c2ff891e0a72f424c791a44ddd`.

Entrambe le impronte corrispondono agli originali. Bloccato soltanto il discente sintetico #256: il collegamento esatto al PDF, già usato nella stessa sessione, ha restituito 401 senza file. Entrambe le righe ancora presenti; ripristinata consegna PHP su No. Non riprovati scanner, streaming parziale, backend remoti o pulizia automatica.

## Conferma di pubblicazione obsoleta

Nel corso A aperta la revisione amministrativa V6→V7: un’iscrizione precedente per ciascuna V1–V6. In un’altra scheda della stessa sessione, salvato soltanto il titolo sintetico di una lezione della V7. Confermando la revisione precedente già aperta, appariva **The course was changed elsewhere. Reload before saving.** V7 restava Draft e conservava il titolo scritto dall’altra scheda. Il discente V6 vedeva il titolo storico con progresso 0% invariato. Ripristinato il solo titolo temporaneo tramite editor, V7 lasciata Draft. Nessuna nuova issue né prova di accesso concorrente da sessioni indipendenti.

## Anteprima e selezione obsoleta dei destinatari

Nell’anteprima ordinaria del corso A selezionati due soli iscritti sintetici attivi: conteggio 2, segnaposto `{COURSE_TITLE}` espanso, nessun indirizzo mostrato e conferma separata non selezionata. Dopo la sospensione dell’iscrizione #3, ripetendo **Preview** sulla selezione precedente, avviso contestuale di elenco modificato e nessun accodamento. Oggetto e corpo conservati, #3 esclusa e selezione azzerata. Riselezionando soltanto #7, conteggio 1 con la dicitura già tracciata in [#1909](https://github.com/jeckodevelopment/jd_learn/issues/1909). Riattivata #3 con progresso 50% invariato.

Outbox 0 e dispatch disabilitato, ultima esecuzione Never. Nessuna conferma, invio o accodamento; nessuna verifica di consegna, SMTP o worker.
