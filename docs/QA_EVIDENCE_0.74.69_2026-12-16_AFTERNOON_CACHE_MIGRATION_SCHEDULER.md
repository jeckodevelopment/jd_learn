# Verbale: cache, migrazione e Scheduler

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Clone di prova con dati sintetici. Nessuna modifica al core, alla produzione o al rilascio, nessuna email inviata o accodata.

## QA-07469-AFTERNOON-CONSERVATIVE-CACHE — PERF-06 / CORE-21

1. In Joomla **System Cache** impostata temporaneamente su **ON - Conservative caching** e verificata persistente. Ospite: il catalogo viene aperto e ricaricato, senza crediti personali.
2. Aggiornato tramite il normale editor il solo titolo del corso sintetico, senza cambiare alias o pubblicazione. Al ricaricamento il catalogo mostra il nuovo titolo e non quello precedente. Ripristino del titolo originale ugualmente visibile al primo caricamento.
3. Nello stesso browser, da titolare: percorso 100%, esattamente un PDF. Dopo logout nativo e login con una diversa utenza di prova sulla stessa pagina: percorso 0%, nessun collegamento per scaricare il PDF. Impostazione **OFF - Caching disabled** ripristinata e confermata. Non deduce l’effettivo hit di una cache condivisa, comportamento dietro proxy/CDN o tenuta delle autorizzazioni revocate in tali topologie. PERF-06 rimane parziale.

## QA-07469-AFTERNOON-MATERIAL-CLEANUP-SCHEDULER — CORE-19 / DOC-07

1. Creato dalla UI nativa il task JD Learn **clean orphaned material files** con regola **Manual Execution**, distinto dai task quiz e posta esistenti.
2. **Run Task** (ID 6) indica **Completed**; storico **Last Exit Code** 0 e **Times Executed** 1; nessuna prossima esecuzione. Impostato **Disabled**, verificato in elenco. Non attestati contatori di file rimossi, scanner reale o cron del provider.

## QA-07469-AFTERNOON-MIGRATION-HISTORY-AND-PDF — AUT-04 / LCM-05 / EDGE-11 / CERT-04

1. Su corso sintetico con attestato già emesso in V1, creata una bozza del programma con una seconda lezione testuale obbligatoria. Il confronto di pubblicazione avverte che V2 sarà usata dalle nuove iscrizioni. Confermata la pubblicazione: gli iscritti esistenti restano attivi in V1.
2. Prima migrazione: con l’anteprima a zero trasferimenti, V1 resta Migrated/100% e V2 riparte da 0%. Il percorso di due corsi va al 50%: l’altro corso rimane al 100%. Il PDF della V1 è l’unico documento visibile, con lo stesso codice e SHA-256 `ce98014161241bab2787f6d1ec7df5f55ae22d02babcdb39cf10c25ca0862bbf` (1.586 byte).
3. Secondo discente: completato il testo della V1 al 100%; selezionata l’equivalenza e premuto **Refresh preview**. L’anteprima mostra esattamente 1 trasferimento. Confermata la migrazione: storico V1 Migrated/100%, V2 attiva al 50%; nell’aula la lezione equivalente è completata, la nuova è ancora da svolgere.

## QA-07469-AFTERNOON-MIGRATION-STALE-PREVIEW — #1800

Nel primo caso il selettore era stato cambiato senza **Refresh preview**; la conferma restava utilizzabile e applicava l’anteprima precedente a zero trasferimenti, non la scelta appena visibile. [Issue #1800](https://github.com/jeckodevelopment/jd_learn/issues/1800). Distinguere il difetto di chiarezza e conferma dalla regola di conservazione: non è stata riscontrata perdita dei dati V1 né del PDF.

Perimetro: prova complementare e primo esito parziale di PERF-06. Nessuna nuova accettazione integrale.
