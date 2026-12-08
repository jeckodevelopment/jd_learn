# Riconciliazione ACL-DET-04 — 8 dicembre 2026

## Esito implementativo

ACL-DET-04 è chiuso nel perimetro software 1.0.0. La ricognizione collega i task autorizzati di **33 controller** (120 task), le due allowlist delle viste `DisplayController` e i task ereditati del form Docente ai permessi e agli asset Joomla, al controllo applicato nel controller/servizio/model e alle relative prove. La matrice contiene inoltre i confini delle query amministrative e studente, dei roster, dei materiali/video, degli attestati e dell'esportazione Privacy.

Il gate `tests/acl-det-04-matrix.py`, invocato da `tools/check.py`, impedisce che una nuova azione o vista Joomla resti fuori dalla matrice. Verifica anche che le capability `jlms.*` dichiarate siano presenti in `access.xml` e compaiano nelle fonti di autorizzazione indicate; controlla che ogni fonte/test esista e che i test siano agganciati alla CI o al preflight. Le regressioni Joomla/HTTP elencate nella matrice coprono accesso diretto e ID modificati, paginazione/query, privacy export per subject e download/stream di risorse protette.

L'audit conferma che il core 1.0.0 non espone un controller o task per export roster CSV e report aggregati: il dashboard report è fuori scope nella `RELEASE_SCOPE_MATRIX.md`. L'export personale previsto passa invece dall'evento nativo Joomla Privacy e resta limitato all'utente/subject richiesto. Questa delimitazione evita di trattare un'operazione non distribuita come un endpoint da autorizzare.

## Evidenze e limiti

- [Matrice permessi e test](ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv): task e viste, capability, asset, parent/owner, query, export, file e ruoli.
- [Gate della matrice](../tests/acl-det-04-matrix.py): copertura esatta delle allowlist, riferimenti, capability e wiring CI.
- Prove di servizio su Joomla disposable: `joomla-editor-access.php`, `joomla-learning.php`, `joomla-roster.php`, `joomla-enrollment-state.php`, `joomla-quiz-attempts.php`, `joomla-quiz-authoring.php`, `joomla-teachers.php`, `joomla-pathways.php`, `joomla-smoke.php` e relativi test HTTP di aula, quiz, materiali, video, attestati e privacy.
- Il gate strutturale fissa il dispatch dei controller; le prove HTTP verificano i flussi inclusi nei rispettivi test. La matrice non dichiara test E2E combinatori su ogni possibile configurazione ACL, gruppo Joomla o plugin di terze parti.
- SEC-P1 e SEC-P5, penetration test/revisione esterna e decisione di rilascio sono gate separati: questo esito non è certificazione OWASP né accettazione del sito installato.

## Collaudo Joomla separato

**AC-49 — ruolo, URL diretti e richieste manipolate.** Su un'installazione di prova creare corso A e B, un editor delegato al solo scope di A, un docente assegnato, uno studente iscritto ad A e uno studente estraneo. Verificare che elenco, totali e pagine dell'editor non includano B; provare GET/POST diretti a modifica, lifecycle, roster e contenuti di B con ID di A/B sostituiti. Inviare una selezione bulk mista con un record negato: nessun elemento deve cambiare. Il docente non deve ottenere gestione backend per la sola assegnazione; lo studente estraneo non deve leggere aula, tentativo o materiale dello studente iscritto.

**AC-61 — query, esportazione e risorse.** Come gestore con `core.manage` ma senza `jlms.audit.view` verificare diniego della coda globale; assegnare `jlms.audit.view` e ripetere, controllando la proiezione redatta. In `com_privacy` richiedere l'export di uno studente: deve contenere soltanto i dati del subject richiesto, senza segreti, token, dati di altri iscritti o answer key riservate. Provare URL diretti per allegato, stream MP4 e PDF attestato con utente proprietario, estraneo, guest e amministratore; controllare revoca dell'accesso, HEAD/Range e `Cache-Control`. L'export roster e i report aggregati non sono disponibili nel perimetro 1.0.0.

**Stato AC-49/AC-61: In attesa sul sito Joomla.** La CI non viene registrata come esito di collaudo umano.
