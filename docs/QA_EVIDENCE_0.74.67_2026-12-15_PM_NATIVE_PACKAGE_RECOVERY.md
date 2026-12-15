# JOO-03 — installazione, aggiornamento, rimozione conservativa e ripristino Joomla

15 dicembre 2026. Runtime JD Learn 0.74.67-dev dal commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703); ZIP SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Ambienti Joomla sintetici, posta disattivata, nessun intervento su produzione, feed o core Joomla.

## Disinstallazione effettiva e reinstallazione

- Copia separata del clone della prova materiali (Joomla 6.2.1 / MariaDB 11.8.9), senza modificare il punto di ripristino sorgente. Acquisito snapshot iniziale di corsi, versioni, iscrizioni, progressi, allegati, documenti attestato, audit e coda: SHA-256 `611ba18cb2b21e6abf92ff38792e3bb33ab5164dd1e24efd92ffbcf48ed73c23`; snapshot applicativo di file e legami, attestati e task mail `72df02296a5952bc6a1cfe8c6b37a3d73fb64ec86e96830b2667f3589c3ee409`.
- **Joomla CLI extension:remove**, riferito soltanto al package JD Learn della copia: «Extension removed!» e nessuna riga package installata. Mentre il package è assente, gli otto gruppi di dati applicativi coincidono con lo snapshot iniziale. Non è un upgrade in-place. La [guida installata](JOO_INSTALL_RECOVERY_PERFORMANCE.md) dichiara che questa rimozione conserva i dati, non sostituisce un backup e non esercita la cancellazione definitiva delle risorse.
- **Joomla CLI extension:install**, con lo stesso ZIP ufficiale: «Extension installed successfully», package di nuovo presente e manifest 0.74.67. Entrambi gli snapshot coincidono byte per byte con l’inizio: anche file protetto, versione assegnata, stato dei documenti e task email disabilitato. Nessun invio o accodamento.

## Prove integrate

- [Installazione pulita della candidata e avvio del componente](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md), poi [upgrade .52 → .67 nativo e rollback a freddo con materiali privati](QA_EVIDENCE_0.74.67_2026-12-15_PM_MATERIAL_LIFECYCLE.md). Ripristinati insieme database, filesystem/configurazione e storage, stesso hash per materiale e associazioni storiche.
- [Ripristino a freddo del clone con PDF storici](QA_EVIDENCE_0.74.67_2026-12-15_NARROW_AND_COLD_RESTORE.md): dati e file nuovamente byte-identici. [Reinstallazione in-place e aggiornamento .66 → .67](QA_EVIDENCE_0.74.67_2026-12-15_NATIVE_REINSTALL_AND_LOCALE.md) integra la verifica dei comandi e del pacchetto Joomla.

**Esito:** superati installazione/upgrade e backup/ripristino con disinstallazione conservativa nel perimetro JOO-03. Non certifica servizi di backup di un particolare hosting, storage remoto, procedure di rilascio o pubblicazione dell’update server. Nessuna cancellazione definitiva dei dati di un sito.

## Riscontri supplementari su package e backend

- Lo ZIP verificato include 12 sotto-pacchetti e, nel componente, 60 pagine Help HTML. Presenti le guide di installazione, recupero, Cloudflare Stream, HTML5, editor, ACL e notifiche. Questo controllo di inventario non sostituisce la revisione delle ancore o la prova operativa di tutti i manuali.
- **Courses → Filter Options → Teacher**: etichetta e segnaposto localizzati (Teacher / Select teacher), scelta del docente sintetico restituisce il solo corso assegnato; aggiungendo **Unpublished** nessun risultato, **Clear** ripristina le otto righe. Nella categoria figlia della banca domande, il link al conteggio delle **2** non pubblicate apre **Question bank** con quella categoria e stato, esattamente due bozze. Evidenza supplementare, non nuova accettazione CORE-20/SCR-13.
- Prima della scadenza dell’istanza di collaudo, disabilitati i sei account sintetici creati nella sessione e verificata l’outbox vuota, task di invio mai eseguito. Nessun account reale alterato.
