# Collaudo Joomla: timer, Scheduler e ripetizione del download PDF

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12 (driver mysql). JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Istanza e dati sintetici. Il plugin Joomla **Behaviour - Backward Compatibility 6** era disabilitato. Una sola configurazione di hosting; nessuna verifica indipendente degli hash del core installato. Email non inviate o accodate nel collaudo.

## Scadenza nativa dello Scheduler

- Nel quiz facoltativo di 600 secondi, proroga autorizzata di un minuto sul primo tentativo aperto: scadenza UTC da 10:17:38 a 10:18:38, come da verbale precedente. Il discente ha lasciato la pagina del quiz prima della scadenza, senza selezionare risposte.
- Dalla lista **Scheduled Tasks**, eseguito solo il task sintetico **JD Learn: close expired quizzes**, regola **Manual Execution**, alle 10:18:42 UTC. In **Execution History**: una esecuzione, codice `0`, durata `0.010 s`. Prima di riaprire il quiz nel frontend, **Quiz attempt review** esponeva già `#1 Expired 0/1 Yes`. Poi il frontend ha mostrato **Time expired**, storico **Expired · 0/1**, possibilità di un nuovo tentativo e prossima durata 600 s. Task riportato a Disabled; task per consegna email mai abilitato o eseguito.
- Questo riscontro prova un'esecuzione manuale del plugin Task Joomla su un tentativo scaduto, non la configurazione cron del provider, retry con concorrenza, pulizia, elaborazione multipla o un invio esterno.

## Autorizzazione individuale, tastiera e persistenza della risposta

- Dal form **Quiz extra time**, registrata un'autorizzazione sintetica di un minuto per la sola iscrizione provata; la tabella mostra revisione, minuto, ragione, autore e data. Il nuovo tentativo è stato avviato con Enter: durata 660 s, di cui 60 s individuali, scadenza 10:31:16 UTC e zero proroghe su questo tentativo.
- Con Enter sul rimando alla domanda e Spazio sulla risposta, la risposta selezionata è comparsa come **Answered**. Dopo il salvataggio automatico, il messaggio **Answers saved** ha aggiornato l'ora e la risposta è rimasta selezionata dopo ricarica. Il ritiro dell'autorizzazione nell'admin ha aggiunto una seconda revisione: il prossimo tentativo è tornato a 600 s senza cambiare la scadenza del tentativo già aperto.
- Controlli positivi su Chromium e un quiz a scelta singola, senza conclusioni su disconnessione reale o lettori di schermo.

## Guide installate e download

- Il manuale amministratore installato in IT/EN contiene gli stessi 29 identificatori di capitolo, senza ancore interne mancanti. Con lingua amministrativa IT, **Aiuto** ha aperto le guide locali per Dashboard, Enrollment, Materials, Certificate, Quizextend, Courseoperations e Courseannouncement. Ripristinata lingua backend EN. [#1779](https://github.com/jeckodevelopment/jd_learn/issues/1779) resta aperta, e non sono state percorse tutte le 29 viste in IT.
- Scaricato due volte dall'account titolare lo stesso PDF appena generato, PDF 1.4, una pagina, 1579 byte. Confronto byte per byte identico, SHA-256 `28862e095b28ced237d3f65bf4a9f14ff03ddde8e3821eb81d9ad27f86d73e9b`. Non equivale a prova di ripristino o rigenerazione.
