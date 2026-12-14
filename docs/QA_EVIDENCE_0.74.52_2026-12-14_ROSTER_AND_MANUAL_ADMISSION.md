# Registro iscritti e ammissione manuale — 14 dicembre 2026

Joomla 6.2.2, Atum; JD Learn 0.74.52-dev. Solo entità sintetiche. Nessun invio o accodamento richiesto; Send Mail e le notifiche dei due corsi erano disabilitati.

## REP-02: filtri distinti e separazione per corso

- Nel corso A due iscrizioni Active: una In progress allo 0% ed una Completed al 100%. Combinando Active con In progress o Completed ritorna la singola riga pertinente; Not started ritorna zero e il relativo messaggio. Le date sono in UTC, e la riga in corso non ha data di completamento.
- Nel corso B il discente ancora in corso in A risulta Completed al 100%, con una diversa iscrizione. L'orario di completamento coincide con quello della consegna superata; l'ultima attività risulta successiva per effetto del tentativo non superato.
- Nel corso B, prima di ammettere il secondo discente, Search learners con identificatore esatto ritorna uno, con termine assente zero; Active + Not started ritorna zero e Active + Completed uno. Prova supplementare: REP-02 era già accettato.

## ISC-01: ammissione manuale e guardia del flusso di approvazione

- Sul corso B con iscrizione automatica e accesso Registered, l'anteprima per un discente Registered non ancora iscritto mostra edizione e versione attese, lingua en-GB, un posto occupato e nessun limite. Preassegnazione non selezionata.
- Una conferma esplicita, con motivazione, dà «Manual enrollment recorded.» e una registrazione di audit. Riaprendo il roster compaiono esattamente due righe: la nuova Active, Not started allo 0%; l'altra Completed al 100% con data invariata.
- Una nuova anteprima per lo stesso utente mostra «This user is already enrolled in this edition. Status and progress are preserved.» e la stessa iscrizione, senza una nuova conferma. L'occupazione resta due.
- Sul corso A, che usa l'approvazione, la toolbar propone comunque Manual enrollment. Check and preview apre una pagina Joomla 409 «Use the dedicated approval workflow for this course.» L'ammissione manuale non procede, come previsto; l'interfaccia non indirizza all'approvazione. Difetto [#1677](https://github.com/jeckodevelopment/jd_learn/issues/1677).

Non collaudati in questa prova: limite di capienza effettivo, ruolo amministrativo delegato e variazioni tra anteprima e conferma. ISC-01 rimane parziale.
