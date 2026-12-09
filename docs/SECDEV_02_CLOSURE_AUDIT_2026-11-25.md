> **Aggiornamento 7 dicembre 2026:** il riepilogo storico sottostante fotografa la revisione iniziale del 25 novembre. Per lo stato corrente dei lotti CORE-12, CORE-14 e CORE-15 fare riferimento alla [riconciliazione implementativa candidata #1325](CORE_12_14_15_RECONCILIATION_2026-12-07.md) e al registro SECDEV-02 aggiornato; i collaudi manuali/ambientali indicati restano pendenti.

# SECDEV-02 — Audit di chiusura (25 novembre 2026)

## Decisione di accettazione

**Non chiudere ancora SECDEV-02.** Dopo le PR #1027–1028, la verifica PHP_CodeSniffer 4.0.4 con PSR12 ha **0 finding** e la CI su Joomla 6.2.0 è verde, senza plugin compat6. Questi risultati sono reali e conservati.

Il registro canonico contiene **23 servizi CORE**, **47 criteri CORE** (24 `implemented`, 23 `unverifiable`) e **4 criteri SECDEV-02 ancora `unverifiable`**. L'audit di tracciabilità dei servizi non è una certificazione dei criteri funzionali. Per aggiornare `Parziale` a `Completato` occorrono evidenze adeguate anche per gli scoperti e il collaudo manuale applicabile.

### Aggiornamento obbligatorio del target Joomla

Il **24 novembre 2026** è stata pubblicata **Joomla 6.2.1** come release di sicurezza e bugfix. Fonti: [annuncio Joomla](https://www.joomla.org/announcements/release-news/joomla-6-2-1-security-bugfix-release.html), [download e SHA ufficiale](https://downloads.joomla.org/cms/joomla6/6-2-1), [release GitHub e SHA-256](https://github.com/joomla/joomla-cms/releases/tag/6.2.1). Questa PR aggiorna la fixture CI alla patch 6.2.1, conserva il controllo `compat6` disabilitato e la verifica dell'archivio con SHA-256 ufficiale. **Il risultato è da accettare con la CI sull'HEAD definitivo**, senza assumere che il sito reale sia aggiornato.

## Aggiornamento 27 novembre 2026 — CORE-04/record_acl

La CI della PR candidata #1095 completa le prove di permesso per record e batch misti nei contesti corsi, percorsi e docenti, includendo `core.edit.own` senza `core.edit` e rollback atomico. CORE-04/record_acl passa a `implemented`; CORE-04 resta parziale per `teacher_edit`. Il ledger servizi ora riflette 2/3 criteri CORE-04 implementati e mantiene le restanti verifiche manuali separate.

## Inventario residui CORE-01–23

Fonte unica di stato: `docs/FUNCTIONAL_CRITERIA_1.0.0.json`. Per servizio, le decisioni di uso nativo e le motivazioni sono nel registro `docs/SECDEV_02_CORE_SERVICE_DECISIONS_1.0.0.json`. Le righe qui sotto servono a indirizzare le verifiche, non costituiscono una seconda matrice autoritativa.

| Servizio | Criteri implementati | Criteri da verificare | Verifica residua documentata |
|---|---:|---|---|
| CORE-01 | 1/2 | all_hierarchy | Gerarchia, lingua, permessi e riordino end-to-end |
| CORE-02 | 1/2 | auth_variants | MFA e provider esterni reali |
| CORE-03 | 1/2 | cross_context | Rimozione accessi tra tutti i contesti |
| CORE-04 | 2/3 | teacher_edit | Campi, pubblicazione e profilo docente per tutti i ruoli |
| CORE-05 | 1/2 | layout_coverage | Override di ogni vista e modulo distribuito |
| CORE-06 | 1/2 | strings | Copertura totale stringhe e messaggi |
| CORE-07 | 1/2 | menu_matrix | Combinazioni menu, filtri e fallback |
| CORE-08 | 1/2 | scope | Classi dati, export, cancellazione e conservazione su hosting |
| CORE-09 | 1/2 | tags_context | Tutti i contesti e filtri previsti |
| CORE-10 | 1/2 | teacher_scoping | ACL docente e lezione, lingua e accesso |
| CORE-11 | 1/2 | content_events | Eventi plugin e filtro HTML per ogni campo |
| CORE-12 | 1/2 | media_providers | Provider media e assenza di fuga allegati |
| CORE-13 | 1/2 | all_routes | URL diretti, breadcrumb e menu multilingua |
| CORE-14 | 1/2 | index_acl | Invalidazione indice per ACL, stato e lingua |
| CORE-15 | 1/2 | native_workflow | Transizioni e autorizzazioni per tutte le entità |
| CORE-16 | 1/2 | all_entities | Ripristini concorrenti e non mutazione assegnazioni |
| CORE-17 | 2/2 | — | Completezza eventi e politiche retention |
| CORE-18 | 1/2 | smtp | SMTP e template multilingua in ambiente |
| CORE-19 | 1/2 | idempotent_tasks | Ripetizioni, errori e notifiche duplicate |
| CORE-20 | 1/2 | native_completeness | Batch, errori e recupero input nei percorsi residui |
| CORE-21 | 1/2 | private_cache | Cache cross-account su tutti gli endpoint |
| CORE-22 | 1/2 | release_updates | Aggiornamenti e rollback su ambienti target |
| CORE-23 | 1/2 | event_contracts | Payload degli eventi e compatibilità plugin terzi |

La registrazione di `unverifiable` **non prova** che la funzione manchi; significa che manca una verifica integrale del criterio nella sua formulazione originale. Non creare artificiosamente funzionalità già coperte dal core Joomla.

## API Joomla: evidenza reale e limiti dell'inventario

La CI di PR #1028 ha verificato **351 file PHP distribuiti**, **113 simboli Joomla**, **60 chiamate statiche**, e **3 chiamate su istanze direttamente costruite**, senza problemi riscontrati, su Joomla 6.2.0 con compat6 disabilitato. Restano **10.311 siti di chiamata su oggetti bisognosi di analisi di flusso** e **98 chiamate statiche dinamiche non risolte**: questi sono siti di codice censiti, non 10.409 difetti né 10.409 API rimosse. Lo scanner lessicale, per progettazione, **non prova la compatibilità di ogni chiamata dinamica**.

La nuova verifica sulla patch 6.2.1 deve essere acquisita da un run CI successivo. Le prove di conformità PHP non sostituiscono le prove Joomla, ACL, CSRF o di esercizio dei provider terzi.

## Condizioni di chiusura verificabili

1. Verificare l'esito reale della CI Joomla **6.2.1** sulle due matrici PHP/database, pacchetto ZIP, Chromium, compat6 disabilitato, controlli Joomla API e gate PSR12.
2. Riconciliare i 23 criteri CORE ancora `unverifiable`, indicando per ognuno test, configurazioni, motivi di eventuale non pertinenza e risultato. **Non** promuoverli con una dichiarazione collettiva o per il solo PASS di un gate statico.
3. Rendere tracciabile per `SECDEV-02/criterion_01–04` ogni evidenza di soddisfacimento e test, con la distinzione fra runtime verificato e configurazione reale dell'hosting.
4. Registrare separatamente in `docs/QA_TESTBOOK.md` i collaudi manuali pertinenti su Joomla, tra cui permessi editoriali per record, MFA, privacy/retention, SMTP, Task Scheduler, Finder, multilingua e upgrade. Non dichiararli eseguiti senza risultati osservati.
5. Solo quando le prove sono complete, aggiornare lo stato nel registro JSON, il CSV canonico, le percentuali e il report finale. Fino ad allora il requisito resta **Parziale**.

## Controlli negativi

`python3 tests/secdev02-closure-readiness.py --self-test` verifica che una falsa dichiarazione `Completato`, un CORE mancante o una patch CI incoerente non siano accettati. La modalità senza argomenti espone l'inventario ma non scambia `unverifiable` per un errore di esecuzione; `--require-complete` fallisce finché esistono criteri senza prove. Questo controllo aggiuntivo è di **accettazione**, non un sostituto dei test funzionali esistenti.

## Comportamenti da testare

- Installazione e upgrade pacchetto su Joomla 6.2.1, stesso schema/ACL e nessuna perdita dati.
- Rendering corso, categoria, docente, quiz e dashboard nelle due matrici PHP/DB.
- Blocco per compat6 attivo, simboli Joomla rimossi o downgrade della patch.
- Integrità requisiti e inventario CORE; impossibilità di promuovere SECDEV-02 se i residui rimangono.
- Collaudi manuali Joomla, da registrare in un'iterazione di accettazione separata.


## Riconciliazione operativa dei 23 servizi CORE — 25 novembre 2026, lotto unico

Sono state analizzate **tutte le 23 decisioni di riuso Joomla**, confrontando matrice originale, registro dei servizi, test effettivamente presenti nel repository e limiti di accettazione. Non sono state introdotte funzionalità artificiali per abbassare il contatore. Il campo `reconciliation` del registro `docs/SECDEV_02_CORE_SERVICE_DECISIONS_1.0.0.json` è ora consultabile e verificato automaticamente da `tests/secdev02-core-ledger.py` (allineamento esatto degli ID, esistenza dei test, divieto di promozioni non motivate e fixture negative).

**Lettura della tabella:** i test elencati **esistono** e costituiscono punti di partenza per la verifica; non è attestato che coprano automaticamente il criterio in ogni ambiente o combinazione. Le righe con `ci_plus_site` richiedono anche test di accettazione Joomla; le righe `site_and_external` hanno dipendenze dalla configurazione, policy o provider. Il `code_complete_site_pending` per CORE-17 indica criteri di codice già implementati, non un collaudo completo del sito.

| Servizio | Criteri ancora senza accettazione | Test di riferimento presenti | Verifica da completare |
|---|---|---|---|
| CORE-01 | all_hierarchy | `joomla-categories.php`, `categories-http.py` | CI parziale + matrice Joomla |
| CORE-02 | auth_variants | `joomla-learning.php`, `joomla-smoke.php` | Dipendenza dal sito/provider |
| CORE-03 | cross_context | `joomla-learning.php`, `dashboard-http.py` | CI parziale + matrice Joomla |
| CORE-04 | teacher_edit | `joomla-editor-access.php`, `joomla-pathways.php`, `joomla-courses-ui.php` | CI parziale + matrice Joomla |
| CORE-05 | layout_coverage | `frontend-css-contract.py`, `frontend-dom-runtime.py` | CI parziale + matrice Joomla |
| CORE-06 | strings | `secdev02-core06-locale-integrity.py`, `secdev02-core-native-contracts.py` | CI parziale + matrice Joomla |
| CORE-07 | menu_matrix | `joomla-associations.php`, `associations-http.py` | CI parziale + matrice Joomla |
| CORE-08 | scope | `joomla-smoke.php`, `sec-p3-data-inventory.py` | Dipendenza dal sito/provider |
| CORE-09 | tags_context | `secdev02-core-native-contracts.py`, `joomla-courses-ui.php` | CI parziale + matrice Joomla |
| CORE-10 | teacher_scoping | `joomla-course-fields.php`, `joomla-courses-ui.php` | CI parziale + matrice Joomla |
| CORE-11 | content_events | `joomla-curriculum.php` | CI parziale + matrice Joomla |
| CORE-12 | media_providers | `materials-http.py`, `html5-http.py` | Dipendenza dal sito/provider |
| CORE-13 | all_routes | `categories-http.py`, `associations-http.py` | CI parziale + matrice Joomla |
| CORE-14 | index_acl | `joomla-courses-ui.php` | CI parziale + matrice Joomla |
| CORE-15 | native_workflow | `joomla-publication.php` | CI parziale + matrice Joomla |
| CORE-16 | all_entities | `joomla-programme-restore.php` | CI parziale + matrice Joomla |
| CORE-17 | Nessuno (codice) | `joomla-publication.php`, `joomla-enrollment-state.php` | Codice verificato; accettazione sito |
| CORE-18 | smtp | `joomla-roster.php`, `joomla-smoke.php` | Dipendenza dal sito/provider |
| CORE-19 | idempotent_tasks | `joomla-quiz-attempts.php` | CI parziale + matrice Joomla |
| CORE-20 | native_completeness | `joomla-courses-ui.php` | CI parziale + matrice Joomla |
| CORE-21 | private_cache | `secdev02-core21-private-dispatch.py`, `dashboard-http.py` | CI parziale + matrice Joomla |
| CORE-22 | release_updates | `install-package.php` | Dipendenza dal sito/provider |
| CORE-23 | event_contracts | `provider-contract-example.php`, `joomla-smoke.php` | Dipendenza dal sito/provider |

### Bonifiche funzionali e nuovi gate di questa riconciliazione

**CORE-06 — cataloghi IT/EN.** Riscontrata la dichiarazione duplicata `COM_JLMS_TEACHERS` nei file frontend italiani e inglesi (stesso valore ripetuto), rimossa senza cambiare la traduzione. Il test `tests/secdev02-core06-locale-integrity.py` valida tutte le **quattro coppie di cataloghi** `com_jlms.ini`/`com_jlms.sys.ini` frontend/backend in IT/EN: unicità delle chiavi, sintassi, parità fra lingue, valori non vuoti e segnaposto compatibili, con prove negative. Il criterio completo resta da verificare per i contenuti non letterali, le email personalizzate e il funzionamento dei language overrides nel sito reale.

**CORE-21 — privacy delle route.** Otto controller frontend con task sensibili (`Enrollment`, `Teacher`, `Quiz`, `Video`, `Media`, `Attachment`, `Certificate`, `Mailconsent`) impostano ora `Cache-Control: private, no-store` **prima del dispatch e anche sugli errori**. La navigazione `DisplayController` resta non memorizzabile. Il test `tests/secdev02-core21-private-dispatch.py` copre tutti questi ingressi e blocca la rimozione/il ritardo della policy con fixture negative. Restano indispensabili prove HTTP multi-utente sui flussi e sull'hosting reale, che possono aggirare o riscrivere header PHP.

### Classificazione precisa dei residui

- **Richiedono ambiente o servizi esterni:** CORE-02 (MFA/IdP), CORE-08 (privacy e retention), CORE-12 (provider e risorse), CORE-18 (SMTP), CORE-22 (upgrade/rollback host), CORE-23 (plugin terzi). La CI non può simularne l'intero funzionamento reale.
- **Richiedono ampliamento di regressioni funzionali Joomla:** CORE-01/03/04/05/06/07/09/10/11/13/14/15/16/19/20/21. Per ciascuno la tabella indica i test già eseguiti dal repository da riutilizzare; nessuna promozione per semplice presenza del file.
- **Già documentato come implementato nel registro del codice:** CORE-17 (2/2); i collaudi amministrativi esterni rimangono distinti dai criteri software.

**Risultato della riconciliazione:** 23/23 servizi mappati a evidenza e prossimo collaudo, due interventi correttivi concreti e gate negativi permanenti; la conta originale dei criteri non verificabili resta da validare dopo la CI. Nessun requisito è chiuso per convenienza amministrativa.


## Verifica dinamica dei residui CORE-06 e CORE-21 (25 novembre 2026, lotto applicativo)

Questa tranche non si limita a enumerare i criteri: aggiunge test riproducibili direttamente al candidato Joomla 6.2.1.

- **CORE-06 — lookup dei messaggi PHP.** Il test `tests/secdev02-core06-runtime-keys.py` attraversa tutti i file PHP del componente, sia backend sia frontend. Ricava i riferimenti statici `Text::_`, `Text::sprintf`, `Text::plural` e `Text::script` con chiavi `COM_JLMS_*` e verifica che ciascuna chiave esista **in entrambe le lingue** del client corrispondente. Sono presenti fixture negative per una chiave mancante da una sola traduzione. Il gate precedente verifica la parità dei cataloghi; questo verifica la **parità con il codice chiamante**. Vengono riferiti separatamente gli usi calcolati di `Text::_`, la cui verifica richiede sorgenti o scenari dinamici diversi.
- **CORE-21 — HTTP Joomla reale.** Il test `tests/dashboard-http.py` estende la fixture a nove tentativi rifiutati (otto controller di task riservati, più inizio lezione), validando su risposta HTTP il codice di errore e l'header `Cache-Control: no-store`. I test esistenti verificano già separazione proprietario/iscrizione, revoca della sessione e visualizzazioni private con due modalità SEF. La nuova prova deve essere acquisita nella CI completa, evitando di dedurre correttezza del reverse proxy esterno dai soli header di PHP.
- **Accettazione:** il nuovo gate può dimostrare il comportamento delle route e delle chiavi letterali **nel perimetro CI**, ma non attesta da solo tutti i modelli email/configurazioni SMTP, le chiavi computate, gli override lingua installati o le cache CDN/hosting. Pertanto i due criteri restano `unverifiable` finché tutte queste dimensioni pertinenti non siano collaudate e registrate.
- **SECDEV-02:** nessuna percentuale aggiornata sulla sola presenza di script. L'obiettivo è abbassare gli elementi realmente non coperti tramite test eseguiti e rilevare differenze con risultati riproducibili.

### Comportamenti da testare

- Inserire temporaneamente un `Text::_('COM_JLMS_MISSING')` in una vista: gate CORE-06 rosso, anche con cataloghi IT/EN perfettamente allineati fra loro.
- Rimuovere una chiave da uno dei cataloghi: gate rosso solo per la coppia/lingua realmente scoperta.
- Eseguire senza token o con metodo errato task di video, quiz, iscrizioni, materiali, attestati, preferenze e docente: risposta di errore con `Cache-Control: private, no-store`.
- Eseguire le due matrici PHP/database e la suite Chromium senza alterare flussi di apprendimento o modificare il core Joomla.


### Riscontri effettivi dei nuovi gate — PR #1031

Il nuovo controllo `tests/secdev02-core06-runtime-keys.py` ha riscontrato **6 chiavi letterali mancanti**, in entrambe le lingue (**12 traduzioni**): `COM_JLMS_PATHWAY_COURSES` (frontend) e le cinque etichette admin `COM_JLMS_VIDEO_SPEED`, `COM_JLMS_VIDEO_SPEED_UNAVAILABLE`, `COM_JLMS_VIDEO_CAPTIONS_LANGUAGE`, `COM_JLMS_VIDEO_CAPTIONS_OFF`, `COM_JLMS_VIDEO_CAPTIONS_UNAVAILABLE`. Tutti i cataloghi ora contengono le traduzioni corrispondenti; lo scanner nella CI rileva attualmente **661 chiavi letterali uniche su 296 file PHP**, zero chiavi letterali mancanti dopo la bonifica. **191 siti con chiavi calcolate** restano censiti, non convalidati dal gate statico.

L'estensione del collaudo HTTP ha poi individuato un difetto effettivo in `QuizController`: la risposta JSON immediata su metodo rifiutato (HTTP 405) non esponeva l'header `Cache-Control: no-store`, nonostante `setHeader` fosse chiamato. La risposta veniva emessa direttamente senza lo step `sendHeaders` del normale flusso Joomla. L'intervento di sicurezza su `QuizController`, `VideoController` e `LessonController::begin` mantiene i risultati e gli errori JSON invariati, ma **invia gli header Joomla prima di stampare il corpo e chiudere**. I test negativi in `tests/secdev02-core21-private-dispatch.py` impediscono di reintrodurre la chiusura senza flush. La prova HTTP è eseguita nelle matrici CI. Finché non risulta verde sull'HEAD definitivo, il fix è un candidato, non un'accettazione.

Questi risultati costituiscono correzioni misurabili e permanenti, ma **non chiudono** l'intero CORE-06/CORE-21 né SECDEV-02: modelli email e chiavi calcolate, retrocompatibilità di override, reverse proxy/cache CDN, sessioni reali e rimanenti criteri CORE richiedono ancora prove proprie.


## SECDEV-02 — Matrice esaustiva route private (intervento 25 novembre 2026)

**Problema di accettazione individuato:** i vecchi test HTTP CORE-21 campionavano soltanto 9 task; il componente espone un numero maggiore di operazioni private. Una serie di passaggi sui soli endpoint documentati non dimostra l'assenza di nuovi endpoint privati dimenticati.

Il nuovo manifesto `tests/secdev02-core21-task-matrix.py` viene validato confrontando il **set esatto** delle task allowlist nei controller PHP distribuiti, comprese le due alternative di `EnrollmentController` per la sottoclasse `LessonController`, e l'insieme esatto delle `$privateViews` in `DisplayController`. L'aggiunta o la rimozione di una route senza aggiornare il test blocca i controlli CI. Fixture negative verificano il parser e i casi non riconosciuti.

Il test HTTP Joomla `tests/dashboard-http.py` esegue automaticamente **tutte le route manifestate** con cookie separati per titolare iscrizione, secondo studente senza iscrizioni e visitatore anonimo. Usa solo metodi non consentiti, POST senza CSRF o link volutamente non valido, non muta consensi o progressi, e legge anche i redirect immediati **senza seguire il cambio pagina**: in questo modo controlla l'header `Cache-Control: no-store` della risposta originale, invece che quello di una pagina finale differente. Per le viste personali verifica anche `X-Robots-Tag: noindex` e l'assenza di contenuti didattici privati nelle risposte di account differenti. Il test esistente continua a verificare sessione, revoca, paginazione e avvio lezioni con due modalità SEF. È una **prova automatica significativa**, non una certificazione di reverse proxy/CDN o sessioni su hosting diverso.

**Gate di promozione:** solo dopo la CI integrale verde e dopo la verifica che il manifesto corrisponda a ogni endpoint pubblicato valutare `CORE-21/private_cache` come implementato dal punto di vista del codice. Il collaudo della cache gestita dal provider e l'accettazione release restano a parte. Non anticipare percentuali prima degli esiti.


## CORE-08 — correzione implementativa Privacy con utenti multipli (25/11/2026)

**Difetto rilevato:** l'anonimizzazione di un account azzerava anche `created_by` e `modified_by`
appartenenti a un altro account quando uno solo dei due campi corrispondeva al soggetto.
La richiesta di iscrizione poteva perdere il richiedente e la motivazione quando l'account
rimosso era soltanto il revisore; la coda mail perdeva l'attribuzione di un altro operatore
di riconciliazione.

**Correzione nel codice:** aggiornamenti indipendenti per autore, modificatore,
richiedente e revisore; redazione del motivo solo per il richiedente; mantenimento
dell'attribuzione a operatori terzi nella coda mail. Nessuna nuova tabella e nessuna
modifica al core Joomla.

**Prove implementative:** `tests/joomla-smoke.php` con due account distinti e
attribuzioni editoriali incrociate, più gate di regressione `tests/sec-p2-p3-guard.py`.
I test e le matrici CI devono essere eseguiti sull'HEAD della PR.

**Collaudi manuali separati:** in un'installazione reale verificare la privacy su due
account, le richieste di iscrizione, la conservazione dei dati e le attribuzioni;
non considerarli eseguiti per effetto del merge.

La correzione è un lotto concreto di sviluppo CORE-08; **non** equivale alla
chiusura implementativa di tutti i 23 criteri o al collaudo SECDEV-02.


## SECDEV-02 — lotto implementativo ACL e categorie (25 novembre 2026)

**CORE-01/03/04 — verifiche in codice, distinte dall'accettazione manuale.**
`CategoryReassignmentService` controllava i permessi di eliminazione/modifica
sulla categoria sorgente/destinazione, ma il batch aggiornava direttamente tutti
i record con `catid` corrispondente: una negazione ACL sul singolo corso,
percorso, docente o domanda e il checkout di un altro editor non fermavano
l'operazione. Ora ogni record viene letto con lock `FOR UPDATE` nella
transazione, autorizzato tramite `core.edit` o `core.edit.own` per il
creatore e verificato per checkout, prima dell'aggiornamento. La selezione
deve ancora corrispondere al conteggio iniziale; ogni diniego provoca rollback
atomico. Gli ID corso da sincronizzare con Finder sono raccolti dalle righe
bloccate, evitando l'inventario preventivo potenzialmente obsoleto.

**CORE-01/04 — categoria non utilizzabile.** `CourseEditorAccess::canCreate`
e la scelta/validazione delle destinazioni escludono anche categorie formalmente
attive ma sotto un antenato nel cestino. I permessi sono sempre letti tramite
utente Joomla aggiornato, inclusa la visualizzazione delle destinazioni.

**Test automatici:** `tests/joomla-categories.php` prova il checkout
appartenente a un altro utente, il rollback senza spostamenti e il rifiuto
(o mancata offerta) di destinazioni con antenato cestinato; `tests/joomla-editor-access.php`
verifica la creazione in categoria cestinata anche con permesso ACL nativo e il rollback totale del batch quando un record ha un diniego ACL esplicito pur avendo categorie sorgente/destinazione autorizzate.
La CI delle due matrici PHP/database e Chromium è necessaria prima del merge.

**Collaudi manuali non eseguiti:** con ruoli Joomla separati, testare i
permessi sul singolo record, le selezioni massive, il checkout concorrente,
categorie annidate, Finder dopo il trasferimento e UI mobile backend; nessuno
è considerato superato automaticamente dalla CI.

**Stato:** questi sono difetti implementativi specifici e non una promozione
automatica dell'intero CORE-01/03/04 o di SECDEV-02. La certificazione
implementativa completa resta da riconciliare con le altre aree core.


## Intervento implementativo CORE-07 / CORE-14 — associazioni e Finder (25/11/2026, PR #1037)

Il plugin Finder indicizzava nuovamente tutto il catalogo a ogni variazione di
categoria caricando l'elenco completo degli ID in memoria. Il nuovo ciclo
usa **paginazione keyset di 500 ID**, ordinamento crescente e ultimo ID
processato, mantenendo la stessa rivalidazione ACL, lingua, stato e criteri
di pubblicazione per ciascun corso. Gli indici restano gestiti da Smart Search
Joomla, senza cache o schema proprietari.

Nell'helper nativo delle associazioni editoriali, `allowEdit` ora verifica
esplicitamente anche `core.manage` sul componente, dopo aver ricaricato
l'identità e prima delle verifiche record/categoria: permessi di sola modifica
frontend non autorizzano le funzioni amministrative multilingua.

**Test di implementazione:** gate statico su paginazione keyset e controllo
dei permessi, regressione Joomla per l'utente anonimo nelle associazioni,
CI integrale Joomla 6.2.1 su PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6.
Le prove automatiche non sostituiscono un benchmark su catalogo reale.

**Collaudo manuale separato, non eseguito:** verificare ricostruzione
Finder dopo modifica massiva di categoria/lingua/ACL, associazioni native
con ruoli diversi e override del sito, tempi di reindicizzazione su catalogo
esteso. Questo lotto non chiude automaticamente tutti i criteri CORE-07
e CORE-14 né SECDEV-02 nel complesso.


## SECDEV-02 — contenuti pubblici, campi docente e lingua Finder (25/11/2026)

**Sviluppo — CORE-11.** Le descrizioni promozionali dei corsi e le biografie
pubbliche dei docenti attivano ora `onContentPrepare` tramite il tipo
`Joomla\\CMS\\Event\\Content\\ContentPrepareEvent`, con parametri nominati,
contesto specifico e oggetto di contenuto pubblico già autorizzato. Il testo
passa dall'allowlist HTML sia prima sia dopo il plugin: codice attivo, iframe,
URL pericolosi e attributi non autorizzati non vengono mostrati. Restano
**esclusi** dal dispatch corpi lezione, progressi e dati personali degli studenti.
Il template docente rende la biografia filtrata come HTML (prima veniva
stampata letteralmente con escape, pur essendo salvata con tag sicuri).

**Sviluppo — CORE-10.** I campi personalizzati del docente, già selezionati con
`FieldsHelper::getFields` e i filtri nativi Joomla, vengono ulteriormente
limitati alla lingua effettiva del profilo (o alla lingua richiesta quando il
profilo è multilingue), senza introdurre tabelle LMS parallele.

**Sviluppo — CORE-14.** Un corso con lingua `*` collocato in una categoria
`it-IT`/`en-GB` è indicizzato da Finder nella lingua della categoria, non
come documento senza lingua, mantenendo i vincoli di visibilità e sicurezza
sulla categoria e su tutti gli antenati. I corsi con lingua esplicita restano
esclusi dalle categorie con lingua incompatibile.

**Verifiche CI dedicate:** evento nativo con listener e sanitizzazione HTML,
contesto lezione non esposto, campi docente IT/EN sul model Joomla, query
reale Finder con lingua derivata e preservazione dei casi negativi.

**Collaudi manuali — In attesa:** testare contenuti con plugin content
configurati, override, lingue, campi gruppi e permessi docente, Finder con
menu multilingua e componenti terzi nel sito reale. Queste prove non sono
requisiti di completamento *dello sviluppo*, ma ne verificano successivamente
il funzionamento in ambiente. Nessun criterio CORE complessivo viene promosso
senza verifica tecnica di tutte le sottoparti implementative.


## SECDEV-02 — Bonifica trasversale JSON e route audio (25 novembre 2026)

**Difetto implementativo effettivo — CORE-21:** la task privata `audio.save` era esclusa
dall'inventario delle route HTTP; inoltre la risposta JSON di
`AudioController` veniva emessa prima di inviare esplicitamente gli header
Joomla. Ora il dispatch applica `Cache-Control: private, no-store` anche ai
task rifiutati e il risultato (sia positivo sia negativo) viene restituito
solo dopo `sendHeaders()`. Nessuna modifica a progresso o iscrizioni.

**Difetto trasversale — CORE-20/21:** tre handler JSON amministrativi
(`CurriculumController::saveOrder`, `LessonController::metadata`,
`CoursepreviewController::playback`) emettevano anch'essi il corpo senza
inviare gli header. Ora inviano gli header Joomla prima del corpo e
applicano `no-store` prima di validare la task; ACL, codici HTTP e payload
rimangono invariati.

**Copertura regressiva:** il manifesto CORE-21 include `audio.save` e
rileva ogni nuovo controller di task pubblicato ma non mappato (il controller
`Lesson` è già coperto dall'ereditarietà di `Enrollment`). La matrice HTTP
verifica con tre sessioni separate l'header di rifiuto di `audio.save`,
senza modificare i progressi. Il test `secdev02-json-header-contract.py`
individua in tutti i controller backend/frontend le emissioni JSON raw,
impone `no-store` e `sendHeaders` prima dell'output e usa fixture negative.
La CI esegue questi controlli oltre a Joomla 6.2.1, PSR-12, Chromium e ZIP.

**Collaudo manuale separato:** riprodurre su installazione reale risposta
audio positiva e negativa con due studenti e guest, verificare header e
cache attraverso reverse proxy/CDN, e provare le tre operazioni JSON
amministrative con ruoli autorizzati/non autorizzati. Non dichiarare
il collaudo manuale eseguito a seguito del merge. Il registro funzionale
mantiene il suo stato finché la copertura tecnica completa non è dimostrata;
questo lotto non chiude automaticamente CORE-20, CORE-21 o SECDEV-02.


## CORE-13 — validazione uniforme dei segmenti nel router Joomla (25/11/2026)

**Sviluppo implementativo:** i decoder di corsi, categorie, percorsi, docenti,
modifica profilo docente, aula e quiz condividono ora un controllo positivo
degli ID, che non converte numeri oltre `PHP_INT_MAX` in record diversi e
rifiuta segmenti contenenti slash, query, fragment, caratteri di controllo
o alias vuoti. Restano supportate le forme native `ID` e `ID:alias`,
gli URL storici `ID-alias`, gli alias Unicode e gli ID con zeri iniziali.
La risoluzione delle autorizzazioni rimane responsabilità dei model nativi
Joomla: questa modifica non introduce bypass ACL, modifica schema o core.

**Test automatici:** `tests/secdev02-core13-router-segments.php` esercita
sette decoder, ID limite, overflow, alias Unicode e negativi, oltre al
round-trip dei quattro segmenti numerici. Il test è nel job obbligatorio
`Candidate plan and lightweight checks` e quindi precede le verifiche
integrative Joomla 6.2.1 su entrambe le matrici PHP/database.

**Collaudo manuale successivo, NON ESEGUITO:** link diretti e SEF ai corsi,
categorie, docenti, aula, quiz e percorsi, con lingua IT/EN, breadcrumb,
link da menu e associazioni. Provare inoltre un alias modificato dopo la
pubblicazione del contenuto e URL volutamente malformati: nessuna
risorsa di altri utenti deve essere consultabile. Restano aperti altri
scenari dell'originale `CORE-13/all_routes`; questa correzione non ne
dichiara automaticamente l'intera accettazione.

## Intervento massivo CORE-01–23: implementazione, prove CI e collaudi distinti (25/11/2026)

L'intervento non tratta i **23 servizi CORE** come 23 applicazioni mancanti. Il registro
canonico rimane `docs/FUNCTIONAL_CRITERIA_1.0.0.json`, con 47 criteri CORE
(24 `implemented`, 23 `unverifiable` prima di questo lotto). **Nessun
`unverifiable` è promosso senza dimostrazione integrale.** Il nuovo controllo
`tests/secdev02-core-ci-wiring.py` verifica che ciascuno dei 23 servizi abbia
almeno un test collegato al workflow o al suo runner obbligatorio; rileva
e blocca test dichiarati nella matrice ma rimossi accidentalmente dalla CI.
Non dichiara l'esito dei test, l'approvazione dell'installazione o la riuscita
di servizi esterni. Le due matrici runtime e Chromium restano requisiti di merge.

**Implementazioni introdotte in un unico lotto:**

- **CORE-01/04/15/20 — categorie e ACL editoriali.** I modelli e le tabelle
  native di docenti e percorsi rifiutano una categoria figlia se un suo
  antenato Joomla è cestinato. La verifica avviene anche **prima** della
  prenotazione di asset ACL in fase di creazione percorso, e nuovamente
  nella Table nativa. Le fixture `joomla-teachers.php` e `joomla-pathways.php`
  verificano categorie annidate, rifiuto del salvataggio e assenza di record
  parziali.
- **CORE-09/06/20/04 — tag e form docente.** Il profilo docente implementa
  `TaggableTableInterface` e `TaggableTableTrait` con il tipo
  `com_jlms.teacher` già registrato in Joomla Content Types. Il form espone
  categoria e tag nativi, le traduzioni IT/EN forniscono la label, il modello
  ricarica le associazioni native. Un attore senza capacità di gestione
  docenti non può alterare categoria, stato, lingua o tag mediante POST
  forgiato. Nessuna tabella tag proprietaria viene introdotta.
- **CORE-18/19 — Scheduled Tasks e Mail Templates.** I promemoria
  scadenza escludono **prima del LIMIT** le righe con chiave evento già
  accodata in `#__jlms_mail_queue` e le preferenze disabilitate. La query
  usa lo stesso SHA-256 dell'accodamento e la stessa data di fine effettiva.
  Questo evita la saturazione del primo batch con messaggi già processati
  mentre altre iscrizioni attendono. Un gate con fixture negative ne
  previene la regressione; SMTP e hosting restano da verificare.

**Separazione delle prove:** implementazione e CI coprono codice, permessi
statici, traduzioni, test Joomla e compatibilità PHP/database. Il collaudo
manuale riguarda ruoli effettivi, override, menu, performance batch, SMTP
e integrazioni esterne, registrati come **NON ESEGUITI** in
`docs/QA_TESTBOOK.md`. CORE-17 aveva già i criteri di sviluppo implementati;
gli altri servizi restano parzialmente verificati sino alla prova completa.
**SECDEV-02 resta Parziale**: non si converte una CI verde in un collaudo.

## CORE-01–23 — classificazione finale del residuo sviluppi vs collaudi

Questa ricognizione è distinta dalla PR massiva #1040. Il registro funzionale conserva **24 implemented e 23 unverifiable su 47 criteri** nei 23 servizi CORE. CORE-17 è già completo a livello di criteri tecnici; CORE-04 presenta due criteri residui. Il totale è quindi **23 criteri ancora da dimostrare, distribuiti su 22 servizi**.

La nuova matrice operativa `docs/SECDEV_02_CORE_RESIDUAL_CLASSIFICATION_2026-11-25.json`, presentata in `docs/SECDEV_02_CORE_RESIDUAL_RECONCILIATION_2026-11-25.md` e verificata da `tests/secdev02-core-residual-split.py`, distingue **17 criteri ancora di competenza sviluppo/CI** da **6 criteri la cui accettazione dipende principalmente da sito Joomla, policy o terzi**. Nessun `unverifiable` viene trasformato in `implemented` senza prova, e nessuna accettazione manuale è dichiarata eseguita.

**Difetto di codice individuato e corretto (CORE-18/19):** `CourseExpiryReminderService::enqueueDue` rispettava il toggle globale come blocco assoluto, impedendo i promemoria scadenza per i corsi esplicitamente abilitati. L'integrazione ora usa `MailPreferences::enabled('expiry', $globallyEnabled, ...)` e filtra la stessa decisione in SQL prima del LIMIT. Le nuove fixture Joomla confrontano la SQL con le preferenze di dominio su MySQL/MariaDB (5 varianti × 2 valori del toggle globale). Deduplicazione, coda e SMTP non vengono alterati.

**Residui di sviluppo:** tutte le 17 righe `developer_work_pending` sono attività di verifica approfondita, integrazione e test da completare in software/CI, con interventi di codice ove i test rivelino difetti; non sono stati assegnati all'utente.
**Collaudo utente:** le 6 dipendenze ambientali sono nel `docs/QA_TESTBOOK.md` come **NON ESEGUITE**; la prova manuale degli altri 17 casi resta distinta dalla verifica implementativa e verrà eseguita successivamente.

**Stato SECDEV-02:** Parziale. La separazione del debito tecnico e dell'accettazione **non è una dichiarazione di completamento**.

## Lotto implementativo CORE-05/13/19/21 — Scheduler, override e route privata (25/11/2026)

**CORE-19 — bug implementativo:** il task `jlms.mail.dispatch` applicava il limite configurato dal task Joomla soltanto a comunicazioni e invio effettivo, mentre le quattro routine di discovery/accodamento invocavano i rispettivi default (fino a 5000 messaggi). Il task ora normalizza una volta il limite in 1..100 (default 25 quando il parametro è assente) e lo propaga a **sei fasi**: promemoria scadenza, rilascio lezioni, cambio versione, richieste ai responsabili, comunicazioni e dispatch. `tests/secdev02-core19-mail-batch-bound.py` include fixture negative per ogni omissione e allineamento con il campo del form task. Il limite è *per fase*, non un limite globale sommato tra tutte le fasi; un'esecuzione non processa quindi più di N elementi per ogni coda. Periodicità effettiva, errori SMTP e retry in hosting restano verifiche separate.

**CORE-13/21 — bug implementativo:** la vista `mailconsentrevoke` era presente e inviata come link bearer `view=mailconsentrevoke&token=...` dal servizio di consenso, ma assente dall'allowlist di `DisplayController`, causando un 404 prima del rendering. È ora esplicitamente ammessa e marcata come vista privata con `noindex` e `no-store`; la vista impone anche `Referrer-Policy: no-referrer`. Il manifesto CORE-21 e il test HTTP reale delle viste private ora la includono per guest e due utenti indipendenti. Il test statico segnala la divergenza fra route private e allowlist e la perdita degli header sulla pagina bearer. `GET` non revoca autonomamente alcun consenso: occorre la conferma POST prevista dal controller.

**CORE-05 — copertura implementativa verificabile:** `docs/SECDEV_02_CORE05_VIEW_OVERRIDE_INVENTORY_2026-11-25.json` registra **17 viste site** e **29 viste administrator** con layout Joomla `default.php` o `edit.php` e controller MVC View corrispondente. `tests/secdev02-core05-overrides-inventory.py` impedisce che nuove viste vengano distribuite senza un inventario aggiornato oppure che spariscano layout/HtmlView. Non equivale a collaudo grafico degli override dei singoli template o viewport.

**Stato:** attività di sviluppo/CI e regressioni aggiunte; i criteri granulari `unverifiable` non vengono promossi automaticamente e il residuo `SECDEV-02` rimane `Parziale`. Il collaudo manuale resta distinto in `docs/QA_TESTBOOK.md`.

## SECDEV-02 — lotto trasversale prove native CORE (25/11/2026)

Questa fase indirizza il gruppo dei **17 criteri ancora di competenza sviluppo/CI** senza convertirli automaticamente in `implemented` o attribuire all'utente la verifica tecnica. Non equivale alla chiusura dell'intero gruppo.

- **CORE-04/09 — difetto concreto scoperto dalla CI:** i tag del docente non erano persistiti: il content type docente non forniva un mapping UCM completo e il model non garantiva l'import del plugin nativo Taggable. `EditorialInstaller` ora allinea anche in upgrade il mapping di docente (non solo corso), mentre i salvataggi editoriale docente/corso inizializzano il comportamento nativo Joomla. La CI prova UCM, creazione dell'entità tag, persistenza in `#__contentitem_tag_map`, rilettura, rimozione e rifiuto POST forgiato senza modifica di revision o associazioni.
- **CORE-01/07/14:** prova del SQL di eleggibilità effettivamente prodotto dall'adapter Finder JD Learn in una installazione Joomla. Simula cambio ACL, lingua, pubblicazione di un antenato e stato/accesso del corso. La prova verifica che nessuna riga privata compaia nella selezione dei candidati; **non prova ancora la rielaborazione completa dell'indice Finder o l'esito del plugin di reindex**.
- **CORE-05/20:** inventario di **52 layout PHP distribuibili** (22 frontend, 30 backend, nessun modulo autonomo): gate sulla corrispondenza del pacchetto, assenza di nuovi layout ignorati, `_JEXEC` guard, fonte CSS/override e fixture negative. Questa verifica non attesta automaticamente che ogni override di template terzo sia reso correttamente.
- **CORE-06:** esteso l'audit delle chiavi lingua IT/EN anche al pool di costanti letterali `COM_JLMS_*` usate da errori e mappe di messaggi dinamici, precedentemente fuori dagli argomenti diretti `Text::_`. Il gate ha evidenziato cinque messaggi mancanti in entrambe le lingue: `COM_JLMS_CERTIFICATE_RENDER_FAILED`, `COM_JLMS_CERTIFICATE_UNAVAILABLE`, `COM_JLMS_ENROLLMENT_REQUEST_ALREADY_DECIDED`, `COM_JLMS_MAIL_CONSENT_DELIVERY_FAILED`, `COM_JLMS_MAIL_CONSENT_INVALID`. Aggiunte tutte le dieci traduzioni IT/EN, mantenendo obbligatoria la rilevazione in CI.

Le evidenze sono rieseguite nel gate obbligatorio e nelle matrici Joomla PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6. Accettazione manuale separata e **NON ESEGUITA**: override su template reali, Finder/reindex/lingue su hosting, editor/tag con ruoli, UI nei viewport e verifica lingua delle email.

Il CSV resta `Parziale` e la matrice `docs/FUNCTIONAL_CRITERIA_1.0.0.json` conserva le valutazioni originali fino all'accertamento dei criteri completi. Gli altri punti di sviluppo/CI sono ancora aperti nel registro di riconciliazione.

**Riconciliazione PR #1044:** il lotto nativo CORE recupera la #1042 senza sostituire la #1043; test CI e collaudi manuali restano distinti. Lo stato globale SECDEV-02 rimane Parziale.

## Estensione matrice nativa Finder CORE-01/03/07/14 (25/11/2026)

La fixture `tests/joomla-categories.php` esercita ora anche l'ACL, la lingua e la pubblicazione della **categoria figlia**, non soltanto degli antenati; separatamente varia l'accesso al catalogo del corso, la sua lingua e la finestra `publish_down`. Per ogni scenario verifica il blocco del candidato non pubblico e il suo ritorno dopo il ripristino. L'obiettivo è rilevare regressioni che la sola verifica dei parent non intercetterebbe.

**Perimetro dell'evidenza:** selezione SQL dell'adapter Finder installato su Joomla nella CI MySQL/MariaDB. Non è ancora prova end-to-end dell'aggiornamento degli indici persistiti né del refresh dei risultati Smart Search a seguito degli eventi. Questa attività resta in carico allo sviluppo/CI insieme agli altri criteri `developer_work_pending`; il collaudo manuale sul sito è separato e NON ESEGUITO. Non si modifica lo stato `Parziale` né la conta 17+6 fino a evidenze sufficienti.

## SECDEV-02 — prove di indice Finder persistito (25/11/2026)

In aggiunta alla query di eleggibilità del lotto #1045, la fixture Joomla `tests/joomla-categories.php` verifica direttamente le righe del vero indice `#__finder_links` mediante il plugin Finder installato. La prova crea una voce per un corso pubblico senza scadenza programmata, richiede rimozione dopo revoca ACL dell'antenato, dopo sospensione della categoria figlia, dopo cambio lingua dell'antenato e dopo revoca accesso al contenuto del corso; verifica in ogni caso il ripristino della voce dopo il ritorno alle condizioni pubbliche. L'indicizzazione effettiva viene eseguita contro MySQL 8.4 e MariaDB 10.6 nella CI Joomla isolata.

**Limiti espliciti:** la prova richiama il refresh nativo dell'adapter, ma non dimostra ancora che tutti gli eventi Joomla di modifica categoria/corso siano consegnati automaticamente al plugin nella corretta sequenza su hosting reali; restano necessari il controllo di dispatch, reindicizzazioni massive, concorrenza e configurazioni di Smart Search. Non dichiarare completati CORE-14 o SECDEV-02 sulla base di questa prova, né considerare eseguito il collaudo manuale.

## CORE-14 — evento nativo Finder sulle categorie (25/11/2026)

È stato identificato un difetto implementativo nell'adapter Smart Search: la subscription del plugin non includeva `onFinderCategoryChangeState`. Questo evento è dedicato alle variazioni di stato delle categorie e viene inviato da Joomla anche in operazioni multiple; la sola gestione di `onFinderChangeState` non garantiva la gestione di tutti gli scenari.

L'adapter ora si sottoscrive esplicitamente all'evento tipizzato `AfterCategoryChangeStateEvent` e, solo per le categorie JD Learn, riconcilia l'indice dei corsi tenendo conto di antenati e discendenti. La prova in `tests/joomla-categories.php` consegna l'evento attraverso il dispatcher di Joomla e interroga direttamente `#__finder_links`, verificando rimozione, ripubblicazione e isolamento dalle categorie di altri componenti. A differenza del lotto #1046, questi scenari non richiamano direttamente `refreshCourse`.

**Confine della prova:** verifica dispatch del plugin e indice nella suite Joomla; prove manuali su siti con plugin, cache, SEF e indicizzazione di massa rimangono NON ESEGUITE. I restanti criteri SECDEV-02 non sono dichiarati implementati senza evidenze specifiche.

## CORE-19 — atomicità dei retry e diagnostica task Scheduler (25/11/2026)

L'audit del dispatcher email ha rilevato una discrepanza tra selezione e claim: `MailQueue::dispatch()` selezionava soltanto messaggi `pending/retry` con `available_at <= UTC_TIMESTAMP(6)`, ma l'`UPDATE` atomico che li marcava `sending` non ripeteva il controllo della scadenza. Un secondo task poteva rinviare un messaggio nell'intervallo tra le due query e il primo task avrebbe comunque acquisito il messaggio anticipatamente. La condizione `available_at` è ora ripetuta nel claim, e il passaggio di errore `sending → retry/failed` è limitato alle righe ancora in `sending`.

Le tre routine Scheduler normalizzano il limite configurato a `1..100` prima di chiamare i servizi. I log riportano `batch_limit`, la presenza di saturazione (`at_limit`, non il conteggio esatto delle righe in attesa) e le email scartate (`skipped`), senza destinatari, credenziali o contenuti. Le suite negative in `tests/secdev02-core19-mail-batch-bound.py` impediscono la perdita dei vincoli su claim/retry, budget per fase e diagnostica. La CI effettua i controlli con PHP e installazioni Joomla MySQL/MariaDB.

**Limiti:** il test statico del claim non è una prova di crash/race o SMTP effettivo. Gli stati `sending` di consegna ambigua **non** vengono rimessi automaticamente in coda; la riconciliazione manuale resta obbligatoria. I collaudi Joomla/SMTP, retry multibatch e fault injection rimangono separati e non eseguiti. Lo stato SECDEV-02 resta Parziale fino alla chiusura delle altre evidenze implementative.

## CORE-03/04 — matrici ACL batch e revoca in sessione (25/11/2026)

La suite Joomla reale include ora una matrice sui corsi (`tests/joomla-editor-access.php`): utente delegato con permessi effettivi `core.edit` e `core.edit.state` su un record, secondo corso esplicitamente vietato, tentativo di cestinamento massivo, verifica SQL che stato, revisione, ammissioni e disponibilità didattica restino identici a prima del tentativo. Lo stesso modello viene poi riutilizzato dopo la revoca del permesso sulla categoria, verificando il rifiuto senza alterazioni. In questo modo il test non può superarsi per il semplice fatto che entrambi i record siano già vietati.

Per i docenti (`tests/joomla-teachers.php`) il lotto introduce una selezione mista con checkout straniero su un record, controllando rollback atomico di stati/revisioni anche se l'altro record era elaborabile. Inoltre tenta la stessa operazione con l'identità di un utente privo di autorizzazioni, riutilizzando il modello per rilevare l'uso improprio di permessi precedentemente acquisiti.

**Perimetro:** prove su installazioni Joomla disposable nelle matrici PHP/MySQL e PHP/MariaDB; i workflow di pubblicazione editoriale e la revoca dinamica di livelli in tutte le viste frontend richiedono ulteriori evidenze separate. Nessun collaudo manuale eseguito e nessuna promozione artificiale dei criteri SECDEV-02 ancora aperti.


## Aggiornamento 26 novembre 2026 — CORE-21

La riconciliazione successiva della PR #1078 promuove `CORE-21/private_cache` a `implemented`: manifesto fail-closed di task e viste private, header `no-store/noindex`, test HTTP con owner, secondo account e guest, eseguiti nella CI Joomla. Il registro operativo corrente scende da 23 a **22 criteri CORE non verificabili**; la classificazione tecnica passa da 17 a **16 criteri**, mentre i 6 criteri ambientali restano distinti. CORE-21 mantiene la riga servizio `Parziale` per l'invalidazione multilivello dei metadati non coperta e per il collaudo proxy/CDN/hosting: la promozione del criterio cache privata non chiude tali residui.
