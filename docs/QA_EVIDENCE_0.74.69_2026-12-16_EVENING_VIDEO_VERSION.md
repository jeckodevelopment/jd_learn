# Collaudo video: ripresa, soglia e sostituzione della sorgente — 16 dicembre 2026

Joomla 6.2.2, Atum/Cassiopeia, Chromium e JD Learn 0.74.69-dev. [Candidato installato](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431), commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati sono sintetici in Joomla di prova.

## Video tracciato: pausa, ripresa, velocità e soglia

`QA-07469-EVENING-PLAY-PAUSE-RESUME` · VID-03, PRO-04 · caso superato, copertura parziale.

Il campione HTML5 sintetico in un plugin del gruppo jlmsvideo riproduce 25 s. Pausa a circa 4,958 s e ricarica riportano alla stessa posizione, in pausa. Velocità effettiva 1,5×. Il tasto End porta alla fine ma non accredita attività o percentuale. Riproduzione lineare dall’inizio: lezione completata e 50% senza ricarica, persistito dopo ricarica; seconda lezione obbligatoria ancora incompleta.

## Pubblicazione di una nuova sorgente senza credito ereditato

`QA-07469-EVENING-VIDEO-REPLACEMENT` · VID-08 · caso superato, copertura parziale.

Sul corso sintetico, V2 con una sola lezione video modificata e sorgente YouTube diversa; preflight inizialmente bloccato senza SDK. Dopo configurazione e conferma esplicita, V2 pubblicata senza migrazione; Alpha vede ancora il video originale completato e 50% sulla V1; Beta appena iscritto vede quello sostitutivo sulla V2 a 0%. Nessun risultato su sostituzione di MP4 nativo, due sessioni simultanee sullo stesso discente o migrazione esplicita.

## Video esterno bloccato, nessuna alternativa configurata

`QA-07469-EVENING-VIDEO-NO-ALTERNATIVE` · PRO-05, SCR-08 · caso superato, copertura parziale.

Nell’aula V2, con policy Blocked e nessuna alternativa configurata, il video richiesto mostra l’avviso che il sito non permette provider esterni; non mostra credito né pulsante di completamento manuale. Beta resta a 0%. Il riscontro non equivale a verifica rete, CMP, recupero dal blocco o riproduzione YouTube.

La policy video è stata riportata a **Blocked**. Provider sintetico e provider YouTube disabilitati; SDK YouTube di nuovo No. La consegna locale MP4 non è configurata su questo hosting. L'invio mail non è stato attivato: la coda è rimasta ai due record sintetici Pending già documentati, entrambi con zero tentativi.

Sono registrati i primi esiti parziali per VID-03 e VID-08. Nessuna nuova accettazione integrale; non sono attestati player diversi, browser mobili, CMP reale, interruzione di rete o hosting MP4 nativo.
