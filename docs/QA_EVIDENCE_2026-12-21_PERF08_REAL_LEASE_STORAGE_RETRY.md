# PERF-08 — interruzione e ripresa effettiva del recupero PDF

Caso `QA-20261221-PERF08-REAL-LEASE-STORAGE-RETRY`, 21 dicembre 2026. Joomla 6.2.1 / JD Learn 0.74.71-dev / PHP 8.4.28 / MariaDB 11.8.9, clone sintetico isolato e invio Joomla disabilitato. ZIP interno #2192, commit main `5dfe774b52997d0175a2ed691906f2e7b70a30be`, SHA-256 `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`. Due iscrizioni sintetiche distinte, due attestati con seriali diversi, un documento per iscrizione. Dallo stato `pending_render` il download autorizzato ha generato due PDF reali, hash verificati prima del recupero.

## AC-73: interruzione del job con lease reale

Anteprima e conferma nativa della rigenerazione di esattamente due attestati; ripetere la stessa conferma restituisce il medesimo job. Con limite di batch 1, un'esecuzione di `processCertificateJobs`, servizio usato dal plugin Scheduler, porta a 1/2 e a una sola revisione/audit persistente. Per interrompere il successivo worker nel punto giusto, una transazione separata MariaDB trattiene soltanto la riga del secondo documento. Si osservano un'attesa InnoDB effettiva e il job in `running`, 1/2, cursor del secondo documento al tentativo 1, secondo claim e durata residua lease 299,882 s. Terminato con SIGKILL il processo PHP reale ancora in attesa, il job resta 1/2 e il secondo documento non cambia. Rilasciato il lock di prova, il worker immediatamente sostitutivo lavora zero e non sottrae il claim ancora valido.

Dopo **299,93 s** monotoni dalla terminazione e la scadenza osservata sul clock UTC del database, il nuovo worker ha ripreso lo stesso job dal checkpoint, senza scritture manuali su lease, disponibilità o cursore. Terzo claim, stato `succeeded`, contatore **2/2**. Una sola revisione e una sola riga audit per ciascun documento nel job; seriali, date e byte invariati. Entrambi i PDF sono stati nuovamente letti dal servizio reale e verificati byte per byte. Un ulteriore worker è rimasto a zero operazioni.

## AC-73: indisponibilità reversibile dello storage privato

In un secondo job sullo stesso clone, cartella privata rinominata temporaneamente e sostituita da un file-sentinella del fixture. I primi due tentativi del worker non hanno modificato il PDF: job `queued`, 0/1 e ritardi salvati di **30 s**, poi **60 s**. In entrambe le finestre un worker anticipato non ha preso il claim. Attesa reale osservata **29,88 s** e **59,87 s** dai controlli intermedi (lieve tempo già trascorso dall’accodamento). Dopo il ripristino della directory, la terza esecuzione ha completato **1/1**, con un solo audit/revisione, PDF realmente recuperabili e byte invariati. Replay a zero operazioni. Non è stato simulato alcun passaggio temporale né eseguito il caso separato di terzo errore terminale.

## AC-39: esito negativo del lotto concorrente

In un secondo clone identico, sei iscrizioni sintetiche e distinte allo stesso corso pubblicato, una sola lezione testuale obbligatoria. È stata osservata la normale azione di completamento concorrente, senza alterare dati o comportamento applicativo di questo clone. Almeno una richiesta ha restituito un deadlock MariaDB `1213` / SQLSTATE `40001` durante il salvataggio del progresso. Fermato il lotto prima delle sei prime generazioni PDF. Non si dichiara che tutte le sei richieste siano fallite, né che il limite misurato sia la capacità del prodotto. Difetto funzionale tracciato in [#2196](https://github.com/jeckodevelopment/jd_learn/issues/2196); nessun tentativo di aggirarlo o ulteriore riproduzione.

**Stato: PERF-08 resta parziale.** Evidenze positive su coda, lotti e recupero; il nuovo esito concorrente impedisce di chiudere AC-39. I casi positivi precedenti sotto riportati restano validi nel loro perimetro.

## Riscontri cumulativi

- `email_queue`: [MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md) prova cron reale, SMTP con rifiuto temporaneo, backoff, quinto errore, interruzione dopo accettazione e riconciliazione verificata; [CORE-19](QA_EVIDENCE_2026-12-21_CORE19_NATIVE_SCHEDULER.md) prova anche due invocazioni CLI concorrenti, esclusione del secondo worker e recapito unico.
- `large_reports`: [recupero a lotti con quattro PDF](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_REINSTALL_AND_PDF.md#pdf-bulk-four-native-runs) prova quattro esecuzioni native dello stesso job, 1/4 → 4/4, quinta senza mutazioni e tutti i PDF byte-identici. Questo verbale riguarda il recupero PDF operativo: report pesanti ed export massivi non rientrano nella 1.0.0.
- `queue_latency` / AC-39: [stessa sessione: primo PDF e quiz](QA_EVIDENCE_2026-12-19_U87_PDF_AND_LOCAL_PREPARE.md#pdf-quiz-overlap-and-batch) documenta due emissioni distinte e salvataggio del quiz prima del termine del download del primo PDF; [aula nella stessa sessione e PDF concorrenti](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_REINSTALL_AND_PDF.md#first-pdf-ordinary-concurrency) riporta aula accessibile e unica emissione persistita. Ordine osservato nel browser; non sono misure della latenza del server sotto carico.

Le prove si svolgono solo su copie di prova; nessun benchmark generale o dimensionamento hosting è dedotto. Il collaudo usa il worker CLI che invoca il medesimo servizio applicativo del task, senza cambiare timer di Joomla, MariaDB od orologio. Nessuna modifica applicativa, estensione esterna o messa in produzione.
