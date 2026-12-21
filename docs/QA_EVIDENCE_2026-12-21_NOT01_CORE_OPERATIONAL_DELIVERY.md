# NOT-01 — consegna delle notifiche operative

Caso `QA-20261221-NOT01-CORE-OPERATIONAL-DELIVERY-FULL`, 21 dicembre 2026. Perimetro di accettazione: NOT-01 core 1.0.0 (AC-57, AC-92 e MAIL-04; criteri `template_events`, `queue_producers`, `coverage`, `delivery`). Collaudo complementare su Joomla 6.2.1 / JD Learn 0.74.71-dev / PHP 8.4.28 / MariaDB 11.8.9, sul pacchetto interno della CI per #2192, commit main `5dfe774b52997d0175a2ed691906f2e7b70a30be`, SHA-256 `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`. Clone e destinatari interamente sintetici; il mailer Joomla ha usato un ricevitore SMTP reale vincolato a loopback, con soli recapiti di prova autorizzati. Nessun sito in produzione o casella esterna.

## Locale, fallback, precedenza, separazione dagli annunci

In Joomla **Sistema → Modelli email** è stato salvato tramite il modello nativo un oggetto, testo e HTML personalizzati per il modello inglese di completamento. Sei iscrizioni sintetiche sono state concluse tramite il servizio Joomla effettivo, ripetendo l'azione con la stessa chiave. Il completamento è rimasto persistito in tutti i casi. La notifica è stata eseguita tramite Scheduler Joomla, verificando separatamente coda e ricevuta SMTP.

| Condizione | Esito osservato |
|---|---|
| Profilo IT, contesto corso EN | Una consegna `it-IT`, oggetto italiano e parti testo/HTML risolte. |
| Profilo EN | Una consegna `en-GB` con modello inglese personalizzato. |
| Impostazione lingua profilo vuota (Use Global), sito EN | Una consegna `en-GB` con modello inglese personalizzato. |
| Profilo `fr-FR` sintetico, senza catalogo relativo nel clone | La coda conserva `fr-FR`; una consegna effettiva in inglese con il modello base, non con l'override `en-GB`. |
| Globale ON, corso OFF; poi globale OFF, corso ON | OFF locale: nessuna riga né recapito; ON locale prevale: una consegna. L'ereditarietà con globale ON era attiva nei primi quattro casi. |

Cinque notifiche operative ricevute, ciascuna al primo tentativo. Ogni messaggio verificato aveva valore del destinatario sintetico reso, collegamento autenticato alla dashboard e nessun segnaposto non risolto, in testo e HTML. Ulteriori giri di Scheduler: zero duplicati. Con opzioni annunci abilitate e tre consensi confermati predisposti nel fixture, né l'iscrizione né il completamento hanno creato righe o recapiti di promozione o consenso. Non è stato lanciato un annuncio; il ciclo opt-in non è l'oggetto di questo verbale.

## Template localizzato errato: diagnosi e recupero

In una prova separata, un segnaposto inesistente inserito nel testo del modello nativo inglese ha prodotto codice Scheduler 5 e riga `failed` al primo tentativo. Il diagnostico generico era «Mail template is missing or contains unavailable placeholders.»; il ricevitore SMTP in ascolto non ha ricevuto nulla. Ripetendo il task non è partito un retry cieco. Ripristinato il modello, il servizio autorizzato di riconciliazione ha registrato `retry` con conferma e nota, dopo la verifica della mancata ricezione. Al giro successivo: un solo recapito effettivo, `sent` al tentativo 2, nessun invio al giro seguente. Questa sesta ricevuta è distinta dalle cinque del lotto locale/preferenze.

## Evidenze integrate, senza duplicare i collaudi

- Modelli Joomla e conservazione delle personalizzazioni in upgrade: [MAIL-01](QA_EVIDENCE_2026-12-19_U87_MAIL01.md#esito-integrale-mail-01). Il [verbale CERT-07](QA_EVIDENCE_2026-12-21_CERT07_SMTP_CERTIFICATE.md) conferma personalizzazione preservata in upgrade, notifiche attestato IT/EN con preferenze effettive e link autenticati a PDF disponibile anche durante il guasto SMTP.
- Produttori di iscrizione e relative decisioni: [MAIL-02](QA_EVIDENCE_2026-12-21_MAIL02_ENROLLMENT_TRANSITIONS.md). Richiesta ricevuta, conferma iscrizione, approvazione, rifiuto, sospensione, riattivazione e annullamento realmente consegnati una sola volta per evento sul trasporto di prova. Il [verbale operativo originario](QA_EVIDENCE_2026-12-20_NOT01_OPERATIONAL_DELIVERY.md#collaudo-parziale-not-01) conserva i riscontri end-to-end con casella QA per le transizioni, il completamento via quiz e l'attestato. [MAIL-04](QA_EVIDENCE_2026-12-21_MAIL04_EXPIRY_REMINDERS.md) copre soglie, preferenze, idoneità, deduplica e soppressione al cambio stato per il promemoria.
- Precedenza configurabile: [MAIL-05, QA-MAIL-07467-PM-PREFERENCES-15X6-FULL](QA_EVIDENCE_0.74.67_2026-12-15_PM_OPERATIONAL_MAIL_PREFERENCES.md), 90 combinazioni persistite e valutate nel modello Joomla (15 eventi × 2 globali × 3 locali), **senza misurare invii per ciascuna**. A livello di trasporto, completamento in questo verbale, promemoria in MAIL-04 e attestati in CERT-07 esercitano anche gli override e il diniego.
- Trasporto assente, continuità didattica e recapito unico: [NOT-02](QA_EVIDENCE_2026-12-21_NOT02_TRANSPORT_OUTAGE.md) completa corso via quiz e via lezione testuale con SMTP indisponibile; al ripristino quattro recapiti unici al secondo tentativo, stati e PDF invariati. [MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md) documenta anche backoff, quinto errore, cron reale e riconciliazione verificata di invio incerto. Le comunicazioni manuali restano esplicite e autorizzate: [MAIL-07](QA_EVIDENCE_2026-12-21_MAIL07_DELEGATED_DISPATCH.md) e [MAIL-08](QA_EVIDENCE_2026-12-21_MAIL08_PREVIEW_IDEMPOTENCY.md).

Questo verbale non certifica le campagne con opt-in (MAIL-11), né conclude per estensione le notifiche facoltative dei nuovi rilasci di lezioni/aggiornamenti (MAIL-03), o i percorsi P1 ai responsabili/docenti. Nessuna modifica runtime o invio esterno. Scheduler di prova disabilitato al termine e servizi locali fermati.
