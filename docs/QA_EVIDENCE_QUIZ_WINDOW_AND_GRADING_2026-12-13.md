# Collaudo Joomla: finestra di lezione e risposte multiple

Prove manuali su Joomla 6.2.2, JD Learn 0.74.47-dev (`dea1e4ffaecf8dbf82a6452cb55048242c0d4e4a`), corso e account sintetici su istanza di collaudo. Nessun ambiente di produzione.

## Blocco prima della chiusura della lezione

**QA-STA-07447-QUIZ-LESSON-WINDOW-MINIMUM-START · STA-02 / AC-51.** Nella V3 pubblicata, il quiz durava 60 secondi e la finestra della sola lezione terminava alle 22:43:23 UTC. Non erano configurati apertura della lezione, limiti di edizione/iscrizione o tempo individuale. Alle 22:39:07 UTC il discente iscritto a V3 aveva 0/1 tentativi e poteva avviarne uno. Dopo la pubblicazione di V4 senza migrazione, alle 22:42:26 UTC lo stesso quiz assegnato a V3 mostrava 57 secondi residui: il comando di avvio non era disponibile e il messaggio spiegava che non si accorcia automaticamente la durata e non si consuma alcun tentativo. Il contatore restava 0/1. Nessuna prova del confine a esattamente 60 secondi o del comportamento con proroga in questo caso.

Alle 22:43:25 UTC la pagina riportava ancora 0/1, senza comando di avvio, con il messaggio «The enrollment is outside its permitted educational window». Nel caso provato il vincolo proveniva dalla lezione e non dall'iscrizione: il testo non distingue i due livelli, pur applicando correttamente il blocco.

## Corrispondenza esatta e stabilità del risultato

**QA-QUI-07447-EXACT-CHOICE-AND-FEEDBACK · QUI-01, QUI-04, QUI-07.** Creata e pubblicata dalla banca una domanda a scelta multipla con tre opzioni, due corrette. Il quiz V4 ha una domanda da un punto, soglia 70%, niente timer, tre tentativi e feedback dopo il superamento o l'esaurimento. Un nuovo discente compila, salva e consegna tre tentativi: una sola risposta corretta → 0/1; entrambe le corrette più una errata → 0/1; esattamente entrambe le corrette → 1/1. Nessun feedback puntuale nei primi due tentativi; risposte corrette disponibili al terzo, quando il discente supera la soglia ed esaurisce i tentativi nello stesso momento. Lo storico mostra 1/1 e due 0/1, il miglior esito è 1/1, l'aula indica 100% e completamento. I due trigger del feedback non sono stati verificati separatamente. Ambito parziale: non copre gli altri formati di domanda, la rivalutazione, le omissioni o la soglia con arrotondamento.

**QA-QUI-07447-QUESTION-REVISION-HISTORICAL-RESULT · QUI-06.** Modificata nella banca la combinazione corretta della stessa domanda, confermando il passaggio da v1 a v2. Alla riapertura del quiz già concluso, JD Learn mostra le risposte corrette originali, ancora tre tentativi con esiti 1/1, 0/1 e 0/1; il miglior risultato resta 1/1. Non è stato modificato un tentativo in corso in questa prova. Uscita dal frontend, due account di test bloccati, outbox a zero.

## Chiusura della lezione durante un quiz senza timer

**QA-STA-07447-UNTIMED-ACTIVE-LESSON-CLOSE · STA-02 / AC-51.** In V5, comunicata la regola del quiz senza timer, la sola lezione scadeva alle 22:47:45 UTC. Il terzo discente aveva iscrizione attiva senza date proprie. Avviato il tentativo (1/3) alle 22:46:14 e salvate due risposte alle 22:46:18; la ricarica prima della scadenza conservava entrambe. Alle 22:47:47 la scheda lasciata aperta mostrava le due selezioni in sola lettura: caselle, salvataggio e consegna tutti disabilitati. Ricaricando alle 22:47:54, la pagina quiz restituiva 403 «This lesson is no longer available». Non si attesta un voto finale del tentativo né l’esito di un worker; non copre gli altri tipi di finestra. Logout, terzo utente di prova bloccato, nessun messaggio in outbox.
