# JD Learn 1.1.0 — Piano di prodotto e sviluppo

**Stato:** piano approvato dal titolare il 26 dicembre 2026; sviluppo non autorizzato  
**Baseline:** [JD Learn v1.0.0](https://github.com/jeckodevelopment/jd_learn/releases/tag/v1.0.0), commit `6025a78c763ec6bde3272613c94006ef8ed9e7d6`.  
**Obiettivo:** gestione, valutazione e riconoscimento della formazione. Rendere JD Learn più utile a chi gestisce molti discenti senza trasformarlo in un prodotto commerciale, un sistema di autenticazione alternativo o una piattaforma didattica completamente diversa.

## 1. Decisioni e fonti vincolanti

La 1.0.0 è conclusa: 234/234 requisiti di prodotto accettati e pubblicazione stabile. Non riaprire la campagna di accettazione 1.0.0, né riscriverne requisiti, verbali, misure o dashboard. Le eventuali correzioni della stabile appartengono alla manutenzione 1.0.x, con tracciabilità e rilascio propri. Nessun aggiornamento del tag, del pacchetto o del feed con questa proposta.

- [Specifica funzionale 1.5](specifications/Specifica_funzionale_LMS_Joomla_1.0.md), in particolare §20.
- [Perimetro approvato 1.0.0](RELEASE_SCOPE.md) e [mappatura dei rinvii](RELEASE_SCOPE_MATRIX.md).
- [Registro canonico](REQUIREMENTS_STATUS.csv): nel commit di baseline, 269 righe, di cui 194 1.0.0, 40 miste e 35 fase 2. Sono classificazioni di perimetro, **non** 75 funzionalità mancanti: una parte dei comportamenti è già disponibile e alcuni criteri si sovrappongono a CERT/MAIL e agli scenari core già accettati.
- [Specifiche Credentials](specifications/JD_LEARN_CREDENTIALS_FUNCTIONAL_SPEC.md), [progettazione](specifications/JD_LEARN_CREDENTIALS_TECHNICAL_DESIGN.md), [decisioni T-008–015](CREDENTIALS_DECISIONS_T008_T015.md) e [piano CRE-01–24](CREDENTIALS_IMPLEMENTATION_PLAN.md): restano invariati. C0–C4 sono il perimetro approvato per 1.1.0, C5 rimane evolutiva.
- [Roadmap Headless](HEADLESS_API_RELEASE3_ROADMAP.md): proposta da anticipare alla pianificazione 1.2, non alla 1.1.
- Autenticazione, MFA, SSO, utenti, gruppi e livelli di accesso restano nativi Joomla. Eventuali estensioni SSO agiscono in Joomla; JD Learn non realizza un proprio SSO. Iscrivere un discente non assegna gruppi Joomla, non vende corsi e non rinnova abbonamenti.

### Principio di prodotto: semplicità del percorso ordinario (decisione del 26/12)

Chi utilizza JD Learn per esigenze basilari **non deve essere obbligato a conoscere o configurare le funzioni avanzate**. L'operatività quotidiana deve essere fluida, intuitiva e con pochi passaggi, preservando la semplicità raggiunta nella 1.0.0. I casi speciali possono richiedere procedure più articolate, proporzionate all'operazione realmente richiesta.

- Configurazioni predefinite sensate, continuità con i normali form, toolbar e flussi Joomla. Nuovi campi opzionali e controlli avanzati non devono sovraccaricare le viste principali: emergono nel contesto appropriato, quando abilitati o necessari.
- Un corso ordinario continua a usare l'edizione predefinita senza obbligare l'autore a crearne o sceglierne una manualmente; l'operatore sceglie una nuova edizione solo se ne ha effettivamente bisogno. Iscrizione singola e automatica restano rapide; import, operazioni massive e proroghe hanno flussi separati.
- Un corso senza badge o verifica pubblica degli attestati non richiede la configurazione di emittenti, credenziali o regole aggiuntive. Una volta configurata una regola automatica, il docente e il discente non devono compiere ulteriori passaggi per il rilascio.
- Report con una vista utile immediatamente; filtri e dettaglio avanzati a richiesta, senza configurazioni preliminari obbligatorie. Rettifiche, reset e revoche restano azioni specialistiche accessibili ai soli operatori autorizzati, con anteprima e conferma quando necessarie.
- Evitare passaggi duplicati, moduli obbligatori fittizi, wizard o conferme di routine senza una reale necessità. I controlli di integrità, riservatezza e sicurezza restano validi anche sui flussi semplici; la complessità tecnica resta nel servizio, non a carico dell'utente.
- Per ogni evoluzione verificare entrambi i percorsi: uso ordinario con opzioni avanzate disattivate/default (nessun nuovo passaggio non necessario) e uso avanzato esplicitamente selezionato. Rilevare eventuali frizioni reali durante il collaudo, non inventare scenari normalmente irrilevanti.

## 2. Perimetro approvato

P0 = risultato necessario per il rilascio 1.1.0; P1 = utile, sviluppabile nello stesso rilascio quando esiste un delta concreto e senza ritardare il nucleo. Le priorità e il perimetro sono approvati ai fini della pianificazione; non equivalgono a implementazione o accettazione del software. Tutti gli ID sottostanti rimandano ai criteri originali da riconciliare.

| Lotto | Priorità | Funzionalità concreta e risultato utente | Riferimenti preesistenti |
|---|---|---|---|
| A — Gestione iscrizioni | P0 | Import CSV di utenti Joomla esistenti, simulazione con righe accettate/scartate, conferma delle operazioni e delle email, esecuzione ripetibile, report scaricabile. Operazioni massive autorizzate selezionate sui roster (non azioni distruttive indiscriminate), edizioni e proroghe tracciate. | ISC-01/02/03/05, LIFE-04/05, DAT-04/06, SCR-14/15, CAT-02 |
| B — Report e analisi | P0 | Dashboard reale per responsabili e docenti autorizzati: iscritti, avviati, completati, attivi, esiti quiz, attestati e badge, filtri per corso/versione/edizione, docente e periodo. Dettaglio del discente e export CSV coerente con filtri e autorizzazioni; KPI definiti e denominatori documentati. | REP-01–05, LIFE-06, SCR-14, ACL-DET-04 |
| C — Attestati PDF | P0 | Completare il ciclo di vita, rispetto al PDF essenziale già disponibile: verifica pubblica opzionale con identificativo e QR, revoca motivata, sostituzione collegata, stato e storico. Privacy conservativa e nessuna esposizione nominativa automatica. Modelli esistenti riusati. | ATT-01–05, SCR-12, DAT-05, CERT-01–08 (regressioni) |
| D — Valutazione e rettifica | P0 limitato | Riconciliare e completare i residui effettivi dei quiz oggettivi già sviluppati; rettificare/reset e rivalutare risultati con autorizzazione, anteprima, audit e conservazione dello storico. Se un attestato emesso è interessato, segnalarlo per decisione esplicita, senza revoca automatica (EDGE-10). Nessun nuovo tipo di domanda nella 1.1. | QUI-01–08, SCR-09–11/15, PRO-07, LIFE-08, EDGE-06/07/10, DAT-03 |
| E — JD Learn Credentials | P0 | Open Badges 3.0 secondo le specifiche approvate: emittenti multipli autonomi, modelli versionati, più badge per corso e percorso, emissione automatica/manuale prevista, verifica e ciclo di vita, area I miei badge, condivisione LinkedIn, esportazione e notifiche. | CRE-01–21, CRE-* e AC-CRE-* esistenti, T-001–015; C0–C4 |
| F — Comunicazioni formative | P1 | Promemoria di inattività configurabili e comunicazioni operative mirate a iscritti/edizioni/coorti. Riutilizzare Mail Templates, outbox e Scheduler Joomla: non duplicare le notifiche e il promemoria di scadenza già presenti. Distinguere servizio da marketing. | NOT-03, LIFE-07, DAT-07, MAIL-01–11 |

Non attribuire nuovo sviluppo alle funzioni consolidate già disponibili: flussi standard richiesta/approvazione/rifiuto, sospensione/riattivazione, finestre dei corsi, roster filtrato, quiz oggettivi con timer, esercitazioni, annullamento tentativo e tempo aggiuntivo, PDF autenticati, email operative e avviso scadenza. Riferimenti di baseline: [roster](ENROLLMENT_ROSTER.md), [stato iscrizioni](ENROLLMENT_STATE.md), [calendario](CALENDAR.md), [quiz](QUIZ_RUNTIME.md), [attestati](CERTIFICATES_1.0.0.md), [template email](MAIL_TEMPLATES_1.0.0_APPROVED.md). Le funzionalità storicamente segnate come differite devono essere verificate nel codice della stabile prima di stimare il lavoro.

Per la prima versione dei report, usare le edizioni e le iscrizioni già esistenti per le coorti. Non creare un secondo sistema di gruppi/ruoli né un sistema multi-tenant; la gestione di classi e gruppi didattici dedicati resta da specificare per 1.2. Non presentare una durata nominale o il tempo di connessione come frequenza certificata; eventuale stima di tempo attivo solo con regole REP-05 collaudate. Nel caso di criteri misti utilizzare il solo delta approvato, non duplicare i criteri 1.0.0.

## 3. Ordine operativo e dipendenze

| Fase | Incrementi da pianificare | Condizione di uscita |
|---|---|---|
| 1 — Riconciliazione iniziale | Inventario dei delta di A–D/F; registro separato 1.1 con ID sorgente, criterio, stato iniziale, test manuale e dipendenze. Avvio C0 (CRE-01/02) secondo il piano approvato. | Nessun doppione con la baseline; piano dei lotti A–D/F stimato; C0 verificata con strumenti indipendenti secondo le specifiche Credentials. |
| 2 — Gestione e risultati | Prima A (import con anteprima, batch/edizioni); D (rettifiche e risultati consolidati); B iniziale (KPI e report/export). C1 può procedere quando le regole di completamento corso/percorso sono affidabili. | Operatore importa una classe di utenti esistenti e ne gestisce l'iscrizione senza alterare dati estranei; risultati storici e filtri coerenti. |
| 3 — Credenziali e attestati | C (ciclo PDF, verifica e QR); C1 (CRE-03–09), C2 (CRE-10–15), C3 (CRE-16–19) invariati. Coordinare UX, permessi, notifica e privacy, mantenendo PDF e badge oggetti distinti. | Studente completa corso/percorso e ottiene le credenziali previste, download e verifica funzionanti; revoca/scadenza e sostituzione tracciate. |
| 4 — Consolidamento operativo | B completo (risultati/attestati/credenziali), F se prioritario, test di ruoli, documentazione IT/EN. C4 (CRE-20/21). | Report leggibile e riproducibile, esportazione limitata, nessuna duplicazione di comunicazioni, pacchetto installabile e aggiornamento conservativo. |
| 5 — Accettazione 1.1.0 | Collaudi nativi per i soli nuovi/residui criteri, regressioni mirate sui flussi esistenti toccati, compatibilità e gate di release previsti. | Nessun requisito 1.1 obbligatorio incompleto, evidenze e matrice coerenti, pacchetto/verifica aggiornamento e autorizzazione al rilascio. |

I 21 incrementi del piano Credentials non vengono rinumerati, riscritti o stimati come lavoro già fatto. I lotti A–D/F saranno articolati in PR piccole **dopo** la riconciliazione, evitando di aprire decine di issue o fissare date senza conoscere il delta. Utilizzare dipendenze e milestone, non una mega-PR; se F rischia di allungare il rilascio, resta backlog separato.

## 4. Scenari di accettazione principali

1. **Segreteria:** simulare un CSV con iscrizioni valide, duplicate e non ammissibili. Confermare, ripetere l'import e ottenere un unico esito per iscrizione. Nessun nuovo account/gruppo Joomla, nessun accesso fuori piano.
2. **Responsabile formazione:** filtrare una coorte e il periodo; confrontare conteggi, denominatori, avanzamento e CSV con i dati noti. Un docente vede solo il proprio ambito.
3. **Docente/operatore autorizzato:** rettificare un risultato, verificare anteprima, storico e segnalazione delle credenziali eventualmente impattate. Nessuna revoca automatica. Conservare il risultato/esito precedente come previsto dai requisiti.
4. **Attestato PDF:** completare il corso, ottenere il documento, eseguire verifica pubblica soltanto se abilitata, sostituzione o revoca motivata mantenendo il riferimento storico. Nessun dato nominativo pubblico non autorizzato.
5. **Open Badges:** assegnare più badge a un corso e a un percorso, completare i requisiti, controllare le emissioni separate, proprietà, firma verificabile, download, stato, privacy e assenza di doppioni secondo AC-CRE. Percorso e corso non dipendono dal possesso dei badge intermedi.
6. **Notifiche:** con F incluso, controllare destinatari, frequenza, template, opt-out e assenza di duplicazioni/coerenza con le notifiche native preesistenti.
7. **Semplicità operativa:** creare e pubblicare un corso essenziale, iscriversi e fruirne, ottenere un attestato PDF se previsto, senza configurare badge, edizioni specifiche o report; confrontare i passaggi con la baseline. Verificare poi i soli flussi avanzati esplicitamente richiesti.
8. **Aggiornamento:** partire da un'installazione della stabile con iscrizioni e attestati storici; migrazioni additive, configurazioni preservate, funzioni Credentials disabilitabili senza invalidare le credenziali emesse, nessuna regressione funzionale sulle aree modificate.

Questi scenari sintetizzano il piano; il collaudo effettivo mantiene i singoli criteri delle specifiche originali. Non sostituirli con un esito CI o con la sola presenza del codice.

## 5. Perimetro successivo

- **1.2 candidata:** API/Web Services headless Joomla (prima catalogo e iscrizioni, poi aula), didattica avanzata (compiti, domande aperte, rubriche/valutazioni manuali, tutor e gruppi didattici, prerequisiti fra corsi, appunti/segnalibri, attestati di percorso, designer visuale), CRE-22–24 (wallet/interoperabilità, criteri di competenze avanzati e import). Sono aree da ordinare e stimare, non un impegno contemporaneo su tutte.
- Ulteriori provider video, quinto adapter dimostrativo, live e standard di interoperabilità solo con casi d'uso motivati. Preservare i quattro provider distribuiti.
- SSO resta integrazione Joomla: nessuna implementazione applicativa JD Learn dedicata. Vendite, abbonamenti, assegnazione gruppi commerciali, newsletter generaliste, proctoring e certificazioni regolamentate non rientrano nella 1.1.

## 6. Metodo e indicatori

- Definire **prima del codice** un registro 1.1 di requisiti/scenari, con collegamento ai criteri approvati e stato iniziale documentato: già presente, implementazione da estendere, non presente, da verificare. Non attribuire 0% a funzioni già comprovate; nessun esito nuovo senza evidenza.
- Indicatori 1.1 separati per sviluppo e accettazione Joomla, per macroarea e requisito. La dashboard storico-release 1.0.0 resta al 100% nel suo perimetro; i precedenti verbali valgono come evidenza baseline, non come prova di nuove funzionalità.
- Ogni incremento attraverso GitHub: PR in bozza, collegamento ai requisiti 1.1 e prova di comportamento concreta, CI secondo [politica](CI_POLICY.md), collaudo su vera istanza Joomla di test con dati dedicati, guide IT/EN e pacchetto verificato quando cambia il runtime. Non ripetere campagne generali della 1.0.0 senza un motivo concreto e non confondere verifiche infrastrutturali con accettazione del componente.
- La pubblicazione stabile della 1.1.0 richiederà uno specifico GO; fino a quel momento la 1.0.0 è il rilascio stabile. Niente versioni o feed modificati con la presente proposta.

## 7. Allegati operativi e avvio della release

Il piano è corredato dalla [matrice 1.1.0](REQUIREMENTS_STATUS_1.1.0.csv) (71 righe proposte, da riconciliare prima di attribuire avanzamento), dal [piano PR](RELEASE_PR_PLAN_1.1.0.md) (21 incrementi Credentials invariati + 19 unità proposte) e dalla [strategia dei rami e controlli qualità](RELEASE_ENGINEERING_1.1.0.md). La [milestone GitHub 1.1.0](https://github.com/jeckodevelopment/jd_learn/milestone/7) e i rami release/1.0.x, develop/1.1.x sono già creati sul tag stabile. Gli adeguamenti di SET-01–03 sono la condizione per avviare lo sviluppo 1.1, non ancora risultati di collaudo. Il titolare ha approvato la formalizzazione di piano, specifiche, matrice e dashboard senza autorizzare l'avvio dello sviluppo; la decisione di iniziare rimane separata.

La 1.0.x mantiene tutti i controlli di qualità e la matrice storica. La separazione è additiva: le nuove funzioni incrementano il valore di JD Learn per segreterie, docenti e discenti senza complicare il percorso ordinario. La release 1.1 non è un obbligo di completare tutte le evoluzioni storiche: conta il perimetro di valore approvato. Le funzionalità P1 restano separate dal gate P0.

## 8. Preparazione esecutiva prima dell'avvio

Nessuno sviluppo funzionale è autorizzato nel presente ciclo di pianificazione (decisione del 26/12). La [specifica esecutiva](RELEASE_EXECUTIVE_SPEC_1.1.0.md) dettaglia i flussi, le scelte proposte e i punti di riuso nel codice/data model della stabile. Il [catalogo collaudi](RELEASE_TEST_CATALOG_1.1.0.csv) contiene 66 scenari mappati a tutti i 71 requisiti (36 originali Credentials + 30 delta), ciascuno con setup, attori, passi, esito atteso e campi per build/evidenza. La matrice contiene ora ID scenario stabili. Gli stati iniziali non costituiscono esiti. Il [piano PR machine-readable](RELEASE_PR_PLAN_1.1.0.json) contiene le 40 unità ordinate per dipendenze, aggiornabili solo attraverso le PR effettive. La [specifica dashboard multirelease](RELEASE_DASHBOARD_DESIGN_1.1.0.md) costituisce il contratto di SET-02: due viste, fonti, piani operativi, matrice, collaudi, dati e progressi distinti.
