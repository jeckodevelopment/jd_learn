# JD Learn 1.0.0 — REL-01: accettazione funzionale cumulativa: dossier finale

**Stato: accettazione funzionale cumulativa interna approvata. Non è un’autorizzazione al rilascio.**

Il 26/12/2026, ore 15:45 CET, il titolare ha scelto esplicitamente «Sì, collaudo cumulativo e prove residue». Si riutilizzano i verbali riferiti ai build effettivamente collaudati; si verifica la parità del runtime della candidata più recente e si eseguono soltanto i riscontri residui. Non si trasformano le prove storiche in falsi collaudi eseguiti sulla 1.0.0. Alle 15:56 CET il titolare ha selezionato «Sì, accettiamo REL-01», subordinatamente all’esito positivo della verifica standard sul commit candidato, ora 6/6 più CSV. Il perimetro dei gate di pubblicazione è distinto e non viene alterato.

## Identità e integrità candidata

- Dry run [#5](https://github.com/jeckodevelopment/jd_learn/actions/runs/51963364925): SUCCESS; `publish=false`, conferma vuota, job produzione skipped. [Artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51963364925/artifacts/17917941802), commit `03d6758b5d06656c666b69f3294c87bfab92fd96`.
- Digesti SHA-256: wrapper `5486a461777fde3811da503069a2d2115757029be67fac97bb7e571f5e1fbca2`; ZIP installabile `d0e2166e9c3d335bbec798e99f48a937bf35498ccdfd401341dc9dd1ab85284d`; JSON DOC-10 `4b657e57d81fd5b1923d5166f533b7c3cbfc8254aebf49872da7fd0a8d9672fd`; documentazione `fbc8d9a2a99fab48a87233f849bf2435ca83fd7fbee3b3213e0713bfb5613fae`. CRC degli archivi verificati, 4/4 digest del record DOC-10 e 56/56 membri del manifesto del bundle verificati. Il record non dichiara approvazione (`candidate_not_approved`).
- Parità rispetto a [candidata 25/12](https://github.com/jeckodevelopment/jd_learn/actions/runs/51813530311/artifacts/17858707900) `783934a34b623648ff7927342ac07a4a651ccf58`, SHA `7dbf1d3576fef45d98d31a6c4b8591892761bef2bb5d5c64b9fdb3ac33abd557`: 642→643 membri terminali; 623 comuni identici, 13 manifest con sola `creationDate` diversa, 6 Markdown amministrativi aggiornati, 1 SVG manuale aggiunto. Zero rimozioni, zero modifiche al codice eseguibile o schema. [Verbale precedente](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_2026-12-25_CANDIDATE_DELIVERY_HARDENING.md) attestava upgrade nativo e otto registri invariati; nessuna ripetizione del carico.

## Riconciliazione funzionale

Matrice al commit indicato: 234 requisiti di rilascio (194 in 1.0.0 e 40 misti); 35 fuori perimetro fase 2. 233/234 integrali registrati, 1 parziale REL-01, zero falliti e zero non eseguiti a livello requisito. Per i 233 esiste un record `result=passed`, `scope=full` con riferimento originario, data e versione; il [prospetto CSV](REL01_CUMULATIVE_EVIDENCE_2026-12-26.csv) collega la riga della matrice ai record positivi. Il prospetto non rappresenta una ripetizione integrale su 1.0.0. 141 requisiti hanno almeno un ID scenario esplicitamente citato in un riscontro positivo del registro; per 92 il verbale integrale è riferito al requisito ma l'identificativo esatto non compare testualmente nei campi esaminati. Per ciascuna delle 233 righe è indicato uno scenario di raccordo preso dalla colonna Scenari previsti; i 92 raccordi semantici sono distinti dai 141 letterali. Il raccordo storico va letto con il verbale originale e i limiti 1.0.0, non attribuito automaticamente a ogni scenario obbligatorio. Le 40 righe miste non attribuiscono esiti alle rispettive porzioni fase 2. Il `Catalogo_test` baseline non viene riscritto come se avesse eseguito tutte le prove alla stessa data.

## Nuova verifica reale su tst (Joomla 6.2.2)

- 26/12 15:49–15:50 CET: Manage mostrava 13/13 estensioni 0.74.87, installazione nativa da ZIP della candidata (successo), poi Manage 13/13 alla versione 1.0.0. Nessuna pubblicazione GitHub Release o feed produzione.
- Discente sintetico QA Player, corso A #14, iscrizione #17, Review apre l'aula; avanzamento 100%, lezione #38 Completed. Corso B #13, richiesta #3 ancora pending, nessun accesso di avvio e zero iscrizioni prima dell'approvazione; roster amministrativo conferma Pending 1 / Matching 0. Dopo approvazione sintetica motivata REL-01, Matching 1 Active, nuovo riferimento #18 e Start presente. B indica versione senza attestato; il titolare conferma alle 15:54 CET il completamento senza quiz né attestato. Rilettura amministratore: Active, Completed · 100%, Matching 1; aula discente: 100%, lezione #37 Completed. In My certificates è disponibile un solo attestato, quello del corso A; nessuno del corso B.

## Opzioni disattivate: riscontri cumulativi, non nuove prove esaustive

| Ambito | Riferimenti a record esistenti |
|---|---|
| Iscrizione automatica non disponibile nella modalità esplicita | QA-REL-07418-EXPLICIT-ADMISSION (0.74.18; scheda senza Start/Request, accesso dopo ammissione) |
| Provider disabilitati | QA-PVD-07447-BUNDLED-PROVIDER-REGISTRY-FULL e QA-20261221-PVD05-PROVIDER-FAILURES-FULL (quattro toggle e indisponibilità senza crediti) |
| Video bloccati per consenso e locale indipendente | QA-20261224-PRI03-REAL-CONSENT-NETWORK-FULL (.85, tst Safari/iPhone, origini osservate) |
| Consegna media PHP disattivata | QA-MAT-07469-PRIVATE-COURSE-PHP-OFF (assenza comando su PDF corso); prove complementari MAT-08/LES-03 nel prospetto |
| Notifiche disattivate / ereditate / attive | QA-MAIL-07467-PM-PREFERENCES-15X6-FULL (90 combinazioni) |
| Corso essenziale senza quiz o attestato | QA-DAT-07469-SAFE-SETUP-FULL; QA-CERT-07469-SUPPRESSED-ISSUANCE; nuovo riscontro B 1.0.0 superato |
| Opt-out stile grafico | QA-07469-AFTERNOON-ESSENTIAL-CLASSROOM (essential.css) |
| Catalogo e override locali | QA-07469-CATALOG-OPTIONS-IT-EN-PERSISTENCE; QA-07469-9K-CATALOG-MENU-ORDER-SUMMARY (zero riassunti e precedenze) |
| Action log disabilitato | QA-CORE-07452-TRANSACTIONAL-AND-JOOMLA-AUDIT-FULL |

Questo è il raccordo dei comportamenti funzionali, non la prova di ogni combinazione di parametri Joomla/hosting o configurazione per-provider. Gli esiti originali (compresi i campioni parziali) non vengono alterati.

## Anomalie e decisioni da mantenere esplicite

| Issue | Gravità/ambito | Riproduzione e decisione |
|---|---|---|
| [#2296](https://github.com/jeckodevelopment/jd_learn/issues/2296) | P1, scostamento prestazioni operativo; causa indeterminata | Stesso esatto build .87: campagne #14 e #16 a 500 discenti; #14 p95 54/68 ms, #16 883/927 ms (budget 800 ms), zero errori tecnici/perdita dati. Non si dichiara la seconda campagna positiva né un difetto software dimostrato. Decisione titolare 25/12 23:33 separa capacità e saturazione hosting dal prodotto; issue rimane aperta, nessun carico ripetuto. |
| [#1575](https://github.com/jeckodevelopment/jd_learn/issues/1575) | P2, verifica operativa consegna/recupero | Feed/changelog staging collaudato, ripristino clone documentato; feed reale di produzione e restore del target specifico restano distinti. Non pubblicare per simulare il risultato; issue aperta. |

Il registro delle issue aperte al momento del riesame mostra queste due issue. Non equivale a dichiarare tutti i gate di rilascio superati o un audit indipendente. Le correzioni pregresse mantengono le proprie prove e i propri esiti storici.

## CI, limiti e decisione finale

- Verifica standard esistente sul commit della candidata, modalità full: [51963553800](https://github.com/jeckodevelopment/jd_learn/actions/runs/51963553800), superata 6/6 (preflight, Chromium e quattro coppie PHP/DB); CSV sullo stesso commit [51962271533](https://github.com/jeckodevelopment/jd_learn/actions/runs/51962271533) superato. Nessuna modifica alla pipeline o test CI aggiunti.
- Il dossier cumulativo non è l'output «completo» dell'assemblatore REL-01/02 che richiede esecuzioni e misure riferite all'identità esatta. Non si inventano export CI o prestazioni del nuovo run. Il precedente perimetro prodotto concordato per PERF-01/10, SEC-P5 e DOC-03/08 resta quello formalizzato; gate FE-12 esaustivo, SEC-P5 indipendente, DOC-08 pre-pubblicazione, test dell'infrastruttura e pubblicazione rimangono separati.
- Decisione di chiusura REL-01: Superata nel perimetro funzionale cumulativo interno esplicitamente approvato. 234/234 requisiti di prodotto, 100%; nessun parziale/fallito/non eseguito a livello requisito, senza attribuzione automatica ai gate storici o a ogni caso combinatorio. Non è un GO alla release; nessuna credenziale, log grezzo o dato personale viene incluso nel dossier.
