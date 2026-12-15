# Verbale Joomla: hook dell’aula e del quiz con template alternativo

15 dicembre 2026. Joomla 6.2.2, candidata JD Learn 0.74.67-dev da #1703, commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10`. Solo istanza isolata; Cassiopeia come riferimento e template separato assegnato alla voce di catalogo di prova. Il template non cambia il componente, il core Joomla o i permessi.

## UI-06 — Superata

| Criterio | Esito |
|---|---|
| `behavior_hooks` | Su corso sintetico, un discente apre l'aula dal catalogo con il template alternativo effettivamente attivo. Il testo completato con Invio aggiorna lo stato e porta il corso al 33%. Nel quiz sceglie una risposta con Spazio e la cancella con Invio; il contatore del quiz passa da 1/2 a 0/2. Le due risposte salvate rimangono selezionate dopo ricarica. Il player si carica tramite l'adapter del provider sintetico, riproduce e mette in pausa, accetta 1,5×/2× e seek; la visione utile porta la lezione a Completed e il corso al 66% dopo ricarica. Il quiz inviato dà 2/2; My Courses mostra il corso al 100%. |
| `semantic_hooks` | L'override rinomina tutte e tre le classi decorative di riga dell'aula, inserisce un contenitore nel DOM attorno a ciascuno dei tre hook `data-jlms-lesson-state`, e sostituisce la classe decorativa di Clear mantenendo `data-jlms-quiz-clear`. Funzionalità sopra verificate senza le classi originali. Nel quiz il focus resta sul controllo di cancellazione e i riferimenti ARIA esaminati risolvono tutti. L'indice controlla un target unico, con `aria-expanded` true → false → true da tastiera e `aria-current=page` sulla lezione corrente. Il video conserva etichetta e regione `aria-live=polite`. Ripetute con esito positivo le regressioni dei fallback legacy (`tests/frontend-progress-feedback.mjs`, `tests/quiz-player.mjs` e `tests/frontend-contract-hooks.py`). |

Accettazione dei due criteri core sugli hook e sulla semantica. Non certifica la compatibilità di tutti i temi e dei quattro provider esterni né l'audit completo WCAG/mobile/zoom previsto per AC-90; la percentuale dell'aula dopo il credito video resta un difetto visivo distinto, #1754. Mail disattivata e outbox vuota.

## PRO-04 / UI-11 — esiti supplementari, non integrali

- Con soglia all'80% per la clip di 25 s, riproduzioni sovrapposte di circa 6,77 s, 10,64 s e 8,57 s a 1,5×/2×: somma superiore a 20 s ma copertura unica inferiore. Anche dopo seek alla fine e ricarica, la lezione resta In progress e il corso al 33% (del solo testo). Riproduzione lineare effettiva: credito video persistito e 66% al nuovo caricamento. Non provate sessioni realmente indipendenti e combinazioni con provider/dispositivi esterni: PRO-04 resta parziale.
- Titolo, player e indice alternativo restano distinti; testo, quiz, video, salvataggio, navigazione e conferma del completamento sono stati osservati nel percorso sintetico; non è stato emesso un attestato. Permangono le verifiche di altre condizioni/media e #1754 per l'aggiornamento inline, quindi UI-11 resta parziale.
