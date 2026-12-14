# Collaudo limite originario del quiz senza timer · 14 dicembre 2026

JD Learn 0.74.52-dev e Joomla 6.2.2, Atum/Cassiopeia en-GB, dati sintetici.

1. Pubblicata V4 per le sole nuove iscrizioni. Impostato timer quiz 0 secondi e nessuna finestra propria della lezione. Termine di erogazione del corso alle 15:53:00 UTC. Nuovo discente Registered iscritto a V4, orientamento completato, frontend mostra 0/3 e la chiusura 15:53:00. Primo tentativo aperto alle 15:50:56; Blue salvato con conferma (15:51:03).
2. Mentre il tentativo era aperto, l'amministratore estende il corso al medesimo giorno 16:10:00 UTC e verifica il valore al rientro. Ricaricando prima del limite originale, Blue resta selezionato e il registro indica Open.
3. Alle 15:53:00.878 UTC l'interfaccia lasciata aperta visualizza ancora Salva. Provato il normale salvataggio aggiungendo la seconda risposta: risposta del componente «The enrollment is outside its permitted educational window», editor disabilitato. Ricaricando: Joomla 403 con lo stesso messaggio. Il registro conserva #1 Open non consegnato, senza punteggio. Il solo allungamento del termine non autorizza modifiche al tentativo originario. La pagina di estensione mostra «An untimed attempt does not need an extension» e non permette conferma né crea righe di audit.
4. L'amministratore mostra l'anteprima di annullamento con restituzione (tentativi usati previsti 0), conferma con motivazione sintetica registrata. Segue ritorno alla scheda con Resume e 16:10, quiz 0/3, primo tentativo «Attempt invalidated». Nuovo tentativo #2, senza risposte precompilate, avviato dopo 15:53, consegnato e Passed 2/2. Frontend 1/3; backend #2 Submitted 2/2 conta, #1 Attempt invalidated non conta. Non attribuito un punteggio al primo tentativo.

Esiti specifici per STA-02, STA-03 e revisione annullamento. Non dimostra tutte le combinazioni delle cinque finestre, localizzazione o conservazione byte per byte delle risposte del tentativo annullato.

---

# Collaudo delle tre scadenze concorrenti del quiz · 14 dicembre 2026

JD Learn 0.74.52-dev e Joomla 6.2.2, Atum/Cassiopeia en-GB, dati sintetici.

1. Pubblicata V5 per le sole nuove iscrizioni, le assegnazioni precedenti restano sulle loro versioni. Il nuovo discente Registered riceve V5; orientamento completato al 50%. Quiz 120 secondi e fine lezione 16:07 UTC; fine pubblicazione 16:00, fine erogazione 16:10. La schermata mostra 16:00, 0/3 e avvio disponibile.
2. Portata soltanto la fine pubblicazione a 16:09. Dopo ricarica prevale la sola chiusura lezione 16:07, tempo base 120 s e contatore invariati. Portata soltanto l'erogazione a 15:58:15: questa prevale, 120 s richiesti / 91 disponibili alle 15:56:44, messaggio esplicito, niente avvio o consumo (0/3).
3. Ripristinate pubblicazione 16:00 ed erogazione 16:10, lezione invariata a 16:07. L'avvio torna disponibile. Tentativo #1 parte alle 15:56:54 con deadline 15:58:54. Una risposta salvata prima della chiusura; proroga operativa +300 s porta solo la deadline corrente a 16:03:54 (il prossimo tentativo resta 120 s). 
4. Verifica DOM a 15:59:06: in Cassiopeia en-GB quattro radio associate a etichette HTML e a gruppi con legend; timer role=timer con aria-live off, avvisi in canali separati polite/assertive; consegna raggiungibile da tastiera. Non attestata l'esperienza con screen reader, altri template o lingue.
5. Alle 16:00:07, ricaricando dopo la fine reale della pubblicazione, il quiz aperto conservava Blue e scadenza prorogata 16:03:54. Aggiunta Two e consegnato (dopo 16:00 ed entro 16:03:54): Passed 2/2 e backend #1 Submitted 2/2. Nessun nuovo avvio (1/3 usati, messaggio di finestra chiusa). La lezione e l'erogazione non avevano ancora raggiunto le proprie chiusure.

---

# Ricollaudo del titolo nella vista Preferenze · 14 dicembre 2026

JD Learn 0.74.52-dev, Joomla 6.2.2, Cassiopeia en-GB, utente sintetico autenticato.

- Nella voce di menu di prova, scheda Page Display, salvati Browser Page Title «QA tab title sentinel 1412», Page Heading «QA preferences heading sentinel 1412» e Show Page Heading su Show.
- Riaperto il backend: entrambi i valori e Show persistono. Dopo reload del frontend, sia document title sia H1 mostrano «QA preferences heading sentinel 1412», non il titolo tab configurato. Riprodotta [#1609](https://github.com/jeckodevelopment/jd_learn/issues/1609). Nessuna nuova segnalazione duplicata.
- Ripristinati entrambi i campi vuoti e Use Global (Hide); tab torna al titolo della voce. Non richiesto l’invio di conferme email.
