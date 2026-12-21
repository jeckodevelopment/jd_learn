# CORE-18 — completamento video, SMTP e upgrade

Caso `QA-20261221-CORE18-VIDEO-SMTP-UPGRADE`, 21 dicembre 2026. Evidenza supplementare per `mail_templates`, `smtp` e AC-13/24/57. Due cloni sintetici Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 con JD Learn 0.74.71-dev. ZIP interno #2192, commit main `5dfe774b52997d0175a2ed691906f2e7b70a30be`, SHA-256 `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`. Nessun ambiente di produzione o destinatario esterno.

## Completamento automatico attraverso la riproduzione video

- In un clone dedicato, un MP4 sintetico è stato acquisito dal servizio di storage privato Joomla, con FFprobe effettivo (25.000 ms). Il fixture ha collegato l’asset alla lezione HTML5 obbligatoria di un corso sintetico; la pubblicazione è avvenuta tramite il servizio Joomla nativo, che ha congelato soglia 90% e configurazione del video. Non è un collaudo del form editoriale di caricamento.
- Da discente Registered autenticato, Chromium ha aperto il player HTML5 effettivo e riprodotto il video fino alla fine, senza invocare API di progresso dal test. Due risposte HTTP 206 dal controller privato; successo della richiesta nativa di playback e dei salvataggi del player. Prima di Play: corso 0/1 e coda vuota. Dopo riproduzione: completamento server persistito 1/1 ed esattamente una notifica `com_jlms.course.completed` in `pending`. Ricaricando l’aula restava visibile lo stato completato e non appariva una seconda riga.
- Il task Scheduler Joomla ha consegnato tramite il mailer globale a un ricevitore SMTP in ascolto su loopback, vincolato al singolo recapito sintetico. Un solo messaggio effettivo, con oggetto del corso e link all’area personale; riga `sent` al primo tentativo. Nome, indirizzo e payload rimossi dalla riga. Un altro giro Scheduler non ha consegnato duplicati. Nessun altro trasporto attivo.

## Aggiornamento nativo con coda e task preesistenti

Nel clone separato, con invio Joomla disabilitato, prima dell’upgrade JD Learn 0.74.67→0.74.71 il modello Joomla nativo ha salvato soggetto/testo/HTML personalizzati in EN e IT; la coda nativa della versione precedente ha registrato un nuovo evento sintetico in attesa. Il confronto con checksum prima/dopo dell’installazione Joomla ha confermato invariati **17 record di coda** (ID, chiave evento, corso, modello, lingua, stato, tentativi, date, diagnostico e claim), **un task preesistente** (identità, parametri e pianificazione) e **tre varianti del modello** (base, EN e IT: soggetto, testo, HTML). L’upgrade non ha attivato spedizioni. Questa è la prova di upgrade nella linea corrente, non una ripetizione del salto storico 0.56.17/18.

## Evidenze complementari e confini

- Lezione testuale e quiz, completamento durevole durante disservizio SMTP, backoff e recapito unico dopo il ripristino: [NOT-02](QA_EVIDENCE_2026-12-21_NOT02_TRANSPORT_OUTAGE.md). Casi di invio ambiguo e riconciliazione verificata, quinto errore e cron reale: [MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md).
- Modelli IT/EN, persistenza delle personalizzazioni e sostituzione selettiva dei segnaposto legacy: [MAIL-01](QA_EVIDENCE_2026-12-19_U87_MAIL01.md#esito-integrale-mail-01). Precedenza dei 15 eventi nei 90 casi del modello Joomla, non 90 invii: [MAIL-05](QA_EVIDENCE_0.74.67_2026-12-15_PM_OPERATIONAL_MAIL_PREFERENCES.md). Preferenze effettive e fallback al recapito: [NOT-01](QA_EVIDENCE_2026-12-21_NOT01_CORE_OPERATIONAL_DELIVERY.md).
- ACL, filtri, mascheramento, conservazione su clone, privacy e ripristino: [MAIL-10](QA_EVIDENCE_2026-12-21_MAIL10_AUDIT_RETENTION.md). La finestra di sette giorni è un parametro di prova; non è una decisione sulla policy di un sito di produzione.
- Transizioni iscrizioni e quiz/testo: [MAIL-02](QA_EVIDENCE_2026-12-21_MAIL02_ENROLLMENT_TRANSITIONS.md). Promemoria: [MAIL-04](QA_EVIDENCE_2026-12-21_MAIL04_EXPIRY_REMINDERS.md). Attestati: [CERT-07](QA_EVIDENCE_2026-12-21_CERT07_SMTP_CERTIFICATE.md). Comunicazione manuale autorizzata: [MAIL-07](QA_EVIDENCE_2026-12-21_MAIL07_DELEGATED_DISPATCH.md) e [MAIL-08](QA_EVIDENCE_2026-12-21_MAIL08_PREVIEW_IDEMPOTENCY.md).

## Lettura dei criteri

`mail_templates`: coperto da questo upgrade nativo e dal verbale MAIL-01. AC-24 distingue modifica dai normali strumenti Joomla e consultazione del registro azioni: il [collaudo CORE-17](QA_EVIDENCE_0.74.52_2026-12-14_CORE17_ACCEPTED.md) verifica il registro nativo delle operazioni amministrative; la coda e la sua consultazione autorizzata sono verificate separatamente in MAIL-10. Non è stato osservato un evento Action Log specifico per ogni modifica di template.

`smtp`: prova reale e ripetibile per completamento video, testo, quiz, attestato e transizioni già verbalizzate; AC-13/57 coperti dai relativi verbali di guasto, ripristino, lingua, preferenze e non duplicazione. La matrice CORE-18 chiede anche la consegna degli eventi approvati senza differimenti espliciti. Questo verbale non documenta recapiti reali per gli avvisi ai responsabili/docenti o le campagne a consenso; non è proposta una promozione integrale sulla sola evidenza qui raccolta.

La finestra di sette giorni nel clone dimostra il comportamento configurabile. La decisione sui periodi del sito e sugli eventuali log del trasporto spetta al titolare (D-18), non deriva da questo esito tecnico.

## Esito successivo: avvisi operativi ai docenti e ai responsabili

Stesso pacchetto, nuovo insieme di ruoli sintetici. Il modello Joomla del corso ha accodato due `teacher.assigned`, in IT e EN, per due docenti collegati e pubblicati appena assegnati. Salvare nuovamente senza cambiare assegnazione non ha aggiunto notifiche. Al giro Scheduler entrambe le righe sono state classificate `retry` al primo tentativo; il ricevitore SMTP in ascolto non ha ricevuto messaggi.

La richiesta nativa in attesa ha conservato il medesimo ID al replay. Il servizio ha verificato il permesso effettivo di gestione iscrizioni per il docente assegnato con delega sul solo corso; il richiedente e il secondo docente senza delega non erano autorizzati. Lo Scheduler ha rilevato `enrollment.manager_request` per il docente delegato, ma ha marcato la riga `skipped`, al primo tentativo e con dati del destinatario rimossi, senza recapito. Non è stato isolato un caso con un gruppo amministrativo con grant espliciti, né viene dichiarato un problema di discovery dell’amministratore.

I due mancati recapiti delle famiglie di notifica sono tracciati in [#2195](https://github.com/jeckodevelopment/jd_learn/issues/2195). Restano fuori da queste prove il doppio opt-in e il vero recapito di un annuncio dopo consenso esplicito. **CORE-18 resta parziale.**

Scheduler locale di prova disabilitato al termine; browser, server web e ricevitore fermati.
