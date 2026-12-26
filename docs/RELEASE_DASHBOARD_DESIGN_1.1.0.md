# JD Learn — Progetto dashboard multirelease (1.0.x / 1.1.x)

**Stato:** specifica approvata; implementazione prevista da SET-02 dopo SET-01, non effettuata ora.  
**Repository:** [jd-learn-dashboard](https://github.com/jeckodevelopment/jd-learn-dashboard) · [piano operativo](RELEASE_PR_PLAN_1.1.0.md) · [strategia release](RELEASE_ENGINEERING_1.1.0.md).

## 1. Obiettivo e invarianti

Una sola dashboard per monitorare in parallelo l'attività di manutenzione 1.0.x e l'evoluzione 1.1.x. Chi consulta non deve confondere il risultato storico della 1.0.0 con nuove patch, né lo stato della pianificazione con l'avanzamento software. Nessun aggiornamento simulato, nessuna perdita dello storico e nessun nuovo requisito 1.1 attribuito alla 1.0.0.

Riferimenti osservati: `scripts/sync.py` usa il commit main e i registri 1.0.0; `web/app.js` usa snapshot/requirements/history e filtri 1.0.0; `.github/workflows/refresh.yml` schedula refresh, valida freshness e pubblica dati. Le funzioni attuali restano utili; nuova modalità multirelease additiva, senza rifare il design visivo della dashboard né rimuovere i controlli esistenti.

## 2. Interfaccia e contenuti

Nella testata, selettore permanente **1.0.x — Stabile e manutenzione | 1.1.x — Sviluppo**. Default: versione stabile, o ultima scelta dell'utente se salvata. Indicazione esplicita di ramo, tag/candidata, milestone, SHA e ultimo aggiornamento in ciascuna scheda. Nessuna mescolanza di contatori e PR. Mobile e tastiera utilizzabili.

### Vista 1.0.x

- Stato release v1.0.0 pubblicata; risultato storico 811/811 criteri implementati e 234/234 requisiti di prodotto accettati, riferito al tag `v1.0.0`.
- Blocco separato «Manutenzione 1.0.x»: patch effettiva corrente, eventuali issue/PR per il ramo release/1.0.x, priorità, regressioni necessarie, CI, pacchetto disponibile. Finché nessuna patch esiste visualizzare «Nessuna patch in corso», non 0% o obblighi di collaudo falsi.
- Link ai piani, requisiti e verbali originali, e storico. Le future patch hanno i propri riscontri, senza ricalcolare il tag 1.0.0 da main in movimento. L'eventuale lavoro riportato alla 1.1 compare nel relativo piano solo quando documentato.

### Vista 1.1.x

1. **Riepilogo**: stato del progetto (pianificazione, sviluppo, collaudo, candidata o pubblicato), avanzamento sviluppo/accettazione distinti, requisiti non riconciliati, criticità/blocchi, prossime PR per cui sono soddisfatte le dipendenze. Mostrare esplicitamente «Sviluppo non avviato» quando è solo pianificazione.
2. **Piano operativo**: macroaree, lista ordinata delle 40 unità, priorità, dipendenze soddisfatte/non soddisfatte, requisiti collegati, stato reale (pianificata, in corso, in revisione, integrata), numero e link PR se esistenti. Separare le unità infrastrutturali SET-01–03 dai lotti runtime; l'ordine è letto dal piano machine-readable, non dedotto dal numero GitHub.
3. **Requisiti**: matrice iniziale 71 righe, filtri per macroarea, P0/P1, stato implementazione, stato collaudo, ricerca per ID e fonte. Ogni riga apre i criteri, link alla specifica, unità PR e scenari con evidenze quando disponibili. I 2 P1 non bloccano P0 salvo esplicita promozione.
4. **Collaudo**: catalogo iniziale 66 scenari (36 AC-CRE già approvati e 30 scenari integrati per i lotti delta), filtrabili per risultato e requisito, build/commit provato, data, evidenze, prove residue. Uno scenario può riferirsi a più requisiti; un requisito è completo solo quando tutte le sue asserzioni e scenari applicabili sono soddisfatti. Non convertire CI verdi in collaudi reali.
5. **Release**: stato candidata 1.1.0, gate documentali/compatibilità/sicurezza, pacchetto di test e checksum verificati quando esistono, decisione di rilascio, link al ramo specifico. L'assenza del candidato prima dell'avvio è attesa, non errore.
6. **Storico**: eventi di sviluppo e accettazione riconciliati per ramo/release. Non clonare gli eventi precedenti della 1.0 dentro la 1.1. Evidenziare le variazioni reali e i blocchi, non gonfiare il report.

## 3. Contratti e fonti dati

La dashboard è un lettore, non un editor di esiti. Fonte canonica delle nuove informazioni è il commit esatto di develop/1.1.x:

| Sorgente | Contenuto |
|---|---|
| `docs/RELEASE_PLAN_1.1.0.md` | perimetro/criteri di qualità |
| `docs/RELEASE_PR_PLAN_1.1.0.json` | piano ordinato, ID, dipendenze, priorità, collegamenti requisito/scenario, PR numerate quando realmente aperte |
| `docs/REQUIREMENTS_STATUS_1.1.0.csv` | requisito, criterio, fonti, priorità, stato iniziale/corrente, ID scenari, PR, commit ed evidenza |
| `docs/RELEASE_TEST_CATALOG_1.1.0.csv` | catalogo, setup, passi, expected, stato e build/evidenza osservati |
| report JSON generato da SET-01 | numeratori/denominatori, stati e macroaree calcolati dai registri, senza modifiche manuali dei totali |
| GitHub API con filtro ramo/milestone | PR/issue effettive e stato CI/merge reale; PR di manutenzione e PR di 1.1 non contaminate |

Per 1.0 mantenere l'adapter esistente e conservare il riferimento tag v1.0.0 immutabile; verificare il ramo release/1.0.x per il lavoro patch. Per 1.1, risolvere una volta il commit develop/1.1.x e leggere **tutti** i registri da quel commit, non più ref variabili in sequenza. Non leggere documenti della PR #2309 come dati già integrati sul ramo. La PR è documentazione candidata; prima dell'integrazione mostrare «piano in revisione» tramite link alla PR solo se verificata.

Proposta per layout dei dati generati: conservare `data/snapshot.json`, `data/requirements.json`, `data/history.json` come superficie legacy di 1.0; aggiungere manifest `data/releases.json` e dataset 1.1 sotto `data/releases/1.1.0/` con snapshot, requisiti, work plan, test catalog e history. Schemi di output espliciti, versione schema, release, source ref/commit, generatedAt, denominatori, stato fase, link e lista issues/PR. Evitare duplicazione della sorgente e conservare l'invariante snapshot/registri dello stesso commit.

## 4. Calcoli riproducibili

- Per la 1.0.0 preservare il risultato storico. Le patch non cambiano retroattivamente v1.0.0 o il suo denominatore.
- Per 1.1: 69 P0 nel piano approvato, 2 P1 separati, 41 nuove righe Credentials e 30 da riconciliare. Conteggi generati dalla matrice, non costanti cablate nella UI: modifiche ai requisiti solo se formalmente approvate. Una riga non riconciliata non è «mancante» né «implementata» automaticamente.
- Esporre `riconciliati / in_scope`, `implementati / in_scope`, `accettati integralmente / in_scope`, parziali, non eseguiti e falliti. Mostrare i conteggi distinti e, quando denominatore definito, percentuali esplicitamente di requisito; distinguere stime o minima evidenza da progressione ufficiale. Una riga con più criteri è implementata soltanto se tutti in scope verificati. Non attribuire progresso a un PR merge documentale.
- Per la pianificazione 1.1 approvata, ma non avviata, mostrare requisiti pianificati e stato «Non iniziato»/«Da riconciliare», senza inferire conteggi ufficiali di sviluppo. Dopo approvazione e riconciliazione usare un modello riproducibile di evidenze comparabile con 1.0, con algoritmo e pesatura documentati prima del primo runtime. Progressione di test distinto dalla percentuale di accettazioni.
- Stato unità PR esclusivamente dal piano e metadati reali. Se PR non ancora creata, pianificata; se aperta/draft, stato corrispondente; se integrata, merge verificato su ramo 1.1. Collaudi restano separati. Ordinamento di lavoro: hai requisiti e dipendenze soddisfatte? Solo allora candidare il lotto.
- Stato informazioni infrastrutturali distinto dall'accettazione software: non introdurre blocchi dovuti unicamente a configurazioni del sito di test non inerenti ai requisiti approvati.

## 5. Aggiornamento, affidabilità e controlli

- Riutilizzare workflow refresh schedulato ogni 30 minuti e dispatch, preservando flusso legacy. Estendere notify del repo software ai push dei rami rilevanti, indicando branch e SHA. Il refresh risolve il commit autorizzato per quel ref; non crede ciecamente a payload.
- Valida schema, ID univoci, riferimenti PR/scenario, scope, stati e coerenza conteggi; in 1.1 nessun link deve puntare a registri 1.0.0 quando il risultato è 1.1. Validare al momento della lettura anche freshness e commit unico. Aggiornare ogni dataset soltanto dopo esito positivo (scrittura atomica).
- Se manca una fonte 1.1, mantenere il precedente dataset valido e rendere visibile il problema **della sola release 1.1**, con ultimo aggiornamento e dettagli del blocco. Non sovrascrivere la 1.0 e non simulare 0/0 o 100%. Se un job fallisce lo stato delle fonti non viene mascherato.
- I test del dashboard corrente (es. `scripts/test_sync.py`, `scripts/test_manual_acceptance.py`) rimangono; aggiungere prove dei due adapter, selettore e filtre, fonte esatta, letture incoerenti, unità PR senza numero, stati non riconciliati e P1 escluso. Verificare che un aggiornamento 1.1 non muti il dataset della 1.0.0. Nessuna dipendenza dal rilascio pubblico 1.1.
- La dashboard funzionale rimane leggibile senza il contesto di questo piano. Il progetto SET-02 termina solo con deploy verificato sulla dashboard esistente e riscontro di entrambe le versioni e dei collegamenti ai registri, non con una bozza statica.

## 6. Criteri di accettazione di SET-02

| ID | Prova | Risultato atteso |
|---|---|---|
| DASH-01 | Aprire dashboard 1.0.x preesistente dopo aggiornamento | Stessi dati e storico 1.0.0, 234/234 accettati, link ai verbali; patch assente non è errore. |
| DASH-02 | Selezionare 1.1.x prima dello sviluppo runtime | Mostra piano, requisiti, collaudi e stati da riconciliare/non eseguiti; nessun 100% ereditato. |
| DASH-03 | Aprire unità PR, filtro requisito, scenario | ID, dipendenze, PR reale se presente, commit/evidenza e fonti coerenti; nessuna PR fittizia. |
| DASH-04 | Dataset 1.1 non valido o indisponibile nel test del collector | Ultimo dato valido e avviso specifico, 1.0 non alterata; nessun esito inventato. |
| DASH-05 | Aggiornamento di matrice e reale merge/verbale simulato in fixture | Contatori variano solo secondo registri e non confondono sviluppo con collaudo. |
| DASH-06 | Aggiornamento indipendente della manutenzione 1.0.x | Evidenze/PR patch separate dal tag storico e da sviluppo 1.1; niente regressione nell'accesso alla dashboard. |

Queste prove sono parte del lotto SET-02: non sono accettazioni funzionali duplicative del componente e non aumentano la percentuale 1.0.0.
