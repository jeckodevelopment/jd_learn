# REL-03/04 — Consegna e responsabilità

## Indice delle guide

| Destinatario | Documento |
| --- | --- |
| Amministrazione | [Manuale IT](../component/administrator/help/it-IT/manual.html) e [EN](../component/administrator/help/en-GB/manual.html); installazione [IT](INSTALLATION.md) e [EN](INSTALLATION.en.md) |
| Autore/docente | [Manuale IT](manuals/teacher.it.md) e [EN](manuals/teacher.en.md) |
| Studente | [Manuale IT](manuals/learner.it.md) e [EN](manuals/learner.en.md) |
| Personalizzazione | [Override e CSS](FRONTEND_CSS.md); [permessi](ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv) e [ruoli editoriali](EDITOR_PERMISSIONS.md) |
| Operazioni | [Task ed email](MAIL_SCHEDULER_SETUP.md), [storage](MATERIALS.md), [video e provider](VIDEO.md), [diagnostica](PERF11_OPERATIONS_HEALTH_1.0.0.md), [risoluzione problemi IT](TROUBLESHOOTING.md) e [EN](TROUBLESHOOTING.en.md) |
| Manutenzione | [Procedura di rilascio, aggiornamento e recupero](RELEASE_PROCEDURE.md), [installazione e recovery](JOO_INSTALL_RECOVERY_PERFORMANCE.md), [dossier della candidata](REL_01_02_CANDIDATE_DOSSIER_1.0.0.md) |

Il pacchetto Joomla è `pkg_jlms-X.Y.Z.zip`; non installare lo ZIP delle guide.
La preparazione senza pubblicazione produce lo ZIP Joomla, il checksum dedicato,
il feed, il changelog XML e `JD-Learn-X.Y.Z-documentation.zip`. Quest'ultimo
contiene un indice, le guide principali IT/EN, le tavole accessibili, la nota
versionata e un manifesto con commit, SHA-256 del pacchetto e digest dei membri.
L'archivio include le guide di tutti i 27 flussi core della matrice DOC-08 e i
rimandi operativi diretti dei manuali docente e studente, raggiungibili anche
dall'indice di consegna senza connessione. I rimandi al testbook, alle evidenze
QA e ad altri materiali di sviluppo restano riferimenti al repository, non
contenuto del manuale offline.

Il record DOC-10 lega anche l'archivio documentale alla candidata esatta.
L'eventuale pubblicazione stabile, **solo dopo le approvazioni esistenti**,
verifica ZIP, changelog e archivio pubblico prima di promuovere il feed. Non si
modificano l'installabile, gli URL dei client Joomla, le protezioni di rilascio
o il processo di approvazione. Una build riproducibile non attesta installazione
o ripristino in produzione.

## Chi è responsabile di cosa

| Confine | Responsabilità | In caso di errore |
| --- | --- | --- |
| Account e livelli Joomla | Joomla possiede utenti, autenticazione, gruppi e livelli; JD Learn applica quelli correnti ai propri corsi e permessi | Una revoca ferma accesso e azioni successive, ma non cancella lo storico. L'iscrizione non modifica gruppi o livelli. |
| Abbonamenti e vendita | L'estensione commerciale gestisce incassi, sottoscrizioni e assegnazione/revoca del gruppo; JD Learn non incassa e non accredita accessi in risposta a un pagamento | Se un'operazione non aggiorna un livello Joomla, non presumere un acquisto riuscito dal semplice stato dell'iscrizione; riconciliare il gruppo nell'estensione commerciale. |
| Fruizione, valutazione e attestati | JD Learn governa aula, avanzamento, quiz, completamento e attestati a partire da accesso e storico server | Un errore tecnico non concede credito; un errore temporaneo del PDF non genera un documento alternativo o pubblico. |
| Video | I provider o lo storage locale consegnano il media; JD Learn decide se esporre il player e se accettare risultati, applicando le regole del corso | Se il provider non è disponibile non viene rilasciata una sessione player e non si scrivono progressi o completamenti. Se il consenso o l'accesso è negato, non si rilassa la policy per tentare un fallback. |
| Hosting e privacy | Il gestore presidia impostazioni, segreti, storage, backup, Scheduler e SMTP; il titolare gestisce informativa, CMP e conservazione | Non aprire materiali o attestati per risolvere guasti; verificare la configurazione sul clone. Un invio incerto non è un via libera a un nuovo invio alla cieca. |

## Riscontri software e verifiche reali

- `tests/joomla-video.php`: adapter assente → nessun player, progresso o
  completamento; un'identità estranea resta negata. Il test usa un registro
  vuoto e non genera traffico verso i provider.
- `tests/joomla-enrollment-state.php` e `tests/preassignment-http.py`: le
  operazioni JD Learn conservano i gruppi nativi anche dopo revoca/ripristino.
- `tests/joomla-smoke.php`: trasporto email simulato, backoff con errore
  minimizzato e nessun nuovo invio per esito incerto.
- `tests/joomla-teaching-rules.php`: indisponibilità dello storage o di una
  risorsa dello snapshot mantiene protetto lo storico PDF e limita i tentativi.

AC-93: sulle guide effettivamente consegnate verificare anche versione in
Gestione estensioni, installazione/aggiornamento e ripristino. AC-25/30/63:
verificare separatamente Joomla e l'estensione abbonamenti eventualmente scelta,
revoca in sessione e comportamento dei provider reali. Lo scope non include
implementare vendita, sincronizzazioni commerciali o aggiungere provider.
Non sono dichiarati prove reali, pubblicazione o via libera alla stabile.
