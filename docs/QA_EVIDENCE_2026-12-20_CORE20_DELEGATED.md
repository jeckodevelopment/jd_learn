# Collaudo CORE-20: ruolo delegato e filtri amministrativi

20 dicembre 2026, 11:35–11:49 UTC. Joomla 6.2.2 Atum/Chromium, clone isolato, nessun invio email. JD Learn 0.74.69-dev, [artefatto CI 17347410208](https://github.com/jeckodevelopment/jd_learn/actions/runs/50578548114/artifacts/17347410208), SHA-256 `5ac67fe9c08ad43350225a520e8b31e6605c86f7d4471a09868cda985bca929a`.

## QA-20261220-CORE20-DELEGATED

**Liste e programma con ruolo limitato · Positivo, parziale**

Su clone Joomla 6.2.2 Atum/Chromium, dati sintetici e Send Mail No. Amministratore: corsi, docenti e percorsi in ordine alfabetico, pagina 2 con solo Foxtrot su 6 elementi (per i percorsi limite applicato con Search). Operatore con accesso al componente e permessi funzionali, senza Create/Edit State/Delete/Configure: nelle quattro liste compare Search, ma non New, Options o Trash. Registro Alfa accessibile con campi ricerca, senza iscritti nel campione. Programma di Alfa: creati V1 Draft e un modulo; video con riferimento non supportato rifiutato, titolo e riferimento conservati, zero lezioni. Corretto a Text, salvata una lezione. Avviso esplicito di mancanza del permesso di pubblicare. Nessuna prova del roster popolato, assenza JS, viewport o operazioni dirette fuori UI.

## QA-20261220-CORE20-QUESTION-CLEAR

**Reset filtri in Banca domande · Negativo**

Ricerca Foxtrot e filtri Categoria/Unpublished mostrano solo la domanda attesa; il controllo ID conserva i filtri. Clear torna all’URL senza filtri e mostra le sei righe, ma testo Foxtrot, categoria e stato restano selezionati anche dopo reload; Foxtrot è anche il valore iniziale dell’input. Tracciato #2164. CORE-20 resta Parziale.

## Prove successive sullo stesso clone

### QA-20261220-CORE20-ADMIN-KEYBOARD

**Programma e salvataggio da tastiera · Positivo, parziale**

Amministratore, Atum/Chromium, 1348 px: Space chiude il modulo, Invio lo riapre e il focus resta sul controllo. Invio apre la lezione in un solo editor, senza overflow orizzontale. Save and open curriculum salva il titolo prima di tornare al programma; versione e lezione persistono. Un riferimento video non supportato è respinto con valori conservati; nessuna lezione aggiunta. Da Actions, Tab/Invio aprono Duplicate lesson e si conferma la copia; Move up sposta la copia prima dell’originale.

### QA-20261220-CORE20-COURSES-TRASH-RESTORE

**Reset filtri in Corsi e ripristino multiplo · Positivo, parziale**

Amministratore, Atum/Chromium: Foxtrot + Unpublished produce una riga; Clear via Invio ripristina le sei righe e azzera testo e stato, diversamente dalla Banca domande (#2164). Con Space selezionate le sole bozze Echo e Foxtrot (ID 5 e 6), quindi Trash via Invio. Il filtro Trashed mostra le due bozze; Restore su entrambe le rimuove dal cestino e restituisce gli stessi ID alla lista ordinaria con stato Unpublished. Nessuna eliminazione definitiva o pubblicazione.

CORE-20 resta Parziale. Non sono state eseguite prove a viewport stretto o senza JavaScript in questo lotto; #2164 rimane aperta. Nessuna modifica al prodotto.
