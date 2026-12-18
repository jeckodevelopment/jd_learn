# Collaudo Joomla 0.74.69-dev — laboratorio serale, lotto 1

Data: 18 dicembre 2026 UTC. Joomla 6.2.2; candidato e14f43728cd7559d01b430628f6b2d3cbd8c4d1e, [artefatto CI 17199595218](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218), SHA-256 `07b15ae672c6a716d739818862dc02bff74bac6ba7c7f8b51956bac735d7b3fa`. Installazione pulita tramite Extensions: Install. Joomla Send Mail = No; dati e identità solo sintetici. Nessuna modifica runtime né nuova accettazione integrale.

## Completamento da due schede

Il visitatore vede catalogo e presentazione del corso #1, non il pulsante di iscrizione. Il discente Registered #612 si iscrive con Enroll and start. In V1 l’aula mostra 0%; una lezione testuale obbligatoria completata porta a 50%; Next lesson con Invio seleziona la seconda lezione, senza alterare il 50%. Stessa persona e revisione, due schede con il pulsante Mark lesson as completed disponibile sulla seconda lezione: entrambi gli invii mostrano 100% e Completed. Il registro amministrativo contiene una sola iscrizione #1, V1 / edizione 1, con data di completamento 17:06:11 UTC. L’audit coda contiene un solo evento course.completed #2 e un solo enrollment.confirmed #1, entrambi Pending, 0 tentativi. Nessuna consegna né verifica SMTP. Non copre altri dispositivi, provider, quiz o emissione PDF simultanea.

## Frontend con due template

Stesso menu #108, stesso discente, stesso corso #1 e identica V1. Con Cassiopeia, catalogo, scheda corso e aula hanno una H1 e zero iframe (corso testuale). Il foglio essenziale e quello di presentazione sono versionati; gli script di aula sono presenti solo in aula. Assegnato al solo menu #108 il template indipendente sintetico 1.0.1: le tre viste hanno le stesse intestazioni, l’aula mantiene gli ID funzionali e carica il solo foglio essenziale versionato più gli script di aula. Il comando del programma chiude e riapre con Invio, focus sul comando e progresso 100% invariato. Nessun overflow orizzontale a viewport 1363 px. Assegnazione rimossa; Cassiopeia rimasta predefinita per Home. Non è verifica mobile, zoom, lettore di schermo, player esterno, CDN né di tutte le viste.
