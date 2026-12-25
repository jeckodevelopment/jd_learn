# 25 dicembre — PERF-01/10: accettazione del prodotto e misure operative separate

**Decisione del titolare del 25/12/2026, 23:33 CET:** confermata espressamente la separazione fra accettazione del software e verifiche di dimensionamento/saturazione dell'infrastruttura per PERF-01 e PERF-10. Il profilo prodotto 300/500, i budget originali e l'intero storico delle campagne rimangono invariati. Il presente è un riesame di evidenze esistenti, non una nuova campagna.

## Riscontri misurati (stesso pacchetto prodotto)

0.74.87-dev, SHA-256 `7419ec1828ade521ccb82443497e09ea53e0a2ef9875bceaee254e1d8f357658`. Joomla 6.2.1 / PHP 8.4 / MySQL 8.4.13 in ambiente isolato, esclusivamente dati sintetici e provider simulati per il backend. Le verifiche browser/provider reali sono distinte e già documentate in PERF-09/PVD-03.

| Evidenza | Profilo | Esito |
| --- | --- | --- |
| [Campagna #14](QA_EVIDENCE_2026-12-25_PERFORMANCE_FINAL.md) | 300 per 3.600 s, 500 per 600 s; rampa e recupero | 241.005 campioni validi dei plateau, budget superati (p95 progresso 54 ms, risposta 68 ms a 500), zero errori tecnici/timeout, nessun finding nei controlli di integrità. |
| [Campagna #16](QA_EVIDENCE_2026-12-25_PERFORMANCE_INSTRUMENTED.md) | 300 per 3.600 s, 500 per 600 s, 600 esplorativi per 300 s, rampa e recupero | 331.427 richieste backend complessive, 331.426 riuscite e 1 diniego atteso. Nessun errore tecnico o timeout, nessuna perdita/duplicazione/isolation finding nei controlli. p95 progresso 883 ms e risposta 927 ms a 500, oltre 800 ms; esito `outside_budgets` immutato. |

Il secondo ambiente non è identico al primo: fixture fino a 600 attori con diverso stato iniziale del database, collector concorrente, preflight cache. Queste differenze osservate non stabiliscono la causa delle latenze. [#2296](https://github.com/jeckodevelopment/jd_learn/issues/2296) resta aperta per riconciliare le misure; nessuna regressione dimostrata e nessun nuovo SLA o capacità garantita.

## Confine di accettazione 1.0.0 approvato

| Requisito | Esito prodotto | Evidenza | Verifica operativa distinta, non attestata |
| --- | --- | --- | --- |
| PERF-01 | Superata nel perimetro prodotto | Profilo dichiarato e due finestre normative mantenute, 300/500 con budget rispettati in #14; seconda campagna completata con scostamenti espliciti e integrità verificata. Quattro grandezze distinte. | Punto di saturazione e risorsa limitante, capacità effettiva del piano hosting e relativo dimensionamento. A 600 si è effettuata un'esplorazione, non misurata una saturazione. |
| PERF-10 | Superata nel perimetro prodotto | Rapporti riproducibili, ambiente e build identificati, campioni HTTP, throughput, percentili, errori/integrità, telemetria disponibile, stato cache e separazione backend/browser documentati. #16 aggiunge 383 campioni, CPU/RAM PHP+client, connessioni e lock DB, osservazioni sulle code. | CPU/RAM del sidecar DB, occupazione FPM, limiti effettivi hosting, I/O del disco DB, prova a cache integralmente fredda e drenaggio effettivo code; risorsa limitante non identificata. Nessun valore mancante stimato. |

La decisione riguarda esclusivamente la portata dell'accettazione software: non modifica il requisito baseline storico, le soglie PERF-03, gli esiti delle singole campagne, né sopprime verifiche infrastrutturali. Il requisito di accettazione prodotto conserva il profilo 300/500 e il report riproducibile con lacune esplicitate. Nessuna certificazione di prestazioni sul singolo hosting, nessuna dichiarazione di saturazione, nessuna modifica runtime, CI, ambiente tst o pubblicazione stabile. REL-01 resta escluso.

**Riconciliazione:** aggiunte due accettazioni nel perimetro approvato: 230/234 integrali (98,29%), 4 parziali, 0 non eseguiti, 0 falliti, 234/234 con esito. Lo sviluppo resta al 100%.
