# Risoluzione dei problemi

Questa guida aiuta amministratori e docenti a raccogliere gli elementi utili per diagnosticare i problemi più comuni di JD Learn. Per i dettagli dei provider, fare riferimento anche alle rispettive guide tecniche. Eseguire prima i controlli in sola lettura; non disattivare ACL, CSRF, CSP, scansione dei file o protezioni dei contenuti per tentare una correzione.

## Prima di intervenire

1. Annotare la versione di JD Learn, Joomla, PHP e database, il momento del problema e la vista/operazione interessata.
2. Riprodurre il problema con un account di prova avente lo stesso ruolo, evitando dati personali reali.
3. Consultare il log Joomla attorno all'orario dell'errore. Condividere solo il messaggio pertinente, rimuovendo token, indirizzi, URL firmati e dati degli utenti.
4. Dopo ogni modifica, ripetere la stessa operazione e verificare che non siano cambiati iscrizioni, progressi o versioni pubblicate.

## Video e provider

**Il player non parte o mostra un errore.** Verificare che il plugin del provider sia installato e abilitato, che la lezione usi il provider previsto e che URL/ID siano corretti. Controllare la diagnostica locale di JD Learn e la console del browser per errori di rete o blocchi del browser. La diagnostica locale non prova la raggiungibilità del provider e non convalida credenziali remote. Consultare [Video e provider](VIDEO.md) e [Cloudflare Stream](CLOUDFLARE_STREAM.md).

**La lezione non registra il completamento.** Verificare la regola di completamento configurata, il consenso richiesto e la disponibilità della sessione di tracking. La fine del video segnalata dal player non equivale da sola a completamento. Non marcare manualmente attività o progressi nel database.

**Durata non disponibile o diversa.** Controllare l'URL e la lettura dei metadati nel flusso di authoring; per i file locali verificare formato e metadati del file. La durata dichiarata e quella rilevata vanno mantenute distinte. Seguire [il piano sulla durata video](VIDEO_DURATION_PLAN.md).

## File e materiali

**Caricamento rifiutato.** Verificare tipo e dimensione ammessi, spazio disponibile, permessi delle directory configurate e messaggi del log Joomla/PHP. Mantenere attiva la scansione prevista dall'installazione. Non spostare file riservati in directory pubbliche per aggirare un errore.

**Materiale non scaricabile.** Verificare che l'utente abbia accesso aggiornato al corso e alla lezione, che il materiale sia pubblicato e che il percorso configurato sia leggibile dal processo PHP. Per file protetti, provare con un utente autorizzato e poi con un utente senza accesso: il secondo deve ricevere un diniego.

## Accesso, iscrizioni e contenuti

**Corso o lezione non visibili.** Controllare pubblicazione, lingua, categoria/access level, finestra temporale, stato dell'iscrizione e prerequisiti con l'account interessato. Dopo una variazione ACL ripetere la verifica nella stessa sessione e in una sessione nuova. Non attribuire gruppi Joomla per forzare l'accesso.

**Docente o campi non visibili.** Controllare pubblicazione del profilo/campo, lingua, livello di accesso del campo e associazione al corso. Un campo riservato non deve essere reso pubblico per risolvere un problema di visualizzazione.

## Email e Scheduler

**Notifica non inviata.** Verificare che l'evento e il destinatario siano previsti, che lo Scheduler Joomla esegua il task, che il template sia pubblicato nella lingua corretta e che il trasporto email sia configurato. Consultare log applicativo e stato della coda usando gli strumenti amministrativi previsti. Non rilanciare manualmente record in stato di invio incerto e non ripetere invii SMTP senza aver verificato l'esito precedente.

## Raccolta dati per una segnalazione

Allegare: versione JD Learn/Joomla/PHP/database; ruolo e lingua dell'account di prova; passaggi minimi per riprodurre; risultato atteso e osservato; estratto log sanitizzato; provider/browser coinvolto. Non allegare database, media riservati, credenziali, token o URL firmati.

## Problemi CI e installazione

Per un errore CI indicare workflow, job e link al run, poi leggere il primo errore utile del log prima di ripetere il job. Per l'installazione o l'aggiornamento verificare il manifest e il pacchetto interno, il log Joomla e la compatibilità Joomla/PHP/database documentata nella release. Eseguire aggiornamenti prima su una copia con backup ripristinabile; non modificare direttamente le tabelle per completare un upgrade fallito.

