# Collaudo CORE-20: ruolo delegato e filtri amministrativi

20 dicembre 2026, 11:35–11:49 UTC. Joomla 6.2.2 Atum/Chromium, clone isolato, nessun invio email. JD Learn 0.74.69-dev, [artefatto CI 17347410208](https://github.com/jeckodevelopment/jd_learn/actions/runs/50578548114/artifacts/17347410208), SHA-256 `5ac67fe9c08ad43350225a520e8b31e6605c86f7d4471a09868cda985bca929a`.

## QA-20261220-CORE20-DELEGATED

**Liste e programma con ruolo limitato · Positivo, parziale**

Su clone Joomla 6.2.2 Atum/Chromium, dati sintetici e Send Mail No. Amministratore: corsi, docenti e percorsi in ordine alfabetico, pagina 2 con solo Foxtrot su 6 elementi (per i percorsi limite applicato con Search). Operatore con accesso al componente e permessi funzionali, senza Create/Edit State/Delete/Configure: nelle quattro liste compare Search, ma non New, Options o Trash. Registro Alfa accessibile con campi ricerca, senza iscritti nel campione. Programma di Alfa: creati V1 Draft e un modulo; video con riferimento non supportato rifiutato, titolo e riferimento conservati, zero lezioni. Corretto a Text, salvata una lezione. Avviso esplicito di mancanza del permesso di pubblicare. Nessuna prova del roster popolato, assenza JS, viewport o operazioni dirette fuori UI.

## QA-20261220-CORE20-QUESTION-CLEAR

**Reset filtri in Banca domande · Negativo**

Ricerca Foxtrot e filtri Categoria/Unpublished mostrano solo la domanda attesa; il controllo ID conserva i filtri. Clear torna all’URL senza filtri e mostra le sei righe, ma testo Foxtrot, categoria e stato restano selezionati anche dopo reload; Foxtrot è anche il valore iniziale dell’input. Tracciato #2164. CORE-20 resta Parziale.
