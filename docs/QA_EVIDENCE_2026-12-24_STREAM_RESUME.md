# #2265 — Ripresa di Cloudflare Stream su Safari

## Prova reale del 24 dicembre 2026

Ambiente Joomla 6.2.2/PHP 8.5.14, istanza di collaudo ospitata, JD Learn 0.74.84-dev, [artefatto installato](https://github.com/jeckodevelopment/jd_learn/actions/runs/51558403604/artifacts/17757081746) PR #2263, commit `ba8de60f3346fda8aca688989baf33f8883424a7`. Safari su macOS del titolare, profilo discente sintetico Registered con iscrizione di prova a corso #7. Il titolare ha eseguito direttamente:

1. Player Stream reale avviato; nessun pulsante di download.
2. Pausa a circa 10 secondi e ricarica dell’aula.
3. Player rimosso; «Access is no longer available. Reload the lesson.» anche dopo rientro.
4. Safari Network: `video.save` HTTP 422; `COM_JLMS_VIDEO_EVENTS_INVALID`, «Invalid video progress payload.» Una diagnostica console temporanea nella stessa sessione ha confermato una durata di 25000 ms, ripresa a 10630 ms e un singolo campione `seeking` con `position_ms:null` (client_ms 423) fra campioni validi. Nessun URL firmato, segreto, cookie o session ID raccolto.

**Esito:** fallito sul caso puntuale di ripresa .84. Non è un diniego ACL dimostrato: il server ha rifiutato il payload non valido. La presenza di NaN/posizione non numerica durante il seek passa a null nella serializzazione JSON.

## Correzione candidata .85

La telemetria del player scarta il campione non valido prima della serializzazione, conserva il batch valido e usa la prossima osservazione valida come `seeked` per non attribuire copertura a un intervallo non osservato. Non cambia la validazione server, il controllo dei diritti, il calcolo del credito o il provider. La gestione dei salvataggi/rinnovi distingue un vero diniego HTTP 401/403/404 da conflitti 409 e altri 4xx (incluso 422).

Verifica locale con il test esistente `node tests/video-player.mjs`: la regressione aggiunta al test riproduce il campione NaN; il sorgente .84 fallisce con 4 invece di 3 campioni prima della ripresa, il candidato passa l’intera suite. Esito del caso locale, non riproduzione provider nel browser.

**Ricollaudo da eseguire:** installare l’artefatto ufficiale .85, ripetere sullo stesso browser/discente, pausa a 10 s, reload e ripresa dall'ultima posizione salvata; verificare nuove risposte 200 di `video.save`, conservazione progresso e vera revoca separatamente. Nessuna modifica CI, nessuna nuova accettazione integrale.
