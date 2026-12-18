# Collaudo Joomla: regole video e blocco campi docente

18 dicembre 2026, 21:18–21:28 UTC. Joomla 6.2.2 Atum/Cassiopeia, JD Learn 0.74.69-dev, e14f437, [build candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo clone e identità fittizie, Send Mail No.

## Preflight e video tracciato

Sul corso #2 la V1 con Vimeo inattivo mostrava “Playback or provider configuration is incomplete.”; Execute transition non pubblicava. Dopo attivazione del solo Vimeo e impostazione esplicita di Show player when the lesson opens, la V1 con soglia 5% è stata pubblicata. Discente C, video pubblico 776515940: Play → Pause normale; il progresso passa da 0% a 100% dopo visione, senza pulsante manuale. Conferma nel registro: iscrizione #4 V1, Completed 100%.

## Errore di riproduzione e regola manuale

V2 sostituisce solo il campione con 76979871 conservando il 5%. Discente B, nuova iscrizione #5, 0%. Play apre il player ma la lezione mostra “The video is unavailable. Reload the lesson to try again.” Nessun comando di completamento manuale, nessun credito neppure dopo riapertura di V2. In V3 l'autore imposta espressamente Manual learner confirmation senza cambiare campione. Discente A, #6: identico errore e 0%; il pulsante Mark lesson as completed è presente e il corso arriva al 100% **solo** dopo averlo azionato. Verificate le tre righe nel registro: V1 100%, V2 0% e nessuna data di completamento, V3 100% dopo conferma. La stessa prova conferma la distinzione tra campioni della [#1898](https://github.com/jeckodevelopment/jd_learn/issues/1898#issuecomment-7853741873), senza diagnosticare un guasto Vimeo generale. Al termine ripristinati Blocked e Vimeo Disabled/SDK No; risultati invariati. Nessuna prova per gli altri tre provider.

## Prerequisiti MP4 privato

Le opzioni Protected local video mostrano vuoti Private video directory outside the webroot e Absolute path of the ffprobe executable, con Local video delivery mode Disabled. Non è stato improvvisato uno storage pubblico né attestato il caricamento HTML5/MP4 privato. Manca quindi uno dei prerequisiti per completare PRO-05 e VID-08 su questo clone; rimane distinto il test Vimeo eseguito.

## Campo docente e livello di accesso

Sul profilo pubblico sintetico QA KX Teacher Linked, un campo Text nella configurazione nativa Teachers è Public e Do not automatically display. Entrambe le impostazioni sono confermate al riaprire il form; per ospite profilo, etichetta e valore sono comunque visibili. L'indirizzo account non compare. Cambiando soltanto Access a Registered, lo stesso ospite vede il profilo senza etichetta o valore. Si conferma il difetto funzionale di visualizzazione della [#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995), non un mancato rispetto del livello di accesso. Nessuna promozione integrale.
