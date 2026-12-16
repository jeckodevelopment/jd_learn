# Collaudo Joomla: due tentativi, sospensione e policy Vimeo

16 dicembre 2026, 13:15–13:23 UTC. Joomla 6.2.2, Atum/Cassiopeia, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i corsi, gli utenti e i testi sono sintetici.

## Quiz valutativo: convalida, risultati e revisione

Nel corso copiato, aggiunto un quiz obbligatorio con una domanda pubblicata, due opzioni, soglia 100% e massimo due tentativi. Con estrazione di due domande da un pool di una, **Save & Close** non salva, mostra l'errore sul numero di domande e mantiene i valori. Corretto a 1: torna al curriculum del medesimo corso e della medesima versione. Modificata la spiegazione in banca: la domanda diventa v2, il quiz resta associato a v1. Pubblicato il corso. Nel curriculum amministrativo pubblicato il titolo compare ma non è un collegamento all'editor, coerentemente con [#1779](https://github.com/jeckodevelopment/jd_learn/issues/1779).

Come discente, **Open quiz** mostra 0/2 prima del comando **Start a new attempt**. Prima risposta errata salvata, ricaricata selezionata e consegnata dopo conferma: **Not passed: 0/1**, senza spiegazione anticipata. Secondo avvio: 2/2; scelta corretta da tastiera, salvataggio e conferma: **Passed: 1/1**, spiegazione originale v1, non la v2, e storico dei due tentativi. Nessuna opzione di avvio residua. Tornando alla lezione, il quiz è **Completed** e il corso è al 14% (una delle sette attività obbligatorie). Non testati interruzione di rete, timer o provider nel medesimo tentativo.

## Sospensione e riattivazione

Sospesa dal backend soltanto l'iscrizione sintetica del corso copiato. La scheda non offre **Resume**, ma mostra insieme **Your account is authorised to access this course** e **You are already enrolled in this course, but the classroom is not currently available**: ricollaudo di [#1773](https://github.com/jeckodevelopment/jd_learn/issues/1773). Il normale collegamento all'aula risponde con 403 senza mostrare il quiz. Riattivazione confermata: tornano 14%, la lezione **Completed**, 2/2 tentativi e risultati 1/1 e 0/1. Nessuna notifica inviata o accodata.

## Vimeo: pubblicazione, errore di playback e ripristino

Abilitato soltanto il plugin Vimeo con SDK ufficiale e preparata una lezione richiesta in un'altra V3: [video dimostrativo pubblicato da Vimeo](https://vimeo.com/76979871), soglia 83%, durata manuale 62 s, trascrizione sintetica. Con la policy **Blocked**, il preflight non segnala blocchi di struttura ma la conferma finale rifiuta esplicitamente la pubblicazione per la policy dei video esterni; V3 resta Draft. Su questa sola istanza, **Show player when the lesson opens** consente la conferma e la V3 si pubblica. Il nuovo iscritto visita la lezione, vede l'iframe ufficiale e il comando **Play**. Al clic compare **The video is unavailable. Reload the lesson to try again.** Il singolo reload seguito da un nuovo avvio ha lo stesso esito. Progresso 0%, nessuna lezione completata; la trascrizione locale resta leggibile. Nessuna conclusione sulla causa dell'errore o su un difetto generale di Vimeo o JD Learn.

Ripristinati **Blocked**, opzione SDK su No e plugin Disabled. Ricaricata la lezione: avviso che il sito non permette provider esterni, nessun iframe, 0%. Nessuna conclusione sul traffico di rete complessivo, su altri provider, browser o hosting. Nessuna accettazione integrale aggiuntiva.
