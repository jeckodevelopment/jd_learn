# JD Learn 0.74.69-dev — materiali protetti, quarantena e versioni

16 dicembre 2026 · Joomla 6.2.2, Atum/Cassiopeia, istanza di prova effimera. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. File e account esclusivamente sintetici.

## Sostituzione dell’allegato protetto e download dell’iscritto

- Caso: `QA-07469-EVENING-MAT-REPLACE-OWNER`; riferimenti: MAT-02, MAT-05, MAT-08.
- Esito: superato per il caso osservato. Il TXT di 53 B è sostituito con uno di 56 B mantenendo relazione, titolo e lezione. Con consegna PHP temporaneamente attiva, Alpha iscritto scarica il file identico byte per byte; Beta non iscritto non vede il collegamento. Opzione poi ripristinata a No.

## File ordinario sopra il limite del componente

- Caso: `QA-07469-EVENING-MAT-COMPONENT-LIMIT`; riferimenti: DAT-04, MAT-02, MAT-08.
- Esito: superato per il caso osservato. Con limite temporaneo 1 MiB, un TXT sintetico di 1.620.000 B è rifiutato, nessun allegato nuovo e precedente invariato. Limite 20 MiB ripristinato.

## Rifiuto sul limite riporta a una pagina 413 senza il modulo

- Caso: `QA-07469-EVENING-MAT-LIMIT-UX`; riferimenti: MAT-02, MAT-08.
- Esito: non superato. Il componente rifiuta il file correttamente ma Joomla mostra una pagina di errore 413 con Return to Dashboard, senza form contestuale. Tracciato in #1812; non contestato il limite.

## Quarantena senza scanner configurato e blocco della pubblicazione

- Caso: `QA-07469-EVENING-MAT-SCAN-BLOCK`; riferimenti: MAT-03, SIC-02.
- Esito: superato per il caso osservato. Con scansione obbligatoria e nessuno scanner configurato, un TXT innocuo rimane in quarantena anche dopo Repeat antivirus check. La disattivazione dell’obbligo non lo promuove; preflight e transizione bloccano la pubblicazione. Scollegando solo il file QA in quarantena, la transizione riesce. Non attestato uno scanner operativo.

## Sostituzione nella V2 senza cambiare l’allegato assegnato alla V1

- Caso: `QA-07469-EVENING-MAT-V1-V2-BYTES`; riferimenti: MAT-02, MAT-08, AUT-04, EDGE-11.
- Esito: superato per il caso osservato. La pubblicazione V2 con conferma esplicita non migra Alpha: aula 1/lezione 5, allegato 1, TXT da 56 B identico (SHA-256 46077677589481dd117e95f8eff991bc8bd8e0a3f9ef3715ad62c61b5b725b06). Beta si iscrive dopo l’aggiornamento: aula 2/lezione 6, allegato 3, TXT da 53 B identico (SHA-256 89a78fedf716347f03cb1412cc363408696ede19ffcfb683f0d200a58750267a). Non confondere gli ID o le versioni.

I valori di opzioni per limite, scansione e consegna PHP sono stati ripristinati. Send Mail di Joomla era No e il task di invio non è mai stato eseguito. Due iscrizioni sintetiche hanno creato due notifiche pending, tentativi zero, per indirizzi `example.invalid`; nessuna spedizione. Per le prove successive sono state disattivate anche tutte le quindici notifiche operative di JD Learn. Nessuna nuova accettazione integrale; non sono attestati SMTP, ClamAV operativo o altri hosting.
