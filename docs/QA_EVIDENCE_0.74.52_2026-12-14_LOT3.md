# Terzo lotto di collaudi Joomla su 0.74.52-dev

Joomla 6.2.2, Atum/Cassiopeia, dati sintetici e invio email disattivato. Nessuna nuova accettazione integrale.

## Progressi del percorso dopo una nuova autenticazione

**QA-STU-07452-PATHWAY-PROGRESS-FRESH-LOGIN — Evidenza puntuale (STU-03).** Su Cassiopeia, il discente sintetico vede il primo corso completato al 100% e il secondo non iscritto. Dopo il logout, la scheda pubblica resta consultabile ma non mostra il progresso personale. Accedendo di nuovo come lo stesso discente, tornano lo stato completato e il 100% per il primo corso; il secondo resta non iscritto. La prova copre due sessioni nello stesso browser, non la ripresa da dispositivo diverso, conflitti, retry o salvataggi non riusciti.

## Archiviazione e ripubblicazione del percorso senza effetti sul catalogo corsi

**QA-LCM-07452-PATHWAY-ARCHIVE-REPUBLISH — Evidenza puntuale (LCM-03).** Archiviato dall’editor un percorso pubblico contenente due corsi pubblicati. Il backend mostra Archived; la voce menu frontend non elenca più il percorso, ma entrambi i corsi restano nel proprio catalogo. Ripubblicando il percorso riappare la scheda con entrambi i corsi nell’ordine originario. Ricollaudo puntuale di un requisito già accettato, senza ripetere upgrade, altri ruoli o tutte le transizioni.
