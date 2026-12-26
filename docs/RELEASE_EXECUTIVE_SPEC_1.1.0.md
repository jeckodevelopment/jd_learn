# JD Learn 1.1.0 — Specifica esecutiva delle evoluzioni

**Stato:** proposta da validare prima dell'avvio; nessuna implementazione autorizzata ora. 26/12/2026.  
**Fonti vincolanti:** [specifica funzionale 1.5](specifications/Specifica_funzionale_LMS_Joomla_1.0.md), [mappatura rinvii](RELEASE_SCOPE_MATRIX.md), [criteri Credentials](specifications/JD_LEARN_CREDENTIALS_FUNCTIONAL_SPEC.md), [piano 1.1](RELEASE_PLAN_1.1.0.md), [matrice](REQUIREMENTS_STATUS_1.1.0.csv), [piano PR](RELEASE_PR_PLAN_1.1.0.md) e [catalogo collaudi](RELEASE_TEST_CATALOG_1.1.0.csv).  
**Baseline tecnica osservata:** tag v1.0.0, commit `6025a78c763ec6bde3272613c94006ef8ed9e7d6`.

Il presente documento concretizza i soli delta selezionati per 1.1, senza riscrivere gli ID già approvati né retroattivamente modificare la 1.0.0. Per ciascun lotto sono indicati comportamento, scelte di progetto, componenti riusabili e ordine. I nomi di servizi nuovi sono indicativi; prima di una PR runtime verificarne la corrispondenza con i contratti effettivi. Le scelte di dettaglio qui proposte diventano vincolanti soltanto dopo l'approvazione del piano; se un criterio già approvato ha formulazione diversa prevale quello, e l'eventuale ambiguità è registrata e risolta prima di scrivere codice. Nessun campo o schermo nuovo se non serve al caso utente.

## 0. Invarianti applicative

- Il componente resta `com_jlms`, stesso pacchetto Joomla. Si riusano utenti, ACL, lingue, form, log azioni, Mail Templates, Scheduler, risorse protette e convenzioni MVC/DI esistenti. Autenticazione ed eventuale SSO appartengono a Joomla. Vendite, abbonamenti e gruppi commerciali sono esterni.
- Default semplice: corso con edizione predefinita e normale flusso di iscrizione, PDF esistenti se abilitati, Credentials disabilitabile. Nessuna nuova configurazione obbligatoria sul percorso ordinario. Azioni avanzate elegibili e visibili nello specifico contesto/ACL, con anteprima/conferma proporzionate all'impatto.
- Dati storici immutabili: correzioni, sostituzioni e nuova frequenza sono eventi distinti, versionati e verificabili. Le operazioni multiple usano gli stessi servizi/policy delle singole azioni; risultati e stato non derivano da conteggi o argomenti forniti dal browser.
- Nessun nuovo tipo di quiz, compiti, rubriche, tutor frontend, API headless o gestione commerciale nella 1.1. Nessuna dipendenza esterna obbligatoria per il prodotto.

## A. Iscrizioni, import, roster ed edizioni (ENR-01–04)

**Flusso ordinario invariato:** l'amministratore pubblica un corso, l'utente con accesso avvia/richiede l'iscrizione o viene assegnato manualmente. L'edizione predefinita viene gestita dal sistema come ora. Nessuna obbligatorietà di scegliere una coorte.

### ENR-01 — anteprima import

- Accesso dall'area amministrativa degli iscritti, mediante azione separata «Importa iscrizioni», solo con il permesso di gestire il corso oggetto dell'operazione. Per import multicorso autorizzato usare lo stesso strumento con verifica per singola riga; non attribuire permessi da semplice accesso alla vista.
- Formato da DAT-06: CSV UTF-8; delimitatore dichiarato virgola o punto e virgola; intestazioni canoniche `user_id,course_id,course_version_id,edition,starts_at,ends_at`. Obbligatori i primi due; versione vuota = pubblicata corrente; edizione vuota = predefinita corrente; date ISO 8601 con offset o vuote. Limite di riferimento DAT-04: 10 MiB/10.000 righe, rispettando i limiti PHP effettivi e mostrando un errore chiaro. Nessuna password, elenco gruppi, nuova identità, punteggio o attestato importabile.
- Il risultato anteprima mostra numeri e scarti per riga: campi non validi, utente/corso/versione/edizione inesistenti o incoerenti, duplicato file/già iscritto, accesso non autorizzato, indisponibilità o capienza. L'eventuale preassegnazione didattica senza livello Joomla resta un'azione esplicita, distinta dall'ammissione: non concede fruizione, non invia conferma impropria. Mai scrivere iscrizioni durante simulazione.
- L'anteprima associa l'operatore, i target risolti e le revisioni/versioni/date; il server verifica nuovamente tutti gli elementi alla conferma. Se qualcosa cambia, esito di riga tracciato e riesame esplicito, non aggiornamento silenzioso.
- Riuso osservato: `ManualEnrollmentService` (editor/apply, preassignment), `EnrollmentRosterService`, `#__jlms_editions`, `#__jlms_enrollments`; conservare le regole del servizio applicativo, estendendo il contratto solo per gli espliciti target edizioni/versioni. Nessun inserimento parallelo diretto dal controller.

### ENR-02 — conferma, esecuzione e ricevuta

- Solo dopo conferma esplicita, elaborare le righe idonee in modo ripetibile, usando il medesimo servizio di ammissione; risultato di ogni riga indipendente. Nessun aggiornamento implicito di iscrizioni esistenti. Duplicato = «già presente»; nuova richiesta di azione non deve moltiplicare righe/risultati/mail.
- Invio email **disattivato per import finché non scelto dall'operatore**; nessuna modifica alle notifiche dell'iscrizione ordinaria. Fallimento posta separato dall'esito didattico.
- L'esecuzione massiva riusa il meccanismo persistente `#__jlms_jobs`, progressi e `#__jlms_outbox` quando necessario; file e risultati sono protetti, temporanei, con scadenza secondo retention configurata. Vista nativa con stato, conteggi, dettaglio scarti, scaricamento report e ripresa controllata; nessun processo indefinito in richiesta HTTP ordinaria.
- Al retry riesaminare stato del target, revisione e permessi; non duplicare le operazioni già confermate. L'errore di una riga non annulla il successo delle altre.

### ENR-03 — selezione multipla e stati

- Nel roster esistente mantenere le azioni singole; introdurre selezione multipla e azioni **sospendi/riattiva**, più cancellazione/rifiuto solo se la corrispondente transizione singola già lo consente. Non introdurre cancellazione definitiva massiva né reset massivo generico.
- Anteprima sintetica numerica, righe incompatibili escluse con motivo, conferma una volta; applicazione per iscrizione con motivazione e ricevuta. I filtri identificano l'elenco, non autorizzano azioni su utenti fuori ambito.
- Conservare lo stato di completamento distinto dall'accesso; rispettare le regole di annullamento tentativi attive e la cronologia. `EnrollmentStateService` e `EnrollmentApprovalService` sono riferimenti osservati; utilizzare `#__jlms_enrollment_state_changes` e log nativo già disponibili, evitando meccanismi duplicati.

### ENR-04 — edizioni e proroghe

- Edizione è un'istanza del corso/versione esistente, non una nuova copia di contenuti/versione. Codice univoco nel corso, titolo, date facoltative, capienza facoltativa, stato e revisione. Schema già presente: `#__jlms_editions` (id, course_id, course_version_id, code, starts_at/ends_at, status, capacity, revision). `#__jlms_enrollments` conserva edition_id e unicità subject_key/edition_id. Non introdurre un'altra tabella di coorte soltanto per 1.1.
- Vista amministrativa separata, accessibile dal corso solo quando serve: Crea edizione, Modifica calendario/capienza secondo regole già definite, Chiudi nuove ammissioni, Elenco iscritti. Default preesistente continua a funzionare. Vietare cambio retroattivo della versione didattica per edizione con iscritti; non cambiare proprietà di altre edizioni.
- Proroga individuale esplicita, motivata, con prima/dopo/tracciamento; intervallo effettivo non supera eventuali superiori vincoli corso/edizione e diritti Joomla. Per le date riusare validazione e strumenti di `CourseSchedule`, fuso coerente con `CALENDAR.md`. Rinnovo del diritto conserva i progressi; nuova edizione crea frequenza distinta, storico e attestati precedenti rimangono.
- Quando l'operatore non necessita di edizioni avanzate, nessuna scheda obbligatoria o selezione manuale si inserisce tra corso, pubblicazione e iscrizione.

## B. Reportistica (REP-01–04)

### REP-01 — semantica dei dati

- Fonte primaria: iscrizioni del perimetro ACL, versioni, edizioni, eventi e completamento consolidato. Riutilizzare le query e i confini di `EnrollmentRosterService` e `DashboardService`, non l'output cliente. Non confondere dashboard didattica con dashboard GitHub di sviluppo.
- KPI in REP-04: iscrizione attivata, avviata se primo evento persistito, completata se requisiti soddisfatti, attiva se evento nel periodo; sospesi/scaduti separati. Tasso = completati alla data di osservazione / iscrizioni della coorte attivate e non annullate. Con zero denominatore mostrare «—», non 0% implicito. Contare iscrizioni, non persone uniche: se si mostra un numero di discenti distinti, etichettarlo separatamente. Non sommare versioni/edizioni due volte.
- Periodo filtro esplicito, default complessivo sul perimetro autorizzato, data osservazione dichiarata; coorte = edizione/versione o insieme di iscrizioni attivate nel periodo coerentemente dichiarato. Eventi prima/dopo scadenza valutati dalla regola vigente. Nessuna «ora di frequenza» derivata dall'apertura pagina o da durata dichiarata corso.

### REP-02 — dashboard e dettaglio

- Il responsabile entra in «Report» dal menu JD Learn, distinto dalla dashboard di navigazione. Vista utile subito: KPI totali autorizzati, elenco corsi/edizioni e avanzamento, filtri opzionali corso, versione, edizione, docente e periodo. Filtri combinabili, paginazione coerente, dati vuoti chiaramente indicati.
- Dettaglio corso/edizione e studente: stato effettivo registrato, avanzamento, primi/ultimi eventi, risultati quiz consentiti, attestati disponibili. Il docente/operatore vede solo corsi assegnati e permessi correnti. Nessuna chiave di correzione, risposta privata o email non necessaria.
- Riutilizzare modelli Joomla/lista nativi e servizi di interrogazione; calcoli server-side ed esportazione condividono esattamente il set di righe filtrato/autorizzato. Testare tabelle e indici già presenti prima di aggiungere migrazioni.

### REP-03 — export

- Un'azione «Esporta CSV» riprende lo scope dei filtri, presenta colonne e quantità stimata; conferma proporzionata all'estrazione. Colonne LIFE-06: identificativi, nome utente se permesso, corso/versione/edizione, stato iscrizione e apprendimento, percentuale, prima/ultima attività, completamento, conteggio attestati. Delimitatore dichiarato, UTF-8, date/fuso documentati. Dati non necessari esclusi.
- Produzione/servizio riusabile con lo stesso query contract; se il volume richiede un job, file protetto con scadenza e download ACL, audit; nessuna esportazione personale privacy sostituita. Neutralizzazione dei contenuti interpretati come formule nei fogli elettronici.
- Report e CSV devono coincidere in righe, stato, filtri e data di osservazione; se dati cambiano durante un'estrazione, rendere chiaro il suo istante/dataset, non promettere coerenza di due snapshot diversi.

### REP-04 — credenziali

- Dopo PDF-02 e CRE-16: integrare conteggi/stati distinti di PDF e Open Badges; non equiparare possesso credenziale e completamento didattico, non esporre materiale riservato. Report utilizzabile anche dove Credentials è disabilitato e badge assenti.

## C. Attestati PDF (PDF-01/02)

- Riferimenti osservati: `CertificateIssuer`, `CertificateService`, `CertificateController`, `CertificatesModel`, `MycertificatesModel`, `#__jlms_certificates` e `#__jlms_certificate_documents`. Lo schema contiene già current_document_id, document_no, replaces_document_id, serial, verification_hash, verify_enabled, snapshot della persona/modello, status, revoked_at/reason e `#__jlms_certificate_audit`; riconciliare il comportamento prima di introdurre nuove tabelle/colonne.
- **PDF-01:** verifica pubblica *disabilitata di default*, abilitabile per politica/modello secondo il perimetro approvato. Quando prevista al rilascio, generare codice stabile opaco e QR che indirizza al verificatore Joomla. Un PDF storico resta byte per byte invariato: non rigenerarlo per aggiungere QR; un'eventuale abilitazione del link su documento pregresso deve essere una scelta esplicita e tracciata, non automatica. Mostrare informazioni minime (emittente, titolo, data e stato, identificativo) e dati del destinatario soltanto secondo visibilità autorizzata, senza elenchi nominativi pubblici. Codice mancante o verifica disabilitata non rende disponibile un documento. Il PDF resta accessibile come previsto dal download autenticato; nessuna autorizzazione implicita dal link pubblico.
- **PDF-02:** revoca è comando esplicito autorizzato, motivo, anteprima, conferma e audit; dopo revoca non presentare o scaricare il documento come valido. Sostituzione emette nuovo documento e codice con collegamento al precedente; il precedente non viene riscritto e il verificatore ne mostra lo stato coerente. Conservare modello e identità congelati, utilizzare le esistenti funzioni di recupero tecnico del file come operazioni distinte dalla correzione dei dati. Non cancellare precedenti PDF dallo storico senza politica prevista.
- Credenziale digitale e attestato PDF sono due oggetti indipendenti; abilitazione/scadenza/revoca del badge non muta automaticamente lo stato del PDF né il completamento.

## D. Valutazione, rettifica e rivalutazione (QUI-01–03)

- **QUI-01:** riconciliare a livello criterio QUI-01–08, SCR-09–11, EDGE-06/07, DAT-03 con la stabile. Il quiz a scelta singola, multipla, vero/falso, timer, feedback e tentativi esiste: non riprogettarlo. Solo residui dimostrati diventano codice; criteri già provati nella baseline restano regressioni. Nessuna domanda aperta, rubrica, compito o proctoring.
- **QUI-02:** dalla vista di gestione discente/risultato, azione distinta di rettifica o reset dell'attività/iscrizione selezionata, con permesso specifico di ambito, motivo obbligatorio, prima/dopo, impatto e conferma. Non cancellare prova, snapshot o punteggio precedente: registrare evento/revisione, aggiornare solo la proiezione corrente prevista. Se un tentativo è in corso, non alterarlo in silenzio: usare i flussi di annullamento/gestione tempo esistenti ove applicabili. Non resettare automaticamente una frequenza al ripristino dell'accesso.
- **QUI-03:** rivalutare tentativi conclusi mediante regola corretta esplicitamente selezionata, sulle risposte già persistite, mantenendo snapshot e versione precedenti. Dati osservati: `#__jlms_assessment_revisions` (attempt_id, revision_no, job_id, reason, regole, esiti precedenti/nuovi), `#__jlms_anomalies`, `#__jlms_jobs`; servizi `QuizReviewService`, `QuizAttemptService`, `QuizSnapshotService`, `LearningService`. Riusare revisioni e job esistenti; estendere solo ciò che manca. Per rivalutazioni multiple, job e rapporto con esiti per tentativo; nessuna applicazione a utenti fuori filtro.
- Valutare impatto sul completamento e su documenti/credenziali già emessi **prima** di applicare. Per risultato che non soddisfa più l'idoneità, generare anomalia da rivedere dal responsabile (EDGE-10); lasciare la credenziale nello stato precedente sino a revoca esplicita autorizzata. Se la rettifica riconosce un completamento prima assente, seguire il normale evento di completamento e le politiche di emissione configurate; niente emissione duplicata.

## E. Credentials (CRE-01–21)

La progettazione è già dettagliata e vincolante in [specifica](specifications/JD_LEARN_CREDENTIALS_FUNCTIONAL_SPEC.md), [progettazione tecnica](specifications/JD_LEARN_CREDENTIALS_TECHNICAL_DESIGN.md), [addendum](CREDENTIALS_DECISIONS_T008_T015.md) e [piano PR](CREDENTIALS_IMPLEMENTATION_PLAN.md). Non replicarla con un design alternativo. C0–C4 entrano nella 1.1; C5/CRE-091 restano esclusi.

Ordine: C0 contratti core e PoC conforme; C1 schema/issuer/modelli/idoneità e job/firma; C2 risorse pubbliche, verifica e lifecycle; C3 UX discente, condivisione e notifiche; C4 collaudo e hardening. Il completamento del percorso deve essere affidabile e consolidato sulla versione effettivamente assegnata; `PathwayProgress` e `PathwayService` sono punti di ricognizione esistenti. Regole secondo T-001–015, niente badge per competenze avanzate aggiunto implicitamente, niente canale centralizzato obbligatorio e nessuna dichiarazione commerciale di certificazione senza certificazione reale.

## F. Comunicazioni operative (NOT-01, P1)

- Default inattività disabilitato; abilitazione e soglia/frequenza configurabili per policy/corso, destinatari iscritti attivi non completati, secondo vincoli formativi correnti. Nel caso mai avviato usare data iscrizione attivata; altrimenti ultimo evento didattico persistito. Quando riprende l'attività si apre un nuovo ciclo, non inviare nuovamente lo stesso promemoria nella stessa finestra. Disattivazione effettiva delle future emissioni.
- Riutilizzare `CourseExpiryReminderService`, `CourseCommunicationService`, Mail Templates, outbox, coda e Scheduler già esistenti; estendere i filtri alla coorte/edizione autorizzata e preview destinatari. Nessuna newsletter, profilazione o sostituzione del canale operativo. Non alterare gli avvisi di scadenza e le comunicazioni del corso nella 1.0.

## G. Qualità e preparazione delle PR

- **SET-01–03** sono il primo blocco di sviluppo quando autorizzato; non partire da CRE-01 o ENR-01 prima del gate di avvio in [strategia release](RELEASE_ENGINEERING_1.1.0.md). Per le decisioni della dashboard leggere [specifica multirelease](RELEASE_DASHBOARD_DESIGN_1.1.0.md).
- Per ogni PR: leggere fonte e riga di matrice; delimitare prima il passaggio già presente nella 1.0.0 e comportamento nuovo; descrivere i servizi/schermi interessati, le migrazioni eventuali, l'effetto sul percorso base; implementare solo quel delta. I test associati nel catalogo sono l'obiettivo della PR, non vanno eseguiti tutti ad ogni merge. Aggiornare guide e riferimento evidenze. Se l'analisi dimostra che un requisito già funziona, mantenere il suo ID e registrare il riscontro invece di scrivere codice inutile.
- Usare il catalogo 1.1 per collaudo reale su istanza Joomla di test; regressioni mirate al flusso toccato e profilo di release finale completo secondo la policy. Nessuna prova infrastrutturale senza reale motivazione tecnica trasformata in blocco dell'accettazione software.
- Nessuna PR runtime avviata o percentuale dichiarata con questo documento. Tutte le decisioni nuove (se introdotte dopo l'approvazione) passano per modifiche esplicite a specifiche/matrice/PR plan, non deviazioni estemporanee.
