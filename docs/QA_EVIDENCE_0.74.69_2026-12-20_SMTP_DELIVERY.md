# Verbale di collaudo: recapito SMTP e riesecuzione dello Scheduler

Data: 20 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, istanza di prova dedicata. Operatore amministrativo per le azioni native e un solo corsista sintetico Registered (#248). Corso fittizio #1 con versione pubblicata #1 ed edizione #1. Nessun indirizzo di terzi e nessuna modifica al trasporto SMTP globale.

| Caso | Esito osservato |
| --- | --- |
| QA-20261220-SMTP-ENROLMENT | Dopo la conferma dell'iscrizione manuale #1, la riga outbox #1, modello `com_jlms.enrollment.confirmed`, era Pending e senza tentativi. La casella QA ha ricevuto una sola conferma. La schermata diceva che non sarebbero partite notifiche automatiche: discrepanza registrata nella [#2168](https://github.com/jeckodevelopment/jd_learn/issues/2168). |
| QA-20261220-SMTP-COURSE-MESSAGE | Il compositore del corso ha mostrato una sola iscrizione attiva selezionata e l'anteprima corrispondente. Con la conferma esplicita, Queue message ha creato il job #1. Lo Scheduler ha materializzato e spedito la riga #2, modello `com_jlms.course.message`. In Roundcube risultava un solo messaggio con l'oggetto univoco atteso e il corpo corrispondente. |
| QA-20261220-SMTP-SCHEDULER-REPLAY | Alle 15:05 UTC il task Joomla #4 è stato eseguito manualmente, con pianificazione lasciata disabilitata. Entrambe le righe QA risultavano Sent con un tentativo. Alla seconda esecuzione manuale (15:16 UTC), solo le medesime due righe erano presenti, sempre Sent con un tentativo e con timestamp di creazione invariati. |

## Limiti

Il recapito reale distingue lo stato Sent dalla sola registrazione in coda. La riesecuzione del task su righe già inviate **non** prova l'idempotenza della doppia conferma nel compositore. Non sono stati provocati rifiuti SMTP, crash, backoff o esaurimento dei tentativi. Il verbale documenta evidenza di supporto per CORE-18 e MAIL-02/06/09, non promuove alcun requisito e non modifica il conteggio delle accettazioni.
