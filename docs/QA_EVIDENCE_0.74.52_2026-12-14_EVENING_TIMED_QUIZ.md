# Collaudo quiz con prerequisito, timer e tre tentativi · 14 dicembre 2026

**Ambiente:** Joomla 6.2.2, JD Learn 0.74.52-dev, installazione isolata; Atum e Cassiopeia en-GB. Solo personaggi e contenuti sintetici; email globale disattivata e nessun evento attivo sul corso.

- Corso pubblicato con lezione di orientamento obbligatoria e quiz obbligatorio con quella lezione come prerequisito. Due domande pubblicate v1 e selezionate esplicitamente, una scelta corretta per domanda, peso uguale; soglia 70%, massimo tre tentativi, 60 secondi, feedback delle soluzioni dopo il successo o esaurimento.
- Un discente Registered parte a 0% e non può avviare il quiz: compaiono il blocco e il collegamento al prerequisito. Il completamento esplicito del testo porta al 50% e rende visibile il quiz.
- Tentativo 1: consegna con conferma, una corretta e una errata; esito **Not passed: 1/2**, possibilità di ritentare.
- Tentativo 2: selezionata e salvata una sola risposta corretta. Conferma visibile **Answers saved**, 1 di 2 risposte. Alla scadenza naturale di 60 secondi senza invio manuale: **Time expired**, storico **Expired · 1/2**, ancora non superato.
- Tentativo 3: entrambe corrette, consegna con conferma, **Passed: 2/2**, migliore 2/2, selettori in sola lettura e risposte corrette visibili. Indicato 3/3 e nessuna azione per un nuovo tentativo. L'aula mostra 100% e conferma che il risultato è stato salvato.
- Outbox verificata a 0 righe, task disabilitato e ultima esecuzione Never. Non sono stati verificati override individuali, ritardo fra tentativi, troncamento per altra finestra, video o provider esterni.

**Esiti:** prove integrative su prerequisiti e stati del quiz; verifica circoscritta a un timer semplice, non accettazione piena di STA-02, SCR-06 o AUT-03.
