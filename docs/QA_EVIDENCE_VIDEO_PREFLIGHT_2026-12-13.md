# Collaudo parziale: pubblicazione, archivio e ripristino di un corso con video

Joomla 6.2.2, candidata 0.74.42-dev (pacchetto del commit `62b77b8b59440cc354837a2e13e73b685f98ca83`). Scenario sintetico su istanza usa-e-getta.

- **AUT-03 / #1563.** Nell’editor, il video facoltativo con completamento manuale ha metadati di durata pari a 1.344 secondi (22:24) ma il preflight segnala video non supportato. La pubblicazione autorevole della V2 riesce con gli stessi dati. Nuova iscrizione su V2 allo 0%; iscrizione precedente ancora su V1 al 100%. La discrepanza è osservata sulla build precedente alla correzione e deve essere ricollaudata sulla nuova candidata.
- **LCM-01.** Archiviando il corso, l’aula della lezione video è bloccata e non espone l’iframe. Dopo il solo ripristino l’aula continua a rispondere 403 perché l’erogazione resta sospesa. La riattivazione esplicita, registrata nell’audit, riapre la stessa aula. Il comando espressamente manuale completa il video facoltativo senza cambiare la percentuale del corso, rimasta allo 0%.
- **Limite.** Il player mostra l’iframe e la durata, ma il tempo resta a 0:00 sia nell’embed sia sul sito del provider. Non si attesta la riproduzione, non si attribuiscono crediti di tracciamento e non si identifica la causa del blocco. Nessun requisito è promosso.

## Retest preliminare e pubblicazione sulla 0.74.44-dev

Joomla 6.2.2, PHP 8.4.28 e MariaDB 11.4.12; pacchetto 0.74.44-dev SHA-256 `8386c44054892e2034f564a3f56b4d95f35e45d341a80383ac0e39bf01511a46`.

- **Video manuale, V3.** Nella bozza la durata memorizzata non causa il falso blocco: *No basic structure blockers*. Il docente assegnato era precedentemente non pubblicato e la convalida autorevole segnala correttamente il vincolo indipendente. Dopo la riattivazione del docente, *Publish update* conclude la V3.
- **Video tracciato, V4.** Il rilevamento restituisce 1.344 secondi; dopo il salvataggio, nessun falso blocco. Disattivare il plugin produce *Playback or provider configuration incomplete*; riattivarlo restituisce l'esito senza blocchi e consente *Publish update* della V4.
- **Storico e perimetro.** Il registro conserva l'iscrizione V1 al 100% e le due iscrizioni V2 al 100% e allo 0%. Ripristinati la policy Blocked e il plugin disattivato. Nessuna email inviata. Non è stato collaudato il playback e non si dichiarano nuove accettazioni integrali.
