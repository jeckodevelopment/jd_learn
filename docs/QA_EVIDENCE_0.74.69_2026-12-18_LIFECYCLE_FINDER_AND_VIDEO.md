# Collaudi Joomla: ciclo di vita, Finder e risorse video

Prove ordinarie su Joomla 6.2.2, Atum/Cassiopeia, Chromium, clone isolato con dati sintetici e invio email Joomla disattivato. Runtime `e14f437`, candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Nessuna modifica applicativa.

## Ritiro e ripristino di un corso indicizzato

Con contenuto Registered e promozione Public, Finder indicizza soltanto le categorie nella fixture. Rendendo pubblico il contenuto del corso Vimeo sintetico compare una sola riga Course senza reindicizzazione completa. **Archive** la rimuove da Finder e dal catalogo ospite, dove il corso di consultazione rimane. **Restore** riporta V2 su Published e ripristina scheda e riga Finder, lasciando però erogazione sospesa e ammissioni chiuse. **Open admissions** e **Resume learning delivery** sono azioni distinte, con conferma e due righe di log; l'anteprima di migrazione non è disponibile mentre il corso è sospeso. Ripristinando contenuto Registered, Finder rimuove nuovamente la riga. Restano le tre iscrizioni (V1, V1, V2): due al 100%, una a 0%. Nessuna prova di un indice Finder per i percorsi.

## Percorso nativo: archivio, cestino e ripristino

Percorso sintetico pubblicato con due passi, consultazione e Vimeo. **Archive** produce Archived rev2, catalogo ospite vuoto e dettaglio storico 404; **Publish** ripristina scheda e ordine originale. Da Registered il totale è 25%, con 50% e 0% sui due corsi e un'azione **Resume** per ciascuno. **Trash** (rev4) rende il dettaglio 404, senza rimuovere i singoli corsi, i due progressi o Resume da **My Courses**. **Restore** (rev5) riporta a Unpublished lasciando il catalogo vuoto; **Publish** (rev6) ripristina due passi nello stesso ordine e 25%. Non provati azioni batch, tutti i ruoli, migrazione o attestati del percorso.

## Disponibilità video su una versione storica

Stessa lezione Vimeo V1, discente sintetico. **Blocked** dà avviso esplicito, progresso 0%. Consentire il player con plugin disabilitato produce indisponibilità gestita, zero iframe/video nativo, nessuna azione Mark, ancora 0%. Attivare il plugin con SDK No non basta; con SDK Yes compare un iframe, senza avviare riproduzione, senza completamento o variazione del progresso. Ripristinati SDK No, plugin Disabled e policy Blocked. Non è un ricollaudo di playback di #1898.

## Anteprima di migrazione con allineamento esplicito

Iscrizione completata in V1 del corso Vimeo: l'anteprima non trasferisce nulla per default. Allineando esplicitamente la stessa lezione e aggiornando **Refresh preview** indica un solo stato di completamento, senza copertura video, tentativi o attestati. Nessun invio di migrazione; non attestati equivalenza di risorsa, persistenza dopo esecuzione o sessioni simultanee.

## Singolare nel dettaglio percorso

Cassiopeia en-GB: una card con una sola lezione mostra **1 lessons**, mentre il corso di confronto con quattro lezioni mostra **4 lessons**. Navigazione del percorso funzionante. Con Joomla it-IT 6.2.2.1, la stessa card mostra **1 lezioni**, mentre il corso di controllo mostra **4 lezioni**. La scheda autonoma rende correttamente **1 modulo · 1 lezione**. Ripristinato il sito su en-GB. Difetto lessicale puntuale [#1983](https://github.com/jeckodevelopment/jd_learn/issues/1983#issuecomment-7837333007), senza modifica automatica dello stato UI-19.

Riscontri puntuali soltanto. Utenze sintetiche nuovamente bloccate; nessuna promozione integrale.
