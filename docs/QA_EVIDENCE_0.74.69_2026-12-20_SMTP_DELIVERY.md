# Verbale di collaudo: recapito SMTP e riesecuzione dello Scheduler

Data: 20 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, istanza di prova dedicata. Operatore amministrativo per le azioni native e un solo corsista sintetico Registered (#248). Corso fittizio #1 con versione pubblicata #1 ed edizione #1. Nessun indirizzo di terzi e nessuna modifica al trasporto SMTP globale.

| Caso | Esito osservato |
| --- | --- |
| QA-20261220-SMTP-ENROLMENT | Dopo la conferma dell'iscrizione manuale #1, la riga outbox #1, modello `com_jlms.enrollment.confirmed`, era Pending e senza tentativi. La casella QA ha ricevuto una sola conferma. La schermata diceva che non sarebbero partite notifiche automatiche: discrepanza registrata nella [#2168](https://github.com/jeckodevelopment/jd_learn/issues/2168). |
| QA-20261220-SMTP-COURSE-MESSAGE | Il compositore del corso ha mostrato una sola iscrizione attiva selezionata e l'anteprima corrispondente. Con la conferma esplicita, Queue message ha creato il job #1. Lo Scheduler ha materializzato e spedito la riga #2, modello `com_jlms.course.message`. In Roundcube risultava un solo messaggio con l'oggetto univoco atteso e il corpo corrispondente. |
| QA-20261220-SMTP-SCHEDULER-REPLAY | Alle 15:05 UTC il task Joomla #4 è stato eseguito manualmente, con pianificazione lasciata disabilitata. Entrambe le righe QA risultavano Sent con un tentativo. Alla seconda esecuzione manuale (15:16 UTC), solo le medesime due righe erano presenti, sempre Sent con un tentativo e con timestamp di creazione invariati. |

## Limiti

Il recapito reale distingue lo stato Sent dalla sola registrazione in coda. La riesecuzione del task su righe già inviate **non** prova l'idempotenza della doppia conferma nel compositore. Non sono stati provocati rifiuti SMTP, crash, backoff o esaurimento dei tentativi. Il verbale documenta evidenza di supporto per CORE-18 e MAIL-02/06/09, non promuove alcun requisito e non modifica il conteggio delle accettazioni.

## Accettazione integrale MAIL-06

Caso QA-20261220-MAIL06-FULL. Criteri 1.0.0: `selection` e `queue`.

- **Selezione parziale:** nel [verbale del 17 dicembre](QA_EVIDENCE_0.74.69_2026-12-17_QUIZ_RETENTION_PREVIEW_AND_QUESTION.md#anteprima-selettiva-con-ruolo-delegato), due iscritti attivi eleggibili, selezione di uno, conteggio 1 e contenuto espanso; sospensione e riattivazione aggiornano la lista. Il [verbale del 18 dicembre](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_COVER_AND_SOCIAL_METADATA.md#compositore-destinatari-e-nuova-anteprima-senza-invio) documenta anche l'anteprima divenuta obsoleta senza nuovi accodamenti.
- **Esclusioni sul sito di prova:** corso A #1, unico corsista attivo #248. Dopo la sospensione dell'iscrizione #1 il compositore mostrava “There are no active learners to contact”; riattivata l'iscrizione, lo stesso corsista è tornato selezionabile. Corso B #2, pubblicato e senza iscrizioni: conteggio 0, nessun destinatario offerto, nessun pulsante di accodamento; il corsista iscritto soltanto ad A non compariva.
- **Conferma e consegna:** su A, anteprima con esattamente un destinatario e `COURSE_TITLE_HTML` espanso. Conferma esplicita, doppio clic su Queue message per la **medesima** anteprima: un solo job (#2). Task Joomla #4 avviato manualmente alle 15:25 UTC: una sola nuova riga outbox (#3), Sent con un tentativo. In Roundcube un solo recapito per l'oggetto univoco della prova B e corpo con il titolo del corso correttamente espanso. Nessun altro indirizzo coinvolto; configurazione SMTP e pianificazione automatica invariate.

**Esito:** MAIL-06 superato integralmente nel perimetro 1.0.0. Non estendere questo esito a MAIL-07/08/09, al rifiuto SMTP o alla riconciliazione degli esiti incerti. La discrepanza dell'aiuto sull'iscrizione manuale resta tracciata nella #2168.
