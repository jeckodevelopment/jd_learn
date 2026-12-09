# PERF-03 — Budget di risposta e analisi offline

**Le soglie sono obiettivi di AC-36, non SLA né misure già ottenute.** Il valutatore legge solo file locali prodotti da una futura campagna concordata. Non contatta Joomla, non lancia un test, non viene inserito nelle pipeline CI o di rilascio e non approva automaticamente la release. La prova reale, l’ambiente e il verbale restano da concordare.

## Budget e insieme misurato

Usare una sonda nella stessa regione di Joomla e misurare HTTP end-to-end, dall’invio al completamento della risposta. Separare i plateau definiti in [PERF-01](PERF01_LOAD_PROFILE_1.0.0.md), senza unire salite, picchi concentrati di [PERF-02](PERF02_WORKLOAD_1.0.0.md) o fasi esplorative alle finestre di accettazione.

| Operazione backend | Obiettivo p95 |
|---|---:|
| Pagine LMS (`page`) | ≤ 1.500 ms |
| Salvataggio progresso (`progress_save`) e risposte (`answer_save`), distinte | ≤ 800 ms ciascuna |
| Consegna quiz (`quiz_submit`) | ≤ 2.000 ms |

I percentili p50/p95/p99 si calcolano sulle risposte valide riuscite con il metodo del rango più vicino (`ceil(n × p/100)` partendo da 1). Per ciascun plateau e sul totale delle due tenute, errori tecnici inattesi **più** timeout devono essere **strettamente sotto l’1%** di tutte le richieste backend valide, inclusi gli errori e i timeout. Un diniego previsto non è una richiesta valida per quel denominatore; un diniego inatteso va conteggiato come errore. Normalizzare dal punto di vista dell’operazione applicativa, non solo dal codice HTTP: un HTTP 200 che riporta un errore inatteso non è un successo. Ogni tentativo è un campione; un retry riuscito non cancella il tentativo iniziale fallito.

Render client, inizializzazione provider e riproduzione restano in gruppi separati e non entrano nei budget backend. Non misurare l’attesa di completamento eventuale del PDF dentro la consegna quiz: il canale/accodamento va registrato nel verbale. Un plateau senza campioni riusciti per una delle classi obbligatorie è incompleto, non verde.

## Dati di ingresso

Il programma accetta un CSV UTF-8 con intestazioni esatte `sample_id,phase,scope,operation,outcome,duration_ms`. ID univoci e senza dati utente; niente URL, cookie, token, corpo richieste o risposte. `phase` è uno di `sustained`, `peak`, `ramp_to_sustained`, `ramp_to_peak`, `ramp_above_peak`, `above_peak`, `controlled_recovery`, `burst_course_entry`, `burst_quiz_submit`. Scope `backend` con operazioni sopra o `other`; scope `client_render`, `provider_load`, `playback` con operazione `other`. Esiti `ok`, `unexpected_error`, `timeout`, `expected_denial`. Durate intere non negative in millisecondi, omissibili solo per timeout.

Compilare il [modello di metadati](PERF03_EVIDENCE_TEMPLATE.json) rintracciabile nel verbale. Per ciascun plateau registrare durata continua e numero minimo osservato di studenti attivi per tutta la finestra; usare attributi regione uguali solo quando davvero equivalenti. Prima di dichiarare integrità eseguire riconciliazioni indipendenti fra conferme e record persistiti per perdite e duplicazioni, e controlli tra account distinti per esposizioni. Per ciascun controllo registrare `checked` (casi osservati) e `findings` (anomalie). Richiesti almeno un caso osservato e **zero anomalie** per ciascun controllo; `null` o zero casi sono in attesa, non prova dell’assenza di difetti.

Registrare la saturazione come `not_tested`, `not_observed_within_cap` oppure `observed`. Per `observed` indicare il numero osservato di studenti attivi e la risorsa o il limite osservato, distinguendo la sonda da Joomla/DB/storage. Per `not_observed_within_cap` indicare il tetto realmente raggiunto, non quello progettato. I risultati della fase esplorativa sono separati: nessuna capacità viene estrapolata oltre i dati.

```sh
python3 tools/perf03_report.py --samples .runtime/perf03/samples.csv --evidence .runtime/perf03/evidence.json > .runtime/perf03/report.json
```

Il report distingue `within_budgets`, `outside_budgets` e `incomplete`; la precedenza è data agli sforamenti osservati, poi agli elementi mancanti. L’origine può essere `synthetic_fixture` (solo test del calcolo) o `measured` (dichiarata dall’operatore, non autenticata dallo script). Il codice d’uscita è 0 entro budget, 2 fuori budget, 3 incompleto e 1 input non valido. Il risultato non costituisce mai accettazione manuale. Un verbale AC-36 deve descrivere le misure effettive, la verifica del clone PERF-01/02, la riconciliazione e il limite esplorato. Lo script è un lettore, non un automa di raccolta.
