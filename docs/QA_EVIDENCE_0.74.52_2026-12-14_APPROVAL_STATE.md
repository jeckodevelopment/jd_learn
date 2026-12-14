# Iscrizione dopo cambio modalità — ISC-01 / 14 dicembre 2026

Joomla 6.2.2 e JD Learn 0.74.52-dev, UI inglese. Corso e due discenti Registered sintetici. Nessuna e-mail inviata o accodata.
- Corso pubblicato V1. Primo discente attivo con lezione e corso al 100%; Manual enrollment → Check and preview sullo stesso discente indica che è già iscritto, conserva stato e progresso, nessuna nuova conferma. Registro invariato: una riga, Active · Completed · 100%.
- Impostato Request with approval. Il secondo discente invia Request enrollment; il messaggio di attesa è visibile e il registro distingue una richiesta pendente dall'unica iscrizione effettiva.
- Cambiato in Automatic start with Start: il discente conserva il messaggio di attesa, non appare Enroll and start. Conferma del fix frontend #1595. Il registro appena ricaricato offre però Approve enrollment: Joomla mostra 409 «The request, course or available capacity has changed. Reload the page.»; nessuna iscrizione aggiuntiva e richiesta ancora pendente. Variante aggiunta a #1634.
- Tornando a Request with approval e approvando la stessa richiesta, il registro passa a due iscrizioni: il primo discente resta al 100%, il secondo è Active · Not started · 0%. La scheda mostra Start, che apre la lezione attesa allo 0%.
- Esito parziale: non provati capienza a limite o ruoli delegati. Non dichiarare ISC-01 integralmente accettato.

## Sospensione e riattivazione (ISC-02, evidenza supplementare)

- Per il secondo discente, anteprima Active → Suspended, 0/1 lezioni completate e nessun quiz aperto. Dopo la conferma il registro scrive un solo evento Active → Suspended. My courses mantiene la scheda allo 0%, mostra Enrollment suspended e non propone Resume.
- Confermata la riattivazione del medesimo discente; nel registro compare un solo secondo evento, Suspended → Active. Nella stessa sessione, My courses indica Classroom available: Resume apre nuovamente la lezione QA Reading A allo 0%.
- Non ripetuti quiz attivi, scadenze o condizioni di accesso estranee al campione. La verifica supplementare non modifica lo stato Superata già registrato per ISC-02.
