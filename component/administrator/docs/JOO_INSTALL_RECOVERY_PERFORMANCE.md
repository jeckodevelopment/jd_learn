# JOO-01/03/05 — installazione, recupero e prestazioni

## Installazione e aggiornamenti

Installare sempre il package completo `pkg_jlms` mediante Joomla, mai il solo componente. Il preflight verifica Joomla 6, PHP 8.3+ a 64 bit, libreria, database supportato e prefisso. Il manifest registra il feed HTTPS; il workflow di preparazione e pubblicazione controllata è descritto in `RELEASE_PROCEDURE.md` del repository. Nessuna pubblicazione della stabile è implicita nel collaudo.

## Disinstallazione e recupero

La rimozione nativa conserva le tabelle didattiche: non esegue DROP o una cancellazione definitiva. Joomla può rimuovere codice, plugin, registrazioni di estensioni, ACL native e directory del package; non presumere che tutti i file o le configurazioni rimangano sul disco. Una disinstallazione non è una strategia di backup né un ripristino completo del sito. La cancellazione definitiva è un'operazione amministrativa distinta e intenzionale secondo la politica del titolare, mai automatica durante uninstall.

1. Mettere il sito in manutenzione, fermare Scheduler e altri worker, assicurarsi che non vi siano operazioni pendenti. Inventariare versione del package, plugin, ACL, override, storage protetto, risorse grafiche e configurazione. Conservare il database e tutti i file del sito, comprese root private esterne, configurazione Joomla e chiavi/segreti necessari, come un unico punto coerente. Proteggere e custodire i segreti separatamente; non inserirli in log o repository.
2. Verificare che il backup sia leggibile e ripristinabile su un clone isolato; registrare checksum, data e versione. Disabilitare invii e accessi a servizi reali sul clone. Non eseguire prove distruttive in produzione.
3. Installare/aggiornare il package completo. Se l'upgrade fallisce, conservare diagnostica redatta e non effettuare downgrade SQL selettivo. Ripristinare insieme database, filesystem e configurazione dello stesso punto di recupero.
4. Sul clone controllare ACL, plugin, override, iscrizioni, progressi, tentativi e risultati, documenti protetti, logo storico e download autenticato. Riconciliare code/lease e notifiche prima di riattivare i worker. La CI verifica un dump/ripristino reale con perdita controllata di PDF e logo, e la disinstallazione nativa con conservazione dei record didattici. Non prova il backup specifico dell'hosting.

## Prestazioni e collaudo

Il componente usa elenchi e pagine limitate, query per proprietario e per corso/versione, indici per report e claim delle code, elaborazioni asincrone per i flussi supportati e letture aggregate. I video remoti sono serviti dal provider, non rilanciati da PHP; il video locale mantiene le limitazioni documentate della consegna PHP. I dati personali non entrano in cache pubbliche: le regressioni HTTP verificano no-store e isolamento tra account. Non indebolire ACL o revoca per ottimizzare.

La prova `tests/joo05-scale.php` usa le tabelle reali del database disposable già predisposte da `tests/database.php`, con 500 corsi, 10.000 soggetti distinti e 100.000 iscrizioni, inclusi corsi popolari. Verifica EXPLAIN per dashboard/report, paginazione disgiunta e assenza di record altrui; annulla tutte le inserzioni. Non misura utenti HTTP simultanei né promette una capacità dell'hosting.

Prima del rilascio, eseguire il profilo approvato della sezione 17.4: 300 studenti attivi per 60 minuti, 500 per 10 minuti, carico progressivo e oltre soglia; mix 60% video, 20% quiz, 15% navigazione, 5% completamenti. Dichiarare ambiente (Joomla/PHP/DB, CPU/RAM, storage, limiti worker, cache/sessione, provider, rete). Misurare p50/p95/p99, errori e timeout, CPU/RAM, connessioni e lock, query lente, backlog; confrontare cache fredda/calda e controllare integrità e isolamento dopo il carico. Obiettivi p95: pagine 1,5 s, salvataggi 800 ms, consegna quiz 2 s; errori inattesi sotto 1%, zero perdite/duplicazioni confermate o esposizioni. Registrare risultati, non semplici configurazioni, nel testbook. La verifica del sito reale è separata dall'implementazione software e dai test CI.
