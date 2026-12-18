# Verbale Joomla 0.74.69-dev – Limiti materiali e quarantena

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Rifiuti contestuali in bozza

Nella sola V3 sintetica in bozza, limite file temporaneamente 1 MiB. Un TXT innocuo 64 B sopra il limite è stato respinto per dimensione. Un diverso campione passivo con estensione e contenuto non coerenti è stato respinto per tipo. Entrambi gli errori conservavano il titolo e non aggiungevano materiali. Il corrispondente TXT valido da 62 B è stato accettato come allegato privato Ready.

## Scanner obbligatorio indisponibile

Con ClamAV obbligatorio ma non raggiungibile, un nuovo allegato valido finiva In quarantine, senza link Download anche con consegna PHP temporaneamente attiva. Il precedente allegato Ready conservava l'azione Download file nell'interfaccia, ma l'ordinario clic restituiva 503 per scansione obbligatoria mancante, senza file. La protezione ha impedito la consegna; [#2029](https://github.com/jeckodevelopment/jd_learn/issues/2029) riguarda soltanto la rappresentazione Ready/azione disponibile.

Dopo il ripristino dello scanner disabilitato, il download nativo Ready confrontava esattamente i byte originali (SHA-256 `0f9fa3c4a7b9cead10be6075ca4aea41337384328f67109aee27e2ba277109fd`); il nuovo elemento restava in quarantena. Ripristinati e verificati limite 20 MiB, scanner off e consegna PHP off. Nessun materiale pubblico, scanner operativo o accettazione piena affermati.

## Titolo browser della voce Catalogo

Nella normale voce Joomla Catalogo, Page Display Show con Browser Page Title sintetico distinto da Page Heading. Entrambi erano persistiti dopo riapertura del form. Cassiopeia rendeva il Page Heading come H1, correttamente, ma lo usava anche per document.title ignorando il titolo browser configurato. Ripristinati entrambi vuoti e Use Global (Hide): titolo e H1 sono tornati al fallback del catalogo. [#2030](https://github.com/jeckodevelopment/jd_learn/issues/2030) riguarda questa specifica superficie, non Preferences, dettaglio corso o docente. Nessun aggiornamento dello stato di accettazione.

## Corso archiviato, storico e PDF del titolare

Archiviato dalla normale azione Joomla soltanto il corso sintetico C1 V6. In amministrazione Archived; assente dal catalogo ordinario mentre C2 era ancora presente. Per lo stesso discente autorizzato My courses conservava sia la riga storica Completed 100% sia la riga 0%, entrambe con «Classroom access is currently unavailable. Your history is preserved.» senza Start, Resume o Review. My certificates manteneva codice e data del proprio documento; download nativo identico ai campioni precedenti, 1.579 B, SHA-256 `f6a951345b736542c1a7e7336320bb65e6cfacd7b6e97f04d87c9320772fed57`. Lasciato C1 Archived, nessuna eliminazione o pubblicazione di risorse private.

Controllo finale posta, sola lettura: Send Mail No, attività posta Disabled/Never; 28 righe sintetiche Pending, zero tentativi. I filtri Sent e course.message non mostravano risultati. Nessun invio.

## Scadenze osservate al tempo reale

Sul corso C3, impostati solo fine pubblicazione 16:10 UTC e fine didattica 16:13, senza override. Prima, il catalogo ospite mostrava C3 e il discente E17 V2 aveva Resume e 33%. A 16:10:01 C3 era assente dal catalogo, controllo C2 ancora presente. A 16:10:11 il normale Resume E17 apriva ancora a 33%; alle 16:13 la stessa edizione storica era ancora disponibile e invariata.

Alle 16:13:36, un diverso discente dell'edizione corrente E19 V4 conservava completamento 100% e timestamp originario. La lezione C opzionale non iniziata si apriva in sola lettura, senza Mark lesson as completed. Cancellate soltanto le due fini, la stessa sessione e lezione alla ricarica mostravano un unico Mark senza alterare 100%. Non è stato premuto. La prova distingue la scheda promozionale dall'erogazione e le due edizioni osservate; non generalizza le scadenze a ogni edizione storica. C2 e C4 archiviati separatamente, rispettivamente dieci e tre iscrizioni rimaste.
