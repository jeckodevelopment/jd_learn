# Collaudo Joomla 0.74.69-dev — laboratorio serale, lotto 4

18 dicembre 2026 UTC. Joomla 6.2.2 Atum/Cassiopeia, [candidata e14f437](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo identità, corsi e materiali sintetici. Nessuna modifica runtime né nuova accettazione integrale. Send Mail No.

## Interfacce in italiano

Installato il pacchetto ufficiale italiano it-IT 6.2.2.1 dall’installer Joomla. Preferenze temporanee del solo account di prova/amministrazione, senza cambiare la lingua globale. Osservate Corsi, Percorsi formativi, Banca domande, Attestati e Diagnostica con lingua effettiva it-IT, senza chiavi raw nelle aree aperte. Corsi, Opzioni Filtro→Docente/Seleziona docente; Percorsi, Stato/Pubblicato; Banca domande, Categoria/Stato. In Attestati, Torna alla dashboard punta a JD Learn. Diagnostica: Verifiche di configurazione e Recupero massivo degli attestati chiusi per impostazione iniziale e apribili da tastiera; i controlli mancanti espongono uno stato esplicito, non solo il colore. Nessun recupero lanciato in questa prova. Impostazioni preferite riportate a predefinite, en-GB verificato.

## Dicitura quiz già concluso

La lingua italiana si applica al discente E6 senza cambiare risultati e progressi: 33%, 2/2 tentativi con 1/4 e 3/4. Aula: quiz Completata, ma l’azione italiana è Inizia il quiz. Apre correttamente lo storico senza azione di avvio; in inglese il collegamento è Open quiz. Atteso, in questo stato, un invito a rivedere il risultato. [Issue #2038](https://github.com/jeckodevelopment/jd_learn/issues/2038), nessuna correzione.

## Scadenza da Scheduler

Task Joomla #5, JD Learn: close expired quizzes, Manual Execution. Corso #1 V7, E7, quiz con durata 60 s; tentativo #3 con scadenza 17:39:14 UTC. Una sola risposta da 3 punti salvata esplicitamente alle 17:38:21, con conferma a schermo. L’esecuzione Scheduler prima della scadenza non chiude il tentativo; la pagina mostra ancora la risposta selezionata e il timer originario. Usciti dalla pagina, esecuzione manuale dopo la scadenza completata; riapertura dello storico: Expired, Passed 3/4, un tentativo su due e stessa riga #3. Il quesito non risposto è a zero. La terza esecuzione si conclude senza creare un altro tentativo né cambiare punteggio. Il task #5 è di nuovo disabilitato; il task email #4 non è stato eseguito. Non copre cron, coda email, sistemi di consegna o simultaneità su più nodi.
