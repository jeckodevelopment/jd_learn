# Collaudo Joomla su JD Learn 0.74.52-dev — 14 dicembre 2026

Installazione pulita con il gestore estensioni su Joomla 6.2.2. Il messaggio nativo ha confermato il successo; prima delle prove è stato configurato Send Mail = No. Tutti i dati usati sono sintetici. Le prove sono osservazioni manuali di browser, non una deduzione dalla CI. Nessun requisito viene promosso ad accettazione integrale con questo lotto.

## Ritiro e ripristino del docente con filtri attivi

**QA-LCM-07452-TEACHER-RETURN-FILTERS — Superato, evidenza parziale (LCM-04).** Su un profilo sintetico con accesso Registered, cercato per titolo e filtrato per accesso, Unpublish ha riportato alla lista Teachers con il profilo Unpublished e ha conservato ricerca e filtro. Dopo Trash, selezionando Trashed il profilo era nel cestino. Restore è tornato alla lista con ricerca e accesso conservati; reimpostando Status su Unpublished, il profilo risultava ripristinato, non pubblicato e con lo stesso accesso. Ricollaudo puntuale della correzione #1602/#1573: non rieseguiti i casi di cancellazione con riferimenti.

## Ripristino nativo della biografia docente

**QA-CORE-07452-TEACHER-BIOGRAPHY-NATIVE-RESTORE — Superato, evidenza parziale (CORE-16).** Su un profilo sintetico sono state salvate due biografie. In Versions di Joomla è stata selezionata la versione precedente e premuto Restore: la pagina è tornata all’editor del docente senza errore e mostrava la prima biografia, con accesso Registered ancora selezionato. Nessuna prova concorrente o di risultati didattici in questo caso.

## Ripristino nativo del titolo del percorso

**QA-CORE-07452-PATHWAY-NATIVE-RESTORE — Superato, evidenza parziale (CORE-16).** Creata una categoria nativa dei percorsi e un percorso sintetico in bozza; salvato un secondo titolo e ripristinata la prima revisione da Versions. Joomla ha mostrato “The selected pathway version was restored.” L’editor ha conservato la categoria e mostrato il titolo originale. Ricollaudo punto #1591/#1606: non sono stati usati corsi associati o campi aggiuntivi, né rieseguiti sul browser i casi di ordinamento, struttura didattica e concorrenza.
