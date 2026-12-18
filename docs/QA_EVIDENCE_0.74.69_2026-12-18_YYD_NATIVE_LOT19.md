# Collaudo JD Learn 0.74.69-dev — Lotto serale 19

18 dicembre 2026, 20:22–20:31 UTC. Joomla 6.2.2 Atum/Cassiopeia, candidato e14f437 su clone e identità sintetiche. Nessuna modifica runtime al progetto. Notifiche del corso tutte No; invio Joomla disabilitato.

## Valutazione della scelta multipla

Corso #6, V1 (#20), quiz obbligatorio con unico quesito da 3 punti, risposte corrette Due/Quattro, distrattore Cinque, soglia 70%, quattro tentativi. E19: una sola risposta corretta → 0/3; due corrette più una errata → 0/3; entrambe e solo le corrette → 3/3 e corso al 100%; nuovo tentativo errato → 0/3, miglior esito sempre 3/3 e corso ancora 100%. Feedback non visibile nei primi due tentativi, visibile dopo il superamento. Dopo 4/4 non si può aprire un nuovo tentativo. Backend: quattro righe Submitted (0/3, 0/3, 3/3, 0/3), un solo completamento.

## Revisione del quesito e due coorti

Nuova revisione della stessa domanda in banca con corrette Sei/Otto. Il quiz pubblicato resta sulla vecchia revisione e lo storico continua a mostrare Due/Quattro, Best result 3/3 e 4/4 tentativi. La copia V2 resta inizialmente agganciata a v1; l'autore seleziona esplicitamente v2. Il diff indica un quiz modificato e nessuna migrazione; dopo la pubblicazione, un nuovo discente E20 V2 (#21) inizia da 0/4, vede Sei/Otto/Nove e supera con 3/3. E19 V1 resta Completed 100%, separato.

## Annullamento e ripetizione del singolo tentativo

Nel backend, selezionato soltanto il tentativo #10 di E20 con restituzione del tentativo. Impatto previsto: lezione 1→0, completamento rimosso, zero tentativi consumati. Dopo conferma, il tentativo originale resta in storico come Attempt invalidated 3/3 e non conta; frontend 0/4, corso allo 0%, motivazione amministrativa non visibile. E20 ripete e supera: un tentativo consumato su quattro, 3/3, storico invalidato preservato, nuovo completamento 100%. E19 e il suo completamento originale non cambiano. Nessun attestato o invio coinvolto.

## Preassegnazione senza autorizzazione implicita

Scheda corso #6 visibile a Registered, aula temporaneamente vincolata al livello Joomla sintetico. Manual enrollment senza preassegnazione rifiuta l'utente #615 e non mostra conferma. Con casella esplicita, l'amministratore vede l'avviso e crea un solo record E21, V2, senza concessione di gruppo. Il frontend personale mostra titolo, Not started e 0%, con avviso di autorizzazione ma senza Start. Assegnando manualmente il gruppo Joomla, nella stessa sessione appare Start per E21 e l'aula allo 0% si apre. Rimuovendo il gruppo la scheda torna a negare l'accesso; nessun tentativo è iniziato, E21 resta 0%, le altre due iscrizioni 100% restano immutate. Gruppi e livello del corso ripristinati. Outbox 19 Pending a zero tentativi, senza nuovi messaggi. Non è stato usato un componente di abbonamento o un servizio esterno.

Esiti puntuali, non promozioni di accettazione.
