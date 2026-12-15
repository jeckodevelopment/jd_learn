# Collaudo di eventi Joomla e rigenerazione PDF (0.74.67-dev)

- Data: 15 dicembre 2026.
- Joomla 6.2.2 su istanza usa-e-getta; amministrazione Atum e sito Cassiopeia, browser Chromium. Amministratore, discente e dati esclusivamente sintetici.
- Pacchetto 0.74.67-dev ricostruito dal sorgente 3aed6a3cfa9524e987c478e601bdd0c70b7bca10 (PR #1703), SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Nessun rilascio, sito di produzione, feed o modifica al core.

## QA-CORE-07467-PUBLIC-WORKFLOW-OBSERVER

1. Installato su Joomla un plugin System di prova indipendente (versione 1.0.0, SHA-256 `bfbf466b369d0f2e43c3693f9f5fdf2f5f745264e05e84ae3729b928b75745e3`), disabilitato dopo l'installazione e abilitato espressamente. Il listener usa `SubscriberInterface` per `onJlmsCourseTransition` e produce solo una segnalazione informativa, limitata al corso sintetico; non scrive su DB, non invia email e non altera permessi.
2. Aperta la revisione di pubblicazione di V3, poi **Cancel**. V3 rimane **Draft** e nessuna segnalazione del listener compare.
3. **Archive course** sulla V2 pubblicata: stato **Archived** e una sola segnalazione `action=archive` con i cinque campi scalari del contratto. La scheda diretta da ospite restituisce 404. **Restore course**: **Published**, una sola segnalazione `action=restore` per lo stesso ID versione; all'ospite ritorna la scheda con **Sign in to start**, non il contenuto riservato. Nessun campo aggiuntivo, token o dato di studente nel payload.
4. Plugin disabilitato e disinstallato dalla gestione estensioni; Joomla conferma la rimozione.

**Esito:** parziale per CORE-23. Verificata la ricezione reale di un plugin indipendente e l'assenza di un evento su annullamento; non equivale a un test di tutti i ruoli backend, di tutte le transizioni o di un subscriber non fidato.

## QA-CERT-07467-HISTORICAL-PDF-AND-BULK-REGENERATION

1. Il discente ha aperto la propria voce **My certificates** nativa. L'attestato storico creato nel caso #1714 positivo mostrava **Pending generation**; **Generate PDF** ha consegnato il file e il comando è diventato **Download PDF**. Due download (generazione e riuso) identici: 1.563 byte, SHA-256 `0036cd63c7aaaf6e07bea85be8fd5b2e1f5fa27dfc7fdc72e868849ac221a133`.
2. **Bulk certificate recovery**, intervallo dal solo ID 1 all'ID 1: anteprima **Selective recovery** con un documento nell'ambito; accodato previo controllo esplicito. Creato un task Joomla di tipo **JD Learn: process certificate recovery jobs**, lasciato **Disabled** per l'esecuzione programmata e avviato soltanto a mano. Risultato **Completed**; job 2 **Selective recovery Completed 1 / 1**.
3. Ripetuto con **Full regeneration**, stesso intervallo e conferma esplicita. Il job 3 è passato da **Queued 0 / 1** a **Completed 1 / 1**; exit code 0, zero failure registrati. Il dettaglio conserva l'audit `historical_recovery` e aggiunge una riga `admin_regenerate` alla seconda esecuzione. Il PDF post-rigenerazione è byte-identico ai primi due.
4. Consegna PHP ripristinata a **No**. Task PDF ed email restati disabilitati; diagnostica del task email **Never**, zero failure. Nessun invio o accodamento di email attribuito al test. L'anteprima e i job non hanno incluso altri certificati.

**Esito:** positivo per i singoli scenari CERT-08, JOO-04 e CORE-19, che restano parziali. Non verificati qui backup a freddo, rotazione secret e storage a livello filesystem, scope con PDF danneggiati, cron del provider o SMTP.
