# Verbale Joomla supplementare: 9K, materiali V4, accesso nativo e lingua italiana

17 dicembre 2026, riscontri dei checkpoint 21:11 e 21:15 UTC. Joomla 6.2.2, Atum/Cassiopeia, istanza di prova effimera, solo dati sintetici. [Candidata 0.74.69-dev, PR #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775). Nessuna nuova accettazione: baseline 120/234. Nessun intervento su produzione, canale stabile o core Joomla.

## Rifiuto del formato e recupero

Nella bozza V4 del corso #1 selezionato un file innocuo con estensione PDF incoerente con il contenuto. Aggiunta rifiutata con “File type or content is not allowed. Check its name, format and integrity.” e nessuna riga aggiunta. Il rifiuto è corretto, ma Joomla mostra una pagina di errore separata e il titolo immesso non è più presente riaprendo il form ([#1918](https://github.com/jeckodevelopment/jd_learn/issues/1918)).

## Limite e recupero nel modulo

Impostato un limite JD Learn di 1,00 MiB; selezionato un TXT valido e innocuo di 1.120.000 byte. Il form si è riaperto nello stesso contesto con titolo conservato, invito a riselezionare il file e conteggio immutato. Riscontro supplementare su [#1812](https://github.com/jeckodevelopment/jd_learn/issues/1812), senza chiusura dell'issue.

## Quarantena e pubblicazione

Con scansione obbligatoria e socket assente, caricato un TXT innocuo di 54 byte. Il materiale privato #4 è rimasto in quarantena senza comando di download, presente invece per il PDF pronto #3 mentre la consegna PHP era attiva. Il controllo preliminare di V4 ha bloccato la pubblicazione perché il materiale non era pronto e la scansione era obbligatoria. Ripristinati scansione obbligatoria No, consegna PHP No e limite 20 MiB: il materiale non è diventato pronto e il controllo preliminare ha continuato a rilevare la quarantena, anche in italiano. Nessuna scansione riuscita o pubblicazione dichiarata.

## Gruppo, livello e rotte Joomla

Dopo la prima lezione testuale V3, l'utente sintetico #253 era al 50%. Impostato il livello di accesso formativo #7, associato al gruppo figlio di Registered #10. Senza appartenenza al gruppo, la scheda promozionale è rimasta visibile ma senza Riprendi. L'aggiunta del gruppo nella stessa sessione ha restituito Riprendi e il 50%; la rimozione l'ha nascosto lasciando lo storico al 50% e l'iscrizione #3 attiva su V3. A gruppo riassegnato, rimosso separatamente il gruppo dal livello, senza cambiare l'appartenenza dell'utente: il normale collegamento Riprendi già osservato ha restituito 403 con SEF. Dopo il ripristino del livello e la disattivazione temporanea di SEF, verificata la rotta non-SEF con Itemid 114 e il 50%; la revoca del livello ha restituito di nuovo 403 e la scheda non mostrava Riprendi né il contenuto riservato. Ripristino del livello: stesso 50%. Ripristinati SEF, livello formativo Registered e appartenenze originali. Nessuna azione diretta amministrativa o copertura completa di CORE-03 dichiarata.

## Smart Search e visibilità formativa

Con livello formativo Registered, la ricostruzione nativa dell'indice non ha incluso il corso. Passando solo il livello formativo a Public è comparsa esattamente una riga di tipo Course. Ripristinando Registered, la riga è stata rimossa automaticamente e la scheda promozionale è rimasta visibile. Nessuna indicizzazione su motori esterni dichiarata.

## Sessione italiana e preferenze

Installato il pacchetto lingua Joomla it-IT 6.2.2.1 senza cambiare la lingua globale; impostata la lingua frontend dell'utente #253 nelle opzioni native. Dopo nuovo accesso il documento risultava it-it: Presentazione, Calendario, Programma didattico e Riprendi. Stessa lezione V3 e stesso 50%, prima lezione Completata; Riprendi la formazione riportava il medesimo stato. Apertura con Invio di Materiali del corso: metadati del PDF privato e avviso italiano, senza apertura o download con consegna PHP disabilitata. In Preferenze, l'annuncio facoltativo era distinto dalle comunicazioni operative; casella azionata due volte da tastiera e lasciata non selezionata. Modulo non inviato: consenso, conferma, revoca e salvataggio non verificati.

## Accesso amministrativo e materiali in italiano

Accesso ordinario all'amministrazione con le credenziali sintetiche Registered: Joomla ha negato l'accesso con “You do not have access to the Administrator section of this site.” L'amministratore originario è rientrato temporaneamente in italiano dal selettore di login, senza modifica globale. Materiali extra mostra le stringhe grezze ready e quarantine nonostante i controlli localizzati ([#1920](https://github.com/jeckodevelopment/jd_learn/issues/1920)). Campo file jform_upload e gruppo anteprima jform_preview0/1 con etichette valide e istruzioni visibili; nel DOM/albero di accessibilità osservato manca l'associazione programmatica con le istruzioni ([#1921](https://github.com/jeckodevelopment/jd_learn/issues/1921)). Nessuno screen reader reale certificato. In Diagnostica, dettagli di configurazione aperti e chiusi da tastiera; quattro provider ancora disabilitati.

Audit coda email finale: Messaggi: 0, invio disabilitato, intervallo 5 minuti, ultima esecuzione Mai. Nessun invio, accodamento, esecuzione del task o prova SMTP.
