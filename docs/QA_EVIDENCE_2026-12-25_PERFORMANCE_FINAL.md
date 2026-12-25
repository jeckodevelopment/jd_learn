# AC-36 — Campagna manuale conclusiva 0.74.87-dev (25 dicembre 2026)

**Esito:** positiva sui due plateau misurati; nessuna anomalia tecnica inattesa. [Run #14](https://github.com/jeckodevelopment/jd_learn/actions/runs/51796828317), [artefatto sanitizzato](https://github.com/jeckodevelopment/jd_learn/actions/runs/51796828317/artifacts/17855814787). Avviata 15:04 CET, passi completati 16:33 CET. ZIP dell'artefatto integro, SHA-256 `7d93e5bcb92440cfbe3a7e3cf882825ee796afacf6b703619123f672d4c05965`; source commit `5c0e40e8c7702e742eb8890053c825e4211ab377`; ZIP del package costruito per la campagna `7419ec1828ade521ccb82443497e09ea53e0a2ef9875bceaee254e1d8f357658`. Il digest è quello della build della campagna, non quello del pacchetto PR #2279.

## Ambiente e profilo

Workflow manuale `performance-manual.yml` con input campaign e conferma esplicita, runner Ubuntu 24.04, container PHP 8.4 CLI Bookworm (patch esatta non attestata dal report), servizio MySQL 8.4.13 dai log, Joomla 6.2.1 installata con ZIP ufficiale verificato. Cache Joomla disattivata, SMTP disattivata, traffico esclusivamente backend locale con provider simulati; nessuna richiesta alla istanza tst o ai provider reali. 10.000 discenti sintetici, 500 corsi (seed), 100.000 iscrizioni; a quota 500: 300 attori video, 100 quiz, 75 navigazione, 25 avanzamento. CPU/RAM effettive e quote storage non strumentate. Il titolare ha separato esplicitamente le verifiche di infrastruttura dall'accettazione software: la topologia nominale Host.it Agile non si equipara al runner e non è stata sottoposta a carico.

| Fase | Durata | Attivi min–max | Richieste backend |
| --- | ---: | ---: | ---: |
| Rampa a 300 | 300 s | 0–300 | 9.698 |
| Sostenuto | 3.600 s | 300–300 | 188.559 |
| Rampa a 500 | 300 s | 300–500 | 22.105 |
| Picco | 600 s | 500–500 | 52.446 |
| Recupero | 300 s | 1–500 | 13.937 |

78.806 cicli completati; oltre alle due finestre, il CSV ha 286.745 righe backend (286.744 riuscite, 1 diniego atteso in rampa), 0 errori tecnici e timeout. Picco richieste in volo 13/22 nei due plateau (non coincide con il numero di discenti). Verificati 241.005 campioni validi dei due plateau. Throughput derivato dai conteggi: 52,38 e 87,41 richieste/s.

## Budget HTTP

| Operazione | 300 attivi p50/p95/p99 (ms) | 500 attivi p50/p95/p99 (ms) | Soglia p95 | Esito |
| --- | --- | --- | --- | --- |
| Pagina | 37/67/85 | 42/96/144 | 1500 ms | Superato |
| Salvataggio progresso | 20/31/46 | 23/54/93 | 800 ms | Superato |
| Salvataggio risposta | 27/40/59 | 31/68/97 | 800 ms | Superato |
| Consegna quiz | 32/42/62 | 35/76/111 | 2000 ms | Superato |

`response-report.json`: assessment within_budgets, failures/incomplete vuoti. Zero HTTP 5xx, zero timeout. Controlli di integrità: 425 controlli di perdita confermata (0 finding), 25 controlli duplicati (0 finding), una sonda isolamento (0 finding). Non si inferisce copertura esaustiva di ogni record. Contatori MySQL a fine run: 390 attese lock InnoDB, massimo 10 connessioni, Slow_queries=0, Threads_connected=1. Non è un log query lento con soglia strumentata, né un EXPLAIN individuale.

## Riconciliazione funzionale

**Superati:** PERF-03, PERF-04, JOO-05 e REL-02 nel perimetro prodotto concordato. **Parziali:** PERF-01 e PERF-10; non si dichiara eseguita la saturazione oltre 500 o misure mancanti. La decisione del titolare separa capacità e tuning dell'infrastruttura dal comportamento del software.

- PERF-03: budget HTTP 300/500, integrità e tasso errori superati, misurati su ambiente isolato; rendering browser/provider separati dal backend come da requisito, evidenze cumulative PERF-09/PVD-03. Capacità massima e saturazione non cercate e non dichiarate; restano distinte in PERF-01/10.
- JOO-05: profilo centinaia di utenti dimostrato e cumulativo con [registro nativo paginato/indici](QA_EVIDENCE_2026-12-21_ROSTER_BOUNDED_LEARNER_FILTER.md), [asset/paginazione/cache](QA_EVIDENCE_2026-12-21_PERF09_WAM_PAYLOAD.md), evidenze CORE-21, JOO-05 (100.000 iscrizioni) e le verifiche provider reali PVD-03. Non equivale a certificazione di hosting, SLA o accettazione integrale PERF-05/07.
- PERF-04: campagna con contesa e quiz effettivi sul dataset di riferimento; cumulative con [EXPLAIN nativo roster](QA_EVIDENCE_2026-12-21_ROSTER_BOUNDED_LEARNER_FILTER.md) e prove sullo storico/paginazione già registrate. Il contatore Slow_queries=0 non prova assenza di ogni query lenta in tutte le installazioni; non sono attribuiti piani non rilevati.
- PERF-01: target di 300/500 superato; oltre 500/saturazione non testati. PERF-10: dati riproducibili misurati e contatori raccolti; restano misure CPU/RAM nel tempo, cache fredda/calda, backlog e saturazione non strumentati. Nessun ulteriore carico su decisione del titolare.
- **REL-02: accettazione non funzionale cumulativa del prodotto.** AC-90/ACC-01 [accessibilità reale e VoiceOver](QA_EVIDENCE_2026-12-25_ACC01_PERF05_NATIVE.md), [UI-27 e template](QA_EVIDENCE_2026-12-24_FRONTEND_REAL_DEVICES.md), [PERF-09 e ID unici](QA_EVIDENCE_2026-12-21_PERF09_WAM_PAYLOAD.md); [ACL-DET-01, ruoli e oggetti](QA_EVIDENCE_2026-12-22_ACLDET01_DIRECT_SCOPE.md) e [SECDEV-04](QA_EVIDENCE_2026-12-22_HTTP_AC104_JINSTANT.md); [CORE-22 recovery coordinato](QA_EVIDENCE_2026-12-25_SOFTWARE_INFRASTRUCTURE_BOUNDARY.md); [provider reali VID-02/PVD-03](QA_EVIDENCE_2026-12-24_VID02_PVD03_REAL_PROVIDERS.md), [PRO-06 dispositivi fisici](QA_EVIDENCE_2026-12-24_PRO06_PHYSICAL_DEVICES.md) e [HTML5/Stream .84](QA_EVIDENCE_2026-12-24_MP4_POST_LIMIT.md). La presente campagna completa il carico misto/picco. Le prove sono cumulative, non tutte eseguite sulla .87: il singolo requisito aggregato è accettato, senza attestare SEC-P5 indipendente, tutti i casi PBASE-04, WCAG, o GO stabile. CFG-06 resta distinto.

La campagna non è CI ricorrente delle PR; nessun runtime, CI, provider, produzione o feed stabile modificati.

**Totale:** 221/234 integrali (94,44%); 9 parziali, 4 non eseguiti, 0 falliti, 230/234 con esito (98,29%); sviluppo 100%.
