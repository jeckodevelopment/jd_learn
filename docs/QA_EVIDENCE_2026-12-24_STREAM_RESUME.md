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

## Ricollaudo reale della .85 su Safari, 24 dicembre 2026

Il titolare ha installato il [pacchetto ufficiale 0.74.85-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837) associato alla PR #2266, merge `c357e63bd562767235c9d4766a0fa73fe15e10df`; SHA-256 ZIP Joomla `ff3c8c209a989c754cfe624a42df2b2e0e05f4a7c18da780d9839cc7318ab7e9` verificato. Joomla 6.2.2 ospitata, Safari/macOS, account discente sintetico Registered con iscrizione di prova nel corso #7. Riscontri direttamente riferiti dal titolare, non simulazioni o verifica CI.

| Scenario | Risultato osservato |
| --- | --- |
| Ripresa dalla .84 | Dopo upgrade, riapertura di corso e lezione alla posizione 00:10 precedentemente confermata. Player disponibile. |
| Nuova pausa e refresh .85 | Visione fino a 00:15, pausa e refresh: ripartenza a 00:15. Nessuna rimozione anomala del player. |
| Completamento e rilettura | Fine naturale, lezione risulta Completed. Refresh: video nuovamente dall’inizio, contenuto laterale ancora Completed. |
| Revoca in sessione | Rewatch, pausa a 3–5 s, sospensione della sola iscrizione dal backend. Ripresa per qualche secondo del video già autorizzato; alla successiva pausa il player scompare e appare l’avviso di accesso non disponibile. Refresh dell’aula restituisce 403. Non si presume invalidazione immediata del token/buffer né si misura la durata esatta del buffer. |
| Riattivazione | Riattivazione della stessa iscrizione: player disponibile e stato Completed invariato. |
| Cache e domini | Safari console: GET dell’aula con `cache-control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0`; iframe presente. Resource Timing top-level osserva soltanto l’origine Joomla, il dominio embed Stream e il dominio customer Stream. Nessun URL firmato o segreto riportato. Poster assente nella fixture: collaudo poster non eseguito. |

**Esito:** #2265 superata, chiusa dopo due riprese e completamento persistente su browser reale. Revoca e riattivazione positive; riscontro su breve playback residuo realizzato. Non è verifica di tutti i browser, provider, preferenze, CMP, traffico/cookie/storage/CSP, log o sorgente Stream priva di signed URLs; poster privato da predisporre. Non promuovere i requisiti integrali.
