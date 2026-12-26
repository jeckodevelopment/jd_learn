# JD Learn 1.1.0 — Strategia dei rami e continuità dei controlli

**Stato:** piano operativo approvato il 26 dicembre 2026. Nessuno sviluppo funzionale autorizzato; solo adeguamento minimo del selettore milestone per formalizzare questa PR. I restanti adeguamenti SET-01–03 sono da realizzare.  
**Milestone:** [1.1.0](https://github.com/jeckodevelopment/jd_learn/milestone/7).  
**Registro previsto:** [matrice 1.1.0](REQUIREMENTS_STATUS_1.1.0.csv) · [piano PR](RELEASE_PR_PLAN_1.1.0.md).

## 1. Separazione verificata dei rami

Entrambi i rami sono stati creati dal tag pubblico [v1.0.0](https://github.com/jeckodevelopment/jd_learn/releases/tag/v1.0.0), commit `6025a78c763ec6bde3272613c94006ef8ed9e7d6`. Al momento della creazione anche `main` puntava a quel commit; il tag e il rilascio non sono modificati.

| Ramo | Destinazione | Regola |
|---|---|---|
| [release/1.0.x](https://github.com/jeckodevelopment/jd_learn/tree/release/1.0.x) | Manutenzione della stabile: bug, sicurezza, patch compatibili 1.0.x | Conservare matrice, test, procedure e riferimenti 1.0.0, aggiornando solo le evidenze necessarie per le future patch. Nessuna feature 1.1. |
| [develop/1.1.x](https://github.com/jeckodevelopment/jd_learn/tree/develop/1.1.x) | Sviluppo della nuova release | PR funzionali 1.1 con milestone 1.1.0, registro e report separati. Eseguire build di sviluppo, mai aggiornare automaticamente il feed stabile. |
| main | Ramo di promozione delle candidate stabili | Durante lo sviluppo 1.1 contiene soltanto release stabili verificate. Per una patch, portare la candidata del ramo manutenzione con PR controllata e pubblicare da main dopo GO. La 1.1 confluisce in main solo al suo rilascio autorizzato. |

Le correzioni 1.0.x effettivamente necessarie alla 1.1 vengono riportate *in avanti* attraverso PR revisionabili e test pertinenti; mai fondere la 1.1 nel ramo manutenzione. Dopo la promozione di una patch si continua a lavorare su 1.1.x. Eventuali patch 1.0.x dopo la pubblicazione della 1.1 andranno valutate come canale manutenzione senza regredire il feed stabile a una versione minore. Non è previsto un nuovo server di update.

La lista branch GitHub al momento della creazione indica `protected=false` sia per main sia per i due rami; non attribuire al branch una protezione server-side inesistente. SET-01 verifica la policy di merge e, solo dopo aver verificato i check richiesti e i flussi di patch, valuta regole di protezione equivalenti per i rami; non modificare l'ambiente di release protetto.

Non cambiare la versione, il tag, il feed o i file della 1.0.0 per preparare il nuovo ramo. Il prossimo sviluppo runtime userà il profilo 1.1.x solo dopo SET-03.

## 2. Vincolo inderogabile: qualità 1.0.x

Il titolare ha richiesto il mantenimento dei meccanismi di qualità della versione 1.0.x. Il ramo manutenzione nasce esattamente dal codice stabile, con i controlli preesistenti invariati. Nessun controllo viene sostituito o indebolito per fare spazio ai requisiti 1.1. In particolare:

- conservare il registro `docs/REQUIREMENTS_STATUS.csv`, i criteri `FUNCTIONAL_CRITERIA_1.0.0.json` e i verbali 1.0.0;
- conservare suite, gate di struttura, PHP, browser, ACL, privacy, sicurezza, build, documentazione e verifica versione; non usare un esito della 1.1 per approvare una patch;
- i gate della 1.0.x devono continuare a funzionare sulle PR di manutenzione. L'attuale meta-gate richiede esattamente milestone 1.0.0: prima di una patch introdurre un profilo *solo se necessario* per la specifica milestone di patch, con test di equivalenza a tutti i precedenti criteri. Non imputare una nuova patch alla milestone chiusa né rendere facoltativa la milestone;
- l'ambiente di pubblicazione protetto e l'autorizzazione legata alla candidata non vengono allentati; ogni release richiede GO proprio. Testare candidate e checksum prima della promozione;
- eventuali modifiche comuni al tooling sono validate separatamente su ognuno dei due rami; non portarle nella 1.0.x se non necessarie. Eseguire gli stessi test preesistenti e confrontare i risultati delle due revisioni su casi rappresentativi. Nessuna ripetizione indiscriminata dei collaudi della 1.0.0.

## 3. Analisi degli strumenti esistenti

Controlli rilevati nel tag stabile e nel repository dashboard. Le evidenze indicano cosa va allineato, non un malfunzionamento della 1.0.0.

| Strumento | Stato verificato | Adeguamento 1.1 (additivo) |
|---|---|---|
| `scripts/check_pr_metadata.py`, `tests/pr_metadata.py`, template PR | La funzione validate richiede milestone 1.0.0; sezioni, priorità e label obbligatorie. | Risolvere profilo da ramo di destinazione (sviluppo richiede 1.1.0); stessi controlli di contenuto e priorità. Test positivo e negativo per 1.0 e 1.1; profili di manutenzione attivati secondo versione patch reale. |
| `scripts/check_pr_requirements_coverage.py`, `scripts/check_requirements_csv.py`, `tools/functional_audit.py`, `tools/check.py` | Registro hardcoded 1.0.0; audit genera report/JSON 1.0.0. | Introdurre validator e audit 1.1 separati; obbligare collegamento del runtime al registro corrente e PR effettiva; mantenere i controlli originali e la tracciabilità delle regressioni 1.0. Non riscrivere il registro storico. |
| `tools/ci_plan.py`, `.github/workflows/ci.yml`, requirements-csv | CI di PR già usa in diversi gate `github.base_ref`; alcuni controlli comparativi riferiscono `origin/main`. Workflow CSV usa percorso 1.0.0 e push main; le nuove matrici non sono ancora nel classificatore. | Agire sul ramo corretto e sul commit effettivo, conservare selezione standard/full e tutti i controlli. Aggiungere la nuova matrice ai gate di coerenza e i push del ramo 1.1; confrontare i gate dipendenti dal base ref senza sostituzioni indiscriminate. |
| `.github/workflows/notify-dashboard.yml`, [dashboard refresh](https://github.com/jeckodevelopment/jd-learn-dashboard/blob/main/.github/workflows/refresh.yml) | Notifica solo push main; dashboard refresh schedulato/dispatch. | Notifica della 1.1 con branch e commit, mantenendo evento legacy e schedule. L'errore nel nuovo flusso non deve sovrascrivere lo storico stabile. |
| [dashboard sync](https://github.com/jeckodevelopment/jd-learn-dashboard/blob/main/scripts/sync.py), [interfaccia](https://github.com/jeckodevelopment/jd-learn-dashboard/blob/main/web/app.js) | `sync.py` legge `/commits/main`, CSV/JSON di 1.0.0 e release v1.0.0; UI usa etichette, filtri e collegamenti 1.0.0. | Due snapshot con profilo, ref/tag e SHA distinti; mantenere accessibile 1.0.0 storico, e monitorare patch come manutenzione, non ricalcolare percentuali in base al backlog 1.1. Nuova scheda 1.1 con filtri, macroaree, milestone, sviluppo/collaudo, link al commit, freshness e stato non riconciliato. |
| `tools/build.py`, `.github/workflows/release.yml`, `tools/release_candidate_evidence.py`, `tools/sec_p5_release_approval.py`, `tools/rel_delivery.py`, documentazione | Build stabile da main, approvazione protetta, note candidate con riferimenti 1.0.0; pubblicazione richiede conferma esplicita, checksum e gate legato al candidato. | Profilo release specifico per 1.1.x e note/dossier versionati; dry run sul ramo corretto o candidata promossa secondo metodo approvato. Verificare che versione e ramo corrispondano, pubblicazione soltanto dal percorso protetto e mai da sviluppo. I precedenti gate 1.0 restano disponibili. |

Aggiungere nuovi test mirati soltanto dove servono per le modifiche a prodotti o strumenti. Per SET-01, eseguire le fixture storiche e aggiungere copertura del profilo 1.1; per SET-02, testare snapshot 1.0 identico, nuovo dataset e comportamento in caso di fetch mancato; per SET-03, provare manifest/candidate/approval/feed senza mai pubblicare. Prima della prima PR runtime, verificare che la pipeline stoppi dati incoerenti ma non blocchi un caso corretto.

## 4. Registro, dashboard e criteri iniziali

File separato `REQUIREMENTS_STATUS_1.1.0.csv`: 71 righe di pianificazione (69 P0, 2 P1): 41 requisiti Credentials prima release (CRE-091 escluso perché evolutivo), 8 iscrizioni/edizioni, 6 report, 4 PDF, 5 valutazione, 2 notifiche, 5 trasversali. Tutti gli scenari AC-CRE-001–036 risultano mappati, incluse le decisioni T-001–015; verificare puntualmente tutti i sottocriteri del testo sorgente. La matrice contiene criteri, fonte, PR previste, scenario, stato iniziale e campi per PR effettiva, commit ed evidenza. È una baseline di pianificazione da riconciliare prima del codice, **non** un'asserzione di 71 nuove funzioni.

- `Da riconciliare`: 30 righe, distinguere comportamenti presenti, residui o nuovi con riscontri dal tag. `Non iniziata`: 41 righe Credentials in base alla specifica e alla mancata implementazione documentata. Nessuna accettazione o verifica automatica 1.1 attribuita.
- Misurazione: mostrare numero di requisiti riconciliati, progresso sviluppo verificato e accettazione reale come grandezze distinte. Denominatore obbligatorio iniziale 69, P1 separato finché non approvato. Le righe composite sono complete solo quando tutti i criteri in scope sono dimostrati. Fino alla riconciliazione, evidenziare lo stato non esaminato; non presentare una percentuale stimata come avanzamento effettivo.
- Per 1.0.0 mantenere nel dashboard il risultato storico 811/811 criteri implementati e 234/234 requisiti di prodotto accettati, riferito al tag pubblicato. Patch riportano separatamente correzioni e controlli, senza sovrascrivere quel risultato.
- La nuova dashboard deve ricavare numeri dal registro, non da numero di PR, milestone chiuse o esiti CI. Se il ramo 1.1 non produce dati validi, mostrare ultimo snapshot valido e diagnosi specifica di 1.1; non marcare l'intera 1.0 come non aggiornata.

## 5. Sequenza di abilitazione e gate

1. PR di piano e registro sul ramo 1.1, milestone dedicata, nessuna modifica applicativa.
2. SET-01: allineamento validatori, PR metadata, audit e CI sul ramo 1.1; dimostrare invarianti e test 1.0. Il ramo manutenzione non riceve i cambi 1.1. Il selettore milestone viene allineato esclusivamente nel ramo 1.1 per consentire la formalizzazione del piano, con verifica dei controlli storici. Ogni altro intervento SET-01 è rinviato alla decisione di avviare lo sviluppo.
3. SET-02 (repo dashboard): pubblicare/validare selezione reale delle release e storico separato; rendere evidenti stato, criticità e blocchi di ciascuna release.
4. SET-03: versioni e packaging; verificare percorsi candidati e pubblicazione protetta, senza cambiare feed o asset della 1.0.0.
5. Con questi prerequisiti verdi, iniziare i lotti runtime indicati nel piano PR. Nessuna false percentuali o nuove issue dichiarate chiuse per il solo setup.

## 6. Documentazione di progetto e catalogo

L'implementazione di SET-01–03 resta da autorizzare: la fase attuale è solo formale. La [specifica esecutiva](RELEASE_EXECUTIVE_SPEC_1.1.0.md), il [catalogo collaudi](RELEASE_TEST_CATALOG_1.1.0.csv), il [piano PR in JSON](RELEASE_PR_PLAN_1.1.0.json) e la [specifica della dashboard](RELEASE_DASHBOARD_DESIGN_1.1.0.md) completano il contratto del nuovo profilo. Nessuna modifica ai gate del ramo manutenzione, ai workflow, a main o ai dati pubblicati della dashboard con questa PR. Il solo gate milestone viene adeguato nel ramo 1.1 durante la formalizzazione, preservando integralmente il comportamento preesistente per main e release/1.0.x. Il resto di SET-01 rimane da realizzare.
