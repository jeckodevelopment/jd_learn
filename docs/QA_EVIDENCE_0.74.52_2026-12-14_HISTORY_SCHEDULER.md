# Collaudo Joomla: storico del corso e Scheduler

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev, installazione isolata.
Solo dati sintetici. Invio globale disabilitato. Nessun aggiornamento del pacchetto.

## CORE-16: ripristino editoriale del corso pubblicato

1. Aprire il corso di prova pubblicato, cambiare temporaneamente il titolo e usare **Save**.
2. Aprire **Versions**: la nuova revisione è marcata **Current**. Selezionare la revisione immediatamente precedente e usare **Restore**.
3. Il titolo originale riappare nell'editor e nella lista corsi. Il programma rimane **Version 5 · Published**, con lo stesso quiz.
4. Ricaricando l'aula l'ultimo discente conserva il quiz assegnato e 0%. Il registro conserva le cinque righe precedenti, assegnazioni V1/V2/V3/V5/V5 e avanzamento rispettivamente 100/50/33/100/0.

Esito positivo per il ripristino del titolo di un corso pubblicato. Non è stato ripristinato un programma strutturalmente diverso; non sono stati collaudati concorrenza e permessi delegati.

## JOO-04 e CORE-19: esecuzione manuale di un'attività di pulizia

1. In Joomla **Scheduled Tasks**, creare un'attività sintetica **JD Learn: clean orphaned material files**, con intervallo 60 minuti e lotto 5.
2. Usare **Run Task**: il dialogo mostra **Completed**. Dopo il reload compaiono l'ultima esecuzione e la prossima a 60 minuti.
3. Disabilitare l'attività di prova. Il task di invio email non è stato eseguito: disabilitato, ultima esecuzione **Never**, zero messaggi nell'outbox.

Esito positivo per configurazione, avvio manuale e registrazione. Non dimostra cancellazione di file orfani, esecuzione da cron, consegna email o comportamento su task in ritardo.
