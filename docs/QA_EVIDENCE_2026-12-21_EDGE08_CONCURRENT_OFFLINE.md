# EDGE-08 — Concorrenza e ripresa dopo disconnessione (AC-81)

Caso `QA-20261221-EDGE08-CONCURRENT-OFFLINE-FULL`, 21 dicembre 2026. Joomla 6.2.1 / JD Learn 0.74.71-dev / PHP 8.4.28 / MariaDB 11.8.9, installazione di laboratorio con database e account sintetici, posta disattivata. Installato il [pacchetto della #2192](https://github.com/jeckodevelopment/jd_learn/actions/runs/50704394331/artifacts/17398017110) (commit CI `41a8c73d1f89d631452bbcc35c538d48bdb7099e`, SHA-256 dello ZIP interno `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`). Il collaudo usa due processi Chromium indipendenti, con cookie e sessioni Joomla separati, il secondo con profilo mobile emulato. Entrambi accedono come lo stesso discente. L'esecuzione usa l'interfaccia Joomla installata e la rete effettiva del clone, non una simulazione del server. Non è una qualificazione di browser o dispositivi fisici.

## Quiz: concorrenza, salvataggio e consegna

- Avvio del quiz senza timer quasi simultaneo da entrambe le sessioni: stesso tentativo #3 e revisione iniziale 1. La prima sessione salva una risposta e passa alla revisione 2. Il salvataggio della seconda sulla revisione obsoleta restituisce HTTP 409. Dopo il reload, la UI mostra la risposta confermata dalla prima sessione.
- Interruzione rete nel secondo browser durante il salvataggio: osservato `ERR_INTERNET_DISCONNECTED`. Riattivata la rete, il client ritenta con lo stesso identificativo e il server conferma la revisione 3 dello stesso tentativo.
- Interruzione rete ripetuta durante la consegna. L'invio riprende con lo stesso identificativo; appare la pagina risultato nativa. Il database contiene una sola riga per l'iscrizione e il quiz: tentativo #3, revisione 4, stato `submitted`, esito positivo. Nessun secondo tentativo o secondo accredito.

## HTML5: copertura e posizione confermata

- Video sintetico locale protetto da 65 s. La prima sessione conferma 13.037 ms di visione; l'altra riprende da 13.038 ms, torna al secondo 7 e guarda sino al secondo 18. Copertura risultante 18.011 ms, un solo intervallo: i secondi già visti non si sommano.
- Salto fino al secondo 41 e visione fino a 44,040 s: copertura complessiva 21.051 ms negli intervalli [1–18.012] e [41.000–44.040] ms. Il salto non è stato accreditato e la lezione resta non completata.
- Durante un ripasso all'inizio, il browser perde la connessione e il primo invio fallisce. In assenza di conferma l'ultima posizione nel database resta 44.040 ms. Dopo la riconnessione il browser ritenta lo stesso batch. Copertura invariata; il server conferma 6.522 ms. La prima sessione ricarica l'aula e riparte a 6.522 ms, non dal massimo raggiunto.

- Prova separata di risposta persa dopo scrittura: guardato un nuovo tratto da circa 27 a 31 s. Il primo POST nativo ha raggiunto Joomla con HTTP 200 e il database ha confermato 25.075 ms di copertura; è stata interrotta soltanto la consegna di quella risposta al browser. Il client ha ritentato con il corpo identico, senza alterare eventi o sequenza. Dopo il secondo HTTP 200, nel database non è cambiato nulla: 25.075 ms, posizione 31.025 ms, nessun completamento. Il nuovo tratto è stato accreditato una sola volta.

**Esito: EDGE-08 superato nel perimetro 1.0.0 (8 criteri).** Concorrenza, revisioni e conflitto provati su quiz; fusione, ripresa, intervalli plausibili e idempotenza provati su video. Gli eventi del player restano una stima del progresso, non una prova di identità o presenza. Non si attesta la conservazione di un tratto non confermato dopo chiusura o crash, né la matrice multi-provider dei requisiti video separati. Nessun aggiornamento del prodotto, installazione in produzione o invio di email.
