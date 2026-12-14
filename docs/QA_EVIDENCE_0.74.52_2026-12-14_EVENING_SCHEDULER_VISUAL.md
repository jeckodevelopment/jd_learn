# Scadenza quiz dal Joomla Scheduler - prova JOO-04 / CORE-19
14 dicembre 2026, Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici e sito disposable; nessun invio.
- Corso isolato, edizione V1: completato l'orientamento al 50%. Nel quiz a tre minuti, salvata una risposta corretta su due; il frontend conferma «Answers saved» e mostra scadenza 17:43:41 UTC. Uscita dalla pagina del quiz verso altra pagina Joomla dopo il salvataggio, senza consegna.
- Dopo il termine e prima di riaprire il quiz, eseguito da Joomla Scheduled Tasks solo il task manuale sintetico «JD Learn: close expired quizzes». Modale «Status: Completed» e Joomla Execution History «Executed: 0», una esecuzione (0,011 secondi). Il log nativo conferma l'esecuzione, non espone l'identificativo del tentativo trattato.
- Riaperto il quiz: «Time expired.», «Not passed: 1/2», «Attempts: 1 / 3», una sola riga «Attempt 1 · Expired · 1/2». La risposta Blu è ancora selezionata e bloccata. Ripetuto lo stesso task: seconda esecuzione con successo (0,001 secondi); il quiz conserva un solo tentativo scaduto, stesso punteggio. Il campione dimostra il comportamento osservato con il task e senza consegna dell'utente, non isola un eventuale controllo di scadenza anche all'apertura.
- Disabilitato il task sintetico, riportato il corso a Unpublished (V1 storica ancora Published). Task posta lasciato disabilitato: coda 0, «Last execution: Never».
- Collaudo parziale: non configurati cron del provider, pulizia, invio posta, carico o matrice dei ruoli; i tempi osservati non sono un benchmark.

---

# Campione di focus e contrasto su Cassiopeia - UI-08, AC-135
14 dicembre 2026; JD Learn 0.74.52-dev, Joomla 6.2.2, frontend inglese, discente sintetico. Solo frontend di prova e pagine native.
- Scheda corso in erogazione: titolo 40 px, peso 600, RGB 34/38/42 su bianco, 15,23:1. L'azione Resume a 16 px ha testo bianco su RGB 17/40/85, 14,40:1.
- Nel flusso da tastiera intorno al link Resume, categoria e collegamento del programma mostrano outline visibile solid 3 px RGB 17/40/85. Non è stato misurato l'intero ordine di tabulazione.
- In My courses si vedono stati In progress e Completed; titoli sezioni 32 px e H1 40 px, 15,23:1. Azione Resume a 16 px e peso 600: 14,40:1. La scheda in corso verificata mantiene 50% e mostra Classroom available.
- Rapporto calcolato dai colori opachi computed: non è una certificazione di conformità, non copre tutte le superfici intermedie, né zoom, template indipendente, quiz e revoca. Esito parziale.
- In My courses, Tab dal pulsante Filter porta a Resume, che mostra anch'esso outline solid 3 px RGB 17/40/85. Il collegamento di menu dal cruscotto torna al catalogo con Search and filters.
