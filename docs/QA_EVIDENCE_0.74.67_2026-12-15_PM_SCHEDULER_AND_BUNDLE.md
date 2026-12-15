# Candidata 0.74.67-dev · Scheduler, ripresa e guide consegnate

15 dicembre 2026 · Joomla 6.2.2, Atum e Cassiopeia, istanza di laboratorio. Candidata e SHA-256 nel [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md). Solo account e contenuti sintetici. Nessuna modifica al core di Joomla, al feed o a una release; Send Mail No.

## Scheduler nativo

- Una lettura della diagnostica iniziale mostra i tre task di scadenza quiz, pulizia e recupero non configurati; **Dispatch email notifications** è il solo già presente, **Disabled**, **Never**, zero errori. Il selettore nativo **New** presenta quattro tipi distinti, compreso quello email, che non è mai stato avviato o abilitato.
- Creati su Joomla due task con **Manual Execution**, quiz e attestati. **Run Task** mostra **Completed**; in JD Learn la classificazione rimane **Manual execution**, ultima esecuzione rispettivamente 15:13:18 e 15:14:22 UTC, nessuna prossima prevista, ultimo codice 0. Il recupero manuale di questo lotto non elabora un nuovo attestato: la precedente prova sulla stessa candidata è `QA-CERT-07467-HISTORICAL-PDF-AND-BULK-REGENERATION`.
- Un secondo task quiz produce **Duplicate tasks: investigate**. Cestinando il solo duplicato la diagnosi torna a **Manual execution** e conserva l'ultimo esito del task originale. Collegato il ricollaudo di #1491.
- Un task materiali temporaneo con intervallo di un minuto e limite 1 mostra dapprima **Awaiting first execution**, mai eseguito e prossima esecuzione 15:14:55 UTC. Senza usare **Run Task** per questa istanza, l'esecuzione programmata osservata è alle 15:16:54 UTC, exit 0 e nuova scadenza 15:17:54 UTC. Lazy risultava attivo con intervallo richieste 300 secondi. Il caso con rimozione realmente osservata e confronto dei file è invece [il verbale MAT-06](QA_EVIDENCE_0.74.67_2026-12-15_PM_MATERIAL_LIFECYCLE.md).
- Messo in pausa solo Lazy Scheduler. Poco prima della soglia il task materiali mostra l’ultimo successo alle 15:16:54 e prossima esecuzione 15:17:54 UTC. Oltre 10 minuti passa a **Overdue**, con istruzione di controllare il trigger nativo. Il recupero manuale Joomla termina alle 15:28:15 UTC con exit 0, nuova esecuzione 15:29:15 e ritorno a **Last execution succeeded**. Disabilitati solo i tre task di collaudo; Lazy ripristinato a Enabled/300 s.
- Con la lingua amministrativa temporaneamente in italiano, quattro righe tradotte, **Eseguita correttamente / Esecuzione manuale / Disabilitata** e collegamento **Apri le attività pianificate** attivato con Invio; il collegamento porta allo Scheduler nativo. Lingua amministrativa riportata su inglese.

**Esito JOO-04 / AC-18: Superata.** La prova copre il contratto nativo (disponibilità delle quattro routine e diagnostica della schedulazione) e l’efficacia delle scadenze a runner fermo, documentata sotto. Integra i riscontri `QA-JOO-07438-SCHEDULER-QUIZ-LAZY`, `QA-JOO-07441-CLI-QUIZ-EXPIRY` e `QA-SCHED-07441-OVERDUE-QUIZ-RECOVERY-BACKOFF` per Lazy/CLI e codice d’errore con recupero attestati; pulizia fisica nel verbale MAT-06. La posta è rimasta **Disabled/Never**, outbox senza righe; non si attesta la consegna SMTP, il cron del provider o il rilascio.

## STU-01 · riscontri supplementari

- Un discente al 50% sulla V4 riprende dalla prossima lezione realmente incompleta: pulsante **Resume** / **Riprendi** da area personale, stesso secondo contenuto in inglese e in italiano, senza nuova iscrizione.
- Sospesa la sola iscrizione sintetica. In **I miei corsi**, **Iscrizione sospesa** e “Contatta il responsabile del corso per verificare la sospensione dell’iscrizione”; il 50% resta visibile e il comando Riprendi non compare. Riattivando, torna **Riprendi** con il 50% intatto. Ripristinata lingua inglese.
- Impostare solo il termine nel form editoriale su un corso già pubblicato non ha modificato la finestra dell'iscrizione storica, già vincolata alla V4. Questo esito non è usato come prova di scadenza effettiva.
- Con **Lazy Scheduler** temporaneamente disabilitato, pubblicata una **V5** con fine consegna alle **15:25 UTC**. Un nuovo discente nella V5/edizione 16 entra da **Enroll and start**, completa una lezione e apre la seconda prima della scadenza. Alle 15:25, senza nuova esecuzione dei task, **My courses** mostra “The classroom access window has ended.”, propone di cercare una nuova edizione o contattare il responsabile, conserva il 50% e non offre **Resume**. Un nuovo accesso dallo stesso browser alla seconda lezione già aperta mostra **403** con la spiegazione della finestra scaduta. Le iscrizioni V4 rimangono distinte. Campo di fine restituito alla configurazione originaria vuota nel form; non alterata l’edizione di prova V5 né il 50% registrato.

## PRI-02 · integrazione nativa senza posta

- In **System → Plugins** è presente e attivo il plugin **JD Learn - Privacy**. In **Users → Privacy → Capabilities**, JD Learn è presente. Disabilitando solo il suo plugin sparisce dalla schermata; riabilitando torna. Stato originale ripristinato.
- **Privacy: Information Requests** mostra “Information requests can't be created when sending mail is disabled.” Nessuna richiesta creata, esportazione/rimozione non eseguita: resta da collaudare un ambiente di posta di prova concordato. Nessuna deroga al vincolo di niente email.

## UI-07 · archivio di documentazione generato

- Generato localmente lo ZIP documentale tramite `tools/rel_delivery.py`, con input nominale 1.0.0 esclusivamente sintetico. Nessuna release, upload o installazione dal file fittizio; l'archivio documentale è stato aperto per confrontarne l'indice e i membri.
- Lo ZIP contiene `docs/FRONTEND_CSS.md`, ma tre sue destinazioni locali sono assenti: `FRONTEND_CONTRACT_INVENTORY.md`, `FRONTEND_DOM_CONTRACTS_1.0.0.json` e `UI_07_DOM_CONTRACT_1.0.0.md`. I riscontri browser su 17 viste, due CSS e override sono positivi, ma non dimostrano la consegna di una guida utilizzabile offline. Tracciato [#1740](https://github.com/jeckodevelopment/jd_learn/issues/1740); UI-07 non accettato.


## DOC-02 · campione di confronto con il manuale amministrativo

Aperto il pulsante Help della diagnostica, la guida installata e il collegamento al manuale. Confrontati i capitoli di editor corso, programma, revisione di pubblicazione, registro iscritti, coda e attestati con le rispettive azioni Joomla: schede Access and publication / Curriculum, bozza e confronto prima della pubblicazione, iscrizione e filtro del registro, Mail Templates con filtro JD Learn, attestati emessi e completati senza documento in sezioni distinte. Seguite le istruzioni su sola lettura della coda, privacy e assenza di invio, e sulla ripresa dello Scheduler. Il precedente DOC-05 prova tutti i collegamenti contestuali (29 viste/58 pagine IT/EN), non l'intera correttezza operativa di ogni schermata o ambiente. DOC-02 resta parziale.
