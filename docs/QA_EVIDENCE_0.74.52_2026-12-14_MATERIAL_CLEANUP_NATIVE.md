# Collaudo Scheduler: rimozione selettiva dei materiali orfani

14 dicembre 2026. Joomla nativo 6.2.1 / JD Learn 0.74.52-dev, database loopback isolato. Eseguita la sola attività **JD Learn: clean orphaned material files** con la CLI Joomla **scheduler:run**, configurazione **Manual**, selezione del solo ID della fixture; nessuna attività mail.

Preparati tre file sintetici con una sola differenza di età/riferimento: orfano oltre soglia, orfano recente, file oltre soglia ancora associato a una versione pubblicata. Un'esecuzione ha rimosso fisicamente il file orfano vecchio e il suo record. L'orfano recente, l'allegato storico con il suo asset e i record degli attestati sono rimasti intatti. Gli hash prima e dopo sono identici per i file mantenuti. Coda e stato dell’attività mail invariati.

Prova parziale MAT-06/JOO-04: verifica effettiva del task autorizzato per i materiali, non cron del provider, consegna email o backup/upgrade dell’hosting.
