# Collaudo Joomla — YouTube, policy video e lezione alternativa

16 dicembre 2026, circa 09:25–09:34 UTC. Joomla 6.2.2, Atum/Cassiopeia, Chromium, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza isolata, identità e corso sintetici. Nessuna modifica applicativa, nessun invio o accodamento.

1. In Joomla Plugins, **JD Learn - YouTube** inizialmente disabilitato con **Enable official SDK playback: No**. Abilitare temporaneamente entrambi. JD Learn mostrava come impostazione iniziale **External video consent policy → Blocked**.
2. Duplicare un programma storico in un corso distinto, senza iscritti, progressi, tentativi e attestati. Aprire **Video** nella bozza. Immettere il riferimento della [demo ufficiale dell'API IFrame YouTube](https://developers.google.com/youtube/iframe_api_reference). Con policy **Blocked**, **Detect again** segnala che la policy e il consenso devono autorizzare il provider; nessun iframe YouTube nel form.
3. Nella stessa istanza impostare temporaneamente **Show player when the lesson opens**. Il rilevamento tramite anteprima ufficiale restituisce **1344 seconds** (22:24). Salvare la durata rilevata, soglia tracciata di prova 2% e **QA Prima lezione** come alternativa. Verificare che tutti i 15 override di notifica del corso siano **No**; pubblicare solo il corso sintetico e iscrivere un discente sintetico.
4. Nell'aula la lezione obbligatoria mostra l'iframe Google/YouTube, controlli nativi, selettore velocità e alternativa. Il video resta però a 0:00 con Play e anche aprendolo direttamente su YouTube nel medesimo browser. Nessuna riproduzione effettiva, alcun credito video e nessuna attribuzione del mancato avvio a JD Learn.
5. Seguire il collegamento alternativo e completare la lezione testuale. Il corso passa da 0% a **50%**; l'originale video obbligatorio resta incompleto. Ripristinare **Blocked**: ricaricando la lezione video, il messaggio dice che il sito non permette provider esterni, l'iframe è assente, l'alternativa resta disponibile e il progresso è ancora 50%.
6. Ripristinare il plugin YouTube su **Disabled**, con **Enable official SDK playback: No**. Il corso duplicato e l'iscrizione rimangono dati sintetici dell'istanza temporanea.

Evidenza Joomla puntuale per rilevamento durata, policy e alternativa (VID-02, SCR-08, PVD-02/PVD-03). Non prova riproduzione, paused/resume, copertura video effettiva, integrazione CMP, gli altri provider o l'intero requisito.

## Revoca in aula con integrazione del consenso simulata

In una seconda prova sullo stesso corso, un template temporaneo controllato espone l'interfaccia documentata `JlmsConsent.isAllowed` per YouTube e l'evento `jlms:consent-changed`; non è un CMP di produzione e non salva il consenso. ZIP SHA-256 `835ba41077aaebc9a0769a5e17bfa0f7fb3782fa4151561642740fc961f1b8de`. Con **Site consent integration**, stato iniziale negato: nessun iframe e **Video consent is required**. Invio su **Allow simulated YouTube consent**: compare un solo iframe, progresso 50%. Invio su **Revoke simulated YouTube consent**: l'iframe viene rimosso, ricompare il messaggio, l'alternativa resta visibile e il progresso è ancora 50%.

Ripristinati Cassiopeia, policy **Blocked**, plugin **Disabled** e SDK **No**. Il template di consenso temporaneo è stato disinstallato e Joomla ne ha confermato la rimozione. In Cassiopeia nessun controllo di prova e nessun iframe. Evidenza parziale per VID-06, SCR-08 e PRI-03; il DOM non dimostra l'assenza di tutto il traffico di rete e non è stata provata la compatibilità con un CMP reale.

## Vimeo: metadati reali e indisponibilità senza progresso

Preparato un secondo corso sintetico, separato, con 15 override di notifica su No. Abilitato temporaneamente l'SDK Vimeo dalla configurazione del plugin, usato il [video pubblico di esempio della documentazione Vimeo](https://github.com/vimeo/player.js/#pre-existing-player). L'anteprima ha rilevato **62 secondi**. Pubblicato solo il corso sintetico, testata l'aula con soglia 20%; la lezione offre selezione sottotitoli Off, Deutsch, Español, English e Français.

Dopo Play, in aula compare **The video is unavailable. Reload the lesson to try again.**, progresso **0%**. Aprendo direttamente il medesimo player Vimeo nell'identico browser e premendo Play, Vimeo mostra **Rights issue** e segnala che non riesce ad autorizzare la riproduzione; cursore fermo a 0. Non è stato inviato il log del provider. Non si può attribuire l'indisponibilità a JD Learn. Evidenza positiva solo per metadati, disponibilità delle opzioni, messaggio funzionale e nessun credito. Ripristinati plugin **Disabled**, SDK **No** e policy Joomla **Blocked**.
