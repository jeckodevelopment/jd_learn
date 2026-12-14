# Collaudo Joomla: revoca e scadenza del quiz, 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Cassiopeia e Atum en-GB. Solo corso e account sintetici; nessuna notifica configurata.

## Quiz senza timer: revoca del livello e ripresa

1. Il Registered sintetico apre nell'iscrizione V3 un quiz configurato con durata zero, avvia il tentativo 1/3, seleziona la risposta di prova e preme **Save answers**. Vede la conferma di salvataggio e la scelta selezionata.
2. L'amministratore modifica nel corso **Learning content access** da **Registered** a un livello di prova senza membri. La stessa pagina del tentativo non si apre più: **403 – You cannot access this course at the moment**. Non compare un motivo del timer.
3. Ripristinato **Registered**, lo stesso tentativo mostra la risposta ancora selezionata e il contatore 1/3. **Submit attempt**, con conferma esplicita, produce **Passed: 1/1**. Nel registro l'iscrizione V3 esistente risulta **Active · Completed 100%**, senza iscrizioni duplicate o modifiche alle altre versioni.

## Quiz a tempo: revoca dell'account e risposte autorizzate

1. Creare la copia V5, impostare due minuti nel quiz in bozza, rivedere e pubblicare solo per nuove iscrizioni. Le quattro assegnazioni precedenti restano sulle versioni assegnate. Iscrivere alla V5 il solo discente sintetico. **Start** apre la nuova iscrizione e **Open quiz** il quiz richiesto.
2. Avviare il tentativo 1/3 alle 21:51:07 UTC, con scadenza 21:53:07 UTC, e salvare la risposta di prova prima della revoca (**Answers saved**, 21:51:12 UTC).
3. Bloccare il solo discente in Joomla. Nella scheda già aperta premere **Save answers** senza cambiare la risposta: **Quiz access is unavailable. Reload the page after access is restored.** L'input e il comando sono disabilitati. Il diniego è distinto dalla scadenza del timer e non conferma un nuovo salvataggio.
4. A timer scaduto, mantenendo l'account bloccato e senza riaprire il quiz, eseguire manualmente in **Scheduled Tasks** il solo task JD Learn di chiusura quiz scaduti. Alle 21:53:11 UTC esito **Completed**; nel registro la stessa iscrizione V5 è al 100%, con completamento alle 21:53:07 UTC. Una seconda esecuzione non duplica la riga e non cambia gli orari. Sbloccato l'account, lo stesso tentativo è **Time expired / Expired · 1/1**, con la risposta salvata prima del blocco ancora selezionata e disabilitata. Non è stato eseguito il task email.
5. Nel secondo tentativo a tempo, salvare la risposta, revocare il livello di accesso del corso e premere **Save answers** nella scheda rimasta aperta mentre il timer è ancora a 1:59. Ritorna il diniego di accesso, non il motivo di scadenza. Ripristinare **Registered**: stessa risposta, stessa scadenza 21:55:57 UTC, invio normale **Attempt 2 Submitted · 1/1**. Il primo tentativo resta scaduto e distinto.
6. Ripetere sul quiz senza timer dell'iscrizione V2: l'autosalvataggio della scheda aperta dopo la revoca mostra lo stesso diniego, con risposta e comando disabilitati. Ripristinato il livello, risposta già presente, conferma e invio completano V2 al 100%; V3 e V5 sono iscrizioni distinte.

## Finestre individuali: riscontro nativo separato

Clone isolato Joomla 6.2.2 con la stessa candidata, servizi nativi, quattro casi con account e dati sintetici. Il limite viene predisposto nel fixture (non dalla UI dell'hosting). Alla scadenza di iscrizione e, separatamente, alla scadenza di edizione: a timer zero, il nuovo salvataggio torna `COM_JLMS_LEARNING_WINDOW` e la riga del tentativo resta immutata; a timer attivo, l'ingresso ordinario torna lo stesso motivo, ma il tentativo già avviato può essere consegnato a 1/1 prima della scadenza originaria, che non cambia. Nella verifica finale con notifiche del corso disattivate: variazione outbox zero.

## Copertura STA-03, 1.0.0 (AC-51, AC-59)

- **Motivi distinti:** revoca accesso e scadenza del timer osservate qui. Sospensione della fruizione e chiusura didattica distinte nel [verbale precedente](QA_EVIDENCE_0.74.18_2026-12-11.md), casi QA-STA-07418-TIMED-DELIVERY-SUSPENSION e QA-STA-07418-EDITION-END-ACTIVE. Altri limiti e priorità nel [verbale sulle finestre](QA_EVIDENCE_0.74.52_2026-12-14_EVENING_WINDOW_PRECEDENCE.md).
- **Priorità della revoca:** account bloccato e livello revocato impediscono nuovi salvataggi prima della scadenza; la risposta già salvata si ritrova dopo il ripristino. Il caso senza timer è verificato su due edizioni.
- **Chiusura autorizzata:** il task chiude un tentativo scaduto con account bloccato usando la sola risposta già salvata; il rilancio è senza effetti ulteriori.
- **Coerenza fra contesti:** diniego su apertura URL e salvataggio in scheda aperta; esito del quiz e registro concordano; le finestre di edizione e iscrizione hanno riscontro nativo separato. Interfaccia osservata en-GB: nessuna nuova attestazione della localizzazione italiana, dell'esecuzione programmata su hosting o degli altri scenari ISC-07.
