# Attestati 1.0.0 — consolidamento storage e recuperabilità

**Decisione approvata dal maintainer: 3 dicembre 2026.** Addendum normativo a [CERTIFICATES_1.0.0.md](CERTIFICATES_1.0.0.md) e al [piano PR 1.0.0](STABLE_1.0.0_PR_PLAN.md). In caso di contrasto sulla collocazione dei PDF e sulle risorse grafiche prevale questo addendum. Non attesta implementazione né collaudo; non riapre CERT-02/04.

## Contratto architetturale

- Mantenere emissione idempotente nel database al completamento valido, snapshot storici, seriale stabile e stato pending_render. Il primo download autorizzato materializza il PDF, lo persiste e porta il documento a ready; i successivi servono il file salvato, previa autorizzazione e integrità.
- Collocare i nuovi PDF esclusivamente nella sottodirectory certificates/ della root protetta: media/com_jlms/private/certificates/ in modalità automatica, oppure <material_storage_root>/certificates/ nella modalità esterna. Creazione automatica e validazione del percorso; mantenere cifratura AES-256-GCM/guardia PHP nella modalità automatica e protezioni della modalità esterna. Nessun nuovo parametro per la directory.
- Non spostare né modificare i materiali didattici esistenti. Nessuna migrazione automatica o massiva dello storage preliminare, né obbligo di lettura legacy dei PDF nel vecchio percorso; nessuna eliminazione automatica dei vecchi file. Avvertire gli amministratori delle installazioni preliminari che i PDF precedenti possono richiedere recupero esplicito dagli snapshot. Non alterare emissioni, seriali o date.
- Copiare il logo raster validato all'emissione in media/com_jlms/certificate-resources/logos/, come risorsa immutabile in chiaro sul filesystem, con nome derivato da SHA-256 ed estensione validata. Nessun BLOB nel DB, nessuna cifratura del logo. Deduplicare il contenuto identico, non sovrascrivere una risorsa esistente; limitare formati, dimensione e risoluzione, rifiutare traversal, symlink, file eseguibili e sorgenti remote. Consentire soltanto lettura della risorsa validata; verificare checksum prima del rendering. Snapshot contiene riferimento e checksum. Nessun logo significa snapshot esplicito senza logo.
- Un logo storico non disponibile o non verificabile non va sostituito silenziosamente con quello corrente. Per gli attestati preliminari privi di checksum storico, diagnosticare la ricostruibilità e documentare il limite: il logo originale potrebbe non essere recuperabile. Non fingere identità storica. Conservare risorse referenziate nei backup e durante cleanup/upgrade.

## Diagnostica e recupero (CERT-08, con CERT-03/05/06)

Nella diagnostica del componente introdurre una sezione integrità attestati, con conteggi e risultati paginati: ready integro, file mancante, checksum incongruente, errore di decifratura/autenticazione, storage non disponibile, snapshot/risorsa non utilizzabile, pending_render e revocato separati. La verifica è non mutativa rispetto a emissioni e PDF. Non attribuire automaticamente un errore di decifratura a cambio chiave. Non divulgare segreti, path assoluti o dati personali nei log. Un guasto generale di storage non è autorizzazione a rigenerare.

Tre azioni distinte, con ACL fresca (core.manage e jlms.certificates.manage), POST/CSRF per mutazioni, motivazione, conferma esplicita e anteprima dell'ambito:

1. Recupero puntuale di un PDF ready non utilizzabile, consolidando la rigenerazione esistente.
2. Recupero massivo selettivo dei soli PDF ready mancanti, corrotti o non decifrabili, ricontrollando lo stato prima dell'esecuzione.
3. Rigenerazione massiva completa dei PDF ready già materializzati, anche integri, esplicitamente selezionata. Escludere pending_render e revocati dalle azioni massive; non creare nuove emissioni.

Le operazioni massive utilizzano Joomla Scheduler: job persistito con scope definito, lotti limitati, lock/lease, avanzamento, retry limitati, ripresa dopo interruzione, esiti individuali e riepilogo. Verificare autorizzazioni e validità del job anche all'esecuzione; ricontrollare stato, revisione, revoca e snapshot per ogni documento. Nessun timeout lungo nella richiesta amministrativa, nessun job concorrente che sovrascrive lo stesso documento. Gli errori individuali non cancellano i risultati validi.

Rigenerare esclusivamente da snapshot e risorse storiche verificabili. Conservare ID attestato/documento, seriale, data emissione/completamento, dati dello studente e versione del corso; nessuna nuova mail o iscrizione. Scrivere e verificare un nuovo asset protetto prima della sostituzione atomica del puntatore; rollback su errore, incremento revisione tecnica e audit con operatore, motivo, vecchio/nuovo riferimento e checksum. Non cancellare implicitamente l'asset precedente. Non garantire identità binaria: SHA-256 verifica integrità, non ricostruisce il PDF. Un documento irrecuperabile resta segnalato senza sostituzione arbitraria.

## Cambio del secret e backup

Mantenere la derivazione della chiave dal secret Joomla nella 1.0.0. Se il secret cambia o va perso, il recupero degli attestati deve funzionare con la configurazione corrente purché snapshot, risorse grafiche e storage di destinazione siano disponibili. Non promettere il recupero di allegati didattici cifrati non ricostruibili. Backup e restore includono database, storage privato, loghi immutabili e secret Joomla protetto separatamente; verificare checksum, titolarità, audit e recuperabilità su installazione disposable. La rotazione/ricifratura generale delle chiavi dello storage, una chiave indipendente, S3 e la migrazione dello storage preliminare sono fuori da questo lotto.

## Lotti implementativi e criteri di uscita

| Lotto | Priorità | Requisiti | Esito da verificare |
|---|---|---|---|
| CERT-E | P1 | CERT-03/05/08 | Nuovi PDF in sottocartella dedicata in entrambe le modalità; ACL, protezioni e altri materiali invariati; nessuna migrazione. |
| CERT-F | P1 | CERT-03/08 | Logo storico immutabile in chiaro, deduplicato e verificato; logo cambiato/rimosso non altera snapshot; errori fail-closed. |
| CERT-G | P1 | CERT-06/08 | Diagnosi non mutativa e recupero puntuale di file mancante, alterato, non decifrabile; errore generale storage distinto. |
| CERT-H | P1 | CERT-08 | Scheduler e job riprendibili: recupero selettivo e rigenerazione completa, concorrenza, ACL, audit, nessuna duplicazione. |
| CERT-I | P1 | CERT-03/05/08 | Backup/restore, secret cambiato, risorse disponibili/non disponibili, regressioni HTTP, IT/EN e guida amministrativa. |

Scenari di accettazione da riportare nel QA_TESTBOOK con le PR implementative: nuovo corso con logo A, emissioni prima e dopo cambio a B e primo download tardivo; verificare una copia per checksum, rendering storico e integrità. Provare entrambe le root, download di altro studente e anonimo, upgrade e accesso ai materiali non modificati. Simulare su sito disposable file mancante, alterazione, cambio secret, storage non scrivibile, logo storico mancante, job interrotto/ripreso, doppio avvio, revoca durante job, revoca ACL, audit fallito e restore completo; confrontare seriali, snapshot, revisioni, checksum e outbox. Nessuna prova dichiarata superata da questo addendum.

## Stato

Decisioni approvate; implementazione e accettazione pendenti. Integrare i nuovi criteri atomici nel registro funzionale e sincronizzare matrice/report generati prima dei lotti runtime, dopo riconciliazione delle PR CERT-03 e CERT-08 concorrenti. Nessuna promozione di stato o incremento di percentuale dovuto alla sola approvazione documentale.

## CERT-I — prima tranche candidata

La fixture Joomla disposable cambia il secret solo nella configurazione in memoria, verifica il rifiuto del vecchio PDF, esegue il recupero selettivo e verifica il nuovo asset con la chiave corrente, gli snapshot, il seriale, il logo storico e la conservazione del ciphertext precedente. Ripristina il secret originale e rigenera il PDF di fixture prima delle prove di backup. Non modifica configuration.php e non esegue rotazioni su siti reali. CI e riconciliazione del criterio key_change_recovery in attesa.

Per gli amministratori: prima di ogni intervento conservare un backup coerente di DB, storage privato, loghi storici e secret. Se il secret è cambiato e non è recuperabile, verificare la disponibilità degli snapshot e dei loghi, aprire Diagnostica attestati, esaminare le anomalie di autenticazione e confermare il recupero selettivo per l'ambito interessato. Verificare lo stato del job Scheduler e il download autorizzato. Non sostituire i loghi mancanti con quelli correnti; ripristinarli dal backup. Gli allegati cifrati non ricostruibili richiedono il secret originale o una copia leggibile indipendente.

Il test di cambio secret è limitato al processo CI isolato: il ripristino in memoria avviene anche in caso di eccezione.

## CERT-I — seconda tranche candidata

La PR #1235 è integrata (CI #47346055266, quattro job verdi): il recupero con secret differente è verificato su Joomla disposable. La riconciliazione del criterio resta separata. La seconda tranche esercita la diagnosi e il rifiuto della rigenerazione puntuale e massiva con PDF e logo storico mancanti, conservando integralmente il documento. Estende AUT-04 alla copia, rimozione e ripristino del PNG storico insieme a SQL e PDF cifrato, confrontando i checksum. Il secret dell'installazione disposable resta invariato durante AUT-04; il backup del secret reale deve essere conservato separatamente e protetto. Nessun collaudo di produzione dichiarato.

## CERT-I — regressione HTTP conclusiva candidata

La PR #1236 è integrata (CI #47355703741, quattro job verdi). La regressione finale verifica l'apertura reale della diagnostica e del dettaglio dei job storici attraverso HTTP; corregge la chiamata alla API Joomla di traduzione dello stato del job. I cataloghi runtime IT/EN contengono già le chiavi di diagnostica e recupero massivo. La riconciliazione del criterio key_change_recovery resta separata; l'accettazione manuale Joomla non è dichiarata.

## CERT-I — chiusura software

Le PR #1235, #1236 e #1237 sono integrate con CI complete verdi (#47346055266, #47355703741, #47367408587). Il criterio CERT-08/key_change_recovery è riconciliato come implementato. Il collaudo manuale Joomla reale rimane pendente, compresa la matrice ACL/ruoli CERT-06.
