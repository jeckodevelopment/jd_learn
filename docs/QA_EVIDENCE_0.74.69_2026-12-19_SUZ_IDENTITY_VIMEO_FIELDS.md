# Collaudi Joomla 0.74.69-dev – identità, campi nativi e Vimeo

19 dicembre 2026, installazione Joomla 6.2.2 Atum/Cassiopeia di prova. [Build 0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50447932387/artifacts/17293922123), commit `51f54cc91ad4bcac7fd4c82066601876fb5285b6`. Dati sintetici; Send Mail No, notifiche del corso No, task mail #4 Disabled/Never. Nessuna modifica al core di Joomla o all’ambiente di produzione.

## Accesso Joomla con secondo fattore

CORE-02: a un account Registered sintetico è stato abilitato dal profilo il metodo nativo Verification code. Dopo logout, utente e password portano alla schermata nativa Multi-factor Authentication; il codice corrente completa il login. Il nuovo utente vede il corso senza iscrizione e la propria lista senza attestati, non i risultati del discente già iscritto. Registrazione con notifica, recupero password e IdP esterno non esercitati; esito positivo parziale.

## Contesto e visibilità dei campi docente

CORE-10 / AC-19, AC-122, AC-129: Lesson fields, attivato con Invio dal Programma, apre il gestore com_fields nel contesto Lessons. Il selettore nativo espone anche Courses e Teachers. Nel contesto Teachers un campo Text viene compilato, salvato e riaperto nell’editor docente, poi visualizzato nella scheda del docente associato al corso. Con accesso Registered, l’utente autenticato vede il valore; l’ospite vede la biografia ma non il campo. Con Do not automatically display, l’ospite non vede più né etichetta né valore; il valore non viene cancellato ([#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995), fix #2087). Esito positivo parziale; non tutte le combinazioni dei campi corso/lezione/docente sono state eseguite.

## Etichetta nativa ignorata sulla scheda docente

CORE-10: con campo Text pubblico, Before Display Content e Label: Hide, Joomla salva l’opzione e la mostra selezionata; la scheda visibile come ospite continua a mostrare l’etichetta insieme al valore. Riscontro negativo circoscritto, aggiunto alla [#2108](https://github.com/jeckodevelopment/jd_learn/issues/2108#issuecomment-7873087594). Non confondere con Do not automatically display, verificato positivamente.

## Vimeo reale dalla durata rilevata all’attestato

VID-02, VID-03 e PVD-02: il riferimento Vimeo di prova autorizzato non viene riprodotto quando il sito lo blocca o è disattivata l’opzione SDK ufficiale. Con la policy temporanea del clone e l’SDK ufficiale abilitato, l’editor rileva 5 s; si salva e si approva l’aggiornamento alla V2. Nuovo utente Registered su V2: player nativo Vimeo Play → riproduzione → Replay, stato “Video lesson completed” e progresso del corso 50% senza spunta manuale del video. Ricaricamento: valore 50% e video completato conservati. Finita anche la lettura, 100% e un solo attestato disponibile, PDF scaricato. Il precedente iscritto rimane su V1 al 100%, come nel roster preesistente. È un esito reale su Vimeo, Chrome e una sola sorgente: nessuna deduzione su altri provider, browser, revoca o soglie non esercitate.

Al termine è stata ripristinata la configurazione iniziale: policy Blocked, SDK Vimeo No e adattatore Disabled. Dopo il ripristino della policy l’aula della V2 non caricava iframe Vimeo e riportava ancora entrambe le lezioni complete, al 100%; la diagnostica ha confermato il ripristino dell’adattatore e scheduler mail #4 Disabled/Never.
