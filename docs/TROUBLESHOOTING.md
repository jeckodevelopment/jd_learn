# Risoluzione dei problemi

Guida operativa per amministratori e docenti JD Learn. Le procedure iniziano con controlli in sola lettura e rinviano alle guide di dettaglio. Non disattivare ACL, CSRF, CSP, scansione dei file o protezioni dei contenuti; non modificare direttamente il database per forzare uno stato.

## Prima di intervenire

1. Annotare versione JD Learn, Joomla, PHP e database, ora, lingua, ruolo e vista/operazione interessata.
2. Riprodurre il problema con un account di prova dello stesso ruolo; non usare dati personali reali.
3. Consultare il log Joomla vicino all'evento. Conservare solo il messaggio necessario, rimuovendo token, indirizzi, URL firmati e dati degli utenti.
4. Eseguire prima i controlli in sola lettura e confrontare il risultato con le guide collegate.
5. Dopo una correzione ripetere lo stesso scenario e verificare che iscrizioni, progressi e versioni pubblicate siano invariati.

## Email, SMTP e Scheduler

**Il task termina con errore o codice 5.** Il codice del task segnala un esito negativo ma non prova che SMTP abbia rifiutato il messaggio. Verificare separatamente l'ultima esecuzione Scheduler, il plugin/task abilitato, la categoria diagnostica della Coda email e la configurazione del trasporto Joomla. Per la categoria modello, controllare il template della lingua della riga e i nomi dei placeholder canonici; per la categoria trasporto, consultare i log SMTP autorizzati senza copiarne credenziali o indirizzi nella segnalazione. Riferimento: [configurazione e diagnosi email](MAIL_SCHEDULER_SETUP.md).

**Un messaggio è in `sending` o l'esito SMTP è incerto.** Non rilanciare il task e non impostare manualmente `sent`. L'accettazione SMTP potrebbe essere avvenuta prima dell'interruzione. Riconciliare soltanto dopo avere verificato l'esito esterno: scegliere `retry` solo quando è confermata la mancata accettazione, il numero di tentativi lo consente e la procedura registra la nota richiesta. Non ripetere l'invio per un messaggio già accettato. La risposta positiva del task con zero record elaborati non dimostra una consegna.

**Un messaggio è `failed`.** Prima identificare la categoria registrata. Correggere il template solo per un errore di validazione del modello; per il trasporto verificare i log e le impostazioni email Joomla. Il retry manuale è ammesso solo dai comandi autorizzati per i casi esplicitamente supportati. Non riaccodare errori di trasporto o invii incerti tramite modifica SQL.

## Video e provider

**Il player non parte.** Verificare che il plugin base del provider sia installato e abilitato, che la lezione usi quel provider e che URL/ID siano del formato previsto. Controllare diagnostica locale, console e blocchi di rete del browser. La diagnostica locale non verifica account remoto, disponibilità del provider o validità di credenziali. Per Cloudflare Stream seguire [la guida specifica](CLOUDFLARE_STREAM.md); per gli altri casi vedere [Video e provider](VIDEO.md).

**La riproduzione è bloccata prima del player.** Verificare la policy di consenso e le preferenze del sito. Non disabilitare la policy per aggirare il blocco. L'anteprima deve restare priva di iframe/SDK esterni quando il consenso non è stato dato.

**La lezione video non risulta completata o la durata non coincide.** Controllare la regola di completamento pubblicata, la disponibilità del tracking e la lettura dei metadati. Un evento `ended` del player da solo non certifica il completamento server. Tenere distinta la durata editoriale da quella rilevata e non modificare il progresso nel database. Vedere [il piano sulla durata video](VIDEO_DURATION_PLAN.md).

## File, storage e materiali

**Il caricamento è rifiutato o resta in quarantena.** Verificare estensione/MIME e dimensione consentiti, spazio, directory configurate, accessibilità del processo PHP e stato della scansione obbligatoria. Se lo scanner o il socket non è disponibile, non disabilitare il controllo: consultare il log sanitizzato e la configurazione storage/scanner. Riferimento: [Materiali e storage](MATERIALS.md).

**Il download del materiale è negato.** Verificare accesso corrente al corso e alla lezione, pubblicazione, disponibilità temporale, collegamento del materiale e permessi del percorso privato. Ripetere con un account autorizzato e uno non autorizzato: il secondo deve ricevere un diniego. Non spostare asset riservati in una directory pubblica.

**Un file non viene rimosso dalla pulizia degli orfani.** Verificare l'età minima configurata, i limiti del task e se il database lo referenzia ancora. La pulizia considera solo asset registrati e orfani; non è un comando per cancellare file sconosciuti né un sostituto del backup.

## ACL, iscrizioni e visibilità

**Corso o lezione non visibili.** Controllare pubblicazione, lingua, categoria e livello di accesso, finestra temporale, stato dell'iscrizione e prerequisiti usando l'account interessato. Dopo un cambiamento ACL ripetere il controllo nella stessa sessione e in una sessione nuova. Non assegnare gruppi Joomla per forzare l'accesso.

**Un docente o un campo non appare.** Verificare pubblicazione del profilo/campo, lingua, livello di accesso del campo e associazione al corso. Un campo riservato non deve essere reso pubblico come correzione. Per le autorizzazioni editoriali fare riferimento a [Permessi editor corso](EDITOR_PERMISSIONS.md).

**Un utente senza accesso vede un materiale o un contenuto riservato.** Fermare la prova e registrare vista, ruolo, lingua, ID corso/lezione non personali e passaggi minimi. Non allegare il contenuto né provare a bypassare la protezione; inoltrare il caso come possibile difetto di autorizzazione.

## CI, installazione e aggiornamento

**Un job CI fallisce.** Aprire il run indicato dalla PR, identificare workflow e job, poi leggere dal log il primo errore utile e i passaggi immediatamente precedenti. Verificare il commit testato e se il job sia `failed`, `cancelled` o `skipped` prima di ripetere. Un job cancellato o saltato non è un esito positivo. Riferimento: [politica CI](CI_POLICY.md).

**Installazione o upgrade non termina.** Verificare manifest e versione del pacchetto interno, log Joomla e compatibilità dichiarata della build. Riprovare prima su una copia con backup ripristinabile. Non correggere lo schema direttamente: raccogliere il primo errore, versione del database e stato dello schema, poi seguire la procedura di recovery della release.

## FAQ

### Il task Scheduler è riuscito: la mail è stata consegnata?

Non necessariamente. Lo stato del task, lo stato della riga in Coda email e l'accettazione SMTP sono esiti distinti. Verificare la riga elaborata e l'esito del trasporto secondo la procedura email.

### Posso riportare a `retry` una mail `sending`?

Solo dopo avere confermato dai log del trasporto che il server SMTP non l'ha accettata, e usando la riconciliazione autorizzata con la nota richiesta. In caso di dubbio non ritentare: chiedere una verifica dell'amministratore mail.

### La schermata diagnostica conferma che il provider video è raggiungibile?

No. La diagnostica locale controlla i dati disponibili a JD Learn; non certifica account, credenziali o disponibilità remota. Verificare il player sul sito di prova senza disabilitare consenso o policy.

### Posso rendere pubblico il percorso dei materiali per risolvere un download negato?

No. Verificare prima accesso, collegamento e configurazione dello storage privato. Non spostare file riservati in percorsi pubblici.

### Un task ClamAV non disponibile può essere aggirato?

No. Se la scansione è obbligatoria, mantenere il file non pronto e ripristinare il servizio/socket configurato; non disabilitare la scansione per pubblicarlo.

### Una PR con un job annullato o saltato è verificata?

No. Controllare il commit della PR e attendere l'esito dei job richiesti dalla policy CI. `cancelled` e `skipped` vanno distinti da `success`.

## Raccolta dati per la segnalazione

Indicare build JD Learn, Joomla, PHP e database; ruolo e lingua dell'account di prova; passaggi minimi; risultato atteso e osservato; workflow/job o provider/browser coinvolto; estratto log sanitizzato. Non allegare database, file riservati, credenziali, token, indirizzi email, URL firmati o risposte degli studenti.

## Scenari e stato di verifica

Gli scenari SMTP, provider video, storage/ACL e CI sono mappati nel [testbook DOC-09](QA_TESTBOOK.md#doc-09--troubleshooting-e-faq). Le istruzioni sono supportate dalle guide operative collegate; il collaudo sui messaggi e log della candidata Joomla/SMTP/provider reale resta da eseguire e registrare prima di dichiarare superata l’accettazione manuale DOC-09.

## Schede di prova ripetibili

Usare un clone ripristinabile con corso, lezioni, asset e account **sintetici**. Non scollegare servizi di produzione. Ripetere ogni prova nella lingua del profilo e salvare l’esito positivo e quello degradato separatamente.

| Caso | Riproduzione e diagnosi | Ripristino e verifica |
|---|---|---|
| **DOC09-SMTP** | Su un trasporto di test, generare una sola nuova notifica verso una casella di prova; confrontare Scheduler, categoria della coda e accettazione SMTP. Su un clone impostare temporaneamente una porta non in ascolto e generare una notifica distinta; confrontare con un errore template della lingua di test. Non ritentare una riga dall’esito incerto. | Ripristinare il trasporto e il template originali. Verificare che un nuovo invio isolato sia accettato una sola volta e che l’errore precedente resti tracciabile. [Contratto modelli email](../tests/mail-template-variables.php). |
| **DOC09-VIDEO** | Con il consenso negato, aprire una lezione di prova per YouTube, Vimeo e Stream e controllare che non partano richieste al provider. Concedere il consenso e usare un contenuto autorizzato; confrontare con provider disabilitato o sorgente malformata. Per HTML5 usare un MP4 protetto e confrontare account autorizzato e non autorizzato. | Ripristinare plugin e consenso. Verificare playback, durata e conferma server del completamento separatamente. [Regressione provider](../tests/joomla-provider-lifecycle.php), [regressione durata](../tests/joomla-video-duration.php). |
| **DOC09-STORAGE-ACL** | Con scansione obbligatoria sul clone, usare un socket di prova indisponibile e caricare un piccolo file innocuo consentito. Deve restare non disponibile. Su un altro materiale già pronto confrontare due profili e revocare l’accesso al profilo di prova; ritentare con sessione esistente e nuova. | Ripristinare il solo socket di prova e ripetere con un nuovo file di prova. Il profilo autorizzato deve poter scaricare e quello revocato no; nessun asset va reso pubblico. [Regressione HTTP materiali](../tests/materials-http.py), [matrice ACL](../tests/acl-det-04-matrix.py). |
| **DOC09-CI** | Leggere run fallito, annullato e saltato già disponibili oppure usare fixture locali del planner. Registrare SHA, base, primo errore utile e job mancanti. Su upgrade di prova distinguere archivio wrapper e pacchetto Joomla interno. | Dopo la correzione usare soltanto il run dell’head/base effettivi. Verificare tutti i job PHP 8.3/8.4 × MySQL 8.4/MariaDB 10.6, Chromium, preflight e CSV richiesti prima del merge. [Test del planner](../tests/ci-plan.py), [test del pacchetto](../tests/release-workflow.py). |
