# Collaudo CERT-08: backup coerente e cambio di chiave con logo storico

14 dicembre 2026. Joomla nativo 6.2.1 / JD Learn 0.74.52-dev / PHP 8.4.28 / MariaDB 11.8.9, due cloni di laboratorio separati. Nessun ambiente di produzione o invio.

1. Sul clone sorgente, rigenerare l’attestato sintetico con logo storico presente e registrare la riga di audit. Rilevare record attestato/documento/asset, seriale, date, snapshot identità e modello, audit, PDF protetto e logo congelato.
2. Con MariaDB arrestato, prendere una copia coerente di database e sito Joomla, comprese configurazione, risorse storiche e storage PDF protetto. Avviare la copia con proprio database loopback. Prima di ulteriori azioni, record, audit e secret risultano invariati e i file protetti e il JPEG storico sono identici. Il download amministrativo nativo decifra lo stesso PDF, SHA-256 `f2f96365c735ddede43ae74ecd83279c2e39bac64d43cca237264ec9a4e3ba40`.
3. Cambiare il secret **solo in memoria di un processo del clone ripristinato**. Il PDF preesistente non si autentica. Mettere temporaneamente da parte il JPEG sorgente, non il logo congelato, e richiedere la rigenerazione amministrativa. Il nuovo asset rende di nuovo lo stesso PDF byte per byte; seriale, date, iscrizione/versione, snapshot identità e modello e hash del JPEG storico sono invariati. Nessuna nuova riga in coda, database del clone arrestato.

Esito parziale CERT-08: prova completa del caso backup a freddo e rotazione con logo storico in laboratorio, non del backup e ripristino tramite i servizi dell’hosting di destinazione. Nessuna modifica al secret dell’istanza online, agli altri attestati o al feed di aggiornamento.

## Separazione fisica dei PDF con storage esterno

Su un clone di laboratorio con la stessa candidata, configurata in memoria una directory privata distinta, esterna alla web root. Salvato un materiale sintetico ordinario prima dell'emissione. Due attestati di due account sintetici sono stati emessi e generati: i PDF hanno nomi fisici distinti e chiavi **certificates/&lt;id&gt;.blob** nella sola directory privata. Il PDF fisico di ciascuno corrisponde ai byte scaricati dal titolare e il diagnostico nativo è **intact**. Il materiale didattico resta fuori da **certificates/** e il suo contenuto resta identico, come i PDF protetti già presenti nella directory gestita originale. Nessuna nuova email. La prova non implica che l'hosting di destinazione offra una directory privata esterna.
