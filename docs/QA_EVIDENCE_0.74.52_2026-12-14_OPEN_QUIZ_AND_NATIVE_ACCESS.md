# Collaudo Joomla: quiz aperto, sospensione e accesso nativo

14 dicembre 2026 · Joomla 6.2.2 · JD Learn 0.74.52-dev · Atum e Cassiopeia en-GB. Solo account e corsi sintetici; invio posta globale e notifiche dei due corsi disattivati.

## Tentativo di quiz sospeso e poi ripreso

- Il discente ha avviato il quiz senza timer, selezionato una risposta e ricevuto «Answers saved.» prima della consegna. L'anteprima di sospensione mostrava un quiz aperto e avanzamento 0/1.
- La conferma ha prodotto una sola transizione Active → Suspended. Ricaricando la lezione nella stessa sessione lo studente ha ricevuto 403, senza comandi del quiz. Reactivate ha registrato la sola transizione opposta.
- Il discente ha ritrovato lo stesso tentativo e la risposta selezionata. Dopo Submit attempt e conferma: Passed 1/1; aula e registro indicano Completed al 100%, senza alterare l'altra iscrizione.
- Il gruppo Joomla Manager con il solo permesso «Manage enrolments» concesso sul corso non ha potuto aprirne il registro: 403. Non è stato attribuito a questo test il caso positivo del gestore con accesso amministrativo al componente. Permesso per corso ripristinato a Inherited e gruppo temporaneo rimosso.

## Revoca di gruppo o livello nella stessa sessione

- Creati un gruppo figlio di Registered e un viewing access level nativo dedicato. La scheda promozionale è rimasta pubblica. Il livello di fruizione è stato assegnato al corso B; il discente con il gruppo ha aperto l'aula e visto il completamento già salvato.
- Rimosso solo il gruppo di prova dal discente, senza logout: la stessa aula ha restituito 403. Catalogo e area personale hanno mostrato i metadati e il 100% storico con avviso di permesso mancante, ma senza Review per il corso B. Ripristinando il gruppo l'aula si è riaperta con il risultato precedente.
- Ripetuta la revoca modificando la composizione del solo viewing access level lasciando integro il gruppo del discente: 403; dopo il ripristino, la lezione è tornata accessibile.
- Con la cache conservativa Joomla attiva e SEF attivo, un discente vedeva due corsi completati al 100%. Dopo logout il catalogo ospite non ha mostrato i progressi personali. Con il secondo account, privo del gruppo, la stessa vista Completed mostrava il solo corso B al 100% con avviso di accesso; nel catalogo il corso A risultava In progress. Non sono stati verificati rinnovo token, player, consegna file, Finder o cache di pagina/CDN.
- Ripristinati cache disattivata, livello didattico Registered e appartenenze originali. Nessun requisito è promosso ad accettazione integrale in questo lotto.
