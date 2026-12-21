# MAIL-03 — blocco riscontrato e ricollaudo locale del candidato

Il 21 dicembre 2026 su clone isolato (Joomla 6.2.1 / JD Learn 0.74.70-dev, MariaDB; solo utenti e recapiti sintetici) il task produceva le righe per le nuove lezioni, ma le scartava senza raggiungere SMTP anche con discenti idonei. Nel clone una diagnostica temporanea, poi rimossa, ha circoscritto l'errore PHP alla chiamata `DatabaseQuery::bind()`: il secondo argomento richiede una variabile e non una conversione diretta. La stessa forma era presente nella guardia per gli aggiornamenti di corso.

Il candidato 0.74.71-dev mantiene i controlli e passa variabili locali ai quattro bind. Installato su un nuovo clone, ha dato:

- **25 recapiti SMTP** reali su ricevitore loopback: 24 rilasci assoluti e un rilascio relativo, oggetti IT/EN. Batch con 4, 5, 5, 5, 5, 1 recapiti, senza sforare il limite cinque né ripetere invii. Esclusi discente iscritto dopo il rilascio e regola relativa senza data d'inizio. Perduto il livello di accesso del discente dopo l'accodamento, la riga è stata saltata e i dati redatti.
- Nessun invio al salvataggio editoriale nativo o dopo migrazione nativa a una versione didatticamente identica. Una migrazione confermata con cambiamento del contenuto didattico ha generato un solo recapito IT. L'override esplicito OFF ha prevalso sul globale ON, e l'esplicito ON ha consentito l'invio con globale OFF.
- Regressione nativa separata: quattro riscontri sui guard pre-SMTP (destinatari correnti ammessi, recapiti non più corrispondenti respinti); suite Joomla di revisione pubblicazione con 60 verifiche passate.

Collaudo candidato documentato qui senza promozione anticipata della matrice: il verbale di accettazione integrale dovrà collegare l'artefatto CI dell'esatto runtime dopo l'integrazione. Non sono stati coinvolti produzione, servizi SMTP esterni o dati reali.
