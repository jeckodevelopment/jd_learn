# Verbale Joomla 0.74.69-dev – Aiuti contestuali e date del quiz

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Aiuti e controlli condizionali in italiano e inglese

Tab aperte via Invio; rilevati 16 aiuti visibili per lingua su cinque schede (video, MP4 protetti, allegati, attestati e retention), testo leggibile senza HTML in chiaro e aria-describedby sui controlli osservati. Nella stessa lezione video di una V4 non pubblicata, simulati in entrambi gli idiomi i passaggi video→testo→audio→video: mantenute nel form le due date, sorgente e soglia 1; i controlli video sparivano per testo/audio e l'aiuto alla trascrizione seguiva il contesto. Cancel/Annulla confermato, riapertura senza quelle date non salvate.

Nel quiz, passaggio da fisso a casuale, significato di zero per timer/tentativi, intervallo di estrazione 1–200 e vincolo con il pool. Due righe di domanda con aiuti Punti distinti, nessun ID duplicato o chiave grezza nel campione. Ripristinata lingua backend predefinita EN. Non sono stati verificati lettore di schermo, viewport mobile o tutti i form.

## Finestra di disponibilità del quiz

In V4 bozza di un corso sintetico, quiz con due domande distinte, estrazione casuale 2 e timer 3. Le date invertite sono state respinte preservando gli altri valori. Le date corrette sono rimaste alla successiva riapertura; dopo svuotamento, entrambi gli estremi sono tornati vuoti senza perdere il timer. Il messaggio di rifiuto citava impropriamente le finestre di pubblicazione del corso, non la finestra pertinente al quiz: [#2012](https://github.com/jeckodevelopment/jd_learn/issues/2012). La bozza non è stata pubblicata e nessun invio è stato eseguito. Riscontro supplementare su STA-02 già accettata, senza nuova promozione.

## Proroga e annullamento di un tentativo

Dopo le verifiche di bozza, trasformata soltanto la copia del video in testo, aggiunto un quiz da 3 minuti con due domande casuali su due. Revisione V4: una aggiunta, una modifica, una iscrizione preservata per ciascuna V1–V3. Pubblicata V4 per la sola prova; nuovo discente ordinario Registered in E11. Avviato il primo tentativo (180 s), salvata una risposta.

Refresh extension preview mostrava la scadenza proposta spostata da 14:20:51 a 14:21:51 UTC e nessuna mutazione; conferma esplicita, una sola riga audit per lo stesso tentativo. Dopo reload, stesso tentativo e risposta, +60 s. Completato regolarmente 2/2 e corso 33%. L'anteprima di annullamento con restituzione stimava completamento Sì→No e tentativi usati zero, prima della conferma il corso era ancora 33%. Confermato, il tentativo originale mostrava Attempt invalidated 2/2 Counts No e progresso 0%. Il secondo tentativo ha ricevuto i 180 s ordinari, senza proroga ereditata. Ricollaudo [#1644](https://github.com/jeckodevelopment/jd_learn/issues/1644) senza invii, attestati o modifica software.

## Logout, sospensione e scadenza dello stesso tentativo

Nel secondo tentativo, salvata una risposta. Logout nativo dalla pagina quiz ha aperto la scheda pubblica del corso, senza 401. Al nuovo login, Resume → Open quiz ritrovava stessa domanda, risposta, contatore 1/2, deadline 14:22:18 UTC e nessuna proroga. Sospensione della sola erogazione del corso, non dell'iscrizione (riepilogo quattro iscritti e un tentativo), confermata con motivazione e audit; aula autenticata restituiva 403 «Learning delivery is suspended for this course». Resume course nativo ha registrato il ripristino; ancora stesso tentativo, risposta e deadline. L'anteprima Cancel enrollment rifiutava la transizione mentre il tentativo era aperto, senza mutazioni.

Prima della scadenza, il task Joomla manuale terminava senza cambiare Open né il primo tentativo già invalido. Lasciato il browser sulla scheda pubblica, dopo la scadenza il backend in sola lettura mostrava ancora Open; esecuzione manuale #5 ha chiuso il secondo tentativo una sola volta come Expired 1/2 Counts Yes, mentre il primo restava invalido 2/2 Counts No. Una ripetizione era idempotente. Disabilitato di nuovo il solo task #5, task posta #4 invariato.

Dopo expiry, l'anteprima di cancellazione mostrava zero tentativi aperti e la conferma esplicita sul solo E11 sintetico ha registrato Active→Cancelled. Nel frontend «Your enrollment was cancelled. The classroom is not available.» senza Resume o nuova iscrizione; entrambi gli esiti storici ancora visibili con valori originali. Uscita e blocco del discente mantenendo solo Registered. Nessuna deduzione su cron di hosting, worker remoto, SMTP o altro browser.

## Tag docente persi dopo aggiornamento della biografia

Discente sintetico con Registered e gruppo docente dotato soltanto di Edit Own, senza accesso amministrativo: vedeva Edit profile sul docente collegato Alfa, non su Beta. L'amministratore aveva associato lo stesso tag pubblico sintetico ad Alfa e al corso; la voce Joomla Tagged Items elencava entrambi e i link funzionavano. Il form front della biografia non mostrava il campo Tag. Dopo il solo salvataggio della biografia, Alfa scompariva da Tagged Items e il form admin mostrava tag vuoti, mentre il corso rimaneva.

Controllo A/B/A: riassegnare il tag ha riportato entrambi i risultati; il nuovo salvataggio front della biografia originaria ha tolto di nuovo solo il tag docente. Durante l'edit, il normale checkout impediva la modifica separata da admin e il salvataggio lo ha liberato. Difetto [#2014](https://github.com/jeckodevelopment/jd_learn/issues/2014) di conservazione dei dati nel profilo docente; il controllo corso rimane positivo e non si cambia l'accettazione CORE-09 del perimetro 1.0.
