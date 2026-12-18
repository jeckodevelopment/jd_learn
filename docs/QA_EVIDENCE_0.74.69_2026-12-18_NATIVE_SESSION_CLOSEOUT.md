# Collaudo Joomla 0.74.69-dev: chiusura del 18 dicembre 2026

Ambiente: Joomla 6.2.2, Atum e Cassiopeia, candidato `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e` ([artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218)). Account, corsi e recapiti esclusivamente sintetici su installazione usa e getta. Questa nota integra i verbali precedenti; nessuna modifica al software né nuova accettazione integrale.

## Lezione facoltativa dopo il completamento

Il discente QA dell'iscrizione #19, C3 V4, aveva completato le tre lezioni obbligatorie senza aprire C. Ripristinate le finestre di erogazione dopo la prova temporale, il comando di completamento è tornato disponibile sulla lezione facoltativa C. Eseguito il comando una sola volta: C risulta completata, il corso resta 100% e la data di completamento originaria (15:19:20 UTC) non cambia. L'outbox filtrata per il corso conserva un unico evento `course.completed`, lo stesso ID 23, pendente e a zero tentativi.

## Richiesta rifiutata da una scheda obsoleta

Ricollaudo separato della [#1388](https://github.com/jeckodevelopment/jd_learn/issues/1388). C3 è stato impostato temporaneamente su `Request with approval`; un discente sintetico Registered non ancora iscritto ha aperto due schede della stessa pagina. Inviata la richiesta dalla prima, compariva la conferma di attesa. L'amministratore ha rifiutato la sola richiesta #1 con motivazione sintetica interna. Premendo il pulsante rimasto disponibile nella seconda scheda, il sito torna alla scheda del corso e mostra la decisione già presa, con rifiuto esplicito, non una pagina HTTP 409. Nessuna motivazione interna mostrata al discente, nessuna richiesta pendente duplicata, nessuna iscrizione creata: le tre precedenti restano identiche. Impostazione di ammissione originaria ripristinata.

## Chiusura della sessione e controllo della coda

Archiviati i quattro corsi sintetici e il percorso di prova, con iscrizioni e attestati storici conservati. Ritirati i due docenti di prova, le otto voci QA di menu e solo le due categorie promozionali di prova; Home e accesso Joomla nativi rimangono disponibili. Bloccati i sei utenti sintetici, ripristinati gruppi e permessi temporanei, disconnessa la sessione amministrativa. Provider esterni nuovamente bloccati, Vimeo e relativo SDK disabilitati; limite materiali 20 MiB, scanner non obbligatorio e consegna PHP disabilitata come prima.

Controllo finale in sola lettura: Send Mail disattivato, task di invio #4 disabilitato e mai eseguito; task manuali #5/#6 ripristinati disabilitati. Trenta eventi sintetici pendenti a zero tentativi, nessun messaggio manuale di corso, nessuna consegna. Nessuna inferenza su SMTP reale o sull'esito di un invio.

L’archiviazione non ha modificato le tre assegnazioni di C3: E16 V1 resta 0%, E17 V2 resta 33% ed E19 V4 conserva il 100% e la data di completamento originaria.

Dashboard invariata: 118/234 accettazioni complete, 194/234 requisiti con esito, 811/811 criteri implementativi. Voci aperte da valutare separatamente; nessun difetto è stato corretto o chiuso da questa sessione.
