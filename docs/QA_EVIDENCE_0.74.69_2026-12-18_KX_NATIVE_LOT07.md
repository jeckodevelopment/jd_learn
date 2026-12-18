# Collaudo Joomla: percorsi condivisi, Finder, migrazione e storico

18 dicembre 2026, 21:49–22:00 UTC. Clone Joomla 6.2.2, Atum e Cassiopeia; candidata JD Learn 0.74.69-dev, e14f437, [build ufficiale](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo identità, materiali e attestati sintetici; Send Mail No.

## Archiviazione, cestino e ripristino

Percorso pubblico #1 con corsi #1 e #2. Il discente C vede 50% (0% e 100%) prima dell’archiviazione. L’archiviazione lo rimuove dal catalogo percorsi, ma il corso #1 pubblico rimane consultabile e Resume del discente resta disponibile. Il registro conserva l’iscrizione V6 di un altro discente al 100% e l’attestato emesso Available. Il percorso #2 con lo stesso corso #1 resta Published e visibile mentre #1 è Archived. Lo stesso URL diretto del percorso #1 restituisce HTTP 404 come visitatore e come discente sia Archived sia Trashed. In Joomla il form toolbar è POST e include il campo nascosto del token nativo; non ne viene acquisito il valore, non sono costruite richieste alterate. Restore riporta #1 a Unpublished; solo Publish riapre lo stesso URL con due passi, senza riallocare iscrizioni. Controlli svolti con amministratore e normale consultazione site; non si risolve il distinto difetto di microcopy del ruolo delegato #2046.

## Isolamento di Smart Search

Il plugin Finder JD Learn dichiara di indicizzare le schede corso pubbliche, non la scheda del percorso. A livello didattico Registered e promozionale Public, il corso era pubblico in catalogo ma non nella ricerca ospite. Impostando temporaneamente il livello didattico Public, il corso #1 viene aggiunto all’indice nativo e compare una sola volta nella ricerca ospite. Archiviare #1 percorso non modifica il risultato del **corso** condiviso. Dopo il ritorno del livello didattico a Registered, lo stesso corso sparisce dai risultati senza perdere la promozione pubblica. Nessun CDN o reverse proxy verificato.

## Migrazione esplicita e attestato storico

Dal roster del corso #1, migrazione del discente E da V6 (#8, 100%) alla corrente V7. Il refresh anteprima conferma due equivalenze testuali, senza trasferire quiz, risposte o certificati. Dopo conferma, #8 Migrated e 100% rimane nello storico; #13 V7 Active e 66%. Sul sito il percorso aggrega 33% (66% e 0%), il nuovo quiz mostra 0/3 tentativi, e My certificates mostra ancora un solo attestato storico, scaricabile. Il PDF conserva SHA-256 `18bd178e2e9898bc315a860a892ef3c080461abbaeeb8e2947542351a28b68a2`.

## Reinstallazione nativa su dati popolati

Con entrambi i percorsi pubblicati, reinstallato sopra l’installazione corrente, **senza disinstallare**, lo stesso ZIP ufficiale (SHA-256 `07b15ae672c6a716d739818862dc02bff74bac6ba7c7f8b51956bac735d7b3fa`). Conferma Joomla: “Installation of the package was successful.” Prima e dopo risultano identiche le righe amministrative dei due percorsi, categoria/stato/revisioni, l’ordine dei corsi di #1, il totale iscrizioni (7), le due righe V6/V7 del discente E e il record PDF Available. È una reinstallazione popolata alla stessa versione, non un nuovo upgrade multilingue. L’upgrade nativo tra build con un percorso popolato è già documentato in #1598 e rimane un verbale distinto. Queste prove non attribuiscono da sole accettazione integrale a LCM-05.
