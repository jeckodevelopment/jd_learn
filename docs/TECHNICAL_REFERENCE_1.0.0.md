# JD Learn 0.74.75-dev — riferimento tecnico per manutentori (DOC-04)

> Ambito: implementazione della **build di sviluppo 0.74.70-dev** letta nel repository. Non è un verbale di accettazione della 1.0.0. I comandi che modificano un sito sono indicati come operazioni amministrative da eseguire solo dopo un backup; non eseguire SQL di esempio su produzione.

> CERT-H 0.69.0-dev aggiunge il flusso amministrativo di anteprima/conferma, protezioni POST/CSRF, ACL aggiornata e storico paginato dei job; la CI completa è verde (#47230042004; gate CSV #47228909053). I criteri bulk sono implementati; key_change_recovery e l’accettazione Joomla restano pendenti.

## 1. Pacchetto e punto d'ingresso

Il manifest canonico [`packages/pkg_jlms.xml`](../packages/pkg_jlms.xml) definisce il package Joomla `pkg_jlms` e la versione numerica `0.74.70`. La build di sviluppo usa il suffisso **di distribuzione** `-dev`, non un diverso numero di manifest ([policy](VERSIONING.md)). Il generatore è [`tools/build.py`](../tools/build.py); il test strutturale è [`tools/check.py`](../tools/check.py).

| ZIP in `constituents/` | Identità manifest (tipo/gruppo/id) | Sorgenti | Responsabilità |
| --- | --- | --- | --- |
| `lib_jlms.zip` | `library/jlms` | [libraries/jlms](../libraries/jlms) | Contratti PHP, eventi e registry video condivisi |
| `com_jlms.zip` | `component/com_jlms` | [component](../component) | Sito, amministrazione, asset, guide, schema e upgrade |
| `plg_jlmsvideo_youtube.zip` | `plugin/jlmsvideo/youtube` | [plugins/jlmsvideo/youtube](../plugins/jlmsvideo/youtube) | Adattatore video YouTube |
| `plg_jlmsvideo_vimeo.zip` | `plugin/jlmsvideo/vimeo` | [plugins/jlmsvideo/vimeo](../plugins/jlmsvideo/vimeo) | Adattatore video Vimeo |
| `plg_jlmsvideo_cloudflarestream.zip` | `plugin/jlmsvideo/cloudflarestream` | [plugins/jlmsvideo/cloudflarestream](../plugins/jlmsvideo/cloudflarestream) | Adattatore Cloudflare Stream |
| `plg_jlmsvideo_html5.zip` | `plugin/jlmsvideo/html5` | [plugins/jlmsvideo/html5](../plugins/jlmsvideo/html5) | Adattatore video MP4 locale |
| `plg_privacy_jdlearn.zip` | `plugin/privacy/jdlearn` | [plugins/privacy/jdlearn](../plugins/privacy/jdlearn) | Richieste di Joomla Privacy sul dominio didattico |
| `plg_task_jlms.zip` | `plugin/task/jlms` | [plugins/task/jlms](../plugins/task/jlms) | Task Joomla Scheduler |
| `plg_system_jlmsmenu.zip` | `plugin/system/jlmsmenu` | [plugins/system/jlmsmenu](../plugins/system/jlmsmenu) | Integrazione menu di sistema |
| `plg_finder_jlms.zip` | `plugin/finder/jlms` | [plugins/finder/jlms](../plugins/finder/jlms) | Indicizzazione Joomla Smart Search |
| `plg_user_jdlearnconsent.zip` | `plugin/user/jdlearnconsent` | [plugins/user/jdlearnconsent](../plugins/user/jdlearnconsent) | Consenso utente |
| `plg_actionlog_jdlearn.zip` | `plugin/actionlog/jdlearn` | [plugins/actionlog/jdlearn](../plugins/actionlog/jdlearn) | Joomla User Actions Log |

Lo ZIP Joomla contiene `pkg_jlms.xml` alla radice e i **12 ZIP child** nel percorso dichiarato dal manifest. Joomla installa o aggiorna il package come unità: il manifest usa `method="upgrade"` e `blockChildUninstall`. Non installare il solo `com_jlms` né aggiornare i child in ordine arbitrario: le versioni di componente, libreria e plugin devono restare coerenti.

| Artefatto | Come riconoscerlo e usarlo |
| --- | --- |
| Archivio GitHub Actions | Contenitore da estrarre; non installarlo in Joomla. |
| Build di sviluppo | Installare su un sito di prova lo ZIP interno `pkg_jlms-<version>-dev.zip`, dove la versione è quella numerica del manifest. Verificare il digest in `SHA256SUMS.txt` prima dell'installazione. |
| Build stabile | Il flusso di rilascio usa una versione stabile esplicita e genera `pkg_jlms-<version>.zip`; il nome senza `-dev` non autorizza la pubblicazione. Feed, gate di accettazione e promozione seguono la [procedura di rilascio](RELEASE_PROCEDURE.md). |

Il generatore allinea la versione dei manifest distribuiti e l'identificatore WAM degli asset. Il checksum riguarda **lo ZIP Joomla interno**, distinto dall'hash dell'archivio GitHub Actions. Un esito verde della CI non è né accettazione Joomla né pubblicazione della stabile.

## 2. Servizi, eventi e plugin video

Il service provider del componente [`component/administrator/services/provider.php`](../component/administrator/services/provider.php) registra i servizi applicativi e coordina i provider; la logica della pubblicazione è in [`PublicationService.php`](../component/administrator/src/Application/PublicationService.php), l'accesso al catalogo in [`CatalogService.php`](../component/administrator/src/Application/CatalogService.php), il ciclo delle lezioni in [`LearningService.php`](../component/administrator/src/Application/LearningService.php). Per accesso diretto a controller e modelli usare le convenzioni Joomla, non invocare metodi applicativi come endpoint non autorizzati.

Il contratto video non è una stringa libera:
- [`VideoProviderInterface`](../libraries/jlms/src/Video/VideoProviderInterface.php) definisce il descrittore e le capacità dichiarate del provider.
- [`VideoProviderRegistryInterface`](../libraries/jlms/src/Video/VideoProviderRegistryInterface.php) espone `register(ProviderDescriptor, Closure)`, `get(providerKey)` e l'inventario descrittori. Le factory sono *lazy*: la registrazione non deve effettuare chiamate remote.
- [`VideoProviderRegistry`](../libraries/jlms/src/Video/VideoProviderRegistry.php) impone unicità della chiave e contratto major coerente; una chiave non registrata genera un errore esplicito. Non sostituire l'errore con un altro provider.
- L'evento applicativo di registrazione è `onJlmsRegisterVideoProviders`, definito in [`RegisterVideoProvidersEvent`](../libraries/jlms/src/Event/RegisterVideoProvidersEvent.php). I plugin Joomla si iscrivono via `SubscriberInterface`, ad esempio [YouTube](../plugins/jlmsvideo/youtube/src/Extension/Youtube.php). Il bootstrap Joomla importa il gruppo `jlmsvideo`.
- I quattro manifest di provider supportati nella distribuzione sono YouTube, Vimeo, Cloudflare Stream e HTML5; **un plugin non presente nel manifest non fa parte della baseline**.

Il controllo di accesso, l'eventuale consenso e il salvataggio del progresso non vanno delegati alla pagina remota del provider. I payload non devono includere API key, token server o segreti. Per aggiungere un adattatore seguire il [contratto e i ruoli documentati](VIDEO_PROVIDER_ROLES_1.0.0.md), mantenere il major supportato e aggiungere test per chiavi duplicate, provider mancanti e registrazione senza rete.

### Mappa dei servizi Joomla (CORE-01–CORE-23)

I servizi con decisione `native` riusano il servizio Joomla; `native_plus_domain` indica che Joomla resta il punto d'ingresso, mentre JD Learn aggiunge regole o dati didattici. Le sorgenti, le prove automatiche e le verifiche di sito ancora aperte per ciascun ID sono nel [registro canonico SECDEV-02](SECDEV_02_CORE_SERVICE_DECISIONS_1.0.0.json). Questa mappa non certifica configurazioni o plugin terzi.

| ID | Servizio | Decisione | Confine Joomla / JD Learn |
| --- | --- | --- | --- |
| `CORE-01` | Categorie | `native` | com_categories gestisce tassonomia e ACL; JD Learn usa categorie native per corsi, percorsi e domande; i contenitori tecnici docente non sono esposti nei profili. |
| `CORE-02` | Utenti | `native` | com_users gestisce identità, sessioni, MFA e recupero; nessuna gestione parallela delle credenziali |
| `CORE-03` | Gruppi e livelli | `native` | Joomla gestisce gruppi e viewing access levels; le iscrizioni sono relazioni didattiche, non nuove identità |
| `CORE-04` | ACL | `native_plus_domain` | Joomla authorise e asset ACL controllano permessi; le regole didattiche per record sono una specializzazione applicativa |
| `CORE-05` | Layout e override | `native` | Joomla carica layout e template override; JD Learn espone classi e asset specifici |
| `CORE-06` | Lingue | `native` | Language e language override Joomla rendono l'interfaccia localizzabile; JD Learn fornisce stringhe IT/EN |
| `CORE-07` | Associazioni multilingua | `native` | Joomla mantiene lingua e associazioni editoriali; i progressi individuali restano distinti |
| `CORE-08` | Privacy | `native_plus_domain` | com_privacy orchestra richieste; il plugin JD Learn fornisce i dati del dominio didattico |
| `CORE-09` | Tag | `native` | com_tags e le mappe native associano tag ai contenuti, senza tassonomia duplicata |
| `CORE-10` | Campi personalizzati | `native` | com_fields gestisce gruppi e ACL; JD Learn associa contesti e visualizzazione dei valori |
| `CORE-11` | Editor e content plugin | `native` | Joomla configura editor e prepara content plugin; JD Learn valida contenuti didattici e permessi |
| `CORE-12` | Media Manager | `native_plus_domain` | Media Manager seleziona asset pubblici; storage protetto JD Learn gestisce contenuti riservati |
| `CORE-13` | Menu e router | `native` | Router, menu, moduli e breadcrumb nativi; JD Learn definisce soltanto le viste del componente |
| `CORE-14` | Smart Search | `native_plus_domain` | com_finder indicizza contenuti pubblicabili tramite plugin del componente |
| `CORE-15` | Workflow | `native_plus_domain` | Workflow Joomla gestisce transizioni editoriali dove previste; la pubblicazione didattica resta separata |
| `CORE-16` | Content History | `native_plus_domain` | Storico e checkout Joomla proteggono contenuti editoriali; versioni assegnate sono snapshot didattici |
| `CORE-17` | User Actions Log | `native_plus_domain` | Plugin actionlog Joomla registra attività amministrativa; audit didattico separato evita uso improprio del log core |
| `CORE-18` | Mail Templates | `native_plus_domain` | Mailer e Mail Templates Joomla gestiscono invii e testi; la coda didattica mantiene retry/idempotenza |
| `CORE-19` | Scheduled Tasks | `native_plus_domain` | Scheduler Joomla attiva task plugin; nessun cron scheduler proprietario obbligatorio |
| `CORE-20` | Interfaccia admin | `native` | Form, toolbar, lista, filtri e autorizzazioni Joomla; solo servizi di dominio aggiunti |
| `CORE-21` | Asset e cache | `native_plus_domain` | WAM e sessione Joomla; le cache personali devono essere private/no-store |
| `CORE-22` | Installazione e update | `native` | Installer, manifest e update server Joomla; migrazioni versionate JD Learn |
| `CORE-23` | Plugin ed eventi | `native_plus_domain` | Event dispatcher e plugin group Joomla; JD Learn definisce eventi e contratti dominio video |

### Evento pubblico del workflow corso (CORE-23)

`Jlms\\Contracts\\Event\\CourseTransitionEvent` espone `NAME = onJlmsCourseTransition`, `CONTEXT = com_jlms.course` e `CONTRACT_MAJOR = 1`. Il dispatcher Joomla invia la notifica dopo il commit della transizione; un plugin già caricato può iscriversi via `SubscriberInterface` senza patch al componente. Il payload compatibile con il precedente evento Action Log contiene esclusivamente `actorId`, `courseId`, `versionId`, `transitionId` (interi) e `action` (review, return, publish, unpublish, archive, restore). Nessun titolo, contenuto, token o dato di studente. Un listener non è un hook di autorizzazione né un veto: il servizio verifica l'identità Joomla e gli ACL, un rollback non emette l'evento e le eccezioni post-commit non annullano l'operazione. Le integrazioni devono usare le API autorizzate e trattare la notifica come best effort, non come una coda affidabile. I plugin non attendibili non sono isolati dal runtime PHP: installare solo estensioni fidate.

**English:** subscribe to `CourseTransitionEvent::NAME` using Joomla's `SubscriberInterface`. The v1 payload is five scalar fields as above; the event reports committed course workflow changes and cannot grant access. Delivery is best effort; never use it as an authorization hook or durable queue.

Gli altri gruppi di plugin (`task`, `privacy`, `system`, `finder`, `user`, `actionlog`) sono integrazioni Joomla *distinte* dal contratto video; aggiornare i rispettivi manifest, service provider e prove senza presupporre che si registrino nell'evento video.

## 3. Schema, installazione e integrità

La fonte per il DDL iniziale è [`component/administrator/sql/install.mysql.utf8mb4.sql`](../component/administrator/sql/install.mysql.utf8mb4.sql); le installazioni/upgrade passano per [`component/script.php`](../component/script.php) e [`SchemaInstaller`](../component/administrator/src/Infrastructure/SchemaInstaller.php). Il prefisso `#__` è sostituito dal driver Joomla: non usare nomi di tabella fissi e non eseguire il file SQL manualmente sul sito.

| Dominio dati | Tabelle principali nel DDL | Invariante di manutenzione |
| --- | --- | --- |
| Catalogo/editor | `#__jlms_courses`, `#__jlms_course_versions` | Il corso punta a una versione corrente; una bozza non sovrascrive lo snapshot pubblicato |
| Programma | `#__jlms_modules`, `#__jlms_lessons` | Le lezioni e le regole appartengono a una specifica versione |
| Iscrizioni/progresso | `#__jlms_enrollments` e tabelle di progressi | L'accesso richiede proprietario, stato di iscrizione e regole correnti; la cancellazione non deve alterare lo storico |
| File e attestati | Tabelle materiali, file e certificati nel medesimo DDL | L'accesso ai byte è controllato lato server; file privati non sono URL pubblici |
| Comunicazioni | Tabelle outbox/consensi nel DDL | Non duplicare eventi di invio e rispettare consenso, ACL e stato attuale |

Per il **diagramma completo** di ogni tabella e indice leggere sempre il DDL corrispondente al **commit e manifest installati**. Gli script di integrazione testano schema, FKs e upgrade su MySQL 8.4/MariaDB 10.6; non inferire da questi un restore reale già provato. Il DDL usa InnoDB, UTC, `utf8mb4_unicode_ci`; le tabelle versionate e le chiavi esterne preservano i riferimenti didattici. Nessuno script di manutenzione deve cancellare direttamente dati di utenti, attestati o progressi per “riparare” l'interfaccia.

### Storage protetto e primitive crittografiche (SECDEV-06)

La credenziale Stream è configurabile solo da un super utente Joomla in JD Learn → Diagnostica. È cifrata nel database, associata all’Account ID e non rileggibile dal pannello. I backup completi di dati e configurazione richiedono protezione. Il riferimento server `env:JLMS_SECRET_…`, filtrato nel form Joomla, è facoltativo e ha precedenza se impostato; nessun valore letterale è ammesso nei parametri del plugin. Il token playback temporaneo è distinto dalla credenziale amministrativa. Vedere [Cloudflare Stream](CLOUDFLARE_STREAM.md).

La fonte del formato corrente è [ProtectedMaterialStorage](../component/administrator/src/Infrastructure/ProtectedMaterialStorage.php). Con `material_storage_root` vuoto, allegati e PDF sono cifrati nello storage gestito mediante OpenSSL, **AES-256-GCM** (AEAD), con chiave di 32 byte derivata dal secret Joomla (`configuration.php`) tramite `hash_hkdf('sha256', $siteSecret, 32, 'JD Learn managed asset v1')` (salt omesso, default PHP). HKDF separa il contesto della chiave ma non aumenta l'entropia del secret. Per ogni cifratura: nonce casuale di 12 byte da `random_bytes(12)`, tag di autenticazione di 16 byte, ciphertext binario (`OPENSSL_RAW_DATA`), senza AAD espliciti. Non riutilizzare nonce con la medesima chiave.

Il formato su disco è la concatenazione, senza separatori aggiuntivi, di:

| Campo | Valore / dimensione |
| --- | --- |
| Guardia PHP | `<?php http_response_code(404); exit; __halt_compiler(); ?>` seguito da LF (byte 0x0A) |
| Nonce | 12 byte |
| Tag GCM | 16 byte |
| Ciphertext | Lunghezza del contenuto originale |

Il nome casuale deriva da 32 byte di `random_bytes()`, rappresentati in esadecimale con estensione `.php` nello storage gestito. Il lettore verifica intestazione, dimensioni, autenticazione GCM e SHA-256 del contenuto originale rispetto al metadata DB; gli errori non autorizzano la restituzione del ciphertext o un fallback pubblico. Lo storage esterno configurato salva invece blob in chiaro (`.blob`) e richiede una root privata fuori dalla webroot, con verifica SHA-256. Anche i video locali MP4 sono in chiaro, in root privata esplicita, per consentire streaming limitato ([ProtectedVideoStorage](../component/administrator/src/Infrastructure/ProtectedVideoStorage.php)). In entrambe le modalità i controller verificano i diritti di accesso; la cifratura a riposo non sostituisce ACL, HTTPS o sicurezza dell'hosting. Durante la lettura dei file cifrati lo stream `php://temp/maxmemory:1048576` può usare la directory temporanea PHP: proteggerla da accessi non autorizzati.

SHA-256 è usato anche per fingerprint, integrità, snapshot e idempotenza; non è cifratura e un digest non autenticato non prova autenticità contro chi può modificare anche il digest. [CourseAnnouncementConsent](../component/administrator/src/Application/CourseAnnouncementConsent.php) genera token con 32 byte casuali e conserva SHA-256 per conferma/disiscrizione; [CategoryReassignmentService](../component/administrator/src/Application/CategoryReassignmentService.php) usa HMAC-SHA-256 con secret Joomla per il token di revisione. I confronti sensibili usano `hash_equals()`. Queste primitive non costituiscono una firma digitale degli attestati.

**Backup e recupero:** conservare database e storage come coppia consistente, risorse grafiche storiche referenziate e copia protetta del secret Joomla, separata da copie accessibili dei file cifrati; non registrare il secret in log, repository o export pubblici. Un cambio o perdita del secret rende il ciphertext precedente non decifrabile con la nuova configurazione; una compromissione richiede valutazione dell'esposizione anche dei backup. Conservare separatamente gli originali dei materiali didattici, comprese le versioni pubblicate, e i riferimenti necessari al ripristino: non sono ricostruibili dagli hash. Per gli attestati vale il contratto approvato in [CERTIFICATE_RECOVERY_ARCHITECTURE_1.0.0.md](CERTIFICATE_RECOVERY_ARCHITECTURE_1.0.0.md): recupero dagli snapshot e dalle risorse verificabili con la configurazione corrente, senza nuova emissione, senza promessa di identità binaria. Consultare lo stato effettivo dei lotti CERT e le evidenze di test prima di considerare disponibile una procedura massiva.

Per la 1.0.0 non si introduce una chiave indipendente, un keyring, un formato multialgoritmo o una rotazione/ricifratura generale. Questo riferimento descrive il formato esistente, non una promessa di compatibilità futura: una futura evoluzione dovrà distinguere il formato legacy da quello nuovo e prevedere una migrazione verificata, con disponibilità della chiave originale o degli originali dei documenti. Le procedure di recupero non annullano una precedente divulgazione dei dati.

## 4. Procedure riproducibili (versionate dalla commit SHA)

Per ciascuna operazione registrare **SHA del commit, versione manifest, run CI, ambiente Joomla/PHP/DB, evidenza prima/dopo e risultato osservato**. Le procedure sotto sono controlli di manutenzione, non test manuali già eseguiti.

### A. Controllo sorgenti, package e regressioni prima di una PR

Da una checkout locale *pulita* sul commit da verificare, con Python 3 e le dipendenze dichiarate dal progetto:

```sh
python3 tools/build.py
python3 tools/check.py
python3 tools/functional_audit.py --check
python3 tests/requirements-status.py
```

Verificare che il nome e la versione nel report di build corrispondano a `packages/pkg_jlms.xml`, che i 12 componenti siano presenti e che il gate `functional_audit.py --check` non segnali drift nel CSV/JSON. Per un aggiornamento della **classificazione funzionale**, modificare prima il registro dei criteri con motivazione e sorgenti, poi eseguire `python3 tools/functional_audit.py --sync`, esaminare il diff dei file generati e infine `--check`. Non editare a mano un report generato.

### B. Verifica integrata e download del package

Aprire una PR con milestone 1.0.0, label di priorità e sezioni obbligatorie, inclusi i comportamenti Joomla da provare. Su candidato runtime, attendere preflight, Chromium e le due coppie di integrazione CI documentate in [`CI_POLICY.md`](CI_POLICY.md); su PR solo documentale la suite può essere ridotta. L'esito va riferito al **commit HEAD verificato**, non a una PR successivamente modificata.

Dall'interfaccia Actions scaricare `JD-Learn-<version>-dev`, estrarre il contenitore, verificare `SHA256SUMS.txt` contro lo ZIP interno e installare soltanto il package `pkg_jlms` in un sito Joomla di prova. Non pubblicare nel feed stabile le versioni di sviluppo.

### C. Backup, upgrade e rollback in ambiente di prova

Consultare anche [la procedura JOO-01/03/05](JOO_INSTALL_RECOVERY_PERFORMANCE.md): la disinstallazione conserva le tabelle didattiche, ma non garantisce la conservazione di file e configurazioni nativi; il ripristino richiede un backup coerente.

1. Registrare versione e stato dei plugin, esportare **database e file**, incluse le directory private gestite; custodire i backup fuori dalla directory servita dal web. Definire un punto di ripristino prima di iniziare.
2. Installare il **package completo**, mai singoli child ZIP in ordine arbitrario. Verificare manifest, schemi, task Scheduler, privacy, provider attivi e configurazioni senza riabilitare automaticamente plugin disattivati.
3. Provare corso pubblicato, iscrizione, aula, progressi, anteprima e attestato contro i dati preesistenti. Annotare risultati ed errori in `docs/QA_TESTBOOK.md` e nel gate release.
4. Se l'upgrade non è recuperabile, ripristinare **database e filesystem come coppia consistente** dal backup, quindi verificare un campione di iscrizioni, contenuti e attestati. Non tentare un downgrade selettivo dello schema, né cancellare tabelle manualmente.

Consultare [procedura di rilascio](RELEASE_PROCEDURE.md) e [update server](JOOMLA_UPDATE_SERVER_1.0.md) per le verifiche FTPS/TLS, il feed e il gate stabile **non ancora autorizzato**.

### D. Scheduler e troubleshooting senza perdita di dati

Il modulo nativo mostra i campi della pianificazione una volta sola. Per le routine JD Learn il limite di elementi per esecuzione appartiene ai parametri della routine e non cambia l’intervallo. Per verificare la configurazione senza elaborare dati, salvare il task come disabilitato e riaprirlo.

In Joomla amministrazione controllare il plugin `task/jlms`, il task preconfigurato, la sua abilitazione, le date ultima/prossima esecuzione e l'invocazione del Scheduler nativo. Seguire [`MAIL_SCHEDULER_SETUP.md`](MAIL_SCHEDULER_SETUP.md) per test di recapito, code, errori e riconciliazione. Non dichiarare completato un invio dal solo trigger; verificare il risultato dei worker e il template core.

Per errori 403/404 su corsi o materiali: controllare identità, ACL Joomla, stato corso e versione, finestra, iscrizione e proprietario; **non modificare** gli ACL per “risolvere” un record inesistente. Per player video: verificare provider abilitato, consensi, policy iframe, configurazione CSP e disponibilità remota senza inserire token nei log. I nuovi PDF attestato usano la sottocartella certificates/ della root protetta; nessuna migrazione automatica. I loghi storici sono risorse raster in chiaro identificate dal checksum e incluse nel backup; non sovrascriverle. La diagnostica di integrità degli attestati verifica localmente lo stato dei PDF e degli snapshot su richiesta, senza mutare i file né rigenerare documenti automaticamente. Per attestato PDF in attesa: controllare worker, stato elaborazione, logo e formato supportato, output protetto e errori di filesystem; non esporre il PDF in una directory pubblica. Per upgrade fallito: preservare log/backup e ripristinare la coppia DB/file come sopra.

## 5. Controllo di versione del riferimento

Questo documento rappresenta **0.73.25-dev**, non un contratto universale per ogni futura versione. A ogni modifica di manifest, contratto provider, nomi di tabella, command-line, scheduler o formato di backup, aggiornare qui le sezioni interessate nella **stessa PR** e aggiungere un test del collegamento, del contratto o del comando. I risultati di CI non sono accettazione manuale Joomla né evidenza di pubblicazione 1.0.0.

**Guardia amministrativa per tutte le procedure:** verificare ACL, token CSRF dei form Joomla e stato del componente prima di ripetere una mutazione; non riprodurre automaticamente richieste POST che potrebbero essere state completate.


## Recupero massivo attestati (CERT-H)
Il job engine persiste preview, modalità, scope, checkpoint e audit, con lease fenced e limite di cinque documenti per esecuzione Scheduler. L'anteprima deve essere confermata dall'interfaccia amministrativa del secondo lotto; non abilitare job senza verifica di scope, revisione, autorizzazione e token CSRF.

## Protezioni EDGE-12/13/14

Il componente verifica identità del provider e revisione del grant; Stream richiede una scadenza compatibile con il termine di accesso. I riferimenti nativi mancanti chiudono la fruizione e generano diagnostica aggregata. L'identità Joomla non è associata per email: storico e attestati restano legati all'identificativo originario. Upgrade e vincoli referenziali preservano dati e personalizzazioni.
