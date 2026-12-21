# HTTP-05 — Output del job Scheduler e confini Joomla
**Esito: Superata nel perimetro 1.0.0, AC-108.** 21 dicembre 2026. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa del [pacchetto CI esatto 0.74.79-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50877465503/artifacts/17471682169), SHA-256 dello ZIP interno `9c068f0ef32b2e92fd3140ca0897edc04c662e65185b337b30f7975f6879668e`. Clone loopback con Nginx (cache proxy attiva e rispettosa degli header dell'origine); storage privato esterno alla DocumentRoot solo nel clone, email disattivata, persone e dati sintetici.

**Perimetro normativo.** La [specifica funzionale, §39](specifications/Specifica_funzionale_LMS_Joomla_1.0.md) associa a HTTP-05 i gestori nativi, i job Scheduler/CLI e la protezione degli output; AC-108 richiede il rifiuto del download dell'output di un altro utente o dopo perdita di permesso. Il [contratto di recupero attestati](CERTIFICATE_RECOVERY_ARCHITECTURE_1.0.0.md#diagnostica-e-recupero-cert-08-con-cert-030506) specifica che la rigenerazione completa crea un nuovo asset protetto tramite il job Scheduler, senza riemettere l'attestato. La relativa consegna è il normale download dell'attestato. Il [registro contratti HTTP](HTTP_06_CORE_EDGE_CONTRACTS_1.0.0.md) rinvia espressamente `jobs.get`/`job.download` per KPI/export alla fase 2 (HTTP06-P2-02); quei task non sono necessari né provati qui.

**Prova AC-108 sul binario .79.** Il titolare apre I miei attestati e scarica il PDF di prova: 1.563 byte, SHA-256 `21fab0961bafea4a6af6c3d05467a4a8547ac2914778cee27d6847a568e78fcb`. Super User apre Diagnostica, seleziona il solo attestato in modalità completa, verifica che l'anteprima non crei job, conferma. La coda contiene un nuovo job 0/1. Il comando amministrativo Joomla `scheduler:run` per la sola attività di recupero conclude 1/1 (`succeeded`); nuovo asset e revisione documento 2→3, stesso seriale, stesso documento, stesso completamento/versione. Il job è quindi la sorgente del risultato scaricato, non un allegato statico o il primo rendering in GET.

| Richiesta del PDF prodotto | Esito |
|---|---|
| Titolare dalla vista nativa I miei attestati | 200, PDF byte-identico, cache privata/no-store; proxy MISS |
| Secondo discente, sessione nativa distinta e nessun PDF altrui nella propria lista | URL ordinario non variato → 404 senza PDF, senza Content-Disposition, no-store |
| Ospite | Stesso URL → 401 senza PDF, senza Content-Disposition, no-store |
| Operatore delegato, portale attestati e ACL di gestione concesse | Link della vista nativa di dettaglio → 200, stesso PDF, no-store/MISS |
| Stesso operatore e stessa sessione, tolto solo il permesso di gestione attestati | Stesso link → 403 senza PDF né Content-Disposition, no-store |
| Stesso operatore dopo ripristino del solo permesso | Stesso link → 200 byte-identico, no-store/MISS |

Dopo revoca il backend JD Learn resta apribile nella medesima sessione ma la diagnostica non mostra più la sezione del job attestati. Il form nativo aperto prima della revoca, inviato con token valido e conferma ordinaria, riceve 403 senza includere la motivazione sintetica. Le letture e i rifiuti non cambiano job, asset, revisione, seriale, data, storico o registro delle operazioni. Nessun identificativo del link è stato alterato. L'operatore delegato non è Super User.

| Criterio atomico del registro funzionale | Evidenza sul perimetro core |
|---|---|
| `criterion_01` — proiezione minima, nessun accesso a risorse protette non autorizzato | AC-108, sulla reale uscita del job. In più: [HTTP-02](QA_EVIDENCE_2026-12-21_HTTP02_NATIVE_TRANSPORT.md) documenta il trasporto nativo Joomla, il PDF raw e il dispatcher, [PRI-02](QA_EVIDENCE_2026-12-20_PRI02_EXPORT_RESTORE.md) il flusso di accesso ai dati con Joomla Privacy nativo; esecuzione Scheduler verificata qui. |
| `criterion_02` — token e permessi indipendenti | Conferma nativa con token tramite operatore autorizzato (anteprima non accoda, conferma valida crea un job). [MAIL-08](QA_EVIDENCE_2026-12-21_MAIL08_PREVIEW_IDEMPOTENCY.md) prova sessione operatore senza token valido: 403, zero scritture; la finalizzazione ordinaria di rigenerazione con token ancora valido ma autorizzazione rimossa riceve 403 e non scrive, come il download stesso. |
| `criterion_03` — errori controllati privi di dettagli riservati | Errori effettivi 401/403/404 minimizzati sulla consegna; [CFG-03](QA_EVIDENCE_2026-12-21_CFG03_NATIVE_ERROR_TAXONOMY.md) aggiunge i contratti live per codice applicativo, correlazione e risposte JSON/HTML localizzate. |

Nessun claim su endpoint fase 2, altre istanze/proxy di produzione, certificazioni o revisione indipendente di sicurezza.
