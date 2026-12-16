# Collaudo Joomla: operazioni in bozza, sorgenti e anteprima operativa

16 dicembre 2026, 12:41–13:15 UTC. Joomla 6.2.2, Atum/Cassiopeia, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati e gli account sono sintetici.

## Riordino, copie e spostamento in V3 (AUT-01, CORE-20, SCR-13)

Dalla V2 pubblicata, **Edit curriculum** inizializza una V3 Draft separata. In V3, trascinata la maniglia di una lezione testuale sopra l'altra con puntatore desktop; il nuovo ordine permane dopo reload. **Duplicate lesson** crea una lezione con titolo diverso senza sovrascrivere l'originale. **Duplicate module** crea un secondo modulo con tre lezioni. **Duplicate course**, eseguita separatamente, crea un altro corso, **Unpublished**, V1 Draft, due moduli e sei lezioni. Tornati alla V3 sorgente, **Move to another module** sposta solo la copia selezionata: i due moduli contano 2 e 4 lezioni dopo reload, per un totale invariato di 6. Il discente iscritto a V2, dopo nuova autenticazione, vede ancora il programma originale senza copie e allo 0%. Nessuna pubblicazione della V3. Restano test senza JS, estensione dei ruoli e dei viewport, e le altre combinazioni.

## Sorgente video non supportata (DAT-04)

In una nuova lezione Video di V3, con provider disattivati, un riferimento sintetico su dominio riservato `.invalid` non viene salvato. **Save & Close** restituisce **Check the submitted values**, conservando titolo e riferimento nel form della bozza. Uscendo con **Cancel**, non compare una nuova lezione. **Extra materials** mostra il limite effettivo di 20 MiB e indica scanner non configurato. Non è stato osservato un caricamento concluso: nessuna deduzione su MIME, scanner, percorso, pubblicazione o consegna di file. Accettazione parziale.

## Messaggio operativo senza invio (MAIL-06, MAIL-07)

Come Super User, in **Course enrollments → Message learners**, due account sintetici risultano attivi. Deselezionato uno e aperta **Preview and confirmation**. L'anteprima mostra il testo sintetico e il conteggio di un destinatario, senza indirizzi visibili. Non selezionata la conferma di invio e non eseguiti invio di test o accodamento.

Con un account Manager/Registered, accesso backend Joomla riuscito. In JD Learn **Manage enrolments** risulta **Allowed** e **Access Administration Interface** **Not Allowed (Inherited)**. Il profilo docente è pubblicato, collegato all'account e l'assegnazione al corso è visibile nel suo editor. La pagina **Message learners** del proprio corso mostra 403. Tracciato [#1790](https://github.com/jeckodevelopment/jd_learn/issues/1790): chiarire il flusso supportato con delega, senza elevare il docente a gestione generale. Mancano ancora il caso positivo del docente e il relativo confronto con il corso non assegnato. Ripristinate opzione operativa su No e delega su Inherited, **Send Mail** resta No, **Email outbox: Messages: 0**, task disabilitato e mai eseguito. Nessuna accettazione integrale aggiuntiva.
