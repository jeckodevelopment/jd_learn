# Verbale Joomla 0.74.69-dev – Cache nativa, lingua e campi del corso

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Cache di pagina Joomla

Attivato temporaneamente solo System – Page Cache, Browser Caching No e nessuna esclusione manuale. Come controllo positivo, Home Joomla ospite e reload hanno creato un file da 10,29 kB nel gruppo page, assente prima. Catalogo e scheda del corso da ospite, My courses e aula da autenticati, più un accesso ospite alla voce personale, hanno lasciato il gruppo a un file e 10,29 kB. In uno stesso browser con logout/login effettivi, il primo discente vedeva solo il proprio corso Completed 100%, il secondo le sue due schede 0%; da ospite nessuna scheda personale.

Con cache attiva, cambiato Learning content access da Registered a Special: al reload aula rifiutata, scheda promozionale ancora visibile con avviso. Ripristinato Registered, sono tornati la stessa V2 assegnata e 0%. Il titolo sintetico aggiornato e poi ripristinato in amministrazione si rifletteva subito nella scheda ospite. Plugin nuovamente disabilitato e rimosso soltanto il gruppo page creato dal test. Nessuna deduzione su CDN, proxy, header o altre lingue.

## Override e lingua per utente

Installato il pacchetto ufficiale it-IT 6.2.2.1, senza modificare le lingue predefinite. In EN/Site, ricerca per valore «Open quiz» ha trovato COM_JLMS_QUIZ_OPEN. Un override EN temporaneo appariva in aula V2 (0%). Cambiando in Italiano il solo profilo del discente già autenticato, alla richiesta successiva l'aula mostrava «Inizia il quiz», senza il marcatore EN. Creato dalla voce nativa collegata il corrispondente override IT/Site: visualizzato esattamente sullo stesso discente, stessa iscrizione e 0%. Rimossa la voce italiana, è tornato il testo italiano originale. Rimossa quella inglese e ripristinata la lingua frontend predefinita del profilo, tornava «Open quiz» con 0%. Liste override finali vuote; lingua di amministrazione invariata. Nessuna revisione integrale delle traduzioni o della posta.

## Campo Joomla nel contesto corso

Nuovo campo Text del corso, pubblicato e Registered, valore sintetico conservato dal form Custom fields. Con Label Show il discente autorizzato vedeva etichetta e valore. Label Hide lasciava il solo valore; Automatic Display «Do not automatically display» rimuoveva anche il valore. Ripristinati Before Display Content e Label Show, il valore tornava per lo stesso discente. Dopo logout, la scheda pubblica non mostrava il campo Registered. Opzioni ripristinate, campo di prova ritirato. È un controllo positivo nel contesto corso, non il contesto docente di [#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995), né un suo fix.
