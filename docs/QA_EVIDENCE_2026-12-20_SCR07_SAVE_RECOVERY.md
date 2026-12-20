# SCR-07 — recupero del salvataggio di quiz e video

20 dicembre 2026. Joomla 6.2.1 / MariaDB 11.8.9, cloni loopback con dati sintetici e invio disattivato. Ripetizione in Chromium 156; scenario quiz offline ripetuto a viewport mobile emulato. Prove di rete riprodotte disconnettendo il contesto browser e interrogando solo il server Joomla del clone. Nessun identificativo di sessione, risposta, URL firmato o dato personale nel verbale.

## Esito integrale SCR-07

| Criterio | Esito osservato |
| --- | --- |
| SCR-07/criterion_01 — Errori di salvataggio | Quiz offline: dopo quattro tentativi con lo stesso identificativo, compare «Save not confirmed. Keep this page open and retry». MP4 locale: al fallimento del salvataggio il player viene messo in pausa e avverte che i dati in attesa saranno riprovati. |
| SCR-07/criterion_02 — Stati di salvataggio | Prima dell'errore l'interfaccia distingue il salvataggio in corso dalla risposta confermata. Sul quiz la conferma persistente ritorna dopo la riapertura; nell'errore non viene mostrata una nuova conferma. Due modifiche rapide sono state raggruppate e il successivo ciclo senza modifiche ha solo letto lo stato. |
| SCR-07/criterion_03 — Memoria, retry e uscita | Il quiz conserva l'opzione locale e chiede conferma per tornare alla lezione. Annullando si rimane nel quiz con l'opzione selezionata. Dopo il ritorno della rete, Salva rimanda la stessa operazione e il server accetta una sola nuova revisione. Nel video il retry automatico rimanda lo stesso corpo e sequenza; riletta la lezione, il player riparte dalla posizione confermata. Senza modifiche, il ritorno all'aula non chiede conferma; la consegna mostra solo la conferma di invio, poi il risultato senza dialogo di uscita aggiuntivo. |
| SCR-07/criterion_04 — Nessuna persistenza dichiarata senza l'ack | Due schede del video hanno sessioni distinte. Nella stessa finestra temporale il server segnala il conflitto sul punto di ripresa e unisce la copertura sovrapposta anziché sommarla (40,001 s su circa 40,7 s guardati in parallelo; lezione non completata). Il [conflitto fra due schede del quiz](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_VIMEO_SOURCE_VERSIONING.md) conserva la risposta già confermata, senza attribuire salvataggio alla scheda obsoleta. |
| SCR-07/criterion_05 — Storage browser | Nelle sessioni Chromium desktop/mobile del test quiz, nessuna chiave di risposte o credenziali in localStorage e sessionStorage; caricamento, salvataggio e conferma avvengono sul server Joomla. Gli URL di navigazione ripetuti non contengono le risposte. |
| SCR-07/criterion_06 — Cadenza e perdita dell'ultimo tratto non confermato | MP4 su valore Joomla predefinito 20 s: intervalli misurati tra invii periodici 18,6 e 19,4 s. Quiz: raggruppamento di due risposte in un solo invio dopo 18,5 s e nessuna nuova scrittura al ciclo invariato. Chiusura forzata del quiz prima della conferma: resta l'ultima risposta salvata, non la variazione locale. Su [Vimeo reale, Safari Mac/iPhone e Chrome Android](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md) l'ultimo tratto non confermato non compare sull'altro dispositivo; il valore confermato dopo la ripetizione invece ricompare. |

### Build e limiti

- Quiz offline desktop/mobile e chiusura forzata: 0.74.70-dev, commit `066823e13d3b20aee0f63423e7418a2fbb3ab4dc`.
- MP4, conflitto, retry, cadenza e quiz periodico/consegna: 0.74.70-dev con nuova consegna HTML5, commit `261e728ba2abfc3913c791e36c86d2efd6ed1e3a` (#2176). [Artefatto candidato](https://github.com/jeckodevelopment/jd_learn/actions/runs/50676777807/artifacts/17386811876). ZIP Joomla ricostruito dal commit, SHA-256 `33f45d023c9d4c57a0d2dbded1516a48b2211d2feabc3ab39ffab5e155d63136`.
- Il campione MP4 di 110 s è stato caricato dal programma Joomla senza ffprobe configurato e senza una radice esterna; la durata 110 s è stata rilevata e la riproduzione è avvenuta tramite la consegna PHP. Il retry ha confermato 18,547 s di posizione di un caso separato, visibili alla riapertura.
- L'avviso nativo di chiusura della scheda dipende dal browser; il test usa anche il collegamento ordinario di ritorno alla lezione, esercitato esplicitamente. I test quiz non attestano Firefox o Safari reali: nel laboratorio Firefox/WebKit non hanno avviato il test. Le prove Safari/iPhone/Android fisiche documentate riguardano il recupero del video.
- Esito limitato al contratto SCR-07. Non vengono promossi PERF-05, LES-03, STU-05 o altri requisiti: la matrice della cadenza a 15/30 s, tutti i provider e la topologia di hosting/CDN restano distinti.

### Controprova su hosting con la build #2176

Joomla 6.2.2, Chromium cloud e corso/users Registered esclusivamente sintetici. File H.264/AAC da 25 s, durata rilevata senza configurare ffprobe o una directory esterna, consegna PHP protetta abilitata. Due nuove iscrizioni indipendenti da **Enroll and start** atterrano entrambe sull'aula con `lesson_id=0`, senza passare dal programma laterale:

1. Primo discente del ricollaudo: messa in pausa a 19,16 s. Dopo il caricamento della stessa pagina (senza cambiare indirizzo o selezionare la lezione), il player fermo riparte esattamente da 19,16 s, prima della pressione di Play. La visione residua termina a 25 s, con lezione «Completed» e corso al 100%.
2. Secondo discente del ricollaudo: visione di tutti i 25 s dalla prima pagina dopo l'iscrizione, senza riaprire o ricaricare. Player al termine, lezione «Completed», corso al 100%.

Il precedente avviso dopo 15,94 s su hosting rimane tracciato nella [#2182](https://github.com/jeckodevelopment/jd_learn/issues/2182). Il confronto non conferma un difetto deterministico della lezione implicita. La causa del singolo errore e l'esito dei suoi retry non sono stabiliti: questi due passaggi non chiudono la segnalazione né attestano una correzione del codice. Il retry a seguito di una disconnessione controllata è il caso distinto citato nella tabella.
