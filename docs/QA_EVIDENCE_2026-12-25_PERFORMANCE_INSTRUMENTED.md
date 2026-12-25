# AC-36 — Campagna manuale strumentata, 25 dicembre 2026

**Esito:** profilo interamente eseguito, **due budget di latenza non rispettati al plateau di picco**; nessun errore tecnico o timeout. [Run #16](https://github.com/jeckodevelopment/jd_learn/actions/runs/51833290097), [artefatto sanitizzato](https://github.com/jeckodevelopment/jd_learn/actions/runs/51833290097/artifacts/17872060881), [issue #2296](https://github.com/jeckodevelopment/jd_learn/issues/2296). Avvio 20:01 CET, fine 21:41 CET. SHA-256 ZIP verificato `fe63183ba78f23a9f0339a373b0ff348ee1e20749f7ce21f4aa063c9b3c8defa`; sorgente `53ec39d2e4499c8ef0944e99c166e26355377333`, package 0.74.87-dev SHA-256 `7419ec1828ade521ccb82443497e09ea53e0a2ef9875bceaee254e1d8f357658`, identico al package del [run #14](QA_EVIDENCE_2026-12-25_PERFORMANCE_FINAL.md). Smoke #15 positivo sullo stesso sorgente.

## Ambiente e misure

Joomla 6.2.1 / PHP 8.4.29 CLI, MySQL 8.4.13; affinità 4 core, limite CPU e RAM del cgroup non dichiarato. PHP 8 processi worker configurati, massimo 9 processi nel gruppo (incluso parent), no FPM. InnoDB buffer pool 128 MiB, max_connections 151, long_query_time 10 s. Storage mount 154.894.188.544 byte totali, 88.887.128.064 liberi a inizio misura. OPcache configurata, cache Joomla disattivata, sessione nativa, Scheduler non eseguito, invio mail disattivato, provider simulati. Dati esclusivamente sintetici: 10.000 discenti, 500 corsi, 100.000 iscrizioni. Tutte le richieste sono al Joomla locale disposable, mai a tst o provider.

| Fase | Durata (s) | Attivi min–max | Campioni backend | Richieste/s |
| --- | ---: | ---: | ---: | ---: |
| Rampa a 300 | 300 | 0–300 | 9.626 | 32,09 |
| Sostenuto | 3.600 | 300–300 | 186.689 | 51,86 |
| Rampa a 500 | 300 | 300–500 | 17.747 | 59,16 |
| Picco | 600 | 500–500 | 48.114 | 80,19 |
| Rampa a 600 | 300 | 500–600 | 25.934 | 86,45 |
| Esplorativo | 300 | 600–600 | 27.033 | 90,11 |
| Recupero | 300 | 1–600 | 16.284 | 54,28 |

331.427 richieste backend complessive: 331.426 riuscite e 1 diniego atteso in rampa. Picco 48 richieste in volo nei plateau. 91.053 cicli completati. Nessun HTTP 5xx, errore tecnico o timeout, incluso recupero. Il corpus CSV è stato verificato per fase/esito. I 234.803 campioni validi dei due plateau rispettano il budget di errore (<1%).

| Operazione | 300 p50/p95/p99 ms | 500 p50/p95/p99 ms | 600 p50/p95/p99 ms | p95 budget |
| --- | ---: | ---: | ---: | ---: |
| Pagina | 56/351/773 | 323/931/1327 | 463/891/1199 | 1.500 |
| Salvataggio progresso | 33/336/748 | 296/**883**/1281 | 420/**871**/1154 | 800 |
| Salvataggio risposta | 42/345/731 | 331/**927**/1334 | 445/**942**/1230 | 800 |
| Consegna quiz | 44/259/658 | 318/914/1284 | 450/933/1288 | 2.000 |

Il report response-report.json dichiara `outside_budgets` con `latency:peak/progress_save` e `latency:peak/answer_save`; il workflow exit 3 non è un arresto di Joomla o un fallimento del collector. Fase 600 esplorativa, non estensione dei budget normativi del plateau. In recupero p95 progresso 422 ms, risposta 458 ms e pagina 480 ms.

## Telemetria aggregata

383 campioni, nessuna riga invalida, intervallo nominale 15 s. CPU e RAM sono del cgroup PHP + client, non del sidecar DB. I valori sono picchi campionati, non picchi assoluti di tutte le risorse. RAM in MiB arrotondata.

| Fase | Campioni | CPU max % | RAM max MiB | Connessioni DB max | Delta lock attesi | Slow queries delta | fsync write p95 ms | read p95 ms |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Sostenuto | 239 | 25,96 | 643 | 10 | 1157 | 0 | 59,48 | 0,042 |
| Picco | 40 | 44,83 | 677 | 10 | 368 | 0 | 68,13 | 0,045 |
| Esplorativo | 20 | 47,51 | 701 | 11 | 219 | 0 | 31,51 | 0,040 |
| Recupero | 20 | 44,30 | 708 | 10 | 112 | 0 | 79,89 | 0,037 |

Massimo globale CPU 51,49% nella rampa sopra picco; massimo RAM 708 MiB. DB a fine run: 2.318 lock wait cumulativi, Max_used_connections 16, Slow_queries 0 con soglia 10 s, Threads_connected 1. Il picco di connessioni campionato è distinto da Max_used_connections storico. Telemetria non prova congestione DB, occupazione FPM o I/O storage DB: probe 4 KiB locale. Catalogo HTTP 200: prima richiesta PHP 221,300 ms, ripetizioni 39,937 e 63,790 ms; cache Joomla già off e DB inizialmente popolato, non freddo integrale. L'arretrato mail raggiunge 30, 50, 60 nei plateau; 60 al termine, perché la consegna/Scheduler sono volutamente disabilitati. PDF, recupero PDF e outbox pendenti campionati a 0. Non si pretende il drenaggio di una coda non azionata.

Integrità: 510 controlli di perdita (0 esiti), 30 duplicazioni (0 esiti), 1 controllo di isolamento (0 esiti); non una certificazione esaustiva. Resource report completo per revisione (`missing_required_windows_or_metrics=[]`), ma non equivale a copertura integrale di tutti i criteri PERF-10. Saturazione non dimostrata; limite di risposta osservato già a 500, risorsa limitante non identificata.

## Riconciliazione

Il run #14 positivo misurava 54 e 68 ms p95 a 500 sullo stesso identico package. Il run #16 aggiunge strumentazione, senza modifiche al codice di prodotto. Il peggioramento è reale nella misura, ma la sua attribuzione al prodotto o all'ambiente non è dimostrata. I due risultati vanno conservati, confrontati e non sostituiti; [#2296](https://github.com/jeckodevelopment/jd_learn/issues/2296) traccia la discrepanza. Nessun cambio di budget per far passare il workflow. Non si afferma una regressione del prodotto automaticamente né si altera l'accettazione software già fondata sul run #14: il nuovo esito negativo va valutato. PERF-01/10 restano parziali: non è identificato il collo di bottiglia, non sono misurati sidecar DB/FPM e drenaggio effettivo, e due budget risultano fuori soglia. Nessun carico su hosting; nessuna modifica a REL-01, release stabile, matrice o runtime. Le misure browser/provider reali risultano separatamente nei verbali precedenti.

**Totale precedente invariato:** 228/234 integrali, 6 parziali, tutti 234 con esito. Nessuna nuova accettazione dichiarata.
