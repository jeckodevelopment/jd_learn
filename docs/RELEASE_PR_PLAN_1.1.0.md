# JD Learn 1.1.0 — Piano di realizzazione delle PR

**Stato:** piano operativo approvato; sviluppo non avviato · 26/12/2026.  
**Milestone GitHub:** [1.1.0](https://github.com/jeckodevelopment/jd_learn/milestone/7).  
**Fonti:** [piano prodotto](RELEASE_PLAN_1.1.0.md), [matrice 1.1](REQUIREMENTS_STATUS_1.1.0.csv), [piano Credentials approvato](CREDENTIALS_IMPLEMENTATION_PLAN.md), [assetto qualità e rami](RELEASE_ENGINEERING_1.1.0.md). I codici PR sono identificativi pianificati, non numeri GitHub. I 21 incrementi Credentials restano invariati; altre 19 unità pianificate, da riconciliare con la baseline nel primo lotto. Totale pianificato: **40 unità, di cui 39 P0 e 1 P1**, non 40 PR già aperte né una scadenza. La dashboard misura i requisiti, non il numero di PR.

## PR di fondazione, gestione, valutazione e qualità

| Codice | Titolo | Deliverable | Priorità | Dipende da | Verifica prevista | ID matrice |
|---|---|---|---|---|---|---|
| SET-01 | Fondamenta qualità 1.1 e matrice | Registro 1.1, validatori, selezione per ramo/milestone, tracciabilità e regressione della policy 1.0. | P0 | — | Nessun criterio 1.0 rimosso; gate 1.1 esige PR e criteri 1.1; fixture positive/negative e controllo compatibilità 1.0.0. | R11-QA-04 |
| SET-02 | Dashboard multirelease | Dashboard: una scheda manutenzione/stabile 1.0.x, una scheda 1.1.x; fonti e SHA distinti; refresh manuale/schedulato. | P0 | SET-01 | Dashboard mostra baseline 234/234, nuova matrice separata con non riconciliati distinti, niente percentuali ricavate da PR; verifica dati reali. | R11-QA-04 |
| SET-03 | Packaging e rilascio multirelease | Profili numerici di ramo, candidate/version notes per versione, documentazione del pacchetto, verifica feed e gate produzione su main. | P0 | SET-01 | Dry run senza pubblicazione per ramo; profilo patch indipendente, impossibile promuovere prerelease o pacchetto/versione incoerente; 1.0.0 invariata. | R11-QA-04 |
| ENR-01 | Import iscrizioni: formato e anteprima | CSV, limiti, colonne, simulazione per riga, duplicati e autorizzazioni. | P0 | SET-01 | Anteprima con righe valide e scartate, zero scritture. | R11-ISC-01, R11-ISC-02 |
| ENR-02 | Esecuzione import e report | Conferma, job se necessario, esiti, retention, notifiche esplicite e idempotenza. | P0 | ENR-01 | Import ripetuto senza nuove iscrizioni o mail duplicate. | R11-ISC-03, R11-ISC-04 |
| ENR-03 | Roster e azioni massive | Riconciliazione transizioni esistenti, selezione e azioni autorizzate con esiti per singola iscrizione. | P0 | ENR-02 | Selezione su corso autorizzato; stati e storico corretti. | R11-ISC-05, R11-ISC-06 |
| ENR-04 | Edizioni formative e proroghe | Gestione edizioni, date e proroghe; default semplice, non modifica gruppi Joomla. | P0 | ENR-03 | Due edizioni dello stesso corso/versione, proroga e storico verificati. | R11-ISC-07, R11-ISC-08 |
| REP-01 | Contratti dati e dizionario KPI | Conteggi/coorti e denominatori documentati; date ed eventi reali, nessuna ora certificata implicita. | P0 | SET-01; ENR-04 | Fixture di conteggi e periodi/coorti riproducibili. | R11-REP-01, R11-REP-06 |
| REP-02 | Dashboard e dettaglio operatori | Vista generale, filtri, report corso/discente e ambito permessi. | P0 | REP-01; QUI-01 | Filtri combinati, dettagli coerenti con dati didattici. | R11-REP-02, R11-REP-03, R11-REP-04, R11-REP-06 |
| REP-03 | Export CSV report | Colonne/filtri, formati temporali, audit ed export protetto. | P0 | REP-02 | Export uguale al filtro; autorizzazioni e valori CSV verificati. | R11-REP-05 |
| REP-04 | Report attestati e credenziali | Integra stato e conteggio attestati e badge nei report, senza confondere oggetti e risultati. | P0 | REP-03; PDF-02; CRE-16 | Report comparato alle emissioni, filtri e stato. | R11-REP-02, R11-REP-04 |
| PDF-01 | Verifica pubblica e QR attestati | Riconciliazione residui ATTx, verificatore opzionale e QR, dati minimi, protezione dei PDF. | P0 | SET-01 | Verifica attiva/disattiva e QR con privacy; PDF precedenti intatti. | R11-PDF-01, R11-PDF-02 |
| PDF-02 | Revoca e sostituzione PDF | Registro, azioni esplicite, nuovo documento collegato e stato precedente. | P0 | PDF-01 | Revoca e sostituzione motivate, storico preservato. | R11-PDF-03, R11-PDF-04, R11-QUI-05 |
| QUI-01 | Riconciliazione quiz oggettivi | Analisi del delta e adeguamento dei soli criteri residui del motore già disponibile. | P0 | SET-01 | Tracciabilità requisito/criterio e casi reali residui collaudati; nessun nuovo formato. | R11-QUI-01, R11-QUI-02 |
| QUI-02 | Rettifica e reset | Anteprima dell'impatto, ambito e motivazione, conferma e audit. | P0 | QUI-01 | Rettifica autorizzata, storico e risultati non interessati invariati. | R11-QUI-03 |
| QUI-03 | Rivalutazioni e anomalie | Rivalutazione singola/massiva con report; segnalazione attestati e badge potenzialmente interessati, senza revoca automatica. | P0 | QUI-02; PDF-02; CRE-12 | Esito corretto, anomalia registrata, credenziale invariata sino a decisione esplicita. | R11-QUI-04, R11-QUI-05 |
| NOT-01 | Promemoria inattività e invii mirati | Estendere notifiche operative tramite Scheduler/Mail Templates esistenti. | P1 | ENR-04; REP-02 | Frequenza e destinatari configurabili; no duplicati/marketing. | R11-NOT-01, R11-NOT-02 |
| QA-01 | Revisione trasversale e semplicità | Collaudi dei nuovi criteri e regressioni mirate; IT/EN, ACL, accessibilità, sicurezza e usabilità dei flussi ordinari. | P0 | ENR-04; REP-04; PDF-02; QUI-03; CRE-20 | Evidenze reali Joomla; nessun passaggio obbligatorio per chi non usa opzioni avanzate. | R11-UX-01, R11-QA-01, R11-QA-02, R11-QA-03 |
| QA-02 | Rilascio 1.1.0 | Documentazione, matrice, candidate, upgrade dalla stabile, test mirati e GO esplicito. | P0 | SET-03; QA-01; CRE-21 | Matrice P0 chiusa, candidate/evidenze coerenti, compatibilità, nessuna pubblicazione implicita. | R11-QA-02, R11-QA-03, R11-QA-04 |

## PR Credentials C0–C4 (21, già approvate)

Per titoli, dettagli, dipendenze e condizioni di uscita vale il [piano originale](CREDENTIALS_IMPLEMENTATION_PLAN.md), non questa sintesi. La mappa unisce i riferimenti funzionali ai casi previsti, senza revisionare le decisioni. CRE-01 parte dopo SET-01; CRE-06 usa il completamento affidabile di corso/percorso; CRE-20 e CRE-21 coprono anche AC-CRE-027–036 dell'addendum.

| Codice | Incremento originale | Dipendenze originali | ID matrice collegati |
|---|---|---|---|
| CRE-01 | Contratti core ed eventi — Interfacce servizi Credentials, evento affidabile di completamento, boundary e feature flag (senza abilitare badge) | JD Learn stabilizzato; convenzioni DI/eventi; SET-01 | CRE-083, CRE-100 |
| CRE-02 | PoC Open Badges 3.0 e EdDSA — Generare/firma/verificare credenziale JSON-LD con suite conforme candidata; tampering, document loader sicuro, chiavi e status proof test-vector | CRE-01 | CRE-034, CRE-040, CRE-041 |
| CRE-03 | Schema DB e upgrade — Migrazioni #__jlms_credential_*; vincoli DB, audit e install/upgrade conservativi | CRE-01 | CRE-081, CRE-082, CRE-103 |
| CRE-04 | Emittenti e key management iniziale — CRUD/ACL emittenti, riferimenti chiavi fuori webroot, identità pubblica stabile | CRE-02,CRE-03 | CRE-001, CRE-002, CRE-010, CRE-011, CRE-012, CRE-040 |
| CRE-05 | Modelli e versioni — CRUD Joomla, media validati, snapshot immutabili, assegnazione al corso/percorso | CRE-03,CRE-04 | CRE-020, CRE-021, CRE-022 |
| CRE-06 | Motore di idoneità — Interfaccia criteri, completamento corso e percorso come priorità, manuale e predisposizione regole avanzate; collegamento ai risultati consolidati | CRE-01,CRE-05; completamento percorsi deterministico | CRE-022, CRE-023 |
| CRE-07 | Scheduler, outbox e idempotenza — Job transazionali persistenti, lease/concorrenza, retry/backoff, correlazione eventi e osservabilità | CRE-03,CRE-06 | CRE-030, CRE-032, CRE-033, CRE-102 |
| CRE-08 | Emissione e firma produttiva — Orchestrazione sicura, proof, JSON-LD immutabile, download per proprietario e errori recuperabili | CRE-02,CRE-04,CRE-05,CRE-07 | CRE-030, CRE-034, CRE-041 |
| CRE-09 | Emissione manuale e audit — Backend emissione autorizzata, motivazione e registri, controlli di duplicazione | CRE-08 | CRE-001, CRE-002, CRE-031, CRE-080 |
| CRE-10 | Rotte pubbliche e risorse emittente — Routing Joomla SEF per verify, credential, issuers, status, ID opachi e stabilità link | CRE-04,CRE-08 | CRE-050, CRE-053, CRE-054 |
| CRE-11 | Verificatore credenziali — Controlli schema, proof, emittente, date e stato; rappresentazione di esito non verificabile | CRE-10 | CRE-041, CRE-052 |
| CRE-12 | Revoca e status list — Revoca motivata con ACL/audit, status list interoperabile, versioni e cache coerente | CRE-11 | CRE-042, CRE-060, CRE-061, R11-QUI-05 |
| CRE-13 | Scadenze, sostituzione e storico — Scadenze, correzioni per nuova emissione, tracciamento vecchio/nuovo | CRE-12 | CRE-043, CRE-062 |
| CRE-14 | Pubblicazione e privacy — Policy pubblicazione, privacy Joomla, download ACL, preview Open Graph filtrata e noindex | CRE-10,CRE-11 | CRE-001, CRE-051, CRE-070, CRE-071, CRE-072, CRE-073 |
| CRE-15 | Rotazione chiavi e continuità verifica — Rotazione, backup restore, chiavi storiche, prova migrazione dominio, recupero | CRE-12,CRE-14 | CRE-040, CRE-043, CRE-103 |
| CRE-16 | I miei badge — Lista/dettaglio in frontend, download credenziali e URL, filtri/stati e ACL per studente | CRE-08,CRE-11,CRE-14 | CRE-002, CRE-060, CRE-070 |
| CRE-17 | LinkedIn e condivisione — Add to Profile con dati copiabili, Share LinkedIn, URL di verifica, OG limitato alla visibilità | CRE-10,CRE-14,CRE-16 | CRE-061, CRE-062, CRE-063 |
| CRE-18 | Notifiche di emissione — Mail Templates Joomla, outbox, i18n e retry senza duplicazioni | CRE-07,CRE-08,CRE-16 | CRE-064, CRE-102 |
| CRE-19 | UX, lingue e override — Revisione frontend/backend, accessibilità, IT/EN, CSS contract e override Joomla | CRE-16,CRE-17,CRE-18 | CRE-080, CRE-100 |
| CRE-20 | Collaudo E2E e interoperabilità — Copertura condizioni negative, test matrix, concorrenza, security review, verifica di terze parti, evidenze manuali Joomla | CRE-01–19 | CRE-001, CRE-002, CRE-090, CRE-100, CRE-101, CRE-103 |
| CRE-21 | Hardening, packaging e release — Install/upgrade/disabilitazione, gestione retention e chiavi, docs runbook, pacchetto/versione, rollback, release checklist | CRE-20 | CRE-082, CRE-083, CRE-103 |

## Ordinamento e disciplina

- Prima SET-01 (criteri, meta-gate, validazione, tracciabilità) e SET-02 (dashboard); SET-03 prepara la distribuzione separata prima di una candidata. Non sbloccare sviluppo runtime prima del controllo del registro e della policy di base.
- Si possono svolgere in parallelo i lotti senza dipendenze reciproche, evitando conflitti su schema/servizi. Il piano non impone un ordine numerico: rispettare i vincoli effettivi. Le attività QUI-03 / REP-04 hanno dipendenze Credentials e PDF per gli impatti sulle credenziali, senza introdurre cicli. I test C4 non richiedono un rilascio pubblico.
- La PR pianificata diventa un numero GitHub reale solo quando aperta. Aggiornare le colonne PR/commit/evidenza della matrice per ogni sviluppo e collaudo; la PR #2309 contiene la proposta, non implementa quei requisiti. Non creare issue duplicate per ogni criterio; attivare i lotti quando pronti.
- Se la riconciliazione mostra un criterio già soddisfatto in v1.0.0, registrare il riferimento; non riscriverlo e non rivendicare lavoro nuovo. Se il comportamento richiede una decisione nuova/ambigua, separarlo e approvarlo prima di implementarlo. I lotti P1 escono solo dopo decisione di includerli, separati dal gate P0.
- Ogni PR di runtime: requisiti/criteri + ID lavoro, descrizione concreta, CI e pacchetto installabile verificato; collaudo manuale su vera Joomla, guide IT/EN, aggiornamento dati/registro. Una PR può essere integrata con collaudo pendente ma non dichiarata accettata. Nessun test indebolito per fare verde la CI.

## Sequenza preferenziale (esecuzione da autorizzare)

Il [registro machine-readable](RELEASE_PR_PLAN_1.1.0.json) definisce l'ordine eseguibile; le dipendenze precedono tutte le unità che le richiedono. C0 si avvia soltanto dopo le tre fondazioni; la PR di pianificazione non conta come lavoro runtime. Il seguente ordine è una sequenza valida, con NOT-01 facoltativa. Le PR eventualmente svolte in parallelo devono avere i prerequisiti completati e non interferire sugli stessi contratti. Per ogni unità valgono il [dettaglio esecutivo](RELEASE_EXECUTIVE_SPEC_1.1.0.md) e i casi del [catalogo](RELEASE_TEST_CATALOG_1.1.0.csv):

1. **SET-01** — Fondamenta qualità 1.1 e matrice.
2. **SET-02** — Dashboard multirelease; dopo SET-01.
3. **SET-03** — Packaging e rilascio multirelease; dopo SET-01.
4. **CRE-01** — Contratti core ed eventi; dopo SET-01, SET-02, SET-03.
5. **CRE-02** — PoC Open Badges 3.0 e EdDSA; dopo CRE-01.
6. **ENR-01** — Import iscrizioni: formato e anteprima; dopo SET-01.
7. **ENR-02** — Esecuzione import e report; dopo ENR-01.
8. **ENR-03** — Roster e azioni massive; dopo ENR-02.
9. **ENR-04** — Edizioni formative e proroghe; dopo ENR-03.
10. **QUI-01** — Riconciliazione quiz oggettivi; dopo SET-01.
11. **QUI-02** — Rettifica e reset; dopo QUI-01.
12. **REP-01** — Contratti dati e dizionario KPI; dopo SET-01, ENR-04.
13. **REP-02** — Dashboard e dettaglio operatori; dopo REP-01, QUI-01.
14. **REP-03** — Export CSV report; dopo REP-02.
15. **PDF-01** — Verifica pubblica e QR attestati; dopo SET-01.
16. **PDF-02** — Revoca e sostituzione PDF; dopo PDF-01.
17. **CRE-03** — Schema DB e upgrade; dopo CRE-01.
18. **CRE-04** — Emittenti e key management iniziale; dopo CRE-02, CRE-03.
19. **CRE-05** — Modelli e versioni; dopo CRE-03, CRE-04.
20. **CRE-06** — Motore di idoneità; dopo CRE-01, CRE-05.
21. **CRE-07** — Scheduler, outbox e idempotenza; dopo CRE-03, CRE-06.
22. **CRE-08** — Emissione e firma produttiva; dopo CRE-02, CRE-04, CRE-05, CRE-07.
23. **CRE-09** — Emissione manuale e audit; dopo CRE-08.
24. **CRE-10** — Rotte pubbliche e risorse emittente; dopo CRE-04, CRE-08.
25. **CRE-11** — Verificatore credenziali; dopo CRE-10.
26. **CRE-12** — Revoca e status list; dopo CRE-11.
27. **CRE-13** — Scadenze, sostituzione e storico; dopo CRE-12.
28. **CRE-14** — Pubblicazione e privacy; dopo CRE-10, CRE-11.
29. **CRE-15** — Rotazione chiavi e continuità verifica; dopo CRE-12, CRE-14.
30. **CRE-16** — I miei badge; dopo CRE-08, CRE-11, CRE-14.
31. **CRE-17** — LinkedIn e condivisione; dopo CRE-10, CRE-14, CRE-16.
32. **CRE-18** — Notifiche di emissione; dopo CRE-07, CRE-08, CRE-16.
33. **CRE-19** — UX, lingue e override; dopo CRE-16, CRE-17, CRE-18.
34. **QUI-03** — Rivalutazioni e anomalie; dopo QUI-02, PDF-02, CRE-12.
35. **REP-04** — Report attestati e credenziali; dopo REP-03, PDF-02, CRE-16.
36. **NOT-01** — Promemoria inattività e invii mirati (P1, facoltativa); dopo ENR-04, REP-02.
37. **CRE-20** — Collaudo E2E e interoperabilità; dopo CRE-01, CRE-02, CRE-03, CRE-04, CRE-05, CRE-06, CRE-07, CRE-08, CRE-09, CRE-10, CRE-11, CRE-12, CRE-13, CRE-14, CRE-15, CRE-16, CRE-17, CRE-18, CRE-19.
38. **CRE-21** — Hardening, packaging e release; dopo CRE-20.
39. **QA-01** — Revisione trasversale e semplicità; dopo ENR-04, REP-04, PDF-02, QUI-03, CRE-20.
40. **QA-02** — Rilascio 1.1.0; dopo SET-03, QA-01, CRE-21.

I conflitti o le incertezze reali sulle specifiche si risolvono con revisione documentata prima dello sviluppo del lotto, non modificando autonomamente l'obiettivo. L'implementazione non è iniziata.
