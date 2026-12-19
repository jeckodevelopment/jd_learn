# Collaudi Joomla 0.74.69-dev – esecuzioni e ripresa Scheduler
19 dicembre 2026, clone Joomla 6.2.2 Atum/Cassiopeia. Pacchetto [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50447932387/artifacts/17293922123), commit `51f54cc91ad4bcac7fd4c82066601876fb5285b6`. Corso, discente e attestato sintetici. Send Mail No, quindici notifiche del corso No, task mail #4 Disabled/Never; non inviata né accodata posta.

## Scadenza del quiz senza sessione del discente
Un quiz obbligatorio da 60 secondi, un quesito, tre tentativi, soglia 70%. Il discente ha confermato una risposta corretta alle 18:47:02 UTC ed è uscito senza consegnare. Il task Joomla #6, solo manuale, è terminato alle 18:47:25, prima della scadenza 18:47:58. Il secondo giro dopo la scadenza ha prodotto lato amministratore, **prima del rientro del discente**, iscrizione completata al 100% alle 18:47:58. Rientrando: un tentativo su tre, Expired · 1/1, Passed e miglior risultato 1/1. Un nuovo Run Task senza lavoro ha lasciato una sola riga e la data di completamento invariata.

## Anteprima e ripresa del recupero PDF
L’intervallo 2..2 senza attestati ha mostrato zero documenti e nessuna conferma di accodamento. Un recupero completo limitato all’ID 1 ha prodotto un job 0/1, poi Completed 1/1 con il task manuale #5. Un secondo avvio senza altri job non ha duplicato il risultato.

Con un nuovo job 2 0/1 e solo il PDF sintetico #1, è stato impostato temporaneamente nel clone un percorso privato relativo non valido tramite le opzioni native. Il task ha risposto Terminated e la diagnostica ha registrato exit code 5 e un fallimento; job 2 rimasto Queued 0/1. Nessun file è stato modificato a mano. Ripristinata l’impostazione originale: il PDF precedente era disponibile prima del retry. Rilanciato lo stesso task: exit code 0, lo stesso job 2 Completed 1/1, contatore storico degli errori 1. I tre PDF (originale, dopo guasto prima del retry, dopo retry) hanno SHA-256 `278407acee2e0219b6e89addd2e0ef035ec7c62186bb51be8191d0fdf37462de` e stesso codice.

## Esecuzione nativa su visita
Con Lazy Scheduler già abilitato, intervallo Joomla temporaneamente 60 s e solo task #6 pianificato ogni minuto. Il secondo tentativo, senza risposta, scadeva alle 18:54:48 UTC; il discente era uscito prima della scadenza. Una normale visita alla home da ospite ha fatto avanzare l’ultima esecuzione nativa del task alle 18:55:11 UTC (exit code 0), senza Run Task manuale e prima del rientro. Dopo il login erano presenti due soli tentativi, secondo Expired · 0/1 e primo Expired · 1/1; miglior risultato 1/1 e data originale del completamento invariati. Ripristinati intervallo Lazy 300 s e task #6 Manual Execution/Disabled. Non attivato Web Cron.

## Limiti
Queste sono verifiche Joomla native di scadenza, ripetizione e recupero dopo indisponibilità locale. Non provano cron del provider, trasporto/retry SMTP, casi multi-worker o retention oltre 24 ore; CORE-19 resta parziale.
