# Verbale supplementare: Scheduler quiz, materiali, percorsi e indice

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici. Send Mail e opzioni operative JD Learn disattivati; nessun invio o accodamento.

## Scheduler chiude il quiz senza aula aperta

**CORE-19, QUI-02.** Con task nativo temporaneo non email, limite 1, il discente salva la risposta corretta del terzo tentativo da 60 secondi e lascia la pagina del quiz. Prima del termine, amministrazione: **#3 Open**. Trascorso il termine, il primo avvio manuale del task mostra **Completed**; senza che il discente sia tornato al quiz, amministrazione: **#3 Expired 1/1 Yes**. Eseguendo lo stesso task una seconda volta nessuna riga duplicata o alterata. **#1 Expired 1/1** e **#2 Submitted 0/1** invariati. Task temporaneo disabilitato; task di posta non toccato, disabilitato, coda vuota. Nessuna prova del cron automatico.

## L’allegato privato riesce senza anteprima

**MAT-02 — #1883.** Nella bozza V5, TXT valido su una lezione testuale ordinaria senza anteprima. Con l’opzione anteprima materiale su **Yes**, Joomla mostra 422: **Select a public text or document lesson before exposing lesson materials.** Il numero di materiali resta uno. Con gli stessi metadati e file, opzione **No**, creato esattamente un materiale privato di lezione, ID 2. V5 non pubblicata, consegna PHP disattivata, nessuna prova di download. Il caso non attesta scanner o compatibilità di hosting.

## Archiviazione dei percorsi e delega di categoria

**LCM-05, CORE-04 — #1884.** Il percorso sintetico A pubblicato collega il corso con iscrizione #4 al 50%. **Archive** elimina la scheda dall’elenco, la rotta diretta restituisce 404; ripubblicando torna la stessa associazione e il 50%.

Al gruppo delegato, accesso temporaneo al componente e **Manage pathways**; **Edit State** Allowed solo nella categoria A e Denied in B. Con il normale comando **Archive** e selezione A+B: 403, entrambi ancora Published a revisione 3/1. Con B da solo: 403 e invariato. Con A da solo: Archived a revisione 4, poi Published a revisione 5. B resta a revisione 1 e il discente al 50%. Ripristinate tutte le deleghe temporanee. #1884 rimane aperta perché la UI offre **Archive** anche selezionando solo B e mostra una pagina intera di errore; non è un difetto di autorizzazione né di atomicità nel campione.

## Smart Search segue l’accesso didattico

**CORE-14, CORE-03, LCM-05 — controllo circoscritto.** Plugin Finder già attivo. Con scheda Public e fruizione Registered il corso non è nell’indice nativo. Il normale salvataggio della fruizione Public aggiunge subito esattamente la riga del corso; ripristinando Registered, la riga scompare subito. Il percorso resta visibile e il progresso rimane 50%. Non eseguita una ricerca dal frontend e nessuna affermazione sull’indicizzazione dei percorsi: l’adattatore tratta corsi.

Tentativi di trascinamento non conclusivi, esclusi dagli esiti. Nessuna nuova accettazione: totale invariato, 120/234.
