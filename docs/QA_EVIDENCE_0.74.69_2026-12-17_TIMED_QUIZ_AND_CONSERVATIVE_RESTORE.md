# JD Learn 0.74.69-dev | Quiz a tempo e revisione della domanda

17 dicembre 2026, Joomla 6.2.2, Atum/Cassiopeia, laboratorio sintetico. Candidata #1870, run 50074231963, artifact 17126876770, pacchetto SHA-256 7345669f8530739d01580e2f45a3c97e93d30b3ed5d48c9ef4daba48d36e2fa6.

- Domanda a scelta singola, revisione V1 «quale numero segue il due?», Tre corretta; peso 2. Nel quiz a 60 secondi del corso sintetico in V3 sono stati salvati limite 2 tentativi, peso 2 e revisione V1. La banca è poi passata alla V2 «… segue il tre?», Quattro corretta; il quiz ha mantenuto la V1. In anteprima di pubblicazione e pubblicazione nativa, i due discenti già presenti hanno conservato ciascuno la propria versione precedente, V1 e V2.
- Un nuovo discente in V3 ha visto la V1. Al primo tentativo ha salvato Tre alle 14:54:49 UTC; due schede dello stesso browser mostravano la stessa scadenza, 14:55:43 UTC, e la risposta salvata. Senza consegna manuale, alla scadenza il tentativo risultava Expired 2/2 e Passed sia lato discente sia nel riepilogo amministrativo.
- Al secondo tentativo ha rivisto la V1, scelto Quattro e usato Submit con conferma: Submitted 0/2. Entrambi i tentativi contano, il terzo non è offerto e il miglior esito resta 2/2. L’anteprima nativa di annullamento proiettava 0/2, completamento lezione Yes → No e 2 tentativi usati senza restituzione o 1 con restituzione. Nessun annullamento eseguito. In aula, 50% dopo il quiz; completata normalmente la lezione di testo rimanente, 100%.

Riscontri supplementari: QUI-06/EDGE-08 (stesso tentativo tra due schede e revisione del quiz invariata), QUI-04/QUI-07 (risultati e migliore prova), SCR-07 limitatamente al salvataggio riuscito. L’osservazione supporta anche la scadenza naturale di QUI-05, senza eseguirne il collaudo canonico completo né cambiare lo stato. Non è STA-02 (finestra didattica separata dal timer, tempo insufficiente, proroga) né STA-03 (distinzione dei motivi, revoca). Nessun dispositivo indipendente, disconnessione forzata, prova di cron/SMTP, revoca, invio duplicato, annullamento effettivo o accettazione integrale.

## Duplicazione e rimozione della sola copia in banca domande

**QUI-02, già Superata; ulteriore riscontro.** La domanda sintetica originale era Published, V2 attiva e In use. Il comando nativo Duplicate ha creato una domanda indipendente Unpublished, con revisione V1 derivata dall’originale V2, stesso testo, punteggio suggerito 2 e Quattro corretta. Annullato l’editor, solo la copia è stata spostata nel cestino (nuova revisione della copia: V2) e poi eliminata mediante normale conferma nativa. L’originale è rimasta l’unica riga, Published, V2 attiva e In use. Nessuna variazione di stato o conteggio delle accettazioni.

## Ripristino conservativo del corso dal cestino

**LCM-05, supplementare.** Il corso sintetico di consultazione è stato spostato nel cestino. Il riesame nativo dell’eliminazione permanente mostrava V1, un’edizione e zero iscrizioni: l’azione non era disponibile perché esisteva una versione pubblicata. Il ripristino ha riportato lo stesso corso in Unpublished, con accesso Registered, entrambe le lezioni testuali facoltative e V1 ancora Published. Nessuna eliminazione eseguita.

Gli stati di accettazione restano invariati.

## Aiuti nelle righe dinamiche di quiz e percorsi

**DOC-06, parziale; UI-02 già Superata.** Dopo l’aggiornamento alla candidata [#1874](https://github.com/jeckodevelopment/jd_learn/pull/1874), artifact 17131184277, SHA-256 `4489dacb9689fc0324deada5620c1e35e8c8537436bcf847201b095be9486fb9`, nella vista Quiz inglese (domanda fissa V1 da 2 punti, 60 secondi) e in quella Percorso i riferimenti `aria-describedby` delle righe iniziali e aggiunte dinamicamente raggiungevano il relativo suggerimento localizzato. Da una nuova apertura, i riferimenti iniziali erano ancora validi. Tab ha raggiunto il controllo con i 2 punti. Rimosse le righe temporanee senza salvare le definizioni. In italiano verificati i suggerimenti per le righe esistenti di entrambe le viste; Backend Language riportata a Use Default. Riscontro puntuale di [#1872](https://github.com/jeckodevelopment/jd_learn/issues/1872), senza lettore di schermo.

## Chiusura dei quiz scaduti da Scheduler nativo

**CORE-19, parziale.** Con notifiche disabilitate è stato predisposto un unico tentativo sintetico Open (—/2) nella V4, con scadenza alle 15:23:11 UTC e limite del task `close expired quizzes` a 1. Il discente ha salvato Tre normalmente e lasciato il quiz. Dopo la scadenza, `Run Task` ha mostrato Completed; prima di riaprire il quiz in frontend l’amministrazione riportava già Expired 2/2. Un secondo avvio manuale ha lasciato lo stesso unico tentativo Expired 2/2; il frontend ha confermato Passed e miglior punteggio 2/2. Disabilitato nuovamente il task dei quiz; task email rimasto disabilitato, nessun invio. Non prova l’esecuzione di un cron esterno.

## Migrazione con zero trasferimenti e aggiornamento anteprima

**AUT-04, già Superata: ricollaudo puntuale di #1800.** Dopo la pubblicazione verificata della V4, l’elenco mostrava quattro iscrizioni sintetiche: V1 al 100%, V2 allo 0%, V3 completata al 100% con data di completamento, V4 al 50%. Selezionata solo quella V2: l’anteprima verso V4 mostrava zero trasferimenti; la normale conferma con motivazione di prova ha creato una nuova iscrizione V4 attiva allo 0%, lasciando l’originale V2 Migrated allo 0%. Le altre sono rimaste invariate.

Per l’iscrizione V3 completata, nella sola anteprima verso V4 la scelta dell’equivalenza con il testo obbligatorio ha mostrato l’avviso e disabilitato la conferma; Refresh ha mostrato un trasferimento e riabilitato la conferma. Selezionato di nuovo lo zero esplicito, la conferma si è disabilitata fino al nuovo Refresh, che ha mostrato zero. Uscita senza migrare quell’iscrizione: resta nella V3 al 100%. Nessuna nuova accettazione.

## Attestato storico durante archivio e ripristino del corso

**LCM-05, supplementare.** Il corso sintetico partiva Published con V3 pubblicata e V4 Draft, rimasta intatta. Da My learning il discente titolare ha scaricato il proprio attestato prima dell’archivio e mentre il corso risultava Archived: entrambi i PDF sono di 1598 byte e coincidono al confronto binario e per SHA-256 `d1fba512509bee5685881af109feca75c40846cf6a02ec0af360e228bf161bc8`.

Restore ha riportato Published e V3, lasciando chiuse ammissioni ed erogazione; erano disponibili Open new admissions e Resume learning delivery. Prima della ripresa esplicita, il frontend ripristinato non mostrava Review. Dopo Resume learning delivery e riapertura delle ammissioni, Review è tornato; le iscrizioni V3 e V2 sono rimaste entrambe al 100%, con date di completamento originarie 13:44:32 e 13:18:39 UTC. Nessuna eliminazione, prova con utenze estranee o asserzione sul codice HTTP durante l’archivio.

## Limite residuo per le comunicazioni del docente

I riscontri in #1850 e dopo #1868 attestano la normale anteprima del docente assegnato senza accesso amministrativo generale al componente, non il vecchio 403 di #1790 (chiusa). Sono stati osservati anche il mancato accesso da corso estraneo e la nuova selezione dopo un destinatario divenuto non idoneo. Restano da provare l’autorizzazione al momento dell’accodamento/invio e un nuovo controllo di idoneità eseguito dal worker. MAIL-07 resta Parziale; nessun invio o accodamento effettuato da queste prove di anteprima.

## Campo lezione vuoto omesso senza perdere il valore zero

**CORE-10, supplementare; #1875.** Aggiornamento nativo riuscito con [artifact 17133203324 della #1876](https://github.com/jeckodevelopment/jd_learn/actions/runs/50088284200/artifacts/17133203324), pacchetto SHA-256 `c2b43f48e7c1d62f8a8a6e64385be306500f5ea418f97ce89a59b9de1949c5d7`. Nella lezione del discente già iscritto in V3, prima si vedevano l’etichetta e un elemento `dd` vuoto; dopo l’aggiornamento il contenitore non compare, mentre il testo e il 100% restano.

Per un altro discente V4, il testo di prova e il valore numerico effettivo `0` restano visibili, come prima della correzione, e il progresso rimane al 50%. La presentazione del corso è tornata Unpublished mentre l’edizione V4 è rimasta Published. [Riscontro in #1875](https://github.com/jeckodevelopment/jd_learn/issues/1875#issuecomment-7811199179). Nessuna nuova accettazione CORE-10.

## Uscita da My learning con destinazione Joomla predefinita

**CFG-03, supplementare; #1877.** Aggiornamento nativo Joomla 6.2.2 riuscito con [artifact 17134401775 della #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Da My learning in SEF e con il modulo Login Form senza destinazione esplicita, prima della correzione due discenti sintetici tornavano alla pagina privata e ricevevano 401. Dopo la correzione il normale Log out ha aperto il catalogo pubblico. L’apertura diretta della dashboard da ospite continua a mostrare il 401 localizzato senza interfaccia riservata.

Con Home esplicita era possibile tornare alla home pubblica con conferma di logout sia prima sia dopo la correzione. Ripristinata e verificata l’impostazione originaria vuota. Utenti sintetici bloccati a fine sessione, impostazioni temporanee ripristinate, coda email vuota e task di invio Disabled/Never. Nessuna modifica al core di Joomla o all’ambiente di produzione; nessuna nuova accettazione.

## Non riproduzione storica della prima pubblicazione in consultazione

Con Joomla 6.2.2 ufficiale in Atum/Chromium e il pacchetto storico JD Learn artifact 16936918431, due prime pubblicazioni V1 in Consultation only sono riuscite: una senza prerequisito e una dopo salvataggio e rimozione del prerequisito. Il risultato non identifica la causa originale e non chiude [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763#issuecomment-7811431584).
